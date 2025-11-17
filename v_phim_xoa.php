<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Xóa Phim</title>
  <style>
    body {
      font-family: "Segoe UI", Arial, sans-serif;
      background: #f4f5fb;
      text-align: center;
      padding-top: 100px;
    }

    .box {
      background: white;
      max-width: 500px;
      margin: 0 auto;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 3px 10px rgba(0,0,0,0.1);
    }

    h2 {
      color: #dc3545;
      margin-bottom: 15px;
    }

    p {
      color: #333;
      margin-bottom: 25px;
    }

    .btn {
      display: inline-block;
      padding: 10px 20px;
      margin: 5px;
      border-radius: 6px;
      color: #fff;
      font-weight: bold;
      text-decoration: none;
    }

    .btn-xoa { background-color: #dc3545; }
    .btn-huy { background-color: #6d5dfc; }
  </style>
</head>
<body>
  <div class="box">
    <h2>⚠️ Xác nhận xóa phim</h2>
    <p>Bạn có chắc muốn xóa <b><?= esc($p['TenPhim']) ?></b> khỏi danh sách?</p>

    <a href="<?= base_url('phim/xuly_xoa/'.$p['MaPhim']) ?>" class="btn btn-xoa">🗑 Xóa</a>
    <a href="<?= base_url('phim') ?>" class="btn btn-huy">↩ Hủy</a>
  </div>
</body>
</html>
