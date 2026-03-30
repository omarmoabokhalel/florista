// =============================================
// FLORISTA — Main JavaScript
// =============================================

document.addEventListener('DOMContentLoaded', function () {

    // ---- PRELOADER ----
    const preloader = document.getElementById('preloader');
    if (preloader) {
        window.addEventListener('load', () => {
            setTimeout(() => preloader.classList.add('hidden'), 600);
        });
        setTimeout(() => preloader.classList.add('hidden'), 2500);
    }

    // ---- NAVBAR SCROLL ----
    const navbar = document.getElementById('navbar');
    if (navbar) {
        const handleScroll = () => {
            navbar.classList.toggle('scrolled', window.scrollY > 50);
            const btt = document.getElementById('backToTop');
            if (btt) btt.classList.toggle('visible', window.scrollY > 400);
        };
        window.addEventListener('scroll', handleScroll, { passive: true });
    }

    // ---- HAMBURGER MENU ----
    const hamburger = document.getElementById('hamburger');
    const navLinks = document.getElementById('navLinks');
    if (hamburger && navLinks) {
        hamburger.addEventListener('click', () => {
            hamburger.classList.toggle('active');
            navLinks.classList.toggle('open');
            document.body.style.overflow = navLinks.classList.contains('open') ? 'hidden' : '';
        });
        navLinks.querySelectorAll('a').forEach(a => {
            a.addEventListener('click', () => {
                hamburger.classList.remove('active');
                navLinks.classList.remove('open');
                document.body.style.overflow = '';
            });
        });
    }

    // ---- SEARCH TOGGLE ----
    const searchToggle = document.getElementById('searchToggle');
    const searchBar = document.getElementById('searchBar');
    if (searchToggle && searchBar) {
        searchToggle.addEventListener('click', () => {
            searchBar.classList.toggle('open');
            if (searchBar.classList.contains('open')) {
                searchBar.querySelector('input')?.focus();
            }
        });
        document.addEventListener('keydown', e => {
            if (e.key === 'Escape') searchBar.classList.remove('open');
        });
    }

    // ---- BACK TO TOP ----
    const btt = document.getElementById('backToTop');
    if (btt) {
        btt.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
    }

    // ---- AUTO-HIDE FLASH ----
    const flash = document.getElementById('flashMsg');
    if (flash) setTimeout(() => flash.style.opacity = '0', 4000);

    // ---- WISHLIST TOGGLE ----
    document.querySelectorAll('.product-wishlist').forEach(btn => {
        btn.addEventListener('click', function (e) {
            e.preventDefault(); e.stopPropagation();
            this.classList.toggle('active');
            this.innerHTML = this.classList.contains('active')
                ? '<i class="fas fa-heart"></i>'
                : '<i class="far fa-heart"></i>';
            showCartPopup(this.classList.contains('active') ? '♥ Added to wishlist!' : 'Removed from wishlist');
        });
    });

    // ---- CART POPUP ----
    window.showCartPopup = function (msg = 'Added to cart! 🌸') {
        const popup = document.getElementById('cartPopup');
        const msgEl = document.getElementById('cartPopupMsg');
        if (!popup) return;
        if (msgEl) msgEl.textContent = msg;
        popup.classList.add('show');
        setTimeout(() => popup.classList.remove('show'), 3000);
    };

    // ---- QUANTITY CONTROLS (Product Detail) ----
    const qtyMinus = document.getElementById('qtyMinus');
    const qtyPlus = document.getElementById('qtyPlus');
    const qtyInput = document.getElementById('qtyInput');
    if (qtyMinus && qtyPlus && qtyInput) {
        qtyMinus.addEventListener('click', () => {
            let v = parseInt(qtyInput.value) || 1;
            if (v > 1) qtyInput.value = v - 1;
        });
        qtyPlus.addEventListener('click', () => {
            let v = parseInt(qtyInput.value) || 1;
            if (v < 99) qtyInput.value = v + 1;
        });
        qtyInput.addEventListener('change', () => {
            let v = parseInt(qtyInput.value) || 1;
            qtyInput.value = Math.max(1, Math.min(99, v));
        });
    }

    // ---- GALLERY THUMBNAILS ----
    const mainImg = document.getElementById('mainImg');
    document.querySelectorAll('.thumb').forEach(thumb => {
        thumb.addEventListener('click', function () {
            document.querySelectorAll('.thumb').forEach(t => t.classList.remove('active'));
            this.classList.add('active');
            if (mainImg) {
                const src = this.dataset.src || this.querySelector('img')?.src;
                if (src) {
                    mainImg.style.opacity = '0';
                    setTimeout(() => { mainImg.src = src; mainImg.style.opacity = '1'; }, 200);
                }
            }
        });
    });

    // ---- PAYMENT OPTIONS ----
    document.querySelectorAll('.payment-option').forEach(opt => {
        opt.addEventListener('click', function () {
            document.querySelectorAll('.payment-option').forEach(o => o.classList.remove('selected'));
            this.classList.add('selected');
            const radio = this.querySelector('input[type="radio"]');
            if (radio) radio.checked = true;
        });
    });

    // ---- PRICE RANGE FILTER ----
    const priceRange = document.getElementById('priceRange');
    const priceMax = document.getElementById('priceMax');
    if (priceRange && priceMax) {
        priceRange.addEventListener('input', () => { priceMax.textContent = priceRange.value; });
    }

    // ---- SCROLL REVEAL ----
    const revealElements = document.querySelectorAll('.product-card, .feature-card, .testimonial-card, .cat-card, .team-card');
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry, i) => {
            if (entry.isIntersecting) {
                entry.target.style.animationDelay = (i % 4 * 0.1) + 's';
                entry.target.style.animation = 'fadeUp 0.6s ease both';
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1 });
    revealElements.forEach(el => observer.observe(el));

    // ---- NEWSLETTER ----
    const newsletterForm = document.getElementById('newsletterForm');
    if (newsletterForm) {
        newsletterForm.addEventListener('submit', function (e) {
            e.preventDefault();
            const btn = this.querySelector('button');
            const input = this.querySelector('input');
            if (!input?.value) return;
            btn.textContent = '✓ Subscribed!';
            btn.style.background = 'linear-gradient(135deg,#1a6b3a,#2a8a50)';
            btn.style.color = '#fff';
            input.value = '';
            setTimeout(() => {
                btn.textContent = 'Subscribe';
                btn.style.background = '';
                btn.style.color = '';
            }, 3000);
        });
    }

    // ---- PROMO CODE ----
    const promoForm = document.getElementById('promoForm');
    if (promoForm) {
        promoForm.addEventListener('submit', function (e) {
            e.preventDefault();
            const input = document.getElementById('promoInput');
            const msg = document.getElementById('promoMsg');
            const codes = { 'FLORISTA10': 10, 'BLOOM20': 20, 'ROSE15': 15 };
            const code = input?.value?.toUpperCase();
            if (codes[code]) {
                if (msg) { msg.textContent = `✓ Code applied! ${codes[code]}% off`; msg.style.color = '#5bc87c'; }
                sessionStorage.setItem('promoCode', code);
                sessionStorage.setItem('promoDiscount', codes[code]);
            } else {
                if (msg) { msg.textContent = 'Invalid promo code'; msg.style.color = '#e0687a'; }
            }
        });
    }

    // ---- COUNTER ANIMATION ----
    const counters = document.querySelectorAll('[data-count]');
    const countObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const el = entry.target;
                const target = parseInt(el.dataset.count);
                let current = 0;
                const step = target / 60;
                const timer = setInterval(() => {
                    current = Math.min(current + step, target);
                    el.textContent = Math.floor(current) + (el.dataset.suffix || '');
                    if (current >= target) clearInterval(timer);
                }, 20);
                countObserver.unobserve(el);
            }
        });
    }, { threshold: 0.5 });
    counters.forEach(c => countObserver.observe(c));

});

// ---- CART QUANTITY UPDATE (inline) ----
function updateCartQty(productId, change) {
    fetch('cart_action.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `action=update&product_id=${productId}&change=${change}`
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            document.getElementById(`qty-${productId}`).textContent = data.quantity;
            document.getElementById(`item-total-${productId}`).textContent = data.item_total + ' EGP';
            document.getElementById('cart-subtotal').textContent = data.subtotal + ' EGP';
            document.getElementById('cart-total').textContent = data.total + ' EGP';
            const badge = document.querySelector('.cart-badge');
            if (badge) badge.textContent = data.cart_count;
            if (data.quantity <= 0) document.getElementById(`cart-row-${productId}`).remove();
        }
    });
}

function removeCartItem(productId) {
    if (!confirm('Remove this item from cart?')) return;
    fetch('cart_action.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `action=remove&product_id=${productId}`
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            const row = document.getElementById(`cart-row-${productId}`);
            if (row) { row.style.opacity = '0'; setTimeout(() => row.remove(), 300); }
            document.getElementById('cart-subtotal').textContent = data.subtotal + ' EGP';
            document.getElementById('cart-total').textContent = data.total + ' EGP';
            const badge = document.querySelector('.cart-badge');
            if (badge) badge.textContent = data.cart_count || '';
            if (data.cart_count === 0) setTimeout(() => location.reload(), 400);
        }
    });
}