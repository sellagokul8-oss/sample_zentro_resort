<?php
require_once __DIR__ . '/includes/function.php';
$page_title = 'Contact Us — ' . APP_NAME;
$success = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request. Please try again.';
    } else {
        $name    = clean($_POST['name'] ?? '');
        $email   = clean($_POST['email'] ?? '');
        $phone   = clean($_POST['phone'] ?? '');
        $subject = clean($_POST['subject'] ?? '');
        $message = clean($_POST['message'] ?? '');

        if (!$name || !$email || !$message) {
            $error = 'Please fill in all required fields.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Please enter a valid email address.';
        } else {
            try {
                $stmt = $pdo->prepare("INSERT INTO contact_messages (name, email, phone, subject, message) VALUES (?,?,?,?,?)");
                $stmt->execute([$name, $email, $phone, $subject, $message]);
                $success = 'Thank you! Our concierge team will respond within 24 hours.';
            } catch (Throwable $e) {
                $success = 'Thank you for reaching out! We will be in touch soon.';
            }
        }
    }
}

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';
?>

<div class="page-head"
     style="background-image:url('https://images.unsplash.com/photo-1566073771259-6a8506099945?w=2000&q=80')">
  <p class="eyebrow">Get in Touch</p>
  <h1>Contact Our Concierge</h1>
</div>

<section class="section">
  <div class="container-xxl">
    <div class="row g-5">
      <div class="col-lg-5" data-aos="fade-right">
        <span class="eyebrow">Reach Us</span>
        <h2>We are always here for you</h2>
        <p class="text-soft">Whether you have a question about rooms, dining, spa, or events,
           our dedicated concierge team is available 24/7.</p>

        <div class="mt-4 d-flex flex-column gap-3">
          <div class="d-flex gap-3">
            <div style="width:48px;height:48px;background:var(--z-gold-light);border-radius:50%;display:grid;place-items:center;flex-shrink:0">
              <i class="fa-solid fa-phone" style="color:var(--z-gold)"></i>
            </div>
            <div>
              <div class="fw-semibold">Phone</div>
              <a href="tel:<?= e(APP_PHONE) ?>" class="text-soft"><?= e(APP_PHONE) ?></a>
            </div>
          </div>
          <div class="d-flex gap-3">
            <div style="width:48px;height:48px;background:var(--z-gold-light);border-radius:50%;display:grid;place-items:center;flex-shrink:0">
              <i class="fa-solid fa-envelope" style="color:var(--z-gold)"></i>
            </div>
            <div>
              <div class="fw-semibold">Email</div>
              <a href="mailto:<?= e(APP_EMAIL) ?>" class="text-soft"><?= e(APP_EMAIL) ?></a>
            </div>
          </div>
          <div class="d-flex gap-3">
            <div style="width:48px;height:48px;background:var(--z-gold-light);border-radius:50%;display:grid;place-items:center;flex-shrink:0">
              <i class="fa-solid fa-location-dot" style="color:var(--z-gold)"></i>
            </div>
            <div>
              <div class="fw-semibold">Location</div>
              <span class="text-soft">Marari Beach, Alappuzha,<br>Kerala 688537, India</span>
            </div>
          </div>
          <div class="d-flex gap-3">
            <div style="width:48px;height:48px;background:#dcfce7;border-radius:50%;display:grid;place-items:center;flex-shrink:0">
              <i class="fa-brands fa-whatsapp" style="color:#16a34a"></i>
            </div>
            <div>
              <div class="fw-semibold">WhatsApp</div>
              <a href="https://wa.me/<?= e(APP_WHATSAPP) ?>" target="_blank" class="text-soft">Chat with us instantly</a>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-7" data-aos="fade-left">
        <?php if ($success): ?>
          <div class="alert alert-success rounded-3 p-4">
            <i class="fa-solid fa-circle-check me-2"></i><?= e($success) ?>
          </div>
        <?php endif; ?>
        <?php if ($error): ?>
          <div class="alert alert-danger rounded-3 p-4"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="POST" data-validate class="auth-card" style="max-width:100%">
          <?= csrf_field() ?>
          <h3 class="mb-4">Send a Message</h3>
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Full Name *</label>
              <input type="text" name="name" class="form-control" required data-validate="required" data-label="Name"
                     value="<?= e($_POST['name'] ?? '') ?>">
            </div>
            <div class="col-md-6">
              <label class="form-label">Email Address *</label>
              <input type="email" name="email" class="form-control" required data-validate="email"
                     value="<?= e($_POST['email'] ?? '') ?>">
            </div>
            <div class="col-md-6">
              <label class="form-label">Phone Number</label>
              <input type="tel" name="phone" class="form-control" data-validate="phone"
                     value="<?= e($_POST['phone'] ?? '') ?>">
            </div>
            <div class="col-md-6">
              <label class="form-label">Subject</label>
              <select name="subject" class="form-control">
                <option>Room Reservation</option>
                <option>Dining Enquiry</option>
                <option>Spa Booking</option>
                <option>Events &amp; Weddings</option>
                <option>General Enquiry</option>
              </select>
            </div>
            <div class="col-12">
              <label class="form-label">Message *</label>
              <textarea name="message" class="form-control" rows="5" required data-validate="required"
                        data-label="Message"><?= e($_POST['message'] ?? '') ?></textarea>
            </div>
          </div>
          <button type="submit" class="btn-gold mt-4">
            Send Message <i class="fa-solid fa-paper-plane"></i>
          </button>
        </form>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
