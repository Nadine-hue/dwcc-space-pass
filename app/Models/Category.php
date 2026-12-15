<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['collection_id', 'name', 'active'];

    protected function casts(): array
    {
        return ['active' => 'boolean'];
    }

    public function collection()
    {
        return $this->belongsTo(Collection::class);
    }

    public function resources()
    {
        return $this->hasMany(Resource::class);
    }
}
