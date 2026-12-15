<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppealEndorsement extends Model
{
    public $timestamps = false;
    protected $fillable = ['appeal_id', 'stage_number', 'actor_id', 'role_code', 'notes', 'endorsed_at'];
    protected function casts(): array { return ['endorsed_at' => 'datetime']; }
    public function appeal() { return $this->belongsTo(Appeal::class); }
    public function actor() { return $this->belongsTo(User::class, 'actor_id'); }
}
