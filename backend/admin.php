<?php
require_once __DIR__ . '/includes/auth.php';
requireRole('admin');

$pageTitle = 'Admin';
require __DIR__ . '/includes/header.php';
?>

<main class="register-main">
  <section class="register-intro">
    <p class="eyebrow">Administration</p>
    <h1>Admin area</h1>
    <p>You are signed in with administrator access.</p>
  </section>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
