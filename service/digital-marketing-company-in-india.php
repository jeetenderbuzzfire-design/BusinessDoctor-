<?php
/**
 * BusinessDoctor IT & Digital Services Overview Page
 * Enterprise IT Solutions & Digital Services Practice
 */

declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/config.php';
require_once dirname(__DIR__) . '/includes/db.php';
require_once dirname(__DIR__) . '/includes/functions.php';

// Canonical URL: /service/digital-marketing-company-in-india (this file has the same name).
// Every other way of reaching this file (/services, /services.php, /company, /company-in-india,
// /digital-marketing-company-in-india, a trailing slash or this .php file directly) gets a 301
// to the canonical URL. Built with getServicesOverviewUrl(), so the local base path is kept.
$canonicalUrl = getServicesOverviewUrl();
$canonicalPath = parse_url($canonicalUrl, PHP_URL_PATH);
$reqPath = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?? '';

if ($reqPath !== $canonicalPath) {
    $qs = !empty($_SERVER['QUERY_STRING']) ? '?' . $_SERVER['QUERY_STRING'] : '';
    header("Location: " . $canonicalUrl . $qs, true, 301);
    exit;
}

$pageTitle = 'Digital Marketing Company in India That Turns Clicks Into Customers — BusinessDoctor';
$pageDescription = 'Business Doctor provides digital marketing services in India. We provide services like seo, social media marketing, content marketing, email marketing, lead generation, web development, graphic design, etc.';
$schemaPageKey = 'services';

$practices = getPracticeAreas(true);

$bodyPage = 'services';

$bentoLayout = ['bento-seo', 'bento-ppc', 'bento-web', 'bento-social', 'bento-smo', 'bento-ecom', 'bento-gbp', 'bento-design', 'bento-video', 'bento-photo'];

require_once dirname(__DIR__) . '/includes/header.php';
?>

<!-- Services Hero -->
<section class="page-hero services-page-hero services-hero-split">
  <div class="hero-atmosphere hero-atmosphere-subtle" aria-hidden="true">
    <span class="hero-particles"></span>
    <span class="hero-glow-blue"></span>
    <span class="hero-glow-lavender"></span>
    <span class="hero-wave hero-wave-one"></span>
    <span class="hero-wave hero-wave-two"></span>
  </div>
  <div class="page-hero-copy services-hero-copy">
    <div class="section-kicker reveal-up"><span>01</span><span class="kicker-rule"></span><span>Digital marketing services in India</span></div>
    <h1 class="page-title split-lines">Digital Marketing Company in India <br><em>That Turns Clicks Into Customers</em></h1>
    <p class="page-lede reveal-up">Business Doctor provides digital marketing services in India. We provide services like seo, social media marketing, content marketing, email marketing, lead generation, web development, graphic design, etc. We manage everything from website development to social media marketing. We customize everything according to your needs and your business's needs so that you get quality leads and potential customers.</p>
  </div>
  <div class="services-hero-form">
    <?php $practice = ['name' => 'Digital Marketing Services']; require dirname(__DIR__) . '/includes/partials/service-hero-form.php'; unset($practice); ?>
  </div>
</section>

<!-- Services List -->
<section class="section capabilities-section section-tint bg-ambient-particles" id="capabilities">
  <?php $practiceList = array_values($practices); ?>
  <nav class="services-toc reveal-up" aria-label="Table of Contents">
    <div class="services-toc-head">
      <span class="services-toc-title">Table of Contents</span>
      <span class="services-toc-meta" id="tocActiveLabel"><?= $practiceList ? e($practiceList[0]['number'] . ' ' . $practiceList[0]['name']) : '' ?></span>
    </div>
    <div class="services-toc-list">
      <?php foreach ($practices as $slug => $p): ?>
        <a class="services-toc-link" href="#<?= e($slug) ?>" data-toc-title="<?= e($p['number'] . ' ' . $p['name']) ?>"><span><?= e($p['number']) ?></span> <?= e($p['short_title'] ?? $p['name']) ?></a>
      <?php endforeach; ?>
    </div>
  </nav>

  <div class="bento-grid bento-grid-detailed">
    <?php $i = 0; foreach ($practices as $slug => $p):
      $layoutClass = $bentoLayout[$i % count($bentoLayout)];
      $i++; ?>
      <article class="bento-card bento-detailed <?= $layoutClass ?> tilt-card reveal-up" id="<?= e($slug) ?>">
        <div class="bento-head">
          <span class="bento-num"><?= e($p['number']) ?></span>
          <span class="bento-tag">Discipline // <?= e($p['number']) ?> &bull; <?= e($p['tagline']) ?></span>
          <span class="service-mini-icon" aria-hidden="true"><?= $p['icon'] ?? '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>' ?></span>
        </div>
        <div class="bento-visual" aria-hidden="true">
          <img src="<?= bdServiceImage($slug) ?>" alt="" width="420" height="280" loading="<?= $i === 1 ? 'eager' : 'lazy' ?>" decoding="async">
        </div>
        <div class="bento-body">
          <h2><?= e($p['name']) ?></h2>
          <p class="bento-intro-lead"><?= e($p['description']) ?></p>
          <div class="service-breakdown-grid">
            <div class="service-info-block">
              <span class="info-label">Key Deliverables &amp; Scope</span>
              <ul class="service-features-list">
                <?php foreach ($p['deliverables'] as $item): ?>
                  <li><?= e($item) ?></li>
                <?php endforeach; ?>
              </ul>
            </div>
            <div class="service-info-block service-growth-box">
              <span class="info-label">Performance Benchmarks</span>
              <?php if (!empty($p['kpis'][0])): ?>
                <p class="bd-kpi-label">Key Performance Commitment</p>
                <p class="bd-kpi-value"><?= e($p['kpis'][0]) ?></p>
              <?php endif; ?>
              <?php if (count($p['kpis']) > 1): ?>
                <p class="bd-kpi-label">Technical Standards</p>
                <div class="bento-chips">
                  <?php for ($k = 1; $k < count($p['kpis']); $k++): ?>
                    <span><?= e($p['kpis'][$k]) ?></span>
                  <?php endfor; ?>
                </div>
              <?php endif; ?>
              <p class="bd-kpi-foot">Managed by dedicated senior tech leads</p>
            </div>
          </div>
        </div>
        <div class="service-card-actions">
          <a class="service-btn-primary magnetic" href="<?= getServiceUrl($slug) ?>">View Full <?= e($p['short_title']) ?> Roadmap <span aria-hidden="true">&nearr;</span></a>
          <a class="service-btn-link" href="<?= appUrl('contact') ?>">Request Project Scope <span aria-hidden="true">&nearr;</span></a>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
</section>

<!-- Quote & Audit CTA -->
<section class="contact-banner final-roadmap" id="cta">
  <div class="banner-orb" aria-hidden="true"></div>
  <div class="banner-orb-lavender" aria-hidden="true"></div>
  <div class="section-kicker reveal-up"><span>02</span><span class="kicker-rule"></span><span>Let&rsquo;s begin</span></div>
  <div class="banner-content reveal-up">
    <div>
      <h2>Need a Custom IT or Digital Marketing Solution for <em>Your Business?</em></h2>
      <p>Every business has different goals and we customise every project according to your needs because we believe that every business needs a different strategy to grow. Business Doctor is a digital marketing company in india that provides you with the best digital marketing services in india</p>
    </div>
    <div class="final-cta-actions">
      <a class="banner-cta magnetic" href="<?= appUrl('contact') ?>">Get a Project Consultation <i>&nearr;</i></a>
      <a class="final-secondary magnetic" href="<?= appUrl('case-studies') ?>">View Client Case Studies <span>&nearr;</span></a>
    </div>
  </div>
</section>

<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>
