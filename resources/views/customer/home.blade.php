@extends('layouts.app', ['title' => 'RentHub - Marketplace Rental Terpercaya'])

@section('content')
<header class="bg-surface/80 backdrop-blur-md sticky top-0 border-b border-outline-variant/30 z-50 shadow-sm">
    <div class="max-w-7xl mx-auto flex justify-between items-center px-gutter py-md w-full">
        <div class="flex items-center gap-sm">
            <a href="/" class="font-headline-md text-headline-md font-extrabold text-primary hover:opacity-80 transition-all">RentHub</a>
        </div>
        <div class="hidden md:flex flex-1 max-w-md mx-xl relative">
            <input class="w-full pl-xl pr-md py-sm bg-surface-container-low border border-outline-variant rounded-full text-body-md focus:ring-2 focus:ring-secondary focus:border-transparent outline-none transition-all" id="search-input" placeholder="Cari alat camping, kamera, atau motor..." type="text" onkeyup="filterSearch()"/>
            <span class="material-symbols-outlined absolute left-md top-1/2 -translate-y-1/2 text-on-surface-variant">search</span>
        </div>
        <nav class="flex items-center gap-lg">
            @auth
            <div class="flex items-center gap-sm">
                <button class="flex items-center justify-center w-9 h-9 rounded-full hover:bg-surface-container-high transition-all relative nav-link active-nav" onclick="switchTab('catalog')" title="Katalog">
                    <span class="material-symbols-outlined text-secondary">grid_view</span>
                </button>
                <button class="flex items-center justify-center w-9 h-9 rounded-full hover:bg-surface-container-high transition-all relative" onclick="switchTab('wishlist')" title="Rak Pribadi">
                    <span class="material-symbols-outlined text-on-surface-variant">shopping_bag</span>
                    <span class="absolute -top-0.5 -right-0.5 flex items-center justify-center w-4 h-4 bg-secondary text-white text-[10px] rounded-full" id="wishlist-badge">{{ auth()->user()->wishlistItems()->count() }}</span>
                </button>
                <a href="/cart" class="flex items-center justify-center w-9 h-9 rounded-full hover:bg-surface-container-high transition-all relative" title="Keranjang">
                    <span class="material-symbols-outlined text-on-surface-variant">shopping_cart</span>
                    <span class="absolute -top-0.5 -right-0.5 flex items-center justify-center w-4 h-4 bg-secondary text-white text-[10px] rounded-full" id="cart-badge">{{ auth()->user()->cartItems()->count() }}</span>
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
        </nav>
    </div>
</header>

<main class="max-w-7xl mx-auto flex min-h-screen">
    <aside class="hidden lg:flex flex-col gap-sm p-md border-r border-outline-variant h-[calc(100vh-72px)] sticky top-[72px] w-64 flex-shrink-0 bg-surface" id="side-nav">
        <nav class="flex flex-col gap-xs">
            <button class="flex items-center gap-sm p-sm bg-primary-container text-on-primary-container font-bold rounded-lg w-full text-left transition-all cursor-pointer active:scale-[0.98]" onclick="filterCategory('all', this)"><span class="material-symbols-outlined">grid_view</span><span class="text-label-md font-label-md">Semua Kategori</span></button>
            <button class="flex items-center gap-sm p-sm text-on-surface-variant hover:bg-surface-container-high hover:text-secondary rounded-lg w-full text-left transition-all cursor-pointer active:scale-[0.98]" onclick="filterCategory('Elektronik', this)"><span class="material-symbols-outlined">devices</span><span class="text-label-md font-label-md">Elektronik</span></button>
            <button class="flex items-center gap-sm p-sm text-on-surface-variant hover:bg-surface-container-high hover:text-secondary rounded-lg w-full text-left transition-all cursor-pointer active:scale-[0.98]" onclick="filterCategory('Kamera', this)"><span class="material-symbols-outlined">photo_camera</span><span class="text-label-md font-label-md">Kamera</span></button>
            <button class="flex items-center gap-sm p-sm text-on-surface-variant hover:bg-surface-container-high hover:text-secondary rounded-lg w-full text-left transition-all cursor-pointer active:scale-[0.98]" onclick="filterCategory('Camping', this)"><span class="material-symbols-outlined">swipe_left_alt</span><span class="text-label-md font-label-md">Camping</span></button>
            <button class="flex items-center gap-sm p-sm text-on-surface-variant hover:bg-surface-container-high hover:text-secondary rounded-lg w-full text-left transition-all cursor-pointer active:scale-[0.98]" onclick="filterCategory('Alat Pesta', this)"><span class="material-symbols-outlined">celebration</span><span class="text-label-md font-label-md">Alat Pesta</span></button>
            <button class="flex items-center gap-sm p-sm text-on-surface-variant hover:bg-surface-container-high hover:text-secondary rounded-lg w-full text-left transition-all cursor-pointer active:scale-[0.98]" onclick="filterCategory('Kendaraan', this)"><span class="material-symbols-outlined">directions_car</span><span class="text-label-md font-label-md">Kendaraan</span></button>
        </nav>
    </aside>

    <section class="flex-1 overflow-y-auto pt-sm px-md pb-xl">
        <div class="tab-pane" id="tab-catalog">
            <div class="mb-xl">
                <div class="flex justify-between items-center mb-md">
                    <h2 class="text-headline-md font-headline-md text-primary">Rekomendasi Terpopuler</h2>
                    <button class="text-label-md font-semibold text-secondary hover:text-secondary/80 hover:underline transition-all cursor-pointer" onclick="filterCategory('all', document.querySelector('#side-nav button:first-child'))">Lihat Semua</button>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-md" id="product-grid">
                    @forelse($items as $item)
                    <div class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden card-hover transition-all cursor-pointer flex flex-col h-full product-card" data-category="{{ $item->category->name ?? '' }}">
                        <div class="relative h-48 w-full" onclick="openDetail('{{ $item->id }}', '{{ $item->name }}', {{ $item->price_per_day }}, '{{ $item->description }}', '{{ $item->image ?? '' }}')">
                            <img alt="{{ $item->name }}" class="w-full h-full object-cover" src="{{ $item->image ?? 'https://placehold.co/400x300?text=' . urlencode($item->name) }}"/>
                            <div class="absolute top-sm right-sm bg-white/80 p-1 rounded-full shadow-sm">
                                <form method="POST" action="{{ route('wishlist.add', $item->id) }}" class="inline" onclick="event.stopPropagation()">
                                    @csrf
                                    <button type="submit" class="p-1 text-on-surface-variant hover:text-error transition-colors" title="Tambah ke Rak Pribadi" aria-label="Tambah ke Rak Pribadi">
                                        <span class="material-symbols-outlined text-base">{{ auth()->check() && auth()->user()->wishlistItems()->where('item_id', $item->id)->exists() ? 'favorite' : 'favorite_border' }}</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                        <div class="p-md flex flex-col flex-1">
                            <h3 class="text-label-md font-bold text-primary mb-xs line-clamp-1">{{ $item->name }}</h3>
                            <p class="text-label-sm text-on-surface-variant mb-xs flex items-center gap-xs">
                                <span class="material-symbols-outlined text-sm">store</span>
                                {{ $item->seller->store_name ?? $item->seller->user->name ?? 'Vendor' }}
                            </p>
                            <p class="text-headline-sm font-headline-sm text-secondary mb-md">Rp {{ number_format($item->price_per_day, 0, ',', '.') }}<span class="text-label-sm text-on-surface-variant font-normal">/hari</span></p>
                            <div class="mt-auto flex gap-sm">
                                <button class="flex-1 py-sm bg-primary text-white text-label-md font-semibold rounded-lg hover:bg-primary/90 hover:scale-[1.02] active:scale-[0.98] transition-all cursor-pointer shadow-md" onclick="event.stopPropagation(); openDetail('{{ $item->id }}', '{{ $item->name }}', {{ $item->price_per_day }}, '{{ $item->description }}', '{{ $item->image ?? '' }}')">Sewa</button>
                                @auth
                                <form method="POST" action="{{ route('cart.add', $item->id) }}" class="inline" onclick="event.stopPropagation()">
                                    @csrf
                                    <button type="submit" class="py-sm px-sm bg-surface-container border border-outline-variant text-on-surface-variant rounded-lg hover:bg-primary-container hover:text-primary hover:border-primary transition-all cursor-pointer" title="Masukkan ke Keranjang">
                                        <span class="material-symbols-outlined text-lg">add_shopping_cart</span>
                                    </button>
                                </form>
                                @endauth
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="col-span-full text-center py-xl text-on-surface-variant">
                        <span class="material-symbols-outlined text-[64px] text-outline-variant mb-md">inventory_2</span>
                        <p class="font-body-md">Belum ada barang tersedia.</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="tab-pane hidden" id="tab-wishlist">
            <h2 class="text-headline-md font-headline-md text-primary mb-md">Rak Pribadi Anda</h2>
            <div class="bg-surface-container border border-outline-variant rounded-xl p-xl flex flex-col items-center justify-center text-center opacity-60">
                <span class="material-symbols-outlined text-[64px] mb-md text-on-surface-variant">shopping_basket</span>
                <h3 class="text-headline-sm font-bold text-primary">Rak Anda Masih Kosong</h3>
                <p class="text-body-md text-on-surface-variant max-w-sm">Jelajahi katalog dan simpan barang yang ingin Anda sewa di sini untuk akses cepat.</p>
                <button class="mt-lg px-lg py-sm bg-primary text-white rounded-lg font-semibold hover:bg-primary/90 hover:scale-[1.02] active:scale-[0.98] transition-all cursor-pointer shadow-md" onclick="switchTab('catalog')">Lihat Katalog</button>
            </div>
        </div>
    </section>
</main>

<div class="fixed inset-0 z-[60] flex items-center justify-center bg-primary/40 backdrop-blur-sm hidden p-md" id="detail-modal">
    <div class="bg-white w-full max-w-4xl max-h-[90vh] rounded-2xl overflow-hidden flex flex-col md:flex-row modal-enter shadow-2xl relative">
        <button class="absolute top-md right-md bg-white/80 p-xs rounded-full hover:bg-white z-10 shadow-md flex items-center justify-center cursor-pointer hover:scale-110 active:scale-95 transition-all" onclick="closeModal('detail-modal')"><span class="material-symbols-outlined">close</span></button>
        <div class="w-full md:w-1/2 h-64 md:h-full bg-cover bg-center" id="detail-img" style="background-image: url('')"></div>
        <div class="w-full md:w-1/2 p-lg overflow-y-auto bg-surface">
            <div class="flex items-center gap-xs text-secondary mb-xs">
                <span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1;">star</span>
                <span class="text-label-md font-bold">4.9 (24 ulasan)</span>
            </div>
            <h2 class="text-headline-md text-headline-md text-primary mb-sm" id="detail-title">Nama Produk</h2>
            <p class="text-label-sm text-on-surface-variant mb-sm flex items-center gap-xs" id="detail-vendor">
                <span class="material-symbols-outlined text-sm">store</span>
                <span>Vendor</span>
            </p>
            <p class="text-body-md text-on-surface-variant mb-lg" id="detail-desc">Deskripsi lengkap produk akan muncul di sini.</p>
            <form id="rental-form" method="POST" action="/rental/store">
                @csrf
                <input type="hidden" name="item_id" id="rental-item-id" value=""/>
                <input type="hidden" name="days" id="rental-days-input" value="1"/>
                <input type="hidden" name="total_price" id="rental-total-input" value="0"/>
                <div class="bg-surface-container-low p-md rounded-xl mb-lg">
                    <h4 class="text-label-md font-bold mb-sm">Kalkulator Sewa</h4>
                    <div class="flex flex-col gap-sm">
                        <div class="flex justify-between items-center">
                            <span class="text-label-sm">Durasi Sewa (Hari)</span>
                            <div class="flex items-center gap-md">
                                <button type="button" class="w-8 h-8 border border-outline rounded-full flex items-center justify-center hover:bg-white hover:border-secondary active:scale-90 transition-all cursor-pointer" onclick="adjustDays(-1)">-</button>
                                <span class="font-bold w-4 text-center" id="rental-days">1</span>
                                <button type="button" class="w-8 h-8 border border-outline rounded-full flex items-center justify-center hover:bg-white hover:border-secondary active:scale-90 transition-all cursor-pointer" onclick="adjustDays(1)">+</button>
                            </div>
                        </div>
                        <div class="border-t border-outline-variant/30 pt-sm flex justify-between items-center">
                            <span class="text-label-md font-bold">Estimasi Total</span>
                            <span class="text-headline-sm font-headline-sm text-secondary" id="total-price">Rp 0</span>
                        </div>
                    </div>
                </div>
                <div class="flex gap-sm">
                    <button type="submit" class="flex-1 py-md bg-primary text-white font-semibold rounded-xl hover:bg-primary/90 hover:scale-[1.02] active:scale-[0.98] transition-all cursor-pointer shadow-lg">Sewa Sekarang</button>
                    @auth
                    <button type="button" onclick="addToCartFromModal()" class="py-md px-lg bg-surface-container border border-outline-variant text-on-surface-variant font-semibold rounded-xl hover:bg-primary-container hover:text-primary hover:border-primary transition-all cursor-pointer">
                        <span class="material-symbols-outlined text-lg align-middle">add_shopping_cart</span>
                        Keranjang
                    </button>
                    @endauth
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    let currentPrice = 0, days = 1, currentItemId = null;

    function openModal(id) { document.getElementById(id).classList.remove('hidden'); document.body.style.overflow = 'hidden'; }
    function closeModal(id) { document.getElementById(id).classList.add('hidden'); document.body.style.overflow = 'auto'; }

    function openDetail(itemId, title, price, desc, img) {
        currentItemId = itemId;
        currentPrice = price;
        days = 1;
        document.getElementById('detail-title').innerText = title;
        document.getElementById('detail-desc').innerText = desc;
        document.getElementById('detail-img').style.backgroundImage = `url('${img}')`;
        document.getElementById('rental-item-id').value = itemId;
        updateTotal();
        openModal('detail-modal');
    }

    function adjustDays(n) {
        days = Math.max(1, days + n);
        updateTotal();
    }

    function addToCartFromModal() {
        if (!currentItemId) return;
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '/cart/' + currentItemId;
        const csrf = document.createElement('input');
        csrf.type = 'hidden';
        csrf.name = '_token';
        csrf.value = '{{ csrf_token() }}';
        form.appendChild(csrf);
        document.body.appendChild(form);
        form.submit();
    }

    function updateTotal() {
        document.getElementById('rental-days').innerText = days;
        document.getElementById('rental-days-input').value = days;
        const total = days * currentPrice;
        document.getElementById('total-price').innerText = `Rp ${total.toLocaleString('id-ID')}`;
        document.getElementById('rental-total-input').value = total;
    }

    document.getElementById('rental-form').addEventListener('submit', function(e) {
        @auth
            return true;
        @else
            e.preventDefault();
            window.location.href = '/login';
        @endauth
    });

    function switchTab(tabId) {
        document.querySelectorAll('.tab-pane').forEach(el => el.classList.add('hidden'));
        document.getElementById('tab-' + tabId).classList.remove('hidden');
        const catalogIcon = document.querySelector('.nav-link[onclick*="switchTab(\'catalog\'"] .material-symbols-outlined');
    const wishlistIcon = document.querySelector('button[onclick*="switchTab(\'wishlist\'"] .material-symbols-outlined');
    if (tabId === 'wishlist') {
        if (catalogIcon) catalogIcon.classList.remove('text-secondary');
        if (wishlistIcon) wishlistIcon.classList.add('text-secondary');
        const sn = document.getElementById('side-nav');
        if (sn) { sn.classList.add('lg:hidden'); sn.classList.remove('lg:flex'); }
    } else {
        if (catalogIcon) catalogIcon.classList.add('text-secondary');
        if (wishlistIcon) wishlistIcon.classList.remove('text-secondary');
        const sn = document.getElementById('side-nav');
        if (sn) { sn.classList.remove('lg:hidden'); sn.classList.add('lg:flex'); }
    }
    }

    // Check URL param for wishlist tab
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('tab') === 'wishlist') {
        switchTab('wishlist');
    }

    function filterCategory(category, btn) {
        document.querySelectorAll('#side-nav button').forEach(b => {
            b.classList.remove('bg-primary-container', 'text-on-primary-container');
            b.classList.add('text-on-surface-variant', 'hover:bg-surface-container-high', 'hover:text-secondary');
        });
        btn.classList.remove('text-on-surface-variant', 'hover:bg-surface-container-high', 'hover:text-secondary');
        btn.classList.add('bg-primary-container', 'text-on-primary-container');

        const cards = document.querySelectorAll('#product-grid .product-card');
        let visibleCount = 0;
        cards.forEach(card => {
            if (category === 'all' || card.dataset.category === category) {
                card.style.display = '';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });

        const emptyMsg = document.getElementById('filter-empty');
        if (visibleCount === 0) {
            if (!emptyMsg) {
                const msg = document.createElement('div');
                msg.id = 'filter-empty';
                msg.className = 'col-span-full text-center py-xl text-on-surface-variant';
                msg.innerHTML = '<span class="material-symbols-outlined text-[64px] text-outline-variant mb-md">search_off</span><p class="font-body-md">Tidak ada barang di kategori ini.</p>';
                document.getElementById('product-grid').appendChild(msg);
            }
        } else if (emptyMsg) {
            emptyMsg.remove();
        }
    }

    function filterSearch() {
        const query = document.getElementById('search-input').value.toLowerCase();
        const cards = document.querySelectorAll('#product-grid .product-card');
        cards.forEach(card => {
            const title = card.querySelector('h3').innerText.toLowerCase();
            if (title.includes(query)) {
                card.style.display = '';
            } else {
                card.style.display = 'none';
            }
        });
    }

    document.querySelectorAll('.material-symbols-outlined').forEach(icon => {
        if (icon.innerText === 'favorite') {
            icon.addEventListener('click', e => {
                e.stopPropagation();
                const filled = icon.style.fontVariationSettings.includes("'FILL' 1");
                icon.style.fontVariationSettings = filled ? "'FILL' 0" : "'FILL' 1";
                icon.classList.toggle('text-error', !filled);
            });
        }
    });
</script>
@endsection