@extends('layouts.app', ['title' => 'Pembayaran Sukses | RentHub'])

@section('content')
<header class="bg-surface/80 backdrop-blur-md sticky top-0 border-b border-outline-variant/30 z-50 shadow-sm">
    <div class="max-w-7xl mx-auto flex justify-between items-center px-gutter py-md">
        <div class="flex items-center gap-sm">
            <a href="/" class="font-headline-md text-headline-md font-extrabold text-primary hover:opacity-80 transition-all">RentHub</a>
        </div>
        @auth
        <div class="flex items-center gap-sm">
            <a href="/" class="flex items-center justify-center w-9 h-9 rounded-full hover:bg-surface-container-high transition-all" title="Katalog">
                <span class="material-symbols-outlined text-on-surface-variant">storefront</span>
            </a>
            <a href="/?tab=wishlist" class="flex items-center justify-center w-9 h-9 rounded-full hover:bg-surface-container-high transition-all" title="Rak Pribadi">
                <span class="material-symbols-outlined text-on-surface-variant">shopping_bag</span>
            </a>
            <a href="/profile" class="flex items-center justify-center w-9 h-9 rounded-full hover:bg-surface-container-high transition-all" title="Profil">
                <span class="material-symbols-outlined text-on-surface-variant">person</span>
            </a>
            <form method="POST" action="/logout" class="inline">
                @csrf
                <button class="px-md py-xs bg-primary text-white text-label-md font-label-md rounded-full hover:bg-primary/90 hover:scale-105 active:scale-[0.95] shadow-md transition-all cursor-pointer">Keluar</button>
            </form>
        </div>
        @endauth
    </div>
</header>

<main class="flex-grow flex items-center justify-center py-xl px-md">
    <div class="w-full max-w-lg text-center">
        <div class="checkmark-animate w-24 h-24 bg-tertiary-fixed rounded-full flex items-center justify-center mx-auto mb-lg">
            <span class="material-symbols-outlined text-primary text-[48px]">check_circle</span>
        </div>
        <h1 class="font-headline-lg text-headline-lg font-extrabold text-primary mb-sm">Pembayaran Berhasil!</h1>
        <p class="font-body-md text-body-md text-on-surface-variant mb-xl">Transaksi Anda telah dikonfirmasi. Barang akan segera diproses oleh vendor.</p>

        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-lg mb-lg text-left">
            <h3 class="font-headline-md text-headline-md font-bold text-primary mb-md">Ringkasan Transaksi</h3>
            <div class="space-y-sm">
                <div class="flex justify-between items-center">
                    <span class="font-body-md text-body-md text-on-surface-variant">ID Transaksi</span>
                    <span class="font-label-md text-label-md font-bold text-primary">{{ $transactionId ?? '#TRX-2026-0001' }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="font-body-md text-body-md text-on-surface-variant">Barang</span>
                    <span class="font-label-md text-label-md font-bold">{{ $itemName ?? 'Sony Alpha A7 IV' }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="font-body-md text-body-md text-on-surface-variant">Durasi</span>
                    <span class="font-label-md text-label-md">{{ $duration ?? '3 Hari' }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="font-body-md text-body-md text-on-surface-variant">Total</span>
                    <span class="font-headline-md text-headline-md font-bold text-primary">Rp {{ number_format($total ?? 1500000, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="font-body-md text-body-md text-on-surface-variant">Metode</span>
                    <span class="font-label-md text-label-md">{{ $paymentMethod ?? 'Credit Card' }}</span>
                </div>
            </div>
        </div>

        <div class="space-y-md">
            <a href="/profile" class="block w-full py-md bg-primary text-white text-label-md font-semibold rounded-xl text-center hover:bg-primary/90 hover:scale-[1.01] active:scale-[0.98] transition-all cursor-pointer shadow-md">Ke Profil</a>
            <a href="/" class="block w-full py-md border-2 border-outline-variant text-on-surface-variant text-label-md font-semibold rounded-xl text-center hover:bg-surface-container-high hover:border-secondary active:scale-[0.98] transition-all cursor-pointer">Kembali ke Katalog</a>
        </div>

        <div class="mt-xl flex items-center justify-center gap-sm text-on-surface-variant">
            <span class="material-symbols-outlined text-[18px]">verified_user</span>
            <p class="font-label-sm text-label-sm">Protected by RentHub Guarantee</p>
        </div>
    </div>
</main>
@endsection