<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Danh Sách Phim</title>
  <style>
    body {
      font-family: "Segoe UI", Arial, sans-serif;
      background: #f7f7f7;
      margin: 0;
      padding: 20px;
    }

    h1 {
      text-align: center;
      color: #333;
      margin-bottom: 30px;
    }

    .grid-container {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(230px, 1fr));
      gap: 20px;
      max-width: 1200px;
      margin: 0 auto;
    }

    .card {
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
      overflow: hidden;
      transition: transform 0.2s ease;
      display: flex;
      flex-direction: column;
    }

    .card:hover {
      transform: translateY(-5px);
    }

    .poster {
      width: 100%;
      height: 330px;
      object-fit: cover;
      background: #ddd;
    }

    .card-content {
      padding: 12px 15px;
      flex-grow: 1;
    }

    .card-title {
      font-size: 17px;
      font-weight: bold;
      margin-bottom: 6px;
      color: #222;
    }

    .card-info {
      font-size: 14px;
      color: #666;
      margin-bottom: 3px;
    }

    .actions {
      display: flex;
      justify-content: space-between;
      padding: 10px 15px;
      border-top: 1px solid #eee;
      background: #fafafa;
    }

    .btn {
      padding: 6px 10px;
      border-radius: 6px;
      text-decoration: none;
      font-size: 13px;
      font-weight: bold;
      color: white;
    }

    .btn-them {
      background-color: #007bff;
      padding: 8px 12px;
      display: inline-block;
      margin-bottom: 20px;
      border-radius: 6px;
    }

    .btn-sua { background: #ffc107; }
    .btn-xoa { background: #dc3545; }
  </style>
</head>
<body>
  <h1>🎥 Danh Sách Phim</h1>

  <div style="text-align: center; margin-bottom: 20px;">
    <a href="<?= base_url('phim/them') ?>" class="btn-them">➕ Thêm Phim Mới</a>
  </div>

  <div class="grid-container">
    <?php if (!empty($dsPhim)): ?>
      <?php foreach ($dsPhim as $p): ?>
        <div class="card">
          <?php 
            $path = FCPATH . 'public/uploads/phim/' . $p['HinhAnh'];
            $url = base_url('public/uploads/phim/' . $p['HinhAnh']);
          ?>
          <?php if (!empty($p['HinhAnh']) && file_exists($path)): ?>
            <img src="<?= $url ?>" alt="<?= esc($p['TenPhim']) ?>" class="poster">
          <?php else: ?>
            <img src="<?= base_url('public/uploads/no-image.jpg') ?>" alt="No image" class="poster">
          <?php endif; ?>

          <div class="card-content">
            <div class="card-title"><?= esc($p['TenPhim']) ?></div>
            <div class="card-info"><b>Thể loại:</b> <?= esc($p['TheLoai']) ?></div>
            <div class="card-info"><b>Quốc gia:</b> <?= esc($p['QuocGia']) ?></div>
            <div class="card-info"><b>Thời lượng:</b> <?= esc($p['ThoiLuong']) ?> phút</div>
            <div class="card-info"><b>Đạo diễn:</b> <?= esc($p['DaoDien']) ?></div>
          </div>

          <div class="actions">
            <a href="<?= base_url('phim/sua/'.$p['MaPhim']) ?>" class="btn btn-sua">✏️ Sửa</a>
            <a href="<?= base_url('phim/xoa/'.$p['MaPhim']) ?>" class="btn btn-xoa" onclick="return confirm('Xóa phim này?')">🗑️ Xóa</a>
          </div>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <p style="text-align:center;">Chưa có phim nào trong cơ sở dữ liệu.</p>
    <?php endif; ?>
  </div>
</body>
</html>
