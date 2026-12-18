<?php
/**
 * BusinessDoctor Global Header Template - IT & Digital Services
 */

declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';

$pageTitle = $pageTitle ?? APP_NAME . ' — Leading IT Solutions & Digital Services Company';
$pageDescription = $pageDescription ?? 'BusinessDoctor is a full-service IT company specializing in custom web development, digital marketing, SEO, UI/UX design, marketplace management, and cloud solutions.';

// Canonical URL Resolution
$requestUri = $_SERVER['REQUEST_URI'] ?? '/';
$parsedUri = parse_url($requestUri);
$cleanPath = $parsedUri['path'] ?? '/';
$canonicalParams = '';

if ($cleanPath === '/services.php' || $cleanPath === '/services' || $cleanPath === '/company' || $cleanPath === '/company-in-india' || $cleanPath === '/digital-marketing-company-in-india') {
    $cleanPath = '/service/digital-marketing-company-in-india';
}
if ($cleanPath === '/insights.php' || $cleanPath === '/insights') {
    $cleanPath = '/blog';
}
if ($cleanPath === '/about.php') {
    $cleanPath = '/about';
}
if ($cleanPath === '/contact.php') {
    $cleanPath = '/contact';
}
if ($cleanPath === '/case-studies.php') {
    $cleanPath = '/case-studies';
}

$canonicalBase = defined('CANONICAL_BASE_URL') ? rtrim(CANONICAL_BASE_URL, '/') : 'https://demo.businesdoctor.com';
if (!empty($canonicalUrl)) {
    $currentBase = defined('BASE_URL') ? rtrim(BASE_URL, '/') : '';
    if ($currentBase !== '' && str_starts_with($canonicalUrl, $currentBase)) {
        $canonicalUrl = $canonicalBase . substr($canonicalUrl, strlen($currentBase));
    } elseif (!str_starts_with($canonicalUrl, 'http://') && !str_starts_with($canonicalUrl, 'https://')) {
        $canonicalUrl = $canonicalBase . '/' . ltrim($canonicalUrl, '/');
    }
} else {
    // Preserve query params for indexable filter pages if present
    if (!empty($parsedUri['query'])) {
        $canonicalParams = '?' . $parsedUri['query'];
    }
    $canonicalUrl = $canonicalBase . '/' . ltrim($cleanPath, '/') . $canonicalParams;
}
// Ensure canonicalUrl uses clean URL without .php
$canonicalUrl = preg_replace('/(?<!admin|api)\/(about|contact|audit|diagnostic|case-studies|insights|blog)\.php(\b|\?|$)/', '/$1$2', $canonicalUrl);
// Old services overview URLs -> canonical /service/digital-marketing-company-in-india
$canonicalUrl = preg_replace('#(?<!/service)/(?:services(?:\.php)?|digital-marketing-company-in-india)(?=$|\?)#', '/service/digital-marketing-company-in-india', $canonicalUrl);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle) ?></title>
  <meta name="description" content="<?= e($pageDescription) ?>">
  <meta name="theme-color" content="#FFFFFF">
  <link rel="canonical" href="<?= e($canonicalUrl) ?>">

  <!-- Open Graph Protocol -->
  <meta property="og:type" content="<?= e($ogType ?? 'website') ?>">
  <meta property="og:title" content="<?= e($pageTitle) ?>">
  <meta property="og:description" content="<?= e($pageDescription) ?>">
  <meta property="og:url" content="<?= e($canonicalUrl) ?>">
  <meta property="og:site_name" content="<?= APP_NAME ?>">
  <meta property="og:image" content="<?= e(BASE_URL . '/assets/img/og-preview.svg') ?>">

  <!-- Twitter Cards -->
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="<?= e($pageTitle) ?>">
  <meta name="twitter:description" content="<?= e($pageDescription) ?>">
  <meta name="twitter:url" content="<?= e($canonicalUrl) ?>">
  <meta name="twitter:image" content="<?= e(BASE_URL . '/assets/img/og-preview.svg') ?>">

  <!-- Structured Data: Dynamic Schema.org JSON-LD CMS -->
  <?php
  require_once __DIR__ . '/schema-renderer.php';
  echo renderPageSchemas($schemaPageKey ?? null, $schemaContextData ?? []);
  ?>

  <!-- Typography: Plus Jakarta Sans & Inter -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <?php
  $bodyPage = $bodyPage ?? 'home';
  $bodyServiceSlug = $bodyServiceSlug ?? '';
  if (!function_exists('bdImg')) {
      /** URL for a design-system image in assets/images. */
      function bdImg(string $file): string
      {
          return getAssetUrl('assets/images/' . ltrim($file, '/'));
      }
  }
  if (!function_exists('bdServiceImage')) {
      /** Design-system illustration for a service slug. */
      function bdServiceImage(string $slug): string
      {
          $map = [
              'seo' => 'seo-3d.jpg',
              'ppc-paid-ads' => 'ppc-3d.jpg',
              'web-development' => 'web-development-3d.jpg',
              'social-media-marketing' => 'social-marketing-3d.jpg',
              'smo' => 'smo-3d.jpg',
              'ecommerce-management' => 'ecommerce-3d.jpg',
              'google-business-profile' => 'local-business-3d.jpg',
              'graphic-design' => 'graphic-design-3d.jpg',
              'video-editing' => 'video-editing-3d.jpg',
              'product-photography' => 'product-photography-3d.jpg',
          ];
          return bdImg('services/' . ($map[$slug] ?? 'web-development-3d.jpg'));
      }
  }
  $bdCss = static fn(string $file): string => getAssetUrl('assets/css/' . $file) . '?v=' . (string) @filemtime(__DIR__ . '/../assets/css/' . $file);
  ?>
  <!-- Core Design System -->
  <link rel="stylesheet" href="<?= $bdCss('site.css') ?>">
  <?php if ($bodyPage === 'home'): ?>
  <link rel="stylesheet" href="<?= $bdCss('home.css') ?>">
  <?php endif; ?>
  <?php if ($bodyServiceSlug !== ''): ?>
  <link rel="stylesheet" href="<?= $bdCss('bd-service-light.css') ?>">
  <?php endif; ?>
  <link rel="stylesheet" href="<?= $bdCss('lead-popup.css') ?>">
  <link rel="stylesheet" href="<?= $bdCss('bd-theme.css') ?>">
  <script defer src="<?= getAssetUrl('assets/js/site.js') ?>?v=<?= (string) @filemtime(__DIR__ . '/../assets/js/site.js') ?>"></script>

  <!-- Favicon SVG (Code brackets / IT tech icon) -->
  <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%232596be' stroke-width='2.5'><polyline points='16 18 22 12 16 6'/><polyline points='8 6 2 12 8 18'/></svg>">
</head>
<body id="top" data-page="<?= e($bodyPage) ?>"<?= $bodyServiceSlug !== '' ? ' data-service-slug="' . e($bodyServiceSlug) . '"' : '' ?>>
<a href="#main-content" class="skip-link">Skip to main content</a>
<div class="preloader" aria-hidden="true"><span class="brand brand-loader"><img class="bd-logo-img" src="<?= getAssetUrl('assets/img/bdr_logo_dark.png') ?>" alt="" width="1970" height="1173"></span><span class="loader-track"><i></i></span></div>
<div class="scroll-progress" aria-hidden="true"></div>
<div class="site-ambient-bg" aria-hidden="true">
  <span class="site-ambient-dots"></span>
  <span class="site-ambient-orb site-ambient-orb-a"></span>
  <span class="site-ambient-orb site-ambient-orb-b"></span>
</div>
<?php require_once __DIR__ . '/navbar.php'; ?>
<main id="main-content">
