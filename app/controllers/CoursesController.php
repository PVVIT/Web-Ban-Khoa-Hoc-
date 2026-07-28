<?php

require_once ROOT_DIR . '/app/models/CourseModel.php';

class CoursesController extends Controller
{
    private $courseModel;

    public function __construct()
    {
        $this->courseModel = new CourseModel();
    }

    private function validateCourseData($data)
    {
        $errors = [];

        if (trim($data['title'] ?? '') === '') {
            $errors[] = 'Tên khóa học không được để trống.';
        }

        if ((float)$data['price'] < 0) {
            $errors[] = 'Giá khóa học phải lớn hơn hoặc bằng 0.';
        }

        if (trim($data['description'] ?? '') === '') {
            $errors[] = 'Mô tả không được để trống.';
        }

        if (isset($data['image']) && $data['image'] === false) {
            $errors[] = 'File ảnh không hợp lệ. Chỉ chấp nhận JPG, PNG, GIF, WEBP.';
        }

        return $errors;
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
            return false;
        }

        $uploadDir = ROOT_DIR . '/public/uploads/courses/';
        $fileName = uniqid('course_', true) . '_' . basename($file['name']);
        $filePath = $uploadDir . $fileName;

        if (move_uploaded_file($file['tmp_name'], $filePath)) {
            return '/uploads/courses/' . $fileName;
        }

        return false;
    }

    private function deleteImageFile($imagePath)
    {
        if (empty($imagePath)) {
            return;
        }

        $fullPath = ROOT_DIR . '/public' . $imagePath;
        if (is_file($fullPath)) {
            unlink($fullPath);
        }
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
                'category_id' => !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null,
                'is_active' => isset($_POST['is_active']) ? 1 : 0
            ];

            $errors = $this->validateCourseData($data);

            if (empty($errors) && $this->courseModel->createCourse($data)) {
                $_SESSION['alert'] = [
                    'type' => 'success',
                    'title' => 'Thành công!',
                    'text' => 'Thêm khóa học thành công!'
                ];
            } else {
                $_SESSION['alert'] = [
                    'type' => 'error',
                    'title' => 'Lỗi!',
                    'text' => empty($errors) ? 'Không thể thêm khóa học!' : implode(' ', $errors)
                ];
            }

            if (!empty($errors)) {
                $categories = $this->courseModel->getCategories();
                $this->view('admin/courses/add', [
                    'title' => 'Thêm Khóa Học',
                    'errors' => $errors,
                    'formData' => $data,
                    'categories' => $categories
                ]);
                return;
            }

            header('Location: /courses');
            exit;
        }

        $categories = $this->courseModel->getCategories();
        $this->view('admin/courses/add', [
            'title' => 'Thêm Khóa Học',
            'categories' => $categories
        ]);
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
                'category_id' => !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null,
                'is_active' => isset($_POST['is_active']) ? 1 : 0,
                'image' => $course['image'] ?? null
            ];

            if ($uploadedImage) {
                $data['image'] = $uploadedImage;
            }

            $errors = $this->validateCourseData($data);

            if (empty($errors) && $this->courseModel->updateCourse($id, $data)) {
                if ($uploadedImage && !empty($course['image'])) {
                    $this->deleteImageFile($course['image']);
                }

                $_SESSION['alert'] = [
                    'type' => 'success',
                    'title' => 'Thành công!',
                    'text' => 'Cập nhật khóa học thành công!'
                ];
            } else {
                $_SESSION['alert'] = [
                    'type' => 'error',
                    'title' => 'Lỗi!',
                    'text' => empty($errors) ? 'Không thể cập nhật khóa học!' : implode(' ', $errors)
                ];
            }

            if (!empty($errors)) {
                $categories = $this->courseModel->getCategories();
                $this->view('admin/courses/update', [
                    'title' => 'Chỉnh Sửa Khóa Học',
                    'course' => array_merge($course, $data),
                    'errors' => $errors,
                    'categories' => $categories
                ]);
                return;
            }

            header('Location: /courses');
            exit;
        }

        $categories = $this->courseModel->getCategories();
        $this->view('admin/courses/update', [
            'title' => 'Chỉnh Sửa Khóa Học',
            'course' => $course,
            'categories' => $categories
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
