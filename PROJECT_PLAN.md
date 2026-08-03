# Project Plan — RentHub (Indonesian)

## ✅ SUDAH DIMPLEMENTASIKAN (Bekerja)

| Fitur | Status |
|-------|--------|
| Auth: Register/Login/Logout, Roles (Admin/Seller/Customer) | ✅ |
| Spatie Permission + Filament Multi-Panel (Admin & Seller) | ✅ |
| Halaman Profil (conditional: Customer vs Vendor) | ✅ |
| Edit Profil (nama, email, store_name) | ✅ |
| Vendor CRUD Items (Create/Read/Update/Delete) | ✅ |
| Admin approve/reject items | ✅ |
| Vendor atur ketersediaan (is_available toggle) | ✅ |
| Category CRUD | ✅ |
| **SaaS Quota: Free=10 items, Premium=unlimited** | ✅ |
| **Quota Modal on 11th item attempt** | ✅ |
| **Premium badge / Upgrade Pro in header** | ✅ |
| Basic Pricing page (Basic/Pro/Enterprise) | ✅ |
| Midtrans Snap integration (dev fallback works) | ✅ |
| Rental flow: request → vendor approve → status | ✅ |
| Item status enum (pending/confirmed/completed/cancelled) | ✅ |
| Search + Category filter | ✅ |
| Material Symbols + Tailwind design system | ✅ |
| Product cards with hover animations | ✅ |
| Delete actions (single + bulk) on all admin resources | ✅ |

---

## ❌ BELUM DIMPLEMENTASIKAN (Major Gaps by Priority)

### Phase 2: Core Marketplace & SaaS Upgrade

| ID | Fitur | Catatan |
|----|-------|---------|
| **PAY-02** | Midtrans Webhook Callback (production) | Handler exists but needs proper testing with sandbox |
| **PAY-03, PAY-04, UI-11** | **Payment Success Page** (`/payment/success`) | Customer-facing Blade page dengan transaction summary |
| **PAY-05** | **Commission/Payout Auto-split** | Platform fee → payouts after payment success |
| **PAY-06, PAY-11** | **5-Tier Pricing** (Free/Starter/Bronze/Silver/Premium) | Current: Basic/Pro/Enterprise only |
| **PAY-07** | Auto-activate Premium on payment success | Dev fallback works; needs webhook confirmation |
| **PAY-12** | Manual "Cek Status Pembayaran" button | Fallback untuk webhook delays |

### Phase 3: Business Logic & Scheduler

| ID | Fitur | Catatan |
|----|-------|---------|
| **PAY-08** | **Auto-downgrade Scheduler** (`app:check-premium-status`) | Downgrade Premium→Free, auto-draft items >10 ke `draft` |
| **TRA-06** | **Late Fee Logic** (`late_fee`) | Form input denda saat vendor tandai barang kembali |
| **TRA-03** | **Return Status Handling** | `returned`/`damaged`/`lost` statuses + vendor actions |
| **TRA-04, UI-08** | **Cart/Wishlist System** | "Rak Pribadi" dengan tabs (Semua/Aktif/Wishlist) |
| **TRA-05** | Vendor transaction filter (status + date) | |
| **INV-07** | **Soft Delete Protection** | Prevent delete items dengan active rentals (pending/confirmed) |
| **INV-09, UI-16** | **Multi-image Upload** | Preview grid, drag-drop (currently single image) |
| **SEA-01, UI-14** | **Double Sorting** | Premium vendors first → then by rating |
| **SEA-03, UI-02** | **SideNav Category Filter** | Left sidebar di catalog page |

### Phase 4: Reporting & Polish

| ID | Fitur | Catatan |
|----|-------|---------|
| **REP-01** | **Admin Dashboard Stats** | Total users, transactions, platform revenue |
| **REP-02** | **Vendor Dashboard Stats** | Active items, transactions, revenue + quota widget |
| **REP-03, PAY-09** | **Export Laporan** (Excel/PDF) | Filament ExportAction di Rental/Payment resources |
| **REP-04** | Transaction filter (status + date) | Admin & Vendor panels |
| **NOT-01, NOT-02, NOT-03** | **WhatsApp Notifications (Twilio)** | Order confirmed, status changes, .env config |
| **UI-04** | **Product Detail Modal + Rental Calculator** | +/- durasi, live price calc |
| **UI-05** | **Checkout 2-Column Layout** | Left: order, Right: sticky price breakdown |
| **UI-06** | **Payment Method Selection** | Radio: CC / E-Wallet / Bank Transfer → Midtrans |
| **UI-07** | **Trust Badges** | "Protected by RentHub Guarantee" |
| **UI-09** | **Custom Login/Register** | Split layout, password toggle, Google sign-in |
| **UI-10** | **Full Footer** | 3 cols: brand, services, help + social media |
| **UI-11** | **Payment Success Page** | `/payment/success` dengan "Ke Profil" button |
| **UI-12** | **Customer Rental History Page** | Dedicated page dengan status filter |
| **UI-13** | **Full Conditional Profile** | Vendor: toko + sales stats; Customer: rentals + wishlist |

---

## 🗄️ Data Model Gaps

| Tabel | Kolom Missing |
|-------|---------------|
| `rentals` | `late_fee`, `returned_at`, `return_condition` (enum: good/damaged/lost) |
| `items` | `is_approved` (exists), `status` (pending/approved/rejected/draft) |
| `sellers` | `tier` (free/starter/bronze/silver/premium) — currently only `is_premium` boolean |
| `payments` | Proper status enum + webhook tracking |

---

## ❓ Keputusan yang Sudah Diambil

| No | Keputusan | Detail |
|----|-----------|--------|
| 1 | **Commission rate** | Hardcode 10% platform fee, nanti configurable per seller |
| 2 | **Late fee** | Fixed amount atau % dari daily rate? Vendor yang tentukan saat return |
| 3 | **Cart flow** | Session-only dulu, persist ke DB untuk logged-in users nanti |
| 4 | **Scheduler** | Command `app:check-premium-status` + cron prod |
| 5 | **Multi-Image** | **JSON column** (`items.images`) + `FileUpload::multiple()` — simpel, cukup MVP |
| 6 | **Soft Delete Protection** | Observer `Item::deleting` cek rental aktif (pending/confirmed) |
| 7 | **Midtrans** | Implement full production webhook nanti (skip untuk now) |
| 8 | **WhatsApp/Twilio** | **SKIP NOW** — ingatkan di session terakhir |
| 9 | **5-Tier Pricing** | Align ke PRD: Free/Starter/Bronze/Silver/Premium |

---

## 📦 Rencana Eksekusi (Phased)

### Phase 2A: Transaksi & Payment Flow (★★★) — **NEXT**
- [ ] **Payment Success Page** (`/payment/success`) — Blade page ringkasan + "Ke Profil"
- [ ] **Cart/Wishlist System** — Session-based, "Rak Pribadi" page dengan tabs
- [ ] **Checkout 2-Kolom Layout** — Kiri: item + kalkulator durasi, Kanan: sticky price breakdown
- [ ] **Payment Method Selection** — Radio: CC / E-Wallet / Bank Transfer → redirect Midtrans
- [ ] **Komisi/Payout Split** — On payment success: 10% platform fee → create `payouts` record

### Phase 2B: SaaS Upgrade Polish (★★★)
- [ ] **Manual "Cek Status" Button** — Fallback webhook, call Midtrans status API
- [ ] **Premium Auto-Aktivasi via Webhook** — Pastikan `is_premium`, `premium_until`, `max_listings=9999`
- [ ] **Align 5-Tier Pricing** — Update halaman pricing ke Free/Starter/Bronze/Silver/Premium

### Phase 3: Business Logic & Scheduler (★★★)
- [ ] **Auto-Downgrade Scheduler** — Command `app:check-premium-status` (daily cron)
- [ ] **Late Fee Logic** — Modal input `late_fee` saat vendor tandai `returned`
- [ ] **Return Status Handling** — Tambah `returned`/`damaged`/`lost` + action buttons
- [ ] **Soft Delete Protection** — Observer `Item::deleting` cek rental aktif

### Phase 4: Search, UI & Reporting (★★☆)
- [ ] **SideNav Category Filter** — Sidebar kiri katalog (desktop), collapsible mobile
- [ ] **Double Sorting** — `is_premium DESC` → rating/terbaru
- [ ] **Product Detail Modal + Rental Calculator** — +/- durasi, live price
- [ ] **Admin Dashboard Stats** — Users, transaksi, revenue, vendor aktif
- [ ] **Vendor Dashboard Stats** — Produk aktif, transaksi, pendapatan + quota widget
- [ ] **Export Actions** — `ExportAction::make()` Excel/PDF di Rental/Payment
- [ ] **Trust Badges** — "Protected by RentHub Guarantee"
- [ ] **Custom Login/Register** — Split layout, password toggle
- [ ] **Full Footer** — 3 cols: brand, layanan, bantuan + sosmed

### Phase 5: Multi-Image & Polish (★★☆)
- [ ] **Multi-Image Upload** — JSON column `items.images` + `FileUpload::multiple()`
- [ ] **Payment Success Page Polish** — Final UI
- [ ] **Customer Rental History Page** — Dedicated page filter status
- [ ] **Full Conditional Profile** — Vendor: toko + stats; Customer: riwayat + wishlist

---

## 🚀 Quick Start Checklist (Phase 2A)

```bash
# 1. Create migrations for missing columns
php artisan make:migration add_late_fee_returned_at_return_condition_to_rentals_table
php artisan make:migration add_status_images_to_items_table
php artisan make:migration add_tier_to_sellers_table
php artisan make:migration add_midtrans_fields_to_payments_table

# 2. Create scheduler command
php artisan make:command CheckPremiumStatus

# 3. Create Observer for soft delete protection
php artisan make:observer ItemObserver --model=Item

# 4. Start implementing Phase 2A features
```

---

## 📝 Catatan Tambahan

- **Midtrans Production**: Webhook handler sudah ada di `routes/web.php` (`/midtrans/notification`), butuh testing sandbox penuh sebelum production.
- **Twilio/WhatsApp**: Dikonfirmasi skip untuk sekarang. Akan diimplementasikan di akhir (Phase 4/5).
- **5-Tier Pricing**: PRD spesifikasikan Free/Starter/Bronze/Silver/Premium. Saat ini halaman pricing pakai Basic/Pro/Enterprise. Perlu align saat Phase 2B.
- **Pricing Page**: Sudah ada toggle Bulanan/Tahunan, Midtrans dev fallback. Tinggal update tier & benefits.

---

**Next Action:** Mulai Phase 2A — mulai dari migration columns lalu Payment Success Page + Cart/Wishlist + Checkout Flow.