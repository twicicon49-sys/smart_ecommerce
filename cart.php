<?php
session_start();
include 'db.php';

// check database connection
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// check login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?redirect=cart.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* =========================
   REMOVE ITEM FROM CART
========================= */
if (isset($_POST['remove_item'])) {
    $cart_id = intval($_POST['remove_item']);

    $remove_sql = "DELETE FROM cart WHERE id = $cart_id AND user_id = $user_id";
    mysqli_query($conn, $remove_sql);

    header("Location: cart.php?success=Item removed from cart");
    exit();
}

/* =========================
   UPDATE QUANTITY
========================= */
if (isset($_POST['update_quantity'])) {
    $cart_id = intval($_POST['cart_id']);
    $quantity = intval($_POST['quantity']);

    if ($quantity > 0) {
        $update_sql = "UPDATE cart 
                       SET quantity = $quantity 
                       WHERE id = $cart_id AND user_id = $user_id";
        mysqli_query($conn, $update_sql);
    }

    header("Location: cart.php");
    exit();
}

/* =========================
   GET CART ITEMS
========================= */
$sql = "SELECT 
            c.id,
            p.id AS product_id,
            p.product_name,
            p.price,
            p.image,
            c.quantity
        FROM cart c
        INNER JOIN products p ON c.product_id = p.id
        WHERE c.user_id = $user_id";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Query Error: " . mysqli_error($conn));
}

$cart_items = mysqli_fetch_all($result, MYSQLI_ASSOC);

/* =========================
   CALCULATIONS
========================= */
$subtotal = 0;

foreach ($cart_items as $item) {
    $subtotal += ($item['price'] * $item['quantity']);
}

$tax = $subtotal * 0.1;
$total = $subtotal + $tax;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Shopping Cart</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<nav>
    <h2>ElectroMart</h2>
</nav>

<div class="cart-container">
    <h1>🛒 Shopping Cart</h1>

    <?php if (isset($_GET['success'])): ?>
        <div class="success-message">
            <?php echo htmlspecialchars($_GET['success']); ?>
        </div>
    <?php endif; ?>

    <?php if (count($cart_items) > 0): ?>

    <table border="1" width="100%" cellpadding="10">
        <tr>
            <th>Product</th>
            <th>Image</th>
            <th>Price</th>
            <th>Quantity</th>
            <th>Subtotal</th>
            <th>Action</th>
        </tr>

        <?php foreach ($cart_items as $item): ?>
        <tr>
            <td><?php echo htmlspecialchars($item['product_name']); ?></td>

            <td>
                <img src="<?php echo $item['image']; ?>" width="60">
            </td>

            <td>$<?php echo number_format($item['price'], 2); ?></td>

            <td>
                <form method="POST">
                    <input type="hidden" name="cart_id" value="<?php echo $item['id']; ?>">
                    <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" min="1">
                    <button type="submit" name="update_quantity">Update</button>
                </form>
            </td>

            <td>
                $<?php echo number_format($item['price'] * $item['quantity'], 2); ?>
            </td>

            <td>
                <form method="POST">
                    <button type="submit" name="remove_item" value="<?php echo $item['id']; ?>">
                        Remove
                    </button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>

    </table>

    <h3>Subtotal: $<?php echo number_format($subtotal, 2); ?></h3>
    <h3>Tax: $<?php echo number_format($tax, 2); ?></h3>
    <h2>Total: $<?php echo number_format($total, 2); ?></h2>

    <form action="checkout.php" method="POST">
        <button type="submit">Proceed to Checkout</button>
    </form>

    <?php else: ?>
        <p>Your cart is empty</p>
        <a href="products.php">Go Shopping</a>
    <?php endif; ?>

</div>

</body>
</html>