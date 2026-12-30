<div class="page-head">
  <h1>Tài liệu</h1>
  <?php if (Auth::is('quan_tri', 'giang_vien')): ?><a class="btn" href="<?= e(url('tailieu/create')) ?>">+ Thêm tài liệu</a><?php endif; ?>
</div>

<?php $coLoc = array_filter($f, fn($v) => $v !== ''); ?>
<form class="card toolbar" method="get" action="index.php" id="form-loc">
  <input type="hidden" name="r" value="tailieu/index">
  <div class="row-q">
    <input id="q" type="text" name="q" value="<?= e($f['q']) ?>" placeholder="Tên tài liệu, tác giả, mã môn, tên môn hoặc ký hiệu xếp giá" aria-label="Từ khóa">
    <button class="btn" type="submit">Tìm</button>
  </div>
  <div class="row-f">
    <select id="dv" name="dv" aria-label="Khoa / Trường"><option value="">Tất cả khoa / trường</option>
      <?php foreach ($donVi as $d): ?><option value="<?= e($d['ma_don_vi']) ?>"<?= $f['dv'] === (string)$d['ma_don_vi'] ? ' selected' : '' ?>><?= e($d['ten_don_vi']) ?></option><?php endforeach; ?></select>
    <select id="nganh" name="nganh" aria-label="Ngành"><option value="">Tất cả ngành</option>
      <?php foreach ($nganh as $n): ?><option value="<?= e($n['ma_nganh']) ?>" data-dv="<?= (int)$n['ma_don_vi'] ?>"<?= $f['nganh'] === (string)$n['ma_nganh'] ? ' selected' : '' ?>><?= e($n['ten_nganh']) ?></option><?php endforeach; ?></select>
    <select id="hp" name="hp" aria-label="Học phần"><option value="">Tất cả học phần</option>
      <?php foreach ($hocPhan as $h): $t = $hpThuoc[$h['ma_hoc_phan']] ?? ['nganh' => [], 'dv' => []]; ?>
        <option value="<?= e($h['ma_hoc_phan']) ?>" data-nganh="<?= e(implode(',', array_unique($t['nganh']))) ?>" data-dv="<?= e(implode(',', array_unique($t['dv']))) ?>"<?= $f['hp'] === $h['ma_hoc_phan'] ? ' selected' : '' ?>><?= e($h['ma_hoc_phan']) ?> – <?= e($h['ten_hoc_phan']) ?></option><?php endforeach; ?></select>
    <select id="mon" name="mon" aria-label="Môn chung hoặc môn riêng"><option value="">Môn chung và riêng</option>
      <?php foreach (['chung', 'rieng'] as $k): ?><option value="<?= $k ?>"<?= $f['mon'] === $k ? ' selected' : '' ?>><?= e(LOAI_MON[$k]) ?></option><?php endforeach; ?></select>
    <select id="loai" name="loai" aria-label="Loại tài liệu"><option value="">Tất cả loại</option>
      <?php foreach (LOAI_TAI_LIEU as $k => $v): if ($k === 'tep_noi_dung') continue; /* không lọc theo tệp */ ?><option value="<?= e($k) ?>"<?= $f['loai'] === $k ? ' selected' : '' ?>><?= e($v) ?></option><?php endforeach; ?></select>
    <?php if ($coLoc): ?><a class="clear" href="<?= e(url('tailieu/index')) ?>">Xóa lọc</a><?php else: ?><span></span><?php endif; ?>
  </div>
</form>

<p class="muted small result-count"><?= $total ?> tài liệu</p>
<div class="card flush">
  <table>
    <tr><th>Tài liệu</th><th>Loại</th><th>Học phần</th><th>Xếp giá</th><th></th></tr>
    <?php foreach ($rows as $r): ?>
    <tr>
      <td><a class="t-title" href="<?= e(url('tailieu/show', ['id' => $r['ma_tai_lieu']])) ?>"><?= e($r['ten_tai_lieu']) ?></a>
        <span class="t-sub"><?= e($r['tac_gia']) ?></span></td>
      <td><span class="badge"><?= e(LOAI_TAI_LIEU[$r['loai_tai_lieu']]) ?></span></td>
      <td class="small"><?php foreach ($monCuaTl[(int)$r['ma_tai_lieu']] ?? [] as $h): ?>
        <div class="mon-dong"><?= e($h['ten_hoc_phan']) ?><?= nhan_mon($nganhMon[$h['ma_hoc_phan']] ?? []) ?></div><?php endforeach; ?></td>
      <td class="small"><?= e($r['ky_hieu_xep_gia'] ?? '') ?></td>
      <td class="actions">
        <?php if (PhanQuyen::duocSua((int)$r['ma_tai_lieu'])): ?>
          <a class="small" href="<?= e(url('tailieu/edit', ['id' => $r['ma_tai_lieu']])) ?>">Sửa</a>
        <?php elseif (Auth::is('giang_vien')): ?><span class="muted small" title="Tài liệu này không thuộc môn bạn được phân công">Chỉ xem</span>
        <?php endif; ?>
        <?php if (PhanQuyen::duocXoa((int)$r['ma_tai_lieu'])): ?>
          <form class="inline" method="post" action="<?= e(url('tailieu/delete')) ?>" data-confirm="Xóa tài liệu này cùng các tệp đính kèm?">
            <?= Csrf::field() ?><input type="hidden" name="ma_tai_lieu" value="<?= (int)$r['ma_tai_lieu'] ?>">
            <button class="link-btn bad small" type="submit">Xóa</button></form>
        <?php endif; ?>
      </td>
    </tr>
    <?php endforeach; ?>
    <?php if (!$rows): ?><tr><td colspan="5" class="muted">Không có tài liệu phù hợp.</td></tr><?php endif; ?>
  </table>
  <?php if ($pages > 1): ?>
  <div class="pager">
    <?php for ($i = 1; $i <= $pages; $i++):
        $q = array_filter($f, fn($v) => $v !== '') + ['page' => $i]; ?>
      <?php if ($i === $page): ?><span class="cur"><?= $i ?></span>
      <?php else: ?><a href="<?= e(url('tailieu/index', $q)) ?>"><?= $i ?></a><?php endif; ?>
    <?php endfor; ?>
  </div>
  <?php endif; ?>
</div>
