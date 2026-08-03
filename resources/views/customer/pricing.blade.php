@extends('layouts.app', ['title' => 'Pricing & Plans | RentHub'])

@section('styles')
@if(config('services.midtrans.client_key'))
<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('services.midtrans.client_key') }}"></script>
@endif
<style>
    .billing-toggle input:checked + .toggle-dot { transform: translateX(100%); background-color: #00160c; }
    .billing-toggle input:checked + .toggle-dot::after { content: ''; }
    .billing-toggle .toggle-dot { transition: transform 0.3s ease, background-color 0.3s ease; }
    .price-monthly, .price-yearly { transition: opacity 0.3s ease, transform 0.3s ease; }
    .price-hidden { opacity: 0; position: absolute; pointer-events: none; }
    .price-visible { opacity: 1; position: relative; pointer-events: auto; }
    .tier-card-popular { border-color: #00160c; box-shadow: 0 0 0 2px rgba(0,22,12,0.08); }
</style>
@endsection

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
            <a href="/?tab=wishlist" class="flex items-center justify-center w-9 h-9 rounded-full hover:bg-surface-container-high transition-all relative" title="Rak Pribadi">
                <span class="material-symbols-outlined text-on-surface-variant">shopping_bag</span>
                <span class="absolute -top-0.5 -right-0.5 flex items-center justify-center w-4 h-4 bg-secondary text-white text-[10px] rounded-full">{{ auth()->user()->wishlistItems()->count() }}</span>
            </a>
            <a href="/cart" class="flex items-center justify-center w-9 h-9 rounded-full hover:bg-surface-container-high transition-all relative" title="Keranjang">
                <span class="material-symbols-outlined text-on-surface-variant">shopping_cart</span>
                <span class="absolute -top-0.5 -right-0.5 flex items-center justify-center w-4 h-4 bg-secondary text-white text-[10px] rounded-full">{{ auth()->user()->cartItems()->count() }}</span>
            </a>
            <a href="/profile" class="flex items-center justify-center w-9 h-9 rounded-full hover:bg-surface-container-high transition-all" title="Profil">
                <span class="material-symbols-outlined text-on-surface-variant">person</span>
            </a>
            <form method="POST" action="/logout" class="inline">
                @csrf
                <button class="px-md py-xs bg-primary text-white text-label-md font-label-md rounded-full hover:bg-primary/90 hover:scale-105 active:scale-[0.95] shadow-md transition-all cursor-pointer">Keluar</button>
            </form>
        </div>
        @else
        <div class="flex items-center gap-sm">
            <a href="/login" class="px-md py-xs text-label-md font-label-md text-primary border border-transparent hover:border-primary hover:bg-surface-container-high rounded-full transition-all cursor-pointer active:scale-[0.98]">Masuk</a>
            <a href="/register" class="px-md py-xs bg-primary text-white text-label-md font-label-md rounded-full hover:bg-primary/90 hover:scale-105 active:scale-[0.95] shadow-md transition-all cursor-pointer">Daftar</a>
        </div>
        @endauth
    </div>
</header>

<main class="flex-grow max-w-7xl mx-auto w-full px-gutter py-xl">
    @if(session('upgrade_success'))
    <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-lg py-md rounded-xl mb-lg flex items-center gap-md">
        <span class="material-symbols-outlined text-emerald-600">check_circle</span>
        <span class="font-body-md">{{ session('upgrade_success') }}</span>
    </div>
    @endif
    @if(session('error'))
    <div class="bg-red-50 border border-red-200 text-red-800 px-lg py-md rounded-xl mb-lg flex items-center gap-md">
        <span class="material-symbols-outlined text-red-600">error</span>
        <span class="font-body-md">{{ session('error') }}</span>
    </div>
    @endif

    {{-- Hero --}}
    <div class="text-center mb-xl max-w-3xl mx-auto">
        <h1 class="text-4xl md:text-5xl font-extrabold text-[#00160c] mb-md leading-tight">
            Pilih Paket yang Cocok
        </h1>
        <p class="text-lg text-gray-600 mb-xl">
            Mulai gratis, upgrade kapan saja. Semua paket termasuk dukungan vendor.
        </p>

        {{-- Billing Toggle --}}
        <div class="flex items-center justify-center gap-md">
            <span id="label-monthly" class="text-sm font-semibold text-[#00160c] transition-colors">Bulanan</span>
            <label class="billing-toggle relative inline-flex items-center cursor-pointer">
                <input type="checkbox" id="billing-switch" class="sr-only peer" onchange="toggleBilling()">
                <div class="w-14 h-7 bg-gray-300 peer-focus:ring-2 peer-focus:ring-emerald-500 rounded-full peer peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:rounded-full after:h-6 after:w-6 after:transition-all peer-checked:bg-[#00160c]"></div>
            </label>
            <span id="label-yearly" class="text-sm font-medium text-gray-400 transition-colors">Tahunan</span>
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700 border border-emerald-200">
                Hemat 20%
            </span>
        </div>
    </div>

    {{-- Pricing Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-lg mb-xl items-stretch">

        {{-- Free Plan --}}
        <div class="bg-white rounded-2xl border border-gray-200 p-lg flex flex-col shadow-sm hover:shadow-md transition-shadow">
            <div class="mb-lg">
                <h3 class="text-lg font-bold text-[#00160c] mb-1">Free</h3>
                <p class="text-sm text-gray-500">Untuk pemula</p>
            </div>
            <div class="mb-lg">
                <span class="text-3xl font-extrabold text-[#00160c]">Gratis</span>
                <span class="text-sm text-gray-500">/selamanya</span>
            </div>
            <div class="border-b border-gray-200 mb-lg"></div>
            <ul class="flex-grow space-y-sm mb-xl text-sm">
                <li class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-emerald-600 text-lg">check_circle</span>
                    <span class="text-gray-700">Maksimal 10 Barang</span>
                </li>
                <li class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-emerald-600 text-lg">check_circle</span>
                    <span class="text-gray-700">Visibilitas Standar</span>
                </li>
                <li class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-emerald-600 text-lg">check_circle</span>
                    <span class="text-gray-700">Dashboard Vendor</span>
                </li>
                <li class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-emerald-600 text-lg">check_circle</span>
                    <span class="text-gray-700">Manajemen Pesanan</span>
                </li>
            </ul>
            @auth
                @php $seller = auth()->user()->seller; @endphp
                @if($seller && $seller->tier === 'free')
                    <span class="block w-full py-3 px-md border-2 border-gray-300 text-gray-400 font-semibold text-sm rounded-xl text-center cursor-default bg-gray-50">Paket Saat Ini</span>
                @elseif($seller && $seller->is_premium)
                    <a href="/vendor" class="block w-full py-3 px-md bg-white border-2 border-[#00160c] text-[#00160c] font-semibold text-sm rounded-xl text-center hover:bg-gray-50 transition-all">Buka Vendor Panel</a>
                @else
                    <a href="/login" class="block w-full py-3 px-md border-2 border-gray-300 text-gray-600 font-semibold text-sm rounded-xl text-center hover:bg-gray-50 transition-all">Masuk untuk Mulai</a>
                @endif
            @else
                <a href="/login" class="block w-full py-3 px-md border-2 border-gray-300 text-gray-600 font-semibold text-sm rounded-xl text-center hover:bg-gray-50 transition-all">Masuk untuk Mulai</a>
            @endauth
        </div>

        {{-- Starter Plan --}}
        <div class="bg-white rounded-2xl border border-gray-200 p-lg flex flex-col shadow-sm hover:shadow-md transition-shadow">
            <div class="mb-lg">
                <h3 class="text-lg font-bold text-[#00160c] mb-1">Starter</h3>
                <p class="text-sm text-gray-500">Untuk pertumbuhan awal</p>
            </div>
            <div class="mb-lg relative min-h-[60px]">
                <div id="price-starter-monthly" class="price-monthly price-visible">
                    <span class="text-3xl font-extrabold text-[#00160c]">Rp 49K</span>
                    <span class="text-sm text-gray-500">/ bulan</span>
                </div>
                <div id="price-starter-yearly" class="price-yearly price-hidden">
                    <span class="text-3xl font-extrabold text-[#00160c]">Rp 470K</span>
                    <span class="text-sm text-gray-500">/ tahun</span>
                    <div class="mt-1">
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700">Hemat 20%</span>
                    </div>
                </div>
            </div>
            <div class="border-b border-gray-200 mb-lg"></div>
            <ul class="flex-grow space-y-sm mb-xl text-sm">
                <li class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-emerald-600 text-lg">check_circle</span>
                    <span class="text-gray-700">Maksimal 25 Barang</span>
                </li>
                <li class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-emerald-600 text-lg">check_circle</span>
                    <span class="text-gray-700">Visibilitas Standar</span>
                </li>
                <li class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-emerald-600 text-lg">check_circle</span>
                    <span class="text-gray-700">Dashboard Vendor</span>
                </li>
                <li class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-emerald-600 text-lg">check_circle</span>
                    <span class="text-gray-700">Analitik Dasar</span>
                </li>
            </ul>
            @auth
                @php $seller = auth()->user()->seller; @endphp
                @if($seller && $seller->tier === 'starter')
                    <span class="block w-full py-3 px-md border-2 border-gray-300 text-gray-400 font-semibold text-sm rounded-xl text-center cursor-default bg-gray-50">Paket Saat Ini</span>
                @elseif($seller && $seller->is_premium)
                    <a href="/vendor" class="block w-full py-3 px-md bg-white border-2 border-[#00160c] text-[#00160c] font-semibold text-sm rounded-xl text-center hover:bg-gray-50 transition-all">Buka Vendor Panel</a>
                @else
                    <button type="button" onclick="handleUpgrade('starter')" class="w-full py-3 px-md bg-[#00160c] text-white font-semibold text-sm rounded-xl hover:bg-[#002a18] hover:scale-[1.02] active:scale-[0.98] transition-all cursor-pointer shadow-md flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined text-lg">rocket_launch</span>
                        Upgrade ke Starter
                    </button>
                @endif
            @else
                <a href="/login" class="block w-full py-3 px-md bg-[#00160c] text-white font-semibold text-sm rounded-xl text-center hover:bg-[#002a18] transition-all shadow-md">Mulai Sekarang</a>
            @endauth
        </div>

        {{-- Bronze Plan --}}
        <div class="bg-white rounded-2xl border border-gray-200 p-lg flex flex-col shadow-sm hover:shadow-md transition-shadow">
            <div class="mb-lg">
                <h3 class="text-lg font-bold text-[#00160c] mb-1">Bronze</h3>
                <p class="text-sm text-gray-500">Untuk bisnis menengah</p>
            </div>
            <div class="mb-lg relative min-h-[60px]">
                <div id="price-bronze-monthly" class="price-monthly price-visible">
                    <span class="text-3xl font-extrabold text-[#00160c]">Rp 99K</span>
                    <span class="text-sm text-gray-500">/ bulan</span>
                </div>
                <div id="price-bronze-yearly" class="price-yearly price-hidden">
                    <span class="text-3xl font-extrabold text-[#00160c]">Rp 950K</span>
                    <span class="text-sm text-gray-500">/ tahun</span>
                    <div class="mt-1">
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700">Hemat 20%</span>
                    </div>
                </div>
            </div>
            <div class="border-b border-gray-200 mb-lg"></div>
            <ul class="flex-grow space-y-sm mb-xl text-sm">
                <li class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-emerald-600 text-lg">check_circle</span>
                    <span class="text-gray-700">Maksimal 50 Barang</span>
                </li>
                <li class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-emerald-600 text-lg">check_circle</span>
                    <span class="text-gray-700">Visibilitas Standar</span>
                </li>
                <li class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-emerald-600 text-lg">check_circle</span>
                    <span class="text-gray-700">Dashboard Analitik</span>
                </li>
                <li class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-emerald-600 text-lg">check_circle</span>
                    <span class="text-gray-700">Prioritas Pesanan</span>
                </li>
            </ul>
            @auth
                @php $seller = auth()->user()->seller; @endphp
                @if($seller && $seller->tier === 'bronze')
                    <span class="block w-full py-3 px-md border-2 border-gray-300 text-gray-400 font-semibold text-sm rounded-xl text-center cursor-default bg-gray-50">Paket Saat Ini</span>
                @elseif($seller && $seller->is_premium)
                    <a href="/vendor" class="block w-full py-3 px-md bg-white border-2 border-[#00160c] text-[#00160c] font-semibold text-sm rounded-xl text-center hover:bg-gray-50 transition-all">Buka Vendor Panel</a>
                @else
                    <button type="button" onclick="handleUpgrade('bronze')" class="w-full py-3 px-md bg-[#00160c] text-white font-semibold text-sm rounded-xl hover:bg-[#002a18] hover:scale-[1.02] active:scale-[0.98] transition-all cursor-pointer shadow-md flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined text-lg">rocket_launch</span>
                        Upgrade ke Bronze
                    </button>
                @endif
            @else
                <a href="/login" class="block w-full py-3 px-md bg-[#00160c] text-white font-semibold text-sm rounded-xl text-center hover:bg-[#002a18] transition-all shadow-md">Mulai Sekarang</a>
            @endauth
        </div>

        {{-- Silver Plan (Popular) --}}
        <div class="bg-white rounded-2xl border-2 border-[#00160c] p-lg flex flex-col relative shadow-lg lg:scale-105">
            <div class="absolute -top-3.5 left-1/2 -translate-x-1/2 bg-[#00160c] text-white text-xs font-bold px-4 py-1 rounded-full whitespace-nowrap">
                Paling Populer
            </div>
            <div class="mb-lg pt-2">
                <h3 class="text-lg font-bold text-[#00160c] mb-1">Silver</h3>
                <p class="text-sm text-gray-500">Untuk pertumbuhan maksimal</p>
            </div>
            <div class="mb-lg relative min-h-[60px]">
                <div id="price-silver-monthly" class="price-monthly price-visible">
                    <span class="text-3xl font-extrabold text-[#00160c]">Rp 199K</span>
                    <span class="text-sm text-gray-500">/ bulan</span>
                </div>
                <div id="price-silver-yearly" class="price-yearly price-hidden">
                    <span class="text-3xl font-extrabold text-[#00160c]">Rp 1.910K</span>
                    <span class="text-sm text-gray-500">/ tahun</span>
                    <div class="mt-1">
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700">Hemat 20%</span>
                    </div>
                </div>
            </div>
            <div class="border-b border-gray-200 mb-lg"></div>
            <ul class="flex-grow space-y-sm mb-xl text-sm">
                <li class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-emerald-600 text-lg">check_circle</span>
                    <span class="text-gray-700 font-medium">Barang Tidak Terbatas</span>
                </li>
                <li class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-emerald-600 text-lg">check_circle</span>
                    <span class="text-gray-700">Penempatan Premium</span>
                </li>
                <li class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-emerald-600 text-lg">check_circle</span>
                    <span class="text-gray-700">Dashboard Analitik Lanjutan</span>
                </li>
                <li class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-emerald-600 text-lg">check_circle</span>
                    <span class="text-gray-700">Dukungan Prioritas</span>
                </li>
                <li class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-emerald-600 text-lg">check_circle</span>
                    <span class="text-gray-700">Badge Premium</span>
                </li>
            </ul>
            @auth
                @php $seller = auth()->user()->seller; @endphp
                @if($seller && $seller->tier === 'silver')
                    <span class="block w-full py-3 px-md bg-emerald-600 text-white font-semibold text-sm rounded-xl text-center cursor-default flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined text-lg">verified</span>
                        Aktif
                    </span>
                @elseif($seller && $seller->is_premium)
                    <a href="/vendor" class="block w-full py-3 px-md bg-white border-2 border-[#00160c] text-[#00160c] font-semibold text-sm rounded-xl text-center hover:bg-gray-50 transition-all">Buka Vendor Panel</a>
                @else
                    <button type="button" onclick="handleUpgrade('silver')" id="upgrade-btn"
                        class="w-full py-3 px-md bg-[#00160c] text-white font-semibold text-sm rounded-xl hover:bg-[#002a18] hover:scale-[1.02] active:scale-[0.98] transition-all cursor-pointer shadow-md flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined text-lg">rocket_launch</span>
                        Upgrade ke Silver
                    </button>
                @endif
            @else
                <a href="/login" class="block w-full py-3 px-md bg-[#00160c] text-white font-semibold text-sm rounded-xl text-center hover:bg-[#002a18] transition-all shadow-md">
                    Mulai Sekarang
                </a>
            @endauth
        </div>

        {{-- Premium Plan --}}
        <div class="bg-white rounded-2xl border border-gray-200 p-lg flex flex-col shadow-sm hover:shadow-md transition-shadow">
            <div class="mb-lg">
                <h3 class="text-lg font-bold text-[#00160c] mb-1">Premium</h3>
                <p class="text-sm text-gray-500">Untuk enterprise</p>
            </div>
            <div class="mb-lg relative min-h-[60px]">
                <div id="price-premium-monthly" class="price-monthly price-visible">
                    <span class="text-3xl font-extrabold text-[#00160c]">Rp 399K</span>
                    <span class="text-sm text-gray-500">/ bulan</span>
                </div>
                <div id="price-premium-yearly" class="price-yearly price-hidden">
                    <span class="text-3xl font-extrabold text-[#00160c]">Rp 3.830K</span>
                    <span class="text-sm text-gray-500">/ tahun</span>
                    <div class="mt-1">
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700">Hemat 20%</span>
                    </div>
                </div>
            </div>
            <div class="border-b border-gray-200 mb-lg"></div>
            <ul class="flex-grow space-y-sm mb-xl text-sm">
                <li class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-emerald-600 text-lg">check_circle</span>
                    <span class="text-gray-700 font-medium">Barang Tidak Terbatas</span>
                </li>
                <li class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-emerald-600 text-lg">check_circle</span>
                    <span class="text-gray-700">Penempatan Premium</span>
                </li>
                <li class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-emerald-600 text-lg">check_circle</span>
                    <span class="text-gray-700">Analitik Lanjutan</span>
                </li>
                <li class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-emerald-600 text-lg">check_circle</span>
                    <span class="text-gray-700">Dukungan Prioritas 24/7</span>
                </li>
                <li class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-emerald-600 text-lg">check_circle</span>
                    <span class="text-gray-700">Akses API</span>
                </li>
                <li class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-emerald-600 text-lg">check_circle</span>
                    <span class="text-gray-700">Manajer Akun Khusus</span>
                </li>
            </ul>
            @auth
                @php $seller = auth()->user()->seller; @endphp
                @if($seller && $seller->tier === 'premium')
                    <span class="block w-full py-3 px-md bg-emerald-600 text-white font-semibold text-sm rounded-xl text-center cursor-default flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined text-lg">verified</span>
                        Aktif
                    </span>
                @elseif($seller && $seller->is_premium)
                    <a href="/vendor" class="block w-full py-3 px-md bg-white border-2 border-[#00160c] text-[#00160c] font-semibold text-sm rounded-xl text-center hover:bg-gray-50 transition-all">Buka Vendor Panel</a>
                @else
                    <button type="button" onclick="handleUpgrade('premium')" class="w-full py-3 px-md bg-[#00160c] text-white font-semibold text-sm rounded-xl hover:bg-[#002a18] hover:scale-[1.02] active:scale-[0.98] transition-all cursor-pointer shadow-md flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined text-lg">rocket_launch</span>
                        Upgrade ke Premium
                    </button>
                @endif
            @else
                <a href="/login" class="block w-full py-3 px-md bg-[#00160c] text-white font-semibold text-sm rounded-xl text-center hover:bg-[#002a18] transition-all shadow-md">
                    Mulai Sekarang
                </a>
            @endauth
        </div>
    </div>
</main>

@endsection

@section('scripts')
@if($snapToken ?? false)
<script>
    snap.pay('{{ $snapToken }}', {
        onSuccess: function() {
            var form = document.createElement('form');
            form.method = 'POST';
            form.action = '/upgrade/confirm';
            var csrf = document.createElement('input');
            csrf.type = 'hidden';
            csrf.name = '_token';
            csrf.value = '{{ csrf_token() }}';
            form.appendChild(csrf);
            document.body.appendChild(form);
            form.submit();
        },
        onPending: function() {
            window.location.href = '/pricing?upgrade=pending';
        },
        onError: function() {
            window.location.href = '/pricing?upgrade=error';
        },
        onClose: function() {
            window.location.href = '/pricing';
        }
    });
</script>
@endif
<script>
    const tierPrices = {
        starter: { monthly: 49000, yearly: 470000 },
        bronze: { monthly: 99000, yearly: 950000 },
        silver: { monthly: 199000, yearly: 1910000 },
        premium: { monthly: 399000, yearly: 3830000 },
    };

    function toggleBilling() {
        const yearly = document.getElementById('billing-switch').checked;
        const labelM = document.getElementById('label-monthly');
        const labelY = document.getElementById('label-yearly');

        Object.keys(tierPrices).forEach(tier => {
            const monthlyEl = document.getElementById('price-' + tier + '-monthly');
            const yearlyEl = document.getElementById('price-' + tier + '-yearly');

            if (yearly) {
                monthlyEl.classList.remove('price-visible');
                monthlyEl.classList.add('price-hidden');
                yearlyEl.classList.remove('price-hidden');
                yearlyEl.classList.add('price-visible');
            } else {
                yearlyEl.classList.remove('price-visible');
                yearlyEl.classList.add('price-hidden');
                monthlyEl.classList.remove('price-hidden');
                monthlyEl.classList.add('price-visible');
            }
        });

        if (yearly) {
            labelM.classList.remove('text-[#00160c]', 'font-semibold');
            labelM.classList.add('text-gray-400', 'font-medium');
            labelY.classList.remove('text-gray-400', 'font-medium');
            labelY.classList.add('text-[#00160c]', 'font-semibold');
        } else {
            labelY.classList.remove('text-[#00160c]', 'font-semibold');
            labelY.classList.add('text-gray-400', 'font-medium');
            labelM.classList.remove('text-gray-400', 'font-medium');
            labelM.classList.add('text-[#00160c]', 'font-semibold');
        }
    }

    function handleUpgrade(tier) {
        const yearly = document.getElementById('billing-switch').checked;
        const endpoint = yearly ? '/upgrade/' + tier + '-yearly' : '/upgrade/' + tier;
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = endpoint;

        const csrf = document.createElement('input');
        csrf.type = 'hidden';
        csrf.name = '_token';
        csrf.value = '{{ csrf_token() }}';
        form.appendChild(csrf);

        document.body.appendChild(form);
        form.submit();
    }

    @if(request('upgrade') === 'success')
    document.addEventListener('DOMContentLoaded', function() {
        showToast('Upgrade berhasil! Selamat menikmati fitur Pro.', 'success');
    });
    @endif
    @if(request('upgrade') === 'error')
    document.addEventListener('DOMContentLoaded', function() {
        showToast('Terjadi kesalahan saat upgrade. Silakan coba lagi.', 'error');
    });
    @endif

    function showToast(message, type) {
        const colors = type === 'success'
            ? 'bg-emerald-50 border-emerald-200 text-emerald-800'
            : 'bg-red-50 border-red-200 text-red-800';
        const icon = type === 'success' ? 'check_circle' : 'error';
        const iconColor = type === 'success' ? 'text-emerald-600' : 'text-red-600';

        const toast = document.createElement('div');
        toast.className = `fixed top-4 right-4 z-[100] ${colors} border px-lg py-md rounded-xl shadow-lg flex items-center gap-md animate-slide-in`;
        toast.innerHTML = `<span class="material-symbols-outlined ${iconColor}">${icon}</span><span class="font-body-md text-sm">${message}</span>`;
        document.body.appendChild(toast);
        setTimeout(() => { toast.remove(); }, 5000);
    }
</script>
<style>
    @keyframes slideIn { from { transform: translateX(100%); opacity: 0; } to { transform: translateX(0); opacity: 1; } }
    .animate-slide-in { animation: slideIn 0.3s ease-out; }
</style>
@endsection