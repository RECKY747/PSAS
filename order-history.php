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
    <title>SHOESTALLERS - Order History</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include __DIR__ . '/header.php'; ?>

    <main class="history-page">
        <section class="history-header">
            <div class="breadcrumb">
                <a href="profile.php">Profile</a>
                <span>›</span>
                <span>Order History</span>
            </div>
            <div>
                <span>Order History</span>
                <h2>Your Orders</h2>
            </div>
        </section>

        <section class="history-filters">
            <div class="filter-control">
                <label>Status</label>
                <select>
                    <option>All Orders</option>
                    <option>Delivered</option>
                    <option>Shipped</option>
                    <option>Processing</option>
                </select>
            </div>
            <div class="filter-control">
                <label>Time Range</label>
                <select>
                    <option>Last 3 Months</option>
                    <option>Last 6 Months</option>
                    <option>Last Year</option>
                </select>
            </div>
            <button class="btn btn-outline">Clear Filters</button>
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
                                <strong>ORDER #<?= htmlspecialchars($order['order']) ?></strong>
                                <?php if ($item): ?>
                                    <p><?= htmlspecialchars($item['product']['name']) ?></p>
                                    <p>Size: <?= htmlspecialchars($item['product']['size'] ?? '10.5') ?> • Quantity: <?= intval($item['quantity']) ?></p>
                                <?php endif; ?>
                                <div class="history-meta-row">
                                    <div>
                                        <span>Ordered On</span>
                                        <strong><?= htmlspecialchars($order['date']) ?></strong>
                                    </div>
                                    <div>
                                        <span>Estimated Delivery</span>
                                        <strong><?= htmlspecialchars($order['date']) ?></strong>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="history-card-actions">
                            <strong><?= rupiah($order['total']) ?></strong>
                            <div class="history-buttons">
                                <a class="btn btn-outline btn-small" href="#">View Details</a>
                                <a class="btn btn-primary btn-small" href="#">Track Order</a>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
                <div class="history-more">
                    <button class="btn btn-outline">Show More Orders</button>
                </div>
            <?php endif; ?>
        </section>
    </main>

    <?php include __DIR__ . '/footer.php'; ?>
</body>
</html>
