<?php
$pageTitle = 'Shop';
require_once 'includes/header.php';
$db = getDB();

// Filters
$search = sanitize($_GET['search'] ?? '');
$categorySlug = sanitize($_GET['category'] ?? '');
$sort = sanitize($_GET['sort'] ?? 'featured');
$priceMax = isset($_GET['price_max']) ? intval($_GET['price_max']) : 2000;
$page = max(1, intval($_GET['page'] ?? 1));
$perPage = 9;
$offset = ($page - 1) * $perPage;

// Build query
$where = ['1=1'];
$params = [];
$types = '';

if ($search) { $where[] = "(p.name LIKE ? OR p.description LIKE ?)"; $s = "%$search%"; $params[] = $s; $params[] = $s; $types .= 'ss'; }
if ($categorySlug) { $where[] = "c.slug = ?"; $params[] = $categorySlug; $types .= 's'; }
$where[] = "p.price <= ?"; $params[] = $priceMax; $types .= 'i';

$orderBy = match($sort) {
    'price_asc' => 'COALESCE(p.sale_price, p.price) ASC',
    'price_desc' => 'COALESCE(p.sale_price, p.price) DESC',
    'newest' => 'p.created_at DESC',
    default => 'p.featured DESC, p.id ASC'
};

$whereStr = implode(' AND ', $where);

// Count
$countStmt = $db->prepare("SELECT COUNT(*) FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE $whereStr");
if ($types) $countStmt->bind_param($types, ...$params);
$countStmt->execute();
$totalProducts = $countStmt->get_result()->fetch_row()[0];
$totalPages = ceil($totalProducts / $perPage);

// Products
$allParams = array_merge($params, [$perPage, $offset]);
$allTypes = $types . 'ii';
$stmt = $db->prepare("SELECT p.*, c.name as cat_name, c.slug as cat_slug FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE $whereStr ORDER BY $orderBy LIMIT ? OFFSET ?");
$stmt->bind_param($allTypes, ...$allParams);
$stmt->execute();
$products = $stmt->get_result();

// Categories sidebar
$categories = $db->query("SELECT c.*, COUNT(p.id) as cnt FROM categories c LEFT JOIN products p ON c.id = p.category_id GROUP BY c.id ORDER BY c.name");

// Add to cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $pid = intval($_POST['product_id']);
    $qty = max(1, intval($_POST['quantity'] ?? 1));
    $pStmt = $db->prepare("SELECT * FROM products WHERE id = ?");
    $pStmt->bind_param("i", $pid);
    $pStmt->execute();
    $product = $pStmt->get_result()->fetch_assoc();
    if ($product) {
        if (!isset($_SESSION['cart'][$pid])) {
            $_SESSION['cart'][$pid] = ['id' => $pid, 'name' => $product['name'], 'price' => $product['sale_price'] ?? $product['price'], 'image' => $product['image'], 'quantity' => $qty];
        } else { $_SESSION['cart'][$pid]['quantity'] += $qty; }
        $_SESSION['success'] = '"' . $product['name'] . '" added to cart!';
    }
    $redir = 'products.php?' . http_build_query(array_filter(['search'=>$search,'category'=>$categorySlug,'sort'=>$sort,'price_max'=>$priceMax,'page'=>$page]));
    header("Location: $redir"); exit();
}

$catEmojis = ['roses'=>'🌹','bouquets'=>'💐','orchids'=>'🌸','sunflowers'=>'🌻','wedding'=>'💒','gift-sets'=>'🎁'];
?>

<div class="page-hero">
    <div class="container page-hero-content">
        <div class="breadcrumb">
            <a href="index.php">Home</a>
            <span class="breadcrumb-sep">›</span>
            <span>Shop</span>
            <?php if ($categorySlug): ?><span class="breadcrumb-sep">›</span><span><?= ucfirst($categorySlug) ?></span><?php endif; ?>
        </div>
        <span class="section-label">Our Garden</span>
        <h1 class="section-title"><?= $search ? 'Search: "' . $search . '"' : ($categorySlug ? ucfirst(str_replace('-',' ',$categorySlug)) : 'All Arrangements') ?></h1>
    </div>
</div>

<div class="container">
    <div class="shop-layout">
        <!-- SIDEBAR -->
        <aside class="shop-sidebar">
            <div class="sidebar-card">
                <h4 class="sidebar-title">Categories</h4>
                <ul class="filter-list">
                    <li>
                        <a href="products.php" class="<?= !$categorySlug ? 'active' : '' ?>">
                            All Flowers
                        </a>
                        <span class="filter-count"><?= $db->query("SELECT COUNT(*) FROM products")->fetch_row()[0] ?></span>
                    </li>
                    <?php while ($cat = $categories->fetch_assoc()): ?>
                    <li>
                        <a href="products.php?category=<?= $cat['slug'] ?>" class="<?= $categorySlug === $cat['slug'] ? 'active' : '' ?>">
                            <?= htmlspecialchars($cat['name']) ?>
                        </a>
                        <span class="filter-count"><?= $cat['cnt'] ?></span>
                    </li>
                    <?php endwhile; ?>
                </ul>
            </div>

            <div class="sidebar-card">
                <h4 class="sidebar-title">Price Range</h4>
                <div class="price-range-display">
                    <span>0 EGP</span>
                    <span id="priceMax"><?= $priceMax ?> EGP</span>
                </div>
                <form method="GET" id="priceForm">
                    <?php foreach (['search','category','sort'] as $k) if (isset($_GET[$k])) echo "<input type='hidden' name='$k' value='" . htmlspecialchars($_GET[$k]) . "'>"; ?>
                    <input type="range" id="priceRange" name="price_max" min="50" max="2000" step="50" value="<?= $priceMax ?>" oninput="document.getElementById('priceMax').textContent=this.value+' EGP'">
                    <button type="submit" class="btn btn-outline btn-sm" style="margin-top:1rem;width:100%">Apply Filter</button>
                </form>
            </div>

            <?php if ($search || $categorySlug || $priceMax < 2000): ?>
            <a href="products.php" class="btn btn-outline btn-sm" style="width:100%;justify-content:center">
                <i class="fas fa-times"></i> Clear Filters
            </a>
            <?php endif; ?>
        </aside>

        <!-- MAIN -->
        <div class="shop-main">
            <div class="shop-main-header">
                <span class="results-count">
                    Showing <strong><?= min($offset + $perPage, $totalProducts) ?></strong> of <strong><?= $totalProducts ?></strong> arrangements
                </span>
                <form method="GET">
                    <?php foreach (['search','category','price_max'] as $k) if (isset($_GET[$k])) echo "<input type='hidden' name='$k' value='" . htmlspecialchars($_GET[$k]) . "'>"; ?>
                    <select name="sort" class="sort-select" onchange="this.form.submit()">
                        <option value="featured" <?= $sort==='featured'?'selected':'' ?>>Featured</option>
                        <option value="newest" <?= $sort==='newest'?'selected':'' ?>>Newest</option>
                        <option value="price_asc" <?= $sort==='price_asc'?'selected':'' ?>>Price: Low to High</option>
                        <option value="price_desc" <?= $sort==='price_desc'?'selected':'' ?>>Price: High to Low</option>
                    </select>
                </form>
            </div>

            <?php if ($products->num_rows === 0): ?>
            <div class="cart-empty">
                <i class="fas fa-search"></i>
                <h3>No flowers found</h3>
                <p>Try a different search or browse all categories</p>
                <a href="products.php" class="btn btn-primary" style="margin-top:1rem">Browse All</a>
            </div>
            <?php else: ?>
            <div class="products-grid">
                <?php while ($p = $products->fetch_assoc()):
                    $price = $p['sale_price'] ?? $p['price'];
                    $emoji = $catEmojis[$p['cat_slug'] ?? ''] ?? '💐';
                ?>
                <div class="product-card">
                    <div class="product-img">
                        <div class="img-placeholder" style="height:220px;font-size:5rem;background:linear-gradient(135deg,#1a1015,#2d1b20)"><?= $emoji ?></div>
                        <?php if ($p['badge']): ?>
                        <span class="product-badge"><?= $p['badge'] ?></span>
                        <?php endif; ?>
                        <button class="product-wishlist"><i class="far fa-heart"></i></button>
                        <div class="product-img-overlay">
                            <a href="product.php?slug=<?= $p['slug'] ?>" class="product-quick-view">
                                <i class="fas fa-eye"></i> View Details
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
                        <div class="product-stars"><?php for($i=0;$i<5;$i++) echo '<i class="fas fa-star"></i>'; ?></div>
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

            <!-- PAGINATION -->
            <?php if ($totalPages > 1): ?>
            <div class="pagination">
                <?php if ($page > 1): ?>
                <a href="?<?= http_build_query(array_merge($_GET, ['page' => $page-1])) ?>" class="page-btn"><i class="fas fa-chevron-left"></i></a>
                <?php endif; ?>
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <a href="?<?= http_build_query(array_merge($_GET, ['page' => $i])) ?>" class="page-btn <?= $i === $page ? 'active' : '' ?>"><?= $i ?></a>
                <?php endfor; ?>
                <?php if ($page < $totalPages): ?>
                <a href="?<?= http_build_query(array_merge($_GET, ['page' => $page+1])) ?>" class="page-btn"><i class="fas fa-chevron-right"></i></a>
                <?php endif; ?>
            </div>
            <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; $db->close(); ?>