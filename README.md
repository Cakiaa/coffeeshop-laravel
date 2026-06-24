# ☕ Ruang Rasa — Online Shop Kopi (Laravel 12 + MySQL)

Aplikasi toko kopi specialty berbasis website dengan **MVP lengkap**: katalog, keranjang, checkout, pembayaran (Midtrans / DOKU / QRIS / transfer bank), live chat penjual, notifikasi, dan panel admin. Dibangun dengan Laravel 12 + MySQL, server-rendered Blade.

## Fitur

**Pelanggan**
- Katalog kopi dengan pencarian, filter kategori/roast, dan urutan harga
- Login **Google / Apple** (Laravel Socialite) + login demo untuk pengembangan
- Keranjang belanja (tambah, ubah jumlah, hapus)
- Checkout: data kirim, pilih kurir & ongkir, pilih metode bayar
- Pembayaran: **Midtrans, DOKU, QRIS, Transfer Bank** (dengan endpoint webhook)
- Pelacakan status pesanan (dibuat → diproses → dikirim → selesai)
- **Live chat** real-time dengan penjual (polling)
- **Notifikasi** in-app + service worker untuk Web Push

**Admin**
- Dashboard kompleks dengan grafik (Chart.js): tren penjualan 14 hari, komposisi status pesanan (doughnut), produk terlaris, stok menipis, metode pembayaran, KPI omzet + growth bulanan
- CRUD produk + upload foto (rating, terjual, harga coret/diskon)
- Kelola pesanan: ubah status, tandai lunas
- Balas live chat pelanggan

Tampilan bergaya **profesional ala Shopee**: aksen oranye, kartu produk dengan rating bintang, jumlah terjual, dan badge diskon.

## Persyaratan
- PHP ≥ 8.2 (ekstensi: `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `gd`)
- Composer 2
- MySQL 8 (atau MariaDB)

## Instalasi

```bash
cd coffeeshop-laravel

# 1. Dependency
composer install

# 2. Environment
cp .env.example .env
php artisan key:generate

# 3. Buat database MySQL bernama "ruangrasa", lalu sesuaikan DB_* di .env
#    (CREATE DATABASE ruangrasa;)

# 4. Migrasi + seed (produk kopi + akun demo)
php artisan migrate --seed

# 5. Symlink storage (agar foto produk tampil)
php artisan storage:link

# 6. Jalankan
php artisan serve
```

Buka **http://localhost:8000**.

## Akun Demo

| Peran | Email | Password |
|---|---|---|
| Admin | `admin@ruangrasa.test` | `admin123` |
| Pelanggan | `budi@ruangrasa.test` | `customer123` |

Atau klik **"Login Demo"** di halaman masuk (aktif saat `ALLOW_DEMO_LOGIN=true`).

## Catatan Pembayaran (Penting)

Secara default `PAYMENT_SIMULATION=true`, sehingga **seluruh alur checkout bisa diuji tanpa kunci API**. Pembayaran menghasilkan instruksi simulasi dan tombol "Saya Sudah Bayar" menandai pesanan lunas.

Untuk produksi:
1. Isi `MIDTRANS_SERVER_KEY`, `MIDTRANS_CLIENT_KEY`, `DOKU_CLIENT_ID`, `DOKU_SECRET_KEY` di `.env`.
2. Set `PAYMENT_SIMULATION=false`.
3. Daftarkan URL webhook di dashboard gateway:
   - Midtrans → `https://domain-anda/payment/webhook/midtrans`
   - DOKU → `https://domain-anda/payment/webhook/doku`
4. **Wajib**: tambahkan verifikasi signature di `PaymentController@webhook` sebelum menandai order lunas (lihat komentar TODO).

Implementasi nyata Midtrans Snap & DOKU sudah dikerangkai di `app/Services/PaymentService.php` — tinggal melengkapi pemanggilan API saat kunci tersedia.

## Login Sosial (Google / Apple)

Isi kredensial OAuth di `.env` (`GOOGLE_CLIENT_ID`, dst.). Jika kosong, tombol sosial otomatis jatuh ke **login demo** agar tetap bisa dicoba. Paket: `laravel/socialite`. Untuk Apple, gunakan provider tambahan `socialiteproviders/apple` bila diperlukan.

## Live Chat & Notifikasi

- **Live chat** memakai polling AJAX (`/chat/poll`) — tanpa infrastruktur tambahan. Untuk skala produksi, tingkatkan ke WebSocket (Laravel Reverb / Pusher) dengan mengganti polling pada `public/js/app.js`.
- **Notifikasi** tersimpan di DB + badge real-time. Service worker (`public/sw.js`) disiapkan untuk Web Push (lengkapi VAPID key untuk produksi).

## Struktur

```
app/
  Http/Controllers/        Home, Cart, Checkout, Payment, Order, Chat, Notification, Auth
  Http/Controllers/Admin/  Dashboard, Product, Order, Chat
  Http/Middleware/         EnsureAdmin (alias 'admin')
  Services/                PaymentService (Midtrans/DOKU/QRIS/bank)
  Models/                  User, Product, CartItem, Order, OrderItem, ChatMessage, Notification
database/
  migrations/              users, products, cart_items, orders, order_items, chat_messages, notifications
  seeders/                 DatabaseSeeder (12 produk kopi + admin & pelanggan)
resources/views/           storefront (home, produk, cart, checkout, payment, orders, chat, notifikasi)
                           admin (dashboard, products, orders, chat) + layouts + partials
public/css/app.css         tema kopi (cokelat & karamel)
public/js/app.js           qty stepper, chat polling, notif badge, SW register
routes/web.php             semua route (publik, auth, admin)
```

## Skema Database (inti)

`users (role: customer/admin, provider social)` 1—N `orders` 1—N `order_items`
`products` 1—N `order_items` & `cart_items`
`chat_messages (user_id, sender_role)` · `notifications (user_id, is_read)`

---
Dibuat sebagai implementasi dari dokumen perancangan *Online Shop Kopi*.
