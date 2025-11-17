<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Chọn Ghế</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
.ghe { width: 40px; height: 40px; margin: 5px; border-radius: 5px; }
.trong { background-color: #28a745; }
.dat { background-color: #dc3545; }
.vip { background-color: #ffc107; }
</style>
</head>
<body class="bg-dark text-light text-center">

<h3 class="mt-4">🎥 Chọn Ghế Cho Suất Chiếu</h3>
<form action="<?= base_url('datve/dat_ve') ?>" method="post">
<input type="hidden" name="MaLichChieu" value="<?= $lich['MaLichChieu'] ?>">
<input type="hidden" name="MaPhim" value="<?= $lich['MaPhim'] ?>">
<div class="d-flex flex-wrap justify-content-center mt-4">
<?php foreach ($ghe_trong as $g): ?>
    <button type="submit" name="MaGhe" value="<?= $g['MaGhe'] ?>" class="ghe trong border-0"></button>
<?php endforeach; ?>
</div>
</form>

<div class="mt-4">
    <span class="badge bg-success">Trống</span>
    <span class="badge bg-danger">Đã đặt</span>
    <span class="badge bg-warning text-dark">VIP</span>
</div>

</body>
</html>
