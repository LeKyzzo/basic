<?php
// Very simple helpers – no security hardening here
function start_session() {
    if (session_status() === PHP_SESSION_NONE) {
        $isSecure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
        session_set_cookie_params([
            'httponly' => true,
            'secure'   => $isSecure,
            'samesite' => 'Strict',
        ]);
        session_start();
    }
}

function get_csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf_token($token) {
    if (!isset($_SESSION['csrf_token'])) {
        return false;
    }
    return is_string($token) && hash_equals($_SESSION['csrf_token'], $token);
}

// Dummy user store (username => password hash)
// In real life youd query a DB and use password_hash()
$USERS = [
    'alice' => password_hash('alice123', PASSWORD_DEFAULT),
    'bob'   => password_hash('bob456',   PASSWORD_DEFAULT),
];
?>