<?php
namespace App\Models;

use CodeIgniter\Model;

class model_user extends Model
{
    protected $table = 'users'; // Tên bảng chứa tài khoản
    protected $primaryKey = 'id';

    protected $allowedFields = ['username', 'password', 'role', 'email'];

    // Hàm thêm user mới (đăng ký)
    public function insertUser($data)
    {
        return $this->insert($data);
    }
}
