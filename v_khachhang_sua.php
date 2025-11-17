<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Sửa Khách Hàng</title>
<style>
    body { font-family: Arial; background: #fff5f5; padding: 40px; }
    .container { width: 500px; margin: 0 auto; background: #fff; padding: 25px; border-radius: 10px; box-shadow: 0px 0px 10px #ccc; }
    input, button { width: 100%; padding: 10px; margin: 8px 0; }
    button { background: #007bff; color: #fff; border: none; cursor: pointer; }
    button:hover { opacity: .8; }
    a { text-decoration: none; color: #007bff; }
</style>
</head>
<body>

<div class="container">
    <h2>Sửa Khách Hàng</h2>

    <form action="<?= base_url('khachhang/xuly_sua/'.$kh['MaKH']) ?>" method="post">
        <input type="text" name="HoTen" value="<?= $kh['HoTen'] ?>" required>
        <input type="number" name="NamSinh" value="<?= $kh['NamSinh'] ?>" required min="1900" max="2025">
        <input type="email" name="Email" value="<?= $kh['Email'] ?>" required>
        <input type="text" name="SoDienThoai" value="<?= $kh['SoDienThoai'] ?>" required>

        <button type="submit">Lưu thay đổi</button>
        <a href="<?= base_url('khachhang') ?>">⬅ Trở lại</a>
    </form>
</div>

</body>
</html>
