<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Rental extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'bike_id',
        'start_time',
        'end_time',
        'duration',
        'total_price',
        'penalty_price',
        'status',
        'notification_sent',
        'return_proof_image',
        'selfie_photo',
        'loc_latitude',
        'loc_longitude',
        'platform_fee',
        'late_fee',
        'owner_share',
        'platform_share',
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'notification_sent' => 'boolean',
        'loc_latitude' => 'float',
        'loc_longitude' => 'float',
        'platform_fee' => 'float',
        'late_fee' => 'float',
        'owner_share' => 'float',
        'platform_share' => 'float',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function bike(): BelongsTo
    {
        return $this->belongsTo(Bike::class);
    }

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
}
