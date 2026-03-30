<?php
require_once 'includes/config.php';
$db = getDB();

$slug = sanitize($_GET['slug'] ?? '');
if (!$slug) { header('Location: products.php'); exit(); }

$stmt = $db->prepare("SELECT p.*, c.name as cat_name, c.slug as cat_slug FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.slug = ?");
$stmt->bind_param("s", $slug);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();
if (!$product) { header('Location: products.php'); exit(); }

// Add to cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $qty = max(1, intval($_POST['quantity'] ?? 1));
    $pid = $product['id'];
    $price = $product['sale_price'] ?? $product['price'];
    if (!isset($_SESSION['cart'][$pid])) {
        $_SESSION['cart'][$pid] = ['id'=>$pid,'name'=>$product['name'],'price'=>$price,'image'=>$product['image'],'quantity'=>$qty];
    } else { $_SESSION['cart'][$pid]['quantity'] += $qty; }
    $_SESSION['success'] = '"' . $product['name'] . '" added to cart!';
    header('Location: product.php?slug=' . $slug); exit();
}

// Related products
$related = $db->prepare("SELECT p.*, c.name as cat_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.category_id = ? AND p.id != ? LIMIT 4");
$related->bind_param("ii", $product['category_id'], $product['id']);
$related->execute();
$relatedProducts = $related->get_result();

$pageTitle = $product['name'];
$price = $product['sale_price'] ?? $product['price'];
$catEmojis = ['roses'=>'🌹','bouquets'=>'💐','orchids'=>'🌸','sunflowers'=>'🌻','wedding'=>'💒','gift-sets'=>'🎁'];
$emoji = $catEmojis[$product['cat_slug'] ?? ''] ?? '💐';
require_once 'includes/header.php';
?>

<div style="margin-top:80px"></div>

<div class="container">
    <div class="breadcrumb" style="padding:1.5rem 0">
        <a href="index.php">Home</a>
        <span class="breadcrumb-sep">›</span>
        <a href="products.php">Shop</a>
        <?php if ($product['cat_name']): ?>
        <span class="breadcrumb-sep">›</span>
        <a href="products.php?category=<?= $product['cat_slug'] ?>"><?= htmlspecialchars($product['cat_name']) ?></a>
        <?php endif; ?>
        <span class="breadcrumb-sep">›</span>
        <span><?= htmlspecialchars($product['name']) ?></span>
    </div>
</div>

<section class="product-detail-section">
    <div class="container">
        <div class="product-detail-grid">
            <!-- GALLERY -->
            <div class="product-gallery">
                <div class="main-img-wrap">
                    <div id="mainImgWrap" class="img-placeholder" style="width:100%;aspect-ratio:1;font-size:10rem;background:linear-gradient(135deg,#1a1015,#2d1b20)"><?= $emoji ?></div>
                </div>
                <div class="thumb-grid">
                    <?php for ($i = 0; $i < 4; $i++): ?>
                    <div class="thumb <?= $i === 0 ? 'active' : '' ?>" style="cursor:pointer">
                        <div class="img-placeholder" style="aspect-ratio:1;font-size:2.5rem;background:linear-gradient(135deg,#1a1015,#2d1b20)"><?= $emoji ?></div>
                    </div>
                    <?php endfor; ?>
                </div>
            </div>

            <!-- INFO -->
            <div class="product-detail-info">
                <?php if ($product['badge']): ?>
                <span class="detail-badge"><?= $product['badge'] ?></span>
                <?php endif; ?>
                <h1 class="detail-title"><?= htmlspecialchars($product['name']) ?></h1>

                <div class="product-stars" style="margin:0.5rem 0">
                    <?php for ($i=0;$i<5;$i++) echo '<i class="fas fa-star"></i>'; ?>
                    <span style="font-size:0.82rem;color:var(--text-muted);margin-left:0.5rem">(48 reviews)</span>
                </div>

                <div class="detail-price-row">
                    <span class="detail-price"><?= formatPrice($price) ?></span>
                    <?php if ($product['sale_price']): ?>
                    <span class="detail-price-old"><?= formatPrice($product['price']) ?></span>
                    <span style="background:var(--crimson);color:#fff;padding:0.2rem 0.6rem;border-radius:50px;font-size:0.78rem">
                        -<?= round((1 - $product['sale_price']/$product['price']) * 100) ?>%
                    </span>
                    <?php endif; ?>
                </div>

                <p class="detail-desc"><?= htmlspecialchars($product['description']) ?></p>

                <ul class="detail-meta">
                    <li><strong>Category</strong><span><?= htmlspecialchars($product['cat_name'] ?? 'N/A') ?></span></li>
                    <li><strong>Stock</strong><span><?= $product['stock'] > 0 ? '✓ In Stock (' . $product['stock'] . ' available)' : '✗ Out of Stock' ?></span></li>
                    <li><strong>Delivery</strong><span>Same-day if ordered before 3PM</span></li>
                    <li><strong>Freshness</strong><span>7-day freshness guarantee</span></li>
                </ul>

                <form method="POST">
                    <div class="qty-control">
                        <span class="qty-label">Quantity</span>
                        <button type="button" class="qty-btn" id="qtyMinus">−</button>
                        <input type="number" name="quantity" id="qtyInput" class="qty-input" value="1" min="1" max="<?= $product['stock'] ?>">
                        <button type="button" class="qty-btn" id="qtyPlus">+</button>
                    </div>
                    <div class="detail-actions">
                        <?php if ($product['stock'] > 0): ?>
                        <button type="submit" name="add_to_cart" class="btn btn-primary btn-lg">
                            <i class="fas fa-shopping-bag"></i> Add to Cart
                        </button>
                        <a href="cart.php" class="btn btn-outline btn-lg">
                            <i class="fas fa-heart"></i> View Cart
                        </a>
                        <?php else: ?>
                        <button class="btn btn-outline btn-lg" disabled>Out of Stock</button>
                        <?php endif; ?>
                    </div>
                </form>

                <div style="display:flex;gap:2rem;margin-top:2rem;padding-top:1.5rem;border-top:1px solid var(--border)">
                    <span style="font-size:0.85rem;color:var(--text-muted)"><i class="fas fa-truck" style="color:var(--gold);margin-right:0.4rem"></i> Free delivery over 500 EGP</span>
                    <span style="font-size:0.85rem;color:var(--text-muted)"><i class="fas fa-shield-alt" style="color:var(--gold);margin-right:0.4rem"></i> 7-day guarantee</span>
                </div>
            </div>
        </div>

        <!-- RELATED -->
        <?php if ($relatedProducts->num_rows > 0): ?>
        <div style="margin-top:5rem">
            <div class="section-header">
                <span class="section-label">You Might Also Love</span>
                <h2 class="section-title">Related Arrangements</h2>
                <div class="divider-gold"></div>
            </div>
            <div class="products-grid">
                <?php while ($rp = $relatedProducts->fetch_assoc()):
                    $rpPrice = $rp['sale_price'] ?? $rp['price'];
                    $rpEmoji = $catEmojis[$product['cat_slug'] ?? ''] ?? '💐';
                ?>
                <div class="product-card">
                    <div class="product-img">
                        <div class="img-placeholder" style="height:200px;font-size:4rem;background:linear-gradient(135deg,#1a1015,#2d1b20)"><?= $rpEmoji ?></div>
                        <?php if ($rp['badge']): ?><span class="product-badge"><?= $rp['badge'] ?></span><?php endif; ?>
                        <button class="product-wishlist"><i class="far fa-heart"></i></button>
                    </div>
                    <div class="product-info">
                        <span class="product-category"><?= htmlspecialchars($rp['cat_name'] ?? '') ?></span>
                        <h3 class="product-name"><?= htmlspecialchars($rp['name']) ?></h3>
                        <div class="product-price-row">
                            <span class="product-price"><?= formatPrice($rpPrice) ?></span>
                        </div>
                        <a href="product.php?slug=<?= $rp['slug'] ?>" class="add-to-cart-btn" style="display:flex;align-items:center;justify-content:center;gap:0.5rem;margin-top:0.8rem;padding:0.7rem;border-radius:50px;border:1.5px solid var(--border);text-decoration:none;font-size:0.85rem;color:var(--text);transition:all 0.4s">
                            <i class="fas fa-eye"></i> View Details
                        </a>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once 'includes/footer.php'; $db->close(); ?>