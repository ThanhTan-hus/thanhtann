<?php
namespace App\Controllers;
use CodeIgniter\Controller;
use App\Models\Model_User;

class C_Taikhoan extends Controller
{
    public function index()
    {
        return view('v_login');
    }

    public function xuly_dangnhap()
    {
        $session = session();
        $model = new Model_User();

        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        // 🔹 Nếu là admin
        if ($username === 'admin' && $password === '@Abc123') {
            $session->set('admin_logged_in', true);
            return redirect()->to(base_url('home')); // chuyển qua trang home chính
        }

        // 🔹 Nếu là user thường
        $user = $model->where('username', $username)->first();

        if ($user && password_verify($password, $user['password'])) {
            $session->set('user_logged_in', true);
            $session->set('username', $username);
            return redirect()->to(base_url('home'));
        } else {
            $session->setFlashdata('error', 'Tên đăng nhập hoặc mật khẩu không đúng!');
            return redirect()->to(base_url('c_taikhoan'));
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to(base_url('c_taikhoan'));
    }
}
