<?php

namespace App\Http\Controllers;

use App\Models\Appeal;
use App\Models\Request as SpaceRequest;
use App\Services\RequestLifecycleService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

final class AppealController extends Controller
{
    public function index(Request $httpRequest, RequestLifecycleService $lifecycle)
    {
        $actor = $httpRequest->user();
        $requester = \in_array($actor->role?->code, ['student', 'adviser', 'dean'], true);
        $own = $requester ? SpaceRequest::query()->whereNull('parent_request_id')->where('requester_id', $actor->id)
            ->where(fn ($query) => $query->whereIn('status', ['Rejected', 'Appeal Pending', 'Returned for Revision'])
                ->orWhereHas('appeals'))
            ->with(['appeals.reviewer.role', 'approvals.role'])->latest()->get() : collect();
        $review = SpaceRequest::query()->whereNull('parent_request_id')->where('status', 'Appeal Pending')
            ->with(['requester', 'appeals.endorsements'])->latest()->get()
            ->filter(fn (SpaceRequest $record) => $lifecycle->canEndorseAppeal($actor, $record)
                || $lifecycle->canResolveAppeal($actor, $record));
        $appealRecords = Appeal::query()->where('reviewed_by', $actor->id)
            ->whereIn('status', ['Revision Authorized', 'Denied'])
            ->with(['request.requester', 'submitter'])
            ->orderByDesc('resolved_at')
            ->orderByDesc('id')
            ->get();
        $resolved = collect();
        foreach ($appealRecords as $appeal) {
            if ($appeal->request !== null && $lifecycle->canViewResolvedAppeal($actor, $appeal->request)) {
                $resolved->push($appeal);
            }
        }

        return view('appeals.index', compact('own', 'review', 'resolved', 'requester', 'lifecycle'));
    }

    public function show(Request $httpRequest, SpaceRequest $request, RequestLifecycleService $lifecycle)
    {
        abort_if($request->parent_request_id !== null, 404);
        $actor = $httpRequest->user();
        $own = (int) $request->requester_id === (int) $actor->id;
        abort_unless($own || $lifecycle->canEndorseAppeal($actor, $request)
            || $lifecycle->canResolveAppeal($actor, $request)
            || $lifecycle->canViewResolvedAppeal($actor, $request), 403);
        $request->load(['requester', 'appeals.submitter', 'appeals.reviewer.role',
            'appeals.endorsements.actor.role', 'approvals.actor.role']);

        return view('appeals.show', ['request' => $request, 'lifecycle' => $lifecycle]);
    }

    public function store(Request $httpRequest, SpaceRequest $request, RequestLifecycleService $lifecycle): RedirectResponse
    {
        $lifecycle->submitAppeal($httpRequest->user(), $request, $this->validatedAction($httpRequest));

        return redirect()->route('appeals.show', $request)->with('status', 'Appeal submitted for review.');
    }

    public function endorse(Request $httpRequest, SpaceRequest $request, RequestLifecycleService $lifecycle): RedirectResponse
    {
        $lifecycle->endorseAppeal($httpRequest->user(), $request, $this->validatedAction($httpRequest));

        return redirect()->route('appeals.show', $request)->with('status', 'Endorsement notes recorded.');
    }

    public function authorize(Request $httpRequest, SpaceRequest $request, RequestLifecycleService $lifecycle): RedirectResponse
    {
        return $this->resolve($httpRequest, $request, $lifecycle, 'authorize');
    }

    public function deny(Request $httpRequest, SpaceRequest $request, RequestLifecycleService $lifecycle): RedirectResponse
    {
        return $this->resolve($httpRequest, $request, $lifecycle, 'deny');
    }

    private function resolve(Request $httpRequest, SpaceRequest $request,
        RequestLifecycleService $lifecycle, string $decision): RedirectResponse
    {
        $lifecycle->resolveAppeal($httpRequest->user(), $request, $decision, $this->validatedAction($httpRequest));

        return redirect()->route('appeals.show', $request)->with('status',
            $decision === 'authorize' ? 'Revision authorized.' : 'Appeal denied.');
    }

    private function validatedAction(Request $httpRequest): array
    {
        return $httpRequest->validate([
            'optimistic_version' => ['required', 'integer', 'min:0'],
            'password' => ['required', 'string'], 'confirmation' => ['accepted'],
            'reason' => ['required', 'string', 'min:8', 'max:5000'],
        ]);
    }
}
