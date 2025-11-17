<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// 🔹 Trang mặc định → Trang chủ
$routes->get('/', 'c_home::index');
$routes->get('/', 'Home::index');


// 🔹 Trang chủ
$routes->get('home', 'c_home::index');
$routes->get('c_home', 'c_home::index');

// 🔹 Trang đăng nhập người dùng (nếu có)
//$routes->get('login', 'c_taikhoan::index');
//$routes->post('login/check', 'c_taikhoan::check');

// 🔹 Trang quản trị (Admin)
$routes->get('c_admin', 'C_admin::index');
$routes->post('c_admin/login', 'C_admin::login');
$routes->get('c_admin/logout', 'C_admin::logout');


// Đăng nhập / đăng xuất
// ✅ Đăng nhập - đăng ký - đăng xuất
$routes->get('c_auth', 'C_auth::index');                     // Form đăng nhập
$routes->post('c_auth/login', 'C_auth::login');              // Xử lý đăng nhập
$routes->get('c_auth/logout', 'C_auth::logout');             // Đăng xuất
$routes->get('c_auth/register', 'C_auth::register');         // Form đăng ký
$routes->post('c_auth/process_register', 'C_auth::process_register'); // Xử lý đăng ký
$routes->get('c_auth/createDefaultAdmin', 'C_auth::createDefaultAdmin'); // Tạo admin mặc định
   
;

// ====== QUẢN LÝ PHIM ======
$routes->get('phim', 'C_phim::index');
$routes->get('phim/them', 'C_phim::them');
$routes->post('phim/xuly_them', 'C_phim::xuly_them');
$routes->get('phim/sua/(:num)', 'C_phim::sua/$1');
$routes->post('phim/xuly_sua/(:num)', 'C_phim::xuly_sua/$1');
$routes->get('phim/xoa/(:num)', 'C_phim::xoa/$1');
$routes->get('phim/chitiet/(:num)', 'C_phim::chitiet/$1');

// (và thêm alias c_phim nếu bạn đang dùng tên đó)
$routes->get('c_phim', 'C_phim::index');
$routes->get('c_phim/them', 'C_phim::them');
$routes->post('c_phim/xuly_them', 'C_phim::xuly_them');
$routes->get('c_phim/sua/(:num)', 'C_phim::sua/$1');
$routes->post('c_phim/xuly_sua/(:num)', 'C_phim::xuly_sua/$1');
$routes->get('c_phim/xoa/(:num)', 'C_phim::xoa/$1');
$routes->get('c_phim/chitiet/(:num)', 'C_phim::chitiet/$1');
// ================== QUẢN LÝ PHÒNG CHIẾU ==================
// 🏢 QUẢN LÝ PHÒNG CHIẾU

/// 🟣 ROUTES cho Quản lý Phòng Chiếu
$routes->get('phongchieu', 'C_phongchieu::index'); // Trang danh sách
$routes->get('phongchieu/them', 'C_phongchieu::form_them'); // Trang form thêm
$routes->post('phongchieu/xuly_them', 'C_phongchieu::xuly_them'); // Xử lý thêm
$routes->get('phongchieu/sua/(:num)', 'C_phongchieu::form_sua/$1'); // Trang sửa
$routes->post('phongchieu/xuly_sua/(:num)', 'C_phongchieu::xuly_sua/$1'); // Xử lý sửa
$routes->get('phongchieu/xoa/(:num)', 'C_phongchieu::xoa/$1'); // Xóa phòng chiếu

// ========== GHẾ ==========
$routes->get('ghe', 'c_ghe::index');
$routes->get('ghe/them', 'c_ghe::them');
$routes->post('ghe/xuly_them', 'c_ghe::xuly_them');
$routes->get('ghe/sua/(:num)', 'c_ghe::sua/$1');
$routes->post('ghe/xuly_sua/(:num)', 'c_ghe::xuly_sua/$1');
$routes->get('ghe/xoa/(:num)', 'c_ghe::xoa/$1');
$routes->get('ghe', 'C_ghe::index');
$routes->get('ghe/(:num)', 'C_ghe::sodo/$1');
$routes->post('ghe/capnhat', 'C_ghe::capnhat');
$routes->get('ghe/danhsach/(:num)', 'C_ghe::show/$1'); 
$routes->get('ghe/sodo/(:num)', 'C_ghe::sodo/$1');
$routes->get('ghe/show/(:num)', 'C_ghe::show/$1');


// Trang danh sách phòng
// 🪑 ROUTES QUẢN LÝ GHẾ
$routes->get('ghe', 'C_ghe::index');
$routes->get('ghe/sodo/(:num)', 'C_ghe::sodo/$1');
$routes->get('ghe/show/(:num)', 'C_ghe::show/$1'); // alias của sodo
$routes->post('ghe/capnhat_trangthai', 'C_ghe::capnhat_trangthai');
$routes->get('ghe/xoa/(:num)', 'C_ghe::xoa/$1');

//================LỊCH CHIẾU=======================
$routes->get('lichchieu', 'C_LichChieu::index');
$routes->get('lichchieu/them', 'C_LichChieu::them');
$routes->post('lichchieu/xuly_them', 'C_LichChieu::xuly_them');
$routes->get('lichchieu/sua/(:num)', 'C_LichChieu::sua/$1');
$routes->post('lichchieu/xuly_sua/(:num)', 'C_LichChieu::xuly_sua/$1');
$routes->get('lichchieu/xoa/(:num)', 'C_LichChieu::xoa/$1');
// ================== QUẢN LÝ KHÁCH HÀNG ==================
// ======================= KHÁCH HÀNG =======================

$routes->get('khachhang', 'c_khachhang::index');
$routes->get('khachhang/them', 'c_khachhang::them');
$routes->post('khachhang/xuly_them', 'c_khachhang::xuly_them');
$routes->get('khachhang/sua/(:num)', 'c_khachhang::sua/$1');
$routes->post('khachhang/xuly_sua/(:num)', 'c_khachhang::xuly_sua/$1');
$routes->get('khachhang/xoa/(:num)', 'c_khachhang::xoa/$1');
// ======== ROUTE CHO VÉ XEM PHIM ========

// 🟢 Route cho vé
$routes->get('ve', 'C_ve::index');
$routes->get('ve/form_them', 'C_ve::form_them');
$routes->post('ve/xuly_them', 'C_ve::xuly_them');
$routes->get('ve/form_sua/(:num)', 'C_ve::form_sua/$1');
$routes->post('ve/xuly_sua/(:num)', 'C_ve::xuly_sua/$1');
$routes->get('ve/xoa/(:num)', 'C_ve::xoa/$1');

















