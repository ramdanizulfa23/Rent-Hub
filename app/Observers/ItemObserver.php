<?php

namespace App\Observers;

use App\Models\Item;
use App\Models\Rental;

class ItemObserver
{
    public function deleting(Item $item): void
    {
        $activeRental = Rental::where('item_id', $item->id)
            ->whereIn('status', ['pending', 'confirmed'])
            ->exists();

        if ($activeRental) {
            throw new \Illuminate\Database\Eloquent\ModelNotFoundException(
                'Cannot delete item with active rentals.'
            );
        }
    }
}