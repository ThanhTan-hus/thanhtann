<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Sửa ghế</title>
</head>
<body>
<h2>✏️ Sửa thông tin ghế</h2>
<form action="<?= base_url('ghe/xuly_sua/'.$ghe['MaGhe']) ?>" method="post">
  <label>Phòng:</label>
  <select name="MaPhong" required>
    <?php foreach ($phong as $p): ?>
      <option value="<?= $p['MaPhong'] ?>" <?= $p['MaPhong'] == $ghe['MaPhong'] ? 'selected' : '' ?>>
        <?= $p['TenPhong'] ?>
      </option>
    <?php endforeach; ?>
  </select><br><br>

  <label>Hàng:</label>
  <input type="text" name="Hang" value="<?= $ghe['Hang'] ?>" required><br><br>

  <label>Số ghế:</label>
  <input type="text" name="SoGhe" value="<?= $ghe['SoGhe'] ?>" required><br><br>

  <label>Trạng thái:</label>
  <select name="TrangThai">
    <option value="Trong" <?= $ghe['TrangThai'] == 'Trong' ? 'selected' : '' ?>>Trống</option>
    <option value="DaDat" <?= $ghe['TrangThai'] == 'DaDat' ? 'selected' : '' ?>>Đã đặt</option>
  </select><br><br>

  <button type="submit">Lưu thay đổi</button>
</form>
</body>
</html>
