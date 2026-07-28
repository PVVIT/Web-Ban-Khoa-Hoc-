<?php
require_once ROOT_DIR . '/app/models/CategoriesModel.php';

class CategoriesController extends Controller
{
    private $categoryModel;

    public function __construct()
    {
        $this->categoryModel = new CategoriesModel();
    }

    private function ensureAdminAccess()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $userRole = $_SESSION['user']['role'] ?? null;
        if (!in_array($userRole, ['admin', 'teacher'])) {
            header('Location: /');
            exit;
        }
    }

    private function slugify($text)
    {
        $text = trim($text);
        $text = mb_strtolower($text, 'UTF-8');
        $text = preg_replace('/[^\p{L}\p{N}]+/u', '-', $text);
        $text = preg_replace('/-+/', '-', $text);

        return trim($text, '-');
    }

    private function validateCategory($data)
    {
        $errors = [];

        if (trim($data['name'] ?? '') === '') {
            $errors[] = 'Tên danh mục không được để trống.';
        }

        if (trim($data['description'] ?? '') === '') {
            $errors[] = 'Mô tả danh mục không được để trống.';
        }

        $image = $data['image'] ?? null;

        if ($image === false) {
            $errors[] = 'File ảnh không hợp lệ. Chỉ chấp nhận JPG, PNG, GIF, WEBP.';
        } elseif ($image === null || trim($image) === '') {
            $errors[] = 'Ảnh không được để trống.';
        }

        return $errors;
    }

    private function handleImageUpload($file)
    {
        if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
            return null;
        }

        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        if (!in_array($file['type'], $allowedTypes)) {
            return false;
        }

        $uploadDir = ROOT_DIR . '/public/uploads/categories/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $fileName = uniqid('category_', true) . '_' . basename($file['name']);
        $filePath = $uploadDir . $fileName;

        if (move_uploaded_file($file['tmp_name'], $filePath)) {
            return '/uploads/categories/' . $fileName;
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

    public function index()
    {
        $this->ensureAdminAccess();

        $categories = $this->categoryModel->getAllCategories();

        $this->view('admin/categories/index', [
            'title' => 'Quản Lý Danh Mục',
            'categories' => $categories
        ]);
    }

    public function add()
    {
        $this->ensureAdminAccess();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $slug = trim($_POST['slug'] ?? '');
            $description = trim($_POST['description'] ?? '');
            $isActive = isset($_POST['is_active']) ? 1 : 0;
            $uploadedImage = $this->handleImageUpload($_FILES['image'] ?? null);

            if ($slug === '') {
                $slug = $this->slugify($name);
            }

            $data = [
                'name' => $name,
                'slug' => $slug,
                'description' => $description,
                'image' => $uploadedImage,
                'is_active' => $isActive
            ];

            $errors = $this->validateCategory($data);

            if (empty($errors) && $this->categoryModel->createCategory($data)) {
                $_SESSION['alert'] = [
                    'type' => 'success',
                    'title' => 'Thành công!',
                    'text' => 'Thêm danh mục thành công!'
                ];
            } else {
                $_SESSION['alert'] = [
                    'type' => 'error',
                    'title' => 'Lỗi!',
                    'text' => empty($errors) ? 'Không thể thêm danh mục!' : implode(' ', $errors)
                ];
            }

            if (!empty($errors)) {
                $this->view('admin/categories/add', [
                    'title' => 'Thêm Danh Mục',
                    'errors' => $errors,
                    'formData' => $data
                ]);
                return;
            }

            header('Location: /categories');
            exit;
        }

        $this->view('admin/categories/add', ['title' => 'Thêm Danh Mục']);
    }

    public function update($id)
    {
        $this->ensureAdminAccess();

        $category = $this->categoryModel->getCategoryById($id);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $slug = trim($_POST['slug'] ?? '');
            $description = trim($_POST['description'] ?? '');
            $isActive = isset($_POST['is_active']) ? 1 : 0;
            $uploadedImage = $this->handleImageUpload($_FILES['image'] ?? null);

            if ($slug === '') {
                $slug = $this->slugify($name);
            }

            $data = [
                'name' => $name,
                'slug' => $slug,
                'description' => $description,
                'image' => $category['image'] ?? null,
                'is_active' => $isActive
            ];

            if ($uploadedImage) {
                $data['image'] = $uploadedImage;
            }

            $errors = $this->validateCategory($data);

            if (empty($errors) && $this->categoryModel->updateCategory($id, $data)) {
                if ($uploadedImage && !empty($category['image'])) {
                    $this->deleteImageFile($category['image']);
                }

                $_SESSION['alert'] = [
                    'type' => 'success',
                    'title' => 'Thành công!',
                    'text' => 'Cập nhật danh mục thành công!'
                ];
            } else {
                $_SESSION['alert'] = [
                    'type' => 'error',
                    'title' => 'Lỗi!',
                    'text' => empty($errors) ? 'Không thể cập nhật danh mục!' : implode(' ', $errors)
                ];
            }

            if (!empty($errors)) {
                $this->view('admin/categories/update', [
                    'title' => 'Chỉnh Sửa Danh Mục',
                    'category' => array_merge($category, $data),
                    'errors' => $errors
                ]);
                return;
            }

            header('Location: /categories');
            exit;
        }

        $this->view('admin/categories/update', [
            'title' => 'Chỉnh Sửa Danh Mục',
            'category' => $category
        ]);
    }

    public function delete($id)
    {
        $this->ensureAdminAccess();

        if ($this->categoryModel->deleteCategory($id)) {
            $_SESSION['alert'] = [
                'type' => 'success',
                'title' => 'Thành công!',
                'text' => 'Xóa danh mục thành công!'
            ];
        } else {
            $_SESSION['alert'] = [
                'type' => 'error',
                'title' => 'Lỗi!',
                'text' => 'Không thể xóa danh mục!'
            ];
        }

        header('Location: /categories');
        exit;
    }
}
