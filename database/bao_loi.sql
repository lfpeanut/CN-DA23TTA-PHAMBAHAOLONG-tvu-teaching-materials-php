-- Chức năng "Báo tài liệu lỗi": người dùng báo lỗi ngay trên trang chi tiết tài liệu,
-- quản trị viên xem danh sách và đánh dấu đã xử lý.
-- Chạy SAU schema.sql (trong phpMyAdmin: chọn CSDL kho_tai_lieu > tab Import > chọn file này > Go).
USE kho_tai_lieu;

CREATE TABLE IF NOT EXISTS bao_loi (
    ma_bao_loi     INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    ma_tai_lieu    INT UNSIGNED NOT NULL,                 -- tài liệu bị báo lỗi
    ma_nguoi_dung  INT UNSIGNED NOT NULL,                 -- ai báo
    loai_loi       ENUM('link_opac','tep_loi','sai_thong_tin','khac') NOT NULL,
    mo_ta          VARCHAR(1000) NULL,                    -- mô tả thêm (không bắt buộc)
    trang_thai     ENUM('moi','da_xu_ly') NOT NULL DEFAULT 'moi',
    ngay_bao       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    ngay_xu_ly     DATETIME NULL,
    KEY idx_bl_trang_thai (trang_thai),
    CONSTRAINT fk_bl_tl FOREIGN KEY (ma_tai_lieu) REFERENCES tai_lieu(ma_tai_lieu)
        ON UPDATE CASCADE ON DELETE CASCADE,              -- xóa tài liệu thì xóa luôn các báo lỗi của nó
    CONSTRAINT fk_bl_nd FOREIGN KEY (ma_nguoi_dung) REFERENCES nguoi_dung(ma_nguoi_dung)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;
