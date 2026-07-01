<?php

require_once ROOT_DIR . '/app/models/DashboardModel.php';

class DashboardController extends Controller
{
    private $dashboardModel;

    public function __construct()
    {
        $this->dashboardModel = new DashboardModel();
    }

    public function index()
    {
        // Kiểm tra quyền truy cập - chỉ admin và teacher được vào
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $userRole = $_SESSION['user']['role'] ?? null;
        if (!in_array($userRole, ['admin', 'teacher'])) {
            header('Location: /');
            exit;
        }

        // Lấy dữ liệu thống kê
        $data = [
            'title' => 'Trang Quản lý',
            'totalUsers' => $this->dashboardModel->getTotalUsers(),
            'totalStudents' => $this->dashboardModel->getTotalStudents(),
            'totalCourses' => $this->dashboardModel->getTotalCourses(),
            'totalEnrollments' => $this->dashboardModel->getTotalEnrollments(),
            'recentUsers' => $this->dashboardModel->getRecentUsers(5),
            'recentEnrollments' => $this->dashboardModel->getRecentEnrollments(5),
            'courseStats' => $this->dashboardModel->getCourseStats(),
        ];

        $this->view('admin/dashboard/index', $data);
    }
}
