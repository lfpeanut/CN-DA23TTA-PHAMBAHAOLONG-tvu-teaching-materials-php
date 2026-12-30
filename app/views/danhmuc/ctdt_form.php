<?php $edit = !empty($row['ma_ctdt']); ?>
<div class="page-head"><div><h1><?= e($title) ?></h1></div>
  <a class="btn ghost" href="<?= e(url('danhmuc/index', ['e' => 'ctdt'])) ?>">← Quay lại</a></div>
<form class="card" method="post" action="<?= e(url('danhmuc/save')) ?>">
  <?= Csrf::field() ?><input type="hidden" name="e" value="ctdt">
  <?php if ($edit): ?><input type="hidden" name="_edit" value="1"><input type="hidden" name="ma_ctdt" value="<?= (int)$row['ma_ctdt'] ?>"><?php endif; ?>
  <div class="grid2">
    <div class="field"><label for="t">Tên chương trình đào tạo *</label>
      <input id="t" type="text" name="ten_ctdt" maxlength="200" required value="<?= e($_SESSION['old']['ten_ctdt'] ?? ($row['ten_ctdt'] ?? '')) ?>"></div>
    <div class="field"><label for="he">Bậc / hệ đào tạo *</label>
      <select id="he" name="he_dao_tao" required>
        <?php $selHe = (string)($_SESSION['old']['he_dao_tao'] ?? ($row['he_dao_tao'] ?? 'dai_hoc_chinh_quy'));
        foreach (HE_DAO_TAO as $k => $v): ?><option value="<?= e($k) ?>"<?= $selHe === $k ? ' selected' : '' ?>><?= e($v) ?></option><?php endforeach; ?></select></div>
      <div class="field"><label for="n">Ngành *</label>
      <select id="n" name="ma_nganh" required><option value="">-- Chọn --</option>
        <?php $sel = (string)($_SESSION['old']['ma_nganh'] ?? ($row['ma_nganh'] ?? '')); foreach ($nganh as $n): ?>
        <option value="<?= e($n['ma_nganh']) ?>"<?= $sel === (string)$n['ma_nganh'] ? ' selected' : '' ?>><?= e($n['ten_nganh']) ?> (<?= e($n['ten_don_vi']) ?>)</option><?php endforeach; ?></select></div>
  </div>
  <div class="field"><label>Các học phần thuộc chương trình</label>
    <label class="find-label" for="tim-hp">Tìm môn theo mã hoặc tên</label>
    <input id="tim-hp" class="find-input" type="text" data-filter-checks="#hpbox" placeholder="Gõ mã môn hoặc tên môn, ví dụ: 220236 hoặc thiet ke web" autocomplete="off">
    <div class="checks" id="hpbox"><?php foreach ($hocPhan as $h): ?>
      <label><input type="checkbox" name="hoc_phan[]" value="<?= e($h['ma_hoc_phan']) ?>"<?= in_array($h['ma_hoc_phan'], $selected, true) ? ' checked' : '' ?>>
        <span><?= e($h['ma_hoc_phan']) ?> – <?= e($h['ten_hoc_phan']) ?></span></label><?php endforeach; ?></div></div>
  <button class="btn" type="submit">Lưu</button>
</form>
