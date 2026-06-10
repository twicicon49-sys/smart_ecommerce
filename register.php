<?php
// register.php
require_once 'config/db.php';
require_once 'includes/auth.php';

if (is_logged_in()) {
    header('Location: dashboard.php');
    exit();
}

$error_msg = '';
$success_msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = mysqli_real_escape_string($conn, trim($_POST['username'] ?? ''));
    $email = mysqli_real_escape_string($conn, trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (empty($username) || empty($email) || empty($password) || empty($confirm_password)) {
        $error_msg = 'All fields are required.';
    } elseif ($password !== $confirm_password) {
        $error_msg = 'Passwords do not match.';
    } elseif (strlen($password) < 6) {
        $error_msg = 'Password must be at least 6 characters.';
    } else {
        // Check duplicate
        $sql = "SELECT id FROM users WHERE email = '$email' OR username = '$username' LIMIT 1";
        $result = mysqli_query($conn, $sql);

        if ($result && mysqli_num_rows($result) > 0) {
            $error_msg = 'Username or email already exists.';
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $sql = "INSERT INTO users (username, email, password, role) VALUES ('$username', '$email', '$hashed', 'user')";
            if (mysqli_query($conn, $sql)) {
                $user_id = mysqli_insert_id($conn);
                
                // Initialize default user theme settings
                mysqli_query($conn, "INSERT INTO user_settings (user_id, accent, navy) VALUES ($user_id, '#0ea5e9', '#0f2d56')");
                
                $success_msg = 'Registration successful! You can now log in.';
            } else {
                $error_msg = 'Registration failed. Please try again.';
            }
        }
    }
}

$page_title = 'Register';
$page_css   = 'pages/register/register.css';
$page_js    = 'pages/register/register.js';
include 'includes/header.php';
?>

<div class="auth-container">
    <div class="auth-card">
        <h2>Create Account</h2>
        <p class="subtitle">Join ElectroMart today</p>

        <div id="client-error" class="alert alert-danger" style="display: none;"></div>

        <?php if ($error_msg): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($error_msg); ?></div>
        <?php endif; ?>

        <?php if ($success_msg): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($success_msg); ?></div>
            <div class="footer-link">
                <a href="login.php" class="btn btn-primary" style="width: 100%; display: block; margin-top: 1rem;">Go to Login</a>
            </div>
        <?php else: ?>
            <form id="registerForm" method="POST" action="register.php">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" class="form-control" placeholder="Choose a username" required autocomplete="username">
                </div>

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" class="form-control" placeholder="Enter email" required autocomplete="email">
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" class="form-control" placeholder="Minimum 6 characters" required autocomplete="new-password">
                </div>

                <div class="strength-container">
                    <div class="strength-bar">
                        <div id="strengthFill" class="strength-fill"></div>
                    </div>
                    <span id="strengthText" class="strength-text">Enter password</span>
                </div>

                <div class="form-group">
                    <label for="confirm_password">Confirm Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" class="form-control" placeholder="Confirm password" required autocomplete="new-password">
                </div>

                <button type="submit" class="btn btn-primary">Register</button>
            </form>

            <div class="footer-link">
                <p>Already have an account? <a href="login.php">Login here</a></p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>