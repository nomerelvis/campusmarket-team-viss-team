<?php
$allowedThemes = ['light', 'dark'];
$theme = $_POST['theme'] ?? '';
$returnTo = $_POST['return_to'] ?? '';

if (!is_string($theme) || !in_array($theme, $allowedThemes, true)) {
    http_response_code(400);
    exit('Invalid theme choice.');
}

$isSafeLocalPath = is_string($returnTo)
    && $returnTo !== ''
    && $returnTo[0] === '/'
    && strpos($returnTo, '//') !== 0
    && strpos($returnTo, '\\') === false
    && preg_match('/[\x00-\x1F]/', $returnTo) !== 1;
if (!$isSafeLocalPath) {
    $returnTo = '/';
}

$isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
setcookie('site_theme', $theme, [
    'expires' => time() + 60 * 60 * 24 * 365,
    'path' => '/',
    'secure' => $isHttps,
    'httponly' => true,
    'samesite' => 'Lax',
]);

header('Location: ' . $returnTo, true, 303);
exit;
