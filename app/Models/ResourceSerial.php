<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResourceSerial extends Model
{
    protected $fillable = [
        'resource_id',
        'serial_number',
        'manufacturer_name',
        'normalized_serial',
        'condition_notes',
        'active',
    ];

    protected function casts(): array
    {
        return ['active' => 'boolean'];
    }

    public function resource()
    {
        return $this->belongsTo(Resource::class);
    }
}
