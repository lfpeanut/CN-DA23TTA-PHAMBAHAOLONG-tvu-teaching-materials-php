<?php
declare(strict_types=1);

/**
 * Phân quyền tài liệu theo môn được phân công.
 *  - Quản trị viên: làm được với mọi tài liệu.
 *  - Giảng viên:    chỉ làm với học phần quản trị viên đã phân công cho mình.
 *  - Sinh viên:     chỉ xem.
 *
 * Phân công lưu ở bảng phan_cong (ma_nguoi_dung, ma_hoc_phan), admin chọn ở Quản trị > Tài khoản > Sửa.
 */
class PhanQuyen
{
    /** Khoa của người đang đăng nhập. Đọc từ CSDL (không lưu session) để admin đổi khoa là có hiệu lực ngay. */
    public static function khoa(): ?array
    {
        return Db::one('SELECT d.* FROM nguoi_dung u JOIN don_vi d ON d.ma_don_vi = u.ma_don_vi
                        WHERE u.ma_nguoi_dung = ?', [Auth::id()]);
    }

    /** Các học phần mà người đang đăng nhập được gắn tài liệu vào */
    public static function hocPhan(): array
    {
        if (Auth::is('quan_tri')) {
            return Lookup::hocPhan();
        }
        if (!Auth::is('giang_vien')) {
            return [];
        }
        return Db::all('SELECT h.* FROM phan_cong p JOIN hoc_phan h ON h.ma_hoc_phan = p.ma_hoc_phan
                        WHERE p.ma_nguoi_dung = ? ORDER BY h.ma_hoc_phan', [Auth::id()]);
    }

    public static function maHocPhan(): array
    {
        return array_column(self::hocPhan(), 'ma_hoc_phan');
    }

    /**
     * Các khoa / đơn vị được chọn làm đơn vị quản lý tài liệu.
     * Giảng viên chỉ chọn được khoa mình, hoặc đơn vị không phụ trách học phần nào (như Thư viện).
     * $dangCo: đơn vị tài liệu đang gắn, giữ lại khi sửa để không vô tình đổi mất.
     */
    public static function donVi(?int $dangCo = null): array
    {
        if (!Auth::is('giang_vien')) {
            return Lookup::donVi();
        }
        return Db::all('SELECT d.* FROM don_vi d
                        WHERE d.ma_don_vi = ? OR d.ma_don_vi = ?
                           OR NOT EXISTS (SELECT 1 FROM hoc_phan h WHERE h.ma_don_vi = d.ma_don_vi)
                        ORDER BY d.ten_don_vi', [(int)(self::khoa()['ma_don_vi'] ?? 0), (int)$dangCo]);
    }

    /** Được SỬA khi tài liệu có ít nhất một học phần mình được phân công */
    public static function duocSua(int $maTl): bool
    {
        if (Auth::is('quan_tri')) {
            return true;
        }
        $cuaTl = array_column(TaiLieu::hocPhanOf($maTl), 'ma_hoc_phan');
        return (bool)array_intersect($cuaTl, self::maHocPhan());
    }

    /** Được XÓA khi TẤT CẢ học phần của tài liệu đều do mình phụ trách (tránh xóa mất tài liệu môn khác đang dùng) */
    public static function duocXoa(int $maTl): bool
    {
        if (Auth::is('quan_tri')) {
            return true;
        }
        $cuaTl = array_column(TaiLieu::hocPhanOf($maTl), 'ma_hoc_phan');
        return $cuaTl && !array_diff($cuaTl, self::maHocPhan());
    }
}
