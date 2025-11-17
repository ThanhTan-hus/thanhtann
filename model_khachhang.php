<?php 
namespace App\Models;
use CodeIgniter\Model;

class model_khachhang extends Model
{
    protected $table = 'khachhang';
    protected $primaryKey = 'MaKH';
    protected $allowedFields = ['HoTen', 'NamSinh', 'Email', 'SoDienThoai'];

    // Lấy tất cả khách hàng
    public function getAllKhachHang()
    {
        return $this->orderBy('MaKH', 'ASC')->findAll();
    }

    // Tìm khách hàng theo tên
    public function timKhachHangTheoTen($ten)
    {
        return $this->like('HoTen', $ten)->findAll();
    }

    // Kiểm tra email đã tồn tại chưa
    public function kiemTraEmail($email)
    {
        return $this->where('Email', $email)->first();
    }
}
