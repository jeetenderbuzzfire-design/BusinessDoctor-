<?php
/**
 * BusinessDoctor About Page
 * Enterprise IT Solutions & Digital Services Practice
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'About our company / Business Doctor - Digital Marketing company in India';
$pageDescription = 'Business Doctor is a digital marketing company in India that provides seo services in india , ppc services, social media marketing in India, website development services and graphic design services in India, which helps your business to grow and reach its full potential.';
$canonicalUrl = appUrl('about');
$schemaPageKey = 'about';
$bodyPage = 'about';

require_once __DIR__ . '/includes/header.php';
?>

<!-- PAGE HEADER HERO -->
<section class="page-hero page-hero-split" id="aboutHero">
  <div class="hero-atmosphere hero-atmosphere-subtle" aria-hidden="true">
    <span class="hero-particles"></span>
    <span class="hero-glow-blue"></span>
    <span class="hero-glow-lavender"></span>
    <span class="hero-wave hero-wave-one"></span>
    <span class="hero-wave hero-wave-two"></span>
  </div>
  <div class="page-hero-copy">
    <div class="section-kicker reveal-up"><span>01</span><span class="kicker-rule"></span><span>About our company</span></div>
    <h1 class="page-title split-lines">Business Doctor - <br><em>Digital Marketing company in India</em></h1>
    <p class="page-lede reveal-up">Business Doctor is a digital marketing company in India that provides seo services in india , ppc services, social media marketing in India, website development services and graphic design services in India, which helps your business to grow and reach its full potential. We personalize every strategy according to your business needs. We aim to increase your brand visibility and get you quality leads.</p>
    <div class="service-hero-actions reveal-up">
      <a class="bd-cta-btn magnetic" href="<?= appUrl('contact') ?>">Schedule a Project Consultation <span class="btn-arrow" aria-hidden="true">&nearr;</span></a>
      <a class="bd-cta-secondary magnetic" href="<?= getServicesOverviewUrl() ?>">Explore Our Services <span class="btn-arrow" aria-hidden="true">&rarr;</span></a>
    </div>
    <div class="bd-pill-row bd-hero-trust reveal-up" aria-label="Key highlights">
      <span class="bd-pill">Transparent Weekly Reporting</span>
      <span class="bd-pill">Tailored Business Strategy</span>
      <span class="bd-pill">Full-Service Digital Delivery</span>
      <span class="bd-pill">Measurable Growth &amp; Leads</span>
    </div>
  </div>
  <div class="page-hero-aside reveal-up">
    <div class="page-hero-photo-card tilt-card">
      <img src="<?= bdImg('marketing-team-analytics.jpg') ?>" srcset="<?= bdImg('marketing-team-analytics-sm.jpg') ?> 540w, <?= bdImg('marketing-team-analytics.jpg') ?> 1080w" sizes="(max-width: 900px) 92vw, 46vw" width="1080" height="701" fetchpriority="high" decoding="async" alt="Business Doctor digital marketing team in India">
      <div class="photo-glass-accent" aria-hidden="true"><span></span><i></i></div>
    </div>
    <span class="page-aside-orb page-aside-orb-blue" aria-hidden="true"></span>
    <span class="page-aside-orb page-aside-orb-lavender" aria-hidden="true"></span>
  </div>
</section>

<!-- THE BUSINESSDOCTOR PHILOSOPHY -->
<section class="section values-section section-tint" id="philosophySection">
  <div class="section-header">
    <div class="section-kicker reveal-up"><span>02</span><span class="kicker-rule"></span><span>The BusinessDoctor philosophy</span></div>
    <h2 class="display-heading reveal-up">Why Businesses Call BusinessDoctor the <em>Best Digital Marketing Company in India</em></h2>
    <p class="body-large reveal-up">We believe that every business has the potential to grow and we provide a full-service digital marketing company that helps your business grow.Our professional team helps you at every step from web development to lead generation. We don't make big promises and leave you in the middle, we provide you with weekly reports and updates on your business so that you can track your growth as well.</p>
  </div>
  <div class="values-grid">
    <article class="value-item reveal-up">
      <div class="card-badge-row">
        <span class="value-num">01 // Diagnostic Identification</span>
        <span class="card-icon-circle is-sm" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg></span>
      </div>
      <h3>Challenges a Digital Marketing Company in India Can Help Solve</h3>
      <p>Does your business have low lead generation, poor website performance, poor user experience and a low conversion rate? If these challenges are limiting your growth, you need the right strategy to grow your business from Business Doctor- a trusted digital marketing company in India that helps your brand to get quality customers.</p>
    </article>
    <article class="value-item reveal-up">
      <div class="card-badge-row">
        <span class="value-num">02 // The Clinical Diagnosis</span>
        <span class="card-icon-circle is-sm" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg></span>
      </div>
      <h3>End-to-End Digital Marketing Services in India</h3>
      <p>Business Doctor's experienced digital marketing team identifies the root cause of your low performance and makes a personalized solution plan that suits your business problem. We believe that every business needs a different approach to grow. Our professional team manages everything on-page, off-page, Website development and more.</p>
    </article>
    <article class="value-item reveal-up">
      <div class="card-badge-row">
        <span class="value-num">03 // Measurable Execution</span>
        <span class="card-icon-circle is-sm" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg></span>
      </div>
      <h3>Growth-Focused Digital Marketing Solutions in India</h3>
      <p>Once we identify the problem and create the plan, we implement it and follow up till we reach the desired result. As a full-service digital marketing company, we provide everything from developing user friendly websites to improving marketing campaigns, our aim is to deliver measurable results.</p>
    </article>
  </div>
</section>

<!-- FOUR COMMITMENTS -->
<section class="section about-story bg-ambient-waves" id="commitmentsSection">
  <div class="ambient-wave-layer" aria-hidden="true"><span class="ambient-wave-shape wave-top"></span><span class="ambient-wave-shape wave-bottom"></span></div>
  <div class="section-header">
    <div class="section-kicker reveal-up"><span>03</span><span class="kicker-rule"></span><span>Our commitments</span></div>
    <h2 class="display-heading reveal-up">Four Commitments We Stand By as a <em>Digital Marketing Company</em></h2>
    <p class="body-large reveal-up">As a Digital Marketing company in India, we believe that successful partnership is built on trust, accountability, engineering excellence and transparency. We follow our four non-negotiable commitments to make sure that every business achieves its full potential.</p>
  </div>
  <div class="service-benefits-grid">
    <article class="service-box-item reveal-up">
      <div class="card-badge-row"><span class="service-box-num">01</span><span class="card-icon-circle is-sm" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg></span></div>
      <h3>Clean, Framework-Free Code</h3>
      <p>Business Doctor, a trusted digital marketing company in India focuses on clean coding, which avoids unnecessary heavy frameworks and makes websites fast, effective and user-friendly providing users with a smooth and seamless experience and helping to make your business recognisable.</p>
    </article>
    <article class="service-box-item reveal-up">
      <div class="card-badge-row"><span class="service-box-num">02</span><span class="card-icon-circle is-sm" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg></span></div>
      <h3>Measurable Commercial ROI</h3>
      <p>Business Doctor is a professional digital marketing company. Our team doesn't just focus on improving website marketing,we identify the gaps of your business that are holding it back and work on them so that you get quality leads. We also track how many leads, sales, and conversions you are getting.</p>
    </article>
    <article class="service-box-item reveal-up">
      <div class="card-badge-row"><span class="service-box-num">03</span><span class="card-icon-circle is-sm" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="8" rx="2" ry="2"/><rect x="2" y="14" width="20" height="8" rx="2" ry="2"/><line x1="6" y1="6" x2="6.01" y2="6"/><line x1="6" y1="18" x2="6.01" y2="18"/></svg></span></div>
      <h3>Integrated End-to-End Delivery</h3>
      <p>BusinessDoctor, a digital marketing company in India provides full services in digital marketing from website development to digital marketing so that you get all services on one platform.</p>
    </article>
    <article class="service-box-item reveal-up">
      <div class="card-badge-row"><span class="service-box-num">04</span><span class="card-icon-circle is-sm" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg></span></div>
      <h3>Long-Term Partnership &amp; Support</h3>
      <p>We don't just believe in making a website we believe in building long term business relationships. We monitor your business’s regular performance, improve the strategy according to needs and support you at every step so that your business can grow continuously.</p>
    </article>
  </div>
</section>

<!-- MISSION & VISION -->
<section class="section section-tint" id="missionVision" aria-label="Mission and Vision">
  <div class="section-header">
    <div class="section-kicker reveal-up"><span>04</span><span class="kicker-rule"></span><span>Our purpose &amp; direction</span></div>
    <h2 class="display-heading reveal-up">Business Growth Through <em>Digital Marketing Solutions</em></h2>
    <p class="body-large reveal-up">At BusinessDoctor, we help businesses grow through a strategic digital marketing plan and innovative technology. As a digital marketing expert in India, we focus on improving online visibility, generating quality leads, improving user experiences and increasing conversions.</p>
  </div>
  <div class="service-two-col">
    <div class="service-card-panel reveal-up">
      <div class="service-panel-head"><p class="section-kicker">OUR MISSION</p><span class="card-icon-circle is-sm" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg></span></div>
      <h3>Digital Marketing Solutions for Business Growth</h3>
      <p>Business Doctor's mission is to overcome the challenges that your business is facing by providing the right strategy so that you get potential customers. Through transparency and technical excellence, we want to create impact and make your brand unforgettable.</p>
    </div>
    <div class="service-card-panel reveal-up">
      <div class="service-panel-head"><p class="section-kicker">OUR VISION</p><span class="card-icon-circle is-sm" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/><path d="M2 12h20"/></svg></span></div>
      <h3>Trusted Digital Marketing company for Business Growth</h3>
      <p>Business Doctors is a trusted digital marketing company in India. Our vision is to be a digital marketing partner for businesses to empower businesses with innovative digital strategies, advanced technologies, lead generation and sustainable growth. We want to provide solutions for your digital challenges, so that you can build a strong online presence.</p>
    </div>
  </div>
</section>

<!-- CALL TO ACTION -->
<section class="contact-banner final-roadmap" id="cta">
  <div class="banner-orb" aria-hidden="true"></div>
  <div class="banner-orb-lavender" aria-hidden="true"></div>
  <div class="section-kicker reveal-up"><span>05</span><span class="kicker-rule"></span><span>Say hello</span></div>
  <div class="banner-content reveal-up">
    <div>
      <h2>Ready to Elevate Your <em>Digital Capabilities?</em></h2>
      <p>Schedule an introductory discovery call with our tech leads to discuss your web development, digital marketing, or branding requirements.</p>
      <p class="bd-banner-meta">
        <span>Direct Advisory: <?= defined('APP_PHONE') ? e(APP_PHONE) : '+91 99994 48988' ?></span>
        <span>Official Email: <?= defined('APP_EMAIL') ? e(APP_EMAIL) : 'contact@businessdoctor.com' ?></span>
        <span>Response SLA: Within 2 Business Hours</span>
      </p>
    </div>
    <div class="final-cta-actions">
      <a class="banner-cta magnetic" href="<?= appUrl('contact') ?>">Schedule a Project Consultation <i>&nearr;</i></a>
      <a class="final-secondary magnetic" href="<?= getServicesOverviewUrl() ?>">Explore Our Services <span>&nearr;</span></a>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
