<?php
namespace App\Controllers;

use App\Models\Model_ve;
use CodeIgniter\Controller;

class C_ve extends Controller
{
    protected $ve;
    protected $db;

    public function __construct()
    {
        $this->ve = new Model_ve();
        $this->db = \Config\Database::connect();
    }
	// ✅ Chỉ admin mới được phép truy cập các thao tác quản lý
    private function checkAdmin()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to(base_url('auth'))
                ->with('error', 'Bạn cần đăng nhập để thực hiện chức năng này')
                ->send();
        }

        if (session()->get('role') !== 'admin') {
            return redirect()->to(base_url('home'))
                ->with('error', 'Chỉ quản trị viên mới được phép thao tác')
                ->send();
        }
    }
    // 🟢 Trang danh sách vé
    public function index()
    {
        $builder = $this->db->table('vexemphim v')
            ->select('v.*, p.TenPhong, k.HoTen AS TenKH')
            ->join('phongchieu p', 'p.MaPhong = v.MaPhong', 'left')
            ->join('khachhang k', 'k.MaKH = v.MaKH', 'left')
            ->orderBy('v.MaVe', 'DESC');

        $data['dsVe'] = $builder->get()->getResultArray();

        return view('v_ve_ds', $data);
    }

    // 🟢 Form thêm vé
    public function form_them()
    {
        $data['phong'] = $this->db->table('phongchieu')->get()->getResultArray();
        $data['khachhang'] = $this->db->table('khachhang')->get()->getResultArray();
        return view('v_ve_them', $data);
    }

    // 🟢 Xử lý thêm vé
    public function xuly_them()
    {
        $data = [
            'MaPhong'   => $this->request->getPost('MaPhong'),
            'HangGhe'   => $this->request->getPost('HangGhe'),
            'SoGhe'     => $this->request->getPost('SoGhe'),
            'MaKH'      => $this->request->getPost('MaKH'),
            'GiaVe'     => $this->request->getPost('GiaVe'),
            'NgayDat'   => $this->request->getPost('NgayDat'),
            'TinhTrang' => $this->request->getPost('TinhTrang'),
        ];

        $this->ve->insert($data);
        return redirect()->to(base_url('ve'))->with('success', 'Thêm vé thành công!');
    }

    // 🟢 Form sửa vé
    public function form_sua($id)
    {
        $data['ve'] = $this->ve->find($id);
        $data['phong'] = $this->db->table('phongchieu')->get()->getResultArray();
        $data['khachhang'] = $this->db->table('khachhang')->get()->getResultArray();
        return view('v_ve_sua', $data);
    }

    // 🟢 Xử lý sửa vé
    public function xuly_sua($id)
    {
        $data = [
            'MaPhong'   => $this->request->getPost('MaPhong'),
            'HangGhe'   => $this->request->getPost('HangGhe'),
            'SoGhe'     => $this->request->getPost('SoGhe'),
            'MaKH'      => $this->request->getPost('MaKH'),
            'GiaVe'     => $this->request->getPost('GiaVe'),
            'NgayDat'   => $this->request->getPost('NgayDat'),
            'TinhTrang' => $this->request->getPost('TinhTrang'),
        ];

        $this->ve->update($id, $data);
        return redirect()->to(base_url('ve'))->with('success', 'Cập nhật vé thành công!');
    }

    // 🟢 Xóa vé
    public function xoa($id)
    {
        $this->ve->delete($id);
        return redirect()->to(base_url('ve'))->with('success', 'Xóa vé thành công!');
    }
}
