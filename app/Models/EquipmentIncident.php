<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EquipmentIncident extends Model
{
    public $timestamps = false;
    protected $fillable = ['request_id', 'request_item_id', 'resource_id', 'movement_id', 'reported_by', 'type', 'quantity', 'recovered_quantity', 'details', 'occurred_at', 'resolved_at', 'resolved_by'];
    protected function casts(): array { return ['quantity' => 'integer', 'recovered_quantity' => 'integer', 'occurred_at' => 'datetime', 'resolved_at' => 'datetime']; }
    public function request() { return $this->belongsTo(Request::class); }
    public function requestItem() { return $this->belongsTo(RequestItem::class); }
    public function resource() { return $this->belongsTo(Resource::class); }
    public function movement() { return $this->belongsTo(EquipmentMovement::class); }
    public function reporter() { return $this->belongsTo(User::class, 'reported_by'); }
    public function resolver() { return $this->belongsTo(User::class, 'resolved_by'); }
}
