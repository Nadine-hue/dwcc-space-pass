<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EquipmentSerialNumber extends Model
{
    protected $fillable = [
        'serial_number',
        'normalized_serial',
        'manufacturer_key',
        'resource_serial_id', 'set_instance_id',
        'component_id',
        'active',
    ];

    protected function casts(): array
    {
        return ['active' => 'boolean'];
    }
}
