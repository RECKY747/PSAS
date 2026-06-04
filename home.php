<?php
session_start();
require_once __DIR__ . '/data.php';
require_once __DIR__ . '/helpers.php';

if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$currentUser = $_SESSION['user'] ?? null;
$cartItems = getCartItems($products, $_SESSION['cart']);
$cartCount = array_sum($_SESSION['cart']);
$flash = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SHOESTALLERS - Beranda</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include __DIR__ . '/header.php'; ?>

    <main>
        <section class="hero hero-main">
            <div class="hero-copy">
                <h1>KUASAI MOMENMU.</h1>
                <p>Dirancang untuk performa tinggi, memadukan energi mentah dengan pengerjaan canggih. Temukan koleksi rilis terbaru.</p>
                <div class="hero-actions">
                    <a class="btn btn-primary" href="#produk">Belanja Sekarang</a>
                    <a class="btn btn-outline" href="#produk">Tonton Trailer</a>
                </div>
            </div>
            <div class="hero-visual">
                <div class="hero-visual-card">
                    <img src="https://encrypted-tbn3.gstatic.com/shopping?q=tbn:ANd9GcRpJkIw-Z7kVVDkOrxeBCtfSex0NQib8XaWPsGHi_uh5NbGpZX2BdZnh_qEbgYOPZR6RACxBfce8t3ts2iv8ZoI36IO1EKLD3a6KaquD_TyvMcmLR2ZH5MZVA" alt="Featured sneakers">
                </div>
            </div>
        </section>

        <section class="collection-section">
            <div class="collection-header">
                <div>
                    <span>Perlengkapan Esensial</span>
                    <h2>Koleksi Baru</h2>
                </div>
                <div class="collection-filters">
                    <button class="filter active">Semua</button>
                    <button class="filter">Lari</button>
                    <button class="filter">Basket</button>
                    <button class="filter">Lifestyle</button>
                </div>
            </div>

            <div class="collection-grid" id="produk">
                <?php foreach ($products as $product): ?>
                    <article class="collection-card">
                        <a class="collection-link" href="product.php?id=<?= urlencode($product['id']) ?>">
                            <div class="collection-card-media">
                                <img src="<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
                            </div>
                            <div class="collection-card-body">
                                <span><?= htmlspecialchars($product['name']) ?></span>
                                <strong><?= rupiah($product['price']) ?></strong>
                            </div>
                        </a>
                        <a class="collection-add" href="actions.php?action=add-to-cart&id=<?= urlencode($product['id']) ?>&redirect=home.php#produk">🛒</a>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="feature-panel feature-light">
            <div class="feature-copy">
                <span>Energi Mentah</span>
                <h2>Kecepatan disempurnakan. Kekuatan didefinisikan ulang.</h2>
                <div class="feature-meta">
                    <div>
                        <span>Harga</span>
                        <strong>$189.99</strong>
                    </div>
                    <div>
                        <span>Warna</span>
                        <div class="color-swatch-grid">
                            <button class="swatch active"></button>
                            <button class="swatch"></button>
                        </div>
                    </div>
                </div>
                <a class="btn btn-outline" href="actions.php?action=add-to-cart&id=<?= urlencode($products[4]['id']) ?>&redirect=home.php#produk">Tambah ke Keranjang</a>
            </div>
            <div class="feature-image feature-image-large">
                <img src="https://static.nike.com/a/images/t_prod_pc/w_960,c_limit,q_auto,f_auto/4c824f9c-d23d-43e8-8883-f2ecb1d747e6/nike-sb-zoom-tennis-classic-x-rassvet-blue-void-and-sail-io9846-400-release-date.jpg" alt="Raw Energy shoe">
            </div>
        </section>

        <section class="feature-panel feature-dark">
            <div class="feature-image feature-image-large">
                <img src="https://static.nike.com/a/images/t_web_pw_592_v2/f_auto/3b621928-ac21-4ff9-8180-a97d1ffc7a9f/ZM+VAPOR+16+ELITE+FG+SE.png" alt="Stealth mode sneaker">
            </div>
            <div class="feature-copy feature-copy-right">
                <span>Mode Siluman</span>
                <h2>Kedalaman atmosferis di setiap langkah.</h2>
                <div class="size-grid">
                    <button>9.5</button>
                    <button class="active">10.5</button>
                    <button>11.5</button>
                </div>
                <a class="btn btn-primary" href="#produk">Dapatkan Akses Awal</a>
            </div>
        </section>

        <section class="elite-section">
            <div class="elite-copy">
                <span>Seri Elite</span>
                <h2>Standar untuk pengerjaan premium.</h2>
                <div class="elite-features">
                    <div class="feature-card">
                        <strong>Ultra Ringan</strong>
                        <p>Konstruksi atas full mesh.</p>
                    </div>
                    <div class="feature-card">
                        <strong>Max Bounce</strong>
                        <p>Teknologi busa karbon daur ulang.</p>
                    </div>
                </div>
                <a class="btn btn-primary" href="#produk">Belanja Elite</a>
            </div>
            <div class="elite-image">
                <img src="https://images.unsplash.com/photo-1542293787938-c9e299b8807c?auto=format&fit=crop&w=900&q=80" alt="Elite Series shoe">
            </div>
        </section>

        <section class="store-section">
            <div class="store-large-card">
                <img src="https://images.unsplash.com/photo-1500534623283-312aade485b7?auto=format&fit=crop&w=900&q=80" alt="Street is your track">
                <div class="store-large-copy">
                    <span>Jalanan adalah lintasanmu.</span>
                    <strong>Temukan koleksi lari</strong>
                </div>
            </div>
            <div class="store-side-cards">
                <div class="store-card">
                    <span>Cari Toko</span>
                    <p>Rasakan keunggulan Shoestallers langsung di toko. Temukan lokasi di seluruh dunia.</p>
                    <a href="#">Lihat Peta →</a>
                </div>
                <div class="store-card">
                    <span>Hadiah Anggota</span>
                    <p>Dapatkan akses eksklusif ke yang terbaik dari Shoestallers. Gabung gratis hari ini.</p>
                    <a href="#">Gabung Sekarang →</a>
                </div>
            </div>
        </section>
    </main>

    <?php include __DIR__ . '/footer.php'; ?>
</body>
</html>
