<?php
declare(strict_types=1);

class AuthController extends Controller
{
    protected bool $needLogin = false;

    public function login(): void
    {
        if (Auth::check()) {
            $this->redirect(url('home/index'));
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->requirePost();
            $u = trim((string)($_POST['ten_dang_nhap'] ?? ''));
            $p = (string)($_POST['mat_khau'] ?? '');
            if ($u === '' || $p === '') {
                flash('error', 'Vui lòng nhập tên đăng nhập và mật khẩu.');
            } elseif (Auth::attempt($u, $p)) {
                $this->redirect(url('home/index'));
            } elseif (Auth::$biTamDung) {
                flash('error', 'Tài khoản của bạn đang bị tạm dừng. Hãy liên hệ quản trị viên.');
            } else {
                flash('error', 'Tên đăng nhập hoặc mật khẩu không đúng.');
            }
            $this->keepOld(['ten_dang_nhap' => $u]);
        }
        $this->render('auth/login', ['title' => 'Đăng nhập']);
    }

    public function logout(): void
    {
        $this->requirePost();
        Auth::logout();
        flash('success', 'Bạn đã đăng xuất.');
        $this->redirect(url('auth/login'));
    }
}
