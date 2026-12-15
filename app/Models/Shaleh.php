<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Shaleh extends Model
{
   protected $guarded=[]; 
           public function user()
    {
        return $this->belongsTo(User::class);
    }
           public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
        protected function image(): Attribute
    {
        return Attribute::make(
            get: function ($value) {
                if (! $value) {
                    return null;
                }

                if (str_starts_with($value, 'http://') || str_starts_with($value, 'https://')) {
                    return $value;
                }

                $baseUrl = request()->getSchemeAndHttpHost()
                    ?: rtrim(config('app.url'), '/');

                return $baseUrl . '/storage/' . ltrim($value, '/');
            },
        );
    }
}
