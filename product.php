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

$productId = $_GET['id'] ?? '';
$productDetail = findProduct($products, $productId);
$selectedSize = $_GET['size'] ?? '';
if ($productDetail) {
    $availableSizes = $productDetail['sizes'] ?? [];
    if (!$selectedSize || !in_array($selectedSize, $availableSizes, true)) {
        $selectedSize = $availableSizes[0] ?? '10.5';
    }
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SHOESTALLERS - Detail Produk</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include __DIR__ . '/header.php'; ?>

    <main class="product-page">
        <?php if ($productDetail): ?>
            <section class="product-detail-panel">
                <div class="product-detail-image">
                    <img src="<?= htmlspecialchars($productDetail['image']) ?>" alt="<?= htmlspecialchars($productDetail['name']) ?>">
                </div>
                <div class="product-detail-content">
                    <span class="eyebrow">Detail Koleksi</span>
                    <h1><?= htmlspecialchars($productDetail['name']) ?></h1>
                    <p class="product-category"><?= htmlspecialchars($productDetail['category']) ?></p>
                    <p class="product-description"><?= htmlspecialchars($productDetail['description']) ?></p>
                    <div class="product-meta-grid">
                        <div>
                            <span class="meta-label">Kategori</span>
                            <p><?= htmlspecialchars($productDetail['category']) ?></p>
                        </div>
                        <div>
                            <span class="meta-label">Harga</span>
                            <p><?= rupiah($productDetail['price']) ?></p>
                        </div>
                    </div>
                    <div class="product-size-block">
                        <span class="meta-label">Ukuran</span>
                        <div class="product-size-grid">
                            <?php foreach ($productDetail['sizes'] as $sizeOption): ?>
                                <a class="size-pill <?= $selectedSize === $sizeOption ? 'active' : '' ?>" href="product.php?id=<?= urlencode($productDetail['id']) ?>&size=<?= urlencode($sizeOption) ?>">
                                    <?= htmlspecialchars($sizeOption) ?>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="product-detail-footer">
                        <a class="btn btn-primary" href="actions.php?action=add-to-cart&id=<?= urlencode($productDetail['id']) ?>&size=<?= urlencode($selectedSize) ?>&redirect=product.php?id=<?= urlencode($productDetail['id']) ?>&size=<?= urlencode($selectedSize) ?>">Tambahkan ke Keranjang</a>
                        <a class="link-back" href="home.php#produk">Kembali ke Koleksi</a>
                    </div>
                </div>
            </section>
        <?php else: ?>
            <section class="product-detail-panel">
                <div class="empty-cart">
                    <p>Produk tidak ditemukan. Silakan kembali ke koleksi.</p>
                    <a class="btn btn-outline" href="home.php#produk">Kembali ke Produk</a>
                </div>
            </section>
        <?php endif; ?>
    </main>

    <?php include __DIR__ . '/footer.php'; ?>
</body>
</html>
