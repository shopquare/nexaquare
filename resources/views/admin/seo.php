<div class="admin-breadcrumbs"><a href="<?= e(url('/admin')) ?>">Dashboard</a> <span>/</span> <span>SEO &amp; AI SEO</span></div>
<h1 style="margin-bottom:18px;">SEO &amp; AI SEO (GEO / AEO)</h1>
<?php require COMPONENTS_PATH . '/alert.php'; ?>

<div class="card" style="margin-bottom:20px;">
  <div style="display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:14px;">
    <div>
      <h3 style="margin-bottom:6px;">Live Crawl &amp; AI Discovery Endpoints</h3>
      <p style="margin:0; color:var(--muted); font-size:0.92rem;">
        Active Base URL: <strong><?= e($baseOrigin) ?></strong> ·
        Pages: <strong><?= count($pages) ?></strong> ·
        Published Blogs: <strong><?= (int) $blogsCount ?></strong>
      </p>
    </div>
    <div style="display:flex; flex-wrap:wrap; gap:8px;">
      <a class="btn btn-outline btn-sm" href="<?= e(url('/robots.txt')) ?>" target="_blank" rel="noopener">robots.txt ↗</a>
      <a class="btn btn-outline btn-sm" href="<?= e(url('/sitemap.xml')) ?>" target="_blank" rel="noopener">sitemap.xml ↗</a>
      <a class="btn btn-outline btn-sm" href="<?= e(url('/llms.txt')) ?>" target="_blank" rel="noopener">llms.txt ↗</a>
      <a class="btn btn-outline btn-sm" href="<?= e(url('/llms-full.txt')) ?>" target="_blank" rel="noopener">llms-full.txt ↗</a>
      <a class="btn btn-outline btn-sm" href="<?= e(url('/ads.txt')) ?>" target="_blank" rel="noopener">ads.txt ↗</a>
    </div>
  </div>
</div>

<div class="grid-2" style="align-items:start;">
  <div class="card">
    <h3>Global SEO &amp; AI Crawler Settings</h3>
    <form action="<?= e(url('/admin/seo/global')) ?>" method="post">
      <?= csrf_field() ?>
      <div class="form-group">
        <label for="seo-site-url">Canonical Base URL Override</label>
        <input id="seo-site-url" class="form-control" type="url" name="seo[seo_site_url]"
               placeholder="https://nexaquare.com"
               value="<?= e($seoSettings['seo_site_url'] ?? '') ?>">
        <small style="color:var(--muted);">Leave blank to use <code>APP_URL</code> / current host. Set to <code>https://nexaquare.com</code> in production.</small>
      </div>

      <div class="form-group">
        <label for="seo-og-image">Default Social / Open Graph Image</label>
        <input id="seo-og-image" class="form-control" type="text" name="seo[seo_default_og_image]"
               placeholder="assets/images/cropped-Nexa_Quare_Logo-1-255x59.webp"
               value="<?= e($seoSettings['seo_default_og_image'] ?? ($seoSettings['site_logo'] ?? 'assets/images/cropped-Nexa_Quare_Logo-1-255x59.webp')) ?>">
      </div>

      <div class="form-group">
        <label for="seo-robots">Default Robots Directive</label>
        <?php $robotsVal = $seoSettings['seo_default_robots'] ?? 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1'; ?>
        <select id="seo-robots" class="form-control" name="seo[seo_default_robots]">
          <option value="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1" <?= str_starts_with($robotsVal, 'index') ? 'selected' : '' ?>>
            Index &amp; Follow (Production Recommended)
          </option>
          <option value="noindex, nofollow" <?= str_starts_with($robotsVal, 'noindex') ? 'selected' : '' ?>>
            Noindex, Nofollow (Staging / Maintenance)
          </option>
        </select>
      </div>

      <div class="form-group">
        <label for="seo-ai-crawlers">AI Search &amp; LLM Crawlers (robots.txt)</label>
        <?php $aiEnabled = ($seoSettings['seo_ai_crawlers_enabled'] ?? '1') !== '0'; ?>
        <select id="seo-ai-crawlers" class="form-control" name="seo[seo_ai_crawlers_enabled]">
          <option value="1" <?= $aiEnabled ? 'selected' : '' ?>>Allow AI Crawlers (OAI-SearchBot, PerplexityBot, ClaudeBot, Google-Extended)</option>
          <option value="0" <?= !$aiEnabled ? 'selected' : '' ?>>Disallow AI Crawlers</option>
        </select>
      </div>

      <div class="form-group">
        <label for="seo-llms-summary">AI / llms.txt Brand Summary</label>
        <textarea id="seo-llms-summary" class="form-control" name="seo[seo_llms_summary]" rows="3"
                  placeholder="Concise summary for ChatGPT, Perplexity, Claude, and AI search engines..."><?= e($seoSettings['seo_llms_summary'] ?? ($seoSettings['hero_subtitle'] ?? '')) ?></textarea>
      </div>

      <div class="form-group">
        <label for="seo-knows-about">Organization Schema Topics (<code>knowsAbout</code>, comma-separated)</label>
        <textarea id="seo-knows-about" class="form-control" name="seo[seo_organization_knows_about]" rows="2"
                  placeholder="White-Label Web Development, Custom Software Engineering, EduQuare School ERP, IT Consulting"><?= e($seoSettings['seo_organization_knows_about'] ?? 'White-Label Web Development, Custom Software Engineering, EduQuare School Management System, IT Consulting and Infrastructure, Data Analytics and Digital Solutions') ?></textarea>
      </div>

      <div class="form-group">
        <label for="seo-google-verif">Google Search Console Verification Code</label>
        <input id="seo-google-verif" class="form-control" type="text" name="seo[seo_google_verification]"
               placeholder="google-site-verification token"
               value="<?= e($seoSettings['seo_google_verification'] ?? '') ?>">
      </div>

      <div class="form-group">
        <label for="seo-bing-verif">Bing Webmaster Verification Code</label>
        <input id="seo-bing-verif" class="form-control" type="text" name="seo[seo_bing_verification]"
               placeholder="msvalidate.01 token"
               value="<?= e($seoSettings['seo_bing_verification'] ?? '') ?>">
      </div>

      <div class="form-group">
        <label for="seo-ads-txt">ads.txt Content (Authorized Digital Sellers)</label>
        <textarea id="seo-ads-txt" class="form-control" name="seo[seo_ads_txt]" rows="3" style="font-family:monospace; font-size:13px;"
                  placeholder="google.com, pub-XXXXXXXXXXXXXXXX, DIRECT, f08c47fec0942fa0"><?= e($seoSettings['seo_ads_txt'] ?? '') ?></textarea>
        <small style="color:var(--muted);">Served dynamically at <code>/ads.txt</code>.</small>
      </div>

      <button class="btn btn-primary" type="submit">Save Global SEO Settings</button>
    </form>
  </div>

  <div class="card">
    <h3>Per-Page Meta Titles &amp; Descriptions</h3>
    <p style="color:var(--muted); font-size:0.9rem; margin-bottom:14px;">
      Keep titles under <strong>60 chars</strong> and descriptions under <strong>160 chars</strong> for optimal search snippets.
    </p>
    <form action="<?= e(url('/admin/seo/pages')) ?>" method="post">
      <?= csrf_field() ?>
      <?php foreach ($pages as $p): ?>
        <?php
          $pid = (int) $p['id'];
          $slug = (string) $p['slug'];
          $titleLen = mb_strlen((string) ($p['title'] ?? ''));
          $descLen = mb_strlen((string) ($p['meta_description'] ?? ''));
        ?>
        <div style="border:1px solid var(--border); border-radius:10px; padding:12px 14px; margin-bottom:12px; background:var(--bg-soft);">
          <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">
            <strong>/<?= e($slug === 'home' ? '' : $slug) ?></strong>
            <span class="badge"><?= e($slug) ?></span>
          </div>
          <div class="form-group" style="margin-bottom:8px;">
            <label for="page-title-<?= $pid ?>" style="font-size:0.85rem;">
              Meta Title <small style="color:var(--muted);">(<?= $titleLen ?> chars)</small>
            </label>
            <input id="page-title-<?= $pid ?>" class="form-control" type="text"
                   name="pages[<?= $pid ?>][title]" value="<?= e($p['title'] ?? '') ?>" maxlength="200" required>
          </div>
          <div class="form-group" style="margin-bottom:0;">
            <label for="page-desc-<?= $pid ?>" style="font-size:0.85rem;">
              Meta Description <small style="color:var(--muted);">(<?= $descLen ?> chars)</small>
            </label>
            <textarea id="page-desc-<?= $pid ?>" class="form-control" rows="2"
                      name="pages[<?= $pid ?>][meta_description]" maxlength="320"><?= e($p['meta_description'] ?? '') ?></textarea>
          </div>
        </div>
      <?php endforeach; ?>
      <button class="btn btn-primary" type="submit">Save Page Meta Tags</button>
    </form>
  </div>
</div>
