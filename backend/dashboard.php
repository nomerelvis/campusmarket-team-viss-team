<?php
require_once __DIR__ . '/includes/auth.php';
requireLogin();
$user = currentUser();

$pageTitle = 'Dashboard';
require __DIR__ . '/includes/header.php';
?>

<main class="register-main">
  <section class="register-intro">
    <p class="eyebrow">Your campus marketplace</p>
    <h1>Welcome, <?= htmlspecialchars($user['name'] ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></h1>
    <p>You are signed in as <?= htmlspecialchars($user['email'] ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>.</p>
  </section>
  <p><a class="btn" href="account.php">View my account</a></p>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
