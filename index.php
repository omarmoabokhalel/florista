<?php
$pageTitle = 'Home';
require_once 'includes/header.php';
$db = getDB();

// Fetch featured products
$featured = $db->query("SELECT p.*, c.name as cat_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.featured = 1 LIMIT 8");

// Fetch categories with product counts
$cats = $db->query("SELECT c.*, COUNT(p.id) as product_count FROM categories c LEFT JOIN products p ON c.id = p.category_id GROUP BY c.id");

// Handle add to cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $pid = intval($_POST['product_id']);
    $qty = max(1, intval($_POST['quantity'] ?? 1));
    $stmt = $db->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->bind_param("i", $pid);
    $stmt->execute();
    $product = $stmt->get_result()->fetch_assoc();
    if ($product) {
        if (!isset($_SESSION['cart'][$pid])) {
            $_SESSION['cart'][$pid] = [
                'id' => $pid, 'name' => $product['name'],
                'price' => $product['sale_price'] ?? $product['price'],
                'image' => $product['image'], 'quantity' => $qty
            ];
        } else {
            $_SESSION['cart'][$pid]['quantity'] += $qty;
        }
        $_SESSION['success'] = '"' . $product['name'] . '" added to cart!';
    }
    header('Location: index.php'); exit();
}
?>

<!-- HERO -->
<section class="hero">
    <div class="hero-bg"></div>
    <div class="hero-noise"></div>
    <div class="hero-orb orb-1"></div>
    <div class="hero-orb orb-2"></div>
    <div class="hero-orb orb-3"></div>

    <div class="hero-content">
        <div class="hero-text">
            <div class="hero-eyebrow">Luxury Floral Boutique — Cairo, Egypt</div>
            <h1 class="hero-title">
                Where Every<br>
                Bloom Tells<br>
                <em>Your Story</em>
            </h1>
            <p class="hero-desc">
                Handcrafted floral arrangements of extraordinary beauty,
                delivered to your door with the elegance they deserve.
            </p>
            <div class="hero-actions">
                <a href="products.php" class="btn btn-primary btn-lg">
                    <i class="fas fa-leaf"></i> Explore Our Garden
                </a>
                <a href="about.php" class="btn btn-outline btn-lg">Our Story</a>
            </div>
            <div class="hero-stats">
                <div class="stat-item">
                    <span class="stat-num" data-count="500" data-suffix="+">0+</span>
                    <span class="stat-label">Arrangements</span>
                </div>
                <div class="stat-item">
                    <span class="stat-num" data-count="2400" data-suffix="+">0+</span>
                    <span class="stat-label">Happy Clients</span>
                </div>
                <div class="stat-item">
                    <span class="stat-num" data-count="8" data-suffix="yr">0yr</span>
                    <span class="stat-label">Experience</span>
                </div>
            </div>
        </div>

        <div class="hero-visual">
            <div class="hero-flower-card">
                <div class="img-placeholder" style="min-height:380px;font-size:5rem;background:linear-gradient(135deg,#1a1015,#2d1b20)"><img width="100" height="100" src="flower.png" alt=""></div>
                <div class="hero-card-badge">✿ New Collection</div>
                <div class="hero-card-info">
                    <h3>Crimson Velvet Roses</h3>
                    <p>From 299 EGP</p>
                </div>
            </div>
            <div class="hero-float hf-1">
                <div class="hf-icon">🚚</div>
                <div class="hf-text"><strong>Free Delivery</strong>Orders over 500 EGP</div>
            </div>
            <div class="hero-float hf-2">
                <div class="hf-icon">⭐</div>
                <div class="hf-text"><strong>4.9 / 5 Stars</strong>2,400+ Reviews</div>
            </div>
        </div>
    </div>

    <div class="hero-scroll">
        <div class="scroll-line"></div>
        <span>Scroll</span>
    </div>
</section>

<!-- MARQUEE -->
<div class="marquee-strip">
    <div class="marquee-track">
        <?php for ($i = 0; $i < 2; $i++): ?>
        <span class="marquee-item">Roses <span>✿</span></span>
        <span class="marquee-item">Bouquets <span>✿</span></span>
        <span class="marquee-item">Orchids <span>✿</span></span>
        <span class="marquee-item">Wedding Flowers <span>✿</span></span>
        <span class="marquee-item">Same Day Delivery <span>✿</span></span>
        <span class="marquee-item">Gift Sets <span>✿</span></span>
        <span class="marquee-item">Sunflowers <span>✿</span></span>
        <span class="marquee-item">Luxury Arrangements <span>✿</span></span>
        <?php endfor; ?>
    </div>
</div>

<!-- FEATURED PRODUCTS -->
<section class="products-section">
    <div class="container">
        <div class="section-header center">
            <span class="section-label">Handpicked for You</span>
            <h2 class="section-title">Featured Collection</h2>
            <div class="divider-gold"></div>
            <p class="section-subtitle">Each arrangement is crafted with love and delivered with care.</p>
        </div>
        <div class="products-grid">
            <?php while ($p = $featured->fetch_assoc()):
                $price = $p['sale_price'] ?? $p['price'];
                $badgeClass = match(strtolower($p['badge'] ?? '')) {
                    'sale' => 'sale', 'new' => 'new', 'premium','exclusive','gift' => 'premium', default => ''
                };
            ?>
            <div class="product-card">
                <div class="product-img">
                    <div class="img-placeholder" style="height:220px;font-size:5rem">
                        <?= match(strtolower($p['cat_name'] ?? '')) {
                            'roses' => '🌹', 'orchids' => '🌸', 'sunflowers' => '🌻',
                            'wedding' => '💐', 'gift sets' => '🎁', default => '💐'
                        } ?>
                    </div>
                    <?php if ($p['badge']): ?>
                    <span class="product-badge <?= $badgeClass ?>"><?= $p['badge'] ?></span>
                    <?php endif; ?>
                    <button class="product-wishlist" aria-label="Wishlist"><i class="far fa-heart"></i></button>
                    <div class="product-img-overlay">
                        <a href="product.php?slug=<?= $p['slug'] ?>" class="product-quick-view">
                            <i class="fas fa-eye"></i> Quick View
                        </a>
                    </div>
                </div>
                <div class="product-info">
                    <span class="product-category"><?= htmlspecialchars($p['cat_name'] ?? '') ?></span>
                    <h3 class="product-name"><?= htmlspecialchars($p['name']) ?></h3>
                    <div class="product-price-row">
                        <span class="product-price"><?= formatPrice($price) ?></span>
                        <?php if ($p['sale_price']): ?>
                        <span class="product-price-old"><?= formatPrice($p['price']) ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="product-stars">
                        <?php for ($i=0;$i<5;$i++) echo '<i class="fas fa-star"></i>'; ?>
                    </div>
                    <form method="POST" style="margin-top:0.8rem">
                        <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                        <input type="hidden" name="quantity" value="1">
                        <button type="submit" name="add_to_cart" class="add-to-cart-btn">
                            <i class="fas fa-shopping-bag"></i> Add to Cart
                        </button>
                    </form>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
        <div style="text-align:center;margin-top:3rem">
            <a href="products.php" class="btn btn-outline btn-lg">
                <i class="fas fa-th-large"></i> View All Products
            </a>
        </div>
    </div>
</section>

<!-- CATEGORIES --> 
<section class="categories-section">
    <div class="container">
        <div class="section-header center">
            <span class="section-label">Browse by Type</span>
            <h2 class="section-title">Our Collections</h2>
            <div class="divider-gold"></div>
        </div>
        <div class="categories-grid">
            <?php
            $cats->data_seek(0);
            $catEmojis = ['🌹','💐','🌸','🌻','💒','🎁'];
            $i = 0;
            while ($cat = $cats->fetch_assoc()):
                $isFirst = ($i === 0);
            ?>
            <a href="products.php?category=<?= $cat['slug'] ?>" class="cat-card <?= $isFirst ? 'featured' : '' ?>">
                <div class="img-placeholder cat-img" style="aspect-ratio:<?= $isFirst ? '3/4' : '4/3' ?>;font-size:<?= $isFirst ? '8' : '5' ?>rem;min-height:<?= $isFirst ? '420px' : '200px' ?>;background:linear-gradient(135deg,<?= ['#1a1015,#2d1b20','#0d1a1a,#122020','#1a0d1a,#2a1528','#1a1a0d,#2a2510','#0d0d1a,#151528','#1a150d,#2d2015'][$i % 6] ?>)">
                    <?= $catEmojis[$i % count($catEmojis)] ?>
                </div>
                <div class="cat-overlay">
                    <h3 class="cat-name"><?= htmlspecialchars($cat['name']) ?></h3>
                    <span class="cat-count"><?= $cat['product_count'] ?> arrangements</span>
                </div>
            </a>
            <?php $i++; endwhile; ?>
        </div>
    </div>
</section>

<!-- FEATURES -->
<section class="features-section">
    <div class="container">
        <div class="section-header center">
            <span class="section-label">Why Florista</span>
            <h2 class="section-title">The Florista Promise</h2>
            <div class="divider-gold"></div>
        </div>
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-leaf"></i></div>
                <h4 class="feature-title">Farm-Fresh Quality</h4>
                <p class="feature-desc">Sourced directly from premium farms, every bloom is selected at peak freshness for maximum longevity.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-truck"></i></div>
                <h4 class="feature-title">Same-Day Delivery</h4>
                <p class="feature-desc">Order before 3PM for same-day delivery across Cairo and Giza. Free shipping on orders over 500 EGP.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-hand-holding-heart"></i></div>
                <h4 class="feature-title">Expert Craftsmanship</h4>
                <p class="feature-desc">Each arrangement is handcrafted by certified florists with over 8 years of artistic experience.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-shield-alt"></i></div>
                <h4 class="feature-title">Freshness Guarantee</h4>
                <p class="feature-desc">We guarantee the freshness of your flowers for 7 days or we'll replace them at no extra cost.</p>
            </div>
        </div>
    </div>
</section>

<!-- TESTIMONIALS -->
<section class="testimonials-section">
    <div class="container">
        <div class="section-header center">
            <span class="section-label">Happy Clients</span>
            <h2 class="section-title">Words from Our Garden</h2>
            <div class="divider-gold"></div>
        </div>
        <div class="testimonials-grid">
            <div class="testimonial-card">
                <div class="testimonial-stars"><?php for($i=0;$i<5;$i++) echo '<i class="fas fa-star"></i>'; ?></div>
                <p class="testimonial-text">"The bridal bouquet was beyond my imagination. Every rose was perfect, and the arrangement looked like it came out of a fairytale. Florista made my wedding day truly magical."</p>
                <div class="testimonial-author">
                    <div class="testimonial-avatar">N</div>
                    <div>
                        <div class="author-name">Nadia Hassan</div>
                        <div class="author-role">Bride — September 2025</div>
                    </div>
                </div>
            </div>
            <div class="testimonial-card">
                <div class="testimonial-stars"><?php for($i=0;$i<5;$i++) echo '<i class="fas fa-star"></i>'; ?></div>
                <p class="testimonial-text">"I order from Florista every month for our office. The consistency of quality and the beauty of each arrangement never fails to impress our clients and team."</p>
                <div class="testimonial-author">
                    <div class="testimonial-avatar">K</div>
                    <div>
                        <div class="author-name">Karim Mostafa</div>
                        <div class="author-role">Corporate Client</div>
                    </div>
                </div>
            </div>
            <div class="testimonial-card">
                <div class="testimonial-stars"><?php for($i=0;$i<5;$i++) echo '<i class="fas fa-star"></i>'; ?></div>
                <p class="testimonial-text">"Sent the crimson roses to my mother for her birthday — she cried happy tears! The packaging was luxurious, and the flowers were absolutely stunning. Will order again!"</p>
                <div class="testimonial-author">
                    <div class="testimonial-avatar">L</div>
                    <div>
                        <div class="author-name">Layla Saleh</div>
                        <div class="author-role">Regular Customer</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- NEWSLETTER -->
<section class="newsletter-section">
    <div class="container">
        <span class="section-label">Stay in Bloom</span>
        <h2 class="section-title">Subscribe & Save 10%</h2>
        <p class="section-subtitle" style="margin:0 auto">Join our garden community. Get seasonal collections, exclusive offers, and floral inspiration delivered to your inbox.</p>
        <form class="newsletter-form" id="newsletterForm">
            <input type="email" placeholder="Your email address" required>
            <button type="submit">Subscribe</button>
        </form>
    </div>
</section>

<?php require_once 'includes/footer.php'; $db->close(); ?>