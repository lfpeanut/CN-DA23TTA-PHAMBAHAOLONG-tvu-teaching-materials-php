<?php
declare(strict_types=1);

/** Báo tài liệu lỗi: người dùng gửi, quản trị viên xử lý */
class BaoLoi
{
    /** Thêm một báo lỗi mới */
    public static function create(int $maTaiLieu, int $maNguoiDung, string $loai, string $moTa): void
    {
        Db::run('INSERT INTO bao_loi (ma_tai_lieu, ma_nguoi_dung, loai_loi, mo_ta) VALUES (?,?,?,?)',
            [$maTaiLieu, $maNguoiDung, $loai, $moTa !== '' ? $moTa : null]);
    }

    /** Người này đã báo đúng lỗi này cho tài liệu này mà admin chưa xử lý chưa? (chống gửi trùng) */
    public static function daBao(int $maTaiLieu, int $maNguoiDung, string $loai): bool
    {
        return (bool)Db::val("SELECT 1 FROM bao_loi
                              WHERE ma_tai_lieu = ? AND ma_nguoi_dung = ? AND loai_loi = ? AND trang_thai = 'moi'",
            [$maTaiLieu, $maNguoiDung, $loai]);
    }

    /** Danh sách cho trang quản trị; $trangThai = '' nghĩa là lấy tất cả */
    public static function list(string $trangThai): array
    {
        $where = $trangThai !== '' ? 'WHERE b.trang_thai = ?' : '';
        return Db::all(
            "SELECT b.*, t.ten_tai_lieu, n.ho_ten, n.vai_tro
             FROM bao_loi b
             JOIN tai_lieu t   ON t.ma_tai_lieu = b.ma_tai_lieu
             JOIN nguoi_dung n ON n.ma_nguoi_dung = b.ma_nguoi_dung
             $where
             ORDER BY FIELD(b.trang_thai, 'moi', 'da_xu_ly'), b.ngay_bao DESC",
            $trangThai !== '' ? [$trangThai] : []);
    }

    /** Số báo lỗi chưa xử lý (hiện trên menu của quản trị viên) */
    public static function demMoi(): int
    {
        return (int)Db::val("SELECT COUNT(*) FROM bao_loi WHERE trang_thai = 'moi'");
    }

    /** Đánh dấu đã xử lý / mở lại */
    public static function setStatus(int $id, string $trangThai): void
    {
        Db::run('UPDATE bao_loi SET trang_thai = ?, ngay_xu_ly = ? WHERE ma_bao_loi = ?',
            [$trangThai, $trangThai === 'da_xu_ly' ? date('Y-m-d H:i:s') : null, $id]);
    }

    public static function delete(int $id): void
    {
        Db::run('DELETE FROM bao_loi WHERE ma_bao_loi = ?', [$id]);
    }
}
