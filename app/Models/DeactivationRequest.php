<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeactivationRequest extends Model
{
    protected $fillable = [
        'user_id', 'proof_attachment_id', 'reason', 'status',
        'reviewed_by', 'review_notes', 'reviewed_at', 'deactivated_at',
        'history_sent_at',
    ];

    protected function casts(): array
    {
        return [
            'reviewed_at' => 'datetime',
            'deactivated_at' => 'datetime',
            'history_sent_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function proofAttachment()
    {
        return $this->belongsTo(Attachment::class, 'proof_attachment_id');
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
