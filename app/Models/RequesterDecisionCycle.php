<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RequesterDecisionCycle extends Model
{
    protected $fillable = ['request_id', 'linked_request_id', 'stage_key', 'workflow_round', 'revision_number', 'status', 'opened_at', 'completed_at', 'awaiting_at', 'notified_at', 'resolved_at', 'terminated_at', 'termination_reason', 'terminated_by_action_id'];
    protected function casts(): array { return ['workflow_round'=>'integer','revision_number'=>'integer','opened_at'=>'datetime','completed_at'=>'datetime','awaiting_at'=>'datetime','notified_at'=>'datetime','resolved_at'=>'datetime','terminated_at'=>'datetime']; }
    public function request() { return $this->belongsTo(Request::class); }
    public function linkedRequest() { return $this->belongsTo(Request::class, 'linked_request_id'); }
    public function itemDecisions() { return $this->hasMany(RequestItemDecision::class, 'cycle_id'); }
    public function requesterDecision() { return $this->hasOne(RequesterDecision::class, 'cycle_id'); }
    public function notification() { return $this->hasOne(Notification::class, 'requester_decision_cycle_id'); }
}
