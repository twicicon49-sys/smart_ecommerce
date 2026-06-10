<?php
// cart.php
require_once 'config/db.php';
require_once 'includes/auth.php';

require_login('login.php?redirect=cart.php');

$user_id = intval($_SESSION['user_id']);
$success_msg = isset($_GET['success']) ? $_GET['success'] : '';

// ── Update quantities ────────────────────────
if (isset($_POST['update_quantity'])) {
    $cart_id  = intval($_POST['cart_id'] ?? 0);
    $quantity = intval($_POST['quantity'] ?? 0);

    if ($cart_id > 0 && $quantity > 0) {
        // Double check stock limit
        $stock_res = mysqli_query($conn, "SELECT p.stock FROM cart c JOIN products p ON c.product_id = p.id WHERE c.id = $cart_id AND c.user_id = $user_id LIMIT 1");
        if ($stock_res && mysqli_num_rows($stock_res) > 0) {
            $stock = intval(mysqli_fetch_assoc($stock_res)['stock']);
            if ($quantity > $stock) {
                $quantity = $stock;
            }
            $update_sql = "UPDATE cart SET quantity = $quantity WHERE id = $cart_id AND user_id = $user_id";
            mysqli_query($conn, $update_sql);
        }
    }
    header('Location: cart.php');
    exit();
}

// ── Remove item from cart ────────────────────
if (isset($_POST['remove_item'])) {
    $cart_id = intval($_POST['remove_item'] ?? 0);
    if ($cart_id > 0) {
        $remove_sql = "DELETE FROM cart WHERE id = $cart_id AND user_id = $user_id";
        mysqli_query($conn, $remove_sql);
    }
    header('Location: cart.php?success=Item removed from cart');
    exit();
}

// ── Fetch cart items ─────────────────────────
$sql = "SELECT c.id, p.id AS product_id, p.product_name, p.price, p.image_url, p.stock, c.quantity 
        FROM cart c 
        INNER JOIN products p ON c.product_id = p.id 
        WHERE c.user_id = $user_id";
$result = mysqli_query($conn, $sql);
$cart_items = [];
if ($result) {
    $cart_items = mysqli_fetch_all($result, MYSQLI_ASSOC);
}

// Calculations
$subtotal = 0;
foreach ($cart_items as $item) {
    $subtotal += ((float)$item['price'] * (int)$item['quantity']);
}
$tax = $subtotal * 0.10;
$total = $subtotal + $tax;

$page_title = 'Shopping Cart';
$page_css   = 'pages/cart/cart.css';
$page_js    = 'pages/cart/cart.js';
include 'includes/header.php';
?>

<div class="cart-layout">
    <h1>Shopping Cart</h1>

    <?php if ($success_msg): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($success_msg); ?></div>
    <?php endif; ?>

    <?php if (count($cart_items) > 0): ?>
        <div class="cart-table-wrapper">
            <table class="cart-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Subtotal</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cart_items as $item): 
                        $img = !empty($item['image_url']) ? $item['image_url'] : 'https://images.unsplash.com/photo-1546868871-7041f2a55e12?auto=format&fit=crop&w=100&h=100&q=80';
                        ?>
                        <tr>
                            <td>
                                <div class="cart-item-info">
                                    <img src="<?php echo htmlspecialchars($img); ?>" alt="<?php echo htmlspecialchars($item['product_name']); ?>" class="cart-item-image">
                                    <span class="cart-item-title"><?php echo htmlspecialchars($item['product_name']); ?></span>
                                </div>
                            </td>
                            <td>$<?php echo number_format($item['price'], 2); ?></td>
                            <td>
                                <form method="POST" action="cart.php" class="cart-qty-form">
                                    <input type="hidden" name="cart_id" value="<?php echo $item['id']; ?>">
                                    <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" min="1" max="<?php echo $item['stock']; ?>">
                                    <button type="submit" name="update_quantity" class="btn btn-secondary" style="padding: 0.35rem 0.75rem; font-size: 0.8rem;">Update</button>
                                </form>
                            </td>
                            <td>$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                            <td>
                                <form method="POST" action="cart.php">
                                    <button type="submit" name="remove_item" value="<?php echo $item['id']; ?>" class="btn btn-danger" style="padding: 0.35rem 0.75rem; font-size: 0.8rem;">Remove</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="cart-summary">
            <div class="summary-card">
                <div class="summary-row">
                    <span>Subtotal:</span>
                    <span>$<?php echo number_format($subtotal, 2); ?></span>
                </div>
                <div class="summary-row">
                    <span>Tax (10%):</span>
                    <span>$<?php echo number_format($tax, 2); ?></span>
                </div>
                <div class="summary-row total">
                    <span>Total:</span>
                    <span>$<?php echo number_format($total, 2); ?></span>
                </div>
                <form action="checkout.php" method="POST">
                    <button type="submit" class="btn btn-primary checkout-btn">Proceed to Checkout</button>
                </form>
            </div>
        </div>
    <?php else: ?>
        <div class="empty-cart-message">
            <p>Your shopping cart is currently empty.</p>
            <a href="products.php" class="btn btn-primary">Go Shopping</a>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>