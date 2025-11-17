<?php
namespace App\Controllers;

use App\Models\Model_ghe;
use CodeIgniter\Controller;

class C_ghe extends Controller
{
    protected $ghe;
    protected $db;

    public function __construct()
    {
        $this->ghe = new Model_ghe();
        $this->db = \Config\Database::connect();
    }

    // 🟢 Danh sách ghế
    public function index()
    {
        $data['dsGhe'] = $this->db->table('ghe g')
            ->select('g.MaGhe, g.MaPhong, g.Hang, g.SoGhe, g.TrangThai, p.TenPhong')
            ->join('phongchieu p', 'p.MaPhong = g.MaPhong', 'left')
            ->get()
            ->getResultArray();

        return view('v_ghe_ds', $data);
    }

    // 🟢 Form thêm ghế
    public function them()
    {
        $data['phong'] = $this->db->table('phongchieu')->get()->getResultArray();
        return view('v_ghe_them', $data);
    }

    // 🟢 Xử lý thêm ghế
    public function xuly_them()
    {
        $data = [
            'MaPhong' => $this->request->getPost('MaPhong'),
            'Hang' => $this->request->getPost('Hang'),
            'SoGhe' => $this->request->getPost('SoGhe'),
            'TrangThai' => $this->request->getPost('TrangThai'),
        ];

        $this->ghe->insert($data);
        return redirect()->to(base_url('ghe'))->with('success', 'Thêm ghế thành công!');
    }

    // 🟢 Form sửa ghế
    public function sua($id)
    {
        $data['ghe'] = $this->ghe->find($id);
        $data['phong'] = $this->db->table('phongchieu')->get()->getResultArray();
        return view('v_ghe_sua', $data);
    }

    // 🟢 Xử lý sửa ghế
    public function xuly_sua($id)
    {
        $data = [
            'MaPhong' => $this->request->getPost('MaPhong'),
            'Hang' => $this->request->getPost('Hang'),
            'SoGhe' => $this->request->getPost('SoGhe'),
            'TrangThai' => $this->request->getPost('TrangThai'),
        ];

        $this->ghe->update($id, $data);
        return redirect()->to(base_url('ghe'))->with('success', 'Cập nhật ghế thành công!');
    }

    // 🟢 Xóa ghế
    public function xoa($id)
    {
        $this->ghe->delete($id);
        return redirect()->to(base_url('ghe'))->with('success', 'Xóa ghế thành công!');
    }

    // 🟢 Xem sơ đồ ghế
    public function sodo($maPhong)
    {
        $phong = $this->db->table('phongchieu')->where('MaPhong', $maPhong)->get()->getRowArray();
        if (!$phong) {
            return redirect()->to(base_url('ghe'))->with('error', 'Phòng không tồn tại');
        }

        $soCho = $phong['SoChoNgoi'] ?? 0;
        $soHang = ceil($soCho / 10);
        $soCot = 10;

        $dsGhe = $this->ghe->where('MaPhong', $maPhong)->findAll();
        $gheDaCo = [];

        foreach ($dsGhe as $g) {
            $gheDaCo[$g['Hang'] . $g['SoGhe']] = $g['TrangThai'];
        }

        $hangs = range('A', chr(64 + $soHang));

        $data = [
            'phong' => $phong,
            'soHang' => $soHang,
            'soCot' => $soCot,
            'soCho' => $soCho,
            'hangs' => $hangs,
            'gheDaCo' => $gheDaCo
        ];

        return view('v_ghe_sodo', $data);
    }
}
