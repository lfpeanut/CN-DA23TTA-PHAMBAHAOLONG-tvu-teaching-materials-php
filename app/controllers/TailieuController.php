<?php
declare(strict_types=1);

class TailieuController extends Controller
{
    /** Danh sách + tìm kiếm */
    public function index(): void
    {
        $f = [];
        foreach (['q', 'hp', 'nganh', 'dv', 'loai', 'mon'] as $k) {
            $f[$k] = trim((string)($_GET[$k] ?? ''));
        }
        $page = max(1, (int)($_GET['page'] ?? 1));
        $per  = (int)config('per_page');
        [$rows, $total] = TaiLieu::search($f, $page, $per);
        $this->render('tailieu/index', [
            'title'  => 'Tài liệu',
            'rows'   => $rows,
            'total'  => $total,
            'f'      => $f,
            'page'   => $page,
            'pages'  => max(1, (int)ceil($total / $per)),
            'hocPhan'=> Lookup::hocPhan(),
            'nganh'  => Lookup::nganh(),
            'donVi'  => Lookup::donVi(),
            'hpThuoc'=> Lookup::hocPhanThuoc(),
            'nganhMon' => Lookup::nganhCuaMon(),
            'monCuaTl' => TaiLieu::hocPhanCuaNhieu(array_column($rows, 'ma_tai_lieu')),
        ]);
    }

    public function show(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        $tl = TaiLieu::find($id) ?? $this->notFound();
        $this->render('tailieu/show', [
            'title'   => $tl['ten_tai_lieu'],
            'tl'      => $tl,
            'hocPhan' => TaiLieu::hocPhanOf($id),
            'nganhMon'=> Lookup::nganhCuaMon(),
            'tep'     => TaiLieu::tep($id),
            'lienQuan'=> TaiLieu::lienQuan($id),
        ]);
    }

    public function create(): void
    {
        $this->requireRole('quan_tri', 'giang_vien');
        if (Auth::is('giang_vien')) {
            $this->requireQuyen(PhanQuyen::khoa() !== null, 'Tài khoản của bạn chưa được gán khoa nên chưa thêm được tài liệu. Hãy liên hệ quản trị viên.');
            $this->requireQuyen(PhanQuyen::hocPhan() !== [], 'Bạn chưa được phân công môn nào nên chưa thêm được tài liệu. Hãy liên hệ quản trị viên.');
        }
        // giảng viên: chọn sẵn khoa của mình cho đỡ phải bấm
        $this->form(null, ['loai_tai_lieu' => 'sach_giay', 'ma_don_vi' => Auth::is('giang_vien') ? PhanQuyen::khoa()['ma_don_vi'] : ''],
            array_values(array_intersect([(string)($_GET['hp'] ?? '')], PhanQuyen::maHocPhan())));   // bấm "+ Thêm" ở trang thống kê: chọn sẵn môn đó
    }

    public function edit(): void
    {
        $this->requireRole('quan_tri', 'giang_vien');
        $id = (int)($_GET['id'] ?? 0);
        $tl = TaiLieu::find($id) ?? $this->notFound();
        $this->requireQuyen(PhanQuyen::duocSua($id), 'Tài liệu này không thuộc môn bạn được phân công nên bạn không sửa được.');
        $hp = array_column(TaiLieu::hocPhanOf($id), 'ma_hoc_phan');
        $this->form($id, $tl, $hp);
    }

    private function form(?int $id, array $tl, array $hpSelected): void
    {
        $this->render('tailieu/form', [
            'title'      => $id ? 'Sửa tài liệu' : 'Thêm tài liệu',
            'id'         => $id,
            'tl'         => $tl,
            'hpSelected' => $_SESSION['old_hp'] ?? $hpSelected,
            'tep'        => $id ? TaiLieu::tep($id) : [],
            'hocPhan'    => PhanQuyen::hocPhan(),          // giảng viên chỉ thấy học phần được phân công
            'khoaGv'     => Auth::is('giang_vien') ? PhanQuyen::khoa() : null,
            'hpKhac'     => $id ? $this->hocPhanNgoaiPhanCong($id) : [],
            'donVi'      => PhanQuyen::donVi($id ? (int)$tl['ma_don_vi'] : null),
        ]);
        unset($_SESSION['old_hp']);
    }

    /** Học phần ngoài phân công mà tài liệu đang gắn: giảng viên không được đổi, hệ thống giữ nguyên khi lưu */
    private function hocPhanNgoaiPhanCong(int $id): array
    {
        return array_values(array_diff(array_column(TaiLieu::hocPhanOf($id), 'ma_hoc_phan'), PhanQuyen::maHocPhan()));
    }

    /** Thêm mới hoặc cập nhật (POST) */
    public function save(): void
    {
        $this->requireRole('quan_tri', 'giang_vien');
        $this->requirePost();
        $id = ($_POST['ma_tai_lieu'] ?? '') !== '' ? (int)$_POST['ma_tai_lieu'] : null;
        $cu = null;                                 // bản đang lưu trong CSDL (khi sửa)
        if ($id !== null) {
            $cu = TaiLieu::find($id) ?? $this->notFound();
            $this->requireQuyen(PhanQuyen::duocSua($id), 'Tài liệu này không thuộc môn bạn được phân công nên bạn không sửa được.');
        }

        $d = [
            'ten_tai_lieu'    => trim((string)($_POST['ten_tai_lieu'] ?? '')),
            'tac_gia'         => trim((string)($_POST['tac_gia'] ?? '')),
            'loai_tai_lieu'   => (string)($_POST['loai_tai_lieu'] ?? ''),
            'duong_dan_opac'  => trim((string)($_POST['duong_dan_opac'] ?? '')),
            'ky_hieu_xep_gia' => trim((string)($_POST['ky_hieu_xep_gia'] ?? '')),
            'ma_don_vi'       => (string)($_POST['ma_don_vi'] ?? ''),
        ];
        $hp = array_values(array_filter((array)($_POST['hoc_phan'] ?? []), 'is_string'));

        $errors = [];
        if ($d['ten_tai_lieu'] === '' || mb_strlen($d['ten_tai_lieu']) > 255) $errors[] = 'Tên tài liệu là bắt buộc (tối đa 255 ký tự).';
        if ($d['tac_gia'] === '' || mb_strlen($d['tac_gia']) > 255) $errors[] = 'Tác giả là bắt buộc (tối đa 255 ký tự).';
        if (!isset(LOAI_TAI_LIEU[$d['loai_tai_lieu']])) $errors[] = 'Loại tài liệu không hợp lệ.';
        if ($d['duong_dan_opac'] !== '' && safe_url($d['duong_dan_opac']) === null) $errors[] = 'Đường dẫn OPAC phải bắt đầu bằng http:// hoặc https://.';
        if (mb_strlen($d['duong_dan_opac']) > 500) $errors[] = 'Đường dẫn OPAC quá dài.';
        if (mb_strlen($d['ky_hieu_xep_gia']) > 50) $errors[] = 'Ký hiệu xếp giá tối đa 50 ký tự.';
        if (!Db::val('SELECT 1 FROM don_vi WHERE ma_don_vi = ?', [(int)$d['ma_don_vi']])) $errors[] = 'Hãy chọn khoa/trường thành viên.';
        elseif (!in_array((int)$d['ma_don_vi'], array_map('intval', array_column(PhanQuyen::donVi($cu ? (int)$cu['ma_don_vi'] : null), 'ma_don_vi')), true)) $errors[] = 'Bạn không được chọn khoa/trường khác khoa của mình.';
        if (!$hp) $errors[] = 'Hãy chọn ít nhất một học phần mà tài liệu phục vụ.';
        else {
            $valid = array_column(Db::all('SELECT ma_hoc_phan FROM hoc_phan'), 'ma_hoc_phan');
            if (array_diff($hp, $valid)) $errors[] = 'Có học phần không hợp lệ.';
            // Phải kiểm tra ở máy chủ: ẩn học phần trên form thôi chưa đủ, người dùng có thể tự sửa dữ liệu gửi lên
            elseif ($ngoai = array_diff($hp, PhanQuyen::maHocPhan())) {
                $errors[] = 'Bạn không được phân công học phần: ' . implode(', ', $ngoai) . ' nên không thêm được tài liệu cho học phần đó.';
            }
        }

        // kiểm tra tệp trước khi lưu dữ liệu
        $files = [];
        $loiTep = false;
        foreach (['slide' => 'slide', 'noi_dung' => 'noi_dung'] as $field => $loai) {
            if (isset($_FILES[$field])) {
                [$saved, $err] = Upload::save($_FILES[$field]);
                if ($err) {
                    $loiTep = true;
                    $errors[] = ($field === 'slide' ? 'Slide bài giảng: ' : 'Tệp nội dung: ') . $err;
                }
                if ($saved) $files[] = $saved + ['loai' => $loai];
            }
        }

        // Phải có ít nhất 1 trong 2: slide hoặc tệp nội dung. Khi sửa, tệp đã đính kèm từ trước cũng được tính.
        // Sách giấy được miễn vì thường chỉ có ký hiệu xếp giá và link OPAC.
        if ($d['loai_tai_lieu'] !== 'sach_giay' && !$files && !$loiTep && !($id && TaiLieu::tep($id))) {
            $errors[] = 'Hãy chọn ít nhất một tệp: slide bài giảng hoặc tệp nội dung.';
        }

        if ($errors) {
            foreach ($files as $f) Upload::delete($f['duong_dan']);   // bỏ tệp đã lưu nếu biểu mẫu lỗi
            $this->keepOld($_POST);
            $_SESSION['old_hp'] = $hp;
            flash('error', implode(' ', $errors));
            $this->redirect($id ? url('tailieu/edit', ['id' => $id]) : url('tailieu/create'));
        }

        try {
            $id = TaiLieu::save($id, $d, $id ? array_merge($hp, $this->hocPhanNgoaiPhanCong($id)) : $hp);
            foreach ($files as $f) {
                TaiLieu::addTep($id, $f['ten_tep'], $f['duong_dan'], $f['loai']);
            }
        } catch (Throwable $e) {
            foreach ($files as $f) Upload::delete($f['duong_dan']);
            throw $e;
        }
        flash('success', 'Đã lưu tài liệu.');
        $this->redirect(url('tailieu/show', ['id' => $id]));
    }

    public function delete(): void
    {
        $this->requireRole('quan_tri', 'giang_vien');
        $this->requirePost();
        $id = (int)($_POST['ma_tai_lieu'] ?? 0);
        $this->requireQuyen(PhanQuyen::duocXoa($id), 'Tài liệu này có học phần bạn không được phân công nên bạn không xóa được.');
        TaiLieu::delete($id);
        flash('success', 'Đã xóa tài liệu.');
        $this->redirect(url('tailieu/index'));
    }
}
