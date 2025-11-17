<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Trang chủ - Galala Cinema</title>
  <style>
    :root {
      --main: #3c3b6e;
      --main-dark: #1b1f3b;
      --accent: #6d5dfc;
      --text-light: #f3f4f6;
      --text-muted: #c9c9d6;
      --bg: #12121b;
      --white: #ffffff;
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: "Segoe UI", "Roboto", sans-serif;
    }

    body {
      background-color: var(--bg);
      color: var(--text-light);
      overflow-x: hidden;
    }

    /* HEADER */
    header {
      background: linear-gradient(90deg, var(--main-dark), var(--main));
      color: white;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 14px 40px;
      box-shadow: 0 3px 8px rgba(0, 0, 0, 0.3);
    }

    .header-left h1 {
      font-size: 1.7rem;
      font-weight: 600;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .header-left h1::before {
      content: "🎬";
      font-size: 1.9rem;
    }

    .header-center ul {
      list-style: none;
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 25px;
    }

    .header-center a {
      text-decoration: none;
      color: #e0e0ff;
      font-weight: 500;
      transition: 0.3s;
    }

    .header-center a:hover {
      color: var(--accent);
    }

    .header-right ul {
      list-style: none;
      display: flex;
      align-items: center;
      gap: 15px;
    }

    .header-right a {
      text-decoration: none;
      color: #00ffff;
      font-weight: 500;
      transition: 0.3s;
    }

    .header-right a:hover {
      text-decoration: underline;
      color: #ffffff;
    }

    /* BANNER */
    .banner {
      position: relative;
      height: 460px;
      background: url('https://cdn.galaxycine.vn/media/2023/10/23/galaxy-ben-tre-5_1698053857288.jpg') center/cover no-repeat;
    }

    .banner::after {
      content: "";
      position: absolute;
      inset: 0;
      background: linear-gradient(180deg, rgba(18,18,27,0.6), rgba(18,18,27,0.95));
    }

    .banner-content {
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      text-align: center;
      z-index: 2;
      color: white;
    }

    .banner-content h2 {
      font-size: 2.6rem;
      font-weight: bold;
      letter-spacing: 0.5px;
      margin-bottom: 12px;
      text-shadow: 0 2px 8px rgba(0, 0, 0, 0.4);
    }

    .banner-content p {
      font-size: 1.1rem;
      opacity: 0.9;
      color: #d1d1ff;
    }

    /* FOOTER */
    footer {
      background: var(--main-dark);
      color: var(--text-muted);
      text-align: center;
      padding: 20px;
      font-size: 0.95rem;
      margin-top: 50px;
    }

    footer span {
      color: var(--accent);
    }

    @media (max-width: 900px) {
      header { flex-direction: column; gap: 10px; }
      .header-center ul { flex-wrap: wrap; justify-content: center; gap: 15px; }
    }
  </style>
</head>
<body>

<header>
  <!-- Trái -->
  <div class="header-left">
    <h1>Galala Cinema</h1>
  </div>

  <!-- Giữa -->
  <div class="header-center">
    <ul>
      <li><a href="<?= base_url('home') ?>">Trang chủ</a></li>
      <li><a href="<?= base_url('phim') ?>">Quản lý Phim</a></li>
      <li><a href="<?= base_url('phongchieu') ?>">Quản lý Phòng</a></li>
      <li><a href="<?= base_url('ghe') ?>">Quản lý Ghế</a></li>
      <li><a href="<?= base_url('lichchieu') ?>">Lịch chiếu</a></li>
      <li><a href="<?= base_url('khachhang') ?>">Khách hàng</a></li>
      <li><a href="<?= base_url('ve') ?>">Vé</a></li>
    </ul>
  </div>

  <!-- Phải -->
  <div class="header-right">
    <ul>
      <?php if (session()->get('logged_in')): ?>
        <li><span>Xin chào, <?= session()->get('username') ?></span></li>
        <li><a href="<?= base_url('c_admin/logout') ?>">Đăng xuất</a></li>
      <?php else: ?>
        <li><a href="<?= base_url('c_admin') ?>">Đăng nhập</a></li>
      <?php endif; ?>
    </ul>
  </div>
</header>

<div class="banner">
  <div class="banner-content">
    <h2>Rạp chiếu phim Galala</h2>
    <p>Trải nghiệm giải trí đỉnh cao cùng không gian hiện đại</p>
  </div>
</div>

<footer>
  © 2025 <span>Galala Cinema</span>
</footer>

</body>
</html>
