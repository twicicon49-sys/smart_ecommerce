<?php
include 'db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get user details
$user_sql = "SELECT username, email FROM users WHERE id = $user_id";
$user_result = mysqli_query($conn, $user_sql);
$user = mysqli_fetch_assoc($user_result);

// Get cart items
$sql = "SELECT c.id, p.price, c.quantity FROM cart c 
        JOIN products p ON c.product_id = p.id 
        WHERE c.user_id = $user_id";
$result = mysqli_query($conn, $sql);
$cart_items = mysqli_fetch_all($result, MYSQLI_ASSOC);

if(count($cart_items) == 0){
    header("Location: cart.php");
    exit();
}

// Calculate total
$total = 0;
foreach($cart_items as $item){
    $total += ($item['price'] * $item['quantity']);
}

// Handle order placement
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $payment_method = mysqli_real_escape_string($conn, $_POST['payment_method'] ?? '');
    $address = mysqli_real_escape_string($conn, $_POST['address'] ?? '');
    
    if(empty($payment_method) || empty($address)){
        $error = "Please fill in all fields";
    } else {
        // Create order
        $order_sql = "INSERT INTO orders (user_id, total_amount) VALUES ($user_id, $total)";
        if(mysqli_query($conn, $order_sql)){
            $order_id = mysqli_insert_id($conn);
            
            // Clear cart
            $clear_sql = "DELETE FROM cart WHERE user_id = $user_id";
            mysqli_query($conn, $clear_sql);
            
            header("Location: order_success.php?order_id=$order_id");
            exit();
        } else {
            $error = "Error processing order. Please try again.";
        }
    }
}

$subtotal = $total;
$tax = $total * 0.1;
$total_with_tax = $total + $tax;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - ElectroMart</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<nav>
    <h2>ElectroMart</h2>
    <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="products.php">Products</a></li>
        <li><a href="cart.php">Cart</a></li>
        <?php if(isset($_SESSION['user_id'])): ?>
            <li><a href="logout.php">Logout (<?php echo $_SESSION['username']; ?>)</a></li>
        <?php endif; ?>
    </ul>
</nav>

<div class="checkout-container">
    <h1>💳 Checkout</h1>

    <?php if(isset($error)): ?>
        <div class="error-message"><?php echo $error; ?></div>
    <?php endif; ?>

    <div class="checkout-content">
        <div class="checkout-form">
            <h3>Delivery Information</h3>
            <form method="POST">
                <div class="form-group">
                    <label>Name:</label>
                    <input type="text" value="<?php echo htmlspecialchars($user['username']); ?>" disabled>
                </div>

                <div class="form-group">
                    <label>Email:</label>
                    <input type="email" value="<?php echo htmlspecialchars($user['email']); ?>" disabled>
                </div>

                <div class="form-group">
                    <label>Delivery Address: *</label>
                    <textarea name="address" required placeholder="Enter your delivery address" rows="4"></textarea>
                </div>

                <h3 style="margin-top:30px;">Payment Method</h3>

                <div class="form-group">
                    <label>
                        <input type="radio" name="payment_method" value="Credit Card" required> Credit Card
                    </label>
                </div>

                <div class="form-group">
                    <label>
                        <input type="radio" name="payment_method" value="Debit Card" required> Debit Card
                    </label>
                </div>

                <div class="form-group">
                    <label>
                        <input type="radio" name="payment_method" value="PayPal" required> PayPal
                    </label>
                </div>

                <div class="form-group">
                    <label>
                        <input type="radio" name="payment_method" value="Bank Transfer" required> Bank Transfer
                    </label>
                </div>

                <button type="submit" class="place-order-btn">Place Order</button>
            </form>
        </div>

        <div class="order-summary">
            <div class="summary-box">
                <h3>Order Summary</h3>
                <div class="summary-item">
                    <span>Subtotal:</span>
                    <span>$<?php echo number_format($subtotal, 2); ?></span>
                </div>
                <div class="summary-item">
                    <span>Tax (10%):</span>
                    <span>$<?php echo number_format($tax, 2); ?></span>
                </div>
                <div class="summary-item" style="border-top:2px solid #00bfff; padding-top:10px; margin-top:10px;">
                    <span style="font-weight:bold; font-size:18px;">Total:</span>
                    <span style="font-weight:bold; font-size:18px; color:#00bfff;">$<?php echo number_format($total_with_tax, 2); ?></span>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.checkout-container {
    max-width:1200px;
    margin:40px auto;
    padding:20px;
}

.checkout-content {
    display:grid;
    grid-template-columns:2fr 1fr;
    gap:30px;
    margin-top:30px;
}

.checkout-form {
    background:white;
    padding:30px;
    border-radius:10px;
    box-shadow:0 2px 10px rgba(0,0,0,0.1);
}

.checkout-form h3 {
    color:#333;
    margin-top:0;
    margin-bottom:20px;
}

.form-group {
    margin-bottom:20px;
}

.form-group label {
    display:block;
    margin-bottom:8px;
    color:#333;
    font-weight:bold;
}

.form-group input,
.form-group textarea {
    width:100%;
    padding:12px;
    border:1px solid #ddd;
    border-radius:5px;
    font-size:14px;
}

.form-group input[type="radio"] {
    width:auto;
    margin-right:10px;
}

.form-group input:disabled {
    background:#f5f5f5;
    cursor:not-allowed;
}

.place-order-btn {
    width:100%;
    padding:15px;
    background:#00bfff;
    color:white;
    border:none;
    border-radius:5px;
    font-size:16px;
    font-weight:bold;
    cursor:pointer;
    margin-top:20px;
    transition:background 0.3s;
}

.place-order-btn:hover {
    background:#009acd;
}

.summary-box {
    background:white;
    padding:20px;
    border-radius:10px;
    box-shadow:0 2px 10px rgba(0,0,0,0.1);
    height:fit-content;
}

.summary-box h3 {
    margin-top:0;
    color:#333;
}

.summary-item {
    display:flex;
    justify-content:space-between;
    margin:15px 0;
    padding:10px 0;
}

@media(max-width:768px){
    .checkout-content {
        grid-template-columns:1fr;
    }
}
</style>

</body>
</html>
