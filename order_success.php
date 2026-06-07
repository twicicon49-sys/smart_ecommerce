<?php
include 'db.php';

if(!isset($_GET['order_id'])){
    header("Location: products.php");
    exit();
}

$order_id = intval($_GET['order_id']);

// Get order details
$sql = "SELECT o.id, o.order_date, o.total_amount, u.username, u.email 
        FROM orders o 
        JOIN users u ON o.user_id = u.id 
        WHERE o.id = $order_id";
$result = mysqli_query($conn, $sql);
$order = mysqli_fetch_assoc($result);

if(!$order){
    header("Location: products.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation - ElectroMart</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<nav>
    <h2>ElectroMart</h2>
    <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="products.php">Products</a></li>
        <?php if(isset($_SESSION['user_id'])): ?>
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="logout.php">Logout (<?php echo $_SESSION['username']; ?>)</a></li>
        <?php endif; ?>
    </ul>
</nav>

<div class="order-success-container">
    <div class="success-card">
        <h1>✅ Order Placed Successfully!</h1>
        
        <div class="order-details">
            <h2>Order Details</h2>
            
            <div class="detail-item">
                <span class="label">Order ID:</span>
                <span class="value">#<?php echo str_pad($order['id'], 6, '0', STR_PAD_LEFT); ?></span>
            </div>

            <div class="detail-item">
                <span class="label">Customer Name:</span>
                <span class="value"><?php echo htmlspecialchars($order['username']); ?></span>
            </div>

            <div class="detail-item">
                <span class="label">Email:</span>
                <span class="value"><?php echo htmlspecialchars($order['email']); ?></span>
            </div>

            <div class="detail-item">
                <span class="label">Order Date:</span>
                <span class="value"><?php echo date('F j, Y - h:i A', strtotime($order['order_date'])); ?></span>
            </div>

            <div class="detail-item">
                <span class="label">Total Amount:</span>
                <span class="value" style="color:#00bfff; font-weight:bold; font-size:20px;">$<?php echo number_format($order['total_amount'], 2); ?></span>
            </div>
        </div>

        <div class="message">
            <p>Thank you for your purchase! Your order has been confirmed.</p>
            <p>You will receive an email confirmation shortly with tracking information.</p>
            <p style="color:#666; font-size:14px;">Expected delivery: 3-5 business days</p>
        </div>

        <div class="actions">
            <a href="products.php" class="btn btn-primary">Continue Shopping</a>
            <a href="index.php" class="btn btn-secondary">Back to Home</a>
        </div>
    </div>
</div>

<style>
.order-success-container {
    max-width:600px;
    margin:60px auto;
    padding:20px;
}

.success-card {
    background:white;
    padding:40px;
    border-radius:15px;
    box-shadow:0 5px 20px rgba(0,0,0,0.1);
    text-align:center;
}

.success-card h1 {
    color:#28a745;
    margin-bottom:30px;
    font-size:32px;
}

.order-details {
    background:#f8f9fa;
    padding:25px;
    border-radius:10px;
    margin:30px 0;
    text-align:left;
}

.order-details h2 {
    color:#333;
    margin-top:0;
    margin-bottom:20px;
    text-align:center;
}

.detail-item {
    display:flex;
    justify-content:space-between;
    padding:12px 0;
    border-bottom:1px solid #ddd;
}

.detail-item:last-child {
    border-bottom:none;
}

.detail-item .label {
    font-weight:bold;
    color:#666;
}

.detail-item .value {
    color:#333;
}

.message {
    margin:30px 0;
    color:#666;
    line-height:1.6;
}

.message p {
    margin:10px 0;
}

.actions {
    display:flex;
    gap:15px;
    margin-top:30px;
    justify-content:center;
}

.btn {
    padding:12px 30px;
    text-decoration:none;
    border-radius:5px;
    font-weight:bold;
    cursor:pointer;
    border:none;
    font-size:16px;
    transition:all 0.3s;
}

.btn-primary {
    background:#00bfff;
    color:white;
}

.btn-primary:hover {
    background:#009acd;
}

.btn-secondary {
    background:#666;
    color:white;
}

.btn-secondary:hover {
    background:#555;
}
</style>

</body>
</html>
