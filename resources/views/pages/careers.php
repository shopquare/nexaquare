<?php require COMPONENTS_PATH . '/page-banner.php'; ?>

<section class="section">
  <div class="container" style="max-width:760px;">
    <div class="card" style="text-align:center; padding:42px 28px;">
      <h2>🚫 No Open Positions Right Now</h2>
      <p>We don’t have any open roles at the moment — but that doesn’t mean we’re not interested in great talent!</p>
      <hr style="border:0; border-top:1px solid var(--border); margin:24px 0;">
      <h3>💡 Future Opportunities</h3>
      <p>If you think you’d be a great fit for NexaQuare, send us your resume and portfolio.</p>
      <?php $careersEmail = $settings['careers_email'] ?? 'careers@nexaquare.com'; ?>
      <p style="font-size:18px; font-weight:700;"><a href="mailto:<?= e($careersEmail) ?>">📧 <?= e($careersEmail) ?></a></p>
      <p style="color:var(--muted); margin-bottom:0;">When something opens up, you’ll be the first we consider.</p>
    </div>
  </div>
</section>
