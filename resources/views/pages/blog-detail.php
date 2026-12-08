<?php
$bannerEyebrow = $post['category'] ?? 'Blog';
$bannerTitle = $post['title'] ?? 'Article';
$bannerSubtitle = $post['excerpt'] ?? '';
require COMPONENTS_PATH . '/page-banner.php';
?>

<section class="section">
  <div class="container" style="max-width:820px;">
    <article class="card">
      <p style="color:var(--muted); font-size:13.5px; margin-bottom:18px;">
        Published: <?= e(date('F j, Y', strtotime((string) ($post['published_at'] ?? 'now')))) ?>
      </p>
      <div style="font-size:16.5px; line-height:1.8;">
        <?= nl2br(e($post['content'] ?? '')) ?>
      </div>
      <hr style="border:0; border-top:1px solid var(--border); margin:28px 0;">
      <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
        <a class="btn btn-outline btn-sm" href="<?= e(url('/blogs')) ?>">← Back to Blogs</a>
        <a class="btn btn-primary btn-sm" href="<?= e(url('/contact-us')) ?>">Discuss This Topic</a>
      </div>
    </article>
  </div>
</section>
