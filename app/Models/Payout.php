<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payout extends Model
{
    use HasFactory;

    protected $fillable = [
        'seller_id',
        'rental_id',
        'total_amount',
        'admin_fee',
        'vendor_amount',
        'status',
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
        'admin_fee' => 'decimal:2',
        'vendor_amount' => 'decimal:2',
    ];

    public function seller(): BelongsTo
    {
        return $this->belongsTo(Seller::class);
    }

    public function rental(): BelongsTo
    {
        return $this->belongsTo(Rental::class);
    }
}