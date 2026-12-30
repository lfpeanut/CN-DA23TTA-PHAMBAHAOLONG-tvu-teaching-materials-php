<?php
declare(strict_types=1);

class TaiLieu
{
    /** Escape ký tự đặc biệt của LIKE để người dùng gõ % hoặc _ vẫn tìm đúng */
    private static function like(string $s): string
    {
        return '%' . str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $s) . '%';
    }

    /** Tìm kiếm có bộ lọc + phân trang. Mọi giá trị đều đi qua tham số của prepared statement. */
    public static function search(array $f, int $page, int $perPage): array
    {
        $where = [];
        $p = [];
        if (($f['q'] ?? '') !== '') {
            // Tìm trong tên, tác giả, xếp giá và cả mã/tên học phần, giống ô lọc ở trang chủ (hàm loc() trong app.js).
            // REPLACE đ -> d vì MySQL coi hai chữ này khác nhau, còn các dấu khác thì MySQL tự bỏ qua.
            $l = str_replace(['đ', 'Đ'], 'd', self::like($f['q']));
            $khop = fn(string $cot): string => "REPLACE(REPLACE($cot, 'đ', 'd'), 'Đ', 'd') LIKE ?";
            $where[] = '(' . $khop('t.ten_tai_lieu') . ' OR ' . $khop('t.tac_gia') . ' OR ' . $khop('t.ky_hieu_xep_gia') . '
                OR EXISTS (SELECT 1 FROM tai_lieu_hoc_phan x
                    JOIN hoc_phan h ON h.ma_hoc_phan = x.ma_hoc_phan
                    WHERE x.ma_tai_lieu = t.ma_tai_lieu AND ' . $khop("CONCAT(h.ma_hoc_phan, ' - ', h.ten_hoc_phan)") . '))';
            array_push($p, $l, $l, $l, $l);
        }
        if (($f['hp'] ?? '') !== '') {
            $where[] = 'EXISTS (SELECT 1 FROM tai_lieu_hoc_phan x WHERE x.ma_tai_lieu = t.ma_tai_lieu AND x.ma_hoc_phan = ?)';
            $p[] = $f['hp'];
        }
        if (($f['nganh'] ?? '') !== '') {
            $where[] = 'EXISTS (SELECT 1 FROM tai_lieu_hoc_phan x
                JOIN ctdt_hoc_phan ch ON ch.ma_hoc_phan = x.ma_hoc_phan
                JOIN chuong_trinh_dao_tao c ON c.ma_ctdt = ch.ma_ctdt
                WHERE x.ma_tai_lieu = t.ma_tai_lieu AND c.ma_nganh = ?)';
            $p[] = (int)$f['nganh'];
        }
        if (in_array($f['mon'] ?? '', ['chung', 'rieng'], true)) {
            // Đếm số ngành của môn: từ 2 trở lên là môn chung, đúng 1 là môn riêng.
            // Nếu đang lọc cả ngành hoặc học phần thì phải là CÙNG một môn thỏa mọi điều kiện, nên gộp vào chung một EXISTS.
            $them = '';
            $soNganh = "(SELECT COUNT(DISTINCT c.ma_nganh) FROM ctdt_hoc_phan ch
                JOIN chuong_trinh_dao_tao c ON c.ma_ctdt = ch.ma_ctdt WHERE ch.ma_hoc_phan = x.ma_hoc_phan)";
            if (($f['nganh'] ?? '') !== '') {
                $them .= ' AND EXISTS (SELECT 1 FROM ctdt_hoc_phan ch2 JOIN chuong_trinh_dao_tao c2 ON c2.ma_ctdt = ch2.ma_ctdt
                    WHERE ch2.ma_hoc_phan = x.ma_hoc_phan AND c2.ma_nganh = ?)';
                $p[] = (int)$f['nganh'];
            }
            if (($f['hp'] ?? '') !== '') {
                $them .= ' AND x.ma_hoc_phan = ?';
                $p[] = $f['hp'];
            }
            $where[] = "EXISTS (SELECT 1 FROM tai_lieu_hoc_phan x WHERE x.ma_tai_lieu = t.ma_tai_lieu
                AND $soNganh " . ($f['mon'] === 'chung' ? '>= 2' : '= 1') . "$them)";
        }
        if (($f['dv'] ?? '') !== '') {        // do khoa đó quản lý, hoặc phục vụ học phần của khoa đó
            $where[] = '(t.ma_don_vi = ? OR EXISTS (SELECT 1 FROM tai_lieu_hoc_phan x
                JOIN hoc_phan h ON h.ma_hoc_phan = x.ma_hoc_phan
                WHERE x.ma_tai_lieu = t.ma_tai_lieu AND h.ma_don_vi = ?))';
            array_push($p, (int)$f['dv'], (int)$f['dv']);
        }
        if (($f['loai'] ?? '') !== '' && isset(LOAI_TAI_LIEU[$f['loai']])) {
            $where[] = 't.loai_tai_lieu = ?';
            $p[] = $f['loai'];
        }
        $w = $where ? 'WHERE ' . implode(' AND ', $where) : '';

        $total = (int)Db::val("SELECT COUNT(*) FROM tai_lieu t $w", $p);
        $off = max(0, ($page - 1) * $perPage);
        $rows = Db::all(
            "SELECT t.*, d.ten_don_vi,
                (SELECT GROUP_CONCAT(h.ten_hoc_phan ORDER BY h.ten_hoc_phan SEPARATOR ', ')
                   FROM tai_lieu_hoc_phan x JOIN hoc_phan h ON h.ma_hoc_phan = x.ma_hoc_phan
                  WHERE x.ma_tai_lieu = t.ma_tai_lieu) AS hoc_phan,
                (SELECT COUNT(*) FROM tep_dinh_kem k WHERE k.ma_tai_lieu = t.ma_tai_lieu) AS so_tep
             FROM tai_lieu t JOIN don_vi d ON d.ma_don_vi = t.ma_don_vi
             $w ORDER BY t.ma_tai_lieu DESC LIMIT $perPage OFFSET $off", $p);
        return [$rows, $total];
    }

    /** Học phần của nhiều tài liệu cùng lúc (một truy vấn cho cả trang): [mã tài liệu => [[mã, tên], ...]] */
    public static function hocPhanCuaNhieu(array $maTl): array
    {
        if (!$maTl) return [];
        $map = [];
        $hoi = implode(',', array_fill(0, count($maTl), '?'));
        foreach (Db::all("SELECT x.ma_tai_lieu, h.ma_hoc_phan, h.ten_hoc_phan
                          FROM tai_lieu_hoc_phan x JOIN hoc_phan h ON h.ma_hoc_phan = x.ma_hoc_phan
                          WHERE x.ma_tai_lieu IN ($hoi) ORDER BY h.ma_hoc_phan", array_values($maTl)) as $r) {
            $map[(int)$r['ma_tai_lieu']][] = $r;
        }
        return $map;
    }

    /** Danh sách gọn cho cột bên trái trang chủ: tên tài liệu kèm mã và tên các học phần, xếp theo tên */
    public static function danhSach(int $limit): array
    {
        return Db::all("SELECT t.ma_tai_lieu, t.ten_tai_lieu, t.loai_tai_lieu, t.tac_gia, t.ky_hieu_xep_gia,
                               GROUP_CONCAT(CONCAT(h.ma_hoc_phan, ' - ', h.ten_hoc_phan) ORDER BY h.ma_hoc_phan SEPARATOR ', ') AS hoc_phan
                        FROM tai_lieu t
                        LEFT JOIN tai_lieu_hoc_phan x ON x.ma_tai_lieu = t.ma_tai_lieu
                        LEFT JOIN hoc_phan h ON h.ma_hoc_phan = x.ma_hoc_phan
                        GROUP BY t.ma_tai_lieu, t.ten_tai_lieu, t.loai_tai_lieu, t.tac_gia, t.ky_hieu_xep_gia
                        ORDER BY t.ten_tai_lieu LIMIT " . $limit);
    }

    public static function find(int $id): ?array
    {
        return Db::one('SELECT t.*, d.ten_don_vi FROM tai_lieu t JOIN don_vi d ON d.ma_don_vi = t.ma_don_vi WHERE t.ma_tai_lieu = ?', [$id]);
    }

    public static function hocPhanOf(int $id): array
    {
        return Db::all('SELECT h.* FROM tai_lieu_hoc_phan x JOIN hoc_phan h ON h.ma_hoc_phan = x.ma_hoc_phan
                        WHERE x.ma_tai_lieu = ? ORDER BY h.ma_hoc_phan', [$id]);
    }

    /** Tài liệu khác cùng học phần (gợi ý ở trang chi tiết) */
    public static function lienQuan(int $id, int $limit = 5): array
    {
        return Db::all('SELECT DISTINCT t.ma_tai_lieu, t.ten_tai_lieu, t.tac_gia, t.loai_tai_lieu
                        FROM tai_lieu t
                        JOIN tai_lieu_hoc_phan a ON a.ma_tai_lieu = t.ma_tai_lieu
                        JOIN tai_lieu_hoc_phan b ON b.ma_hoc_phan = a.ma_hoc_phan
                        WHERE b.ma_tai_lieu = ? AND t.ma_tai_lieu <> ?
                        ORDER BY t.ma_tai_lieu DESC LIMIT ' . (int)$limit, [$id, $id]);
    }

    public static function tep(int $id): array
    {
        return Db::all('SELECT * FROM tep_dinh_kem WHERE ma_tai_lieu = ? ORDER BY ma_tep', [$id]);
    }

    public static function tepFind(int $maTep): ?array
    {
        return Db::one('SELECT * FROM tep_dinh_kem WHERE ma_tep = ?', [$maTep]);
    }

    /** Thêm hoặc sửa tài liệu trong một giao dịch; trả về mã tài liệu */
    public static function save(?int $id, array $d, array $hocPhan): int
    {
        $pdo = Db::pdo();
        $pdo->beginTransaction();
        try {
            $vals = [$d['ten_tai_lieu'], $d['tac_gia'], $d['loai_tai_lieu'], $d['duong_dan_opac'] ?: null,
                     $d['ky_hieu_xep_gia'] ?: null, (int)$d['ma_don_vi']];
            if ($id === null) {
                Db::run('INSERT INTO tai_lieu (ten_tai_lieu, tac_gia, loai_tai_lieu, duong_dan_opac, ky_hieu_xep_gia, ma_don_vi)
                         VALUES (?,?,?,?,?,?)', $vals);
                $id = (int)Db::insertId();
            } else {
                Db::run('UPDATE tai_lieu SET ten_tai_lieu=?, tac_gia=?, loai_tai_lieu=?, duong_dan_opac=?, ky_hieu_xep_gia=?, ma_don_vi=?
                         WHERE ma_tai_lieu = ?', [...$vals, $id]);
                Db::run('DELETE FROM tai_lieu_hoc_phan WHERE ma_tai_lieu = ?', [$id]);
            }
            foreach (array_unique($hocPhan) as $hp) {
                Db::run('INSERT INTO tai_lieu_hoc_phan (ma_tai_lieu, ma_hoc_phan) VALUES (?,?)', [$id, $hp]);
            }
            $pdo->commit();
            return $id;
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    public static function addTep(int $id, string $ten, string $stored, string $loai): void
    {
        Db::run('INSERT INTO tep_dinh_kem (ma_tai_lieu, ten_tep, duong_dan, loai_tep) VALUES (?,?,?,?)', [$id, $ten, $stored, $loai]);
    }

    /** Xóa tài liệu và các tệp vật lý đi kèm */
    public static function delete(int $id): void
    {
        foreach (self::tep($id) as $t) {
            Upload::delete($t['duong_dan']);
        }
        Db::run('DELETE FROM tai_lieu WHERE ma_tai_lieu = ?', [$id]);
    }

    public static function deleteTep(int $maTep): void
    {
        $t = self::tepFind($maTep);
        if ($t) {
            Upload::delete($t['duong_dan']);
            Db::run('DELETE FROM tep_dinh_kem WHERE ma_tep = ?', [$maTep]);
        }
    }

    /** Thống kê theo học phần (kể cả học phần chưa có tài liệu) */
    public static function thongKe(?int $nganh): array
    {
        $p = [];
        $join = '';
        $where = '';
        if ($nganh) {
            $where = 'WHERE h.ma_hoc_phan IN (SELECT ch.ma_hoc_phan FROM ctdt_hoc_phan ch
                       JOIN chuong_trinh_dao_tao c ON c.ma_ctdt = ch.ma_ctdt WHERE c.ma_nganh = ?)';
            $p[] = $nganh;
        }
        return Db::all(
            "SELECT h.ma_hoc_phan, h.ten_hoc_phan, h.so_tin_chi,
                COUNT(t.ma_tai_lieu) AS tong,
                COALESCE(SUM(t.loai_tai_lieu = 'sach_giay'), 0) AS sach_giay,
                COALESCE(SUM(t.loai_tai_lieu = 'giao_trinh_dien_tu'), 0) AS giao_trinh_dien_tu,
                COALESCE(SUM(t.loai_tai_lieu = 'slide'), 0) AS slide,
                COALESCE(SUM(t.loai_tai_lieu = 'tep_noi_dung'), 0) AS tep_noi_dung
             FROM hoc_phan h
             LEFT JOIN tai_lieu_hoc_phan x ON x.ma_hoc_phan = h.ma_hoc_phan
             LEFT JOIN tai_lieu t ON t.ma_tai_lieu = x.ma_tai_lieu
             $where GROUP BY h.ma_hoc_phan, h.ten_hoc_phan, h.so_tin_chi
             ORDER BY tong DESC, h.ma_hoc_phan", $p);
    }

    /** Danh sách tài liệu theo chương trình đào tạo (gồm cả học phần chưa có tài liệu) */
    public static function theoCtdt(int $ctdt): array
    {
        return Db::all(
            "SELECT h.ma_hoc_phan, h.ten_hoc_phan, h.so_tin_chi,
                    t.ten_tai_lieu, t.tac_gia, t.loai_tai_lieu, t.ky_hieu_xep_gia, t.duong_dan_opac, d.ten_don_vi
             FROM ctdt_hoc_phan ch
             JOIN hoc_phan h ON h.ma_hoc_phan = ch.ma_hoc_phan
             LEFT JOIN tai_lieu_hoc_phan x ON x.ma_hoc_phan = h.ma_hoc_phan
             LEFT JOIN tai_lieu t ON t.ma_tai_lieu = x.ma_tai_lieu
             LEFT JOIN don_vi d ON d.ma_don_vi = t.ma_don_vi
             WHERE ch.ma_ctdt = ?
             ORDER BY h.ma_hoc_phan, t.ten_tai_lieu", [$ctdt]);
    }
}
