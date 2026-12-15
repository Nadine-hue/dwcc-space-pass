<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AccountStrike extends Model
{
    protected $fillable = [
        'user_id', 'request_id', 'issued_by', 'strike_number',
        'reason_code', 'reason', 'outcome', 'idempotency_key', 'issued_at',
    ];

    protected function casts(): array
    {
        return [
            'strike_number' => 'integer',
            'issued_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function request()
    {
        return $this->belongsTo(Request::class);
    }

    public function issuer()
    {
        return $this->belongsTo(User::class, 'issued_by');
    }
}
