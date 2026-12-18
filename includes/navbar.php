<?php
/**
 * BusinessDoctor Navigation — Top bar, sticky header and services mega menu.
 */

declare(strict_types=1);

require_once __DIR__ . '/functions.php';

$practiceAreas = getPracticeAreas();

// Services overview page (Digital Marketing Company in India) is listed first in the mega menu.
$megaItems = ['__overview' => [
    'name'    => 'Digital Marketing Company in India',
    'summary' => 'Business Doctor provides digital marketing services in India.',
    'icon'    => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v18h18"/><path d="m7 14 4-4 3 3 5-6"/></svg>',
    'url'     => getServicesOverviewUrl(),
]] + $practiceAreas;

// Split the practice areas into three balanced mega menu columns.
$megaColumns = array_chunk($megaItems, (int) max(1, ceil(count($megaItems) / 3)), true);

$navIcon = static function (string $svg): string {
    $svg = preg_replace('/\s+(width|height|style)=["\'][^"\']*["\']/i', '', $svg) ?? '';
    return preg_replace('/<svg\b/i', '<svg width="15" height="15"', $svg, 1) ?? '';
};
?>
<!-- TOP CONTACT & ANNOUNCEMENT BAR -->
<div class="top-bar" role="region" aria-label="Contact and promotional announcement">
  <div class="top-bar-inner">
    <div class="top-bar-left">
      <a class="top-bar-contact-link" href="mailto:<?= e(APP_EMAIL) ?>" aria-label="Email BusinessDoctor">
        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
          <rect x="3" y="5" width="18" height="14" rx="2.5" stroke="currentColor" stroke-width="1.8" />
          <path d="m4 7 8 6 8-6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
        </svg>
        <span><?= e(APP_EMAIL) ?></span>
      </a>
      <span class="top-bar-sep" aria-hidden="true"></span>
      <a class="top-bar-contact-link" href="tel:<?= e(APP_CALL_NUMBER) ?>" aria-label="Call BusinessDoctor">
        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
          <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.12.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.58 2.81.7A2 2 0 0 1 22 16.92Z" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
        </svg>
        <span><?= e(APP_PHONE) ?></span>
      </a>
    </div>

    <div class="top-bar-center">
      <span class="top-bar-badge">
        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
          <path d="M12 2l1.8 4.4L18.2 8.2l-4.4 1.8L12 14.4l-1.8-4.4-4.4-1.8 4.4-1.8L12 2Z" fill="currentColor" />
          <path d="M19 14l.9 2.1L22 17l-2.1.9L19 20l-.9-2.1L16 17l2.1-.9L19 14Z" fill="currentColor" />
        </svg>
        FREE STRATEGY SESSION
      </span>
      <span class="top-bar-text">Not sure what you need?</span>
      <a class="top-bar-cta" href="<?= appUrl('contact') ?>">Get a Free Consultation</a>
    </div>
  </div>
</div>

<header class="site-header" id="siteHeader">
  <div class="site-header-inner">
    <a class="site-logo" href="<?= appUrl() ?>" aria-label="BusinessDoctor Home">
      <img class="bd-logo-img" src="<?= getAssetUrl('assets/img/bdr_logo_dark.png') ?>" alt="BusinessDoctor Logo" width="1970" height="1173">
    </a>
    <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-navigation" aria-label="Open navigation menu"><span></span><span></span><span></span></button>
    <nav class="site-nav" id="site-navigation" aria-label="Main Navigation">
      <a class="nav-link" data-page-link="home" href="<?= appUrl() ?>">Home</a>
      <a class="nav-link" data-page-link="about" href="<?= appUrl('about') ?>">About Us</a>
      <div class="nav-mega-item">
        <button class="nav-mega-trigger" data-page-link="services" type="button" aria-expanded="false" aria-controls="services-mega-menu">Services <svg class="dropdown-chevron" viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg></button>
        <div class="mega-menu bd-mega-menu" id="services-mega-menu" role="region" aria-label="Digital Marketing Services">
          <div class="mega-menu-inner">
            <?php foreach ($megaColumns as $column): ?>
              <div class="mega-menu-col">
                <?php foreach ($column as $slug => $p):
                  $displayTitle = ($slug === 'smo') ? 'SMO' : $p['name']; ?>
                  <a class="mega-link" href="<?= $p['url'] ?? getServiceUrl($slug) ?>">
                    <span class="mega-icon" aria-hidden="true"><?= $navIcon((string) ($p['icon'] ?? '')) ?></span>
                    <span class="bd-mega-text"><strong><?= e($displayTitle) ?></strong><small><?= e($p['summary'] ?? '') ?></small></span>
                  </a>
                <?php endforeach; ?>
              </div>
            <?php endforeach; ?>
          </div>
          <div class="mega-menu-footer">
            <span class="mega-menu-footer-note">Not sure what you need?</span>
            <a class="mega-menu-all" href="<?= appUrl('contact') ?>">Get a Free Consultation <span aria-hidden="true">&rarr;</span></a>
          </div>
        </div>
      </div>
      <a class="nav-link" data-page-link="case-studies" href="<?= appUrl('case-studies') ?>">Case Studies</a>
      <a class="nav-link" data-page-link="blog" href="<?= getBlogListingUrl() ?>">Blog</a>
      <a class="nav-link" data-page-link="contact" href="<?= appUrl('contact') ?>">Contact</a>
      <a class="nav-cta magnetic" href="<?= appUrl('contact') ?>">Start a Project <span aria-hidden="true">&nearr;</span></a>
    </nav>
  </div>
</header>
