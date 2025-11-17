<?php
namespace App\Models;

use CodeIgniter\Model;

class Model_user extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $allowedFields = ['username', 'password', 'role'];
}
