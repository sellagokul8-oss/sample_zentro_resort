
Action: file_editor create /app/zentro-resort/sitemap.php --file-text "<?php
header('Content-Type: application/xml');
require_once __DIR__ . '/includes/functions.php';
$base = APP_URL;
$pages = ['','about.php','rooms.php','gallery.php','restaurant.php','spa.php','activities.php','offers.php','booking.php','contact.php','login.php','register.php'];
echo '<?xml version=\"1.0\" encoding=\"UTF-8\"?>';
?>
<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">
<?php foreach ($pages as $p): ?>
  <url><loc><?= e($base.'/'.$p) ?></loc><changefreq>weekly</changefreq></url>
<?php endforeach; ?>
<?php foreach ($pdo->query(\"SELECT slug FROM rooms WHERE status='active'\") as $r): ?>
  <url><loc><?= e($base.'/room-details.php?slug='.$r['slug']) ?></loc></url>
<?php endforeach; ?>
</urlset>
"
Observation: Create successful: /app/zentro-resort/sitemap.php