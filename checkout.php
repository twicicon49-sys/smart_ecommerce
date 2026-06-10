<?php
// checkout.php
require_once 'config/db.php';
require_once 'includes/auth.php';

require_login('login.php?redirect=checkout.php');

$user_id = intval($_SESSION['user_id']);

// Get user details
$user_sql = "SELECT username, email FROM users WHERE id = $user_id LIMIT 1";
$user_result = mysqli_query($conn, $user_sql);
$user = $user_result ? mysqli_fetch_assoc($user_result) : null;

if (!$user) {
    header('Location: logout.php');
    exit();
}

// Get cart items
$sql = "SELECT c.id, p.id AS product_id, p.price, p.stock, c.quantity FROM cart c 
        JOIN products p ON c.product_id = p.id 
        WHERE c.user_id = $user_id";
$result = mysqli_query($conn, $sql);
$cart_items = [];
if ($result) {
    $cart_items = mysqli_fetch_all($result, MYSQLI_ASSOC);
}

if (count($cart_items) === 0) {
    header("Location: cart.php");
    exit();
}

// Calculate total
$subtotal = 0;
foreach ($cart_items as $item) {
    $subtotal += ((float)$item['price'] * (int)$item['quantity']);
}
$tax = $subtotal * 0.1;
$total_with_tax = $subtotal + $tax;

$error = '';

// Handle order placement
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $payment_method = mysqli_real_escape_string($conn, trim($_POST['payment_method'] ?? ''));
    $address        = mysqli_real_escape_string($conn, trim($_POST['address'] ?? ''));
    
    if (empty($payment_method) || empty($address)) {
        $error = "Please fill in all required fields.";
    } else {
        // Start Transaction
        mysqli_begin_transaction($conn);
        try {
            // Check stock first
            foreach ($cart_items as $item) {
                $pid = intval($item['product_id']);
                $qty = intval($item['quantity']);
                $stock_res = mysqli_query($conn, "SELECT stock FROM products WHERE id = $pid LIMIT 1 FOR UPDATE");
                if ($stock_res && mysqli_num_rows($stock_res) > 0) {
                    $prod_stock = intval(mysqli_fetch_assoc($stock_res)['stock']);
                    if ($prod_stock < $qty) {
                        throw new Exception("Insufficient stock for product ID " . $pid);
                    }
                } else {
                    throw new Exception("Product ID " . $pid . " not found");
                }
            }

            // Create order
            $order_sql = "INSERT INTO orders (user_id, total_amount, status) VALUES ($user_id, $total_with_tax, 'completed')";
            if (!mysqli_query($conn, $order_sql)) {
                throw new Exception("Order creation failed: " . mysqli_error($conn));
            }
            $order_id = mysqli_insert_id($conn);
            
            // Decrement stock
            foreach ($cart_items as $item) {
                $pid = intval($item['product_id']);
                $qty = intval($item['quantity']);
                $dec_sql = "UPDATE products SET stock = stock - $qty WHERE id = $pid";
                if (!mysqli_query($conn, $dec_sql)) {
                    throw new Exception("Stock update failed: " . mysqli_error($conn));
                }
            }

            // Clear cart
            $clear_sql = "DELETE FROM cart WHERE user_id = $user_id";
            if (!mysqli_query($conn, $clear_sql)) {
                throw new Exception("Cart clear failed: " . mysqli_error($conn));
            }
            
            mysqli_commit($conn);
            header("Location: order_success.php?order_id=$order_id");
            exit();
        } catch (Exception $e) {
            mysqli_rollback($conn);
            $error = "Error processing order: " . $e->getMessage();
        }
    }
}

$page_title = 'Checkout';
$page_css   = 'pages/checkout/checkout.css';
$page_js    = 'pages/checkout/checkout.js';
include 'includes/header.php';
?>

<div class="checkout-layout">
    <h1>Checkout</h1>

    <div id="client-error" class="alert alert-danger" style="display: none;"></div>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <div class="checkout-grid">
        <div class="checkout-form-panel">
            <h3>Delivery Information</h3>
            <form id="checkoutForm" method="POST" action="checkout.php">
                <div class="form-group">
                    <label>Recipient Name</label>
                    <input type="text" class="form-control" value="<?php echo htmlspecialchars($user['username']); ?>" disabled>
                </div>

                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>" disabled>
                </div>

                <div class="form-group">
                    <label for="address">Delivery Address *</label>
                    <textarea id="address" name="address" class="form-control" placeholder="Enter your full street address, city and zip" rows="3" required></textarea>
                </div>

                <h3>Payment Method</h3>
                <div class="payment-methods">
                    <label class="payment-option">
                        <input type="radio" name="payment_method" value="Credit Card" required>
                        <span>Credit Card</span>
                    </label>
                    <label class="payment-option">
                        <input type="radio" name="payment_method" value="Debit Card" required>
                        <span>Debit Card</span>
                    </label>
                    <label class="payment-option">
                        <input type="radio" name="payment_method" value="PayPal" required>
                        <span>PayPal</span>
                    </label>
                    <label class="payment-option">
                        <input type="radio" name="payment_method" value="Bank Transfer" required>
                        <span>Bank Transfer</span>
                    </label>
                </div>

                <button type="submit" class="btn btn-primary place-order-btn">Place Order</button>
            </form>
        </div>

        <div class="summary-panel">
            <h3>Order Summary</h3>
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
                <span>$<?php echo number_format($total_with_tax, 2); ?></span>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
