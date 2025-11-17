<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sửa lịch chiếu</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light py-4">

<div class="container">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">✏ Sửa lịch chiếu</h4>
        </div>

        <div class="card-body">
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger">
                    <?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>

            <?php if (session()->get('role') !== 'admin'): ?>
                <div class="alert alert-warning">
                    ⚠ Chỉ <b>quản trị viên</b> mới có quyền chỉnh sửa lịch chiếu!
                </div>
                <a href="<?= base_url('lichchieu') ?>" class="btn btn-secondary mt-3">⬅ Trở về</a>
            <?php else: ?>
                <form method="post" action="<?= base_url('lichchieu/xuly_sua/' . $lich['MaLich']) ?>">
                    <div class="mb-3">
                        <label for="MaPhim" class="form-label">Mã phim</label>
                        <input type="number" name="MaPhim" class="form-control" value="<?= esc($lich['MaPhim']) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="MaPhong" class="form-label">Mã phòng</label>
                        <input type="number" name="MaPhong" class="form-control" value="<?= esc($lich['MaPhong']) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="NgayChieu" class="form-label">Ngày chiếu</label>
                        <input type="date" name="NgayChieu" class="form-control" value="<?= esc($lich['NgayChieu']) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="GioChieu" class="form-label">Giờ chiếu</label>
                        <input type="time" name="GioChieu" class="form-control" value="<?= esc($lich['GioChieu']) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="GiaVe" class="form-label">Giá vé (VNĐ)</label>
                        <input type="number" name="GiaVe" class="form-control" value="<?= esc($lich['GiaVe']) ?>" required>
                    </div>

                    <button type="submit" class="btn btn-success">💾 Lưu thay đổi</button>
                    <a href="<?= base_url('lichchieu') ?>" class="btn btn-secondary">⬅ Trở về danh sách</a>
                </form>
            <?php endif; ?>
        </div>
    </div>
</div>

</body>
</html>
