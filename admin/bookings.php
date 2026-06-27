<?php
$page_title = 'Bookings';
require_once __DIR__ . '/layout.php';

// Handle status updates
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_verify($_POST['csrf_token'] ?? '')) {
    $id     = (int)($_POST['booking_id'] ?? 0);
    $status = clean($_POST['status'] ?? '');
    $allowed = ['confirmed','pending','cancelled','rejected','checked_in','checked_out'];
    if ($id && in_array($status, $allowed)) {
        $pdo->prepare("UPDATE bookings SET status=? WHERE id=?")->execute([$status, $id]);
    }
}

$search  = clean($_GET['q']      ?? '');
$fstatus = clean($_GET['status'] ?? '');
$page    = max(1, (int)($_GET['page'] ?? 1));
$limit   = 20;
$offset  = ($page - 1) * $limit;

$where = []; $params = [];
if ($search) { $where[] = "(b.booking_code LIKE ? OR b.guest_name LIKE ? OR b.guest_email LIKE ?)"; $s="%$search%"; $params=array_merge($params,[$s,$s,$s]); }
if ($fstatus) { $where[] = "b.status = ?"; $params[] = $fstatus; }
$where_sql = $where ? 'WHERE '.implode(' AND ',$where) : '';

try {
    $total = $pdo->prepare("SELECT COUNT(*) FROM bookings b $where_sql");
    $total->execute($params);
    $total_count = $total->fetchColumn();

    $stmt = $pdo->prepare("SELECT b.*, r.name AS room_name FROM bookings b LEFT JOIN rooms r ON r.id=b.room_id $where_sql ORDER BY b.id DESC LIMIT $limit OFFSET $offset");
    $stmt->execute($params);
    $bookings = $stmt->fetchAll();
} catch (Throwable $e) { $bookings = []; $total_count = 0; }
$pages = ceil($total_count / $limit);
?>

<div class="d-flex justify-content-between align-items-center mb-4">
  <h2 class="mb-0" style="font-family:'Cormorant Garamond',serif">Bookings</h2>
</div>

<!-- Filters -->
<form method="GET" class="row g-2 mb-4">
  <div class="col-auto flex-grow-1">
    <input type="text" name="q" class="form-control" placeholder="Search by code, name or email…"
           value="<?= e($search) ?>">
  </div>
  <div class="col-auto">
    <select name="status" class="form-control">
      <option value="">All Statuses</option>
      <?php foreach (['pending','confirmed','cancelled','rejected','checked_in','checked_out'] as $s): ?>
        <option value="<?= $s ?>" <?= $fstatus===$s?'selected':'' ?>><?= ucfirst(str_replace('_',' ',$s)) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="col-auto">
    <button class="btn-gold">Filter</button>
  </div>
</form>

<div class="table-soft">
  <div class="table-responsive">
    <table class="table table-hover mb-0">
      <thead>
        <tr><th>Code</th><th>Guest</th><th>Room</th><th>Dates</th><th>Nights</th><th>Amount</th><th>Status</th><th>Actions</th></tr>
      </thead>
      <tbody>
        <?php if ($bookings): ?>
          <?php foreach ($bookings as $b): ?>
          <?php $badges=['confirmed'=>'bg-soft-success','pending'=>'bg-soft-warn','cancelled'=>'bg-soft-danger','rejected'=>'bg-soft-danger','checked_in'=>'bg-soft-info','checked_out'=>'bg-soft-success']; ?>
          <tr>
            <td><code><?= e($b['booking_code']) ?></code></td>
            <td>
              <div class="fw-semibold"><?= e($b['guest_name']) ?></div>
              <div class="small text-muted"><?= e($b['guest_email']) ?></div>
            </td>
            <td class="small"><?= e($b['room_name'] ?? '—') ?></td>
            <td class="small"><?= fmt_date($b['check_in']) ?><br><?= fmt_date($b['check_out']) ?></td>
            <td class="text-center"><?= (int)$b['nights'] ?></td>
            <td><?= money($b['total_amount']) ?></td>
            <td><span class="badge-soft <?= $badges[$b['status']]??'bg-soft-info' ?>"><?= ucfirst(str_replace('_',' ',$b['status'])) ?></span></td>
            <td>
              <form method="POST" class="d-flex gap-1">
                <?= csrf_field() ?>
                <input type="hidden" name="booking_id" value="<?= $b['id'] ?>">
                <select name="status" class="form-control form-control-sm" style="width:130px">
                  <?php foreach (['pending','confirmed','cancelled','rejected','checked_in','checked_out'] as $s): ?>
                    <option value="<?= $s ?>" <?= $b['status']===$s?'selected':'' ?>><?= ucfirst(str_replace('_',' ',$s)) ?></option>
                  <?php endforeach; ?>
                </select>
                <button class="btn btn-sm btn-warning" type="submit">Save</button>
              </form>
            </td>
          </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr><td colspan="8" class="text-center text-muted py-4">No bookings found.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <?php if ($pages > 1): ?>
  <div class="p-3 border-top d-flex justify-content-between align-items-center">
    <small class="text-muted">Showing <?= $offset+1 ?>–<?= min($offset+$limit,$total_count) ?> of <?= $total_count ?></small>
    <nav><ul class="pagination pagination-sm mb-0">
      <?php for ($i=1;$i<=$pages;$i++): ?>
        <li class="page-item <?= $i===$page?'active':'' ?>">
          <a class="page-link" href="?page=<?= $i ?>&q=<?= e($search) ?>&status=<?= e($fstatus) ?>"><?= $i ?></a>
        </li>
      <?php endfor; ?>
    </ul></nav>
  </div>
  <?php endif; ?>
</div>

<?php include __DIR__ . '/footer.php'; ?>
