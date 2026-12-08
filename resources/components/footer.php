<?php
$siteName = $settings['site_name'] ?? 'NexaQuare';
$tagline = $settings['site_tagline'] ?? 'Silent Partner. Smart Solutions.';
$email = $settings['contact_email'] ?? 'hey@nexaquare.com';
$phone = $settings['contact_phone'] ?? '+91 8840844737';
$address = $settings['contact_address'] ?? '';
$copyright = $settings['footer_copyright'] ?? 'Copyright © 2026 NexaQuare | Powered by NexaQuare';
?>
<footer class="site-footer">
  <div class="container">
    <div class="footer-grid">
      <div>
        <h4><?= e($siteName) ?> – <?= e($tagline) ?></h4>
        <p>Empowering businesses through IT, automation, and digital innovation.</p>
        <p><strong>Get In Touch</strong></p>
        <p><?= e($address) ?><br>
        <a href="mailto:<?= e($email) ?>" style="color:#bfd1ff;"><?= e($email) ?></a><br>
        <a href="tel:<?= e(preg_replace('/\s+/', '', $phone)) ?>" style="color:#bfd1ff;"><?= e($phone) ?></a></p>
      </div>

      <div>
        <h4>Quick Links</h4>
        <ul class="footer-links">
          <?php foreach ($footerQuick as $fq): ?>
            <li><a href="<?= e(url($fq['url'])) ?>"><?= e($fq['label']) ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>

      <div>
        <h4>Resources</h4>
        <ul class="footer-links" style="grid-template-columns:1fr;">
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
