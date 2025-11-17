<?php
namespace App\Models;

use CodeIgniter\Model;

class model_home extends Model
{
    // Nếu bạn có bảng mặc định, đặt tên bảng ở đây (không bắt buộc nếu model chỉ trả dữ liệu tĩnh)
    protected $table = 'phim';
    protected $primaryKey = 'MaPhim';
    protected $allowedFields = [
        'MaPhim','TenPhim','TheLoai','DaoDien','NamSX','ThoiLuong','QuocGia','MoTa'
    ];

    public function getThongTinRap()
    {
        return [
            'tenRap' => 'Rạp chiếu phim Galala',
            'moTa'   => 'Hệ thống quản lý rạp chiếu phim hiện đại — xem, thêm, quản lý phim, lịch chiếu, phòng và vé.'
        ];
    }

    public function getDanhMuc()
    {
        return [
            ['icon' => '🎬', 'ten' => 'Phim',        'link' => site_url('phim')],
            ['icon' => '🏢', 'ten' => 'Phòng chiếu', 'link' => site_url('phong')],
            ['icon' => '💺', 'ten' => 'Ghế',         'link' => site_url('ghe')],
            ['icon' => '📅', 'ten' => 'Lịch chiếu',  'link' => site_url('lich')],
            ['icon' => '👤', 'ten' => 'Khách hàng',  'link' => site_url('khachhang')],
            ['icon' => '🎟️', 'ten' => 'Vé',         'link' => site_url('ve')],
        ];
    }
}
