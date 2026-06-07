<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ElectroMart</title>

    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include 'db.php'; ?>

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

    <section class="hero">
        <h1>Welcome to ElectroMart</h1>
        <p>Buy the latest electronics online easily.</p>

        <a href="products.php"><button>Shop Now</button></a>
    </section>

<script src="js/script.js"></script>
</body>
</html>

</body>
</html>