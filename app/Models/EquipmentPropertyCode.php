<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EquipmentPropertyCode extends Model
{
    protected $fillable = ['code', 'normalized_code', 'resource_id', 'set_instance_id', 'component_id', 'active'];

    protected function casts(): array
    {
        return ['active' => 'boolean'];
    }

    public function resource()
    {
        return $this->belongsTo(Resource::class);
    }

    public function setInstance()
    {
        return $this->belongsTo(EquipmentSetInstance::class, 'set_instance_id');
    }

    public function component()
    {
        return $this->belongsTo(EquipmentSetComponent::class, 'component_id');
    }
}
