<?php
// index.php
require_once 'includes/auth.php';
$page_title = 'Home';
$page_css   = 'pages/home/home.css';
$page_js    = 'pages/home/home.js';
include 'includes/header.php';
?>

<!-- Hero -->
<section class="hero">
    <div class="hero-content">
        <span class="hero-eyebrow">&#9889; Kenya's #1 Electronics Store</span>
        <h1>Shop the Future of <span>Electronics</span></h1>
        <p>Discover premium phones, laptops, gaming gear, audio devices and more — all in one place, at unbeatable prices.</p>
        <div class="hero-actions">
            <a href="products.php" class="btn btn-primary" id="hero-shop-btn">Shop Now</a>
            <?php if (!is_logged_in()): ?>
            <a href="register.php" class="btn btn-outline-white" id="hero-register-btn">Create Account</a>
            <?php else: ?>
            <a href="dashboard.php" class="btn btn-outline-white" id="hero-dashboard-btn">My Dashboard</a>
            <?php endif; ?>
        </div>

        <div class="hero-stats">
            <div>
                <div class="hero-stat-num">28+</div>
                <div class="hero-stat-label">Products</div>
            </div>
            <div>
                <div class="hero-stat-num">8</div>
                <div class="hero-stat-label">Categories</div>
            </div>
            <div>
                <div class="hero-stat-num">24/7</div>
                <div class="hero-stat-label">Support</div>
            </div>
            <div>
                <div class="hero-stat-num">100%</div>
                <div class="hero-stat-label">Secure</div>
            </div>
        </div>
    </div>
</section>

<!-- Why Us Section -->
<section class="features-section">
    <h2>Why Shop at ElectroMart?</h2>
    <p class="section-subtitle">Everything you need, delivered with trust and speed.</p>

    <div class="features-grid">
        <div class="feature-card">
            <div class="feature-icon">&#128666;</div>
            <h3>Fast Delivery</h3>
            <p>Same-day dispatch on orders placed before 2 PM. Nationwide delivery.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">&#128275;</div>
            <h3>Secure Payments</h3>
            <p>Your transactions are encrypted end-to-end. Multiple payment options available.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">&#127775;</div>
            <h3>Premium Brands</h3>
            <p>We stock only genuine products from Apple, Samsung, Sony, Dell and more.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">&#128222;</div>
            <h3>Expert Support</h3>
            <p>Our tech team is available 24/7 to answer your questions and resolve issues.</p>
        </div>
    </div>
</section>

<!-- CTA Band -->
<section class="cta-band">
    <h2>Ready to upgrade your tech?</h2>
    <p>Browse hundreds of products across 8 categories and find your perfect device.</p>
    <a href="products.php" class="btn btn-primary" id="cta-browse-btn" style="padding: 0.8rem 2.5rem; font-size: 1rem;">Browse All Products</a>
</section>

<?php include 'includes/footer.php'; ?>