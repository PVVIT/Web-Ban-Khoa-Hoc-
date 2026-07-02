<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<?php
$old = function ($key) {
    return htmlspecialchars($_POST[$key] ?? '');
};
?>

<style>
.gradient-custom-3 {
    background: linear-gradient(to right, rgba(255, 255, 255, 0.5), rgba(143, 211, 244, 0.5));
}
</style>

<section class="vh-100 bg-image" style="background-image: url('https://mdbcdn.b-cdn.net/img/Photos/new-templates/search-box/img4.webp'); background-size: cover; background-position: center;">
  <div class="mask d-flex align-items-center h-100 gradient-custom-3">
    <div class="container h-100">
      <div class="row d-flex justify-content-center align-items-center h-100">
        <div class="col-12 col-md-9 col-lg-7 col-xl-6">
          <div class="card" style="border-radius: 15px;">
            <div class="card-body p-5">
              
              <h2 class="text-uppercase text-center mb-5">Đăng ký</h2>

              <?php if (!empty($errors) && is_array($errors)): ?>
                  <div class="alert alert-danger text-start">
                      <ul class="mb-0">
                          <?php foreach ($errors as $e): ?>
                              <li><?php echo htmlspecialchars($e); ?></li>
                          <?php endforeach; ?>
                      </ul>
                  </div>
              <?php endif; ?>

              <form action="/auth/register" method="post">

                <div data-mdb-input-init class="form-outline mb-4">
                  <input type="text" id="fullname" name="fullname" class="form-control form-control-lg" value="<?php echo $old('fullname'); ?>" />
                  <label class="form-label" for="fullname">Họ và tên</label>
                </div>

                <div data-mdb-input-init class="form-outline mb-4">
                  <input type="email" id="email" name="email" class="form-control form-control-lg" value="<?php echo $old('email'); ?>" />
                  <label class="form-label" for="email">Email của bạn</label>
                </div>

                <div data-mdb-input-init class="form-outline mb-4">
                  <input type="password" id="password" name="password" class="form-control form-control-lg" />
                  <label class="form-label" for="password">Mật khẩu</label>
                </div>

                <div data-mdb-input-init class="form-outline mb-4">
                  <input type="password" id="password_confirm" name="password_confirm" class="form-control form-control-lg" />
                  <label class="form-label" for="password_confirm">Xác nhận mật khẩu</label>
                </div>

                <div class="d-flex justify-content-center">
                 <button type="submit" class="btn btn-success btn-block btn-lg gradient-custom-4 text-body">Đăng ký</button>
                </div>

                <p class="text-center text-muted mt-5 mb-0">
                    Bạn đã có tài khoản? <a href="/auth/login" class="fw-bold text-body"><u>Đăng nhập</u></a>
                </p>

              </form>

            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>