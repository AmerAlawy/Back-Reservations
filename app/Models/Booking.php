<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    protected $fillable = [
        'user_id',
        'shaleh_id',
        'check_in',
        'check_out',
        'guests',
        'status',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function shaleh(): BelongsTo
    {
        return $this->belongsTo(Shaleh::class);
    }
}
