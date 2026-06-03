<?php
if (!isset($currentUser)) {
    $currentUser = null;
}
if (!isset($cartCount)) {
    $cartCount = 0;
}
$currentPage = basename($_SERVER['PHP_SELF']);
$accountLink = $currentUser ? 'profile.php' : 'auth.php';
?>
<header class="site-header">
    <div class="brand">SHOESTALLERS</div>
    <nav class="main-nav">
        <a class="<?= $currentPage === 'home.php' ? 'active' : '' ?>" href="home.php">Home</a>
        <a href="home.php#produk">Shop</a>
        <a href="cart.php">Cart</a>
        <a href="<?= $accountLink ?>">Profile</a>
    </nav>
    <div class="header-icons">
        <a class="icon-link" href="#">🔍</a>
        <a class="icon-link" href="#">❤</a>
        <a class="icon-link" href="cart.php">🛒<span><?= $cartCount ?></span></a>
        <a class="icon-link" href="<?= $accountLink ?>">👤</a>
    </div>
</header>
<?php if (!empty($flash)): ?>
    <div class="flash-message"><?= htmlspecialchars($flash) ?></div>
<?php endif; ?>
