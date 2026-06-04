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
$orders = array_reverse($orders);
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SHOESTALLERS - Riwayat Pesanan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include __DIR__ . '/header.php'; ?>

    <main class="history-page">
        <section class="history-header">
            <div class="breadcrumb">
                <a href="profile.php">Profil</a>
                <span>›</span>
                <span>Riwayat Pesanan</span>
            </div>
            <div>
                <span>Riwayat Pesanan</span>
                <h2>Pesanan Anda</h2>
            </div>
        </section>

        <section class="history-filters">
            <div class="filter-control">
                <label>Status</label>
                <select>
                    <option>Semua Pesanan</option>
                    <option>Terkirim</option>
                    <option>Dikirim</option>
                    <option>Diproses</option>
                </select>
            </div>
            <div class="filter-control">
                <label>Rentang Waktu</label>
                <select>
                    <option>3 Bulan Terakhir</option>
                    <option>6 Bulan Terakhir</option>
                    <option>1 Tahun Terakhir</option>
                </select>
            </div>
            <button class="btn btn-outline">Bersihkan Filter</button>
        </section>

        <section class="history-list">
            <?php if (empty($orders)): ?>
                <div class="empty-cart empty-cart-large">
                    <p>Tidak ada pesanan saat ini. Mulai belanja untuk membuat order pertama.</p>
                    <a class="btn btn-primary" href="home.php#produk">Belanja Sekarang</a>
                </div>
            <?php else: ?>
                <?php foreach ($orders as $order): ?>
                    <?php $item = $order['items'][0] ?? null; ?>
                    <article class="history-card">
                        <div class="history-card-main">
                            <div class="history-card-image">
                                <?php if ($item): ?>
                                    <img src="<?= htmlspecialchars($item['product']['image']) ?>" alt="<?= htmlspecialchars($item['product']['name']) ?>">
                                <?php endif; ?>
                            </div>
                            <div class="history-card-info">
                                <span class="status status-<?= strtolower(str_replace(' ', '-', $order['status'])) ?>"><?= htmlspecialchars($order['status']) ?></span>
                                <strong>PESANAN #<?= htmlspecialchars($order['order']) ?></strong>
                                <?php if ($item): ?>
                                    <p><?= htmlspecialchars($item['product']['name']) ?></p>
                                    <p>Ukuran: <?= htmlspecialchars($item['product']['size'] ?? '10.5') ?> • Jumlah: <?= intval($item['quantity']) ?></p>
                                <?php endif; ?>
                                <div class="history-meta-row">
                                    <div>
                                        <span>Dipesan Pada</span>
                                        <strong><?= htmlspecialchars($order['date']) ?></strong>
                                    </div>
                                    <div>
                                        <span>Perkiraan Pengiriman</span>
                                        <strong><?= htmlspecialchars($order['date']) ?></strong>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="history-card-actions">
                            <strong><?= rupiah($order['total']) ?></strong>
                            <div class="history-buttons">
                                <a class="btn btn-outline btn-small" href="#">Lihat Detail</a>
                                <a class="btn btn-primary btn-small" href="#">Lacak Pesanan</a>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
                <div class="history-more">
                    <button class="btn btn-outline">Tampilkan Pesanan Lain</button>
                </div>
            <?php endif; ?>
        </section>
    </main>

    <?php include __DIR__ . '/footer.php'; ?>
</body>
</html>
