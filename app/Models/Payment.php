<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'phone',
        'amount',
        'status',
        'transaction_id',
        'callback_response',
        'livestock_id',
        'user_id',
    ];

    public function livestock()
    {
        return $this->belongsTo(Livestock::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
