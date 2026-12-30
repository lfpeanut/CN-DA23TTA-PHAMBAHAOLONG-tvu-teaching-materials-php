<div class="page-head"><div><h1><?= e($title) ?></h1></div>
  <a class="btn ghost" href="<?= e(url('danhmuc/index', ['e' => $ent['key']])) ?>">← Quay lại</a></div>
<form class="card" method="post" action="<?= e(url('danhmuc/save')) ?>" style="max-width:640px">
  <?= Csrf::field() ?>
  <input type="hidden" name="e" value="<?= e($ent['key']) ?>">
  <?php if ($isEdit): ?><input type="hidden" name="_edit" value="1"><input type="hidden" name="_id" value="<?= e($row[$ent['pk']]) ?>"><?php endif; ?>
  <?php foreach ($ent['fields'] as $f): [$name, $label, $type, $max] = $f;
      $val = $_SESSION['old'][$name] ?? ($row[$name] ?? ''); ?>
  <div class="field"><label for="f_<?= e($name) ?>"><?= e($label) ?> *</label>
    <?php if ($type === 'select'): ?>
      <select id="f_<?= e($name) ?>" name="<?= e($name) ?>" required><option value="">-- Chọn --</option>
        <?php foreach ($f[4]() as $k => $lbl): ?><option value="<?= e($k) ?>"<?= (string)$val === (string)$k ? ' selected' : '' ?>><?= e($lbl) ?></option><?php endforeach; ?></select>
    <?php elseif ($type === 'number'): ?>
      <input id="f_<?= e($name) ?>" type="number" name="<?= e($name) ?>" min="0.01" max="20" step="0.01" required value="<?= e(fmt_tc($val)) ?>">
    <?php else: ?>
      <input id="f_<?= e($name) ?>" type="text" name="<?= e($name) ?>" maxlength="<?= (int)$max ?>" required value="<?= e($val) ?>"<?= $isEdit && $name === $ent['pk'] ? ' readonly' : '' ?>>
    <?php endif; ?></div>
  <?php endforeach; ?>
  <?php if ($ent['key'] === 'hocphan'): ?>
  <div class="field"><label>Thuộc chương trình đào tạo của ngành</label>
    <p class="hint" style="margin:.2rem 0 .5rem">Tích từ 2 ngành trở lên thì môn này là <strong>môn chung</strong>, 1 ngành là <strong>môn riêng</strong>. Ngành chưa có trong danh sách thì tạo chương trình đào tạo cho ngành đó trước.</p>
    <div class="checks"><?php foreach ($ctdt as $c): ?>
      <label><input type="checkbox" name="ctdt[]" value="<?= (int)$c['ma_ctdt'] ?>"<?= in_array((int)$c['ma_ctdt'], $ctdtChon, true) ? ' checked' : '' ?>>
        <span><?= e($c['ten_nganh']) ?><span class="t-sub"><?= e($c['ten_ctdt']) ?></span></span></label><?php endforeach; ?>
      <?php if (!$ctdt): ?><span class="muted small">Chưa có chương trình đào tạo nào.</span><?php endif; ?></div></div>
  <?php endif; ?>
  <button class="btn" type="submit">Lưu</button>
</form>
