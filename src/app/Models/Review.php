<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Review extends Model
{
    protected $fillable = [
        'user_id',
        'rental_id',
        'reviewable_type',
        'reviewable_id',
        'rating',
        'comment',
    ];

    /**
     * Mapping reviewable_type ke model class.
     * Nilai valid: 'bike', 'owner', 'user'
     */
    public function reviewable(): MorphTo
    {
        return $this->morphTo()->withDefault();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function rental(): BelongsTo
    {
        return $this->belongsTo(Rental::class);
    }

    protected static function booted()
    {
        static::saved(function ($review) {
            if ($review->reviewable_type === 'user') {
                $user = \App\Models\User::find($review->reviewable_id);
                if ($user) {
                    $avgRating = static::where('reviewable_type', 'user')
                        ->where('reviewable_id', $review->reviewable_id)
                        ->avg('rating');
                    $user->update(['rating' => $avgRating]);
                }
            }
        });

        static::deleted(function ($review) {
            if ($review->reviewable_type === 'user') {
                $user = \App\Models\User::find($review->reviewable_id);
                if ($user) {
                    $avgRating = static::where('reviewable_type', 'user')
                        ->where('reviewable_id', $review->reviewable_id)
                        ->avg('rating') ?? 5.0;
                    $user->update(['rating' => $avgRating]);
                }
            }
        });
    }
}
