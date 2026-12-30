<?php $edit = !empty($row['ma_nguoi_dung']); $g = fn($k) => e($_SESSION['old'][$k] ?? ($row[$k] ?? '')); ?>
<div class="page-head"><div><h1><?= e($title) ?></h1></div><a class="btn ghost" href="<?= e(url('nguoidung/index')) ?>">← Quay lại</a></div>
<form class="card" method="post" action="<?= e(url('nguoidung/save')) ?>" style="max-width:640px" autocomplete="off">
  <?= Csrf::field() ?><input type="hidden" name="ma_nguoi_dung" value="<?= $edit ? (int)$row['ma_nguoi_dung'] : '' ?>">
  <div class="field"><label for="u">Tên đăng nhập *</label><input id="u" type="text" name="ten_dang_nhap" maxlength="50" required value="<?= $g('ten_dang_nhap') ?>"></div>
  <div class="field"><label for="h">Họ tên *</label><input id="h" type="text" name="ho_ten" maxlength="100" required value="<?= $g('ho_ten') ?>"></div>
  <div class="field"><label for="v">Vai trò *</label><select id="v" name="vai_tro">
    <?php $vt = $_SESSION['old']['vai_tro'] ?? ($row['vai_tro'] ?? ''); foreach (VAI_TRO as $k => $l): ?><option value="<?= e($k) ?>"<?= $vt === $k ? ' selected' : '' ?>><?= e($l) ?></option><?php endforeach; ?></select></div>
  <div class="field" id="gv-khoa"><label for="gv-dv">Khoa / Trường *</label><select id="gv-dv" name="ma_don_vi"><option value="">-- Chọn --</option>
    <?php $dvChon = (string)($_SESSION['old']['ma_don_vi'] ?? ($row['ma_don_vi'] ?? '')); foreach ($donVi as $d): ?><option value="<?= e($d['ma_don_vi']) ?>"<?= $dvChon === (string)$d['ma_don_vi'] ? ' selected' : '' ?>><?= e($d['ten_don_vi']) ?></option><?php endforeach; ?></select>
    <div style="margin-top:1rem"><strong>Môn được phân công</strong>
      <p class="hint" style="margin:.2rem 0 .5rem">Giảng viên chỉ thêm được tài liệu cho các môn tích ở đây. Danh sách chỉ hiện môn của khoa đã chọn.</p>
      <div class="combo">
      <input id="tim-hp" type="text" data-filter-checks="#hpbox" placeholder="Bấm để chọn môn, hoặc gõ mã / tên môn, ví dụ: 220236 hoặc thiet ke web" aria-label="Chọn môn theo mã hoặc tên" autocomplete="off">
      <div class="checks" id="hpbox" data-moi-trang="8" data-theo-khoa="#gv-dv" data-da-chon="#hp-da-chon"><?php foreach ($hocPhan as $h): ?>
        <label data-dv="<?= e($h['ma_don_vi']) ?>"><input type="checkbox" name="hoc_phan[]" value="<?= e($h['ma_hoc_phan']) ?>"<?= in_array($h['ma_hoc_phan'], $monChon, true) ? ' checked' : '' ?>>
          <span><?= e($h['ma_hoc_phan']) ?> – <?= e($h['ten_hoc_phan']) ?></span></label><?php endforeach; ?></div></div>
      <div class="hint" id="hp-da-chon"></div></div></div>
  <div class="field"><label for="p">Mật khẩu <?= $edit ? '<span class="muted">(để trống nếu không đổi)</span>' : '*' ?></label>
    <input id="p" type="password" name="mat_khau" autocomplete="new-password" <?= $edit ? '' : 'required' ?>><div class="hint">Tối thiểu 6 ký tự. Mật khẩu được băm trước khi lưu.</div></div>
  <button class="btn" type="submit">Lưu</button>
</form>
