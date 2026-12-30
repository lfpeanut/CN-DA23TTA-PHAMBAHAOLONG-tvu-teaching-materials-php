-- Một đề xuất mua sách gắn được với NHIỀU học phần.
-- Chạy SAU du_lieu_thuc.sql (phpMyAdmin: chọn CSDL kho_tai_lieu > tab Import > chọn file này > Go).
-- Các đề xuất cũ được giữ nguyên, chạy lại nhiều lần không sao.
SET NAMES utf8mb4;
USE kho_tai_lieu;

-- 1) Bảng nối: mỗi dòng là một cặp (đề xuất, học phần)
CREATE TABLE IF NOT EXISTS de_xuat_hoc_phan (
    ma_de_xuat   INT UNSIGNED NOT NULL,
    ma_hoc_phan  VARCHAR(20)  NOT NULL,
    PRIMARY KEY (ma_de_xuat, ma_hoc_phan),
    CONSTRAINT fk_dxhp_dx FOREIGN KEY (ma_de_xuat) REFERENCES de_xuat_mua_sach(ma_de_xuat)
        ON UPDATE CASCADE ON DELETE CASCADE,           -- xóa đề xuất thì các dòng nối mất theo
    CONSTRAINT fk_dxhp_hp FOREIGN KEY (ma_hoc_phan) REFERENCES hoc_phan(ma_hoc_phan)
        ON UPDATE CASCADE ON DELETE RESTRICT           -- không cho xóa môn đang có đề xuất
) ENGINE=InnoDB DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- 2) Chép môn của các đề xuất cũ sang bảng nối, rồi bỏ cột cũ vì mỗi dòng chỉ chứa được một môn.
--    (Dòng ADD COLUMN IF NOT EXISTS để chạy lại lần hai không báo lỗi thiếu cột.)
ALTER TABLE de_xuat_mua_sach ADD COLUMN IF NOT EXISTS ma_hoc_phan VARCHAR(20) NULL;
INSERT IGNORE INTO de_xuat_hoc_phan (ma_de_xuat, ma_hoc_phan)
    SELECT ma_de_xuat, ma_hoc_phan FROM de_xuat_mua_sach WHERE ma_hoc_phan IS NOT NULL;
ALTER TABLE de_xuat_mua_sach DROP FOREIGN KEY IF EXISTS fk_dx_hp;
ALTER TABLE de_xuat_mua_sach DROP COLUMN ma_hoc_phan;

-- 3) Bảng kiểm tra
SELECT d.ma_de_xuat, d.ten_sach, GROUP_CONCAT(x.ma_hoc_phan ORDER BY x.ma_hoc_phan SEPARATOR ', ') AS hoc_phan
FROM de_xuat_mua_sach d LEFT JOIN de_xuat_hoc_phan x ON x.ma_de_xuat = d.ma_de_xuat
GROUP BY d.ma_de_xuat, d.ten_sach;
