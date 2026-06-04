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
$cartTotal = cartTotal($cartItems);
$flash = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);
$recommended = array_slice($products, 0, 4);
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SHOESTALLERS - Keranjang</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include __DIR__ . '/header.php'; ?>

    <main class="cart-page">
        <section class="cart-top">
            <div>
                <span>Keranjang</span>
                <h2>Keranjang Belanja</h2>
            </div>
            <div class="cart-summary-mini">
                <span><?= $cartCount ?> item</span>
                <strong><?= rupiah($cartTotal) ?></strong>
            </div>
        </section>

        <section class="bag-section">
            <div class="bag-items">
                <?php if (empty($cartItems)): ?>
                    <div class="empty-cart empty-cart-large">
                        <p>Keranjang kosong. Tambahkan produk untuk mulai belanja.</p>
                        <a class="btn btn-outline" href="home.php#produk">Kembali ke Koleksi</a>
                    </div>
                <?php else: ?>
                    <?php foreach ($cartItems as $item): ?>
                        <article class="bag-item-card">
                            <div class="bag-item-media">
                                <img src="<?= htmlspecialchars($item['product']['image']) ?>" alt="<?= htmlspecialchars($item['product']['name']) ?>">
                            </div>
                            <div class="bag-item-details">
                                <div class="bag-item-header">
                                    <a class="bag-item-link" href="product.php?id=<?= urlencode($item['product']['id']) ?>&size=<?= urlencode($item['size']) ?>">
                                        <strong><?= htmlspecialchars($item['product']['name']) ?></strong>
                                    </a>
                                    <span><?= htmlspecialchars($item['product']['category']) ?> • <?= htmlspecialchars($item['product']['description']) ?></span>
                                </div>
                                <div class="bag-item-price-inline">
                                    <strong><?= rupiah($item['subtotal']) ?></strong>
                                </div>
                                <div class="bag-item-meta">
                                    <span>Size: <?= htmlspecialchars($item['size']) ?></span>
                                    <span>Qty: <?= $item['quantity'] ?></span>
                                </div>
                                <div class="bag-item-actions">
                                    <a class="link-icon" href="#">❤</a>
                                    <a class="link-icon" href="actions.php?action=remove-from-cart&id=<?= urlencode($item['cartKey']) ?>&redirect=cart.php">🗑</a>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <aside class="cart-summary-box">
                <div class="summary-card">
                    <h3>Ringkasan</h3>
                    <div class="summary-item"><span>Subtotal</span><span><?= rupiah($cartTotal) ?></span></div>
                    <div class="summary-item"><span>Ongkos Kirim</span><span>Rp 0</span></div>
                    <div class="summary-item"><span>Pajak</span><span>Rp 0</span></div>
                    <div class="summary-total"><span>Total</span><strong><?= rupiah($cartTotal) ?></strong></div>
                    <div class="promo-code">
                        <input type="text" placeholder="Kode Promo">
                        <button class="btn btn-outline">Terapkan</button>
                    </div>
                    <?php if (!empty($cartItems)): ?>
                        <div class="summary-actions">
                            <a class="btn btn-outline btn-full" href="actions.php?action=clear-cart&redirect=cart.php">Bersihkan Keranjang</a>
                        </div>
                    <?php endif; ?>
                    <a class="btn btn-primary btn-full" href="checkout.php">Lanjutkan Pembayaran</a>
                </div>
            </aside>
        </section>

        <section class="recommend-section">
            <div class="section-header">
                <span>Direkomendasikan untuk Anda</span>
                <h2>Mungkin Anda Suka</h2>
            </div>
            <div class="recommend-grid">
                <?php foreach ($recommended as $product): ?>
                    <article class="recommend-card">
                        <img src="<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
                        <div class="recommend-body">
                            <strong><?= htmlspecialchars($product['name']) ?></strong>
                            <span><?= htmlspecialchars($product['category']) ?></span>
                            <strong><?= rupiah($product['price']) ?></strong>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>
    </main>

    <?php include __DIR__ . '/footer.php'; ?>
</body>
</html>
