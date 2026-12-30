<?php
declare(strict_types=1);

abstract class Controller
{
    /** Điều khiển có yêu cầu đăng nhập hay không (AuthController đặt false) */
    protected bool $needLogin = true;

    public function __construct()
    {
        if ($this->needLogin && !Auth::check()) {
            $this->redirect(url('auth/login'));
        }
        // Đang đăng nhập mà bị admin tạm dừng (hoặc xóa) tài khoản: đăng xuất ngay
        if ($this->needLogin && !Auth::conHoatDong()) {
            Auth::logout();
            flash('error', 'Tài khoản của bạn đã bị tạm dừng. Hãy liên hệ quản trị viên.');
            $this->redirect(url('auth/login'));
        }
    }

    /** Chỉ cho phép các vai trò được liệt kê, ngược lại trả về 403 */
    protected function requireRole(string ...$roles): void
    {
        if (!Auth::is(...$roles)) {
            http_response_code(403);
            $this->render('errors/403', ['title' => 'Không có quyền truy cập']);
            exit;
        }
    }

    /** Dừng lại với trang 403 nếu điều kiện không đúng (dùng khi quyền phụ thuộc dữ liệu, không chỉ vai trò) */
    protected function requireQuyen(bool $duoc, string $lyDo): void
    {
        if (!$duoc) {
            http_response_code(403);
            $this->render('errors/403', ['title' => 'Không có quyền truy cập', 'lyDo' => $lyDo]);
            exit;
        }
    }

    protected function requirePost(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Phương thức không hợp lệ.');
        }
        if (!$_POST && (int)($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
            http_response_code(413);
            exit('Dung lượng dữ liệu gửi lên vượt giới hạn của máy chủ (post_max_size / upload_max_filesize trong php.ini). Hãy chọn tệp nhỏ hơn hoặc tăng giới hạn.');
        }
        if (!Csrf::check()) {
            http_response_code(419);
            exit('Phiên làm việc không hợp lệ hoặc đã hết hạn (CSRF). Hãy quay lại và thử lại.');
        }
    }

    protected function render(string $view, array $data = []): void
    {
        extract($data, EXTR_SKIP);
        $viewFile = ROOT . '/app/views/' . $view . '.php';
        $withLayout = !str_starts_with($view, 'auth/');
        ob_start();
        require $viewFile;
        $content = ob_get_clean();
        $title ??= config('app_name');
        if ($withLayout) {
            require ROOT . '/app/views/layout.php';
        } else {
            require ROOT . '/app/views/layout_guest.php';
        }
        unset($_SESSION['old']);
    }

    protected function redirect(string $to): never
    {
        header('Location: ' . $to);
        exit;
    }

    /** Lưu dữ liệu vừa nhập để điền lại biểu mẫu khi có lỗi */
    protected function keepOld(array $post): void
    {
        $_SESSION['old'] = array_map(fn($v) => is_array($v) ? '' : (string)$v, $post);
    }

    protected function notFound(): never
    {
        http_response_code(404);
        $this->render('errors/404', ['title' => 'Không tìm thấy']);
        exit;
    }
}
