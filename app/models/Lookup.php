<?php
declare(strict_types=1);

/** Các danh sách dùng cho ô chọn (select) và danh mục */
class Lookup
{
    public static function donVi(): array
    {
        return Db::all('SELECT * FROM don_vi ORDER BY ten_don_vi');
    }

    public static function nganh(): array
    {
        return Db::all('SELECT n.*, d.ten_don_vi FROM nganh n JOIN don_vi d ON d.ma_don_vi = n.ma_don_vi ORDER BY n.ten_nganh');
    }

    public static function hocPhan(): array
    {
        return Db::all('SELECT * FROM hoc_phan ORDER BY ma_hoc_phan');
    }

    /** Học phần do khoa nào phụ trách và nằm trong CTĐT của những ngành nào - dùng cho bộ lọc phụ thuộc */
    public static function hocPhanThuoc(): array
    {
        $map = [];
        $rows = Db::all('SELECT DISTINCT h.ma_hoc_phan, h.ma_don_vi, c.ma_nganh
                         FROM hoc_phan h
                         LEFT JOIN ctdt_hoc_phan ch ON ch.ma_hoc_phan = h.ma_hoc_phan
                         LEFT JOIN chuong_trinh_dao_tao c ON c.ma_ctdt = ch.ma_ctdt');
        foreach ($rows as $r) {
            $map[$r['ma_hoc_phan']] ??= ['nganh' => [], 'dv' => $r['ma_don_vi'] === null ? [] : [(int)$r['ma_don_vi']]];
            if ($r['ma_nganh'] !== null) $map[$r['ma_hoc_phan']]['nganh'][] = (int)$r['ma_nganh'];
        }
        return $map;
    }

    /** Tên các ngành của từng môn: [mã học phần => [mã ngành => tên ngành]]. Môn chưa nằm trong CTĐT nào thì không có mặt. */
    public static function nganhCuaMon(): array
    {
        $map = [];
        $rows = Db::all('SELECT DISTINCT ch.ma_hoc_phan, n.ma_nganh, n.ten_nganh
                         FROM ctdt_hoc_phan ch
                         JOIN chuong_trinh_dao_tao c ON c.ma_ctdt = ch.ma_ctdt
                         JOIN nganh n ON n.ma_nganh = c.ma_nganh
                         ORDER BY n.ten_nganh');
        foreach ($rows as $r) {
            $map[$r['ma_hoc_phan']][(int)$r['ma_nganh']] = $r['ten_nganh'];
        }
        return $map;
    }

    /** Các CTĐT đang có môn này */
    public static function ctdtCuaMon(string $maHp): array
    {
        return array_map('intval', array_column(Db::all('SELECT ma_ctdt FROM ctdt_hoc_phan WHERE ma_hoc_phan = ?', [$maHp]), 'ma_ctdt'));
    }

    /** Đặt lại danh sách CTĐT của một môn; các môn khác trong CTĐT không bị ảnh hưởng */
    public static function luuCtdtCuaMon(string $maHp, array $ctdt): void
    {
        Db::run('DELETE FROM ctdt_hoc_phan WHERE ma_hoc_phan = ?', [$maHp]);
        foreach (array_unique($ctdt) as $ma) {
            Db::run('INSERT INTO ctdt_hoc_phan (ma_ctdt, ma_hoc_phan) VALUES (?,?)', [$ma, $maHp]);
        }
    }

    public static function ctdt(): array
    {
        return Db::all('SELECT c.*, n.ten_nganh, n.ma_don_vi FROM chuong_trinh_dao_tao c JOIN nganh n ON n.ma_nganh = c.ma_nganh ORDER BY c.he_dao_tao, c.ten_ctdt');
    }

    public static function ctdtHocPhan(int $ma): array
    {
        return array_column(Db::all('SELECT ma_hoc_phan FROM ctdt_hoc_phan WHERE ma_ctdt = ?', [$ma]), 'ma_hoc_phan');
    }

    public static function saveCtdt(?int $id, string $ten, int $nganh, string $he, array $hocPhan): void   
     {
        $pdo = Db::pdo();
        $pdo->beginTransaction();
        try {
            if ($id === null) {
                Db::run('INSERT INTO chuong_trinh_dao_tao (ten_ctdt, ma_nganh, he_dao_tao) VALUES (?,?,?)', [$ten, $nganh, $he]);
                $id = (int)Db::insertId();
            } else {
                Db::run('UPDATE chuong_trinh_dao_tao SET ten_ctdt = ?, ma_nganh = ?, he_dao_tao = ? WHERE ma_ctdt = ?', [$ten, $nganh, $he, $id]);
                Db::run('DELETE FROM ctdt_hoc_phan WHERE ma_ctdt = ?', [$id]);
            }
            foreach (array_unique($hocPhan) as $hp) {
                Db::run('INSERT INTO ctdt_hoc_phan (ma_ctdt, ma_hoc_phan) VALUES (?,?)', [$id, $hp]);
            }
            $pdo->commit();
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    public static function counts(): array
    {
        return [
            'tai_lieu'  => (int)Db::val('SELECT COUNT(*) FROM tai_lieu'),
            'hoc_phan'  => (int)Db::val('SELECT COUNT(*) FROM hoc_phan'),
            'nganh'     => (int)Db::val('SELECT COUNT(*) FROM nganh'),
            'cho_duyet' => (int)Db::val("SELECT COUNT(*) FROM de_xuat_mua_sach WHERE trang_thai = 'cho_duyet'"),
        ];
    }
}
