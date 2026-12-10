<?php
$bannerParent = ['label' => 'Blogs', 'url' => url('/blogs')];
$bannerEyebrow = $post['category'] ?? 'Blog';
$bannerTitle = $post['title'] ?? 'Article';
$bannerSubtitle = $post['excerpt'] ?? '';
require COMPONENTS_PATH . '/page-banner.php';

$rawContent = trim((string) ($post['content'] ?? ''));
$wordCount = str_word_count(strip_tags($rawContent));
$readMinutes = max(1, (int) ceil($wordCount / 180));
$publishedDate = date('F j, Y', strtotime((string) ($post['published_at'] ?? 'now')));
$shareUrl = \App\Services\SeoService::absoluteUrl('/blogs/' . ($post['slug'] ?? ''));
$shareTitle = (string) ($post['title'] ?? 'NexaQuare');
$featuredImg = !empty($post['featured_image']) ? (string) $post['featured_image'] : 'assets/images/image-6-1536.webp';
?>

<section class="section">
  <div class="container" style="max-width:860px;">
    <article class="card" style="padding:36px 36px 32px;">
      <div style="display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:10px; margin-bottom:18px;">
        <div style="display:flex; flex-wrap:wrap; align-items:center; gap:10px; font-size:13.5px; color:var(--muted);">
          <span class="badge"><?= e($post['category'] ?? 'Insights') ?></span>
          <span>Published <?= e($publishedDate) ?></span>
          <span aria-hidden="true">·</span>
          <span><?= $readMinutes ?> min read</span>
        </div>
      </div>

      <div style="margin-bottom:18px; border-radius:12px; overflow:hidden; border:1px solid var(--border); background:var(--bg-soft);">
        <img src="<?= e(url($featuredImg)) ?>" alt="<?= e($shareTitle) ?>" style="width:100%; max-height:420px; object-fit:cover; display:block;">
      </div>

      <div class="blog-share-bar" aria-label="Share this article" style="display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:12px; padding:12px 16px; margin-bottom:26px; border-radius:10px; background:var(--bg-soft); border:1px solid var(--border);">
        <span style="font-size:13px; font-weight:600; color:var(--navy);">Share this article</span>
        <div style="display:flex; flex-wrap:wrap; align-items:center; gap:8px;">
          <a class="btn btn-outline btn-sm" href="https://www.linkedin.com/sharing/share-offsite/?url=<?= e(rawurlencode($shareUrl)) ?>" target="_blank" rel="noopener noreferrer" aria-label="Share on LinkedIn">LinkedIn</a>
          <a class="btn btn-outline btn-sm" href="https://twitter.com/intent/tweet?url=<?= e(rawurlencode($shareUrl)) ?>&amp;text=<?= e(rawurlencode($shareTitle)) ?>" target="_blank" rel="noopener noreferrer" aria-label="Share on X">X</a>
          <a class="btn btn-outline btn-sm" href="https://wa.me/?text=<?= e(rawurlencode($shareTitle . ' ' . $shareUrl)) ?>" target="_blank" rel="noopener noreferrer" aria-label="Share on WhatsApp">WhatsApp</a>
          <button id="copyArticleLinkBtn" class="btn btn-outline btn-sm" type="button">Copy Link</button>
          <button id="nativeShareBtn" class="btn btn-outline btn-sm" type="button" hidden>Share ↗</button>
        </div>
      </div>

      <div class="blog-article-body" style="font-size:16.5px; line-height:1.85; color:var(--text);">
        <?php
        $blocks = preg_split('/\R{2,}/', $rawContent) ?: [];
        foreach ($blocks as $block):
            $block = trim($block);
            if ($block === '') {
                continue;
            }
            if (str_starts_with($block, '## ')): ?>
              <h2 style="margin:28px 0 12px; font-size:1.38rem; color:var(--navy);"><?= e(substr($block, 3)) ?></h2>
            <?php elseif (preg_match('/^(?:-|\*)\s+/m', $block)):
                $items = preg_split('/\R/', $block) ?: []; ?>
              <ul class="check-list" style="margin:14px 0 20px;">
                <?php foreach ($items as $li):
                    $liText = trim((string) preg_replace('/^(?:-|\*)\s+/', '', $li));
                    if ($liText !== ''): ?>
                      <li><?= e($liText) ?></li>
                    <?php endif;
                endforeach; ?>
              </ul>
            <?php else: ?>
              <p style="margin:0 0 18px;"><?= nl2br(e($block)) ?></p>
            <?php endif;
        endforeach;
        ?>
      </div>

      <div style="margin-top:32px; padding:22px 24px; border-radius:12px; background:var(--bg-soft); border:1px solid var(--border); display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:16px;">
        <div>
          <strong style="display:block; color:var(--navy); font-size:1.05rem; margin-bottom:4px;">Want to implement this for your organization?</strong>
          <span style="color:var(--muted); font-size:14.5px;">Talk with our engineering team about EduQuare or white-label delivery.</span>
        </div>
        <div style="display:flex; gap:10px; flex-wrap:wrap;">
          <a class="btn btn-outline btn-sm" href="#hrq">Request Quote</a>
          <a class="btn btn-primary btn-sm" href="<?= e(url('/contact-us')) ?>">Discuss This Topic</a>
        </div>
      </div>

      <hr style="border:0; border-top:1px solid var(--border); margin:28px 0;">
      <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
        <a class="btn btn-outline btn-sm" href="<?= e(url('/blogs')) ?>">← Back to All Blogs</a>
        <a class="btn btn-outline btn-sm" href="<?= e(url('/products')) ?>">Explore EduQuare →</a>
      </div>
    </article>

    <?php if (!empty($relatedPosts)): ?>
      <div style="margin-top:42px;">
        <h2 style="margin-bottom:18px; font-size:1.4rem;">Related Articles</h2>
        <div class="grid-2">
          <?php foreach ($relatedPosts as $rel): ?>
            <article class="card" style="display:flex; flex-direction:column;">
              <span class="badge" style="align-self:flex-start; margin-bottom:10px;"><?= e($rel['category'] ?? 'Insights') ?></span>
              <h3 style="font-size:1.1rem; margin-bottom:8px;"><?= e($rel['title']) ?></h3>
              <p style="color:var(--muted); font-size:14.5px; flex:1;"><?= e($rel['excerpt']) ?></p>
              <a class="btn btn-outline btn-sm" style="align-self:flex-start; margin-top:8px;" href="<?= e(url('/blogs/' . $rel['slug'])) ?>">Read Article →</a>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>
  </div>
</section>

<script>
  document.getElementById('copyArticleLinkBtn')?.addEventListener('click', async function () {
    try {
      await navigator.clipboard.writeText(window.location.href);
      const orig = this.textContent;
      this.textContent = 'Copied!';
      setTimeout(() => { this.textContent = orig; }, 1800);
    } catch {}
  });
  (function () {
    const shareBtn = document.getElementById('nativeShareBtn');
    if (shareBtn && navigator.share) {
      shareBtn.hidden = false;
      shareBtn.addEventListener('click', async () => {
        try {
          await navigator.share({
            title: <?= json_encode($shareTitle, JSON_UNESCAPED_UNICODE) ?>,
            url: window.location.href
          });
        } catch {}
      });
    }
  })();
</script>

<?php
$nlSectionClass = 'section-soft';
require COMPONENTS_PATH . '/newsletter.php';
?>
