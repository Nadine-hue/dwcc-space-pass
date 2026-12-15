<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;

class Appeal extends Model
{
    public $timestamps = false;
    protected $fillable = ['request_id', 'submitted_by', 'reason', 'status', 'reviewed_by', 'reviewing_role_id', 'resolution', 'endorsement_route', 'submitted_at', 'resolved_at'];
    protected function casts(): array { return ['endorsement_route' => 'array', 'submitted_at' => 'datetime', 'resolved_at' => 'datetime']; }
    public function request() { return $this->belongsTo(Request::class); }
    public function submitter() { return $this->belongsTo(User::class, 'submitted_by'); }
    public function reviewer() { return $this->belongsTo(User::class, 'reviewed_by'); }
    public function reviewingRole() { return $this->belongsTo(Role::class, 'reviewing_role_id'); }
    public function endorsements(): HasMany { return $this->hasMany(AppealEndorsement::class)->orderBy('stage_number'); }
}
