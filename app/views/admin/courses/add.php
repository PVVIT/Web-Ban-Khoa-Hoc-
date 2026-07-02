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
                <h1 style="font-weight: 700; color: #333; font-size: 36px;">Thêm Khóa Học Mới</h1>
                <p style="color: #666; font-size: 15px;">Nhập thông tin chi tiết cho khóa học</p>
            </div>
        </div>

        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-header bg-white border-bottom p-4">
                <h5 class="mb-0" style="font-weight: 700;">Thông Tin Khóa Học</h5>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="" enctype="multipart/form-data">
                    <div class="form-group mb-4">
                        <label for="title" style="font-weight: 600; color: #333;">Tên Khóa Học</label>
                        <input type="text" class="form-control" id="title" name="title" required style="padding: 12px 16px;">
                    </div>

                    <div class="form-group mb-4">
                        <label for="description" style="font-weight: 600; color: #333;">Mô Tả</label>
                        <textarea class="form-control" id="description" name="description" rows="4" style="padding: 12px 16px;"></textarea>
                    </div>

                    <div class="form-group mb-4">
                        <label for="price" style="font-weight: 600; color: #333;">Giá (VNĐ)</label>
                        <input type="number" class="form-control" id="price" name="price" required style="padding: 12px 16px;">
                    </div>

                    <div class="form-group mb-4">
                        <label for="teacher" style="font-weight: 600; color: #333;">Giáo Viên</label>
                        <input type="text" class="form-control" id="teacher" name="teacher" style="padding: 12px 16px;">
                    </div>

                    <div class="form-group mb-4">
                        <label for="image" style="font-weight: 600; color: #333;">Hình Ảnh Khóa Học</label>
                        <input type="file" class="form-control" id="image" name="image" accept="image/*" style="padding: 12px 16px;">
                        <small class="text-muted">Chọn file ảnh (jpg, png, gif)</small>
                    </div>

                    <div class="form-group mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="is_active" name="is_active" checked>
                            <label class="form-check-label" for="is_active">Kích hoạt khóa học</label>
                        </div>
                    </div>

                    <div class="d-flex gap-3">
                        <button type="submit" class="btn btn-primary" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; padding: 12px 32px;">
                            <i class="fas fa-save mr-2"></i> Lưu Khóa Học
                        </button>
                        <a href="/courses" class="btn btn-secondary" style="padding: 12px 32px;">
                            <i class="fas fa-arrow-left mr-2"></i> Quay Lại
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
// Include footer
require_once ROOT_DIR . '/app/views/admin/layouts/footerAdmin.php';
?>