<?php
require_once __DIR__ . '/includes/function.php';
require_user();
$page_title = 'My Profile — ' . APP_NAME;
$user = current_user();
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_verify($_POST['csrf_token'] ?? '')) {
    $name  = clean($_POST['name']  ?? '');
    $phone = clean($_POST['phone'] ?? '');
    $country = clean($_POST['country'] ?? '');
    if ($name) {
        try {
            $pdo->prepare("UPDATE users SET name=?,phone=?,country=? WHERE id=?")
                ->execute([$name, $phone, $country, $user['id']]);
            $msg = 'Profile updated successfully.';
            // Refresh
            $stmt = $pdo->prepare("SELECT * FROM users WHERE id=?");
            $stmt->execute([$user['id']]);
            $user = $stmt->fetch();
        } catch (Throwable $e) {
            $msg = 'Update failed.';
        }
    }
}

try {
    $bookings = $pdo->prepare("SELECT b.*, r.name AS room_name FROM bookings b LEFT JOIN rooms r ON r.id=b.room_id WHERE b.guest_email=? ORDER BY b.id DESC");
    $bookings->execute([$user['email']]);
    $my_bookings = $bookings->fetchAll();
} catch (Throwable $e) { $my_bookings = []; }

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';
?>

<div class="page-head"
     style="background-image:url('https://images.unsplash.com/photo-1566073771259-6a8506099945?w=2000&q=80')">
  <p class="eyebrow">Member Area</p>
  <h1>My Profile</h1>
</div>

<section class="section">
  <div class="container-xxl">
    <div class="row g-5">
      <!-- Profile edit -->
      <div class="col-lg-4" data-aos="fade-right">
        <div class="auth-card" style="max-width:100%">
          <div class="text-center mb-4">
            <div style="width:80px;height:80px;background:var(--z-gold-light);border-radius:50%;display:grid;place-items:center;margin:0 auto">
              <i class="fa-solid fa-user" style="font-size:2rem;color:var(--z-gold)"></i>
            </div>
            <h3 class="mt-3 mb-0"><?= e($user['name']) ?></h3>
            <p class="text-soft small"><?= e($user['email']) ?></p>
          </div>

          <?php if ($msg): ?><div class="alert alert-success"><?= e($msg) ?></div><?php endif; ?>

          <form method="POST">
            <?= csrf_field() ?>
            <div class="mb-3">
              <label class="form-label">Full Name</label>
              <input type="text" name="name" class="form-control" value="<?= e($user['name']) ?>" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Phone</label>
              <input type="tel" name="phone" class="form-control" value="<?= e($user['phone'] ?? '') ?>">
            </div>
            <div class="mb-3">
              <label class="form-label">Country</label>
              <input type="text" name="country" class="form-control" value="<?= e($user['country'] ?? '') ?>">
            </div>
            <button type="submit" class="btn-gold w-100 justify-content-center">Save Changes</button>
          </form>

          <hr>
          <a href="<?= e(APP_URL) ?>/login.php?logout=1" class="text-soft small"
             onclick="fetch('<?= e(APP_URL) ?>/api/logout.php');return true;">
            <i class="fa-solid fa-right-from-bracket me-1"></i>Logout
          </a>
        </div>
      </div>

      <!-- My Bookings -->
      <div class="col-lg-8" data-aos="fade-left">
        <h3 class="mb-4">My Bookings</h3>
        <?php if ($my_bookings): ?>
          <div class="d-flex flex-column gap-3">
            <?php foreach ($my_bookings as $b):
              $badges=['confirmed'=>'bg-soft-success','pending'=>'bg-soft-warn','cancelled'=>'bg-soft-danger','rejected'=>'bg-soft-danger'];
            ?>
            <div class="p-4 rounded border" style="background:var(--z-surface)">
              <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
                <div>
                  <code class="fw-bold" style="color:var(--z-gold)"><?= e($b['booking_code']) ?></code>
                  <h5 class="mb-0 mt-1"><?= e($b['room_name'] ?? 'Room') ?></h5>
                </div>
                <span class="badge-soft <?= $badges[$b['status']]??'bg-soft-info' ?>">
                  <?= ucfirst($b['status']) ?>
                </span>
              </div>
              <div class="d-flex gap-4 mt-3 small text-soft flex-wrap">
                <span><i class="fa-regular fa-calendar me-1"></i><?= fmt_date($b['check_in']) ?> → <?= fmt_date($b['check_out']) ?></span>
                <span><i class="fa-solid fa-moon me-1"></i><?= $b['nights'] ?> nights</span>
                <span><i class="fa-solid fa-indian-rupee-sign me-1"></i><?= money($b['total_amount']) ?></span>
              </div>
            </div>
            <?php endforeach; ?>
          </div>
        <?php else: ?>
          <div class="text-center py-5 text-soft">
            <i class="fa-solid fa-calendar-xmark" style="font-size:3rem;opacity:.3"></i>
            <p class="mt-3">You have no bookings yet.</p>
            <a href="<?= e(APP_URL) ?>/bookings.php" class="btn-gold">Book a Stay</a>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
