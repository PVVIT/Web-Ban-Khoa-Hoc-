<?php

require_once ROOT_DIR . '/app/models/UsersModel.php';

class UsersController extends Controller
{
    private $usersModel;

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $this->usersModel = new UsersModel();
    }

    private function ensureAdminAccess()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $userRole = $_SESSION['user']['role'] ?? null;
        if ($userRole !== 'admin') {
            header('Location: /');
            exit;
        }
    }

    private function isSuperAdmin()
    {
        return ($_SESSION['user']['id'] ?? null) == 1 && ($_SESSION['user']['role'] ?? null) === 'admin';
    }

    private function validateUserData($data, $requirePassword = true)
    {
        $errors = [];

        if (trim($data['fullname'] ?? '') === '') {
            $errors[] = 'Họ tên không được để trống.';
        }

        if (trim($data['email'] ?? '') === '') {
            $errors[] = 'Email không được để trống.';
        } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Email không hợp lệ.';
        }

        if ($requirePassword && trim($data['password'] ?? '') === '') {
            $errors[] = 'Mật khẩu không được để trống.';
        }

        if (!in_array($data['role'] ?? 'student', ['student', 'teacher', 'admin'], true)) {
            $errors[] = 'Vai trò không hợp lệ.';
        }

        return $errors;
    }

    public function index()
    {
        $this->ensureAdminAccess();

        $users = $this->usersModel->getAllUsers();
        $this->view('admin/users/index', [
            'title' => 'Quản Lý Người Dùng',
            'users' => $users,
            'canManageRoles' => $this->isSuperAdmin(),
        ]);
    }

    public function add()
    {
        $this->ensureAdminAccess();

        $canManageRoles = $this->isSuperAdmin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $fullname = trim($_POST['fullname'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $role = $canManageRoles ? trim($_POST['role'] ?? 'student') : 'student';

            $errors = $this->validateUserData([
                'fullname' => $fullname,
                'email' => $email,
                'password' => $password,
                'role' => $role,
            ], true);

            if (empty($errors)) {
                $existingUser = $this->usersModel->findByEmail($email);
                if ($existingUser) {
                    $errors[] = 'Email này đã tồn tại.';
                } else {
                    $result = $this->usersModel->create($fullname, $email, $password, $role);
                    if ($result) {
                        $_SESSION['alert'] = [
                            'type' => 'success',
                            'title' => 'Thành công',
                            'text' => 'Thêm người dùng thành công.',
                        ];
                        header('Location: /users');
                        exit;
                    }
                    $errors[] = 'Không thể thêm người dùng.';
                }
            }

            $this->view('admin/users/add', [
                'title' => 'Thêm Người Dùng',
                'errors' => $errors,
                'formData' => [
                    'fullname' => $fullname,
                    'email' => $email,
                    'role' => $role,
                ],
                'canManageRoles' => $canManageRoles,
            ]);
            return;
        }

        $this->view('admin/users/add', [
            'title' => 'Thêm Người Dùng',
            'errors' => [],
            'canManageRoles' => $canManageRoles,
        ]);
    }

    public function update($id)
    {
        $this->ensureAdminAccess();

        $user = $this->usersModel->getUserById($id);
        if (!$user) {
            $_SESSION['alert'] = [
                'type' => 'error',
                'title' => 'Không tìm thấy',
                'text' => 'Không tìm thấy người dùng cần chỉnh sửa.',
            ];
            header('Location: /users');
            exit;
        }

        $canManageRoles = $this->isSuperAdmin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $fullname = trim($_POST['fullname'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = trim($_POST['password'] ?? '');
            $role = $canManageRoles ? trim($_POST['role'] ?? $user['role']) : $user['role'];

            $errors = $this->validateUserData([
                'fullname' => $fullname,
                'email' => $email,
                'password' => $password,
                'role' => $role,
            ], false);

            if (empty($errors)) {
                $existingUser = $this->usersModel->findByEmailExceptId($email, $id);
                if ($existingUser) {
                    $errors[] = 'Email này đã tồn tại.';
                } else {
                    $data = [
                        'fullname' => $fullname,
                        'email' => $email,
                        'role' => $role,
                    ];
                    if ($password !== '') {
                        $data['password'] = $password;
                    }

                    $result = $this->usersModel->updateUser($id, $data);
                    if ($result) {
                        $_SESSION['alert'] = [
                            'type' => 'success',
                            'title' => 'Thành công',
                            'text' => 'Cập nhật người dùng thành công.',
                        ];
                        header('Location: /users');
                        exit;
                    }
                    $errors[] = 'Không thể cập nhật người dùng.';
                }
            }

            $this->view('admin/users/update', [
                'title' => 'Chỉnh Sửa Người Dùng',
                'errors' => $errors,
                'user' => array_merge($user, [
                    'fullname' => $fullname,
                    'email' => $email,
                    'role' => $role,
                ]),
                'canManageRoles' => $canManageRoles,
            ]);
            return;
        }

        $this->view('admin/users/update', [
            'title' => 'Chỉnh Sửa Người Dùng',
            'errors' => [],
            'user' => $user,
            'canManageRoles' => $canManageRoles,
        ]);
    }

    public function delete($id)
    {
        $this->ensureAdminAccess();

        $currentUserId = $_SESSION['user']['id'] ?? null;
        if ((int)$id === (int)$currentUserId || (int)$id === 1) {
            $_SESSION['alert'] = [
                'type' => 'error',
                'title' => 'Không thể xóa',
                'text' => 'Bạn không thể xóa tài khoản đang đăng nhập hoặc tài khoản super admin.',
            ];
            header('Location: /users');
            exit;
        }

        if ($this->usersModel->deleteUser($id)) {
            $_SESSION['alert'] = [
                'type' => 'success',
                'title' => 'Thành công',
                'text' => 'Xóa người dùng thành công.',
            ];
        } else {
            $_SESSION['alert'] = [
                'type' => 'error',
                'title' => 'Lỗi',
                'text' => 'Không thể xóa người dùng.',
            ];
        }

        header('Location: /users');
        exit;
    }
}
