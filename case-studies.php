<?php
/**
 * BusinessDoctor Client Case Studies Directory - Enterprise IT & Digital Services
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Enterprise Case Studies & Verified Client Outcomes — BusinessDoctor';
$pageDescription = 'Examine verified case studies of businesses scaled through custom web development, high-ROI digital marketing, UI/UX design, and marketplace acceleration.';
$canonicalUrl = appUrl('case-studies');

$cases = [];
try {
    $pdo = Database::getConnection();
    $stmt = $pdo->query("SELECT * FROM case_studies WHERE status = 'published' AND is_deleted = 0 ORDER BY sort_order ASC, id DESC");
    $cases = $stmt->fetchAll();
} catch (Exception $e) {}

/**
 * Safe URL generator for case study assets
 */
if (!function_exists('getCaseAssetUrl')) {
    function getCaseAssetUrl(string $path): string
    {
        $cleanPath = ltrim($path, '/');
        $segments = explode('/', $cleanPath);
        $encoded = array_map('rawurlencode', $segments);
        return appUrl(implode('/', $encoded));
    }
}

$bodyPage = 'case-studies';

require_once __DIR__ . '/includes/header.php';
?>

<!-- Header Hero -->
<section class="page-hero projects-page-hero">
  <div class="hero-atmosphere hero-atmosphere-subtle" aria-hidden="true">
    <span class="hero-particles"></span>
    <span class="hero-glow-blue"></span>
    <span class="hero-glow-lavender"></span>
    <span class="hero-wave hero-wave-one"></span>
    <span class="hero-wave hero-wave-two"></span>
  </div>
  <div class="section-kicker reveal-up"><span>01</span><span class="kicker-rule"></span><span>Verified client impact</span></div>
  <h1 class="page-title split-lines">Enterprise Execution. <br><em>Documented Outcomes.</em></h1>
  <p class="page-lede reveal-up">Real-world engineering, performance marketing, and digital operations case studies demonstrating how we eliminate operational bottlenecks and build scalable revenue engines.</p>
</section>

<!-- Case Studies Grid -->
<section class="section case-studies-section bg-ambient-shapes" id="case-studies">
  <div class="case-study-grid">
    <?php if (!empty($cases)): ?>
      <?php foreach ($cases as $c):
        $detailUrl = getCaseStudyUrl($c['slug']);
        $caseImg = !empty($c['featured_image']) ? $c['featured_image'] : 'uploads/cases/fintech-saas-funnel-architecture-cover.svg';
      ?>
        <article class="case-study-card tilt-card reveal-up">
          <a class="case-study-visual" href="<?= $detailUrl ?>" aria-label="<?= e($c['title']) ?>">
            <img src="<?= getCaseAssetUrl($caseImg) ?>" alt="<?= e($c['cover_image_alt'] ?: $c['title']) ?>" width="1280" height="720" loading="lazy" decoding="async">
          </a>
          <p class="case-category"><?= e($c['client_industry'] ?: $c['industry']) ?></p>
          <span class="case-verified">ILLUSTRATIVE</span>
          <h2 class="bd-case-title"><a href="<?= $detailUrl ?>"><?= e($c['title']) ?></a></h2>
          <?php if (!empty($c['outcome_metric'])): ?>
            <div class="case-metric">
              <span>
                <?php if (!empty($c['baseline_metric'])): ?><?= e($c['baseline_metric']) ?> &rarr; <?php endif; ?>
                <?= e($c['metric_label'] ?: 'Result') ?>
              </span>
              <strong><?= e($c['outcome_metric']) ?></strong>
            </div>
          <?php endif; ?>
          <p><?= e(mb_strimwidth($c['challenge'] ?: $c['project_summary'], 0, 160, '...')) ?></p>
          <div class="bd-case-footer">
            <span class="bd-pill"><?= e($c['practice_area'] ?: 'Enterprise Architecture') ?></span>
            <a class="text-link" href="<?= $detailUrl ?>">Examine Case Study <span>&nearr;</span></a>
          </div>
        </article>
      <?php endforeach; ?>
    <?php else: ?>
      <p class="bd-empty-state">No published case studies available at this time.</p>
    <?php endif; ?>
  </div>
</section>

<!-- Closing Consultation CTA -->
<section class="contact-banner final-roadmap" id="cta">
  <div class="banner-orb" aria-hidden="true"></div>
  <div class="banner-orb-lavender" aria-hidden="true"></div>
  <div class="section-kicker reveal-up"><span>02</span><span class="kicker-rule"></span><span>Your turn</span></div>
  <div class="banner-content reveal-up">
    <div>
      <h2>Ready to Engineer Measurable Outcomes for <em>Your Enterprise?</em></h2>
      <p>Schedule a diagnostic consultation with our enterprise technical leadership. We will audit your existing operations and design a high-ROI transformation roadmap.</p>
    </div>
    <div class="final-cta-actions">
      <a class="banner-cta magnetic" href="<?= appUrl('contact') ?>">Speak With a Practice Lead <i>&nearr;</i></a>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
