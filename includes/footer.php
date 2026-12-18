<?php
/**
 * BusinessDoctor Global Footer Template
 */

declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';

$practices = getPracticeAreas();
?>
</main>

<footer class="site-footer">
  <div class="footer-main">
    <div class="footer-intro">
      <a class="site-logo footer-logo" href="<?= appUrl() ?>" aria-label="BusinessDoctor Home">
        <img class="bd-logo-img" src="<?= getAssetUrl('assets/img/bdr_logo_dark.png') ?>" alt="BusinessDoctor Logo" width="1970" height="1173" loading="lazy">
      </a>
      <p>
        Established international IT solutions and digital growth firm. We engineer high-performance web software,
        execute data-driven digital marketing, design distinctive brand systems, and scale multi-channel marketplace
        operations.
      </p>
      <p class="bd-footer-status"><span class="bd-status-dot" aria-hidden="true"></span>ENTERPRISE ENGINEERING &amp; DIGITAL OPERATIONS ACTIVE 24/7</p>
    </div>

    <div class="footer-column">
      <h2>Enterprise</h2>
      <a href="<?= appUrl('about') ?>">About BusinessDoctor</a>
      <a href="<?= appUrl('case-studies') ?>">Client Case Studies</a>
      <a href="<?= getBlogListingUrl() ?>">Blogs &amp; Resources</a>
      <a href="<?= appUrl('contact') ?>">Consultation &amp; Contact</a>
    </div>

    <div class="footer-column footer-services">
      <h2>IT &amp; Digital Disciplines</h2>
      <?php foreach ($practices as $slug => $p): ?>
        <a href="<?= getServiceUrl($slug) ?>"><?= e($p['name']) ?></a>
      <?php endforeach; ?>
    </div>

    <div class="footer-column footer-contact">
      <h2>Perspectives Newsletter</h2>
      <p>Subscribe to our executive brief covering software engineering architectures, SEO algorithms, and digital growth frameworks.</p>
      <form class="newsletter-form bd-newsletter-form" action="<?= appUrl('api/newsletter-subscribe.php') ?>" method="POST">
        <input type="hidden" name="csrf_token" value="<?= getCsrfToken() ?>">
        <input type="email" name="email" required placeholder="executive@enterprise.com" aria-label="Email address">
        <button type="submit">Subscribe</button>
      </form>
    </div>
  </div>
  <div class="footer-bottom">
    <span>&copy; <?= date('Y') ?> <?= e(APP_LEGAL_NAME) ?>. All rights reserved.</span>
    <div class="bd-footer-legal">
      <a href="<?= appUrl('contact') ?>">Terms of Engagement</a>
      <a href="<?= appUrl('contact') ?>">Privacy &amp; Governance</a>
      <a href="<?= appUrl('contact') ?>">Security Compliance</a>
      <a href="#top">Back to top <span aria-hidden="true">&uarr;</span></a>
    </div>
  </div>
</footer>

<!-- Floating quick-contact channels -->
<aside class="floating-contact-widget" aria-label="Quick Contact Channels">
  <a href="tel:<?= e(APP_CALL_NUMBER) ?>" class="floating-contact-btn floating-call-btn"
    aria-label="Call BusinessDoctor at <?= e(APP_PHONE) ?>" title="Call BusinessDoctor (<?= e(APP_PHONE) ?>)">
    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
  </a>
  <a href="https://wa.me/<?= e(APP_WHATSAPP_NUMBER) ?>?text=<?= urlencode(APP_WHATSAPP_MESSAGE) ?>"
    target="_blank" rel="noopener noreferrer" class="floating-contact-btn floating-wa-btn"
    aria-label="Chat with BusinessDoctor on WhatsApp" title="Chat on WhatsApp">
    <svg width="25" height="25" viewBox="0 0 24 24" fill="currentColor"><path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91C2.13 13.66 2.59 15.36 3.45 16.86L2.05 22L7.3 20.62C8.75 21.41 10.38 21.83 12.04 21.83C17.5 21.83 21.95 17.38 21.95 11.92C21.95 9.27 20.92 6.78 19.05 4.91C17.18 3.03 14.69 2 12.04 2M12.05 3.67C14.25 3.67 16.31 4.53 17.87 6.09C19.42 7.65 20.28 9.72 20.28 11.92C20.28 16.46 16.58 20.15 12.04 20.15C10.56 20.15 9.11 19.76 7.85 19L7.55 18.83L4.43 19.65L5.26 16.61L5.06 16.29C4.24 15 3.8 13.47 3.8 11.91C3.81 7.37 7.5 3.67 12.05 3.67M9.53 7.34C9.36 7.34 9.09 7.4 8.87 7.65C8.65 7.89 8.02 8.48 8.02 9.71C8.02 10.94 8.91 12.13 9.03 12.29C9.15 12.46 10.8 15.01 13.32 16.1C13.92 16.36 14.39 16.51 14.75 16.63C15.35 16.82 15.9 16.79 16.34 16.73C16.82 16.66 17.82 16.12 18.03 15.54C18.24 14.95 18.24 14.45 18.18 14.35C18.12 14.24 17.95 14.18 17.7 14.05C17.44 13.93 16.19 13.31 15.96 13.23C15.73 13.14 15.56 13.1 15.4 13.35C15.23 13.6 14.76 14.18 14.61 14.35C14.46 14.52 14.31 14.54 14.06 14.42C13.8 14.29 13 14.03 12.04 13.17C11.3 12.5 10.79 11.68 10.65 11.43C10.5 11.18 10.63 11.04 10.76 10.92C10.88 10.8 11.02 10.61 11.16 10.45C11.3 10.28 11.34 10.16 11.43 9.99C11.51 9.83 11.47 9.68 11.41 9.56C11.34 9.44 10.85 8.24 10.64 7.74C10.44 7.26 10.24 7.32 10.09 7.32C9.94 7.32 9.77 7.34 9.53 7.34Z"/></svg>
  </a>
</aside>

<!-- Lead Generation Popup Modal -->
<?php require_once __DIR__ . '/lead-popup.php'; ?>
<script src="<?= getAssetUrl('assets/js/lead-popup.js') ?>?v=<?= (string) @filemtime(__DIR__ . '/../assets/js/lead-popup.js') ?>"></script>
<script src="<?= getAssetUrl('assets/js/form-handler.js') ?>?v=<?= (string) @filemtime(__DIR__ . '/../assets/js/form-handler.js') ?>"></script>
<?php if (!empty($bodyServiceSlug)): ?>
<script src="<?= getAssetUrl('assets/js/services-interactive.js') ?>?v=<?= (string) @filemtime(__DIR__ . '/../assets/js/services-interactive.js') ?>"></script>
<?php endif; ?>
<script>
  // Design CTAs marked data-open-enquiry open the existing consultation popup.
  document.addEventListener('click', function (event) {
    var trigger = event.target.closest('[data-open-enquiry]');
    if (!trigger || typeof window.bdrShowLeadPopup !== 'function') return;
    event.preventDefault();
    window.bdrShowLeadPopup();
  });
</script>
</body>

</html>
