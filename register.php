<?php
require_once __DIR__ . '/includes/function.php';
if (user_logged_in()) redirect(APP_URL . '/profile.php');

$page_title = 'Register — ' . APP_NAME;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request.';
    } else {
        $name  = clean($_POST['name'] ?? '');
        $email = clean($_POST['email'] ?? '');
        $phone = clean($_POST['phone'] ?? '');
        $pwd   = $_POST['password'] ?? '';
        $conf  = $_POST['password_confirm'] ?? '';

        if (!$name || !$email || !$pwd) {
            $error = 'Please fill in all required fields.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Invalid email address.';
        } elseif (strlen($pwd) < 6) {
            $error = 'Password must be at least 6 characters.';
        } elseif ($pwd !== $conf) {
            $error = 'Passwords do not match.';
        } else {
            try {
                $check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
                $check->execute([$email]);
                if ($check->fetch()) {
                    $error = 'An account with this email already exists.';
                } else {
                    $ref_code = strtoupper(bin2hex(random_bytes(4)));
                    $stmt = $pdo->prepare("INSERT INTO users (name, email, phone, password, referral_code) VALUES (?,?,?,?,?)");
                    $stmt->execute([$name, $email, $phone, hash_password($pwd), $ref_code]);
                    $_SESSION['user_id'] = $pdo->lastInsertId();
                    session_regenerate_id(true);
                    redirect(APP_URL . '/profile.php');
                }
            } catch (Throwable $e) {
                $error = 'Registration failed. Please try again.';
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
        <h2 class="mt-3">Create an account</h2>
        <p class="text-soft">Join the ZENTRO family</p>
      </div>

      <?php if ($error): ?>
        <div class="alert alert-danger"><?= e($error) ?></div>
      <?php endif; ?>

      <form method="POST" data-validate>
        <?= csrf_field() ?>
        <div class="mb-3">
          <label class="form-label">Full Name *</label>
          <input type="text" name="name" class="form-control" required data-validate="required"
                 data-label="Name" value="<?= e($_POST['name'] ?? '') ?>" autocomplete="name">
        </div>
        <div class="mb-3">
          <label class="form-label">Email Address *</label>
          <input type="email" name="email" class="form-control" required data-validate="email"
                 value="<?= e($_POST['email'] ?? '') ?>" autocomplete="email">
        </div>
        <div class="mb-3">
          <label class="form-label">Phone Number</label>
          <input type="tel" name="phone" class="form-control" data-validate="phone"
                 value="<?= e($_POST['phone'] ?? '') ?>" autocomplete="tel">
        </div>
        <div class="mb-3">
          <label class="form-label">Password *</label>
          <input type="password" name="password" class="form-control" required
                 data-validate="password" autocomplete="new-password">
        </div>
        <div class="mb-3">
          <label class="form-label">Confirm Password *</label>
          <input type="password" name="password_confirm" class="form-control" required
                 autocomplete="new-password">
        </div>
        <button type="submit" class="btn-gold w-100 justify-content-center mt-2">
          Create Account
        </button>
      </form>

      <p class="text-center text-soft mt-4 mb-0">
        Already have an account?
        <a href="<?= e(APP_URL) ?>/login.php" style="color:var(--z-gold)">Sign in</a>
      </p>
    </div>
  </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
