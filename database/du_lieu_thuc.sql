-- Thay học phần mẫu (HP001..HP006) bằng 43 học phần thật trong chương trình đào tạo ngành Công nghệ thông tin
-- (nguồn: Cổng thông tin sinh viên TVU, mục "Xem chương trình đào tạo"), và chuyển phân quyền giảng viên sang theo KHOA.
--
-- TRƯỚC KHI CHẠY: phpMyAdmin > CSDL kho_tai_lieu > tab Export > Go, để có bản dự phòng.
-- Cách chạy: tab Import > chọn file này > Go. Chạy lại nhiều lần không sao.
-- Không cần chạy phan_quyen_nganh.sql hay giang_vien_demo.sql trước; đã chạy rồi cũng không sao.
SET NAMES utf8mb4;
USE kho_tai_lieu;

-- ===== 1) Cấu trúc bảng =====
-- Mỗi học phần do một khoa phụ trách. Số tín chỉ đổi sang số thập phân vì môn Kỹ năng mềm có 0.67 tín chỉ.
ALTER TABLE hoc_phan MODIFY so_tin_chi DECIMAL(4,2) NOT NULL DEFAULT 3;
ALTER TABLE hoc_phan ADD COLUMN IF NOT EXISTS ma_don_vi INT UNSIGNED NULL;
ALTER TABLE hoc_phan ADD CONSTRAINT fk_hp_don_vi FOREIGN KEY IF NOT EXISTS (ma_don_vi) REFERENCES don_vi(ma_don_vi)
    ON UPDATE CASCADE ON DELETE RESTRICT;
-- Mỗi giảng viên thuộc một khoa.
ALTER TABLE nguoi_dung ADD COLUMN IF NOT EXISTS ma_don_vi INT UNSIGNED NULL;
ALTER TABLE nguoi_dung ADD CONSTRAINT fk_nd_don_vi FOREIGN KEY IF NOT EXISTS (ma_don_vi) REFERENCES don_vi(ma_don_vi)
    ON UPDATE CASCADE ON DELETE RESTRICT;
-- Bản trước lưu ngành của giảng viên: chuyển sang khoa của ngành đó rồi bỏ cột cũ.
ALTER TABLE nguoi_dung ADD COLUMN IF NOT EXISTS ma_nganh INT UNSIGNED NULL;
UPDATE nguoi_dung u JOIN nganh n ON n.ma_nganh = u.ma_nganh SET u.ma_don_vi = n.ma_don_vi WHERE u.ma_don_vi IS NULL;
ALTER TABLE nguoi_dung DROP FOREIGN KEY IF EXISTS fk_nd_nganh;
ALTER TABLE nguoi_dung DROP COLUMN ma_nganh;

START TRANSACTION;      -- từ đây tới COMMIT: hoặc thành công hết, hoặc không đổi gì

-- ===== 2) Khoa / đơn vị (đã có thì bỏ qua) =====
INSERT IGNORE INTO don_vi (ten_don_vi) VALUES
('Trường Kỹ thuật và Công nghệ'),
('Khoa Lý luận chính trị'),
('Khoa Khoa học cơ bản'),
('Khoa Ngoại ngữ'),
('Khoa Kinh tế, Luật'),
('Trung tâm Giáo dục quốc phòng và an ninh'),
('Trung tâm Học liệu - Phát triển Dạy và Học');
SET @ktcn = (SELECT ma_don_vi FROM don_vi WHERE ten_don_vi = 'Trường Kỹ thuật và Công nghệ');
SET @llct = (SELECT ma_don_vi FROM don_vi WHERE ten_don_vi = 'Khoa Lý luận chính trị');
SET @khcb = (SELECT ma_don_vi FROM don_vi WHERE ten_don_vi = 'Khoa Khoa học cơ bản');
SET @nn = (SELECT ma_don_vi FROM don_vi WHERE ten_don_vi = 'Khoa Ngoại ngữ');
SET @kt = (SELECT ma_don_vi FROM don_vi WHERE ten_don_vi = 'Khoa Kinh tế, Luật');
SET @qp = (SELECT ma_don_vi FROM don_vi WHERE ten_don_vi = 'Trung tâm Giáo dục quốc phòng và an ninh');
SET @hl = (SELECT ma_don_vi FROM don_vi WHERE ten_don_vi = 'Trung tâm Học liệu - Phát triển Dạy và Học');

-- ===== 3) Học phần thật =====
INSERT INTO hoc_phan (ma_hoc_phan, ten_hoc_phan, so_tin_chi, ma_don_vi) VALUES
-- Trường Kỹ thuật và Công nghệ
('220228', 'Kỹ thuật lập trình', 4, @ktcn),
('220236', 'Thiết kế Web', 3, @ktcn),
('220237', 'Lý thuyết xếp hàng', 2, @ktcn),
('220239', 'Phân tích và thiết kế hệ thống thông tin', 3, @ktcn),
('220241', 'Đồ họa ứng dụng', 3, @ktcn),
('220265', 'Thực tập đồ án cơ sở ngành', 3, @ktcn),
('220267', 'Điện toán đám mây', 3, @ktcn),
('220126', 'An toàn và bảo mật thông tin', 3, @ktcn),
('220242', 'Cơ sở trí tuệ nhân tạo', 3, @ktcn),
('220269', 'Khai phá dữ liệu', 3, @ktcn),
('220057', 'Xử lý ảnh', 3, @ktcn),
('220243', 'Phát triển ứng dụng Web với mã nguồn mở', 3, @ktcn),
('220245', 'Tương tác người - máy', 3, @ktcn),
('220248', 'Máy học ứng dụng', 3, @ktcn),
('220266', 'Thực tập đồ án chuyên ngành', 3, @ktcn),
('220027', 'Quản trị mạng', 4, @ktcn),
('000002', 'Đồ án tốt nghiệp', 7, @ktcn),
-- Khoa Lý luận chính trị
('180001', 'Tư tưởng Hồ Chí Minh', 2, @llct),
('180053', 'Lịch sử Đảng Cộng sản Việt Nam', 2, @llct),
-- Khoa Khoa học cơ bản
('120004', 'Vật lý đại cương', 2, @khcb),
('450006', 'Tâm lý học đại cương', 2, @khcb),
-- Khoa Ngoại ngữ
('410291', 'Anh văn không chuyên 1', 3, @nn),
('410292', 'Anh văn không chuyên 2', 4, @nn),
('410293', 'Anh văn không chuyên 3', 3, @nn),
('410294', 'Anh văn không chuyên 4', 3, @nn),
-- Khoa Kinh tế, Luật
('430000', 'Nguyên lý kế toán', 2, @kt),
-- Trung tâm Giáo dục quốc phòng và an ninh
('190081', 'Học phần I: Đường lối QP và an ninh của ĐCSVN', 3, @qp),
('190083', 'Học phần III: Quân sự chung', 1, @qp),
('190084', 'Học phần IV: Kỹ thuật chiến đấu bộ binh và chiến thuật', 2, @qp),
-- Trung tâm Học liệu - Phát triển Dạy và Học
('150003', 'Kỹ năng mềm - Xây dựng Hồ sơ năng lực điện tử', 0.67, @hl),
('150004', 'Kỹ năng mềm - Đàm phán', 0.67, @hl),
('150005', 'Kỹ năng mềm - Giải quyết vấn đề', 0.67, @hl),
('150006', 'Kỹ năng mềm - Giao tiếp', 0.67, @hl),
('150007', 'Kỹ năng mềm - Kiểm soát sự căng thẳng', 0.67, @hl),
('150008', 'Kỹ năng mềm - Làm việc nhóm', 0.67, @hl),
('150010', 'Kỹ năng mềm - Quản lý tài chính cá nhân', 0.67, @hl),
('150011', 'Kỹ năng mềm - Quản lý thời gian và tổ chức công việc', 0.67, @hl),
('150012', 'Kỹ năng mềm - Thuyết trình', 0.67, @hl),
('150013', 'Kỹ năng mềm - Tìm kiếm thông tin và đọc hiểu tài liệu', 0.67, @hl),
('150014', 'Kỹ năng mềm - Tư duy phản biện', 0.67, @hl),
('150015', 'Kỹ năng mềm - Tư duy sáng tạo', 0.67, @hl),
('150016', 'Kỹ năng mềm - Bảo vệ môi trường', 0.67, @hl),
('150018', 'Kỹ năng mềm - Khởi nghiệp', 0.67, @hl)
ON DUPLICATE KEY UPDATE ten_hoc_phan = VALUES(ten_hoc_phan), so_tin_chi = VALUES(so_tin_chi), ma_don_vi = VALUES(ma_don_vi);

-- ===== 4) Đưa vào chương trình đào tạo ngành Công nghệ thông tin =====
INSERT IGNORE INTO nganh (ten_nganh, ma_don_vi) SELECT 'Công nghệ thông tin', @ktcn FROM DUAL
    WHERE NOT EXISTS (SELECT 1 FROM nganh WHERE ten_nganh = 'Công nghệ thông tin');
SET @cntt = (SELECT MIN(ma_nganh) FROM nganh WHERE ten_nganh = 'Công nghệ thông tin');
UPDATE chuong_trinh_dao_tao SET ten_ctdt = 'Chương trình đào tạo ngành Công nghệ thông tin'
    WHERE ten_ctdt = 'Chương trình đào tạo ngành Công nghệ thông tin (mẫu)';
INSERT INTO chuong_trinh_dao_tao (ten_ctdt, ma_nganh) SELECT 'Chương trình đào tạo ngành Công nghệ thông tin', @cntt FROM DUAL
    WHERE NOT EXISTS (SELECT 1 FROM chuong_trinh_dao_tao WHERE ten_ctdt = 'Chương trình đào tạo ngành Công nghệ thông tin');
SET @ctdt = (SELECT MIN(ma_ctdt) FROM chuong_trinh_dao_tao WHERE ten_ctdt = 'Chương trình đào tạo ngành Công nghệ thông tin');
INSERT IGNORE INTO ctdt_hoc_phan (ma_ctdt, ma_hoc_phan) SELECT @ctdt, ma_hoc_phan FROM hoc_phan WHERE ma_hoc_phan IN
('220228', '220236', '220237', '220239', '220241', '220265', '220267', '220126', '220242', '220269', '220057', '220243', '220245', '220248', '220266', '220027', '000002', '180001', '180053', '120004', '450006', '410291', '410292', '410293', '410294', '430000', '190081', '190083', '190084', '150003', '150004', '150005', '150006', '150007', '150008', '150010', '150011', '150012', '150013', '150014', '150015', '150016', '150018');

-- ===== 5) Bỏ học phần mẫu. Tài liệu và đề xuất đang gắn vào môn mẫu được chuyển sang môn thật gần nhất =====
CREATE TEMPORARY TABLE doi_ma (cu VARCHAR(20), ten VARCHAR(150), moi VARCHAR(20)) DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
INSERT INTO doi_ma VALUES
('HP001', 'Cơ sở dữ liệu', '220239'),
('HP002', 'Lập trình Web', '220236'),
('HP003', 'Phân tích thiết kế hệ thống', '220239'),
('HP004', 'An toàn và bảo mật thông tin', '220126'),
('HP005', 'Nhập môn công nghệ phần mềm', '220239'),
('HP006', 'Nguyên lý kế toán', '430000');
DELETE d FROM doi_ma d LEFT JOIN hoc_phan h ON h.ma_hoc_phan = d.cu AND h.ten_hoc_phan = d.ten WHERE h.ma_hoc_phan IS NULL;  -- môn bạn đã tự sửa tên thì không đụng tới
INSERT IGNORE INTO tai_lieu_hoc_phan (ma_tai_lieu, ma_hoc_phan) SELECT x.ma_tai_lieu, d.moi FROM tai_lieu_hoc_phan x JOIN doi_ma d ON d.cu = x.ma_hoc_phan;
-- Cột ma_hoc_phan không còn nếu bạn đã chạy de_xuat_nhieu_mon.sql, khi đó bỏ qua bước này (DO 0 = không làm gì)
SET @lenh = IF((SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'de_xuat_mua_sach' AND COLUMN_NAME = 'ma_hoc_phan') > 0,
    'UPDATE de_xuat_mua_sach x JOIN doi_ma d ON d.cu = x.ma_hoc_phan SET x.ma_hoc_phan = d.moi', 'DO 0');
PREPARE cau_lenh FROM @lenh;
EXECUTE cau_lenh;
DEALLOCATE PREPARE cau_lenh;
DELETE h FROM hoc_phan h JOIN doi_ma d ON d.cu = h.ma_hoc_phan;
DROP TEMPORARY TABLE doi_ma;
-- hai chương trình đào tạo mẫu còn lại: chỉ xóa khi không còn học phần nào
DELETE FROM chuong_trinh_dao_tao
    WHERE ten_ctdt IN ('Chương trình đào tạo ngành Kỹ thuật phần mềm (mẫu)', 'Chương trình đào tạo ngành Kế toán (mẫu)')
      AND ma_ctdt NOT IN (SELECT ma_ctdt FROM ctdt_hoc_phan);
-- học phần khác bạn tự thêm mà chưa có khoa: lấy khoa của ngành có môn đó
UPDATE hoc_phan h SET h.ma_don_vi = (SELECT MIN(n.ma_don_vi) FROM ctdt_hoc_phan ch
    JOIN chuong_trinh_dao_tao c ON c.ma_ctdt = ch.ma_ctdt JOIN nganh n ON n.ma_nganh = c.ma_nganh
    WHERE ch.ma_hoc_phan = h.ma_hoc_phan) WHERE h.ma_don_vi IS NULL;

-- ===== 6) Ba tài khoản giảng viên demo, mỗi người một khoa. =====
UPDATE IGNORE nguoi_dung SET ten_dang_nhap = 'gv_ngoaingu', ho_ten = 'Giảng viên Ngoại ngữ' WHERE ten_dang_nhap = 'gv_ktpm';   -- bản trước
INSERT INTO nguoi_dung (ten_dang_nhap, mat_khau_bam, ho_ten, vai_tro, ma_don_vi) VALUES
('gv_cntt',     '$2y$10$hzKjpZaK0npPwpxRbYrhqeBoFYoCJx/1eBhxZGuuh6vKJw5rs8spK', 'Giảng viên CNTT',      'giang_vien', @ktcn),
('gv_ketoan',   '$2y$10$hzKjpZaK0npPwpxRbYrhqeBoFYoCJx/1eBhxZGuuh6vKJw5rs8spK', 'Giảng viên Kế toán',   'giang_vien', @kt),
('gv_ngoaingu', '$2y$10$hzKjpZaK0npPwpxRbYrhqeBoFYoCJx/1eBhxZGuuh6vKJw5rs8spK', 'Giảng viên Ngoại ngữ', 'giang_vien', @nn)
ON DUPLICATE KEY UPDATE ma_don_vi = VALUES(ma_don_vi);

COMMIT;

-- ===== 7) Bảng kiểm tra =====
SELECT d.ten_don_vi AS khoa, COUNT(h.ma_hoc_phan) AS so_hoc_phan,
       (SELECT GROUP_CONCAT(u.ten_dang_nhap) FROM nguoi_dung u WHERE u.ma_don_vi = d.ma_don_vi) AS giang_vien
FROM don_vi d LEFT JOIN hoc_phan h ON h.ma_don_vi = d.ma_don_vi
GROUP BY d.ma_don_vi, d.ten_don_vi ORDER BY so_hoc_phan DESC;
