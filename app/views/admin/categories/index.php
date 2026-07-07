<?php
require_once ROOT_DIR . '/app/views/admin/layouts/headerAdmin.php';
require_once ROOT_DIR . '/app/views/admin/layouts/sidebar.php';
?>

<div class="container-fluid mt-5 mb-5" style="background: #f8f9fa; padding: 30px 0;">
    <div class="container">
        <div class="row mb-5">
            <div class="col-md-12">
                <h1 style="font-weight: 700; color: #333; font-size: 36px;">Quản Lý Danh Mục</h1>
                <p style="color: #666; font-size: 15px;">Danh sách tất cả các danh mục khóa học</p>
            </div>
        </div>

        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-header bg-white border-bottom p-4 d-flex justify-content-between align-items-center">
                <h5 class="mb-0" style="font-weight: 700;">Danh Sách Danh Mục</h5>
                <a href="/categories/add" class="btn btn-primary" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none;">
                    <i class="fas fa-plus mr-2"></i> Thêm Danh Mục
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-striped mb-0">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">Ảnh</th>
                                <th scope="col">Tên danh mục</th>
                                <th scope="col">Slug</th>
                                <th scope="col">Mô tả</th>
                                <th scope="col">Trạng thái</th>
                                <th scope="col">Ngày tạo</th>
                                <th scope="col" class="text-end">Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($categories)): ?>
                                <?php foreach ($categories as $category): ?>
                                    <tr>
                                        <td style="vertical-align: middle;">
                                            <?php if (!empty($category['image'])): ?>
                                                <img src="<?php echo htmlspecialchars($category['image']); ?>" alt="Category Image" class="img-thumbnail" style="width: 60px; height: 60px; object-fit: cover;">
                                            <?php else: ?>
                                                <div class="bg-light d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; border-radius: 8px;">
                                                    <i class="fas fa-image text-muted"></i>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                        <td style="font-weight: 600; vertical-align: middle;"><?php echo htmlspecialchars($category['name']); ?></td>
                                        <td style="vertical-align: middle;"><?php echo htmlspecialchars($category['slug']); ?></td>
                                        <td style="vertical-align: middle;"><?php echo htmlspecialchars($category['description'] ?? ''); ?></td>
                                        <td style="vertical-align: middle;">
                                            <?php if (!empty($category['is_active'])): ?>
                                                <span class="badge bg-success rounded-pill px-3 py-2">Hoạt động</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary rounded-pill px-3 py-2">Không hoạt động</span>
                                            <?php endif; ?>
                                        </td>
                                        <td style="vertical-align: middle;"><?php echo htmlspecialchars($category['created_at']); ?></td>
                                        <td class="text-end" style="vertical-align: middle;">
                                            <div class="btn-group">
                                                <a href="/categories/update/<?php echo $category['id']; ?>" class="btn btn-outline-primary btn-sm">
                                                    <i class="fas fa-edit"></i> Sửa
                                                </a>
                                                <button class="btn btn-outline-danger btn-sm delete-category-btn" data-id="<?php echo $category['id']; ?>">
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
                                            <i class="fas fa-list mb-3" style="font-size: 48px;"></i>
                                            <h5>Không có danh mục nào</h5>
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
        document.querySelectorAll('.delete-category-btn').forEach(function(button) {
            button.addEventListener('click', function() {
                const categoryId = this.getAttribute('data-id');

                Swal.fire({
                    title: 'Bạn chắc chắn?',
                    text: 'Bạn sẽ không thể khôi phục lại danh mục này!',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Đồng ý xóa!',
                    cancelButtonText: 'Hủy'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = '/categories/delete/' + categoryId;
                    }
                });
            });
        });
    });
</script>

<?php
require_once ROOT_DIR . '/app/views/admin/layouts/footerAdmin.php';
?>