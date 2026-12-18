<?php
/**
 * Service page hero lead form (right column of every service detail hero).
 * Posts to api/lead-popup-submit.php (CSRF + honeypot protected).
 *
 * Expects: $practice (array), $canonicalUrl (string)
 */

$heroFormService = (string) ($practice['name'] ?? 'Free Consultation');
?>
<div class="bd-hero-form-card" id="service-enquiry-form">
  <span class="bd-hero-form-badge">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9.937 15.5A2 2 0 0 0 8.5 14.063l-6.135-1.582a.5.5 0 0 1 0-.962L8.5 9.936A2 2 0 0 0 9.937 8.5l1.582-6.135a.5.5 0 0 1 .963 0L14.063 8.5A2 2 0 0 0 15.5 9.937l6.135 1.581a.5.5 0 0 1 0 .964L15.5 14.063a2 2 0 0 0-1.437 1.437l-1.582 6.135a.5.5 0 0 1-.963 0z"/></svg>
    FREE STRATEGY SESSION
  </span>
  <h2 class="bd-hero-form-title">Let's Grow Your Business Together</h2>
  <p class="bd-hero-form-desc">Tell us a little about your requirements. Our team will connect with you to discuss the right digital solution for your business.</p>

  <form class="bd-hero-form" id="bdServiceHeroForm" method="POST" action="<?= e(appUrl('api/lead-popup-submit.php')) ?>" novalidate>
    <input type="hidden" name="csrf_token" value="<?= getCsrfToken() ?>">
    <input type="hidden" name="source" value="service_hero_form">
    <input type="hidden" name="source_url" value="<?= e($canonicalUrl) ?>">
    <input type="hidden" name="service_interest" value="<?= e($heroFormService) ?>">
    <div style="display:none" aria-hidden="true">
      <input type="text" name="bdr_website_hp" tabindex="-1" autocomplete="off">
      <input type="text" name="bdr_company_hp" tabindex="-1" autocomplete="off">
    </div>

    <label class="bd-hero-field" for="bdHeroName">
      <span class="bd-hero-label"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>Full Name <b>*</b></span>
      <input type="text" id="bdHeroName" name="full_name" placeholder="e.g. Rahul Sharma" autocomplete="name" required>
    </label>

    <div class="bd-hero-row">
      <label class="bd-hero-field" for="bdHeroEmail">
        <span class="bd-hero-label"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>Email Address <b>*</b></span>
        <input type="email" id="bdHeroEmail" name="email" placeholder="e.g. rahul@company.com" autocomplete="email" required>
      </label>
      <label class="bd-hero-field" for="bdHeroPhone">
        <span class="bd-hero-label"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.12.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.58 2.81.7A2 2 0 0 1 22 16.92Z"/></svg>Contact Number <b>*</b></span>
        <input type="tel" id="bdHeroPhone" name="phone" placeholder="+91 98765 43210" autocomplete="tel" maxlength="15" required>
      </label>
    </div>

    <label class="bd-hero-field" for="bdHeroMessage">
      <span class="bd-hero-label"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>Project Requirements</span>
      <textarea id="bdHeroMessage" name="message" rows="2" placeholder="Briefly describe your goals, timeline, or project requirements..."></textarea>
    </label>

    <button type="submit" class="bd-hero-submit">
      <span class="bd-hero-submit-text">Request a Free Consultation</span>
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14.536 21.686a.5.5 0 0 0 .937-.024l6.5-19a.496.496 0 0 0-.635-.635l-19 6.5a.5.5 0 0 0-.024.937l7.93 3.18a2 2 0 0 1 1.112 1.11z"/><path d="m21.854 2.147-10.94 10.939"/></svg>
    </button>
    <p class="bd-hero-status" role="status" aria-live="polite"></p>
    <p class="bd-hero-privacy">Your information is safe with us. We will only use it to contact you regarding your enquiry.</p>
  </form>
</div>

<script>
  (function () {
    var form = document.getElementById('bdServiceHeroForm');
    if (!form || form.dataset.bdBound === '1') return;
    form.dataset.bdBound = '1';
    var status = form.querySelector('.bd-hero-status');
    var btn = form.querySelector('.bd-hero-submit');
    var btnText = btn.querySelector('.bd-hero-submit-text');
    var original = btnText.textContent;

    var setStatus = function (type, text) {
      status.className = 'bd-hero-status' + (type ? ' is-' + type : '');
      status.textContent = text;
    };

    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var name = form.full_name.value.trim();
      var email = form.email.value.trim();
      var phone = form.phone.value.replace(/[\s-]/g, '');
      if (name.length < 2) { setStatus('error', 'Please enter your full name (at least 2 characters).'); form.full_name.focus(); return; }
      if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) { setStatus('error', 'Please provide a valid business or personal email address.'); form.email.focus(); return; }
      if (!/^(?:\+91|0)?[6-9]\d{9}$/.test(phone)) { setStatus('error', 'Please enter a valid 10-digit Indian mobile number (e.g., 9876543210 or +91 98765 43210).'); form.phone.focus(); return; }

      btn.disabled = true;
      btnText.textContent = 'Submitting...';
      setStatus('', '');

      fetch(form.action, { method: 'POST', body: new FormData(form), headers: { 'Accept': 'application/json' } })
        .then(function (res) { return res.json().then(function (data) { return { ok: res.ok, data: data }; }); })
        .then(function (r) {
          if (r.ok && r.data && r.data.success) {
            setStatus('success', r.data.message || 'Thank you! Your consultation request has been submitted.');
            form.reset();
          } else {
            var msg = (r.data && r.data.message) ? r.data.message : 'Submission failed. Please check your inputs and try again.';
            if (r.data && r.data.errors) { msg = Object.values(r.data.errors)[0] || msg; }
            setStatus('error', msg);
          }
        })
        .catch(function () { setStatus('error', 'Connection error. Please try again or reach out via our contact page.'); })
        .finally(function () { btn.disabled = false; btnText.textContent = original; });
    });
  })();
</script>
