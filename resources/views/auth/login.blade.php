@extends('layouts.app', ['title' => 'Masuk | RentHub'])

@section('content')
<header class="w-full sticky top-0 z-50 bg-surface-container-lowest border-b border-outline-variant shadow-sm">
    <div class="flex justify-between items-center px-lg py-sm max-w-container-max mx-auto">
        <div class="flex items-center gap-md">
            <a href="/" class="font-headline-md text-headline-md font-bold text-primary hover:opacity-80 transition-all">RentHub</a>
        </div>
        <div class="flex items-center gap-sm">
            <a href="/" class="flex items-center justify-center w-9 h-9 rounded-full hover:bg-surface-container-high transition-all" title="Katalog">
                <span class="material-symbols-outlined text-on-surface-variant">storefront</span>
            </a>
            <a class="font-body-md text-body-md text-secondary font-semibold px-md py-base hover:scale-105 active:scale-[0.95] transition-all" href="/login">Masuk</a>
            <a class="font-body-md text-body-md bg-primary text-on-primary px-lg py-base rounded-lg hover:bg-primary/90 hover:scale-[1.02] active:scale-[0.95] transition-all cursor-pointer" href="/register">Daftar</a>
        </div>
    </div>
</header>

<main class="flex-grow flex items-center justify-center py-xl px-md relative overflow-hidden">
    <div class="absolute inset-0 pointer-events-none opacity-40">
        <div class="absolute top-0 right-0 w-96 h-96 bg-primary-fixed-dim rounded-full blur-[100px] -mr-48 -mt-48"></div>
        <div class="absolute bottom-0 left-0 w-96 h-96 bg-secondary-fixed rounded-full blur-[100px] -ml-48 -mb-48"></div>
    </div>

    <div class="w-full max-w-[440px] z-10">
        <div class="bg-surface-container-lowest rounded-xl border border-outline-variant p-xl" style="box-shadow: 0px 4px 12px rgba(1, 45, 29, 0.05);">
            <div class="text-center mb-xl">
                <h1 class="font-headline-lg text-headline-lg text-primary mb-xs">Selamat Datang</h1>
                <p class="font-body-md text-body-md text-on-surface-variant">Masuk ke akun RentHub Anda</p>
            </div>

            <form method="POST" action="/login" class="space-y-md">
                @csrf
                <div class="space-y-xs">
                    <label class="font-label-md text-label-md text-on-surface" for="email">Email</label>
                    <div class="relative group">
                        <span class="material-symbols-outlined absolute left-md top-1/2 -translate-y-1/2 text-outline group-focus-within:text-secondary transition-colors">mail</span>
                        <input class="w-full pl-xl pr-md py-md bg-surface-container-lowest border border-outline-variant rounded-lg font-body-md focus:outline-none focus:ring-2 focus:ring-secondary/20 focus:border-secondary transition-all" id="email" name="email" type="email" required autocomplete="email" placeholder="nama@email.com"/>
                    </div>
                    @error('email')<p class="text-error text-label-sm mt-xs">{{ $message }}</p>@enderror
                </div>

                <div class="space-y-xs">
                    <div class="flex justify-between items-center">
                        <label class="font-label-md text-label-md text-on-surface" for="password">Kata Sandi</label>
                        <a class="font-label-sm text-label-sm text-secondary hover:underline" href="#">Lupa Kata Sandi?</a>
                    </div>
                    <div class="relative group">
                        <span class="material-symbols-outlined absolute left-md top-1/2 -translate-y-1/2 text-outline group-focus-within:text-secondary transition-colors">lock</span>
                        <input class="w-full pl-xl pr-xl py-md bg-surface-container-lowest border border-outline-variant rounded-lg font-body-md focus:outline-none focus:ring-2 focus:ring-secondary/20 focus:border-secondary transition-all" id="password" name="password" type="password" required autocomplete="current-password" placeholder="••••••••"/>
                        <button class="material-symbols-outlined absolute right-md top-1/2 -translate-y-1/2 text-outline hover:text-on-surface transition-all cursor-pointer active:scale-90" type="button" onclick="togglePassword()">visibility</button>
                    </div>
                    @error('password')<p class="text-error text-label-sm mt-xs">{{ $message }}</p>@enderror
                </div>

                <button type="submit" class="w-full bg-primary text-on-primary font-headline-md text-headline-md py-md rounded-lg shadow-md hover:bg-primary/90 hover:scale-[1.01] active:scale-[0.98] transition-all cursor-pointer mt-md font-semibold">Masuk</button>
            </form>

            <div class="relative my-xl">
                <div class="absolute inset-0 flex items-center"><div class="w-full border-t border-outline-variant"></div></div>
                <div class="relative flex justify-center text-label-sm uppercase">
                    <span class="bg-surface-container-lowest px-md text-on-surface-variant font-label-sm">Atau masuk dengan</span>
                </div>
            </div>

            <button class="w-full flex items-center justify-center gap-md py-md border-2 border-outline-variant rounded-lg hover:bg-surface-container-low hover:border-secondary active:scale-[0.98] transition-all cursor-pointer" type="button">
                <div class="w-6 h-6 bg-no-repeat bg-contain" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuAbrho7OXockxFt5wPCuELKJq8-9FbWabVx4VFUXgae4Zc7HP3613GckvHuythKRU-EWlyqC777RquRM54XY-ilxP6cj4NGzGlmHHjzARflG1s7vdWNbjXfYarXDi-5dreEAr7xT27X_pguQVpMRyc88OXkSevRVY3cg-7FBuxLPhfa53BVn75_fEb2xuN_Ars_tC9hTd9Ru4l2g0KhKIe-vnaYUTiWi0I_3eqojiJ1wvQuJBJbjoXN6ArpqoOZWSpHd2UDIWmR-Jc')"></div>
                <span class="font-label-md text-label-md text-on-surface">Masuk dengan Google</span>
            </button>

            <p class="mt-xl text-center font-body-md text-body-md text-on-surface-variant">
                Belum punya akun? <a href="/register" class="text-secondary font-bold hover:underline">Daftar sekarang</a>
            </p>
        </div>

        <div class="mt-xl flex justify-center gap-xl text-on-surface-variant/40">
            <div class="flex items-center gap-xs">
                <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">verified_user</span>
                <span class="font-label-sm">Terverifikasi</span>
            </div>
            <div class="flex items-center gap-xs">
                <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">lock</span>
                <span class="font-label-sm">Enkripsi AES-256</span>
            </div>
        </div>
    </div>
</main>
@endsection

@section('scripts')
<script>
    function togglePassword() {
        const input = document.getElementById('password');
        const icon = event.currentTarget;
        if (input.type === 'password') { input.type = 'text'; icon.innerText = 'visibility_off'; }
        else { input.type = 'password'; icon.innerText = 'visibility'; }
    }
    const fields = document.querySelectorAll('input');
    const card = document.querySelector('.bg-surface-container-lowest.rounded-xl');
    fields.forEach(f => {
        f.addEventListener('focus', () => card.classList.add('ring-2', 'ring-primary/5'));
        f.addEventListener('blur', () => card.classList.remove('ring-2', 'ring-primary/5'));
    });
</script>
@endsection