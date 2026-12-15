<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = ['user_id', 'scope', 'owner_key', 'key', 'value', 'updated_by'];
    protected function casts(): array { return ['value' => 'array']; }
    public function user() { return $this->belongsTo(User::class); }
    public function updatedBy() { return $this->belongsTo(User::class, 'updated_by'); }
}
