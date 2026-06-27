<?php
require_once __DIR__ . '/includes/function.php';
if (user_logged_in()) redirect(APP_URL . '/profile.php');

$page_title = 'Login — ' . APP_NAME;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request. Please try again.';
    } else {
        $email = clean($_POST['email'] ?? '');
        $pwd   = $_POST['password'] ?? '';

        if (!$email || !$pwd) {
            $error = 'Please enter your email and password.';
        } else {
            try {
                $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND status = 'active' LIMIT 1");
                $stmt->execute([$email]);
                $user = $stmt->fetch();
                if ($user && verify_password($pwd, $user['password'])) {
                    $_SESSION['user_id'] = $user['id'];
                    session_regenerate_id(true);
                    redirect(APP_URL . '/profile.php');
                } else {
                    $error = 'Invalid email or password.';
                }
            } catch (Throwable $e) {
                $error = 'Login failed. Please try again.';
            }
        }
    }
}

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';
?>

<div class="auth-page">
  <div class="container">
    <div class="auth-card" data-aos="fade-up">
      <div class="text-center mb-4">
        <a class="z-brand justify-content-center mb-3" href="<?= e(APP_URL) ?>/index.php">
          <span class="brand-mark" style="color:var(--z-ink);border-color:var(--z-ink)">Z</span>
          <span class="brand-word" style="color:var(--z-ink)">ZENTRO<small>RESORT</small></span>
        </a>
        <h2 class="mt-3">Welcome back</h2>
        <p class="text-soft">Sign in to manage your bookings</p>
      </div>

      <?php if ($error): ?>
        <div class="alert alert-danger mb-3"><?= e($error) ?></div>
      <?php endif; ?>

      <form method="POST" data-validate>
        <?= csrf_field() ?>
        <div class="mb-3">
          <label class="form-label">Email Address</label>
          <input type="email" name="email" class="form-control" required data-validate="email"
                 value="<?= e($_POST['email'] ?? '') ?>" autocomplete="email">
        </div>
        <div class="mb-3">
          <label class="form-label d-flex justify-content-between">
            Password
            <a href="<?= e(APP_URL) ?>/forgot-password.php" style="font-size:.8rem;color:var(--z-gold)">
              Forgot password?
            </a>
          </label>
          <input type="password" name="password" class="form-control" required data-validate="password"
                 autocomplete="current-password">
        </div>
        <button type="submit" class="btn-gold w-100 justify-content-center mt-2">
          Sign In
        </button>
      </form>

      <p class="text-center text-soft mt-4 mb-0">
        Don't have an account?
        <a href="<?= e(APP_URL) ?>/register.php" style="color:var(--z-gold)">Create one</a>
      </p>
    </div>
  </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
