# Aeru Studio — Toko Online (Laravel 11 + MySQL)

Versi Laravel dari website React Aeru Studio. Logo, warna hitam-putih, font Garamond, banner,
dan data produk asli dipertahankan.

## Fitur
- Beranda: banner, produk **New / Best Seller** (geser), kartu Special Products / Latest News / Kupon, **testimoni**
- Katalog per kategori (Pria, Wanita, Aksesori), filter jenis, urutan harga, halaman detail produk (pilih ukuran)
- **Pencarian** langsung (saran otomatis, highlights, terakhir dilihat)
- **Keranjang** (tamu & pengguna login), kupon diskon, kontrol stok
- **Checkout → WhatsApp**: pesanan disimpan di database lalu pembeli diarahkan ke WhatsApp admin dengan pesan otomatis berisi rincian pesanan
- **Login / Register**, riwayat pesanan, kirim testimoni (disetujui admin dulu)
- Menu **Berita / Acara / Promosi**
- **Panel admin** (`/admin`): dashboard, kelola produk (upload foto), pesanan (ubah status, stok kembali bila dibatalkan), moderasi testimoni
- Tombol WhatsApp melayang, responsif untuk HPs

## Instalasi (lokal)
Prasyarat: PHP 8.2+, Composer, MySQL/MariaDB.

```bash
composer install 
cp .env.example .env
php artisan key:generate
```
Buat database kosong bernama `aeru_studio`, lalu sesuaikan `DB_USERNAME` / `DB_PASSWORD` di `.env`.
**Isi juga `WHATSAPP_NUMBER`** (format 628xxxxxxxxxx, tanpa +).

```bash
php artisan migrate --seed
php artisan storage:link
php artisan serve
```
Buka http://localhost:8000

**Login admin awal:** `admin@aerustudio.com` / `ganti-password-ini` → http://localhost:8000/admin
**Segera ganti kata sandi ini** (atau ubah di `database/seeders/DatabaseSeeder.php` sebelum `migrate --seed`).

Kupon contoh: `AERU10` (10%, min. Rp 300.000) dan `HEMAT50` (Rp 50.000, min. Rp 500.000).

## Deploy ke hosting
1. Upload seluruh project, arahkan document root ke folder `public/`.
2. Di `.env`: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://domain-anda`, data database, `WHATSAPP_NUMBER`.
3. `composer install --no-dev --optimize-autoloader`, `php artisan migrate --force --seed`, `php artisan storage:link`, lalu `php artisan config:cache route:cache view:cache`.

## Mengubah tampilan
CSS sudah dikompilasi di `public/css/app.css`. Jika Anda mengubah class Tailwind di view:
```bash
npm install
npm run build:css
```

## Catatan
- Foto produk bawaan memakai satu gambar (`public/assets/product.png`). Unggah foto asli per produk lewat Admin → Produk.
- Ongkos kirim tidak dihitung otomatis; dikonfirmasi admin lewat WhatsApp.
- Berita/Promosi dan Kupon saat ini diisi lewat seeder/database (belum ada menu admin-nya).
- Lupa kata sandi lewat email belum disertakan (butuh pengaturan SMTP).
