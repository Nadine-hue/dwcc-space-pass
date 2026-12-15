<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApprovalRouteStep extends Model
{
    protected $fillable = [
        'request_id', 'workflow_round', 'revision_number', 'step_number',
        'stage_key', 'stage_mode', 'role_id', 'assigned_user_id', 'status',
        'department_id', 'office_id', 'approval_action_id', 'activated_at',
        'completed_at', 'reminded_at',
    ];

    protected function casts(): array
    {
        return [
            'workflow_round' => 'integer',
            'revision_number' => 'integer',
            'step_number' => 'integer',
            'activated_at' => 'datetime',
            'completed_at' => 'datetime',
            'reminded_at' => 'datetime',
        ];
    }

    public function request()
    {
        return $this->belongsTo(Request::class);
    }

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function assignedUser()
    {
        return $this->belongsTo(User::class, 'assigned_user_id');
    }

    public function approvalAction()
    {
        return $this->belongsTo(ApprovalAction::class);
    }
}
