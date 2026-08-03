@extends('layouts.app', ['title' => 'Checkout | RentHub'])

@section('styles')
<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('services.midtrans.client_key') }}"></script>
@endsection

@section('content')
@if(!isset($checkout) && isset($snapToken))
<div class="min-h-screen flex items-center justify-center">
    <div class="text-center">
        <div class="w-16 h-16 border-4 border-primary border-t-transparent rounded-full animate-spin mx-auto mb-lg"></div>
        <h2 class="font-headline-md text-headline-md font-bold text-primary mb-sm">Memproses Pembayaran...</h2>
        <p class="font-body-md text-body-md text-on-surface-variant">Mohon tunggu, Anda akan diarahkan ke halaman pembayaran.</p>
    </div>
</div>
@endif

@if(isset($checkout))
<header class="sticky top-0 w-full z-50 bg-surface shadow-sm h-16 border-b border-outline-variant">
    <div class="flex justify-between items-center h-full px-gutter max-w-7xl mx-auto">
        <div class="flex items-center gap-sm">
            <a href="/" class="flex items-center justify-center w-10 h-10 hover:bg-surface-container-high rounded-full transition-all">
                <span class="material-symbols-outlined text-on-surface">arrow_back</span>
            </a>
            <a href="/" class="font-headline-md text-headline-md font-extrabold text-primary hover:opacity-80 transition-all">RentHub</a>
        </div>
        <div class="flex items-center gap-md">
            <span class="font-label-md text-label-md text-on-surface-variant flex items-center gap-base">
                <span class="material-symbols-outlined text-[18px]">lock</span>
                Secure Checkout
            </span>
        </div>
    </div>
</header>

<main class="max-w-7xl mx-auto px-gutter py-xl">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-lg items-start">
        <div class="lg:col-span-8 space-y-lg">
            <section class="bg-surface-container-lowest p-lg rounded-xl border border-outline-variant" style="box-shadow: 0px 4px 12px rgba(1, 45, 29, 0.05);">
                <h2 class="font-headline-md text-headline-md font-bold text-primary mb-md">Ringkasan Sewa</h2>
                <div class="flex flex-col md:flex-row gap-lg">
                    <div class="w-full md:w-48 h-32 rounded-lg overflow-hidden bg-surface-container">
                        <img class="w-full h-full object-cover" src="{{ $checkout['item_image'] ?? 'https://placehold.co/400x300?text=' . urlencode($checkout['item_name']) }}" alt="{{ $checkout['item_name'] }}"/>
                    </div>
                    <div class="flex-1 space-y-sm">
                        <div class="flex justify-between items-start">
                            <div>
                                <h3 class="font-headline-md text-headline-md font-bold">{{ $checkout['item_name'] }}</h3>
                                <p class="font-body-md text-on-surface-variant">{{ $checkout['item_description'] ?? '' }}</p>
                            </div>
                            <span class="bg-primary-fixed text-on-primary-fixed px-sm py-xs rounded text-label-sm font-label-sm">Verified Gear</span>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-md pt-base">
                            <div class="flex items-start gap-sm">
                                <span class="material-symbols-outlined text-primary" style="font-variation-settings: 'FILL' 1;">store</span>
                                <div>
                                    <p class="font-label-md text-label-md">Vendor</p>
                                    <p class="font-body-md text-on-surface-variant">{{ $checkout['vendor_name'] }}</p>
                                </div>
                            </div>
                            <div class="flex items-start gap-sm">
                                <span class="material-symbols-outlined text-primary" style="font-variation-settings: 'FILL' 1;">calendar_today</span>
                                <div>
                                    <p class="font-label-md text-label-md">Durasi Sewa</p>
                                    <p class="font-body-md text-on-surface-variant">{{ $checkout['days'] }} Hari ({{ now()->format('d M') }} - {{ now()->addDays($checkout['days'])->format('d M Y') }})</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="bg-surface-container-lowest p-lg rounded-xl border border-outline-variant" style="box-shadow: 0px 4px 12px rgba(1, 45, 29, 0.05);">
                <h2 class="font-headline-md text-headline-md font-bold text-primary mb-md">Durasi & Kalkulator</h2>
                <div class="bg-surface-container p-md rounded-lg mb-md">
                    <div class="flex items-center justify-between mb-md">
                        <span class="font-label-md text-label-md text-on-surface-variant">Harga per hari</span>
                        <span class="font-headline-md text-headline-md font-bold text-primary">Rp {{ number_format($checkout['price_per_day'], 0, ',', '.') }}</span>
                    </div>
                    <div class="flex items-center justify-center gap-md">
                        <button type="button" id="decrease-days" class="w-10 h-10 rounded-full bg-surface-container-lowest border border-outline-variant flex items-center justify-center text-on-surface hover:bg-primary hover:text-white hover:border-primary transition-all" aria-label="Kurangi hari">
                            <span class="material-symbols-outlined text-xl">remove</span>
                        </button>
                        <div class="text-center min-w-[80px]">
                            <p class="font-label-sm text-label-sm text-on-surface-variant">Durasi Sewa</p>
                            <p id="days-display" class="font-headline-lg text-headline-lg font-bold text-primary">{{ $checkout['days'] }} Hari</p>
                        </div>
                        <button type="button" id="increase-days" class="w-10 h-10 rounded-full bg-primary text-white flex items-center justify-center hover:bg-primary/90 transition-all" aria-label="Tambah hari">
                            <span class="material-symbols-outlined text-xl">add</span>
                        </button>
                    </div>
                    <input type="hidden" name="days" id="days-input" value="{{ $checkout['days'] }}">
                </div>
                <div class="grid grid-cols-2 gap-md text-sm">
                    <div class="bg-primary/5 p-sm rounded-lg">
                        <p class="font-label-sm text-primary/80">Tanggal Mulai</p>
                        <p id="start-date-display" class="font-body-md font-semibold text-on-surface">{{ now()->format('d M Y') }}</p>
                    </div>
                    <div class="bg-primary/5 p-sm rounded-lg">
                        <p class="font-label-sm text-primary/80">Tanggal Selesai</p>
                        <p id="end-date-display" class="font-body-md font-semibold text-on-surface">{{ now()->addDays($checkout['days'])->format('d M Y') }}</p>
                    </div>
                </div>
            </section>

            <section class="bg-surface-container-lowest p-lg rounded-xl border border-outline-variant" style="box-shadow: 0px 4px 12px rgba(1, 45, 29, 0.05);">
                <div class="space-y-md">
                    <label class="relative flex items-center p-md border-2 border-outline-variant rounded-lg cursor-pointer hover:border-primary transition-all has-[:checked]:border-primary has-[:checked]:bg-primary-fixed/10">
                        <input checked value="bank_transfer" class="hidden peer" name="payment" type="radio"/>
                        <span class="material-symbols-outlined text-primary mr-md">account_balance</span>
                        <div class="flex-1">
                            <p class="font-label-md text-label-md">Transfer Bank / Virtual Account</p>
                            <p class="font-label-sm text-label-sm text-on-surface-variant">BCA, Mandiri, BNI, atau BRI</p>
                        </div>
                        <span class="material-symbols-outlined text-outline-variant peer-checked:text-primary">check_circle</span>
                    </label>
                    <label class="relative flex items-center p-md border-2 border-outline-variant rounded-lg cursor-pointer hover:border-primary transition-all has-[:checked]:border-primary has-[:checked]:bg-primary-fixed/10">
                        <input value="e_wallet" class="hidden peer" name="payment" type="radio"/>
                        <span class="material-symbols-outlined text-primary mr-md">account_balance_wallet</span>
                        <div class="flex-1">
                            <p class="font-label-md text-label-md">E-Wallet (OVO / GoPay / Dana)</p>
                            <p class="font-label-sm text-label-sm text-on-surface-variant">Integrasi langsung dengan aplikasi mobile</p>
                        </div>
                        <span class="material-symbols-outlined text-outline-variant peer-checked:text-primary">check_circle</span>
                    </label>
                    <label class="relative flex items-center p-md border-2 border-outline-variant rounded-lg cursor-pointer hover:border-primary transition-all has-[:checked]:border-primary has-[:checked]:bg-primary-fixed/10">
                        <input value="credit_card" class="hidden peer" name="payment" type="radio"/>
                        <span class="material-symbols-outlined text-primary mr-md">credit_card</span>
                        <div class="flex-1">
                            <p class="font-label-md text-label-md">Kartu Kredit / Debit</p>
                            <p class="font-label-sm text-label-sm text-on-surface-variant">Visa, Mastercard, JCB, atau Amex</p>
                        </div>
                        <span class="material-symbols-outlined text-outline-variant peer-checked:text-primary">check_circle</span>
                    </label>
                </div>
            </section>
        </div>

        <aside class="lg:col-span-4 sticky top-24">
            <div class="bg-surface-container-lowest p-lg rounded-xl border border-outline-variant space-y-md" style="box-shadow: 0px 4px 12px rgba(1, 45, 29, 0.05);">
                <h2 class="font-headline-md text-headline-md font-bold text-primary">Ringkasan</h2>
                <div class="space-y-sm">
                    <div class="flex justify-between items-center text-on-surface-variant">
                        <span class="font-body-md text-body-md">Biaya sewa ({{ $checkout['days'] }} hari)</span>
                        <span class="font-body-md text-body-md">Rp {{ number_format($checkout['total_price'], 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between items-center text-on-surface-variant">
                        <div class="flex items-center gap-xs">
                            <span class="font-body-md text-body-md">Biaya Layanan</span>
                            <span class="material-symbols-outlined text-[16px] cursor-help" title="Biaya admin untuk perlindungan transaksi">info</span>
                        </div>
                        <span class="font-body-md text-body-md">Rp {{ number_format($checkout['total_price'] * 0.05, 0, ',', '.') }}</span>
                    </div>
                </div>
                <hr class="border-outline-variant"/>
                <div class="flex justify-between items-end">
                    <div>
                        <p class="font-label-sm text-label-sm text-on-surface-variant">Total Pembayaran</p>
                        <p class="font-headline-md text-headline-md font-bold text-primary">Rp {{ number_format($checkout['total_price'] + ($checkout['total_price'] * 0.05), 0, ',', '.') }}</p>
                    </div>
                </div>
                <div class="pt-md">
                    <form method="POST" action="/checkout/pay">
                        @csrf
                        <input type="hidden" name="payment" id="selected-payment" value="bank_transfer">
                        <button type="submit" class="w-full bg-primary text-white py-md rounded-lg font-headline-md text-headline-md font-bold hover:bg-primary/90 hover:scale-[1.01] active:scale-[0.98] transition-all cursor-pointer shadow-md">
                            Bayar Sekarang
                        </button>
                    </form>
                </div>
                <div class="pt-md flex items-center justify-center gap-sm text-on-surface-variant">
                    <span class="material-symbols-outlined text-[18px]">verified_user</span>
                    <p class="font-label-sm text-label-sm">Dilindungi oleh RentHub Guarantee</p>
                </div>
            </div>

            <div class="mt-md p-md bg-surface-container-low rounded-lg border border-outline-variant flex items-center gap-md">
                <div class="w-10 h-10 rounded-full bg-primary-container flex items-center justify-center text-white">
                    <span class="material-symbols-outlined">support_agent</span>
                </div>
                <div>
                    <p class="font-label-md text-label-md">Butuh bantuan?</p>
                    <a class="text-secondary font-label-sm text-label-sm hover:underline" href="#">Hubungi support lokal</a>
                </div>
            </div>
        </aside>
    </div>
</main>
@endif
@endsection

@section('scripts')
@if(isset($snapToken))
<script>
    const rentalId = {{ session('rental_id') }};
    const paymentInfo = @json(session('payment_info'));
    snap.pay('{{ $snapToken }}', {
        onSuccess: function(result) {
            window.location.href = '/payment/success?transaction_id=RENT-' + rentalId + '&item=' + encodeURIComponent(paymentInfo.item_name) + '&duration=' + paymentInfo.days + '+Hari&total=' + paymentInfo.total_price + '&method=' + result.payment_type;
        },
        onPending: function(result) {
            window.location.href = '/payment/success?transaction_id=RENT-' + rentalId + '&status=pending';
        },
        onError: function(result) {
            window.location.href = '/';
        }
    });
</script>
@endif

@if(isset($checkout))
<script>
    // Rental Calculator Logic
    const pricePerDay = {{ $checkout['price_per_day'] }};
    let days = {{ $checkout['days'] }};
    const minDays = 1;
    const maxDays = 30;

    const daysInput = document.getElementById('rental-days');
    const pricePerDayEl = document.getElementById('price-per-day');
    const serviceFeeEl = document.getElementById('service-fee');
    const totalPriceEl = document.getElementById('total-price');
    const durationTextEl = document.getElementById('duration-text');
    const checkoutForm = document.querySelector('form[action="/checkout/pay"]');

    function formatRupiah(number) {
        return 'Rp ' + number.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    function updateCalculation() {
        const subtotal = pricePerDay * days;
        const serviceFee = Math.round(subtotal * 0.05);
        const total = subtotal + serviceFee;

        daysInput.value = days;
        pricePerDayEl.textContent = formatRupiah(subtotal);
        serviceFeeEl.textContent = formatRupiah(serviceFee);
        totalPriceEl.textContent = formatRupiah(total);

        // Update duration text
        const endDate = new Date();
        endDate.setDate(endDate.getDate() + days);
        const startStr = new Date().toLocaleDateString('id-ID', { day: '2-digit', month: 'short' });
        const endStr = endDate.toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' });
        durationTextEl.textContent = days + ' Hari (' + startStr + ' - ' + endStr + ')';

        // Update hidden input in form
        const daysInput = document.getElementById('checkout-days');
        if (daysInput) daysInput.value = days;
    }

    document.getElementById('decrease-days')?.addEventListener('click', function() {
        if (days > minDays) {
            days--;
            updateCalculation();
        }
    });

    document.getElementById('increase-days')?.addEventListener('click', function() {
        if (days < maxDays) {
            days++;
            updateCalculation();
        }
    });

    daysInput?.addEventListener('change', function() {
        let val = parseInt(this.value);
        if (isNaN(val) || val < minDays) val = minDays;
        if (val > maxDays) val = maxDays;
        days = val;
        updateCalculation();
    });

    // Payment method selection
    document.querySelectorAll('input[name="payment"]').forEach(radio => {
        radio.addEventListener('change', function() {
            document.getElementById('selected-payment').value = this.value;
        });
    });

    // Initialize
    updateCalculation();
</script>
@endif
@endsection