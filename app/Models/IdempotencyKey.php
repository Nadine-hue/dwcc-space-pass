<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IdempotencyKey extends Model
{
    public $timestamps = false;
    protected $fillable = ['actor_id', 'key', 'action', 'request_id', 'request_hash', 'response_snapshot', 'created_at', 'expires_at'];
    protected function casts(): array { return ['response_snapshot' => 'array', 'created_at' => 'datetime', 'expires_at' => 'datetime']; }
    public function actor() { return $this->belongsTo(User::class, 'actor_id'); }
    public function request() { return $this->belongsTo(Request::class); }
}
