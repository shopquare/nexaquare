<?php require COMPONENTS_PATH . '/page-banner.php'; ?>

<?php
$portfolio = [
    [
        'category' => 'Hospitality',
        'title' => 'Rama Hotel',
        'url' => 'https://ramahotel.infy.click/',
        'desc' => 'Modern hospitality website with room showcase, booking inquiries, and mobile-first design.',
    ],
    [
        'category' => 'Tech & Media',
        'title' => 'Infolog',
        'url' => 'https://infolog.in/',
        'desc' => 'Digital technology and information platform engineered for fast performance and clean navigation.',
    ],
    [
        'category' => 'EdTech / ERP',
        'title' => 'EduQuare',
        'url' => 'https://eduquare.com/',
        'desc' => 'All-in-one cloud School Management ERP simplifying admissions, attendance, fees, and parent communication.',
    ],
    [
        'category' => 'E-Commerce',
        'title' => 'Gadgets4U',
        'url' => 'https://gadgets4u.infolog.in/',
        'desc' => 'Online electronics and gadgets storefront built for smooth browsing and conversion.',
    ],
];
?>

<section class="section section-soft">
  <div class="container">
    <div class="section-header">
      <span class="eyebrow">Our Portfolio</span>
      <h2>Featured Live Projects</h2>
      <p>Websites, SaaS platforms, and e-commerce solutions built and powered by NexaQuare.</p>
    </div>
    <div class="grid-2">
      <?php foreach ($portfolio as $item): ?>
        <?php $shot = 'https://s.wordpress.com/mshots/v1/' . rawurlencode($item['url']) . '?w=800'; ?>
        <article class="card">
          <a href="<?= e($item['url']) ?>" target="_blank" rel="noopener noreferrer" aria-label="Open <?= e($item['title']) ?> in a new tab" style="display:block; margin-bottom:14px;">
            <img src="<?= e($shot) ?>" alt="<?= e($item['title']) ?> website screenshot" loading="lazy" style="width:100%; aspect-ratio:16/10; object-fit:cover; border-radius:8px; border:1px solid var(--border);">
          </a>
          <span class="eyebrow"><?= e($item['category']) ?></span>
          <h3><?= e($item['title']) ?></h3>
          <p><?= e($item['desc']) ?></p>
          <a class="btn btn-outline btn-sm" href="<?= e($item['url']) ?>" target="_blank" rel="noopener noreferrer">Visit Website ↗</a>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-header">
      <span class="eyebrow">Partners &amp; Clients</span>
      <h2>Brands Powered Behind the Scenes</h2>
    </div>
    <div class="logos-grid">
      <?php foreach ($customers as $c): ?>
        <div class="logo-box"><img src="<?= e(url($c['logo'])) ?>" alt="<?= e($c['name']) ?>" loading="lazy"></div>
      <?php endforeach; ?>
    </div>
    <div style="text-align:center; margin-top:40px;">
      <a class="btn btn-primary" href="<?= e(url('/contact-us')) ?>">Become a Partner</a>
    </div>
  </div>
</section>
