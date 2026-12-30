<?php
declare(strict_types=1);

/** Quản lý danh mục (chỉ quản trị viên): khoa/trường, ngành, học phần, chương trình đào tạo */
class DanhmucController extends Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->requireRole('quan_tri');
    }

    private function entities(): array
    {
        return [
            'donvi' => [
                'title' => 'Khoa / Trường thành viên', 'pk' => 'ma_don_vi', 'autoPk' => true,
                'table' => new Table('don_vi', 'ma_don_vi', ['ten_don_vi'], 'ten_don_vi'),
                'fields' => [['ten_don_vi', 'Tên khoa / trường', 'text', 150]],
                'columns' => [['ten_don_vi', 'Tên khoa / trường']],
            ],
            'nganh' => [
                'title' => 'Ngành đào tạo', 'pk' => 'ma_nganh', 'autoPk' => true,
                'table' => new Table('nganh', 'ma_nganh', ['ten_nganh', 'ma_don_vi'], 'n.ten_nganh', true,
                    'n.*, d.ten_don_vi', 'nganh n JOIN don_vi d ON d.ma_don_vi = n.ma_don_vi'),
                'fields' => [['ten_nganh', 'Tên ngành', 'text', 150],
                             ['ma_don_vi', 'Thuộc khoa / trường', 'select', 0, fn() => array_column(Lookup::donVi(), 'ten_don_vi', 'ma_don_vi')]],
                'columns' => [['ten_nganh', 'Tên ngành'], ['ten_don_vi', 'Khoa / trường']],
            ],
            'hocphan' => [
                'title' => 'Học phần', 'pk' => 'ma_hoc_phan', 'autoPk' => false,
                'table' => new Table('hoc_phan', 'ma_hoc_phan', ['ten_hoc_phan', 'so_tin_chi', 'ma_don_vi'], 'h.ma_hoc_phan', false,
                    'h.*, d.ten_don_vi', 'hoc_phan h LEFT JOIN don_vi d ON d.ma_don_vi = h.ma_don_vi'),
                'fields' => [['ma_hoc_phan', 'Mã học phần', 'code', 20],
                             ['ten_hoc_phan', 'Tên học phần', 'text', 150],
                             ['so_tin_chi', 'Số tín chỉ', 'number', 0],
                             ['ma_don_vi', 'Khoa / trường phụ trách', 'select', 0, fn() => array_column(Lookup::donVi(), 'ten_don_vi', 'ma_don_vi')]],
                'columns' => [['ma_hoc_phan', 'Mã'], ['ten_hoc_phan', 'Tên học phần'], ['so_tin_chi', 'Tín chỉ'], ['ten_don_vi', 'Khoa / trường']],
            ],
        ];
    }

    /** Lấy cấu hình thực thể theo tham số e (chỉ nhận các khóa có sẵn) */
    private function ent(): array
    {
        $key = (string)($_GET['e'] ?? $_POST['e'] ?? '');
        $all = $this->entities();
        if ($key === 'ctdt') {
            return ['key' => 'ctdt'];
        }
        if (!isset($all[$key])) {
            $this->notFound();
        }
        return ['key' => $key] + $all[$key];
    }

    public function index(): void
    {
        $ent = $this->ent();
        if ($ent['key'] === 'ctdt') {
            $this->render('danhmuc/ctdt_index', ['title' => 'Chương trình đào tạo', 'rows' => Lookup::ctdt()]);
            return;
        }
        $this->render('danhmuc/index', ['title' => $ent['title'], 'ent' => $ent, 'rows' => $ent['table']->all(),
            'nganhMon' => $ent['key'] === 'hocphan' ? Lookup::nganhCuaMon() : []]);
    }

    public function create(): void
    {
        $this->formView(null);
    }

    public function edit(): void
    {
        $ent = $this->ent();
        $id = (string)($_GET['id'] ?? '');
        if ($ent['key'] === 'ctdt') {
            $row = Db::one('SELECT * FROM chuong_trinh_dao_tao WHERE ma_ctdt = ?', [(int)$id]) ?? $this->notFound();
        } else {
            $row = $ent['table']->find($id) ?? $this->notFound();
        }
        $this->formView($row);
    }

    private function formView(?array $row): void
    {
        $ent = $this->ent();
        if ($ent['key'] === 'ctdt') {
            $this->render('danhmuc/ctdt_form', [
                'title' => $row ? 'Sửa chương trình đào tạo' : 'Thêm chương trình đào tạo',
                'row' => $row ?? [], 'nganh' => Lookup::nganh(), 'hocPhan' => Lookup::hocPhan(),
                'selected' => $_SESSION['old_hp'] ?? ($row ? Lookup::ctdtHocPhan((int)$row['ma_ctdt']) : []),
            ]);
            unset($_SESSION['old_hp']);
            return;
        }
        $this->render('danhmuc/form', [
            'title' => ($row ? 'Sửa: ' : 'Thêm: ') . $ent['title'], 'ent' => $ent, 'row' => $row ?? [], 'isEdit' => (bool)$row,
            'ctdt' => $ent['key'] === 'hocphan' ? Lookup::ctdt() : [],
            'ctdtChon' => array_map('intval', $_SESSION['old']['ctdt'] ?? ($row && $ent['key'] === 'hocphan' ? Lookup::ctdtCuaMon((string)$row['ma_hoc_phan']) : [])),
        ]);
    }

    public function save(): void
    {
        $this->requirePost();
        $ent = $this->ent();
        $isEdit = ($_POST['_edit'] ?? '') === '1';

        if ($ent['key'] === 'ctdt') {
            $this->saveCtdt($isEdit);
            return;
        }
        $data = [];
        $err = [];
        foreach ($ent['fields'] as $f) {
            [$name, $label, $type, $max] = $f;
            $v = trim((string)($_POST[$name] ?? ''));
            if ($v === '') {
                $err[] = "$label là bắt buộc.";
            } elseif ($type === 'number' && (!is_numeric($v) || (float)$v <= 0 || (float)$v > 20)) {
                $err[] = "$label phải là số lớn hơn 0 và không quá 20 (ví dụ 3 hoặc 0.67).";
            } elseif ($type === 'code' && !preg_match('/^[A-Za-z0-9_.-]{1,20}$/', $v)) {
                $err[] = "$label chỉ gồm chữ, số, dấu - _ . (tối đa 20 ký tự).";
            } elseif ($type === 'select' && !array_key_exists($v, $f[4]())) {
                $err[] = "$label không hợp lệ.";
            } elseif ($max && mb_strlen($v) > $max) {
                $err[] = "$label tối đa $max ký tự.";
            }
            $data[$name] = $v;
        }
        // Riêng học phần: môn này nằm trong những CTĐT nào (từ đó suy ra thuộc ngành nào, môn chung hay môn riêng)
        $ctdt = [];
        if ($ent['key'] === 'hocphan') {
            $ctdt = array_map('intval', array_filter((array)($_POST['ctdt'] ?? []), 'is_string'));
            if (array_diff($ctdt, array_map('intval', array_column(Lookup::ctdt(), 'ma_ctdt')))) $err[] = 'Có chương trình đào tạo không hợp lệ.';
        }
        $pk = $ent['pk'];
        $back = url('danhmuc/' . ($isEdit ? 'edit' : 'create'), ['e' => $ent['key']] + ($isEdit ? ['id' => $_POST['_id'] ?? ''] : []));
        if ($err) {
            $this->keepOld($_POST);
            flash('error', implode(' ', $err));
            $this->redirect($back);
        }
        $pdo = Db::pdo();
        $pdo->beginTransaction();       // lưu môn và các ngành của môn cùng lúc: hoặc được hết, hoặc không lưu gì
        try {
            if ($isEdit) {
                $ent['table']->update((string)($_POST['_id'] ?? ''), $data);
            } else {
                $ent['table']->insert($data);
            }
            if ($ent['key'] === 'hocphan') {
                Lookup::luuCtdtCuaMon($isEdit ? (string)($_POST['_id'] ?? '') : $data[$pk], $ctdt);
            }
            $pdo->commit();
        } catch (PDOException $ex) {
            $pdo->rollBack();
            $this->keepOld($_POST);
            flash('error', $ex->getCode() === '23000' ? 'Dữ liệu bị trùng hoặc vi phạm ràng buộc (ví dụ đã tồn tại mã/tên này).' : 'Không lưu được dữ liệu.');
            $this->redirect($back);
        }
        flash('success', 'Đã lưu.');
        $this->redirect(url('danhmuc/index', ['e' => $ent['key']]));
    }

    private function saveCtdt(bool $isEdit): void
    {
        $id = $isEdit ? (int)($_POST['ma_ctdt'] ?? 0) : null;
        $ten = trim((string)($_POST['ten_ctdt'] ?? ''));
        $ng = (int)($_POST['ma_nganh'] ?? 0);
        $he = (string)($_POST['he_dao_tao'] ?? '');
        $hp = array_values(array_filter((array)($_POST['hoc_phan'] ?? []), 'is_string'));
        $err = [];
        if ($ten === '' || mb_strlen($ten) > 200) $err[] = 'Tên chương trình đào tạo là bắt buộc (tối đa 200 ký tự).';
        if (!Db::val('SELECT 1 FROM nganh WHERE ma_nganh = ?', [$ng])) $err[] = 'Hãy chọn ngành.';
        if (!isset(HE_DAO_TAO[$he])) $err[] = 'Hãy chọn bậc / hệ đào tạo.';
        $valid = array_column(Db::all('SELECT ma_hoc_phan FROM hoc_phan'), 'ma_hoc_phan');
        if (array_diff($hp, $valid)) $err[] = 'Có học phần không hợp lệ.';
        if ($err) {
            $this->keepOld($_POST);
            $_SESSION['old_hp'] = $hp;
            flash('error', implode(' ', $err));
            $this->redirect($isEdit ? url('danhmuc/edit', ['e' => 'ctdt', 'id' => $id]) : url('danhmuc/create', ['e' => 'ctdt']));
        }
        Lookup::saveCtdt($id, $ten, $ng, $he, $hp);
        flash('success', 'Đã lưu chương trình đào tạo.');
        $this->redirect(url('danhmuc/index', ['e' => 'ctdt']));
    }

    public function delete(): void
    {
        $this->requirePost();
        $ent = $this->ent();
        $id = (string)($_POST['id'] ?? '');
        try {
            if ($ent['key'] === 'ctdt') {
                Db::run('DELETE FROM chuong_trinh_dao_tao WHERE ma_ctdt = ?', [(int)$id]);
            } else {
                $ent['table']->delete($id);
            }
            flash('success', 'Đã xóa.');
        } catch (PDOException $ex) {
            flash('error', 'Không xóa được vì mục này đang được sử dụng ở nơi khác (ví dụ ngành còn chương trình đào tạo, đơn vị còn tài liệu).');
        }
        $this->redirect(url('danhmuc/index', ['e' => $ent['key']]));
    }
}
