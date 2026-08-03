<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VendorSubscription extends Model
{
    use HasFactory;

    protected $fillable = [
        'seller_id',
        'plan',
        'midtrans_order_id',
        'amount',
        'status',
        'start_at',
        'end_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'start_at' => 'datetime',
        'end_at' => 'datetime',
    ];

    public function seller(): BelongsTo
    {
        return $this->belongsTo(Seller::class);
    }

    public function getTierAttribute(): string
    {
        $plan = $this->plan;

        return match (true) {
            str_contains($plan, 'premium') => 'premium',
            str_contains($plan, 'silver') => 'silver',
            str_contains($plan, 'bronze') => 'bronze',
            str_contains($plan, 'starter') => 'starter',
            default => 'free',
        };
    }
}