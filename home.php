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
    <title>SHOESTALLERS - Home</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include __DIR__ . '/header.php'; ?>

    <main>
        <section class="hero hero-main">
            <div class="hero-copy">
                <h1>OWN THE MOMENT.</h1>
                <p>Engineered for high-performance commerce, blending raw energy with sophisticated craftsmanship. Discover the New Release collection.</p>
                <div class="hero-actions">
                    <a class="btn btn-primary" href="#produk">Shop Now</a>
                    <a class="btn btn-outline" href="#produk">Watch Trailer</a>
                </div>
            </div>
            <div class="hero-visual">
                <div class="hero-visual-card">
                    <img src="https://images.unsplash.com/photo-1519741491598-f0427b2b534c?auto=format&fit=crop&w=900&q=80" alt="Featured sneakers">
                </div>
            </div>
        </section>

        <section class="collection-section">
            <div class="collection-header">
                <div>
                    <span>Essential Gear</span>
                    <h2>New Collection</h2>
                </div>
                <div class="collection-filters">
                    <button class="filter active">All</button>
                    <button class="filter">Running</button>
                    <button class="filter">Basketball</button>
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
                <span>Raw Energy</span>
                <h2>Speed refined. Power redefined.</h2>
                <div class="feature-meta">
                    <div>
                        <span>Price</span>
                        <strong>$189.99</strong>
                    </div>
                    <div>
                        <span>Colorway</span>
                        <div class="color-swatch-grid">
                            <button class="swatch active"></button>
                            <button class="swatch"></button>
                        </div>
                    </div>
                </div>
                <a class="btn btn-outline" href="actions.php?action=add-to-cart&id=<?= urlencode($products[4]['id']) ?>&redirect=home.php#produk">Add to Cart</a>
            </div>
            <div class="feature-image feature-image-large">
                <img src="https://images.unsplash.com/photo-1595950652970-f805d83fe5cd?auto=format&fit=crop&w=900&q=80" alt="Raw Energy shoe">
            </div>
        </section>

        <section class="feature-panel feature-dark">
            <div class="feature-image feature-image-large">
                <img src="https://images.unsplash.com/photo-1519741491598-f0427b2b534c?auto=format&fit=crop&w=900&q=80" alt="Stealth mode sneaker">
            </div>
            <div class="feature-copy feature-copy-right">
                <span>Stealth Mode</span>
                <h2>Atmospheric depth in every stride.</h2>
                <div class="size-grid">
                    <button>9.5</button>
                    <button class="active">10.5</button>
                    <button>11.5</button>
                </div>
                <a class="btn btn-primary" href="#produk">Get Early Access</a>
            </div>
        </section>

        <section class="elite-section">
            <div class="elite-copy">
                <span>Elite Series</span>
                <h2>The standard for premium craftsmanship.</h2>
                <div class="elite-features">
                    <div class="feature-card">
                        <strong>Ultra Light</strong>
                        <p>Full mesh upper construction.</p>
                    </div>
                    <div class="feature-card">
                        <strong>Max Bounce</strong>
                        <p>Recycled carbon foam tech.</p>
                    </div>
                </div>
                <a class="btn btn-primary" href="#produk">Shop Elite</a>
            </div>
            <div class="elite-image">
                <img src="https://images.unsplash.com/photo-1542293787938-c9e299b8807c?auto=format&fit=crop&w=900&q=80" alt="Elite Series shoe">
            </div>
        </section>

        <section class="store-section">
            <div class="store-large-card">
                <img src="https://images.unsplash.com/photo-1500534623283-312aade485b7?auto=format&fit=crop&w=900&q=80" alt="Street is your track">
                <div class="store-large-copy">
                    <span>The street is your track.</span>
                    <strong>Discover running</strong>
                </div>
            </div>
            <div class="store-side-cards">
                <div class="store-card">
                    <span>Find a Store</span>
                    <p>Experience Shoestallers excellence in person. Discover locations worldwide.</p>
                    <a href="#">View Map →</a>
                </div>
                <div class="store-card">
                    <span>Member Rewards</span>
                    <p>Get exclusive access to the best of Shoestallers. Join for free today.</p>
                    <a href="#">Join Now →</a>
                </div>
            </div>
        </section>
    </main>

    <?php include __DIR__ . '/footer.php'; ?>
</body>
</html>
