<?php
declare(strict_types=1);

class HosoController extends Controller
{
    private const COT = 'ten_dang_nhap, ho_ten, vai_tro, gioi_tinh, ngay_sinh, email, so_dien_thoai, anh_dai_dien';
    private const GIOI_TINH = ['nam' => 'Nam', 'nu' => 'Nữ', 'khac' => 'Khác'];
    private const ANH_TOI_DA = 2 * 1024 * 1024;
    private const ANH_CHO_PHEP = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp'];

    private static function thuMucAnh(): string
    {
        return config('upload.dir') . '/avatars';
    }

    public function index(): void
    {
        $tk = Db::one('SELECT ' . self::COT . ' FROM nguoi_dung WHERE ma_nguoi_dung = ?', [Auth::id()]) ?? $this->notFound();
        $this->render('hoso/index', ['title' => 'Thông tin cá nhân', 'tk' => $tk, 'gioiTinh' => self::GIOI_TINH]);
    }

    public function capnhat(): void
    {
        $this->requirePost();
        $ten = trim((string)($_POST['ho_ten'] ?? ''));
        $gt  = (string)($_POST['gioi_tinh'] ?? '');
        $ns  = trim((string)($_POST['ngay_sinh'] ?? ''));
        $em  = trim((string)($_POST['email'] ?? ''));
        $sdt = trim((string)($_POST['so_dien_thoai'] ?? ''));

        $err = [];
        if ($ten === '' || mb_strlen($ten) > 100) $err[] = 'Họ tên là bắt buộc (tối đa 100 ký tự).';
        if ($gt !== '' && !isset(self::GIOI_TINH[$gt])) $err[] = 'Giới tính không hợp lệ.';
        if ($ns !== '') {
            $d = DateTime::createFromFormat('Y-m-d', $ns);
            if (!$d || $d->format('Y-m-d') !== $ns || $d > new DateTime('today') || $d < new DateTime('1900-01-01')) {
                $err[] = 'Ngày sinh không hợp lệ.';
            }
        }
        if ($em !== '' && (mb_strlen($em) > 100 || !filter_var($em, FILTER_VALIDATE_EMAIL))) $err[] = 'Email không hợp lệ.';
        if ($sdt !== '' && !preg_match('/^[0-9+ ]{8,15}$/', $sdt)) $err[] = 'Số điện thoại chỉ gồm số (8–15 ký tự).';

        $cu  = (string)Db::val('SELECT anh_dai_dien FROM nguoi_dung WHERE ma_nguoi_dung = ?', [Auth::id()]);
        $anh = $cu !== '' ? $cu : null;
        if (!$err && !empty($_POST['xoa_anh'])) {
            $anh = null;
        }
        if (!$err && isset($_FILES['anh'])) {
            [$ten_anh, $loi] = $this->luuAnh($_FILES['anh']);
            if ($loi) $err[] = $loi;
            elseif ($ten_anh) $anh = $ten_anh;
        }

        if ($err) {
            $this->keepOld($_POST);
            flash('error', implode(' ', $err));
            $this->redirect(url('hoso/index'));
        }

        Db::run('UPDATE nguoi_dung SET ho_ten = ?, gioi_tinh = ?, ngay_sinh = ?, email = ?, so_dien_thoai = ?, anh_dai_dien = ? WHERE ma_nguoi_dung = ?',
            [$ten, $gt ?: null, $ns ?: null, $em ?: null, $sdt ?: null, $anh, Auth::id()]);
        if ($cu !== '' && $cu !== $anh) {
            @unlink(self::thuMucAnh() . '/' . basename($cu));
        }
        $_SESSION['user']['ho_ten'] = $ten;
        $_SESSION['user']['anh']    = $anh;
        flash('success', 'Đã lưu thông tin cá nhân.');
        $this->redirect(url('hoso/index'));
    }

    public function anh(): void
    {
        $f = (string)Db::val('SELECT anh_dai_dien FROM nguoi_dung WHERE ma_nguoi_dung = ?', [Auth::id()]);
        $p = self::thuMucAnh() . '/' . basename($f);
        $ext = strtolower(pathinfo($f, PATHINFO_EXTENSION));
        if ($f === '' || !is_file($p) || !isset(self::ANH_CHO_PHEP[$ext])) {
            $this->notFound();
        }
        header('Content-Type: ' . self::ANH_CHO_PHEP[$ext]);
        header('Content-Length: ' . filesize($p));
        header('X-Content-Type-Options: nosniff');
        header('Cache-Control: private, max-age=86400');
        readfile($p);
        exit;
    }

    public function doimatkhau(): void
    {
        $this->requirePost();
        $cu   = (string)($_POST['mat_khau_cu'] ?? '');
        $moi  = (string)($_POST['mat_khau_moi'] ?? '');
        $lai  = (string)($_POST['nhap_lai'] ?? '');
        $hash = (string)Db::val('SELECT mat_khau_bam FROM nguoi_dung WHERE ma_nguoi_dung = ?', [Auth::id()]);

        $err = '';
        if (!password_verify($cu, $hash))      $err = 'Mật khẩu hiện tại không đúng.';
        elseif (strlen($moi) < 6)              $err = 'Mật khẩu mới tối thiểu 6 ký tự.';
        elseif ($moi !== $lai)                 $err = 'Mật khẩu nhập lại không khớp.';
        elseif ($moi === $cu)                  $err = 'Mật khẩu mới phải khác mật khẩu hiện tại.';

        if ($err !== '') {
            flash('error', $err);
            $this->redirect(url('hoso/index'));
        }
        Db::run('UPDATE nguoi_dung SET mat_khau_bam = ? WHERE ma_nguoi_dung = ?', [password_hash($moi, PASSWORD_DEFAULT), Auth::id()]);
        session_regenerate_id(true);
        flash('success', 'Đã đổi mật khẩu.');
        $this->redirect(url('hoso/index'));
    }

    private function luuAnh(array $file): array
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) return [null, null];
        if ($file['error'] !== UPLOAD_ERR_OK) return [null, 'Tải ảnh thất bại (mã lỗi ' . $file['error'] . ').'];
        if ($file['size'] > self::ANH_TOI_DA) return [null, 'Ảnh tối đa 2 MB.'];
        $ext  = strtolower(pathinfo((string)$file['name'], PATHINFO_EXTENSION));
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        if (!isset(self::ANH_CHO_PHEP[$ext]) || self::ANH_CHO_PHEP[$ext] !== $mime || @getimagesize($file['tmp_name']) === false) {
            return [null, 'Ảnh phải là JPG, PNG hoặc WEBP hợp lệ.'];
        }
        $dir = self::thuMucAnh();
        if (!is_dir($dir)) mkdir($dir, 0755, true);
        $ten = bin2hex(random_bytes(16)) . '.' . $ext;
        if (!move_uploaded_file($file['tmp_name'], $dir . '/' . $ten)) return [null, 'Không lưu được ảnh lên máy chủ.'];
        return [$ten, null];
    }
}