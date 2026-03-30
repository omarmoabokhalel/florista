<?php
$pageTitle = 'Checkout';
require_once 'includes/header.php';
$db = getDB();

$cart = getCart();
if (empty($cart)) { header('Location: cart.php'); exit(); }

$subtotal = getCartTotal();
$shipping = $subtotal > 500 ? 0 : 50;
$total = $subtotal + $shipping;

// Process order
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place_order'])) {
    $name = sanitize($_POST['name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $address = sanitize($_POST['address'] ?? '');
    $city = sanitize($_POST['city'] ?? '');
    $notes = sanitize($_POST['notes'] ?? '');
    $payment = sanitize($_POST['payment'] ?? 'cash');

    $errors = [];
    if (!$name) $errors[] = 'Name is required';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required';
    if (!$phone) $errors[] = 'Phone is required';
    if (!$address) $errors[] = 'Address is required';
    if (!$city) $errors[] = 'City is required';

    if (empty($errors)) {
        $stmt = $db->prepare("INSERT INTO orders (customer_name, customer_email, customer_phone, shipping_address, city, notes, subtotal, shipping, total, payment_method) VALUES (?,?,?,?,?,?,?,?,?,?)");
        $stmt->bind_param("ssssssddds", $name, $email, $phone, $address, $city, $notes, $subtotal, $shipping, $total, $payment);
        $stmt->execute();
        $orderId = $db->insert_id;

        foreach ($cart as $pid => $item) {
            $itemTotal = $item['price'] * $item['quantity'];
            $istmt = $db->prepare("INSERT INTO order_items (order_id, product_id, product_name, product_price, quantity, subtotal) VALUES (?,?,?,?,?,?)");
            $istmt->bind_param("iisdid", $orderId, $pid, $item['name'], $item['price'], $item['quantity'], $itemTotal);
            $istmt->execute();
        }

        $_SESSION['cart'] = [];
        $_SESSION['last_order_id'] = $orderId;
        header('Location: order_success.php'); exit();
    }
}

$catEmojis = ['🌹','💐','🌸','🌻','💒','🎁'];
?>

<div class="page-hero">
    <div class="container page-hero-content">
        <div class="breadcrumb">
            <a href="index.php">Home</a>
            <span class="breadcrumb-sep">›</span>
            <a href="cart.php">Cart</a>
            <span class="breadcrumb-sep">›</span>
            <span>Checkout</span>
        </div>
        <span class="section-label">Final Step</span>
        <h1 class="section-title">Checkout</h1>
    </div>
</div>

<section class="checkout-section">
    <div class="container">
        <?php if (!empty($errors)): ?>
        <div class="flash-msg flash-error" style="position:static;margin-bottom:1.5rem">
            <i class="fas fa-exclamation-circle"></i>
            <ul style="margin:0;padding-left:1rem"><?php foreach ($errors as $e) echo "<li>$e</li>"; ?></ul>
        </div>
        <?php endif; ?>

        <form method="POST">
            <div class="checkout-layout">
                <!-- LEFT: FORM -->
                <div>
                    <div class="checkout-card">
                        <h3><i class="fas fa-user" style="color:var(--gold);margin-right:0.6rem"></i> Contact Information</h3>
                        <div class="form-grid">
                            <div class="form-group">
                                <label class="form-label">Full Name *</label>
                                <input type="text" name="name" class="form-input" placeholder="Ahmed Mohamed" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Phone Number *</label>
                                <input type="tel" name="phone" class="form-input" placeholder="+20 100 000 0000" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>" required>
                            </div>
                            <div class="form-group full">
                                <label class="form-label">Email Address *</label>
                                <input type="email" name="email" class="form-input" placeholder="your@email.com" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                            </div>
                        </div>
                    </div>

                    <div class="checkout-card">
                        <h3><i class="fas fa-map-marker-alt" style="color:var(--gold);margin-right:0.6rem"></i> Delivery Address</h3>
                        <div class="form-grid">
                            <div class="form-group full">
                                <label class="form-label">Street Address *</label>
                                <input type="text" name="address" class="form-input" placeholder="123 Nile Street, Apartment 5" value="<?= htmlspecialchars($_POST['address'] ?? '') ?>" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">City *</label>
                                <select name="city" class="form-select" required>
                                    <option value="">Select City</option>
                                    <?php foreach (['Cairo','Giza','Alexandria','Luxor','Aswan','Hurghada','Sharm El Sheikh','Port Said','Suez','Tanta','Mansoura','Zagazig'] as $city): ?>
                                    <option value="<?= $city ?>" <?= ($_POST['city'] ?? '') === $city ? 'selected' : '' ?>><?= $city ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Delivery Date (Optional)</label>
                                <input type="date" name="delivery_date" class="form-input" min="<?= date('Y-m-d') ?>">
                            </div>
                            <div class="form-group full">
                                <label class="form-label">Special Instructions</label>
                                <textarea name="notes" class="form-textarea" placeholder="Gift message, special delivery instructions, etc."><?= htmlspecialchars($_POST['notes'] ?? '') ?></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="checkout-card">
                        <h3><i class="fas fa-credit-card" style="color:var(--gold);margin-right:0.6rem"></i> Payment Method</h3>
                        <div class="payment-options">
                            <label class="payment-option selected">
                                <input type="radio" name="payment" value="cash" checked>
                                <span class="payment-icon">💵</span>
                                <div class="payment-info">
                                    <strong>Cash on Delivery</strong>
                                    <span>Pay when your flowers arrive</span>
                                </div>
                            </label>
                            <label class="payment-option">
                                <input type="radio" name="payment" value="vodafone_cash">
                                <span class="payment-icon">📱</span>
                                <div class="payment-info">
                                    <strong>Vodafone Cash</strong>
                                    <span>Transfer to 01xxxxxxxxx</span>
                                </div>
                            </label>
                            <label class="payment-option">
                                <input type="radio" name="payment" value="instapay">
                                <span class="payment-icon">⚡</span>
                                <div class="payment-info">
                                    <strong>InstaPay</strong>
                                    <span>Instant bank transfer</span>
                                </div>
                            </label>
                        </div>
                    </div>

                    <button type="submit" name="place_order" class="btn btn-primary btn-lg" style="width:100%;justify-content:center;padding:1.2rem">
                        <i class="fas fa-check"></i> Place Order — <?= formatPrice($total) ?>
                    </button>
                    <p style="text-align:center;font-size:0.8rem;color:var(--text-muted);margin-top:0.8rem">
                        <i class="fas fa-shield-alt" style="color:var(--gold)"></i> Your order is protected by our freshness guarantee
                    </p>
                </div>

                <!-- RIGHT: ORDER SUMMARY -->
                <div class="order-summary-card">
                    <h3 class="summary-title">Your Order</h3>
                    <?php foreach ($cart as $pid => $item): ?>
                    <div class="order-item">
                        <div class="img-placeholder order-item-img" style="background:linear-gradient(135deg,#1a1015,#2d1b20);font-size:1.5rem;display:flex;align-items:center;justify-content:center">
                            <?= $catEmojis[array_rand($catEmojis)] ?>
                        </div>
                        <div>
                            <div class="order-item-name"><?= htmlspecialchars($item['name']) ?></div>
                            <div class="order-item-qty">× <?= $item['quantity'] ?></div>
                        </div>
                        <div class="order-item-price"><?= formatPrice($item['price'] * $item['quantity']) ?></div>
                    </div>
                    <?php endforeach; ?>

                    <div style="margin-top:1rem">
                        <div class="summary-row"><span class="summary-label">Subtotal</span><span class="summary-val"><?= formatPrice($subtotal) ?></span></div>
                        <div class="summary-row">
                            <span class="summary-label">Shipping</span>
                            <span style="color:<?= $shipping == 0 ? '#5bc87c' : 'var(--cream)' ?>"><?= $shipping == 0 ? '🎁 Free' : formatPrice($shipping) ?></span>
                        </div>
                        <div class="summary-row total">
                            <span class="summary-label" style="font-weight:600;color:var(--cream)">Total</span>
                            <span class="summary-val"><?= formatPrice($total) ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>

<script>
document.querySelectorAll('.payment-option').forEach(opt => {
    opt.addEventListener('click', function() {
        document.querySelectorAll('.payment-option').forEach(o => o.classList.remove('selected'));
        this.classList.add('selected');
    });
});
</script>

<?php require_once 'includes/footer.php'; $db->close(); ?>