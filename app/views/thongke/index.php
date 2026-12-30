<div class="page-head"><h1>Thống kê theo môn</h1>
  <form class="inline-form" method="get" action="index.php">
    <input type="hidden" name="r" value="thongke/index">
    <select id="n" name="nganh" aria-label="Ngành" onchange="this.form.submit()"><option value="">Tất cả ngành</option>
      <?php foreach ($nganh as $n): ?><option value="<?= e($n['ma_nganh']) ?>"<?= $sel === (int)$n['ma_nganh'] ? ' selected' : '' ?>><?= e($n['ten_nganh']) ?></option><?php endforeach; ?></select>
    <select name="mon" aria-label="Môn chung hoặc môn riêng" onchange="this.form.submit()"><option value="">Môn chung và môn riêng</option>
      <?php foreach (LOAI_MON as $k => $v): ?><option value="<?= e($k) ?>"<?= $mon === $k ? ' selected' : '' ?>><?= e($v) ?> (<?= (int)$dem[$k] ?>)</option><?php endforeach; ?></select>
    <noscript><button class="btn" type="submit">Xem</button></noscript>
  </form>
</div>
<div class="stats">
  <div class="stat mau-1"><b><?= count($rows) ?></b>Học phần</div>
  <div class="stat mau-2"><b><?= (int)$tong ?></b>Tài liệu gắn học phần</div>
  <div class="stat mau-3"><b><?= (int)$thieu ?></b>Chưa có tài liệu</div>
</div>
<?php $coQuyen = Auth::is('quan_tri', 'giang_vien'); /* sinh viên không có cột thao tác */ ?>
<div class="card flush ghim">
  <?php $max = max(1, ...array_map(fn($r) => (int)$r['tong'], $rows ?: [['tong' => 1]])); ?>
  <table>
    <thead><!-- cả thead được ghim khi cuộn, xem .ghim trong style.css -->
      <tr><td colspan="<?= $coQuyen ? 4 : 3 ?>"><div class="legend"><span><i class="c1"></i>Sách giấy</span><span><i class="c2"></i>Giáo trình điện tử</span><span><i class="c3"></i>Slide</span><span><i class="c4"></i>Tệp nội dung</span></div></td></tr>
      <tr><th>Học phần</th><th>Cơ cấu</th><th class="num">Tổng</th><?php if ($coQuyen): ?><th></th><?php endif; ?></tr>
    </thead>
    <tbody>
    <?php foreach ($rows as $r): ?>
    <tr>
      <td><a class="t-title" href="<?= e(url('tailieu/index', ['hp' => $r['ma_hoc_phan']])) ?>"><?= e($r['ten_hoc_phan']) ?></a>
        <span class="t-sub"><?= e($r['ma_hoc_phan']) ?></span>
        <?= nhan_mon($nganhMon[$r['ma_hoc_phan']] ?? []) ?></td>
      <td style="width:42%">
        <?php if ((int)$r['tong'] === 0): ?><span class="badge bad">Chưa có tài liệu</span>
        <?php else: ?><div class="bar" style="width:<?= max(8, round(100 * $r['tong'] / $max)) ?>%"
          title="Sách giấy <?= (int)$r['sach_giay'] ?> · Giáo trình điện tử <?= (int)$r['giao_trinh_dien_tu'] ?> · Slide <?= (int)$r['slide'] ?> · Tệp nội dung <?= (int)$r['tep_noi_dung'] ?>">
        <?php foreach (['sach_giay' => 'c1', 'giao_trinh_dien_tu' => 'c2', 'slide' => 'c3', 'tep_noi_dung' => 'c4'] as $k => $c):
            if ((int)$r[$k] > 0): ?><i class="<?= $c ?>" style="width:<?= round(100 * $r[$k] / max(1, $r['tong'])) ?>%"></i><?php endif; endforeach; ?></div><?php endif; ?></td>
      <td class="num"><strong><?= (int)$r['tong'] ?></strong></td>
      <?php if ($coQuyen): ?><td class="actions"><?php if (in_array($r['ma_hoc_phan'], $monToi, true)): ?>
        <a class="btn ghost sm" href="<?= e(url('tailieu/create', ['hp' => $r['ma_hoc_phan']])) ?>">+ Thêm tài liệu</a>
        <?php else: ?><span class="muted small" title="Bạn không được phân công môn này">Chỉ xem</span><?php endif; ?></td><?php endif; ?>
    </tr>
    <?php endforeach; ?>
    <?php if (!$rows): ?><tr><td colspan="<?= $coQuyen ? 4 : 3 ?>" class="muted">Không có học phần phù hợp.</td></tr><?php endif; ?>
    </tbody>
  </table>
</div>
