<div class="page-head">
  <h1>Báo tài liệu lỗi</h1>
  <!-- Bộ lọc theo trạng thái: mỗi mục là một đường link có tham số tt -->
  <nav class="tabs">
    <?php foreach (['moi' => 'Chưa xử lý', 'da_xu_ly' => 'Đã xử lý', '' => 'Tất cả'] as $k => $v): ?>
      <a href="<?= e(url('baoloi/index', ['tt' => $k])) ?>"<?= $tt === $k ? ' class="active"' : '' ?>><?= e($v) ?></a>
    <?php endforeach; ?>
  </nav>
</div>

<div class="card flush">
  <table>
    <tr><th>Ngày báo</th><th>Tài liệu</th><th>Loại lỗi</th><th>Mô tả</th><th>Người báo</th><th>Trạng thái</th><th></th></tr>
    <?php foreach ($rows as $r): $moi = $r['trang_thai'] === 'moi'; ?>
    <tr>
      <td class="small"><?= e(date('d/m/Y H:i', strtotime($r['ngay_bao']))) ?></td>
      <td><a class="t-title" href="<?= e(url('tailieu/show', ['id' => $r['ma_tai_lieu']])) ?>"><?= e($r['ten_tai_lieu']) ?></a></td>
      <td><?= e(LOAI_LOI[$r['loai_loi']]) ?></td>
      <td style="max-width:260px"><?= $r['mo_ta'] ? nl2br(e($r['mo_ta'])) : '<span class="muted">—</span>' ?></td>
      <td><?= e($r['ho_ten']) ?><span class="t-sub"><?= e(VAI_TRO[$r['vai_tro']]) ?></span></td>
      <td><span class="badge <?= $moi ? 'warn' : 'ok' ?>"><?= e(TRANG_THAI_LOI[$r['trang_thai']]) ?></span>
        <?php if (!$moi && $r['ngay_xu_ly']): ?><span class="t-sub"><?= e(date('d/m/Y', strtotime($r['ngay_xu_ly']))) ?></span><?php endif; ?></td>
      <td class="actions">
        <a class="btn ghost sm" href="<?= e(url('tailieu/edit', ['id' => $r['ma_tai_lieu']])) ?>">Sửa tài liệu</a>
        <form class="inline" method="post" action="<?= e(url('baoloi/xuly')) ?>"><?= Csrf::field() ?>
          <input type="hidden" name="ma_bao_loi" value="<?= (int)$r['ma_bao_loi'] ?>">
          <input type="hidden" name="tt" value="<?= e($tt) ?>">
          <input type="hidden" name="trang_thai" value="<?= $moi ? 'da_xu_ly' : 'moi' ?>">
          <button class="btn <?= $moi ? '' : 'ghost' ?> sm" type="submit"><?= $moi ? 'Đã xử lý' : 'Mở lại' ?></button></form>
        <form class="inline" method="post" action="<?= e(url('baoloi/delete')) ?>" data-confirm="Xóa báo lỗi này?"><?= Csrf::field() ?>
          <input type="hidden" name="ma_bao_loi" value="<?= (int)$r['ma_bao_loi'] ?>">
          <input type="hidden" name="tt" value="<?= e($tt) ?>">
          <button class="btn danger sm" type="submit">Xóa</button></form>
      </td>
    </tr>
    <?php endforeach; ?>
    <?php if (!$rows): ?><tr><td colspan="7" class="muted">Không có báo lỗi nào.</td></tr><?php endif; ?>
  </table>
</div>
