<?php
declare(strict_types=1);

/** Bộ định tuyến: index.php?r=controller/action */
class Router
{
    public static function dispatch(string $route): void
    {
        $parts = explode('/', trim($route, '/'));
        $ctrl  = strtolower($parts[0] ?? 'home');
        $act   = strtolower($parts[1] ?? 'index');

        // chỉ cho phép chữ cái thường và số để tránh nạp lớp tùy ý
        if (!preg_match('/^[a-z]+$/', $ctrl) || !preg_match('/^[a-z]+$/', $act)) {
            self::notFound();
        }
        $class = ucfirst($ctrl) . 'Controller';
        if (!class_exists($class) || !is_subclass_of($class, 'Controller')) {
            self::notFound();
        }
        $obj = new $class();
        if (!method_exists($obj, $act) || !(new ReflectionMethod($obj, $act))->isPublic()) {
            self::notFound();
        }
        $obj->$act();
    }

    private static function notFound(): never
    {
        http_response_code(404);
        exit('404 - Không tìm thấy trang.');
    }
}
