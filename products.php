<?php
include 'db.php';

$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$category = isset($_GET['category']) ? mysqli_real_escape_string($conn, $_GET['category']) : '';
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'newest';

$sql = "SELECT * FROM products WHERE 1=1";

if($search) {
    $sql .= " AND (product_name LIKE '%$search%' OR description LIKE '%$search%')";
}

if($category) {
    $sql .= " AND category = '$category'";
}

// Sorting
switch($sort) {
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

if(!$result){
    die("Query failed: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Products</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<nav>
    <h2>ElectroMart</h2>
    <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="products.php">Products</a></li>
        <?php if(isset($_SESSION['user_id'])): ?>
            <li><a href="cart.php" style="color:#00bfff; font-weight:bold;">🛒 Cart</a></li>
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="logout.php">Logout (<?php echo $_SESSION['username']; ?>)</a></li>
        <?php else: ?>
            <li><a href="login.php">Login</a></li>
            <li><a href="register.php">Register</a></li>
        <?php endif; ?>
    </ul>
</nav>

<!-- FILTER SECTION -->
<div class="filter-section">
    <h2>Browse Products</h2>

    <form method="GET" action="products.php" class="filter-form">

        <div class="filter-group">
            <input type="text" name="search" placeholder="Search products..." value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>">
        </div>

        <div class="filter-group">
            <select name="category">
                <option value="">All Categories</option>
                <?php
                $cat_sql = "SELECT DISTINCT category FROM products ORDER BY category";
                $cat_result = mysqli_query($conn, $cat_sql);

                while($cat_row = mysqli_fetch_assoc($cat_result)) {
                    $selected = (($_GET['category'] ?? '') == $cat_row['category']) ? 'selected' : '';
                    echo "<option value='" . htmlspecialchars($cat_row['category']) . "' $selected>"
                        . htmlspecialchars($cat_row['category']) .
                    "</option>";
                }
                ?>
            </select>
        </div>

        <div class="filter-group">
            <select name="sort">
                <option value="newest" <?php echo $sort == 'newest' ? 'selected' : ''; ?>>Newest</option>
                <option value="price_low" <?php echo $sort == 'price_low' ? 'selected' : ''; ?>>Price: Low to High</option>
                <option value="price_high" <?php echo $sort == 'price_high' ? 'selected' : ''; ?>>Price: High to Low</option>
                <option value="popular" <?php echo $sort == 'popular' ? 'selected' : ''; ?>>Most Available</option>
            </select>
        </div>

        <button type="submit" class="filter-btn">Filter</button>
        <a href="products.php" class="filter-btn clear-btn">Clear</a>
    </form>
</div>

<!-- PRODUCTS -->
<div class="products-grid">

<?php
if(mysqli_num_rows($result) > 0){

    echo "<p class='product-count'>Found " . mysqli_num_rows($result) . " products</p>";

    while($row = mysqli_fetch_assoc($result)){

        $price_ksh = $row['price'] * 130;
        $stock = $row['stock'] ?? 0;

        $stock_status = $stock > 0 ? 'In Stock' : 'Out of Stock';
        $stock_class = $stock > 0 ? 'in-stock' : 'out-of-stock';

?>

<div class="product-item">

    <!-- ✅ FIXED IMAGE PART -->
    <div class="product-image">
        <img src="<?php echo htmlspecialchars($row['image'] ?? 'https://via.placeholder.com/250x250?text=No+Image'); ?>"
             alt="<?php echo htmlspecialchars($row['product_name']); ?>">

        <span class="stock-badge <?php echo $stock_class; ?>">
            <?php echo $stock_status; ?>
        </span>
    </div>

    <div class="product-info">
        <h3><?php echo htmlspecialchars($row['product_name']); ?></h3>

        <p class="category"><?php echo htmlspecialchars($row['category']); ?></p>

        <p class="description">
            <?php echo htmlspecialchars(substr($row['description'] ?? '', 0, 60) . '...'); ?>
        </p>

        <div class="product-footer">
            <div class="prices">
                <span class="price-usd">$<?php echo number_format($row['price'], 2); ?></span>
                <span class="price-ksh">KSH <?php echo number_format($price_ksh, 0); ?></span>
            </div>

            <span class="stock-info"><?php echo $stock; ?> in stock</span>
        </div>

        <?php if($stock > 0): ?>
        <form method="POST" action="add_to_cart.php">
            <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">

            <div style="display:flex; gap:10px; align-items:center;">
                <input type="number" name="quantity" value="1" min="1" max="<?php echo $stock; ?>" style="width:60px; padding:8px;">
                <button type="submit" class="add-to-cart-btn" style="flex:1;">🛒 Add to Cart</button>
            </div>
        </form>
        <?php else: ?>
            <button disabled style="width:100%; padding:10px; background:#ccc; color:#666; border:none; border-radius:5px; margin-top:10px;">
                Out of Stock
            </button>
        <?php endif; ?>

    </div>
</div>

<?php
    }
} else {
    echo "<p class='no-products'>No products found.</p>";
}
?>

</div>

</body>
</html>