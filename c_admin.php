<?php
namespace App\Controllers;

use App\Models\Model_user;
use CodeIgniter\Controller;

class C_admin extends Controller
{
    public function index()
    {
        return view('v_login');
    }

    public function login()
    {
        $userModel = new Model_user();
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $user = $userModel->where('username', $username)->first();

        if ($user && password_verify($password, $user['password'])) {
            session()->set([
                'logged_in' => true,
                'username'  => $user['username'],
                'role'      => $user['role'],
            ]);
            return redirect()->to(base_url('home'));
        } else {
            return redirect()->back()->with('error', 'Sai tài khoản hoặc mật khẩu');
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to(base_url('c_admin'));
    }
}
