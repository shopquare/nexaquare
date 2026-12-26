<section class="products-hero">
  <div class="container products-hero-grid">
    <div class="products-hero-copy">
      <nav class="breadcrumbs" aria-label="Breadcrumb" style="justify-content:flex-start;">
        <a href="<?= e(url('/')) ?>">Home</a>
        <span aria-hidden="true">/</span>
        <span>Digital Products Built for Scale</span>
      </nav>
      <span class="products-hero-eyebrow">NEXAQUARE PRODUCT SUITE</span>
      <h1>Digital Products Built for Scale</h1>
      <p class="products-hero-lead">Enterprise-ready SaaS platforms engineered by NexaQuare for educational institutions, gated communities, and growing organizations.</p>
      <div class="products-hero-cta">
        <a class="btn btn-white" href="#hrq">Request a Live Demo →</a>
      </div>
    </div>

    <div class="products-hero-visual" aria-hidden="true">
      <div class="hero-orbit-ring ring-1"></div>
      <div class="hero-orbit-ring ring-2"></div>

      <div class="hero-float-badge badge-edu" title="EduQuare ERP">
        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M22 10v6M2 10l10-5 10 5-10 5z"></path>
          <path d="M6 12v5c3 3 9 3 12 0v-5"></path>
        </svg>
      </div>

      <div class="hero-float-badge badge-sec" title="SecureGate Security">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
          <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
          <path d="m9 12 2 2 4-4"></path>
        </svg>
      </div>

      <div class="hero-float-badge badge-home" title="Smart Communities">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
          <polyline points="9 22 9 12 15 12 15 22"></polyline>
        </svg>
      </div>

      <div class="hero-laptop-mockup">
        <div class="laptop-screen">
          <div class="laptop-topbar">
            <span></span><span></span><span></span>
          </div>
          <div class="laptop-body">
            <div class="laptop-sidebar">
              <i></i><i></i><i></i><i></i>
            </div>
            <div class="laptop-main">
              <div class="laptop-kpis">
                <div><strong>99.9%</strong><span>Uptime</span></div>
                <div><strong>24/7</strong><span>Active</span></div>
              </div>
              <div class="laptop-charts-row">
                <div class="laptop-donut" aria-hidden="true"></div>
                <div class="laptop-chart">
                  <span style="height:42%"></span>
                  <span style="height:68%"></span>
                  <span style="height:54%"></span>
                  <span style="height:86%"></span>
                  <span style="height:72%"></span>
                  <span style="height:94%"></span>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="laptop-base"></div>
      </div>
    </div>
  </div>
</section>

<section class="section products-section">
  <div class="container products-section__container">
    <div class="section-header products-section__header">
      <span class="eyebrow">FLAGSHIP PLATFORMS</span>
      <h2>Purpose-Built Software Under the NexaQuare Umbrella</h2>
      <p>Every platform is cloud-native, security-hardened, and backed by dedicated onboarding and support.</p>
    </div>

    <div class="products-list">
      <?php foreach ($products as $index => $prod): ?>
        <?php
          $slug = (string) ($prod['slug'] ?? '');
          $name = (string) ($prod['name'] ?? 'Product');
          $detailUrl = url('/products/' . $slug);
          $extUrl = ($slug === 'eduquare') ? 'https://eduquare.com/' : '';
          $img = !empty($prod['image']) ? (string) $prod['image'] : 'assets/images/eduquare-logo-transparent.png';
          if ($slug === 'eduquare' && ($img === 'assets/images/eduquare-1024x559.png' || $img === 'assets/images/eduquare-1024x559.webp')) {
              $img = 'assets/images/eduquare-logo-transparent.png';
          }
          $isReverse = ($index % 2) === 1;

          $featuresDecoded = json_decode((string) ($prod['features_json'] ?? '{}'), true);
          $highlights = [];
          if (is_array($featuresDecoded)) {
              foreach ($featuresDecoded as $groupItems) {
                  if (!is_array($groupItems)) {
                      continue;
                  }
                  foreach ($groupItems as $row) {
                      if (!empty($row[0])) {
                          $highlights[] = (string) $row[0];
                      }
                      if (count($highlights) >= 4) {
                          break 2;
                      }
                  }
              }
          }

          $sectorLabel = match ($slug) {
              'eduquare' => 'Education & School ERP',
              'securegate' => 'PropTech & Gate Security',
              default => 'Cloud SaaS Platform',
          };
        ?>
        <article class="product-card <?= $isReverse ? 'product-card--reverse' : '' ?>">
          <a class="product-card__media" href="<?= e($detailUrl) ?>" aria-label="Explore <?= e($name) ?>">
            <img src="<?= e(url($img)) ?>" alt="<?= e($name) ?> platform preview" loading="lazy">
          </a>

          <div class="product-card__content">
            <div class="product-card__meta">
              <span class="badge product-card__badge"><?= e($sectorLabel) ?></span>
              <span class="product-status-dot">Live &amp; Ready</span>
            </div>
            <h3 class="product-card__title"><?= e($name) ?></h3>
            <p class="product-card__tagline"><?= e($prod['tagline'] ?? '') ?></p>
            <p class="product-card__desc"><?= e($prod['description'] ?? '') ?></p>

            <?php if ($highlights !== []): ?>
              <ul class="product-card__features">
                <?php foreach ($highlights as $hl): ?>
                  <li><?= e($hl) ?></li>
                <?php endforeach; ?>
              </ul>
            <?php endif; ?>

            <div class="product-card__actions">
              <a class="btn btn-primary product-card__btn" href="<?= e($detailUrl) ?>">Explore <?= e($name) ?> →</a>
              <a class="btn btn-outline product-card__btn" href="#hrq" data-open-quote>Request Demo</a>
              <?php if ($extUrl !== ''): ?>
                <a class="btn btn-outline product-card__btn" href="<?= e($extUrl) ?>" target="_blank" rel="noopener noreferrer">eduquare.com ↗</a>
              <?php endif; ?>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section section-soft products-arch-section">
  <div class="container">
    <div class="section-header">
      <span class="eyebrow">PLATFORM ARCHITECTURE</span>
      <h2>Enterprise Standards Across Every Product</h2>
      <p>Built on the same engineering foundation that powers our white-label client deliveries.</p>
    </div>
    <div class="grid-4">
      <article class="card arch-card">
        <div class="arch-card-head">
          <span class="arch-icon" aria-hidden="true">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.5 19H9a7 7 0 1 1 6.71-9h1.79a4.5 4.5 0 1 1 0 9Z"></path></svg>
          </span>
          <h4>99.9% Cloud Uptime</h4>
        </div>
        <p>High-availability infrastructure with automated daily backups and encrypted transport.</p>
      </article>
      <article class="card arch-card">
        <div class="arch-card-head">
          <span class="arch-icon" aria-hidden="true">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path><rect x="9.5" y="10" width="5" height="4" rx="1"></rect></svg>
          </span>
          <h4>Role-Based Security</h4>
        </div>
        <p>Granular permissions, CSRF protection, and audit trails for every user role.</p>
      </article>
      <article class="card arch-card">
        <div class="arch-card-head">
          <span class="arch-icon" aria-hidden="true">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon></svg>
          </span>
          <h4>Mobile &amp; PWA Ready</h4>
        </div>
        <p>Responsive web portals, Web Push notifications, and native mobile experiences.</p>
      </article>
      <article class="card arch-card">
        <div class="arch-card-head">
          <span class="arch-icon" aria-hidden="true">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 18v-6a9 9 0 0 1 18 0v6"></path><path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z"></path></svg>
          </span>
          <h4>Dedicated Onboarding</h4>
        </div>
        <p>Guided setup, data migration assistance, and responsive technical support.</p>
      </article>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="product-cta-banner">
      <div>
        <span class="eyebrow" style="background:rgba(255,255,255,0.16); color:#fff;">CUSTOM &amp; WHITE-LABEL ENGINEERING</span>
        <h2>Want to Launch Your Own SaaS Product?</h2>
        <p>Partner with NexaQuare as your silent technical team to architect, build, and scale a custom multi-tenant platform under your own brand.</p>
      </div>
      <div class="product-cta-actions">
        <a class="btn btn-white" href="#hrq">Start a Project →</a>
        <a class="btn btn-outline" style="color:#fff; border-color:rgba(255,255,255,0.45);" href="<?= e(url('/services')) ?>">Explore Services</a>
      </div>
    </div>
  </div>
</section>

<?php
$nlSectionClass = 'newsletter-section';
require COMPONENTS_PATH . '/newsletter.php';
?>
