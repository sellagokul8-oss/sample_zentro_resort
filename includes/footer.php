<footer class="z-footer">
  <div class="container-xxl">
    <div class="row g-5">
      <div class="col-lg-4">
        <a class="z-brand" href="<?= e(APP_URL) ?>/index.php">
          <span class="brand-mark">Z</span>
          <span class="brand-word">ZENTRO<small>RESORT</small></span>
        </a>
        <p class="mt-3 text-soft">A sanctuary where modern architecture meets timeless luxury. Ocean villas, private pools, and curated experiences along India's coastline.</p>
        <div class="z-socials">
          <a href="#" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
          <a href="#" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
          <a href="#" aria-label="X / Twitter"><i class="fa-brands fa-x-twitter"></i></a>
          <a href="#" aria-label="YouTube"><i class="fa-brands fa-youtube"></i></a>
        </div>
      </div>

      <div class="col-6 col-lg-2">
        <h6>Explore</h6>
        <ul class="list-unstyled">
          <li><a href="<?= e(APP_URL) ?>/rooms.php">Rooms &amp; Villas</a></li>
          <li><a href="<?= e(APP_URL) ?>/resturant.php">Dining</a></li>
          <li><a href="<?= e(APP_URL) ?>/spa.php">Spa</a></li>
          <li><a href="<?= e(APP_URL) ?>/activities.php">Activities</a></li>
          <li><a href="<?= e(APP_URL) ?>/gallery.php">Gallery</a></li>
        </ul>
      </div>

      <div class="col-6 col-lg-2">
        <h6>Concierge</h6>
        <ul class="list-unstyled">
          <li><a href="<?= e(APP_URL) ?>/offers.php">Offers</a></li>
          <li><a href="<?= e(APP_URL) ?>/bookings.php">Reservations</a></li>
          <li><a href="<?= e(APP_URL) ?>/contact.php">Contact</a></li>
          <li><a href="<?= e(APP_URL) ?>/about.php">About Us</a></li>
        </ul>
      </div>

      <div class="col-lg-4">
        <h6>Newsletter</h6>
        <p class="text-soft small">Subscribe for private offers, seasonal escapes, and chef's table invitations.</p>
        <form id="newsletterForm" class="z-news">
          <input type="email" name="email" placeholder="Your email address" required>
          <button type="submit" aria-label="Subscribe"><i class="fa-solid fa-arrow-right"></i></button>
        </form>
        <p class="mt-4 small text-soft">
          <i class="fa-solid fa-location-dot me-2"></i>Marari Beach, Kerala, India<br>
          <i class="fa-solid fa-phone me-2"></i><?= e(APP_PHONE) ?><br>
          <i class="fa-solid fa-envelope me-2"></i><?= e(APP_EMAIL) ?>
        </p>
      </div>
    </div>

    <hr class="z-divider">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
      <small>&copy; <?= date('Y') ?> ZENTRO RESORT. Crafted with intention.</small>
      <small class="text-soft">Privacy &middot; Terms &middot; Cookies</small>
    </div>
  </div>
</footer>

<!-- Floating WhatsApp -->
<a href="https://wa.me/<?= e(APP_WHATSAPP) ?>" class="float-wa" target="_blank" rel="noopener" aria-label="WhatsApp">
  <i class="fa-brands fa-whatsapp"></i>
</a>

<!-- Back to top -->
<button id="backToTop" class="float-top" aria-label="Back to top">
  <i class="fa-solid fa-arrow-up"></i>
</button>

<!-- JS Dependencies -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/glightbox@3.3.0/dist/js/glightbox.min.js"></script>

<!-- App Scripts -->
<script>window.APP_URL = "<?= e(APP_URL) ?>";</script>
<script src="<?= e(APP_URL) ?>/assets/js/main.js"></script>
<script src="<?= e(APP_URL) ?>/assets/js/animations.js"></script>
<script src="<?= e(APP_URL) ?>/assets/js/validation.js"></script>
<script src="<?= e(APP_URL) ?>/assets/js/booking.js"></script>
</body>
</html>
