<?php

require_once ROOT_DIR . '/app/models/UsersModel.php';

class AuthController extends Controller
{
    private $usersModel;

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $this->usersModel = new UsersModel();
    }

    public function register()
    {
        $data = [
            'title' => 'Đăng ký',
            'errors' => [],
            'alert' => null,
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $fullname = trim($_POST['fullname'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $password_confirm = $_POST['password_confirm'] ?? '';

            if ($fullname === '' || $email === '' || $password === '') {
                $data['errors'][] = 'Vui lòng điền đầy đủ thông tin.';
            }
            if ($email && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $data['errors'][] = 'Email không hợp lệ.';
            }
            if ($password !== $password_confirm) {
                $data['errors'][] = 'Xác nhận mật khẩu không khớp.';
            }

            if (empty($data['errors'])) {
                $existingUser = $this->usersModel->findByEmail($email);
                if ($existingUser) {
                    $data['errors'][] = 'Email này đã được đăng ký.';
                } else {
                    $result = $this->usersModel->create($fullname, $email, $password, 'student');
                    if ($result) {
                        $_SESSION['alert'] = [
                            'type' => 'success',
                            'title' => 'Đăng ký thành công',
                            'text' => 'Vui lòng đăng nhập để tiếp tục.',
                        ];
                        header('Location: /auth/login');
                        exit;
                    } else {
                        $data['errors'][] = 'Đăng ký không thành công, vui lòng thử lại sau.';
                    }
                }
            }

            $data['alert'] = [
                'type' => 'error',
                'title' => 'Đăng ký thất bại',
                'text' => implode('\n', $data['errors']),
            ];
        }

        $this->view('auth/register', $data);
    }

    public function login()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $data = [
            'title' => 'Đăng nhập',
            'errors' => [],
            'alert' => null,
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            if ($email === '' || $password === '') {
                $data['errors'][] = 'Vui lòng nhập email và mật khẩu.';
            }

            if (empty($data['errors'])) {
                $user = $this->usersModel->findByEmail($email);
                if ($user && password_verify($password, $user['password'])) {
                    session_regenerate_id(true);
                    $_SESSION['user'] = $user;
                    $_SESSION['alert'] = [
                        'type' => 'success',
                        'title' => 'Đăng nhập thành công',
                        'text' => 'Chào mừng bạn đã quay lại.',
                    ];
                    header('Location: /');
                    exit;
                } else {
                    $data['errors'][] = 'Email hoặc mật khẩu không đúng.';
                }
            }

            $data['alert'] = [
                'type' => 'error',
                'title' => 'Đăng nhập thất bại',
                'text' => implode('\n', $data['errors']),
            ];
        }

        $this->view('auth/login', $data);
    }

    public function logout()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        session_unset();
        session_destroy();
        session_start();
        $_SESSION['alert'] = [
            'type' => 'success',
            'title' => 'Đăng xuất thành công',
            'text' => 'Hẹn gặp lại bạn sau.',
        ];
        header('Location: /auth/login');
        exit;
    }
}
