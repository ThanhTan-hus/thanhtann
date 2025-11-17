<?php
namespace App\Controllers;
use App\Models\model_phim;
use App\Models\model_lichchieu;
use App\Models\model_ghe;
use App\Models\model_ve_galala;

class c_datve extends BaseController
{
    protected $phim;
    protected $lich;
    protected $ghe;
    protected $ve;

    public function __construct() {
        $this->phim = new model_phim();
        $this->lich = new model_lichchieu();
        $this->ghe = new model_ghe();
        $this->ve = new model_ve_galala();
    }

    // Giao diện chọn phim / phòng / suất chiếu
    public function index() {
        $data['ds_phim'] = $this->phim->findAll();
        $data['ds_lich'] = $this->lich
            ->select('lichchieu.*, phim.TenPhim, phongchieu.TenPhong')
            ->join('phim', 'phim.MaPhim = lichchieu.MaPhim')
            ->join('phongchieu', 'phongchieu.MaPhong = lichchieu.MaPhong')
            ->findAll();

        return view('ve_dat_ve_galala', $data);
    }

    // Chọn ghế theo suất chiếu
    public function chon_ghe($maLichChieu) {
        $lich = $this->lich->find($maLichChieu);
        $data['lich'] = $lich;
        $data['ghe_trong'] = $this->ghe->getGheTrong($lich['MaPhong']);
        return view('ve_chon_ghe_galala', $data);
    }

    // Xử lý đặt vé
    public function dat_ve() {
        $maLich = $this->request->getPost('MaLichChieu');
        $maPhim = $this->request->getPost('MaPhim');
        $maGhe = $this->request->getPost('MaGhe');
        $gia = $this->request->getPost('GiaVe');

        $this->ve->insert([
            'MaPhim' => $maPhim,
            'MaLichChieu' => $maLich,
            'MaGhe' => $maGhe,
            'TongTien' => $gia,
            'TrangThai' => 'Đã đặt'
        ]);

        $this->ghe->capNhatTrangThai($maGhe, 'Đã đặt');

        return redirect()->to(base_url('datve'))->with('success', 'Đặt vé thành công!');
    }
}
