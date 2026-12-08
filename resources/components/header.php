<?php
$siteName = $settings['site_name'] ?? 'NexaQuare';
$siteLogo = $settings['site_logo'] ?? 'assets/images/cropped-Nexa_Quare_Logo-1-255x59.webp';
$isActive = static function (string $navUrl) use ($currentPath): bool {
    $cleanNav = '/' . trim((string) parse_url($navUrl, PHP_URL_PATH), '/');
    if ($cleanNav === '/') {
        return $currentPath === '/' || $currentPath === '/index.html';
    }
    return $currentPath === $cleanNav || str_starts_with($currentPath, $cleanNav . '.');
};
?>
<header class="site-header">
  <div class="container header-inner">
    <a class="brand" href="<?= e(url('/')) ?>" aria-label="<?= e($siteName) ?> Home">
      <img src="<?= e(url($siteLogo)) ?>" alt="<?= e($siteName) ?> Logo" width="200" height="46">
    </a>

    <nav class="nav-desktop" aria-label="Main Navigation">
      <ul class="nav-list">
        <?php foreach ($headerNav as $item): ?>
          <?php $hasKids = !empty($item['children']); ?>
          <li class="nav-item">
            <a class="nav-link<?= $isActive($item['url']) ? ' active' : '' ?>" href="<?= e(url($item['url'])) ?>">
              <?= e($item['label']) ?><?= $hasKids ? ' ▾' : '' ?>
            </a>
            <?php if ($hasKids): ?>
              <ul class="dropdown-menu">
                <?php foreach ($item['children'] as $child): ?>
                  <li><a href="<?= e(url($child['url'])) ?>"><?= e($child['label']) ?></a></li>
                <?php endforeach; ?>
              </ul>
            <?php endif; ?>
          </li>
        <?php endforeach; ?>
      </ul>
    </nav>

    <div class="header-actions">
      <a class="btn btn-quote" href="#hrq">Request Quote</a>
    </div>

    <button id="menuToggle" class="menu-toggle" aria-label="Toggle Menu" aria-expanded="false">☰</button>
  </div>

  <div id="mobileDrawer" class="mobile-drawer" aria-label="Mobile Navigation">
    <ul class="mobile-nav-list">
      <?php foreach ($headerNav as $item): ?>
        <li>
          <a href="<?= e(url($item['url'])) ?>"><?= e($item['label']) ?></a>
          <?php if (!empty($item['children'])): ?>
            <ul class="mobile-sub">
              <?php foreach ($item['children'] as $child): ?>
                <li><a href="<?= e(url($child['url'])) ?>"><?= e($child['label']) ?></a></li>
              <?php endforeach; ?>
            </ul>
          <?php endif; ?>
        </li>
      <?php endforeach; ?>
      <li><a href="<?= e(url('/customer-cabinet')) ?>">Customer Cabinet</a></li>
    </ul>
    <a class="btn btn-primary" style="width:100%" href="#hrq">Request Quote</a>
  </div>
</header>
