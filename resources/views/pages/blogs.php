<?php require COMPONENTS_PATH . '/page-banner.php'; ?>

<section class="section">
  <div class="container">
    <div style="display:flex; gap:10px; justify-content:center; flex-wrap:wrap; margin-bottom:32px;">
      <a class="btn <?= $activeCategory === 'all' ? 'btn-primary' : 'btn-outline' ?> btn-sm" href="<?= e(url('/blogs')) ?>">All</a>
      <?php foreach ($categories as $cat): ?>
        <a class="btn <?= $activeCategory === $cat ? 'btn-primary' : 'btn-outline' ?> btn-sm" href="<?= e(url('/blogs?category=' . urlencode($cat))) ?>"><?= e($cat) ?></a>
      <?php endforeach; ?>
    </div>

    <?php if (empty($posts)): ?>
      <?php
      $emptyTitle = 'No blog posts yet';
      $emptyMessage = 'Check back soon for new engineering and product insights.';
      require COMPONENTS_PATH . '/empty-state.php';
      ?>
    <?php else: ?>
      <div class="grid-3">
        <?php foreach ($posts as $post): ?>
          <article class="card">
            <span class="eyebrow"><?= e($post['category']) ?></span>
            <h3><?= e($post['title']) ?></h3>
            <p><?= e($post['excerpt']) ?></p>
            <a href="<?= e(url('/blogs/' . $post['slug'])) ?>">Read &amp; Discuss →</a>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
