<?php
$siteName = $settings['site_name'] ?? 'NexaQuare';
$tagline = $settings['site_tagline'] ?? 'Silent Partner. Smart Solutions.';
$email = $settings['contact_email'] ?? 'hey@nexaquare.com';
$phone = $settings['contact_phone'] ?? '+91 8840844737';
$addressRaw = $settings['contact_address'] ?? '';
$addresses = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) $addressRaw) ?: [])));
$copyright = $settings['footer_copyright'] ?? 'Copyright © 2026 NexaQuare | Powered by NexaQuare';

$quickAll = array_values($footerQuick ?? []);
$quickMid = (int) ceil(count($quickAll) / 2);
$quickCol1 = array_slice($quickAll, 0, $quickMid);
$quickCol2 = array_slice($quickAll, $quickMid);
?>
<footer class="site-footer">
  <div class="container">
    <div class="footer-grid">
      <div>
        <h4><?= e($siteName) ?> – <?= e($tagline) ?></h4>
        <p>Empowering businesses through IT, automation, and digital innovation.</p>
        <p><strong>Get In Touch</strong></p>
        <p class="footer-contact">
          <?php foreach ($addresses as $addr): ?>
            <?= e($addr) ?><br>
          <?php endforeach; ?>
          <a href="mailto:<?= e($email) ?>"><?= e($email) ?></a><br>
        <a href="tel:<?= e(preg_replace('/\s+/', '', $phone)) ?>"><?= e($phone) ?></a></p>
      </div>

      <div>
        <h4>Quick Links</h4>
        <ul class="footer-links">
          <?php foreach ($quickCol1 as $fq): ?>
            <li><a href="<?= e(url($fq['url'])) ?>"><?= e($fq['label']) ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>

      <div>
        <h4>Explore</h4>
        <ul class="footer-links">
          <?php foreach ($quickCol2 as $fq): ?>
            <li><a href="<?= e(url($fq['url'])) ?>"><?= e($fq['label']) ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>

      <div>
        <h4>Resources</h4>
        <ul class="footer-links">
          <?php foreach ($footerResources as $fr): ?>
            <li><a href="<?= e(url($fr['url'])) ?>"><?= e($fr['label']) ?></a></li>
          <?php endforeach; ?>
          <li><a href="#hrq">Request a Free Quote</a></li>
        </ul>
      </div>
    </div>

    <div class="footer-bottom">
      <span><?= e($copyright) ?></span>
      <span>Modular PHP 8+ &amp; MySQL</span>
    </div>
  </div>
</footer>
