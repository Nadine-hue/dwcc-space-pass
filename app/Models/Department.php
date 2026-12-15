<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'code', 'active'];
    protected function casts(): array { return ['active' => 'boolean']; }
    public function users() { return $this->hasMany(User::class); }
    public function requests() { return $this->hasMany(Request::class); }
    public function personnelAssignments() { return $this->hasMany(PersonnelAssignment::class); }
}
