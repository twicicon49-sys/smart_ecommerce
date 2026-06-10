<?php
// includes/header.php
// Usage: include with $page_title, $page_css (relative path), optional $extra_css
require_once __DIR__ . '/../includes/auth.php';
$page_title = $page_title ?? APP_NAME;
$page_css   = $page_css   ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title); ?> — <?php echo APP_NAME; ?></title>
    <meta name="description" content="<?php echo APP_NAME; ?> — shop the latest electronics online.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo APP_URL; ?>/css/global.css">
    <?php if ($page_css): ?>
    <link rel="stylesheet" href="<?php echo APP_URL; ?>/<?php echo $page_css; ?>">
    <?php endif; ?>
    <?php
    // Inject user accent colours from session
    $accent = $_SESSION['theme_accent'] ?? '#0ea5e9';
    $navy   = $_SESSION['theme_navy']   ?? '#0f2d56';
    ?>
    <style>:root{--accent:<?php echo htmlspecialchars($accent);?>;--navy:<?php echo htmlspecialchars($navy);?>;}</style>
</head>
<body>

<nav class="main-nav" id="main-nav">
    <a class="nav-brand" href="<?php echo APP_URL; ?>/index.php"><?php echo APP_NAME; ?></a>
    <button class="nav-toggle" id="navToggle" aria-label="Toggle menu">&#9776;</button>
    <ul class="nav-links" id="navLinks">
        <li><a href="<?php echo APP_URL; ?>/index.php">Home</a></li>
        <li><a href="<?php echo APP_URL; ?>/products.php">Products</a></li>
        <?php if (is_logged_in()): ?>
            <li><a href="<?php echo APP_URL; ?>/cart.php">Cart</a></li>
            <li><a href="<?php echo APP_URL; ?>/dashboard.php">Dashboard</a></li>
            <li><a href="<?php echo APP_URL; ?>/settings.php">Settings</a></li>
            <li><a href="<?php echo APP_URL; ?>/logout.php" class="nav-logout">Logout (<?php echo htmlspecialchars($_SESSION['username']); ?>)</a></li>
        <?php else: ?>
            <li><a href="<?php echo APP_URL; ?>/login.php">Login</a></li>
            <li><a href="<?php echo APP_URL; ?>/register.php" class="nav-cta">Register</a></li>
        <?php endif; ?>
    </ul>
</nav>
