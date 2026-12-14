<?php
// Task C: ends a session idle for 30 minutes. Call right after startSession().
const IDLE_LIMIT = 1800; // 30 minutes

function enforceIdleTimeout() {
    if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > IDLE_LIMIT) {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();
        session_start();
        session_regenerate_id(true);
        $_SESSION['flash'] = 'You were logged out after 30 minutes of inactivity.';
        return;
    }
    if (isset($_SESSION['user_id'])) {
        $_SESSION['last_activity'] = time();
    }
}
