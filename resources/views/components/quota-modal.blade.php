<div class="fixed inset-0 bg-primary/20 backdrop-blur-sm z-40 hidden flex items-center justify-center p-md" id="quota-modal">
    <div class="relative z-50 bg-surface-container-lowest w-full max-w-md rounded-xl border border-outline-variant/30 overflow-hidden flex flex-col" style="box-shadow: 0px 4px 12px rgba(1, 45, 29, 0.05);">
        <div class="bg-error-container px-lg pt-lg pb-md flex flex-col items-center text-center">
            <div class="w-12 h-12 bg-surface-container-lowest rounded-full flex items-center justify-center mb-sm shadow-sm">
                <span class="material-symbols-outlined text-error text-2xl" style="font-variation-settings: 'FILL' 1;">error</span>
            </div>
            <h2 class="font-headline-sm text-headline-sm text-on-error-container">Quota Penuh</h2>
            <p class="font-body-sm text-body-sm text-on-error-container/80 mt-xs">Anda telah mencapai batas maksimal listing produk.</p>
        </div>
        <div class="px-lg py-md">
            <div class="mb-md">
                <div class="flex justify-between items-end mb-xs">
                    <span class="font-label-sm text-label-sm text-on-surface-variant">Penggunaan Quota</span>
                    <span class="font-label-lg text-label-lg text-primary">{{ $used ?? 0 }} / {{ $max ?? 10 }}</span>
                </div>
                <div class="h-2 bg-surface-container-high rounded-full overflow-hidden">
                    <div class="h-full bg-error rounded-full" style="width: {{ $max > 0 ? min(100, ($used ?? 0) / $max * 100) : 0 }}%"></div>
                </div>
                <p class="font-label-xs text-on-surface-variant mt-xs text-right">{{ max(0, ($max ?? 10) - ($used ?? 0)) }} slot tersisa</p>
            </div>
            <div class="bg-surface-container p-sm rounded-lg mb-md border border-outline-variant/50">
                <div class="flex items-start gap-sm">
                    <span class="material-symbols-outlined text-secondary text-lg mt-xs" style="font-variation-settings: 'FILL' 1;">trending_up</span>
                    <div>
                        <h4 class="font-label-sm text-label-sm text-on-surface">Tingkatkan Visibilitas</h4>
                        <p class="font-body-xs text-body-xs text-on-surface-variant">Vendor premium rata-rata menerima 3x lebih banyak permintaan sewa.</p>
                    </div>
                </div>
            </div>
            <div class="flex gap-sm">
                <button class="flex-1 bg-surface-container-lowest border border-secondary text-secondary font-label-sm text-label-sm py-sm px-md rounded-lg transition-colors hover:bg-secondary-container/20 text-center cursor-pointer" onclick="closeQuotaModal()">
                    Nanti Saja
                </button>
                <a href="/pricing" class="flex-1 bg-primary text-on-primary font-label-sm text-label-sm py-sm px-md rounded-lg transition-transform active:scale-95 text-center flex items-center justify-center gap-xs shadow-sm cursor-pointer hover:bg-primary/90">
                    <span class="material-symbols-outlined text-lg" style="font-variation-settings: 'FILL' 1;">rocket_launch</span>
                    Upgrade
                </a>
            </div>
            <p class="text-center font-label-xs text-on-surface-variant mt-sm">
                Butuh bantuan? <a class="text-secondary hover:underline" href="#">Hubungi Support</a>
            </p>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function showQuotaModal() {
        const el = document.getElementById('quota-modal');
        if (el) { el.classList.remove('hidden'); document.body.style.overflow = 'hidden'; }
    }
    function closeQuotaModal() {
        const el = document.getElementById('quota-modal');
        if (el) { el.classList.add('hidden'); document.body.style.overflow = 'auto'; }
    }
    document.addEventListener('DOMContentLoaded', function() {
        const el = document.getElementById('quota-modal');
        if (el) {
            el.addEventListener('click', function(e) { if (e.target === this) closeQuotaModal(); });
            @if(($used ?? 0) >= ($max ?? 10))
            showQuotaModal();
            @endif
        }
    });
</script>
@endpush
