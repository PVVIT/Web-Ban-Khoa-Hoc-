<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<?php
$old = function ($key) {
    return htmlspecialchars($_POST[$key] ?? '');
};
?>

<section class="vh-100" style="background-color: #508bfc; margin-top: -10px; ">
  <div class="container py-5 h-100">
    <div class="row d-flex justify-content-center align-items-center h-100">
      <div class="col-12 col-md-8 col-lg-6 col-xl-5">
        <div class="card shadow-2-strong" style="border-radius: 1rem;">
          <div class="card-body p-5 text-center">

            <h3 class="mb-5">Đăng nhập</h3>

            <?php if (!empty($errors) && is_array($errors)): ?>
                <div class="alert alert-danger text-start">
                    <ul class="mb-0">
                        <?php foreach ($errors as $e): ?>
                            <li><?php echo htmlspecialchars($e); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form action="/auth/login" method="post">

                <div data-mdb-input-init class="form-outline mb-4 text-start">
                  <input type="email" id="typeEmailX-2" name="email" class="form-control form-control-lg" value="<?php echo $old('email'); ?>" />
                  <label class="form-label" for="typeEmailX-2">Email</label>
                </div>

                <div data-mdb-input-init class="form-outline mb-4 text-start">
                  <input type="password" id="typePasswordX-2" name="password" class="form-control form-control-lg" />
                  <label class="form-label" for="typePasswordX-2">Mật khẩu</label>
                </div>

                <div class="form-check d-flex justify-content-start mb-4">
                  <input class="form-check-input" type="checkbox" name="remember" value="1" id="form1Example3" />
                  <label class="form-check-label" for="form1Example3"> Ghi nhớ đăng nhập </label>
                </div>

                <button class="btn btn-primary btn-lg btn-block" type="submit">Đăng nhập</button>

            </form>

            <div class="mt-3 text-center">
                <a href="/auth/register">Chưa có tài khoản? Đăng ký</a>
            </div>

            <hr class="my-4">

            <button data-mdb-button-init data-mdb-ripple-init class="btn btn-lg btn-block btn-primary mb-2" style="background-color: #dd4b39;" type="button">
                <i class="fab fa-google me-2"></i> Đăng nhập bằng Google
            </button>
            <button data-mdb-button-init data-mdb-ripple-init class="btn btn-lg btn-block btn-primary mb-2" style="background-color: #3b5998;" type="button">
                <i class="fab fa-facebook-f me-2"></i> Đăng nhập bằng Facebook
            </button>

          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>