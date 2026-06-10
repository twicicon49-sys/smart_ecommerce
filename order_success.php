<?php
// order_success.php
require_once 'config/db.php';
require_once 'includes/auth.php';

require_login('login.php');

$order_id = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;
$user_id  = intval($_SESSION['user_id']);

if ($order_id <= 0) {
    header("Location: products.php");
    exit();
}

// Get order details (ensure it belongs to current user)
$sql = "SELECT o.id, o.order_date, o.total_amount, u.username, u.email 
        FROM orders o 
        JOIN users u ON o.user_id = u.id 
        WHERE o.id = $order_id AND o.user_id = $user_id LIMIT 1";
$result = mysqli_query($conn, $sql);
$order = $result ? mysqli_fetch_assoc($result) : null;

if (!$order) {
    header("Location: products.php");
    exit();
}

$page_title = 'Order Placed';
$page_css   = 'pages/order_success/order_success.css';
$page_js    = 'pages/order_success/order_success.js';
include 'includes/header.php';
?>

<div class="success-layout">
    <div class="success-card">
        <div class="success-icon-wrapper">&#10003;</div>
        <h1>Order Placed Successfully!</h1>
        <p class="subtitle">Thank you for your purchase. Your order has been logged and is being processed.</p>

        <div class="order-details-box">
            <h3>Order Information</h3>
            
            <div class="detail-row">
                <span class="detail-label">Order Number</span>
                <span class="detail-val">#<?php echo str_pad($order['id'], 6, '0', STR_PAD_LEFT); ?></span>
            </div>

            <div class="detail-row">
                <span class="detail-label">Customer</span>
                <span class="detail-val"><?php echo htmlspecialchars($order['username']); ?></span>
            </div>

            <div class="detail-row">
                <span class="detail-label">Email</span>
                <span class="detail-val"><?php echo htmlspecialchars($order['email']); ?></span>
            </div>

            <div class="detail-row">
                <span class="detail-label">Date & Time</span>
                <span class="detail-val"><?php echo date('F j, Y - h:i A', strtotime($order['order_date'])); ?></span>
            </div>

            <div class="detail-row">
                <span class="detail-label">Amount Paid</span>
                <span class="detail-val total">$<?php echo number_format($order['total_amount'], 2); ?></span>
            </div>
        </div>

        <div class="success-actions">
            <a href="products.php" class="btn btn-primary">Continue Shopping</a>
            <a href="index.php" class="btn btn-secondary">Back to Home</a>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
