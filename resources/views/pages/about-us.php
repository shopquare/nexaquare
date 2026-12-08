<?php require COMPONENTS_PATH . '/page-banner.php'; ?>

<section class="section">
  <div class="container">
    <div class="grid-2" style="align-items:center;">
      <div>
        <span class="eyebrow">What We Do</span>
        <h2>Build it right. Build it smart. Build it to last.</h2>
        <p>In a world where technology evolves faster than coffee cools, <strong>NexaQuare</strong> exists to keep brands ahead of the curve. We design and deliver scalable digital solutions that help businesses grow smarter, faster, and stronger—without the chaos of complex tech.</p>
        <p>We specialize in <strong>white-label IT solutions</strong>, <strong>custom software development</strong>, and <strong>intelligent automation</strong> that empower enterprises to scale while keeping their own brand in the spotlight.</p>
      </div>
      <div>
        <img src="<?= e(asset('images/image-6.webp')) ?>" alt="NexaQuare Team & Solutions" loading="lazy" style="border-radius:12px; box-shadow:var(--shadow-md);">
      </div>
    </div>
  </div>
</section>

<section class="section section-soft">
  <div class="container">
    <div class="section-header">
      <span class="eyebrow">Our Story</span>
      <h2>About the Founder</h2>
    </div>
    <div style="max-width:860px; margin:0 auto;">
      <p>NexaQuare was born from a simple yet powerful idea — that great technology should <strong>elevate</strong> brands, not overshadow them. Our founder, a technologist with a deep love for building scalable ecosystems, saw how many businesses struggled to keep their digital presence agile and authentic.</p>
      <p>What started as a vision to simplify technology soon grew into a movement — crafting white-label solutions that let brands innovate freely while we handle the complexity behind the curtain.</p>
    </div>
  </div>
</section>

<section id="our-team" class="section">
  <div class="container">
    <div class="section-header">
      <span class="eyebrow">Leadership &amp; Engineers</span>
      <h2>Our Team Members</h2>
      <p>Meet the people engineering NexaQuare’s white-label platforms and digital products.</p>
    </div>
    <div class="grid-3">
      <?php foreach ($team as $member): ?>
        <article class="card team-card">
          <img src="<?= e(url($member['photo'] ?: 'assets/images/Founder.webp')) ?>" alt="<?= e($member['name']) ?>" loading="lazy">
          <h3><?= e($member['name']) ?></h3>
          <div class="team-role"><?= e($member['role_title']) ?></div>
          <p><?= e($member['bio']) ?></p>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section id="faq" class="section section-light">
  <div class="container">
    <div class="section-header">
      <span class="eyebrow">FAQ</span>
      <h2>Frequently Asked Questions</h2>
    </div>
    <div class="faq-list">
      <?php foreach ($faqs as $i => $faq): ?>
        <div class="faq-item<?= $i === 0 ? ' open' : '' ?>">
          <button class="faq-btn" type="button"><?= e($faq['question']) ?> <span class="faq-icon">+</span></button>
          <div class="faq-panel"><?= e($faq['answer']) ?></div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-header">
      <h2>Our Core Values</h2>
      <p>At NexaQuare, our values guide our every move. We focus on creativity, innovation, and strong partnerships.</p>
    </div>
    <div class="grid-3">
      <article class="card"><h3>Trust</h3><p>Our integrity drives us to keep our promises and deliver dependable, secure systems.</p></article>
      <article class="card"><h3>Innovation</h3><p>Continuous improvement and modern engineering for our clients and community.</p></article>
      <article class="card"><h3>Collaboration</h3><p>Teamwork enables us to reach shared goals as your silent technical partner.</p></article>
    </div>
    <div style="text-align:center; margin-top:34px; display:flex; gap:12px; justify-content:center; flex-wrap:wrap;">
      <a class="btn btn-primary" href="<?= e(url('/contact-us')) ?>">Contact Us Today</a>
      <a class="btn btn-outline" href="<?= e(url('/careers')) ?>">Join Us Now</a>
    </div>
  </div>
</section>
