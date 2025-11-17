<?php
namespace App\Controllers;
use CodeIgniter\Controller;
use App\Models\model_home;

class c_home extends Controller
{
    public function index()
    {
        $session = session();
        $model = new model_home();
        $data['thongtin'] = $model->getThongTinRap();
        $data['danhmuc']  = $model->getDanhMuc();

        // ✅ Nếu admin đăng nhập -> truyền tên vào view
        $data['admin_username'] = $session->get('admin_username');
		
		

        return view('v_home', $data);
    }

    public function uploads($path)
    {
        $filePath = FCPATH . 'uploads/' . $path;

        if (file_exists($filePath)) {
            return $this->response->download($filePath, null)->setFileName(basename($filePath));
        } else {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
    }
}
