<?php
// Task D: registration form. PHP checks everything on the server.
// This runs before any HTML so the redirect below can work.

$errors = [];
$name = '';
$email = '';
$terms = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $pass    = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';
    $terms   = isset($_POST['terms']);

    if ($name === '') {
        $errors[] = 'Please enter your name.';
    }

    if ($email === '') {
        $errors[] = 'Please enter your email address.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'The email address is not valid. It should look like name@example.com.';
    }

    if ($pass === '') {
        $errors[] = 'Please choose a password.';
    } elseif (strlen($pass) < 8) {
        $errors[] = 'The password must be at least 8 characters long.';
    }

    if ($confirm === '') {
        $errors[] = 'Please confirm your password.';
    } elseif ($pass !== $confirm) {
        $errors[] = 'The two passwords do not match.';
    }

    if (!$terms) {
        $errors[] = 'You must accept the terms to register.';
    }

    // Success: redirect. The password is never stored, logged or passed on.
    if (empty($errors)) {
        header('Location: welcome.php?name=' . urlencode($name));
        exit;
    }
}

// Task A: set the page title, then load the shared header.
$pageTitle = 'Register';
require __DIR__ . '/../backend/includes/header.php';
?>

  <main class="register-main">
    <section class="register-intro">
      <p class="eyebrow">Join the campus community</p>
      <h1>Create your account</h1>
      <p>Register to buy and share useful finds with other students.</p>
    </section>

    <?php if (!empty($errors)): ?>
      <div class="form-errors" role="alert">
        <p>Please fix the following <?= count($errors) === 1 ? 'problem' : 'problems' ?>:</p>
        <ul>
          <?php foreach ($errors as $error): ?>
            <li><?= htmlspecialchars($error) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form id="register-form" class="register-form" method="post" action="register.php" novalidate>
      <div class="form-field">
        <label for="name">Full name</label>
        <input id="name" name="name" type="text" autocomplete="name" aria-describedby="name-error"
               value="<?= htmlspecialchars($name) ?>">
        <p class="field-error" id="name-error" aria-live="polite"></p>
      </div>
      <div class="form-field">
        <label for="email">Email address</label>
        <input id="email" name="email" type="text" inputmode="email" autocomplete="email" aria-describedby="email-error"
               value="<?= htmlspecialchars($email) ?>">
        <p class="field-error" id="email-error" aria-live="polite"></p>
      </div>
      <div class="form-field">
        <label for="password">Password</label>
        <input id="password" name="password" type="password" autocomplete="new-password" aria-describedby="password-error">
        <p class="field-error" id="password-error" aria-live="polite"></p>
      </div>
      <div class="form-field">
        <label for="confirm_password">Confirm password</label>
        <input id="confirm_password" name="confirm_password" type="password" autocomplete="new-password" aria-describedby="confirm_password-error">
        <p class="field-error" id="confirm_password-error" aria-live="polite"></p>
      </div>
      <div class="form-field">
        <label for="terms">
          <input id="terms" name="terms" type="checkbox" value="1" aria-describedby="terms-error"
                 <?= $terms ? 'checked' : '' ?>>
          I accept the terms
        </label>
        <p class="field-error" id="terms-error" aria-live="polite"></p>
      </div>
      <button class="btn" type="submit">Create account</button>
      <p class="success-banner" id="register-success" aria-live="polite">Your account form was submitted successfully.</p>
    </form>
  </main>

<?php require __DIR__ . '/../backend/includes/footer.php'; ?>