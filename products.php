<?php
// products.php
require_once 'config/db.php';
require_once 'includes/auth.php';

$search   = isset($_GET['search']) ? mysqli_real_escape_string($conn, trim($_GET['search'])) : '';
$category = isset($_GET['category']) ? mysqli_real_escape_string($conn, trim($_GET['category'])) : '';
$sort     = isset($_GET['sort']) ? $_GET['sort'] : 'newest';

$sql = "SELECT * FROM products WHERE 1=1";

if ($search !== '') {
    $sql .= " AND (product_name LIKE '%$search%' OR description LIKE '%$search%')";
}

if ($category !== '') {
    $sql .= " AND category = '$category'";
}

switch ($sort) {
    case 'price_low':
        $sql .= " ORDER BY price ASC";
        break;
    case 'price_high':
        $sql .= " ORDER BY price DESC";
        break;
    case 'popular':
        $sql .= " ORDER BY stock DESC";
        break;
    default:
        $sql .= " ORDER BY id DESC";
}

$result = mysqli_query($conn, $sql);
if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}

$page_title = 'Products';
$page_css   = 'pages/products/products.css';
$page_js    = 'pages/products/products.js';
include 'includes/header.php';
?>

<div class="products-layout">
    <!-- Filter Section -->
    <div class="filter-bar">
        <h2>Browse Products</h2>
        <form method="GET" action="products.php" class="filter-form">
            <div class="form-group">
                <label for="search">Search</label>
                <input type="text" id="search" name="search" class="form-control" placeholder="Search products..." value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>">
            </div>

            <div class="form-group">
                <label for="category">Category</label>
                <select id="category" name="category" class="form-control">
                    <option value="">All Categories</option>
                    <?php
                    $cat_sql = "SELECT DISTINCT category FROM products ORDER BY category";
                    $cat_result = mysqli_query($conn, $cat_sql);
                    if ($cat_result) {
                        while ($cat_row = mysqli_fetch_assoc($cat_result)) {
                            $selected = (($category === $cat_row['category']) ? 'selected' : '');
                            echo "<option value='" . htmlspecialchars($cat_row['category']) . "' $selected>"
                                . htmlspecialchars($cat_row['category']) .
                            "</option>";
                        }
                    }
                    ?>
                </select>
            </div>

            <div class="form-group">
                <label for="sort">Sort By</label>
                <select id="sort" name="sort" class="form-control">
                    <option value="newest" <?php echo $sort === 'newest' ? 'selected' : ''; ?>>Newest</option>
                    <option value="price_low" <?php echo $sort === 'price_low' ? 'selected' : ''; ?>>Price: Low to High</option>
                    <option value="price_high" <?php echo $sort === 'price_high' ? 'selected' : ''; ?>>Price: High to Low</option>
                    <option value="popular" <?php echo $sort === 'popular' ? 'selected' : ''; ?>>Most Available</option>
                </select>
            </div>

            <div class="filter-actions">
                <button type="submit" class="btn btn-primary">Filter</button>
                <a href="products.php" class="btn btn-secondary">Clear</a>
            </div>
        </form>
    </div>

    <!-- Products Catalog Grid -->
    <?php
    $num_products = mysqli_num_rows($result);
    ?>
    <p class="products-count">Found <?php echo $num_products; ?> products</p>

    <div class="products-grid">
        <?php
        if ($num_products > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $price_ksh = (float)$row['price'] * 130;
                $stock = (int)($row['stock'] ?? 0);
                $image_url = !empty($row['image_url']) ? $row['image_url'] : 'https://images.unsplash.com/photo-1546868871-7041f2a55e12?auto=format&fit=crop&w=250&h=250&q=80';
                ?>
                <div class="product-card">
                    <div class="product-image-wrapper">
                        <img src="<?php echo htmlspecialchars($image_url); ?>" alt="<?php echo htmlspecialchars($row['product_name']); ?>">
                        <?php if ($stock > 0): ?>
                            <span class="badge-stock badge-in-stock">In Stock</span>
                        <?php else: ?>
                            <span class="badge-stock">Out of Stock</span>
                        <?php endif; ?>
                    </div>

                    <div class="product-info">
                        <span class="product-category"><?php echo htmlspecialchars($row['category']); ?></span>
                        <h3 class="product-title"><?php echo htmlspecialchars($row['product_name']); ?></h3>
                        <p class="product-desc"><?php echo htmlspecialchars(substr($row['description'] ?? '', 0, 100) . (strlen($row['description'] ?? '') > 100 ? '...' : '')); ?></p>
                        
                        <div class="product-footer">
                            <div class="price-container">
                                <span class="price-primary">$<?php echo number_format($row['price'], 2); ?></span>
                                <span class="price-secondary">KSH <?php echo number_format($price_ksh, 0); ?></span>
                            </div>
                            <span class="stock-info"><?php echo $stock; ?> available in stock</span>
                        </div>

                        <?php if ($stock > 0): ?>
                            <form method="POST" action="add_to_cart.php" class="add-cart-form">
                                <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
                                <input type="number" name="quantity" class="qty-input" value="1" min="1" max="<?php echo $stock; ?>">
                                <button type="submit" class="btn btn-primary" style="flex: 1;">Add to Cart</button>
                            </form>
                        <?php else: ?>
                            <button class="btn btn-secondary" disabled style="width: 100%;">Out of Stock</button>
                        <?php endif; ?>
                    </div>
                </div>
                <?php
            }
        } else {
            echo "<p style='grid-column: 1/-1; text-align: center; color: var(--text-muted); padding: 4rem 0;'>No products found matching your search criteria.</p>";
        }
        ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>