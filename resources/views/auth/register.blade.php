@extends('layouts.app', ['title' => 'Daftar Akun | RentHub'])

@section('content')
<nav class="bg-surface-container-lowest w-full sticky top-0 z-50 border-b border-outline-variant shadow-sm">
    <div class="flex justify-between items-center px-lg py-sm max-w-container-max mx-auto h-16">
        <div class="flex items-center gap-xl">
            <a href="/" class="font-headline-md text-headline-md font-bold text-primary hover:opacity-80 transition-all">RentHub</a>
        </div>
        <div class="flex items-center gap-sm">
            <a href="/" class="flex items-center justify-center w-9 h-9 rounded-full hover:bg-surface-container-high transition-all" title="Katalog">
                <span class="material-symbols-outlined text-on-surface-variant">storefront</span>
            </a>
            <a class="font-body-md text-body-md text-on-surface-variant hover:text-secondary hover:scale-105 active:scale-[0.95] transition-all cursor-pointer" href="/login">Masuk</a>
            <a class="bg-primary-container text-on-primary-container font-label-md text-label-md px-lg py-sm rounded-lg hover:bg-primary hover:text-white hover:scale-[1.02] active:scale-[0.95] transition-all cursor-pointer" href="/register">Daftar</a>
        </div>
    </div>
</nav>

<main class="flex-grow flex items-center justify-center py-xl px-md relative overflow-hidden">
    <div class="w-full max-w-[1100px] flex bg-surface-container-lowest rounded-xl overflow-hidden border border-outline-variant relative z-10" style="box-shadow: 0px 4px 12px rgba(1, 45, 29, 0.05);">
        <div class="hidden md:block w-1/2 relative bg-primary-container">
            <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuDXNpxs0Rj726JdMC9HObwkt5vNRIm6rFuQhfUG4h8wTT1qT5suRMD8J9yzwItzpL6vW5eADDhtP4v-cQnWnGOk_4-gtrrABB5Q80GQXcdInnIX6UStdO-TXTh5nNty98I-nRjaz36vjZHFXmoaxsYvMPjTrwy7FknpUkBLlA9Wj0yeAPNpwV40GM0UU3j8XAH5SQvQDPhCbQc5Z6jsNvk94ak35Xbe-vqYA8b56DtQhz3hd_DREp8w8TzVpeaGNUVL_Uon4IoBJNc')"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-primary-container/80 to-transparent"></div>
            <div class="absolute bottom-xl left-xl right-xl">
                <h1 class="font-headline-lg text-headline-lg text-white mb-sm">Mulai Petualangan Sewa Anda</h1>
                <p class="font-body-md text-body-md text-white/80">Bergabunglah dengan komunitas rental lokal terpercaya. Akses ribuan barang berkualitas dengan mudah dan aman.</p>
            </div>
        </div>

        <div class="w-full md:w-1/2 p-xl md:p-xl flex flex-col justify-center">
            <div class="mb-xl text-center md:text-left">
                <h2 class="font-headline-lg text-headline-lg text-primary mb-xs">Buat Akun Baru</h2>
                <p class="font-body-md text-body-md text-on-surface-variant">Daftar sekarang untuk mulai menyewa barang favorit Anda.</p>
            </div>

            <div class="mb-md">
                <p class="font-label-md text-label-md text-on-surface-variant mb-sm">Daftar sebagai</p>
                <div class="grid grid-cols-2 gap-sm">
                    <label class="flex items-center justify-center gap-sm p-sm border-2 border-outline-variant rounded-lg cursor-pointer hover:border-secondary transition-all has-[:checked]:border-secondary has-[:checked]:bg-primary-fixed/10">
                        <input type="radio" name="role" value="customer" checked class="sr-only"/>
                        <span class="material-symbols-outlined text-primary">shopping_bag</span>
                        <span class="font-label-md text-label-md">Pembeli</span>
                    </label>
                    <label class="flex items-center justify-center gap-sm p-sm border-2 border-outline-variant rounded-lg cursor-pointer hover:border-secondary transition-all has-[:checked]:border-secondary has-[:checked]:bg-primary-fixed/10">
                        <input type="radio" name="role" value="seller" class="sr-only"/>
                        <span class="material-symbols-outlined text-primary">store</span>
                        <span class="font-label-md text-label-md">Penjual</span>
                    </label>
                </div>
            </div>

            <form method="POST" action="/register" class="space-y-md">
                @csrf
                <div class="space-y-base">
                    <label class="font-label-md text-label-md text-on-surface-variant" for="name">Nama Lengkap</label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-md top-1/2 -translate-y-1/2 text-outline-variant">person</span>
                        <input class="w-full pl-[48px] pr-md py-sm bg-surface-container-lowest border border-outline-variant rounded-lg focus:border-secondary focus:ring-1 focus:ring-secondary outline-none transition-all font-body-md text-body-md" id="name" name="name" placeholder="John Doe" required type="text"/>
                    </div>
                    @error('name')<p class="text-error text-label-sm mt-xs">{{ $message }}</p>@enderror
                </div>

                <div class="space-y-base">
                    <label class="font-label-md text-label-md text-on-surface-variant" for="email">Email</label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-md top-1/2 -translate-y-1/2 text-outline-variant">mail</span>
                        <input class="w-full pl-[48px] pr-md py-sm bg-surface-container-lowest border border-outline-variant rounded-lg focus:border-secondary focus:ring-1 focus:ring-secondary outline-none transition-all font-body-md text-body-md" id="email" name="email" placeholder="contoh@email.com" required type="email"/>
                    </div>
                    @error('email')<p class="text-error text-label-sm mt-xs">{{ $message }}</p>@enderror
                </div>

                <div class="space-y-base">
                    <label class="font-label-md text-label-md text-on-surface-variant" for="phone">No. Telepon (WhatsApp)</label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-md top-1/2 -translate-y-1/2 text-outline-variant">phone</span>
                        <input class="w-full pl-[48px] pr-md py-sm bg-surface-container-lowest border border-outline-variant rounded-lg focus:border-secondary focus:ring-1 focus:ring-secondary outline-none transition-all font-body-md text-body-md" id="phone" name="phone" placeholder="+62812xxxx" type="text"/>
                    </div>
                    @error('phone')<p class="text-error text-label-sm mt-xs">{{ $message }}</p>@enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-md">
                    <div class="space-y-base">
                        <label class="font-label-md text-label-md text-on-surface-variant" for="password">Kata Sandi</label>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-md top-1/2 -translate-y-1/2 text-outline-variant">lock</span>
                            <input class="w-full pl-[48px] pr-md py-sm bg-surface-container-lowest border border-outline-variant rounded-lg focus:border-secondary focus:ring-1 focus:ring-secondary outline-none transition-all font-body-md text-body-md" id="password" name="password" placeholder="••••••••" required type="password"/>
                        </div>
                        @error('password')<p class="text-error text-label-sm mt-xs">{{ $message }}</p>@enderror
                    </div>
                    <div class="space-y-base">
                        <label class="font-label-md text-label-md text-on-surface-variant" for="password_confirmation">Konfirmasi Kata Sandi</label>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-md top-1/2 -translate-y-1/2 text-outline-variant">lock_reset</span>
                            <input class="w-full pl-[48px] pr-md py-sm bg-surface-container-lowest border border-outline-variant rounded-lg focus:border-secondary focus:ring-1 focus:ring-secondary outline-none transition-all font-body-md text-body-md" id="password_confirmation" name="password_confirmation" placeholder="••••••••" required type="password"/>
                        </div>
                    </div>
                </div>

                <div class="flex items-start gap-sm pt-base">
                    <input class="mt-1 rounded border-outline-variant text-secondary focus:ring-secondary" id="terms" name="terms" required type="checkbox"/>
                    <label class="font-label-sm text-label-sm text-on-surface-variant" for="terms">Saya menyetujui <a class="text-secondary font-semibold hover:underline" href="#">Syarat & Ketentuan</a> serta <a class="text-secondary font-semibold hover:underline" href="#">Kebijakan Privasi</a> RentHub.</label>
                </div>

                <button type="submit" class="w-full bg-primary text-white font-headline-md text-label-md py-md rounded-lg flex items-center justify-center gap-sm mt-lg hover:bg-primary/90 hover:scale-[1.01] active:scale-[0.98] transition-all cursor-pointer font-semibold">
                    <span>Daftar</span>
                    <span class="material-symbols-outlined">arrow_forward</span>
                </button>
            </form>

            <div class="relative my-xl">
                <div class="absolute inset-0 flex items-center"><div class="w-full border-t border-outline-variant"></div></div>
                <div class="relative flex justify-center text-label-sm"><span class="bg-surface-container-lowest px-md text-on-surface-variant">Atau daftar dengan</span></div>
            </div>

            <div class="flex gap-md">
                <a href="/auth/google" class="flex-1 border border-outline-variant rounded-lg py-sm flex items-center justify-center gap-sm hover:bg-surface-container-low hover:border-secondary active:scale-[0.98] transition-all cursor-pointer font-label-md text-label-md">
                    <img alt="Google" class="w-5 h-5" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAY0zT5qw9NU6-1jyK6Ss7E7SKeaB0EA71dmQBgG7Rt_pQR3_nYwRgbyIDTJ7PZobXCkyxMunomA-cnqWFd_w5Lrobu2yeJJliZex9po70tEH-u09Wu0fHdcWcz4fZxhBH7zDBGi1floScOKkL-6Xxh6iZPxzFrjyB_rpfVuDBk8jbAt30qqrJ7JEx4kzwFGTNEPCKQfqeyuhlq7zs27ZQYDO7tE5Wq8KaJuWIGcrek2RsDRnewIXGIfBKPh-hVWTT45bHtPDc7ojk"/>
                    <span>Google</span>
                </a>
            </div>

            <p class="mt-xl text-center font-body-md text-body-md text-on-surface-variant">
                Sudah punya akun? <a href="/login" class="text-secondary font-bold hover:underline">Masuk</a>
            </p>
        </div>
    </div>
</main>
@endsection

@section('scripts')
<script>
    document.querySelectorAll('input').forEach(input => {
        input.addEventListener('focus', () => {
            const icon = input.parentElement.querySelector('.material-symbols-outlined');
            if (icon) icon.style.color = '#006399';
        });
        input.addEventListener('blur', () => {
            const icon = input.parentElement.querySelector('.material-symbols-outlined');
            if (icon) icon.style.color = '#c1c8c2';
        });
    });
</script>
@endsection