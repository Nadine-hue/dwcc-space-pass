<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PersonnelAssignment extends Model
{
    protected $fillable = ['department_id', 'role_id', 'user_id', 'assigned_by', 'active', 'starts_at', 'ends_at'];
    protected function casts(): array { return ['active' => 'boolean', 'starts_at' => 'datetime', 'ends_at' => 'datetime']; }
    public function department() { return $this->belongsTo(Department::class); }
    public function role() { return $this->belongsTo(Role::class); }
    public function user() { return $this->belongsTo(User::class); }
    public function assignedBy() { return $this->belongsTo(User::class, 'assigned_by'); }
}
