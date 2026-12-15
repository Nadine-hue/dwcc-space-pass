<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConditionLog extends Model
{
    protected $fillable = [
        'request_id', 'request_item_id', 'resource_id', 'liable_user_id',
        'logged_by', 'phase', 'condition', 'notes', 'resolved_by',
        'resolution_notes', 'logged_at', 'resolved_at', 'quantity',
    ];

    protected function casts(): array
    {
        return [
            'logged_at' => 'datetime',
            'resolved_at' => 'datetime',
            'quantity' => 'integer',
        ];
    }

    public function request()
    {
        return $this->belongsTo(Request::class);
    }

    public function requestItem()
    {
        return $this->belongsTo(RequestItem::class);
    }

    public function resource()
    {
        return $this->belongsTo(Resource::class);
    }

    public function liableUser()
    {
        return $this->belongsTo(User::class, 'liable_user_id');
    }

    public function logger()
    {
        return $this->belongsTo(User::class, 'logged_by');
    }

    public function resolver()
    {
        return $this->belongsTo(User::class, 'resolved_by');
    }
}
