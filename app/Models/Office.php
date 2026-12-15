<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Office extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'code', 'manager_role_id', 'parent_office_id', 'active'];
    protected function casts(): array { return ['active' => 'boolean', 'parent_office_id' => 'integer']; }
    public function managerRole() { return $this->belongsTo(Role::class, 'manager_role_id'); }
    public function parentOffice() { return $this->belongsTo(self::class, 'parent_office_id'); }
    public function childOffices() { return $this->hasMany(self::class, 'parent_office_id'); }
    public function users() { return $this->hasMany(User::class); }
    public function resources() { return $this->hasMany(Resource::class); }
}
