<?php
$v = fn(string $k) => $_SESSION['old'][$k] ?? ($tl[$k] ?? '');
?>
<div class="page-head"><div><h1><?= e($title) ?></h1></div>
  <a class="btn ghost" href="<?= e($id ? url('tailieu/show', ['id' => $id]) : url('tailieu/index')) ?>">← Quay lại</a></div>

<form class="card" method="post" action="<?= e(url('tailieu/save')) ?>" enctype="multipart/form-data">
  <?= Csrf::field() ?>
  <input type="hidden" name="ma_tai_lieu" value="<?= $id ? (int)$id : '' ?>">
  <div class="field"><label for="ten">Tên tài liệu *</label>
    <input id="ten" type="text" name="ten_tai_lieu" maxlength="255" required value="<?= e($v('ten_tai_lieu')) ?>"></div>
  <div class="grid2">
    <div class="field"><label for="tg">Tác giả *</label>
      <input id="tg" type="text" name="tac_gia" maxlength="255" required value="<?= e($v('tac_gia')) ?>"></div>
    <div class="field"><label for="loai">Loại tài liệu *</label>
      <select id="loai" name="loai_tai_lieu"><?php foreach (LOAI_TAI_LIEU as $k => $lbl): ?>
        <option value="<?= e($k) ?>"<?= $v('loai_tai_lieu') === $k ? ' selected' : '' ?>><?= e($lbl) ?></option><?php endforeach; ?></select></div>
  </div>
  <div class="grid2">
    <div class="field"><label for="dv">Khoa / Trường thành viên *</label>
      <select id="dv" name="ma_don_vi"><option value="">-- Chọn --</option><?php foreach ($donVi as $d): ?>
        <option value="<?= e($d['ma_don_vi']) ?>"<?= (string)$v('ma_don_vi') === (string)$d['ma_don_vi'] ? ' selected' : '' ?>><?= e($d['ten_don_vi']) ?></option><?php endforeach; ?></select></div>
    <div class="field"><label for="xg">Ký hiệu xếp giá <span class="muted">(nếu là sách giấy)</span></label>
      <input id="xg" type="text" name="ky_hieu_xep_gia" maxlength="50" value="<?= e($v('ky_hieu_xep_gia')) ?>"></div>
  </div>
  <div class="field"><label for="opac">Đường dẫn trên opac.tvu.edu.vn</label>
    <input id="opac" type="url" name="duong_dan_opac" maxlength="500" placeholder="https://opac.tvu.edu.vn/…" value="<?= e($v('duong_dan_opac')) ?>">
    <p class="muted small" style="margin:.3rem 0 0">Dán đường dẫn của đúng tài liệu này: tìm tài liệu trên opac.tvu.edu.vn, mở trang chi tiết rồi sao chép địa chỉ trên thanh địa chỉ của trình duyệt.</p></div>
  <div class="field"><label>Học phần mà tài liệu phục vụ *</label>
    <?php if ($khoaGv): ?><p class="hint" style="margin:0 0 .4rem">Chỉ hiện <strong><?= count($hocPhan) ?> học phần bạn được phân công</strong>.<?php
      if ($hpKhac): ?> Tài liệu này còn dùng cho học phần khác (<?= e(implode(', ', $hpKhac)) ?>), phần đó được giữ nguyên.<?php endif; ?></p><?php endif; ?>
    <?php if (!$hocPhan): ?><p class="hint">Chưa có học phần nào.</p><?php endif; ?>
    <?php $chuaCoKhoa = array_filter($hocPhan, fn($h) => $h['ma_don_vi'] === null); if ($chuaCoKhoa): ?>
      <p class="hint" style="margin:0 0 .4rem"><?= count($chuaCoKhoa) ?> học phần chưa gán khoa nên không hiện khi chọn khoa: <?= e(implode(', ', array_column($chuaCoKhoa, 'ma_hoc_phan'))) ?>. Hãy gán khoa ở Quản trị > Học phần.</p><?php endif; ?>
    <div class="combo">
    <input id="tim-hp" type="text" data-filter-checks="#hpbox" placeholder="Bấm để chọn môn, hoặc gõ mã / tên môn, ví dụ: 220236 hoặc thiet ke web" aria-label="Chọn môn theo mã hoặc tên" autocomplete="off">
    <div class="checks" id="hpbox" data-moi-trang="8" data-theo-khoa="#dv" data-da-chon="#hp-da-chon"><?php foreach ($hocPhan as $h): ?>
      <label data-dv="<?= e($h['ma_don_vi']) ?>"><input type="checkbox" name="hoc_phan[]" value="<?= e($h['ma_hoc_phan']) ?>"<?= in_array($h['ma_hoc_phan'], $hpSelected, true) ? ' checked' : '' ?>>
        <span><?= e($h['ma_hoc_phan']) ?> – <?= e($h['ten_hoc_phan']) ?></span></label><?php endforeach; ?></div></div>
    <div class="hint" id="hp-da-chon"></div></div>

  <p style="margin:0 0 .5rem"><strong>Tệp tài liệu *</strong> <span class="muted small"><?= $tep ? 'Đã có tệp đính kèm, chỉ chọn khi muốn thêm tệp.' : 'Chọn ít nhất 1 trong 2: slide bài giảng hoặc tệp nội dung. Riêng sách giấy thì không bắt buộc.' ?></span></p>
  <div class="grid2"<?= $tep ? '' : ' data-can-mot-tep' ?>>
    <div class="field"><label for="sl">Slide bài giảng</label>
      <input id="sl" type="file" name="slide" data-max="<?= (int)config('upload.max_bytes') ?>"></div>
    <div class="field"><label for="nd">Tệp nội dung</label>
      <input id="nd" type="file" name="noi_dung" data-max="<?= (int)config('upload.max_bytes') ?>"></div>
  </div>
  <p class="hint">Định dạng cho phép: <?= e(implode(', ', array_keys(config('upload.allowed')))) ?>; tối đa <?= e(fmt_size((int)config('upload.max_bytes'))) ?> mỗi tệp.</p>
  <button class="btn" type="submit">Lưu tài liệu</button>
</form>

<?php if ($tep): ?>
<div class="card"><h2>Tệp đang đính kèm</h2>
  <table>
  <?php foreach ($tep as $t): ?>
    <tr><td><span class="badge"><?= $t['loai_tep'] === 'slide' ? 'Slide' : 'Nội dung' ?></span></td><td><?= e($t['ten_tep']) ?></td>
      <td class="actions"><form class="inline" method="post" action="<?= e(url('tep/delete')) ?>" data-confirm="Xóa tệp này?">
        <?= Csrf::field() ?><input type="hidden" name="ma_tep" value="<?= (int)$t['ma_tep'] ?>"><button class="btn danger sm" type="submit">Xóa tệp</button></form></td></tr>
  <?php endforeach; ?></table>
</div>
<?php endif; ?>
