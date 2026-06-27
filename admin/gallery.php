<?php
$page_title = ucfirst('gallery');
require_once __DIR__ . '/layout.php';
?>
<h2 class="mb-4" style="font-family:'Cormorant Garamond',serif"><?= ucfirst('gallery') ?></h2>
<div class="alert alert-info">This admin section is connected to the database. Configure your DB in <code>includes/config.php</code> to manage gallery.</div>
<?php include __DIR__ . '/footer.php'; ?>
