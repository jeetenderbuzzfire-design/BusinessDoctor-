<?php
/**
 * Shared Editorial Right Sidebar (Consultation Form + Dynamic TOC)
 * Reused across Blog Article detail pages and Case Study detail pages.
 */

$sidebarSource = $sidebarSource ?? 'editorial_sidebar';
$sidebarSourceUrl = $sidebarSourceUrl ?? '';
$sidebarBadge = $sidebarBadge ?? 'FREE STRATEGY CALL';
$sidebarTitle = $sidebarTitle ?? 'Talk to an Architect';
$sidebarDesc = $sidebarDesc ?? 'Get actionable advice on your digital performance and tech stack within 24 hours.';
$sidebarDefaultInterest = $sidebarDefaultInterest ?? 'Technical Architecture Audit';

$serviceOptions = [
    'Web Development & Engineering' => 'Web Development',
    'SEO Services in India' => 'SEO Services in India',
    'PPC Company in India' => 'PPC Company in India',
    'UI/UX & Brand Design' => 'UI/UX & Brand Design',
    'Technical Architecture Audit' => 'Architecture Consultation',
];
?>
<!-- Sidebar Column (Right): Form Above TOC -->
<aside class="blog-sidebar-column">
  <div class="blog-sidebar-sticky">

    <!-- Consultation Form Card (Above TOC) -->
    <div class="blog-sidebar-form-card">
      <div class="sidebar-form-badge">
        <span class="badge-dot"></span>
        <span><?= e($sidebarBadge) ?></span>
      </div>
      <h3 class="sidebar-form-title"><?= e($sidebarTitle) ?></h3>
      <p class="sidebar-form-desc"><?= e($sidebarDesc) ?></p>

      <form id="blogSidebarForm" method="POST" action="<?= appUrl('api/lead-popup-submit.php') ?>">
        <input type="hidden" name="csrf_token" value="<?= getCsrfToken() ?>">
        <input type="hidden" name="source" value="<?= e($sidebarSource) ?>">
        <input type="hidden" name="source_url" value="<?= e($sidebarSourceUrl) ?>">

        <!-- Anti-Spam Honeypots -->
        <div style="display:none;" aria-hidden="true">
          <input type="text" name="bdr_website_hp" tabindex="-1" autocomplete="off">
          <input type="text" name="bdr_company_hp" tabindex="-1" autocomplete="off">
        </div>

        <div class="sidebar-form-group">
          <input type="text" name="full_name" class="sidebar-form-input" placeholder="Your Full Name *" required>
        </div>

        <div class="sidebar-form-group">
          <input type="tel" name="phone" class="sidebar-form-input" placeholder="Phone Number (e.g. 9876543210) *" required>
        </div>

        <div class="sidebar-form-group">
          <input type="email" name="email" class="sidebar-form-input" placeholder="Work Email *" required>
        </div>

        <div class="sidebar-form-group">
          <select name="service_interest" class="sidebar-form-input sidebar-form-select">
            <?php foreach ($serviceOptions as $optVal => $optLabel): ?>
              <option value="<?= e($optVal) ?>"<?= ($sidebarDefaultInterest === $optVal) ? ' selected' : '' ?>><?= e($optLabel) ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <button type="submit" class="sidebar-form-btn" id="sidebarFormBtn">
          <span>Request Strategy Call</span>
          <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
        </button>

        <div id="sidebarFormMsg" class="sidebar-form-msg" style="display: none;"></div>

        <div class="sidebar-privacy-note">
          <svg viewBox="0 0 24 24" width="11" height="11" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
          <span>100% confidential. No spam ever.</span>
        </div>
      </form>
    </div>

    <!-- Dynamic Table of Contents (Directly below Form Card) -->
    <nav id="page-toc-card" class="page-toc-card" style="display: none;" aria-label="Table of Contents"></nav>

  </div>
</aside>

<script>
  (function() {
    const sidebarForm = document.getElementById('blogSidebarForm');
    if (!sidebarForm || sidebarForm.dataset.bdBound === '1') return;
    sidebarForm.dataset.bdBound = '1';

    sidebarForm.addEventListener('submit', function(e) {
      e.preventDefault();
      const btn = document.getElementById('sidebarFormBtn');
      const msg = document.getElementById('sidebarFormMsg');
      const originalBtnText = btn.innerHTML;

      btn.disabled = true;
      btn.innerHTML = '<span>Sending Request...</span>';
      msg.style.display = 'none';

      const formData = new FormData(sidebarForm);

      fetch(sidebarForm.action, {
        method: 'POST',
        body: formData,
        headers: {
          'Accept': 'application/json'
        }
      })
      .then(function(res) {
        return res.json().then(function(data) {
          return { ok: res.ok, status: res.status, data: data };
        });
      })
      .then(function(result) {
        if (result.ok && result.data.success) {
          msg.className = 'sidebar-form-msg success';
          msg.textContent = result.data.message || 'Thank you! Your consultation request has been submitted. We will connect with you shortly.';
          msg.style.display = 'block';
          sidebarForm.reset();
          btn.innerHTML = '<span>Request Sent ✓</span>';
        } else {
          msg.className = 'sidebar-form-msg error';
          msg.textContent = (result.data && result.data.message) ? result.data.message : 'Submission failed. Please check your inputs and try again.';
          msg.style.display = 'block';
          btn.disabled = false;
          btn.innerHTML = originalBtnText;
        }
      })
      .catch(function() {
        msg.className = 'sidebar-form-msg error';
        msg.textContent = 'Connection error. Please try again or reach out via our contact page.';
        msg.style.display = 'block';
        btn.disabled = false;
        btn.innerHTML = originalBtnText;
      });
    });
  })();
</script>
