<?php
$canManageRoles = $canManageRoles ?? false;
require_once ROOT_DIR . '/app/views/admin/layouts/headerAdmin.php';
require_once ROOT_DIR . '/app/views/admin/layouts/sidebar.php';
?>

<div class="container-fluid mt-5 mb-5" style="background: #f8f9fa; padding: 30px 0;">
    <div class="container">
        <div class="row mb-4">
            <div class="col-md-12">
                <h1 style="font-weight: 700; color: #333; font-size: 36px;">Chỉnh Sửa Người Dùng</h1>
                <p style="color: #666; font-size: 15px;">Cập nhật thông tin tài khoản và vai trò.</p>
            </div>
        </div>

        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-body p-4">
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach ($errors as $error): ?>
                                <li><?php echo htmlspecialchars($error); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="POST" action="/users/update/<?php echo (int)($user['id'] ?? 0); ?>">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Họ tên</label>
                            <input type="text" class="form-control" name="fullname" value="<?php echo htmlspecialchars($user['fullname'] ?? ''); ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" name="email" value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Mật khẩu mới</label>
                            <input type="password" class="form-control" name="password" placeholder="Để trống nếu không đổi">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Vai trò</label>
                            <select class="form-select" name="role" <?php echo $canManageRoles ? '' : 'disabled'; ?>>
                                <option value="student" <?php echo (($user['role'] ?? 'student') === 'student') ? 'selected' : ''; ?>>Học viên</option>
                                <option value="teacher" <?php echo (($user['role'] ?? 'student') === 'teacher') ? 'selected' : ''; ?>>Giáo viên</option>
                                <option value="admin" <?php echo (($user['role'] ?? 'student') === 'admin') ? 'selected' : ''; ?>>Quản trị viên</option>
                            </select>
                            <?php if (!$canManageRoles): ?>
                                <small class="text-muted">Bạn chỉ có thể chỉnh sửa thông tin cơ bản.</small>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Cập nhật</button>
                        <a href="/users" class="btn btn-outline-secondary">Quay lại</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once ROOT_DIR . '/app/views/admin/layouts/footerAdmin.php'; ?>