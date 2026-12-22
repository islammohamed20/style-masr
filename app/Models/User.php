<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasApiTokens;

    protected $attributes = ['has_password' => true];

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'is_admin',
        'is_active',
        'phone',
        'two_factor_secret',
        'two_factor_enabled',
        'admin_session_id',
        'notify_email',
        'notify_whatsapp',
        'notification_preferences_set',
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
            'phone_verified_at' => 'datetime',
            'password' => 'hashed',
            'has_password' => 'boolean',
            'is_admin' => 'boolean',
            'is_active' => 'boolean',
            'notify_email' => 'boolean',
            'notify_whatsapp' => 'boolean',
            'notification_preferences_set' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        // Choosing a password by any route (profile, reset link, admin) ends the "no password yet" state.
        static::updating(function (User $user) {
            if ($user->isDirty('password') && !$user->isDirty('has_password') && !$user->has_password) {
                $user->has_password = true;
            }
        });
    }

    /**
     * Customers who checked out with an email code are invited to choose a
     * password once they come back for another order.
     */
    public function shouldSuggestPassword(): bool
    {
        return !$this->has_password && !$this->is_admin && $this->orders()->count() > 1;
    }

    public function isAdmin(): bool
    {
        return (bool) $this->is_admin;
    }

    // Relationships
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function addresses(): HasMany
    {
        return $this->hasMany(Address::class);
    }

    public function wishlists(): HasMany
    {
        return $this->hasMany(Wishlist::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(ProductReview::class);
    }

    public function carts(): HasMany
    {
        return $this->hasMany(Cart::class);
    }

    public function couponUsages(): HasMany
    {
        return $this->hasMany(CouponUsage::class);
    }

    public function passkeys(): HasMany
    {
        return $this->hasMany(Passkey::class);
    }
}
