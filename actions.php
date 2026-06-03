<?php
session_start();
require_once __DIR__ . '/data.php';
require_once __DIR__ . '/helpers.php';

if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$redirect = trim($_REQUEST['redirect'] ?? 'home.php');
$allowedPages = ['home.php', 'cart.php', 'product.php', 'auth.php', 'checkout.php', 'index.php'];
$redirectPath = basename(parse_url($redirect, PHP_URL_PATH) ?: 'home.php');
if (!in_array($redirectPath, $allowedPages, true)) {
    $redirect = 'home.php';
}

$action = $_REQUEST['action'] ?? null;
$flash = null;

if ($action === 'logout') {
    unset($_SESSION['user']);
    $flash = 'Anda telah keluar dari akun.';
}

if ($action === 'add-to-cart' && isset($_REQUEST['id'])) {
    $productId = $_REQUEST['id'];
    $product = findProduct($products, $productId);
    if ($product) {
        $size = trim($_REQUEST['size'] ?? '');
        $availableSizes = $product['sizes'] ?? [];
        if (!$size || !in_array($size, $availableSizes, true)) {
            $size = $availableSizes[0] ?? '10.5';
        }
        $cartKey = $productId . ':' . $size;
        $_SESSION['cart'][$cartKey] = ($_SESSION['cart'][$cartKey] ?? 0) + 1;
        $flash = "Produk berhasil ditambahkan ke keranjang (Size: $size).";
    }
}

if ($action === 'remove-from-cart' && isset($_REQUEST['id'])) {
    $removeKey = $_REQUEST['id'];
    if (isset($_SESSION['cart'][$removeKey])) {
        unset($_SESSION['cart'][$removeKey]);
    } else {
        foreach ($_SESSION['cart'] as $cartKey => $quantity) {
            if (strpos($cartKey, $removeKey . ':') === 0) {
                unset($_SESSION['cart'][$cartKey]);
            }
        }
    }
    $flash = 'Produk telah dihapus dari keranjang.';
}

if ($action === 'clear-cart') {
    $_SESSION['cart'] = [];
    $flash = 'Keranjang berhasil dibersihkan.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['login'])) {
        $email = trim($_POST['email'] ?? '');
        $password = trim($_POST['password'] ?? '');

        foreach ($users as $user) {
            if ($user['email'] === $email && $user['password'] === $password) {
                $_SESSION['user'] = $user;
                $flash = "Selamat datang, {$user['name']}!";
                break;
            }
        }

        if (!$flash) {
            $flash = 'Email atau kata sandi salah. Coba lagi dengan data Indonesia yang tersedia.';
        }
    }

    if (isset($_POST['signup'])) {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $city = trim($_POST['city'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $password = trim($_POST['password'] ?? '');

        if ($name && $email && $city && $phone && $password) {
            $newUser = [
                'email' => $email,
                'password' => $password,
                'name' => $name,
                'city' => $city,
                'phone' => $phone,
                'role' => 'Member Baru',
            ];
            $_SESSION['user'] = $newUser;
            $flash = "Akun berhasil dibuat, $name. Selamat bergabung di SHOESTALLERS!";
        } else {
            $flash = 'Semua kolom wajib diisi untuk membuat akun.';
        }
    }

    if (isset($_POST['place-order'])) {
        $shippingName = trim($_POST['shipping_name'] ?? '');
        $shippingEmail = trim($_POST['shipping_email'] ?? '');
        $shippingAddress = trim($_POST['shipping_address'] ?? '');
        $shippingCity = trim($_POST['shipping_city'] ?? '');
        $shippingPhone = trim($_POST['shipping_phone'] ?? '');

        if ($shippingName && $shippingEmail && $shippingAddress && $shippingCity && $shippingPhone && !empty($_SESSION['cart'])) {
            $orderItems = getCartItems($products, $_SESSION['cart']);
            $orderTotal = cartTotal($orderItems);
            $orderId = 'STL-' . date('YmdHis');
            $orderDate = date('d M Y');

            $_SESSION['orders'] = $_SESSION['orders'] ?? [];
            $_SESSION['orders'][] = [
                'order' => $orderId,
                'date' => $orderDate,
                'total' => $orderTotal,
                'status' => 'Selesai',
                'items' => $orderItems,
                'shipping' => [
                    'name' => $shippingName,
                    'email' => $shippingEmail,
                    'address' => $shippingAddress,
                    'city' => $shippingCity,
                    'phone' => $shippingPhone,
                ],
            ];

            $_SESSION['cart'] = [];
            $flash = "Pesanan kamu telah diproses, $shippingName. Terima kasih atas belanjaannya.";
        } else {
            $flash = 'Lengkapi informasi pengiriman dan pastikan keranjang tidak kosong sebelum checkout.';
        }
    }
}

if ($flash) {
    $_SESSION['flash'] = $flash;
}

header('Location: ' . $redirect);
exit;
