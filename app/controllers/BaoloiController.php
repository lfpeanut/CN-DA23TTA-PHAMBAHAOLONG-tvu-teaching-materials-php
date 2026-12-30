<?php
declare(strict_types=1);

/**
 * Báo tài liệu lỗi
 *  - gui():    mọi người đã đăng nhập (kể cả sinh viên) gửi báo lỗi từ trang chi tiết tài liệu
 *  - index():  quản trị viên xem danh sách
 *  - xuly():   quản trị viên đánh dấu đã xử lý / mở lại
 *  - delete(): quản trị viên xóa
 */
class BaoloiController extends Controller
{
    public function gui(): void
    {
        $this->requirePost();                       // chỉ nhận POST + kiểm tra mã CSRF
        $maTl = (int)($_POST['ma_tai_lieu'] ?? 0);
        $loai = (string)($_POST['loai_loi'] ?? '');
        $moTa = trim((string)($_POST['mo_ta'] ?? ''));
        $back = url('tailieu/show', ['id' => $maTl]);

        // Kiểm tra dữ liệu ở máy chủ, không tin vào trình duyệt
        if (!TaiLieu::find($maTl)) {
            $this->notFound();
        }
        if (!isset(LOAI_LOI[$loai])) {
            flash('error', 'Hãy chọn loại lỗi.');
        } elseif ($loai === 'khac' && $moTa === '') {
            flash('error', 'Với loại "Lỗi khác", hãy mô tả ngắn lỗi bạn gặp.');
        } elseif (mb_strlen($moTa) > 1000) {
            flash('error', 'Mô tả tối đa 1000 ký tự.');
        } elseif (BaoLoi::daBao($maTl, Auth::id(), $loai)) {
            flash('error', 'Bạn đã báo lỗi này rồi, quản trị viên đang xử lý.');
        } else {
            BaoLoi::create($maTl, Auth::id(), $loai, $moTa);
            flash('success', 'Cảm ơn bạn! Báo lỗi đã được gửi đến quản trị viên.');
        }
        $this->redirect($back);
    }

    public function index(): void
    {
        $this->requireRole('quan_tri');
        $tt = (string)($_GET['tt'] ?? 'moi');       // mặc định chỉ xem lỗi chưa xử lý
        if ($tt !== '' && !isset(TRANG_THAI_LOI[$tt])) {
            $tt = 'moi';
        }
        $this->render('baoloi/index', [
            'title' => 'Báo tài liệu lỗi',
            'rows'  => BaoLoi::list($tt),
            'tt'    => $tt,
        ]);
    }

    public function xuly(): void
    {
        $this->requireRole('quan_tri');
        $this->requirePost();
        $tt = (string)($_POST['trang_thai'] ?? '');
        if (isset(TRANG_THAI_LOI[$tt])) {
            BaoLoi::setStatus((int)($_POST['ma_bao_loi'] ?? 0), $tt);
            flash('success', $tt === 'da_xu_ly' ? 'Đã đánh dấu là đã xử lý.' : 'Đã mở lại báo lỗi.');
        }
        $this->redirect(url('baoloi/index', ['tt' => (string)($_POST['tt'] ?? 'moi')]));
    }

    public function delete(): void
    {
        $this->requireRole('quan_tri');
        $this->requirePost();
        BaoLoi::delete((int)($_POST['ma_bao_loi'] ?? 0));
        flash('success', 'Đã xóa báo lỗi.');
        $this->redirect(url('baoloi/index', ['tt' => (string)($_POST['tt'] ?? 'moi')]));
    }
}
