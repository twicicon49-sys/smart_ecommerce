<?php
// ─────────────────────────────────────────────
//  ElectroMart — Database Setup & Seeder
//  Run once: http://localhost/smart_ecommerce/scripts/setup_db.php
//  Idempotent — safe to run multiple times.
// ─────────────────────────────────────────────
require_once __DIR__ . '/../config/env.php';

$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, '', DB_PORT);
if (!$conn) die('Connection failed: ' . mysqli_connect_error());

$log = [];

// ── Create database ──────────────────────────
mysqli_query($conn, 'CREATE DATABASE IF NOT EXISTS ' . DB_NAME . ' CHARACTER SET utf8 COLLATE utf8_general_ci');
mysqli_select_db($conn, DB_NAME);
$log[] = 'Database ready.';

// ── Users table ──────────────────────────────
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS users (
    id          INT PRIMARY KEY AUTO_INCREMENT,
    username    VARCHAR(100) UNIQUE NOT NULL,
    email       VARCHAR(150) UNIQUE NOT NULL,
    password    VARCHAR(255) NOT NULL,
    role        ENUM('user','admin') DEFAULT 'user',
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");
$log[] = 'Table users ready.';

// ── Products table ───────────────────────────
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS products (
    id           INT PRIMARY KEY AUTO_INCREMENT,
    product_name VARCHAR(150) NOT NULL,
    category     VARCHAR(60) NOT NULL,
    price        DECIMAL(10,2) NOT NULL,
    description  TEXT,
    stock        INT DEFAULT 0,
    image_url    VARCHAR(500),
    created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");
$log[] = 'Table products ready.';

// ── Orders table ─────────────────────────────
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS orders (
    id           INT PRIMARY KEY AUTO_INCREMENT,
    user_id      INT NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    status       ENUM('pending','processing','completed','cancelled') DEFAULT 'completed',
    order_date   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
)");

// Migration: ensure status column exists on pre-existing tables
$cols_res = mysqli_query($conn, "SHOW COLUMNS FROM orders LIKE 'status'");
if (mysqli_num_rows($cols_res) === 0) {
    mysqli_query($conn, "ALTER TABLE orders ADD COLUMN status ENUM('pending','processing','completed','cancelled') DEFAULT 'completed'");
}
$log[] = 'Table orders ready.';

// ── Cart table ───────────────────────────────
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS cart (
    id         INT PRIMARY KEY AUTO_INCREMENT,
    user_id    INT NOT NULL,
    product_id INT NOT NULL,
    quantity   INT NOT NULL DEFAULT 1,
    added_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id)    REFERENCES users(id)    ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
)");
$log[] = 'Table cart ready.';

// ── User settings table ───────────────────────
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS user_settings (
    id         INT PRIMARY KEY AUTO_INCREMENT,
    user_id    INT UNIQUE NOT NULL,
    accent     VARCHAR(20) DEFAULT '#0ea5e9',
    navy       VARCHAR(20) DEFAULT '#0f2d56',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
)");
$log[] = 'Table user_settings ready.';

// ── Seed admin user ───────────────────────────
$res = mysqli_query($conn, "SELECT COUNT(*) as c FROM users");
if (mysqli_fetch_assoc($res)['c'] == 0) {
    $pw = password_hash('password123', PASSWORD_DEFAULT);
    mysqli_query($conn, "INSERT INTO users (username, email, password, role)
        VALUES ('admin', 'admin@electromart.com', '$pw', 'admin')");
    $log[] = 'Admin user seeded (admin / password123).';
} else {
    $log[] = 'Users already exist — skipped seeding.';
}

// ── Seed products ─────────────────────────────
$res = mysqli_query($conn, "SELECT COUNT(*) as c FROM products");
if (mysqli_fetch_assoc($res)['c'] == 0) {
    $products = [
        ['iPhone 15 Pro',       'Phone',    1199, 'Latest iPhone with A17 Pro chip and advanced camera system', 15, 'https://fdn.gsmarena.com/imgroot/reviews/23/apple-iphone-15-pro/lifestyle/-1024w2/gsmarena_001.jpg'],
        ['Samsung Galaxy S24',  'Phone',     999, 'Premium Android phone with AMOLED display and AI features', 20, 'https://images.samsung.com/is/image/samsung/p6pim/global/2401/gallery/global-galaxy-s24-s928-sm-s928bzkgeub-thumb-539322722'],
        ['Google Pixel 8 Pro',  'Phone',     899, 'AI-powered smartphone with the best camera on Android',     18, 'https://lh3.googleusercontent.com/TJmdHrQ9MbM0J4DZQf9vhZQN9PdL6u5p3TtvqeB4fWJpJkFhV2p0TQlg9TP8W9l'],
        ['OnePlus 12',          'Phone',     799, 'Fast 5G flagship with 120Hz AMOLED and Hasselblad camera',  25, 'https://image01.oneplus.net/ebp/202312/15/1-m00-53-65-ctm5bl-z3syabqqdaalg0osk1g567.png'],
        ['PS5 Console',         'Gaming',    700, 'PlayStation 5 with ultra-fast SSD and DualSense controller', 8, 'https://m.media-amazon.com/images/I/51uPZYYKsKL._AC_SY355_.jpg'],
        ['Xbox Series X',       'Gaming',    650, 'Next-gen Microsoft console — 4K gaming at 120fps',         10, 'https://compass.xbox.com/assets/9f/ba/9fba2a50-1c6e-498e-bda3-26bf5b6c8f38.jpg'],
        ['Nintendo Switch OLED','Gaming',    399, 'Hybrid console with vibrant 7-inch OLED screen',           22, 'https://assets.nintendo.com/image/upload/f_auto/q_auto/ncom/en_US/switch/site-design-update/hardware/switch/nintendo-switch-oled-model-white-set/gallery/image01.jpg'],
        ['MacBook Pro M3',      'Laptop',   2200, 'Professional laptop with Apple M3 chip, 18-hr battery',     5, 'https://www.apple.com/newsroom/images/product/mac/standard/Apple_MacBook-Pro_14-16-inch_111024_big.jpg.large.jpg'],
        ['Dell XPS 15',         'Laptop',   1800, 'High-performance Windows laptop with OLED display',        12, 'https://i.dell.com/is/image/DellContent/content/dam/ss2/product-images/dell-client-products/notebooks/xps-notebooks/xps-15-9530/media-gallery/black/laptop-xps-15-9530-t-black-gallery-4.psd'],
        ['Lenovo ThinkPad X1',  'Laptop',   1599, 'Business ultrabook with legendary keyboard & security',    14, 'https://p3-ofp.static.pub/fes/cms/2022/09/23/r3f4e2kfqjgu14fv5u9t4mvz24y8bk823453.png'],
        ['ASUS ROG Zephyrus',   'Laptop',   2099, 'Thin gaming laptop with RTX 4090 and 240Hz display',       8, 'https://dlcdnwebimgs.asus.com/gain/B3E1C10A-B4C7-4D80-9654-79BA1A1B7CCB/w720'],
        ['AirPods Pro Max',     'Audio',     549, 'Over-ear headphones with adaptive transparency & spatial audio', 12, 'https://store.storeimages.cdn-apple.com/4982/as-images.apple.com/is/airpods-max-select-202209-midnight_FMT_WHH'],
        ['AirPods Pro 2',       'Audio',     249, 'Wireless earbuds with H2 chip and adaptive ANC',           30, 'https://store.storeimages.cdn-apple.com/4982/as-images.apple.com/is/MQD83'],
        ['Sony WH-1000XM5',     'Audio',     399, 'Best-in-class noise-cancelling wireless headphones',       25, 'https://www.sony.com/image/41a9e85d0e976a3e3fed72c3f59c4b40'],
        ['Bose QC 45',          'Audio',     329, 'Comfortable over-ear ANC headphones with balanced sound',  18, 'https://assets.bose.com/content/dam/Bose_DAM/Web/consumer_electronics/global/products/headphones/qc45/product_silo_images/QC45_Black_EC_Hero.png'],
        ['Apple Watch Series 9','Wearables', 429, 'Advanced smartwatch with Double Tap gesture and always-on', 16, 'https://store.storeimages.cdn-apple.com/4982/as-images.apple.com/is/MQDY3ref_VW_34FR+watch-45-alum-midnight-nc-9s_VW_34FR_WF_CO'],
        ['Samsung Galaxy Watch 6','Wearables',299,'Android smartwatch with advanced health tracking & AMOLED',19, 'https://images.samsung.com/is/image/samsung/p6pim/uk/sm-r930nzaabtu/gallery/uk-galaxy-watch6-r930-sm-r930nzaabtu-front-536088397'],
        ['Fitbit Charge 6',     'Wearables', 159, 'Fitness tracker with ECG, stress management & 7-day battery', 28, 'https://www.gstatic.com/fitbit/pixel_asset/charger6_gallery_obsidian.png'],
        ['iPad Pro 12.9"',      'Tablet',   1199, 'Professional tablet with M2 chip and Liquid Retina XDR',    7, 'https://store.storeimages.cdn-apple.com/4982/as-images.apple.com/is/ipad-pro-finish-unselect-gallery-2-202212'],
        ['Samsung Galaxy Tab S9','Tablet',   799, 'Android tablet with S Pen and Dynamic AMOLED 2X display',  15, 'https://images.samsung.com/is/image/samsung/p6pim/uk/sm-x710nzaabtu/gallery/uk-galaxy-tab-s9-x710-sm-x710nzaabtu-front-537492793'],
        ['iPad Air M1',         'Tablet',    599, 'Slim powerful tablet with M1 chip and 5G support',         11, 'https://store.storeimages.cdn-apple.com/4982/as-images.apple.com/is/ipad-air-select-wifi-blue-202203'],
        ['LG C3 55" OLED',      'TV',        999, '55-inch OLED TV with α9 AI Processor and Dolby Vision IQ', 5, 'https://www.lg.com/global/business/images/display/LG-OLED-C3.jpg'],
        ['Samsung 65" QLED',    'TV',       1299, '65-inch Neo QLED with Quantum Matrix Technology Pro',       4, 'https://images.samsung.com/is/image/samsung/p6pim/uk/qe65qn85catxxu/gallery/uk-qled-qn85a-qe65qn85catxxu-531574282'],
        ['Sony Bravia XR 55"',  'TV',       1199, '55-inch Mini LED with Cognitive Processor XR',              6, 'https://www.sony.com/image/7f82aaa6ec14b7b54da29ca3d5481f0e'],
        ['Canon EOS R6 Mark II','Camera',   2499, 'Full-frame mirrorless with 40fps burst and in-body stabilisation', 8, 'https://www.canon.com.au/images/EOS-R6-Mark-II_Body_Front-Slant_tcm21-2312163.jpg'],
        ['Sony A7C II',         'Camera',   2299, 'Compact full-frame mirrorless with 33MP sensor',            5, 'https://www.sony.com/image/a67d6e86698e182ad0d63fbfd8a5a499'],
        ['Samsung 1TB NVMe SSD','Storage',    89, 'PCIe 4.0 NVMe SSD with 7,000MB/s sequential read',        45, 'https://images.samsung.com/is/image/samsung/p6pim/uk/mz-v8p1t0bw/gallery/uk-980-pro-mz-v8p1t0bw-front-thumb-534740603'],
        ['Corsair 32GB DDR5',   'Memory',     99, 'High-performance DDR5-5600MHz gaming memory kit',          52, 'https://www.corsair.com/medias/sys_master/images/images/h8d/hd9/9535854534686/CS-CMK32GX5M2B5600C36-Gallery-CMK32GX5M2B5600C36-01.png'],
    ];

    foreach ($products as $p) {
        $name  = mysqli_real_escape_string($conn, $p[0]);
        $cat   = mysqli_real_escape_string($conn, $p[1]);
        $price = (float)$p[2];
        $desc  = mysqli_real_escape_string($conn, $p[3]);
        $stock = (int)$p[4];
        $img   = mysqli_real_escape_string($conn, $p[5]);
        mysqli_query($conn, "INSERT INTO products (product_name, category, price, description, stock, image_url)
            VALUES ('$name', '$cat', $price, '$desc', $stock, '$img')");
    }
    $log[] = count($products) . ' products seeded.';
} else {
    $log[] = 'Products already exist — skipped seeding.';
}

mysqli_close($conn);

// ── Output ────────────────────────────────────
header('Content-Type: text/plain');
echo "=== ElectroMart Database Setup ===\n\n";
foreach ($log as $line) echo "  [OK] $line\n";
echo "\nSetup complete. You can now visit the application.\n";
