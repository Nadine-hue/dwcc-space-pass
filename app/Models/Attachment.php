<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attachment extends Model
{
    public $timestamps = false;
    protected $fillable = ['document_version_id', 'uploaded_by', 'disk', 'path', 'original_name', 'detected_mime', 'byte_size', 'sha256', 'created_at'];
    protected $hidden = ['path', 'sha256'];
    protected function casts(): array { return ['byte_size' => 'integer', 'created_at' => 'datetime']; }
    public function documentVersion() { return $this->belongsTo(DocumentVersion::class); }
    public function uploadedBy() { return $this->belongsTo(User::class, 'uploaded_by'); }
    public function signatureVersions() { return $this->hasMany(SignatureVersion::class); }
}
