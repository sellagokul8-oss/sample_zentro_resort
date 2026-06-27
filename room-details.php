<?php
require_once __DIR__ . '/includes/function.php';
$slug = clean($_GET['slug'] ?? '');
if (!$slug) redirect(APP_URL . '/rooms.php');

try {
    $stmt = $pdo->prepare("SELECT r.*, c.name AS category FROM rooms r JOIN room_categories c ON c.id=r.category_id WHERE r.slug=? AND r.status='active' LIMIT 1");
    $stmt->execute([$slug]);
    $room = $stmt->fetch();
} catch (Throwable $e) { $room = null; }

if (!$room) redirect(APP_URL . '/rooms.php');

$page_title = e($room['name']) . ' — ' . APP_NAME;

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';
?>

<div class="page-head"
     style="background-image:url('https://images.unsplash.com/photo-1611892440504-42a792e24d32?w=2000&q=80')">
  <p class="eyebrow"><?= e($room['category']) ?></p>
  <h1><?= e($room['name']) ?></h1>
</div>

<section class="section">
  <div class="container-xxl">
    <div class="row g-5">
      <div class="col-lg-8">
        <!-- Main image -->
        <div class="img-zoom mb-4" style="border-radius:var(--z-radius)">
          <img src="https://images.unsplash.com/photo-1611892440504-42a792e24d32?w=1400&q=80"
               alt="<?= e($room['name']) ?>" style="width:100%;height:480px;object-fit:cover">
        </div>

        <!-- Specs row -->
        <div class="row g-3 mb-5">
          <?php $specs = [
            ['icon'=>'fa-ruler-combined', 'label'=>'Size', 'val'=>($room['size_sqft']??400).' sq ft'],
            ['icon'=>'fa-bed',            'label'=>'Bed',  'val'=>$room['bed_type']??'King'],
            ['icon'=>'fa-user-group',     'label'=>'Guests','val'=>($room['capacity_adults']??2).' Adults + '.($room['capacity_children']??1).' Children'],
            ['icon'=>'fa-eye',            'label'=>'View', 'val'=>'Ocean View'],
          ]; ?>
          <?php foreach ($specs as $s): ?>
          <div class="col-6 col-md-3">
            <div class="text-center p-3 rounded" style="background:var(--z-surface);border:1px solid var(--z-line)">
              <i class="fa-solid <?= $s['icon'] ?>" style="color:var(--z-gold);font-size:1.3rem"></i>
              <div class="small text-soft mt-1"><?= $s['label'] ?></div>
              <div class="fw-semibold"><?= e($s['val']) ?></div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>

        <h3>About this room</h3>
        <p class="text-soft"><?= nl2br(e($room['description'] ?? $room['short_desc'] ?? '')) ?></p>

        <?php if (!empty($room['amenities'])): ?>
        <h4 class="mt-4">Amenities</h4>
        <div class="row g-2">
          <?php $amenities = is_array($room['amenities']) ? $room['amenities'] : explode(',', $room['amenities']);
          foreach ($amenities as $a): ?>
            <div class="col-6 col-md-4">
              <span class="d-flex align-items-center gap-2 small">
                <i class="fa-solid fa-check" style="color:var(--z-gold)"></i><?= e(trim($a)) ?>
              </span>
            </div>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>
      </div>

      <!-- Booking sidebar -->
      <div class="col-lg-4">
        <div style="position:sticky;top:5rem">
          <div class="auth-card" style="max-width:100%">
            <div class="price mb-3" style="font-size:2rem">
              <?= e(APP_CURRENCY_SYMBOL) ?><?= number_format($room['discount_price']?:$room['price']) ?>
              <small style="font-size:.8rem;color:var(--z-ink-soft)">/night</small>
              <?php if ($room['discount_price'] && $room['discount_price'] < $room['price']): ?>
                <div class="small text-muted"><s><?= money($room['price']) ?></s></div>
              <?php endif; ?>
            </div>
            <a href="<?= e(APP_URL) ?>/bookings.php?room_id=<?= $room['id'] ?>"
               class="btn-gold w-100 justify-content-center">
              Book This Room <i class="fa-solid fa-arrow-right"></i>
            </a>
            <p class="small text-soft text-center mt-3 mb-0">
              <i class="fa-solid fa-shield-halved me-1"></i>Free cancellation up to 48 hrs before check-in
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
