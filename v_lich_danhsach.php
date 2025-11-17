<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Danh Sách Lịch Chiếu</title>
    <style>
        body {
            font-family: "Segoe UI", Arial, sans-serif;
            background-color: #fff7f5;
            margin: 0;
            padding: 40px;
        }

        h1 {
            text-align: center;
            color: #b22222;
        }

        .actions {
            text-align: center;
            margin-bottom: 20px;
        }

        .btn {
            display: inline-block;
            background-color: #d32f2f;
            color: white;
            padding: 10px 18px;
            border-radius: 8px;
            text-decoration: none;
            margin: 5px;
            font-size: 14px;
            transition: 0.2s;
        }

        .btn:hover {
            background-color: #b71c1c;
        }

        table {
            width: 90%;
            margin: 0 auto;
            border-collapse: collapse;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 6px rgba(0,0,0,0.15);
        }

        th, td {
            border-bottom: 1px solid #ffdddd;
            padding: 12px;
            text-align: center;
        }

        th {
            background-color: #ffcccc;
            color: #b22222;
        }

        tr:hover {
            background-color: #fff0f0;
        }

        .edit-btn {
            background: #ff9800;
            color: white;
            padding: 6px 12px;
            border-radius: 6px;
            text-decoration: none;
        }

        .edit-btn:hover {
            background: #e68900;
        }

        .delete-btn {
            background: #f44336;
            color: white;
            padding: 6px 12px;
            border-radius: 6px;
            text-decoration: none;
        }

        .delete-btn:hover {
            background: #d32f2f;
        }

        .no-data {
            text-align: center;
            padding: 20px;
            color: #777;
        }
    </style>
</head>
<body>

    <h1>🎬 DANH SÁCH LỊCH CHIẾU</h1>

    <div class="actions">
        <a href="<?= base_url('lichchieu/them') ?>" class="btn">➕ Thêm lịch chiếu mới</a>
        <a href="<?= base_url('home') ?>" class="btn">🏠 Trở về trang chính</a>

    </div>

    <?php if (!empty($dsLich)): ?>
        <table>
            <thead>
                <tr>
                    <th>Mã Lịch</th>
                    <th>Tên Phim</th>
                    <th>Tên Phòng</th>
                    <th>Ngày Chiếu</th>
                    <th>Giờ Chiếu</th>
                    <th>Giá Vé (VNĐ)</th>
                    <th>Chức năng</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($dsLich as $lich): ?>
                    <tr>
                        <td><?= esc($lich['MaLich']) ?></td>
                        <td><?= esc($lich['TenPhim'] ?? 'Không có') ?></td>
                        <td><?= esc($lich['TenPhong'] ?? 'Không có') ?></td>
                        <td><?= esc($lich['NgayChieu']) ?></td>
                        <td><?= esc($lich['GioChieu']) ?></td>
                        <td><?= number_format($lich['GiaVe'], 0, ',', '.') ?></td>
                        <td>
                            <a href="<?= base_url('lichchieu/sua/'.$lich['MaLich']) ?>" class="edit-btn">✏ Sửa</a>
                            <a href="<?= base_url('lichchieu/xoa/'.$lich['MaLich']) ?>" class="delete-btn" onclick="return confirm('Bạn có chắc muốn xóa lịch chiếu này không?');">🗑 Xóa</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p class="no-data">❌ Chưa có lịch chiếu nào được thêm.</p>
    <?php endif; ?>

</body>
</html>
