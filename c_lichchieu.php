<?php
namespace App\Controllers;
use App\Models\Model_LichChieu;
use App\Models\Model_Phim;
use App\Models\Model_PhongChieu;
use CodeIgniter\Controller;

class C_LichChieu extends Controller
{
    public function index()
    {
        $lichModel = new Model_LichChieu();
        $data['dsLich'] = $lichModel
            ->select('lichchieu.*, phim.TenPhim, phongchieu.TenPhong')
            ->join('phim', 'phim.MaPhim = lichchieu.MaPhim', 'left')
            ->join('phongchieu', 'phongchieu.MaPhong = lichchieu.MaPhong', 'left')
            ->findAll();

        return view('v_lich_danhsach', $data);
    }

    public function them()
    {
        $phimModel = new Model_Phim();
        $phongModel = new Model_PhongChieu();
        $data['dsPhim'] = $phimModel->findAll();
        $data['dsPhong'] = $phongModel->findAll();
        return view('v_lich_them', $data);
    }

    public function xuly_them()
    {
        $lichModel = new Model_LichChieu();
        $lichModel->insert([
            'MaPhim' => $this->request->getPost('MaPhim'),
            'MaPhong' => $this->request->getPost('MaPhong'),
            'NgayChieu' => $this->request->getPost('NgayChieu'),
            'GioChieu' => $this->request->getPost('GioChieu'),
            'GiaVe' => $this->request->getPost('GiaVe')
        ]);

        return redirect()->to(base_url('lichchieu'));
    }

    public function sua($id)
    {
        $lichModel = new Model_LichChieu();
        $phimModel = new Model_Phim();
        $phongModel = new Model_PhongChieu();

        $data['lich'] = $lichModel->find($id);
        $data['dsPhim'] = $phimModel->findAll();
        $data['dsPhong'] = $phongModel->findAll();

        return view('v_lich_sua', $data);
    }

    public function xuly_sua($id)
    {
        $lichModel = new Model_LichChieu();
        $lichModel->update($id, [
            'MaPhim' => $this->request->getPost('MaPhim'),
            'MaPhong' => $this->request->getPost('MaPhong'),
            'NgayChieu' => $this->request->getPost('NgayChieu'),
            'GioChieu' => $this->request->getPost('GioChieu'),
            'GiaVe' => $this->request->getPost('GiaVe')
        ]);

        return redirect()->to(base_url('lichchieu'));
    }

    public function xoa($id)
    {
        $lichModel = new Model_LichChieu();
        $lichModel->delete($id);
        return redirect()->to(base_url('lichchieu'));
    }
}
