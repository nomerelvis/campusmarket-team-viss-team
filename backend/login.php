<?php
// Task C: login.php
require_once __DIR__ . '/includes/users.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/session_timeout.php';

startSession();
enforceIdleTimeout();

const MAX_ATTEMPTS = 5;
const LOCK_SECONDS = 30;

// Only allow redirects to a page on our own site.
function safeRedirectTarget($target) {
    if (!is_string($target) || $target === '') return null;
    if ($target[0] !== '/') return null;
    if (strpos($target, '//') === 0) return null;
    if (strpos($target, '\\') !== false) return null;
    if (preg_match('/[\x00-\x1F]/', $target)) return null;
    return $target;
}

if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit;
}

// Flash message: show once, then remove.
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $now = time();
    $lockedUntil = $_SESSION['locked_until'] ?? 0;

    if ($lockedUntil > $now) {
        $wait = $lockedUntil - $now;
        $error = "Too many failed attempts. Please wait $wait seconds and try again.";
    } else {
        if ($lockedUntil && $lockedUntil <= $now) {
            unset($_SESSION['locked_until']);
            $_SESSION['failed_attempts'] = 0;
        }

        $user = ($email !== '') ? findUserByEmail($email) : null;

        $dummyHash = '$2y$10$usesomesillystringforsalt.fAkEhAsHxxxxxxxxxxxxxxxxxxxxx';
        $hash = ($user && isset($user['password_hash'])) ? $user['password_hash'] : $dummyHash;
        $ok = password_verify($password, $hash) && $user;

        if ($ok) {
            session_regenerate_id(true);

            $_SESSION['failed_attempts'] = 0;
            unset($_SESSION['locked_until']);
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_role'] = $user['role'];
            $_SESSION['last_activity'] = time();

            $target = safeRedirectTarget($_SESSION['redirect_after_login'] ?? null);
            unset($_SESSION['redirect_after_login']);

            header('Location: ' . ($target ?? 'dashboard.php'));
            exit;
        }

        $_SESSION['failed_attempts'] = ($_SESSION['failed_attempts'] ?? 0) + 1;
        if ($_SESSION['failed_attempts'] >= MAX_ATTEMPTS) {
            $_SESSION['locked_until'] = time() + LOCK_SECONDS;
            $_SESSION['failed_attempts'] = 0;
            $error = 'Too many failed attempts. Please wait ' . LOCK_SECONDS . ' seconds and try again.';
        } else {
            $error = 'Invalid email or password.';
        }
    }
}

$pageTitle = 'Login';
require __DIR__ . '/includes/header.php';
?>
<main>
  <h1>Login</h1>

  <?php if ($flash): ?>
    <p class="flash"><?= htmlspecialchars($flash, ENT_QUOTES, 'UTF-8') ?></p>
  <?php endif; ?>

  <?php if ($error): ?>
    <p class="error" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
  <?php endif; ?>

  <form method="post" action="login.php" novalidate>
    <label for="email">Email</label>
    <input type="email" id="email" name="email" value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>" required>

    <label for="password">Password</label>
    <input type="password" id="password" name="password" required>

    <button type="submit">Log in</button>
  </form>

  <p>No account? <a href="register.php">Register here</a>.</p>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
