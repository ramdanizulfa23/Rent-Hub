<?php

namespace App\Observers;

use App\Models\Rental;
use App\Services\TwilioService;
use Illuminate\Support\Facades\Log;

class RentalObserver
{
    protected TwilioService $twilio;

    public function __construct()
    {
        $this->twilio = new TwilioService();
    }

    public function updated(Rental $rental): void
    {
        $originalStatus = $rental->getOriginal('status');
        $newStatus = $rental->status;

        // Send WhatsApp when rental becomes 'confirmed'
        if ($originalStatus !== 'confirmed' && $newStatus === 'confirmed') {
            $this->sendConfirmationNotifications($rental);
        }
    }

    protected function sendConfirmationNotifications(Rental $rental): void
    {
        try {
            $item = $rental->item;
            $seller = $item?->seller;
            $vendorName = $seller->store_name ?? $seller->user->name ?? 'Vendor';

            $startDate = $rental->start_date?->format('d M Y') ?? '-';
            $endDate = $rental->end_date?->format('d M Y') ?? '-';

            // Message to renter
            $renterPhone = $rental->user->phone ?? null;
            if ($renterPhone) {
                $message = "Pesanan Anda untuk \"{$item->name}\" telah dikonfirmasi oleh {$vendorName}.\n" .
                    "Tanggal: {$startDate} - {$endDate}\nTotal: Rp " . number_format($rental->total_price, 0, ',', '.') . "\nTerima kasih telah menggunakan RentHub.";

                $sent = $this->twilio->sendWhatsApp($renterPhone, $message);
                Log::info('Twilio: sent confirmation to renter', ['rental_id' => $rental->id, 'sent' => $sent]);
            } else {
                Log::info('Twilio: renter has no phone, skipping', ['rental_id' => $rental->id]);
            }

            // Message to vendor (seller contact)
            $vendorPhone = $seller?->user->phone ?? null;
            if ($vendorPhone) {
                $message = "Pesanan baru dikonfirmasi untuk produk \"{$item->name}\".\n" .
                    "Penyewa: {$rental->user->name} ({$rental->user->email})\n" .
                    "Tanggal: {$startDate} - {$endDate}\n" .
                    "Silakan cek panel Anda untuk detail dan pengiriman.";

                $sent = $this->twilio->sendWhatsApp($vendorPhone, $message);
                Log::info('Twilio: sent confirmation to vendor', ['rental_id' => $rental->id, 'sent' => $sent]);
            } else {
                Log::info('Twilio: vendor has no phone, skipping', ['rental_id' => $rental->id]);
            }
        } catch (\Exception $e) {
            Log::error('RentalObserver: failed sending Twilio notifications - ' . $e->getMessage());
        }
    }
}
