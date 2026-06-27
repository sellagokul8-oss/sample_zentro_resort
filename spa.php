<?php
require_once __DIR__ . '/includes/function.php';
$page_title = 'Spa & Wellness — ' . APP_NAME;
include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';
?>

<div class="page-head"
     style="background-image:url('https://images.unsplash.com/photo-1540555700478-4be289fbecef?w=2000&q=80')">
  <p class="eyebrow">Wellness &amp; Restoration</p>
  <h1>The ZENTRO Spa</h1>
  <p class="text-soft mt-2" style="color:rgba(255,255,255,.75)">Ayurveda, reimagined in lily-pond pavilions</p>
</div>

<section class="section">
  <div class="container-xxl">
    <div class="row g-5 align-items-center">
      <div class="col-lg-6" data-aos="fade-right">
        <img class="feature-img"
             src="https://images.unsplash.com/photo-1540555700478-4be289fbecef?w=1200&q=80"
             alt="Spa Pavilion">
      </div>
      <div class="col-lg-6" data-aos="fade-left">
        <span class="eyebrow">Our Philosophy</span>
        <h2>Ancient wisdom. Modern spaces.</h2>
        <p class="text-soft">Our spa is built on 5,000 years of Ayurvedic science, brought to life
           by therapists trained at the finest Keralan schools of traditional medicine. Each treatment
           is preceded by a dosha consultation to personalise your experience.</p>
        <div class="d-flex flex-column gap-3 mt-4">
          <?php $features = [
            ['icon'=>'fa-leaf','title'=>'100% Organic','desc'=>'All oils, herbs, and pastes are cold-pressed and sourced from our estate garden.'],
            ['icon'=>'fa-droplet','title'=>'Water Therapy','desc'=>'Hydrotherapy pools fed by natural spring water maintain the perfect mineral balance.'],
            ['icon'=>'fa-heart','title'=>'Personalised','desc'=>'Every guest receives a 15-minute pre-treatment dosha assessment with our resident Vaidya.'],
          ]; ?>
          <?php foreach ($features as $f): ?>
          <div class="d-flex gap-3">
            <div style="width:44px;height:44px;background:var(--z-gold-light);border-radius:50%;display:grid;place-items:center;flex-shrink:0">
              <i class="fa-solid <?= $f['icon'] ?>" style="color:var(--z-gold)"></i>
            </div>
            <div>
              <div class="fw-semibold"><?= $f['title'] ?></div>
              <p class="text-soft small mb-0"><?= $f['desc'] ?></p>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Treatments -->
<section class="section" style="background:#efe7d6">
  <div class="container-xxl">
    <div class="section-head text-center" data-aos="fade-up">
      <span class="eyebrow">Signature Rituals</span>
      <h2>Our treatments</h2>
    </div>
    <div class="row g-4">
      <?php $treatments = [
        ['name'=>'Abhyanga','duration'=>'90 min','price'=>'4,500','desc'=>'Full-body warm oil massage using doshic blends to stimulate lymphatic flow and restore vitality.','icon'=>'fa-hands'],
        ['name'=>'Shirodhara','duration'=>'60 min','price'=>'5,200','desc'=>'Continuous stream of warm medicated oil poured across the forehead — the ultimate stress-relief therapy.','icon'=>'fa-brain'],
        ['name'=>'Udwarthanam','duration'=>'75 min','price'=>'3,800','desc'=>'Invigorating herbal powder exfoliation that tones the skin and dissolves deep-tissue tension.','icon'=>'fa-seedling'],
        ['name'=>'Pizhichil','duration'=>'120 min','price'=>'8,500','desc'=>'Royal oil bath — warm medicated oil is poured continuously by two therapists in perfect synchrony.','icon'=>'fa-crown'],
        ['name'=>'Nasya','duration'=>'45 min','price'=>'2,800','desc'=>'Nasal administration of medicated ghee to clear sinuses and enhance mental clarity.','icon'=>'fa-wind'],
        ['name'=>'Panchakarma','duration'=>'7 days','price'=>'Curated','desc'=>'Our signature detox programme combining five purification therapies, dietary counselling, and yoga.','icon'=>'fa-star'],
      ]; ?>
      <?php foreach ($treatments as $i => $t): ?>
      <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="<?= ($i % 3) * 80 ?>">
        <div class="h-100 p-4" style="background:var(--z-surface);border-radius:var(--z-radius);border:1px solid var(--z-line)">
          <div class="mb-3" style="width:50px;height:50px;background:var(--z-gold-light);border-radius:50%;display:grid;place-items:center">
            <i class="fa-solid <?= $t['icon'] ?>" style="color:var(--z-gold);font-size:1.1rem"></i>
          </div>
          <h4 class="mb-1"><?= $t['name'] ?></h4>
          <div class="d-flex gap-3 small text-soft mb-3">
            <span><i class="fa-regular fa-clock me-1"></i><?= $t['duration'] ?></span>
            <span style="color:var(--z-gold);font-weight:600">
              <?= $t['price'] === 'Curated' ? 'Curated' : '₹' . $t['price'] ?>
            </span>
          </div>
          <p class="text-soft small mb-0"><?= $t['desc'] ?></p>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <div class="text-center mt-5">
      <a href="<?= e(APP_URL) ?>/contact.php" class="btn-gold">Book a Spa Treatment</a>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
