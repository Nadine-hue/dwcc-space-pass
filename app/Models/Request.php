<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Collection;

class Request extends Model
{
    protected $fillable = ['public_reference', 'type', 'requester_id', 'department_id', 'facility_resource_id', 'service_resource_id', 'parent_request_id', 'title', 'classification', 'purpose', 'location', 'starts_at', 'ends_at', 'applied_on', 'status', 'workflow_status', 'lifecycle_status', 'hide_event_details', 'attendance_status', 'attendance_recorded_at', 'attendance_notes', 'requester_action_due_at', 'requester_name_snapshot', 'requester_role_snapshot', 'department_snapshot', 'rejection_reason', 'revision_reason', 'cancellation_reason', 'revocation_reason', 'optimistic_version', 'revision_number', 'workflow_round', 'submitted_at', 'cancelled_at', 'expired_at', 'completed_at'];
    protected function casts(): array { return ['starts_at' => 'datetime', 'ends_at' => 'datetime', 'applied_on' => 'date', 'optimistic_version' => 'integer', 'revision_number' => 'integer', 'workflow_round' => 'integer', 'hide_event_details' => 'boolean', 'attendance_recorded_at' => 'datetime', 'requester_action_due_at' => 'datetime', 'submitted_at' => 'datetime', 'cancelled_at' => 'datetime', 'expired_at' => 'datetime', 'completed_at' => 'datetime']; }
    public function requester() { return $this->belongsTo(User::class, 'requester_id'); }
    public function department() { return $this->belongsTo(Department::class); }
    public function facilityResource() { return $this->belongsTo(Resource::class, 'facility_resource_id'); }
    public function facilities(): BelongsToMany { return $this->belongsToMany(Resource::class, 'request_facilities', 'request_id', 'resource_id'); }
    public function selectedFacilities(): Collection
    {
        $facilities = $this->relationLoaded('facilities')
            ? $this->getRelation('facilities')
            : $this->facilities()->get();
        $facilities->loadMissing('office.managerRole');
        $primary = (int) $this->facility_resource_id;

        if ($primary > 0 && ! $facilities->contains('id', $primary)) {
            $resource = $this->facilityResource()->with('office.managerRole')->first();
            if ($resource) $facilities->prepend($resource);
        }

        return $facilities->unique('id')->values();
    }
    public function serviceResource() { return $this->belongsTo(Resource::class, 'service_resource_id'); }
    public function parent() { return $this->belongsTo(self::class, 'parent_request_id'); }
    public function linkedChild() { return $this->hasOne(self::class, 'parent_request_id'); }
    public function items() { return $this->hasMany(RequestItem::class); }
    public function documents() { return $this->hasMany(RequestDocument::class); }
    public function approvalActions() { return $this->hasMany(ApprovalAction::class); }
    public function approvals() { return $this->hasMany(RequestApproval::class); }
    public function events() { return $this->hasMany(RequestEvent::class); }
    public function requesterDecisionCycles() { return $this->hasMany(RequesterDecisionCycle::class); }
    public function requesterDecisions() { return $this->hasMany(RequesterDecision::class); }
    public function appeals() { return $this->hasMany(Appeal::class); }
    public function approvalRouteSteps() { return $this->hasMany(ApprovalRouteStep::class)->orderBy('step_number'); }
    public function conditionLogs() { return $this->hasMany(ConditionLog::class); }
}
