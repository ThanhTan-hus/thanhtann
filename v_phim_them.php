<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Thêm phim</title>
  <style>
    body {
      font-family: "Segoe UI", Arial, sans-serif;
      background-color: #f4f8ff; /* Trắng xanh nhẹ */
      margin: 0;
      padding: 40px;
      color: #333;
    }

    h1 {
      text-align: center;
      color: #007bff;
      margin-bottom: 30px;
    }

    form {
      max-width: 500px;
      margin: 0 auto;
      background: #fff;
      padding: 25px;
      border-radius: 12px;
      box-shadow: 0 3px 12px rgba(0, 123, 255, 0.15);
    }

    label {
      font-weight: bold;
      display: block;
      margin-bottom: 5px;
      color: #0056b3;
    }

    input, textarea {
      width: 100%;
      padding: 10px;
      margin: 8px 0 15px;
      border: 1px solid #cce0ff;
      border-radius: 8px;
      font-size: 1rem;
    }

    textarea {
      resize: vertical;
      min-height: 80px;
    }

    button {
      background-color: #007bff;
      color: white;
      padding: 10px 18px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      font-size: 1rem;
    }

    button:hover {
      background-color: #0056b3;
    }

    .top-bar {
      display: flex;
      justify-content: center;
      gap: 10px;
      margin-bottom: 25px;
    }

    .btn-back {
      background-color: #00a8ff;
      color: white;
      text-decoration: none;
      padding: 8px 14px;
      border-radius: 8px;
    }

    .btn-back:hover {
      background-color: #007acc;
    }
  </style>
</head>
<body>
  <h1>➕ Thêm phim mới</h1>

  <div class="top-bar">
    <a href="<?= base_url('c_phim') ?>" class="btn-back">⬅ Quay lại danh sách phim</a>
  </div>

  <form action="<?= base_url('c_phim/xuly_them') ?>" method="post" enctype="multipart/form-data">
    <label>Tên phim:</label>
    <input type="text" name="TenPhim" placeholder="Nhập tên phim..." required>

    <label>Thể loại:</label>
    <input type="text" name="TheLoai" placeholder="Nhập thể loại..." required>

    <label>Đạo diễn:</label>
    <input type="text" name="DaoDien" placeholder="Nhập tên đạo diễn..." required>

    <label>Nhà sản xuất:</label>
    <input type="text" name="NSX" placeholder="Nhập tên nhà sản xuất..." required>

    <label>Diễn viên:</label>
    <input type="text" name="DienVien" placeholder="Nhập tên các diễn viên..." required>

    <label>Thời lượng (phút):</label>
    <input type="number" name="ThoiLuong" placeholder="" required>

    <label>Quốc gia:</label>
    <input type="text" name="QuocGia" placeholder="Nhập quốc gia sản xuất..." required>

    <label>Mô tả phim:</label>
    <textarea name="MoTa" placeholder="Nhập mô tả phim..." required></textarea>

    <label>Hình ảnh:</label>
    <input type="file" name="HinhAnh" required>

    <button type="submit">💾 Lưu phim</button>
  </form>
</body>
</html>
