/**
 * Meridian Financial Academy — Interactive Landing Page Behavior
 * Lightweight vanilla JS (~4 KB unminified), zero third-party dependencies.
 */
(function () {
  'use strict';

  const currencyFmt = new Intl.NumberFormat('en-US', {
    style: 'currency',
    currency: 'USD',
    maximumFractionDigits: 0,
  });

  // 1. Dynamic Copyright Year
  const yearEl = document.getElementById('current-year');
  if (yearEl) {
    yearEl.textContent = String(new Date().getFullYear());
  }

  // 2. Responsive Mobile Navigation Drawer
  const menuToggle = document.getElementById('menu-toggle');
  const mobileNav = document.getElementById('mobile-nav');

  function setMenuOpen(isOpen) {
    if (!menuToggle || !mobileNav) return;
    menuToggle.setAttribute('aria-expanded', String(isOpen));
    menuToggle.setAttribute('aria-label', isOpen ? 'Close navigation menu' : 'Open navigation menu');
    mobileNav.hidden = !isOpen;
  }

  if (menuToggle && mobileNav) {
    menuToggle.addEventListener('click', () => {
      const expanded = menuToggle.getAttribute('aria-expanded') === 'true';
      setMenuOpen(!expanded);
    });

    mobileNav.querySelectorAll('a').forEach((link) => {
      link.addEventListener('click', () => setMenuOpen(false));
    });

    document.addEventListener('keydown', (event) => {
      if (event.key === 'Escape' && menuToggle.getAttribute('aria-expanded') === 'true') {
        setMenuOpen(false);
        menuToggle.focus();
      }
    });
  }

  // 3. Learning Resources Category Filter
  const filterButtons = document.querySelectorAll('.filter-btn');
  const resourceCards = document.querySelectorAll('.resource-card');

  if (filterButtons.length && resourceCards.length) {
    filterButtons.forEach((btn) => {
      btn.addEventListener('click', () => {
        const filter = btn.getAttribute('data-filter');

        filterButtons.forEach((other) => {
          const isCurrent = other === btn;
          other.classList.toggle('active', isCurrent);
          other.setAttribute('aria-selected', String(isCurrent));
        });

        resourceCards.forEach((card) => {
          const category = card.getAttribute('data-category');
          const matches = filter === 'all' || category === filter;
          card.classList.toggle('is-hidden', !matches);
        });
      });
    });
  }

  // 4. Interactive Compounding Planner
  const initialInput = document.getElementById('calc-initial');
  const monthlyInput = document.getElementById('calc-monthly');
  const yearsInput = document.getElementById('calc-years');
  const rateInput = document.getElementById('calc-rate');

  const outInitial = document.getElementById('out-initial');
  const outMonthly = document.getElementById('out-monthly');
  const outYears = document.getElementById('out-years');
  const outRate = document.getElementById('out-rate');

  const totalEl = document.getElementById('calc-total');
  const contributedEl = document.getElementById('calc-contributed');
  const growthEl = document.getElementById('calc-growth');
  const barPrincipal = document.getElementById('bar-principal');
  const barGrowth = document.getElementById('bar-growth');

  function updateCalculator() {
    if (!initialInput || !monthlyInput || !yearsInput || !rateInput) return;

    const principal = Number(initialInput.value);
    const monthly = Number(monthlyInput.value);
    const years = Number(yearsInput.value);
    const annualRate = Number(rateInput.value) / 100;

    if (outInitial) outInitial.textContent = currencyFmt.format(principal);
    if (outMonthly) outMonthly.textContent = currencyFmt.format(monthly);
    if (outYears) outYears.textContent = `${years} Years`;
    if (outRate) outRate.textContent = `${Number(rateInput.value).toFixed(1)}%`;

    const months = years * 12;
    const monthlyRate = annualRate / 12;

    let futureValue;
    if (monthlyRate === 0) {
      futureValue = principal + monthly * months;
    } else {
      const factor = Math.pow(1 + monthlyRate, months);
      futureValue = principal * factor + monthly * ((factor - 1) / monthlyRate);
    }

    const totalContributed = principal + monthly * months;
    const totalGrowth = Math.max(0, futureValue - totalContributed);
    const principalPct = futureValue > 0 ? Math.round((totalContributed / futureValue) * 100) : 100;
    const growthPct = Math.max(0, 100 - principalPct);

    if (totalEl) totalEl.textContent = currencyFmt.format(futureValue);
    if (contributedEl) contributedEl.textContent = currencyFmt.format(totalContributed);
    if (growthEl) growthEl.textContent = currencyFmt.format(totalGrowth);
    if (barPrincipal) barPrincipal.style.width = `${principalPct}%`;
    if (barGrowth) barGrowth.style.width = `${growthPct}%`;
  }

  [initialInput, monthlyInput, yearsInput, rateInput].forEach((input) => {
    if (input) input.addEventListener('input', updateCalculator);
  });
  updateCalculator();

  // 5. Accessible Contact Form Validation & Submission (Static + WordPress AJAX ready)
  const contactForm = document.getElementById('contact-form');
  const formStatus = document.getElementById('form-status');
  const submitBtn = document.getElementById('contact-submit');

  function setFieldError(field, errorId, message) {
    const errorEl = document.getElementById(errorId);
    if (field && field.setAttribute) {
      field.setAttribute('aria-invalid', message ? 'true' : 'false');
    }
    if (errorEl) {
      errorEl.textContent = message || '';
    }
  }

  function validateEmail(value) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value.trim());
  }

  if (contactForm) {
    contactForm.addEventListener('submit', async (event) => {
      event.preventDefault();

      const nameField = document.getElementById('full-name');
      const emailField = document.getElementById('email');
      const interestField = document.getElementById('interest');
      const messageField = document.getElementById('message');
      const consentField = document.getElementById('consent');

      let isValid = true;

      if (!nameField.value.trim() || nameField.value.trim().length < 2) {
        setFieldError(nameField, 'error-full-name', 'Please enter your full name.');
        isValid = false;
      } else {
        setFieldError(nameField, 'error-full-name', '');
      }

      if (!validateEmail(emailField.value)) {
        setFieldError(emailField, 'error-email', 'Please enter a valid email address.');
        isValid = false;
      } else {
        setFieldError(emailField, 'error-email', '');
      }

      if (!messageField.value.trim() || messageField.value.trim().length < 10) {
        setFieldError(messageField, 'error-message', 'Please share a brief note (at least 10 characters).');
        isValid = false;
      } else {
        setFieldError(messageField, 'error-message', '');
      }

      if (!consentField.checked) {
        setFieldError(consentField, 'error-consent', 'Please confirm consent so we can respond.');
        isValid = false;
      } else {
        setFieldError(consentField, 'error-consent', '');
      }

      if (!isValid) {
        if (formStatus) formStatus.hidden = true;
        return;
      }

      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.textContent = 'Sending...';
      }

      try {
        // Support WordPress AJAX handler when deployed inside WordPress theme
        if (window.meridianAjax && window.meridianAjax.ajaxUrl) {
          const payload = new URLSearchParams({
            action: 'meridian_contact',
            nonce: window.meridianAjax.nonce || '',
            fullName: nameField.value.trim(),
            email: emailField.value.trim(),
            interest: interestField ? interestField.value : '',
            message: messageField.value.trim(),
          });

          const response = await fetch(window.meridianAjax.ajaxUrl, {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
            body: payload.toString(),
          });
          const data = await response.json();
          if (!response.ok || !data.success) {
            throw new Error((data && data.data && data.data.message) || 'Submission failed.');
          }
        }

        if (formStatus) {
          formStatus.hidden = false;
          formStatus.className = 'form-status is-success';
          formStatus.textContent =
            'Thank you! Your inquiry has been received. A Meridian educator will respond within 1 business day.';
        }
        contactForm.reset();
      } catch (err) {
        if (formStatus) {
          formStatus.hidden = false;
          formStatus.className = 'form-status is-error';
          formStatus.textContent = err.message || 'Unable to submit right now. Please email hello@meridianacademy.io.';
        }
      } finally {
        if (submitBtn) {
          submitBtn.disabled = false;
          submitBtn.textContent = 'Send Inquiry';
        }
      }
    });
  }
})();
