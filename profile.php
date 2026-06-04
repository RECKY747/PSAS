<?php
session_start();
require_once __DIR__ . '/data.php';
require_once __DIR__ . '/helpers.php';

if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$currentUser = $_SESSION['user'] ?? null;
if (!$currentUser) {
    header('Location: auth.php');
    exit;
}

$cartCount = array_sum($_SESSION['cart']);
$orders = $_SESSION['orders'] ?? [];
$recentOrders = array_slice($orders, 0, 2);

?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SHOESTALLERS - Profil</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include __DIR__ . '/header.php'; ?>

    <main class="profile-page">
        <section class="profile-hero">
            <div class="profile-top">
                <div class="profile-user-card">
                    <div class="avatar-box">👤</div>
                    <div class="profile-title">
                        <strong><?= htmlspecialchars($currentUser['name']) ?></strong>
                        <span><?= htmlspecialchars($currentUser['email']) ?></span>
                    </div>
                </div>
                <div class="profile-actions">
                    <a class="btn btn-primary" href="#">Edit Profil</a>
                    <a class="btn btn-outline" href="actions.php?action=logout&redirect=profile.php">Logout</a>
                </div>
            </div>

            <div class="profile-stats">
                <div class="profile-stat">
                    <span>Orders</span>
                    <strong><?= count($orders) ?></strong>
                </div>
                <div class="profile-stat">
                    <span>City</span>
                    <strong><?= htmlspecialchars($currentUser['city'] ?? '-') ?></strong>
                </div>
                <div class="profile-stat">
                    <span>Phone</span>
                    <strong><?= htmlspecialchars($currentUser['phone'] ?? '-') ?></strong>
                </div>
            </div>
        </section>

        <section class="profile-dashboard">
            <aside class="profile-sidebar">
                <div class="sidebar-title">Menu Akun</div>
                <ul class="sidebar-menu">
                    <li class="active"><span>👤</span>Profil Saya</li>
                    <li><a href="order-history.php"><span>🧾</span>Riwayat Pesanan</a></li>
                    <li><span>📍</span>Alamat Saya</li>
                    <li><span>💳</span>Metode Pembayaran</li>
                    <li><span>🔔</span>Pengaturan Notifikasi</li>
                    <li><span>❓</span>Pusat Bantuan</li>
                </ul>
            </aside>

            <div class="dashboard-main">
                <div class="section-header small order-header">
                    <div>
                        <span>Detail Akun</span>
                        <h2>Informasi Profil</h2>
                    </div>
                    <a class="view-all" href="profile.php">LIHAT SEMUA</a>
                </div>

                <div class="detail-grid">
                    <div class="detail-card">
                        <span>Nama Lengkap</span>
                        <strong><?= htmlspecialchars($currentUser['name']) ?></strong>
                    </div>
                    <div class="detail-card">
                        <span>Email</span>
                        <strong><?= htmlspecialchars($currentUser['email']) ?></strong>
                    </div>
                    <div class="detail-card">
                        <span>Nomor HP</span>
                        <strong><?= htmlspecialchars($currentUser['phone']) ?></strong>
                    </div>
                    <div class="detail-card">
                        <span>Kota</span>
                        <strong><?= htmlspecialchars($currentUser['city']) ?></strong>
                    </div>
                </div>

                <div class="section-header small order-header">
                    <div>
                        <span>Pesanan Terbaru</span>
                        <h2>Pembelian Terakhir</h2>
                    </div>
                    <a class="view-all" href="profile.php">LIHAT SEMUA</a>
                </div>

                <div class="orders-grid">
                    <?php if (empty($recentOrders)): ?>
                        <div class="empty-cart">
                            <p>Belum ada pesanan. Lanjutkan belanja untuk membuat order pertama.</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($recentOrders as $order): ?>
                            <?php $item = $order['items'][0] ?? null; ?>
                            <article class="order-card">
                                <div class="order-card-image">
                                    <?php if ($item): ?>
                                        <img src="<?= htmlspecialchars($item['product']['image']) ?>" alt="<?= htmlspecialchars($item['product']['name']) ?>">
                                    <?php endif; ?>
                                </div>
                                <div class="order-card-body">
                                    <span class="status status-<?= strtolower(str_replace(' ', '-', $order['status'])) ?>"><?= htmlspecialchars($order['status']) ?></span>
                                    <strong><?= htmlspecialchars($item['product']['name'] ?? 'Pesanan #'.htmlspecialchars($order['order'])) ?></strong>
                                    <p>Pesanan #<?= htmlspecialchars($order['order']) ?> • <?= htmlspecialchars($order['date']) ?></p>
                                </div>
                                <div class="order-card-meta">
                                    <strong><?= rupiah($order['total']) ?></strong>
                                    <a class="btn btn-outline btn-small" href="#">Lacak Pesanan</a>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </section>
    </main>

    <?php include __DIR__ . '/footer.php'; ?>
</body>
</html>
