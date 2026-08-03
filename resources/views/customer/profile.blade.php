@extends('layouts.app', ['title' => 'Profil — RentHub'])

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
            <a href="/?tab=wishlist" class="flex items-center justify-center w-9 h-9 rounded-full hover:bg-surface-container-high transition-all relative" title="Rak Pribadi">
                <span class="material-symbols-outlined text-on-surface-variant">shopping_bag</span>
                <span class="absolute -top-0.5 -right-0.5 flex items-center justify-center w-4 h-4 bg-secondary text-white text-[10px] rounded-full">{{ auth()->user()->wishlistItems()->count() }}</span>
            </a>
            <a href="/cart" class="flex items-center justify-center w-9 h-9 rounded-full hover:bg-surface-container-high transition-all relative" title="Keranjang">
                <span class="material-symbols-outlined text-on-surface-variant">shopping_cart</span>
                <span class="absolute -top-0.5 -right-0.5 flex items-center justify-center w-4 h-4 bg-secondary text-white text-[10px] rounded-full">{{ auth()->user()->cartItems()->count() }}</span>
            </a>
            <a href="/profile" class="flex items-center justify-center w-9 h-9 rounded-full hover:bg-surface-container-high transition-all" title="Profil">
                <span class="material-symbols-outlined text-secondary">person</span>
            </a>
            <form method="POST" action="/logout" class="inline">
                @csrf
                <button class="px-md py-xs bg-primary text-white text-label-md font-label-md rounded-full hover:bg-primary/90 hover:scale-105 active:scale-[0.95] shadow-md transition-all cursor-pointer">Keluar</button>
            </form>
        </div>
    </div>
</header>

<main class="max-w-4xl mx-auto px-gutter py-xl">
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
    <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-lg mb-lg">
        <div class="flex flex-col md:flex-row items-center gap-lg">
            <div class="w-20 h-20 rounded-full" style="background: linear-gradient(135deg, #012d1d, #006399); display: flex; align-items: center; justify-content: center; color: white; font-size: 32px; font-weight: 800; font-family: 'Montserrat', sans-serif;">
                {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
            </div>
            <div class="flex-grow text-center md:text-left">
                <div class="flex items-center justify-center md:justify-start gap-sm mb-xs">
                    <h1 class="font-headline-lg text-headline-lg font-extrabold text-primary">{{ auth()->user()->name }}</h1>
                    <span class="px-sm py-xs bg-primary-container text-on-primary-container rounded-full font-label-sm text-label-sm">{{ auth()->user()->role ?? 'customer' }}</span>
                </div>
                <p class="font-body-md text-body-md text-on-surface-variant">{{ auth()->user()->email }}</p>
                @php $seller = auth()->user()->seller; @endphp
                @if($seller)
                <p class="font-label-sm text-label-sm text-on-surface-variant mt-xs flex items-center justify-center md:justify-start gap-xs">
                    <span class="material-symbols-outlined text-sm">store</span>
                    {{ $seller->store_name }}
                </p>
                @endif
                <p class="font-label-sm text-label-sm text-on-surface-variant mt-xs">Bergabung sejak {{ auth()->user()->created_at->format('M Y') }}</p>
            </div>
            <div class="flex flex-col gap-sm">
                <a href="/profile/edit" class="px-lg py-sm border-2 border-outline-variant rounded-xl font-label-md text-label-md hover:bg-surface-container hover:border-secondary active:scale-[0.98] transition-all cursor-pointer font-semibold inline-block text-center">Edit Profil</a>
                @if(auth()->user()->role === 'admin')
                    <a href="/admin" class="px-lg py-sm bg-[#00160c] text-white rounded-xl font-label-md text-label-md hover:bg-[#002a18] hover:scale-[1.02] active:scale-[0.98] transition-all cursor-pointer font-semibold shadow-md inline-block text-center flex items-center justify-center gap-sm">
                        <span class="material-symbols-outlined">admin_panel_settings</span>
                        Buka Admin Panel
                    </a>
                @endif
                @if(auth()->user()->seller)
                    @php $seller = auth()->user()->seller; @endphp
                    @if($seller->tier !== 'free')
                    <span class="px-lg py-sm bg-emerald-100 text-emerald-700 border border-emerald-200 rounded-xl font-label-md text-label-md flex items-center justify-center gap-sm font-semibold">
                        <span class="material-symbols-outlined">verified</span>
                        {{ ucfirst($seller->tier) }} Aktif
                    </span>
                    @else
                    <a href="/pricing" class="px-lg py-sm bg-primary text-white rounded-xl font-label-md text-label-md hover:bg-primary/90 hover:scale-[1.02] active:scale-[0.98] transition-all cursor-pointer font-semibold shadow-md inline-block text-center flex items-center justify-center gap-sm">
                        <span class="material-symbols-outlined">rocket_launch</span>
                        Upgrade Pro
                    </a>
                    @endif
                    <a href="/vendor" class="px-lg py-sm bg-primary text-white rounded-xl font-label-md text-label-md hover:bg-primary/90 hover:scale-[1.02] active:scale-[0.98] transition-all cursor-pointer font-semibold shadow-md inline-block text-center flex items-center justify-center gap-sm">
                        <span class="material-symbols-outlined">dashboard</span>
                        Kelola Produk
                    </a>
                @endif
            </div>
        </div>
    </div>

    <div class="grid grid-cols-3 gap-md mb-lg">
        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-md text-center card-hover">
            <p class="font-headline-md text-headline-md font-bold text-primary">{{ $totalRentals ?? 0 }}</p>
            <p class="font-label-sm text-label-sm text-on-surface-variant">Total Sewa</p>
        </div>
        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-md text-center card-hover">
            <p class="font-headline-md text-headline-md font-bold text-primary">{{ $completedRentals ?? 0 }}</p>
            <p class="font-label-sm text-label-sm text-on-surface-variant">Selesai</p>
        </div>
        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-md text-center card-hover">
            <p class="font-headline-md text-headline-md font-bold text-primary">Rp {{ number_format($totalSpent ?? 0, 0, ',', '.') }}</p>
            <p class="font-label-sm text-label-sm text-on-surface-variant">Total Pengeluaran</p>
        </div>
    </div>

    <h2 class="font-headline-md text-headline-md font-bold text-primary mb-md">Sewa Aktif</h2>
    <div class="space-y-md mb-lg">
        @forelse($activeRentals as $rental)
        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-md flex flex-col sm:flex-row gap-md items-start sm:items-center card-hover">
            <div class="w-full sm:w-20 h-20 rounded-lg overflow-hidden bg-surface-container flex-shrink-0">
                <img class="w-full h-full object-cover" src="{{ $rental->item->image ?? 'https://placehold.co/400x300?text=' . urlencode($rental->item->name) }}" alt=""/>
            </div>
            <div class="flex-grow">
                <p class="font-label-md text-label-md font-bold text-primary">{{ $rental->item->name }}</p>
                <p class="font-label-sm text-label-sm text-on-surface-variant">{{ $rental->item->seller->user->name ?? '-' }} · {{ $rental->duration_days }} Hari</p>
                <p class="font-label-sm text-label-sm text-on-surface-variant">Selesai: {{ \Carbon\Carbon::parse($rental->end_date)->format('d M Y') }}</p>
            </div>
            <span class="px-sm py-xs bg-secondary-container text-on-secondary-container rounded-full font-label-sm text-label-sm">{{ ucfirst($rental->status) }}</span>
        </div>
        @empty
        <p class="font-body-md text-body-md text-on-surface-variant">Tidak ada sewa aktif.</p>
        @endforelse
    </div>

    <h2 class="font-headline-md text-headline-md font-bold text-primary mb-md">Riwayat Sewa</h2>
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="border-b border-outline-variant">
                    <th class="px-md py-sm font-label-sm text-label-sm text-on-surface-variant">Barang</th>
                    <th class="px-md py-sm font-label-sm text-label-sm text-on-surface-variant">Tanggal</th>
                    <th class="px-md py-sm font-label-sm text-label-sm text-on-surface-variant">Total</th>
                    <th class="px-md py-sm font-label-sm text-label-sm text-on-surface-variant">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant/30">
                @forelse($recentRentals as $rental)
                <tr>
                    <td class="px-md py-sm font-label-md text-label-md font-bold text-primary">{{ $rental->item->name }}</td>
                    <td class="px-md py-sm text-label-md text-label-md text-on-surface-variant">{{ \Carbon\Carbon::parse($rental->start_date)->format('d M Y') }}</td>
                    <td class="px-md py-sm font-label-md font-bold text-primary">Rp {{ number_format($rental->total_price, 0, ',', '.') }}</td>
                    <td class="px-md py-sm">
                        @php
                            $sc = match($rental->status) {
                                'confirmed' => 'bg-secondary-container text-on-secondary-container',
                                'completed' => 'bg-tertiary-fixed text-tertiary',
                                'cancelled' => 'bg-error-container text-error',
                                default => 'bg-surface-variant text-on-surface-variant'
                            };
                        @endphp
                        <span class="px-sm py-xs {{ $sc }} rounded-full font-label-sm text-label-sm">{{ ucfirst($rental->status) }}</span>
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="px-md py-sm text-on-surface-variant text-center">Belum ada riwayat sewa</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</main>

@auth
@if(auth()->user()->seller && auth()->user()->seller->tier === 'free')
<x-quota-modal :used="auth()->user()->seller->items()->count()" :max="auth()->user()->seller->max_listings ?? 10" />
@endif
@endauth

@endsection