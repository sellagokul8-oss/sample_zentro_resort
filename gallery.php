<?php
require_once __DIR__ . '/includes/function.php';
$page_title = 'Gallery — ' . APP_NAME;

try {
    $gallery = $pdo->query("SELECT * FROM gallery ORDER BY featured DESC, id DESC")->fetchAll();
    $cats    = $pdo->query("SELECT DISTINCT category FROM gallery WHERE category IS NOT NULL")->fetchAll(PDO::FETCH_COLUMN);
} catch (Throwable $e) {
    $gallery = [];
    $cats = [];
}

$demo_imgs = [
    ['src'=>'photo-1564501049412-61c2a3083791','cat'=>'villa'],
    ['src'=>'photo-1520250497591-112f2f40a3f4','cat'=>'pool'],
    ['src'=>'photo-1571896349842-33c89424de2d','cat'=>'rooms'],
    ['src'=>'photo-1540555700478-4be289fbecef','cat'=>'spa'],
    ['src'=>'photo-1414235077428-338989a2e8c0','cat'=>'dining'],
    ['src'=>'photo-1582719508461-905c673771fd','cat'=>'pool'],
    ['src'=>'photo-1631049307264-da0ec9d70304','cat'=>'rooms'],
    ['src'=>'photo-1543968996-ee822b8176ba','cat'=>'villa'],
    ['src'=>'photo-1566073771259-6a8506099945','cat'=>'resort'],
    ['src'=>'photo-1542314831-068cd1dbfeeb','cat'=>'resort'],
    ['src'=>'photo-1445019980597-93fa8acb246c','cat'=>'dining'],
    ['src'=>'photo-1611892440504-42a792e24d32','cat'=>'rooms'],
];

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';
?>

<div class="page-head"
     style="background-image:url('https://images.unsplash.com/photo-1566073771259-6a8506099945?w=2000&q=80')">
  <p class="eyebrow">Visual Journey</p>
  <h1>Gallery</h1>
  <p class="text-soft mt-2" style="color:rgba(255,255,255,.75)">Moments, spaces, and memories at ZENTRO</p>
</div>

<section class="section">
  <div class="container-xxl">
    <!-- Filter chips -->
    <div class="chips" data-aos="fade-up">
      <button class="active" data-cat="all">All</button>
      <?php $filter_cats = $cats ?: ['villa','rooms','pool','spa','dining','resort'];
      foreach ($filter_cats as $c): ?>
        <button data-cat="<?= e($c) ?>"><?= e(ucfirst($c)) ?></button>
      <?php endforeach; ?>
    </div>

    <div class="g-grid" data-aos="fade-up" data-aos-delay="100">
      <?php if ($gallery): ?>
        <?php foreach ($gallery as $g): ?>
          <a class="glightbox" href="<?= e($g['img_url']) ?>"
             data-cat="<?= e($g['category'] ?? 'all') ?>"
             data-gallery="zentro-gallery"
             data-title="<?= e($g['caption'] ?? '') ?>">
            <img src="<?= e($g['thumb_url'] ?? $g['img_url']) ?>"
                 alt="<?= e($g['caption'] ?? 'Zentro Resort') ?>" loading="lazy">
          </a>
        <?php endforeach; ?>
      <?php else: ?>
        <?php foreach ($demo_imgs as $g): ?>
          <a class="glightbox" data-cat="<?= e($g['cat']) ?>"
             href="https://images.unsplash.com/<?= $g['src'] ?>?w=1600&q=85"
             data-gallery="zentro-gallery">
            <img src="https://images.unsplash.com/<?= $g['src'] ?>?w=600&q=75"
                 alt="Zentro Resort" loading="lazy">
          </a>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
