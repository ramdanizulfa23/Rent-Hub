<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Item;
use App\Models\Seller;
use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Role::create(['name' => 'admin', 'guard_name' => 'web']);
        Role::create(['name' => 'seller', 'guard_name' => 'web']);
        Role::create(['name' => 'customer', 'guard_name' => 'web']);

        $admin = User::factory()->create([
            'name' => 'Admin RentHub',
            'email' => 'admin@renthub.com',
            'role' => 'admin',
            'password' => bcrypt('password'),
        ]);
        $admin->assignRole('admin');

        $vendor = User::factory()->create([
            'name' => 'Vendor Sample',
            'email' => 'vendor@renthub.com',
            'role' => 'seller',
            'password' => bcrypt('password'),
        ]);
        $vendor->assignRole('seller');

        $customer = User::factory()->create([
            'name' => 'Customer Sample',
            'email' => 'customer@renthub.com',
            'role' => 'customer',
            'password' => bcrypt('password'),
        ]);
        $customer->assignRole('customer');

        $sellerProfile = Seller::create([
            'user_id' => $vendor->id,
            'store_name' => 'Toko Vendor Sample',
            'commission_rate' => 0.10,
        ]);

        $categories = [
            ['name' => 'Elektronik', 'slug' => 'elektronik', 'icon' => 'devices'],
            ['name' => 'Kamera', 'slug' => 'kamera', 'icon' => 'photo_camera'],
            ['name' => 'Camping', 'slug' => 'camping', 'icon' => 'swipe_left_alt'],
            ['name' => 'Alat Pesta', 'slug' => 'alat-pesta', 'icon' => 'celebration'],
            ['name' => 'Kendaraan', 'slug' => 'kendaraan', 'icon' => 'directions_car'],
        ];

        foreach ($categories as $cat) {
            Category::create($cat);
        }

        $items = [
            ['seller_id' => $sellerProfile->id, 'category_id' => 2, 'name' => 'Kamera Sony A7R IV', 'description' => 'Kamera full-frame mirrorless dengan resolusi 61MP, ideal untuk fotografi profesional dan videografi kualitas tinggi.', 'price_per_day' => 500000, 'stock' => 2, 'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDq5xfDwjXHMz5GhRTpmh3yVhxonpIbl3c7lYdmJrIwpwRWKhaC1PVoO-3DviLM7wCJadOURT33aP1h9DyK7FCtWhcwV9bs6EpPm_tivpFKUG5rAmENm9PRSvSK4etuJGgAOZqWQvgaiv1b8CQ9RVrLzZkObBzrsdOV2F1wpc28rXVlbPqjiFLol9bzTnIPPI_J0vEQkrCX7mYXIzA8-eaNKilxF8eRZy-KnPpa_-WiRunfsEB-CMAfa4Drlams5LwMObDkBGJBLYE'],
            ['seller_id' => $sellerProfile->id, 'category_id' => 1, 'name' => 'Headphones Bose 700', 'description' => 'Headphone noise-canceling premium dengan suara jernih dan kenyamanan luar biasa.', 'price_per_day' => 150000, 'stock' => 3, 'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuA4tIs3_bkJQ6dzef7QBAViRE14r2liQboHkgEEhtmmibNbkVm3ZB6lki9zbp47yLB0kuSOEl50Gn5S-qeQ0lp0C8Ijf9ugnSFBP0-B24YzV5pUCmQUMZ_NSBAvoZ73z0ODs7JYBHv0zcoBG0-cy2Y3sXT1EygackHSQOCTK6P_MxA2doiOiM8QbcxiyTPPut0X_4f0CJNjCCWCYt6niy-iZrRgPII7-jeNWEqY7dneIkaEoJfswWVZMgjn03WIM_6jpFplfrBqdRY'],
            ['seller_id' => $sellerProfile->id, 'category_id' => 3, 'name' => 'Tenda Camping 4 Orang', 'description' => 'Tenda dome berkualitas untuk 4 orang, tahan air dan mudah dipasang.', 'price_per_day' => 100000, 'stock' => 5, 'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuBtw6Y53be72YOH7Hjv_b_TSWRkcnptM5ydNiKEKn0fFayymfy0AP7wegIgnOexpToQkk-TpbHgejkxjIIsUXO-coQO0E357eu-92sK40zMCyVU1BSSs1FqZQ1OQCX49isV8NP2aIGjwW_NusMk8JBdWHhk-GBCfcNxcIiwBMxnwW9ECeu_ZUiqdqOPiC7u-KYvqcH0YfXieujNv6MWhMZTUHJ6fCcV_3eO3yGRk1SaaxK7RbmpLvy_UrHIKGbmV0A85a8uvZ8fdNU'],
            ['seller_id' => $sellerProfile->id, 'category_id' => 5, 'name' => 'Motor Listrik Modern', 'description' => 'Motor listrik ramah lingkungan dengan desain futuristik. Hemat biaya dan nyaman.', 'price_per_day' => 200000, 'stock' => 2, 'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuABLzINaULEe0L26WYyw5wTG9KgseQyE0S_qGHC1o8GQAG3bbC6Q3PUomStsJXoTTNQuNzQ-pcoNJ7-KhRKDE7FMO_Vjk7vHfBJ_PnM3dtCkthsmq9MOPbdMBfAN2-SDEXm6IjFpnVcmT0z7al9sacWgo54PAcXmOCzdcSf9lBZJ5vILDuUhxGGVPvQ7AHkK_nzv_TQ61oj3efOkHcVMIi-9ikF3MIWXJxX5-Y5TeeMDKKABr23Rs4DChJMwwGsWP0FP_MtYtmH7_0'],
            ['seller_id' => $sellerProfile->id, 'category_id' => 4, 'name' => 'Sound System Portable', 'description' => 'Sound system portable lengkap dengan mic, cocok untuk acara pesta dan gathering.', 'price_per_day' => 350000, 'stock' => 2, 'image' => 'https://placehold.co/400x300?text=Sound+System'],
        ];

        foreach ($items as $item) {
            Item::create($item + ['status' => 'approved', 'is_approved' => true]);
        }
    }
}