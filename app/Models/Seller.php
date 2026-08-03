<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Seller extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'store_name',
        'commission_rate',
        'max_listings',
        'is_premium',
        'premium_until',
        'tier',
    ];

    protected $casts = [
        'is_premium' => 'boolean',
        'premium_until' => 'datetime',
        'commission_rate' => 'decimal:2',
    ];

    public function getMaxListingsAttribute(): int
    {
        $tier = $this->tier ?? 'free';

        return match ($tier) {
            'free' => 10,
            'starter' => 25,
            'bronze' => 50,
            'silver', 'premium' => 9999,
            default => 10,
        };
    }

    public function getIsPremiumAttribute(): bool
    {
        $tier = $this->tier ?? 'free';

        return in_array($tier, ['silver', 'premium']);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(Item::class);
    }

    public function payouts(): HasMany
    {
        return $this->hasMany(Payout::class);
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(VendorSubscription::class);
    }
}