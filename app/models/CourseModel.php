<?php

require_once ROOT_DIR . '/core/Database.php';

class CourseModel
{
    private $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    // Lấy tất cả khóa học (dành cho admin)
    public function getAllCourses()
    {
        try {
            $sql = "SELECT c.*, cat.name as category_name,
                           COALESCE(e.enrollment_count, 0) as enrollment_count
                    FROM courses c
                    LEFT JOIN categories cat ON c.category_id = cat.id
                    LEFT JOIN (
                        SELECT course_id, COUNT(id) as enrollment_count
                        FROM enrollments
                        GROUP BY course_id
                    ) e ON e.course_id = c.id
                    ORDER BY c.created_at DESC";
            $stmt = $this->db->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            return [];
        }
    }

    // Lấy khóa học đang active
    public function getActiveCourses()
    {
        try {
            $sql = "SELECT c.*, cat.name as category_name,
                           COALESCE(e.enrollment_count, 0) as enrollment_count
                    FROM courses c
                    LEFT JOIN categories cat ON c.category_id = cat.id
                    LEFT JOIN (
                        SELECT course_id, COUNT(id) as enrollment_count
                        FROM enrollments
                        GROUP BY course_id
                    ) e ON e.course_id = c.id
                    WHERE c.is_active = 1
                    ORDER BY c.created_at DESC";
            $stmt = $this->db->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            return [];
        }
    }

    // Lấy khóa học theo ID
    public function getCourseById($id)
    {
        try {
            $sql = "SELECT c.*, cat.name as category_name
                    FROM courses c
                    LEFT JOIN categories cat ON c.category_id = cat.id
                    WHERE c.id = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch();
        } catch (PDOException $e) {
            return false;
        }
    }

    public function getCategories()
    {
        try {
            $sql = "SELECT id, name FROM categories WHERE is_active = 1 ORDER BY name ASC";
            $stmt = $this->db->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            return [];
        }
    }

    // Thêm khóa học mới
    public function createCourse($data)
    {
        try {
            $sql = "INSERT INTO courses (title, description, price, image, teacher, category_id, is_active) 
                    VALUES (:title, :description, :price, :image, :teacher, :category_id, :is_active)";
            $stmt = $this->db->prepare($sql);

            $stmt->bindParam(':title', $data['title']);
            $stmt->bindParam(':description', $data['description']);
            $stmt->bindParam(':price', $data['price']);
            $stmt->bindParam(':image', $data['image']);
            $stmt->bindParam(':teacher', $data['teacher']);
            $stmt->bindParam(':category_id', $data['category_id'], PDO::PARAM_INT);
            $stmt->bindParam(':is_active', $data['is_active'], PDO::PARAM_INT);

            return $stmt->execute();
        } catch (PDOException $e) {
            return false;
        }
    }

    // Cập nhật khóa học
    public function updateCourse($id, $data)
    {
        try {
            $sql = "UPDATE courses 
                    SET title = :title, description = :description, price = :price, 
                        image = :image, teacher = :teacher, category_id = :category_id, is_active = :is_active
                    WHERE id = :id";
            $stmt = $this->db->prepare($sql);

            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->bindParam(':title', $data['title']);
            $stmt->bindParam(':description', $data['description']);
            $stmt->bindParam(':price', $data['price']);
            $stmt->bindParam(':image', $data['image']);
            $stmt->bindParam(':teacher', $data['teacher']);
            $stmt->bindParam(':category_id', $data['category_id'], PDO::PARAM_INT);
            $stmt->bindParam(':is_active', $data['is_active'], PDO::PARAM_INT);

            return $stmt->execute();
        } catch (PDOException $e) {
            return false;
        }
    }

    // Xóa khóa học
    public function deleteCourse($id)
    {
        try {
            $sql = "DELETE FROM courses WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
            return false;
        }
    }
}
