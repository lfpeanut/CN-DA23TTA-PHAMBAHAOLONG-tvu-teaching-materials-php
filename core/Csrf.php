<?php
declare(strict_types=1);

/** Mã thông báo CSRF gắn vào mọi biểu mẫu POST */
class Csrf
{
    public static function token(): string
    {
        if (empty($_SESSION['csrf'])) {
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf'];
    }

    public static function field(): string
    {
        return '<input type="hidden" name="_csrf" value="' . e(self::token()) . '">';
    }

    public static function check(): bool
    {
        $t = $_POST['_csrf'] ?? '';
        return is_string($t) && $t !== '' && hash_equals(self::token(), $t);
    }
}
