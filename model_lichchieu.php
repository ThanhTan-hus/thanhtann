<?php
namespace App\Models;

use CodeIgniter\Model;

class Model_lichchieu extends Model
{
    protected $table = 'lichchieu';
    protected $primaryKey = 'MaLich'; // ✅ đúng với cấu trúc bạn gửi

    protected $allowedFields = ['MaPhim', 'MaPhong', 'NgayChieu', 'GioChieu', 'GiaVe'];
}
