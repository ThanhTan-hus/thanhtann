<?php
namespace App\Controllers;

use App\Models\Model_user;
use CodeIgniter\Controller;

class C_auth extends Controller
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new Model_user();
    }

    // 🟢 Trang đăng nhập
    public function index()
    {
        return view('v_login');
    }

    // 🟢 Đăng nhập
    public function login()
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        // Tìm người dùng
        $user = $this->userModel->where('username', $username)->first();

        if (!$user) {
            return redirect()->back()->with('error', 'Tài khoản không tồn tại!');
        }

        // ✅ Cho phép admin đăng nhập với mật khẩu gốc "123456"
        $isAdminDefault = ($user['username'] === 'admin' && $password === '123456');

        // ✅ Kiểm tra mật khẩu (chấp nhận text thường hoặc hash)
        if (!($isAdminDefault || password_verify($password, $user['password']))) {
            return redirect()->back()->with('error', 'Sai mật khẩu!');
        }

        // Lưu session
        session()->set([
            'logged_in' => true,
            'username'  => $user['username'],
            'role'      => $user['role'],
        ]);

        // Chuyển hướng
        if ($user['role'] === 'admin') {
            return redirect()->to(base_url('home'))->with('success', 'Đăng nhập thành công (Admin)');
        } else {
            return redirect()->to(base_url('home'))->with('success', 'Đăng nhập thành công');
        }
    }

    // 🟢 Đăng xuất
    public function logout()
    {
        session()->destroy();
        return redirect()->to(base_url('c_auth'))->with('success', 'Đã đăng xuất!');
    }

    // 🟢 Trang đăng ký
    public function register()
    {
        return view('v_register');
    }

    // 🟢 Xử lý đăng ký
    public function process_register()
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');
        $confirm  = $this->request->getPost('confirm');

        if ($password !== $confirm) {
            return redirect()->back()->with('error', 'Mật khẩu xác nhận không khớp!');
        }

        // Kiểm tra trùng tên đăng nhập
        if ($this->userModel->where('username', $username)->first()) {
            return redirect()->back()->with('error', 'Tên đăng nhập đã tồn tại!');
        }

        // Mã hóa mật khẩu khi đăng ký
        $this->userModel->insert([
            'username' => $username,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'role'     => 'user'
        ]);

        return redirect()->to(base_url('c_auth'))->with('success', 'Đăng ký thành công, vui lòng đăng nhập!');
    }

    // 🟢 Tự tạo tài khoản admin mặc định (nếu chưa có)
    public function createDefaultAdmin()
    {
        $admin = $this->userModel->where('username', 'admin')->first();

        if (!$admin) {
            $this->userModel->insert([
                'username' => 'admin',
                'password' => '123456', // để dạng thường, cho phép đăng nhập trực tiếp
                'role'     => 'admin'
            ]);
        }
    }
}
