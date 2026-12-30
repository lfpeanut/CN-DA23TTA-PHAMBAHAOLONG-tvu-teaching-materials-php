<?php
declare(strict_types=1);

/** Trang chủ: giới thiệu, danh sách tài liệu, tài liệu mới thêm và số liệu tổng quan */
class HomeController extends Controller
{
    private const SO_DONG = 8;          // số tài liệu trong khung "Mới thêm"
    private const SO_TEN  = 1000;       // số tài liệu tối đa ở cột bên trái (để trang không quá nặng)

    public function index(): void
    {
        [$moi] = TaiLieu::search([], 1, self::SO_DONG);
        $this->render('home/index', [
            'title'    => 'Trang chủ',
            'counts'   => Lookup::counts(),
            'dsTen'    => TaiLieu::danhSach(self::SO_TEN),
            'moi'      => $moi,
        ]);
    }
}
