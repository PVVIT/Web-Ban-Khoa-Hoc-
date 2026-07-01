<?php
// Include header
require_once ROOT_DIR . '/app/views/admin/layouts/headerAdmin.php';
// Include sidebar
require_once ROOT_DIR . '/app/views/admin/layouts/sidebar.php';
?>

<div class="container-fluid mt-5 mb-5" style="background: #f8f9fa; padding: 30px 0;">
    <div class="container">
        <div class="row mb-5">
            <div class="col-md-12">
                <h1 style="font-weight: 700; color: #333; font-size: 36px;">Quản Lý Khóa Học</h1>
                <p style="color: #666; font-size: 15px;">Danh sách tất cả các khóa học</p>
            </div>
        </div>

        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-header bg-white border-bottom p-4 d-flex justify-content-between align-items-center">
                <h5 class="mb-0" style="font-weight: 700;">Danh Sách Khóa Học</h5>
                <button class="btn btn-primary" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none;">
                    <i class="fas fa-plus mr-2"></i> Thêm Khóa Học
                </button>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="font-weight: 600; color: #666;">Tên Khóa Học</th>
                                <th style="font-weight: 600; color: #666;">Giáo Viên</th>
                                <th style="font-weight: 600; color: #666;">Giá</th>
                                <th style="font-weight: 600; color: #666;">Số Học Viên</th>
                                <th style="font-weight: 600; color: #666;">Hành Động</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($courses)): ?>
                                <?php foreach ($courses as $course): ?>
                                    <tr>
                                        <td style="font-weight: 500;"><?php echo htmlspecialchars($course['title']); ?></td>
                                        <td><?php echo htmlspecialchars($course['teacher'] ?? 'N/A'); ?></td>
                                        <td><?php echo number_format($course['price'], 0, ',', '.'); ?> VNĐ</td>
                                        <td>
                                            <span class="badge" style="background: #4facfe;"><?php echo $course['enrollment_count'] ?? 0; ?></span>
                                        </td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-primary mr-2">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-danger">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted p-4">Không có khóa học nào</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
// Include footer
require_once ROOT_DIR . '/app/views/admin/layouts/footerAdmin.php';
?>
