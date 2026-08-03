<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Item;
use App\Models\Seller;
use App\Models\User;
use Illuminate\Database\Seeder;

class VendorSeeder extends Seeder
{
    public function run(): void
    {
        // Vendor 1 — premium tier
        $vendor1 = User::where('email', 'vendor@renthub.com')->first();
        if ($vendor1 && $vendor1->seller) {
            $vendor1->seller->update([
                'tier' => 'premium',
                'is_premium' => true,
                'max_listings' => 9999,
                'premium_until' => now()->addYear(),
            ]);
        }

        // Vendor 2 — free account
        $vendor2User = User::firstOrCreate(
            ['email' => 'vendor2@renthub.com'],
            [
                'name' => 'Vendor 2',
                'password' => bcrypt('password'),
                'role' => 'seller',
                'email_verified_at' => now(),
            ]
        );

        $vendor2 = Seller::firstOrCreate(
            ['user_id' => $vendor2User->id],
            [
                'store_name' => 'Toko Vendor Dua',
                'commission_rate' => 0.10,
                'tier' => 'free',
                'max_listings' => 10,
                'is_premium' => false,
            ]
        );
                'role' => 'seller',
                'email_verified_at' => now(),
            ]
        );

        $vendor2 = Seller::firstOrCreate(
            ['user_id' => $vendor2User->id],
            [
                'store_name' => 'Toko Vendor Dua',
                'commission_rate' => 0.10,
                'max_listings' => 10,
                'is_premium' => false,
            ]
        );

        $categories = Category::pluck('id')->toArray();

        // 10 items for vendor 1
        $items1 = [
            ['name' => 'Kamera Sony A7R IV', 'category_id' => 2, 'price_per_day' => 500000, 'description' => 'Kamera full-frame mirrorless 61MP.'],
            ['name' => 'Headphones Bose 700', 'category_id' => 1, 'price_per_day' => 150000, 'description' => 'Headphone noise-canceling premium.'],
            ['name' => 'Tenda Camping 4 Orang', 'category_id' => 3, 'price_per_day' => 100000, 'description' => 'Tenda dome tahan air untuk 4 orang.'],
            ['name' => 'Motor Listrik Modern', 'category_id' => 5, 'price_per_day' => 200000, 'description' => 'Motor listrik ramah lingkungan.'],
            ['name' => 'Sound System Portable', 'category_id' => 4, 'price_per_day' => 350000, 'description' => 'Sound system portable dengan mic.'],
            ['name' => 'Laptop MacBook Pro 14"', 'category_id' => 1, 'price_per_day' => 250000, 'description' => 'Laptop M3 Pro untuk produktivitas.'],
            ['name' => 'Sepeda Gun', 'category_id' => 5, 'price_per_day' => 120000, 'description' => 'Sepeda gun 26 inch 21 speed.'],
            ['name' => 'Drone DJI Mini 4', 'category_id' => 2, 'price_per_day' => 300000, 'description' => 'Drone kompak dengan kamera 4K.'],
            ['name' => 'Kompor Portable', 'category_id' => 3, 'price_per_day' => 50000, 'description' => 'Kompor camping lipat ringan.'],
            ['name' => 'Mic Wireless Shure', 'category_id' => 4, 'price_per_day' => 175000, 'description' => 'Mic wireless profesional.'],
        ];

        // 10 items for vendor 2
        $items2 = [
            ['name' => 'PlayStation 5', 'category_id' => 1, 'price_per_day' => 150000, 'description' => 'Console gaming generasi terbaru.'],
            ['name' => 'GoPro Hero 12', 'category_id' => 2, 'price_per_day' => 100000, 'description' => 'Action cam waterproof 5.3K.'],
            ['name' => 'Sleeping Bag Double', 'category_id' => 3, 'price_per_day' => 75000, 'description' => 'Sleeping bag ekspedisi untuk 2 orang.'],
            ['name' => 'Proyektor LED', 'category_id' => 4, 'price_per_day' => 200000, 'description' => 'Proyektor portable full HD.'],
            ['name' => 'Skuter Listrik', 'category_id' => 5, 'price_per_day' => 80000, 'description' => 'Skuter listrik lipat 25km range.'],
            ['name' => 'Kamera Instax Mini 12', 'category_id' => 2, 'price_per_day' => 75000, 'description' => 'Kamera instan polaroid.'],
            ['name' => 'Tenda Family 6 Orang', 'category_id' => 3, 'price_per_day' => 150000, 'description' => 'Tenda besar untuk keluarga.'],
            ['name' => 'Speaker JBL Charge 5', 'category_id' => 1, 'price_per_day' => 60000, 'description' => 'Speaker bluetooth waterproof.'],
            ['name' => 'Mesin Fogging', 'category_id' => 4, 'price_per_day' => 250000, 'description' => 'Mesin fogging disinfektan.'],
            ['name' => 'Ban Pelampung', 'category_id' => 3, 'price_per_day' => 40000, 'description' => 'Ban pelampung besar untuk kolam.'],
        ];

        $seller1Id = $vendor1->seller->id;
        $seller2Id = $vendor2->id;

        foreach ($items1 as $i => $data) {
            Item::firstOrCreate(
                ['seller_id' => $seller1Id, 'name' => $data['name']],
                [
                    'category_id' => $data['category_id'],
                    'description' => $data['description'],
                    'price_per_day' => $data['price_per_day'],
                    'stock' => rand(1, 5),
                    'status' => 'approved',
                    'is_approved' => true,
                ]
            );
        }

        foreach ($items2 as $i => $data) {
            Item::firstOrCreate(
                ['seller_id' => $seller2Id, 'name' => $data['name']],
                [
                    'category_id' => $data['category_id'],
                    'description' => $data['description'],
                    'price_per_day' => $data['price_per_day'],
                    'stock' => rand(1, 5),
                    'status' => 'approved',
                    'is_approved' => true,
                ]
            );
        }

        $this->command->info('Vendor seeded: vendor1=premium(9999), vendor2=free(10), 10 items each.');
    }
}
