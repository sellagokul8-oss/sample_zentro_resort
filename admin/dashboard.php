<?php
$page_title = 'Dashboard';
require_once __DIR__ . '/layout.php';

// KPI data
try {
    $total_bookings = $pdo->query("SELECT COUNT(*) FROM bookings")->fetchColumn();
    $pending        = $pdo->query("SELECT COUNT(*) FROM bookings WHERE status='pending'")->fetchColumn();
    $revenue        = $pdo->query("SELECT COALESCE(SUM(total_amount),0) FROM bookings WHERE status='confirmed'")->fetchColumn();
    $total_users    = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
    $recent_bookings= $pdo->query("SELECT b.*, r.name AS room_name FROM bookings b LEFT JOIN rooms r ON r.id=b.room_id ORDER BY b.id DESC LIMIT 8")->fetchAll();
} catch (Throwable $e) {
    $total_bookings = $pending = $total_users = 0;
    $revenue = 0;
    $recent_bookings = [];
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
  <h2 class="mb-0" style="font-family:'Cormorant Garamond',serif">Dashboard</h2>
  <a href="<?= e(APP_URL) ?>/bookings.php" class="btn-gold" target="_blank">
    <i class="fa-solid fa-plus me-1"></i> New Booking
  </a>
</div>

<!-- KPI cards -->
<div class="row g-3 mb-4">
  <?php $kpis = [
    ['label'=>'Total Bookings','value'=>number_format($total_bookings),'icon'=>'fa-calendar-check','color'=>'#2f5d50'],
    ['label'=>'Pending Confirmations','value'=>number_format($pending),'icon'=>'fa-clock','color'=>'#a17000'],
    ['label'=>'Total Revenue','value'=>'₹'.number_format($revenue),'icon'=>'fa-indian-rupee-sign','color'=>'#b4894a'],
    ['label'=>'Registered Users','value'=>number_format($total_users),'icon'=>'fa-users','color'=>'#2b5a86'],
  ]; ?>
  <?php foreach ($kpis as $k): ?>
  <div class="col-sm-6 col-xl-3">
    <div class="kpi-card d-flex align-items-center gap-3">
      <div style="width:52px;height:52px;background:<?= $k['color'] ?>1a;border-radius:12px;display:grid;place-items:center;flex-shrink:0">
        <i class="fa-solid <?= $k['icon'] ?>" style="color:<?= $k['color'] ?>;font-size:1.2rem"></i>
      </div>
      <div>
        <div class="num"><?= $k['value'] ?></div>
        <div class="lbl"><?= $k['label'] ?></div>
      </div>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<!-- Recent bookings table -->
<div class="table-soft">
  <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
    <h5 class="mb-0">Recent Bookings</h5>
    <a href="bookings.php" class="small" style="color:var(--z-gold)">View all →</a>
  </div>
  <div class="table-responsive">
    <table class="table table-hover mb-0">
      <thead>
        <tr>
          <th>Code</th><th>Guest</th><th>Room</th><th>Dates</th><th>Amount</th><th>Status</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($recent_bookings): ?>
          <?php foreach ($recent_bookings as $b): ?>
          <tr>
            <td><code><?= e($b['booking_code']) ?></code></td>
            <td>
              <div class="fw-semibold"><?= e($b['guest_name']) ?></div>
              <div class="small text-muted"><?= e($b['guest_email']) ?></div>
            </td>
            <td><?= e($b['room_name'] ?? '—') ?></td>
            <td class="small"><?= fmt_date($b['check_in']) ?> → <?= fmt_date($b['check_out']) ?></td>
            <td><?= money($b['total_amount']) ?></td>
            <td>
              <?php $badges = ['confirmed'=>'bg-soft-success','pending'=>'bg-soft-warn','cancelled'=>'bg-soft-danger','rejected'=>'bg-soft-danger']; ?>
              <span class="badge-soft <?= $badges[$b['status']]??'bg-soft-info' ?>">
                <?= ucfirst($b['status']) ?>
              </span>
            </td>
          </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr><td colspan="6" class="text-center text-muted py-4">No bookings yet.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include __DIR__ . '/footer.php'; ?>
