<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Danh sách ghế</title>
<style>
table { width: 100%; border-collapse: collapse; margin-top: 20px; }
th, td { border: 1px solid #ccc; padding: 8px; text-align: center; }
th { background: #333; color: #fff; }
a.btn { padding: 6px 10px; text-decoration: none; border-radius: 4px; }
.btn-add { background: green; color: white; }
.btn-edit { background: orange; color: white; }
.btn-delete { background: red; color: white; }
.btn-home { background: #007bff; color: white; }
.btn-home:hover { background: #0056b3; }
</style>
</head>
<body>
<h2>📋 Danh sách ghế</h2>

<a href="<?= base_url('home') ?>" class="btn btn-home">🏠 Trở về trang chủ</a>
<a href="<?= base_url('ghe/them') ?>" class="btn btn-add">➕ Thêm ghế</a>

<table>
  <thead>
    <tr>
      <th>Mã ghế</th>
      <th>Tên phòng</th>
      <th>Hàng</th>
      <th>Số ghế</th>
      <th>Trạng thái</th>
      <th>Thao tác</th>
    </tr>
  </thead>
  <tbody>
    <?php if (!empty($dsGhe)): ?>
      <?php foreach ($dsGhe as $g): ?>
      <tr>
        <td><?= esc($g['MaGhe']) ?></td>
        <td><?= esc($g['TenPhong'] ?? '') ?></td>
        <td><?= esc($g['Hang']) ?></td>
        <td><?= esc($g['SoGhe']) ?></td>
        <td><?= esc($g['TrangThai']) ?></td>
        <td>
          <a href="<?= base_url('ghe/sua/'.$g['MaGhe']) ?>" class="btn btn-edit">✏️ Sửa</a>
          <a href="<?= base_url('ghe/xoa/'.$g['MaGhe']) ?>" onclick="return confirm('Bạn chắc muốn xóa ghế này?')" class="btn btn-delete">🗑 Xóa</a>
        </td>
      </tr>
      <?php endforeach; ?>
    <?php else: ?>
      <tr><td colspan="6">Chưa có ghế nào.</td></tr>
    <?php endif; ?>
  </tbody>
</table>
</body>
</html>
