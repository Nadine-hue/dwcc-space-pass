<?php

namespace App\Http\Controllers;

use App\Http\Requests\ResolveConditionLogRequest;
use App\Http\Requests\StoreFacilityConditionLogRequest;
use App\Models\ConditionLog;
use App\Models\Request as SpaceRequest;
use App\Models\Resource;
use App\Services\ConditionLogService;
use Illuminate\Http\RedirectResponse;

final class ConditionLogController extends Controller
{
    public function storeFacility(
        StoreFacilityConditionLogRequest $request,
        SpaceRequest $spaceRequest,
        ConditionLogService $service,
    ): RedirectResponse {
        abort_if($spaceRequest->parent_request_id !== null || $spaceRequest->type !== 'Facility', 404);
        $data = $request->validated();
        $resource = Resource::query()->findOrFail($data['resource_id']);
        $service->record(
            $request->user(),
            $spaceRequest,
            $resource,
            null,
            $data['phase'],
            $data['condition'],
            1,
            $data['notes'] ?? null,
            $data['password'],
        );

        return redirect()->route('requests.show', $spaceRequest)->with('status', 'Facility condition report recorded.');
    }

    public function resolve(
        ResolveConditionLogRequest $request,
        ConditionLog $conditionLog,
        ConditionLogService $service,
    ): RedirectResponse {
        $service->resolve(
            $request->user(),
            $conditionLog,
            $request->validated('resolution_notes'),
            $request->validated('password'),
        );

        return back()->with('status', 'Condition issue resolution recorded.');
    }
}
