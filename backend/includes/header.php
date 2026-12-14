<?php
// Shared header for every page.
// Each page sets $pageTitle BEFORE it requires this file.
require_once __DIR__ . '/auth.php';
$currentUser = currentUser();
$isLoggedIn = is_array($currentUser);

// Fallback, so the <title> is never empty if a page forgets to set $pageTitle.
if (!isset($pageTitle)) {
  $pageTitle = 'Welcome';
}

$scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
$isBackendPage = strpos($scriptName, '/backend/') !== false;
$frontendPrefix = $isBackendPage ? '../frontend/' : '';
$backendPrefix = $isBackendPage ? '' : '../backend/';
$currentPage = basename($scriptName);
$theme = in_array($_COOKIE['site_theme'] ?? '', ['light', 'dark'], true)
  ? $_COOKIE['site_theme']
  : 'light';
$returnPath = $scriptName !== '' ? $scriptName : '/';
$assetPrefix = $isBackendPage ? '../frontend/' : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>UniStoreHub | <?= htmlspecialchars($pageTitle, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></title>
  <link rel="stylesheet" href="<?= $assetPrefix ?>styles.css">
  <link rel="icon" type="image/png" href="<?= $assetPrefix ?>favcon.png">
  <script src="<?= $assetPrefix ?>app.js" defer></script>
</head>
<body class="theme-<?= htmlspecialchars($theme, ENT_QUOTES, 'UTF-8') ?>">

  <header>
    <a href="<?= $frontendPrefix ?>index.php" class="logo">UniStoreHub</a>
    <nav aria-label="Main navigation">
      <ul>
        <li><a href="<?= $frontendPrefix ?>index.php"<?= $currentPage === 'index.php' ? ' class="active"' : '' ?>>Home</a></li>
        <?php if (!$isLoggedIn): ?>
          <li><a href="<?= $frontendPrefix ?>register.php"<?= $currentPage === 'register.php' ? ' class="active"' : '' ?>>Register</a></li>
        <?php endif; ?>
        <?php if ($isLoggedIn): ?>
          <li><a href="<?= $backendPrefix ?>dashboard.php"<?= $currentPage === 'dashboard.php' ? ' class="active"' : '' ?>>Dashboard</a></li>
        <?php else: ?>
          <li><a href="<?= $backendPrefix ?>login.php"<?= $currentPage === 'login.php' ? ' class="active"' : '' ?>>Login</a></li>
        <?php endif; ?>
        <li><a href="<?= $frontendPrefix ?>catalog.php"<?= $currentPage === 'catalog.php' ? ' class="active"' : '' ?>>Catalog</a></li>
        <li><a href="<?= $frontendPrefix ?>add-product.php"<?= in_array($currentPage, ['add-product.php', 'product-confirmation.php'], true) ? ' class="active"' : '' ?>>Add product</a></li>
        <?php if ($isLoggedIn): ?>
          <li><a href="<?= $backendPrefix ?>account.php"<?= $currentPage === 'account.php' ? ' class="active"' : '' ?>>My Account</a></li>
          <?php if (($currentUser['role'] ?? '') === 'admin'): ?>
            <li><a href="<?= $backendPrefix ?>admin.php"<?= $currentPage === 'admin.php' ? ' class="active"' : '' ?>>Admin</a></li>
          <?php endif; ?>
          <li><a href="<?= $backendPrefix ?>logout.php">Log out</a></li>
        <?php endif; ?>
      </ul>
    </nav>
    <form class="theme-choice" method="post" action="<?= $backendPrefix ?>theme.php">
      <label for="site-theme">Theme</label>
      <select id="site-theme" name="theme">
        <option value="light"<?= $theme === 'light' ? ' selected' : '' ?>>Light</option>
        <option value="dark"<?= $theme === 'dark' ? ' selected' : '' ?>>Dark</option>
      </select>
      <input type="hidden" name="return_to" value="<?= htmlspecialchars($returnPath, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
      <button type="submit">Apply</button>
    </form>
  </header>
