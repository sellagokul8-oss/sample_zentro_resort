<?php $u = current_user(); ?>
<nav class="z-nav" id="zNav">
  <div class="container-xxl d-flex align-items-center justify-content-between">

    <a class="z-brand" href="<?= e(APP_URL) ?>/index.php">
      <span class="brand-mark">Z</span>
      <span class="brand-word">ZENTRO<small>RESORT</small></span>
    </a>

    <ul class="z-menu d-none d-lg-flex list-unstyled mb-0">
      <li><a href="<?= e(APP_URL) ?>/index.php">Home</a></li>
      <li><a href="<?= e(APP_URL) ?>/about.php">About</a></li>
      <li><a href="<?= e(APP_URL) ?>/rooms.php">Rooms</a></li>
      <li><a href="<?= e(APP_URL) ?>/resturant.php">Dining</a></li>
      <li><a href="<?= e(APP_URL) ?>/spa.php">Spa</a></li>
      <li><a href="<?= e(APP_URL) ?>/activities.php">Activities</a></li>
      <li><a href="<?= e(APP_URL) ?>/gallery.php">Gallery</a></li>
      <li><a href="<?= e(APP_URL) ?>/offers.php">Offers</a></li>
      <li><a href="<?= e(APP_URL) ?>/contact.php">Contact</a></li>
    </ul>

    <div class="z-actions d-flex align-items-center gap-2">
      <button id="themeToggle" class="z-icon-btn" title="Toggle theme" aria-label="Toggle dark mode">
        <i class="fa-regular fa-moon"></i>
      </button>
      <?php if ($u): ?>
        <a href="<?= e(APP_URL) ?>/profile.php" class="z-icon-btn" title="My Profile">
          <i class="fa-regular fa-user"></i>
        </a>
      <?php else: ?>
        <a href="<?= e(APP_URL) ?>/login.php" class="z-icon-btn d-none d-md-inline-grid" title="Login">
          <i class="fa-regular fa-user"></i>
        </a>
      <?php endif; ?>
      <a href="<?= e(APP_URL) ?>/bookings.php" class="btn-gold d-none d-md-inline-flex">Book Now</a>
      <button class="z-burger d-lg-none" id="zBurger" aria-label="Open menu">
        <span></span><span></span><span></span>
      </button>
    </div>
  </div>

  <!-- Mobile drawer -->
  <div class="z-drawer" id="zDrawer">
    <a href="<?= e(APP_URL) ?>/index.php">Home</a>
    <a href="<?= e(APP_URL) ?>/about.php">About</a>
    <a href="<?= e(APP_URL) ?>/rooms.php">Rooms</a>
    <a href="<?= e(APP_URL) ?>/resturant.php">Dining</a>
    <a href="<?= e(APP_URL) ?>/spa.php">Spa</a>
    <a href="<?= e(APP_URL) ?>/activities.php">Activities</a>
    <a href="<?= e(APP_URL) ?>/gallery.php">Gallery</a>
    <a href="<?= e(APP_URL) ?>/offers.php">Offers</a>
    <a href="<?= e(APP_URL) ?>/contact.php">Contact</a>
    <?php if ($u): ?>
      <a href="<?= e(APP_URL) ?>/profile.php">My Profile</a>
    <?php else: ?>
      <a href="<?= e(APP_URL) ?>/login.php">Login</a>
      <a href="<?= e(APP_URL) ?>/register.php">Register</a>
    <?php endif; ?>
    <a href="<?= e(APP_URL) ?>/bookings.php" class="btn-gold mt-3 text-center justify-content-center">Book Now</a>
  </div>
</nav>
