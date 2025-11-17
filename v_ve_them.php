<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm vé mới</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
<div class="container">
    <h3 class="text-center mb-4">➕ THÊM VÉ XEM PHIM</h3>

    <form action="<?= base_url('ve/xuly_them') ?>" method="post">
        <div class="mb-3">
            <label for="MaPhong" class="form-label">Phòng chiếu</label>
            <select name="MaPhong" id="MaPhong" class="form-select" required>
                <option value="">-- Chọn phòng --</option>
                <?php foreach ($phong as $p): ?>
                    <option value="<?= $p['MaPhong'] ?>"><?= esc($p['TenPhong']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Hàng ghế</label>
                <input type="text" name="HangGhe" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Số ghế</label>
                <input type="number" name="SoGhe" class="form-control" required>
            </div>
        </div>

        <div class="mb-3">
            <label for="MaKH" class="form-label">Khách hàng</label>
            <select name="MaKH" id="MaKH" class="form-select" required>
                <option value="">-- Chọn khách hàng --</option>
                <?php foreach ($khachhang as $k): ?>
                    <option value="<?= $k['MaKH'] ?>"><?= esc($k['HoTen']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Giá vé</label>
            <input type="number" name="GiaVe" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Ngày đặt</label>
            <input type="date" name="NgayDat" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Tình trạng</label>
            <select name="TinhTrang" class="form-select">
                <option value="Đã đặt">Đã đặt</option>
                <option value="Đã thanh toán">Đã thanh toán</option>
                <option value="Hủy">Hủy</option>
            </select>
        </div>

        <button type="submit" class="btn btn-success">Lưu</button>
        <a href="<?= base_url('ve') ?>" class="btn btn-secondary">Quay lại</a>
    </form>
</div>
</body>
</html>
