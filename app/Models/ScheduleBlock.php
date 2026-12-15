<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScheduleBlock extends Model
{
    protected $fillable = ['resource_id', 'kind', 'starts_at', 'ends_at', 'title', 'reason', 'created_by', 'active'];
    protected function casts(): array { return ['starts_at' => 'datetime', 'ends_at' => 'datetime', 'active' => 'boolean']; }
    public function resource() { return $this->belongsTo(Resource::class); }
    public function creator() { return $this->belongsTo(User::class, 'created_by'); }
}
