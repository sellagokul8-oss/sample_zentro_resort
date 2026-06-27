<?php
require_once __DIR__ . '/includes/function.php';
$page_title = 'Offers & Packages — ' . APP_NAME;

try {
    $offers = $pdo->query("SELECT * FROM offers WHERE status='active' ORDER BY id DESC")->fetchAll();
} catch (Throwable $e) {
    $offers = [];
}

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';
?>

<div class="page-head"
     style="background-image:url('https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?w=2000&q=80')">
  <p class="eyebrow">Special Packages</p>
  <h1>Curated Escapes</h1>
  <p class="text-soft mt-2" style="color:rgba(255,255,255,.75)">Exclusive offers for discerning travellers</p>
</div>

<section class="section">
  <div class="container-xxl">
    <div class="row g-4">
      <?php if ($offers): ?>
        <?php foreach ($offers as $i => $o): ?>
        <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="<?= ($i % 3) * 80 ?>">
          <div class="room-card h-100">
            <div class="img">
              <img src="https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?w=900&q=80"
                   alt="<?= e($o['title']) ?>" loading="lazy">
              <span class="tag-pill">
                <?= $o['discount_type']==='percent'
                    ? (int)$o['discount_value'].'% OFF'
                    : '₹'.number_format($o['discount_value']).' OFF' ?>
              </span>
            </div>
            <div class="body d-flex flex-column gap-2">
              <h3 class="m-0"><?= e($o['title']) ?></h3>
              <p class="text-soft small mb-0 flex-grow-1"><?= e($o['description']) ?></p>
              <?php if (!empty($o['valid_till'])): ?>
              <p class="small text-soft mb-0">
                <i class="fa-regular fa-calendar me-1"></i>
                Valid till <?= fmt_date($o['valid_till']) ?>
              </p>
              <?php endif; ?>
              <?php if (!empty($o['coupon_code'])): ?>
              <div class="d-flex align-items-center gap-2 p-2 rounded"
                   style="background:var(--z-gold-light)">
                <i class="fa-solid fa-tag" style="color:var(--z-gold)"></i>
                <code class="fw-bold" style="color:var(--z-gold-deep)"><?= e($o['coupon_code']) ?></code>
              </div>
              <?php endif; ?>
              <a href="<?= e(APP_URL) ?>/bookings.php?coupon=<?= e($o['coupon_code'] ?? '') ?>"
                 class="btn-gold justify-content-center">Book This Offer</a>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      <?php else: ?>
        <?php $demo_offers = [
          ['title'=>'Honeymoon Bliss','desc'=>'5 nights in our Ocean Villa, couples spa package, candlelit beach dinner, and champagne on arrival.','badge'=>'20% OFF','code'=>'HONEY20'],
          ['title'=>'Monsoon Magic','desc'=>'Our most romantic season. 3 nights with daily Ayurvedic treatment, all meals, and private rain walks.','badge'=>'₹8,000 OFF','code'=>'MONSOON'],
          ['title'=>'Family Escape','desc'=>'7 nights in a garden villa, daily breakfast, kids\' club activities, and a backwater cruise for four.','badge'=>'15% OFF','code'=>'FAMILY15'],
          ['title'=>'Wellness Retreat','desc'=>'5-night Panchakarma package with daily consultations, organic meals, yoga, and meditation.','badge'=>'Curated','code'=>'WELLNESS'],
          ['title'=>'Early Bird Summer','desc'=>'Book 60 days in advance for our peak summer season and receive our best rate guarantee.','badge'=>'30% OFF','code'=>'SUMMER30'],
          ['title'=>'Long Stay Luxury','desc'=>'Stay 7 nights, pay for 5. Includes a private chef dinner, sunset cruise, and complimentary airport transfer.','badge'=>'2 Nights Free','code'=>'STAY7PAY5'],
        ]; ?>
        <?php foreach ($demo_offers as $i => $o): ?>
        <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="<?= ($i % 3) * 80 ?>">
          <div class="room-card h-100">
            <div class="img">
              <img src="https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?w=900&q=80"
                   alt="<?= $o['title'] ?>" loading="lazy">
              <span class="tag-pill"><?= $o['badge'] ?></span>
            </div>
            <div class="body d-flex flex-column gap-2">
              <h3 class="m-0"><?= $o['title'] ?></h3>
              <p class="text-soft small mb-0 flex-grow-1"><?= $o['desc'] ?></p>
              <div class="d-flex align-items-center gap-2 p-2 rounded" style="background:var(--z-gold-light)">
                <i class="fa-solid fa-tag" style="color:var(--z-gold)"></i>
                <code class="fw-bold" style="color:var(--z-gold-deep)"><?= $o['code'] ?></code>
              </div>
              <a href="<?= e(APP_URL) ?>/bookings.php?coupon=<?= $o['code'] ?>"
                 class="btn-gold justify-content-center">Book This Offer</a>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
