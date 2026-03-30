# 🌹 FLORISTA — Luxury Flower E-commerce Website

> Final Project | IT Department — Web Programming | 2025-2026

---

## 🚀 Setup Instructions (XAMPP)

### Step 1: Copy Files
Copy the entire `florista` folder to:
```
C:\xampp\htdocs\florista\
```

### Step 2: Import Database
1. Open **phpMyAdmin** → `http://localhost/phpmyadmin`
2. Click **"New"** and create database named: `florista_db`
3. OR simply click **"Import"**, select `database.sql`, and click Go  
   (The SQL file creates the database automatically)

### Step 3: Configure Database (if needed)
Edit `includes/config.php`:
```php
define('DB_HOST', 'localhost');   // Usually localhost
define('DB_USER', 'root');        // Your MySQL username
define('DB_PASS', '');            // Your MySQL password (empty by default in XAMPP)
define('DB_NAME', 'florista_db');
define('SITE_URL', 'http://localhost/florista');
```

### Step 4: Launch
Open your browser and go to:
```
http://localhost/florista/
```

---

## 📁 Project Structure

```
florista/
├── index.php           → Homepage (Hero, Featured Products, Categories)
├── products.php        → Shop page (Filter, Sort, Search, Pagination)
├── product.php         → Product detail page
├── cart.php            → Shopping cart
├── cart_action.php     → AJAX cart handler
├── checkout.php        → Checkout form
├── order_success.php   → Order confirmation
├── about.php           → About us / Our Story
├── contact.php         → Contact form
├── database.sql        → Database schema + sample data
│
├── includes/
│   ├── config.php      → Database connection + helper functions
│   ├── header.php      → Navbar + head
│   └── footer.php      → Footer + scripts
│
├── css/
│   └── style.css       → Complete dark luxury theme
│
└── js/
    └── main.js         → All interactivity
```

---

## ✨ Features Implemented

### Frontend
- ✅ Fully responsive (Mobile, Tablet, Desktop)
- ✅ Dark luxury botanical aesthetic
- ✅ Smooth animations & scroll reveals
- ✅ Sticky navbar with scroll effect
- ✅ Mobile hamburger menu
- ✅ Search bar toggle
- ✅ Preloader animation
- ✅ Marquee strip
- ✅ Counter animations

### Pages
- ✅ **Home**: Hero, Marquee, Featured Products, Categories Grid, Features, Testimonials, Newsletter
- ✅ **Products**: Filter by category, price range, search, sort, pagination
- ✅ **Product Detail**: Gallery, badges, quantity control, related products
- ✅ **Cart**: Edit quantities, remove items, dynamic totals, promo codes
- ✅ **Checkout**: Full form, payment options, order summary
- ✅ **Order Success**: Confirmation with order ID and status tracker
- ✅ **About Us**: Story, values, team, stats
- ✅ **Contact**: Form with DB storage, info cards, social links

### Backend (PHP + MySQL)
- ✅ Full CRUD via MySQLi
- ✅ Session-based cart
- ✅ Order processing & storage
- ✅ Product filtering & pagination
- ✅ Contact form submissions
- ✅ Input sanitization & security

---

## 🎨 Technologies Used
- HTML5, CSS3 (Custom Properties, Grid, Flexbox)
- JavaScript (ES6+, Fetch API)
- PHP 8+ with MySQLi
- MySQL (via XAMPP)
- Google Fonts: Playfair Display, Cormorant Garamond, DM Sans
- Font Awesome 6.5 icons

---

## 📊 Grading Checklist
| Requirement | Status |
|---|---|
| Responsive Design | ✅ Mobile + Tablet + Desktop |
| Navbar + Hero + Featured | ✅ index.php |
| Products Grid with Add to Cart | ✅ products.php |
| Product Details Page | ✅ product.php |
| Shopping Cart + Edit/Remove | ✅ cart.php |
| Checkout Form | ✅ checkout.php |
| About + Contact Pages | ✅ about.php, contact.php |
| Dynamic JavaScript | ✅ main.js |
| Database | ✅ MySQL via PHP |
| Deployment Ready | ✅ Works on XAMPP |

---

*Made with ❤️ and 🌹 — Florista 2025-2026*