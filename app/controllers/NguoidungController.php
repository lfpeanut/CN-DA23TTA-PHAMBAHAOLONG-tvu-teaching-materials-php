<?php
declare(strict_types=1);

/** Quản lý tài khoản (chỉ quản trị viên) */
class NguoidungController extends Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->requireRole('quan_tri');
    }

    public function index(): void
    {
        $this->render('nguoidung/index', [
            'title' => 'Quản lý tài khoản',
            'rows'  => Db::all("SELECT u.ma_nguoi_dung, u.ten_dang_nhap, u.ho_ten, u.vai_tro, u.trang_thai, d.ten_don_vi,
                                     (SELECT GROUP_CONCAT(h.ten_hoc_phan ORDER BY h.ten_hoc_phan SEPARATOR ', ')
                                        FROM phan_cong p JOIN hoc_phan h ON h.ma_hoc_phan = p.ma_hoc_phan
                                       WHERE p.ma_nguoi_dung = u.ma_nguoi_dung) AS mon
                              FROM nguoi_dung u
                              LEFT JOIN don_vi d ON d.ma_don_vi = u.ma_don_vi
                              ORDER BY u.vai_tro, u.ten_dang_nhap"),
        ]);
    }

    public function create(): void
    {
        $this->form('Thêm tài khoản', ['vai_tro' => 'sinh_vien'], []);
    }

    public function edit(): void
    {
        $row = Db::one('SELECT ma_nguoi_dung, ten_dang_nhap, ho_ten, vai_tro, ma_don_vi FROM nguoi_dung WHERE ma_nguoi_dung = ?', [(int)($_GET['id'] ?? 0)]) ?? $this->notFound();
        $mon = array_column(Db::all('SELECT ma_hoc_phan FROM phan_cong WHERE ma_nguoi_dung = ?', [(int)$row['ma_nguoi_dung']]), 'ma_hoc_phan');
        $this->form('Sửa tài khoản', $row, $mon);
    }

    private function form(string $title, array $row, array $monChon): void
    {
        $this->render('nguoidung/form', [
            'title'   => $title,
            'row'     => $row,
            'donVi'   => Lookup::donVi(),
            'hocPhan' => Lookup::hocPhan(),
            'monChon' => $_SESSION['old_hp'] ?? $monChon,      // lưu lỗi thì giữ lại các môn vừa tích
        ]);
        unset($_SESSION['old_hp']);
    }

    public function save(): void
    {
        $this->requirePost();
        $id   = ($_POST['ma_nguoi_dung'] ?? '') !== '' ? (int)$_POST['ma_nguoi_dung'] : null;
        $user = trim((string)($_POST['ten_dang_nhap'] ?? ''));
        $name = trim((string)($_POST['ho_ten'] ?? ''));
        $role = (string)($_POST['vai_tro'] ?? '');
        $pass = (string)($_POST['mat_khau'] ?? '');
        // Chỉ giảng viên mới thuộc một khoa; vai trò khác luôn lưu NULL
        $khoa = $role === 'giang_vien' ? (int)($_POST['ma_don_vi'] ?? 0) : null;
        // Các môn phân công cho giảng viên; vai trò khác thì không có môn nào
        $mon = $role === 'giang_vien' ? array_values(array_unique(array_filter((array)($_POST['hoc_phan'] ?? []), 'is_string'))) : [];
        $err = [];
        if (!preg_match('/^[A-Za-z0-9_.]{3,50}$/', $user)) $err[] = 'Tên đăng nhập gồm 3-50 ký tự chữ, số, dấu _ hoặc . (không dấu, không khoảng trắng).';
        if ($name === '' || mb_strlen($name) > 100) $err[] = 'Họ tên là bắt buộc (tối đa 100 ký tự).';
        if (!isset(VAI_TRO[$role])) $err[] = 'Vai trò không hợp lệ.';
        if ($khoa !== null && !Db::val('SELECT 1 FROM don_vi WHERE ma_don_vi = ?', [$khoa])) $err[] = 'Hãy chọn khoa cho giảng viên.';
        elseif ($khoa !== null) {
            $cuaKhoa = array_column(Db::all('SELECT ma_hoc_phan FROM hoc_phan WHERE ma_don_vi = ?', [$khoa]), 'ma_hoc_phan');
            if ($ngoai = array_diff($mon, $cuaKhoa)) $err[] = 'Môn không thuộc khoa đã chọn: ' . implode(', ', $ngoai) . '. Hãy bỏ chọn các môn này hoặc đổi khoa.';
        }
        if ($id === null && strlen($pass) < 6) $err[] = 'Mật khẩu tối thiểu 6 ký tự.';
        if ($id !== null && $pass !== '' && strlen($pass) < 6) $err[] = 'Mật khẩu mới tối thiểu 6 ký tự.';
        if ($id !== null && $id === Auth::id() && $role !== 'quan_tri') $err[] = 'Không thể tự hạ quyền của chính mình.';
        $dup = Db::val('SELECT ma_nguoi_dung FROM nguoi_dung WHERE ten_dang_nhap = ?', [$user]);
        if ($dup && (int)$dup !== $id) $err[] = 'Tên đăng nhập đã tồn tại.';
        if ($err) {
            $this->keepOld($_POST);
            $_SESSION['old_hp'] = $mon;
            flash('error', implode(' ', $err));
            $this->redirect($id ? url('nguoidung/edit', ['id' => $id]) : url('nguoidung/create'));
        }
        if ($id === null) {
            Db::run('INSERT INTO nguoi_dung (ten_dang_nhap, mat_khau_bam, ho_ten, vai_tro, ma_don_vi) VALUES (?,?,?,?,?)',
                [$user, password_hash($pass, PASSWORD_DEFAULT), $name, $role, $khoa]);
            $this->luuPhanCong((int)Db::insertId(), $mon);
        } else {
            Db::run('UPDATE nguoi_dung SET ten_dang_nhap = ?, ho_ten = ?, vai_tro = ?, ma_don_vi = ? WHERE ma_nguoi_dung = ?', [$user, $name, $role, $khoa, $id]);
            $this->luuPhanCong($id, $mon);
            if ($pass !== '') {
                Db::run('UPDATE nguoi_dung SET mat_khau_bam = ? WHERE ma_nguoi_dung = ?', [password_hash($pass, PASSWORD_DEFAULT), $id]);
            }
            if ($id === Auth::id()) {
                $_SESSION['user']['ho_ten'] = $name;
                $_SESSION['user']['ten_dang_nhap'] = $user;
            }
        }
        flash('success', 'Đã lưu tài khoản.');
        $this->redirect(url('nguoidung/index'));
    }

    /** Ghi lại danh sách môn: xóa phân công cũ rồi thêm các môn đang chọn, trong một giao dịch để không bị mất giữa chừng */
    private function luuPhanCong(int $maGv, array $mon): void
    {
        $pdo = Db::pdo();
        $pdo->beginTransaction();
        try {
            Db::run('DELETE FROM phan_cong WHERE ma_nguoi_dung = ?', [$maGv]);
            foreach ($mon as $hp) {
                Db::run('INSERT INTO phan_cong (ma_nguoi_dung, ma_hoc_phan) VALUES (?,?)', [$maGv, $hp]);
            }
            $pdo->commit();
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    /** Tạm dừng hoặc mở lại tài khoản. Chỉ đổi trạng thái, không đụng tới tài liệu, phân công hay mật khẩu. */
    public function trangthai(): void
    {
        $this->requirePost();
        $id = (int)($_POST['ma_nguoi_dung'] ?? 0);
        $tt = (string)($_POST['trang_thai'] ?? '');
        $ten = Db::val('SELECT ten_dang_nhap FROM nguoi_dung WHERE ma_nguoi_dung = ?', [$id]) ?? $this->notFound();
        if (!isset(TRANG_THAI_TK[$tt])) {
            flash('error', 'Trạng thái không hợp lệ.');
        } elseif ($id === Auth::id()) {
            flash('error', 'Không thể tạm dừng tài khoản đang đăng nhập.');     // tránh admin tự khóa mình ở ngoài
        } else {
            Db::run('UPDATE nguoi_dung SET trang_thai = ? WHERE ma_nguoi_dung = ?', [$tt, $id]);
            flash('success', ($tt === 'tam_dung' ? 'Đã tạm dừng tài khoản ' : 'Đã mở lại tài khoản ') . $ten . '.');
        }
        $this->redirect(url('nguoidung/index'));
    }

    public function delete(): void
    {
        $this->requirePost();
        $id = (int)($_POST['ma_nguoi_dung'] ?? 0);
        if ($id === Auth::id()) {
            flash('error', 'Không thể xóa tài khoản đang đăng nhập.');
        } else {
            Db::run('DELETE FROM nguoi_dung WHERE ma_nguoi_dung = ?', [$id]);
            flash('success', 'Đã xóa tài khoản.');
        }
        $this->redirect(url('nguoidung/index'));
    }

    /** Mọi người dùng tự đổi mật khẩu */
}
