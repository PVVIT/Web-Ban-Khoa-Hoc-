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
                <a href="/courses/add" class="btn btn-primary" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none;">
                    <i class="fas fa-plus mr-2"></i> Thêm Khóa Học
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-striped mb-0">
                        <thead class="table-light">
                            <tr>
                                <th scope="col" style="width: 100px;">Hình Ảnh</th>
                                <th scope="col">Tên khóa học</th>
                                <th scope="col">Giáo Viên</th>
                                <th scope="col">Danh Mục</th>
                                <th scope="col">Giá Tiền</th>
                                <th scope="col">Trạng Thái</th>
                                <th scope="col" class="text-end">Hành Động</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($courses)): ?>
                                <?php foreach ($courses as $course): ?>
                                    <tr>
                                        <td>
                                            <?php if (!empty($course['image'])): ?>
                                                <img src="<?php echo htmlspecialchars($course['image']); ?>" alt="Course Image" class="img-thumbnail" style="width: 70px; height: 70px; object-fit: cover;">
                                            <?php else: ?>
                                                <div class="bg-light d-flex align-items-center justify-content-center" style="width: 70px; height: 70px; border-radius: 8px;">
                                                    <i class="fas fa-image text-muted" style="font-size: 24px;"></i>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                        <td style="font-weight: 500; vertical-align: middle;"><?php echo htmlspecialchars($course['title']); ?></td>
                                        <td style="vertical-align: middle;"><?php echo htmlspecialchars($course['teacher'] ?? 'N/A'); ?></td>
                                        <td style="vertical-align: middle;">
                                            <span class="badge bg-light text-dark">
                                                <?php echo htmlspecialchars($course['category_name'] ?? 'Chưa phân loại'); ?>
                                            </span>
                                        </td>
                                        <td style="vertical-align: middle;">
                                            <span class="text-success fw-semibold">
                                                <?php
                                                $priceValue = $course['price'] ?? '';
                                                if ($priceValue === '' || (is_numeric($priceValue) && (float)$priceValue == 0)) {
                                                    echo 'Miễn phí';
                                                } else {
                                                    echo number_format((float)$priceValue, 0, ',', '.') . ' VNĐ';
                                                }
                                                ?>
                                            </span>
                                        </td>
                                        <td style="vertical-align: middle;">
                                            <?php if ($course['is_active']): ?>
                                                <span class="badge bg-success rounded-pill px-3 py-2">Hoạt động</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary rounded-pill px-3 py-2">Không hoạt động</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-end" style="vertical-align: middle;">
                                            <div class="btn-group">
                                                <a href="/courses/update/<?php echo $course['id']; ?>" class="btn btn-outline-primary btn-sm">
                                                    <i class="fas fa-edit"></i> Sửa
                                                </a>
                                                <button class="btn btn-outline-danger btn-sm delete-course-btn" data-id="<?php echo $course['id']; ?>">
                                                    <i class="fas fa-trash"></i> Xóa
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <div class="text-muted">
                                            <i class="fas fa-book-open mb-3" style="font-size: 48px;"></i>
                                            <h5>Không có khóa học nào</h5>
                                        </div>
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
        const deleteButtons = document.querySelectorAll('.delete-course-btn');

        deleteButtons.forEach(button => {
            button.addEventListener('click', function() {
                const courseId = this.getAttribute('data-id');

                Swal.fire({
                    title: 'Bạn chắc chắn?',
                    text: "Bạn sẽ không thể khôi phục lại khóa học này!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Đồng ý xóa!',
                    cancelButtonText: 'Hủy'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = '/courses/delete/' + courseId;
                    }
                });
            });
        });
    });
</script>

<?php
// Include footer
require_once ROOT_DIR . '/app/views/admin/layouts/footerAdmin.php';
?>