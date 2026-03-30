<!-- Footer -->
<footer class="footer">
    <div class="footer-petals">
        <svg class="footer-petal fp1" viewBox="0 0 60 80" fill="none"><ellipse cx="30" cy="40" rx="25" ry="38" fill="#c9a96e" opacity="0.08"/></svg>
        <svg class="footer-petal fp2" viewBox="0 0 60 80" fill="none"><ellipse cx="30" cy="40" rx="25" ry="38" fill="#c9a96e" opacity="0.06"/></svg>
        <svg class="footer-petal fp3" viewBox="0 0 60 80" fill="none"><ellipse cx="30" cy="40" rx="25" ry="38" fill="#c9a96e" opacity="0.08"/></svg>
    </div>

    <div class="footer-top">
        <div class="footer-brand">
            <a href="<?= SITE_URL ?>/index.php" class="footer-logo">
                <span>✿</span> Florista
            </a>
            <p>Where nature's finest blooms meet the art of luxury arrangement. We craft emotions through flowers, delivering beauty to every doorstep.</p>
            <div class="footer-social">
                <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                <a href="#" aria-label="Pinterest"><i class="fab fa-pinterest-p"></i></a>
                <a href="#" aria-label="TikTok"><i class="fab fa-tiktok"></i></a>
            </div>
        </div>

        <div class="footer-links">
            <h4>Quick Links</h4>
            <ul>
                <li><a href="<?= SITE_URL ?>/index.php">Home</a></li>
                <li><a href="<?= SITE_URL ?>/products.php">Shop All</a></li>
                <li><a href="<?= SITE_URL ?>/products.php?category=wedding">Wedding</a></li>
                <li><a href="<?= SITE_URL ?>/about.php">Our Story</a></li>
                <li><a href="<?= SITE_URL ?>/contact.php">Contact</a></li>
            </ul>
        </div>

        <div class="footer-links">
            <h4>Categories</h4>
            <ul>
                <li><a href="<?= SITE_URL ?>/products.php?category=roses">Roses</a></li>
                <li><a href="<?= SITE_URL ?>/products.php?category=bouquets">Bouquets</a></li>
                <li><a href="<?= SITE_URL ?>/products.php?category=orchids">Orchids</a></li>
                <li><a href="<?= SITE_URL ?>/products.php?category=sunflowers">Sunflowers</a></li>
                <li><a href="<?= SITE_URL ?>/products.php?category=gift-sets">Gift Sets</a></li>
            </ul>
        </div>

        <div class="footer-contact">
            <h4>Get in Touch</h4>
            <ul>
                <li><i class="fas fa-map-marker-alt"></i> 12 Nile Corniche, Cairo, Egypt</li>
                <li><i class="fas fa-phone"></i> +20 100 000 0000</li>
                <li><i class="fas fa-envelope"></i> hello@florista.com</li>
                <li><i class="fas fa-clock"></i> Daily: 9AM – 10PM</li>
            </ul>
        </div>
    </div>

    <div class="footer-bottom">
        <p>© <?= date('Y') ?> Florista. Crafted with <span>♥</span> in Egypt. All rights reserved.</p>
        <p>Final Project — IT Department, Web Programming</p>
    </div>
</footer>

<!-- Back to Top -->
<button class="back-to-top" id="backToTop" aria-label="Back to top">
    <i class="fas fa-chevron-up"></i>
</button>

<!-- Cart Notification Popup -->
<div class="cart-popup" id="cartPopup">
    <div class="cart-popup-inner">
        <i class="fas fa-check-circle"></i>
        <span id="cartPopupMsg">Added to cart!</span>
    </div>
</div>

<script src="<?= SITE_URL ?>/js/main.js"></script>
<?= isset($extraJS) ? $extraJS : '' ?>
</body>
</html>