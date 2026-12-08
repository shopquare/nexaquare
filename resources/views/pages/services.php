<?php require COMPONENTS_PATH . '/page-banner.php'; ?>

<section class="section">
  <div class="container">
    <div class="section-header">
      <h2>Our Services</h2>
      <p>Tailored technical execution across architecture, product engineering, marketing automation, and operations.</p>
      <?php if (!empty($searchQuery)): ?>
        <p style="margin-top:10px;"><span class="eyebrow">Filtered by: <?= e($searchQuery) ?></span> <a href="<?= e(url('/services')) ?>" style="font-size:13px;">Clear filter</a></p>
      <?php endif; ?>
    </div>
    <?php if (empty($services)): ?>
      <?php
      $emptyTitle = 'No matching services found';
      $emptyMessage = 'Try clearing the search filter or contact us for custom solutions.';
      require COMPONENTS_PATH . '/empty-state.php';
      ?>
    <?php else: ?>
      <div class="grid-3">
        <?php foreach ($services as $svc): ?>
          <article class="card">
            <div class="card-icon"><img src="<?= e(url($svc['icon'] ?: 'assets/images/icon-1.webp')) ?>" alt="" loading="lazy"></div>
            <h3><?= e($svc['title']) ?></h3>
            <p><?= e($svc['summary']) ?></p>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<section class="section section-soft">
  <div class="container hero-grid">
    <div>
      <span class="eyebrow">Analytics and Solutions</span>
      <h2>Data Analytics, Content &amp; IT Managed Service.</h2>
      <p>The technology you need to succeed—engineered with measurable performance, clean architecture, and reliable data management.</p>
      <div class="progress-item"><div class="progress-head"><span>Best Performance</span><span>96%</span></div><div class="progress-track"><div class="progress-fill" data-width="96%"></div></div></div>
      <div class="progress-item"><div class="progress-head"><span>Advanced Analytics</span><span>92%</span></div><div class="progress-track"><div class="progress-fill" data-width="92%"></div></div></div>
      <div class="progress-item"><div class="progress-head"><span>Data Management</span><span>95%</span></div><div class="progress-track"><div class="progress-fill" data-width="95%"></div></div></div>
      <div class="progress-item"><div class="progress-head"><span>Advanced Solution</span><span>94%</span></div><div class="progress-track"><div class="progress-fill" data-width="94%"></div></div></div>
    </div>
    <div>
      <img src="<?= e(asset('images/infolog-1024x559.png')) ?>" alt="Analytics and Managed Solutions" loading="lazy" style="border-radius:12px; box-shadow:var(--shadow-md);">
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-header">
      <span class="eyebrow">Best Two Options</span>
      <h2>Best Choices!</h2>
      <p>Flexible monthly retainers for growing agencies and enterprise teams.</p>
    </div>
    <div class="grid-2" style="max-width:860px; margin:0 auto;">
      <?php
      $planCta = 'PURCHASE NOW';
      foreach ($plans as $plan) {
          require COMPONENTS_PATH . '/pricing-card.php';
      }
      ?>
    </div>
  </div>
</section>

<section class="section section-light">
  <div class="container">
    <div class="section-header">
      <h2>What Customers Think About Us</h2>
    </div>
    <div class="grid-2">
      <?php foreach ($testimonials as $t): ?>
        <article class="card">
          <div class="testimonial-head">
            <img src="<?= e(url($t['avatar'] ?: 'assets/images/testimonial-1.webp')) ?>" alt="<?= e($t['author_name']) ?>" loading="lazy">
            <div><h4 style="margin:0;"><?= e($t['author_name']) ?></h4><small style="color:var(--muted);"><?= e($t['author_role']) ?></small></div>
          </div>
          <strong><?= e($t['headline']) ?></strong>
          <p style="margin-top:8px;"><?= e($t['quote']) ?></p>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php
$nlTitle = 'Need a successful project?';
$nlSubtitle = 'Subscribe to our updates or request a custom quote today.';
$nlSectionClass = 'section-soft';
require COMPONENTS_PATH . '/newsletter.php';
?>
