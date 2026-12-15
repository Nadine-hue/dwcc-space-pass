<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EquipmentMovement extends Model
{
    public $timestamps = false;
    protected $fillable = ['request_item_id', 'resource_id', 'actor_id', 'recovery_incident_id', 'type', 'quantity', 'item_condition', 'remarks', 'occurred_at', 'idempotency_key'];
    protected function casts(): array { return ['quantity' => 'integer', 'occurred_at' => 'datetime']; }
    public function requestItem() { return $this->belongsTo(RequestItem::class); }
    public function resource() { return $this->belongsTo(Resource::class); }
    public function actor() { return $this->belongsTo(User::class, 'actor_id'); }
    public function incidents() { return $this->hasMany(EquipmentIncident::class, 'movement_id'); }
    public function recoveryIncident() { return $this->belongsTo(EquipmentIncident::class, 'recovery_incident_id'); }

    public function scopeUnitRecoveries($query)
    {
        return $query->where('type', 'recovery')->whereRaw(
            "CASE WHEN JSON_VALID(remarks) THEN COALESCE(JSON_UNQUOTE(JSON_EXTRACT(remarks, '$.component_only')), 'false') <> 'true' ELSE TRUE END"
        );
    }
}
