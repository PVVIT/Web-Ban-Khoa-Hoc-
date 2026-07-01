<?php
class App
{
    protected $controller = 'HomeController'; // Controller mặc định nếu link trống
    protected $method = 'index';             // Hàm mặc định nếu không gọi hàm cụ thể
    protected $params = [];                   // Các tham số truyền vào (nếu có)

    public function __construct()
    {
        $url = $this->parseUrl();

        // 1. Xử lý Controller
        if (isset($url[0]) && file_exists(APP_DIR . '/controllers/' . ucfirst($url[0]) . 'Controller.php')) {
            $this->controller = ucfirst($url[0]) . 'Controller';
            unset($url[0]);
        } elseif (isset($url[0])) {
            http_response_code(404);
            die('404 Not Found');
        }

        // Nạp file Controller tương ứng vào hệ thống
        require_once APP_DIR . '/controllers/' . $this->controller . '.php';
        $this->controller = new $this->controller;

        // 2. Xử lý Method (Hàm bên trong Controller)
        if (isset($url[1])) {
            if (method_exists($this->controller, $url[1])) {
                $this->method = $url[1];
                unset($url[1]);
            } else {
                http_response_code(404);
                die('404 Not Found');
            }
        }

        // 3. Xử lý Tham số còn lại trên URL
        $this->params = $url ? array_values($url) : [];

        // --- ĐÃ SỬA CÚ PHÁP CHUẨN Ở ĐÂY ---
        call_user_func_array([$this->controller, $this->method], $this->params);
    }

    private function parseUrl()
    {
        // Lấy trực tiếp đường dẫn từ REQUEST_URI để tương thích 100% với lệnh php -S
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $uri = trim($uri, '/');

        if (!empty($uri)) {
            return explode('/', filter_var($uri, FILTER_SANITIZE_URL));
        }
        return [];
    }
}
