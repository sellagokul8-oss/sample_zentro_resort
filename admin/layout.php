<?php
require_once __DIR__ . '/../includes/function.php';
require_admin();
$admin = current_admin();
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($page_title ?? 'Admin') ?> — <?= APP_NAME ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500&family=Manrope:wght@400;500;600&display=swap" rel="stylesheet">
<link href="<?= e(APP_URL) ?>/assets/css/style.css" rel="stylesheet">
</head>
<body style="background:#f3eee2;font-family:'Manrope',sans-serif">
<div class="admin-shell">
  <!-- Sidebar -->
  <aside class="admin-aside">
    <a href="<?= e(APP_URL) ?>/admin/dashboard.php" class="a-brand d-block mb-4">
      Z · ZENTRO ADMIN
    </a>
    <?php $cur = basename($_SERVER['PHP_SELF']); ?>
    <nav class="d-flex flex-column gap-1">
      <a href="dashboard.php"  class="<?= $cur==='dashboard.php' ?'active':'' ?>"><i class="fa-solid fa-gauge"></i> Dashboard</a>
      <a href="bookings.php"   class="<?= $cur==='bookings.php'  ?'active':'' ?>"><i class="fa-solid fa-calendar-check"></i> Bookings</a>
      <a href="rooms.php"      class="<?= $cur==='rooms.php'     ?'active':'' ?>"><i class="fa-solid fa-bed"></i> Rooms</a>
      <a href="users.php"      class="<?= $cur==='users.php'     ?'active':'' ?>"><i class="fa-solid fa-users"></i> Users</a>
      <a href="offers.php"     class="<?= $cur==='offers.php'    ?'active':'' ?>"><i class="fa-solid fa-tag"></i> Offers</a>
      <a href="gallery.php"    class="<?= $cur==='gallery.php'   ?'active':'' ?>"><i class="fa-solid fa-images"></i> Gallery</a>
      <a href="reviews.php"    class="<?= $cur==='reviews.php'   ?'active':'' ?>"><i class="fa-solid fa-star"></i> Reviews</a>
      <a href="payments.php"   class="<?= $cur==='payments.php'  ?'active':'' ?>"><i class="fa-solid fa-credit-card"></i> Payments</a>
      <a href="contact.php"    class="<?= $cur==='contact.php'   ?'active':'' ?>"><i class="fa-solid fa-envelope"></i> Messages</a>
      <a href="setting.php"    class="<?= $cur==='setting.php'   ?'active':'' ?>"><i class="fa-solid fa-gear"></i> Settings</a>
      <hr style="border-color:rgba(255,255,255,.1);margin:.5rem 0">
      <a href="<?= e(APP_URL) ?>/index.php" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square"></i> View Site</a>
      <a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
    </nav>
  </aside>
  <!-- Main content -->
  <main class="admin-main">
