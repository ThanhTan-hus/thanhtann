<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Danh sách vé</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
<div class="container">
    <h3 class="mb-3 text-center">🎟️ DANH SÁCH VÉ XEM PHIM</h3>
    <a href="<?= base_url('ve/form_them') ?>" class="btn btn-primary mb-3">➕ Thêm vé mới</a>

    <table class="table table-bordered table-hover text-center">
        <thead class="table-secondary">
            <tr>
                <th>Mã vé</th>
                <th>Tên phòng</th>
                <th>Khách hàng</th>
                <th>Ghế</th>
                <th>Giá vé</th>
                <th>Ngày đặt</th>
                <th>Tình trạng</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($dsVe as $v): ?>
            <tr>
                <td><?= esc($v['MaVe']) ?></td>
                <td><?= esc($v['TenPhong'] ?? '') ?></td>
                <td><?= esc($v['TenKH'] ?? '') ?></td>
                <td><?= esc($v['HangGhe'] . $v['SoGhe']) ?></td>
                <td><?= number_format($v['GiaVe']) ?> VNĐ</td>
                <td><?= esc($v['NgayDat']) ?></td>
                <td><?= esc($v['TinhTrang']) ?></td>
                <td>
                    <a href="<?= base_url('ve/form_sua/' . $v['MaVe']) ?>" class="btn btn-warning btn-sm">Sửa</a>
                    <a href="<?= base_url('ve/xoa/' . $v['MaVe']) ?>"
                       onclick="return confirm('Bạn có chắc chắn muốn xóa vé này không?')"
                       class="btn btn-danger btn-sm">Xóa</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>
