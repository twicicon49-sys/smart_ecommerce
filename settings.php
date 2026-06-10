<?php
// settings.php
require_once 'config/db.php';
require_once 'includes/auth.php';

require_login('login.php?redirect=settings.php');

$user_id = intval($_SESSION['user_id']);
$success_msg = isset($_GET['success']) ? 'Settings updated successfully.' : '';
$error_msg = '';

// Handle Settings Update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accent = trim($_POST['accent'] ?? '#0ea5e9');
    $navy   = trim($_POST['navy'] ?? '#0f2d56');

    // Simple validation of hex colors
    if (!preg_match('/^#[a-fA-F0-9]{6}$/', $accent) || !preg_match('/^#[a-fA-F0-9]{6}$/', $navy)) {
        $error_msg = 'Invalid color selection format.';
    } else {
        $accent_esc = mysqli_real_escape_string($conn, $accent);
        $navy_esc   = mysqli_real_escape_string($conn, $navy);

        // Check if settings exist
        $check_sql = "SELECT id FROM user_settings WHERE user_id = $user_id LIMIT 1";
        $check_result = mysqli_query($conn, $check_sql);

        if ($check_result && mysqli_num_rows($check_result) > 0) {
            $save_sql = "UPDATE user_settings SET accent = '$accent_esc', navy = '$navy_esc' WHERE user_id = $user_id";
        } else {
            $save_sql = "INSERT INTO user_settings (user_id, accent, navy) VALUES ($user_id, '$accent_esc', '$navy_esc')";
        }

        if (mysqli_query($conn, $save_sql)) {
            // Update session so header registers it instantly
            $_SESSION['theme_accent'] = $accent;
            $_SESSION['theme_navy'] = $navy;
            
            header('Location: settings.php?success=1');
            exit();
        } else {
            $error_msg = 'Failed to save settings to the database.';
        }
    }
}

// Fetch current setting value
$current_accent = $_SESSION['theme_accent'] ?? '#0ea5e9';
$current_navy   = $_SESSION['theme_navy']   ?? '#0f2d56';

$page_title = 'UI Settings';
$page_css   = 'pages/settings/settings.css';
$page_js    = 'pages/settings/settings.js';
include 'includes/header.php';
?>

<div class="settings-layout">
    <h1>UI Settings</h1>

    <?php if ($success_msg): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($success_msg); ?></div>
    <?php endif; ?>

    <?php if ($error_msg): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error_msg); ?></div>
    <?php endif; ?>

    <div class="settings-panel">
        <h3>Theme Color Customisation</h3>
        
        <form id="settingsForm" method="POST" action="settings.php">
            <div class="theme-options">
                <p style="margin-bottom: 1rem; color: var(--text-muted); font-size: 0.95rem;">
                    Select one of our preset UI themes or pick your own custom accent and navigation backgrounds.
                </p>

                <!-- Presets Grid -->
                <div class="presets-grid">
                    <button type="button" class="preset-card <?php echo ($current_accent === '#0ea5e9' && $current_navy === '#0f2d56') ? 'active' : ''; ?>" data-accent="#0ea5e9" data-navy="#0f2d56">
                        <strong>Default Sky</strong>
                        <div class="color-preview-dots">
                            <span class="color-dot" style="background-color: #0ea5e9;"></span>
                            <span class="color-dot" style="background-color: #0f2d56;"></span>
                        </div>
                    </button>

                    <button type="button" class="preset-card <?php echo ($current_accent === '#0d9488' && $current_navy === '#1e1b4b') ? 'active' : ''; ?>" data-accent="#0d9488" data-navy="#1e1b4b">
                        <strong>Ocean Teal</strong>
                        <div class="color-preview-dots">
                            <span class="color-dot" style="background-color: #0d9488;"></span>
                            <span class="color-dot" style="background-color: #1e1b4b;"></span>
                        </div>
                    </button>

                    <button type="button" class="preset-card <?php echo ($current_accent === '#3b82f6' && $current_navy === '#1e293b') ? 'active' : ''; ?>" data-accent="#3b82f6" data-navy="#1e293b">
                        <strong>Royal Slate</strong>
                        <div class="color-preview-dots">
                            <span class="color-dot" style="background-color: #3b82f6;"></span>
                            <span class="color-dot" style="background-color: #1e293b;"></span>
                        </div>
                    </button>

                    <button type="button" class="preset-card <?php echo ($current_accent === '#6366f1' && $current_navy === '#0f172a') ? 'active' : ''; ?>" data-accent="#6366f1" data-navy="#0f172a">
                        <strong>Indigo Night</strong>
                        <div class="color-preview-dots">
                            <span class="color-dot" style="background-color: #6366f1;"></span>
                            <span class="color-dot" style="background-color: #0f172a;"></span>
                        </div>
                    </button>
                </div>

                <!-- Custom Pickers Section -->
                <div class="custom-picker-section">
                    <h4 style="font-size: 1rem; font-weight: 600; margin-bottom: 1rem; color: var(--primary-navy);">Custom Colors</h4>
                    <div class="pickers-row">
                        <div class="picker-group">
                            <label for="accent_picker">Accent Color</label>
                            <input type="color" id="accent_picker" name="accent" class="color-picker-input" value="<?php echo htmlspecialchars($current_accent); ?>">
                        </div>

                        <div class="picker-group">
                            <label for="navy_picker">Navigation BG</label>
                            <input type="color" id="navy_picker" name="navy" class="color-picker-input" value="<?php echo htmlspecialchars($current_navy); ?>">
                        </div>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-primary" style="padding: 0.75rem 2rem;">Save Changes</button>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
