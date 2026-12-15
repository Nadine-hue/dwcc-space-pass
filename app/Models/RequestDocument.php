<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RequestDocument extends Model
{
    protected $fillable = ['request_id', 'kind', 'title', 'shared_group_key', 'current_version_id'];
    protected function casts(): array { return ['current_version_id' => 'integer']; }
    public function request() { return $this->belongsTo(Request::class); }
    public function versions() { return $this->hasMany(DocumentVersion::class, 'document_id'); }
    public function currentVersion() { return $this->belongsTo(DocumentVersion::class, 'current_version_id'); }
}
