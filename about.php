<?php
require_once __DIR__ . '/includes/function.php';
$page_title = 'About Us — ' . APP_NAME;
include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';
?>

<div class="page-head"
     style="background-image:url('https://images.unsplash.com/photo-1566073771259-6a8506099945?w=2000&q=80')">
  <p class="eyebrow">Our Story</p>
  <h1>About ZENTRO</h1>
</div>

<section class="section">
  <div class="container-xxl">
    <div class="row g-5 align-items-center">
      <div class="col-lg-6" data-aos="fade-right">
        <img class="feature-img"
             src="https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?w=1200&q=80"
             alt="Zentro Resort aerial" style="min-height:420px;object-fit:cover">
      </div>
      <div class="col-lg-6" data-aos="fade-left">
        <span class="eyebrow">Our Philosophy</span>
        <h2>Where architecture meets serenity</h2>
        <p class="text-soft">ZENTRO was born from a singular vision: that a luxury resort should not
           impose itself on nature, but rather emerge from it. Nestled along a pristine stretch of
           Marari Beach in Kerala, our 240-acre estate blends Keralan vernacular architecture with
           contemporary design — creating spaces that breathe, that listen, that restore.</p>
        <p class="text-soft">Every room, every villa, every dining table was designed with one
           question: <em>what does a guest truly need to feel at peace?</em> The answer shapes
           everything we do.</p>
      </div>
    </div>

    <div class="row g-5 align-items-center mt-5">
      <div class="col-lg-6 order-lg-2" data-aos="fade-left">
        <img class="feature-img"
             src="https://images.unsplash.com/photo-1543968996-ee822b8176ba?w=1200&q=80"
             alt="Zentro team" style="min-height:420px;object-fit:cover">
      </div>
      <div class="col-lg-6 order-lg-1" data-aos="fade-right">
        <span class="eyebrow">Our People</span>
        <h2>A team of dedicated artisans</h2>
        <p class="text-soft">Our staff are not just employees — they are storytellers, guides, and
           caretakers. Many are from the surrounding villages of Alleppey and bring generations of
           Keralan hospitality into every interaction. From the chef who sources vegetables from our
           own garden each morning, to the Ayurveda therapist who has studied the Ashtanga Hridayam
           for 20 years — each person is here because they believe in what we do.</p>
      </div>
    </div>
  </div>
</section>

<!-- Timeline -->
<section class="section" style="background:#efe7d6">
  <div class="container-xxl">
    <div class="section-head text-center" data-aos="fade-up">
      <span class="eyebrow">Milestones</span>
      <h2>Our journey</h2>
    </div>
    <div class="row g-4">
      <?php $milestones = [
        ['year'=>'2009','title'=>'The Vision','desc'=>'ZENTRO was conceived by architect Arjun Menon and hospitality veteran Leela Nair on a walk along Marari Beach.'],
        ['year'=>'2012','title'=>'Ground Breaks','desc'=>'Construction begins. Every structure is built using traditional lime-mortar and locally sourced laterite stone.'],
        ['year'=>'2015','title'=>'Doors Open','desc'=>'ZENTRO opens with 18 villas and is immediately recognised by Condé Nast Traveller as a "Resort to Watch".'],
        ['year'=>'2018','title'=>'Expansion','desc'=>'The Ayurveda Wing and Horizon Infinity Pool open, cementing ZENTRO as India\'s premier wellness destination.'],
        ['year'=>'2022','title'=>'Global Recognition','desc'=>'Featured in Travel + Leisure\'s "World\'s Best Hotels" list. 49 international awards and counting.'],
        ['year'=>'2025','title'=>'Next Chapter','desc'=>'The new Private Beach Villas open along with our farm-to-table dining pavilion and ocean-side event lawn.'],
      ]; ?>
      <?php foreach ($milestones as $i => $m): ?>
      <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="<?= ($i % 3) * 80 ?>">
        <div class="p-4 h-100" style="background:var(--z-surface);border-radius:var(--z-radius);border:1px solid var(--z-line)">
          <div style="font-family:var(--font-display);font-size:2.5rem;color:var(--z-gold);font-weight:500;line-height:1">
            <?= $m['year'] ?>
          </div>
          <h4 class="mt-2 mb-2"><?= $m['title'] ?></h4>
          <p class="text-soft mb-0"><?= $m['desc'] ?></p>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Stats -->
<section class="stats">
  <div class="container-xxl">
    <div class="row text-center g-4">
      <div class="col-6 col-lg-3"><h3 data-counter="240" data-suffix="+">0</h3><div class="label">Acres of Estate</div></div>
      <div class="col-6 col-lg-3"><h3 data-counter="38">0</h3><div class="label">Private Villas</div></div>
      <div class="col-6 col-lg-3"><h3 data-counter="49">0</h3><div class="label">Awards Won</div></div>
      <div class="col-6 col-lg-3"><h3 data-counter="16">0</h3><div class="label">Years of Excellence</div></div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
