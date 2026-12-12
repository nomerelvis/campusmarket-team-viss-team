<?php
// Greets the visitor by first name. The name comes from the address, so it is printed safely.

$fullName = trim($_GET['name'] ?? '');

if ($fullName === '') {
    $firstName = 'friend';
} else {
    $parts = preg_split('/\s+/', $fullName);
    $firstName = $parts[0];
}

// Task A: set the page title, then load the shared header.
$pageTitle = 'Welcome';
require __DIR__ . '/../backend/includes/header.php';
?>

  <main class="register-main">
    <section class="register-intro">
      <p class="eyebrow">Registration received</p>
      <h1>Welcome, <?= htmlspecialchars($firstName) ?>!</h1>
      <p>Thanks for joining the campus community.</p>
      <p><a class="btn" href="catalog.php">Browse the catalog</a></p>
    </section>
  </main>

<?php require __DIR__ . '/../backend/includes/footer.php'; ?>