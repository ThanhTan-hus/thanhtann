<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sơ đồ ghế - <?= esc($phong['TenPhong']) ?></title>
    <style>
        body { background: #0f0f1a; color: white; font-family: 'Segoe UI', sans-serif; text-align: center; }
        .man-hinh {
            background: #00bcd4;
            width: 70%;
            margin: 20px auto;
            padding: 10px;
            border-radius: 8px;
            font-weight: bold;
        }
        .hang { display: flex; justify-content: center; margin-bottom: 10px; }
        .ghe {
            width: 40px; height: 40px;
            background: #ccc; color: #000;
            border-radius: 8px; margin: 5px;
            display: flex; align-items: center; justify-content: center;
            cursor: pointer; transition: 0.2s;
        }
        .ghe.trong { background: white; }
        .ghe.dadat { background: red; color: white; cursor: not-allowed; }
        .ghe.chon { background: orange; }
        .legend { margin: 20px; }
        .btn {
            background: #00bcd4; color: white; border: none; padding: 10px 15px;
            border-radius: 6px; cursor: pointer; margin: 10px;
        }
        .btn:hover { background: #0097a7; }
    </style>
</head>
<body>

<h2>🎟 Sơ đồ ghế - <?= esc($phong['TenPhong']) ?> (Số chỗ: <?= esc($soCho) ?>)</h2>
<div class="man-hinh">MÀN HÌNH</div>

<div id="so-do">
    <?php for ($i = 0; $i < $soHang; $i++): ?>
        <div class="hang">
            <div style="width:40px; font-weight:bold;"><?= $hangs[$i] ?></div>
            <?php for ($j = 1; $j <= $soCot; $j++): 
                $key = $hangs[$i] . $j;
                if ($i * $soCot + $j > $soCho) break;
                $trangThai = $gheDaCo[$key] ?? 'Trong';
                $class = $trangThai == 'DaDat' ? 'dadat' : 'trong';
            ?>
                <div class="ghe <?= $class ?>" data-key="<?= $key ?>"><?= $key ?></div>
            <?php endfor; ?>
        </div>
    <?php endfor; ?>
</div>

<div class="legend">
    <span style="color:white;">⬜ Ghế trống</span> |
    <span style="color:red;">🟥 Ghế đã đặt</span> |
    <span style="color:orange;">🟧 Ghế bạn chọn</span>
</div>

<form id="chon-ghe" action="<?= base_url('ve/form_them') ?>" method="get">
    <input type="hidden" name="maphong" value="<?= esc($phong['MaPhong']) ?>">
    <input type="hidden" id="ghe-input" name="ghe">
    <button type="submit" class="btn">Tiếp tục đặt vé</button>
    <a href="<?= base_url('ghe') ?>" class="btn" style="background:#555;">Quay lại danh sách phòng</a>
</form>

<script>
document.querySelectorAll('.ghe.trong').forEach(ghe => {
    ghe.addEventListener('click', () => {
        document.querySelectorAll('.ghe.chon').forEach(g => g.classList.remove('chon'));
        ghe.classList.add('chon');
        document.getElementById('ghe-input').value = ghe.dataset.key;
    });
});
</script>

</body>
</html>
