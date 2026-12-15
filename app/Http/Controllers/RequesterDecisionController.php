<?php

namespace App\Http\Controllers;

use App\Models\Request as SpaceRequest;
use App\Services\RequesterDecisionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

final class RequesterDecisionController extends Controller
{
    public function show(Request $request, SpaceRequest $spaceRequest)
    {
        $pendingStandalone = $spaceRequest->type === 'Equipment' && $spaceRequest->status === 'Pending Approval';
        abort_unless($spaceRequest->parent_request_id === null && (int) $spaceRequest->requester_id === (int) $request->user()->id
            && ($spaceRequest->status === 'Awaiting Requester Decision' || $pendingStandalone), 403);
        $spaceRequest->load(['linkedChild.items.resource.office', 'requesterDecisionCycles.itemDecisions.item.resource.office']);
        $cycle = $spaceRequest->requesterDecisionCycles()->whereIn('status', $pendingStandalone ? ['Collecting', 'Awaiting'] : ['Awaiting'])->latest('id')->firstOrFail();
        return view('requests.requester-decision', ['request' => $spaceRequest, 'cycle' => $cycle]);
    }

    public function resolve(Request $request, SpaceRequest $spaceRequest, string $decision,
        RequesterDecisionService $service): RedirectResponse
    {
        abort_unless(in_array($decision, ['continue', 'cancel'], true), 404);
        $data = $request->validate([
            'optimistic_version' => ['required', 'integer', 'min:0'], 'idempotency_key' => ['required', 'uuid'],
            'password' => ['required', 'string'], 'confirmation' => ['accepted'],
            'remove_item_ids' => ['nullable', 'array'], 'remove_item_ids.*' => ['integer', 'min:1'],
        ]);
        if ($spaceRequest->type === 'Equipment' && $spaceRequest->status === 'Pending Approval' && $decision === 'cancel') abort(403);
        $service->resolve($request->user(), $spaceRequest, $decision, $data);
        return redirect()->route('requests.show', $spaceRequest)->with('status', 'Requester decision recorded.');
    }
}
