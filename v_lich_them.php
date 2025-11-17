<h2>➕ Thêm Lịch Chiếu</h2>
<form method="post" action="<?= base_url('lichchieu/xuly_them') ?>">
    <label>Phim:</label>
    <select name="MaPhim" required>
        <?php foreach($dsPhim as $p): ?>
            <option value="<?= $p['MaPhim'] ?>"><?= $p['TenPhim'] ?></option>
        <?php endforeach; ?>
    </select><br><br>

    <label>Phòng chiếu:</label>
    <select name="MaPhong" required>
        <?php foreach($dsPhong as $ph): ?>
            <option value="<?= $ph['MaPhong'] ?>"><?= $ph['TenPhong'] ?></option>
        <?php endforeach; ?>
    </select><br><br>

    <label>Ngày chiếu:</label>
    <input type="date" name="NgayChieu" required><br><br>

    <label>Giờ chiếu:</label>
    <input type="time" name="GioChieu" required><br><br>

    <label>Giá vé:</label>
    <input type="number" name="GiaVe" required><br><br>

    <button type="submit">Lưu</button>
</form>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm Lịch Chiếu</title>
    <style>
        body {
            font-family: "Segoe UI", Arial, sans-serif;
            background: #fff7f5;
            padding: 40px;
        }
        h1 {
            color: #b22222;
            text-align: center;
        }
        form {
            background: #fff;
            border: 2px solid #ffcccc;
            border-radius: 12px;
            max-width: 500px;
            margin: 20px auto;
            padding: 30px;
            box-shadow: 0 3px 6px rgba(0,0,0,0.1);
        }
        label {
            display: block;
            font-weight: bold;
            margin-top: 10px;
            color: #b22222;
        }
        select, input {
            width: 100%;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 6px;
            margin-top: 5px;
        }
        button {
            background: #d32f2f;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            margin-top: 20px;
            cursor: pointer;
        }
        button:hover {
            background: #b71c1c;
        }
        .back {
            display: inline-block;
            margin-top: 15px;
            color: #333;
            text-decoration: none;
        }
        .back:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <h1>🎬 Thêm Lịch Chiếu Mới</h1>

    <form method="post" action="<?= base_url('lichchieu/xuly_them') ?>">
        <label for="MaPhim">Chọn phim:</label>
        <select name="MaPhim" id="MaPhim" required>
            <option value="">-- Chọn phim --</option>
            <?php foreach($dsPhim as $p): ?>
                <option value="<?= $p['MaPhim'] ?>"><?= esc($p['TenPhim']) ?></option>
            <?php endforeach; ?>
        </select>

        <label for="MaPhong">Chọn phòng chiếu:</label>
        <select name="MaPhong" id="MaPhong" required>
            <option value="">-- Chọn phòng --</option>
            <?php foreach($dsPhong as $ph): ?>
                <option value="<?= $ph['MaPhong'] ?>"><?= esc($ph['TenPhong']) ?></option>
            <?php endforeach; ?>
        </select>

        <label for="NgayChieu">Ngày chiếu:</label>
        <input type="date" name="NgayChieu" id="NgayChieu" required>

        <label for="GioChieu">Giờ chiếu:</label>
        <input type="time" name="GioChieu" id="GioChieu" required>

        <label for="GiaVe">Giá vé (VNĐ):</label>
        <input type="number" name="GiaVe" id="GiaVe" placeholder="Nhập giá vé..." required>

        <button type="submit">💾 Lưu lịch chiếu</button>
        <br>
        <a href="<?= base_url('lichchieu') ?>" class="back">⬅ Quay lại danh sách</a>
    </form>
</body>
</html>
