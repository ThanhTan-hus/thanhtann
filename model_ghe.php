<?php
namespace App\Models;

use CodeIgniter\Model;

class Model_ghe extends Model
{
    protected $table = 'ghe';
    protected $primaryKey = 'MaGhe';
    protected $allowedFields = ['MaPhong', 'Hang', 'SoGhe', 'TrangThai'];
}
