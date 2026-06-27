<?php
require_once __DIR__ . '/../includes/function.php';
if (admin_logged_in()) redirect(APP_URL . '/admin/dashboard.php');

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request.';
    } else {
        $email = clean($_POST['email'] ?? '');
        $pwd   = $_POST['password'] ?? '';
        try {
            $stmt = $pdo->prepare("SELECT * FROM admins WHERE email = ? LIMIT 1");
            $stmt->execute([$email]);
            $admin = $stmt->fetch();
            if ($admin && password_verify($pwd, $admin['password'])) {
                $_SESSION['admin_id']   = $admin['id'];
                $_SESSION['admin_role'] = $admin['role'];
                session_regenerate_id(true);
                redirect(APP_URL . '/admin/dashboard.php');
            } else {
                $error = 'Invalid credentials.';
            }
        } catch (Throwable $e) {
            $error = 'Login failed.';
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Admin Login — <?= APP_NAME ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500&family=Manrope:wght@400;600&display=swap" rel="stylesheet">
<style>
:root{--z-gold:#b4894a;--z-onyx:#0b0a08}
body{background:#f3eee2;font-family:'Manrope',sans-serif;min-height:100vh;display:flex;align-items:center}
.login-card{background:#fff;border-radius:14px;padding:3rem;max-width:420px;margin:auto;box-shadow:0 20px 60px -20px rgba(0,0,0,.15)}
.brand{font-family:'Cormorant Garamond',serif;font-size:1.8rem;letter-spacing:.2em;color:var(--z-onyx);text-align:center;margin-bottom:2rem}
.btn-login{background:linear-gradient(135deg,var(--z-gold),#8e6628);border:none;color:#fff;width:100%;padding:.9rem;border-radius:999px;font-weight:600;letter-spacing:.05em}
.form-control:focus{border-color:var(--z-gold);box-shadow:0 0 0 3px rgba(180,137,74,.15)}
</style>
</head>
<body>
<div class="container">
  <div class="login-card">
    <div class="brand">ZENTRO<br><small style="font-size:.6em;letter-spacing:.5em;opacity:.6;font-family:'Manrope',sans-serif">ADMIN PANEL</small></div>
    <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
    <form method="POST">
      <?= csrf_field() ?>
      <div class="mb-3">
        <label class="form-label fw-semibold">Email</label>
        <input type="email" name="email" class="form-control" required autocomplete="username" value="<?= e($_POST['email']??'') ?>">
      </div>
      <div class="mb-4">
        <label class="form-label fw-semibold">Password</label>
        <input type="password" name="password" class="form-control" required autocomplete="current-password">
      </div>
      <button type="submit" class="btn-login">Sign In to Admin</button>
    </form>
  </div>
</div>
</body>
</html>
