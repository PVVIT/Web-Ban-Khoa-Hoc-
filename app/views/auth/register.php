<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<?php
$old = function ($key) {
    return htmlspecialchars($_POST[$key] ?? '');
};
?>

<div class="row justify-content-center" style="margin-top: 70px; margin-bottom: 100px;">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-body">
                <h4 class="card-title mb-4">Đăng ký</h4>

                <?php if (!empty($errors) && is_array($errors)): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach ($errors as $e): ?>
                                <li><?php echo htmlspecialchars($e); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form action="/auth/register" method="post">
                    <div class="mb-3">
                        <label class="form-label">Họ và tên</label>
                        <input type="text" name="fullname" class="form-control" value="<?php echo $old('fullname'); ?>" placeholder="Nhập họ và tên của bạn">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="<?php echo $old('email'); ?>" placeholder="Nhập email của bạn">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Mật khẩu</label>
                        <input type="password" name="password" class="form-control" placeholder="Nhập mật khẩu">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Xác nhận mật khẩu</label>
                        <input type="password" name="password_confirm" class="form-control" placeholder="Xác nhận mật khẩu">
                    </div>

                    <div class="d-grid">
                        <button class="btn btn-primary">Đăng ký</button>
                    </div>
                </form>

                <div class="mt-3 text-center">
                    <a href="/auth/login">Bạn đã có tài khoản? Đăng nhập</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>