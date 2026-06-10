<?php
// ─────────────────────────────────────────────
//  ElectroMart — Centralised Auth Helper
// ─────────────────────────────────────────────
require_once __DIR__ . '/../config/env.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Generate a simple HMAC-signed token and store in session.
 */
function generate_token(int $user_id): string {
    $payload = json_encode([
        'uid' => $user_id,
        'iat' => time(),
        'exp' => time() + JWT_TTL,
    ]);
    $b64 = base64_encode($payload);
    $sig = hash_hmac(JWT_ALGO, $b64, JWT_SECRET);
    $token = $b64 . '.' . $sig;
    $_SESSION['token'] = $token;
    return $token;
}

/**
 * Verify the token stored in session. Returns payload array or false.
 */
function verify_token(): array|false {
    if (empty($_SESSION['token'])) return false;
    [$b64, $sig] = array_pad(explode('.', $_SESSION['token'], 2), 2, '');
    $expected = hash_hmac(JWT_ALGO, $b64, JWT_SECRET);
    if (!hash_equals($expected, $sig)) return false;
    $payload = json_decode(base64_decode($b64), true);
    if (!$payload || $payload['exp'] < time()) return false;
    return $payload;
}

/**
 * Require the user to be logged in. Redirect to login if not.
 */
function require_login(string $redirect = 'login.php'): void {
    if (!isset($_SESSION['user_id']) || !verify_token()) {
        header('Location: ' . APP_URL . '/' . $redirect);
        exit();
    }
}

/**
 * Check if user is logged in (non-fatal).
 */
function is_logged_in(): bool {
    return isset($_SESSION['user_id']) && verify_token() !== false;
}
