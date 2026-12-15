<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResourceUnavailability extends Model
{
    protected $table = 'resource_unavailability';
    protected $fillable = ['resource_id', 'quantity', 'starts_at', 'ends_at', 'reason', 'created_by', 'active'];
    protected function casts(): array { return ['quantity' => 'integer', 'starts_at' => 'datetime', 'ends_at' => 'datetime', 'active' => 'boolean']; }
    public function resource() { return $this->belongsTo(Resource::class); }
    public function createdBy() { return $this->belongsTo(User::class, 'created_by'); }
}
