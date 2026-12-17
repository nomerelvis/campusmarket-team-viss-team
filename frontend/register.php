<?php
// Task B: registration. PHP checks everything on the server.
// This runs before any HTML so the session and the redirect can work.

require_once __DIR__ . '/../backend/includes/auth.php';   // startSession()
require_once __DIR__ . '/../backend/includes/users.php';  // findUserByEmail(), addUser()

startSession();
// Someone already logged in has no need to register.
if (isLoggedIn()) {
    header('Location: ../backend/dashboard.php');
    exit;
}

// Reads one posted field as a string. A crafted request such as name[]=x
// sends an array, which is treated as empty instead of crashing the page.
function postedText(string $key): string
{
    $value = $_POST[$key] ?? '';

    return is_string($value) ? $value : '';
}

$errors = [];
$name = '';
$email = '';
$terms = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim(postedText('name'));
    $email   = trim(postedText('email'));
    $pass    = postedText('password');          // not trimmed: spaces count
    $confirm = postedText('confirm_password');
    $terms   = isset($_POST['terms']);

    // Emails are compared and stored in lower case, so A@x.com and a@x.com match.
    $emailKey = strtolower($email);
    $duplicateMessage = 'An account with this email address already exists. Try logging in instead.';

    if ($name === '') {
        $errors[] = 'Please enter your name.';
    } elseif (strlen($name) < 2 || strlen($name) > 100) {
        $errors[] = 'Your name must be between 2 and 100 characters long.';
    } elseif (preg_match('//u', $name) !== 1) {
        $errors[] = 'Your name contains characters that cannot be read.';
    }

    if ($email === '') {
        $errors[] = 'Please enter your email address.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'The email address is not valid. It should look like name@example.com.';
    } elseif (findUserByEmail($emailKey) !== null) {
        $errors[] = $duplicateMessage;
    }

    if ($pass === '') {
        $errors[] = 'Please choose a password.';
    } elseif (strlen($pass) < 8) {
        $errors[] = 'The password must be at least 8 characters long.';
    } elseif (strlen($pass) > 72 || strpos($pass, "\0") !== false) {
        // password_hash (bcrypt) ignores everything after 72 bytes.
        $errors[] = 'The password must be no more than 72 characters and contain only normal characters.';
    }

    if ($confirm === '') {
        $errors[] = 'Please confirm your password.';
    } elseif ($pass !== $confirm) {
        $errors[] = 'The two passwords do not match.';
    }

    if (!$terms) {
        $errors[] = 'You must accept the terms to register.';
    }

    if ($errors === []) {
        try {
            // Only the hash is stored. The role is fixed here and never read from the form.
            $added = addUser([
                'id'            => bin2hex(random_bytes(16)),
                'name'          => $name,
                'email'         => $emailKey,
                'password_hash' => password_hash($pass, PASSWORD_DEFAULT),
                'role'          => 'user',
            ]);

            if ($added) {
                $_SESSION['flash'] = 'Your account has been created. You can now log in.';
                header('Location: ../backend/login.php', true, 303);
                exit;
            }

            // addUser() returns false for a duplicate email or a failed save.
            $errors[] = findUserByEmail($emailKey) !== null
                ? $duplicateMessage
                : 'We could not save your account. Please try again.';
        } catch (Exception $e) {
            error_log('Registration could not be saved: ' . $e->getMessage());
            $errors[] = 'We could not save your account. Please try again.';
        }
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
    </form>
  </main>

<?php require __DIR__ . '/../backend/includes/footer.php'; ?>