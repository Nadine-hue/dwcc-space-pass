<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Collection extends Model
{
    protected $fillable = ['office_id', 'name', 'description', 'active'];

    protected function casts(): array
    {
        return ['active' => 'boolean'];
    }

    public function office()
    {
        return $this->belongsTo(Office::class);
    }

    public function categories()
    {
        return $this->hasMany(Category::class);
    }

    public function resources()
    {
        return $this->hasMany(Resource::class);
    }
}
