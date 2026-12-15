<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RequesterDecision extends Model
{
    public $timestamps = false;
    protected $fillable = ['cycle_id','request_id','requester_id','decision','from_workflow_round','from_revision_number','to_workflow_round','to_revision_number','request_lock_version','idempotency_key','confirmation_text_version','confirmation_snapshot','reauthenticated_at','decided_at','created_at'];
    protected function casts(): array { return ['from_workflow_round'=>'integer','from_revision_number'=>'integer','to_workflow_round'=>'integer','to_revision_number'=>'integer','request_lock_version'=>'integer','reauthenticated_at'=>'datetime','decided_at'=>'datetime','created_at'=>'datetime']; }
    public function cycle() { return $this->belongsTo(RequesterDecisionCycle::class, 'cycle_id'); }
    public function requester() { return $this->belongsTo(User::class, 'requester_id'); }
    public function documentVersions() { return $this->belongsToMany(DocumentVersion::class, 'requester_decision_document_versions')->withPivot('document_kind'); }
}
