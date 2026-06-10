<?php
// login.php
require_once 'config/db.php';
require_once 'includes/auth.php';

if (is_logged_in()) {
    header('Location: dashboard.php');
    exit();
}

$error_msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identity = mysqli_real_escape_string($conn, trim($_POST['identity'] ?? ''));
    $password = $_POST['password'] ?? '';

    if (empty($identity) || empty($password)) {
        $error_msg = 'Please enter both username/email and password.';
    } else {
        $sql = "SELECT * FROM users WHERE email = '$identity' OR username = '$identity' LIMIT 1";
        $result = mysqli_query($conn, $sql);

        if ($result && mysqli_num_rows($result) > 0) {
            $user = mysqli_fetch_assoc($result);
            if (password_verify($password, $user['password'])) {
                // Set sessions
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['role'] = $user['role'] ?? 'user';

                // Fetch theme settings
                $stmt = mysqli_query($conn, "SELECT accent, navy FROM user_settings WHERE user_id = " . intval($user['id']) . " LIMIT 1");
                if ($stmt && mysqli_num_rows($stmt) > 0) {
                    $theme = mysqli_fetch_assoc($stmt);
                    $_SESSION['theme_accent'] = $theme['accent'];
                    $_SESSION['theme_navy'] = $theme['navy'];
                }

                // Generate Simple JWT Token
                generate_token($user['id']);

                header('Location: dashboard.php');
                exit();
            } else {
                $error_msg = 'Invalid username/email or password.';
            }
        } else {
            $error_msg = 'Invalid username/email or password.';
        }
    }
}

$page_title = 'Login';
$page_css   = 'pages/login/login.css';
$page_js    = 'pages/login/login.js';
include 'includes/header.php';
?>

<div class="auth-container">
    <div class="auth-card">
        <h2>Login</h2>
        <p class="subtitle">Access your account dashboard</p>

        <div id="client-error" class="alert alert-danger" style="display: none;"></div>

        <?php if ($error_msg): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($error_msg); ?></div>
        <?php endif; ?>

        <form id="loginForm" method="POST" action="login.php">
            <div class="form-group">
                <label for="identity">Username or Email</label>
                <input type="text" id="identity" name="identity" class="form-control" placeholder="Enter username or email" required autocomplete="username">
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control" placeholder="Enter password" required autocomplete="current-password">
            </div>

            <button type="submit" class="btn btn-primary">Login</button>
        </form>

        <div class="footer-link">
            <p>Don't have an account? <a href="register.php">Register here</a></p>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>