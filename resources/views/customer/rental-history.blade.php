@extends('layouts.app', ['title' => 'Riwayat Sewa — RentHub'])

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
            <a href="/cart" class="flex items-center justify-center w-9 h-9 rounded-full hover:bg-surface-container-high transition-all" title="Keranjang">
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
        @else
        <div class="flex items-center gap-sm">
            <a href="/login" class="px-md py-xs text-label-md font-label-md text-primary border border-transparent hover:border-primary hover:bg-surface-container-high rounded-full transition-all cursor-pointer active:scale-[0.98]">Masuk</a>
            <a href="/register" class="px-md py-xs bg-primary text-white text-label-md font-label-md rounded-full hover:bg-primary/90 hover:scale-105 active:scale-[0.95] shadow-md transition-all cursor-pointer">Daftar</a>
        </div>
        @endauth
    </div>
</header>

<main class="max-w-7xl mx-auto px-gutter py-xl">
    <div class="mb-xl">
        <h1 class="font-headline-lg text-headline-lg font-extrabold text-primary mb-xs">Riwayat Sewa</h1>
        <p class="font-body-md text-body-md text-on-surface-variant">Kelola semua transaksi penyewaan barang Anda.</p>
    </div>

    <div class="flex gap-sm mb-lg">
        <button data-filter="all" class="filter-tab px-lg py-sm font-label-md text-label-md font-semibold text-secondary border-b-2 border-secondary transition-all cursor-pointer active:scale-[0.98]">Semua</button>
        <button data-filter="confirmed" class="filter-tab px-lg py-sm font-label-md text-label-md font-semibold text-on-surface-variant border-b-2 border-transparent hover:text-secondary hover:border-secondary/30 transition-all cursor-pointer active:scale-[0.98]">Sedang Disewa</button>
        <button data-filter="completed" class="filter-tab px-lg py-sm font-label-md text-label-md font-semibold text-on-surface-variant border-b-2 border-transparent hover:text-secondary hover:border-secondary/30 transition-all cursor-pointer active:scale-[0.98]">Selesai</button>
        <button data-filter="cancelled" class="filter-tab px-lg py-sm font-label-md text-label-md font-semibold text-on-surface-variant border-b-2 border-transparent hover:text-secondary hover:border-secondary/30 transition-all cursor-pointer active:scale-[0.98]">Dibatalkan</button>
    </div>

    <div class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden">
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="border-b border-outline-variant">
                        <th class="px-lg py-md font-label-md text-label-md text-on-surface-variant">Barang</th>
                        <th class="px-lg py-md font-label-md text-label-md text-on-surface-variant">Vendor</th>
                        <th class="px-lg py-md font-label-md text-label-md text-on-surface-variant">Tanggal Sewa</th>
                        <th class="px-lg py-md font-label-md text-label-md text-on-surface-variant">Durasi</th>
                        <th class="px-lg py-md font-label-md text-label-md text-on-surface-variant">Total</th>
                        <th class="px-lg py-md font-label-md text-label-md text-on-surface-variant">Status</th>
                        <th class="px-lg py-md font-label-md text-label-md text-on-surface-variant">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/30">
                    @forelse($rentals as $rental)
                    <tr data-status="{{ $rental->status }}" class="hover:bg-surface-container transition-colors">
                        <td class="px-lg py-md">
                            <div class="flex items-center gap-md">
                                <div class="w-12 h-12 rounded-lg overflow-hidden bg-surface-container">
                                    <img class="w-full h-full object-cover" src="{{ $rental->item->image ?? 'https://placehold.co/400x300?text=' . urlencode($rental->item->name) }}" alt="{{ $rental->item->name }}"/>
                                </div>
                                <div>
                                    <p class="font-label-md text-label-md font-bold text-primary">{{ $rental->item->name }}</p>
                                    <p class="font-label-sm text-label-sm text-on-surface-variant">Sewa per hari</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-lg py-md text-label-md text-label-md text-on-surface-variant">{{ $rental->item->seller->user->name ?? 'Vendor' }}</td>
                        <td class="px-lg py-md text-label-md text-label-md text-on-surface-variant">{{ \Carbon\Carbon::parse($rental->start_date)->format('d M Y') }}</td>
                        <td class="px-lg py-md text-label-md text-label-md text-on-surface-variant">{{ $rental->duration_days }} hari</td>
                        <td class="px-lg py-md font-label-md font-bold text-primary">Rp {{ number_format($rental->total_price, 0, ',', '.') }}</td>
                        <td class="px-lg py-md">
                            @php
                                $statusClass = match($rental->status) {
                                    'confirmed' => 'bg-secondary-container text-on-secondary-container',
                                    'completed' => 'bg-tertiary-fixed text-tertiary',
                                    'cancelled' => 'bg-error-container text-error',
                                    default => 'bg-surface-variant text-on-surface-variant'
                                };
                            @endphp
                            <span class="px-sm py-xs {{ $statusClass }} rounded-full font-label-sm text-label-sm">{{ ucfirst($rental->status) }}</span>
                        </td>
                        <td class="px-lg py-md">
                            <a href="{{ route('invoice.download', ['rental' => $rental->id]) }}" class="text-primary font-semibold">Unduh Invoice</a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="px-lg py-xl text-center">
                        <span class="material-symbols-outlined text-[64px] text-outline-variant mb-md block">receipt_long</span>
                        <h3 class="font-headline-sm font-bold text-primary mb-xs">Belum Ada Riwayat Sewa</h3>
                        <p class="font-body-md text-body-md text-on-surface-variant">Mulai sewa barang favoritmu dari katalog.</p>
<a class="mt-lg inline-block px-lg py-sm bg-primary text-white font-semibold rounded-xl hover:bg-primary/90 hover:scale-[1.02] active:scale-[0.98] transition-all cursor-pointer shadow-md" href="/">Jelajahi Katalog</a>
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="md:hidden space-y-md p-md">
            @forelse($rentals as $rental)
            <div data-status="{{ $rental->status }}" class="bg-surface-container rounded-xl border border-outline-variant p-md space-y-sm">
                <div class="flex items-center gap-md">
                    <div class="w-14 h-14 rounded-lg overflow-hidden bg-surface-container-lowest flex-shrink-0">
                        <img class="w-full h-full object-cover" src="{{ $rental->item->image ?? 'https://placehold.co/400x300?text=' . urlencode($rental->item->name) }}" alt=""/>
                    </div>
                    <div class="flex-grow min-w-0">
                        <p class="font-label-md text-label-md font-bold text-primary truncate">{{ $rental->item->name }}</p>
                        <p class="font-label-sm text-label-sm text-on-surface-variant">{{ $rental->item->seller->user->name ?? 'Vendor' }}</p>
                    </div>
                </div>
                <div class="flex justify-between items-center text-label-sm">
                    <span class="text-on-surface-variant">{{ \Carbon\Carbon::parse($rental->start_date)->format('d M Y') }} · {{ $rental->duration_days }} hari</span>
                    @php
                        $statusClass = match($rental->status) {
                            'confirmed' => 'bg-secondary-container text-on-secondary-container',
                            'completed' => 'bg-tertiary-fixed text-tertiary',
                            'cancelled' => 'bg-error-container text-error',
                            default => 'bg-surface-variant text-on-surface-variant'
                        };
                    @endphp
                    <span class="px-sm py-xs {{ $statusClass }} rounded-full font-label-sm text-label-sm">{{ ucfirst($rental->status) }}</span>
                </div>
                <p class="font-label-md font-bold text-primary">Rp {{ number_format($rental->total_price, 0, ',', '.') }}</p>
                <div class="mt-sm">
                    <a href="{{ route('invoice.download', ['rental' => $rental->id]) }}" class="text-primary font-semibold">Unduh Invoice</a>
                </div>
            </div>
            @empty
            <div class="flex flex-col items-center justify-center py-xl text-center opacity-60">
                <span class="material-symbols-outlined text-[64px] text-outline-variant mb-md">receipt_long</span>
                <h3 class="font-headline-sm font-bold text-primary mb-xs">Belum Ada Riwayat Sewa</h3>
                <p class="font-body-md text-body-md text-on-surface-variant">Mulai sewa barang favoritmu dari katalog.</p>
                <a class="mt-lg inline-block px-lg py-sm bg-primary text-white font-semibold rounded-xl hover:bg-primary/90 hover:scale-[1.02] active:scale-[0.98] transition-all cursor-pointer shadow-md" href="/">Jelajahi Katalog</a>
            </div>
            @endforelse
        </div>
    </div>
</main>
<script>
document.addEventListener('DOMContentLoaded', function(){
    const tabs = document.querySelectorAll('.filter-tab');
    const items = Array.from(document.querySelectorAll('[data-status]'));

    function setActive(tab){
        tabs.forEach(t=>{
            // reset to inactive state
            t.classList.remove('text-secondary','border-secondary');
            t.classList.add('text-on-surface-variant','border-transparent');
        });

        // activate selected
        tab.classList.remove('text-on-surface-variant','border-transparent');
        tab.classList.add('text-secondary','border-secondary');
    }

    // initialize active tab (use existing marked tab or fallback to first)
    const initial = Array.from(tabs).find(t => t.classList.contains('text-secondary')) || tabs[0];
    if(initial) setActive(initial);

    tabs.forEach(tab=>{
        tab.addEventListener('click', function(){
            setActive(tab);
            const filter = tab.getAttribute('data-filter');
            items.forEach(el=>{
                const status = el.getAttribute('data-status');
                if(filter === 'all' || status === filter){
                    el.style.display = '';
                } else {
                    el.style.display = 'none';
                }
            });
        });
    });
});
</script>
@endsection