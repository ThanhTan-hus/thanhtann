<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Danh sách phim</title>
  <style>
    body {
      font-family: "Segoe UI", Arial, sans-serif;
      background: #f3f6fb;
      margin: 0;
      padding: 30px;
    }

    h1 {
      text-align: center;
      color: #333;
    }

    .search-box {
      text-align: center;
      margin: 20px auto;
    }

    .search-box form {
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 10px;
      flex-wrap: wrap;
    }

    .search-box input, 
    .search-box select {
      padding: 8px 12px;
      border-radius: 8px;
      border: 1px solid #ccc;
      font-size: 15px;
    }

    .search-box button {
      padding: 8px 14px;
      border: none;
      border-radius: 8px;
      background: #007bff;
      color: white;
      cursor: pointer;
      font-size: 15px;
      transition: 0.3s;
    }

    .search-box button:hover {
      background: #0056b3;
    }

    .grid-container {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
      gap: 20px;
      margin-top: 30px;
    }

    .movie-card {
      background: white;
      border-radius: 10px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
      overflow: hidden;
      transition: transform 0.2s ease;
    }

    .movie-card:hover {
      transform: translateY(-4px);
    }

    .movie-card img {
      width: 100%;
      height: 320px;
      object-fit: cover;
    }

    .movie-info {
      padding: 10px 14px;
    }

    .movie-info h3 {
      font-size: 18px;
      margin: 8px 0;
      color: #222;
    }

    .badge {
      display: inline-block;
      background: #eee;
      color: #555;
      padding: 4px 8px;
      border-radius: 6px;
      font-size: 13px;
      margin-right: 5px;
    }

    .no-result {
      text-align: center;
      color: #888;
      margin-top: 40px;
      font-size: 18px;
    }

    .btn-them {
      display: inline-block;
      margin: 0 auto 20px auto;
      text-decoration: none;
      background: #007bff;
      color: white;
      padding: 10px 18px;
      border-radius: 8px;
      font-weight: 500;
      transition: 0.3s;
    }

    .btn-them:hover {
      background: #0056b3;
    }

    /* Thêm phần nút Sửa/Xóa */
    .action-buttons {
      display: flex;
      justify-content: center;
      gap: 8px;
      margin-top: 8px;
    }

    .action-buttons a {
      text-decoration: none;
      padding: 6px 12px;
      border-radius: 8px;
      color: white;
      font-size: 14px;
    }

    .btn-sua {
      background: #ffc107;
    }

    .btn-xoa {
      background: #dc3545;
    }

    .btn-xoa:hover {
      background: #b52a38;
    }

  </style>
</head>
<body>
  <h1>🎬 Danh Sách Phim</h1>

  <div style="text-align:center; margin-bottom: 20px;">
    <a href="<?= base_url('/') ?>" class="btn-them" style="background: #28a745;">🏠 Trở về trang chủ</a>
    <a href="<?= base_url('phim/them') ?>" class="btn-them">+ Thêm phim</a>
</div>

  <!-- 🔍 Thanh tìm kiếm + lọc -->
  <div class="search-box">
      <form action="<?= base_url('phim') ?>" method="get">
          <input 
              type="text" 
              name="keyword" 
              placeholder="🔍 Nhập tên phim hoặc diễn viên..."
              value="<?= esc($keyword ?? '') ?>"
          >

          <!-- Dropdown Thể loại -->
          <select name="theloai">
              <option value="">🎬 Thể loại</option>
              <?php if (!empty($dsTheLoai)): ?>
                  <?php foreach ($dsTheLoai as $tl): ?>
                      <option value="<?= esc($tl['TheLoai']) ?>" <?= (isset($theLoai) && $theLoai == $tl['TheLoai']) ? 'selected' : '' ?>>
                          <?= esc($tl['TheLoai']) ?>
                      </option>
                  <?php endforeach; ?>
              <?php endif; ?>
          </select>

          <!-- Dropdown Quốc gia -->
          <select name="quocgia">
              <option value="">🌏 Quốc gia</option>
              <?php if (!empty($dsQuocGia)): ?>
                  <?php foreach ($dsQuocGia as $qg): ?>
                      <option value="<?= esc($qg['QuocGia']) ?>" <?= (isset($quocGia) && $quocGia == $qg['QuocGia']) ? 'selected' : '' ?>>
                          <?= esc($qg['QuocGia']) ?>
                      </option>
                  <?php endforeach; ?>
              <?php endif; ?>
          </select>

          <button type="submit">🔎 Tìm kiếm</button>
      </form>
  </div>

  <!-- 🧩 Danh sách phim -->
  <?php if (!empty($dsPhim)): ?>
      <div class="grid-container">
          <?php foreach ($dsPhim as $p): ?>
              <div class="movie-card">
                  <a href="<?= base_url('phim/chitiet/'.$p['MaPhim']) ?>">
                      <img src="<?= base_url('uploads/phim/'.$p['HinhAnh']) ?>" alt="<?= esc($p['TenPhim']) ?>">
                  </a>
                  <div class="movie-info">
                      <h3><?= esc($p['TenPhim']) ?></h3>
                      <div>
                          <span class="badge">🎬 <?= esc($p['TheLoai']) ?></span>
                          <span class="badge">🌏 <?= esc($p['QuocGia']) ?></span>
                      </div>

                      <!-- Nút Sửa / Xóa -->
                      <div class="action-buttons">
                          <a href="<?= base_url('phim/sua/'.$p['MaPhim']) ?>" class="btn-sua">✏️ Sửa</a>
                          <a href="<?= base_url('phim/xoa/'.$p['MaPhim']) ?>" class="btn-xoa" onclick="return confirm('Bạn có chắc muốn xóa phim này không?')">🗑️</a>
                      </div>
                  </div>
              </div>
          <?php endforeach; ?>
      </div>
  <?php else: ?>
      <div class="no-result">❌ Không tìm thấy phim nào.</div>
  <?php endif; ?>

</body>
</html>
