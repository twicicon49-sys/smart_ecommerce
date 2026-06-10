<?php
require 'config/env.php';
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);
if (!$conn) die('Connection failed: ' . mysqli_connect_error());

// Check orders table columns
$r = mysqli_query($conn, 'DESCRIBE orders');
echo "=== ORDERS TABLE ===\n";
while ($row = mysqli_fetch_assoc($r)) {
    echo $row['Field'] . " | " . $row['Type'] . "\n";
}

// Add status if missing
$alter = mysqli_query($conn, "ALTER TABLE orders ADD COLUMN status ENUM('pending','processing','completed','cancelled') DEFAULT 'completed'");
if ($alter) {
    echo "\n[OK] status column added to orders.\n";
} else {
    echo "\n[INFO] status column: " . mysqli_error($conn) . "\n";
}

// Verify
$r2 = mysqli_query($conn, 'DESCRIBE orders');
echo "\n=== ORDERS TABLE AFTER PATCH ===\n";
while ($row = mysqli_fetch_assoc($r2)) {
    echo $row['Field'] . " | " . $row['Type'] . "\n";
}
