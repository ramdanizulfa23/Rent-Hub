<?php

namespace App\Console\Commands;

use App\Models\Item;
use App\Models\Seller;
use Illuminate\Console\Command;

class CheckPremiumStatus extends Command
{
    protected $signature = 'app:check-premium-status';

    protected $description = 'Downgrade expired premium sellers and auto-draft excess items';

    public function handle(): int
    {
        $downgraded = 0;
        $drafted = 0;

        $sellers = Seller::whereNotNull('premium_until')
            ->where('premium_until', '<', now())
            ->get();

        foreach ($sellers as $seller) {
            $seller->update([
                'tier' => 'free',
                'is_premium' => false,
                'max_listings' => 10,
                'premium_until' => null,
            ]);
            $downgraded++;

            $excessItems = Item::where('seller_id', $seller->id)
                ->where('status', 'approved')
                ->where('is_available', true)
                ->skip(10)
                ->get();

            foreach ($excessItems as $item) {
                $item->update(['status' => 'draft']);
                $drafted++;
            }
        }

        if ($downgraded > 0) {
            $this->info("Downgraded {$downgraded} seller(s) and drafted {$drafted} item(s).");
        } else {
            $this->info('No premium sellers to downgrade.');
        }

        return self::SUCCESS;
    }
}