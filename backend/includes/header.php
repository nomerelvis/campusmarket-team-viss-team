<?php
// Shared header for every page.
// Each page sets $pageTitle BEFORE it requires this file.

// Fallback, so the <title> is never empty if a page forgets to set $pageTitle.
if (!isset($pageTitle)) {
  $pageTitle = 'Welcome';
}

// The name of the file being viewed, for example "catalog.php".
// It is used to mark the matching menu link as active.
$currentPage = basename($_SERVER['SCRIPT_NAME']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>UniStoreHub | <?= htmlspecialchars($pageTitle) ?></title>
  <link rel="stylesheet" href="styles.css">
  <link rel="icon" type="image/png" href="favcon.png">
  <script src="app.js" defer></script>
</head>
<body>

  <header>
    <a href="index.php" class="logo">UniStoreHub</a>
    <nav aria-label="Main navigation">
      <ul>
        <li><a href="index.php"<?= $currentPage === 'index.php' ? ' class="active"' : '' ?>>Home</a></li>
        <li><a href="login.php"<?= $currentPage === 'login.php' ? ' class="active"' : '' ?>>Login</a></li>
        <li><a href="account.php"<?= $currentPage === 'account.php' ? ' class="active"' : '' ?>>My Account</a></li>

        <li><a href="catalog.php"<?= $currentPage === 'catalog.php' ? ' class="active"' : '' ?>>Catalog</a></li>
        <li><a href="add-product.php"<?= in_array($currentPage, ['add-product.php', 'product-confirmation.php'], true) ? ' class="active"' : '' ?>>Add product</a></li>
        <li><a href="register.php"<?= $currentPage === 'register.php' ? ' class="active"' : '' ?>>Register</a></li>
      </ul>
    </nav>
  </header>
