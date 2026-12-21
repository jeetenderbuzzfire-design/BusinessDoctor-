<?php
/**
 * BusinessDoctor Contact & Executive Consultation Desk
 * Enterprise IT Solutions & Digital Services Practice
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

$inquiryService = trim((string)($_GET['service'] ?? ''));
$inquiryCapability = trim((string)($_GET['capability'] ?? ''));

$pageTitle = 'Executive Consultation & Inquiries — BusinessDoctor Enterprise IT';
$pageDescription = 'Connect directly with BusinessDoctor software architects, digital marketing leads, and cloud engineers for custom web systems, performance SEO, or e-commerce scaling.';
$pageHeading = 'Growth Breakthrough';
$pageEyebrow = 'DIRECT ARCHITECTURAL CONSULTATION';
$canonicalUrl = getBaseUrl() . '/contact';

if ($inquiryService !== '') {
    $preService = $inquiryService;
    $canonicalParams = '?service=' . urlencode($inquiryService);
    if ($inquiryCapability !== '') {
        $canonicalParams .= '&capability=' . urlencode($inquiryCapability);
        $pageHeading = $inquiryCapability;
        $pageEyebrow = strtoupper($inquiryService) . ' // SPECIALIZED SCOPE';
        $pageTitle = 'Inquire for ' . $inquiryCapability . ' (' . $inquiryService . ') — BusinessDoctor';
        $pageDescription = 'Connect directly with senior practice leads for ' . $inquiryCapability . ' under ' . $inquiryService . '. Request a tailored technical proposal and consultation.';
    } else {
        $pageHeading = $inquiryService;
        $pageEyebrow = 'PRACTICE ADVISORY // ' . strtoupper($inquiryService);
        $pageTitle = 'Inquire for ' . $inquiryService . ' — BusinessDoctor Consultation';
        $pageDescription = 'Schedule an executive strategy consultation for ' . $inquiryService . ' in India. Get direct architectural advice and custom scope estimates within 24 hours.';
    }
    $canonicalUrl = getBaseUrl() . '/contact';
} else {
    $preService = 'Web & Custom Software Development';
}

$practices = getPracticeAreas();

$schemaPageKey = 'contact';
$schemaContextData = [
    'title' => $pageTitle,
    'summary' => $pageDescription,
    'canonical_url' => $canonicalUrl
];

$bodyPage = 'contact';

require_once __DIR__ . '/includes/header.php';
?>

<!-- HERO — EXECUTIVE ADVISORY DESK -->
<section class="page-hero contact-page-hero page-hero-split">
  <div class="hero-atmosphere hero-atmosphere-subtle" aria-hidden="true">
    <span class="hero-particles"></span>
    <span class="hero-glow-blue"></span>
    <span class="hero-glow-lavender"></span>
    <span class="hero-wave hero-wave-one"></span>
    <span class="hero-wave hero-wave-two"></span>
  </div>
  <div class="page-hero-copy">
    <div class="section-kicker reveal-up"><span>01</span><span class="kicker-rule"></span><span><?= e($pageEyebrow) ?></span></div>
    <h1 class="page-title split-lines">
      <?php if (!empty($inquiryService)): ?>
        Consultation &amp; Scoping for <br><em><?= e($pageHeading) ?></em>
      <?php else: ?>
        Let’s Engineer Your Next <br><em>Growth Breakthrough</em>
      <?php endif; ?>
    </h1>
    <p class="page-lede reveal-up">Direct access to principal software architects, performance marketers, and e-commerce growth leads. No junior account managers or sales runaround.</p>
    <div class="bd-sla-grid reveal-up">
      <div class="bd-sla-item">
        <span class="card-icon-circle is-sm" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg></span>
        <div><strong>Sub-2 Hour SLA11</strong><small>Rapid technical review</small></div>
      </div>
      <div class="bd-sla-item">
        <span class="card-icon-circle is-sm" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg></span>
        <div><strong>100% NDA Protected</strong><small>Confidentiality guaranteed</small></div>
      </div>
      <div class="bd-sla-item">
        <span class="card-icon-circle is-sm" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg></span>
        <div><strong>Direct Tech Leads</strong><small>Speak code &amp; strategy</small></div>
      </div>
    </div>
  </div>
  <div class="page-hero-aside reveal-up">
    <div class="page-hero-photo-card page-hero-3d-card tilt-card">
      <img src="<?= bdImg('contact-illustration.jpg') ?>" srcset="<?= bdImg('contact-illustration-sm.jpg') ?> 540w, <?= bdImg('contact-illustration.jpg') ?> 960w" sizes="(max-width: 900px) 92vw, 46vw" width="960" height="640" fetchpriority="high" decoding="async" alt="Business consultation and communication illustration">
    </div>
    <span class="page-aside-orb page-aside-orb-blue" aria-hidden="true"></span>
    <span class="page-aside-orb page-aside-orb-lavender" aria-hidden="true"></span>
  </div>
</section>

<!-- MAIN WORKSPACE: CHANNELS + PROPOSAL FORM -->
<section class="section contact-section bg-ambient-waves" id="contact-enquiry-form">
  <div class="ambient-wave-layer" aria-hidden="true"><span class="ambient-wave-shape wave-top"></span><span class="ambient-wave-shape wave-bottom"></span></div>
  <div class="contact-layout">
    <div class="contact-details reveal-up">
      <div class="form-heading bd-channel-head"><span><span class="bd-status-dot" aria-hidden="true"></span> ACTIVE CHANNELS</span><span>MON–SAT 9AM–8PM IST</span></div>
      <h2 class="bd-card-title">Direct Technical Engagement</h2>
      <p class="bd-card-text">You speak directly with practicing software architects and digital growth leads who can review architecture schematics, unit economics, and code repositories on Day 1.</p>

      <div class="contact-detail-block">
        <span><span class="contact-detail-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg></span>ENTERPRISE ADVISORY LINE</span>
        <a href="tel:<?= preg_replace('/[^\d\+]/', '', APP_PHONE) ?>"><?= APP_PHONE ?> &nearr;</a>
      </div>
      <div class="contact-detail-block">
        <span><span class="contact-detail-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg></span>PROPOSALS &amp; AUDIT DESK</span>
        <a href="mailto:<?= APP_EMAIL ?>"><?= APP_EMAIL ?> &nearr;</a>
      </div>
      <div class="contact-detail-block">
        <span><span class="contact-detail-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/></svg></span>DELIVERY CENTRE HEADQUARTERS</span>
        <p><?= APP_HEADQUARTERS ?></p>
      </div>

      <div class="bd-protocol">
        <p class="section-kicker">HOW WE ENGAGE</p>
        <h3>4-Stage Partnership Protocol</h3>
        <ol>
          <li><span>01</span><div><strong>Technical Discovery Call</strong><p>30-minute scoping session with a Senior Solutions Architect to examine requirements and bottlenecks.</p></div></li>
          <li><span>02</span><div><strong>Architecture &amp; Growth Audit</strong><p>Deep-dive inspection into Core Web Vitals, conversion funnel telemetry, or PPC waste.</p></div></li>
          <li><span>03</span><div><strong>Fixed-Scope Milestone Plan</strong><p>Transparent commercial proposal with exact deliverables, SLAs, and technical specifications.</p></div></li>
          <li><span>04</span><div><strong>Rapid Production Sprint</strong><p>Bi-weekly deployments, staging environment previews, and direct Slack/Teams coordination.</p></div></li>
        </ol>
      </div>
    </div>

    <form class="contact-form reveal-up" id="contact-form" action="api/submit-contact.php" method="POST">
      <input type="hidden" name="csrf_token" value="<?= getCsrfToken() ?>">
      <div class="form-heading"><span>PROJECT SPECIFICATION</span><span>Fields marked * are required</span></div>
      <h2 class="bd-card-title">Request a Project Proposal</h2>
      <p class="bd-card-text">Detail your technical scope or digital objectives. Our principal solutions engineers will review your requirements and respond within 2 business hours.</p>

      <div class="bd-form-row">
        <label class="form-field" for="contact_name"><span>Full Name *</span><input type="text" id="contact_name" name="full_name" required placeholder="e.g. Marcus Vance" autocomplete="name"></label>
        <label class="form-field" for="contact_email"><span>Corporate Work Email *</span><input type="email" id="contact_email" name="email" required placeholder="e.g. marcus@enterprise.com" autocomplete="email"></label>
      </div>
      <div class="bd-form-row">
        <label class="form-field" for="contact_phone"><span>Direct Phone / WhatsApp</span><input type="tel" id="contact_phone" name="phone" placeholder="+1 (555) 000-0000" autocomplete="tel"></label>
        <label class="form-field" for="contact_org"><span>Company / Website URL *</span><input type="text" id="contact_org" name="organization" required placeholder="e.g. Acme Corp / acme.com" autocomplete="organization"></label>
      </div>
      <label class="form-field" for="service_interest"><span>Practice / Capability of Primary Interest *</span>
        <select id="service_interest" name="service_interest" required>
          <option value="Full Comprehensive Digital Audit" <?= $preService === 'Full Comprehensive Digital Audit' ? 'selected' : '' ?>>Comprehensive Digital &amp; Architecture Audit</option>
          <?php foreach ($practices as $slug => $p): ?>
            <option value="<?= e($p['name']) ?>" <?= $preService === $p['name'] ? 'selected' : '' ?>><?= e($p['name']) ?></option>
          <?php endforeach; ?>
          <option value="Custom Software & Cloud Infrastructure">Custom Software &amp; Cloud Infrastructure</option>
          <option value="Other Bespoke Engagement">Other Bespoke Strategic Engagement</option>
        </select>
      </label>
      <div class="bd-pill-row bd-service-pills">
        <button type="button" class="bd-pill contact-pill-btn" onclick="selectServicePill('Web Development')">+ Web Development</button>
        <button type="button" class="bd-pill contact-pill-btn" onclick="selectServicePill('SEO')">+ SEO &amp; Organic</button>
        <button type="button" class="bd-pill contact-pill-btn" onclick="selectServicePill('PPC & Paid Ads')">+ PPC Advertising</button>
        <button type="button" class="bd-pill contact-pill-btn" onclick="selectServicePill('Ecommerce Management')">+ E-Commerce</button>
        <button type="button" class="bd-pill contact-pill-btn" onclick="selectServicePill('UI/UX Design & Branding')">+ UI/UX Design</button>
      </div>
      <label class="form-field" for="contact_msg"><span>Project Goals, Architecture &amp; Target Timeline *</span>
        <textarea id="contact_msg" name="message" required rows="5" placeholder="Outline your objectives, current tech stack, pain points, website URLs, and expected launch date. (e.g. Migrating to custom PHP microservices, improving Core Web Vitals to sub-second TTFB, scaling Google Ads ROAS)..."></textarea>
      </label>
      <div class="form-submit-row"><button type="submit" class="submit-button magnetic">Submit Project Inquiry <span>&nearr;</span></button></div>
      <p class="form-disclaimer bd-trust-line"><span>&check; Zero Spam Guarantee</span><span>&bull;</span><span>Encrypted Data Storage</span><span>&bull;</span><span>Direct Architect Response</span></p>
    </form>
  </div>
</section>

<script>
function selectServicePill(serviceName) {
  const select = document.getElementById('service_interest');
  if (!select) return;
  for (let i = 0; i < select.options.length; i++) {
    if (select.options[i].text.toLowerCase().includes(serviceName.toLowerCase()) ||
        select.options[i].value.toLowerCase().includes(serviceName.toLowerCase())) {
      select.selectedIndex = i;
      select.dispatchEvent(new Event('change'));
      break;
    }
  }
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
