<?php
declare(strict_types=1);

/** Xác thực bằng session và phân quyền theo vai trò (RBAC) */
class Auth
{
    public static function user(): ?array
    {
        return $_SESSION['user'] ?? null;
    }

    public static function check(): bool
    {
        return self::user() !== null;
    }

    public static function id(): int
    {
        return (int)(self::user()['ma_nguoi_dung'] ?? 0);
    }

    public static function role(): string
    {
        return (string)(self::user()['vai_tro'] ?? '');
    }

    public static function is(string ...$roles): bool
    {
        return in_array(self::role(), $roles, true);
    }

    /** true khi lần đăng nhập vừa rồi đúng mật khẩu nhưng tài khoản đang bị tạm dừng (để báo đúng lý do) */
    public static bool $biTamDung = false;

    /** Tài khoản đang đăng nhập còn dùng được không? Đọc từ CSDL mỗi lần mở trang nên admin tạm dừng là có hiệu lực ngay. */
    public static function conHoatDong(): bool
    {
        return Db::val('SELECT trang_thai FROM nguoi_dung WHERE ma_nguoi_dung = ?', [self::id()]) === 'hoat_dong';
    }

    /** Đăng nhập: trả về true nếu đúng tài khoản */
    public static function attempt(string $username, string $password): bool
    {
        $u = Db::one('SELECT * FROM nguoi_dung WHERE ten_dang_nhap = ?', [$username]);
        // luôn gọi password_verify để thời gian phản hồi không lộ việc tài khoản có tồn tại
        $hash = $u['mat_khau_bam'] ?? '$2y$10$usesomesillystringforsalt$2y$10$abcdefghijklmnopqrstuv';
        $ok = password_verify($password, $hash);
        if (!$u || !$ok) {
            return false;
        }
        if ($u['trang_thai'] === 'tam_dung') {      // chỉ kiểm tra sau khi đúng mật khẩu, để người lạ không dò được tài khoản nào đang bị dừng
            self::$biTamDung = true;
            return false;
        }
        session_regenerate_id(true);           // chống chiếm quyền phiên
        $_SESSION['user'] = [
            'ma_nguoi_dung' => (int)$u['ma_nguoi_dung'],
            'ten_dang_nhap' => $u['ten_dang_nhap'],
            'ho_ten'        => $u['ho_ten'],
            'vai_tro'       => $u['vai_tro'],
            'anh'           => $u['anh_dai_dien'] ?? null,
        ];
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
        if (password_needs_rehash($u['mat_khau_bam'], PASSWORD_DEFAULT)) {
            Db::run('UPDATE nguoi_dung SET mat_khau_bam = ? WHERE ma_nguoi_dung = ?',
                [password_hash($password, PASSWORD_DEFAULT), $u['ma_nguoi_dung']]);
        }
        return true;
    }

    public static function logout(): void
    {
        $_SESSION = [];
        session_regenerate_id(true);   // hủy phiên cũ, cấp định danh mới
    }
}
