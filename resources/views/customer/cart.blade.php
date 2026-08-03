@extends('layouts.app', ['title' => 'Keranjang Belanja | RentHub'])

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
            <a href="/cart" class="flex items-center justify-center w-9 h-9 rounded-full bg-primary/10 text-primary hover:bg-primary/20 transition-all" title="Keranjang">
                <span class="material-symbols-outlined text-on-surface-variant">shopping_cart</span>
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
        <h1 class="font-headline-lg text-headline-lg font-extrabold text-primary">Keranjang Belanja</h1>
        <p class="font-body-md text-body-md text-on-surface-variant mt-xs">Barang yang siap Anda sewa</p>
    </div>

    @if(session('success'))
    <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-lg py-md rounded-xl mb-lg flex items-center gap-md">
        <span class="material-symbols-outlined text-emerald-600">check_circle</span>
        <span class="font-body-md">{{ session('success') }}</span>
    </div>
    @endif

    @if(session('error'))
    <div class="bg-red-50 border border-red-200 text-red-800 px-lg py-md rounded-xl mb-lg flex items-center gap-md">
        <span class="material-symbols-outlined text-red-600">error</span>
        <span class="font-body-md">{{ session('error') }}</span>
    </div>
    @endif

    @if($cartItems->isEmpty())
    <div class="bg-surface-container-lowest border border-outline-variant rounded-2xl p-xl text-center">
        <span class="material-symbols-outlined text-6xl text-on-surface-variant/30 mb-md block">shopping_cart</span>
        <h2 class="font-headline-md text-headline-md font-semibold text-on-surface mb-xs">Keranjang Kosong</h2>
        <p class="font-body-md text-body-md text-on-surface-variant mb-lg">Belum ada barang di keranjang Anda. Mulai jelajahi katalog dan masukkan barang untuk disewa.</p>
        <a href="/" class="inline-flex items-center gap-sm px-lg py-md bg-primary text-white font-label-md text-label-md rounded-xl hover:bg-primary/90 hover:scale-105 active:scale-[0.95] shadow-md transition-all cursor-pointer">
            <span class="material-symbols-outlined">storefront</span>
            Jelajahi Katalog
        </a>
    </div>
    @else
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-lg items-start">
        <div class="lg:col-span-2 space-y-md">
            @foreach($cartItems as $cart)
            @php $item = $cart->item; @endphp
            <article class="bg-surface-container-lowest border border-outline-variant rounded-2xl p-md flex flex-col sm:flex-row gap-md items-start sm:items-center card-hover">
                <div class="w-full sm:w-24 h-24 rounded-lg overflow-hidden bg-surface-container flex-shrink-0">
                    @if($item->image)
                    <img src="{{ $item->image }}" alt="{{ $item->name }}" class="w-full h-full object-cover">
                    @else
                    <div class="w-full h-full flex items-center justify-center bg-surface-container">
                        <span class="material-symbols-outlined text-2xl text-on-surface-variant/30">inventory_2</span>
                    </div>
                    @endif
                </div>
                <div class="flex-grow">
                    <div class="flex items-center gap-xs mb-xs">
                        @if($item->category)
                        <span class="px-xs py-xs bg-primary/10 text-primary text-xs font-medium rounded-full">{{ $item->category->name }}</span>
                        @endif
                        @if($item->stock > 0)
                        <span class="px-xs py-xs bg-emerald-100 text-emerald-700 text-xs font-medium rounded-full">Stok: {{ $item->stock }}</span>
                        @else
                        <span class="px-xs py-xs bg-gray-100 text-gray-500 text-xs font-medium rounded-full">Stok Habis</span>
                        @endif
                    </div>
                    <h3 class="font-label-md text-label-md font-bold text-primary mb-xs">{{ $item->name }}</h3>
                    <p class="text-label-sm text-on-surface-variant mb-xs flex items-center gap-xs">
                        <span class="material-symbols-outlined text-sm">store</span>
                        {{ $item->seller->store_name ?? $item->seller->user->name }}
                    </p>
                    <p class="font-headline-sm font-bold text-secondary">Rp {{ number_format($item->price_per_day, 0, ',', '.') }}<span class="text-label-sm text-on-surface-variant font-normal">/hari</span></p>
                </div>
                <div class="flex flex-col sm:items-end gap-sm w-full sm:w-auto">
                    <div class="flex items-center justify-between sm:justify-end gap-md w-full">
                        <span class="text-label-sm text-on-surface-variant">Durasi (Hari):</span>
                        <form method="POST" action="{{ route('cart.update', $cart->id) }}" class="flex items-center gap-xs">
                            @csrf
                            @method('PATCH')
                            <button type="submit" name="days" value="{{ max(1, $cart->days - 1) }}" class="w-8 h-8 border border-outline rounded-full flex items-center justify-center hover:bg-white active:scale-90 transition-all cursor-pointer font-bold">-</button>
                            <span class="font-bold w-6 text-center">{{ $cart->days }}</span>
                            <button type="submit" name="days" value="{{ $cart->days + 1 }}" class="w-8 h-8 border border-outline rounded-full flex items-center justify-center hover:bg-white active:scale-90 transition-all cursor-pointer font-bold">+</button>
                        </form>
                    </div>
                    <div class="flex gap-sm w-full sm:w-auto justify-end">
                        <form method="POST" action="{{ route('cart.remove', $cart->id) }}" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="flex items-center justify-center w-9 h-9 rounded-xl border border-outline-variant text-on-surface-variant hover:text-error transition-all" title="Hapus dari Keranjang">
                                <span class="material-symbols-outlined text-lg">delete</span>
                            </button>
                        </form>
                        <form method="POST" action="{{ route('cart.checkout', $cart->id) }}" class="inline">
                            @csrf
                            <button type="submit" class="px-md py-sm bg-primary text-white text-label-sm font-semibold rounded-xl hover:bg-primary/90 hover:scale-105 active:scale-[0.98] transition-all flex items-center gap-xs cursor-pointer">
                                <span class="material-symbols-outlined text-sm">shopping_cart</span>
                                Sewa
                            </button>
                        </form>
                    </div>
                </div>
            </article>
            @endforeach
        </div>

        <aside class="space-y-md">
            <div class="bg-surface-container-lowest p-lg rounded-2xl border border-outline-variant" style="box-shadow: 0px 4px 12px rgba(1, 45, 29, 0.05);">
                <h2 class="font-headline-md text-headline-md font-bold text-primary mb-md">Ringkasan</h2>
                <div class="space-y-sm mb-lg">
                    <div class="flex justify-between items-center text-on-surface-variant">
                        <span class="font-body-md">Jumlah Item</span>
                        <span class="font-body-md font-bold">{{ $cartItems->count() }}</span>
                    </div>
                    <div class="flex justify-between items-center text-on-surface-variant">
                        <span class="font-body-md">Total Hari Sewa</span>
                        <span class="font-body-md font-bold">{{ $cartItems->sum('days') }} Hari</span>
                    </div>
                </div>
                <hr class="border-outline-variant mb-md"/>
                <div class="mb-lg">
                    <p class="font-label-sm text-on-surface-variant mb-xs">Klik "Sewa" pada barang pilihan Anda untuk melanjutkan ke pembayaran.</p>
                </div>
                <a href="/" class="block w-full py-md border-2 border-primary text-primary font-semibold rounded-xl text-center hover:bg-primary/5 hover:scale-[1.01] active:scale-[0.98] transition-all">
                    Jelajahi Lagi
                </a>
            </div>
        </aside>
    </div>
    @endif
</main>
@endsection
