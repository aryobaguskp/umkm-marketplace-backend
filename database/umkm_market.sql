-- =========================================================
-- DATABASE: umkm_market
-- Aplikasi: UMKM Marketplace (E-Commerce Lokal)
-- Import file ini lewat phpMyAdmin / Adminer / mysql CLI
-- =========================================================

CREATE DATABASE IF NOT EXISTS umkm_market
  DEFAULT CHARACTER SET utf8mb4
  DEFAULT COLLATE utf8mb4_unicode_ci;

USE umkm_market;

-- ---------------------------------------------------------
-- Tabel: users
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  fullname VARCHAR(150) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  phone VARCHAR(20) DEFAULT NULL,
  address TEXT DEFAULT NULL,
  photo VARCHAR(255) DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- Tabel: categories
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- Tabel: products
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  category_id INT DEFAULT NULL,
  seller_name VARCHAR(150) NOT NULL,
  name VARCHAR(150) NOT NULL,
  description TEXT,
  price DECIMAL(12,2) NOT NULL DEFAULT 0,
  stock INT NOT NULL DEFAULT 0,
  image VARCHAR(255) DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- Tabel: cart (keranjang belanja per user)
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS cart (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  product_id INT NOT NULL,
  qty INT NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
  UNIQUE KEY unique_cart_item (user_id, product_id)
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- Tabel: orders (riwayat transaksi / checkout)
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  total DECIMAL(12,2) NOT NULL DEFAULT 0,
  payment_method VARCHAR(50) NOT NULL DEFAULT 'COD',
  shipping_address TEXT NOT NULL,
  status VARCHAR(30) NOT NULL DEFAULT 'PENDING',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- Tabel: order_items (detail produk per transaksi)
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  product_id INT DEFAULT NULL,
  product_name VARCHAR(150) NOT NULL,
  price DECIMAL(12,2) NOT NULL,
  qty INT NOT NULL,
  subtotal DECIMAL(12,2) NOT NULL,
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- =========================================================
-- SEED DATA
-- =========================================================

INSERT INTO categories (name) VALUES
  ('Makanan'),
  ('Minuman'),
  ('Kerajinan'),
  ('Fashion'),
  ('Kecantikan');

INSERT INTO products (category_id, seller_name, name, description, price, stock, image) VALUES
(1, 'Dapur Bu Sri', 'Keripik Tempe Renyah', 'Keripik tempe original khas Sidoarjo, renyah dan gurih, tanpa pengawet.', 18000, 50, 'https://picsum.photos/seed/keripiktempe/400/400'),
(1, 'Sambal Mbok Darmi', 'Sambal Bawang Pedas 250ml', 'Sambal bawang homemade level pedas mantap, cocok untuk semua masakan.', 25000, 40, 'https://picsum.photos/seed/sambalbawang/400/400'),
(2, 'Kopi Tani Nusantara', 'Kopi Robusta Bubuk 200gr', 'Kopi robusta asli petani lokal, sangrai medium, aroma kuat.', 32000, 35, 'https://picsum.photos/seed/kopirobusta/400/400'),
(2, 'Wedang Rempah Bu Tin', 'Wedang Uwuh Instan', 'Minuman rempah tradisional penghangat tubuh, kemasan praktis 10 sachet.', 20000, 60, 'https://picsum.photos/seed/wedanguwuh/400/400'),
(3, 'Anyaman Karya Desa', 'Tas Anyaman Pandan', 'Tas anyaman pandan handmade, kuat dan ramah lingkungan.', 75000, 20, 'https://picsum.photos/seed/tasanyaman/400/400'),
(3, 'Gerabah Kasongan', 'Vas Bunga Tanah Liat', 'Vas bunga dari tanah liat asli Kasongan, motif ukir khas Jawa.', 55000, 15, 'https://picsum.photos/seed/vasbunga/400/400'),
(4, 'Batik Sekar Jagad', 'Kemeja Batik Pria Lengan Pendek', 'Kemeja batik motif kontemporer, bahan katun adem, nyaman dipakai.', 120000, 25, 'https://picsum.photos/seed/kemejabatik/400/400'),
(4, 'Rajut Bu Ningsih', 'Tas Rajut Wanita', 'Tas rajut handmade dengan tali kulit sintetis, motif warna-warni.', 65000, 18, 'https://picsum.photos/seed/tasrajut/400/400'),
(5, 'Herbal Jamu Asli', 'Sabun Herbal Kunyit Asam', 'Sabun batang herbal alami untuk mencerahkan kulit, bebas bahan kimia keras.', 15000, 70, 'https://picsum.photos/seed/sabunkunyit/400/400'),
(5, 'Wangi Alam Skincare', 'Lulur Tradisional Bengkoang 250gr', 'Lulur tradisional bahan alami untuk melembutkan dan mencerahkan kulit.', 28000, 30, 'https://picsum.photos/seed/lulurbengkoang/400/400');

-- Akun demo (password: password123)
INSERT INTO users (fullname, email, password, phone, address) VALUES
('Pengguna Demo', 'demo@umkm.test', '$2y$10$Vd9C8h0a9mYqQ8q5h2N5kuW7E1qFQ6lQ1H8j9c8h0a9mYqQ8q5h2u', '081234567890', 'Jl. Semolowaru No. 45, Surabaya');
-- NOTE: hash di atas hanya contoh placeholder.
-- Disarankan membuat akun baru lewat fitur Register di aplikasi
-- agar password ter-hash dengan benar oleh PHP password_hash().
