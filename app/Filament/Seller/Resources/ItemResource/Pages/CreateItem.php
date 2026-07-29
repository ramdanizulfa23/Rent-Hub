<?php

namespace App\Filament\Seller\Resources\ItemResource\Pages;

use App\Filament\Seller\Resources\ItemResource;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateItem extends CreateRecord
{
    protected static string $resource = ItemResource::class;

    protected function beforeCreate(): void
    {
        $seller = Auth::user()->seller;

        if (!$seller || $seller->items()->count() >= $seller->max_listings) {
            Notification::make()
                ->title('Quota Penuh!')
                ->body('Upgrade ke Pro untuk menambah barang tanpa batas.')
                ->danger()
                ->send();
            $this->halt();
        }
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $seller = Auth::user()->seller;
        $data["seller_id"] = $seller ? $seller->id : null;
        return $data;
    }
}
