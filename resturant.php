<?php
require_once __DIR__ . '/includes/function.php';
$page_title = 'Dining — ' . APP_NAME;
include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';
?>

<div class="page-head"
     style="background-image:url('https://images.unsplash.com/photo-1414235077428-338989a2e8c0?w=2000&q=80')">
  <p class="eyebrow">Culinary Journey</p>
  <h1>Eight Kitchens. One Philosophy.</h1>
  <p class="text-soft mt-2" style="color:rgba(255,255,255,.75)">Farm-to-table, spice-to-soul</p>
</div>

<section class="section">
  <div class="container-xxl">
    <div class="section-head text-center" data-aos="fade-up">
      <span class="eyebrow">Our Restaurants</span>
      <h2>Dine with us</h2>
    </div>
    <div class="row g-5">
      <?php $restaurants = [
        [
          'name'   => 'Theeram',
          'tag'    => 'Beach &amp; Seafood',
          'desc'   => 'Perched at the water\'s edge, Theeram serves freshly caught seafood grilled over coconut-husk embers. Sunset dinners here are the stuff of memories.',
          'hours'  => '7:00 PM – 11:00 PM',
          'img'    => 'photo-1414235077428-338989a2e8c0',
          'badge'  => 'Signature',
        ],
        [
          'name'   => 'Rasam',
          'tag'    => 'South Indian',
          'desc'   => 'Served on banana leaves, our traditional Kerala sadya celebrates the full vegetarian palette — 26 dishes, each telling a story from the spice coast.',
          'hours'  => '12:00 PM – 3:30 PM',
          'img'    => 'photo-1445019980597-93fa8acb246c',
          'badge'  => 'Lunch Only',
        ],
        [
          'name'   => 'Zara',
          'tag'    => 'International',
          'desc'   => 'Our all-day dining space bridges continents. Mornings begin with a lavish buffet; evenings turn to an à la carte menu led by our French-trained Executive Chef.',
          'hours'  => '6:30 AM – 11:00 PM',
          'img'    => 'photo-1542314831-068cd1dbfeeb',
          'badge'  => 'All Day',
        ],
      ]; ?>
      <?php foreach ($restaurants as $i => $r): ?>
      <div class="col-lg-4" data-aos="fade-up" data-aos-delay="<?= $i * 100 ?>">
        <div class="room-card h-100">
          <div class="img">
            <img src="https://images.unsplash.com/<?= $r['img'] ?>?w=900&q=80"
                 alt="<?= $r['name'] ?>" loading="lazy">
            <span class="tag-pill"><?= $r['badge'] ?></span>
          </div>
          <div class="body d-flex flex-column gap-2">
            <p class="eyebrow mb-0" style="font-size:.65rem"><?= $r['tag'] ?></p>
            <h3 class="m-0"><?= $r['name'] ?></h3>
            <p class="text-soft small mb-0 flex-grow-1"><?= $r['desc'] ?></p>
            <div class="d-flex align-items-center justify-content-between pt-2 border-top">
              <span class="small text-soft"><i class="fa-regular fa-clock me-1"></i><?= $r['hours'] ?></span>
              <a href="<?= e(APP_URL) ?>/contact.php" class="btn-ghost">Reserve</a>
            </div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Chef's feature -->
<section class="section" style="background:#efe7d6">
  <div class="container-xxl">
    <div class="row g-5 align-items-center">
      <div class="col-lg-6" data-aos="fade-right">
        <img class="feature-img"
             src="https://images.unsplash.com/photo-1577219491135-ce391730fb2c?w=1200&q=80"
             alt="Executive Chef">
      </div>
      <div class="col-lg-6" data-aos="fade-left">
        <span class="eyebrow">From the Kitchen</span>
        <h2>A philosophy rooted in the garden</h2>
        <p class="text-soft">Every morning at 5:30 AM, our Executive Chef walks our 3-acre kitchen
           garden selecting vegetables, herbs, and edible flowers for the day. We maintain direct
           relationships with 12 local fishermen, ensuring our seafood reaches the table within
           hours of the catch.</p>
        <p class="text-soft">Our spice collection — cardamom, black pepper, turmeric, cinnamon —
           is grown on the estate and harvested by hand. This is the Kerala spice route, alive
           in your plate.</p>
        <a href="<?= e(APP_URL) ?>/contact.php" class="btn-ghost mt-2">
          Book Chef's Table
        </a>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
