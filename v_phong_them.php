<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Thêm phòng chiếu</title>
</head>
<body>
  <h2>➕ Thêm phòng chiếu</h2>
  <form action="<?= base_url('phongchieu/xuly_them') ?>" method="post">
    <label>Tên phòng:</label><br>
    <input type="text" name="TenPhong" required><br><br>

    <label>Số chỗ ngồi:</label><br>
    <input type="number" name="SoChoNgoi" required><br><br>

    <label>Trạng thái:</label><br>
    <input type="text" name="TrangThai" placeholder="VD: Đang hoạt động"><br><br>

    <label>Hàng ghế:</label><br>
    <input type="text" name="HangGhe" placeholder="VD: A, B, C"><br><br>

    <button type="submit">Lưu</button>
    <a href="<?= base_url('phongchieu') ?>">Quay lại</a>
  </form>
</body>
</html>
