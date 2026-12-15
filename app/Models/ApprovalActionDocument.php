<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApprovalActionDocument extends Model
{
    public $timestamps = false;
    protected $fillable = ['approval_action_id', 'document_version_id', 'signature_version_id', 'signer_user_id', 'document_sha256', 'signer_name_snapshot', 'signer_role_snapshot', 'signed_at'];
    protected $hidden = ['document_sha256'];
    protected function casts(): array { return ['signed_at' => 'datetime']; }
    public function action() { return $this->belongsTo(ApprovalAction::class, 'approval_action_id'); }
    public function documentVersion() { return $this->belongsTo(DocumentVersion::class); }
    public function signatureVersion() { return $this->belongsTo(SignatureVersion::class); }
    public function signer() { return $this->belongsTo(User::class, 'signer_user_id'); }
}
