<div class="page-head"><h1>Đề xuất mua sách</h1></div>

<form class="card" method="post" action="<?= e(url('dexuat/save')) ?>">
  <h2>Gửi đề xuất mới</h2>
  <?= Csrf::field() ?>
  <div class="grid2">
    <div class="field"><label for="tim-hp">Học phần liên quan * <span class="muted">(chọn được nhiều)</span></label>
      <div class="combo">
      <input id="tim-hp" type="text" data-filter-checks="#hpbox" placeholder="Bấm để chọn, hoặc gõ mã / tên môn" autocomplete="off">
      <div class="checks" id="hpbox" data-moi-trang="8" data-da-chon="#hp-da-chon"><?php foreach ($hocPhan as $h): ?>
        <label><input type="checkbox" name="hoc_phan[]" value="<?= e($h['ma_hoc_phan']) ?>"<?= in_array($h['ma_hoc_phan'], $hpChon, true) ? ' checked' : '' ?>>
          <span><?= e($h['ma_hoc_phan']) ?> – <?= e($h['ten_hoc_phan']) ?></span></label><?php endforeach; ?></div></div>
      <div class="hint" id="hp-da-chon"></div></div>
    <div class="field"><label for="ts">Tên sách *</label><input id="ts" type="text" name="ten_sach" maxlength="255" required value="<?= old('ten_sach') ?>"></div>
  </div>
  <div class="field"><label for="tg">Tác giả *</label><input id="tg" type="text" name="tac_gia" maxlength="255" required value="<?= old('tac_gia') ?>"></div>
  <div class="field"><label for="ly">Lý do đề xuất *</label><textarea id="ly" name="ly_do" maxlength="2000" required><?= old('ly_do') ?></textarea></div>
  <button class="btn" type="submit">Gửi đề xuất</button>
</form>

<div class="card flush">
  <div style="padding:1rem 1.25rem 0"><h2><?= Auth::is('quan_tri') ? 'Tất cả đề xuất' : 'Đề xuất của tôi' ?></h2></div>
  <table>
    <tr><th>Ngày</th><?php if (Auth::is('quan_tri')): ?><th>Người đề xuất</th><?php endif; ?><th>Học phần</th><th>Sách</th><th>Lý do</th><th>Trạng thái</th><th></th></tr>
    <?php foreach ($rows as $r):
        $cls = ['cho_duyet' => 'warn', 'chap_nhan' => 'ok', 'tu_choi' => 'bad'][$r['trang_thai']]; ?>
    <tr>
      <td class="small"><?= e(date('d/m/Y', strtotime($r['ngay_de_xuat']))) ?></td>
      <?php if (Auth::is('quan_tri')): ?><td><?= e($r['ho_ten']) ?></td><?php endif; ?>
      <td class="small"><?= nl2br(e($r['hoc_phan'])) ?></td>
      <td><strong><?= e($r['ten_sach']) ?></strong><br><span class="small muted"><?= e($r['tac_gia']) ?></span></td>
      <td style="max-width:260px"><?= nl2br(e($r['ly_do'])) ?></td>
      <td><span class="badge <?= $cls ?>"><?= e(TRANG_THAI[$r['trang_thai']]) ?></span></td>
      <td class="actions">
        <?php if (Auth::is('quan_tri')): ?>
          <?php foreach (['chap_nhan' => 'Chấp nhận', 'tu_choi' => 'Từ chối'] as $st => $lbl): if ($r['trang_thai'] !== $st): ?>
          <form class="inline" method="post" action="<?= e(url('dexuat/duyet')) ?>"><?= Csrf::field() ?>
            <input type="hidden" name="ma_de_xuat" value="<?= (int)$r['ma_de_xuat'] ?>"><input type="hidden" name="trang_thai" value="<?= $st ?>">
            <button class="btn <?= $st === 'tu_choi' ? 'danger' : 'ghost' ?> sm" type="submit"><?= $lbl ?></button></form>
          <?php endif; endforeach; ?>
        <?php endif; ?>
        <?php if (Auth::is('quan_tri') || $r['trang_thai'] === 'cho_duyet'): ?>
          <form class="inline" method="post" action="<?= e(url('dexuat/delete')) ?>" data-confirm="Xóa đề xuất này?"><?= Csrf::field() ?>
            <input type="hidden" name="ma_de_xuat" value="<?= (int)$r['ma_de_xuat'] ?>"><button class="btn danger sm" type="submit">Xóa</button></form>
        <?php endif; ?>
      </td>
    </tr>
    <?php endforeach; ?>
    <?php if (!$rows): ?><tr><td colspan="7" class="muted">Chưa có đề xuất nào.</td></tr><?php endif; ?>
  </table>
</div>
