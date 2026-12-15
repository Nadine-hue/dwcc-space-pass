<?php

namespace App\Http\Controllers;

use App\Models\Request as SpaceRequest;
use App\Models\Office;
use App\Services\RequestApprovalService;
use App\Services\RequestDetailsPresenter;
use App\Services\SignatureImageService;
use App\Support\RequestStatus;
use App\Support\RequestNavigationContext;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;

final class ApprovalController extends Controller
{
    public function index(Request $httpRequest, RequestApprovalService $approvals)
    {
        if ($httpRequest->query('view') === 'history') {
            return redirect()->route('approvals.history', $this->filters($httpRequest, true));
        }
        $filters = $this->filters($httpRequest, false);
        $admin = $httpRequest->user()->role?->code === 'system_administrator';
        $records = $this->baseQuery($filters)->where('status', '!=', 'Draft')->latest('id')->get()->filter(fn (SpaceRequest $record) =>
            $admin ? $approvals->canViewReview($httpRequest->user(), $record)
                : $approvals->canAct($httpRequest->user(), $record))->values();
        return view('approvals.index', [
            'actionable' => $this->paginate($records, $httpRequest, $filters), 'filters' => $filters,
            'admin' => $admin, 'filterOptions' => $this->filterOptions($httpRequest),
        ]);
    }

    public function history(Request $httpRequest, RequestApprovalService $approvals)
    {
        abort_if($httpRequest->user()->role?->code === 'system_administrator', 403);
        $filters = $this->filters($httpRequest, true);
        // Actor evidence scopes candidates before search and pagination. The final
        // visibility check retains the same direct-detail security boundary.
        $records = $this->baseQuery($filters)
            ->whereHas('approvalActions', fn (Builder $query) => $query->where('actor_id', $httpRequest->user()->id)
                ->where('outcome', 'success'))
            ->with(['approvalActions' => fn ($query) => $query->where('actor_id', $httpRequest->user()->id)
                ->where('outcome', 'success')->with('approvals')->orderByDesc('confirmed_at')->orderByDesc('id')])
            ->get()->filter(function (SpaceRequest $record) use ($httpRequest, $approvals, $filters) {
                if (! $approvals->canViewReview($httpRequest->user(), $record)) return false;
                $action = $record->approvalActions->first();
                if (! $action) return false;
                $decision = $action->action_type === 'self_endorse' ? 'Self-endorsed'
                    : ($action->approvals->first()?->decision ?? 'Items Reviewed');
                if (filled($filters['decision'] ?? null) && $decision !== $filters['decision']) return false;
                if (filled($filters['reviewed_from'] ?? null) && $action->confirmed_at->toDateString() < $filters['reviewed_from']) return false;
                if (filled($filters['reviewed_to'] ?? null) && $action->confirmed_at->toDateString() > $filters['reviewed_to']) return false;
                $record->setRelation('personalDecision', $action);
                $record->personal_decision_label = $decision;
                return true;
            })->sort(function (SpaceRequest $a, SpaceRequest $b) {
                $date = $b->personalDecision->confirmed_at <=> $a->personalDecision->confirmed_at;
                return $date ?: ($b->personalDecision->id <=> $a->personalDecision->id);
            })->values();
        return view('approvals.history', [
            'records' => $this->paginate($records, $httpRequest, $filters), 'filters' => $filters,
            'filterOptions' => $this->filterOptions($httpRequest),
        ]);
    }

    private function filters(Request $request, bool $history): array
    {
        $rules = [
            'search' => ['nullable', 'string', 'max:100'],
            'type' => ['nullable', Rule::in(['Facility', 'Equipment'])],
            'classification' => ['nullable', Rule::in(['Academic', 'NonAcademic'])],
            'office_id' => ['nullable', 'integer', Rule::exists('offices', 'id')],
            'status' => ['nullable', Rule::in(RequestStatus::ALL)],
        ];
        if ($history) $rules += [
            'decision' => ['nullable', Rule::in(['Approved', 'Rejected', 'Returned for Revision', 'Items Reviewed', 'Self-endorsed'])],
            'reviewed_from' => ['nullable', 'date_format:Y-m-d'],
            'reviewed_to' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:reviewed_from'],
        ];
        $filters = $request->validate($rules);
        if (($filters['type'] ?? null) === 'Equipment') unset($filters['classification']);
        return $filters;
    }

    private function baseQuery(array $filters): Builder
    {
        $query = SpaceRequest::query()->whereNull('parent_request_id')
            ->with(['facilityResource.office', 'facilities.office', 'serviceResource.office', 'items.resource.office', 'linkedChild.items.resource.office']);
        if (filled($filters['search'] ?? null)) {
            $term = '%'.trim($filters['search']).'%';
            $query->where(fn (Builder $q) => $q->where('public_reference', 'like', $term)
                ->orWhere('requester_name_snapshot', 'like', $term)
                ->orWhereHas('facilityResource', fn (Builder $r) => $r->where('name', 'like', $term)->orWhere('code', 'like', $term))
                ->orWhereHas('facilities', fn (Builder $r) => $r->where('name', 'like', $term)->orWhere('code', 'like', $term))
                ->orWhereHas('serviceResource', fn (Builder $r) => $r->where('name', 'like', $term)->orWhere('code', 'like', $term))
                ->orWhereHas('items.resource', fn (Builder $r) => $r->where('name', 'like', $term)->orWhere('code', 'like', $term))
                ->orWhereHas('linkedChild.items.resource', fn (Builder $r) => $r->where('name', 'like', $term)->orWhere('code', 'like', $term)));
        }
        foreach (['type', 'status'] as $field) if (filled($filters[$field] ?? null)) $query->where($field, $filters[$field]);
        if (filled($filters['classification'] ?? null)) $query->where('type', 'Facility')->where('classification', $filters['classification']);
        if (filled($filters['office_id'] ?? null)) {
            $office = (int) $filters['office_id'];
            $query->where(fn (Builder $q) => $q->where(fn (Builder $facility) => $facility
                ->where('type', 'Facility')->where(fn (Builder $resource) => $resource
                    ->whereHas('facilityResource', fn (Builder $r) => $r->where('office_id', $office))
                    ->orWhereHas('facilities', fn (Builder $r) => $r->where('office_id', $office))))
                ->orWhere(fn (Builder $equipment) => $equipment->where('type', 'Equipment')
                    ->whereHas('items.resource', fn (Builder $r) => $r->where('office_id', $office)))
                ->orWhere(fn (Builder $service) => $service->where('type', 'Service')
                    ->whereHas('serviceResource', fn (Builder $r) => $r->where('office_id', $office))));
        }
        return $query;
    }

    private function filterOptions(Request $request): array
    {
        $role = $request->user()->role?->code;
        return [
            'showType' => ! in_array($role, ['adviser', 'dean', 'vpa'], true),
            'showClassification' => true,
            // Office is a narrowing display filter, never a source of visibility.
            'offices' => Office::query()->orderBy('name')->get(),
        ];
    }

    private function paginate(Collection $records, Request $request, array $filters): LengthAwarePaginator
    {
        $page = LengthAwarePaginator::resolveCurrentPage();
        return (new LengthAwarePaginator($records->forPage($page, 15)->values(), $records->count(), 15, $page,
            ['path' => $request->url()]))->appends(array_filter($filters, fn ($value) => filled($value)));
    }

    public function show(Request $httpRequest, SpaceRequest $request, RequestApprovalService $approvals,
        SignatureImageService $images, RequestDetailsPresenter $presenter)
    {
        abort_if($request->parent_request_id !== null, 404);
        abort_unless($approvals->canViewReview($httpRequest->user(), $request), 403);
        $context = RequestNavigationContext::resolve($httpRequest->user(), $httpRequest->query('from'), 'approvals');

        return view('requests.show', $presenter->present($request, $httpRequest->user(), $approvals, $images)
            + ['navigationContext' => $context]);
    }

    public function approve(Request $httpRequest, SpaceRequest $request, RequestApprovalService $approvals): RedirectResponse
    {
        $data = $httpRequest->validate([
            'optimistic_version' => ['required', 'integer', 'min:0'],
            'idempotency_key' => ['required', 'uuid'], 'password' => ['required', 'string'],
            'consent' => ['accepted'], 'remarks' => ['nullable', 'string', 'max:5000'],
            'document_version_ids' => ['required', 'array', 'min:1'],
            'document_version_ids.*' => ['required', 'integer', 'min:1'],
            'item_decisions' => ['nullable', 'array'],
            'item_decisions.*.decision' => ['required', 'in:Approved,Rejected'],
            'item_decisions.*.reason' => ['nullable', 'string', 'max:5000'],
        ]);
        $approvals->act($httpRequest->user(), $request, 'approve', $data);
        return redirect()->route('approvals.show', $request)->with('status', 'Approval recorded.');
    }

    public function reject(Request $httpRequest, SpaceRequest $request, RequestApprovalService $approvals): RedirectResponse
    {
        return $this->decision($httpRequest, $request, $approvals, 'reject');
    }

    public function revise(Request $httpRequest, SpaceRequest $request, RequestApprovalService $approvals): RedirectResponse
    {
        return $this->decision($httpRequest, $request, $approvals, 'revise');
    }

    private function decision(Request $httpRequest, SpaceRequest $request, RequestApprovalService $approvals, string $type): RedirectResponse
    {
        $data = $httpRequest->validate([
            'optimistic_version' => ['required', 'integer', 'min:0'],
            'idempotency_key' => ['required', 'uuid'], 'password' => ['required', 'string'],
            'reason' => ['required', 'string', 'min:8', 'max:5000'],
        ]);
        $approvals->act($httpRequest->user(), $request, $type, $data);
        return redirect()->route('approvals.show', $request)->with('status',
            $type === 'reject' ? 'Request rejected.' : 'Request returned for revision.');
    }
}
