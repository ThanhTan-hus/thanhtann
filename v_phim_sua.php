<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Sửa Phim</title>
  <style>
    body {
      font-family: "Segoe UI", sans-serif;
      background-color: #f0f8ff;
      margin: 0;
      padding: 30px;
    }
    .container {
      background: white;
      max-width: 700px;
      margin: 0 auto;
      padding: 25px 35px;
      border-radius: 15px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }
    h1 {
      text-align: center;
      color: #007bff;
    }
    label {
      font-weight: bold;
      display: block;
      margin-top: 10px;
      color: #333;
    }
    input[type="text"],
    input[type="number"],
    textarea {
      width: 100%;
      padding: 10px;
      margin-top: 5px;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 15px;
      box-sizing: border-box;
    }
    textarea {
      resize: vertical;
      min-height: 100px;
    }
    input[type="file"] {
      margin-top: 5px;
    }
    .btn {
      display: block;
      background: #007bff;
      color: white;
      border: none;
      border-radius: 8px;
      padding: 10px 20px;
      cursor: pointer;
      font-size: 16px;
      margin-top: 20px;
      text-align: center;
      width: 100%;
    }
    .btn:hover {
      background: #0056b3;
    }
    .current-img {
      margin-top: 15px;
    }
    .current-img img {
      width: 180px;
      border-radius: 10px;
      margin-top: 10px;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
    }
  </style>
</head>
<body>

<div class="container">
  <h1>✏️ Sửa Phim</h1>

  <form action="<?= base_url('c_phim/xuly_sua/'.$p['MaPhim']) ?>" method="post" enctype="multipart/form-data">
    
    <label for="TenPhim">Tên phim:</label>
    <input type="text" name="TenPhim" value="<?= esc($p['TenPhim']) ?>" required>

    <label for="TheLoai">Thể loại:</label>
    <input type="text" name="TheLoai" value="<?= esc($p['TheLoai']) ?>" required>

    <label for="DaoDien">Đạo diễn:</label>
    <input type="text" name="DaoDien" value="<?= esc($p['DaoDien']) ?>" required>

    <label for="DienVien">Diễn viên:</label>
    <input type="text" name="DienVien" value="<?= esc($p['DienVien']) ?>" required>

    <label for="NSX">Nhà sản xuất:</label>
    <input type="text" name="NSX" value="<?= esc($p['NSX']) ?>" required>

    <label for="ThoiLuong">Thời lượng (phút):</label>
    <input type="number" name="ThoiLuong" value="<?= esc($p['ThoiLuong']) ?>" required>

    <label for="QuocGia">Quốc gia:</label>
    <input type="text" name="QuocGia" value="<?= esc($p['QuocGia']) ?>" required>

    <label for="MoTa">Mô tả:</label>
    <textarea name="MoTa" required><?= esc($p['MoTa']) ?></textarea>

    <label>Hình ảnh hiện tại:</label>
    <div class="current-img">
      <img src="<?= base_url('uploads/'.$p['HinhAnh']) ?>" alt="Hình phim">
    </div>

    <label for="HinhAnh">Chọn hình ảnh mới (nếu muốn đổi):</label>
    <input type="file" name="HinhAnh" accept="image/*">

    <button type="submit" class="btn">💾 Cập nhật phim</button>
  </form>
</div>

</body>
</html>
