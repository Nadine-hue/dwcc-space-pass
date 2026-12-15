<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentVersion extends Model
{
    public $timestamps = false;
    protected $fillable = ['document_id', 'version_number', 'content_snapshot', 'storage_path', 'content_sha256', 'created_by', 'superseded_at', 'created_at'];
    protected function casts(): array { return ['content_snapshot' => 'array', 'version_number' => 'integer', 'superseded_at' => 'datetime', 'created_at' => 'datetime']; }
    public function document() { return $this->belongsTo(RequestDocument::class, 'document_id'); }
    public function creator() { return $this->belongsTo(User::class, 'created_by'); }
    public function attachments() { return $this->hasMany(Attachment::class); }
    public function approvalDocuments() { return $this->hasMany(ApprovalActionDocument::class); }
}
