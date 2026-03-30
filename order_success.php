<?php
$pageTitle = 'Order Confirmed';
require_once 'includes/header.php';

$orderId = $_SESSION['last_order_id'] ?? null;
if (!$orderId) { header('Location: index.php'); exit(); }
unset($_SESSION['last_order_id']);
?>

<div style="margin-top:80px"></div>

<section class="success-section">
    <div class="success-box">
        <div class="success-icon">🌸</div>
        <h2>Order Confirmed!</h2>
        <p>Thank you for choosing Florista. Your beautiful flowers are being prepared with love and care.</p>
        <p style="margin-top:0.5rem">A confirmation will be sent to your email shortly.</p>

        <div class="order-id-badge">Order #FL-<?= str_pad($orderId, 6, '0', STR_PAD_LEFT) ?></div>

        <div style="display:flex;flex-direction:column;gap:1rem;align-items:center;background:var(--dark3);border:1px solid var(--border);border-radius:var(--radius-lg);padding:2rem;margin:1.5rem 0">
            <div style="display:flex;align-items:center;gap:1rem;width:100%">
                <div style="width:36px;height:36px;border-radius:50%;background:var(--crimson);display:flex;align-items:center;justify-content:center;flex-shrink:0"><i class="fas fa-check" style="color:#fff;font-size:0.85rem"></i></div>
                <div style="flex:1">
                    <div style="font-size:0.9rem;color:var(--cream)">Order Received</div>
                    <div style="font-size:0.78rem;color:var(--text-muted)">We've received your order</div>
                </div>
            </div>
            <div style="width:1px;height:20px;background:var(--border)"></div>
            <div style="display:flex;align-items:center;gap:1rem;width:100%;opacity:0.5">
                <div style="width:36px;height:36px;border-radius:50%;background:var(--dark4);border:2px solid var(--border);display:flex;align-items:center;justify-content:center;flex-shrink:0"><i class="fas fa-leaf" style="color:var(--gold);font-size:0.85rem"></i></div>
                <div>
                    <div style="font-size:0.9rem;color:var(--cream)">Being Arranged</div>
                    <div style="font-size:0.78rem;color:var(--text-muted)">Our florists are crafting your order</div>
                </div>
            </div>
            <div style="width:1px;height:20px;background:var(--border)"></div>
            <div style="display:flex;align-items:center;gap:1rem;width:100%;opacity:0.5">
                <div style="width:36px;height:36px;border-radius:50%;background:var(--dark4);border:2px solid var(--border);display:flex;align-items:center;justify-content:center;flex-shrink:0"><i class="fas fa-truck" style="color:var(--gold);font-size:0.85rem"></i></div>
                <div>
                    <div style="font-size:0.9rem;color:var(--cream)">Out for Delivery</div>
                    <div style="font-size:0.78rem;color:var(--text-muted)">Your flowers are on their way</div>
                </div>
            </div>
        </div>

        <div style="display:flex;gap:1rem;justify-content:center;flex-wrap:wrap">
            <a href="index.php" class="btn btn-primary">
                <i class="fas fa-home"></i> Back to Home
            </a>
            <a href="products.php" class="btn btn-outline">
                <i class="fas fa-leaf"></i> Continue Shopping
            </a>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>