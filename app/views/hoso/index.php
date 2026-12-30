<?php $o = $_SESSION['old'] ?? []; $v = fn(string $k) => $o[$k] ?? ($tk[$k] ?? ''); ?>
<div class="solo-head">
  <?= avatar_html(['anh' => $tk['anh_dai_dien'], 'ho_ten' => $tk['ho_ten']], 'lg') ?>
  <div>
    <h1><?= e($tk['ho_ten']) ?></h1>
    <span class="badge"><?= e(VAI_TRO[$tk['vai_tro']] ?? '') ?></span>
    <?php if (Auth::is('giang_vien') && $khoa = PhanQuyen::khoa()): ?><span class="badge"><?= e($khoa['ten_don_vi']) ?></span><?php endif; ?>
  </div>
</div>

<form class="card" method="post" action="<?= e(url('hoso/capnhat')) ?>" enctype="multipart/form-data">
  <?= Csrf::field() ?>
  <h2>Thông tin cá nhân</h2>

  <div class="grid-2">
    <div class="field"><label>Tên đăng nhập</label>
      <input type="text" value="<?= e($tk['ten_dang_nhap']) ?>" disabled>
      <p class="hint">Dùng để đăng nhập và khôi phục tài khoản, không đổi được.</p></div>
    <div class="field"><label>Vai trò</label>
      <input type="text" value="<?= e(VAI_TRO[$tk['vai_tro']] ?? '') ?>" disabled>
      <p class="hint">Do quản trị viên cấp.</p></div>
  </div>

  <div class="field"><label for="hoten">Họ tên *</label>
    <input id="hoten" type="text" name="ho_ten" maxlength="100" required value="<?= e($v('ho_ten')) ?>"></div>

  <div class="grid-2">
    <div class="field"><label for="gt">Giới tính</label>
      <select id="gt" name="gioi_tinh">
        <option value="">Chưa chọn</option>
        <?php foreach ($gioiTinh as $k => $t): ?>
          <option value="<?= e($k) ?>"<?= $v('gioi_tinh') === $k ? ' selected' : '' ?>><?= e($t) ?></option>
        <?php endforeach; ?>
      </select></div>
    <div class="field"><label for="ns">Ngày sinh</label>
      <input id="ns" type="date" name="ngay_sinh" max="<?= e(date('Y-m-d')) ?>" value="<?= e($v('ngay_sinh')) ?>"></div>
  </div>

  <div class="grid-2">
    <div class="field"><label for="em">Email</label>
      <input id="em" type="email" name="email" maxlength="100" value="<?= e($v('email')) ?>"></div>
    <div class="field"><label for="sdt">Số điện thoại</label>
      <input id="sdt" type="tel" name="so_dien_thoai" maxlength="15" value="<?= e($v('so_dien_thoai')) ?>"></div>
  </div>

  <div class="field"><label for="anh">Ảnh đại diện</label>
    <input id="anh" type="file" name="anh" accept="image/jpeg,image/png,image/webp">
    <p class="hint">JPG, PNG hoặc WEBP, tối đa 2 MB.</p>
    <?php if ($tk['anh_dai_dien']): ?>
      <label class="check"><input type="checkbox" name="xoa_anh" value="1"> Xóa ảnh hiện tại</label>
    <?php endif; ?>
  </div>

  <button class="btn" type="submit">Lưu thay đổi</button>
</form>

<form class="card" method="post" action="<?= e(url('hoso/doimatkhau')) ?>" autocomplete="off">
  <?= Csrf::field() ?>
  <h2>Đổi mật khẩu</h2>
  <div class="field"><label for="mk0">Mật khẩu hiện tại</label>
    <input id="mk0" type="password" name="mat_khau_cu" required autocomplete="current-password"></div>
  <div class="grid-2">
    <div class="field"><label for="mk1">Mật khẩu mới</label>
      <input id="mk1" type="password" name="mat_khau_moi" minlength="6" required autocomplete="new-password">
      <p class="hint">Tối thiểu 6 ký tự.</p></div>
    <div class="field"><label for="mk2">Nhập lại mật khẩu mới</label>
      <input id="mk2" type="password" name="nhap_lai" minlength="6" required autocomplete="new-password"></div>
  </div>
  <button class="btn" type="submit">Đổi mật khẩu</button>
</form>