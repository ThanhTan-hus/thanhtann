<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Danh Sách Khách Hàng</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        body {
            font-family: "Segoe UI", sans-serif;
            background: #f6f8fa;
            margin: 40px;
        }
        h1 { color: #333; text-align: center; }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: center;
        }
        th {
            background-color: #007bff;
            color: white;
        }
        tr:hover { background-color: #f1f1f1; }
        a.btn {
            text-decoration: none;
            color: white;
            padding: 8px 12px;
            border-radius: 5px;
            margin-right: 4px;
        }
        .btn-danger { background: #dc3545; }
        .btn-primary { background: #007bff; }
        .btn-add {
            background: #28a745;
            padding: 10px 15px;
            border-radius: 6px;
            text-decoration: none;
            color: white;
            font-weight: 600;
        }
        .top-bar {
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
        }
    </style>
</head>

<body>

    <h1>Danh Sách Khách Hàng</h1>

    <div class="top-bar">
        <a href="<?= base_url('khachhang/them') ?>" class="btn-add">➕ Thêm khách hàng</a>
        <a href="<?= base_url('home') ?>" class="btn btn-secondary">🏠 Trang chủ</a>
    </div>

    <table>
        <tr>
            <th>Mã KH</th>
            <th>Họ Tên</th>
            <th>Năm Sinh</th>
            <th>Email</th>
            <th>Số Điện Thoại</th>
            <th>Hành Động</th>
        </tr>

        <?php if (!empty($khachhang)): ?>
            <?php foreach ($khachhang as $kh): ?>
            <tr>
                <td><?= $kh['MaKH'] ?></td>
                <td><?= $kh['HoTen'] ?></td>
                <td><?= $kh['NamSinh'] ?: '—' ?></td>
                <td><?= $kh['Email'] ?></td>
                <td><?= $kh['SoDienThoai'] ?></td>
                <td>
                    <a href="<?= base_url('khachhang/sua/'.$kh['MaKH']) ?>" class="btn btn-primary">✏ Sửa</a>
                    <a href="#" class="btn btn-danger" onclick="confirmDelete('<?= $kh['MaKH'] ?>', '<?= $kh['HoTen'] ?>')">🗑 Xóa</a>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="6">Không có khách hàng nào.</td></tr>
        <?php endif; ?>
    </table>

    <script>
        // Thông báo khi thêm / sửa / xóa
        <?php if(session()->has('success')): ?>
        Swal.fire({
            icon: "success",
            title: "Thành công!",
            text: "<?= session('success') ?>",
            confirmButtonColor: "#6d5dfc"
        });
        <?php endif; ?>

        <?php if(session()->has('error')): ?>
        Swal.fire({
            icon: "error",
            title: "Lỗi!",
            text: "<?= session('error') ?>",
            confirmButtonColor: "#6d5dfc"
        });
        <?php endif; ?>

        // 🛑 Cảnh báo xác nhận xóa
        function confirmDelete(maKH, hoTen) {
            Swal.fire({
                title: "Xác nhận xóa?",
                html: "Bạn có chắc muốn xóa khách hàng <b>" + hoTen + "</b> (Mã: " + maKH + ")?<br><br>Hành động này không thể hoàn tác!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "🗑️ Xóa",
                cancelButtonText: "❌ Hủy",
                confirmButtonColor: "#dc3545",
                cancelButtonColor: "#6c757d"
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "<?= base_url('khachhang/xoa/') ?>" + maKH;
                }
            });
        }
    </script>

</body>
</html>
