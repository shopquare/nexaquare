<?php
$nlTitle = $nlTitle ?? 'Get to Know More from Us!';
$nlSubtitle = $nlSubtitle ?? 'Subscribe for product updates, white-label insights, and NexaQuare news.';
?>
<section class="section <?= e($nlSectionClass ?? '') ?>">
  <div class="container" style="text-align:center;">
    <h2><?= e($nlTitle) ?></h2>
    <p style="max-width:560px; margin:0 auto;"><?= e($nlSubtitle) ?></p>
    <form class="newsletter-form" action="<?= e(url('/api/newsletter')) ?>" method="post">
      <?= csrf_field() ?>
      <input class="form-control" type="email" name="email" placeholder="Enter your email address" required aria-label="Email address">
      <button class="btn btn-primary" type="submit">Subscribe</button>
    </form>
    <div class="form-msg" aria-live="polite"></div>
  </div>
</section>
