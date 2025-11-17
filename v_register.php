<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng ký tài khoản</title>
    <style>
        body { font-family: Arial; background:#1c1c2e; color:white; display:flex; justify-content:center; align-items:center; height:100vh; }
        form { background:#2b2b40; padding:30px; border-radius:8px; width:320px; box-shadow:0 0 10px rgba(0,0,0,0.5); }
        input { width:100%; padding:10px; margin:8px 0; border:none; border-radius:4px; }
        button { width:100%; padding:10px; background:#4e4efc; color:white; border:none; border-radius:4px; cursor:pointer; }
        button:hover { background:#6d6dff; }
        a { color:#00ffff; text-decoration:none; }
    </style>
</head>
<body>

<form action="<?= base_url('c_auth/process_register') ?>" method="post">

    <h2>Đăng ký tài khoản</h2>
    <?php if(session()->getFlashdata('error')): ?>
        <p style="color:red;"><?= session()->getFlashdata('error') ?></p>
    <?php endif; ?>

    <label>Tên đăng nhập:</label>
    <input type="text" name="username" required>

    <label>Mật khẩu:</label>
    <input type="password" name="password" required>

    <label>Xác nhận mật khẩu:</label>
    <input type="password" name="confirm" required>

    <button type="submit">Đăng ký</button>
    <p>Đã có tài khoản? <a href="<?= base_url('c_auth') ?>">Đăng nhập</a></p>
</form>

</body>
</html>
