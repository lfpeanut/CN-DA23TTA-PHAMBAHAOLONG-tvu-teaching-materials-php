# Website quản lý kho tài liệu giảng dạy – Đại học Trà Vinh

Công nghệ: HTML, CSS, JavaScript, PHP 8 (PDO), MySQL/MariaDB, mô hình MVC tự xây dựng (không dùng framework).

Chọn đúng một trong hai phần dưới đây:
- Web đã chạy được trên máy, chỉ cần cập nhật: làm **phần A**.
- Máy chưa có gì, hoặc muốn làm lại từ đầu: làm **phần B**.

`<thư mục web>` là nơi chứa mã nguồn, ví dụ `C:\xampp\htdocs\kho_tai_lieu`.

## A. Cập nhật web đang có (giữ dữ liệu)

> KHÔNG import `schema.sql` ở phần này. Tệp đó xóa các bảng cũ, bạn sẽ mất dữ liệu.

1. **Sao lưu.** Mở http://localhost/phpmyadmin, bấm `kho_tai_lieu` ở cột trái, tab **Xuất**, bấm nút **Xuất** cuối trang. Cất tệp vừa tải về. Chép thêm một bản thư mục web.
2. **Chép code.** Giải nén `du_lieu_thuc.zip`, chép đè tất cả vào `<thư mục web>`.
3. **Nhập `bao_loi.sql`.** Tab **Nhập** > chọn `<thư mục web>\database\bao_loi.sql` > bấm nút **Nhập** cuối trang. Cột trái có thêm bảng `bao_loi`.
4. **Nhập `du_lieu_thuc.sql`.** Làm như bước 3. Cuối trang hiện bảng đếm học phần theo khoa.
5. **Kiểm tra.** Mở http://localhost/kho_tai_lieu/, nhấn Ctrl + F5, đăng nhập `gv_ketoan` / `gv12345`, vào Thêm tài liệu. Chỉ thấy môn Nguyên lý kế toán là đúng.

Hai tệp ở bước 3 và 4 chạy lại nhiều lần không sao.

## B. Cài mới từ đầu

Cần đủ cả thư mục mã nguồn, không chỉ tệp cập nhật.

1. Cài XAMPP (PHP 8.0 trở lên), Start **Apache** và **MySQL**.
2. Chép thư mục `kho_tai_lieu` vào `htdocs` của XAMPP.
3. Mở http://localhost/phpmyadmin, vào tab **Nhập**, nhập lần lượt **đúng thứ tự**:

| Thứ tự | Tệp trong `database/` | Để làm gì |
|---|---|---|
| 1 | `schema.sql` | Tạo CSDL và 10 bảng (xóa bảng cũ nếu có) |
| 2 | `seed.sql` | Dữ liệu mẫu, tài khoản admin, sv01 |
| 3 | `bo_sung_he_dao_tao.sql` | Thêm cột hệ đào tạo cho CTĐT |
| 4 | `nang_cap_ho_so.sql` | Thêm các cột hồ sơ cá nhân |
| 5 | `bao_loi.sql` | Tạo bảng báo tài liệu lỗi |
| 6 | `du_lieu_thuc.sql` | 43 học phần thật, chia khoa, 3 tài khoản giảng viên, bỏ tài khoản mẫu gv01 |

4. Nếu tài khoản root của MySQL có mật khẩu, sửa mục `db` trong `config/config.php`.
5. Mở http://localhost/kho_tai_lieu/

## Tài khoản dùng thử

| Vai trò | Tên đăng nhập | Mật khẩu | Khoa |
|---|---|---|---|
| Quản trị viên | admin | admin123 | |
| Giảng viên | gv_cntt | gv12345 | Trường Kỹ thuật và Công nghệ |
| Giảng viên | gv_ketoan | gv12345 | Khoa Kinh tế, Luật |
| Giảng viên | gv_ngoaingu | gv12345 | Khoa Ngoại ngữ |
| Sinh viên | sv01 | sv12345 | |

Gán khoa cho giảng viên: đăng nhập admin > Quản trị > Tài khoản > Sửa.


## Chức năng
- Đăng nhập, đăng xuất, hồ sơ cá nhân, 3 vai trò.
- Trang chủ: giới thiệu kho, danh sách tài liệu, tài liệu mới thêm.
- Quản lý tài liệu: tên, tác giả, loại, khoa/trường, học phần, đường dẫn opac.tvu.edu.vn, ký hiệu xếp giá, slide, tệp nội dung. Phần chọn học phần có phân trang, lọc theo khoa.
- Tìm kiếm theo từ khóa, lọc theo học phần, ngành, khoa/trường, loại.
- Thống kê tài liệu theo môn.
- Xuất danh sách theo chương trình đào tạo (xem, tải CSV, in).
- Đề xuất mua sách.
- Báo tài liệu lỗi.
- Quản trị: khoa/trường, ngành, học phần, chương trình đào tạo, tài khoản.

## Phân quyền

| Việc | Sinh viên | Giảng viên | Quản trị viên |
|---|---|---|---|
| Tìm, xem tài liệu, xem thống kê, báo lỗi | Có | Có | Có |
| Thêm tài liệu | Không | Chỉ cho học phần của khoa mình | Có |
| Sửa tài liệu | Không | Khi có ít nhất 1 học phần của khoa mình | Có |
| Xóa tài liệu | Không | Khi mọi học phần đều của khoa mình | Có |
| Xuất danh sách, đề xuất mua sách | Không | Có | Có |
| Duyệt đề xuất, xử lý báo lỗi, quản trị | Không | Không | Có |

Cách kiểm tra: so `nguoi_dung.ma_don_vi` với `hoc_phan.ma_don_vi`, viết trong `app/models/PhanQuyen.php`.

## Cấu trúc mã nguồn (MVC)
```
index.php            Điểm vào, định tuyến index.php?r=controller/action
config/              Cấu hình CSDL, tệp tải lên
core/                Db (PDO), Router, Controller, Auth, Csrf, Upload, helpers
app/models/          TaiLieu, PhanQuyen, BaoLoi, DeXuat, Lookup, Table
app/controllers/     Xử lý yêu cầu
app/views/           Giao diện (layout + từng trang)
public/              css, js, img
uploads/             Tệp tải lên (không truy cập trực tiếp được)
database/            Các tệp SQL (xem bảng ở phần B)
```

## Biện pháp an toàn thông tin đã áp dụng
- SQL Injection: toàn bộ truy vấn dùng prepared statement (PDO, tắt giả lập), ký tự % và _ trong ô tìm kiếm được escape.
- XSS: mọi dữ liệu hiển thị đi qua `e()` (htmlspecialchars); đường dẫn OPAC chỉ nhận http/https.
- CSRF: mọi biểu mẫu POST có mã thông báo ngẫu nhiên, kiểm tra bằng `hash_equals`.
- Mật khẩu: `password_hash` / `password_verify`; tái tạo định danh session sau khi đăng nhập; cookie HttpOnly, SameSite=Lax.
- Phân quyền kiểm tra ở máy chủ trước mỗi chức năng (RBAC), không chỉ ẩn nút.
- Tệp tải lên: danh sách phần mở rộng cho phép, kiểm tra MIME bằng finfo, giới hạn dung lượng, đổi tên ngẫu nhiên, thư mục `uploads` cấm truy cập trực tiếp và tắt thực thi PHP; chỉ tải qua trang có kiểm tra đăng nhập.
- Xuất CSV: chống CSV injection (ô bắt đầu bằng = + - @ được thêm dấu nháy).
- Thư mục config, core, app, database có `.htaccess` chặn truy cập trực tiếp (Apache).

## Ghi chú
- 43 học phần lấy từ mục "Xem chương trình đào tạo" trên cổng thông tin sinh viên. Việc xếp môn vào khoa một phần dựa trên tên và mã môn, cần kiểm tra lại trước khi đưa vào báo cáo.
- Tài liệu có chữ "(mẫu)" là dữ liệu mẫu, không phải tài liệu thật của nhà trường.
- Hệ thống chưa kết nối trực tiếp với OPAC hoặc LMS, chỉ lưu đường dẫn.
- Khi triển khai thật cần bật HTTPS, đổi mật khẩu các tài khoản dùng thử và dùng tài khoản CSDL riêng thay cho root.
