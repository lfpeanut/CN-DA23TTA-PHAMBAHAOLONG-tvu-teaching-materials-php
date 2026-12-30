<?php
declare(strict_types=1);

class ThongkeController extends Controller
{
    public function index(): void
    {
        $nganh = ($_GET['nganh'] ?? '') !== '' ? (int)$_GET['nganh'] : null;
        $mon = isset(LOAI_MON[$_GET['mon'] ?? '']) ? (string)$_GET['mon'] : '';
        $nganhMon = Lookup::nganhCuaMon();
        $rows = TaiLieu::thongKe($nganh);
        $dem = array_count_values(array_map(fn($r) => loai_mon($nganhMon[$r['ma_hoc_phan']] ?? []), $rows));
        if ($mon !== '') {
            $rows = array_values(array_filter($rows, fn($r) => loai_mon($nganhMon[$r['ma_hoc_phan']] ?? []) === $mon));
        }
        $this->render('thongke/index', [
            'title'  => 'Thống kê theo môn',
            'rows'   => $rows,
            'nganh'  => Lookup::nganh(),
            'sel'    => $nganh,
            'mon'    => $mon,
            'dem'    => $dem + ['chung' => 0, 'rieng' => 0, 'chua' => 0],
            'nganhMon' => $nganhMon,
            'monToi' => PhanQuyen::maHocPhan(),      // môn mà người đang xem được thêm tài liệu
            'tong'   => array_sum(array_column($rows, 'tong')),
            'thieu'  => count(array_filter($rows, fn($r) => (int)$r['tong'] === 0)),
        ]);
    }
}
