<?php

require_once ROOT_DIR . '/core/Database.php';

class DashboardModel
{
    private $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    // Lấy tổng số người dùng
    public function getTotalUsers()
    {
        try {
            $sql = "SELECT COUNT(*) as total FROM users";
            $stmt = $this->db->prepare($sql);
            $stmt->execute();
            $result = $stmt->fetch();
            return $result['total'] ?? 0;
        } catch (PDOException $e) {
            return 0;
        }
    }

    // Lấy tổng số sinh viên
    public function getTotalStudents()
    {
        try {
            $sql = "SELECT COUNT(*) as total FROM students";
            $stmt = $this->db->prepare($sql);
            $stmt->execute();
            $result = $stmt->fetch();
            return $result['total'] ?? 0;
        } catch (PDOException $e) {
            return 0;
        }
    }

    // Lấy tổng số khóa học
    public function getTotalCourses()
    {
        try {
            $sql = "SELECT COUNT(*) as total FROM courses WHERE is_active = 1";
            $stmt = $this->db->prepare($sql);
            $stmt->execute();
            $result = $stmt->fetch();
            return $result['total'] ?? 0;
        } catch (PDOException $e) {
            return 0;
        }
    }

    // Lấy tổng số ghi danh khóa học
    public function getTotalEnrollments()
    {
        try {
            $sql = "SELECT COUNT(*) as total FROM enrollments";
            $stmt = $this->db->prepare($sql);
            $stmt->execute();
            $result = $stmt->fetch();
            return $result['total'] ?? 0;
        } catch (PDOException $e) {
            return 0;
        }
    }

    // Lấy người dùng mới gần đây
    public function getRecentUsers($limit = 5)
    {
        try {
            $sql = "SELECT id, fullname, email, role, created_at FROM users ORDER BY created_at DESC LIMIT :limit";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            return [];
        }
    }

    // Lấy ghi danh gần đây
    public function getRecentEnrollments($limit = 5)
    {
        try {
            $sql = "SELECT e.id, e.user_id, e.course_id, e.enrolled_at, 
                           u.fullname, u.email, c.title as course_title
                    FROM enrollments e
                    JOIN users u ON e.user_id = u.id
                    JOIN courses c ON e.course_id = c.id
                    ORDER BY e.enrolled_at DESC
                    LIMIT :limit";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            return [];
        }
    }

    // Lấy thống kê khóa học (số lượng ghi danh theo từng khóa)
    public function getCourseStats()
    {
        try {
            $sql = "SELECT c.id, c.title, c.teacher, COUNT(e.id) as enrollment_count
                    FROM courses c
                    LEFT JOIN enrollments e ON c.id = e.course_id
                    WHERE c.is_active = 1
                    GROUP BY c.id, c.title, c.teacher
                    ORDER BY enrollment_count DESC";
            $stmt = $this->db->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            return [];
        }
    }
}
