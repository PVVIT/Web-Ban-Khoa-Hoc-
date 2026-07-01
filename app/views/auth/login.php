

<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<?php
$old = function ($key) {
    return htmlspecialchars($_POST[$key] ?? '');
};
?>

<div class="row justify-content-center" style="margin-top: 70px; margin-bottom: 100px;">
    <div class="col-md-5">
        <div class="card shadow-sm">
            <div class="card-body">
                <h4 class="card-title mb-4">Đăng nhập</h4>

                <?php if (!empty($errors) && is_array($errors)): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach ($errors as $e): ?>
                                <li><?php echo htmlspecialchars($e); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form action="/auth/login" method="post">
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="<?php echo $old('email'); ?>" placeholder="Nhập email của bạn" >
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Mật khẩu</label>
                        <input type="password" name="password" class="form-control" placeholder="Nhập mật khẩu của bạn" >
                    </div>

                    <div class="mb-3 form-check">
                        <input type="checkbox" name="remember" class="form-check-input" id="remember">
                        <label class="form-check-label" for="remember">Ghi nhớ đăng nhập</label>
                    </div>

                    <div class="d-grid">
                        <button class="btn btn-primary">Đăng nhập</button>
                    </div>
                </form>

                <div class="mt-3 text-center">
                    <a href="/auth/register">Chưa có tài khoản? Đăng ký</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>