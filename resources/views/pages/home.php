<section class="hero">
  <div class="container hero-grid">
    <div>
      <h1><?= e($settings['hero_title'] ?? 'Modern IT & Tech Service Solution') ?></h1>
      <p class="hero-lead"><?= e($settings['hero_subtitle'] ?? '') ?></p>
      <div class="hero-search-wrap">
        <form id="heroSearchForm" class="hero-search" role="search" action="<?= e(url('/services')) ?>" method="get" autocomplete="off">
          <input id="heroSearchInput" type="search" name="q" placeholder="Search services, EduQuare, blogs..." aria-label="Search services, products, and articles" aria-autocomplete="list" aria-controls="heroSearchResults" aria-expanded="false">
          <button id="heroSearchClear" class="hero-search-clear" type="button" aria-label="Clear search" hidden>×</button>
          <button class="hero-search-submit" type="submit" aria-label="Search">
            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <circle cx="11" cy="11" r="8"></circle>
              <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
            </svg>
          </button>
        </form>
        <div id="heroSearchResults" class="hero-search-results" role="listbox" hidden></div>
        <div class="hero-search-chips" aria-label="Popular searches">
          <span class="chips-label">Popular:</span>
          <button type="button" class="search-chip" data-query="EduQuare">EduQuare ERP</button>
          <button type="button" class="search-chip" data-query="Web">White-Label Web</button>
          <button type="button" class="search-chip" data-query="Data">Data Analytics</button>
          <button type="button" class="search-chip" data-query="Cloud">Cloud &amp; IT</button>
        </div>
      </div>
    </div>
    <div class="hero-spacer" aria-hidden="true"></div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="grid-3">
      <?php foreach ($featuredServices as $svc): ?>
        <article class="card">
          <div class="card-icon">
            <img src="<?= e(url($svc['icon'] ?: 'assets/images/service-1.webp')) ?>" alt="<?= e($svc['title']) ?>" loading="lazy">
          </div>
          <h2><?= e($svc['title']) ?></h2>
          <p><?= e($svc['summary']) ?></p>
        </article>
      <?php endforeach; ?>
    </div>
    <div style="text-align:center; margin-top:32px;">
      <a id="downloadBrochureBtn" class="btn btn-primary" href="#">Download Brochure</a>
    </div>
  </div>
</section>

<section class="section section-soft">
  <div class="container hero-grid">
    <div>
      <h2>Why Partner With NexaQuare?</h2>
      <div class="green-divider"></div>
      <p style="margin-bottom:20px;">We provide cost-effective, high-quality solutions tailored to your business needs.</p>
      <ul class="check-list">
        <li><strong>Quality at Scale:</strong> In the digital realm, we persist in resolute commitment – deliver unrivaled quality, crafting flawless projects and powerful narratives.</li>
        <li><strong>Turnaround Time:</strong> In the ever-moving digital realm, time doesn’t pause. Our adaptability guarantees prompt delivery while preserving the distinct elements defining each digital creation.</li>
        <li><strong>Innovation at the Core:</strong> From pioneering multimedia website creation to AI ventures, we’re ahead. Innovation commitment guarantees small businesses cutting-edge tech advantages.</li>
        <li><strong>Cost-Effective Solutions:</strong> Excellence shouldn’t be exorbitant. We’ve honed our models to offer premium services that don’t strain your resources, ensuring you provide unmatched value to your clients.</li>
      </ul>
      <a class="btn btn-green" href="<?= e(url('/why-us')) ?>">Explore More</a>
    </div>
    <div class="partner-visual">
      <img class="circle-bg" src="<?= e(asset('images/image-8.webp')) ?>" alt="" loading="lazy">
      <dotlottie-player src="<?= e(asset('lottie/handshake.lottie')) ?>" background="transparent" speed="1" loop autoplay></dotlottie-player>
    </div>
  </div>
</section>

<section class="section">
  <div class="container hero-grid">
    <div>
      <dotlottie-player src="<?= e(asset('lottie/team-meeting.lottie')) ?>" background="transparent" speed="1" style="width:100%; max-width:460px; height:340px; margin:0 auto; display:block;" loop autoplay></dotlottie-player>
    </div>
    <div>
      <p style="color:#4cd964; font-weight:700; font-size:14px; margin-bottom:8px;">Empowering Digital Pioneers</p>
      <h2>Elevate Your Offering with NexaQuare</h2>
      <p>In a digital world driven by constant change and growing expectations, <strong>NexaQuare</strong> stands as a trusted partner for businesses and service providers seeking smart, scalable solutions. Our focus is simple — we empower your brand to deliver fast, cost-effective, and high-quality digital services that help every client shine.</p>
      <a class="btn btn-green" href="<?= e(url('/contact-us')) ?>">Contact Us</a>
    </div>
  </div>
</section>

<section class="section section-navy">
  <div class="container">
    <div class="section-header">
      <span class="eyebrow">Performance &amp; Scale</span>
      <h2>Your Silent Partner for Scalable Services</h2>
      <p style="color:#dbe2ff;">Partner with NexaQuare for digital excellence. Craft innovation, scale, &amp; value together.</p>
    </div>
    <div class="stats-grid">
      <div class="stat-box">
        <div class="stat-num" data-count="<?= e($settings['stat_satisfaction'] ?? '70') ?>" data-suffix="%">0%</div>
        <div class="stat-label">Satisfaction</div>
      </div>
      <div class="stat-box">
        <div class="stat-num" data-count="<?= e($settings['stat_clients'] ?? '1') ?>" data-suffix="+">0+</div>
        <div class="stat-label">Clients</div>
      </div>
      <div class="stat-box">
        <div class="stat-num" data-count="<?= e($settings['stat_projects'] ?? '1') ?>" data-suffix="+">0+</div>
        <div class="stat-label">Projects</div>
      </div>
      <div class="stat-box">
        <div class="stat-num" data-count="<?= e($settings['stat_hours'] ?? '1') ?>" data-suffix="+">0+</div>
        <div class="stat-label">Hours</div>
      </div>
    </div>
  </div>
</section>

<section class="section timeline-section">
  <div class="container">
    <div class="section-header">
      <h2>Company Timeline</h2>
    </div>
    <div class="v-timeline">
      <?php foreach ($timeline as $i => $item): ?>
        <?php $isLeftCard = ($i % 2 === 0); ?>
        <div class="v-row">
          <?php if ($isLeftCard): ?>
            <article class="v-card <?= e($item['color_class']) ?>">
              <h3><?= e($item['title']) ?></h3>
              <p><?= e($item['description']) ?></p>
            </article>
            <div class="v-node"></div>
            <div class="v-meta right">
              <strong><?= e($item['date_label']) ?></strong><br>
              <small style="color:var(--muted);"><?= e($item['tag']) ?></small>
            </div>
          <?php else: ?>
            <div class="v-meta left">
              <strong><?= e($item['date_label']) ?></strong><br>
              <small style="color:var(--muted);"><?= e($item['tag']) ?></small>
            </div>
            <div class="v-node"></div>
            <article class="v-card <?= e($item['color_class']) ?>">
              <h3><?= e($item['title']) ?></h3>
              <p><?= e($item['description']) ?></p>
            </article>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section section-light">
  <div class="container">
    <div class="section-header">
      <p style="color:#4cd964; font-weight:700; font-size:13px; margin-bottom:4px;">Vision</p>
      <h2>Founder's Note</h2>
    </div>

    <div class="founder-carousel">
      <button class="carousel-arrow prev" type="button" aria-label="Previous note">‹</button>
      <button class="carousel-arrow next" type="button" aria-label="Next note">›</button>

      <?php foreach ($leadership as $idx => $leader): ?>
        <div class="founder-slide<?= $idx === 0 ? ' active' : '' ?>">
          <img src="<?= e(url($leader['photo'] ?: 'assets/images/Founder.webp')) ?>" alt="<?= e($leader['name']) ?>" loading="lazy">
          <h3 style="margin-bottom:2px; font-size:16px;"><?= e($leader['name']) ?></h3>
          <div class="f-role"><?= e($leader['role_title']) ?></div>
          <blockquote><?= e($leader['quote'] ?: $leader['bio']) ?></blockquote>
        </div>
      <?php endforeach; ?>

      <div class="carousel-dots">
        <?php foreach ($leadership as $idx => $leader): ?>
          <button class="carousel-dot<?= $idx === 0 ? ' active' : '' ?>" type="button" aria-label="Slide <?= $idx + 1 ?>"></button>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<?php require COMPONENTS_PATH . '/newsletter.php'; ?>
