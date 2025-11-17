<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sửa vé</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
<div class="container">
    <h3 class="text-center mb-4">✏️ SỬA THÔNG TIN VÉ</h3>

    <form action="<?= base_url('ve/xuly_sua/' . $ve['MaVe']) ?>" method="post">
        <!-- Các input tương tự form thêm nhưng có value -->
        <div class="mb-3">
            <label for="MaPhong" class="form-label">Phòng chiếu</label>
            <select name="MaPhong" class="form-select">
                <?php foreach ($phong as $p): ?>
                    <option value="<?= $p['MaPhong'] ?>" <?= $p['MaPhong'] == $ve['MaPhong'] ? 'selected' : '' ?>>
                        <?= esc($p['TenPhong']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <!-- Các trường khác giống v_ve_them, có value tương ứng -->
        <div class="mb-3">
            <label class="form-label">Giá vé</label>
            <input type="number" name="GiaVe" class="form-control" value="<?= esc($ve['GiaVe']) ?>" required>
        </div>

        <button type="submit" class="btn btn-success">Cập nhật</button>
        <a href="<?= base_url('ve') ?>" class="btn btn-secondary">Quay lại</a>
    </form>
</div>
</body>
</html>
