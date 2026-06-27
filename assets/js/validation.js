/* =====================================================
   ZENTRO RESORT — validation.js
   Client-side form validation
   ===================================================== */

(function () {

  const rules = {
    email:    v => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v.trim()),
    phone:    v => /^[0-9+\-\s]{7,18}$/.test(v.trim()),
    password: v => v.length >= 6,
    required: v => v.trim().length > 0,
    date:     v => !isNaN(Date.parse(v)),
  };

  function showError(input, msg) {
    clearError(input);
    input.classList.add('is-invalid');
    const err = document.createElement('div');
    err.className = 'invalid-feedback';
    err.textContent = msg;
    input.parentNode.appendChild(err);
  }

  function clearError(input) {
    input.classList.remove('is-invalid');
    input.classList.remove('is-valid');
    const prev = input.parentNode.querySelector('.invalid-feedback');
    if (prev) prev.remove();
  }

  function validateField(input) {
    const type   = input.dataset.validate;
    const label  = input.dataset.label || input.name || 'This field';
    const value  = input.value;

    clearError(input);

    if (input.required && !rules.required(value)) {
      showError(input, `${label} is required.`);
      return false;
    }
    if (!value && !input.required) return true;

    if (type && rules[type] && !rules[type](value)) {
      const msgs = {
        email:    `Please enter a valid email address.`,
        phone:    `Please enter a valid phone number.`,
        password: `Password must be at least 6 characters.`,
        date:     `Please enter a valid date.`,
      };
      showError(input, msgs[type] || `Invalid ${label}.`);
      return false;
    }

    input.classList.add('is-valid');
    return true;
  }

  /* Attach to all forms with data-validate attribute */
  document.querySelectorAll('form[data-validate]').forEach(form => {

    /* Live validation on blur */
    form.querySelectorAll('[data-validate], [required]').forEach(input => {
      input.addEventListener('blur', () => validateField(input));
      input.addEventListener('input', () => {
        if (input.classList.contains('is-invalid')) validateField(input);
      });
    });

    /* On submit */
    form.addEventListener('submit', (e) => {
      let valid = true;
      form.querySelectorAll('[data-validate], [required]').forEach(input => {
        if (!validateField(input)) valid = false;
      });

      /* Check-out must be after check-in */
      const checkIn  = form.querySelector('[name="check_in"]');
      const checkOut = form.querySelector('[name="check_out"]');
      if (checkIn && checkOut && checkIn.value && checkOut.value) {
        if (new Date(checkOut.value) <= new Date(checkIn.value)) {
          showError(checkOut, 'Check-out must be after check-in.');
          valid = false;
        }
      }

      /* Password confirm */
      const pwd     = form.querySelector('[name="password"]');
      const confirm = form.querySelector('[name="password_confirm"]');
      if (pwd && confirm && pwd.value !== confirm.value) {
        showError(confirm, 'Passwords do not match.');
        valid = false;
      }

      if (!valid) e.preventDefault();
    });
  });

})();
