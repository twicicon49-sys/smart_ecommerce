<?php
// add_to_cart.php
require_once 'config/db.php';
require_once 'includes/auth.php';

// Require login first
require_login('login.php?redirect=products.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = intval($_POST['product_id'] ?? 0);
    $quantity   = intval($_POST['quantity'] ?? 1);
    $user_id    = intval($_SESSION['user_id']);

    if ($product_id <= 0 || $quantity <= 0) {
        header('Location: products.php?error=invalid_parameters');
        exit();
    }

    // Check if product exists and check stock limits
    $check_sql = "SELECT id, stock FROM products WHERE id = $product_id LIMIT 1";
    $check_result = mysqli_query($conn, $check_sql);

    if (!$check_result || mysqli_num_rows($check_result) === 0) {
        header('Location: products.php?error=product_not_found');
        exit();
    }

    $product = mysqli_fetch_assoc($check_result);
    $stock = intval($product['stock']);

    // Check if item is already in cart
    $cart_sql = "SELECT id, quantity FROM cart WHERE user_id = $user_id AND product_id = $product_id LIMIT 1";
    $cart_result = mysqli_query($conn, $cart_sql);

    if ($cart_result && mysqli_num_rows($cart_result) > 0) {
        $cart_row = mysqli_fetch_assoc($cart_result);
        $new_quantity = $cart_row['quantity'] + $quantity;

        // Cap quantity to stock limits
        if ($new_quantity > $stock) {
            $new_quantity = $stock;
        }

        $update_sql = "UPDATE cart SET quantity = $new_quantity WHERE id = " . intval($cart_row['id']);
        mysqli_query($conn, $update_sql);
    } else {
        // Limit initial quantity to stock
        if ($quantity > $stock) {
            $quantity = $stock;
        }

        $insert_sql = "INSERT INTO cart (user_id, product_id, quantity) VALUES ($user_id, $product_id, $quantity)";
        mysqli_query($conn, $insert_sql);
    }

    header('Location: cart.php?success=Item added to cart');
    exit();
} else {
    header('Location: products.php');
    exit();
}
?>
