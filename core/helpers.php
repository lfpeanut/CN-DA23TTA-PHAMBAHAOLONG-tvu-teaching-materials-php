<?php
declare(strict_types=1);

/** Mã hóa ký tự đặc biệt khi hiển thị (phòng chống XSS) */
function e(mixed $v): string
{
    return htmlspecialchars((string)$v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Tạo đường dẫn nội bộ: url('tailieu/show', ['id' => 3]) */
function url(string $route = '', array $params = []): string
{
    $q = ['r' => $route] + $params;
    return 'index.php?' . http_build_query($q);
}

function asset(string $path): string
{
    return 'public/' . ltrim($path, '/');
}

function config(string $key, mixed $default = null): mixed
{
    $v = $GLOBALS['config'];
    foreach (explode('.', $key) as $k) {
        if (!is_array($v) || !array_key_exists($k, $v)) {
            return $default;
        }
        $v = $v[$k];
    }
    return $v;
}

function flash(?string $type = null, ?string $msg = null): ?array
{
    if ($type !== null && $msg !== null) {
        $_SESSION['flash'] = ['type' => $type, 'msg' => $msg];
        return null;
    }
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}

function old(string $key, mixed $default = ''): string
{
    return e($_SESSION['old'][$key] ?? $default);
}

const LOAI_TAI_LIEU = [
    'sach_giay'          => 'Sách giấy',
    'giao_trinh_dien_tu' => 'Giáo trình điện tử',
    'slide'              => 'Slide bài giảng',
    'tep_noi_dung'       => 'Tệp nội dung',
];
const VAI_TRO = [
    'quan_tri'   => 'Quản trị viên',
    'giang_vien' => 'Giảng viên',
    'sinh_vien'  => 'Sinh viên',
];
const TRANG_THAI_TK = [
    'hoat_dong' => 'Hoạt động',
    'tam_dung'  => 'Tạm dừng',
];
const TRANG_THAI = [
    'cho_duyet' => 'Chờ duyệt',
    'chap_nhan' => 'Chấp nhận',
    'tu_choi'   => 'Từ chối',
];
const HE_DAO_TAO = [
    'dai_hoc_chinh_quy' => 'Đại học chính quy',
    'sau_dai_hoc'       => 'Sau đại học',
    'dao_tao_tu_xa'     => 'Đào tạo từ xa',
];

function he_dao_tao_ten(?string $ma): string
{
    return HE_DAO_TAO[(string)$ma] ?? '';
}

/** Môn chung: nằm trong CTĐT của từ 2 ngành trở lên. Môn riêng: chỉ 1 ngành. Không lưu vào CSDL mà tính từ số ngành nên không bao giờ lệch. */
const LOAI_MON = [
    'chung' => 'Môn chung',
    'rieng' => 'Môn riêng',
    'chua'  => 'Chưa xếp ngành',
];
function loai_mon(array $nganh): string
{
    return count($nganh) >= 2 ? 'chung' : ($nganh ? 'rieng' : 'chua');
}
/** Nhãn môn chung / môn riêng kèm tên các ngành. $nganh dạng [mã ngành => tên ngành] */
function nhan_mon(array $nganh): string
{
    $loai = loai_mon($nganh);
    return '<span class="nhan-mon"><span class="badge mon-' . $loai . '">' . e(LOAI_MON[$loai]) . '</span>'
         . ($nganh ? '<span>' . e(implode(', ', $nganh)) . '</span>' : '') . '</span>';
}

/** Số tín chỉ: CSDL lưu 3.00 và 0.67, hiển thị 3 và 0.67 */
function fmt_tc(mixed $v): string
{
    return is_numeric($v) ? (string)(float)$v : (string)$v;
}

function fmt_size(int $b): string
{
    if ($b >= 1048576) return round($b / 1048576, 1) . ' MB';
    if ($b >= 1024) return round($b / 1024) . ' KB';
    return $b . ' B';
}

/** Chỉ chấp nhận http/https cho đường dẫn OPAC (tránh javascript: ...) */
function safe_url(?string $u): ?string
{
    $u = trim((string)$u);
    if ($u === '') return null;
    return preg_match('#^https?://#i', $u) && filter_var($u, FILTER_VALIDATE_URL) ? $u : null;
}
function avatar_html(array $u, string $size = 'sm'): string
{
    if (!empty($u['anh'])) {
        $px = $size === 'lg' ? 88 : 32;
        return '<img class="avatar ' . e($size) . '" width="' . $px . '" height="' . $px . '" style="border-radius:50%;object-fit:cover" src="' . e(url('hoso/anh', ['v' => substr(md5((string)$u['anh']), 0, 8)])) . '" alt="">';    }
    $ten = trim((string)($u['ho_ten'] ?? ''));
    $ch = $ten !== '' ? mb_strtoupper(mb_substr($ten, mb_strrpos($ten, ' ') !== false ? mb_strrpos($ten, ' ') + 1 : 0, 1)) : '?';
    return '<span class="avatar ' . e($size) . '">' . e($ch) . '</span>';
}
/** Các loại lỗi người dùng có thể báo cho một tài liệu */
const LOAI_LOI = [
    'link_opac'     => 'Đường dẫn OPAC không mở được',
    'tep_loi'       => 'Tệp đính kèm không tải được / bị hỏng',
    'sai_thong_tin' => 'Thông tin tài liệu bị sai (tên, tác giả, học phần...)',
    'khac'          => 'Lỗi khác',
];
const TRANG_THAI_LOI = [
    'moi'      => 'Chưa xử lý',
    'da_xu_ly' => 'Đã xử lý',
];
