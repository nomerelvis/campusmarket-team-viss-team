<?php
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

    <form id="register-form" class="register-form" novalidate>
      <div class="form-field">
        <label for="name">Full name</label>
        <input id="name" name="name" type="text" autocomplete="name" aria-describedby="name-error">
        <p class="field-error" id="name-error" aria-live="polite"></p>
      </div>
      <div class="form-field">
        <label for="email">Email address</label>
        <input id="email" name="email" type="text" inputmode="email" autocomplete="email" aria-describedby="email-error">
        <p class="field-error" id="email-error" aria-live="polite"></p>
      </div>
      <div class="form-field">
        <label for="password">Password</label>
        <input id="password" name="password" type="password" autocomplete="new-password" aria-describedby="password-error">
        <p class="field-error" id="password-error" aria-live="polite"></p>
      </div>
      <div class="form-field">
    <label for="confirmPassword">Confirm Password</label>
    <input id="confirmPassword" name="confirmPassword" type="password" autocomplete="new-password" aria-describedby="confirmPassword-error">
    <p class="field-error" id="confirmPassword-error" aria-live="polite"></p>
  </div>
      <div class="form-field">
        <label for="phone">Phone number</label>
        <input id="phone" name="phone" type="text" inputmode="numeric" autocomplete="tel" aria-describedby="phone-error">
        <p class="field-error" id="phone-error" aria-live="polite"></p>
      </div>
      <button class="btn" type="submit">Create account</button>
      <p class="success-banner" id="register-success" aria-live="polite">Your account form was submitted successfully.</p>
    </form>
  </main>

<?php require __DIR__ . '/../backend/includes/footer.php'; ?>