<div class="page-head"><h1>Xuất danh sách theo chương trình đào tạo</h1></div>
<?php
$selDv = $ctdt ? Db::val('SELECT ma_don_vi FROM nganh WHERE ma_nganh = ?', [(int)$ctdt['ma_nganh']]) : '';
$nhom = [];
foreach ($list as $c) { $nhom[$c['he_dao_tao']][] = $c; }
?>
<form class="card toolbar" method="get" action="index.php" id="form-xuat">
  <input type="hidden" name="r" value="xuat/index">
  <div class="row-x">
    <select id="x-dv" aria-label="Khoa / Trường"><option value="">Tất cả khoa / trường</option>
      <?php foreach ($donVi as $d): ?><option value="<?= e($d['ma_don_vi']) ?>"<?= (string)$selDv === (string)$d['ma_don_vi'] ? ' selected' : '' ?>><?= e($d['ten_don_vi']) ?></option><?php endforeach; ?></select>
    <select id="x-nganh" aria-label="Ngành"><option value="">Tất cả ngành</option>
      <?php foreach ($nganh as $n): ?><option value="<?= e($n['ma_nganh']) ?>" data-dv="<?= (int)$n['ma_don_vi'] ?>"<?= $ctdt && (int)$ctdt['ma_nganh'] === (int)$n['ma_nganh'] ? ' selected' : '' ?>><?= e($n['ten_nganh']) ?></option><?php endforeach; ?></select>
    <select id="x-ctdt" name="ctdt" aria-label="Chương trình đào tạo" required><option value="">Chọn chương trình đào tạo</option>
      <?php foreach (HE_DAO_TAO as $maHe => $tenHe): if (empty($nhom[$maHe])) continue; ?>
        <optgroup label="<?= e($tenHe) ?>">
        <?php foreach ($nhom[$maHe] as $c): ?><option value="<?= e($c['ma_ctdt']) ?>" data-nganh="<?= (int)$c['ma_nganh'] ?>" data-dv="<?= (int)$c['ma_don_vi'] ?>"<?= $ctdt && (int)$ctdt['ma_ctdt'] === (int)$c['ma_ctdt'] ? ' selected' : '' ?>><?= e($c['ten_ctdt']) ?></option><?php endforeach; ?>
        </optgroup>
      <?php endforeach; ?></select>
    <button class="btn" type="submit">Xem danh sách</button>
  </div>
</form>
<?php if ($ctdt): ?>
<div class="page-head">
  <h2><?= e($ctdt['ten_ctdt']) ?> <span class="muted small">Ngành <?= e($ctdt['ten_nganh']) ?> · <?= e(he_dao_tao_ten($ctdt['he_dao_tao'])) ?></span></h2>  <div class="no-print">
    <a class="btn" href="<?= e(url('xuat/csv', ['ctdt' => $ctdt['ma_ctdt']])) ?>">Tải CSV</a>
    <button class="btn ghost" type="button" onclick="window.print()">In</button>
  </div>
</div>
<div class="card flush">
  <table>
    <tr><th>STT</th><th>Mã HP</th><th>Học phần</th><th class="num">TC</th><th>Tên tài liệu</th><th>Tác giả</th><th>Loại</th><th>Xếp giá</th></tr>
    <?php foreach ($rows as $i => $r): ?>
    <tr>
      <td><?= $i + 1 ?></td><td><?= e($r['ma_hoc_phan']) ?></td><td><?= e($r['ten_hoc_phan']) ?></td><td class="num"><?= e(fmt_tc($r['so_tin_chi'])) ?></td>
      <?php if ($r['ten_tai_lieu'] === null): ?><td colspan="4" class="muted"><em>(chưa có tài liệu)</em></td>
      <?php else: ?><td><?= e($r['ten_tai_lieu']) ?></td><td><?= e($r['tac_gia']) ?></td><td><?= e(LOAI_TAI_LIEU[$r['loai_tai_lieu']]) ?></td><td><?= e($r['ky_hieu_xep_gia'] ?? '') ?></td><?php endif; ?>
    </tr>
    <?php endforeach; ?>
    <?php if (!$rows): ?><tr><td colspan="8" class="muted">Chương trình này chưa có học phần.</td></tr><?php endif; ?>
  </table>
</div>
<?php endif; ?>
