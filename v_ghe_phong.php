<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Danh sách phòng chiếu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
<div class="container">
    <h3 class="text-center mb-4">🎬 DANH SÁCH PHÒNG CHIẾU</h3>

    <table class="table table-bordered table-hover text-center">
        <thead class="table-secondary">
            <tr>
                <th>Mã phòng</th>
                <th>Tên phòng</th>
                <th>Số chỗ ngồi</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($dsPhong as $p): ?>
            <tr>
                <td><?= esc($p['MaPhong']) ?></td>
                <td><?= esc($p['TenPhong']) ?></td>
                <td><?= esc($p['SoChoNgoi']) ?></td>
                <td>
                    <a href="<?= base_url('ghe/sodo/' . $phong['MaPhong']) ?>">Xem sơ đồ ghế</a>

                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>
