<?php

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/csrf.php';

// Logout should only be accepted from a submitted form.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed.');
}

// Reject logout attempts that do not contain a valid CSRF token.
if (!validateCsrfToken()) {
    http_response_code(403);
    exit('Invalid security token. Please refresh the page and try again.');
}

// Clear all session data.
$_SESSION = [];

// Remove the session cookie when the application uses cookie-based sessions.
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();

    setcookie(session_name(), '', [
        'expires' => time() - 42000,
        'path' => $params['path'],
        'domain' => $params['domain'],
        'secure' => $params['secure'],
        'httponly' => $params['httponly'],
        'samesite' => $params['samesite']
    ]);
}

// Destroy the server-side session and return the user to login.
session_destroy();

header('Location: /LocalFix/login.php');
exit;
