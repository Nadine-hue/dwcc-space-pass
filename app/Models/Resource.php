<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Resource extends Model
{
    protected $fillable = [
        'office_id', 'collection_id', 'category_id', 'facility_resource_id', 'kind', 'name', 'code',
        'category', 'total_quantity', 'unavailable_quantity', 'capacity', 'opening_time', 'closing_time',
        'active', 'description', 'recording_method', 'is_set', 'borrow_mode', 'brand', 'model',
        'accountable_person_name', 'date_purchased', 'date_deployed', 'equipment_condition',
        'technical_specifications', 'photo_path',
    ];

    protected function casts(): array
    {
        return [
            'total_quantity' => 'integer',
            'unavailable_quantity' => 'integer',
            'capacity' => 'integer',
            'active' => 'boolean',
            'is_set' => 'boolean',
            'date_purchased' => 'date',
            'date_deployed' => 'date',
            'technical_specifications' => 'array',
        ];
    }

    public function office()
    {
        return $this->belongsTo(Office::class);
    }

    public function collection()
    {
        return $this->belongsTo(Collection::class);
    }

    public function equipmentCategory()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function facilityResource()
    {
        return $this->belongsTo(self::class, 'facility_resource_id');
    }

    public function assignedEquipment()
    {
        return $this->hasMany(self::class, 'facility_resource_id');
    }

    public function serials()
    {
        return $this->hasMany(ResourceSerial::class);
    }

    public function requestItems()
    {
        return $this->hasMany(RequestItem::class);
    }

    public function requests()
    {
        return $this->hasMany(Request::class, 'facility_resource_id');
    }

    public function serviceRequests()
    {
        return $this->hasMany(Request::class, 'service_resource_id');
    }

    public function unavailability()
    {
        return $this->hasMany(ResourceUnavailability::class);
    }

    public function scheduleBlocks()
    {
        return $this->hasMany(ScheduleBlock::class);
    }

    public function setInstances()
    {
        return $this->hasMany(EquipmentSetInstance::class);
    }

    public function propertyCode()
    {
        return $this->hasOne(EquipmentPropertyCode::class);
    }
}
