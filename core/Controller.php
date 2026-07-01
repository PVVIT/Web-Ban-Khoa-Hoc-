<?php
class Controller
{

    // 1. Hàm gọi Model (Xử lý dữ liệu)
    public function model($model)
    {
        $file = APP_DIR . DIRECTORY_SEPARATOR . 'models' . DIRECTORY_SEPARATOR . $model . '.php';
        if (file_exists($file)) {
            require_once $file;
            return new $model();
        } else {
            die("Lỗi: Không tìm thấy file Model tại vị trí: " . $file);
        }
    }

    // 2. Hàm gọi View (Hiển thị giao diện)
    public function view($view, $data = [])
    {
        $file = APP_DIR . DIRECTORY_SEPARATOR . 'views' . DIRECTORY_SEPARATOR . $view . '.php';
        if (file_exists($file)) {
            if (!empty($data) && is_array($data)) {
                extract($data, EXTR_OVERWRITE);
            }
            require_once $file;
        } else {
            die("Lỗi: Không tìm thấy file View tại vị trí: " . $file);
        }
    }
}
