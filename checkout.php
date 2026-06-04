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

$shippingName = $currentUser['name'] ?? '';
$shippingEmail = $currentUser['email'] ?? '';
$shippingCity = $currentUser['city'] ?? '';
$shippingPhone = $currentUser['phone'] ?? '';
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SHOESTALLERS - Pembayaran</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include __DIR__ . '/header.php'; ?>

    <main class="checkout-page">
        <section class="checkout-panel">
            <div class="section-header">
                <span>Pembayaran</span>
                <h2>Review Pesanan & Pengiriman</h2>
            </div>

            <?php if (empty($cartItems)): ?>
                <div class="empty-cart">
                    <p>Keranjang kosong. Tambahkan produk terlebih dahulu sebelum checkout.</p>
                    <a class="btn btn-outline" href="home.php#produk">Telusuri Produk</a>
                </div>
            <?php else: ?>
                <div class="checkout-grid">
                    <div class="checkout-summary">
                        <div class="summary-card">
                            <h3>Ringkasan Pesanan</h3>
                            <table class="cart-table">
                                <thead>
                                    <tr>
                                        <th>Produk</th>
                                        <th>Qty</th>
                                        <th>Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($cartItems as $item): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($item['product']['name']) ?></td>
                                            <td><?= $item['quantity'] ?></td>
                                            <td><?= rupiah($item['subtotal']) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                            <div class="cart-summary">
                                <span>Total Pesanan</span>
                                <strong><?= rupiah($cartTotal) ?></strong>
                            </div>
                        </div>
                    </div>

                    <div class="checkout-form-card">
                        <form class="checkout-form" method="post" action="actions.php?redirect=checkout.php">
                            <h3>Informasi Pengiriman</h3>
                            <label>Nama Penerima
                                <input type="text" name="shipping_name" value="<?= htmlspecialchars($shippingName) ?>" required>
                            </label>
                            <label>Email
                                <input type="email" name="shipping_email" value="<?= htmlspecialchars($shippingEmail) ?>" required>
                            </label>
                            <label>Alamat Pengiriman
                                <input type="text" name="shipping_address" placeholder="Jl. Contoh No. 123" required>
                            </label>
                            <label>Kota
                                <input type="text" name="shipping_city" value="<?= htmlspecialchars($shippingCity) ?>" required>
                            </label>
                            <label>No. HP
                                <input type="text" name="shipping_phone" value="<?= htmlspecialchars($shippingPhone) ?>" required>
                            </label>

                            <button type="submit" name="place-order" class="btn btn-primary">Konfirmasi Checkout</button>
                        </form>
                    </div>
                </div>
            <?php endif; ?>
        </section>
    </main>

    <?php include __DIR__ . '/footer.php'; ?>
</body>
</html>
