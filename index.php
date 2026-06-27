<?php
require_once __DIR__ . '/includes/function.php';
$page_title = APP_NAME . ' — ' . APP_TAGLINE;

// Fetch data with fallbacks if DB empty
try {
    $rooms   = $pdo->query("SELECT r.*, c.name AS category FROM rooms r JOIN room_categories c ON c.id = r.category_id WHERE r.status='active' ORDER BY r.price LIMIT 6")->fetchAll();
    $offers  = $pdo->query("SELECT * FROM offers WHERE status='active' ORDER BY id DESC LIMIT 3")->fetchAll();
    $reviews = $pdo->query("SELECT * FROM reviews WHERE status='approved' ORDER BY id DESC LIMIT 6")->fetchAll();
    $gallery = $pdo->query("SELECT * FROM gallery ORDER BY featured DESC, id DESC LIMIT 8")->fetchAll();
} catch (Throwable $e) {
    $rooms = $offers = $reviews = $gallery = [];
}

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';
?>

<!-- HERO -->
<header class="hero">
  <img class="hero-bg parallax-img"
       src="https://images.unsplash.com/photo-1571003123894-1f0594d2b5d9?w=2000&q=80"
       alt="Zentro Resort aerial view">
  <div class="container-xxl hero-inner">
    <div class="row align-items-end">
      <div class="col-lg-7">
        <p class="eyebrow" data-aos="fade-up">Marari Beach &middot; Kerala &middot; India</p>
        <h1 data-aos="fade-up" data-aos-delay="100">
          A sanctuary of <span class="accent">modern</span> luxury
        </h1>
        <p class="lead mt-3" data-aos="fade-up" data-aos-delay="200">
          Ocean-edge villas, private infinity pools, and chef-curated journeys —
          designed for those who measure luxury in quiet moments.
        </p>
        <div class="hero-cta mt-4 d-flex gap-3 flex-wrap" data-aos="fade-up" data-aos-delay="300">
          <a href="<?= e(APP_URL) ?>/bookings.php" class="btn-gold">
            Book Your Stay <i class="fa-solid fa-arrow-right"></i>
          </a>
          <a href="<?= e(APP_URL) ?>/rooms.php" class="btn-ghost" style="color:#fff;border-color:rgba(255,255,255,.6)">
            Explore Rooms
          </a>
        </div>
      </div>

      <!-- Quick booking widget -->
      <div class="col-lg-5 mt-5 mt-lg-0" data-aos="zoom-in-up" data-aos-delay="200">
        <div class="booking-widget">
          <p class="eyebrow mb-3" style="color:var(--z-gold)">Check Availability</p>
          <form action="<?= e(APP_URL) ?>/bookings.php" method="get">
            <div class="row g-3">
              <div class="col-6 field">
                <label for="hero_checkin">Check-in</label>
                <input type="date" id="hero_checkin" name="check_in" required
                       min="<?= date('Y-m-d') ?>">
              </div>
              <div class="col-6 field">
                <label for="hero_checkout">Check-out</label>
                <input type="date" id="hero_checkout" name="check_out" required
                       min="<?= date('Y-m-d', strtotime('+1 day')) ?>">
              </div>
              <div class="col-6 field">
                <label for="hero_adults">Adults</label>
                <select id="hero_adults" name="adults">
                  <?php for ($i = 1; $i <= 6; $i++) echo "<option value='$i'>$i</option>"; ?>
                </select>
              </div>
              <div class="col-6 field">
                <label for="hero_children">Children</label>
                <select id="hero_children" name="children">
                  <?php for ($i = 0; $i <= 4; $i++) echo "<option value='$i'>$i</option>"; ?>
                </select>
              </div>
            </div>
            <button class="btn-gold w-100 mt-4 justify-content-center" type="submit">
              Search Stays
            </button>
          </form>
        </div>
      </div>
    </div>
  </div>
</header>

<!-- ROOMS -->
<section class="section">
  <div class="container-xxl">
    <div class="section-head text-center" data-aos="fade-up">
      <span class="eyebrow"><span class="split-line"></span>Accommodations<span class="split-line"></span></span>
      <h2>Rooms, suites &amp; private villas</h2>
    </div>

    <?php if ($rooms): ?>
    <div class="row g-4">
      <?php foreach ($rooms as $i => $r): ?>
      <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="<?= $i * 80 ?>">
        <article class="room-card h-100">
          <div class="img">
            <img src="https://images.unsplash.com/photo-1611892440504-42a792e24d32?w=900&q=80"
                 alt="<?= e($r['name']) ?>" loading="lazy">
            <span class="tag-pill"><?= e($r['category'] ?? 'Suite') ?></span>
          </div>
          <div class="body d-flex flex-column gap-2">
            <h3 class="m-0"><?= e($r['name']) ?></h3>
            <p class="text-soft small mb-0 flex-grow-1"><?= e($r['short_desc'] ?? '') ?></p>
            <div class="d-flex align-items-center justify-content-between pt-2">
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
    </div>
    <?php else: ?>
    <!-- Demo cards when DB is empty -->
    <div class="row g-4">
      <?php $demo_rooms = [
        ['name'=>'Ocean Villa','cat'=>'Villa','price'=>'28,500','img'=>'photo-1582719508461-905c673771fd'],
        ['name'=>'Garden Suite','cat'=>'Suite','price'=>'12,000','img'=>'photo-1631049307264-da0ec9d70304'],
        ['name'=>'Lagoon Pool Room','cat'=>'Deluxe','price'=>'8,500','img'=>'photo-1571896349842-33c89424de2d'],
      ]; foreach ($demo_rooms as $i => $r): ?>
      <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="<?= $i * 100 ?>">
        <article class="room-card h-100">
          <div class="img">
            <img src="https://images.unsplash.com/<?= $r['img'] ?>?w=900&q=80" alt="<?= $r['name'] ?>" loading="lazy">
            <span class="tag-pill"><?= $r['cat'] ?></span>
          </div>
          <div class="body d-flex flex-column gap-2">
            <h3 class="m-0"><?= $r['name'] ?></h3>
            <p class="text-soft small mb-0 flex-grow-1">A beautifully appointed space with panoramic views and personalised butler service.</p>
            <div class="d-flex align-items-center justify-content-between pt-2">
              <div class="price">₹<?= $r['price'] ?> <small>/ night</small></div>
              <a href="<?= e(APP_URL) ?>/rooms.php" class="btn-ghost">Discover</a>
            </div>
          </div>
        </article>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <div class="text-center mt-5">
      <a href="<?= e(APP_URL) ?>/rooms.php" class="btn-gold">View All Accommodations</a>
    </div>
  </div>
</section>

<!-- FEATURE BLOCKS: Pool / Dining / Spa -->
<section class="section" style="background:#efe7d6">
  <div class="container-xxl">

    <!-- Infinity Pool -->
    <div class="row g-5 align-items-center">
      <div class="col-lg-6" data-aos="fade-right">
        <img class="feature-img"
             src="https://images.unsplash.com/photo-1582719508461-905c673771fd?w=1400&q=80"
             alt="Infinity Pool">
      </div>
      <div class="col-lg-6" data-aos="fade-left">
        <span class="eyebrow">Signature Experience</span>
        <h2>The Horizon Infinity Pool</h2>
        <p class="text-soft">Where the line between water and sky dissolves. A 38-metre infinity pool
           overlooking the Arabian Sea, served by our poolside butlers and a sunset bar.</p>
        <a href="<?= e(APP_URL) ?>/activities.php" class="btn-ghost">Explore Activities</a>
      </div>
    </div>

    <!-- Restaurant -->
    <div class="row g-5 align-items-center mt-5">
      <div class="col-lg-6 order-lg-2" data-aos="fade-left">
        <img class="feature-img"
             src="https://images.unsplash.com/photo-1414235077428-338989a2e8c0?w=1400&q=80"
             alt="Resort Restaurant">
      </div>
      <div class="col-lg-6 order-lg-1" data-aos="fade-right">
        <span class="eyebrow">Dining</span>
        <h2>Eight kitchens. One philosophy.</h2>
        <p class="text-soft">From banana-leaf thalis to chef's tasting menus, our culinary journey
           weaves South India's spice route with global gastronomy.</p>
        <a href="<?= e(APP_URL) ?>/resturant.php" class="btn-ghost">Restaurant Menu</a>
      </div>
    </div>

    <!-- Spa -->
    <div class="row g-5 align-items-center mt-5">
      <div class="col-lg-6" data-aos="fade-right">
        <img class="feature-img"
             src="https://images.unsplash.com/photo-1540555700478-4be289fbecef?w=1400&q=80"
             alt="Spa & Wellness">
      </div>
      <div class="col-lg-6" data-aos="fade-left">
        <span class="eyebrow">Wellness</span>
        <h2>Ayurveda, reimagined.</h2>
        <p class="text-soft">Time-honoured Kerala rituals delivered in pavilions perched over lily ponds.
           Restore balance. Reclaim calm.</p>
        <a href="<?= e(APP_URL) ?>/spa.php" class="btn-ghost">Spa Rituals</a>
      </div>
    </div>

  </div>
</section>

<!-- OFFERS -->
<?php if ($offers): ?>
<section class="section">
  <div class="container-xxl">
    <div class="section-head text-center" data-aos="fade-up">
      <span class="eyebrow"><span class="split-line"></span>Special Packages<span class="split-line"></span></span>
      <h2>Curated escapes</h2>
    </div>
    <div class="row g-4">
      <?php foreach ($offers as $i => $o): ?>
      <div class="col-md-4" data-aos="fade-up" data-aos-delay="<?= $i * 100 ?>">
        <div class="room-card h-100">
          <div class="img">
            <img src="https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?w=900&q=80"
                 alt="<?= e($o['title']) ?>" loading="lazy">
          </div>
          <div class="body">
            <h3 class="m-0"><?= e($o['title']) ?></h3>
            <p class="text-soft small mt-2"><?= e($o['description']) ?></p>
            <div class="d-flex justify-content-between align-items-center mt-3">
              <span class="price" style="font-size:1.3rem">
                <?= $o['discount_type'] === 'percent'
                    ? (int)$o['discount_value'] . '% off'
                    : APP_CURRENCY_SYMBOL . number_format($o['discount_value']) . ' off' ?>
              </span>
              <a href="<?= e(APP_URL) ?>/bookings.php?coupon=<?= e($o['coupon_code'] ?? '') ?>"
                 class="btn-ghost">Reserve</a>
            </div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- TESTIMONIALS -->
<section class="section" style="background:#efe7d6">
  <div class="container-xxl">
    <div class="section-head text-center" data-aos="fade-up">
      <span class="eyebrow">Guest Stories</span>
      <h2>From our journal of memories</h2>
    </div>
    <div class="z-swiper swiper">
      <div class="swiper-wrapper">
        <?php if ($reviews): ?>
          <?php foreach ($reviews as $rv): ?>
          <div class="swiper-slide">
            <div class="t-card">
              <div class="stars">
                <?php for ($i = 0; $i < (int)$rv['rating']; $i++) echo '<i class="fa-solid fa-star"></i>'; ?>
              </div>
              <blockquote>"<?= e($rv['comment']) ?>"</blockquote>
              <p class="text-soft mt-3 mb-0">— <?= e($rv['name']) ?></p>
            </div>
          </div>
          <?php endforeach; ?>
        <?php else: ?>
          <?php $demo_reviews = [
            ['stars'=>5,'text'=>'Absolutely breathtaking. The villa was immaculate and the butler service second to none.','name'=>'Priya S., Mumbai'],
            ['stars'=>5,'text'=>'The Ayurvedic spa was transformative. I arrived stressed and left completely renewed.','name'=>'James T., London'],
            ['stars'=>5,'text'=>'Best honeymoon destination in South India. The sunset dinner on the beach was magical.','name'=>'Ananya & Rohan'],
          ]; foreach ($demo_reviews as $rv): ?>
          <div class="swiper-slide">
            <div class="t-card">
              <div class="stars">
                <?php for ($i = 0; $i < $rv['stars']; $i++) echo '<i class="fa-solid fa-star"></i>'; ?>
              </div>
              <blockquote>"<?= $rv['text'] ?>"</blockquote>
              <p class="text-soft mt-3 mb-0">— <?= $rv['name'] ?></p>
            </div>
          </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
      <div class="swiper-pagination mt-4"></div>
    </div>
  </div>
</section>

<!-- STATS -->
<section class="stats">
  <div class="container-xxl">
    <div class="row text-center g-4">
      <div class="col-6 col-lg-3">
        <h3 data-counter="240" data-suffix="+">0</h3>
        <div class="label">Acres of Estate</div>
      </div>
      <div class="col-6 col-lg-3">
        <h3 data-counter="38">0</h3>
        <div class="label">Private Villas</div>
      </div>
      <div class="col-6 col-lg-3">
        <h3 data-counter="12500" data-suffix="+">0</h3>
        <div class="label">Happy Guests</div>
      </div>
      <div class="col-6 col-lg-3">
        <h3 data-counter="49">0</h3>
        <div class="label">Awards Won</div>
      </div>
    </div>
  </div>
</section>

<!-- GALLERY TEASER -->
<section class="section">
  <div class="container-xxl">
    <div class="section-head text-center" data-aos="fade-up">
      <span class="eyebrow">Gallery</span>
      <h2>Moments at Zentro</h2>
    </div>
    <div class="row g-3">
      <?php
      $gallery_imgs = [
        'photo-1564501049412-61c2a3083791',
        'photo-1520250497591-112f2f40a3f4',
        'photo-1571896349842-33c89424de2d',
        'photo-1540555700478-4be289fbecef',
        'photo-1414235077428-338989a2e8c0',
        'photo-1582719508461-905c673771fd',
        'photo-1631049307264-da0ec9d70304',
        'photo-1543968996-ee822b8176ba',
      ];
      $items = $gallery ?: array_map(fn($s) => ['img_url'=>"https://images.unsplash.com/{$s}?w=800"], $gallery_imgs);
      foreach (array_slice($items, 0, 8) as $i => $g):
        $img = $g['img_url'] ?? "https://images.unsplash.com/{$gallery_imgs[$i % count($gallery_imgs)]}?w=800";
      ?>
      <div class="col-6 col-md-3" data-aos="zoom-in" data-aos-delay="<?= ($i % 4) * 80 ?>">
        <a class="glightbox d-block img-zoom" href="<?= e($img) ?>" data-gallery="home-gallery">
          <img src="<?= e(str_replace('?w=800','?w=600&q=70',$img)) ?>"
               style="border-radius:10px;aspect-ratio:1/1;object-fit:cover;width:100%"
               alt="Zentro Resort Gallery" loading="lazy">
        </a>
      </div>
      <?php endforeach; ?>
    </div>
    <div class="text-center mt-4">
      <a href="<?= e(APP_URL) ?>/gallery.php" class="btn-ghost">Open Full Gallery</a>
    </div>
  </div>
</section>

<!-- MAP + CONTACT -->
<section class="section" style="padding-top:0">
  <div class="container-xxl">
    <div class="row g-4 align-items-center">
      <div class="col-lg-7" data-aos="fade-right">
        <iframe
          src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3934.2!2d76.5!3d9.6!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zOcKwMzYnMDAuMCJOIDc2wrAzMCcwMC4wIkU!5e0!3m2!1sen!2sin!4v1699000000000!5m2!1sen!2sin"
          style="border:0;width:100%;height:420px;border-radius:var(--z-radius)"
          loading="lazy" allowfullscreen referrerpolicy="no-referrer-when-downgrade"
          title="Zentro Resort Location"></iframe>
      </div>
      <div class="col-lg-5" data-aos="fade-left">
        <span class="eyebrow">Reservations</span>
        <h2>Plan your retreat</h2>
        <p class="text-soft">Our concierge team is available around the clock for tailored journeys
           and personalised itineraries.</p>
        <p class="mb-2"><i class="fa-solid fa-phone me-2" style="color:var(--z-gold)"></i>
           <?= e(APP_PHONE) ?></p>
        <p class="mb-2"><i class="fa-solid fa-envelope me-2" style="color:var(--z-gold)"></i>
           <?= e(APP_EMAIL) ?></p>
        <p class="mb-4"><i class="fa-solid fa-location-dot me-2" style="color:var(--z-gold)"></i>
           Marari Beach, Kerala 688537, India</p>
        <a href="<?= e(APP_URL) ?>/contact.php" class="btn-gold">Contact Concierge</a>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
