<?php require COMPONENTS_PATH . '/page-banner.php'; ?>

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

<section class="section section-soft">
  <div class="container">
    <div class="section-header">
      <span class="eyebrow">Our Portfolio</span>
      <h2>Featured Live Projects</h2>
      <p>Websites, SaaS platforms, and e-commerce solutions built and powered by NexaQuare.</p>
    </div>
    <div class="grid-2">
      <article class="card">
        <span class="eyebrow">Hospitality</span>
        <h3>Rama Hotel</h3>
        <p>Modern hospitality website with room showcase, booking inquiries, and mobile-first design.</p>
        <a class="btn btn-outline btn-sm" href="https://ramahotel.infy.click/" target="_blank" rel="noopener noreferrer">Visit Website ↗</a>
      </article>
      <article class="card">
        <span class="eyebrow">Tech &amp; Media</span>
        <h3>Infolog</h3>
        <p>Digital technology and information platform engineered for fast performance and clean navigation.</p>
        <a class="btn btn-outline btn-sm" href="https://infolog.in/" target="_blank" rel="noopener noreferrer">Visit Website ↗</a>
      </article>
      <article class="card">
        <span class="eyebrow">EdTech / ERP</span>
        <h3>EduQuare</h3>
        <p>All-in-one cloud School Management ERP simplifying admissions, attendance, fees, and parent communication.</p>
        <a class="btn btn-outline btn-sm" href="https://eduquare.com/" target="_blank" rel="noopener noreferrer">Visit Website ↗</a>
      </article>
      <article class="card">
        <span class="eyebrow">E-Commerce</span>
        <h3>Gadgets4U</h3>
        <p>Online electronics and gadgets storefront built for smooth browsing and conversion.</p>
        <a class="btn btn-outline btn-sm" href="https://gadgets4u.infolog.in/" target="_blank" rel="noopener noreferrer">Visit Website ↗</a>
      </article>
    </div>
  </div>
</section>
