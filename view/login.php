<?php require 'view/layout/header.php'; ?>

<div class="row justify-content-center">
<div class="col-md-5">

<div class="card shadow">

<div class="card-body">

<h4 class="text-center mb-4">
<i class="bi bi-lock"></i> Đăng nhập
</h4>

<form method="POST">

<div class="mb-3">
<label class="form-label">Email</label>
<input class="form-control"
name="email"
type="email"
placeholder="Nhập email"
required>
</div>

<div class="mb-3">
<label class="form-label">Mật khẩu</label>
<input type="password"
class="form-control"
name="password"
placeholder="Nhập mật khẩu"
required>
</div>

<button class="btn btn-primary w-100 py-2">
<i class="bi bi-box-arrow-in-right"></i> Đăng nhập
</button>

</form>

<?php if(isset($error)): ?>
<div class="alert alert-danger mt-3">
<i class="bi bi-exclamation-circle"></i> <?= $error ?>
</div>
<?php endif; ?>

<hr>

<div class="text-center">

Chưa có tài khoản?

<a href="index.php?page=register" class="text-decoration-none">
Đăng ký ngay
</a>

</div>

</div>
</div>

</div>
</div>

<?php require 'view/layout/footer.php'; ?>