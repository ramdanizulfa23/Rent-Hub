@extends('layouts.app', ['title' => 'Rak Pribadi | RentHub'])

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
            <a href="/?tab=wishlist" class="flex items-center justify-center w-9 h-9 rounded-full bg-primary/10 text-primary hover:bg-primary/20 transition-all relative" title="Rak Pribadi">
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
    </div>
</header>

<main class="flex-grow max-w-7xl mx-auto w-full px-gutter py-xl">
    <div class="mb-lg">
        <h1 class="font-headline-lg text-headline-lg font-extrabold text-primary">Rak Pribadi</h1>
        <p class="font-body-md text-body-md text-on-surface-variant mt-xs">Barang yang Anda simpan untuk disewa nanti</p>
    </div>

    @if(session('success'))
    <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-lg py-md rounded-xl mb-lg flex items-center gap-md">
        <span class="material-symbols-outlined text-emerald-600">check_circle</span>
        <span class="font-body-md">{{ session('success') }}</span>
    </div>
    @endif

    @if($wishlistItems->isEmpty())
    <div class="bg-surface-container-lowest border border-outline-variant rounded-2xl p-xl text-center">
        <span class="material-symbols-outlined text-6xl text-on-surface-variant/30 mb-md block">shopping_bag</span>
        <h2 class="font-headline-md text-headline-md font-semibold text-on-surface mb-xs">Rak Pribadi Kosong</h2>
        <p class="font-body-md text-body-md text-on-surface-variant mb-lg">Belum ada barang yang disimpan. Mulai jelajahi katalog dan simpan barang favorit Anda.</p>
        <a href="/" class="inline-flex items-center gap-sm px-lg py-md bg-primary text-white font-label-md text-label-md rounded-xl hover:bg-primary/90 hover:scale-105 active:scale-[0.95] shadow-md transition-all cursor-pointer">
            <span class="material-symbols-outlined">storefront</span>
            Jelajahi Katalog
        </a>
    </div>
    @else
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-md">
        @foreach($wishlistItems as $item)
        <article class="bg-surface-container-lowest border border-outline-variant rounded-2xl overflow-hidden card-hover flex flex-col">
            <div class="relative aspect-[4/3] overflow-hidden bg-surface-container">
                @if($item->image)
                <img src="{{ $item->image }}" alt="{{ $item->name }}" class="w-full h-full object-cover transition-transform duration-300 hover:scale-105">
                @else
                <div class="w-full h-full flex items-center justify-center bg-surface-container">
                    <span class="material-symbols-outlined text-4xl text-on-surface-variant/30">inventory_2</span>
                </div>
                @endif
                <div class="absolute top-md right-md flex flex-col gap-xs">
                    <form method="POST" action="{{ route('wishlist.remove', $item->id) }}" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="flex items-center justify-center w-9 h-9 rounded-full bg-white/90 hover:bg-white text-on-surface-variant hover:text-error transition-all shadow-sm" title="Hapus dari Rak Pribadi" aria-label="Hapus">
                            <span class="material-symbols-outlined text-lg">delete</span>
                        </button>
                    </form>
                </div>
            </div>
            <div class="p-md flex flex-col flex-grow">
                <div class="flex items-center gap-xs mb-xs">
                    @if($item->category)
                    <span class="px-xs py-xs bg-primary/10 text-primary text-xs font-medium rounded-full">{{ $item->category->name }}</span>
                    @endif
                    @if($item->is_available)
                    <span class="px-xs py-xs bg-emerald-100 text-emerald-700 text-xs font-medium rounded-full">Tersedia</span>
                    @else
                    <span class="px-xs py-xs bg-gray-100 text-gray-500 text-xs font-medium rounded-full">Tidak Tersedia</span>
                    @endif
                </div>
                <h3 class="font-label-md text-label-md font-semibold text-on-surface line-clamp-2 mb-xs">{{ $item->name }}</h3>
                @if($item->seller)
                <p class="font-label-sm text-label-sm text-on-surface-variant mb-md">{{ $item->seller->store_name ?? $item->seller->user->name }}</p>
                @endif
                <div class="flex items-center justify-between mt-auto pt-sm border-t border-outline-variant">
                    <div>
                        <span class="font-headline-sm text-headline-sm font-bold text-primary">Rp {{ number_format($item->price_per_day, 0, ',', '.') }}</span>
                        <span class="font-label-sm text-label-sm text-on-surface-variant ml-xs">/hari</span>
                    </div>
                    <a href="{{ route('wishlist.rent', $item->id) }}" class="px-md py-sm bg-primary text-white text-label-sm font-semibold rounded-lg hover:bg-primary/90 hover:scale-105 active:scale-[0.98] transition-all cursor-pointer">
                        <span class="material-symbols-outlined text-sm align-middle">shopping_cart</span>
                        Sewa
                    </a>
                </div>
            </div>
        </article>
        @endforeach
    </div>

    {{ $wishlistItems->links() }}
    @endif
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