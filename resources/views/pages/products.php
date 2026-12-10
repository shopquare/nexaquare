<?php
$bannerEyebrow = 'Our Digital Products';
$bannerTitle = 'Digital Products Built by NexaQuare';
$bannerSubtitle = 'Scalable, cloud-native platforms engineered for institutions, agencies, and growing enterprises.';
$bannerCtaLabel = 'Request a Demo';
$bannerCtaUrl = '#hrq';
require COMPONENTS_PATH . '/page-banner.php';
?>

<section class="section">
  <div class="container">
    <div class="section-header">
      <span class="eyebrow">Product Suite</span>
      <h2>Explore Our Flagship Platforms</h2>
      <p>Each NexaQuare product is built for reliability, speed, and seamless onboarding.</p>
    </div>

    <div class="grid-2" style="align-items:stretch;">
      <?php foreach ($products as $prod): ?>
        <?php
          $slug = (string) ($prod['slug'] ?? '');
          $detailUrl = url('/products/' . $slug);
          $extUrl = ($slug === 'eduquare') ? 'https://eduquare.com/' : '';
          $img = !empty($prod['image']) ? (string) $prod['image'] : 'assets/images/eduquare-1024x559.webp';
        ?>
        <article class="card" style="display:flex; flex-direction:column;">
          <a href="<?= e($detailUrl) ?>" style="display:block; margin:-24px -24px 18px; overflow:hidden; border-radius:14px 14px 0 0; border-bottom:1px solid var(--border);">
            <img src="<?= e(url($img)) ?>" alt="<?= e($prod['name'] ?? 'Product') ?>" loading="lazy" style="width:100%; height:230px; object-fit:cover; display:block;">
          </a>
          <span class="badge" style="align-self:flex-start; margin-bottom:10px;"><?= e($prod['tagline'] ?? 'SaaS Platform') ?></span>
          <h3 style="margin-bottom:8px;"><?= e($prod['name'] ?? 'Product') ?></h3>
          <p style="color:var(--muted); flex:1;"><?= e($prod['description'] ?? '') ?></p>
          <div style="display:flex; flex-wrap:wrap; gap:10px; margin-top:14px;">
            <a class="btn btn-primary btn-sm" href="<?= e($detailUrl) ?>">Explore <?= e($prod['name'] ?? 'Product') ?> →</a>
            <?php if ($extUrl !== ''): ?>
              <a class="btn btn-outline btn-sm" href="<?= e($extUrl) ?>" target="_blank" rel="noopener noreferrer">Visit eduquare.com ↗</a>
            <?php endif; ?>
          </div>
        </article>
      <?php endforeach; ?>

      <article class="card" style="display:flex; flex-direction:column; justify-content:center; background:var(--bg-soft); border-style:dashed;">
        <span class="eyebrow">Custom &amp; White-Label</span>
        <h3>Build Your Own SaaS Product with NexaQuare</h3>
        <p style="color:var(--muted);">Need a custom multi-tenant platform, ERP, or white-label digital product under your own brand? Our engineering team builds and scales it silently behind you.</p>
        <div style="display:flex; flex-wrap:wrap; gap:10px; margin-top:10px;">
          <a class="btn btn-primary btn-sm" href="#hrq">Request a Quote</a>
          <a class="btn btn-outline btn-sm" href="<?= e(url('/services')) ?>">View Services</a>
        </div>
      </article>
    </div>
  </div>
</section>
