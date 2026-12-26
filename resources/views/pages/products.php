<?php
$bannerEyebrow = 'NexaQuare Product Suite';
$bannerTitle = 'Digital Products Built for Scale';
$bannerSubtitle = 'Enterprise-ready SaaS platforms engineered by NexaQuare for educational institutions, gated communities, and growing organizations.';
$bannerCtaLabel = 'Request a Live Demo';
$bannerCtaUrl = '#hrq';
require COMPONENTS_PATH . '/page-banner.php';
?>

<section class="section">
  <div class="container">
    <div class="section-header">
      <span class="eyebrow">Flagship Platforms</span>
      <h2>Purpose-Built Software Under the NexaQuare Umbrella</h2>
      <p>Every platform is cloud-native, security-hardened, and backed by dedicated onboarding and support.</p>
    </div>

    <div class="product-showcase-list">
      <?php foreach ($products as $index => $prod): ?>
        <?php
          $slug = (string) ($prod['slug'] ?? '');
          $name = (string) ($prod['name'] ?? 'Product');
          $detailUrl = url('/products/' . $slug);
          $extUrl = ($slug === 'eduquare') ? 'https://eduquare.com/' : '';
          $img = !empty($prod['image']) ? (string) $prod['image'] : 'assets/images/eduquare-1024x559.webp';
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
        <article class="product-showcase-card <?= $isReverse ? 'is-reverse' : '' ?>">
          <a class="product-visual-stage" href="<?= e($detailUrl) ?>" aria-label="Explore <?= e($name) ?>">
            <img src="<?= e(url($img)) ?>" alt="<?= e($name) ?> platform preview" loading="lazy">
          </a>

          <div class="product-showcase-body">
            <div class="product-meta-row">
              <span class="badge"><?= e($sectorLabel) ?></span>
              <span class="product-status-dot">Live &amp; Ready</span>
            </div>
            <h3><?= e($name) ?></h3>
            <p class="product-tagline"><?= e($prod['tagline'] ?? '') ?></p>
            <p class="product-desc"><?= e($prod['description'] ?? '') ?></p>

            <?php if ($highlights !== []): ?>
              <ul class="product-highlights">
                <?php foreach ($highlights as $hl): ?>
                  <li><?= e($hl) ?></li>
                <?php endforeach; ?>
              </ul>
            <?php endif; ?>

            <div class="product-actions">
              <a class="btn btn-primary" href="<?= e($detailUrl) ?>">Explore <?= e($name) ?> →</a>
              <a class="btn btn-outline" href="#hrq" data-open-quote>Request Demo</a>
              <?php if ($extUrl !== ''): ?>
                <a class="btn btn-outline" href="<?= e($extUrl) ?>" target="_blank" rel="noopener noreferrer">eduquare.com ↗</a>
              <?php endif; ?>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section section-soft">
  <div class="container">
    <div class="section-header">
      <span class="eyebrow">Platform Architecture</span>
      <h2>Enterprise Standards Across Every Product</h2>
      <p>Built on the same engineering foundation that powers our white-label client deliveries.</p>
    </div>
    <div class="grid-4">
      <article class="card">
        <h4>99.9% Cloud Uptime</h4>
        <p style="color:var(--muted); margin:0;">High-availability infrastructure with automated daily backups and encrypted transport.</p>
      </article>
      <article class="card">
        <h4>Role-Based Security</h4>
        <p style="color:var(--muted); margin:0;">Granular permissions, CSRF protection, and audit trails for every user role.</p>
      </article>
      <article class="card">
        <h4>Mobile &amp; PWA Ready</h4>
        <p style="color:var(--muted); margin:0;">Responsive web portals, Web Push notifications, and native mobile experiences.</p>
      </article>
      <article class="card">
        <h4>Dedicated Onboarding</h4>
        <p style="color:var(--muted); margin:0;">Guided setup, data migration assistance, and responsive technical support.</p>
      </article>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="product-cta-banner">
      <div>
        <span class="eyebrow" style="background:rgba(255,255,255,0.16); color:#fff;">Custom &amp; White-Label Engineering</span>
        <h2>Want to Launch Your Own SaaS Product?</h2>
        <p>Partner with NexaQuare as your silent technical team to architect, build, and scale a custom multi-tenant platform under your own brand.</p>
      </div>
      <div class="product-cta-actions">
        <a class="btn btn-white" href="#hrq">Start a Project</a>
        <a class="btn btn-outline" style="color:#fff; border-color:rgba(255,255,255,0.45);" href="<?= e(url('/services')) ?>">Explore Services</a>
      </div>
    </div>
  </div>
</section>

<?php
$nlSectionClass = 'section-soft';
require COMPONENTS_PATH . '/newsletter.php';
?>
