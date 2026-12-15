<?php
// Task C: logout.php - all four steps
require_once __DIR__ . '/includes/auth.php';

startSession();

// 1. Empty the session data
$_SESSION = [];

// 2. Delete the session cookie in the browser
if (ini_get('session.use_cookies')) {
    $p = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
}

// 3. Destroy the session on the server
session_destroy();

// 4. Redirect, and stop the script
header('Cache-Control: no-store, no-cache, must-revalidate');
header('Location: login.php');
exit;
