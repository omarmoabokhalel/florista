<?php
require_once 'includes/config.php';
header('Content-Type: application/json');

$action = $_POST['action'] ?? '';
$productId = intval($_POST['product_id'] ?? 0);
$change = intval($_POST['change'] ?? 0);

if (!$productId) { echo json_encode(['success' => false]); exit(); }

switch ($action) {
    case 'update':
        if (isset($_SESSION['cart'][$productId])) {
            $newQty = $_SESSION['cart'][$productId]['quantity'] + $change;
            if ($newQty <= 0) {
                unset($_SESSION['cart'][$productId]);
                $quantity = 0;
            } else {
                $_SESSION['cart'][$productId]['quantity'] = max(1, min(99, $newQty));
                $quantity = $_SESSION['cart'][$productId]['quantity'];
            }
            $subtotal = getCartTotal();
            $shipping = $subtotal > 500 ? 0 : ($subtotal > 0 ? 50 : 0);
            echo json_encode([
                'success' => true,
                'quantity' => $quantity,
                'item_total' => number_format(($quantity > 0 ? $_SESSION['cart'][$productId]['price'] ?? 0 : 0) * $quantity, 2),
                'subtotal' => number_format($subtotal, 2),
                'total' => number_format($subtotal + $shipping, 2),
                'cart_count' => getCartCount()
            ]);
        } else {
            echo json_encode(['success' => false]);
        }
        break;

    case 'remove':
        unset($_SESSION['cart'][$productId]);
        $subtotal = getCartTotal();
        $shipping = $subtotal > 500 ? 0 : ($subtotal > 0 ? 50 : 0);
        echo json_encode([
            'success' => true,
            'subtotal' => number_format($subtotal, 2),
            'total' => number_format($subtotal + $shipping, 2),
            'cart_count' => getCartCount()
        ]);
        break;

    default:
        echo json_encode(['success' => false]);
}
?>