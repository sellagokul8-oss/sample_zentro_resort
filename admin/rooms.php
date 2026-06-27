<?php
$page_title = 'Rooms';
require_once __DIR__ . '/layout.php';

$msg = '';
// Handle add/edit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_verify($_POST['csrf_token'] ?? '')) {
    $action = $_POST['action'] ?? '';
    if ($action === 'save') {
        $id    = (int)($_POST['id'] ?? 0);
        $data  = [
            clean($_POST['category_id'] ?? ''),
            clean($_POST['name']        ?? ''),
            slugify(clean($_POST['name'] ?? '')),
            clean($_POST['short_desc']  ?? ''),
            clean($_POST['description'] ?? ''),
            (float)($_POST['price']         ?? 0),
            ($_POST['discount_price'] ?? '') !== '' ? (float)$_POST['discount_price'] : null,
            (int)($_POST['capacity_adults']   ?? 2),
            (int)($_POST['capacity_children'] ?? 1),
            clean($_POST['bed_type']    ?? 'King'),
            (int)($_POST['size_sqft']   ?? 400),
            (int)($_POST['total_rooms'] ?? 5),
            clean($_POST['status']      ?? 'active'),
        ];
        try {
            if ($id) {
                $pdo->prepare("UPDATE rooms SET category_id=?,name=?,slug=?,short_desc=?,description=?,price=?,discount_price=?,capacity_adults=?,capacity_children=?,bed_type=?,size_sqft=?,total_rooms=?,status=? WHERE id=?")->execute(array_merge($data,[$id]));
                $msg = 'Room updated.';
            } else {
                $pdo->prepare("INSERT INTO rooms (category_id,name,slug,short_desc,description,price,discount_price,capacity_adults,capacity_children,bed_type,size_sqft,total_rooms,status) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)")->execute($data);
                $msg = 'Room added.';
            }
        } catch (Throwable $e) { $msg = 'Error: '.$e->getMessage(); }
    } elseif ($action === 'delete') {
        $pdo->prepare("UPDATE rooms SET status='inactive' WHERE id=?")->execute([(int)$_POST['id']]);
        $msg = 'Room deactivated.';
    }
}

try {
    $rooms = $pdo->query("SELECT r.*,c.name AS cat FROM rooms r LEFT JOIN room_categories c ON c.id=r.category_id ORDER BY r.id DESC")->fetchAll();
    $categories = $pdo->query("SELECT * FROM room_categories ORDER BY name")->fetchAll();
} catch (Throwable $e) { $rooms=[]; $categories=[]; }
?>

<div class="d-flex justify-content-between align-items-center mb-4">
  <h2 class="mb-0" style="font-family:'Cormorant Garamond',serif">Rooms Management</h2>
  <button class="btn-gold" data-bs-toggle="modal" data-bs-target="#roomModal">
    <i class="fa-solid fa-plus me-1"></i> Add Room
  </button>
</div>

<?php if ($msg): ?><div class="alert alert-info"><?= e($msg) ?></div><?php endif; ?>

<div class="table-soft">
  <div class="table-responsive">
    <table class="table table-hover mb-0">
      <thead><tr><th>Name</th><th>Category</th><th>Price</th><th>Capacity</th><th>Rooms</th><th>Status</th><th>Actions</th></tr></thead>
      <tbody>
        <?php if ($rooms): foreach ($rooms as $r): ?>
        <tr>
          <td><div class="fw-semibold"><?= e($r['name']) ?></div><div class="small text-muted"><?= e($r['slug']) ?></div></td>
          <td><?= e($r['cat']??'—') ?></td>
          <td><?= money($r['price']) ?><?= $r['discount_price'] ? '<br><s class="small text-muted">'.money($r['price']).'</s>' : '' ?></td>
          <td><?= $r['capacity_adults'] ?> Adults, <?= $r['capacity_children'] ?> Ch</td>
          <td><?= $r['total_rooms'] ?></td>
          <td><span class="badge-soft <?= $r['status']==='active'?'bg-soft-success':'bg-soft-danger' ?>"><?= $r['status'] ?></span></td>
          <td class="d-flex gap-1">
            <button class="btn btn-sm btn-outline-secondary edit-room-btn"
                    data-room="<?= e(json_encode($r)) ?>"
                    data-bs-toggle="modal" data-bs-target="#roomModal">Edit</button>
            <form method="POST">
              <?= csrf_field() ?>
              <input type="hidden" name="action" value="delete">
              <input type="hidden" name="id" value="<?= $r['id'] ?>">
              <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Deactivate this room?')">Deactivate</button>
            </form>
          </td>
        </tr>
        <?php endforeach; else: ?>
        <tr><td colspan="7" class="text-center text-muted py-4">No rooms found.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Room Modal -->
<div class="modal fade" id="roomModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form method="POST">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="save">
        <input type="hidden" name="id" id="modal_id" value="">
        <div class="modal-header">
          <h5 class="modal-title">Room Details</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Category</label>
              <select name="category_id" class="form-control" id="modal_cat">
                <?php foreach ($categories as $c): ?>
                  <option value="<?= $c['id'] ?>"><?= e($c['name']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-6"><label class="form-label">Room Name *</label><input type="text" name="name" id="modal_name" class="form-control" required></div>
            <div class="col-12"><label class="form-label">Short Description</label><input type="text" name="short_desc" id="modal_short" class="form-control"></div>
            <div class="col-12"><label class="form-label">Full Description</label><textarea name="description" id="modal_desc" class="form-control" rows="3"></textarea></div>
            <div class="col-md-4"><label class="form-label">Price / Night (₹) *</label><input type="number" name="price" id="modal_price" class="form-control" required min="0"></div>
            <div class="col-md-4"><label class="form-label">Discount Price</label><input type="number" name="discount_price" id="modal_dprice" class="form-control" min="0"></div>
            <div class="col-md-4"><label class="form-label">Bed Type</label><input type="text" name="bed_type" id="modal_bed" class="form-control" value="King"></div>
            <div class="col-md-4"><label class="form-label">Adults Capacity</label><input type="number" name="capacity_adults" id="modal_adults" class="form-control" value="2" min="1"></div>
            <div class="col-md-4"><label class="form-label">Children Capacity</label><input type="number" name="capacity_children" id="modal_children" class="form-control" value="1" min="0"></div>
            <div class="col-md-4"><label class="form-label">Size (sq ft)</label><input type="number" name="size_sqft" id="modal_sqft" class="form-control" value="400"></div>
            <div class="col-md-6"><label class="form-label">Total Rooms Available</label><input type="number" name="total_rooms" id="modal_total" class="form-control" value="5" min="1"></div>
            <div class="col-md-6"><label class="form-label">Status</label><select name="status" id="modal_status" class="form-control"><option value="active">Active</option><option value="inactive">Inactive</option></select></div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn-gold">Save Room</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
document.querySelectorAll('.edit-room-btn').forEach(btn => {
  btn.addEventListener('click', () => {
    const r = JSON.parse(btn.dataset.room);
    document.getElementById('modal_id').value     = r.id;
    document.getElementById('modal_name').value   = r.name;
    document.getElementById('modal_short').value  = r.short_desc || '';
    document.getElementById('modal_desc').value   = r.description || '';
    document.getElementById('modal_price').value  = r.price;
    document.getElementById('modal_dprice').value = r.discount_price || '';
    document.getElementById('modal_bed').value    = r.bed_type || 'King';
    document.getElementById('modal_adults').value = r.capacity_adults;
    document.getElementById('modal_children').value = r.capacity_children;
    document.getElementById('modal_sqft').value   = r.size_sqft;
    document.getElementById('modal_total').value  = r.total_rooms;
    document.getElementById('modal_cat').value    = r.category_id;
    document.getElementById('modal_status').value = r.status;
  });
});
</script>

<?php include __DIR__ . '/footer.php'; ?>
