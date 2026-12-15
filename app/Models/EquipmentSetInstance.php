<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EquipmentSetInstance extends Model
{
    protected $fillable = [
        'resource_id', 'set_name', 'serial_number', 'manufacturer_name', 'normalized_serial', 'brand', 'model',
        'accountable_person_name', 'date_purchased', 'date_deployed', 'technical_specifications', 'photo_path',
        'condition', 'active', 'temporary_unavailability_reason', 'temporarily_unavailable_at',
    ];

    protected function casts(): array
    {
        return [
            'active' => 'boolean',
            'date_purchased' => 'date',
            'date_deployed' => 'date',
            'technical_specifications' => 'array',
            'temporarily_unavailable_at' => 'datetime',
        ];
    }

    public function resource()
    {
        return $this->belongsTo(Resource::class);
    }

    public function components()
    {
        return $this->hasMany(EquipmentSetComponent::class, 'set_instance_id');
    }

    public function propertyCode()
    {
        return $this->hasOne(EquipmentPropertyCode::class, 'set_instance_id');
    }
}
