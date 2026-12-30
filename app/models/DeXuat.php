<?php
declare(strict_types=1);

class DeXuat
{
    public static function list(?int $maNguoiDung): array
    {
        $where = $maNguoiDung ? 'WHERE d.ma_nguoi_dung = ?' : '';
        return Db::all(
            "SELECT d.*, n.ho_ten,
                    (SELECT GROUP_CONCAT(CONCAT(h.ma_hoc_phan, ' – ', h.ten_hoc_phan) ORDER BY h.ma_hoc_phan SEPARATOR '\n')
                       FROM de_xuat_hoc_phan x JOIN hoc_phan h ON h.ma_hoc_phan = x.ma_hoc_phan
                      WHERE x.ma_de_xuat = d.ma_de_xuat) AS hoc_phan
             FROM de_xuat_mua_sach d
             JOIN nguoi_dung n ON n.ma_nguoi_dung = d.ma_nguoi_dung
             $where ORDER BY FIELD(d.trang_thai,'cho_duyet','chap_nhan','tu_choi'), d.ngay_de_xuat DESC",
            $maNguoiDung ? [$maNguoiDung] : []);
    }

    /** Lưu đề xuất và các học phần của nó trong một giao dịch: hoặc lưu được hết, hoặc không lưu gì */
    public static function create(int $nguoi, array $hocPhan, string $ten, string $tg, string $lyDo): void
    {
        $pdo = Db::pdo();
        $pdo->beginTransaction();
        try {
            Db::run('INSERT INTO de_xuat_mua_sach (ma_nguoi_dung, ten_sach, tac_gia, ly_do) VALUES (?,?,?,?)',
                [$nguoi, $ten, $tg, $lyDo]);
            $id = (int)Db::insertId();
            foreach ($hocPhan as $hp) {
                Db::run('INSERT INTO de_xuat_hoc_phan (ma_de_xuat, ma_hoc_phan) VALUES (?,?)', [$id, $hp]);
            }
            $pdo->commit();
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    public static function setStatus(int $id, string $status): void
    {
        Db::run('UPDATE de_xuat_mua_sach SET trang_thai = ? WHERE ma_de_xuat = ?', [$status, $id]);
    }

    public static function delete(int $id, ?int $maNguoiDung): void
    {
        if ($maNguoiDung) {   // giảng viên chỉ xóa được đề xuất chờ duyệt của chính mình
            Db::run("DELETE FROM de_xuat_mua_sach WHERE ma_de_xuat = ? AND ma_nguoi_dung = ? AND trang_thai = 'cho_duyet'", [$id, $maNguoiDung]);
        } else {
            Db::run('DELETE FROM de_xuat_mua_sach WHERE ma_de_xuat = ?', [$id]);
        }
    }
}
