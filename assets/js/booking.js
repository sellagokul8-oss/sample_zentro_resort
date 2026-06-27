/* =====================================================
   ZENTRO RESORT — booking.js
   Availability check, quote, coupon, Razorpay launch
   ===================================================== */

document.addEventListener('DOMContentLoaded', () => {

  const form    = document.getElementById('bookingForm');
  const summary = document.getElementById('bookingSummary');
  if (!form) return;

  /* ── Debounce helper ───────────────────────────────── */
  const debounce = (fn, ms) => { let t; return (...a) => { clearTimeout(t); t = setTimeout(() => fn(...a), ms); }; };

  /* ── Fetch booking quote from server ───────────────── */
  const refreshSummary = async () => {
    const checkIn  = form.querySelector('[name="check_in"]')?.value;
    const checkOut = form.querySelector('[name="check_out"]')?.value;
    const roomId   = form.querySelector('[name="room_id"]')?.value;
    if (!checkIn || !checkOut || !roomId) return;

    try {
      const fd = new FormData(form);
      const res = await fetch(window.APP_URL + '/api/quote.php', { method: 'POST', body: fd });
      const data = await res.json();

      if (!data.ok) {
        if (summary) {
          summary.innerHTML = `<div class="alert alert-danger">${data.message || 'Dates unavailable.'}</div>`;
        }
        return;
      }

      if (summary) {
        summary.innerHTML = `
          <div class="booking-quote p-3 rounded border border-warning-subtle">
            <div class="d-flex justify-content-between mb-1">
              <span class="text-soft small">Nights</span>
              <strong>${data.nights}</strong>
            </div>
            <div class="d-flex justify-content-between mb-1">
              <span class="text-soft small">Subtotal</span>
              <strong>${data.subtotal}</strong>
            </div>
            ${data.discount_amount !== '₹0' ? `
            <div class="d-flex justify-content-between mb-1 text-success">
              <span class="small">Discount</span>
              <strong>− ${data.discount_amount}</strong>
            </div>` : ''}
            <div class="d-flex justify-content-between mb-1">
              <span class="text-soft small">Tax (${data.tax_pct}%)</span>
              <strong>${data.tax}</strong>
            </div>
            <hr class="my-2">
            <div class="d-flex justify-content-between">
              <span class="fw-bold">Total</span>
              <span class="fw-bold fs-5 text-warning">${data.total}</span>
            </div>
          </div>`;
      }
    } catch (err) {
      console.error('Quote error:', err);
    }
  };

  /* ── Watch date + room changes ─────────────────────── */
  const debouncedRefresh = debounce(refreshSummary, 500);
  form.addEventListener('change', debouncedRefresh);

  /* ── Coupon apply ──────────────────────────────────── */
  const couponBtn = document.getElementById('applyCoupon');
  couponBtn?.addEventListener('click', async () => {
    const code = document.getElementById('couponCode')?.value?.trim();
    if (!code) return;
    const fd = new FormData(form);
    fd.append('coupon', code);
    const res = await fetch(window.APP_URL + '/api/quote.php', { method: 'POST', body: fd });
    const data = await res.json();
    if (data.ok) {
      refreshSummary();
      document.getElementById('couponMsg')?.classList.add('text-success');
      if (document.getElementById('couponMsg')) document.getElementById('couponMsg').textContent = '✓ Coupon applied!';
    } else {
      if (document.getElementById('couponMsg')) {
        document.getElementById('couponMsg').textContent = data.message || 'Invalid coupon.';
        document.getElementById('couponMsg')?.classList.add('text-danger');
      }
    }
  });

  /* ── Form submission → Razorpay ─────────────────────── */
  form.addEventListener('submit', async (e) => {
    e.preventDefault();

    const submitBtn = form.querySelector('[type="submit"]');
    const origText  = submitBtn?.innerHTML;
    if (submitBtn) submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-2"></i>Processing…';

    try {
      const fd  = new FormData(form);
      const res = await fetch(window.APP_URL + '/api/book.php', { method: 'POST', body: fd });
      const data = await res.json();

      if (!data.ok) {
        alert(data.message || 'Booking failed. Please try again.');
        if (submitBtn) submitBtn.innerHTML = origText;
        return;
      }

      if (data.payment === 'razorpay') {
        /* Launch Razorpay checkout */
        const rzp = new Razorpay({
          key:         data.key_id,
          amount:      data.amount,
          currency:    data.currency || 'INR',
          name:        'ZENTRO RESORT',
          description: `Booking #${data.booking_code}`,
          order_id:    data.order_id,
          handler: async (response) => {
            /* Verify payment server-side */
            const vFd = new FormData();
            vFd.append('razorpay_payment_id', response.razorpay_payment_id);
            vFd.append('razorpay_order_id',   response.razorpay_order_id);
            vFd.append('razorpay_signature',  response.razorpay_signature);
            vFd.append('booking_id',          data.booking_id);
            const vRes  = await fetch(window.APP_URL + '/api/verify-payment.php', { method: 'POST', body: vFd });
            const vData = await vRes.json();
            if (vData.ok) {
              window.location.href = window.APP_URL + '/bookings.php?success=1&code=' + data.booking_code;
            } else {
              alert('Payment verification failed. Contact support.');
            }
          },
          prefill: {
            name:  document.getElementById('guest_name')?.value  || '',
            email: document.getElementById('guest_email')?.value || '',
            contact: document.getElementById('guest_phone')?.value || '',
          },
          theme: { color: '#b4894a' },
          modal: {
            ondismiss: () => {
              if (submitBtn) submitBtn.innerHTML = origText;
            },
          },
        });
        rzp.open();
      } else {
        /* Pay-at-hotel or other flow */
        window.location.href = window.APP_URL + '/bookings.php?success=1&code=' + data.booking_code;
      }
    } catch (err) {
      console.error('Booking error:', err);
      alert('An error occurred. Please try again.');
      if (submitBtn) submitBtn.innerHTML = origText;
    }
  });

  /* ── Initial quote load ────────────────────────────── */
  refreshSummary();

});
