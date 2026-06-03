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
if ($currentUser) {
    header('Location: profile.php');
    exit;
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SHOESTALLERS - Profil & Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include __DIR__ . '/header.php'; ?>

    <main>
        <section class="account-panel">
            <div class="section-header small">
                <span>Akun</span>
                <?php if ($currentUser): ?>
                    <h2>Halo, <?= htmlspecialchars($currentUser['name']) ?></h2>
                <?php else: ?>
                    <h2>Masuk atau Daftar</h2>
                <?php endif; ?>
            </div>

            <div class="auth-forms auth-grid">
                    <?php if ($currentUser): ?>
                        <div class="profile-card">
                            <div class="profile-header">
                                <strong><?= htmlspecialchars($currentUser['name']) ?></strong>
                                <span><?= htmlspecialchars($currentUser['role']) ?></span>
                            </div>
                            <div class="profile-meta">
                                <div><span>Email</span><strong><?= htmlspecialchars($currentUser['email']) ?></strong></div>
                                <div><span>Kota</span><strong><?= htmlspecialchars($currentUser['city']) ?></strong></div>
                                <div><span>Telp</span><strong><?= htmlspecialchars($currentUser['phone']) ?></strong></div>
                            </div>
                            <div class="profile-orders">
                                <span>History Pesanan</span>
                                <?php foreach ($orderHistory as $order): ?>
                                    <div class="order-line">
                                        <div><?= htmlspecialchars($order['order']) ?></div>
                                        <div><?= htmlspecialchars($order['date']) ?></div>
                                        <div><?= rupiah($order['total']) ?></div>
                                        <div class="status status-<?= strtolower(str_replace(' ', '-', $order['status'])) ?>"><?= htmlspecialchars($order['status']) ?></div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <a class="btn btn-primary" href="actions.php?action=logout&redirect=auth.php">Logout</a>
                        </div>
                    <?php else: ?>
                        <div class="auth-panel">
                            <form class="auth-form" method="post" action="actions.php?redirect=auth.php">
                                <h3>Masuk</h3>
                                <label>Email
                                    <input type="email" name="email" placeholder="contoh@shoes.id" required>
                                </label>
                                <label>Password
                                    <input type="password" name="password" placeholder="●●●●●●●●" required>
                                </label>
                                <button type="submit" name="login" class="btn btn-primary">Masuk</button>
                            </form>

                            <form class="auth-form signup" method="post" action="actions.php?redirect=auth.php">
                                <h3>Buat Akun</h3>
                                <p>Daftar untuk simpan pesanan, checkout lebih cepat, dan akses riwayat belanja.</p>
                                <label>Nama Lengkap
                                    <input type="text" name="name" placeholder="Nama lengkap" required>
                                </label>
                                <label>Email
                                    <input type="email" name="email" placeholder="nama@shoes.id" required>
                                </label>
                                <label>Kota
                                    <input type="text" name="city" placeholder="Jakarta" required>
                                </label>
                                <label>No. HP
                                    <input type="text" name="phone" placeholder="0812xxxx" required>
                                </label>
                                <label>Password
                                    <input type="password" name="password" placeholder="Minimal 8 karakter" required>
                                </label>
                                <button type="submit" name="signup" class="btn btn-outline">Daftar</button>
                            </form>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </section>
    </main>

    <?php include __DIR__ . '/footer.php'; ?>
</body>
</html>
