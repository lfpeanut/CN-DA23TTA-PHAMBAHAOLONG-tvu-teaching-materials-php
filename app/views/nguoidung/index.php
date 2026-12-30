<div class="page-head"><div><h1>Quản lý tài khoản</h1></div><a class="btn" href="<?= e(url('nguoidung/create')) ?>">+ Thêm tài khoản</a></div>
<div class="card flush"><table>
  <tr><th>Tên đăng nhập</th><th>Họ tên</th><th>Vai trò</th><th>Khoa / Trường</th><th>Môn được phân công</th><th>Trạng thái</th><th></th></tr>
  <?php foreach ($rows as $r): ?>
  <tr><td><?= e($r['ten_dang_nhap']) ?></td><td><?= e($r['ho_ten']) ?></td><td><span class="badge"><?= e(VAI_TRO[$r['vai_tro']]) ?></span></td>
    <td><?php if ($r['ten_don_vi']): ?><?= e($r['ten_don_vi']) ?><?php elseif ($r['vai_tro'] === 'giang_vien'): ?><span class="badge warn">Chưa gán</span><?php endif; ?></td>
    <td class="small"><?php if ($r['mon']): ?><?= e($r['mon']) ?><?php elseif ($r['vai_tro'] === 'giang_vien'): ?><span class="badge warn">Chưa phân công</span><?php endif; ?></td>
    <td><span class="badge <?= $r['trang_thai'] === 'tam_dung' ? 'bad' : 'ok' ?>"><?= e(TRANG_THAI_TK[$r['trang_thai']]) ?></span></td>
    <td class="actions"><a class="btn ghost sm" href="<?= e(url('nguoidung/edit', ['id' => $r['ma_nguoi_dung']])) ?>">Sửa</a>
      <?php if ((int)$r['ma_nguoi_dung'] !== Auth::id()): $dung = $r['trang_thai'] === 'tam_dung'; ?>
      <form class="inline" method="post" action="<?= e(url('nguoidung/trangthai')) ?>"<?= $dung ? '' : ' data-confirm="Tạm dừng tài khoản này? Người dùng sẽ không đăng nhập được cho tới khi bạn mở lại."' ?>><?= Csrf::field() ?>
        <input type="hidden" name="ma_nguoi_dung" value="<?= (int)$r['ma_nguoi_dung'] ?>"><input type="hidden" name="trang_thai" value="<?= $dung ? 'hoat_dong' : 'tam_dung' ?>">
        <button class="btn ghost sm" type="submit"><?= $dung ? 'Mở lại' : 'Tạm dừng' ?></button></form>
      <form class="inline" method="post" action="<?= e(url('nguoidung/delete')) ?>" data-confirm="Xóa tài khoản này?"><?= Csrf::field() ?>
        <input type="hidden" name="ma_nguoi_dung" value="<?= (int)$r['ma_nguoi_dung'] ?>"><button class="btn danger sm" type="submit">Xóa</button></form><?php endif; ?></td></tr>
  <?php endforeach; ?>
</table></div>
