<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'code'];
    public function users() { return $this->hasMany(User::class); }
    public function personnelAssignments() { return $this->hasMany(PersonnelAssignment::class); }
    public function managerOffices() { return $this->hasMany(Office::class, 'manager_role_id'); }
}
