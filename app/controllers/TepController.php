<?php
declare(strict_types=1);

/** Tải tệp đính kèm (có kiểm tra đăng nhập) và xóa tệp */
class TepController extends Controller
{
    public function download(): void
    {
        $t = TaiLieu::tepFind((int)($_GET['id'] ?? 0)) ?? $this->notFound();
        $path = Upload::path($t['duong_dan']);
        if (!is_file($path)) {
            $this->notFound();
        }
        $name = preg_replace('/[\r\n"\\\\]+/', '_', $t['ten_tep']);
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . $name . '"; filename*=UTF-8\'\'' . rawurlencode($t['ten_tep']));
        header('Content-Length: ' . filesize($path));
        header('X-Content-Type-Options: nosniff');
        readfile($path);
        exit;
    }

    public function delete(): void
    {
        $this->requireRole('quan_tri', 'giang_vien');
        $this->requirePost();
        $t = TaiLieu::tepFind((int)($_POST['ma_tep'] ?? 0)) ?? $this->notFound();
        $this->requireQuyen(PhanQuyen::duocSua((int)$t['ma_tai_lieu']), 'Tệp này thuộc tài liệu ngoài các môn bạn được phân công nên bạn không xóa được.');
        // Trừ sách giấy, tài liệu luôn phải còn ít nhất 1 tệp; muốn thay tệp thì tải tệp mới lên trước rồi xóa tệp cũ
        if (TaiLieu::find((int)$t['ma_tai_lieu'])['loai_tai_lieu'] !== 'sach_giay' && count(TaiLieu::tep((int)$t['ma_tai_lieu'])) <= 1) {
            flash('error', 'Đây là tệp duy nhất của tài liệu nên không xóa được. Hãy tải tệp mới lên và lưu trước, rồi xóa tệp này.');
            $this->redirect(url('tailieu/edit', ['id' => $t['ma_tai_lieu']]));
        }
        TaiLieu::deleteTep((int)$t['ma_tep']);
        flash('success', 'Đã xóa tệp đính kèm.');
        $this->redirect(url('tailieu/edit', ['id' => $t['ma_tai_lieu']]));
    }
}
