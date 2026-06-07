<?php
$conn = mysqli_connect("localhost", "root", "", "");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Create database
$sql = "CREATE DATABASE IF NOT EXISTS smart_ecommerce";
mysqli_query($conn, $sql);

// Select database
mysqli_select_db($conn, "smart_ecommerce");

// Create users table
$sql = "CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(100) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
mysqli_query($conn, $sql);

// Create products table
$sql = "CREATE TABLE IF NOT EXISTS products (
    id INT PRIMARY KEY AUTO_INCREMENT,
    product_name VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    description TEXT,
    stock INT DEFAULT 0,
    image_url VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
mysqli_query($conn, $sql);

// Create orders table
$sql = "CREATE TABLE IF NOT EXISTS orders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    total_amount DECIMAL(10, 2) NOT NULL,
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
)";
mysqli_query($conn, $sql);

// Create cart table
$sql = "CREATE TABLE IF NOT EXISTS cart (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
)";
mysqli_query($conn, $sql);

// Insert sample products
$products = [
    ['iPhone 15 Pro', 'Phone', 1199, 'Latest iPhone with A17 Pro chip and advanced camera system', 15, 'https://fdn.gsmarena.com/imgroot/reviews/20/apple-iphone-12/lifestyle/-1024w2/gsmarena_012.jpg'],
    ['Samsung Galaxy S24', 'Phone', 999, 'Premium Android phone with AMOLED display', 20, 'https://images.samsung.com/is/image/samsung/p6pim/ng_en/2401/gallery/ng-galaxy-s24-s921-front-cam-highlight-447576'],
    ['Google Pixel 8 Pro', 'Phone', 899, 'Advanced AI-powered smartphone', 18, 'https://lh3.googleusercontent.com/TvTp_gVCvL0nUxLG2T2U3LbPvjSEp2fG8wLBBEsYKxKkqDVLvGJ0v9jvx0Y2B6vLfhOVmxDphQbYjL-0dV1KK2xbhYeC'],
    ['OnePlus 12', 'Phone', 799, 'Fast 5G smartphone with 120Hz display', 25, 'https://www.oneplus.com/content/dam/opc/product/series/12/12-hero.png.webp'],
    ['PS5 Console', 'Gaming', 700, 'Latest PlayStation 5 gaming console with SSD', 8, 'https://m.media-amazon.com/images/I/51uPZYYKsKL._AC_SY355_.jpg'],
    ['Xbox Series X', 'Gaming', 650, 'Next-gen Microsoft gaming console', 10, 'https://compass.xbox.com/assets/9f/ba/9fba2a50-1c6e-498e-bda3-26bf5b6c8f38.jpg?n=Xbox-Series-X_GLP-Hero-1084_A1.jpg'],
    ['Nintendo Switch Pro', 'Gaming', 399, 'Hybrid gaming console with enhanced features', 22, 'https://images.nintendolife.com/d6d8c89f3f141/switch-oled-model-white.jpg'],
    ['MacBook Pro M3', 'Laptop', 2200, 'Professional laptop with M3 chip', 5, 'https://www.apple.com/newsroom/images/product/mac/standard/Apple_MacBook-Pro_14-16-inch_111024_big.jpg.large.jpg'],
    ['Dell XPS 15', 'Laptop', 1800, 'High-performance Windows laptop with RTX 4070', 12, 'https://www.dell.com/en-us/shop/dell-xps-15-laptop/apd/210-bjhb/configurations'],
    ['Lenovo ThinkPad X1', 'Laptop', 1599, 'Business-grade laptop with excellent keyboard', 14, 'https://psref.lenovo.com/syspool/Imagery/ThinkPad/X1/Yoga/X1_Yoga_Hero_Shot_1.jpg'],
    ['ASUS ROG Gaming Laptop', 'Laptop', 2099, 'High-end gaming laptop with RTX 4090', 8, 'https://dlcdnwebimgs.asus.com/gain/B3E1C10A-B4C7-4D80-9654-79BA1A1B7CCB/w720'],
    ['AirPods Pro Max', 'Audio', 549, 'Premium wireless headphones with spatial audio', 12, 'https://www.apple.com/airpods-max/images/gallery/1_large.jpg'],
    ['AirPods Pro', 'Audio', 349, 'Wireless earbuds with noise cancellation', 30, 'https://www.apple.com/airpods-pro/images/gallery/1_large.jpg'],
    ['Sony WH-1000XM5', 'Audio', 399, 'Premium wireless headphones with best-in-class ANC', 25, 'https://www.sony.com/image/41a9e85d0e976a3e3fed72c3f59c4b40?fmt=png-alpha&wid=440'],
    ['Bose QuietComfort 45', 'Audio', 379, 'Comfortable headphones with noise cancellation', 18, 'https://bose.scene7.com/is/image/bose/qc45_headphones_ecobk_hero_1x1_bk?$imagesize_ECO_HERO_XL$&fmt=webp-alpha'],
    ['Apple Watch Series 9', 'Wearables', 429, 'Advanced smartwatch with fitness tracking', 16, 'https://www.apple.com/watch/images/gallery/series-9/1_large.jpg'],
    ['Samsung Galaxy Watch 6', 'Wearables', 299, 'Android smartwatch with AMOLED display', 19, 'https://images.samsung.com/is/image/samsung/p6pim/ng_en/2308/gallery/ng-galaxy-watch6-r950-front-2410'],
    ['Fitbit Charge 6', 'Wearables', 199, 'Fitness tracker with stress management', 28, 'https://www.fitbit.com/cdn/shop/products/Charge6-ProductShot-01.jpg?v=1694203765&width=600'],
    ['iPad Pro 12.9', 'Tablet', 1199, 'Large format tablet for professionals with M2 chip', 7, 'https://www.apple.com/ipad-pro/images/gallery/1_large.jpg'],
    ['Samsung Galaxy Tab S9', 'Tablet', 799, 'Android tablet with stylus support', 15, 'https://images.samsung.com/is/image/samsung/p6pim/ae_en/sm-x710nzaaeua/gallery/ae-galaxy-tab-s9-x710-363814716'],
    ['iPad Air 5', 'Tablet', 599, 'Mid-range iPad with M1 chip', 11, 'https://www.apple.com/ipad-air/images/gallery/1_large.jpg'],
    ['LG 4K Smart TV 55', 'TV', 899, '55-inch 4K Smart TV with OLED display', 5, 'https://www.lg.com/common/img/product/tv/image/C4_Gallery_1.jpg'],
    ['Samsung 65 QLED', 'TV', 1299, '65-inch Quantum Dot LED TV', 4, 'https://images.samsung.com/is/image/samsung/p6pim/us_en/qa90d_qn65qa90daafxza_016_l-perspective-silver'],
    ['Sony Bravia XR 55', 'TV', 1199, '55-inch Mini LED with cognitive processing', 6, 'https://www.sony.com/image/7f82aaa6ec14b7b54da29ca3d5481f0e?fmt=png-alpha&wid=660'],
    ['Canon EOS R6', 'Camera', 2499, 'Full-frame mirrorless camera for professionals', 8, 'https://www.canon.com.au/images/products/eos-r6-front_1200.jpg'],
    ['Sony A7R V', 'Camera', 3198, 'High-resolution full-frame mirrorless', 5, 'https://www.sony.com/image/5de63b9fd7b22c5e6e4f6abb5ce8f86f?fmt=png-alpha&wid=1200'],
    ['DJI Air 3S', 'Camera', 999, 'Advanced drone with 4/3 CMOS sensor', 12, 'https://www.djicdn.com/v2/image/7f3b1d5d5b8c5e8c5b8c5e8c5b8c5e8c/1920'],
    ['Samsung 1TB SSD', 'Storage', 89, 'High-speed NVMe SSD for fast storage', 45, 'https://images.samsung.com/is/image/samsung/p6pim/us_en/mkn5000gbw-am/gallery/us-980-pro-nvme-ssd-front-front-161202903'],
    ['WD Blue 2TB', 'Storage', 119, 'Reliable external hard drive', 38, 'https://www.wdc.com/content/dam/wdc/website/redirects/solutions/external-drives/blue_drive_500_580px-500x580.jpg'],
    ['Corsair 32GB RAM', 'Memory', 99, 'High-performance DDR5 memory kit', 52, 'https://www.corsair.com/ww/en/img/shared/gallery/product/vengeance-ddr5-rgb-pro-gallery-1-white.png']
];

$sql = "SELECT COUNT(*) as count FROM products";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

if ($row['count'] == 0) {
    foreach ($products as $product) {
        $sql = "INSERT INTO products (product_name, category, price, description, stock, image_url) 
                VALUES ('{$product[0]}', '{$product[1]}', {$product[2]}, '{$product[3]}', {$product[4]}, '{$product[5]}')";
        mysqli_query($conn, $sql);
    }
}

// Create sample user (optional)
$sql = "SELECT COUNT(*) as count FROM users";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

if ($row['count'] == 0) {
    $password = password_hash("password123", PASSWORD_DEFAULT);
    $sql = "INSERT INTO users (username, email, password) 
            VALUES ('admin', 'admin@electromart.com', '$password')";
    mysqli_query($conn, $sql);
}

mysqli_close($conn);
echo "Database setup completed successfully!";
?>
