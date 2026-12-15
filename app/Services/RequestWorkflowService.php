<?php

namespace App\Services;

use App\Models\Office;
use App\Models\PersonnelAssignment;
use App\Models\Request as SpaceRequest;
use App\Models\User;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;

/** Builds an immutable submission route snapshot; decisions belong to Phase 7. */
final class RequestWorkflowService
{
    public function route(SpaceRequest $request): array
    {
        $request->loadMissing(['requester.role', 'facilityResource.office.managerRole', 'facilities.office.managerRole', 'serviceResource.office.managerRole', 'items.resource.office.managerRole', 'linkedChild.items.resource.office.managerRole']);
        $facilities = $request->type === 'Facility' ? $request->selectedFacilities() : collect();
        $serviceOffice = $request->serviceResource?->office;
        $items = $request->type === 'Facility' ? $request->linkedChild?->items : $request->items;
        if (Schema::hasColumn('request_items', 'fulfillment_status')) {
            $items = $items?->filter(fn ($item) => $item->fulfillment_status === 'Active');
        }
        $owners = $facilities->map(fn ($facility) => $facility->office)
            ->merge(($items ?? collect())->map(fn ($item) => $item->resource?->office))
            ->filter()->unique('id')->sortBy('id')->values();
        foreach ($owners as $office) {
            $this->assertOfficeReviewer($office);
        }

        if ($request->type === 'Service') {
            if (! $request->serviceResource || $request->serviceResource->kind !== 'Service' || ! $request->serviceResource->active || ! $serviceOffice
                || ! $serviceOffice->active || $serviceOffice->code !== 'LIGHTS_SOUNDS'
                || $serviceOffice->managerRole?->code !== 'isso_lights_sounds') {
                $this->invalid('service_resource_id', 'Select an active Lights/Sounds technical service.');
            }
            $this->assertOfficeReviewer($serviceOffice);

            return [$this->stage('service_office', 'sequential', [$this->officeReviewer($serviceOffice)])];
        }

        if ($request->type === 'Facility') {
            if ($facilities->isEmpty() || $facilities->contains(fn ($facility) => $facility->kind !== 'Facility' || ! $facility->office)) {
                $this->invalid('facility_resource_id', 'Select at least one facility with an assigned office.');
            }
            if (! in_array($request->classification, ['Academic', 'NonAcademic'], true)) {
                $this->invalid('classification', 'Select an activity classification.');
            }
        } elseif ($request->type === 'Equipment' && ($items ?? collect())->isEmpty()) {
            $this->invalid('items', 'Select at least one equipment item.');
        }

        if ($request->type === 'Equipment' && $request->parent_request_id === null) {
            return [
                $this->stage('equipment_owners', 'parallel', $owners->map(fn ($office) => $this->officeReviewer($office))->all()),
            ];
        }

        $facilityOffice = $facilities->first()?->office;
        if (! $facilityOffice) {
            $this->invalid('facility_resource_id', 'Select a facility with an assigned office.');
        }
        $stages = [];
        $requesterRole = $request->requester?->role?->code;
        if ($requesterRole !== 'dean') {
            if ($facilityOffice->code === 'COMLAB') {
                if ($requesterRole !== 'adviser') {
                    $stages[] = $this->stage('adviser', 'sequential', $this->departmentReviewers($request, ['adviser'], true));
                }
                $stages[] = $this->stage('dean', 'sequential', $this->departmentReviewers($request, ['dean'], true));
            } elseif ($facilityOffice->code === 'ISSO' && $request->classification === 'Academic') {
                $stages[] = $this->stage('department_either', 'alternative', array_merge(
                    $this->departmentReviewers($request, ['adviser'], false),
                    $this->departmentReviewers($request, ['dean'], false),
                ));
            } else {
                $stages[] = $this->stage('dean', 'sequential', $this->departmentReviewers($request, ['dean'], true));
            }
        }
        if ($owners->isEmpty()) {
            $this->invalid('request', 'No active approving office is assigned to the selected resources.');
        }
        $otherOwners = $owners->filter(fn ($office) => (int) $office->id !== (int) $facilityOffice->id);
        if ($otherOwners->isNotEmpty()) {
            $stages[] = $this->stage('other_equipment_owners', 'parallel', $otherOwners->map(fn ($office) => $this->officeReviewer($office))->all());
        }
        $facilityStageKey = in_array($facilityOffice->code, ['COMLAB', 'ISSO'], true)
            ? strtolower($facilityOffice->code) : 'office_custodians';
        $stages[] = $this->stage($facilityStageKey, 'sequential', [$this->officeReviewer($facilityOffice)]);
        $stages[] = $this->stage('vpa', 'sequential', [$this->roleReviewer('vpa')]);

        return $stages;
    }

    private function stage(string $key, string $mode, array $reviewers): array
    {
        return ['key' => $key, 'mode' => $mode, 'reviewers' => $reviewers];
    }

    private function departmentReviewers(SpaceRequest $request, array $codes, bool $allRequired): array
    {
        $reviewers = [];
        foreach ($codes as $code) {
            $assignments = PersonnelAssignment::query()->with('role')
                ->where('department_id', $request->department_id)->where('active', true)
                ->whereHas('role', fn ($query) => $query->where('code', $code))
                ->lockForUpdate()->get()->filter(function ($assignment) use ($request) {
                    $user = User::query()->whereKey($assignment->user_id)->lockForUpdate()->first();

                    return $user?->active && $user->hasVerifiedEmail()
                        && (int) $user->department_id === (int) $request->department_id
                        && (int) $user->role_id === (int) $assignment->role_id;
                });
            if ($assignments->count() > 1 || ($allRequired && $assignments->count() !== 1)) {
                $this->invalid('request', 'The required '.$code.' assignment for this department needs administrator review.');
            }
            if ($assignments->count() === 1) {
                $assignment = $assignments->first();
                $reviewers[] = ['role' => $code, 'user_id' => $assignment->user_id, 'department_id' => $request->department_id];
            }
        }
        if ($reviewers === []) {
            $this->invalid('request', 'No eligible Adviser or Dean is assigned to this department.');
        }

        return $reviewers;
    }

    private function roleReviewer(string $code): array
    {
        $users = User::query()->where('active', true)->whereNotNull('email_verified_at')
            ->whereHas('role', fn ($query) => $query->where('code', $code))->lockForUpdate()->get();
        if ($users->isEmpty()) {
            $this->invalid('request', 'A required approval role is not currently assigned.');
        }

        return ['role' => $code];
    }

    private function assertOfficeReviewer(Office $office): void
    {
        if (! $office->active || ! $office->managerRole || $office->managerRole->code === 'system_administrator') {
            $this->invalid('request', 'A selected resource has no active approving office.');
        }
        $reviewer = User::query()->where('active', true)->whereNotNull('email_verified_at')
            ->where('office_id', $office->id)->where('role_id', $office->manager_role_id)->lockForUpdate()->first();
        if (! $reviewer) {
            $this->invalid('request', 'A selected resource office needs an active reviewer.');
        }
    }

    private function officeReviewer(Office $office): array
    {
        return ['role' => $office->managerRole->code, 'office_id' => $office->id, 'office_name' => $office->name];
    }

    private function invalid(string $field, string $message): never
    {
        throw ValidationException::withMessages([$field => $message]);
    }
}
