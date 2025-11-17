<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Thêm ghế</title>
</head>
<body>
<h2>➕ Thêm ghế mới</h2>
<form action="<?= base_url('ghe/xuly_them') ?>" method="post">
  <label>Phòng:</label>
  <select name="MaPhong" required>
    <?php foreach ($phong as $p): ?>
      <option value="<?= $p['MaPhong'] ?>"><?= $p['TenPhong'] ?></option>
    <?php endforeach; ?>
  </select><br><br>

  <label>Hàng:</label>
  <input type="text" name="Hang" required><br><br>

  <label>Số ghế:</label>
  <input type="text" name="SoGhe" required><br><br>

  <label>Trạng thái:</label>
  <select name="TrangThai">
    <option value="Trong">Trống</option>
    <option value="DaDat">Đã đặt</option>
  </select><br><br>

  <button type="submit">Thêm mới</button>
</form>
</body>
</html>
