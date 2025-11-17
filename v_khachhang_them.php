<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Thêm khách hàng</title>

<!-- Bootstrap + SweetAlert2 -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css">
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
body {
    background: #12121b;
    color: #fff;
}
.container-box {
    max-width: 550px;
    background: #1f2033;
    padding: 25px;
    border-radius: 12px;
    margin-top: 40px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.4);
}
label { font-weight: 600; }
input {
    background: #2a2c44 !important;
    border: none !important;
    color: #fff !important;
}
input:focus {
    border: 1px solid #6d5dfc !important;
    box-shadow: 0 0 6px #6d5dfc !important;
}
.btn-custom {
    background: #6d5dfc;
    font-weight: 600;
}
.btn-custom:hover {
    background: #5548d8;
}
.error-text {
    font-size: 0.85rem;
    color: #ff6b6b;
}
</style>
</head>

<body>
<?php if(session()->has('success')): ?>
<script>
Swal.fire({
    icon: 'success',
    title: 'Thành công!',
    text: '<?= session('success') ?>',
    confirmButtonColor: '#6d5dfc'
});
</script>
<?php endif; ?>

<?php if(session()->has('error')): ?>
<script>
Swal.fire({
    icon: 'error',
    title: 'Lỗi!',
    text: '<?= session('error') ?>',
    confirmButtonColor: '#6d5dfc'
});
</script>
<?php endif; ?>


<div class="container d-flex justify-content-center">
    <div class="container-box">

        <h3 class="text-center mb-3">➕ Thêm khách hàng mới</h3>

        <!-- ⚙️ Quan trọng: có id="formKH" -->
        <form id="formKH" action="<?= base_url('khachhang/xuly_them') ?>" method="post">
            <div class="mb-3">
                <label>Họ và Tên:</label>
                <input type="text" name="HoTen" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Năm Sinh:</label>
                <input type="number" name="NamSinh" class="form-control">
            </div>

            <div class="mb-3">
                <label>Email:</label>
                <input type="email" id="Email" name="Email" class="form-control" required>
                <small id="email-error" class="error-text"></small>
            </div>

            <div class="mb-3">
                <label>Số Điện Thoại:</label>
                <input type="text" name="SoDienThoai" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-custom w-100">Thêm khách hàng</button>
        </form>

        <a href="<?= base_url('khachhang') ?>" class="btn btn-secondary w-100 mt-3">⬅ Quay lại</a>
    </div>
</div>

<!-- ⚡ Hiển thị lỗi bằng SweetAlert -->
<?php if(session()->has('error')): ?>
<script>
Swal.fire({
    icon: "error",
    title: "Lỗi!",
    text: "<?= session('error') ?>",
});
</script>
<?php endif; ?>

<?php if(session()->has('success')): ?>
<script>
Swal.fire({
    icon: "success",
    title: "Thành công!",
    text: "<?= session('success') ?>",
});
</script>
<?php endif; ?>

<!-- ✅ Kiểm tra email trùng -->
<script>
$("#Email").on("blur", function () {
    var email = $(this).val();
    if (email.length > 0) {
        $.get("<?= base_url('khachhang/checkEmail/') ?>" + email, function (res) {
            if (res.exists) {
                $("#email-error").text("❌ Email đã tồn tại!");
            } else {
                $("#email-error").text("");
            }
        });
    }
});

$("#formKH").on("submit", function (e) {
    if ($("#email-error").text() !== "") {
        e.preventDefault();
        Swal.fire({
            icon: "warning",
            title: "Email bị trùng!",
            text: "Vui lòng nhập email khác.",
        });
    }
});
</script>

</body>
</html>
