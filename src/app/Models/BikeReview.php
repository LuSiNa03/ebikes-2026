<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BikeReview extends Model
{
    protected $fillable = [
        'bike_id',
        'user_id',
        'rating',
        'comment',
        'is_visible',
    ];

    public function bike(): BelongsTo
    {
        return $this->belongsTo(Bike::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
