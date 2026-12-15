<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RequestItemDecision extends Model
{
    public $timestamps = false;
    protected $fillable = ['cycle_id','request_id','linked_request_id','request_item_id','approval_action_id','office_id','actor_id','role_id','stage_key','workflow_round','revision_number','decision','reason','decided_at','created_at'];
    protected function casts(): array { return ['workflow_round'=>'integer','revision_number'=>'integer','decided_at'=>'datetime','created_at'=>'datetime']; }
    public function cycle() { return $this->belongsTo(RequesterDecisionCycle::class, 'cycle_id'); }
    public function item() { return $this->belongsTo(RequestItem::class, 'request_item_id'); }
    public function action() { return $this->belongsTo(ApprovalAction::class, 'approval_action_id'); }
}
