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
                <h1 style="font-weight: 700; color: #333; font-size: 36px;">Chỉnh Sửa Khóa Học</h1>
                <p style="color: #666; font-size: 15px;">Cập nhật thông tin cho khóa học</p>
            </div>
        </div>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger" style="margin-bottom: 20px;">
                <ul class="mb-0">
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo htmlspecialchars($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php if (!empty($course)): ?>
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-header bg-white border-bottom p-4">
                    <h5 class="mb-0" style="font-weight: 700;">Thông Tin Khóa Học</h5>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="" enctype="multipart/form-data">
                        <div class="form-group mb-4">
                            <label for="title" style="font-weight: 600; color: #333;">Tên Khóa Học</label>
                            <input type="text" class="form-control" id="title" name="title" required style="padding: 12px 16px;" value="<?php echo htmlspecialchars($course['title'] ?? ''); ?>">
                        </div>

                        <div class="form-group mb-4">
                            <label for="description" style="font-weight: 600; color: #333;">Mô Tả</label>
                            <textarea class="form-control" id="description" name="description" rows="4" style="padding: 12px 16px;"><?php echo htmlspecialchars($course['description'] ?? ''); ?></textarea>
                        </div>

                        <div class="form-group mb-4">
                            <label for="price" style="font-weight: 600; color: #333;">Giá (VNĐ)</label>
                            <input type="number" class="form-control" id="price" name="price" required style="padding: 12px 16px;" value="<?php echo htmlspecialchars($course['price'] ?? ''); ?>">
                        </div>

                        <div class="form-group mb-4">
                            <label for="teacher" style="font-weight: 600; color: #333;">Giáo Viên</label>
                            <input type="text" class="form-control" id="teacher" name="teacher" style="padding: 12px 16px;" value="<?php echo htmlspecialchars($course['teacher'] ?? ''); ?>">
                        </div>

                        <div class="form-group mb-4">
                            <label for="category_id" style="font-weight: 600; color: #333;">Danh Mục</label>
                            <select class="form-control" id="category_id" name="category_id" style="padding: 12px 16px;">
                                <option value="">-- Chọn danh mục --</option>
                                <?php if (!empty($categories)): ?>
                                    <?php foreach ($categories as $category): ?>
                                        <option value="<?php echo (int)$category['id']; ?>" <?php echo (($course['category_id'] ?? null) == $category['id']) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($category['name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>

                        <div class="form-group mb-4">
                            <label for="image" style="font-weight: 600; color: #333;">Hình Ảnh Khóa Học</label>
                            <div class="mb-3">
                                <?php if (!empty($course['image'])): ?>
                                    <img src="<?php echo htmlspecialchars($course['image']); ?>" alt="Current Image" class="img-thumbnail mb-2" style="width: 150px; height: 150px; object-fit: cover;">
                                    <div class="mb-2">
                                        <small class="text-muted">Hình ảnh hiện tại</small>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <input type="file" class="form-control" id="image" name="image" accept="image/*" style="padding: 12px 16px;">
                            <small class="text-muted">Chọn file ảnh mới (nếu muốn thay đổi)</small>
                        </div>

                        <div class="form-group mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="is_active" name="is_active" <?php echo ($course['is_active'] ?? false) ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="is_active">Kích hoạt khóa học</label>
                            </div>
                        </div>

                        <div class="d-flex gap-3">
                            <button type="submit" class="btn btn-primary" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; padding: 12px 32px;">
                                <i class="fas fa-save mr-2"></i> Cập Nhật
                            </button>
                            <a href="/courses" class="btn btn-secondary" style="padding: 12px 32px;">
                                <i class="fas fa-arrow-left mr-2"></i> Quay Lại
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        <?php else: ?>
            <div class="alert alert-danger">
                Không tìm thấy khóa học!
            </div>
            <a href="/courses" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i> Quay Lại Danh Sách
            </a>
        <?php endif; ?>
    </div>
</div>

<?php
// Include footer
require_once ROOT_DIR . '/app/views/admin/layouts/footerAdmin.php';
?>