<?php
require_once __DIR__ . '/includes/auth.php';
requireLogin();
$user = currentUser();

$pageTitle = 'My Account';
require __DIR__ . '/includes/header.php';
?>

<main class="register-main">
  <section class="register-intro">
    <p class="eyebrow">Account details</p>
    <h1><?= htmlspecialchars($user['name'] ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></h1>
    <p>Email: <?= htmlspecialchars($user['email'] ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p>
  </section>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
