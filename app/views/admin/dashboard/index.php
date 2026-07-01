<?php
// Include sidebar
require_once ROOT_DIR . '/app/views/admin/layouts/sidebar.php';
// Include header
require_once ROOT_DIR . '/app/views/admin/layouts/headerAdmin.php';
?>

<style>
    .dashboard-card {
        border: none;
        border-radius: 12px;
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s, box-shadow 0.3s;
    }

    .dashboard-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
    }

    .dashboard-card.primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }

    .dashboard-card.success {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        color: white;
    }

    .dashboard-card.info {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        color: white;
    }

    .dashboard-card.warning {
        background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
        color: white;
    }

    .stat-icon {
        width: 60px;
        height: 60px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        background: rgba(255, 255, 255, 0.2);
    }

    .stat-number {
        font-size: 32px;
        font-weight: 700;
        margin: 10px 0;
    }

    .stat-label {
        font-size: 13px;
        opacity: 0.9;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-weight: 600;
    }

    .stat-change {
        font-size: 12px;
        margin-top: 8px;
        opacity: 0.85;
    }
</style>

<div class="container-fluid mt-5 mb-5" style="background: #f8f9fa; padding: 30px 0;">
    <div class="container">
        <div class="row mb-5">
            <div class="col-md-12">
                <h1 style="font-weight: 700; color: #333; font-size: 36px;">Dashboard</h1>
                <p style="color: #666; font-size: 15px;">Kiểm tra dữ liệu tổng quát hệ thống quản lý</p>
            </div>
        </div>

        <!-- Dashboard Stats Cards -->
        <div class="row mb-5">
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="dashboard-card primary">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <div class="stat-label">Tổng Người Dùng</div>
                                <div class="stat-number"><?php echo htmlspecialchars($totalUsers); ?></div>
                                <div class="stat-change"><i class="fas fa-arrow-up"></i> +5% từ tuần trước</div>
                            </div>
                            <div class="stat-icon">
                                <i class="fas fa-users"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 mb-4">
                <div class="dashboard-card success">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <div class="stat-label">Tổng Sinh Viên</div>
                                <div class="stat-number"><?php echo htmlspecialchars($totalStudents); ?></div>
                                <div class="stat-change"><i class="fas fa-arrow-up"></i> +3% từ tháng trước</div>
                            </div>
                            <div class="stat-icon">
                                <i class="fas fa-graduation-cap"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 mb-4">
                <div class="dashboard-card info">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <div class="stat-label">Tổng Khóa Học</div>
                                <div class="stat-number"><?php echo htmlspecialchars($totalCourses); ?></div>
                                <div class="stat-change"><i class="fas fa-arrow-up"></i> +2 khóa mới</div>
                            </div>
                            <div class="stat-icon">
                                <i class="fas fa-book"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 mb-4">
                <div class="dashboard-card warning">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <div class="stat-label">Tổng Ghi Danh</div>
                                <div class="stat-number"><?php echo htmlspecialchars($totalEnrollments); ?></div>
                                <div class="stat-change"><i class="fas fa-arrow-up"></i> +12% từ hôm qua</div>
                            </div>
                            <div class="stat-icon">
                                <i class="fas fa-check-circle"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <!-- Recent Users Section -->
        <div class="row mb-5">
            <div class="col-lg-6 mb-4">
                <div class="card shadow-sm border-0 rounded-3">
                    <div class="card-header bg-white border-bottom p-4">
                        <h5 class="mb-0" style="font-weight: 700;">Người Dùng Gần Đây</h5>
                        <p style="font-size: 13px; color: #999; margin-top: 5px;">Danh sách người dùng mới nhất</p>
                    </div>
                    <div class="card-body p-0">
                        <?php if (!empty($recentUsers)): ?>
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th style="font-weight: 600; color: #666;">Họ Tên</th>
                                            <th style="font-weight: 600; color: #666;">Email</th>
                                            <th style="font-weight: 600; color: #666;">Vai Trò</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach (array_slice($recentUsers, 0, 5) as $user): ?>
                                            <tr>
                                                <td>
                                                    <div style="display: flex; align-items: center; gap: 10px;">
                                                        <div style="width: 40px; height: 40px; border-radius: 50%; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center; color: white; font-weight: 600;">
                                                            <?php echo strtoupper(substr($user['fullname'], 0, 1)); ?>
                                                        </div>
                                                        <span><?php echo htmlspecialchars($user['fullname']); ?></span>
                                                    </div>
                                                </td>
                                                <td><?php echo htmlspecialchars($user['email']); ?></td>
                                                <td>
                                                    <span class="badge" style="background: <?php echo $user['role'] == 'admin' ? '#667eea' : ($user['role'] == 'teacher' ? '#f5576c' : '#4facfe'); ?>;">
                                                        <?php
                                                        $roleText = [
                                                            'student' => 'Học Viên',
                                                            'teacher' => 'Giáo Viên',
                                                            'admin' => 'Quản Trị'
                                                        ];
                                                        echo $roleText[$user['role']] ?? $user['role'];
                                                        ?>
                                                    </span>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <p class="text-muted p-4 mb-0">Không có dữ liệu</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 mb-4">
                <div class="card shadow-sm border-0 rounded-3">
                    <div class="card-header bg-white border-bottom p-4">
                        <h5 class="mb-0" style="font-weight: 700;">Ghi Danh Gần Đây</h5>
                        <p style="font-size: 13px; color: #999; margin-top: 5px;">Danh sách ghi danh mới nhất</p>
                    </div>
                    <div class="card-body p-0">
                        <?php if (!empty($recentEnrollments)): ?>
                            <div style="max-height: 350px; overflow-y: auto;">
                                <?php foreach (array_slice($recentEnrollments, 0, 5) as $enrollment): ?>
                                    <div class="p-3 border-bottom" style="display: flex; justify-content: space-between; align-items: center;">
                                        <div>
                                            <div style="font-weight: 600; color: #333;">
                                                <?php echo htmlspecialchars($enrollment['fullname']); ?>
                                            </div>
                                            <div style="font-size: 12px; color: #999; margin-top: 4px;">
                                                <?php echo htmlspecialchars($enrollment['course_title']); ?>
                                            </div>
                                        </div>
                                        <div style="text-align: right;">
                                            <div style="font-size: 12px; color: #666;">
                                                <?php echo date('d/m/Y', strtotime($enrollment['enrolled_at'])); ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <p class="text-muted p-4 mb-0">Không có dữ liệu</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Course Statistics Section -->
        <div class="row">
            <div class="col-lg-12 mb-4">
                <div class="card shadow-sm border-0 rounded-3">
                    <div class="card-header bg-white border-bottom p-4">
                        <h5 class="mb-0" style="font-weight: 700;">Thống Kê Khóa Học</h5>
                        <p style="font-size: 13px; color: #999; margin-top: 5px;">Số lượng ghi danh theo khóa học</p>
                    </div>
                    <div class="card-body p-0">
                        <?php if (!empty($courseStats)): ?>
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th style="font-weight: 600; color: #666;">Tên Khóa Học</th>
                                            <th style="font-weight: 600; color: #666;">Giáo Viên</th>
                                            <th style="font-weight: 600; color: #666;">Số Ghi Danh</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($courseStats as $course): ?>
                                            <tr>
                                                <td style="font-weight: 500;">
                                                    <?php echo htmlspecialchars($course['title']); ?>
                                                </td>
                                                <td><?php echo htmlspecialchars($course['teacher'] ?? 'N/A'); ?></td>
                                                <td>
                                                    <div style="display: flex; align-items: center; gap: 10px;">
                                                        <div style="width: 30px; height: 30px; border-radius: 50%; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center; color: white; font-weight: 600; font-size: 12px;">
                                                            <?php echo htmlspecialchars($course['enrollment_count']); ?>
                                                        </div>
                                                        <div style="flex: 1; height: 6px; background: #e0e0e0; border-radius: 3px; overflow: hidden;">
                                                            <div style="height: 100%; background: linear-gradient(90deg, #667eea 0%, #764ba2 100%); width: <?php echo min(($course['enrollment_count'] * 20), 100); ?>%;"></div>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <p class="text-muted p-4 mb-0">Không có dữ liệu</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</div><!-- End main-content -->

<?php
// Include footer
require_once ROOT_DIR . '/app/views/admin/layouts/footerAdmin.php';
?>