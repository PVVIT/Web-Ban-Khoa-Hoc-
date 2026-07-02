<?php

require_once ROOT_DIR . '/app/models/CourseModel.php';

class CoursesController extends Controller
{
    private $courseModel;

    public function __construct()
    {
        $this->courseModel = new CourseModel();
    }

    // Helper function to handle file upload
    private function handleFileUpload($file)
    {
        if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
            return null;
        }

        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $fileType = $file['type'];

        if (!in_array($fileType, $allowedTypes)) {
            return null;
        }

        $uploadDir = ROOT_DIR . '/public/uploads/courses/';
        $fileName = uniqid('course_', true) . '_' . basename($file['name']);
        $filePath = $uploadDir . $fileName;

        if (move_uploaded_file($file['tmp_name'], $filePath)) {
            return '/uploads/courses/' . $fileName;
        }

        return null;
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

    // Trang thêm khóa học
    public function add()
    {
        // Kiểm tra quyền truy cập
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $userRole = $_SESSION['user']['role'] ?? null;
        if (!in_array($userRole, ['admin', 'teacher'])) {
            header('Location: /');
            exit;
        }

        // Xử lý form submit
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $uploadedImage = $this->handleFileUpload($_FILES['image'] ?? null);

            $data = [
                'title' => $_POST['title'] ?? '',
                'description' => $_POST['description'] ?? '',
                'price' => $_POST['price'] ?? 0,
                'image' => $uploadedImage,
                'teacher' => $_POST['teacher'] ?? '',
                'is_active' => isset($_POST['is_active']) ? 1 : 0
            ];

            if ($this->courseModel->createCourse($data)) {
                $_SESSION['alert'] = [
                    'type' => 'success',
                    'title' => 'Thành công!',
                    'text' => 'Thêm khóa học thành công!'
                ];
            } else {
                $_SESSION['alert'] = [
                    'type' => 'error',
                    'title' => 'Lỗi!',
                    'text' => 'Không thể thêm khóa học!'
                ];
            }

            header('Location: /courses');
            exit;
        }

        $this->view('admin/courses/add', ['title' => 'Thêm Khóa Học']);
    }

    // Trang chỉnh sửa khóa học
    public function update($id)
    {
        // Kiểm tra quyền truy cập
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $userRole = $_SESSION['user']['role'] ?? null;
        if (!in_array($userRole, ['admin', 'teacher'])) {
            header('Location: /');
            exit;
        }

        // Lấy khóa học theo ID
        $course = $this->courseModel->getCourseById($id);

        // Xử lý form submit
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $uploadedImage = $this->handleFileUpload($_FILES['image'] ?? null);

            $data = [
                'title' => $_POST['title'] ?? '',
                'description' => $_POST['description'] ?? '',
                'price' => $_POST['price'] ?? 0,
                'teacher' => $_POST['teacher'] ?? '',
                'is_active' => isset($_POST['is_active']) ? 1 : 0
            ];

            if ($uploadedImage) {
                $data['image'] = $uploadedImage;
            }

            if ($this->courseModel->updateCourse($id, $data)) {
                $_SESSION['alert'] = [
                    'type' => 'success',
                    'title' => 'Thành công!',
                    'text' => 'Cập nhật khóa học thành công!'
                ];
            } else {
                $_SESSION['alert'] = [
                    'type' => 'error',
                    'title' => 'Lỗi!',
                    'text' => 'Không thể cập nhật khóa học!'
                ];
            }

            header('Location: /courses');
            exit;
        }

        $this->view('admin/courses/update', [
            'title' => 'Chỉnh Sửa Khóa Học',
            'course' => $course
        ]);
    }

    // Xóa khóa học
    public function delete($id)
    {
        // Kiểm tra quyền truy cập
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $userRole = $_SESSION['user']['role'] ?? null;
        if (!in_array($userRole, ['admin', 'teacher'])) {
            header('Location: /');
            exit;
        }

        if ($this->courseModel->deleteCourse($id)) {
            $_SESSION['alert'] = [
                'type' => 'success',
                'title' => 'Thành công!',
                'text' => 'Xóa khóa học thành công!'
            ];
        } else {
            $_SESSION['alert'] = [
                'type' => 'error',
                'title' => 'Lỗi!',
                'text' => 'Không thể xóa khóa học!'
            ];
        }

        header('Location: /courses');
        exit;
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
