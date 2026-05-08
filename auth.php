<?php
// SECURED: auth.php
if (session_status() === PHP_SESSION_NONE) {
    // SECURED: Strict session cookie settings
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => true,        // HTTPS only
        'httponly' => true,        // No JS access
        'samesite' => 'Strict'
    ]);
    session_start();
}

// SECURED: Regenerate session ID on first load (session fixation prevention)
if (!isset($_SESSION['initiated'])) {
    session_regenerate_id(true);
    $_SESSION['initiated'] = true;
    $_SESSION['created_at'] = time();
}

// SECURED: Session timeout (30 minutes)
define('SESSION_TIMEOUT', 1800);
if (isset($_SESSION['created_at']) && (time() - $_SESSION['created_at']) > SESSION_TIMEOUT) {
    session_unset();
    session_destroy();
    header("Location: login.php?timeout=1");
    exit();
}

function requireLogin() {
    if (!isset($_SESSION['user_id']) || !isset($_SESSION['user'])) {
        header("Location: login.php");
        exit();
    }
}

function requireRole($role) {
    requireLogin();
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== $role) {
        // SECURED: Don't redirect to login — show 403 to avoid role enumeration
        http_response_code(403);
        die("Access denied.");
    }
}

// SECURED: CSRF token generation
function generateCSRF() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// SECURED: CSRF verification using timing-safe comparison
function verifyCSRF($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// SECURED: Sanitize output
function e($str) {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}
?>