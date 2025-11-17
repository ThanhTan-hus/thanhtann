<?php
namespace App\Controllers;

use App\Models\Model_phim;
use CodeIgniter\Controller;

class C_phim extends Controller
{
public function index()
{
    $phimModel = new \App\Models\model_phim();

    // Lấy dữ liệu từ form tìm kiếm
    $keyword = $this->request->getGet('keyword');
    $theLoai = $this->request->getGet('theloai');
    $quocGia = $this->request->getGet('quocgia');

    // Bắt đầu lọc dữ liệu
    if (!empty($keyword)) {
        $phimModel->groupStart()
            ->like('TenPhim', $keyword)
            ->orLike('DienVien', $keyword)
            ->groupEnd();
    }

    if (!empty($theLoai)) {
        $phimModel->where('TheLoai', $theLoai);
    }

    if (!empty($quocGia)) {
        $phimModel->where('QuocGia', $quocGia);
    }

    // Lấy danh sách phim sau khi lọc
    $data['dsPhim'] = $phimModel->findAll();

    // Lấy danh sách thể loại & quốc gia (để hiển thị trong dropdown)
    $data['dsTheLoai'] = $phimModel->select('TheLoai')->distinct()->findAll();
    $data['dsQuocGia'] = $phimModel->select('QuocGia')->distinct()->findAll();

    // Truyền các biến vào View
    $data['keyword'] = $keyword;
    $data['theLoai'] = $theLoai;
    $data['quocGia'] = $quocGia;

    return view('v_phim_danhsach', $data);
}




    public function them()
    {
        return view('v_phim_them');
    }

    public function xuly_them()
    {
        $model = new Model_phim();
        $file = $this->request->getFile('HinhAnh');

        $tenFile = null;
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $tenFile = $file->getRandomName();
            $file->move('uploads/phim', $tenFile);
        }

        $data = [
            'TenPhim'   => $this->request->getPost('TenPhim'),
            'TheLoai'   => $this->request->getPost('TheLoai'),
            'DaoDien'   => $this->request->getPost('DaoDien'),
            'NSX'       => $this->request->getPost('NSX'),
            'ThoiLuong' => $this->request->getPost('ThoiLuong'),
            'QuocGia'   => $this->request->getPost('QuocGia'),
            'MoTa'      => $this->request->getPost('MoTa'),
            'DienVien'  => $this->request->getPost('DienVien'),
            'HinhAnh'   => $tenFile,
        ];

        $model->insert($data);
        return redirect()->to(base_url('c_phim'));
    }

    public function sua($id)
    {
        $model = new Model_phim();
        $p = $model->find($id);

        if (!$p) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Không tìm thấy phim');
        }

        $data['p'] = $p;
        return view('v_phim_sua', $data);
    }

    public function xuly_sua($id)
    {
        $model = new Model_phim();

        $data = [
            'TenPhim'   => $this->request->getPost('TenPhim'),
            'TheLoai'   => $this->request->getPost('TheLoai'),
            'DaoDien'   => $this->request->getPost('DaoDien'),
            'NSX'       => $this->request->getPost('NSX'),
            'ThoiLuong' => $this->request->getPost('ThoiLuong'),
            'QuocGia'   => $this->request->getPost('QuocGia'),
            'MoTa'      => $this->request->getPost('MoTa'),
            'DienVien'  => $this->request->getPost('DienVien'),
        ];

        $file = $this->request->getFile('HinhAnh');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $tenFile = $file->getRandomName();
            $file->move('uploads/phim', $tenFile);
            $data['HinhAnh'] = $tenFile;
        }

        $model->update($id, $data);
        return redirect()->to(base_url('c_phim'));
    }

    public function xoa($id)
    {
        $model = new Model_phim();
        $model->delete($id);
        return redirect()->to(base_url('c_phim'));
    }
public function chitiet($id)
{
    $model = new \App\Models\model_phim();
    $phim = $model->find($id);

    if (!$phim) {
        throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Không tìm thấy phim');
    }

    return view('v_chitiet_phim', ['phim' => $phim]);
}

}
