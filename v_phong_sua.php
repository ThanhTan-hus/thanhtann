<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Sửa phòng chiếu</title>
</head>
<body>
  <h2>✏️ Sửa phòng chiếu</h2>
  <form action="<?= base_url('phongchieu/xuly_sua/'.$phong['MaPhong']) ?>" method="post">
    <label>Tên phòng:</label><br>
    <input type="text" name="TenPhong" value="<?= esc($phong['TenPhong']) ?>" required><br><br>

    <label>Số chỗ ngồi:</label><br>
    <input type="number" name="SoChoNgoi" value="<?= esc($phong['SoChoNgoi']) ?>" required><br><br>

    <label>Trạng thái:</label><br>
    <input type="text" name="TrangThai" value="<?= esc($phong['TrangThai']) ?>"><br><br>

    <label>Hàng ghế:</label><br>
    <input type="text" name="HangGhe" value="<?= esc($phong['HangGhe']) ?>"><br><br>

    <button type="submit">Cập nhật</button>
    <a href="<?= base_url('phongchieu') ?>">Quay lại</a>
  </form>
</body>
</html>
