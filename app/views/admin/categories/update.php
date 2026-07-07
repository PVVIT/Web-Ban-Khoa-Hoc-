<?php
require_once ROOT_DIR . '/app/views/admin/layouts/headerAdmin.php';
require_once ROOT_DIR . '/app/views/admin/layouts/sidebar.php';
?>

<div class="container-fluid mt-5 mb-5" style="background: #f8f9fa; padding: 30px 0;">
    <div class="container">
        <div class="row mb-5">
            <div class="col-md-12">
                <h1 style="font-weight: 700; color: #333; font-size: 36px;">Chỉnh Sửa Danh Mục</h1>
                <p style="color: #666; font-size: 15px;">Cập nhật thông tin cho danh mục</p>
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

        <?php if (!empty($category)): ?>
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-header bg-white border-bottom p-4">
                    <h5 class="mb-0" style="font-weight: 700;">Thông Tin Danh Mục</h5>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="" enctype="multipart/form-data">
                        <div class="form-group mb-4">
                            <label for="name" style="font-weight: 600; color: #333;">Tên Danh Mục</label>
                            <input type="text" class="form-control" id="name" name="name" required style="padding: 12px 16px;" value="<?php echo htmlspecialchars($category['name'] ?? ''); ?>">
                        </div>

                        <div class="form-group mb-4">
                            <label for="slug" style="font-weight: 600; color: #333;">Slug</label>
                            <input type="text" class="form-control" id="slug" name="slug" style="padding: 12px 16px;" value="<?php echo htmlspecialchars($category['slug'] ?? ''); ?>">
                        </div>

                        <div class="form-group mb-4">
                            <label for="description" style="font-weight: 600; color: #333;">Mô Tả</label>
                            <textarea class="form-control" id="description" name="description" rows="4" style="padding: 12px 16px;"><?php echo htmlspecialchars($category['description'] ?? ''); ?></textarea>
                        </div>

                        <div class="form-group mb-4">
                            <label for="image" style="font-weight: 600; color: #333;">Ảnh Danh Mục</label>
                            <?php if (!empty($category['image'])): ?>
                                <div class="mb-3">
                                    <img src="<?php echo htmlspecialchars($category['image']); ?>" alt="Category Image" class="img-thumbnail" style="width: 140px; height: 140px; object-fit: cover;">
                                </div>
                            <?php endif; ?>
                            <input type="file" class="form-control" id="image" name="image" accept="image/*" style="padding: 12px 16px;">
                            <small class="text-muted">Để trống nếu muốn giữ ảnh hiện tại</small>
                        </div>

                        <div class="form-group mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="is_active" name="is_active" <?php echo (!empty($category['is_active'])) ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="is_active">Kích hoạt danh mục</label>
                            </div>
                        </div>

                        <div class="d-flex gap-3">
                            <button type="submit" class="btn btn-primary" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; padding: 12px 32px;">
                                <i class="fas fa-save mr-2"></i> Cập Nhật
                            </button>
                            <a href="/categories" class="btn btn-secondary" style="padding: 12px 32px;">
                                <i class="fas fa-arrow-left mr-2"></i> Quay Lại
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        <?php else: ?>
            <div class="alert alert-danger">
                Không tìm thấy danh mục!
            </div>
            <a href="/categories" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i> Quay Lại Danh Sách
            </a>
        <?php endif; ?>
    </div>
</div>

<?php
require_once ROOT_DIR . '/app/views/admin/layouts/footerAdmin.php';
?>