<?php
/**
 * BusinessDoctor Service Detail View — Product Photography
 * Discipline 08 — Full-Width Modern Enterprise Landing Page
 * Brand Color: #06B5F9
 */

declare(strict_types=1);

$serviceName = 'Product Photography';
$serviceSlug = 'product-photography';
$consultationUrl = appUrl('contact?service=' . urlencode($serviceName));
?>

<!-- ============================================================
     SECTION 1 — HERO SECTION
     ============================================================ -->
<section class="srv-hero" id="overview">
  <div class="srv-container">
    <div class="srv-row srv-align-center">
      <div class="srv-col-12 srv-col-lg-6">
        <div class="srv-eyebrow">
          <span class="srv-eyebrow-dot"></span>
          <span>PRODUCT PHOTOGRAPHY COMPANY IN DELHI</span>
        </div>
        <h1 class="srv-hero-title">
          Product Photography Company in Delhi That Turns <span class="text-brand">Browsers Into Buyers</span>
        </h1>
        <p class="srv-hero-desc">
          Product photography is not just about clicking pictures of your product, it is more about having the right angle, right lighting, right background and more, which makes your product more premium. Business Doctor is a product photography company in Delhi that provides product photography services. Our professional team manages everything from the background to the camera angle that makes your product more realistic.
        </p>

        <div class="srv-hero-actions">
          <a href="<?= e($consultationUrl) ?>" class="btn-srv-primary">
            <span>Schedule Diagnostic Call</span>
            <svg class="btn-srv-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
              <line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/>
            </svg>
          </a>
          <a href="#services-list" class="btn-srv-secondary">
            <span>Explore Scope</span>
            <svg class="btn-srv-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <polyline points="6 9 12 15 18 9"/>
            </svg>
          </a>
        </div>
      </div>

      <div class="srv-col-12 srv-col-lg-6 mt-4 mt-lg-0">
        <div class="srv-hero-visual">
          <div class="srv-visual-glow"></div>
          <div class="srv-visual-frame">
            <svg viewBox="0 0 600 440" fill="none" xmlns="http://www.w3.org/2000/svg" style="width:100%; height:auto; display:block;">
              <rect width="600" height="440" rx="14" fill="#071A2C"/>
              <path d="M0 44H600M0 88H600M0 132H600M0 176H600M0 220H600M0 264H600M0 308H600M0 352H600M0 396H600" stroke="#06B5F9" stroke-opacity="0.08"/>
              <path d="M60 0V440M120 0V440M180 0V440M240 0V440M300 0V440M360 0V440M420 0V440M480 0V440M540 0V440" stroke="#06B5F9" stroke-opacity="0.08"/>
              <rect width="600" height="40" rx="14" fill="#0A223B"/>
              <circle cx="28" cy="20" r="5" fill="#F87171"/><circle cx="46" cy="20" r="5" fill="#FBBF24"/><circle cx="64" cy="20" r="5" fill="#34D399"/>
              <text x="90" y="24" fill="#8FA3B8" font-family="monospace" font-size="11" font-weight="600">businessdoctor.internal :: telemetry-engine.v2</text>
              
              <rect x="50" y="70" width="230" height="90" rx="8" fill="#0D2644" stroke="#06B5F9" stroke-width="1.5" stroke-opacity="0.4"/>
              <text x="70" y="95" fill="#06B5F9" font-family="monospace" font-size="11" font-weight="bold">// DISCIPLINE // 08</text>
              <text x="70" y="122" fill="#F5F7FA" font-family="sans-serif" font-size="14" font-weight="bold">Product Photography</text>
              <text x="70" y="142" fill="#B8C7D9" font-family="monospace" font-size="11">Active Execution &bull; Calibrated</text>

              <rect x="320" y="70" width="230" height="90" rx="8" fill="#0D2644" stroke="#06B5F9" stroke-width="1.5" stroke-opacity="0.4"/>
              <text x="340" y="95" fill="#06B5F9" font-family="monospace" font-size="11" font-weight="bold">// AUDIT &amp; QUALITY</text>
              <text x="340" y="122" fill="#F5F7FA" font-family="sans-serif" font-size="14" font-weight="bold">Enterprise SLA Standards</text>
              <text x="340" y="142" fill="#B8C7D9" font-family="monospace" font-size="11">Continuous Accountability</text>

              <line x1="280" y1="115" x2="320" y2="115" stroke="#06B5F9" stroke-width="2" stroke-dasharray="3 3"/>

              <rect x="50" y="180" width="500" height="225" rx="10" fill="#051424" stroke="#06B5F9" stroke-width="1" stroke-opacity="0.3"/>
              <text x="70" y="210" fill="#34D399" font-family="monospace" font-size="12">$ execute --benchmark product-photography</text>
              <text x="70" y="235" fill="#F5F7FA" font-family="monospace" font-size="11">&gt; 200 OK &bull; [Status: Calibrated] [Throughput: High]</text>
              <text x="70" y="260" fill="#8FA3B8" font-family="monospace" font-size="11">&gt; Core Standard: Zero Fluff, Measurable Business ROI</text>
              <text x="70" y="285" fill="#06B5F9" font-family="monospace" font-size="11">&gt; Verification Protocol: 100% Quality Assurance</text>
              <text x="70" y="310" fill="#B8C7D9" font-family="monospace" font-size="11">&gt; Operational Readiness: Verified</text>
              <text x="70" y="340" fill="#34D399" font-family="monospace" font-size="11">&gt; All Systems Active</text>
            </svg>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ============================================================
     SECTION 2 — SERVICE INTRODUCTION
     ============================================================ -->
<section class="srv-section srv-bg-surface" id="introduction">
  <div class="srv-container">
    <div class="srv-row srv-align-center">
      <div class="srv-col-12 srv-col-lg-6">
        <div class="srv-badge mb-3">
          <span class="srv-badge-dot"></span>
          <span>VISUAL CONVERSION STANDARDS</span>
        </div>
        <h2 class="srv-section-title">
          Why Photography Is Your <span class="text-brand">Best Sales Closer</span>
        </h2>
        <p class="srv-section-subtitle mb-4">
          In today's world, customers cannot buy a product just by looking at its photo because physical feel by touching it is not possible; that is where product photography comes in. Business Doctor is a product photography company that provides product photography, which plays an important role in building customer trust.
        </p>
        <p class="srv-card-desc mb-4">
          A well-equipped studio setup is required for professional photography. We use a Sony 61 MP camera for high-resolution image capture. We use perfect lighting to highlight every detail that makes your product look attractive. We don't focus on capturing aesthetic photos, we focus on e-commerce product photography, which helps customers understand your product and builds customer trust.
        </p>

        <div class="srv-feature-list mb-4">
          <div class="srv-feature-item">
            <svg class="srv-check-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
            <div>
              <strong class="text-white">Pure White RGB 255:</strong> 
              <span class="text-secondary">100% compliant with Amazon, Flipkart, and Google Shopping technical standards.</span>
            </div>
          </div>
          <div class="srv-feature-item">
            <svg class="srv-check-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
            <div>
              <strong class="text-white">Lifestyle Staging:</strong> 
              <span class="text-secondary">Showing the product in a real-life setting so that customers can imagine how and where they can use it.</span>
            </div>
          </div>
          <div class="srv-feature-item">
            <svg class="srv-check-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
            <div>
              <strong class="text-white">Colour Calibration:</strong> 
              <span class="text-secondary">Making sure that the product's colours in photos look as close as possible to the actual colour of the product.</span>
            </div>
          </div>
          <div class="srv-feature-item">
            <svg class="srv-check-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
            <div>
              <strong class="text-white">Macro Detailing:</strong> 
              <span class="text-secondary">Taking close-up shots - highlighting small details, finish, texture and product quality</span>
            </div>
          </div>
        </div>

        <div class="pt-2">
          <a href="<?= e($consultationUrl) ?>" class="btn-srv-primary">
            <span>Schedule Diagnostic Call</span>
            <svg class="btn-srv-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
          </a>
        </div>
      </div>

      <div class="srv-col-12 srv-col-lg-6 mt-4 mt-lg-0">
        <div class="srv-hud-card">
          <div class="srv-hud-header">
            <span class="srv-hud-title">STUDIO CALIBRATION TELEMETRY</span>
            <span class="srv-hud-status">
              <span class="srv-hud-pulse"></span>
              SYSTEM STATUS: OPTIMAL
            </span>
          </div>
          <div class="srv-hud-body">
            <p class="srv-card-desc mb-4">
              Real-time telemetry tracking performance velocity, conversion attribution, and brand authority.
            </p>
            <div class="srv-hud-metrics">
              <div class="srv-hud-metric-box">
                <div class="srv-hud-metric-num">61 MP</div>
                <div class="srv-hud-metric-label">High-Resolution Stills</div>
              </div>
              <div class="srv-hud-metric-box">
                <div class="srv-hud-metric-num">RGB 255</div>
                <div class="srv-hud-metric-label">Pure White Background</div>
              </div>
              <div class="srv-hud-metric-box">
                <div class="srv-hud-metric-num">100%</div>
                <div class="srv-hud-metric-label">Marketplace Compliant</div>
              </div>
              <div class="srv-hud-metric-box">
                <div class="srv-hud-metric-num">24 to 72</div>
                <div class="srv-hud-metric-label">360-Degree Frames</div>
              </div>
            </div>
            <div class="srv-hud-tag-list mt-3">
              <span class="srv-tool-badge">Professional DSLR / Mirrorless Cameras</span>
              <span class="srv-tool-badge">Macro Lenses</span>
              <span class="srv-tool-badge">Studio Lighting</span>
              <span class="srv-tool-badge">Adobe Photoshop</span>
              <span class="srv-tool-badge">Adobe Lightroom</span>
              <span class="srv-tool-badge">Plain White Background</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ============================================================
     SECTION 3 — PROBLEMS WE SOLVE
     ============================================================ -->
<section class="srv-section" id="pain-points">
  <div class="srv-container">
    <div class="srv-section-header text-center">
      <div class="srv-badge">
        <span class="srv-badge-dot"></span>
        <span>CHALLENGES SOLVED</span>
      </div>
      <h2 class="srv-section-title">
        Eliminating Costly <span class="text-brand">E-Commerce Product Visual Flaws</span>
      </h2>
      <p class="srv-section-subtitle">
        Common e-commerce mistakes that reduce the conversion rate
      </p>
    </div>

    <div class="srv-grid srv-grid-3">
      <div class="srv-card">
        <div class="srv-card-icon-wrap"><div class="srv-icon-box" style="color: #F87171; background: rgba(248, 113, 113, 0.12); border-color: rgba(248, 113, 113, 0.25);"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg></div><span class="srv-card-index">01</span></div>
        <h3 class="srv-card-title text-white">Smartphone Photo Quality</h3>
        <p class="srv-card-desc">Camera quality on mobile can affect photo clarity, lighting, colour and product detailing and can affect customers’ trust.</p>
      </div>
      <div class="srv-card">
        <div class="srv-card-icon-wrap"><div class="srv-icon-box" style="color: #F87171; background: rgba(248, 113, 113, 0.12); border-color: rgba(248, 113, 113, 0.25);"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="4.93" y1="4.93" x2="19.07" y2="19.07"/></svg></div><span class="srv-card-index">02</span></div>
        <h3 class="srv-card-title text-white">High Return Rates from Color Mismatch</h3>
        <p class="srv-card-desc">Improper colour balancing can cause customers to receive a product that looks completely different from the website.</p>
      </div>
      <div class="srv-card">
        <div class="srv-card-icon-wrap"><div class="srv-icon-box" style="color: #F87171; background: rgba(248, 113, 113, 0.12); border-color: rgba(248, 113, 113, 0.25);"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg></div><span class="srv-card-index">03</span></div>
        <h3 class="srv-card-title text-white">Amazon & Marketplace Rejection</h3>
        <p class="srv-card-desc">If the background of the product photo is not appropriate, the marketplace can hide or suppress the product listing, which can affect product visibility and sales.</p>
      </div>
      <div class="srv-card">
        <div class="srv-card-icon-wrap"><div class="srv-icon-box" style="color: #F87171; background: rgba(248, 113, 113, 0.12); border-color: rgba(248, 113, 113, 0.25);"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg></div><span class="srv-card-index">04</span></div>
        <h3 class="srv-card-title text-white">No Sense of Scale or Context</h3>
        <p class="srv-card-desc">Only a plain product without any lifestyle setup can confuse customers about the product's actual size.</p>
      </div>
      <div class="srv-card">
        <div class="srv-card-icon-wrap"><div class="srv-icon-box" style="color: #F87171; background: rgba(248, 113, 113, 0.12); border-color: rgba(248, 113, 113, 0.25);"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/></svg></div><span class="srv-card-index">05</span></div>
        <h3 class="srv-card-title text-white">Harsh Shadows & Blown Highlights</h3>
        <p class="srv-card-desc">Unnecessary studio reflections on metallic, glass, or glossy packaging unclear branding and labels.</p>
      </div>
      <div class="srv-card">
        <div class="srv-card-icon-wrap"><div class="srv-icon-box" style="color: #F87171; background: rgba(248, 113, 113, 0.12); border-color: rgba(248, 113, 113, 0.25);"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg></div><span class="srv-card-index">06</span></div>
        <h3 class="srv-card-title text-white">Slow Multi-Week Studio Turnaround</h3>
        <p class="srv-card-desc">Waiting weeks for your product photos delays inventory launches and wastes precious seasonal sales.</p>
      </div>
    </div>
  </div>
</section>

<!-- ============================================================
     SECTION 4 — OUR SERVICES / WHAT WE OFFER
     ============================================================ -->
<section class="srv-section srv-bg-surface" id="services-list">
  <div class="srv-container">
    <div class="srv-section-header text-center">
      <div class="srv-badge">
        <span class="srv-badge-dot"></span>
        <span>COMPREHENSIVE SCOPE</span>
      </div>
      <h2 class="srv-section-title">
        Product Photography Company in Delhi That <span class="text-brand">Helps Your Products Sell</span>
      </h2>
      <p class="srv-section-subtitle">
        As a professional product photography company in delhi. we focus on providing high quality, creative and attractive product photography. Our services include clean studio shots, lifestyle photography, macro detailing, market place rady and more, which help your brand build trust.
      </p>
    </div>

    <div class="srv-grid srv-grid-3">
      <div class="srv-card">
        <div class="srv-card-icon-wrap"><div class="srv-icon-box"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg></div></div>
        <h3 class="srv-card-title text-white">White Background Product Photography</h3>
        <p class="srv-card-desc">We create a perfect image with a pure white background, which highlights product details easily and makes the product look more realistic and professional.</p>
        <ul style="list-style: none; padding: 0; margin: 1rem 0 0; display: flex; flex-direction: column; gap: 0.5rem; font-size: 0.85rem; color: #B8C7D9;">
          <li style="display: flex; gap: 0.5rem; align-items: flex-start;"><span style="color: #06B5F9;">&bull;</span><span>Smooth edges</span></li>
          <li style="display: flex; gap: 0.5rem; align-items: flex-start;"><span style="color: #06B5F9;">&bull;</span><span>Manual background removal.</span></li>
          <li style="display: flex; gap: 0.5rem; align-items: flex-start;"><span style="color: #06B5F9;">&bull;</span><span>Marketplace image guidelines.</span></li>
        </ul>
      </div>

      <div class="srv-card">
        <div class="srv-card-icon-wrap"><div class="srv-icon-box"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg></div></div>
        <h3 class="srv-card-title text-white">Lifestyle Product Photography</h3>
        <p class="srv-card-desc">We use a perfect, creative and attractive setup for photography, where we give a real-life feel by using natural texture, natural lighting and more.</p>
        <ul style="list-style: none; padding: 0; margin: 1rem 0 0; display: flex; flex-direction: column; gap: 0.5rem; font-size: 0.85rem; color: #B8C7D9;">
          <li style="display: flex; gap: 0.5rem; align-items: flex-start;"><span style="color: #06B5F9;">&bull;</span><span>Choosing props and creating product setups.</span></li>
          <li style="display: flex; gap: 0.5rem; align-items: flex-start;"><span style="color: #06B5F9;">&bull;</span><span>Creating images for social media and website banners.</span></li>
          <li style="display: flex; gap: 0.5rem; align-items: flex-start;"><span style="color: #06B5F9;">&bull;</span><span>Using colours that match the brand's style.</span></li>
        </ul>
      </div>

      <div class="srv-card">
        <div class="srv-card-icon-wrap"><div class="srv-icon-box"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg></div></div>
        <h3 class="srv-card-title text-white">360 Degree Product Photography</h3>
        <p class="srv-card-desc">Taking 24 to 72 photos of your product from many different angles using a motorized turntable, so that customers can view and rotate the product 360 degrees on a website.</p>
        <ul style="list-style: none; padding: 0; margin: 1rem 0 0; display: flex; flex-direction: column; gap: 0.5rem; font-size: 0.85rem; color: #B8C7D9;">
          <li style="display: flex; gap: 0.5rem; align-items: flex-start;"><span style="color: #06B5F9;">&bull;</span><span>Smooth 360-degree product rotation.</span></li>
          <li style="display: flex; gap: 0.5rem; align-items: flex-start;"><span style="color: #06B5F9;">&bull;</span><span>Easy website integration.</span></li>
          <li style="display: flex; gap: 0.5rem; align-items: flex-start;"><span style="color: #06B5F9;">&bull;</span><span>Mobile touch and zoom support.</span></li>
        </ul>
      </div>

      <div class="srv-card">
        <div class="srv-card-icon-wrap"><div class="srv-icon-box"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/><path d="M2 12h20"/></svg></div></div>
        <h3 class="srv-card-title text-white">Macro Detail & Texture Close-Ups</h3>
        <p class="srv-card-desc">Very close and very clear photos that show every small detail of the product.</p>
        <ul style="list-style: none; padding: 0; margin: 1rem 0 0; display: flex; flex-direction: column; gap: 0.5rem; font-size: 0.85rem; color: #B8C7D9;">
          <li style="display: flex; gap: 0.5rem; align-items: flex-start;"><span style="color: #06B5F9;">&bull;</span><span>Fabric, leather, metal texture</span></li>
          <li style="display: flex; gap: 0.5rem; align-items: flex-start;"><span style="color: #06B5F9;">&bull;</span><span>Packaging detail.</span></li>
          <li style="display: flex; gap: 0.5rem; align-items: flex-start;"><span style="color: #06B5F9;">&bull;</span><span>Reflective label</span></li>
        </ul>
      </div>

      <div class="srv-card">
        <div class="srv-card-icon-wrap"><div class="srv-icon-box"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m12 3-1.912 5.813a2 2 0 0 1-1.275 1.275L3 12l5.813 1.912a2 2 0 0 1 1.275 1.275L12 21l1.912-5.813a2 2 0 0 1 1.275-1.275L21 12l-5.813-1.912a2 2 0 0 1-1.275-1.275L12 3Z"/></svg></div></div>
        <h3 class="srv-card-title text-white">Product Photo Retouching</h3>
        <p class="srv-card-desc">Making product photos look clean, perfect and professional by removing unwanted marks and fixing colours.</p>
        <ul style="list-style: none; padding: 0; margin: 1rem 0 0; display: flex; flex-direction: column; gap: 0.5rem; font-size: 0.85rem; color: #B8C7D9;">
          <li style="display: flex; gap: 0.5rem; align-items: flex-start;"><span style="color: #06B5F9;">&bull;</span><span>Reflection cleanup</span></li>
          <li style="display: flex; gap: 0.5rem; align-items: flex-start;"><span style="color: #06B5F9;">&bull;</span><span>Symmetric reshaping</span></li>
          <li style="display: flex; gap: 0.5rem; align-items: flex-start;"><span style="color: #06B5F9;">&bull;</span><span>Tone grading</span></li>
        </ul>
      </div>

      <div class="srv-card">
        <div class="srv-card-icon-wrap"><div class="srv-icon-box"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg></div></div>
        <h3 class="srv-card-title text-white">Multi-Resolution Asset Delivery</h3>
        <p class="srv-card-desc">Delivery of web-optimized WebP, high-res JPEG, transparent PNG and print-ready TIFF formats.</p>
        <ul style="list-style: none; padding: 0; margin: 1rem 0 0; display: flex; flex-direction: column; gap: 0.5rem; font-size: 0.85rem; color: #B8C7D9;">
          <li style="display: flex; gap: 0.5rem; align-items: flex-start;"><span style="color: #06B5F9;">&bull;</span><span>Web-ready compressed formats</span></li>
          <li style="display: flex; gap: 0.5rem; align-items: flex-start;"><span style="color: #06B5F9;">&bull;</span><span>High-quality original photo</span></li>
          <li style="display: flex; gap: 0.5rem; align-items: flex-start;"><span style="color: #06B5F9;">&bull;</span><span>Organized SKU</span></li>
        </ul>
      </div>
    </div>
  </div>
</section>

<!-- ============================================================
     SECTION 5 — WHY BRANDS CHOOSE US
     ============================================================ -->
<section class="srv-section" id="why-choose-us">
  <div class="srv-container">
    <div class="srv-section-header text-center">
      <div class="srv-badge">
        <span class="srv-badge-dot"></span>
        <span>COMPETITIVE ADVANTAGE</span>
      </div>
      <h2 class="srv-section-title">
        Why Brands Choose Us for <span class="text-brand">Product Photography in Delhi NCR</span>
      </h2>
      <p class="srv-section-subtitle">
        Six reasons brands trust us with their product images
      </p>
    </div>

    <div class="srv-grid srv-grid-3">
      <div class="srv-card">
        <div class="srv-card-icon-wrap"><div class="srv-icon-box"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg></div><span class="srv-card-index">01</span></div>
        <h3 class="srv-card-title text-white">Quick Turnaround</h3>
        <p class="srv-card-desc">We can deliver bulk photo shoots, editing and more on time so that you can update your product on time without wasting weeks.</p>
      </div>

      <div class="srv-card">
        <div class="srv-card-icon-wrap"><div class="srv-icon-box"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg></div><span class="srv-card-index">02</span></div>
        <h3 class="srv-card-title text-white">Consistent Catalogue Look</h3>
        <p class="srv-card-desc">We use suitable lighting, background framing and editing for every photo so that it looks clean and professional on your website.</p>
      </div>

      <div class="srv-card">
        <div class="srv-card-icon-wrap"><div class="srv-icon-box"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg></div><span class="srv-card-index">03</span></div>
        <h3 class="srv-card-title text-white">Marketplace-Ready Files</h3>
        <p class="srv-card-desc">We create images according to Amazon, Flipkart and Shopify rules. This can reduce the chances of rejection and re-editing.</p>
      </div>

      <div class="srv-card">
        <div class="srv-card-icon-wrap"><div class="srv-icon-box"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></div><span class="srv-card-index">04</span></div>
        <h3 class="srv-card-title text-white">Experienced Studio Team</h3>
        <p class="srv-card-desc">We have a team of experienced photographers who know which camera angles, backgrounds and all suit your product so that your product looks attractive and premium.</p>
      </div>

      <div class="srv-card">
        <div class="srv-card-icon-wrap"><div class="srv-icon-box"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg></div><span class="srv-card-index">05</span></div>
        <h3 class="srv-card-title text-white">Local NCR support</h3>
        <p class="srv-card-desc">Easy product pickup, in-studio photoshoot and quick reshoots. No courier problems, and you can easily check and manage your photoshoot.</p>
      </div>

      <div class="srv-card">
        <div class="srv-card-icon-wrap"><div class="srv-icon-box"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg></div><span class="srv-card-index">06</span></div>
        <h3 class="srv-card-title text-white">Transparent Pricing</h3>
        <p class="srv-card-desc">We have Clear pricing for every image or product, with no hidden charges. You get to know the cost in advance, making it easy to plan your budget.</p>
      </div>
    </div>
  </div>
</section>

<!-- ============================================================
     SECTION 6 — TOOLS & TECHNOLOGY
     ============================================================ -->
<section class="srv-section srv-bg-surface" id="technology">
  <div class="srv-container">
    <div class="srv-section-header text-center">
      <div class="srv-badge">
        <span class="srv-badge-dot"></span>
        <span>TOOLING &amp; INFRASTRUCTURE</span>
      </div>
      <h2 class="srv-section-title">
        Tools to be <span class="text-brand">used</span>
      </h2>
      <p class="srv-section-subtitle">
        We use professional cameras and lighting and editing that make your product look premium and attractive.
      </p>
    </div>

    <div class="srv-grid srv-grid-4">
      <div class="srv-card">
        <h4 style="font-size: 1.1rem; color: #fff; margin-bottom: 1rem; border-bottom: 1px solid rgba(6,181,249,0.2); padding-bottom: 0.5rem;">Camera &amp; Lenses</h4>
        <div style="display: flex; flex-direction: column; gap: 0.5rem; font-size: 0.9rem; color: #B8C7D9;">
          <span>&bull; Professional DSLR / Mirrorless Cameras</span>
          <span>&bull; Macro Lenses</span>
          <span>&bull; Prime Lenses</span>
          <span>&bull; Telephoto Lenses</span>
        </div>
      </div>
      <div class="srv-card">
        <h4 style="font-size: 1.1rem; color: #fff; margin-bottom: 1rem; border-bottom: 1px solid rgba(6,181,249,0.2); padding-bottom: 0.5rem;">Studio Lighting</h4>
        <div style="display: flex; flex-direction: column; gap: 0.5rem; font-size: 0.9rem; color: #B8C7D9;">
          <span>&bull; Softboxes</span>
          <span>&bull; LED Studio Lights</span>
          <span>&bull; Reflectors</span>
          <span>&bull; Light Diffusers</span>
        </div>
      </div>
      <div class="srv-card">
        <h4 style="font-size: 1.1rem; color: #fff; margin-bottom: 1rem; border-bottom: 1px solid rgba(6,181,249,0.2); padding-bottom: 0.5rem;">Post-Production</h4>
        <div style="display: flex; flex-direction: column; gap: 0.5rem; font-size: 0.9rem; color: #B8C7D9;">
          <span>&bull; Adobe Photoshop</span>
          <span>&bull; Adobe Lightroom</span>
          <span>&bull; Color Correction</span>
          <span>&bull; Image Retouching</span>
        </div>
      </div>
      <div class="srv-card">
        <h4 style="font-size: 1.1rem; color: #fff; margin-bottom: 1rem; border-bottom: 1px solid rgba(6,181,249,0.2); padding-bottom: 0.5rem;">Professional background</h4>
        <div style="display: flex; flex-direction: column; gap: 0.5rem; font-size: 0.9rem; color: #B8C7D9;">
          <span>&bull; Plain White Background</span>
          <span>&bull; Solid Colour Background</span>
          <span>&bull; Textured Background</span>
          <span>&bull; Gradient Background</span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ============================================================
     SECTION 7 — INDUSTRY USE CASES
     ============================================================ -->
<section class="srv-section" id="use-cases">
  <div class="srv-container">
    <div class="srv-section-header text-center">
      <div class="srv-badge">
        <span class="srv-badge-dot"></span>
        <span>PRACTICAL APPLICATIONS</span>
      </div>
      <h2 class="srv-section-title">
        Industries Served by the Best Product Photography <span class="text-brand">Company in Delhi NCR</span>
      </h2>
      <p class="srv-section-subtitle">
        Tailored commercial photography solutions across key retail and manufacturing sectors.
      </p>
    </div>

    <div class="srv-grid srv-grid-2">
      <div class="srv-card">
        <span class="srv-badge mb-2"><span>1. Cosmetics</span></span>
        <h3 class="srv-card-title text-white">Cosmetics</h3>
        <p class="srv-card-desc mb-3">Attractive photoshoot of bottles, tubes and makeup palettes, which makes the product colour and texture look attractive</p>
        <div style="border-top: 1px solid rgba(255,255,255,0.08); padding-top: 0.75rem; display: flex; justify-content: space-between; align-items: center; font-size: 0.85rem;">
          <span style="color: #8FA3B8;">Outcome:</span>
          <span style="color: #34D399; font-family: var(--font-mono); font-weight: 700;">premium look of online products</span>
        </div>
      </div>

      <div class="srv-card">
        <span class="srv-badge mb-2"><span>2. Electronics</span></span>
        <h3 class="srv-card-title text-white">Electronics</h3>
        <p class="srv-card-desc mb-3">Sharp photoshoot of appliances which shows clear port design and finishing and clear features</p>
        <div style="border-top: 1px solid rgba(255,255,255,0.08); padding-top: 0.75rem; display: flex; justify-content: space-between; align-items: center; font-size: 0.85rem;">
          <span style="color: #8FA3B8;">Outcome:</span>
          <span style="color: #34D399; font-family: var(--font-mono); font-weight: 700;">Customers can understand the product easily.</span>
        </div>
      </div>

      <div class="srv-card">
        <span class="srv-badge mb-2"><span>3. Apparel &amp; Footwear</span></span>
        <h3 class="srv-card-title text-white">Apparel &amp; Footwear</h3>
        <p class="srv-card-desc mb-3">Product photos of clothes and shoes using a mannequin and a model to show fabric, fit and stitching better</p>
        <div style="border-top: 1px solid rgba(255,255,255,0.08); padding-top: 0.75rem; display: flex; justify-content: space-between; align-items: center; font-size: 0.85rem;">
          <span style="color: #8FA3B8;">Outcome:</span>
          <span style="color: #34D399; font-family: var(--font-mono); font-weight: 700;">Helps customers choose the right product</span>
        </div>
      </div>

      <div class="srv-card">
        <span class="srv-badge mb-2"><span>4. Food &amp; Beverages</span></span>
        <h3 class="srv-card-title text-white">Food &amp; Beverages</h3>
        <p class="srv-card-desc mb-3">Attractive photos of packaged food and drinks using natural lighting that attract customers</p>
        <div style="border-top: 1px solid rgba(255,255,255,0.08); padding-top: 0.75rem; display: flex; justify-content: space-between; align-items: center; font-size: 0.85rem;">
          <span style="color: #8FA3B8;">Outcome:</span>
          <span style="color: #34D399; font-family: var(--font-mono); font-weight: 700;">Makes products look more appealing and increases clicks.</span>
        </div>
      </div>

      <div class="srv-card">
        <span class="srv-badge mb-2"><span>5. Jewellery &amp; Accessories</span></span>
        <h3 class="srv-card-title text-white">Jewellery &amp; Accessories</h3>
        <p class="srv-card-desc mb-3">We capture the shine, metal finish and small details of jewellery without unwanted reflections.</p>
        <div style="border-top: 1px solid rgba(255,255,255,0.08); padding-top: 0.75rem; display: flex; justify-content: space-between; align-items: center; font-size: 0.85rem;">
          <span style="color: #8FA3B8;">Outcome:</span>
          <span style="color: #34D399; font-family: var(--font-mono); font-weight: 700;">Makes jewellery look more valuable and premium.</span>
        </div>
      </div>

      <div class="srv-card">
        <span class="srv-badge mb-2"><span>6. Home &amp; Furniture</span></span>
        <h3 class="srv-card-title text-white">Home &amp; Furniture</h3>
        <p class="srv-card-desc mb-3">Clean product and lifestyle photos showing the size, material, design and style of furniture and home products.</p>
        <div style="border-top: 1px solid rgba(255,255,255,0.08); padding-top: 0.75rem; display: flex; justify-content: space-between; align-items: center; font-size: 0.85rem;">
          <span style="color: #8FA3B8;">Outcome:</span>
          <span style="color: #34D399; font-family: var(--font-mono); font-weight: 700;">Customers understand the product and make better buying decisions.</span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ============================================================
     SECTION 8 — INTERACTIVE FAQ ACCORDION
     ============================================================ -->
<section class="srv-section srv-bg-surface" id="faq">
  <div class="srv-container">
    <div class="srv-section-header text-center">
      <div class="srv-badge">
        <span class="srv-badge-dot"></span>
        <span>FREQUENTLY ASKED QUESTIONS</span>
      </div>
      <h2 class="srv-section-title">
        Common Questions About <span class="text-brand">Product Photography</span>
      </h2>
      <p class="srv-section-subtitle">
        Faq Common Questions About Product Photography
      </p>
    </div>

    <div class="srv-faq-container">
      <div class="srv-faq-item">
        <button type="button" class="srv-faq-btn" aria-expanded="false" aria-controls="faq-ans-0">
          <span class="srv-faq-question">1. What types of products do you photograph?</span>
          <span class="srv-faq-icon" aria-hidden="true">+</span>
        </button>
        <div id="faq-ans-0" class="srv-faq-panel">
          <div class="srv-faq-content">
            <p>We photograph fashion, beauty, skincare, jewellery, electronics, food and other products.</p>
          </div>
        </div>
      </div>

      <div class="srv-faq-item">
        <button type="button" class="srv-faq-btn" aria-expanded="false" aria-controls="faq-ans-1">
          <span class="srv-faq-question">2. Do you provide product photo editing services?</span>
          <span class="srv-faq-icon" aria-hidden="true">+</span>
        </button>
        <div id="faq-ans-1" class="srv-faq-panel">
          <div class="srv-faq-content">
            <p>Yes, we provide professional editing, colour correction, background cleanup, retouching services and more.</p>
          </div>
        </div>
      </div>

      <div class="srv-faq-item">
        <button type="button" class="srv-faq-btn" aria-expanded="false" aria-controls="faq-ans-2">
          <span class="srv-faq-question">3. How long does it take to complete a product photoshoot?</span>
          <span class="srv-faq-icon" aria-hidden="true">+</span>
        </button>
        <div id="faq-ans-2" class="srv-faq-panel">
          <div class="srv-faq-content">
            <p>Delivery time depends on the number of products and editing requirements. We always follow the agreed timeline.</p>
          </div>
        </div>
      </div>

      <div class="srv-faq-item">
        <button type="button" class="srv-faq-btn" aria-expanded="false" aria-controls="faq-ans-3">
          <span class="srv-faq-question">4. Do you provide images for Amazon, Flipkart and Shopify?</span>
          <span class="srv-faq-icon" aria-hidden="true">+</span>
        </button>
        <div id="faq-ans-3" class="srv-faq-panel">
          <div class="srv-faq-content">
            <p>Yes, we create high-quality product images that follow the requirements of Amazon, Flipkart and Shopify.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ============================================================
     SECTION 9 — FINAL CONVERSION CTA
     ============================================================ -->
<section class="srv-section srv-cta-section" id="cta">
  <div class="srv-container">
    <div class="srv-cta-card">
      <div class="srv-cta-glow"></div>
      <div class="srv-cta-content">
        <div class="srv-cta-grid-2col">
          <div>
            <div class="srv-badge mb-3">
              <span class="srv-badge-dot"></span>
              <span>TAKE THE NEXT STEP</span>
            </div>
            <h2 class="srv-cta-title">
              Ready to Elevate Your <span class="text-brand">Product Visuals?</span>
            </h2>
            <p class="srv-cta-lead">
              Book a studio consultation. Send us your sample details and shot list requirements, and our photography leads will deliver a customized shoot plan and proposal.
            </p>
            <div class="srv-cta-actions" style="justify-content: flex-start; margin-bottom: 2rem;">
              <a href="<?= e($consultationUrl) ?>" class="btn-srv-primary btn-srv-lg">
                <span>Schedule Diagnostic Call</span>
                <svg class="btn-srv-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
              </a>
            </div>
            <div class="srv-cta-contact-meta" style="justify-content: flex-start; border-top: 1px solid rgba(6, 181, 249, 0.15); padding-top: 1.5rem;">
              <div class="srv-meta-item">
                <svg class="srv-meta-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                <span class="text-white"><?= htmlspecialchars(APP_PHONE) ?></span>
              </div>
              <div class="srv-meta-item">
                <svg class="srv-meta-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                <span class="text-white"><?= htmlspecialchars(APP_EMAIL) ?></span>
              </div>
              <div class="srv-meta-item">
                <svg class="srv-meta-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                <span class="text-secondary">Response Time: Under 2 Hours</span>
              </div>
            </div>
          </div>
          <div>
            <div class="srv-quick-form-card">
              <div class="srv-form-header">
                <h3 class="srv-form-title">Request Practice Consultation</h3>
                <p class="srv-form-subtitle">Direct consultation with senior Product Photography strategists.</p>
              </div>
              <form action="<?= appUrl('contact') ?>" method="GET" class="srv-quick-form">
                <input type="hidden" name="service" value="<?= e($serviceName) ?>">
                <div class="srv-form-group">
                  <label class="srv-form-label" for="quick_name_product-photography.php">Your Full Name</label>
                  <input type="text" id="quick_name_product-photography.php" name="name" required class="srv-form-input" placeholder="e.g. Sarah Jenkins">
                </div>
                <div class="srv-form-group">
                  <label class="srv-form-label" for="quick_email_product-photography.php">Work Email</label>
                  <input type="email" id="quick_email_product-photography.php" name="email" required class="srv-form-input" placeholder="e.g. sarah@enterprise.com">
                </div>
                <div class="srv-form-group">
                  <label class="srv-form-label" for="quick_company_product-photography.php">Company / Domain</label>
                  <input type="text" id="quick_company_product-photography.php" name="company" class="srv-form-input" placeholder="e.g. Enterprise Corp (enterprise.com)">
                </div>
                <div class="srv-form-group">
                  <label class="srv-form-label" for="quick_notes_product-photography.php">Project Scope &amp; Goals</label>
                  <textarea id="quick_notes_product-photography.php" name="notes" rows="2" class="srv-form-textarea" placeholder="Briefly describe your objectives, challenges, or current growth bottlenecks..."></textarea>
                </div>
                <button type="submit" class="srv-form-submit">
                  <span>Send Consultation Request</span>
                  <svg class="btn-srv-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                </button>
                <div class="srv-form-disclaimer">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                  <span>100% strict NDA guarantee. Zero spam policy.</span>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>