<?php
namespace App\Controllers;

use App\Models\Model_phongchieu;
use CodeIgniter\Controller;

class C_phongchieu extends Controller
{
    protected $phong;

    public function __construct()
    {
        $this->phong = new Model_phongchieu();
    }

    // 🟢 Danh sách phòng chiếu
    public function index()
    {
        $data['dsPhong'] = $this->phong->findAll();
        return view('v_phong_danhsach', $data);
    }

    // 🟢 Form thêm
  public function form_them()
{
    if (!session()->get('logged_in') || session()->get('role') !== 'admin') {
            return redirect()->to(base_url('phongchieu'))
                ->with('error', '🚫 Chỉ quản trị viên mới có quyền quản trị!');
        }

    return view('v_phong_them');
}


    // 🟢 Xử lý thêm
    public function xuly_them()
    {
        if (!session()->get('logged_in') || session()->get('role') !== 'admin') {
            return redirect()->to(base_url('phongchieu'))
                ->with('error', '🚫 Chỉ quản trị viên mới có quyền quản trị!');
        }

        $data = [
            'TenPhong'  => $this->request->getPost('TenPhong'),
            'SoChoNgoi' => $this->request->getPost('SoChoNgoi'),
            'TrangThai' => $this->request->getPost('TrangThai'),
            'HangGhe'   => $this->request->getPost('HangGhe'),
        ];

        $this->phong->insert($data);
        return redirect()->to(base_url('phongchieu'))->with('success', '✅ Thêm phòng thành công!');
    }

    // 🟢 Form sửa
    public function form_sua($id)
    {
        if (!session()->get('logged_in') || session()->get('role') !== 'admin') {
            return redirect()->to(base_url('phongchieu'))
                ->with('error', '🚫 Chỉ quản trị viên mới có quyền quản trị!');
        }

        $data['phong'] = $this->phong->find($id);
        return view('v_phong_sua', $data);
    }

    // 🟢 Xử lý sửa
    public function xuly_sua($id)
    {
        if (!session()->get('logged_in') || session()->get('role') !== 'admin') {
            return redirect()->to(base_url('phongchieu'))
                ->with('error', '🚫 Chỉ quản trị viên mới có quyền quản trị!');
        }

        $data = [
            'TenPhong'  => $this->request->getPost('TenPhong'),
            'SoChoNgoi' => $this->request->getPost('SoChoNgoi'),
            'TrangThai' => $this->request->getPost('TrangThai'),
            'HangGhe'   => $this->request->getPost('HangGhe'),
        ];

        $this->phong->update($id, $data);
        return redirect()->to(base_url('phongchieu'))->with('success', '✅ Cập nhật phòng chiếu thành công!');
    }

    // 🟢 Xóa
    public function xoa($id)
    {
        if (!session()->get('logged_in') || session()->get('role') !== 'admin') {
            return redirect()->to(base_url('phongchieu'))
                ->with('error', '🚫 Chỉ quản trị viên mới có quyền quản trị!');
        }

        $this->phong->delete($id);
        return redirect()->to(base_url('phongchieu'))->with('success', '🗑️ Đã xóa phòng chiếu!');
    }
}
