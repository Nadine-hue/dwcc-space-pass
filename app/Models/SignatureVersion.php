<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SignatureVersion extends Model
{
    public $timestamps = false;
    protected $fillable = ['user_id', 'attachment_id', 'version_number', 'sha256', 'active', 'uploaded_at', 'superseded_at'];
    protected $hidden = ['sha256'];
    protected function casts(): array { return ['version_number' => 'integer', 'active' => 'boolean', 'uploaded_at' => 'datetime', 'superseded_at' => 'datetime']; }
    public function user() { return $this->belongsTo(User::class); }
    public function attachment() { return $this->belongsTo(Attachment::class); }
}
