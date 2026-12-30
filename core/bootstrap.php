<?php
declare(strict_types=1);

define('ROOT', dirname(__DIR__));
$GLOBALS['config'] = require ROOT . '/config/config.php';

mb_internal_encoding('UTF-8');
date_default_timezone_set('Asia/Ho_Chi_Minh');

// Tự nạp lớp từ các thư mục core, models, controllers
spl_autoload_register(function (string $class): void {
    foreach (['/core/', '/app/models/', '/app/controllers/'] as $dir) {
        $file = ROOT . $dir . $class . '.php';
        if (is_file($file)) {
            require $file;
            return;
        }
    }
});

require ROOT . '/core/helpers.php';

// Cấu hình session an toàn
session_set_cookie_params([
    'lifetime' => 0,
    'path'     => '/',
    'httponly' => true,
    'samesite' => 'Lax',
    'secure'   => !empty($_SERVER['HTTPS']),
]);
session_name('KHO_TL');
session_start();

// Tiêu đề bảo mật cơ bản
header('X-Frame-Options: SAMEORIGIN');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: same-origin');
