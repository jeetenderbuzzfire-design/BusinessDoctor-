<?php
/**
 * BusinessDoctor Service Detail View - Enterprise IT & Digital Services
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

// 1. Permanent Redirects from non-canonical URL formats
// All service detail pages follow the canonical URL structure: /service/{service-slug}
$reqUri = $_SERVER['REQUEST_URI'] ?? '';
$reqPath = parse_url($reqUri, PHP_URL_PATH) ?? '';
$rawSlug = trim($_GET['slug'] ?? '');

// Clean base slug
$baseRawSlug = $rawSlug;
if (str_starts_with($baseRawSlug, 'service/')) {
    $baseRawSlug = substr($baseRawSlug, 8);
}
if (str_ends_with($baseRawSlug, '-company-in-india')) {
    $baseRawSlug = substr($baseRawSlug, 0, -17);
} elseif (str_ends_with($baseRawSlug, '-services-in-india')) {
    $baseRawSlug = substr($baseRawSlug, 0, -18);
}
if (str_starts_with($baseRawSlug, 'company/')) {
    $baseRawSlug = substr($baseRawSlug, 8);
} elseif (str_starts_with($baseRawSlug, 'services/')) {
    $baseRawSlug = substr($baseRawSlug, 9);
}
$baseRawSlug = trim($baseRawSlug, '/');

// Validate and fetch practice
if ($baseRawSlug === '' || $baseRawSlug === 'digital-marketing') {
    header("Location: " . getServicesOverviewUrl(), true, 301);
    exit;
}

$practice = getPracticeBySlug($baseRawSlug);

// If client requested via legacy patterns or query param or alias, 301 redirect to canonical
if ($practice) {
    $canonicalUrl = getServiceUrl($practice['slug']);
    $canonicalPath = parse_url($canonicalUrl, PHP_URL_PATH);
    if ($reqPath !== $canonicalPath) {
        $qs = !empty($_SERVER['QUERY_STRING']) && strpos($_SERVER['QUERY_STRING'], 'slug=') === false ? '?' . $_SERVER['QUERY_STRING'] : '';
        header("Location: " . $canonicalUrl . $qs, true, 301);
        exit;
    }
}

$slug = $baseRawSlug;

$practice = getPracticeBySlug($slug);

if (!$practice) {
    http_response_code(404);
    $pageTitle = 'Service Not Found — BusinessDoctor';
    $pageDescription = 'The requested practice area could not be found. Explore our enterprise IT and digital capabilities.';
    $canonicalUrl = getServicesOverviewUrl();
    $bodyPage = 'services';
    require_once __DIR__ . '/includes/header.php';
    ?>
    <section class="page-hero services-page-hero">
      <div class="hero-atmosphere hero-atmosphere-subtle" aria-hidden="true">
        <span class="hero-particles"></span>
        <span class="hero-glow-blue"></span>
        <span class="hero-glow-lavender"></span>
      </div>
      <div class="section-kicker"><span>HTTP 404 &mdash; PRACTICE AREA NOT FOUND</span></div>
      <h1 class="page-title">Capability Not Recognized</h1>
      <p class="page-lede">The service discipline <code><?= e($slug) ?></code> is not part of our enterprise roadmap, or the URL has changed.</p>
      <div class="service-hero-actions">
        <a href="<?= getServicesOverviewUrl() ?>" class="bd-cta-btn magnetic">Explore All Capabilities <span class="btn-arrow" aria-hidden="true">&nearr;</span></a>
        <a href="<?= appUrl('contact') ?>" class="bd-cta-secondary magnetic">Inquire About Custom Engineering <span class="btn-arrow" aria-hidden="true">&rarr;</span></a>
      </div>
    </section>
    <?php
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

$canonicalUrl = getServiceUrl($practice['slug']);
$pageTitle = $practice['name'] . ' — BusinessDoctor Enterprise Capabilities';
$pageDescription = $practice['summary'];

// Get related case study if available
$relatedCase = null;
try {
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare("SELECT * FROM case_studies WHERE practice_area LIKE ? LIMIT 1");
    $stmt->execute(['%' . $practice['short_title'] . '%']);
    $relatedCase = $stmt->fetch();
    if (!$relatedCase) {
        $stmt = $pdo->query("SELECT * FROM case_studies LIMIT 1");
        $relatedCase = $stmt->fetch();
    }
} catch (Exception $e) {}

// Page content file has the same name as the URL: service/{page-name}.php
$servicePartial = getServiceContentFile($practice['slug']);
$serviceHtml = file_exists($servicePartial) ? (string)file_get_contents($servicePartial) : '';

$bodyPage = 'services';
$bodyServiceSlug = file_exists($servicePartial) ? $practice['slug'] : '';

$schemaPageKey = 'service-detail';
$schemaContextData = [
    'title' => $practice['name'],
    'summary' => $practice['summary'],
    'canonical_url' => $canonicalUrl,
    'slug' => $practice['slug'],
    'html_content' => $serviceHtml
];

require_once __DIR__ . '/includes/header.php';

if (file_exists($servicePartial)) {
    // Render the service content and place the lead form in the hero, in place of the hero visual.
    ob_start();
    require $servicePartial;
    $servicePageHtml = (string) ob_get_clean();

    ob_start();
    require __DIR__ . '/includes/partials/service-hero-form.php';
    $heroFormHtml = (string) ob_get_clean();

    // Hero layout: lead form takes the right column in place of the hero visual.
    $visualPos = strpos($servicePageHtml, '<div class="srv-hero-visual"');
    if ($visualPos !== false) {
        // Find the balanced end of the visual block (count nested <div> / </div>).
        $depth = 0;
        $visualEnd = false;
        $offset = $visualPos;
        while (preg_match('#<div\b|</div>#i', $servicePageHtml, $m, PREG_OFFSET_CAPTURE, $offset)) {
            $tagPos = $m[0][1];
            $depth += (strtolower($m[0][0]) === '</div>') ? -1 : 1;
            $offset = $tagPos + strlen($m[0][0]);
            if ($depth === 0) {
                $visualEnd = $offset;
                break;
            }
        }

        if ($visualEnd !== false) {
            // Right column: the form replaces the hero visual (the visual is not shown anywhere).
            $servicePageHtml = substr($servicePageHtml, 0, $visualPos) . $heroFormHtml . substr($servicePageHtml, $visualEnd);
        } else {
            $servicePageHtml = substr($servicePageHtml, 0, $visualPos) . $heroFormHtml . substr($servicePageHtml, $visualPos);
        }
    } else {
        $servicePageHtml = $heroFormHtml . $servicePageHtml;
    }

    echo '<div class="srv-wrapper">' . $servicePageHtml . '</div>';
} else {
?>
<!-- Practice Hero Banner -->
<section class="page-hero service-detail-hero">
  <div class="hero-atmosphere hero-atmosphere-subtle" aria-hidden="true">
    <span class="hero-particles"></span>
    <span class="hero-glow-blue"></span>
    <span class="hero-glow-lavender"></span>
  </div>
  <nav class="breadcrumbs" aria-label="Breadcrumb">
    <a href="<?= appUrl() ?>">Home</a><span aria-hidden="true">›</span>
    <a href="<?= getServicesOverviewUrl() ?>">Services</a><span aria-hidden="true">›</span>
    <span aria-current="page"><?= e($practice['short_title'] ?? $practice['name']) ?></span>
  </nav>
  <div class="section-kicker"><span><?= e($practice['tagline']) ?></span></div>
  <h1 class="page-title"><?= e($practice['name']) ?></h1>
  <p class="page-lede"><?= e($practice['description']) ?></p>
  <div class="service-hero-actions">
    <a href="<?= appUrl('contact') ?>" class="bd-cta-btn magnetic">Request a Project Proposal <span class="btn-arrow" aria-hidden="true">&nearr;</span></a>
  </div>
</section>

<!-- Practice Scope & Deliverables (Default Fallback) -->
<section class="section section-tint">
  <div class="section-header">
    <p class="section-kicker reveal-up">COMPREHENSIVE CAPABILITIES</p>
    <h2 class="display-heading heading-gradient reveal-up">Service Deliverables &amp; Execution Scope</h2>
  </div>
  <div class="service-features-grid">
    <?php foreach ($practice['deliverables'] as $idx => $deliv): ?>
      <article class="service-box-item reveal-up">
        <div class="card-badge-row"><span class="service-box-num">0<?= $idx + 1 ?></span></div>
        <h3><?= e($deliv) ?></h3>
        <p>Delivered by specialized engineers and digital strategists adhering to modern web and marketing best practices.</p>
      </article>
    <?php endforeach; ?>
  </div>
</section>
<?php } ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>