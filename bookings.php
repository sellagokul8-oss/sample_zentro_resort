<?php
require_once __DIR__ . '/includes/function.php';
$page_title = 'Book Your Stay — ' . APP_NAME;

try {
    $rooms = $pdo->query("SELECT * FROM rooms WHERE status='active' ORDER BY price")->fetchAll();
} catch (Throwable $e) {
    $rooms = [];
}

$check_in  = clean($_GET['check_in']  ?? '');
$check_out = clean($_GET['check_out'] ?? '');
$adults    = (int)($_GET['adults']    ?? 2);
$children  = (int)($_GET['children'] ?? 0);
$coupon    = clean($_GET['coupon']    ?? '');
$room_id   = (int)($_GET['room_id']  ?? 0);

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';
?>

<div class="page-head"
     style="background-image:url('https://images.unsplash.com/photo-1582719508461-905c673771fd?w=2000&q=80')">
  <p class="eyebrow">Reservations</p>
  <h1>Book Your Stay</h1>
</div>

<section class="section">
  <div class="container-xxl">
    <?php if (!empty($_GET['success'])): ?>
      <div class="alert alert-success p-4 rounded-3 mb-4" data-aos="fade-up">
        <h4 class="mb-1"><i class="fa-solid fa-circle-check me-2"></i>Booking Confirmed!</h4>
        <p class="mb-0">
          Your booking code is <strong><?= e($_GET['code'] ?? '') ?></strong>.
          A confirmation has been sent to your email.
        </p>
      </div>
    <?php endif; ?>

    <div class="row g-5">
      <!-- Booking Form -->
      <div class="col-lg-8" data-aos="fade-right">
        <form id="bookingForm" data-validate method="POST"
              action="<?= e(APP_URL) ?>/api/book.php">
          <?= csrf_field() ?>

          <!-- Dates & guests -->
          <div class="auth-card mb-4" style="max-width:100%">
            <h4 class="mb-4">1. Select Dates</h4>
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">Check-in Date *</label>
                <input type="date" name="check_in" id="check_in" class="form-control" required
                       data-validate="date" min="<?= date('Y-m-d') ?>"
                       value="<?= e($check_in) ?>">
              </div>
              <div class="col-md-6">
                <label class="form-label">Check-out Date *</label>
                <input type="date" name="check_out" id="check_out" class="form-control" required
                       data-validate="date"
                       min="<?= date('Y-m-d', strtotime('+1 day')) ?>"
                       value="<?= e($check_out) ?>">
              </div>
              <div class="col-md-6">
                <label class="form-label">Adults</label>
                <select name="adults" class="form-control">
                  <?php for ($i = 1; $i <= 6; $i++): ?>
                    <option value="<?= $i ?>" <?= $adults===$i?'selected':'' ?>><?= $i ?> Adult<?= $i>1?'s':'' ?></option>
                  <?php endfor; ?>
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label">Children</label>
                <select name="children" class="form-control">
                  <?php for ($i = 0; $i <= 4; $i++): ?>
                    <option value="<?= $i ?>" <?= $children===$i?'selected':'' ?>><?= $i ?> Child<?= $i!==1?'ren':'' ?></option>
                  <?php endfor; ?>
                </select>
              </div>
            </div>
          </div>

          <!-- Room selection -->
          <div class="auth-card mb-4" style="max-width:100%">
            <h4 class="mb-4">2. Choose Your Room</h4>
            <?php if ($rooms): ?>
              <div class="row g-3">
                <?php foreach ($rooms as $r): ?>
                <div class="col-md-6">
                  <label class="d-block cursor-pointer">
                    <input type="radio" name="room_id" value="<?= $r['id'] ?>"
                           <?= $room_id===$r['id']?'checked':'' ?>
                           style="position:absolute;opacity:0;pointer-events:none">
                    <div class="p-3 rounded border room-radio-card"
                         style="border-color:var(--z-line);cursor:pointer;transition:all .3s">
                      <div class="fw-semibold"><?= e($r['name']) ?></div>
                      <div class="small text-soft"><?= e($r['bed_type']??'King') ?> &middot; <?= e($r['size_sqft']??400) ?> sq ft</div>
                      <div class="price mt-1" style="font-size:1.2rem">
                        <?= e(APP_CURRENCY_SYMBOL) ?><?= number_format($r['discount_price']?:$r['price']) ?>
                        <small style="font-size:.7rem;color:var(--z-ink-soft)">/night</small>
                      </div>
                    </div>
                  </label>
                </div>
                <?php endforeach; ?>
              </div>
            <?php else: ?>
              <div class="row g-3">
                <?php $demo_rooms = [
                  ['id'=>1,'name'=>'Ocean Front Villa','bed'=>'King','sqft'=>900,'price'=>28500],
                  ['id'=>2,'name'=>'Garden Pool Suite','bed'=>'King','sqft'=>650,'price'=>18000],
                  ['id'=>3,'name'=>'Lagoon Deluxe','bed'=>'King','sqft'=>450,'price'=>10500],
                  ['id'=>4,'name'=>'Heritage Room','bed'=>'Queen','sqft'=>380,'price'=>8500],
                ];
                foreach ($demo_rooms as $r): ?>
                <div class="col-md-6">
                  <label class="d-block">
                    <input type="radio" name="room_id" value="<?= $r['id'] ?>"
                           style="position:absolute;opacity:0;pointer-events:none">
                    <div class="p-3 rounded border room-radio-card"
                         style="border-color:var(--z-line);cursor:pointer;transition:all .3s">
                      <div class="fw-semibold"><?= $r['name'] ?></div>
                      <div class="small text-soft"><?= $r['bed'] ?> &middot; <?= $r['sqft'] ?> sq ft</div>
                      <div class="price mt-1" style="font-size:1.2rem">
                        ₹<?= number_format($r['price']) ?> <small style="font-size:.7rem;color:var(--z-ink-soft)">/night</small>
                      </div>
                    </div>
                  </label>
                </div>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>
          </div>

          <!-- Guest Details -->
          <div class="auth-card mb-4" style="max-width:100%">
            <h4 class="mb-4">3. Guest Details</h4>
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">Full Name *</label>
                <input type="text" id="guest_name" name="guest_name" class="form-control" required
                       data-validate="required" data-label="Name"
                       value="<?= e(current_user()['name'] ?? '') ?>">
              </div>
              <div class="col-md-6">
                <label class="form-label">Email *</label>
                <input type="email" id="guest_email" name="guest_email" class="form-control" required
                       data-validate="email"
                       value="<?= e(current_user()['email'] ?? '') ?>">
              </div>
              <div class="col-md-6">
                <label class="form-label">Phone *</label>
                <input type="tel" id="guest_phone" name="guest_phone" class="form-control" required
                       data-validate="phone"
                       value="<?= e(current_user()['phone'] ?? '') ?>">
              </div>
              <div class="col-md-6">
                <label class="form-label">Country</label>
                <input type="text" name="country" class="form-control"
                       value="<?= e(current_user()['country'] ?? '') ?>">
              </div>
              <div class="col-12">
                <label class="form-label">Special Requests</label>
                <textarea name="special_requests" class="form-control" rows="3"
                          placeholder="Anniversary setup, dietary restrictions, early check-in…"></textarea>
              </div>
            </div>
          </div>

          <!-- Coupon -->
          <div class="auth-card mb-4" style="max-width:100%">
            <h4 class="mb-3">4. Apply Coupon <span class="text-soft small fw-normal">(optional)</span></h4>
            <div class="d-flex gap-2">
              <input type="text" id="couponCode" class="form-control"
                     placeholder="Enter coupon code" value="<?= e($coupon) ?>"
                     style="max-width:240px">
              <button type="button" id="applyCoupon" class="btn-ghost">Apply</button>
            </div>
            <div id="couponMsg" class="small mt-2"></div>
          </div>

          <!-- Payment method -->
          <div class="auth-card mb-4" style="max-width:100%">
            <h4 class="mb-3">5. Payment Method</h4>
            <div class="d-flex flex-column gap-2">
              <label class="d-flex align-items-center gap-3 p-3 rounded border" style="cursor:pointer">
                <input type="radio" name="payment_method" value="razorpay" checked>
                <span><i class="fa-solid fa-credit-card me-2" style="color:var(--z-gold)"></i>Pay Online (Razorpay)</span>
              </label>
              <label class="d-flex align-items-center gap-3 p-3 rounded border" style="cursor:pointer">
                <input type="radio" name="payment_method" value="hotel">
                <span><i class="fa-solid fa-building me-2" style="color:var(--z-gold)"></i>Pay at Hotel</span>
              </label>
            </div>
          </div>

          <button type="submit" class="btn-gold" style="font-size:1rem;padding:1rem 2.5rem">
            Confirm Booking <i class="fa-solid fa-check ms-1"></i>
          </button>
        </form>
      </div>

      <!-- Order Summary -->
      <div class="col-lg-4" data-aos="fade-left">
        <div style="position:sticky;top:5rem">
          <div class="auth-card" style="max-width:100%">
            <h4 class="mb-3">Booking Summary</h4>
            <div id="bookingSummary">
              <p class="text-soft small">Select dates and a room to see pricing.</p>
            </div>
          </div>
          <div class="mt-3 p-3 rounded" style="background:var(--z-gold-light)">
            <div class="small text-soft">
              <i class="fa-solid fa-shield-halved me-1" style="color:var(--z-gold)"></i>
              <strong>Secure Booking</strong> — Best rate guaranteed. Free cancellation up to 48 hours before check-in.
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Room radio card JS -->
<script>
document.querySelectorAll('.room-radio-card').forEach(card => {
  card.closest('label').querySelector('input')?.addEventListener('change', function() {
    document.querySelectorAll('.room-radio-card').forEach(c => {
      c.style.borderColor = 'var(--z-line)';
      c.style.background  = '';
    });
    card.style.borderColor = 'var(--z-gold)';
    card.style.background  = 'rgba(180,137,74,.06)';
  });
});
document.querySelectorAll('input[name="room_id"]')[0]?.click();
</script>

<!-- Razorpay SDK -->
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>

<?php include __DIR__ . '/includes/footer.php'; ?>
