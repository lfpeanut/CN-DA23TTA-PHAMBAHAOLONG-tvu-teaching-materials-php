<div class="page-head"><div><h1>Chương trình đào tạo</h1></div>
  <a class="btn" href="<?= e(url('danhmuc/create', ['e' => 'ctdt'])) ?>">+ Thêm</a></div>
<div class="card flush"><table>
  <tr><th>Chương trình đào tạo</th><th>Ngành</th><th></th></tr>
  <?php foreach ($rows as $r): ?>
  <tr><td><?= e($r['ten_ctdt']) ?></td><td><?= e($r['ten_nganh']) ?></td>
    <td class="actions"><a class="btn ghost sm" href="<?= e(url('danhmuc/edit', ['e' => 'ctdt', 'id' => $r['ma_ctdt']])) ?>">Sửa / gán học phần</a>
      <form class="inline" method="post" action="<?= e(url('danhmuc/delete')) ?>" data-confirm="Xóa chương trình đào tạo này?"><?= Csrf::field() ?>
        <input type="hidden" name="e" value="ctdt"><input type="hidden" name="id" value="<?= (int)$r['ma_ctdt'] ?>"><button class="btn danger sm" type="submit">Xóa</button></form></td></tr>
  <?php endforeach; ?>
  <?php if (!$rows): ?><tr><td colspan="3" class="muted">Chưa có dữ liệu.</td></tr><?php endif; ?>
</table></div>
