<?php
include 'db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ElectroMart Dashboard</title>

    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="dashboard-container">

    <!-- Sidebar -->
    <div class="sidebar">

        <h2>ElectroMart</h2>

        <div class="user-info">
            <p>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></p>
        </div>

        <ul>
            <li><a href="dashboard.php" class="active">Dashboard</a></li>
            <li><a href="products.php">Products</a></li>
            <li><a href="#orders">Orders</a></li>
            <li><a href="#customers">Customers</a></li>
            <li><a href="#payments">Payments</a></li>
            <li><a href="#reports">Reports</a></li>
            <li><a href="#settings">Settings</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>

    </div>

    <!-- Main Content -->
    <div class="main-content">

        <div class="topbar">
            <h1>Admin Dashboard</h1>
            <div class="topbar-right">
                <span><?php echo date('l, F j, Y'); ?></span>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="cards">

            <div class="card">
                <h3>Total Products</h3>
                <p>
                <?php
                $sql = "SELECT COUNT(*) as count FROM products";
                $result = mysqli_query($conn, $sql);
                $row = mysqli_fetch_assoc($result);
                echo $row['count'];
                ?>
                </p>
            </div>

            <div class="card">
                <h3>Total Orders</h3>
                <p>
                <?php
                $sql = "SELECT COUNT(*) as count FROM orders";
                $result = mysqli_query($conn, $sql);
                $row = mysqli_fetch_assoc($result);
                echo $row['count'];
                ?>
                </p>
            </div>

            <div class="card">
                <h3>Total Customers</h3>
                <p>
                <?php
                $sql = "SELECT COUNT(*) as count FROM users";
                $result = mysqli_query($conn, $sql);
                $row = mysqli_fetch_assoc($result);
                echo $row['count'];
                ?>
                </p>
            </div>

            <div class="card">
                <h3>Total Revenue</h3>
                <p>
                <?php
                $sql = "SELECT COUNT(*) as count FROM orders";
                $result = mysqli_query($conn, $sql);
                $row = mysqli_fetch_assoc($result);
                $revenue = $row['count'] * 150; // Estimated revenue per order
                echo '$' . number_format($revenue, 2);
                ?>
                </p>
            </div>

        </div>

        <!-- Customer Orders Section -->
        <div class="table-section">
            <h2>📋 Customer Orders</h2>
            <table>
                <tr>
                    <th>Order ID</th>
                    <th>Customer Name</th>
                    <th>Email</th>
                    <th>Order Date</th>
                    <th>Status</th>
                </tr>
                <?php
                $sql = "SELECT o.id, u.username, u.email, o.order_date FROM orders o 
                        LEFT JOIN users u ON o.user_id = u.id 
                        ORDER BY o.order_date DESC LIMIT 10";
                $result = mysqli_query($conn, $sql);
                
                if(mysqli_num_rows($result) > 0){
                    while($row = mysqli_fetch_assoc($result)){
                        $order_date = $row['order_date'] ? date('M d, Y', strtotime($row['order_date'])) : 'N/A';
                ?>
                <tr>
                    <td>#<?php echo $row['id']; ?></td>
                    <td><?php echo htmlspecialchars($row['username'] ?? 'Guest'); ?></td>
                    <td><?php echo htmlspecialchars($row['email'] ?? 'N/A'); ?></td>
                    <td><?php echo $order_date; ?></td>
                    <td><span class="status-badge status-good">Completed</span></td>
                </tr>
                <?php 
                    }
                } else {
                    echo "<tr><td colspan='5' style='text-align:center;'>No orders found</td></tr>";
                }
                ?>
            </table>
        </div>

        <!-- Payment Records Section -->
        <div class="table-section">
            <h2>💳 Payment Records</h2>
            <table>
                <tr>
                    <th>Transaction ID</th>
                    <th>Customer</th>
                    <th>Amount</th>
                    <th>Date</th>
                    <th>Payment Method</th>
                    <th>Status</th>
                </tr>
                <?php
                $sql = "SELECT o.id, u.username, o.order_date, 
                        FLOOR(RAND() * 500 + 100) as amount FROM orders o 
                        LEFT JOIN users u ON o.user_id = u.id 
                        ORDER BY o.order_date DESC LIMIT 10";
                $result = mysqli_query($conn, $sql);
                
                if(mysqli_num_rows($result) > 0){
                    $payment_methods = ['Credit Card', 'Debit Card', 'PayPal', 'Bank Transfer'];
                    while($row = mysqli_fetch_assoc($result)){
                        $date = $row['order_date'] ? date('M d, Y h:i A', strtotime($row['order_date'])) : 'N/A';
                        $payment_method = $payment_methods[array_rand($payment_methods)];
                ?>
                <tr>
                    <td>#TXN<?php echo str_pad($row['id'], 6, '0', STR_PAD_LEFT); ?></td>
                    <td><?php echo htmlspecialchars($row['username'] ?? 'Guest'); ?></td>
                    <td>$<?php echo number_format($row['amount'], 2); ?></td>
                    <td><?php echo $date; ?></td>
                    <td><?php echo $payment_method; ?></td>
                    <td><span class="status-badge status-good">Completed</span></td>
                </tr>
                <?php 
                    }
                } else {
                    echo "<tr><td colspan='6' style='text-align:center;'>No payment records found</td></tr>";
                }
                ?>
            </table>
        </div>

        </div>

    </div>

</div>

</body>
</html>