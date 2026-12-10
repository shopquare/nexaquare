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
          <article class="card" style="display:flex; flex-direction:column;">
            <?php if (!empty($post['featured_image'])): ?>
              <a href="<?= e(url('/blogs/' . $post['slug'])) ?>" style="display:block; margin:-24px -24px 16px; overflow:hidden; border-radius:14px 14px 0 0; border-bottom:1px solid var(--border);">
                <img src="<?= e(url((string) $post['featured_image'])) ?>" alt="<?= e($post['title']) ?>" loading="lazy" style="width:100%; height:190px; object-fit:cover;">
              </a>
            <?php endif; ?>
            <span class="eyebrow"><?= e($post['category']) ?></span>
            <h3><?= e($post['title']) ?></h3>
            <p style="flex:1;"><?= e($post['excerpt']) ?></p>
            <a href="<?= e(url('/blogs/' . $post['slug'])) ?>">Read &amp; Discuss →</a>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
