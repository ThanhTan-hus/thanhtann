<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng nhập quản trị</title>
    <style>
        body {
            background: #12121b; color: white; font-family: Arial;
            display: flex; justify-content: center; align-items: center;
            height: 100vh;
        }
        form {
            background: #1e1e2f; padding: 40px; border-radius: 10px;
            box-shadow: 0 0 20px rgba(255,255,255,0.1); width: 320px;
        }
        h2 { text-align: center; color: #6d5dfc; margin-bottom: 20px; }
        input {
            width: 100%; padding: 10px; margin: 10px 0;
            border: none; border-radius: 5px;
        }
        button {
            width: 100%; padding: 10px; background: #6d5dfc;
            border: none; color: white; border-radius: 5px; cursor: pointer;
        }
        a { color: #6d5dfc; text-decoration: none; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <form method="post" action="<?= base_url('c_admin/login') ?>">
        <h2>Đăng nhập quản trị</h2>
        <?php if (session()->getFlashdata('error')): ?>
            <p style="color:red;"><?= session()->getFlashdata('error') ?></p>
        <?php endif; ?>
        <input type="text" name="username" placeholder="Tên đăng nhập" required>
        <input type="password" name="password" placeholder="Mật khẩu" required>
        <button type="submit">Đăng nhập</button>
        <p style="text-align:center; margin-top:10px;">
            Quay lại <a href="<?= base_url('home') ?>">Trang chủ</a>
        </p>
    </form>
</body>
</html>
