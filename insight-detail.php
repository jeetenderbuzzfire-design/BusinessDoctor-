<?php
/**
 * BusinessDoctor Tech Insight Deep-Dive View - Enterprise IT & Digital Services
 * Executive Editorial Perspective & Architectural Briefing
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

$slug = trim($_GET['slug'] ?? '');

// 301 Permanent Redirect legacy URLs (/insights/{slug}, /insight-detail.php?slug=...) to canonical /blog/{slug}
$reqPath = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?? '';
if (str_starts_with($reqPath, '/insights/') || str_contains($reqPath, 'insight-detail.php')) {
    if ($slug !== '') {
        header("Location: " . getBlogUrl($slug), true, 301);
        exit;
    } else {
        header("Location: " . getBlogListingUrl(), true, 301);
        exit;
    }
}

$insight = null;
$relatedInsights = [];
try {
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare("SELECT * FROM insights WHERE slug = ? AND status = 'published' AND is_deleted = 0 LIMIT 1");
    $stmt->execute([$slug]);
    $insight = $stmt->fetch();

    if ($insight) {
        $relStmt = $pdo->prepare("SELECT * FROM insights WHERE id != ? AND status = 'published' AND is_deleted = 0 ORDER BY id DESC LIMIT 2");
        $relStmt->execute([(int)$insight['id']]);
        $relatedInsights = $relStmt->fetchAll();
    }
} catch (Exception $e) {}

if (!$insight) {
    header("Location: " . getBlogListingUrl(), true, 301);
    exit;
}

$pageTitle = (!empty($insight['seo_title']) ? $insight['seo_title'] : $insight['title']) . ' — BusinessDoctor Blog';
$pageDescription = !empty($insight['seo_description']) ? $insight['seo_description'] : (!empty($insight['excerpt']) ? $insight['excerpt'] : $insight['summary']);
$canonicalUrl = getBlogUrl($insight['slug']);
$cleanMdUrl = appUrl('blog/' . $insight['slug'] . '.md');

$schemaPageKey = 'insight-detail';
$schemaContextData = $insight;

/**
 * Helper to resolve relevant local professional fallback dummy image if missing
 */
if (!function_exists('getBlogAssetUrl')) {
    function getBlogAssetUrl(string $path): string
    {
        $cleanPath = ltrim($path, '/');
        $segments = explode('/', $cleanPath);
        $encoded = array_map('rawurlencode', $segments);
        return appUrl(implode('/', $encoded));
    }
}

if (!function_exists('getBlogImageFallback')) {
    function getBlogImageFallback(array $item): array
    {
        $img = !empty($item['featured_image']) ? trim($item['featured_image']) : '';
        $alt = !empty($item['cover_image_alt']) ? trim($item['cover_image_alt']) : '';

        // Check if existing referenced file exists on disk
        if (empty($img) || !file_exists(ROOT_PATH . '/' . ltrim($img, '/'))) {
            $cat = strtolower((string)($item['category'] ?? ''));
            $slug = strtolower((string)($item['slug'] ?? ''));
            $title = strtolower((string)($item['title'] ?? ''));
            $haystack = $cat . ' ' . $slug . ' ' . $title;

            if (str_contains($haystack, 'ai') || str_contains($haystack, 'auto') || str_contains($haystack, 'agent') || str_contains($haystack, 'llm')) {
                $img = 'assets/img/blog/ai-automation-architecture.svg';
                if (empty($alt)) $alt = 'Agentic Workflow Pipeline & LLM Inference Orchestration Diagram';
            } elseif (str_contains($haystack, 'cloud') || str_contains($haystack, 'edge') || str_contains($haystack, 'infra') || str_contains($haystack, 'serverless')) {
                $img = 'assets/img/blog/cloud-edge-infrastructure.svg';
                if (empty($alt)) $alt = 'Global Distributed Edge Network & Low-Latency Routing Topology';
            } elseif (str_contains($haystack, 'architect') || str_contains($haystack, 'microservice') || str_contains($haystack, 'backend') || str_contains($haystack, 'api')) {
                $img = 'assets/img/blog/software-architecture-microservices.svg';
                if (empty($alt)) $alt = 'Event-Driven Microservices & Resilient Database Topology Schematic';
            } elseif (str_contains($haystack, 'ux') || str_contains($haystack, 'ui') || str_contains($haystack, 'brand') || str_contains($haystack, 'design')) {
                $img = 'assets/img/blog/ui-ux-design-system.svg';
                if (empty($alt)) $alt = 'Design Token Architecture & Component Accessibility Hierarchy';
            } elseif (str_contains($haystack, 'seo') || str_contains($haystack, 'search') || str_contains($haystack, 'rank') || str_contains($haystack, 'marketing')) {
                $img = 'assets/img/blog/seo-growth-analytics.svg';
                if (empty($alt)) $alt = 'Algorithmic Organic Search Crawl Topology & Schema Graph';
            } elseif (str_contains($haystack, 'dev') || str_contains($haystack, 'web') || str_contains($haystack, 'vitals') || str_contains($haystack, 'speed') || str_contains($haystack, 'headless')) {
                $img = 'assets/img/blog/web-development-headless.svg';
                if (empty($alt)) $alt = 'Decoupled Headless Engineering vs. Legacy Monolithic Infrastructure';
            } else {
                $img = 'assets/img/blog/business-strategy-funnel.svg';
                if (empty($alt)) $alt = 'Enterprise LTV-to-CAC Ratio & Conversion Yield Architecture Schematic';
            }
        }

        if (empty($alt)) {
            $alt = $item['title'] ?? 'BusinessDoctor Technical Blog';
        }

        return [$img, $alt];
    }
}

[$coverImg, $coverAlt] = getBlogImageFallback($insight);

// Parse tags list
$rawTags = trim((string)($insight['tags'] ?? ''));
$articleTags = [];
if ($rawTags !== '') {
    $articleTags = array_filter(array_map('trim', explode(',', $rawTags)));
}
// Fallback tags if database row is completely untagged
if (empty($articleTags)) {
    $cat = $insight['category'] ?? 'Enterprise Strategy';
    $articleTags = [$cat, 'Engineering Architecture', 'Digital Strategy', 'Business Transformation'];
}

$authorName = $insight['author'] ?: ($insight['author_name'] ?: 'BusinessDoctor Editorial Team');
$authorTitle = $insight['author_title'] ?: 'Principal Technology Architect & Growth Strategist';
$authorBio = !empty($insight['author_bio']) ? $insight['author_bio'] : 'Leads digital modernization, Core Web Vitals optimization, and high-performance revenue architecture at BusinessDoctor.';
$authorInitials = strtoupper(substr($authorName, 0, 2));

$bodyPage = 'blog';

require_once __DIR__ . '/includes/header.php';
?>

<!-- Toast Notification for Copy Link -->
<div id="copy-toast" class="bd-toast" role="status" aria-live="polite">
  <span class="bd-toast-check">✓</span>
  <span>Article link copied to clipboard</span>
</div>

<!-- Hero Section -->
<section class="page-hero bd-article-hero">
  <div class="hero-atmosphere hero-atmosphere-subtle" aria-hidden="true">
    <span class="hero-particles"></span>
    <span class="hero-glow-blue"></span>
    <span class="hero-glow-lavender"></span>
  </div>
  <nav class="breadcrumbs" aria-label="Breadcrumb">
    <a href="<?= appUrl('') ?>">Home</a>
    <span aria-hidden="true">›</span>
    <a href="<?= getBlogListingUrl() ?>">Blog</a>
    <span aria-hidden="true">›</span>
    <span aria-current="page"><?= e($insight['category']) ?></span>
  </nav>
  <div class="bd-pill-row bd-article-badges">
    <span class="bd-pill"><?= e($insight['category']) ?></span>
    <span class="bd-pill bd-pill-lavender"><?= e($insight['reading_time']) ?></span>
    <span class="bd-pill bd-pill-lavender"><?= formatExecutiveDate($insight['published_at'] ?? 'now') ?></span>
    <a href="<?= $cleanMdUrl ?>" target="_blank" class="bd-pill" title="Machine-readable Markdown representation for LLMs">.md Endpoint ↗</a>
  </div>
  <h1 class="page-title bd-article-title"><?= e($insight['title']) ?></h1>
  <?php if (!empty($articleTags)): ?>
    <div class="bd-tag-row bd-article-tags">
      <?php foreach ($articleTags as $tag): ?>
        <a href="<?= getBlogListingUrl() ?>?search=<?= urlencode($tag) ?>" title="Search articles tagged <?= e($tag) ?>">#<?= e($tag) ?></a>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>

<!-- Article Deep Dive Content Section (2-Column Layout) -->
<section class="section bd-article-section">
  <div class="bd-detail-grid">
    <article class="bd-detail-main">
      <figure class="bd-cover-figure">
        <div class="bd-cover-frame">
          <img src="<?= getBlogAssetUrl($coverImg) ?>" alt="<?= e($coverAlt) ?>" width="1280" height="720" loading="eager">
        </div>
        <figcaption><span><?= e($coverAlt) ?></span><span>EXECUTIVE BRIEFING // ARCHITECTURAL SCHEMATIC</span></figcaption>
      </figure>

      <div class="service-card-panel bd-summary-card">
        <div class="service-panel-head"><p class="section-kicker">KEY EXECUTIVE BRIEFING &amp; IMPLICATIONS</p><span class="card-icon-circle is-sm" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg></span></div>
        <p><?= e(!empty($insight['excerpt']) ? $insight['excerpt'] : $insight['summary']) ?></p>
      </div>

      <div class="article-editorial-body bd-rich-text">
        <?= renderBlogContent($insight['content'] ?? '') ?>
      </div>

      <div class="bd-author-card">
        <div class="bd-author-avatar"><?= e($authorInitials) ?></div>
        <div class="bd-author-info">
          <strong><?= e($authorName) ?></strong>
          <span><?= e($authorTitle) ?></span>
          <p><?= e($authorBio) ?></p>
        </div>
        <a href="<?= appUrl('contact') ?>" class="bd-cta-secondary bd-cta-sm magnetic">Consult Author <span class="btn-arrow" aria-hidden="true">&rarr;</span></a>
      </div>

      <div class="bd-share-bar">
        <div class="bd-share-links">
          <span>SHARE BRIEFING:</span>
          <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?= urlencode($canonicalUrl) ?>" target="_blank" rel="noopener noreferrer" class="bd-share-btn" title="Share on LinkedIn" aria-label="Share on LinkedIn">
            <svg viewBox="0 0 24 24" width="15" height="15" fill="currentColor"><path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.46 10.9h2.8v8.37h-2.8v-8.37M7.86 6.81a1.63 1.63 0 0 0-1.63 1.63c0 .9.73 1.63 1.63 1.63.9 0 1.63-.73 1.63-1.63 0-.9-.73-1.63-1.63-1.63z"/></svg>
          </a>
          <a href="https://twitter.com/intent/tweet?url=<?= urlencode($canonicalUrl) ?>&text=<?= urlencode($insight['title']) ?>" target="_blank" rel="noopener noreferrer" class="bd-share-btn" title="Share on X (Twitter)" aria-label="Share on X">
            <svg viewBox="0 0 24 24" width="14" height="14" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
          </a>
          <button type="button" class="bd-share-btn" id="bottomCopyLinkBtn" title="Copy Article URL" aria-label="Copy Article Link">
            <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
          </button>
        </div>
        <a href="<?= $cleanMdUrl ?>" target="_blank" class="bd-pill" title="Machine-readable Markdown for AI agents">LLM Markdown ↗</a>
      </div>
    </article>

    <?php
      $sidebarSource = 'blog_detail_sidebar';
      $sidebarSourceUrl = $canonicalUrl;
      require __DIR__ . '/includes/partials/editorial-sidebar.php';
    ?>
  </div>

  <?php if (!empty($relatedInsights)): ?>
    <div class="bd-related">
      <div class="section-heading-row reveal-up">
        <div><div class="section-kicker">CONTINUED READING</div><h2 class="display-heading">Related Engineering Briefings</h2></div>
        <a class="bd-cta-secondary bd-cta-sm magnetic" href="<?= getBlogListingUrl() ?>">View All Blogs &rarr;</a>
      </div>
      <div class="blog-grid bd-grid-2">
        <?php foreach ($relatedInsights as $ri):
          [$riImg, $riAlt] = getBlogImageFallback($ri);
          $riTags = !empty($ri['tags']) ? array_slice(array_filter(array_map('trim', explode(',', (string)$ri['tags']))), 0, 2) : [];
        ?>
          <article class="blog-card tilt-card reveal-up">
            <a href="<?= getInsightUrl($ri['slug']) ?>" class="blog-card-image" aria-label="<?= e($ri['title']) ?>">
              <img src="<?= getBlogAssetUrl($riImg) ?>" alt="<?= e($riAlt) ?>" width="1280" height="720" loading="lazy" decoding="async">
              <span class="blog-image-mark"><?= e($ri['category']) ?></span>
            </a>
            <div class="article-meta"><span><?= e($ri['reading_time']) ?></span></div>
            <h3><a href="<?= getInsightUrl($ri['slug']) ?>"><?= e($ri['title']) ?></a></h3>
            <p><?= e(mb_strimwidth($ri['summary'], 0, 120, '...')) ?></p>
            <?php if (!empty($riTags)): ?>
              <div class="bd-tag-row"><?php foreach ($riTags as $rt): ?><span>#<?= e($rt) ?></span><?php endforeach; ?></div>
            <?php endif; ?>
            <div class="blog-card-cta"><a class="bd-cta-btn bd-cta-sm magnetic" href="<?= getInsightUrl($ri['slug']) ?>">Read Briefing <span class="btn-arrow" aria-hidden="true">&nearr;</span></a></div>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  <?php endif; ?>
</section>

<!-- Closing Consultation CTA -->
<section class="contact-banner final-roadmap" id="cta">
  <div class="banner-orb" aria-hidden="true"></div>
  <div class="banner-orb-lavender" aria-hidden="true"></div>
  <div class="section-kicker reveal-up"><span>ARCHITECTURAL ADVISORY // ZERO OBLIGATION</span></div>
  <div class="banner-content reveal-up">
    <div>
      <h2>Need Guidance Modernizing Your <em>Digital Architecture?</em></h2>
      <p>Connect directly with our senior technology architects to evaluate your existing codebase, audit digital speed, and plan scalable optimizations.</p>
    </div>
    <div class="final-cta-actions">
      <a class="banner-cta magnetic" href="<?= appUrl('contact') ?>">Consult Our Practice Leads <i>&nearr;</i></a>
    </div>
  </div>
</section>

<script>
  (function() {
    const toast = document.getElementById('copy-toast');
    function triggerCopy(text) {
      if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(text).then(function() {
          if (toast) {
            toast.classList.add('is-visible');
            setTimeout(function() { toast.classList.remove('is-visible'); }, 3000);
          }
        }).catch(function() {
          prompt('Copy link:', text);
        });
      } else {
        prompt('Copy link:', text);
      }
    }
    ['copyLinkBtn', 'bottomCopyLinkBtn'].forEach(function (id) {
      const btn = document.getElementById(id);
      if (btn) btn.addEventListener('click', function() { triggerCopy(window.location.href); });
    });
  })();
</script>

<script src="<?= getAssetUrl('assets/js/toc.js') ?>?v=<?= filemtime(__DIR__ . '/assets/js/toc.js') ?>"></script>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
