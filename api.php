<?php
declare(strict_types=1);

session_start();
header('Content-Type: application/json; charset=utf-8');

$products = require __DIR__ . '/products.php';

$_SESSION['cart'] ??= [];
$_SESSION['orders'] ??= [];

const VAT_RATE = 0.15;

function respond(array $payload, int $status = 200): never
{
    http_response_code($status);
    echo json_encode($payload, JSON_THROW_ON_ERROR);
    exit;
}

function cartPayload(array $products): array
{
    $items = [];
    $total = 0;
    $count = 0;

    foreach ($_SESSION['cart'] as $id => $quantity) {
        $product = array_values(array_filter($products, fn (array $item): bool => $item['id'] === (int) $id))[0] ?? null;
        if ($product === null || $quantity < 1) {
            continue;
        }
        $items[] = ['product' => $product, 'quantity' => $quantity];
        $count += $quantity;
        $total += $product['price'] * $quantity;
    }

    $subtotal = round($total, 2);
    $vat = round($subtotal * VAT_RATE, 2);

    return [
        'items' => $items,
        'count' => $count,
        'subtotal' => $subtotal,
        'vat' => $vat,
        'total' => round($subtotal + $vat, 2),
    ];
}

function findProduct(array $products, int $productId): ?array
{
    foreach ($products as $product) {
        if ($product['id'] === $productId) {
            return $product;
        }
    }

    return null;
}

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
if ($method === 'GET') {
    respond(['products' => $products, 'cart' => cartPayload($products), 'orders' => $_SESSION['orders']]);
}

if ($method !== 'POST') {
    respond(['error' => 'Method not allowed.'], 405);
}

$input = json_decode(file_get_contents('php://input'), true) ?: [];
$action = $input['action'] ?? '';
$productId = (int) ($input['productId'] ?? 0);
$product = findProduct($products, $productId);

if (in_array($action, ['add', 'increase', 'decrease', 'remove'], true) && $product === null) {
    respond(['error' => 'That product does not exist.'], 422);
}

if (in_array($action, ['add', 'increase'], true)) {
    $nextQuantity = ($_SESSION['cart'][$productId] ?? 0) + 1;
    if ($nextQuantity > $product['stock']) {
        respond(['error' => 'There is not enough stock for that product.'], 422);
    }
    $_SESSION['cart'][$productId] = $nextQuantity;
} elseif ($action === 'decrease') {
    $_SESSION['cart'][$productId] = max(0, ($_SESSION['cart'][$productId] ?? 0) - 1);
} elseif ($action === 'remove') {
    unset($_SESSION['cart'][$productId]);
} elseif ($action === 'checkout') {
    $cart = cartPayload($products);
    if ($cart['count'] === 0) {
        respond(['error' => 'Add an item before checking out.'], 422);
    }

    $customerName = trim((string) ($input['customerName'] ?? 'Guest customer'));
    if ($customerName === '') {
        respond(['error' => 'A customer name is required.'], 422);
    }

    $order = [
        'id' => 'CC-' . date('YmdHis') . '-' . random_int(100, 999),
        'customerName' => $customerName,
        'items' => $cart['items'],
        'subtotal' => $cart['subtotal'],
        'vat' => $cart['vat'],
        'total' => $cart['total'],
        'status' => 'Received',
        'createdAt' => date(DATE_ATOM),
    ];
    $_SESSION['orders'][] = $order;
    $_SESSION['cart'] = [];
    respond(['message' => 'Order received. Thank you for choosing Classic Comfort.', 'order' => $order, 'cart' => cartPayload($products)]);
} elseif ($action === 'orders') {
    respond(['orders' => $_SESSION['orders']]);
} else {
    respond(['error' => 'Unknown cart action.'], 422);
}

respond(['cart' => cartPayload($products)]);