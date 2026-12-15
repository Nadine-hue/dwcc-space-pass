<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditEvent extends Model
{
    public $timestamps = false;
    protected $fillable = ['actor_id', 'actor_role_snapshot', 'actor_department_snapshot', 'action', 'auditable_type', 'auditable_id', 'outcome', 'details', 'correlation_id', 'occurred_at'];
    protected $hidden = ['details'];
    protected function casts(): array { return ['details' => 'array', 'occurred_at' => 'datetime']; }
    public function actor() { return $this->belongsTo(User::class, 'actor_id'); }
}
