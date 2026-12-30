<?php
declare(strict_types=1);

/** Kiểm soát tệp tải lên: danh sách phần mở rộng cho phép, giới hạn dung lượng, kiểm tra MIME, đổi tên ngẫu nhiên */
class Upload
{
    /**
     * @return array{0: ?array, 1: ?string} [thông tin tệp đã lưu, thông báo lỗi]
     */
    public static function save(array $file): array
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return [null, null];                 // không chọn tệp: không phải lỗi
        }
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return [null, 'Tải tệp lên thất bại (mã lỗi ' . $file['error'] . ').'];
        }
        $cfg = config('upload');
        if ($file['size'] > $cfg['max_bytes']) {
            return [null, 'Tệp vượt quá dung lượng cho phép (' . fmt_size($cfg['max_bytes']) . ').'];
        }
        $orig = basename((string)$file['name']);
        $ext  = strtolower(pathinfo($orig, PATHINFO_EXTENSION));
        if (!isset($cfg['allowed'][$ext])) {
            return [null, 'Định dạng tệp không được phép. Chỉ nhận: ' . implode(', ', array_keys($cfg['allowed'])) . '.'];
        }
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        if (!in_array($mime, $cfg['allowed'][$ext], true)) {
            return [null, 'Nội dung tệp không khớp với định dạng .' . $ext . '.'];
        }
        if (!is_uploaded_file($file['tmp_name'])) {
            return [null, 'Tệp không hợp lệ.'];
        }
        if (!is_dir($cfg['dir'])) {
            mkdir($cfg['dir'], 0755, true);
        }
        $stored = bin2hex(random_bytes(16)) . '.' . $ext;   // tên ngẫu nhiên, không dùng tên người dùng đặt
        if (!move_uploaded_file($file['tmp_name'], $cfg['dir'] . '/' . $stored)) {
            return [null, 'Không lưu được tệp lên máy chủ.'];
        }
        return [['ten_tep' => mb_substr($orig, 0, 255), 'duong_dan' => $stored], null];
    }

    public static function delete(string $stored): void
    {
        $p = config('upload.dir') . '/' . basename($stored);
        if (is_file($p)) {
            unlink($p);
        }
    }

    public static function path(string $stored): string
    {
        return config('upload.dir') . '/' . basename($stored);
    }
}
