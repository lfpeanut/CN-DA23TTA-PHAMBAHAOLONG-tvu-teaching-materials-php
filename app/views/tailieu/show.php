<?php
$u      = safe_url($tl['duong_dan_opac']);
$quyen  = PhanQuyen::duocSua((int)$tl['ma_tai_lieu']);
$xoaDuoc = PhanQuyen::duocXoa((int)$tl['ma_tai_lieu']);
$host   = $u ? (string)parse_url($u, PHP_URL_HOST) : '';
?>
<nav class="crumb no-print"><a href="<?= e(url('tailieu/index')) ?>">Tìm kiếm tài liệu</a><span>›</span><?= e($tl['ten_tai_lieu']) ?></nav>

<section class="doc-hero">
  <!-- Nút 3 chấm ở góc phải trên: bấm vào mở menu nhỏ (xử lý trong public/js/app.js) -->
  <div class="more no-print">
    <button class="more-btn" type="button" aria-label="Tùy chọn khác" aria-haspopup="true" aria-expanded="false" data-more>&#8942;</button>
    <div class="more-menu" role="menu" hidden>
      <button type="button" role="menuitem" data-open-dialog="dlg-bao-loi">&#9888; Báo tài liệu lỗi</button>
    </div>
  </div>
  <div class="doc-main">
    <span class="badge"><?= e(LOAI_TAI_LIEU[$tl['loai_tai_lieu']]) ?></span>
    <h1><?= e($tl['ten_tai_lieu']) ?></h1>
    <p class="doc-author">Tác giả: <strong><?= e($tl['tac_gia']) ?></strong></p>
    <div class="doc-hp">
      <?php foreach ($hocPhan as $h): ?>
        <a class="chip-hp" href="<?= e(url('tailieu/index', ['hp' => $h['ma_hoc_phan']])) ?>" title="Xem các tài liệu của học phần này"><?= e($h['ma_hoc_phan']) ?> · <?= e($h['ten_hoc_phan']) ?></a>
      <?php endforeach; ?>
      <?php if (!$hocPhan): ?><span class="muted small">Chưa gắn học phần</span><?php endif; ?>
    </div>
  </div>
  <div class="doc-cta">
    <?php if ($u): ?>
      <a class="btn big" href="<?= e($u) ?>" target="_blank" rel="noopener noreferrer">Xem tài liệu gốc ↗</a>
      <p class="small muted"><?= e($host) ?></p>
    <?php else: ?>
      <div class="cta-empty">
        <strong>Chưa có đường dẫn OPAC</strong>
        <?php if ($quyen): ?><a class="btn ghost sm" href="<?= e(url('tailieu/edit', ['id' => $tl['ma_tai_lieu']])) ?>">Thêm đường dẫn</a><?php endif; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<div class="doc-cols">
  <div>
    <div class="card">
      <div class="info-grid">
        <div class="info"><span class="lbl">Khoa / Trường quản lý</span><span class="val"><?= e($tl['ten_don_vi']) ?></span></div>
        <div class="info"><span class="lbl">Ký hiệu xếp giá</span>
          <?php if ($tl['ky_hieu_xep_gia']): ?><span class="val shelf"><?= e($tl['ky_hieu_xep_gia']) ?></span>
          <?php else: ?><span class="val muted">Không có</span><?php endif; ?></div>
        <div class="info" style="grid-column:1/-1"><span class="lbl">Thuộc ngành</span><span class="val">
          <?php foreach ($hocPhan as $h): ?><span class="mon-dong"><?= count($hocPhan) > 1 ? e($h['ten_hoc_phan']) : '' ?><?= nhan_mon($nganhMon[$h['ma_hoc_phan']] ?? []) ?></span><?php endforeach; ?></span></div>
      </div>
    </div>

    <?php if ($tep): ?>
    <div class="card">
      <h2>Tệp đính kèm</h2>
      <ul class="files">
      <?php foreach ($tep as $t): $ext = strtoupper(pathinfo($t['ten_tep'], PATHINFO_EXTENSION)) ?: 'TỆP'; ?>
        <li>
          <span class="ext"><?= e($ext) ?></span>
          <span class="fname"><?= e($t['ten_tep']) ?><span class="t-sub"><?= $t['loai_tep'] === 'slide' ? 'Slide bài giảng' : 'Tệp nội dung' ?></span></span>
          <a class="btn ghost sm" href="<?= e(url('tep/download', ['id' => $t['ma_tep']])) ?>">Tải xuống</a>
        </li>
      <?php endforeach; ?>
      </ul>
    </div>
    <?php endif; ?>
  </div>

  <aside>
    <?php if ($lienQuan): ?>
    <div class="card">
      <h2>Cùng học phần</h2>
      <ul class="related">
      <?php foreach ($lienQuan as $r): ?>
        <li><a class="t-title" href="<?= e(url('tailieu/show', ['id' => $r['ma_tai_lieu']])) ?>"><?= e($r['ten_tai_lieu']) ?></a>
          <span class="t-sub"><?= e($r['tac_gia']) ?></span></li>
      <?php endforeach; ?>
      </ul>
    </div>
    <?php endif; ?>
    <?php if ($quyen): ?>
    <div class="side-actions no-print">
      <a class="btn ghost" href="<?= e(url('tailieu/edit', ['id' => $tl['ma_tai_lieu']])) ?>">Sửa</a>
      <?php if ($xoaDuoc): ?><form class="inline" method="post" action="<?= e(url('tailieu/delete')) ?>" data-confirm="Xóa tài liệu này cùng các tệp đính kèm?">
        <?= Csrf::field() ?><input type="hidden" name="ma_tai_lieu" value="<?= (int)$tl['ma_tai_lieu'] ?>">
        <button class="btn danger" type="submit">Xóa</button></form><?php endif; ?>
    </div>
    <?php endif; ?>
  </aside>
</div>

<!-- Hộp thoại báo lỗi: dùng thẻ <dialog> có sẵn của HTML, JS chỉ cần gọi showModal() để mở -->
<dialog id="dlg-bao-loi" class="dlg">
  <form method="post" action="<?= e(url('baoloi/gui')) ?>">
    <?= Csrf::field() ?>
    <input type="hidden" name="ma_tai_lieu" value="<?= (int)$tl['ma_tai_lieu'] ?>">
    <h2>Báo tài liệu lỗi</h2>
    <p class="small muted">Tài liệu: <strong><?= e($tl['ten_tai_lieu']) ?></strong></p>
    <div class="field">
      <label>Bạn gặp lỗi gì? *</label>
      <?php foreach (LOAI_LOI as $k => $v):
          // Ẩn lựa chọn không áp dụng: không có link OPAC thì không báo "link hỏng", không có tệp thì không báo "tệp lỗi"
          if (($k === 'link_opac' && !$u) || ($k === 'tep_loi' && !$tep)) continue; ?>
        <label class="opt"><input type="radio" name="loai_loi" value="<?= e($k) ?>" required> <?= e($v) ?></label>
      <?php endforeach; ?>
    </div>
    <div class="field">
      <label for="bl-mota">Mô tả thêm <span class="muted small">(bắt buộc nếu chọn "Lỗi khác")</span></label>
      <textarea id="bl-mota" name="mo_ta" maxlength="1000" placeholder="Ví dụ: bấm vào link thì báo trang không tồn tại"></textarea>
    </div>
    <div class="dlg-actions">
      <button class="btn ghost" type="button" data-close-dialog>Hủy</button>
      <button class="btn" type="submit">Gửi báo lỗi</button>
    </div>
  </form>
</dialog>
