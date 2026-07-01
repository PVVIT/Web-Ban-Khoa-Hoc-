<?php
class CoursesController extends Controller
{

    public function lists()
    {
        $courseModel = $this->model('CourseModel');
        $allCourses = $courseModel->getActiveCourses();

        echo "<h3>Đang tải danh sách khóa học:</h3>";
        echo "<pre>";
        print_r($allCourses);
        echo "</pre>";
    }
}
