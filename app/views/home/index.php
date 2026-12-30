<?php $lamQuanTri = Auth::is('quan_tri'); ?>
<section class="hero">
  <div class="hero-text">
    <span class="hero-tag">Tài liệu TVU - TVU Document</span>
    <h1>Kho tài liệu giảng dạy<br>Đại học Trà Vinh</h1>
    <p class="hero-desc">Nơi tập hợp sách, giáo trình điện tử và slide bài giảng theo từng học phần, phục vụ giảng dạy và học tập tại Đại học Trà Vinh.</p>
    <p class="hero-quick"><b>Tìm nhanh:</b>
      <?php foreach (LOAI_TAI_LIEU as $k => $v): if ($k === 'tep_noi_dung') continue; /* không gợi ý tìm theo tệp */ ?>
      <a href="<?= e(url('tailieu/index', ['loai' => $k])) ?>"><?= e($v) ?></a>
      <?php endforeach; ?>
    </p>
  </div>
  <img class="hero-img" src="<?= e(asset('img/cong-truong-tvu.png')) ?>" alt="Cổng Trường Đại học Trà Vinh">
</section>

<div class="home-cols">
  <aside class="doc-list" id="doc-list">
    <div class="dl-head">
      <div>
        <h2>Danh sách tài liệu</h2>
        <p>Tra cứu theo tên tài liệu, mã hoặc tên học phần</p>
      </div>
      <button type="button" class="dl-toggle" aria-expanded="true" aria-controls="dl-body" aria-label="Thu gọn hoặc mở danh sách"></button>
    </div>
    <div id="dl-body">
      <div class="dl-filter">
        <input type="text" id="dl-q" placeholder="Tìm tên, mã môn, tên môn..." aria-label="Tìm trong danh sách tài liệu" autocomplete="off">
        <span class="dl-label">Lọc nhanh</span>
        <div class="dl-chips">
          <button type="button" data-loai="" aria-pressed="true">Tất cả</button>
          <?php foreach (LOAI_TAI_LIEU as $k => $v): if ($k === 'tep_noi_dung') continue; ?>
          <button type="button" data-loai="<?= e($k) ?>" aria-pressed="false"><?= e($v) ?></button>
          <?php endforeach; ?>
        </div>
      </div>
      <p class="dl-count">Kết quả phù hợp <b id="dl-count" aria-live="polite"><?= count($dsTen) ?></b></p>
      <ul>
        <?php foreach ($dsTen as $t): ?>
        <li data-loai="<?= e($t['loai_tai_lieu']) ?>" data-tim="<?= e(implode("\n", [$t['ten_tai_lieu'], $t['hoc_phan'], $t['tac_gia'], $t['ky_hieu_xep_gia']])) ?>"><a href="<?= e(url('tailieu/show', ['id' => $t['ma_tai_lieu']])) ?>"><?= e($t['ten_tai_lieu']) ?><small><?= e($t['hoc_phan']) ?></small></a></li>
        <?php endforeach; ?>
      </ul>
      <!-- Khi gõ từ khóa hoặc chọn loại, app.js đổi liên kết này thành danh sách đúng các tài liệu đang tìm -->
      <a class="dl-all" id="dl-all" href="<?= e(url('tailieu/index')) ?>" data-tong="<?= (int)$counts['tai_lieu'] ?>">Xem tất cả <?= $counts['tai_lieu'] ?> tài liệu</a>
    </div>
  </aside>

  <section class="card flush">
    <div class="card-head"><h2>Mới thêm</h2><a class="small" href="<?= e(url('tailieu/index')) ?>">Xem tất cả</a></div>
    <ul class="rows">
      <?php foreach ($moi as $r): ?>
      <li>
        <span class="r-main"><a class="t-title" href="<?= e(url('tailieu/show', ['id' => $r['ma_tai_lieu']])) ?>"><?= e($r['ten_tai_lieu']) ?></a>
          <span class="t-sub"><?= e($r['tac_gia']) ?></span></span>
        <span class="badge"><?= e(LOAI_TAI_LIEU[$r['loai_tai_lieu']]) ?></span>
      </li>
      <?php endforeach; ?>
      <?php if (!$moi): ?><li class="empty">Chưa có tài liệu nào.</li><?php endif; ?>
    </ul>
  </section>
</div>

<div class="stats">
  <a class="stat" href="<?= e(url('tailieu/index')) ?>"><b><?= $counts['tai_lieu'] ?></b>Tài liệu</a>
  <a class="stat" href="<?= e(url('thongke/index')) ?>"><b><?= $counts['hoc_phan'] ?></b>Học phần</a>
  <div class="stat"><b><?= $counts['nganh'] ?></b>Ngành</div>
  <?php if ($lamQuanTri): ?>
    <a class="stat <?= $counts['cho_duyet'] ? 'alert' : '' ?>" href="<?= e(url('dexuat/index')) ?>"><b><?= $counts['cho_duyet'] ?></b>Đề xuất chờ duyệt</a>
  <?php endif; ?>
</div>
