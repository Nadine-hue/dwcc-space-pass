<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RequestApproval extends Model
{
    public $timestamps = false;
    protected $fillable = ['request_id', 'approval_action_id', 'stage_key', 'workflow_round', 'revision_number', 'role_id', 'actor_id', 'decision', 'remarks', 'occurred_at'];
    protected function casts(): array { return ['workflow_round' => 'integer', 'revision_number' => 'integer', 'occurred_at' => 'datetime']; }
    public function request() { return $this->belongsTo(Request::class); }
    public function action() { return $this->belongsTo(ApprovalAction::class, 'approval_action_id'); }
    public function role() { return $this->belongsTo(Role::class); }
    public function actor() { return $this->belongsTo(User::class, 'actor_id'); }
}
