<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApprovalAction extends Model
{
    public $timestamps = false;
    protected $fillable = ['request_id', 'actor_id', 'action_type', 'stage_key', 'workflow_round', 'revision_number', 'consent_text_version', 'consent_snapshot', 'reauthenticated_at', 'confirmed_at', 'idempotency_key', 'request_lock_version', 'outcome'];
    protected function casts(): array { return ['workflow_round' => 'integer', 'revision_number' => 'integer', 'reauthenticated_at' => 'datetime', 'confirmed_at' => 'datetime', 'request_lock_version' => 'integer']; }
    public function request() { return $this->belongsTo(Request::class); }
    public function actor() { return $this->belongsTo(User::class, 'actor_id'); }
    public function documents() { return $this->hasMany(ApprovalActionDocument::class); }
    public function approvals() { return $this->hasMany(RequestApproval::class); }
}
