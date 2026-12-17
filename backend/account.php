
<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/profile-photo.php';

requireLogin();

$user = currentUser();
$messages = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $messages = handleProfilePhotoUpload($user);
    $user = currentUser();
}

$pageTitle = 'My Account';
require __DIR__ . '/includes/header.php';

$photo = $user['photo'] ?? '';

$hasPhoto = is_string($photo)
    && $photo !== ''
    && basename($photo) === $photo
    && in_array(
        strtolower(pathinfo($photo, PATHINFO_EXTENSION)),
        ['jpg', 'jpeg', 'png'],
        true
    );
?>

<main class="register-main">
  <section class="register-intro">
    <p class="eyebrow">Account details</p>

    <h1><?= htmlspecialchars($user['name'] ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></h1>

    <p>Email: <?= htmlspecialchars($user['email'] ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p>

    <?php if ($hasPhoto): ?>
      <img
        src="../frontend/uploads/<?= rawurlencode($photo) ?>"
        alt="Profile photo of <?= htmlspecialchars($user['name'] ?? 'user', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>"
        width="160"
        height="160"
        style="object-fit: cover; border-radius: 50%;"
      >
    <?php else: ?>
      <p>No profile photo uploaded yet.</p>
    <?php endif; ?>

    <?php foreach ($messages as $message): ?>
      <p role="status">
        <?= htmlspecialchars($message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
      </p>
    <?php endforeach; ?>

    <form method="post" action="account.php" enctype="multipart/form-data">
      <label for="profile_photo">
        Choose a profile photo (JPEG or PNG, maximum 2 MB)
      </label>

      <input
        type="file"
        id="profile_photo"
        name="profile_photo"
        accept="image/jpeg,image/png"
        required
      >

      <button type="submit">Upload photo</button>
    </form>
  </section>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
