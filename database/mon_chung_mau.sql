-- DỮ LIỆU MẪU, KHÔNG BẮT BUỘC: để thấy ngay môn chung / môn riêng trên web.
-- Tạo CTĐT (mẫu) cho 2 ngành Kỹ thuật phần mềm và Kế toán, rồi gắn các môn đại cương đã có vào đó.
-- Đây KHÔNG phải chương trình đào tạo thật. Có CTĐT thật thì sửa lại ở Quản trị > Chương trình đào tạo.
-- Chạy SAU du_lieu_thuc.sql. Chạy lại nhiều lần không sao, dữ liệu đang có không bị xóa.
SET NAMES utf8mb4;
USE kho_tai_lieu;

-- 1. Tạo CTĐT (mẫu) cho ngành nào chưa có CTĐT
INSERT INTO chuong_trinh_dao_tao (ten_ctdt, ma_nganh)
SELECT CONCAT('Chương trình đào tạo ngành ', n.ten_nganh, ' (mẫu)'), n.ma_nganh
FROM nganh n
WHERE n.ten_nganh IN ('Kỹ thuật phần mềm', 'Kế toán')
  AND NOT EXISTS (SELECT 1 FROM chuong_trinh_dao_tao c WHERE c.ma_nganh = n.ma_nganh);

-- 2. Môn đại cương (do các khoa / trung tâm ngoài ngành phụ trách) dùng chung cho cả 2 ngành trên
INSERT IGNORE INTO ctdt_hoc_phan (ma_ctdt, ma_hoc_phan)
SELECT c.ma_ctdt, h.ma_hoc_phan
FROM chuong_trinh_dao_tao c
JOIN nganh n ON n.ma_nganh = c.ma_nganh AND n.ten_nganh IN ('Kỹ thuật phần mềm', 'Kế toán')
JOIN hoc_phan h
JOIN don_vi d ON d.ma_don_vi = h.ma_don_vi
WHERE c.ten_ctdt LIKE '%(mẫu)'
  AND (d.ten_don_vi IN ('Khoa Khoa học cơ bản', 'Khoa Lý luận chính trị', 'Khoa Ngoại ngữ')
       OR d.ten_don_vi LIKE 'Trung tâm%');

-- 3. Môn Nguyên lý kế toán: ngành Kế toán cũng học
INSERT IGNORE INTO ctdt_hoc_phan (ma_ctdt, ma_hoc_phan)
SELECT c.ma_ctdt, h.ma_hoc_phan
FROM chuong_trinh_dao_tao c
JOIN nganh n ON n.ma_nganh = c.ma_nganh AND n.ten_nganh = 'Kế toán'
JOIN hoc_phan h ON h.ten_hoc_phan = 'Nguyên lý kế toán'
WHERE c.ten_ctdt LIKE '%(mẫu)';

-- Bảng kiểm tra: mỗi môn thuộc mấy ngành
SELECT h.ma_hoc_phan, h.ten_hoc_phan, COUNT(DISTINCT c.ma_nganh) AS so_nganh,
       CASE WHEN COUNT(DISTINCT c.ma_nganh) >= 2 THEN 'Môn chung' WHEN COUNT(DISTINCT c.ma_nganh) = 1 THEN 'Môn riêng' ELSE 'Chưa xếp ngành' END AS loai
FROM hoc_phan h
LEFT JOIN ctdt_hoc_phan ch ON ch.ma_hoc_phan = h.ma_hoc_phan
LEFT JOIN chuong_trinh_dao_tao c ON c.ma_ctdt = ch.ma_ctdt
GROUP BY h.ma_hoc_phan, h.ten_hoc_phan ORDER BY so_nganh DESC, h.ma_hoc_phan;
