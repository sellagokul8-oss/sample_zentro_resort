<?php
require_once __DIR__ . '/includes/function.php';
$page_title = 'Reset Password — ' . APP_NAME;
$msg = $err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_verify($_POST['csrf_token'] ?? '')) {
    $email = clean($_POST['email'] ?? '');
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $err = 'Please enter a valid email address.';
    } else {
        try {
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email=? AND status='active' LIMIT 1");
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                $token   = bin2hex(random_bytes(32));
                $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));
                $pdo->prepare("UPDATE users SET reset_token=?,reset_expires=? WHERE email=?")
                    ->execute([$token, $expires, $email]);
                // In production: send email with reset link
                $reset_url = APP_URL . '/reset-password.php?token=' . $token;
                // mail($email, 'Password Reset', "Click here to reset: $reset_url");
            }
            // Always show success to prevent email enumeration
            $msg = 'If an account exists with that email, a password reset link has been sent.';
        } catch (Throwable $e) {
            $msg = 'If an account exists with that email, a password reset link has been sent.';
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
        <h2>Forgot Password</h2>
        <p class="text-soft">Enter your email address and we'll send you a reset link.</p>
      </div>

      <?php if ($msg): ?><div class="alert alert-success"><?= e($msg) ?></div><?php endif; ?>
      <?php if ($err):  ?><div class="alert alert-danger"><?= e($err) ?></div><?php endif; ?>

      <?php if (!$msg): ?>
      <form method="POST">
        <?= csrf_field() ?>
        <div class="mb-4">
          <label class="form-label">Email Address</label>
          <input type="email" name="email" class="form-control" required autocomplete="email">
        </div>
        <button type="submit" class="btn-gold w-100 justify-content-center">Send Reset Link</button>
      </form>
      <?php endif; ?>

      <p class="text-center text-soft mt-4 mb-0">
        <a href="<?= e(APP_URL) ?>/login.php" style="color:var(--z-gold)">← Back to Login</a>
      </p>
    </div>
  </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
