# MASTER PROJECT CONTEXT – AGRILINK

> **Tujuan Dokumen:** Referensi teknis menyeluruh berdasarkan kondisi aktual source code repository `c:\laragon\www\Agrilink` per 2026-12-11 untuk digunakan sebagai konteks pengembangan berkelanjutan bersama AI Assistant (ChatGPT).

---

## 1. Identitas dan Deskripsi Proyek

- **Nama Proyek:** AgriLink
- **Judul Proyek:** Pengembangan AgriLink sebagai Sistem Informasi Terintegrasi untuk Pengelolaan Usaha Pertanian.
- **Deskripsi:** Sistem informasi berbasis web untuk membantu petani mengelola usaha pertanian secara terintegrasi—mulai dari perencanaan lahan, estimasi kebutuhan dan modal, pengadaan kebutuhan pertanian (saprotan) melalui marketplace, pencatatan hasil panen, hingga penjualan hasil panen kepada pembeli (buyer).
- **Dokumen Referensi Internal:** `AgriLink_PRD.md` (PRD) dan folder `reff/` (prototipe HTML/CSS/JS statis).

---

## 2. Tujuan dan Ruang Lingkup Sistem

1. Membantu petani mengelola profil lahan dan merencanakan kegiatan tanam.
2. Mempermudah perhitungan kebutuhan saprotan dan estimasi modal pertanian (serta pencatatan biaya aktual).
3. Memfasilitasi pengadaan saprotan melalui marketplace (Petani ↔ Supplier) lengkap dengan checkout, pemilihan pengiriman/pickup, pembayaran (Bank Transfer & QRIS), dan verifikasi admin.
4. Membantu petani mencatat hasil panen berdasarkan rencana tanam.
5. Memfasilitasi penjualan hasil panen melalui marketplace (Petani ↔ Buyer).
6. Menyediakan panel admin untuk manajemen pengguna, moderasi produk/listing, verifikasi pembayaran, konfigurasi rekening/ongkir, dan audit log.

---

## 3. Jenis Pengguna dan Hak Akses

Terdapat 4 peran (`role`) dalam sistem:

| Role | Hak Akses Utama (Implementasi Aktual) |
|---|---|
| `petani` | Dashboard petani, CRUD lahan (`farms`) & rencana tanam (`farm_plans`), estimasi modal (`estimates`, `estimate_items`), belanja saprotan + checkout + pembayaran + upload bukti bayar, pencatatan panen (`harvest_records`), listing pasar hasil tani (`harvest_listings`), kelola pesanan masuk dari buyer (`sales_orders`), langganan (`subscriptions`). |
| `supplier` | Dashboard supplier, kelola katalog produk saprotan (`products`), kelola pesanan saprotan masuk (`supply_orders`) beserta update status & nomor resi. |
| `buyer` | Dashboard buyer, lihat katalog hasil panen (`harvest_listings`), buat pesanan hasil panen (`sales_orders`), lihat riwayat pesanan. |
| `admin` | Dashboard admin, manajemen user (toggle status `active`/`suspended`/`inactive`), moderasi produk & listing, audit log (`admin_audit_logs`), verifikasi pembayaran & update status transaksi (`supply_orders`), kelola rekening bank (`bank_accounts`), konfigurasi pembayaran (`payment_configs`), dan tarif pengiriman (`shipping_rates`). |

> [!IMPORTANT]
> **Temuan Aktual Mekanisme Role:** Pada tabel `users`, kolom `role` bertipe `ENUM('petani', 'supplier', 'buyer', 'admin')` (single-role per akun), dan `RoleFilter` memeriksa `session()->get('user_role')`. **Saat ini belum ada fitur multi-role atau role-switching dalam satu akun**; setiap akun hanya memiliki satu peran tetap.

---

## 4. Teknologi yang Digunakan

Berdasarkan `composer.json`, `.env`, dan source code:
- **Backend:** PHP `^8.1` dengan **CodeIgniter 4** (`codeigniter4/framework: ^4.0`), arsitektur MVC.
- **Database:** MySQL (driver `MySQLi`, nama database di `.env`: `agrilink_db`).
- **Frontend:** HTML5, CSS3 native (`public/assets/css/style.css`, `saprotan-marketplace.css`), JavaScript vanilla (`public/assets/js/app.js`, `saprotan-marketplace.js`), SVG inline icons. Tidak menggunakan Bootstrap, Tailwind, jQuery, atau framework JS eksternal.
- **Library/Custom Service:** `App\Libraries\QrisGatewayService` (layanan internal untuk simulasi/integrasi QRIS).
- **Dev Dependencies (`composer.json`):** `phpunit/phpunit`, `fakerphp/faker`, `mikey179/vfsstream`.
- **Version Control:** Git & GitHub.

---

## 5. Struktur Folder Proyek

```text
Agrilink/
├── app/
│   ├── Config/          # App, Database, Filters, Routes, Validation, dll.
│   ├── Controllers/     # AdminController, AuthController, BaseController, BuyerController, CheckoutController, Home, PetaniController, SupplierController
│   ├── Database/
│   │   ├── Migrations/  # 8 file migrasi (2026-12-06 & 2026-12-09)
│   │   └── Seeds/       # DatabaseSeeder, UserSeeder, FarmSeeder, ProductSeeder, PaymentSeeder, SubscriptionPlanSeeder
│   ├── Filters/         # AuthFilter, RoleFilter
│   ├── Libraries/       # QrisGatewayService.php
│   ├── Models/          # 21 file Model
│   └── Views/
│       ├── admin/       # audit, dashboard, moderasi, rekening, transaksi, transaksi_detail, users
│       ├── auth/        # login, profile, register
│       ├── buyer/       # dashboard, katalog, pesanan
│       ├── layouts/     # main.php
│       ├── partials/    # alerts.php, header.php, sidebar.php
│       ├── petani/      # checkout, dashboard, estimasi, lahan, langganan, order_detail, panen, pasar, payment, payment_confirmation, pesanan, saprotan + components/
│       └── supplier/    # dashboard, katalog, pesanan
├── public/
│   ├── assets/css/      # style.css, saprotan-marketplace.css
│   ├── assets/js/       # app.js, saprotan-marketplace.js
│   ├── assets/images/   # SVG produk default
│   └── uploads/         # products/, proofs/
├── reff/                # Referensi desain HTML/CSS/JS statis (Google Stitch)
├── tests/               # Unit/Feature test bawaan CI4
├── writable/            # Cache, logs, session, uploads sementara
├── .env                 # Konfigurasi environment & database lokal
├── AgriLink_PRD.md      # Dokumen PRD
└── composer.json        # Dependensi PHP & CI4
```

---

## 6. Arsitektur Aplikasi

- **Pola:** MVC (Model-View-Controller) bawaan CodeIgniter 4.
- **Autentikasi & Otorisasi:**
  - `AuthFilter` (`auth`): Memastikan `session()->get('isLoggedIn')` bernilai true.
  - `RoleFilter` (`role:<nama_role>`): Memastikan user login dan `user_role` sesuai dengan parameter route.
- **Layouting View:** Menggunakan `app/Views/layouts/main.php` yang memuat `partials/sidebar.php`, `partials/header.php`, dan `partials/alerts.php`, kecuali halaman `auth/login.php` dan `auth/register.php` yang berdiri sendiri.
- **Keamanan:** Password di-hash dengan `password_hash(..., PASSWORD_DEFAULT)` dan diverifikasi dengan `password_verify()`. **Catatan:** Filter `csrf` global di `app/Config/Filters.php` masih dikomentari (`// 'csrf'`).

---

## 7. Struktur dan Relasi Database

Nama database pada `.env`: `agrilink_db`. Terdapat **19 tabel** yang didefinisikan melalui 8 file migrasi:

1. `users` (PK: `id`) — Data akun & role (`petani`, `supplier`, `buyer`, `admin`).
2. `farms` (PK: `id`, FK: `owner_id -> users.id`) — Profil lahan petani.
3. `farm_plans` (PK: `id`, FK: `farm_id -> farms.id`, `created_by -> users.id`) — Rencana tanam.
4. `estimates` (PK: `id`, FK: `farm_plan_id -> farm_plans.id`, `created_by -> users.id`) — Header estimasi modal.
5. `estimate_items` (PK: `id`, FK: `estimate_id -> estimates.id`, `product_id` nullable) — Rincian item estimasi.
6. `products` (PK: `id`, FK: `supplier_id -> users.id`) — Produk saprotan milik supplier.
7. `supply_orders` (PK: `id`, FK: `buyer_id -> users.id`, `supplier_id -> users.id`) — Pesanan saprotan (diperluas dengan kolom alamat, metode kirim, resi, pembayaran).
8. `supply_order_items` (PK: `id`, FK: `supply_order_id -> supply_orders.id`) — Item pesanan saprotan.
9. `harvest_records` (PK: `id`, FK: `farm_plan_id -> farm_plans.id`, `farmer_id -> users.id`) — Catatan hasil panen.
10. `harvest_listings` (PK: `id`, FK: `harvest_record_id -> harvest_records.id`, `seller_id -> users.id`) — Penawaran hasil panen di pasar.
11. `sales_orders` (PK: `id`, FK: `buyer_id -> users.id`, `seller_id -> users.id`) — Pesanan hasil panen dari buyer.
12. `sales_order_items` (PK: `id`, FK: `sales_order_id -> sales_orders.id`) — Item pesanan hasil panen.
13. `subscription_plans` (PK: `id`) — Paket langganan.
14. `subscriptions` (PK: `id`, FK: `user_id -> users.id`, `plan_id -> subscription_plans.id`) — Langganan aktif user.
15. `order_status_histories` (PK: `id`) — Riwayat perubahan status pesanan (`order_type`, `order_id`, `changed_by`).
16. `admin_audit_logs` (PK: `id`) — Log aktivitas admin.
17. `shipping_rates` (PK: `id`) — Tarif kurir pengiriman.
18. `bank_accounts` (PK: `id`) — Rekening bank tujuan transfer.
19. `payment_transactions` (PK: `id`, FK: `supply_order_id -> supply_orders.id`) — Transaksi pembayaran (`bank_transfer` / `qris`).
20. `payment_proofs` (PK: `id`, FK: `payment_transaction_id -> payment_transactions.id`, `supply_order_id -> supply_orders.id`) — Bukti transfer manual.
21. `payment_configs` (PK: `id`) — Konfigurasi key-value pembayaran.

```mermaid
erDiagram
    users ||--o{ farms : owns
    users ||--o{ farm_plans : creates
    farms ||--o{ farm_plans : has
    farm_plans ||--o{ estimates : has
    estimates ||--o{ estimate_items : contains
    farm_plans ||--o{ harvest_records : produces
    harvest_records ||--o{ harvest_listings : listed_as
    users ||--o{ products : supplies
    users ||--o{ supply_orders : "buys/supplies"
    supply_orders ||--o{ supply_order_items : contains
    supply_orders ||--o{ payment_transactions : has
    payment_transactions ||--o{ payment_proofs : has
    users ||--o{ sales_orders : "buys/sells"
    sales_orders ||--o{ sales_order_items : contains
    subscription_plans ||--o{ subscriptions : has
    users ||--o{ subscriptions : subscribes
```

---

## 8. Daftar Controller, Model, dan View

### Controllers (`app/Controllers/`)
- `AuthController`: `login`, `attemptLogin`, `quickLogin` (demo login), `register`, `attemptRegister`, `logout`, `profile`, `updateProfile`.
- `PetaniController`: `dashboard`, `lahan`, `storeLahan`, `archiveLahan`, `storeRencana`, `estimasi`, `storeEstimasi`, `addEstimasiItem`, `deleteEstimasiItem`, `finalizeEstimasi`, `updateActualCost`, `saprotan`, `orderSaprotan`, `panen`, `storePanen`, `pasar`, `storeListing`, `pesanan`, `updateSalesOrderStatus`, `langganan`, `subscribe`, `orderDetail`, `cancelOrder`.
- `CheckoutController`: `syncCart`, `index`, `process`, `payment`, `uploadProof`, `checkStatus`, `simulateQris`, `confirmation`, `webhook`.
- `SupplierController`: `dashboard`, `katalog`, `storeProduct`, `updateProduct`, `pesanan`, `updateOrderStatus`.
- `BuyerController`: `dashboard`, `katalog`, `placeOrder`, `pesanan`.
- `AdminController`: `dashboard`, `users`, `toggleUserStatus`, `moderasi`, `moderateItem`, `audit`, `transaksi`, `transaksiDetail`, `verifyPayment`, `updateOrderStatus`, `rekening`, `storeBank`, `toggleBank`, `updatePaymentConfig`, `storeShippingRate`.
- `Home`: `index` (default CI4).

### Models (`app/Models/`)
`AdminAuditLogModel`, `BankAccountModel`, `EstimateItemModel`, `EstimateModel`, `FarmModel`, `FarmPlanModel`, `HarvestListingModel`, `HarvestRecordModel`, `OrderStatusHistoryModel`, `PaymentConfigModel`, `PaymentProofModel`, `PaymentTransactionModel`, `ProductModel`, `SalesOrderItemModel`, `SalesOrderModel`, `ShippingRateModel`, `SubscriptionModel`, `SubscriptionPlanModel`, `SupplyOrderItemModel`, `SupplyOrderModel`, `UserModel`.

### Views (`app/Views/`)
- `layouts/main.php`, `partials/sidebar.php`, `partials/header.php`, `partials/alerts.php`
- `auth/`: `login.php`, `register.php`, `profile.php`
- `petani/`: `dashboard.php`, `lahan.php`, `estimasi.php`, `saprotan.php`, `checkout.php`, `payment.php`, `payment_confirmation.php`, `pesanan.php`, `order_detail.php`, `panen.php`, `pasar.php`, `langganan.php`, serta `components/` (`category_chips.php`, `product_card.php`, `product_detail.php`, `product_image.php`, `search_bar.php`)
- `supplier/`: `dashboard.php`, `katalog.php`, `pesanan.php`
- `buyer/`: `dashboard.php`, `katalog.php`, `pesanan.php`
- `admin/`: `dashboard.php`, `users.php`, `moderasi.php`, `audit.php`, `transaksi.php`, `transaksi_detail.php`, `rekening.php`

---

## 9. Daftar Routing (`app/Config/Routes.php`)

- **Public:** `GET /`, `GET|POST /login`, `GET /demo-login/(:alpha)`, `GET|POST /register`, `GET /logout`, `POST /api/payment/webhook`.
- **Auth (`filter: auth`):** `GET|POST /profile`.
- **Petani (`filter: role:petani`):** Prefix `/petani/*` untuk `dashboard`, `lahan`, `rencana`, `estimasi`, `saprotan`, `cart/sync`, `checkout`, `payment`, `pesanan`, `panen`, `pasar`, `langganan`.
- **Supplier (`filter: role:supplier`):** Prefix `/supplier/*` untuk `dashboard`, `katalog`, `pesanan`.
- **Buyer (`filter: role:buyer`):** Prefix `/buyer/*` untuk `dashboard`, `katalog`, `pesanan`.
- **Admin (`filter: role:admin`):** Prefix `/admin/*` untuk `dashboard`, `users`, `moderasi`, `audit`, `transaksi`, `rekening`.

---

## 10. Penjelasan Alur Setiap Fitur

1. **Autentikasi:** User login via `/login` (email/username + password) atau `/demo-login/{role}` → `AuthController` set session (`isLoggedIn`, `user_id`, `user_role`, dll) → redirect ke `/{role}/dashboard`.
2. **Perencanaan Lahan:** Petani menambah lahan (`farms`) dan rencana tanam (`farm_plans`) di `/petani/lahan`.
3. **Estimasi Modal:** Petani membuat estimasi berbasis `farm_plan_id`, menambah/menghapus item (`estimate_items`), mengunci estimasi (`final`), dan mencatat biaya aktual.
4. **Marketplace Saprotan & Checkout:** Petani memilih produk di `/petani/saprotan` → sync keranjang ke session (`/petani/cart/sync`) → checkout (`/petani/checkout`) memilih alamat, kurir/pickup, dan metode bayar (`bank_transfer` / `qris`) → `CheckoutController::process` membuat `supply_orders`, `supply_order_items`, dan `payment_transactions` → halaman pembayaran (`/petani/payment/{id}`) untuk upload bukti transfer atau simulasi QRIS → Admin memverifikasi di `/admin/transaksi/{id}` → Supplier memproses & mengirim pesanan di `/supplier/pesanan`.
5. **Pencatatan Panen & Pasar Hasil Tani:** Petani mencatat panen (`harvest_records`) di `/petani/panen` → membuat listing jual (`harvest_listings`) di `/petani/pasar` → Buyer memesan di `/buyer/katalog` (`sales_orders`) → Petani memperbarui status pesanan di `/petani/pesanan`.

---

## 11. Status Implementasi Seluruh Fitur

| Fitur | Status | Lokasi File | Keterangan |
|---|---|---|---|
| Login | Selesai | `AuthController.php`, `views/auth/login.php` | Mendukung login manual & demo quick-login. |
| Registrasi | Selesai | `AuthController.php`, `views/auth/register.php` | Validasi input & pilihan role `petani`/`supplier`/`buyer`. |
| Manajemen Role | Perlu Perbaikan | `RoleFilter.php`, `users` migration | Saat ini 1 akun = 1 role; belum ada mekanisme multi-role/switch role dalam 1 akun. |
| Perencanaan Lahan | Selesai | `PetaniController.php`, `views/petani/lahan.php` | CRUD lahan, arsip lahan, dan pembuatan rencana tanam berjalan. |
| Estimasi Modal | Perlu Perbaikan | `PetaniController.php`, `EstimateItemModel.php`, `2026-12-06-000003_CreateEstimatesTables.php` | Fungsi lengkap, namun `updateActualCost` menulis ke kolom `actual_cost` yang belum ada di migrasi `estimate_items`. |
| Marketplace Kebutuhan (Saprotan) | Selesai | `PetaniController.php`, `CheckoutController.php`, `SupplierController.php` | Katalog, keranjang, checkout, ongkir, pembayaran Bank/QRIS, verifikasi admin, & manajemen pesanan supplier tersedia. |
| Pencatatan Panen | Selesai | `PetaniController.php`, `views/petani/panen.php` | Pencatatan hasil panen terhubung ke `farm_plans`. |
| Marketplace Hasil Panen | Dalam Pengembangan | `PetaniController.php`, `BuyerController.php` | Listing & order dasar berjalan, namun belum ada alur checkout/pembayaran/ongkir terintegrasi seperti di Marketplace Saprotan. |
| Admin | Selesai | `AdminController.php`, `views/admin/*` | Manajemen user, moderasi, audit log, verifikasi transaksi, rekening bank, & tarif ongkir tersedia. |

---

## 12. Analisis Frontend dan UI/UX

- **Konsistensi Desain:** Seluruh halaman terautentikasi menggunakan `layouts/main.php` dengan sidebar dinamis berdasarkan `user_role`, header seragam, dan komponen alert terpusat.
- **Responsivitas:** Menggunakan CSS native (`style.css` dan `saprotan-marketplace.css`) dengan `sidebarBackdrop` untuk navigasi mobile.
- **Komponen Reusable:** Halaman saprotan sudah memecah UI menjadi komponen modular di `app/Views/petani/components/`.

---

## 13. Masalah dan Potensi Risiko

### Masalah yang Ditemukan di Source Code:
1. **Kolom `actual_cost` Hilang di Migrasi:** `PetaniController::updateActualCost` dan `EstimateItemModel` menggunakan kolom `actual_cost` pada tabel `estimate_items`, tetapi migrasi `2026-12-06-000003_CreateEstimatesTables.php` tidak mendefinisikan kolom tersebut.
2. **Proteksi CSRF Dinonaktifkan:** Pada `app/Config/Filters.php`, filter `'csrf'` di `$globals['before']` masih dikomentari.
3. **Single-Role vs Konsep Multi-Role:** Skema `users.role` berupa `ENUM` tunggal sehingga 1 akun tidak bisa mengaktifkan lebih dari 1 peran sekaligus.

### Potensi Risiko:
1. **Checkout Buyer (`sales_orders`):** Belum memiliki alur pembayaran & verifikasi bukti transfer seperti `supply_orders`.
2. **Webhook Pembayaran (`/api/payment/webhook`):** Perlu dipastikan validasi signature/token keamanan sebelum digunakan di lingkungan produksi.

---

## 14. Fitur yang Belum Dikembangkan

1. Mekanisme multi-role / role-switching untuk satu akun pengguna (Petani, Supplier, Buyer).
2. Integrasi checkout & pembayaran lengkap untuk Marketplace Hasil Panen (`sales_orders`).
3. Integrasi payment gateway QRIS nyata (saat ini menggunakan simulasi `QrisGatewayService`).

---

## 15. Rekomendasi Tahapan Pengembangan Berikutnya

1. **Perbaikan Segera (Hotfix):** Tambahkan migrasi untuk kolom `actual_cost` pada `estimate_items` dan aktifkan filter `csrf` di `Filters.php` (dengan pengecualian route API/webhook).
2. **Konsistensi Marketplace:** Terapkan alur checkout & pembayaran pada `BuyerController` (`sales_orders`) agar setara dengan `CheckoutController` (`supply_orders`).
3. **Multi-Role (Jika Dibutuhkan):** Refactor `users.role` menjadi tabel pivot `user_roles` dan tambahkan fitur switch role di session/header.

---

## 16. Daftar File Penting Beserta Fungsinya

- `app/Config/Routes.php` — Definisi seluruh route aplikasi dan filter role.
- `app/Config/Filters.php` — Konfigurasi filter `auth`, `role`, dan keamanan global.
- `app/Controllers/AuthController.php` — Autentikasi, registrasi, demo login, dan profil.
- `app/Controllers/PetaniController.php` — Logika inti usaha tani (lahan, estimasi, panen, pasar, langganan).
- `app/Controllers/CheckoutController.php` — Alur checkout, ongkir, pembayaran Bank Transfer/QRIS, dan webhook.
- `app/Controllers/SupplierController.php` — Manajemen katalog saprotan dan pesanan masuk supplier.
- `app/Controllers/BuyerController.php` — Katalog hasil panen dan pemesanan oleh buyer.
- `app/Controllers/AdminController.php` — Manajemen user, moderasi, verifikasi pembayaran, dan konfigurasi sistem.
- `app/Views/layouts/main.php` & `app/Views/partials/sidebar.php` — Kerangka utama UI dan navigasi per role.

---

## 17. Informasi yang Masih Belum Diketahui dan Perlu Dikonfirmasi

1. Apakah di database lokal Laragon (`agrilink_db`) kolom `actual_cost` pada `estimate_items` sudah ditambahkan secara manual atau belum.
2. Apakah kebutuhan multi-role dalam satu akun tetap menjadi prioritas untuk fase berikutnya atau cukup dengan 1 akun 1 role seperti implementasi saat ini.
