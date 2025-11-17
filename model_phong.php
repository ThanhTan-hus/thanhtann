<?php
namespace App\Models;
use CodeIgniter\Model;

class Model_phong extends Model
{
    protected $table = 'phongchieu';
    protected $primaryKey = 'MaPhong';
    protected $allowedFields = ['TenPhong', 'SoChoNgoi', 'TrangThai', 'HangGhe'];
}
