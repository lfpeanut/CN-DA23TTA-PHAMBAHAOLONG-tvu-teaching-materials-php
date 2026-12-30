-- Tạm dừng tài khoản: tài khoản bị tạm dừng không đăng nhập được, dữ liệu vẫn giữ nguyên, admin mở lại lúc nào cũng được.
-- Chạy SAU schema.sql (phpMyAdmin: chọn CSDL kho_tai_lieu > tab Import > chọn file này > Go). Chạy lại nhiều lần không sao.
SET NAMES utf8mb4;
USE kho_tai_lieu;

ALTER TABLE nguoi_dung
  ADD COLUMN IF NOT EXISTS trang_thai ENUM('hoat_dong','tam_dung') NOT NULL DEFAULT 'hoat_dong';   -- mọi tài khoản cũ tự thành "hoạt động"

-- Bảng kiểm tra
SELECT ten_dang_nhap, vai_tro, trang_thai FROM nguoi_dung ORDER BY vai_tro, ten_dang_nhap;
