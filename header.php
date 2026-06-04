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
        <a class="nav-link <?= $currentPage === 'home.php' ? 'active' : '' ?>" href="home.php">Beranda</a>
        <a class="nav-link" href="home.php#produk">Belanja</a>
        <a class="nav-link <?= $currentPage === 'cart.php' ? 'active' : '' ?>" href="cart.php">Keranjang</a>
        <a class="nav-link <?= in_array($currentPage, ['profile.php', 'auth.php'], true) ? 'active' : '' ?>" href="<?= $accountLink ?>">Profil</a>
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
<script>
document.addEventListener('DOMContentLoaded', function () {
    var path = window.location.pathname.split('/').pop();
    var hash = window.location.hash;
    var links = document.querySelectorAll('.main-nav .nav-link');
    links.forEach(function (link) {
        link.classList.remove('active');
    });

    if (path === 'home.php' && hash === '#produk') {
        document.querySelector('.main-nav .nav-link[href="home.php#produk"]')?.classList.add('active');
    } else if (path === 'home.php') {
        document.querySelector('.main-nav .nav-link[href="home.php"]')?.classList.add('active');
    } else if (path === 'cart.php') {
        document.querySelector('.main-nav .nav-link[href="cart.php"]')?.classList.add('active');
    } else if (path === 'profile.php' || path === 'auth.php') {
        document.querySelector('.main-nav .nav-link[href="<?= $accountLink ?>"]')?.classList.add('active');
    }
});
</script>
