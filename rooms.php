<?php
require_once __DIR__ . '/includes/function.php';
$page_title = 'Rooms & Villas — ' . APP_NAME;
$body_class = 'page-rooms';

try {
    $categories = $pdo->query("SELECT * FROM room_categories ORDER BY name")->fetchAll();
    $rooms      = $pdo->query("SELECT r.*, c.name AS category FROM rooms r JOIN room_categories c ON c.id = r.category_id WHERE r.status='active' ORDER BY r.price")->fetchAll();
} catch (Throwable $e) {
    $categories = [];
    $rooms = [];
}

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';
?>

<div class="page-head"
     style="background-image:url('https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=2000&q=80')">
  <p class="eyebrow">Accommodations</p>
  <h1>Rooms, Suites &amp; Villas</h1>
  <p class="text-soft mt-2" style="color:rgba(255,255,255,.75)">
    38 bespoke spaces — each a private world.
  </p>
</div>

<section class="section">
  <div class="container-xxl">
    <!-- Filter chips -->
    <div class="chips" data-aos="fade-up">
      <button class="active" data-cat="all">All</button>
      <?php foreach ($categories as $c): ?>
        <button data-cat="<?= e($c['slug'] ?? slugify($c['name'])) ?>">
          <?= e($c['name']) ?>
        </button>
      <?php endforeach; ?>
      <?php if (!$categories): ?>
        <button data-cat="villa">Villas</button>
        <button data-cat="suite">Suites</button>
        <button data-cat="deluxe">Deluxe</button>
      <?php endif; ?>
    </div>

    <div class="row g-4">
      <?php if ($rooms): ?>
        <?php foreach ($rooms as $i => $r): ?>
        <div class="col-md-6 col-lg-4"
             data-cat="<?= e($r['cat_slug'] ?? slugify($r['category'] ?? 'room')) ?>"
             data-aos="fade-up" data-aos-delay="<?= ($i % 3) * 80 ?>">
          <article class="room-card h-100">
            <div class="img">
              <img src="https://images.unsplash.com/photo-1611892440504-42a792e24d32?w=900&q=80"
                   alt="<?= e($r['name']) ?>" loading="lazy">
              <span class="tag-pill"><?= e($r['category'] ?? 'Room') ?></span>
            </div>
            <div class="body d-flex flex-column gap-2">
              <h3 class="m-0"><?= e($r['name']) ?></h3>
              <p class="text-soft small mb-0 flex-grow-1"><?= e($r['short_desc'] ?? '') ?></p>
              <div class="d-flex flex-wrap gap-2 small text-soft">
                <?php if (!empty($r['bed_type'])): ?>
                  <span><i class="fa-solid fa-bed me-1"></i><?= e($r['bed_type']) ?></span>
                <?php endif; ?>
                <?php if (!empty($r['size_sqft'])): ?>
                  <span><i class="fa-solid fa-ruler-combined me-1"></i><?= e($r['size_sqft']) ?> sq ft</span>
                <?php endif; ?>
                <span><i class="fa-solid fa-user-group me-1"></i><?= e($r['capacity_adults'] ?? 2) ?> Adults</span>
              </div>
              <div class="d-flex align-items-center justify-content-between pt-2 border-top">
                <div class="price">
                  <?= e(APP_CURRENCY_SYMBOL) ?><?= number_format($r['discount_price'] ?: $r['price']) ?>
                  <small>/ night</small>
                </div>
                <a href="<?= e(APP_URL) ?>/room-details.php?slug=<?= e($r['slug'] ?? $r['id']) ?>"
                   class="btn-ghost">Discover</a>
              </div>
            </div>
          </article>
        </div>
        <?php endforeach; ?>
      <?php else: ?>
        <?php $demo = [
          ['name'=>'Ocean Front Villa','cat'=>'Villa','price'=>'28,500','beds'=>'King','sqft'=>900,'img'=>'photo-1582719508461-905c673771fd'],
          ['name'=>'Garden Pool Suite','cat'=>'Suite','price'=>'18,000','beds'=>'King','sqft'=>650,'img'=>'photo-1631049307264-da0ec9d70304'],
          ['name'=>'Lagoon Deluxe','cat'=>'Deluxe','price'=>'10,500','beds'=>'King','sqft'=>450,'img'=>'photo-1571896349842-33c89424de2d'],
          ['name'=>'Cliff Top Suite','cat'=>'Suite','price'=>'22,000','beds'=>'Twin King','sqft'=>700,'img'=>'photo-1520250497591-112f2f40a3f4'],
          ['name'=>'Heritage Room','cat'=>'Deluxe','price'=>'8,500','beds'=>'Queen','sqft'=>380,'img'=>'photo-1611892440504-42a792e24d32'],
          ['name'=>'Private Beach Villa','cat'=>'Villa','price'=>'42,000','beds'=>'King','sqft'=>1200,'img'=>'photo-1543968996-ee822b8176ba'],
        ];
        foreach ($demo as $i => $r): ?>
        <div class="col-md-6 col-lg-4" data-cat="<?= strtolower($r['cat']) ?>"
             data-aos="fade-up" data-aos-delay="<?= ($i % 3) * 80 ?>">
          <article class="room-card h-100">
            <div class="img">
              <img src="https://images.unsplash.com/<?= $r['img'] ?>?w=900&q=80"
                   alt="<?= $r['name'] ?>" loading="lazy">
              <span class="tag-pill"><?= $r['cat'] ?></span>
            </div>
            <div class="body d-flex flex-column gap-2">
              <h3 class="m-0"><?= $r['name'] ?></h3>
              <p class="text-soft small mb-0 flex-grow-1">A beautifully appointed retreat with panoramic views and personalised service.</p>
              <div class="d-flex flex-wrap gap-2 small text-soft">
                <span><i class="fa-solid fa-bed me-1"></i><?= $r['beds'] ?></span>
                <span><i class="fa-solid fa-ruler-combined me-1"></i><?= $r['sqft'] ?> sq ft</span>
                <span><i class="fa-solid fa-user-group me-1"></i>2 Adults</span>
              </div>
              <div class="d-flex align-items-center justify-content-between pt-2 border-top">
                <div class="price">₹<?= $r['price'] ?> <small>/ night</small></div>
                <a href="<?= e(APP_URL) ?>/bookings.php" class="btn-ghost">Discover</a>
              </div>
            </div>
          </article>
        </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
