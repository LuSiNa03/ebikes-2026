<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasAvatar;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements FilamentUser, HasAvatar
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory,HasRoles, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'avatar_url',
        'name',
        'email',
        'password',
        'ktp_image',
        'bio',
        'social_link',
        'profile_photo',
        'address',
        'rating',
        'is_banned',
        'suspended_until',
        'is_approved',
        'user_code',
        'owner_code',
        'latitude',
        'longitude',
        'phone',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'is_banned'         => 'boolean',
            'suspended_until'   => 'datetime',
            'is_approved'       => 'boolean',
            'rating'            => 'float',
            'latitude'          => 'float',
            'longitude'         => 'float',
        ];
    }

    public function getFilamentAvatarUrl(): ?string
    {
        if ($this->avatar_url) {
            return asset('storage/' . $this->avatar_url);
        } else {
            $hash = md5(strtolower(trim($this->email)));

            return 'https://www.gravatar.com/avatar/' . $hash . '?d=mp&r=g&s=250';
        }
    }

    public function canAccessPanel(Panel $panel): bool
    {
        // Akun yang diblokir tidak bisa masuk ke panel manapun
        if ($this->is_banned || ($this->suspended_until && $this->suspended_until->isFuture())) {
            return false;
        }

        if ($panel->getId() === 'admin') {
            return $this->hasRole('super_admin');
        }

        if ($panel->getId() === 'owner') {
            return $this->hasRole('pemilik_rental') && $this->is_approved;
        }

        return true;
    }

    public function bikes()
    {
        return $this->hasMany(Bike::class);
    }

    public function rentals()
    {
        return $this->hasMany(Rental::class);
    }

    public function generateRoleCode(): void
    {
        if ($this->hasRole('user') && !$this->user_code) {
            $count = static::whereNotNull('user_code')->count() + 1;
            $this->update([
                'user_code' => 'USR-' . str_pad((string)$count, 6, '0', STR_PAD_LEFT),
                'owner_code' => null,
            ]);
        } elseif ($this->hasRole('pemilik_rental') && !$this->owner_code) {
            $count = static::whereNotNull('owner_code')->count() + 1;
            $this->update([
                'owner_code' => 'OWN-' . str_pad((string)$count, 6, '0', STR_PAD_LEFT),
                'user_code' => null,
            ]);
        }
    }

    protected static function booted(): void
    {
        static::saved(function (User $user) {
            if (($user->hasRole('user') && !$user->user_code) || ($user->hasRole('pemilik_rental') && !$user->owner_code)) {
                $user->generateRoleCode();
            }
        });
    }

    public function reviews()
    {
        return $this->morphMany(Review::class, 'reviewable');
    }

    public function givenReviews()
    {
        return $this->hasMany(Review::class, 'user_id');
    }
}
