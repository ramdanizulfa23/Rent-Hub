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

        if (!$seller) {
            Notification::make()
                ->title('Tidak Ada Toko')
                ->body('Anda harus memiliki toko vendor terlebih dahulu.')
                ->danger()
                ->send();
            $this->halt();
            return;
        }

        $tier = $seller->tier ?? 'free';
        $maxListings = match ($tier) {
            'free' => 10,
            'starter' => 25,
            'bronze' => 50,
            'silver', 'premium' => 9999,
            default => 10,
        };

        if ($seller->items()->count() >= $maxListings) {
            Notification::make()
                ->title('Quota Penuh!')
                ->body('Anda telah mencapai batas ' . $maxListings . ' barang untuk paket ' . ucfirst($tier) . '. Upgrade paket Anda untuk menambah barang.')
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
