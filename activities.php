<?php
require_once __DIR__ . '/includes/function.php';
$page_title = 'Activities — ' . APP_NAME;
include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';
?>

<div class="page-head"
     style="background-image:url('https://images.unsplash.com/photo-1582719508461-905c673771fd?w=2000&q=80')">
  <p class="eyebrow">Adventures &amp; Experiences</p>
  <h1>Activities at ZENTRO</h1>
</div>

<section class="section">
  <div class="container-xxl">
    <div class="section-head text-center" data-aos="fade-up">
      <span class="eyebrow">Curated Experiences</span>
      <h2>How will you spend your days?</h2>
    </div>
    <div class="row g-4">
      <?php $activities = [
        ['icon'=>'fa-water','name'=>'Backwater Houseboat','desc'=>'A private kettuvallam cruise through Alleppey\'s emerald backwaters — breakfast, sunset, and starlit dinner included.','tag'=>'Cultural'],
        ['icon'=>'fa-fish','name'=>'Deep Sea Fishing','desc'=>'Depart at dawn aboard our private vessel. Our captain has fished these waters for 30 years.','tag'=>'Adventure'],
        ['icon'=>'fa-om','name'=>'Sunrise Yoga','desc'=>'Daily Hatha and Vinyasa classes on the ocean-facing pavilion, led by our certified instructors.','tag'=>'Wellness'],
        ['icon'=>'fa-tree','name'=>'Forest Walks','desc'=>'Guided nature trails through coconut groves and mangrove forests with our resident naturalist.','tag'=>'Nature'],
        ['icon'=>'fa-ship','name'=>'Sunset Catamaran','desc'=>'Sail into the Arabian Sea aboard our 48-foot catamaran as the sky turns crimson. Champagne served.','tag'=>'Signature'],
        ['icon'=>'fa-utensils','name'=>'Cooking Masterclass','desc'=>'Learn the art of Kerala cuisine from our Head Chef — from selecting spices to plating the sadya.','tag'=>'Cultural'],
        ['icon'=>'fa-person-swimming','name'=>'Infinity Pool','desc'=>'38 metres of horizon-edge serenity. Poolside butler service and a curated cocktail menu from 10 AM.','tag'=>'Leisure'],
        ['icon'=>'fa-bicycle','name'=>'Village Cycling','desc'=>'Ride through fishing villages, paddy fields, and local temples on a curated morning circuit.','tag'=>'Adventure'],
        ['icon'=>'fa-star','name'=>'Stargazing Night','desc'=>'Estate lights dim after 10 PM for our weekly astronomer-led telescope session under Kerala\'s dark sky.','tag'=>'Unique'],
      ]; ?>
      <?php foreach ($activities as $i => $a): ?>
      <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="<?= ($i % 3) * 80 ?>">
        <div class="h-100 p-4" style="background:var(--z-surface);border-radius:var(--z-radius);border:1px solid var(--z-line);transition:all .35s">
          <div class="d-flex align-items-start gap-3">
            <div style="width:52px;height:52px;background:var(--z-gold-light);border-radius:12px;display:grid;place-items:center;flex-shrink:0">
              <i class="fa-solid <?= $a['icon'] ?>" style="color:var(--z-gold);font-size:1.15rem"></i>
            </div>
            <div>
              <div class="d-flex align-items-center gap-2 mb-1">
                <h5 class="mb-0"><?= $a['name'] ?></h5>
                <span class="badge-soft bg-soft-info"><?= $a['tag'] ?></span>
              </div>
              <p class="text-soft small mb-0"><?= $a['desc'] ?></p>
            </div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <div class="text-center mt-5">
      <a href="<?= e(APP_URL) ?>/contact.php" class="btn-gold">Plan Your Experience</a>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
