<?php
$pageTitle = 'Shopping Cart';
require_once 'includes/header.php';
$db = getDB();

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_to_cart'])) {
        $pid = intval($_POST['product_id']);
        $qty = max(1, intval($_POST['quantity'] ?? 1));
        $stmt = $db->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->bind_param("i", $pid);
        $stmt->execute();
        $product = $stmt->get_result()->fetch_assoc();
        if ($product) {
            if (!isset($_SESSION['cart'][$pid])) {
                $_SESSION['cart'][$pid] = ['id'=>$pid,'name'=>$product['name'],'price'=>$product['sale_price']??$product['price'],'image'=>$product['image'],'quantity'=>$qty];
            } else { $_SESSION['cart'][$pid]['quantity'] += $qty; }
            $_SESSION['success'] = 'Item added to cart!';
        }
        header('Location: cart.php'); exit();
    }
    if (isset($_POST['update_cart'])) {
        foreach ($_POST['qty'] ?? [] as $pid => $qty) {
            $qty = max(1, intval($qty));
            if (isset($_SESSION['cart'][$pid])) $_SESSION['cart'][$pid]['quantity'] = $qty;
        }
        $_SESSION['success'] = 'Cart updated!';
        header('Location: cart.php'); exit();
    }
    if (isset($_POST['remove_item'])) {
        $pid = intval($_POST['product_id']);
        unset($_SESSION['cart'][$pid]);
        header('Location: cart.php'); exit();
    }
    if (isset($_POST['clear_cart'])) {
        $_SESSION['cart'] = [];
        header('Location: cart.php'); exit();
    }
}

$cart = getCart();
$subtotal = getCartTotal();
$shipping = $subtotal > 500 ? 0 : ($subtotal > 0 ? 50 : 0);
$total = $subtotal + $shipping;

$catEmojis = ['🌹','💐','🌸','🌻','💒','🎁'];
?>

<div class="page-hero">
    <div class="container page-hero-content">
        <div class="breadcrumb">
            <a href="index.php">Home</a>
            <span class="breadcrumb-sep">›</span>
            <span>Shopping Cart</span>
        </div>
        <span class="section-label">Your Selections</span>
        <h1 class="section-title">Shopping Cart
            <?php if (count($cart) > 0): ?>
            <span style="font-size:1rem;color:var(--gold);font-family:var(--font-body);font-weight:400;margin-left:1rem">(<?= getCartCount() ?> items)</span>
            <?php endif; ?>
        </h1>
    </div>
</div>

<section class="cart-section">
    <div class="container">
        <?php if (empty($cart)): ?>
        <div class="cart-empty">
            <i class="fas fa-shopping-bag"></i>
            <h3>Your cart is empty</h3>
            <p>Discover our beautiful flower arrangements and fill your cart with love.</p>
            <a href="products.php" class="btn btn-primary" style="margin-top:1.5rem">
                <i class="fas fa-leaf"></i> Browse Our Garden
            </a>
        </div>
        <?php else: ?>
        <div class="cart-layout">
            <!-- ITEMS -->
            <div>
                <div class="cart-items-header">
                    <span>Product</span>
                    <span>Price</span>
                    <span>Quantity</span>
                    <span>Total</span>
                    <span></span>
                </div>

                <form method="POST" id="cartForm">
                    <?php foreach ($cart as $pid => $item):
                        $itemTotal = $item['price'] * $item['quantity'];
                    ?>
                    <div class="cart-item" id="cart-row-<?= $pid ?>">
                        <div class="cart-item-info">
                            <div class="img-placeholder cart-item-img" style="background:linear-gradient(135deg,#1a1015,#2d1b20);font-size:1.8rem;display:flex;align-items:center;justify-content:center;border-radius:var(--radius);border:1px solid var(--border);width:60px;height:60px;flex-shrink:0">
                                <?= $catEmojis[array_rand($catEmojis)] ?>
                            </div>
                            <div>
                                <div class="cart-item-name"><?= htmlspecialchars($item['name']) ?></div>
                                <div class="cart-item-cat">Premium Arrangement</div>
                            </div>
                        </div>
                        <div class="cart-item-price"><?= formatPrice($item['price']) ?></div>
                        <div class="cart-item-qty">
                            <button type="button" class="cart-qty-btn" onclick="changeQty(<?= $pid ?>, -1)">−</button>
                            <input type="number" name="qty[<?= $pid ?>]" id="qty-<?= $pid ?>" value="<?= $item['quantity'] ?>" min="1" max="99" class="cart-qty-input" onchange="updateQtyDisplay(<?= $pid ?>)">
                            <button type="button" class="cart-qty-btn" onclick="changeQty(<?= $pid ?>, 1)">+</button>
                        </div>
                        <div class="cart-item-total" id="item-total-<?= $pid ?>"><?= formatPrice($itemTotal) ?></div>
                        <form method="POST" style="display:inline">
                            <input type="hidden" name="product_id" value="<?= $pid ?>">
                            <button type="submit" name="remove_item" class="cart-remove" onclick="return confirm('Remove this item?')">
                                <i class="fas fa-times"></i>
                            </button>
                        </form>
                    </div>
                    <?php endforeach; ?>

                    <div style="display:flex;gap:1rem;margin-top:1.5rem;flex-wrap:wrap">
                        <button type="submit" name="update_cart" class="btn btn-outline">
                            <i class="fas fa-sync-alt"></i> Update Cart
                        </button>
                        <a href="products.php" class="btn btn-outline">
                            <i class="fas fa-arrow-left"></i> Continue Shopping
                        </a>
                        <form method="POST" style="margin-left:auto">
                            <button type="submit" name="clear_cart" class="btn btn-outline" style="color:var(--text-muted)" onclick="return confirm('Clear entire cart?')">
                                <i class="fas fa-trash"></i> Clear Cart
                            </button>
                        </form>
                    </div>
                </form>
            </div>

            <!-- SUMMARY -->
            <div class="cart-summary">
                <h3 class="summary-title">Order Summary</h3>
                <div class="summary-row">
                    <span class="summary-label">Subtotal</span>
                    <span class="summary-val" id="cart-subtotal"><?= formatPrice($subtotal) ?></span>
                </div>
                <div class="summary-row">
                    <span class="summary-label">Shipping</span>
                    <span class="summary-val" style="color:<?= $shipping == 0 ? '#5bc87c' : 'inherit' ?>">
                        <?= $shipping == 0 ? '<i class="fas fa-gift"></i> Free' : formatPrice($shipping) ?>
                    </span>
                </div>
                <?php if ($shipping > 0): ?>
                <p style="font-size:0.8rem;color:var(--text-muted);margin-bottom:0.5rem">
                    Add <?= formatPrice(500 - $subtotal) ?> more for free shipping
                </p>
                <?php endif; ?>
                <div class="summary-row total">
                    <span class="summary-label" style="font-weight:600;color:var(--cream)">Total</span>
                    <span class="summary-val" id="cart-total"><?= formatPrice($total) ?></span>
                </div>

                <form class="promo-form" id="promoForm" style="margin-top:1.5rem">
                    <input type="text" id="promoInput" class="promo-input" placeholder="Promo code">
                    <button type="submit" class="promo-btn">Apply</button>
                </form>
                <p id="promoMsg" style="font-size:0.8rem;margin-top:0.3rem"></p>

                <a href="checkout.php" class="btn btn-primary btn-lg checkout-btn">
                    <i class="fas fa-lock"></i> Proceed to Checkout
                </a>

                <div style="display:flex;justify-content:center;gap:1.5rem;margin-top:1.5rem">
                    <i class="fas fa-shield-alt" style="color:var(--gold);font-size:1.2rem"></i>
                    <i class="fas fa-lock" style="color:var(--gold);font-size:1.2rem"></i>
                    <i class="fas fa-truck" style="color:var(--gold);font-size:1.2rem"></i>
                </div>
                <p style="text-align:center;font-size:0.78rem;color:var(--text-muted);margin-top:0.5rem">Secure checkout · Free returns</p>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<script>
function changeQty(pid, change) {
    const input = document.getElementById('qty-' + pid);
    let v = parseInt(input.value) || 1;
    v = Math.max(1, Math.min(99, v + change));
    input.value = v;
    updateItemTotal(pid);
}
function updateQtyDisplay(pid) { updateItemTotal(pid); }
function updateItemTotal(pid) {
    // Visual update only — actual update on form submit
}
</script>

<?php require_once 'includes/footer.php'; $db->close(); ?>