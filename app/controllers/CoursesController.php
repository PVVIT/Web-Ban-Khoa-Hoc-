<?php

require_once ROOT_DIR . '/app/models/CourseModel.php';

class CoursesController extends Controller
{
    private $courseModel;

    public function __construct()
    {
        $this->courseModel = new CourseModel();
    }

    // Trang quản lý khóa học dành cho admin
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

        // Lấy tất cả khóa học
        $courses = $this->courseModel->getAllCourses();

        $data = [
            'title' => 'Quản Lý Khóa Học',
            'courses' => $courses
        ];

        $this->view('admin/courses/index', $data);
    }

    // Trang hiển thị khóa học cho người dùng thông thường
    public function lists()
    {
        $allCourses = $this->courseModel->getActiveCourses();

        $data = [
            'title' => 'Danh Sách Khóa Học',
            'courses' => $allCourses
        ];

        $this->view('courses/index', $data);
    }
}
