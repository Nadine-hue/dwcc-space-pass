<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RequestItem extends Model
{
    protected $fillable = ['request_id', 'resource_id', 'requested_quantity', 'released_quantity', 'returned_quantity', 'lost_quantity', 'latest_condition', 'fulfillment_status', 'excluded_at', 'excluded_by_item_decision_id'];
    protected function casts(): array { return ['requested_quantity' => 'integer', 'released_quantity' => 'integer', 'returned_quantity' => 'integer', 'lost_quantity' => 'integer']; }
    public function request() { return $this->belongsTo(Request::class); }
    public function resource() { return $this->belongsTo(Resource::class); }
    public function movements() { return $this->hasMany(EquipmentMovement::class); }
    public function incidents() { return $this->hasMany(EquipmentIncident::class); }
    public function conditionLogs() { return $this->hasMany(ConditionLog::class); }
    public function decisions() { return $this->hasMany(RequestItemDecision::class); }
    public function exclusionDecision() { return $this->belongsTo(RequestItemDecision::class, 'excluded_by_item_decision_id'); }
}
