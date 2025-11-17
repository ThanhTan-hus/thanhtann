<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Danh sách Phòng Chiếu</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            background-color: #f5f5f5;
        }
        h2 {
            color: #333;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        h2::before {
            content: "🎬";
        }
        a.btn-home {
            display: inline-block;
            margin-bottom: 20px;
            padding: 8px 14px;
            background-color: #4CAF50;
            color: white;
            text-decoration: none;
            border-radius: 6px;
        }
        a.btn-home:hover {
            background-color: #43a047;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }
        th {
            background-color: #3949ab;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        .btn-edit, .btn-delete {
            padding: 6px 12px;
            border-radius: 4px;
            color: white;
            text-decoration: none;
            font-size: 0.9rem;
        }
        .btn-edit {
            background-color: #0288d1;
        }
        .btn-edit:hover {
            background-color: #0277bd;
        }
        .btn-delete {
            background-color: #e53935;
        }
        .btn-delete:hover {
            background-color: #c62828;
        }
        .btn-add {
            display: inline-block;
            margin-bottom: 20px;
            padding: 8px 14px;
            background-color: #1976d2;
            color: white;
            text-decoration: none;
            border-radius: 6px;
        }
        .btn-add:hover {
            background-color: #1565c0;
        }
    </style>
</head>
<body>
<?php if (session()->getFlashdata('error')): ?>
  <div style="background:#ffdddd; color:#b30000; border:1px solid #b30000; padding:10px; border-radius:6px; margin-bottom:15px;">
    <?= session()->getFlashdata('error') ?>
  </div>
<?php endif; ?>

<?php if (session()->getFlashdata('success')): ?>
  <div style="background:#ddffdd; color:#006600; border:1px solid #009900; padding:10px; border-radius:6px; margin-bottom:15px;">
    <?= session()->getFlashdata('success') ?>
  </div>
<?php endif; ?>


<h2>Danh sách Phòng Chiếu</h2>

<a href="<?= base_url('home') ?>" class="btn-home">🏠 Về trang chủ</a>
<a href="<?= base_url('phongchieu/them') ?>" class="btn-add">➕ Thêm phòng chiếu</a>

<table>
    <thead>
        <tr>
            <th>Mã phòng</th>
            <th>Tên phòng</th>
            <th>Số chỗ ngồi</th>
            <th>Trạng thái</th>
            <th>Hàng ghế</th>
            <th>Thao tác</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($dsPhong)): ?>
            <?php foreach ($dsPhong as $p): ?>
                <tr>
                    <td><?= esc($p['MaPhong']) ?></td>
                    <td><?= esc($p['TenPhong']) ?></td>
                    <td><?= esc($p['SoChoNgoi']) ?></td>
                    <td><?= esc($p['TrangThai']) ?></td>
                    <td><?= esc($p['HangGhe'] ?? '') ?></td>
                    <td>
                        <a href="<?= base_url('phongchieu/sua/'.$p['MaPhong']) ?>" class="btn-edit">✏️ Sửa</a>
                        <a href="<?= base_url('phongchieu/xoa/'.$p['MaPhong']) ?>" class="btn-delete" onclick="return confirm('Bạn có chắc muốn xóa phòng này không?')">🗑 Xóa</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="6">Không có dữ liệu phòng chiếu</td></tr>
        <?php endif; ?>
    </tbody>
</table>

</body>
</html>
