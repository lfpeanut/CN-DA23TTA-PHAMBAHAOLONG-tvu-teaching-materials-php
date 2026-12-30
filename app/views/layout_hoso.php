<?php $f = flash(); ?><!doctype html>
<html lang="vi">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?> – <?= e(config('app_name')) ?></title>
<link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
</head>
<body class="solo">
<header class="solo-bar">
  <a class="brand" href="<?= e(url('home/index')) ?>"><img src="<?= e(asset('img/logo-tvu.png')) ?>" alt="TVU"><span>Kho tài liệu<small>Đại học Trà Vinh</small></span></a>
  <a class="btn ghost sm" href="<?= e(url('home/index')) ?>">Quay lại trang chủ</a>
</header>
<main class="solo-main">
  <?php if ($f): ?><div class="flash <?= e($f['type']) ?>"><?= e($f['msg']) ?></div><?php endif; ?>
  <?= $content ?>
</main>
<script src="<?= e(asset('js/app.js')) ?>"></script>
</body>
</html>