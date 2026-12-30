-- Dữ liệu MẪU để chạy thử hệ thống (không phải dữ liệu thật của nhà trường).
-- Chạy sau schema.sql. Khi nhập dữ liệu thật, thay thế hoặc xóa các dòng này.
SET NAMES utf8mb4;
USE kho_tai_lieu;

-- Tài khoản mẫu: admin / admin123 ; gv01 / gv12345 ; sv01 / sv12345  (nên đổi mật khẩu sau khi đăng nhập)
INSERT INTO nguoi_dung (ten_dang_nhap, mat_khau_bam, ho_ten, vai_tro) VALUES
('admin', '$2y$10$/87c19kymBe51YVeq30iMeCPagm7A8W.C6VAg.b43uSgqtZ9Xglji', 'Quản trị viên', 'quan_tri'),
('gv01',  '$2y$10$hzKjpZaK0npPwpxRbYrhqeBoFYoCJx/1eBhxZGuuh6vKJw5rs8spK', 'Giảng viên mẫu', 'giang_vien'),
('sv01',  '$2y$10$unATeGMVej1npxTBTBjrmevZx35yxNXrNU/fA/NIF9LfXZvrPluUq', 'Sinh viên mẫu', 'sinh_vien');

INSERT INTO don_vi (ten_don_vi) VALUES
('Trường Kỹ thuật và Công nghệ'),
('Khoa Kinh tế, Luật'),
('Thư viện');

INSERT INTO nganh (ten_nganh, ma_don_vi) VALUES
('Công nghệ thông tin', 1),
('Kỹ thuật phần mềm', 1),
('Kế toán', 2);

INSERT INTO hoc_phan (ma_hoc_phan, ten_hoc_phan, so_tin_chi) VALUES
('HP001', 'Cơ sở dữ liệu', 3),
('HP002', 'Lập trình Web', 3),
('HP003', 'Phân tích thiết kế hệ thống', 3),
('HP004', 'An toàn và bảo mật thông tin', 3),
('HP005', 'Nhập môn công nghệ phần mềm', 3),
('HP006', 'Nguyên lý kế toán', 3);

INSERT INTO chuong_trinh_dao_tao (ten_ctdt, ma_nganh) VALUES
('Chương trình đào tạo ngành Công nghệ thông tin (mẫu)', 1),
('Chương trình đào tạo ngành Kỹ thuật phần mềm (mẫu)', 2),
('Chương trình đào tạo ngành Kế toán (mẫu)', 3);

INSERT INTO ctdt_hoc_phan (ma_ctdt, ma_hoc_phan) VALUES
(1,'HP001'),(1,'HP002'),(1,'HP003'),(1,'HP004'),
(2,'HP001'),(2,'HP002'),(2,'HP005'),
(3,'HP006');

INSERT INTO tai_lieu (ten_tai_lieu, tac_gia, loai_tai_lieu, duong_dan_opac, ky_hieu_xep_gia, ma_don_vi) VALUES
('Giáo trình Cơ sở dữ liệu (mẫu)', 'Tác giả mẫu A', 'sach_giay', 'https://opac.tvu.edu.vn', '005.74 GTC', 3),
('Giáo trình điện tử Lập trình Web (mẫu)', 'Tác giả mẫu B', 'giao_trinh_dien_tu', 'https://opac.tvu.edu.vn', NULL, 1),
('Slide bài giảng Phân tích thiết kế hệ thống (mẫu)', 'Giảng viên mẫu', 'slide', NULL, NULL, 1),
('An toàn thông tin mạng (mẫu)', 'Tác giả mẫu C', 'sach_giay', 'https://opac.tvu.edu.vn', '005.8 ATT', 3),
('Bài tập thực hành Lập trình Web (mẫu)', 'Giảng viên mẫu', 'tep_noi_dung', NULL, NULL, 1),
('Nguyên lý kế toán (mẫu)', 'Tác giả mẫu D', 'sach_giay', 'https://opac.tvu.edu.vn', '657 NLK', 2);

INSERT INTO tai_lieu_hoc_phan (ma_tai_lieu, ma_hoc_phan) VALUES
(1,'HP001'),(2,'HP002'),(3,'HP003'),(4,'HP004'),(5,'HP002'),(6,'HP006'),(1,'HP003');

INSERT INTO de_xuat_mua_sach (ma_nguoi_dung, ma_hoc_phan, ten_sach, tac_gia, ly_do, trang_thai) VALUES
(2, 'HP005', 'Sách đề xuất mẫu về công nghệ phần mềm', 'Tác giả mẫu E', 'Học phần chưa có giáo trình trong kho tài liệu.', 'cho_duyet');
