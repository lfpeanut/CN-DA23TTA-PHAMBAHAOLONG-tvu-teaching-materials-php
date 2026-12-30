<h1>Đăng nhập</h1>
<p class="sub">Website quản lý kho tài liệu giảng dạy<br>Đại học Trà Vinh</p>
<form method="post" action="<?= e(url('auth/login')) ?>" autocomplete="off">
  <?= Csrf::field() ?>
  <div class="field"><label for="u">Tên đăng nhập</label>
    <input id="u" type="text" name="ten_dang_nhap" value="<?= old('ten_dang_nhap') ?>" required autofocus></div>
  <div class="field"><label for="p">Mật khẩu</label>
    <input id="p" type="password" name="mat_khau" required></div>
  <button class="btn" style="width:100%" type="submit">Đăng nhập</button>
</form>
