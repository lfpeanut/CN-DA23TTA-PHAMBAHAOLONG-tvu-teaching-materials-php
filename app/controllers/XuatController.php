<?php
declare(strict_types=1);

/** Xuất danh sách tài liệu theo chương trình đào tạo của ngành */
class XuatController extends Controller
{
    public function index(): void
    {
        $this->requireRole('quan_tri', 'giang_vien');
        $ma = (int)($_GET['ctdt'] ?? 0);
        $ctdt = $ma ? Db::one('SELECT c.*, n.ten_nganh FROM chuong_trinh_dao_tao c JOIN nganh n ON n.ma_nganh = c.ma_nganh WHERE c.ma_ctdt = ?', [$ma]) : null;
        $this->render('xuat/index', [
            'title' => 'Xuất danh sách theo chương trình đào tạo',
            'list'  => Lookup::ctdt(),
            'donVi' => Lookup::donVi(),
            'nganh' => Lookup::nganh(),
            'ctdt'  => $ctdt,
            'rows'  => $ctdt ? TaiLieu::theoCtdt($ma) : [],
        ]);
    }

    /** Tệp CSV (UTF-8 có BOM để Excel hiển thị đúng tiếng Việt) */
    public function csv(): void
    {
        $this->requireRole('quan_tri', 'giang_vien');
        $ma = (int)($_GET['ctdt'] ?? 0);
        $ctdt = Db::one('SELECT c.*, n.ten_nganh FROM chuong_trinh_dao_tao c JOIN nganh n ON n.ma_nganh = c.ma_nganh WHERE c.ma_ctdt = ?', [$ma]) ?? $this->notFound();
        $rows = TaiLieu::theoCtdt($ma);

        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="danh_sach_tai_lieu_ctdt_' . $ma . '.csv"');
        $out = fopen('php://output', 'w');
        fwrite($out, "\xEF\xBB\xBF");
        fputcsv($out, [$this->cell('Chương trình đào tạo: ' . $ctdt['ten_ctdt'] . ' (ngành ' . $ctdt['ten_nganh'] . ')')]);
        fputcsv($out, ['STT', 'Mã học phần', 'Tên học phần', 'Số tín chỉ', 'Tên tài liệu', 'Tác giả', 'Loại tài liệu', 'Ký hiệu xếp giá', 'Đường dẫn OPAC', 'Khoa/Trường quản lý']);
        foreach ($rows as $i => $r) {
            fputcsv($out, array_map([$this, 'cell'], [
                $i + 1, $r['ma_hoc_phan'], $r['ten_hoc_phan'], fmt_tc($r['so_tin_chi']),
                $r['ten_tai_lieu'] ?? '(chưa có tài liệu)', $r['tac_gia'] ?? '',
                $r['loai_tai_lieu'] ? LOAI_TAI_LIEU[$r['loai_tai_lieu']] : '',
                $r['ky_hieu_xep_gia'] ?? '', $r['duong_dan_opac'] ?? '', $r['ten_don_vi'] ?? '',
            ]));
        }
        fclose($out);
        exit;
    }

    /** Chống CSV injection: ô bắt đầu bằng = + - @ sẽ bị Excel hiểu là công thức */
    private function cell(mixed $v): string
    {
        $s = (string)$v;
        return preg_match('/^[=+\-@\t\r]/', $s) ? "'" . $s : $s;
    }
}
