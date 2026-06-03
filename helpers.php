<?php

function rupiah(int $value): string
{
    return 'Rp ' . number_format($value, 0, ',', '.');
}

function findProduct(array $products, string $id): ?array
{
    foreach ($products as $product) {
        if ($product['id'] === $id) {
            return $product;
        }
    }
    return null;
}

function getCartItems(array $products, array $cart): array
{
    $items = [];
    foreach ($cart as $cartKey => $quantity) {
        [$productId, $size] = array_pad(explode(':', $cartKey, 2), 2, '');
        $product = findProduct($products, $productId);
        if ($product) {
            $availableSizes = $product['sizes'] ?? [];
            if (!$size || !in_array($size, $availableSizes, true)) {
                $size = $availableSizes[0] ?? '10.5';
            }
            $items[] = [
                'cartKey' => $cartKey,
                'product' => $product,
                'size' => $size,
                'quantity' => $quantity,
                'subtotal' => $product['price'] * $quantity,
            ];
        }
    }
    return $items;
}

function cartTotal(array $items): int
{
    return array_sum(array_column($items, 'subtotal'));
}

function orderHistory(): array
{
    return [
        [
            'order' => 'STL-2026-001',
            'date' => '28 Mei 2026',
            'total' => 2500000,
            'status' => 'Selesai',
        ],
        [
            'order' => 'STL-2026-002',
            'date' => '14 Mei 2026',
            'total' => 1160000,
            'status' => 'Dalam Proses',
        ],
    ];
}
