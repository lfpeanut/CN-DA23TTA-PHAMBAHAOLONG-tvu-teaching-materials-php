<?php
declare(strict_types=1);

class DexuatController extends Controller
{
    public function index(): void
    {
        $this->requireRole('quan_tri', 'giang_vien');
        $this->render('dexuat/index', [
            'title'   => 'Đề xuất mua sách',
            'rows'    => DeXuat::list(Auth::is('quan_tri') ? null : Auth::id()),
            'hocPhan' => Lookup::hocPhan(),
            'hpChon'  => $_SESSION['old_hp'] ?? [],         // gửi lỗi thì giữ lại các môn vừa tích
        ]);
        unset($_SESSION['old_hp']);
    }

    public function save(): void
    {
        $this->requireRole('giang_vien', 'quan_tri');
        $this->requirePost();
        $hp  = array_values(array_unique(array_filter((array)($_POST['hoc_phan'] ?? []), 'is_string')));
        $ten = trim((string)($_POST['ten_sach'] ?? ''));
        $tg  = trim((string)($_POST['tac_gia'] ?? ''));
        $ly  = trim((string)($_POST['ly_do'] ?? ''));
        $err = [];
        if (!$hp) $err[] = 'Hãy chọn ít nhất một học phần.';
        elseif (array_diff($hp, array_column(Lookup::hocPhan(), 'ma_hoc_phan'))) $err[] = 'Có học phần không hợp lệ.';
        if ($ten === '' || mb_strlen($ten) > 255) $err[] = 'Tên sách là bắt buộc (tối đa 255 ký tự).';
        if ($tg === '' || mb_strlen($tg) > 255) $err[] = 'Tác giả là bắt buộc (tối đa 255 ký tự).';
        if ($ly === '' || mb_strlen($ly) > 2000) $err[] = 'Lý do đề xuất là bắt buộc (tối đa 2000 ký tự).';
        if ($err) {
            $this->keepOld($_POST);
            $_SESSION['old_hp'] = $hp;
            flash('error', implode(' ', $err));
        } else {
            DeXuat::create(Auth::id(), $hp, $ten, $tg, $ly);
            flash('success', 'Đã gửi đề xuất, trạng thái: chờ duyệt.');
        }
        $this->redirect(url('dexuat/index'));
    }

    /** Quản trị viên chấp nhận hoặc từ chối */
    public function duyet(): void
    {
        $this->requireRole('quan_tri');
        $this->requirePost();
        $st = (string)($_POST['trang_thai'] ?? '');
        if (!isset(TRANG_THAI[$st])) {
            flash('error', 'Trạng thái không hợp lệ.');
        } else {
            DeXuat::setStatus((int)($_POST['ma_de_xuat'] ?? 0), $st);
            flash('success', 'Đã cập nhật trạng thái đề xuất.');
        }
        $this->redirect(url('dexuat/index'));
    }

    public function delete(): void
    {
        $this->requireRole('quan_tri', 'giang_vien');
        $this->requirePost();
        DeXuat::delete((int)($_POST['ma_de_xuat'] ?? 0), Auth::is('quan_tri') ? null : Auth::id());
        flash('success', 'Đã xóa đề xuất.');
        $this->redirect(url('dexuat/index'));
    }
}
