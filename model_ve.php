<?php
namespace App\Models;

use CodeIgniter\Model;

class Model_ve extends Model
{
    protected $table = 'vexemphim';
    protected $primaryKey = 'MaVe';
    protected $allowedFields = [
        'MaPhong', 'HangGhe', 'SoGhe', 'MaKH', 'GiaVe', 'NgayDat', 'TinhTrang'
    ];
}
