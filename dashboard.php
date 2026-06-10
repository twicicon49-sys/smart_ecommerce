<?php
// dashboard.php
require_once 'config/db.php';
require_once 'includes/auth.php';

require_login();

// Gather stats
$prod_res = mysqli_query($conn, "SELECT COUNT(*) as c FROM products");
$total_products = $prod_res ? mysqli_fetch_assoc($prod_res)['c'] : 0;

$order_res = mysqli_query($conn, "SELECT COUNT(*) as c, SUM(total_amount) as rev FROM orders");
$order_data = $order_res ? mysqli_fetch_assoc($order_res) : ['c' => 0, 'rev' => 0];
$total_orders = $order_data['c'];
$total_revenue = $order_data['rev'] ?? 0.00;

$user_res = mysqli_query($conn, "SELECT COUNT(*) as c FROM users");
$total_customers = $user_res ? mysqli_fetch_assoc($user_res)['c'] : 0;

$page_title = 'Dashboard';
$page_css   = 'pages/dashboard/dashboard.css';
$page_js    = 'pages/dashboard/dashboard.js';
include 'includes/header.php';
?>

<div class="page-container">
    <!-- Main Content -->
    <main class="dashboard-content">
        <div class="dashboard-header">
            <div>
                <h1>Dashboard Overview</h1>
                <p class="text-muted">Welcome back, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong> (Admin Console)</p>
            </div>
            <div class="date-display"><?php echo date('l, F j, Y'); ?></div>
        </div>

        <!-- Stats Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <h3>Total Products</h3>
                <div class="value"><?php echo $total_products; ?></div>
            </div>
            <div class="stat-card">
                <h3>Total Orders</h3>
                <div class="value"><?php echo $total_orders; ?></div>
            </div>
            <div class="stat-card">
                <h3>Total Customers</h3>
                <div class="value"><?php echo $total_customers; ?></div>
            </div>
            <div class="stat-card">
                <h3>Total Revenue</h3>
                <div class="value">$<?php echo number_format($total_revenue, 2); ?></div>
            </div>
        </div>

        <!-- Orders Section -->
        <div class="dashboard-section">
            <h2>Recent Orders</h2>
            <div class="table-responsive">
                <table class="dashboard-table">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer Name</th>
                            <th>Email</th>
                            <th>Order Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql = "SELECT o.id, u.username, u.email, o.order_date, o.status FROM orders o 
                                LEFT JOIN users u ON o.user_id = u.id 
                                ORDER BY o.order_date DESC LIMIT 5";
                        $result = mysqli_query($conn, $sql);
                        
                        if ($result && mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                $order_date = $row['order_date'] ? date('M d, Y', strtotime($row['order_date'])) : 'N/A';
                                $status = $row['status'] ?? 'completed';
                                $badge_class = ($status === 'completed' || $status === 'processing') ? 'badge-success' : 'badge-warning';
                                ?>
                                <tr>
                                    <td>#<?php echo str_pad($row['id'], 6, '0', STR_PAD_LEFT); ?></td>
                                    <td><?php echo htmlspecialchars($row['username'] ?? 'Guest'); ?></td>
                                    <td><?php echo htmlspecialchars($row['email'] ?? 'N/A'); ?></td>
                                    <td><?php echo $order_date; ?></td>
                                    <td><span class="badge <?php echo $badge_class; ?>"><?php echo ucfirst($status); ?></span></td>
                                </tr>
                                <?php 
                            }
                        } else {
                            echo "<tr><td colspan='5' style='text-align:center;'>No orders found</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Payments Section -->
        <div class="dashboard-section">
            <h2>Payment Records</h2>
            <div class="table-responsive">
                <table class="dashboard-table">
                    <thead>
                        <tr>
                            <th>Transaction ID</th>
                            <th>Customer</th>
                            <th>Amount</th>
                            <th>Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Seed payment records from orders for display purposes
                        $sql = "SELECT o.id, u.username, o.order_date, o.total_amount FROM orders o 
                                LEFT JOIN users u ON o.user_id = u.id 
                                ORDER BY o.order_date DESC LIMIT 5";
                        $result = mysqli_query($conn, $sql);
                        
                        if ($result && mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                $date = $row['order_date'] ? date('M d, Y h:i A', strtotime($row['order_date'])) : 'N/A';
                                ?>
                                <tr>
                                    <td>#TXN<?php echo str_pad($row['id'], 6, '0', STR_PAD_LEFT); ?></td>
                                    <td><?php echo htmlspecialchars($row['username'] ?? 'Guest'); ?></td>
                                    <td>$<?php echo number_format($row['total_amount'], 2); ?></td>
                                    <td><?php echo $date; ?></td>
                                    <td><span class="badge badge-success">Paid</span></td>
                                </tr>
                                <?php 
                            }
                        } else {
                            echo "<tr><td colspan='5' style='text-align:center;'>No payment records found</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

<?php include 'includes/footer.php'; ?>