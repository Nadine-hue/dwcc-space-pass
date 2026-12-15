<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EquipmentSetComponent extends Model
{
    protected $fillable = [
        'set_instance_id', 'component_type', 'serial_number', 'brand', 'model',
        'manufacturer_name', 'normalized_serial', 'property_code',
        'accountable_person_name', 'technical_specifications', 'condition', 'active',
        'date_purchased', 'date_deployed', 'photo_path',
    ];

    protected function casts(): array
    {
        return [
            'technical_specifications' => 'array',
            'active' => 'boolean',
            'date_purchased' => 'date',
            'date_deployed' => 'date',
        ];
    }

    public function setInstance()
    {
        return $this->belongsTo(EquipmentSetInstance::class, 'set_instance_id');
    }

    public function propertyCode()
    {
        return $this->hasOne(EquipmentPropertyCode::class, 'component_id');
    }
}
