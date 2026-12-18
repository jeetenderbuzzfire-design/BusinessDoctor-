<?php
/**
 * BusinessDoctor Homepage - Enterprise IT Solutions & Digital Services
 * Design Reference: Accenture Digital Experience Standard (Independent Brand Identity)
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

// Local development / built-in server fallback routing
$reqPath = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH);
if ($reqPath !== null) {
  if ($reqPath === '/company-in-india' || $reqPath === '/company-in-india/') {
    require __DIR__ . '/service/digital-marketing-company-in-india.php';
    exit;
  }
  if (preg_match('#^/([a-zA-Z0-9_-]+)-company-in-india/?$#', $reqPath, $sm)) {
    $_GET['slug'] = $sm[1];
    require __DIR__ . '/service-detail.php';
    exit;
  }
  if ($reqPath === '/blog' || $reqPath === '/blog/') {
    require __DIR__ . '/insights.php';
    exit;
  }
  if (preg_match('#^/blog/([a-zA-Z0-9_-]+)/?$#', $reqPath, $sm)) {
    $_GET['slug'] = $sm[1];
    require __DIR__ . '/insight-detail.php';
    exit;
  }
  if (preg_match('#^/company/([a-zA-Z0-9_-]+)/?$#', $reqPath, $sm)) {
    header("Location: " . getServiceUrl($sm[1]), true, 301);
    exit;
  }
  if (preg_match('#^/services/([a-zA-Z0-9_-]+)/?$#', $reqPath, $sm)) {
    header("Location: " . getServiceUrl($sm[1]), true, 301);
    exit;
  }
  if ($reqPath === '/services' || $reqPath === '/services/' || $reqPath === '/company' || $reqPath === '/company/') {
    header("Location: " . getServicesOverviewUrl(), true, 301);
    exit;
  }
  if ($reqPath === '/insights' || $reqPath === '/insights/' || $reqPath === '/insights.php') {
    header("Location: " . getBlogListingUrl(), true, 301);
    exit;
  }
}

$pageTitle = 'BusinessDoctor — Enterprise IT Solutions & Digital Growth Firm';
$pageDescription = 'BusinessDoctor engineers custom web and software applications, executes high-ROI performance marketing, designs distinctive brand systems, and scales enterprise e-commerce.';

$featuredCases = [];
try {
  $pdo = Database::getConnection();
  $stmt = $pdo->query("SELECT * FROM case_studies WHERE is_featured = 1 AND status = 'published' AND is_deleted = 0 ORDER BY sort_order ASC, id DESC LIMIT 3");
  $featuredCases = $stmt->fetchAll();
} catch (Exception $e) {
}

$insightsList = [];
try {
  $pdo = Database::getConnection();
  $stmt = $pdo->query("SELECT * FROM insights WHERE status = 'published' AND is_deleted = 0 ORDER BY published_at DESC, id DESC LIMIT 3");
  $insightsList = $stmt->fetchAll();
} catch (Exception $e) {
}

$practices = getPracticeAreas();

$bodyPage = 'home';

$homeCaseImages = ['case-fintech-ppc.jpg', 'case-ecommerce-luxury.jpg', 'case-marketplace-b2b.jpg'];
$homeBlogImages = ['blog-web-performance.jpg', 'blog-uiux-branding.jpg', 'blog-speed-architecture.jpg'];
$homeImageFor = static function (array $row, string $fallback): string {
    $img = trim((string) ($row['featured_image'] ?? ''));
    if ($img !== '' && file_exists(ROOT_PATH . '/' . ltrim($img, '/'))) {
        return appUrl(implode('/', array_map('rawurlencode', explode('/', ltrim($img, '/')))));
    }
    return bdImg($fallback);
};

require_once __DIR__ . '/includes/header.php';
?>

<!-- HERO SECTION -->
<section class="hero home-hero enterprise-hero">
  <div class="hero-atmosphere" aria-hidden="true">
    <span class="hero-particles"></span>
    <span class="hero-glow-blue"></span>
    <span class="hero-glow-lavender"></span>
    <span class="hero-wave hero-wave-one"></span>
    <span class="hero-wave hero-wave-two"></span>
    <span class="hero-wave hero-wave-three"></span>
  </div>

  <div class="hero-copy">
    <p class="eyebrow reveal-up">
      <span class="eyebrow-dot" aria-hidden="true"></span>
      <span>ENTERPRISE IT &amp; DIGITAL SOLUTIONS</span>
    </p>
    <h1 class="hero-title hero-enter">
      <span class="hero-title-static">Is Your Digital Presence Underperforming?</span>
      <span class="bd-hero-gradient">You need the best digital marketing company for Business Growth.</span>
    </h1>
    <p class="hero-intro reveal-up">Every business needs the right diagnosis to grow, and here Business Doctor is to diagnose your business !!
      We are the Best digital marketing company in India that works according to what you need and what your
      business needs.</p>
    <div class="hero-actions reveal-up">
      <a class="home-btn home-btn-primary magnetic" href="#capabilities">Explore Our Capabilities <span class="btn-arrow" aria-hidden="true">&rarr;</span></a>
      <a class="home-btn home-btn-secondary magnetic" href="/contact">Start a Project <span class="btn-arrow" aria-hidden="true">&nearr;</span></a>
    </div>
    <p class="bd-hero-trust reveal-up"><span aria-hidden="true">&check;</span> FULL-CYCLE IT SERVICES // 100% TRANSPARENT ROADMAPS // DEDICATED TECH LEADS</p>
  </div>

      <!-- Rich Interactive 3D Hero Composition -->
      <div class="hero-stage" id="hero-3d-stage" aria-hidden="true">
        <div class="hero-3d-scene" data-hero-scene>
          <div class="geo-shape geo-ring-outer" data-depth="12"></div>
          <div class="geo-shape geo-ring-inner" data-depth="18"></div>
          <div class="geo-shape geo-cube" data-depth="32">
            <span class="cube-face cube-front"></span>
            <span class="cube-face cube-top"></span>
            <span class="cube-face cube-right"></span>
          </div>
          <div class="geo-shape geo-sphere-blue" data-depth="44"></div>
          <div class="geo-shape geo-sphere-lavender" data-depth="28"></div>

          <div class="hero-photo-frame" data-depth="16">
            <div class="hero-photo-bezel">
              <div class="hero-photo-topbar">
                <span></span><span></span><span></span>
              </div>
              <div class="hero-photo-media">
                <img src="<?= bdImg('hero-agency-workspace.jpg') ?>"
                  srcset="<?= bdImg('hero-agency-workspace-sm.jpg') ?> 540w, <?= bdImg('hero-agency-workspace.jpg') ?> 960w"
                  sizes="(max-width: 560px) 92vw, (max-width: 900px) 84vw, 520px" width="960" height="640" alt=""
                  fetchpriority="high" decoding="async">
                <div class="hero-photo-tint"></div>
              </div>
            </div>
          </div>

          <div class="hero-float-card hero-analytics-panel" data-depth="46">
            <div class="panel-head">
              <span class="panel-dot"></span>
              <span class="panel-title-bar"></span>
              <span class="panel-pill"></span>
            </div>
            <svg class="panel-wave-svg" viewBox="0 0 180 56" fill="none">
              <defs>
                <linearGradient id="heroCurveGrad" x1="0" y1="0" x2="180" y2="0" gradientUnits="userSpaceOnUse">
                  <stop stop-color="#2596BE" />
                  <stop offset="1" stop-color="#8B7CF6" />
                </linearGradient>
                <linearGradient id="heroCurveFill" x1="90" y1="6" x2="90" y2="54" gradientUnits="userSpaceOnUse">
                  <stop stop-color="#8B7CF6" stop-opacity=".28" />
                  <stop offset="1" stop-color="#2596BE" stop-opacity="0" />
                </linearGradient>
              </defs>
              <path d="M4 46 C 32 42, 46 28, 72 30 C 98 32, 114 14, 140 16 C 156 17, 168 8, 176 6 L 176 54 L 4 54 Z"
                fill="url(#heroCurveFill)" />
              <path d="M4 46 C 32 42, 46 28, 72 30 C 98 32, 114 14, 140 16 C 156 17, 168 8, 176 6"
                stroke="url(#heroCurveGrad)" stroke-width="3" stroke-linecap="round" />
              <circle cx="140" cy="16" r="4" fill="#FFFFFF" stroke="#8B7CF6" stroke-width="2.5" />
              <circle cx="176" cy="6" r="4.5" fill="#2596BE" />
            </svg>
            <div class="panel-mini-bars">
              <span style="--h:42%"></span>
              <span style="--h:68%"></span>
              <span style="--h:54%"></span>
              <span style="--h:86%"></span>
              <span style="--h:100%"></span>
            </div>
          </div>

          <div class="hero-float-card hero-seo-card" data-depth="58">
            <div class="seo-lens-icon">
              <svg viewBox="0 0 28 28" fill="none">
                <circle cx="12" cy="12" r="7.5" stroke="#2596BE" stroke-width="2.4" />
                <path d="M17.5 17.5L24 24" stroke="#8B7CF6" stroke-width="2.6" stroke-linecap="round" />
                <path d="M9 13l2.2-2.2 1.8 1.5 2.8-3" stroke="#176B91" stroke-width="1.8" stroke-linecap="round"
                  stroke-linejoin="round" />
              </svg>
            </div>
            <div class="seo-card-lines">
              <span class="line-strong"></span>
              <span class="line-soft"></span>
            </div>
            <div class="seo-rank-orbit">
              <span class="rank-pill"></span>
            </div>
          </div>

          <div class="hero-float-card hero-growth-3d" data-depth="52">
            <div class="bars-3d">
              <div class="bar-col bar-c1"><span></span></div>
              <div class="bar-col bar-c2"><span></span></div>
              <div class="bar-col bar-c3"><span></span></div>
              <div class="bar-col bar-c4"><span></span></div>
              <div class="bar-col bar-c5"><span></span></div>
            </div>
            <div class="growth-trend-line"></div>
          </div>

          <div class="hero-float-card hero-strategy-node" data-depth="38">
            <div class="target-rings">
              <span></span>
              <span></span>
              <i></i>
            </div>
            <div class="strategy-bars">
              <span></span>
              <span></span>
            </div>
          </div>

          <div class="hero-float-card hero-social-pill" data-depth="66">
            <span class="social-heart" aria-hidden="true">
              <svg viewBox="0 0 20 20" fill="none">
                <path d="M10 16.5s-6-4-6-8.2a3.5 3.5 0 0 1 6-2.2 3.5 3.5 0 0 1 6 2.2c0 4.2-6 8.2-6 8.2Z"
                  fill="url(#heroSocialGrad)" />
                <defs>
                  <linearGradient id="heroSocialGrad" x1="4" y1="5" x2="16" y2="16" gradientUnits="userSpaceOnUse">
                    <stop stop-color="#2596BE" />
                    <stop offset="1" stop-color="#8B7CF6" />
                  </linearGradient>
                </defs>
              </svg>
            </span>
            <span class="social-wave"><i></i><i></i><i></i></span>
            <span class="social-dot"></span>
          </div>

          <div class="hero-float-card hero-glass-strip" data-depth="30">
            <span class="glass-chip-dot"></span>
            <span class="glass-bar-a"></span>
            <span class="glass-bar-b"></span>
          </div>
        </div>
      </div>
</section>

<!-- ABOUT / BUSINESS INTRODUCTION -->
<section class="enterprise-intro section bg-ambient-shapes" id="about">
  <div class="home-section-header">
    <p class="section-kicker reveal-up">full-service digital marketing company</p>
    <h2 class="display-heading reveal-up">Your business needs the <em>right prescription</em></h2>
  </div>
  <div class="intro-showcase">
    <div class="intro-copy-col">
      <p class="body-large reveal-up">We are a top digital marketing company in India that provides all the digital services that your business
        needs on a single platform. We plan everything from scratch according to your needs.</p>
      <ul class="home-bullet-list reveal-up">
        <li><span class="bullet-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="M20 6 9 17l-5-5" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" /></svg></span><span class="bullet-text"><strong>Sub-Second Performance</strong></span></li>
        <li><span class="bullet-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="M20 6 9 17l-5-5" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" /></svg></span><span class="bullet-text"><strong>Zero Framework Bloat</strong></span></li>
        <li><span class="bullet-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="M20 6 9 17l-5-5" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" /></svg></span><span class="bullet-text"><strong>Audited ROI SLAs</strong></span></li>
      </ul>
      <div class="home-cta-row reveal-up">
        <a class="home-btn home-btn-primary magnetic" href="#capabilities">Explore Our Capabilities <span class="btn-arrow" aria-hidden="true">&rarr;</span></a>
        <a class="home-btn home-btn-secondary magnetic" href="/contact">Start a Project <span class="btn-arrow" aria-hidden="true">&nearr;</span></a>
      </div>
    </div>
    <div class="intro-photo-card image-reveal tilt-card">
      <img src="<?= bdImg('marketing-team-analytics.jpg') ?>" srcset="<?= bdImg('marketing-team-analytics-sm.jpg') ?> 540w, <?= bdImg('marketing-team-analytics.jpg') ?> 1080w" sizes="(max-width: 900px) 92vw, 560px" width="1080" height="701" loading="lazy" decoding="async" alt="Business Doctor digital marketing strategists analyzing performance metrics">
      <div class="photo-glass-accent" aria-hidden="true"><span></span><i></i></div>
    </div>
  </div>
</section>

<!-- ENTERPRISE OPERATING STANDARDS -->
<section class="section standards-section section-tint">
  <div class="home-section-header reveal-up">
    <p class="section-kicker">● PORTFOLIO BENCHMARK TARGETS</p>
    <h2 class="display-heading">Enterprise <em>Operating Standards</em></h2>
    <span class="standards-verified">STANDARDS VERIFIED</span>
  </div>
  <div class="standard-grid">
    <article class="standard-card tilt-card reveal-up">
      <div class="standard-card-head"><p>Global Latency / Speed Target</p><span class="card-icon-circle is-sm" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m12 14 4-4" /><path d="M3.34 19a10 10 0 1 1 17.32 0" /></svg></span></div>
      <strong>&lt; 0.8s</strong><span>100% Core Web Vitals Benchmark</span>
    </article>
    <article class="standard-card tilt-card reveal-up">
      <div class="standard-card-head"><p>Client Portfolio ROAS</p><span class="card-icon-circle is-sm" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 7 13.5 15.5 8.5 10.5 2 17" /><polyline points="16 7 22 7 22 13" /></svg></span></div>
      <strong>3.8x – 4.6x</strong><span>Audited Zero Ad Budget Waste</span>
    </article>
    <article class="standard-card tilt-card reveal-up">
      <div class="standard-card-head"><p>High-Availability SLA</p><span class="card-icon-circle is-sm" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z" /><path d="m9 12 2 2 4-4" /></svg></span></div>
      <strong data-count="99.98" data-count-decimals="2" data-count-suffix="%">99.98%</strong><span>Cloud Redundant Infrastructure</span>
    </article>
    <article class="standard-card tilt-card reveal-up">
      <div class="standard-card-head"><p>Marketplace Buy Box</p><span class="card-icon-circle is-sm" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z" /><path d="M3 6h18" /><path d="M16 10a4 4 0 0 1-8 0" /></svg></span></div>
      <strong data-count="94" data-count-suffix="%+">94%+</strong><span>Amazon &amp; Flipkart Brand Defense</span>
    </article>
  </div>
  <div class="architecture-line reveal-up"><strong>ENGINEERING ARCHITECTURE:</strong> PHP 8+ // HTML5 // VANILLA JS // SECURE CLOUD</div>
  <p class="benchmark-note reveal-up">* Measured portfolio benchmarks across active enterprise engagements</p>
</section>

<!-- PORTFOLIO PERFORMANCE BENCHMARKS (KPI STRIP) -->
<section class="section business-stats bg-ambient-particles" id="statistics" aria-label="Portfolio Performance Benchmarks">
  <div class="stat-grid">
    <article class="stat-card tilt-card reveal-up">
      <span class="stat-icon-box" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><rect x="3" y="7" width="18" height="13" rx="2.5" stroke="currentColor" stroke-width="1.9" /><path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" stroke="currentColor" stroke-width="1.9" /><path d="m9.5 13.5 1.8 1.8 3.4-3.6" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" /></svg></span>
      <span class="stat-value" data-count="450" data-count-suffix="+">450+</span>
      <span class="stat-label">Projects Delivered</span>
    </article>
    <article class="stat-card tilt-card reveal-up">
      <span class="stat-icon-box" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="M3 17l6-6 4 4 8-8" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" /><path d="M15 7h6v6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" /></svg></span>
      <span class="stat-value" data-count="48" data-count-prefix="$" data-count-suffix="M+">$48M+</span>
      <span class="stat-label">Revenue Generated</span>
    </article>
    <article class="stat-card tilt-card reveal-up">
      <span class="stat-icon-box" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" /><circle cx="9" cy="7" r="4" stroke="currentColor" stroke-width="1.9" /><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" /></svg></span>
      <span class="stat-value" data-count="98.4" data-count-decimals="1" data-count-suffix="%">98.4%</span>
      <span class="stat-label">Client Retention</span>
    </article>
    <article class="stat-card tilt-card reveal-up">
      <span class="stat-icon-box" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.9" /><circle cx="12" cy="12" r="5" stroke="currentColor" stroke-width="1.9" /><circle cx="12" cy="12" r="1.5" fill="currentColor" /></svg></span>
      <span class="stat-value" data-count="3.8" data-count-decimals="1" data-count-suffix="x">3.8x</span>
      <span class="stat-label">Average ROAS</span>
    </article>
  </div>
  <p class="benchmark-note reveal-up">Marketing benchmark targets. Preliminary figures pending final annual audit reconciliation.</p>
</section>

<!-- FEATURED CAPABILITIES -->
<section class="section capabilities-section section-tint" id="capabilities">
  <div class="section-header">
    <p class="section-kicker reveal-up">FEATURED CAPABILITIES</p>
    <h2 class="display-heading heading-gradient reveal-up">Digital Marketing Services in India <em>Designed to Grow Your Business</em></h2>
    <p class="body-large reveal-up">Business Doctor is a full-service digital marketing company in India that provides you with the best digital
      marketing services, from web development, digital marketing and e-commerce management to cloud solutions. Our
      team provides you with suitable personalization strategies that help you to grow.</p>
    <span class="standards-verified reveal-up">08 CORE DISCIPLINES</span>
  </div>
    <?php
    $featuredCapabilities = [
      'seo' => [
        'number' => '01',
        'name' => 'SEO Services in India',
        'description' => 'Full-spectrum search engine optimization designed to dominate high-intent keywords, fix technical bottlenecks, and drive sustainable organic revenue for your business.',
        'features' => [
          'Technical SEO Audits & Core Web Vitals Optimization',
          'High-Intent Keyword Strategy & Commercial Mapping',
          'On-Page & Long-Form Content Architecture',
          'Authoritative White-Hat Link Acquisition',
          'Local Delhi NCR & Map Pack 3-Pack Ranking',
        ],
        'url' => getServiceUrl('seo'),
      ],
      'ppc-paid-ads' => [
        'number' => '02',
        'name' => 'PPC Company in India',
        'description' => 'Data-driven performance advertising across Google Ads, Meta Ads, and LinkedIn to maximize pipeline ROAS and eliminate wasted ad spend.',
        'features' => [
          'Google Search & Performance Max Campaigns',
          'Meta (Instagram & Facebook) High-ROAS Funnels',
          'Negative Keyword Sculpting & Budget Protection',
          'First-Party Conversion Tracking & Pixel Setup',
          'Continuous Creative Testing & Data-Driven Scaling',
        ],
        'url' => getServiceUrl('ppc-paid-ads'),
      ],
      'web-development' => [
        'number' => '03',
        'name' => 'Web Development Company in India',
        'description' => 'Custom full-stack web applications, headless commerce storefronts, and enterprise corporate portals engineered for sub-second speeds, security, and high conversions.',
        'features' => [
          'Custom Full-Stack Web Development from Scratch',
          'Ultra-Fast Performance & Sub-Second TTFB',
          'Mobile-First Responsive UI/UX Architecture',
          'REST & GraphQL API Integrations',
          'Enterprise OWASP Security Hardening',
        ],
        'url' => getServiceUrl('web-development'),
      ],
      'social-media-marketing' => [
        'number' => '04',
        'name' => 'Social Media Marketing Company in India',
        'description' => 'High-impact organic and paid social media marketing campaigns across Instagram, LinkedIn, and Facebook designed to build brand authority and generate qualified leads.',
        'features' => [
          'Strategic Social Content Calendar & Brand Voice',
          'High-Engagement Reel & Story Creative Production',
          'Targeted Audience Growth & Community Building',
          'Paid Social Acquisition & Retargeting Funnels',
          'Real-Time Telemetry & Transparent Reporting',
        ],
        'url' => getServiceUrl('social-media-marketing'),
      ],
      'smo' => [
        'number' => '05',
        'name' => 'SMO Company in India',
        'description' => 'Comprehensive social media optimization enhancing brand presence, profile authority, and organic discoverability across all major digital channels.',
        'features' => [
          'Complete Profile & Bio Search Architecture',
          'Hashtag & Keyword Discovery Optimization',
          'Cross-Platform Visual & Voice Consistency',
          'Reputation Management & Social Trust Signals',
          'Viral Community Engagement Strategies',
        ],
        'url' => getServiceUrl('smo'),
      ],
      'ecommerce-management' => [
        'number' => '06',
        'name' => 'E-Commerce Management Company in India',
        'description' => 'End-to-end multi-channel marketplace management, catalog synchronization, and storefront revenue optimization across Amazon, Flipkart, Shopify, and Meesho.',
        'features' => [
          'Amazon & Flipkart Full Account Management',
          'Multi-Channel Inventory & Order Synchronization',
          'A+ Content & High-Converting Storefronts',
          'Buy Box Defense & Margin-Safe Algorithmic Repricing',
          'Marketplace Sponsored Ads Optimization',
        ],
        'url' => getServiceUrl('ecommerce-management'),
      ],
      'google-business-profile' => [
        'number' => '07',
        'name' => 'Google Business Profile Company in India',
        'description' => 'Local SEO and Google Maps 3-pack dominance to capture nearby customers searching with immediate purchase and visit intent.',
        'features' => [
          'Google Maps 3-Pack Ranking & Proximity Strategy',
          'Profile Verification & High-Relevance Categorization',
          'Customer Review Acquisition & Review Management',
          'Local Citation Consistency & NAP Uniformity',
          'Google Posts, Offers & Product Catalog Sync',
        ],
        'url' => getServiceUrl('google-business-profile'),
      ],
      'graphic-design' => [
        'number' => '08',
        'name' => 'Graphic Design Company in India',
        'description' => 'Bespoke corporate identity, marketing collateral, brand guidelines, and high-impact visual design that makes your business memorable.',
        'features' => [
          'Logo & Complete Corporate Brand Guidelines',
          'Marketing Collateral & Pitch Deck Design',
          'Social Media Creatives & Ad Banner Kits',
          'Packaging, Print & Digital-Ready Asset Formats',
          'Custom Vector Illustrations & Visual Elements',
        ],
        'url' => getServiceUrl('graphic-design'),
      ],
      'video-editing' => [
        'number' => '09',
        'name' => 'Video Editing Company in India',
        'description' => 'High-retention social media reels, product demonstration videos, corporate brand films, and motion graphics that turn viewers into paying customers.',
        'features' => [
          'High-Retention Instagram Reels & YouTube Shorts',
          'Commercial Product & Explainer Video Editing',
          'Custom Motion Graphics & Kinetic Typography',
          'Sound Design, Mixing & Vocal Mastering',
          'Multi-Platform Aspect Ratios (9:16, 16:9, 1:1)',
        ],
        'url' => getServiceUrl('video-editing'),
      ],
      'product-photography' => [
        'number' => '10',
        'name' => 'Product Photography Company in India',
        'description' => '61MP commercial studio product photography adhering strictly to Amazon, Flipkart, and premium luxury e-commerce catalog specifications.',
        'features' => [
          '61MP High-Resolution Commercial Studio Captures',
          'Pure White RGB 255 Marketplace-Compliant Standards',
          'Creative Lifestyle & In-Context Model Staging',
          '360° Interactive Product Spin Photography',
          'High-End Retouching & Color Fidelity Matching',
        ],
        'url' => getServiceUrl('product-photography'),
      ],
    ];
    ?>
  <div class="bd-cap-explorer reveal-up" id="capabilitiesTypographicIndex">
    <div class="bd-cap-list" role="tablist" aria-label="Capabilities Navigation">
      <?php $idx = 0;
      foreach ($featuredCapabilities as $slug => $p):
        $idx++;
        $isActive = ($idx === 1); ?>
        <button type="button" class="bd-cap-tab<?= $isActive ? ' is-active' : '' ?>" id="cap-typo-tab-<?= e($slug) ?>" data-cap-target="cap-typo-pane-<?= e($slug) ?>" role="tab" aria-selected="<?= $isActive ? 'true' : 'false' ?>" aria-controls="cap-typo-pane-<?= e($slug) ?>">
          <span class="bd-cap-num"><?= e($p['number']) ?></span>
          <span class="bd-cap-body">
            <span class="bd-cap-name"><?= e($p['name']) ?></span>
            <span class="bd-cap-desc"><?= e($p['description']) ?></span>
          </span>
        </button>
      <?php endforeach; ?>
    </div>
    <div class="bd-cap-panes">
      <?php $idx = 0;
      foreach ($featuredCapabilities as $slug => $p):
        $idx++;
        $isActive = ($idx === 1); ?>
        <article class="service-card-panel bd-cap-pane<?= $isActive ? ' is-active' : '' ?>" id="cap-typo-pane-<?= e($slug) ?>" role="tabpanel" aria-labelledby="cap-typo-tab-<?= e($slug) ?>"<?= $isActive ? '' : ' hidden' ?>>
          <div class="bd-cap-visual" aria-hidden="true"><img src="<?= bdServiceImage($slug) ?>" alt="" width="840" height="560" loading="lazy" decoding="async"></div>
          <p class="section-kicker">DISCIPLINE <?= e($p['number']) ?> // CORE DELIVERABLES &amp; EXECUTION</p>
          <h3><?= e($p['name']) ?></h3>
          <p><?= e($p['description']) ?></p>
          <ul class="service-features-list">
            <?php foreach ($p['features'] as $feat): ?>
              <li><?= e($feat) ?></li>
            <?php endforeach; ?>
          </ul>
          <div class="service-card-actions">
            <a class="service-btn-primary magnetic" href="<?= e($p['url']) ?>">Explore Full <?= e($p['name']) ?> Roadmap <span aria-hidden="true">&nearr;</span></a>
            <a class="service-btn-link" href="/contact">Consult With Tech Lead <span aria-hidden="true">&nearr;</span></a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- BUSINESS TRANSFORMATION -->
<section class="section transformation-section bg-ambient-waves">
  <div class="ambient-wave-layer" aria-hidden="true"><span class="ambient-wave-shape wave-top"></span><span class="ambient-wave-shape wave-bottom"></span></div>
  <div class="section-header">
    <p class="section-kicker reveal-up">BUSINESS TRANSFORMATION</p>
    <h2 class="display-heading reveal-up">A digital marketing company &amp; <em>that simplifies business growth</em></h2>
  </div>
  <div class="transformation-grid">
    <div class="transformation-copy">
      <p class="body-large reveal-up">In today's competitive world, every business faces challenges such as low online visibility, low leads and more.
        BusinessDoctor understands your business’s challenges and offers solutions that fit your needs. BusinessDoctor
        provides marketing services such as website development, software development, SEO, social media marketing,
        branding and cloud solutions.</p>
    </div>
    <div class="transformation-photo image-reveal tilt-card">
      <img src="<?= bdImg('strategy-growth.jpg') ?>" width="960" height="720" loading="lazy" decoding="async" alt="Business Doctor strategists mapping digital transformation">
    </div>
  </div>
</section>

<!-- COMMON CHALLENGES -->
<section class="section challenges-section bg-ambient-shapes">
  <div class="challenge-intro-layout">
        <div class="challenge-visual challenge-visual-analytics reveal-up" aria-hidden="true">
          <svg viewBox="0 0 220 220" fill="none" role="presentation">
            <defs>
              <linearGradient id="challenge-chart-gradient" x1="54" y1="72" x2="166" y2="164"
                gradientUnits="userSpaceOnUse">
                <stop stop-color="#35B6D7" />
                <stop offset="1" stop-color="#7068E9" />
              </linearGradient>
              <linearGradient id="challenge-card-gradient" x1="48" y1="42" x2="176" y2="188"
                gradientUnits="userSpaceOnUse">
                <stop stop-color="white" />
                <stop offset="1" stop-color="#EAF5FF" />
              </linearGradient>
            </defs>
            <rect x="36" y="39" width="148" height="142" rx="22" fill="url(#challenge-card-gradient)" stroke="#D8EAF8"
              stroke-width="2" />
            <rect x="54" y="57" width="54" height="8" rx="4" fill="#B9D7ED" />
            <rect x="54" y="73" width="32" height="6" rx="3" fill="#D6E6F3" />
            <rect x="54" y="97" width="110" height="63" rx="12" fill="#F7FBFF" stroke="#E5EFF8" />
            <path d="M65 145h88M65 128h88M65 111h88" stroke="#E4EDF5" stroke-width="2" stroke-linecap="round" />
            <path d="m68 139 21-16 18 8 20-22 12 7 12-18" stroke="url(#challenge-chart-gradient)" stroke-width="5"
              stroke-linecap="round" stroke-linejoin="round" />
            <circle cx="151" cy="98" r="6" fill="#7068E9" stroke="white" stroke-width="3" />
            <rect x="132" y="49" width="38" height="25" rx="9" fill="#E8F9F7" stroke="#C6EFE8" />
            <path d="m143 62 5-5 4 3 7-7" stroke="#22A995" stroke-width="2.5" stroke-linecap="round"
              stroke-linejoin="round" />
            <circle cx="45" cy="165" r="15" fill="#E9F4FF" stroke="white" stroke-width="4" />
            <path d="M40 166h10m-5-5v10" stroke="#328BC7" stroke-width="2" stroke-linecap="round" />
          </svg>
        </div>
    <div class="section-header">
      <p class="section-kicker reveal-up">Fragmented Vendors &amp; Generic Agencies</p>
      <h2 class="display-heading reveal-up">Common challenges that &amp;<em>hold your business back</em></h2>
      <p class="body-large challenge-intro reveal-up">Nowadays, many businesses invest a lot in their website and digital marketing, but they are still unable to
        reach quality leads and customers. Due to a lack of proper planning and an effective strategy, marketing
        budgets get spent, but they can't meet business expectations.</p>
    </div>
        <div class="challenge-visual challenge-visual-growth reveal-up" aria-hidden="true">
          <svg viewBox="0 0 220 220" fill="none" role="presentation">
            <defs>
              <linearGradient id="challenge-target-gradient" x1="55" y1="150" x2="166" y2="61"
                gradientUnits="userSpaceOnUse">
                <stop stop-color="#36B7D8" />
                <stop offset="1" stop-color="#7770EB" />
              </linearGradient>
              <linearGradient id="challenge-target-card" x1="42" y1="48" x2="178" y2="176"
                gradientUnits="userSpaceOnUse">
                <stop stop-color="white" />
                <stop offset="1" stop-color="#F0F1FF" />
              </linearGradient>
            </defs>
            <rect x="36" y="39" width="148" height="142" rx="22" fill="url(#challenge-target-card)" stroke="#DFE4F8"
              stroke-width="2" />
            <circle cx="103" cy="112" r="43" fill="#F9FBFF" stroke="#DCE9F7" stroke-width="2" />
            <circle cx="103" cy="112" r="30" stroke="#B9D8EF" stroke-width="2" />
            <circle cx="103" cy="112" r="17" stroke="#86BDE0" stroke-width="2" />
            <circle cx="103" cy="112" r="5" fill="#397FCB" />
            <path d="m105 110 43-43m-15 0h15v15" stroke="url(#challenge-target-gradient)" stroke-width="5"
              stroke-linecap="round" stroke-linejoin="round" />
            <path d="M56 158h29" stroke="#D9E6F3" stroke-width="6" stroke-linecap="round" />
            <rect x="136" y="126" width="31" height="34" rx="9" fill="#F1EEFF" stroke="#DDD6FF" />
            <path d="M145 151v-8m7 8v-14m7 14v-19" stroke="#776FE7" stroke-width="3" stroke-linecap="round" />
            <circle cx="165" cy="55" r="15" fill="#FFF5E5" stroke="white" stroke-width="4" />
            <path d="m165 47 2.5 5.5 6 .7-4.5 4.1 1.2 6-5.2-3-5.2 3 1.2-6-4.5-4.1 6-.7L165 47Z" fill="#E9AA47" />
          </svg>
        </div>
  </div>
  <div class="challenge-grid">
    <article class="challenge-card tilt-card reveal-up">
      <div class="card-badge-row"><span class="challenge-num">01</span><span class="card-icon-circle" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10" /><circle cx="12" cy="12" r="6" /><circle cx="12" cy="12" r="2" /></svg></span></div>
      <h3>Low lead generation</h3>
      <p>Are you struggling to get potential
        customers? Everyone just visits your website, but you still don't get leads.</p>
    </article>
    <article class="challenge-card tilt-card reveal-up">
      <div class="card-badge-row"><span class="challenge-num">02</span><span class="card-icon-circle" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m13.5 8.5-5 5" /><path d="m8.5 8.5 5 5" /><circle cx="11" cy="11" r="8" /><path d="m21 21-4.3-4.3" /></svg></span></div>
      <h3>Low Online Visibility</h3>
      <p>Are potential customers not finding your business online?
        Your website stays behind due to poor seo and a weak online presence on search engines.</p>
    </article>
    <article class="challenge-card tilt-card reveal-up">
      <div class="card-badge-row"><span class="challenge-num">03</span><span class="card-icon-circle" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9.937 15.5A2 2 0 0 0 8.5 14.063l-6.135-1.582a.5.5 0 0 1 0-.962L8.5 9.936A2 2 0 0 0 9.937 8.5l1.582-6.135a.5.5 0 0 1 .963 0L14.063 8.5A2 2 0 0 0 15.5 9.937l6.135 1.581a.5.5 0 0 1 0 .964L15.5 14.063a2 2 0 0 0-1.437 1.437l-1.582 6.135a.5.5 0 0 1-.963 0z" /></svg></span></div>
      <h3>Poor Customer Engagement</h3>
      <p>Are people not interacting with your brand? Maybe due to low
        engagement, poor appearance and inconsistent content, your audience is losing interest in your
        brand.</p>
    </article>
  </div>
</section>

<!-- THE BUSINESSDOCTOR ADVANTAGE -->
<section class="section advantage-section section-tint">
  <div class="section-header">
    <p class="section-kicker reveal-up">The BusinessDoctor Advantage</p>
    <h2 class="display-heading reveal-up">Solution for &amp; <em>better growth</em></h2>
    <p class="body-large reveal-up">The BusinessDoctor understands your market problem, and we work according to what you need and what your
      business needs. We analyze your website, digital marketing and campaigns and make a strategy according to that
      so that you get quality leads and potential customers</p>
  </div>
  <div class="advantage-list">
    <article class="advantage-item reveal-up">
      <span class="advantage-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.9" /><circle cx="12" cy="12" r="4.5" stroke="currentColor" stroke-width="1.9" /><circle cx="12" cy="12" r="1.5" fill="currentColor" /></svg></span>
      <div class="advantage-body"><h3>Lead generation</h3><p>We use targeted marketing to reach the right audience and attract
        interested customers so that we can convert them into quality leads.</p></div>
    </article>
    <article class="advantage-item reveal-up">
      <span class="advantage-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="1.9" /><path d="m20 20-3.5-3.5" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" /></svg></span>
      <div class="advantage-body"><h3>Online visibility</h3><p>We customize every strategy to improve your online visibility on
        Google search results and to reach potential customers through SEO and keyword optimisation.</p></div>
    </article>
    <article class="advantage-item reveal-up">
      <span class="advantage-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="M12 3l2.2 4.8 5.3.7-3.9 3.7 1 5.3-4.6-2.5-4.6 2.5 1-5.3L4.5 8.5l5.3-.7L12 3Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" /></svg></span>
      <div class="advantage-body"><h3>Poor customer engagement</h3><p>Our team posts interesting and engaging content regularly
        on social media to increase audience interaction with your business so that you get quality customers.</p></div>
    </article>
  </div>
</section>

<!-- OUR APPROACH -->
<section class="section approach-section bg-ambient-particles" id="methodologySection">
  <div class="section-header">
    <p class="section-kicker reveal-up">OUR APPROACH</p>
    <h2 class="display-heading reveal-up">A strong approach &amp; <em>for business growth</em></h2>
  </div>
  <div class="approach-header-grid">
    <div>
      <p class="body-large reveal-up">We work according to what you need and what your brand needs. We inspect your business, customise a plan and
        monitor it until it reaches its full potential.</p>
    </div>
    <div class="approach-photo-card image-reveal tilt-card">
      <img src="<?= bdImg('studio-team.jpg') ?>" width="1080" height="720" loading="lazy" decoding="async" alt="Business Doctor multidisciplinary planning sprint">
    </div>
  </div>
  <div class="approach-list">
    <?php
    $approachIcon = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 7 13.5 15.5 8.5 10.5 2 17" /><polyline points="16 7 22 7 22 13" /></svg>';
    $approachPhases = [
      ['01', 'PHASE 01 // ARCHITECTURAL AUDIT', 'Discover', 'We start with understanding your goals, business needs, target audience and challenges. It helps us to create a strategy for your business.', 'STAGE DELIVERABLE: Full Architecture &amp; Funnel Audit'],
      ['02', 'PHASE 02 // SYSTEMS ARCHITECTURE', 'Strategies', 'Strategies are the main foundation of the growth journey. We customize every strategy while keeping your needs and goals in mind.', 'STAGE DELIVERABLE: Systems Blueprint &amp; KPI SLAs'],
      ['03', 'PHASE 03 // FULL-STACK BUILD', 'Engineer', 'Execute the plan with seo, ads, website development and more so that you can achieve your business goal.', 'STAGE DELIVERABLE: Production-Ready Applications'],
      ['04', 'PHASE 04 // PERFORMANCE &amp; ROAS', 'Optimization', 'At Businessdoctor, after executing the strategy, we optimise performance. We find out what is working well and where we need necessary changes', 'STAGE DELIVERABLE: Sub-Second Load &amp; Higher ROAS'],
      ['05', 'PHASE 05 // SCALE &amp; RETENTION', 'Grow', 'At Businessdoctor, we focus on taking your business to the next level. Our team focuses on building your online presence more strongly.', 'STAGE DELIVERABLE: Scalable Revenue &amp; Retained Value'],
    ];
    foreach ($approachPhases as [$num, $phase, $title, $desc, $deliverable]): ?>
      <article class="approach-card reveal-up"><span class="approach-number"><?= $num ?></span>
        <div>
          <div class="approach-head-row">
            <p class="approach-phase"><?= $phase ?></p>
            <span class="card-icon-circle is-sm" aria-hidden="true"><?= $approachIcon ?></span>
          </div>
          <h3><?= $title ?></h3>
          <p><?= $desc ?></p>
          <strong><?= $deliverable ?></strong>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
</section>

<!-- PROVEN OUTCOMES -->
<section class="section outcomes-section section-tint bg-ambient-waves" id="accountability">
  <div class="ambient-wave-layer" aria-hidden="true"><span class="ambient-wave-shape wave-top"></span><span class="ambient-wave-shape wave-bottom"></span></div>
  <div class="section-header">
    <p class="section-kicker reveal-up">PROVEN OUTCOMES</p>
    <h2 class="display-heading reveal-up">Real Business Growth with &amp; <em>the Right Digital Marketing Strategy.</em></h2>
    <p class="body-large reveal-up">At Business Doctor, a trusted digital marketing company in India, we provide everything from generating quality
      leads to increasing online visibility which helps your business grow.</p>
  </div>
  <div class="outcome-grid">
    <article class="outcome-card tilt-card reveal-up">
      <div class="card-badge-row"><span class="outcome-num">01</span><span class="card-icon-circle" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 14a1 1 0 0 1-.78-1.63l9.9-10.2a.5.5 0 0 1 .86.46l-1.92 6.02A1 1 0 0 0 13 10h7a1 1 0 0 1 .78 1.63l-9.9 10.2a.5.5 0 0 1-.86-.46l1.92-6.02A1 1 0 0 0 11 14z" /></svg></span></div>
      <h3>Faster Website Performance</h3>
      <p>Business Doctor is a digital marketing company in India. We design user friendly websites with faster
        performance. This makes the user experience better.</p>
    </article>
    <article class="outcome-card tilt-card reveal-up">
      <div class="card-badge-row"><span class="outcome-num">02</span><span class="card-icon-circle" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10" /><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20" /><path d="M2 12h20" /></svg></span></div>
      <h3>Stronger Online Visibility</h3>
      <p>We provide the best seo service in india that improve your business's online visibility. Good online
        visibility will help you to get more leads and quality customers.</p>
    </article>
    <article class="outcome-card tilt-card reveal-up">
      <div class="card-badge-row"><span class="outcome-num">03</span><span class="card-icon-circle" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" /><circle cx="9" cy="7" r="4" /><path d="M22 21v-2a4 4 0 0 0-3-3.87" /><path d="M16 3.13a4 4 0 0 1 0 7.75" /></svg></span></div>
      <h3>Better Lead Generation</h3>
      <p>Our team helps you to get quality leads that help your business to grow and turn enquiries into real
        potential customers. Our goal is to help you build a strong customer base and achieve long term success.</p>
    </article>
    <article class="outcome-card tilt-card reveal-up">
      <div class="card-badge-row"><span class="outcome-num">04</span><span class="card-icon-circle" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z" /><path d="m9 12 2 2 4-4" /></svg></span></div>
      <h3>Zero Ad Waste Guarantee</h3>
      <p>Our goal is maximum utilisation of your advertising budget and to reduce unnecessary ad spending. We make
        sure that your ad reaches the right audience through smart, data driven strategies and continuous campaigns.</p>
    </article>
  </div>
</section>

<!-- CASE STUDIES -->
<section class="section case-studies-section bg-ambient-shapes" id="case-studies">
  <div class="section-header">
    <p class="section-kicker reveal-up">PROOF OF WORK</p>
    <h2 class="display-heading heading-gradient reveal-up">Real Client Stories and <em>Digital Business Success Experiences</em></h2>
    <p class="body-large case-studies-intro reveal-up">Explore how BusinessDoctor Online Marketing company in India combines engineering, marketing and digital
      strategy to solve business challenges and deliver measurable outcomes. Our professional team helps your business
      to reach its full potential.</p>
  </div>
  <?php if (!empty($featuredCases)): ?>
    <div class="case-study-grid">
      <?php foreach ($featuredCases as $ci => $case): ?>
        <article class="case-study-card tilt-card reveal-up">
          <div class="case-study-visual"><img src="<?= $homeImageFor($case, $homeCaseImages[$ci % 3]) ?>" width="840" height="560" loading="lazy" decoding="async" alt="<?= e($case['cover_image_alt'] ?? $case['title']) ?>"></div>
          <p class="case-category"><?= e($case['client_industry']) ?></p><span class="case-verified">Verified Case</span>
          <h3><?= e($case['title']) ?></h3>
          <div class="case-metric"><span><?= e($case['metric_label']) ?></span><small>Turnaround</small><strong><?= e($case['outcome_metric']) ?></strong><span>Baseline:</span><strong><?= e($case['baseline_metric']) ?></strong></div>
          <h4>Business Challenge</h4>
          <p><?= e($case['challenge']) ?></p>
          <h4>Solution Delivered</h4>
          <p><?= e($case['prescription']) ?></p>
          <h4>Outcome Verified</h4>
          <p><?= e($case['result_description']) ?></p>
          <a class="text-link" href="<?= getCaseStudyUrl($case['slug']) ?>">View Full Case Study <span>&nearr;</span></a>
        </article>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
  <div class="section-cta-center reveal-up">
    <a class="bd-cta-btn magnetic" href="/case-studies">Explore All Case Studies <span class="btn-arrow" aria-hidden="true">&nearr;</span></a>
  </div>
</section>

<!-- TECHNOLOGY STACK -->
<section class="section technology-section section-tint" id="technology">
  <div class="section-header">
    <p class="section-kicker reveal-up">OUR TECHNOLOGY STACK</p>
    <h2 class="display-heading reveal-up">Tools That Power Our <em>Digital Marketing and Business Solutions.</em></h2>
    <p class="body-large technology-intro reveal-up">We use trusted platforms and professional tools to build, manage, analyze and optimize digital experiences.</p>
  </div>
  <div class="technology-filters reveal-up" role="group" aria-label="Tool Categories">
    <button type="button" class="technology-filter is-active" data-filter="all">All Platforms (14)</button>
    <button type="button" class="technology-filter" data-filter="advertising">Advertising &amp; Performance</button>
    <button type="button" class="technology-filter" data-filter="analytics">Analytics &amp; SEO</button>
    <button type="button" class="technology-filter" data-filter="design">Design &amp; Creative</button>
    <button type="button" class="technology-filter" data-filter="web">Web &amp; Commerce</button>
    <button type="button" class="technology-filter" data-filter="crm">CRM &amp; Automation</button>
  </div>
  <div class="technology-grid">
    <?php
    $tools = [
      ['advertising', 'Advertising', 'Google Ads', 'Search, Performance Max &amp; YouTube campaigns optimized for qualified acquisition.'],
      ['advertising', 'Advertising', 'Meta Ads', 'Facebook &amp; Instagram targeted demographic reach and conversion retargeting.'],
      ['advertising', 'Advertising', 'LinkedIn Ads', 'B2B enterprise account-based marketing (ABM) and decision-maker lead generation.'],
      ['analytics', 'Analytics', 'Google Analytics 4', 'Event-driven behavioral telemetry, multi-touch attribution and conversion funnels.'],
      ['analytics', 'Analytics', 'Google Search Console', 'Organic indexing health, crawl optimization and search query performance monitoring.'],
      ['analytics', 'SEO', 'SEMrush', 'Competitor intelligence, paid search gap analysis and keyword search intent modeling.'],
      ['analytics', 'SEO', 'Ahrefs', 'Enterprise backlink audits, domain authority benchmarking and technical site crawling.'],
      ['design', 'Design', 'Figma', 'Collaborative UI/UX wireframing, component design systems and rapid prototyping.'],
      ['design', 'Design', 'Canva', 'Rapid marketing collateral, social creative variations and brand template libraries.'],
      ['design', 'Design', 'Adobe Creative Cloud', 'Professional studio photo retouching, vector brand identities and motion graphics.'],
      ['web', 'Web &amp; CMS', 'WordPress', 'Editorial publication systems, content portals and headless CMS architectures.'],
      ['web', 'Commerce', 'Shopify', 'High-converting D2C storefronts, streamlined checkout funnels and app integrations.'],
      ['crm', 'CRM', 'HubSpot', 'Inbound marketing automation, enterprise CRM pipelines and lead scoring logic.'],
      ['crm', 'Automation', 'Mailchimp', 'Email marketing, automated cart recovery and subscriber segmentation.'],
    ];
    foreach ($tools as [$cat, $badge, $name, $purpose]): ?>
      <article class="technology-card tilt-card reveal-up" data-category="<?= $cat ?>"><span><?= $badge ?></span>
        <h3><?= $name ?></h3>
        <p><?= $purpose ?></p>
      </article>
    <?php endforeach; ?>
  </div>
  <p class="technology-note reveal-up">All platform names and trademarks are property of their respective owners. BusinessDoctor deploys these
    industry-standard technologies across client engagements.</p>
</section>

<!-- BLOG -->
<section class="section blog-home-section bg-ambient-glow" id="insightsSection">
  <div class="section-header">
    <p class="section-kicker reveal-up">ENGINEERING PERSPECTIVES &amp; BLOG</p>
    <h2 class="display-heading reveal-up">Digital Marketing, Technology &amp; <em>Business Growth Insights</em></h2>
    <p class="body-large blog-home-intro reveal-up">At Business Doctor, we focus on modern technology and smart digital solutions that improve your brand's online
      visibility and website performance and help the sustainable growth of your business.</p>
  </div>
  <?php if (!empty($insightsList)): ?>
    <div class="blog-home-grid">
      <?php foreach ($insightsList as $pi => $post): ?>
        <article class="blog-home-card tilt-card reveal-up">
          <div class="blog-home-art"><img src="<?= $homeImageFor($post, $homeBlogImages[$pi % 3]) ?>" width="840" height="472" loading="lazy" decoding="async" alt="<?= e($post['cover_image_alt'] ?? $post['title']) ?>"></div>
          <div class="blog-home-meta"><span><?= e($post['category']) ?></span><span><?= e($post['reading_time']) ?></span></div>
          <?php if ($pi === 0): ?><span class="case-verified bd-featured-pill">Featured Perspective</span><?php endif; ?>
          <h3><a href="<?= getBlogUrl($post['slug']) ?>"><?= e($post['title']) ?></a></h3>
          <p><?= e($post['summary']) ?></p>
          <div class="blog-author"><b><?= strtoupper(substr($post['author_name'] ?: 'BD', 0, 2)) ?></b><span><?= e($post['author_name']) ?><?php if (!empty($post['author_title'])): ?><br><span class="blog-author-role"><?= e($post['author_title']) ?></span><?php endif; ?></span></div>
          <a class="bd-cta-btn bd-cta-sm blog-card-cta magnetic" href="<?= getBlogUrl($post['slug']) ?>">Read Blog <span class="btn-arrow" aria-hidden="true">&nearr;</span></a>
        </article>
      <?php endforeach; ?>
    </div>
  <?php else: ?>
    <p class="bd-empty-state">No published blog articles currently available.</p>
  <?php endif; ?>
  <div class="section-cta-center reveal-up">
    <a class="bd-cta-btn magnetic" href="<?= getBlogListingUrl() ?>">View All Blogs &amp; Insights <span class="btn-arrow" aria-hidden="true">&nearr;</span></a>
  </div>
</section>

<!-- FAQS -->
<section class="section faq-section section-tint" id="faq">
  <div class="section-header">
    <p class="section-kicker reveal-up">FREQUENTLY ASKED QUESTIONS</p>
    <h2 class="display-heading reveal-up">Frequently Asked Questions About <em>BusinessDoctor Services</em></h2>
    <p class="body-large faq-intro reveal-up">Clear answers on our digital marketing strategy, web performance engineering, SEO growth, and advertising ROI.</p>
  </div>
  <div class="faq-layout">
    <div class="faq-intro-col">
      <div class="faq-visual-card image-reveal tilt-card">
        <img src="<?= bdImg('social-media-team.jpg') ?>" width="960" height="720" loading="lazy" decoding="async" alt="Business Doctor digital marketing strategists discussing growth roadmaps">
      </div>
    </div>
    <div class="faq-list">
      <?php
      $homeFaqs = [
        ['How do I choose the Best Digital Marketing company for My Business?', 'Choosing a digital marketing company will depend on your goals, budget and target audience. You want to find an company that will understand your needs and provide the correct services with a clear strategy to help your business grow.'],
        ['What digital marketing services does BusinessDoctor offer?', 'BusinessDoctor offers digital marketing services including SEO, social media marketing, paid advertising, content marketing and website development.'],
        ['How can digital marketing help My Business grow?', 'Digital marketing can help your business gain more visibility online. It can improve your website traffic, create brand awareness, lead generation and increase sales.'],
        ['How long will it take my digital marketing to deliver results?', 'The amount of time that it takes to deliver results will depend on your goals. Paid advertising can provide fast results with increased traffic and lead generation. SEO usually takes several months to see any real improvements.'],
      ];
      foreach ($homeFaqs as $fi => [$q, $a]): ?>
        <article class="faq-item reveal-up">
          <button type="button" aria-expanded="false"><span><?= sprintf('%02d', $fi + 1) ?></span><span><?= e($q) ?></span><i>+</i></button>
          <div class="faq-answer" hidden><p><?= e($a) ?></p></div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- FINAL CTA -->
<section class="contact-banner final-roadmap" id="cta">
  <div class="banner-orb" aria-hidden="true"></div>
  <div class="banner-orb-lavender" aria-hidden="true"></div>
  <p class="section-kicker reveal-up">ACCELERATE YOUR ROADMAP</p>
  <div class="banner-content reveal-up">
    <div>
      <h2>Ready to Move Your Business <em>Beyond Limitations?</em></h2>
      <p>Whether you need a bespoke web application, high-ROI performance marketing campaigns, or comprehensive
        marketplace management, our senior technical teams are ready to execute.</p>
    </div>
    <div class="final-cta-actions">
      <a class="banner-cta magnetic" href="/contact">Start an Enterprise Project <i>&nearr;</i></a>
      <a class="final-secondary magnetic" href="<?= getServicesOverviewUrl() ?>">Explore Our Services <span>&nearr;</span></a>
    </div>
  </div>
</section>

<script>
  // Capabilities explorer tabs
  (function () {
    var root = document.getElementById('capabilitiesTypographicIndex');
    if (!root) return;
    var tabs = Array.prototype.slice.call(root.querySelectorAll('.bd-cap-tab'));
    var activate = function (tab, focus) {
      tabs.forEach(function (t) {
        var on = t === tab;
        t.classList.toggle('is-active', on);
        t.setAttribute('aria-selected', on ? 'true' : 'false');
        t.tabIndex = on ? 0 : -1;
        var pane = document.getElementById(t.dataset.capTarget);
        if (pane) { pane.hidden = !on; pane.classList.toggle('is-active', on); }
      });
      if (focus) tab.focus();
    };
    tabs.forEach(function (tab, i) {
      tab.tabIndex = tab.classList.contains('is-active') ? 0 : -1;
      tab.addEventListener('click', function () { activate(tab, false); });
      tab.addEventListener('keydown', function (e) {
        var next = null;
        if (e.key === 'ArrowDown' || e.key === 'ArrowRight') next = tabs[(i + 1) % tabs.length];
        if (e.key === 'ArrowUp' || e.key === 'ArrowLeft') next = tabs[(i - 1 + tabs.length) % tabs.length];
        if (next) { e.preventDefault(); activate(next, true); }
      });
    });
  })();
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
