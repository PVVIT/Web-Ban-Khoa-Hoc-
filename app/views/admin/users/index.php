<?php
require_once ROOT_DIR . '/app/views/admin/layouts/headerAdmin.php';
require_once ROOT_DIR . '/app/views/admin/layouts/sidebar.php';
?>

<div class="container-fluid mt-5 mb-5" style="background: #f8f9fa; padding: 30px 0;">
    <div class="container">
        <div class="row mb-4 align-items-center">
            <div class="col-md-8">
                <h1 style="font-weight: 700; color: #333; font-size: 36px;">Quản Lý Người Dùng</h1>
                <p style="color: #666; font-size: 15px;">Quản trị tài khoản người dùng và phân quyền trong hệ thống.</p>
            </div>
            <div class="col-md-4 text-md-end">
                <a href="/users/add" class="btn btn-primary" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none;">
                    <i class="fas fa-plus me-2"></i> Thêm người dùng
                </a>
            </div>
        </div>

        <div class="alert alert-info border-0 rounded-3" role="alert">
            <i class="fas fa-info-circle me-2"></i>
            Chỉ tài khoản super admin (ID 1) mới có quyền đổi vai trò cho các tài khoản khác.
        </div>

        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-header bg-white border-bottom p-4 d-flex justify-content-between align-items-center">
                <h5 class="mb-0" style="font-weight: 700;">Danh Sách Người Dùng</h5>
                <span class="badge bg-primary rounded-pill px-3 py-2">Tổng: <?php echo count($users ?? []); ?></span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-striped mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Họ tên</th>
                                <th>Email</th>
                                <th>Vai trò</th>
                                <th>Ngày tạo</th>
                                <th class="text-end">Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($users)): ?>
                                <?php foreach ($users as $user): ?>
                                    <tr>
                                        <td style="font-weight: 600; vertical-align: middle;">
                                            <div class="d-flex align-items-center gap-2">
                                                <div style="width: 40px; height: 40px; border-radius: 50%; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center; color: white; font-weight: 600;">
                                                    <?php echo strtoupper(substr($user['fullname'], 0, 1)); ?>
                                                </div>
                                                <div>
                                                    <?php echo htmlspecialchars($user['fullname']); ?>
                                                    <?php if ((int)$user['id'] === 1): ?>
                                                        <div class="small text-danger">Super Admin</div>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </td>
                                        <td style="vertical-align: middle;"><?php echo htmlspecialchars($user['email']); ?></td>
                                        <td style="vertical-align: middle;">
                                            <?php
                                            $roleClass = [
                                                'admin' => 'bg-primary',
                                                'teacher' => 'bg-warning text-dark',
                                                'student' => 'bg-info text-dark'
                                            ];
                                            $roleText = [
                                                'admin' => 'Quản trị viên',
                                                'teacher' => 'Giáo viên',
                                                'student' => 'Học viên'
                                            ];
                                            ?>
                                            <span class="badge rounded-pill px-3 py-2 <?php echo $roleClass[$user['role']] ?? 'bg-secondary'; ?>">
                                                <?php echo $roleText[$user['role']] ?? ucfirst($user['role']); ?>
                                            </span>
                                        </td>
                                        <td style="vertical-align: middle;"><?php echo htmlspecialchars($user['created_at']); ?></td>
                                        <td class="text-end" style="vertical-align: middle;">
                                            <div class="btn-group">
                                                <a href="/users/update/<?php echo $user['id']; ?>" class="btn btn-outline-primary btn-sm">
                                                    <i class="fas fa-edit"></i> Sửa
                                                </a>
                                                <?php if ((int)$user['id'] !== 1 && (int)$user['id'] !== (int)($_SESSION['user']['id'] ?? 0)): ?>
                                                    <button class="btn btn-outline-danger btn-sm delete-user-btn" data-id="<?php echo $user['id']; ?>">
                                                        <i class="fas fa-trash"></i> Xóa
                                                    </button>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted">
                                        <i class="fas fa-users mb-3" style="font-size: 48px;"></i>
                                        <h5>Chưa có người dùng nào</h5>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.delete-user-btn').forEach(function(button) {
            button.addEventListener('click', function() {
                const userId = this.getAttribute('data-id');
                Swal.fire({
                    title: 'Bạn chắc chắn?',
                    text: 'Tài khoản này sẽ bị xóa khỏi hệ thống.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Đồng ý xóa',
                    cancelButtonText: 'Hủy'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = '/users/delete/' + userId;
                    }
                });
            });
        });
    });
</script>

<?php require_once ROOT_DIR . '/app/views/admin/layouts/footerAdmin.php'; ?>