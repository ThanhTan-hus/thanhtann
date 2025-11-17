<?php
namespace App\Models;
use CodeIgniter\Model;

class model_phim extends Model {
    protected $table = 'phim';
    protected $primaryKey = 'MaPhim';
    protected $allowedFields = ['TenPhim', 'TheLoai', 'ThoiLuong', 'MoTa', 'AnhPhim', 'TrangThai'];
}
