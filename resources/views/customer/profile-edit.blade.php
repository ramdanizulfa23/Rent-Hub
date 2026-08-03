@extends('layouts.app', ['title' => 'Edit Profil | RentHub'])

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

<main class="max-w-2xl mx-auto px-gutter py-xl">
    <a href="/profile" class="inline-flex items-center gap-xs text-label-md text-secondary hover:underline mb-lg">
        <span class="material-symbols-outlined text-sm">arrow_back</span>
        Kembali ke Profil
    </a>

    <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-lg">
        <h1 class="font-headline-lg text-headline-lg font-extrabold text-primary mb-xs">Edit Profil</h1>
        <p class="font-body-md text-body-md text-on-surface-variant mb-lg">Perbarui informasi akun Anda.</p>

        @if(session('error'))
        <div class="bg-error-container text-error px-md py-sm rounded-lg mb-md font-label-md">{{ session('error') }}</div>
        @endif

        <form method="POST" action="/profile/edit">
            @csrf
            <div class="space-y-md">
                <div class="space-y-xs">
                    <label class="font-label-md text-label-md text-on-surface" for="name">Nama Lengkap</label>
                    <input class="w-full px-md py-md bg-surface-container-lowest border border-outline-variant rounded-lg font-body-md focus:outline-none focus:ring-2 focus:ring-secondary/20 focus:border-secondary transition-all" id="name" name="name" type="text" value="{{ old('name', auth()->user()->name) }}" required/>
                    @error('name')<p class="text-error text-label-sm mt-xs">{{ $message }}</p>@enderror
                </div>

                <div class="space-y-xs">
                    <label class="font-label-md text-label-md text-on-surface" for="email">Email</label>
                    <input class="w-full px-md py-md bg-surface-container-lowest border border-outline-variant rounded-lg font-body-md focus:outline-none focus:ring-2 focus:ring-secondary/20 focus:border-secondary transition-all" id="email" name="email" type="email" value="{{ old('email', auth()->user()->email) }}" required/>
                    @error('email')<p class="text-error text-label-sm mt-xs">{{ $message }}</p>@enderror
                </div>

                <div class="space-y-xs">
                    <label class="font-label-md text-label-md text-on-surface" for="phone">No. Telepon (WhatsApp)</label>
                    <input class="w-full px-md py-md bg-surface-container-lowest border border-outline-variant rounded-lg font-body-md focus:outline-none focus:ring-2 focus:ring-secondary/20 focus:border-secondary transition-all" id="phone" name="phone" type="text" value="{{ old('phone', auth()->user()->phone) }}" />
                    @error('phone')<p class="text-error text-label-sm mt-xs">{{ $message }}</p>@enderror
                </div>

                @if(auth()->user()->seller)
                <div class="space-y-xs">
                    <label class="font-label-md text-label-md text-on-surface" for="store_name">Nama Toko</label>
                    <input class="w-full px-md py-md bg-surface-container-lowest border border-outline-variant rounded-lg font-body-md focus:outline-none focus:ring-2 focus:ring-secondary/20 focus:border-secondary transition-all" id="store_name" name="store_name" type="text" value="{{ old('store_name', auth()->user()->seller->store_name) }}" required/>
                    @error('store_name')<p class="text-error text-label-sm mt-xs">{{ $message }}</p>@enderror
                </div>
                @endif

                <div class="flex gap-md pt-md">
                    <a href="/profile" class="flex-1 text-center py-md border-2 border-outline-variant text-on-surface-variant font-semibold rounded-xl hover:bg-surface-container-high active:scale-[0.98] transition-all cursor-pointer">Batal</a>
                    <button type="submit" class="flex-1 py-md bg-primary text-white font-semibold rounded-xl hover:bg-primary/90 hover:scale-[1.01] active:scale-[0.98] transition-all cursor-pointer shadow-md">Simpan Perubahan</button>
                </div>
            </div>
        </form>
    </div>
</main>
@endsection