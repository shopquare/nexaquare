<!DOCTYPE html>
<html lang="en-US">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($errorTitle ?? 'Error', ENT_QUOTES, 'UTF-8') ?></title>
  <meta name="robots" content="noindex, nofollow">
  <link rel="stylesheet" href="<?= htmlspecialchars(asset('css/style.css'), ENT_QUOTES, 'UTF-8') ?>">
</head>
<body style="background:var(--bg-soft); min-height:100vh; display:flex; align-items:center; justify-content:center; padding:20px;">
  <div class="card" style="max-width:480px; text-align:center; padding:40px 28px;">
    <span class="eyebrow">Error <?= (int) ($errorCode ?? 404) ?></span>
    <h1><?= htmlspecialchars($errorTitle ?? 'Page Not Found', ENT_QUOTES, 'UTF-8') ?></h1>
    <p style="color:var(--muted);"><?= htmlspecialchars($errorMessage ?? '', ENT_QUOTES, 'UTF-8') ?></p>
    <a class="btn btn-primary" href="<?= htmlspecialchars(url('/'), ENT_QUOTES, 'UTF-8') ?>">Back to Home</a>
  </div>
</body>
</html>
