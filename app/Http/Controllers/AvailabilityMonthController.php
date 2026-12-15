<?php

namespace App\Http\Controllers;

use App\Models\Request as SpaceRequest;
use App\Models\Resource;
use App\Models\ScheduleBlock;
use App\Services\AvailabilityMonthService;
use App\Support\ReservationEditContext;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

final class AvailabilityMonthController extends Controller
{
    public function __invoke(Request $request, AvailabilityMonthService $months): JsonResponse
    {
        $schedule = $request->routeIs('schedule.availability.month');
        $data = Validator::make($request->query(), [
            'month' => ['required', 'date_format:Y-m'],
            'mode' => ['required', Rule::in(['start', 'end'])],
            'date' => ['nullable', 'date_format:Y-m-d'],
            'kind' => ['required', Rule::in($schedule ? ['Institutional Priority', 'Institutional priority', 'Unavailable'] : ['Facility', 'Equipment', 'Service'])],
            'starts_at' => ['nullable', 'date_format:Y-m-d\\TH:i'],
            'ends_at' => ['nullable', 'date_format:Y-m-d\\TH:i'],
            'resource_id' => ['nullable', 'integer', 'min:1'],
            'facility_resource_id' => ['nullable', 'integer', 'min:1'],
            'additional_facility_resource_ids' => ['sometimes', 'array', 'max:20'],
            'additional_facility_resource_ids.*' => ['required', 'integer', 'distinct', Rule::exists('resources', 'id')->where('kind', 'Facility')->where('active', true)],
            'service_resource_id' => ['nullable', 'integer', 'min:1'],
            'items' => ['sometimes', 'array', 'max:50'],
            'items.*' => ['required', 'integer', 'min:1', 'max:100000'],
            'request_id' => ['nullable', 'integer', 'min:1'],
        ])->validate();

        $facility = null;
        $additionalFacilities = [];
        $service = null;
        $editContext = null;
        $items = [];
        $kind = $schedule ? 'Facility' : $data['kind'];
        $priority = false;
        if ($schedule) {
            if (! isset($data['resource_id'])) throw ValidationException::withMessages(['resource_id' => 'Choose a facility first.']);
            $facility = Resource::query()->with('office')->findOrFail($data['resource_id']);
            Gate::authorize('create', [ScheduleBlock::class, $facility]);
            $priority = in_array($data['kind'], ['Institutional Priority', 'Institutional priority'], true)
                && in_array($request->user()->role?->code, ['comlab', 'isso'], true);
        } else {
            Gate::authorize('create', [SpaceRequest::class, $kind]);
            if (isset($data['request_id'])) {
                $record = SpaceRequest::query()->findOrFail($data['request_id']);
                Gate::authorize('update', $record);
                abort_unless($record->type === $kind, 422, 'Request type does not match the picker.');
                $editContext = ReservationEditContext::authorize($request->user(), $record);
            }
            if ($kind === 'Facility') {
                $facilityIds = array_values(array_unique(array_filter(array_merge(
                    [(int) ($data['facility_resource_id'] ?? 0)],
                    array_map('intval', $data['additional_facility_resource_ids'] ?? []),
                ))));
                $facilities = Resource::query()->whereIn('id', $facilityIds)->where('kind', 'Facility')
                    ->where('active', true)->get()->keyBy('id');
                if ($facilities->count() !== count($facilityIds)) {
                    throw ValidationException::withMessages(['facility_resource_id' => 'Select active facilities.']);
                }
                $primaryId = (int) ($data['facility_resource_id'] ?? 0) ?: ($facilityIds[0] ?? 0);
                $facility = $facilities->get($primaryId);
                $additionalFacilities = $facilities->except([$primaryId])->values()->all();
            }
            if ($kind === 'Service' && isset($data['service_resource_id'])) {
                $service = Resource::query()->findOrFail($data['service_resource_id']);
                abort_unless($service->kind === 'Service' && $service->active, 422, 'Select an active technical service.');
            }
            foreach ($data['items'] ?? [] as $id => $quantity) {
                if (! ctype_digit((string) $id) || (int) $id < 1) throw ValidationException::withMessages(['items' => 'Choose valid equipment.']);
                $items[(int) $id] = (int) $quantity;
            }
        }

        return response()->json($months->evaluate(
            $data['month'], $data['mode'], $data['date'] ?? null,
            $data['starts_at'] ?? null, $data['ends_at'] ?? null,
            $kind, $facility, $items, $editContext, $priority, $service, $additionalFacilities,
        ));
    }
}
