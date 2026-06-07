<?php
include 'db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php?redirect=products.php");
    exit();
}

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $product_id = intval($_POST['product_id']);
    $quantity = intval($_POST['quantity']) ?? 1;
    $user_id = $_SESSION['user_id'];
    
    // Check if product exists
    $check_sql = "SELECT id FROM products WHERE id = $product_id";
    $check_result = mysqli_query($conn, $check_sql);
    
    if(mysqli_num_rows($check_result) == 0){
        header("Location: products.php?error=Product not found");
        exit();
    }
    
    // Check if item already in cart
    $cart_sql = "SELECT id, quantity FROM cart WHERE user_id = $user_id AND product_id = $product_id";
    $cart_result = mysqli_query($conn, $cart_sql);
    
    if(mysqli_num_rows($cart_result) > 0){
        // Update quantity
        $cart_row = mysqli_fetch_assoc($cart_result);
        $new_quantity = $cart_row['quantity'] + $quantity;
        $update_sql = "UPDATE cart SET quantity = $new_quantity WHERE user_id = $user_id AND product_id = $product_id";
        mysqli_query($conn, $update_sql);
    } else {
        // Add new item to cart
        $insert_sql = "INSERT INTO cart (user_id, product_id, quantity) VALUES ($user_id, $product_id, $quantity)";
        mysqli_query($conn, $insert_sql);
    }
    
    header("Location: cart.php?success=Item added to cart");
    exit();
}
?>
