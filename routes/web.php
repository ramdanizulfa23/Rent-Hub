<?php

use App\Http\Controllers\Auth\RegisterController;
use App\Models\Item;
use App\Models\Rental;
use App\Models\Seller;
use App\Services\MidtransService;
use Illuminate\Support\Facades\Route;

require_once base_path('vendor/midtrans/midtrans-php/Midtrans.php');

Route::get('/', function () {
    $items = Item::with('category', 'seller.user')->get();
    return view('customer.home', compact('items'));
})->name('home');

Route::get('/login', [RegisterController::class, 'showLoginForm'])->name('login');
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

        $rental = Rental::create([
            'user_id' => auth()->id(),
            'item_id' => $checkout['item_id'],
            'total_price' => $checkout['total_price'],
            'status' => 'pending',
            'payment_status' => 'unpaid',
            'start_date' => now(),
            'end_date' => now()->addDays($checkout['days']),
        ]);

        $item->decrement('stock');

        session()->forget('checkout');
        session()->put('rental_id', $rental->id);
        session()->put('payment_info', [
            'item_name' => $checkout['item_name'],
            'days' => $checkout['days'],
            'total_price' => $checkout['total_price'],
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

        $rental->update(['payment_status' => 'paid', 'status' => 'confirmed']);
        return redirect()->route('payment.success', [
            'transaction_id' => 'RENT-' . $rental->id,
            'item' => $checkout['item_name'],
            'duration' => $checkout['days'] . ' Hari',
            'total' => $checkout['total_price'],
            'method' => 'Transfer Bank',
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
        ];

        if ($user->seller) {
            $rules['store_name'] = 'required|string|max:255';
        }

        $data = request()->validate($rules);

        $user->update(['name' => $data['name'], 'email' => $data['email']]);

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

        if (preg_match('/^RENT-(\d+)/', $transactionId, $matches)) {
            $rental = Rental::find($matches[1]);
            if ($rental && $rental->payment_status === 'unpaid') {
                $rental->update(['payment_status' => 'paid', 'status' => 'confirmed']);
            }
        }

        session()->forget(['snap_token', 'rental_id', 'payment_info']);

        return view('customer.payment-success', compact('transactionId', 'itemName', 'duration', 'total', 'paymentMethod'));
    })->name('payment.success');
});

Route::get('/pricing', function () {
    $snapToken = session('snap_token');
    session()->forget('snap_token');

    if (request('upgrade') === 'success') {
        session()->flash('upgrade_success', 'Selamat! Akun Anda telah di-upgrade ke Pro. Nikmati fitur unlimited listings dan prioritas!');
    } elseif (request('upgrade') === 'pending') {
        session()->flash('upgrade_success', 'Pembayaran sedang diproses. Status akan diperbarui secara otomatis.');
    } elseif (request('upgrade') === 'error') {
        session()->flash('error', 'Pembayaran gagal. Silakan coba lagi.');
    }

    return view('customer.pricing', compact('snapToken'));
})->name('pricing');

Route::middleware(['auth'])->post('/upgrade/pro', function (MidtransService $midtrans) {
    $user = auth()->user();
    $seller = $user->seller;

    if (!$seller) {
        return back()->with('error', 'Anda harus memiliki toko vendor terlebih dahulu.');
    }

    $subscription = App\Models\VendorSubscription::create([
        'seller_id' => $seller->id,
        'plan' => 'pro',
        'amount' => 299000,
        'status' => 'pending',
    ]);

    $orderId = 'UPGRADE-' . $subscription->id . '-' . time();

    $subscription->update(['midtrans_order_id' => $orderId]);

    $serverKey = config('services.midtrans.server_key');

    if ($serverKey) {
        $transactionDetails = [
            'order_id' => $orderId,
            'gross_amount' => 299000,
        ];

        $itemDetails = [
            [
                'id' => 'PRO-PLAN',
                'price' => 299000,
                'quantity' => 1,
                'name' => 'RentHub Pro Plan - 1 Month',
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
    Seller::where('id', $seller->id)->update(['is_premium' => true, 'premium_until' => now()->addMonth(), 'max_listings' => 9999]);
    return redirect('/pricing?upgrade=success');
})->name('upgrade.pro');

Route::middleware(['auth'])->post('/upgrade/pro-yearly', function (MidtransService $midtrans) {
    $user = auth()->user();
    $seller = $user->seller;

    if (!$seller) {
        return back()->with('error', 'Anda harus memiliki toko vendor terlebih dahulu.');
    }

    $amount = 2870000;
    $subscription = App\Models\VendorSubscription::create([
        'seller_id' => $seller->id,
        'plan' => 'pro_yearly',
        'amount' => $amount,
        'status' => 'pending',
    ]);

    $orderId = 'UPGRADE-' . $subscription->id . '-' . time();

    $subscription->update(['midtrans_order_id' => $orderId]);

    $serverKey = config('services.midtrans.server_key');

    if ($serverKey) {
        $transactionDetails = [
            'order_id' => $orderId,
            'gross_amount' => $amount,
        ];

        $itemDetails = [
            [
                'id' => 'PRO-PLAN-YEARLY',
                'price' => $amount,
                'quantity' => 1,
                'name' => 'RentHub Pro Plan - 1 Year',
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
    Seller::where('id', $seller->id)->update(['is_premium' => true, 'premium_until' => now()->addYear(), 'max_listings' => 9999]);
    return redirect('/pricing?upgrade=success');
})->name('upgrade.pro.yearly');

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
            match ($transactionStatus) {
                'capture', 'settlement' => (function () use ($subscription) {
                    $duration = $subscription->plan === 'pro_yearly' ? now()->addYear() : now()->addMonth();
                    $subscription->update(['status' => 'active', 'start_at' => now(), 'end_at' => $duration]);
                    Seller::where('id', $subscription->seller_id)->update(['is_premium' => true, 'premium_until' => $duration, 'max_listings' => 9999]);
                })(),
                'pending' => $subscription->update(['status' => 'pending']),
                'deny', 'expire', 'cancel' => $subscription->update(['status' => 'failed']),
                default => null,
            };
        }
    }

    return response('OK', 200);
})->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class);