<?php
require_once __DIR__ . '/config.php';
$cartCount = getCartCount();
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? $pageTitle . ' — Florista' : 'Florista — Where Nature Meets Luxury' ?></title>
    <meta name="description" content="Florista - Premium luxury flower boutique. Discover handcrafted floral arrangements for every occasion.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400;1,600&family=Cormorant+Garamond:ital,wght@0,300;0,400;1,300;1,400&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="<?= SITE_URL ?>/css/style.css">
    <?= isset($extraCSS) ? $extraCSS : '' ?>
</head>
<body>

<!-- Preloader -->
<div class="preloader" id="preloader">
    <div class="preloader-inner">
        <div class="petal-spin">
            <svg viewBox="0 0 100 100" width="80" height="80">
                <g class="petals-group">
                    <ellipse cx="50" cy="25" rx="8" ry="20" fill="#c9a96e" opacity="0.9" transform="rotate(0 50 50)"/>
                    <ellipse cx="50" cy="25" rx="8" ry="20" fill="#d4b896" opacity="0.7" transform="rotate(45 50 50)"/>
                    <ellipse cx="50" cy="25" rx="8" ry="20" fill="#c9a96e" opacity="0.9" transform="rotate(90 50 50)"/>
                    <ellipse cx="50" cy="25" rx="8" ry="20" fill="#d4b896" opacity="0.7" transform="rotate(135 50 50)"/>
                    <ellipse cx="50" cy="25" rx="8" ry="20" fill="#c9a96e" opacity="0.9" transform="rotate(180 50 50)"/>
                    <ellipse cx="50" cy="25" rx="8" ry="20" fill="#d4b896" opacity="0.7" transform="rotate(225 50 50)"/>
                    <ellipse cx="50" cy="25" rx="8" ry="20" fill="#c9a96e" opacity="0.9" transform="rotate(270 50 50)"/>
                    <ellipse cx="50" cy="25" rx="8" ry="20" fill="#d4b896" opacity="0.7" transform="rotate(315 50 50)"/>
                    <circle cx="50" cy="50" r="8" fill="#8b1a2d"/>
                </g>
            </svg>
        </div>
        <p class="preloader-text">Florista</p>
    </div>
</div>

<!-- Navigation -->
<nav class="navbar" id="navbar">
    <div class="nav-container">
        <a href="<?= SITE_URL ?>/index.php" class="logo">
            <span class="logo-icon">✿</span>
            <span class="logo-text">Florista</span>
        </a>

        <ul class="nav-links" id="navLinks">
            <li><a href="<?= SITE_URL ?>/index.php" class="<?= $currentPage === 'index' ? 'active' : '' ?>">Home</a></li>
            <li><a href="<?= SITE_URL ?>/products.php" class="<?= $currentPage === 'products' ? 'active' : '' ?>">Shop</a></li>
            <li><a href="<?= SITE_URL ?>/about.php" class="<?= $currentPage === 'about' ? 'active' : '' ?>">Our Story</a></li>
            <li><a href="<?= SITE_URL ?>/contact.php" class="<?= $currentPage === 'contact' ? 'active' : '' ?>">Contact</a></li>
        </ul>

        <div class="nav-actions">
            <button class="nav-search-btn" id="searchToggle" aria-label="Search">
                <i class="fas fa-search"></i>
            </button>
            <a href="<?= SITE_URL ?>/cart.php" class="nav-cart" aria-label="Cart">
                <i class="fas fa-shopping-bag"></i>
                <?php if ($cartCount > 0): ?>
                <span class="cart-badge"><?= $cartCount ?></span>
                <?php endif; ?>
            </a>
            <button class="hamburger" id="hamburger" aria-label="Menu">
                <span></span><span></span><span></span>
            </button>
        </div>
    </div>

    <!-- Search Bar -->
    <div class="search-bar" id="searchBar">
        <form action="<?= SITE_URL ?>/products.php" method="GET" class="search-form">
            <input type="text" name="search" placeholder="Search for flowers, bouquets..." autocomplete="off">
            <button type="submit"><i class="fas fa-search"></i></button>
        </form>
    </div>
</nav>

<!-- Flash Messages -->
<?php if (isset($_SESSION['success'])): ?>
<div class="flash-msg flash-success" id="flashMsg">
    <i class="fas fa-check-circle"></i> <?= $_SESSION['success'] ?>
    <button onclick="this.parentElement.remove()"><i class="fas fa-times"></i></button>
</div>
<?php unset($_SESSION['success']); endif; ?>

<?php if (isset($_SESSION['error'])): ?>
<div class="flash-msg flash-error" id="flashMsg">
    <i class="fas fa-exclamation-circle"></i> <?= $_SESSION['error'] ?>
    <button onclick="this.parentElement.remove()"><i class="fas fa-times"></i></button>
</div>
<?php unset($_SESSION['error']); endif; ?>