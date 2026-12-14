<?php
// Task A: the authentication core.

require_once __DIR__ . '/users.php';

define('IDLE_LIMIT', 30 * 60);   // 30 minutes of inactivity

/**
 * Start the user's session with safe cookie settings, and end it if it has been idle too long.
 *
 * @return void
 */
function startSession()
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');

    ini_set('session.use_strict_mode', '1');   // refuse session ids the server did not create
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => $https,     // Secure flag whenever the site is on HTTPS
        'httponly' => true,       // JavaScript cannot read the cookie
        'samesite' => 'Lax',      // not sent on cross-site POSTs
    ]);
    session_start();

    // Idle timeout: only for logged-in sessions.
    if (isset($_SESSION['user_id']) && isset($_SESSION['last_activity'])
        && time() - $_SESSION['last_activity'] > IDLE_LIMIT) {
        destroySession();
        session_start();                       // brand new empty session
        $_SESSION['flash'] = 'You were logged out after 30 minutes of inactivity. Please log in again.';
    }
    $_SESSION['last_activity'] = time();
}

/**
 * Completely end the current session (data, cookie, server file).
 * Extra helper, used by the idle timeout.
 *
 * @return void
 */
function destroySession()
{
    $_SESSION = [];
    $p = session_get_cookie_params();
    setcookie(session_name(), '', [
        'expires'  => time() - 42000,
        'path'     => $p['path'],
        'domain'   => $p['domain'],
        'secure'   => $p['secure'],
        'httponly' => $p['httponly'],
        'samesite' => 'Lax',
    ]);
    session_destroy();
}

/**
 * Check whether a user is logged in.
 *
 * @return bool True if a user is logged in; otherwise false.
 */
function isLoggedIn()
{
    startSession();
    return !empty($_SESSION['user_id']);
}

/**
 * Get the currently logged-in user's record (without the password hash).
 *
 * @return array|null The associative user record, or null if no user is logged in.
 */
function currentUser()
{
    if (!isLoggedIn()) {
        return null;
    }
    foreach (loadUsers() as $user) {
        if (($user['id'] ?? '') === $_SESSION['user_id']) {
            unset($user['password_hash']);
            return $user;
        }
    }
    return null;
}

/**
 * Enforce that the current request is made by a logged-in user.
 * Not logged in: remember the page asked for, go to login.php.
 *
 * @return void
 */
function requireLogin()
{
    if (!isLoggedIn()) {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET') {
            $_SESSION['return_to'] = $_SERVER['REQUEST_URI'];
        }
        header('Location: login.php');
        exit;                                   // stop: nothing below may run
    }
    // Private pages must not be kept by the browser (so Back after logout shows nothing).
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('Pragma: no-cache');
}

/**
 * Enforce that the current user has the specified role. Wrong role gives a 403 page.
 *
 * @param string $role The required role name.
 * @return void
 */
function requireRole($role)
{
    requireLogin();
    $user = currentUser();
    if ($user === null || ($user['role'] ?? '') !== $role) {
        http_response_code(403);
        $pageTitle = '403 Forbidden';
        require __DIR__ . '/header.php';
        echo '<main class="register-main"><section class="register-intro">'
           . '<p class="eyebrow">Error 403</p><h1>Forbidden</h1>'
           . '<p>You do not have permission to view this page.</p>'
           . '<p><a class="btn" href="dashboard.php">Back to my dashboard</a></p>'
           . '</section></main>';
        require __DIR__ . '/footer.php';
        exit;
    }
}