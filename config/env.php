<?php
// ─────────────────────────────────────────────
//  ElectroMart — Centralised Environment Config
// ─────────────────────────────────────────────

// Database
define('DB_HOST', '127.0.0.1');
define('DB_PORT', 3307);
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'smart_ecommerce');

// Application
define('APP_NAME', 'ElectroMart');
define('APP_URL',  'http://localhost/smart_ecommerce');

// JWT / Auth
define('JWT_SECRET', 'em_s3cr3t_k3y_2026_XkQ9pLmN');
define('JWT_ALGO',   'sha256');
define('JWT_TTL',    3600); // token lifetime in seconds
