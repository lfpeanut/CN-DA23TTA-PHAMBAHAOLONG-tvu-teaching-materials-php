-- Phân công giảng viên theo TỪNG MÔN: giảng viên chỉ thêm được tài liệu cho môn mình được phân công.
-- Chạy SAU du_lieu_thuc.sql (phpMyAdmin: chọn CSDL kho_tai_lieu > tab Import > chọn file này > Go).
-- Không xóa dữ liệu cũ, chạy lại nhiều lần không sao.
SET NAMES utf8mb4;
USE kho_tai_lieu;

-- Quan hệ nhiều - nhiều: một giảng viên dạy nhiều môn, một môn có thể có nhiều giảng viên
CREATE TABLE IF NOT EXISTS phan_cong (
    ma_nguoi_dung  INT UNSIGNED NOT NULL,
    ma_hoc_phan    VARCHAR(20)  NOT NULL,
    PRIMARY KEY (ma_nguoi_dung, ma_hoc_phan),          -- không phân công trùng một môn hai lần
    CONSTRAINT fk_pc_nd FOREIGN KEY (ma_nguoi_dung) REFERENCES nguoi_dung(ma_nguoi_dung)
        ON UPDATE CASCADE ON DELETE CASCADE,           -- xóa giảng viên hoặc môn thì phân công tự mất theo
    CONSTRAINT fk_pc_hp FOREIGN KEY (ma_hoc_phan) REFERENCES hoc_phan(ma_hoc_phan)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Phân công mẫu cho 3 tài khoản demo, chỉ thêm khi tài khoản đó chưa có môn nào
INSERT INTO phan_cong (ma_nguoi_dung, ma_hoc_phan)
SELECT u.ma_nguoi_dung, h.ma_hoc_phan
FROM nguoi_dung u JOIN hoc_phan h
  ON (u.ten_dang_nhap = 'gv_cntt'     AND h.ma_hoc_phan IN ('220236', '220243'))   -- Thiết kế Web; Phát triển ứng dụng Web với mã nguồn mở
  OR (u.ten_dang_nhap = 'gv_ketoan'   AND h.ma_hoc_phan = '430000')                -- Nguyên lý kế toán
  OR (u.ten_dang_nhap = 'gv_ngoaingu' AND h.ma_hoc_phan IN ('410291', '410292'))   -- Anh văn không chuyên 1, 2
WHERE u.vai_tro = 'giang_vien'
  AND NOT EXISTS (SELECT 1 FROM phan_cong p WHERE p.ma_nguoi_dung = u.ma_nguoi_dung);

-- Bảng kiểm tra: ai được phân công môn nào
SELECT u.ten_dang_nhap, u.ho_ten, GROUP_CONCAT(h.ten_hoc_phan ORDER BY h.ten_hoc_phan SEPARATOR ', ') AS mon_duoc_phan_cong
FROM nguoi_dung u
LEFT JOIN phan_cong p ON p.ma_nguoi_dung = u.ma_nguoi_dung
LEFT JOIN hoc_phan h ON h.ma_hoc_phan = p.ma_hoc_phan
WHERE u.vai_tro = 'giang_vien'
GROUP BY u.ma_nguoi_dung, u.ten_dang_nhap, u.ho_ten;
