@extends('layouts.app', ['title' => 'Pembayaran Berhasil | RentHub'])

@section('content')
<header class="bg-surface/80 backdrop-blur-md sticky top-0 border-b border-outline-variant/30 z-50 shadow-sm">
    <div class="max-w-7xl mx-auto flex justify-between items-center px-gutter py-md">
        <div class="flex items-center gap-sm">
            <a href="/" class="font-headline-md text-headline-md font-extrabold text-primary hover:opacity-80 transition-all">RentHub</a>
        </div>
        <div class="flex items-center gap-sm">
            <a href="/" class="flex items-center justify-center w-9 h-9 rounded-full hover:bg-surface-container-high transition-all" title="Katalog">
                <span class="material-symbols-outlined text-on-surface-variant">storefront</span>
            </a>
            <a href="/cart" class="flex items-center justify-center w-9 h-9 rounded-full hover:bg-surface-container-high transition-all" title="Keranjang">
                <span class="material-symbols-outlined text-on-surface-variant">shopping_bag</span>
            </a>
            @auth
                <a href="/profile" class="flex items-center justify-center w-9 h-9 rounded-full hover:bg-surface-container-high transition-all" title="Profil">
                    <span class="material-symbols-outlined text-on-surface-variant">person</span>
                </a>
                <form method="POST" action="/logout" class="inline">
                    @csrf
                    <button class="px-md py-xs bg-primary text-white text-label-md font-label-md rounded-full hover:bg-primary/90 hover:scale-105 active:scale-[0.95] shadow-md transition-all cursor-pointer">Keluar</button>
                </form>
            @else
                <a href="/login" class="px-md py-xs text-label-md font-label-md text-primary border border-transparent hover:border-primary hover:bg-surface-container-high rounded-full transition-all cursor-pointer active:scale-[0.98]">Masuk</a>
                <a href="/register" class="px-md py-xs bg-primary text-white text-label-md font-label-md rounded-full hover:bg-primary/90 hover:scale-105 active:scale-[0.95] shadow-md transition-all cursor-pointer">Daftar</a>
            @endauth
        </div>
    </div>
</header>

<main class="flex-grow max-w-4xl mx-auto w-full px-gutter py-xl">
    <div class="bg-surface-container-lowest border border-outline-variant rounded-2xl p-xl text-center mb-xl">
        <div class="w-20 h-20 bg-emerald-100 rounded-full flex items-center justify-center mx-auto mb-lg shadow-sm">
            <span class="material-symbols-outlined text-emerald-600 text-4xl" style="font-variation-settings: 'FILL' 1;">check_circle</span>
        </div>
        <h1 class="font-headline-lg text-headline-lg font-extrabold text-primary mb-sm">Pembayaran Berhasil!</h1>
        <p class="font-body-md text-body-md text-on-surface-variant mb-lg">Terima kasih telah bertransaksi di RentHub. Pesanan Anda sedang diproses.</p>
    </div>

    @if(session('transaction'))
        @php $trx = session('transaction'); @endphp
        <div class="bg-surface-container-lowest border border-outline-variant rounded-2xl p-lg mb-xl">
            <h2 class="font-headline-md text-headline-md font-bold text-primary mb-lg flex items-center justify-center gap-sm">
                <span class="material-symbols-outlined text-lg">receipt_long</span>
                Detail Transaksi
            </h2>
            <div class="space-y-md text-left">
                <div class="flex justify-between py-sm border-b border-outline-variant">
                    <span class="font-body-md text-on-surface-variant">ID Transaksi</span>
                    <span class="font-body-md font-semibold text-on-surface">{{ $trx['id'] ?? $transactionId ?? '-' }}</span>
                </div>
                <div class="flex justify-between py-sm border-b border-outline-variant">
                    <span class="font-body-md text-on-surface-variant">Barang</span>
                    <span class="font-body-md font-semibold text-on-surface">{{ $trx['item_name'] ?? $itemName ?? '-' }}</span>
                </div>
                <div class="flex justify-between py-sm border-b border-outline-variant">
                    <span class="font-body-md text-on-surface-variant">Durasi Sewa</span>
                    <span class="font-body-md font-semibold text-on-surface">{{ $trx['days'] ?? $duration ?? 1 }} Hari</span>
                </div>
                <div class="flex justify-between py-sm border-b border-outline-variant">
                    <span class="font-body-md text-on-surface-variant">Tanggal Mulai</span>
                    <span class="font-body-md font-semibold text-on-surface">{{ $trx['start_date'] ?? $startDate ?? '-' }}</span>
                </div>
                <div class="flex justify-between py-sm border-b border-outline-variant">
                    <span class="font-body-md text-on-surface-variant">Tanggal Selesai</span>
                    <span class="font-body-md font-semibold text-on-surface">{{ $trx['end_date'] ?? $endDate ?? '-' }}</span>
                </div>
                <div class="flex justify-between py-sm border-b border-outline-variant">
                    <span class="font-body-md text-on-surface-variant">Total Bayar</span>
                    <span class="font-headline-md font-bold text-primary">Rp {{ number_format($trx['total_price'] ?? $total ?? 0, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between py-sm">
                    <span class="font-body-md text-on-surface-variant">Metode Bayar</span>
                    <span class="font-body-md font-semibold text-on-surface">{{ ucfirst($trx['method'] ?? $paymentMethod ?? '-') }}</span>
                </div>
            </div>
        </div>
    @endif

    <div class="flex flex-col sm:flex-row gap-md justify-center">
        <a href="/profile" class="flex-1 sm:w-auto py-md px-xl bg-primary text-white font-label-md text-label-md rounded-xl hover:bg-primary/90 hover:scale-[1.02] active:scale-[0.98] transition-all cursor-pointer shadow-md text-center flex items-center justify-center gap-sm">
            <span class="material-symbols-outlined">person</span>
            Ke Profil
        </a>
        <a href="/" class="flex-1 sm:w-auto py-md px-xl border-2 border-primary text-primary font-label-md text-label-md rounded-xl hover:bg-primary/5 hover:scale-[1.02] active:scale-[0.98] transition-all cursor-pointer text-center flex items-center justify-center gap-sm">
            <span class="material-symbols-outlined">storefront</span>
            Kembali ke Katalog
        </a>
        <a href="/rental-history" class="flex-1 sm:w-auto py-md px-xl border-2 border-gray-300 text-gray-700 font-label-md text-label-md rounded-xl hover:bg-gray-50 hover:border-gray-400 transition-all cursor-pointer text-center flex items-center justify-center gap-sm">
            <span class="material-symbols-outlined">update</span>
            Cek Status Pembayaran
        </a>
        @if(session('rental_id'))
        <a href="{{ route('invoice.download', ['rental' => session('rental_id')]) }}" class="flex-1 sm:w-auto py-md px-xl bg-white text-primary font-label-md text-label-md rounded-xl hover:bg-gray-50 hover:border-gray-300 transition-all cursor-pointer text-center flex items-center justify-center gap-sm border-2">
            <span class="material-symbols-outlined">download</span>
            Unduh Invoice
        </a>
        @endif
    </div>

    <p class="text-center font-label-sm text-label-sm text-on-surface-variant mt-xl">
        Butuh bantuan? <a href="#" class="text-primary hover:underline">Hubungi Support</a>
    </p>
</main>

<footer class="bg-[#00160c] w-full mt-xl flex flex-col md:flex-row justify-between items-center px-gutter py-lg max-w-7xl mx-auto text-center md:text-left rounded-t-xl">
    <div class="text-xl font-bold text-white mb-md md:mb-0">RentHub</div>
    <nav class="flex flex-wrap justify-center gap-md mb-md md:mb-0">
        <a class="text-sm text-white/70 hover:text-white hover:underline transition-all cursor-pointer" href="#">Bantuan</a>
        <a class="text-sm text-white/70 hover:text-white hover:underline transition-all cursor-pointer" href="#">Syarat & Ketentuan</a>
        <a class="text-sm text-white/70 hover:text-white hover:underline transition-all cursor-pointer" href="#">Kebijakan Privasi</a>
        <a class="text-sm text-white/70 hover:text-white hover:underline transition-all cursor-pointer" href="#">Kontak Kami</a>
    </nav>
    <div class="text-sm text-white/70">&copy; 2026 RentHub Marketplace. All rights reserved.</div>
</footer>
@endsection