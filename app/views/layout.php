<?php
$route = (string)($_GET['r'] ?? 'home/index');
$cur = explode('/', $route)[0];
$ent = $_GET['e'] ?? '';
function nav_item(string $label, string $route, bool $active): string {
    return '<a href="' . e(url(...(array)$route)) . '"' . ($active ? ' class="active"' : '') . '>' . e($label) . '</a>';
}
$f = flash();
?><!doctype html>
<html lang="vi">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?> – <?= e(config('app_name')) ?></title>
<link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>?v=<?= filemtime(ROOT . '/public/css/style.css') ?>">
</head>
<body>
<div class="app">
  <?php
  $laQuanLy  = $route === 'tailieu/create' || in_array($cur, ['xuat', 'dexuat'], true);        // đang ở trang thuộc nhóm "Quản lý"?
  $laQuanTri = in_array($cur, ['danhmuc', 'nguoidung', 'baoloi'], true);                       // đang ở trang thuộc nhóm "Quản trị"?
  ?>
  <header class="topbar">
    <a class="brand" href="<?= e(url('home/index')) ?>"><img src="<?= e(asset('img/logo-tvu.png')) ?>" alt="TVU"><span>Kho tài liệu<small>Đại học Trà Vinh</small></span></a>
    <nav class="nav" aria-label="Menu chính">
      <?= nav_item('Trang chủ', 'home/index', $cur === 'home') ?>
      <?= nav_item('Thống kê theo môn', 'thongke/index', $cur === 'thongke') ?>
      <?php if (Auth::is('quan_tri', 'giang_vien')): ?>
      <div class="nav-drop">
        <button type="button" class="nav-btn<?= $laQuanLy ? ' active' : '' ?>" data-more aria-expanded="false">Quản lý</button>
        <div class="more-menu nav-menu" hidden>
          <?= nav_item('Thêm tài liệu', 'tailieu/create', $route === 'tailieu/create') ?>
          <?= nav_item('Xuất danh sách theo CTĐT', 'xuat/index', $cur === 'xuat') ?>
          <?= nav_item('Đề xuất mua sách', 'dexuat/index', $cur === 'dexuat') ?>
        </div>
      </div>
      <?php endif; ?>
      <?php if (Auth::is('quan_tri')): $soLoi = BaoLoi::demMoi(); ?>
      <div class="nav-drop">
        <button type="button" class="nav-btn<?= $laQuanTri ? ' active' : '' ?>" data-more aria-expanded="false">Quản trị<?php if ($soLoi): ?> <span class="nav-count"><?= $soLoi ?></span><?php endif; ?></button>
        <div class="more-menu nav-menu" hidden>
          <?php foreach (['donvi' => 'Khoa / Trường', 'nganh' => 'Ngành đào tạo', 'hocphan' => 'Học phần', 'ctdt' => 'Chương trình đào tạo'] as $k => $ten): ?>
          <a href="<?= e(url('danhmuc/index', ['e' => $k])) ?>"<?= $cur === 'danhmuc' && $ent === $k ? ' class="active"' : '' ?>><?= e($ten) ?></a>
          <?php endforeach; ?>
          <?= nav_item('Tài khoản', 'nguoidung/index', $cur === 'nguoidung') ?>
          <a href="<?= e(url('baoloi/index')) ?>"<?= $cur === 'baoloi' ? ' class="active"' : '' ?>>Báo tài liệu lỗi<?php if ($soLoi): ?> <span class="nav-count"><?= $soLoi ?></span><?php endif; ?></a>
        </div>
      </div>
      <?php endif; ?>
    </nav>
    <form class="top-search" method="get" action="index.php" role="search">
      <input type="hidden" name="r" value="tailieu/index">
      <input type="text" name="q" placeholder="Tìm tài liệu, tác giả..." aria-label="Tìm kiếm tài liệu">
      <button type="submit" aria-label="Tìm kiếm" title="Tìm kiếm"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M16.5 16.5L21 21"/></svg></button>
    </form>
    <div class="who">
      <a class="who-name" href="<?= e(url('hoso/index')) ?>" title="Xem và sửa thông tin cá nhân"><?= avatar_html(Auth::user(), 'sm') ?><strong><?= e(Auth::user()['ho_ten']) ?></strong></a>
      <form method="post" action="<?= e(url('auth/logout')) ?>"><?= Csrf::field() ?><button class="btn ghost sm" type="submit">Đăng xuất</button></form>
    </div>
  </header>
  <main class="content">
    <?php if ($f): ?><div class="flash <?= e($f['type']) ?>"><?= e($f['msg']) ?></div><?php endif; ?>
    <?= $content ?>
  </main>
</div>
<script src="<?= e(asset('js/app.js')) ?>?v=<?= filemtime(ROOT . '/public/js/app.js') ?>"></script>
</body>
</html>
