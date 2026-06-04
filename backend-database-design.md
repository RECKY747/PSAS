# Backend Database Design for SHOESTALLERS

Dokumentasi ini menyajikan struktur tabel database yang cocok untuk aplikasi SHOESTALLERS berdasarkan data frontend saat ini.

## Tujuan

- Memberi gambaran schema tabel untuk backend developer.
- Menyederhanakan pembuatan tabel database dan relasi.
- Menjaga agar field sesuai dengan data yang ada di frontend PHP.

## Entitas utama

### 1. `users`

Menyimpan akun pengguna.

Fields:
- `id` INT AUTO_INCREMENT PRIMARY KEY
- `email` VARCHAR(255) UNIQUE NOT NULL
- `password` VARCHAR(255) NOT NULL
- `name` VARCHAR(255) NOT NULL
- `city` VARCHAR(100)
- `phone` VARCHAR(50)
- `role` VARCHAR(50) NOT NULL
- `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
- `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP

Catatan:
- Password saat ini dummy di frontend. Backend bisa menggunakan hashing (`password_hash`).

### 2. `products`

Menyimpan katalog produk.

Fields:
- `id` VARCHAR(100) PRIMARY KEY
- `name` VARCHAR(255) NOT NULL
- `category` VARCHAR(100) NOT NULL
- `price` INT UNSIGNED NOT NULL
- `image` VARCHAR(1000) NOT NULL
- `description` TEXT
- `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
- `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP

Catatan:
- `id` adalah slug seperti `nike-air-force-1`.
- `price` dalam bentuk angka rupiah (misalnya `1160000`).

### 3. `product_sizes`

Mendukung variasi ukuran per produk.

Fields:
- `id` INT AUTO_INCREMENT PRIMARY KEY
- `product_id` VARCHAR(100) NOT NULL
- `size` VARCHAR(20) NOT NULL
- `stock` INT UNSIGNED DEFAULT NULL
- `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
- `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP

Relasi:
- `product_id` → `products.id`

Catatan:
- `stock` bisa ditambahkan jika ingin inventory.

### 4. `orders`

Menyimpan ringkasan pesanan.

Fields:
- `id` INT AUTO_INCREMENT PRIMARY KEY
- `order_number` VARCHAR(50) UNIQUE NOT NULL
- `user_id` INT NULL
- `total` INT UNSIGNED NOT NULL
- `status` VARCHAR(50) NOT NULL
- `shipping_name` VARCHAR(255) NOT NULL
- `shipping_email` VARCHAR(255) NOT NULL
- `shipping_address` TEXT NOT NULL
- `shipping_city` VARCHAR(100) NOT NULL
- `shipping_phone` VARCHAR(50) NOT NULL
- `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
- `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP

Relasi:
- `user_id` → `users.id`

Catatan:
- Status di frontend saat ini default `Selesai`, tetapi backend bisa gunakan opsi `Diproses`, `Dikirim`, `Terkirim`, dll.

### 5. `order_items`

Menyimpan detail setiap item dalam order.

Fields:
- `id` INT AUTO_INCREMENT PRIMARY KEY
- `order_id` INT NOT NULL
- `product_id` VARCHAR(100) NOT NULL
- `product_name` VARCHAR(255) NOT NULL
- `size` VARCHAR(20) NOT NULL
- `quantity` INT UNSIGNED NOT NULL
- `unit_price` INT UNSIGNED NOT NULL
- `subtotal` INT UNSIGNED NOT NULL
- `image` VARCHAR(1000) NULL
- `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
- `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP

Relasi:
- `order_id` → `orders.id`
- `product_id` → `products.id`

Catatan:
- Menyimpan `product_name` dan `image` agar riwayat order tetap utuh meski produk berubah.

### 6. `cart_items`

Menyimpan keranjang pengguna jika ingin backend persistent.

Fields:
- `id` INT AUTO_INCREMENT PRIMARY KEY
- `user_id` INT NULL
- `session_id` VARCHAR(255) NULL
- `product_id` VARCHAR(100) NOT NULL
- `size` VARCHAR(20) NOT NULL
- `quantity` INT UNSIGNED NOT NULL
- `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
- `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP

Relasi:
- `user_id` → `users.id`
- `product_id` → `products.id`

Catatan:
- `session_id` bisa digunakan jika pengguna belum login.

## Mapping dari frontend

### Pengguna

Frontend dummy `data.php` berisi array `$users`:
- `email`
- `password`
- `name`
- `city`
- `phone`
- `role`

### Produk

Frontend dummy `$products` berisi:
- `id`
- `name`
- `category`
- `price`
- `image`
- `description`
- `sizes`

### Checkout

Form checkout di `checkout.php` menggunakan:
- `shipping_name`
- `shipping_email`
- `shipping_address`
- `shipping_city`
- `shipping_phone`

### Order

Order di `actions.php` menyimpan:
- `order` (nomor pesanan)
- `date`
- `total`
- `status`
- `items`
- `shipping`

## Contoh SQL

```sql
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(255) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  name VARCHAR(255) NOT NULL,
  city VARCHAR(100),
  phone VARCHAR(50),
  role VARCHAR(50),
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE products (
  id VARCHAR(100) PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  category VARCHAR(100) NOT NULL,
  price INT UNSIGNED NOT NULL,
  image VARCHAR(1000) NOT NULL,
  description TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE product_sizes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  product_id VARCHAR(100) NOT NULL,
  size VARCHAR(20) NOT NULL,
  stock INT UNSIGNED DEFAULT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (product_id) REFERENCES products(id)
);

CREATE TABLE orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_number VARCHAR(50) UNIQUE NOT NULL,
  user_id INT,
  total INT UNSIGNED NOT NULL,
  status VARCHAR(50) NOT NULL,
  shipping_name VARCHAR(255) NOT NULL,
  shipping_email VARCHAR(255) NOT NULL,
  shipping_address TEXT NOT NULL,
  shipping_city VARCHAR(100) NOT NULL,
  shipping_phone VARCHAR(50) NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  product_id VARCHAR(100) NOT NULL,
  product_name VARCHAR(255) NOT NULL,
  size VARCHAR(20) NOT NULL,
  quantity INT UNSIGNED NOT NULL,
  unit_price INT UNSIGNED NOT NULL,
  subtotal INT UNSIGNED NOT NULL,
  image VARCHAR(1000),
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (order_id) REFERENCES orders(id),
  FOREIGN KEY (product_id) REFERENCES products(id)
);

CREATE TABLE cart_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT,
  session_id VARCHAR(255),
  product_id VARCHAR(100) NOT NULL,
  size VARCHAR(20) NOT NULL,
  quantity INT UNSIGNED NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id),
  FOREIGN KEY (product_id) REFERENCES products(id)
);
```

## Rekomendasi

- Backend developer bisa gunakan `users` dan `orders` untuk membuat relasi akun dengan riwayat pesanan.
- `product_sizes` membuat ukuran terpisah agar mudah dikelola dan dikembangkan.
- `order_items` menyimpan data produk ketika order dibuat, sehingga histori tetap konsisten.

