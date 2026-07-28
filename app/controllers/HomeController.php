<?php
class HomeController extends Controller
{
    public function index()
    {
        $data = [
            'title' => 'Trang chủ',
            'content' => 'Chào mừng bạn đến với PLV !',
        ];

        $this->view('/home/index', $data);
    }
}
