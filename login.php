<?php
// login.php — User Login

$pageTitle = 'Login';
require_once 'includes/functions.php';
startSession();

// Redirect if already logged in
if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
$emailValue = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();

    $email    = trim($_POST['email']    ?? '');
    $password = $_POST['password']      ?? '';
    $emailValue = $email;

    if (empty($email) || empty($password)) {
        $error = 'Please enter your email and password.';
    } else {
        $user = loginUser($email, $password);
        if ($user) {
            session_regenerate_id(true);
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            setFlash('success', 'Welcome back, ' . $user['full_name'] . '!');
            header('Location: dashboard.php');
            exit;
        } else {
            $error = 'Incorrect email or password. Please try again.';
        }
    }
}

require_once 'includes/header.php';
?>

<main>
  <div class="auth-wrapper">
    <div class="container py-5">
      <div class="auth-card">

        <h2>Welcome Back</h2>
        <p class="subtitle">Log in to continue your reading journey.</p>

        <?php renderFlash(); ?>

        <?php if ($error !== ''): ?>
          <div class="alert alert-danger"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="login.php" novalidate>
          <?= csrfField() ?>

          <div class="mb-3">
            <label class="form-label" for="email">Email Address</label>
            <input type="email" id="email" name="email"
                   class="form-control-glass"
                   value="<?= e($emailValue) ?>"
                   placeholder="you@example.com"
                   required autocomplete="email">
          </div>

          <div class="mb-4">
            <label class="form-label" for="password">Password</label>
            <input type="password" id="password" name="password"
                   class="form-control-glass"
                   placeholder="Your password"
                   required autocomplete="current-password">
          </div>

          <button type="submit" class="btn-gold w-100" style="border-radius:10px; padding:0.75rem;">
            Log In to Book Galaxy
          </button>

        </form>

        <p class="text-center mt-3" style="font-size:0.92rem; color: var(--text-muted);">
          Don't have an account?
          <a href="register.php" style="color: var(--gold-dark); font-weight:600;">Register here</a>
        </p>

      </div>
    </div>
  </div>
</main>

<?php require_once 'includes/footer.php'; ?>
