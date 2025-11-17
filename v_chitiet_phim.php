<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title><?= esc($phim['TenPhim']) ?></title>
    <style>
        body {
            font-family: "Segoe UI", Arial, sans-serif;
            background: #f8faff;
            margin: 0;
            padding: 40px;
        }
        .container {
            max-width: 900px;
            background: white;
            margin: auto;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        .poster {
            text-align: center;
            margin-bottom: 20px;
        }
        .poster img {
            width: 300px;
            height: auto;
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.15);
        }
        h1 {
            text-align: center;
            color: #1a237e;
            font-size: 28px;
            margin-bottom: 25px;
        }
        .info-item {
            margin: 12px 0;
            font-size: 17px;
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }
        .info-item i {
            font-style: normal;
            font-size: 20px;
        }
        .badge {
            background: #e3f2fd;
            color: #0d47a1;
            padding: 6px 14px;
            border-radius: 12px;
            font-weight: 500;
            margin-left: 4px;
        }
        .description {
            margin-top: 25px;
            line-height: 1.6;
            font-size: 16px;
        }
        .back-btn {
            display: inline-block;
            background: #2196f3;
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            margin-top: 25px;
        }
        .back-btn:hover {
            background: #1976d2;
        }
    </style>
</head>
<body>
<div class="container">

    <?php
        $anh = $phim['HinhAnh'] ?? '';
        if (!empty($anh)) {
            if (!str_contains($anh, 'uploads/phim/')) {
                $anh = 'uploads/phim/' . $anh;
            }
        } else {
            $anh = 'uploads/no-image.png';
        }
    ?>

    <div class="poster">
        <img src="<?= base_url($anh) ?>" alt="<?= esc($phim['TenPhim']) ?>">
    </div>

    <h1><?= esc($phim['TenPhim']) ?></h1>

    <!-- Các thông tin chi tiết dạng badge -->
    <div class="info-item"><i>🎬</i><strong>Thể loại:</strong> <span class="badge"><?= esc($phim['TheLoai']) ?></span></div>
    <div class="info-item"><i>🎥</i><strong>Đạo diễn:</strong> <span class="badge"><?= esc($phim['DaoDien']) ?></span></div>
    <div class="info-item"><i>⭐</i><strong>Diễn viên:</strong>
        <?php 
            $dienvien = explode(',', $phim['DienVien'] ?? '');
            foreach ($dienvien as $dv): 
        ?>
            <span class="badge"><?= esc(trim($dv)) ?></span>
        <?php endforeach; ?>
    </div>
    <div class="info-item"><i>🏢</i><strong>NSX:</strong> <span class="badge"><?= esc($phim['NSX']) ?></span></div>
    <div class="info-item"><i>⏱</i><strong>Thời lượng:</strong> <span class="badge"><?= esc($phim['ThoiLuong']) ?></span></div>
    <div class="info-item"><i>🌏</i><strong>Quốc gia:</strong> <span class="badge"><?= esc($phim['QuocGia']) ?></span></div>

    <div class="description">
        <strong>📝 Mô tả:</strong><br>
        <?= nl2br(esc($phim['MoTa'])) ?>
    </div>

    <a href="<?= base_url('phim') ?>" class="back-btn">← Trở về danh sách phim</a>
</div>
</body>
</html>
