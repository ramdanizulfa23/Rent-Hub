<?php

use App\Http\Controllers\Auth\RegisterController;
use App\Models\Item;
use App\Models\Rental;
use App\Models\Seller;
use App\Services\MidtransService;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

require_once base_path('vendor/midtrans/midtrans-php/Midtrans.php');

Route::get('/', function () {
    $items = Item::with('category', 'seller.user')->get();
    return view('customer.home', compact('items'));
})->name('home');

Route::get('/login', [RegisterController::class, 'showLoginForm'])->name('login');

// Socialite Google OAuth
Route::get('/auth/google', function (Request $request) {
    // store desired role in session (default customer)
    session(['social_role' => $request->query('role', 'customer')]);
    return Socialite::driver('google')->redirect();
})->name('social.redirect');

Route::get('/auth/google/callback', function () {
    $googleUser = Socialite::driver('google')->stateless()->user();
    $email = $googleUser->getEmail();
    $name = $googleUser->getName() ?? $googleUser->getNickname() ?? $email;

    $user = User::where('email', $email)->first();

    if (! $user) {
        $role = session('social_role', 'customer');
        $user = User::create([
            'name' => $name,
            'email' => $email,
            'password' => bcrypt(Str::random(16)),
            'role' => $role,
            'email_verified_at' => now(),
        ]);

        if ($role === 'seller') {
            Seller::create([
                'user_id' => $user->id,
                'store_name' => $user->name . "'s Store",
                'commission_rate' => 0.10,
                'tier' => 'free',
            ]);
        }
    }

    Auth::login($user);

    return redirect()->intended(route('home'));
})->name('social.callback');


Route::post('/login', [RegisterController::class, 'login']);
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);
Route::post('/logout', function () {
    auth()->logout();
    return redirect('/');
})->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::post('/rental/store', function () {
        $data = request()->validate([
            'item_id' => 'required|exists:items,id',
            'days' => 'required|integer|min:1',
            'total_price' => 'required|numeric|min:0',
        ]);

        $item = Item::with('seller.user')->findOrFail($data['item_id']);
        if ($item->stock < 1) {
            return back()->with('error', 'Stok barang habis.');
        }

        session()->put('checkout', [
            'item_id' => $item->id,
            'item_name' => $item->name,
            'item_image' => $item->image,
            'item_description' => $item->description,
            'vendor_name' => $item->seller->store_name ?? $item->seller->user->name ?? 'Vendor',
            'days' => (int) $data['days'],
            'price_per_day' => $item->price_per_day,
            'total_price' => (float) $data['total_price'],
        ]);

        return redirect()->route('checkout');
    })->name('rental.store');

Route::get('/cart', function () {
        $cartItems = App\Models\Cart::where('user_id', auth()->id())->with('item.seller.user', 'item.category')->get();
        return view('customer.cart', compact('cartItems'));
    })->name('cart');

    Route::post('/cart/{item}', function ($itemId) {
        $item = Item::findOrFail($itemId);
        App\Models\Cart::firstOrCreate(
            ['user_id' => auth()->id(), 'item_id' => $itemId],
            ['days' => 1]
        );
        return back()->with('success', 'Ditambahkan ke keranjang');
    })->name('cart.add');

    Route::patch('/cart/{cart}', function ($cartId) {
        $cart = App\Models\Cart::where('user_id', auth()->id())->findOrFail($cartId);
        $days = max(1, (int) request('days'));
        $cart->update(['days' => $days]);
        return back()->with('success', 'Keranjang diperbarui');
    })->name('cart.update');

    Route::delete('/cart/{cart}', function ($cartId) {
        App\Models\Cart::where('user_id', auth()->id())->where('id', $cartId)->delete();
        return back()->with('success', 'Dihapus dari keranjang');
    })->name('cart.remove');

    Route::post('/cart/{cart}/checkout', function ($cartId) {
        $cart = App\Models\Cart::where('user_id', auth()->id())->with('item.seller.user')->findOrFail($cartId);
        $item = $cart->item;
        if ($item->stock < 1) {
            return back()->with('error', 'Stok barang habis.');
        }
        session()->put('checkout', [
            'item_id' => $item->id,
            'item_name' => $item->name,
            'item_image' => $item->image,
            'item_description' => $item->description,
            'vendor_name' => $item->seller->store_name ?? $item->seller->user->name ?? 'Vendor',
            'days' => $cart->days,
            'price_per_day' => $item->price_per_day,
            'total_price' => (float) ($item->price_per_day * $cart->days),
        ]);
        $cart->delete();
        return redirect()->route('checkout');
    })->name('cart.checkout');

    Route::get('/checkout', function () {
        $checkout = session('checkout');
        $snapToken = session('snap_token');
        if (!$checkout && !$snapToken) {
            return redirect('/');
        }
        return view('customer.checkout', compact('checkout', 'snapToken'));
    })->name('checkout');

    Route::post('/checkout/pay', function (MidtransService $midtrans) {
        $checkout = session('checkout');
        if (!$checkout) {
            return redirect('/');
        }

        $item = Item::findOrFail($checkout['item_id']);
        if ($item->stock < 1) {
            return redirect('/')->with('error', 'Stok barang habis.');
        }

        $paymentMethod = request('payment', 'bank_transfer');
        $paymentMethodLabel = match ($paymentMethod) {
            'bank_transfer' => 'Transfer Bank / Virtual Account',
            'e_wallet' => 'E-Wallet (OVO / GoPay / Dana)',
            'credit_card' => 'Kartu Kredit / Debit',
            default => 'Transfer Bank / Virtual Account',
        };

        $rental = Rental::create([
            'user_id' => auth()->id(),
            'item_id' => $checkout['item_id'],
            'total_price' => $checkout['total_price'],
            'status' => 'pending',
            'payment_status' => 'unpaid',
            'start_date' => now(),
            'end_date' => now()->addDays($checkout['days']),
            'payment_method' => $paymentMethod,
        ]);

        $item->decrement('stock');

        session()->forget('checkout');
        session()->put('rental_id', $rental->id);
        session()->put('payment_info', [
            'item_name' => $checkout['item_name'],
            'days' => $checkout['days'],
            'total_price' => $checkout['total_price'],
            'method' => $paymentMethodLabel,
        ]);

        $serverKey = config('services.midtrans.server_key');

        if ($serverKey) {
            $transactionDetails = [
                'order_id' => 'RENT-' . $rental->id . '-' . time(),
                'gross_amount' => (int) ($checkout['total_price'] + ($checkout['total_price'] * 0.05)),
            ];

            $itemDetails = [
                [
                    'id' => $checkout['item_id'],
                    'price' => (int) $checkout['price_per_day'],
                    'quantity' => $checkout['days'],
                    'name' => $checkout['item_name'],
                ],
            ];

            $customerDetails = [
                'first_name' => auth()->user()->name,
                'email' => auth()->user()->email,
            ];

            try {
                $snapToken = $midtrans->createSnapToken([
                    'transaction_details' => $transactionDetails,
                    'item_details' => $itemDetails,
                    'customer_details' => $customerDetails,
                ]);
            } catch (\Exception $e) {
                $snapToken = null;
            }

            session()->put('snap_token', $snapToken);
            return redirect()->route('checkout');
        }

        // Dev mode: auto-complete payment, create payout
        $platformFee = round($checkout['total_price'] * 0.10, 2);
        $vendorAmount = $checkout['total_price'] - $platformFee;

        // Create payout record
        \App\Models\Payout::create([
            'seller_id' => $item->seller_id,
            'rental_id' => $rental->id,
            'total_amount' => $checkout['total_price'],
            'admin_fee' => $platformFee,
            'vendor_amount' => $vendorAmount,
            'status' => 'pending',
        ]);

        $rental->update(['payment_status' => 'paid', 'status' => 'confirmed']);
        
        // Create payment record
        \App\Models\Payment::create([
            'rental_id' => $rental->id,
            'amount' => $checkout['total_price'] + ($checkout['total_price'] * 0.05),
            'status' => 'paid',
            'method' => $paymentMethod,
            'transaction_id' => 'RENT-' . $rental->id . '-' . time(),
            'paid_at' => now(),
        ]);

        return redirect()->route('payment.success', [
            'transaction_id' => 'RENT-' . $rental->id,
            'item' => $checkout['item_name'],
            'duration' => $checkout['days'] . ' Hari',
            'total' => $checkout['total_price'],
            'method' => $paymentMethodLabel,
            'start_date' => now()->format('d M Y'),
            'end_date' => now()->addDays($checkout['days'])->format('d M Y'),
        ]);
    })->name('checkout.pay');

    Route::get('/rental-history', function () {
        $rentals = auth()->user()->rentals()->with('item.seller.user')->latest()->paginate(10);
        return view('customer.rental-history', compact('rentals'));
    })->name('rental.history');

    Route::get('/profile', function () {
        $user = auth()->user();
        $allRentals = $user->rentals()->with('item.seller');
        $totalRentals = (clone $allRentals)->count();
        $completedRentals = (clone $allRentals)->where('status', 'completed')->count();
        $totalSpent = (clone $allRentals)->sum('total_price');
        $activeRentals = (clone $allRentals)->whereIn('status', ['confirmed', 'active'])->latest()->get();
        $recentRentals = (clone $allRentals)->latest()->take(5)->get();
        return view('customer.profile', compact('totalRentals', 'completedRentals', 'totalSpent', 'activeRentals', 'recentRentals'));
    })->name('profile');

    Route::get('/profile/edit', function () {
        return view('customer.profile-edit');
    })->name('profile.edit');

    Route::post('/profile/edit', function () {
        $user = auth()->user();
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:30',
        ];

        if ($user->seller) {
            $rules['store_name'] = 'required|string|max:255';
        }

        $data = request()->validate($rules);

        $user->update(['name' => $data['name'], 'email' => $data['email'], 'phone' => $data['phone'] ?? null]);

        if ($user->seller && isset($data['store_name'])) {
            $user->seller->update(['store_name' => $data['store_name']]);
        }

        return redirect()->route('profile')->with('success', 'Profil berhasil diperbarui.');
    })->name('profile.update');

    Route::get('/payment/success', function () {
        $transactionId = request('transaction_id', '#TRX-2026-0001');
        $itemName = request('item', 'Sony Alpha A7 IV');
        $duration = request('duration', '3 Hari');
        $total = request('total', 1500000);
        $paymentMethod = request('method', 'Credit Card');
        $startDate = request('start_date', now()->format('d M Y'));
        $endDate = request('end_date', now()->addDays(3)->format('d M Y'));

        if (preg_match('/^RENT-(\d+)/', $transactionId, $matches)) {
            $rental = Rental::find($matches[1]);
            if ($rental && $rental->payment_status === 'unpaid') {
                $rental->update(['payment_status' => 'paid', 'status' => 'confirmed']);
            }
        }

        session()->forget(['snap_token', 'rental_id', 'payment_info']);

        return view('customer.payment-success', compact('transactionId', 'itemName', 'duration', 'total', 'paymentMethod', 'startDate', 'endDate'));
    })->name('payment.success');

    // Invoice download (PDF) for rentals
    Route::get('/invoice/{rental}', function ($rentalId) {
        $rental = Rental::with('item.seller.user','user','payment')->findOrFail($rentalId);
        $user = auth()->user();
        // allow renter or the item's seller
        $isSellerOwner = ($user->seller && $user->seller->id === $rental->item->seller_id);
        if ($user->id !== $rental->user_id && ! $isSellerOwner) {
            abort(403);
        }
        $data = ['rental' => $rental];
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('customer.invoice', $data);
        return $pdf->download('invoice-RENT-' . $rental->id . '.pdf');
    })->name('invoice.download');

});

Route::get('/pricing', function () {
    $snapToken = session('snap_token');
    session()->forget('snap_token');

    $tier = request('tier');
    $upgradeType = request('upgrade');

    if ($upgradeType === 'success' && $tier) {
        $tierNames = ['starter' => 'Starter', 'bronze' => 'Bronze', 'silver' => 'Silver', 'premium' => 'Premium'];
        $tierName = $tierNames[$tier] ?? 'Pro';
        session()->flash('upgrade_success', 'Selamat! Akun Anda telah di-upgrade ke ' . $tierName . '. Nikmati fitur baru Anda!');
    } elseif ($upgradeType === 'pending') {
        session()->flash('upgrade_success', 'Pembayaran sedang diproses. Status akan diperbarui secara otomatis.');
    } elseif ($upgradeType === 'error') {
        session()->flash('error', 'Pembayaran gagal. Silakan coba lagi.');
    }

    return view('customer.pricing', compact('snapToken'));
})->name('pricing');

$tierPlans = [
    'starter' => ['monthly' => 49000, 'yearly' => 470000, 'label' => 'Starter'],
    'bronze' => ['monthly' => 99000, 'yearly' => 950000, 'label' => 'Bronze'],
    'silver' => ['monthly' => 199000, 'yearly' => 1910000, 'label' => 'Silver'],
    'premium' => ['monthly' => 399000, 'yearly' => 3830000, 'label' => 'Premium'],
];

foreach ($tierPlans as $tier => $plan) {
    Route::middleware(['auth'])->post('/upgrade/' . $tier, function (MidtransService $midtrans) use ($tier, $plan) {
        $user = auth()->user();
        $seller = $user->seller;

        if (!$seller) {
            return back()->with('error', 'Anda harus memiliki toko vendor terlebih dahulu.');
        }

        $subscription = App\Models\VendorSubscription::create([
            'seller_id' => $seller->id,
            'plan' => $tier,
            'amount' => $plan['monthly'],
            'status' => 'pending',
        ]);

        $orderId = 'UPGRADE-' . $subscription->id . '-' . time();
        $subscription->update(['midtrans_order_id' => $orderId]);

        $serverKey = config('services.midtrans.server_key');

        if ($serverKey) {
            $transactionDetails = [
                'order_id' => $orderId,
                'gross_amount' => $plan['monthly'],
            ];

            $itemDetails = [
                [
                    'id' => strtoupper($tier) . '-PLAN',
                    'price' => $plan['monthly'],
                    'quantity' => 1,
                    'name' => 'RentHub ' . $plan['label'] . ' Plan - 1 Month',
                ],
            ];

            $customerDetails = [
                'first_name' => $user->name,
                'email' => $user->email,
            ];

            try {
                $snapToken = $midtrans->createSnapToken([
                    'transaction_details' => $transactionDetails,
                    'item_details' => $itemDetails,
                    'customer_details' => $customerDetails,
                ]);
                session()->put('snap_token', $snapToken);
                return redirect()->route('pricing');
            } catch (\Exception $e) {
                $subscription->update(['status' => 'failed']);
                return back()->with('error', 'Gagal memproses pembayaran: ' . $e->getMessage());
            }
        }

        // Dev mode: skip Midtrans
        $subscription->update(['status' => 'active', 'start_at' => now(), 'end_at' => now()->addMonth()]);
        activateTier($seller->id, $tier);
        return redirect('/pricing?tier=' . $tier . '&upgrade=success');
    })->name('upgrade.' . $tier);

    Route::middleware(['auth'])->post('/upgrade/' . $tier . '-yearly', function (MidtransService $midtrans) use ($tier, $plan) {
        $user = auth()->user();
        $seller = $user->seller;

        if (!$seller) {
            return back()->with('error', 'Anda harus memiliki toko vendor terlebih dahulu.');
        }

        $subscription = App\Models\VendorSubscription::create([
            'seller_id' => $seller->id,
            'plan' => $tier . '_yearly',
            'amount' => $plan['yearly'],
            'status' => 'pending',
        ]);

        $orderId = 'UPGRADE-' . $subscription->id . '-' . time();
        $subscription->update(['midtrans_order_id' => $orderId]);

        $serverKey = config('services.midtrans.server_key');

        if ($serverKey) {
            $transactionDetails = [
                'order_id' => $orderId,
                'gross_amount' => $plan['yearly'],
            ];

            $itemDetails = [
                [
                    'id' => strtoupper($tier) . '-PLAN-YEARLY',
                    'price' => $plan['yearly'],
                    'quantity' => 1,
                    'name' => 'RentHub ' . $plan['label'] . ' Plan - 1 Year',
                ],
            ];

            $customerDetails = [
                'first_name' => $user->name,
                'email' => $user->email,
            ];

            try {
                $snapToken = $midtrans->createSnapToken([
                    'transaction_details' => $transactionDetails,
                    'item_details' => $itemDetails,
                    'customer_details' => $customerDetails,
                ]);
                session()->put('snap_token', $snapToken);
                return redirect()->route('pricing');
            } catch (\Exception $e) {
                $subscription->update(['status' => 'failed']);
                return back()->with('error', 'Gagal memproses pembayaran: ' . $e->getMessage());
            }
        }

        // Dev mode: skip Midtrans
        $subscription->update(['status' => 'active', 'start_at' => now(), 'end_at' => now()->addYear()]);
        activateTier($seller->id, $tier);
        return redirect('/pricing?tier=' . $tier . '&upgrade=success');
    })->name('upgrade.' . $tier . '.yearly');
}

if (!function_exists('activateTier')) {
function activateTier($sellerId, $tier, $isYearly = false) {
    $tierConfig = [
        'free' => ['is_premium' => false, 'max_listings' => 10],
        'starter' => ['is_premium' => false, 'max_listings' => 25],
        'bronze' => ['is_premium' => false, 'max_listings' => 50],
        'silver' => ['is_premium' => true, 'max_listings' => 9999],
        'premium' => ['is_premium' => true, 'max_listings' => 9999],
    ];

    $config = $tierConfig[$tier] ?? $tierConfig['free'];
    $premiumUntil = null;
    if ($config['is_premium']) {
        $premiumUntil = $isYearly ? now()->addYear() : now()->addMonth();
    }

    Seller::where('id', $sellerId)->update([
        'tier' => $tier,
        'is_premium' => $config['is_premium'],
        'max_listings' => $config['max_listings'],
        'premium_until' => $premiumUntil,
    ]);
}
}

Route::middleware(['auth'])->post('/upgrade/confirm', function () {
    $seller = auth()->user()->seller;
    if (!$seller) {
        return redirect('/profile')->with('error', 'Anda harus memiliki toko vendor.');
    }

    $subscription = App\Models\VendorSubscription::where('seller_id', $seller->id)
        ->where('status', 'pending')
        ->latest()
        ->first();

    if (!$subscription) {
        return redirect('/profile')->with('error', 'Tidak ada transaksi yang ditemukan.');
    }

    $serverKey = config('services.midtrans.server_key');
    if ($serverKey && $subscription->midtrans_order_id) {
        try {
            \Midtrans\Config::$serverKey = $serverKey;
            \Midtrans\Config::$isProduction = config('services.midtrans.is_production', false);
            $status = \Midtrans\Transaction::status($subscription->midtrans_order_id);
            $transactionStatus = $status->transaction_status ?? null;

            if (!in_array($transactionStatus, ['capture', 'settlement'])) {
                return redirect('/profile')->with('error', 'Pembayaran belum berhasil. Status: ' . ($transactionStatus ?? 'unknown'));
            }
        } catch (\Exception $e) {
            return redirect('/profile')->with('error', 'Gagal memverifikasi pembayaran.');
        }
    }

    $tier = $subscription->plan;
    $isYearly = str_contains($tier, '_yearly');
    $baseTier = str_replace('_yearly', '', $tier);
    $duration = $isYearly ? now()->addYear() : now()->addMonth();

    $subscription->update(['status' => 'active', 'start_at' => now(), 'end_at' => $duration]);
    activateTier($seller->id, $baseTier, $isYearly);

    $tierNames = ['starter' => 'Starter', 'bronze' => 'Bronze', 'silver' => 'Silver', 'premium' => 'Premium'];
    $tierName = $tierNames[$baseTier] ?? 'Pro';

    return redirect('/profile')->with('upgrade_success', 'Selamat! Akun Anda telah di-upgrade ke ' . $tierName . '. Nikmati fitur baru Anda!');
})->name('upgrade.confirm');

Route::post('/midtrans/notification', function () {
    $notif = new \Midtrans\Notification();
    $transactionStatus = $notif->transaction_status;
    $orderId = $notif->order_id;

    if (preg_match('/^RENT-(\d+)/', $orderId, $matches)) {
        $rental = Rental::find($matches[1]);
        if ($rental) {
            match ($transactionStatus) {
                'capture', 'settlement' => $rental->update(['payment_status' => 'paid', 'status' => 'confirmed']),
                'pending' => $rental->update(['payment_status' => 'unpaid', 'status' => 'pending']),
                'deny', 'expire', 'cancel' => $rental->update(['payment_status' => 'failed', 'status' => 'cancelled']),
                default => null,
            };
        }
    }

    if (preg_match('/^UPGRADE-(\d+)/', $orderId, $matches)) {
        $subscription = App\Models\VendorSubscription::find($matches[1]);
        if ($subscription) {
            $seller = $subscription->seller;
            $tier = $subscription->plan;
            $isYearly = str_contains($tier, '_yearly');
            $baseTier = str_replace('_yearly', '', $tier);

            match ($transactionStatus) {
                'capture', 'settlement' => (function () use ($subscription, $seller, $baseTier, $isYearly) {
                    $duration = $isYearly ? now()->addYear() : now()->addMonth();
                    $subscription->update(['status' => 'active', 'start_at' => now(), 'end_at' => $duration]);
                    activateTier($seller->id, $baseTier, $isYearly);
                })(),
                'pending' => $subscription->update(['status' => 'pending']),
                'deny', 'expire', 'cancel' => $subscription->update(['status' => 'failed']),
                default => null,
            };
        }
    }

    return response('OK', 200);
})->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class);