# UMKM Marketplace API

Backend REST API berbasis **PHP native (mysqli) + MySQL** untuk aplikasi Flutter UMKM Marketplace.

## Instalasi

1. Letakkan folder ini di `htdocs` (XAMPP) atau `www` (Laragon), sehingga path menjadi:
   `http://localhost/umkm_marketplace_api/`
2. Import `database/umkm_market.sql` ke MySQL (lewat phpMyAdmin / Adminer / CLI).
3. Sesuaikan kredensial koneksi di `config/database.php` jika berbeda dari default XAMPP (`root` tanpa password).
4. Pastikan folder `uploads/profile/` dapat ditulis (writable) oleh web server.

## Struktur Endpoint

| Method | Endpoint | Deskripsi |
|---|---|---|
| POST | `/auth/register.php` | Registrasi user baru |
| POST | `/auth/login.php` | Login user |
| POST | `/auth/logout.php` | Logout (stateless) |
| POST | `/auth/update_profile.php` | Update nama/telepon/alamat |
| GET  | `/product/get_products.php?q=&category_id=` | Daftar produk (search & filter) |
| GET  | `/product/get_product.php?id=` | Detail produk |
| GET  | `/product/get_categories.php` | Daftar kategori |
| GET  | `/cart/get_cart.php?user_id=` | Isi keranjang user |
| POST | `/cart/add_cart.php` | Tambah produk ke keranjang |
| POST | `/cart/update_cart.php` | Ubah jumlah item keranjang |
| POST | `/cart/remove_cart.php` | Hapus item dari keranjang |
| POST | `/checkout/checkout.php` | Proses checkout (transaksional) |
| GET  | `/checkout/get_orders.php?user_id=` | Riwayat transaksi |
| POST | `/upload/upload_photo.php` | Upload foto profil (multipart/form-data) |

## Skema Database

Lihat `database/umkm_market.sql` — terdiri dari tabel `users`, `categories`, `products`, `cart`, `orders`, `order_items`, lengkap dengan 10 data produk contoh.
