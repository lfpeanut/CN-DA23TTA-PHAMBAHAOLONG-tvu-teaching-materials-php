<div class="page-head"><div><h1><?= e($ent['title']) ?></h1></div>
  <a class="btn" href="<?= e(url('danhmuc/create', ['e' => $ent['key']])) ?>">+ Thêm</a></div>
<?php if ($ent['key'] === 'hocphan'): // danh sách môn dài nên có ô tìm; lọc ngay trên trang bằng app.js ?>
<div class="card field">
  <label for="tim-hp">Tìm môn theo mã hoặc tên</label>
  <input id="tim-hp" type="text" data-filter-rows="#dm-bang" placeholder="Gõ mã môn hoặc tên môn, ví dụ: 220236 hoặc thiet ke web" autocomplete="off">
  <div class="hint" id="dm-dem" aria-live="polite"></div>
</div>
<?php endif; ?>
<div class="card flush"><table id="dm-bang">
  <tr><?php foreach ($ent['columns'] as $c): ?><th><?= e($c[1]) ?></th><?php endforeach; ?><?php if ($ent['key'] === 'hocphan'): ?><th>Thuộc ngành</th><?php endif; ?><th></th></tr>
  <?php foreach ($rows as $r): ?>
  <tr<?php if ($ent['key'] === 'hocphan'): ?> data-tim="<?= e($r['ma_hoc_phan'] . ' ' . $r['ten_hoc_phan']) ?>"<?php endif; ?>><?php foreach ($ent['columns'] as $c): ?><td><?= e($c[0] === 'so_tin_chi' ? fmt_tc($r[$c[0]]) : $r[$c[0]]) ?></td><?php endforeach; ?>
    <?php if ($ent['key'] === 'hocphan'): ?><td class="small"><?= nhan_mon($nganhMon[$r['ma_hoc_phan']] ?? []) ?></td><?php endif; ?>
    <td class="actions">
      <a class="btn ghost sm" href="<?= e(url('danhmuc/edit', ['e' => $ent['key'], 'id' => $r[$ent['pk']]])) ?>">Sửa</a>
      <form class="inline" method="post" action="<?= e(url('danhmuc/delete')) ?>" data-confirm="Xóa mục này?"><?= Csrf::field() ?>
        <input type="hidden" name="e" value="<?= e($ent['key']) ?>"><input type="hidden" name="id" value="<?= e($r[$ent['pk']]) ?>">
        <button class="btn danger sm" type="submit">Xóa</button></form></td></tr>
  <?php endforeach; ?>
  <?php if (!$rows): ?><tr><td colspan="<?= count($ent['columns']) + ($ent['key'] === 'hocphan' ? 2 : 1) ?>" class="muted">Chưa có dữ liệu.</td></tr><?php endif; ?>
</table></div>
