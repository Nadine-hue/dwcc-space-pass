<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['id', 'type', 'notifiable_type', 'notifiable_id', 'data', 'read_at', 'request_id', 'requester_decision_cycle_id', 'delivery_channel', 'delivery_status', 'delivery_error'];
    protected function casts(): array { return ['data' => 'array', 'read_at' => 'datetime']; }
    public function notifiable() { return $this->morphTo(); }
    public function request() { return $this->belongsTo(Request::class); }
    public function requesterDecisionCycle() { return $this->belongsTo(RequesterDecisionCycle::class, 'requester_decision_cycle_id'); }
}
