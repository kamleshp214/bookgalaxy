<?php
// register.php — User Registration

$pageTitle = 'Register';
require_once 'includes/functions.php';
startSession();

// Redirect if already logged in
if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit;
}

$errors   = [];
$formData = ['full_name' => '', 'email' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();

    $fullName        = trim($_POST['full_name']        ?? '');
    $email           = trim($_POST['email']            ?? '');
    $password        = $_POST['password']              ?? '';
    $confirmPassword = $_POST['confirm_password']      ?? '';

    // Preserve typed values
    $formData['full_name'] = $fullName;
    $formData['email']     = $email;

    // Validation
    if (strlen($fullName) < 2) {
        $errors[] = 'Full name must be at least 2 characters.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }
    if (strlen($password) < 8) {
        $errors[] = 'Password must be at least 8 characters.';
    }
    if ($password !== $confirmPassword) {
        $errors[] = 'Passwords do not match.';
    }

    if (empty($errors)) {
        if (emailExists($email)) {
            $errors[] = 'An account with this email already exists.';
        } else {
            if (registerUser($fullName, $email, $password)) {
                setFlash('success', 'Account created! You can now log in.');
                header('Location: login.php');
                exit;
            } else {
                $errors[] = 'Registration failed. Please try again.';
            }
        }
    }
}

require_once 'includes/header.php';
?>

<main>
  <div class="auth-wrapper">
    <div class="container py-5">
      <div class="auth-card">

        <h2>Create Account</h2>
        <p class="subtitle">Join Book Galaxy — it's completely free.</p>

        <?php if (!empty($errors)): ?>
          <div class="alert alert-danger">
            <ul class="mb-0 ps-3">
              <?php foreach ($errors as $err): ?>
                <li><?= e($err) ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php endif; ?>

        <form method="POST" action="register.php" novalidate>
          <?= csrfField() ?>

          <div class="mb-3">
            <label class="form-label" for="full_name">Full Name</label>
            <input type="text" id="full_name" name="full_name"
                   class="form-control-glass"
                   value="<?= e($formData['full_name']) ?>"
                   placeholder="Your full name"
                   required autocomplete="name">
          </div>

          <div class="mb-3">
            <label class="form-label" for="email">Email Address</label>
            <input type="email" id="email" name="email"
                   class="form-control-glass"
                   value="<?= e($formData['email']) ?>"
                   placeholder="you@example.com"
                   required autocomplete="email">
          </div>

          <div class="mb-3">
            <label class="form-label" for="password">Password</label>
            <input type="password" id="password" name="password"
                   class="form-control-glass"
                   placeholder="Minimum 8 characters"
                   required autocomplete="new-password">
          </div>

          <div class="mb-4">
            <label class="form-label" for="confirm_password">Confirm Password</label>
            <input type="password" id="confirm_password" name="confirm_password"
                   class="form-control-glass"
                   placeholder="Repeat your password"
                   required autocomplete="new-password">
          </div>

          <button type="submit" class="btn-gold w-100" style="border-radius:10px; padding:0.75rem;">
            Create My Account
          </button>

        </form>

        <p class="text-center mt-3" style="font-size:0.92rem; color: var(--text-muted);">
          Already have an account?
          <a href="login.php" style="color: var(--gold-dark); font-weight:600;">Log in here</a>
        </p>

      </div>
    </div>
  </div>
</main>

<?php require_once 'includes/footer.php'; ?>
