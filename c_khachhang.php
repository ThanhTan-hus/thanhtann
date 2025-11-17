<?php

namespace App\Controllers;

use App\Models\model_khachhang;
use CodeIgniter\Controller;

class c_khachhang extends Controller
{
    protected $khModel;

    public function __construct()
    {
        $this->khModel = new model_khachhang();
        helper(['form', 'url']);
    }

    // ======= DANH SÁCH KHÁCH HÀNG =======
    public function index()
    {
        $data['khachhang'] = $this->khModel->findAll();
        return view('v_khachhang_ds', $data);
    }

    // ======= FORM THÊM =======
    public function them()
    {
        return view('v_khachhang_them');
    }

    // ======= XỬ LÝ THÊM =======
    public function xuly_them()
    {
        $hoten = trim($this->request->getPost('HoTen'));
        $namsinh = trim($this->request->getPost('NamSinh'));
        $email = trim($this->request->getPost('Email'));
        $sdt = trim($this->request->getPost('SoDienThoai'));

        if (empty($hoten) || empty($email) || empty($sdt)) {
           return redirect()->back()->with('error', '⚠️ Vui lòng nhập đầy đủ thông tin.');

        }

        // ✅ Kiểm tra email trùng
        if ($this->khModel->where('Email', $email)->first()) {
            return redirect()->back()->with('error', '❌ Email đã được sử dụng.');
        }

        // ✅ Thêm vào DB
        $this->khModel->insert([
            'HoTen' => $hoten,
            'NamSinh' => $namsinh,
            'Email' => $email,
            'SoDienThoai' => $sdt,
        ]);

        // ✅ Ghi log
        $db = \Config\Database::connect();
        $db->table('log_hoatdong')->insert([
            'TaiKhoan' => 'Hệ thống',
            'HanhDong' => 'Thêm khách hàng: ' . $hoten,
            'ThoiGian' => date('Y-m-d H:i:s')
        ]);

        return redirect()->to(base_url('khachhang'))->with('success', '✅ Thêm khách hàng thành công!');
    }

    // ======= KIỂM TRA EMAIL TRÙNG (AJAX) =======
    public function checkEmail($email)
    {
        $exists = $this->khModel->where('Email', $email)->first() ? true : false;
        return $this->response->setJSON(['exists' => $exists]);
    }

    // ======= SỬA =======
    public function sua($id)
    {
        $data['kh'] = $this->khModel->find($id);
        if (!$data['kh']) {
            return redirect()->to(base_url('khachhang'))->with('error', '❌ Không tìm thấy khách hàng.');
        }
        return view('v_khachhang_sua', $data);
    }

    // ======= XỬ LÝ SỬA =======
    public function xuly_sua($id)
    {
        $hoten = $this->request->getPost('HoTen');
        $nam = $this->request->getPost('NamSinh');
        $email = $this->request->getPost('Email');
        $sdt = $this->request->getPost('SoDienThoai');

        if (empty($hoten) || empty($email) || empty($sdt)) {
            return redirect()->back()->with('error', '⚠️ Vui lòng nhập đầy đủ thông tin.');
        }

        // Kiểm tra trùng email (ngoại trừ khách hàng hiện tại)
        $check = $this->khModel
            ->where('Email', $email)
            ->where('MaKH !=', $id)
            ->first();

        if ($check) {
            return redirect()->back()->with('error', '⚠️ Email đã được sử dụng bởi khách hàng khác.');
        }

        $this->khModel->update($id, [
            'HoTen' => $hoten,
            'NamSinh' => $nam,
            'Email' => $email,
            'SoDienThoai' => $sdt
        ]);

        $db = \Config\Database::connect();
        $db->table('log_hoatdong')->insert([
            'TaiKhoan' => 'Hệ thống',
            'HanhDong' => 'Sửa khách hàng: ' . $hoten,
            'ThoiGian' => date('Y-m-d H:i:s')
        ]);

        return redirect()->to(base_url('khachhang'))->with('success', '✅ Cập nhật thành công!');
    }

    // ======= XÓA =======
    public function xoa($id)
    {
        $kh = $this->khModel->find($id);
        if ($kh) {
            $this->khModel->delete($id);

            $db = \Config\Database::connect();
            $db->table('log_hoatdong')->insert([
                'TaiKhoan' => 'Hệ thống',
                'HanhDong' => 'Xóa khách hàng: ' . $kh['HoTen'],
                'ThoiGian' => date('Y-m-d H:i:s')
            ]);
        }

        return redirect()->to(base_url('khachhang'))->with('success', '🗑️ Xóa khách hàng thành công!');
    }
}
