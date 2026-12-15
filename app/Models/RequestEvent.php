<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RequestEvent extends Model
{
    public $timestamps = false;
    protected $fillable = ['request_id', 'actor_id', 'event_type', 'from_status', 'to_status', 'details', 'occurred_at'];
    protected function casts(): array { return ['details' => 'array', 'occurred_at' => 'datetime']; }
    public function request() { return $this->belongsTo(Request::class); }
    public function actor() { return $this->belongsTo(User::class, 'actor_id'); }
}
