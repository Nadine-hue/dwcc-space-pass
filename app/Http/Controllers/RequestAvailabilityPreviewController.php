<?php

namespace App\Http\Controllers;

use App\Models\Request as SpaceRequest;
use App\Models\Resource;
use App\Models\ScheduleBlock;
use App\Services\AvailabilityService;
use App\Support\ReservationEditContext;
use App\Support\ReservationTimePolicy;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

final class RequestAvailabilityPreviewController extends Controller
{
    public function __invoke(Request $request, AvailabilityService $availability, ReservationTimePolicy $timePolicy): JsonResponse
    {
        $schedule = $request->routeIs('schedule.availability.preview');
        $input = Validator::make($request->query(), [
            'kind' => ['required', Rule::in($schedule ? ['Institutional Priority', 'Institutional priority', 'Unavailable'] : ['Facility', 'Equipment', 'Service'])],
            'starts_at' => ['nullable', 'date_format:Y-m-d\\TH:i'],
            'ends_at' => ['nullable', 'date_format:Y-m-d\\TH:i'],
            'facility_resource_id' => ['nullable', 'integer', 'min:1'],
            'facility_resource_ids' => ['sometimes', 'array', 'max:20'],
            'facility_resource_ids.*' => ['required', 'integer', 'distinct', Rule::exists('resources', 'id')->where('kind', 'Facility')->where('active', true)],
            'facility_preview_ids' => ['sometimes', 'array', 'max:20'],
            'facility_preview_ids.*' => ['required', 'integer', 'distinct', Rule::exists('resources', 'id')->where('kind', 'Facility')->where('active', true)],
            'additional_facility_resource_ids' => ['sometimes', 'array', 'max:20'],
            'additional_facility_resource_ids.*' => ['required', 'integer', 'distinct', Rule::exists('resources', 'id')->where('kind', 'Facility')->where('active', true)],
            'service_resource_id' => ['nullable', 'integer', 'min:1'],
            'resource_id' => ['nullable', 'integer', 'min:1'],
            'equipment_ids' => ['sometimes', 'array', 'max:200'],
            'equipment_ids.*' => ['required', 'integer', 'min:1', 'distinct'],
            'request_id' => ['nullable', 'integer', 'min:1'],
            'reservation_form' => ['sometimes', 'in:1'],
        ])->validate();

        $kind = $schedule ? 'Facility' : $input['kind'];
        $priority = false;
        if ($schedule) {
            abort_unless(isset($input['resource_id']), 422, 'Choose a facility first.');
            $resource = Resource::query()->with('office')->findOrFail($input['resource_id']);
            Gate::authorize('create', [ScheduleBlock::class, $resource]);
            $priority = in_array($input['kind'], ['Institutional Priority', 'Institutional priority'], true)
                && in_array($request->user()->role?->code, ['comlab', 'isso'], true);
        } else {
            Gate::authorize('create', [SpaceRequest::class, $kind]);
        }

        $editContext = null;
        if (! $schedule && isset($input['request_id'])) {
            $record = SpaceRequest::query()->findOrFail($input['request_id']);
            Gate::authorize('update', $record);
            $unifiedEdit = ($input['reservation_form'] ?? null) === '1'
                && in_array($record->type, ['Facility', 'Equipment'], true)
                && in_array($kind, ['Facility', 'Equipment'], true);
            abort_unless($record->type === $kind || $unifiedEdit, 422, 'Request type does not match the preview.');
            $editContext = ReservationEditContext::authorize($request->user(), $record);
        }

        $start = $input['starts_at'] ?? null;
        $end = $input['ends_at'] ?? null;
        $complete = filled($start) && filled($end);
        $errors = $timePolicy->errors($start, $end, $kind, $priority);
        if (! $complete || $errors !== []) {
            return response()->json([
                'complete' => $complete,
                'valid' => $errors === [],
                'errors' => $errors,
                'facility' => null,
                'facility_options' => [],
                'equipment' => [],
            ]);
        }

        $facility = null;
        $additionalFacilities = [];
        $facilityOptions = [];
        $service = null;
        $selectedFacilityIds = array_values(array_unique(array_filter(array_merge(
            [(int) ($input['facility_resource_id'] ?? 0)],
            array_map('intval', $input['facility_resource_ids'] ?? []),
            array_map('intval', $input['additional_facility_resource_ids'] ?? []),
        ))));
        if ($kind === 'Facility' && $schedule) {
            $facilityOptions[(int) $resource->id] = $availability->facility($resource, $start, $end, $editContext)->toArray();
        } elseif (! $schedule) {
            $facilityIds = array_values(array_unique(array_merge(
                $selectedFacilityIds,
                array_map('intval', $input['facility_preview_ids'] ?? []),
            )));
            foreach ($facilityIds as $id) {
                $facilityOptions[$id] = $availability->facility($id, $start, $end, $editContext)->toArray();
            }
            $selectedFacilityResults = array_intersect_key($facilityOptions, array_flip($selectedFacilityIds));
            $primaryId = (int) ($input['facility_resource_id'] ?? 0);
            if (! in_array($primaryId, $selectedFacilityIds, true)) $primaryId = $selectedFacilityIds[0] ?? 0;
            $facility = $selectedFacilityResults[$primaryId] ?? null;
            $additionalFacilities = array_diff_key($selectedFacilityResults, [$primaryId => true]);
        }
        if ($kind === 'Service' && isset($input['service_resource_id'])) {
            $service = $availability->service((int) $input['service_resource_id'], $start, $end, $editContext)->toArray();
        }

        $equipment = [];
        foreach ($schedule ? [] : ($input['equipment_ids'] ?? []) as $id) {
            $resource = Resource::query()->find((int) $id);
            $allowFacilityRestricted = ($input['reservation_form'] ?? null) === '1'
                && $kind === 'Facility' && $resource?->borrow_mode === 'facility_only'
                && in_array((int) $resource->facility_resource_id, $selectedFacilityIds, true);
            $equipment[$id] = $availability->equipment((int) $id, $start, $end, $editContext, [], $allowFacilityRestricted)->toArray();
        }

        return response()->json([
            'complete' => true,
            'valid' => true,
            'errors' => [],
            'facility' => $facility,
            'additional_facilities' => $additionalFacilities,
            'facility_options' => $facilityOptions,
            'service' => $service,
            'equipment' => $equipment,
        ]);
    }
}
