<?php

require_once ROOT_DIR . '/core/Database.php';

class UsersModel
{
    private $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    public function create($fullname, $email, $password, $role = 'student')
    {
        try {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $sql = "INSERT INTO users (fullname, email, password, role) VALUES (:fullname, :email, :password, :role)";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':fullname', $fullname);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':password', $hashedPassword);
            $stmt->bindParam(':role', $role);
            return $stmt->execute();
        } catch (PDOException $e) {
            return false;
        }
    }

    public function getAllUsers()
    {
        $sql = "SELECT * FROM users ORDER BY created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getUserById($id)
    {
        $sql = "SELECT * FROM users WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function findByEmail($email)
    {
        $sql = "SELECT * FROM users WHERE email = :email";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function findByEmailExceptId($email, $id)
    {
        $sql = "SELECT * FROM users WHERE email = :email AND id != :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function updateUser($id, $data)
    {
        try {
            $sql = "UPDATE users SET fullname = :fullname, email = :email, role = :role";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':fullname', $data['fullname']);
            $stmt->bindParam(':email', $data['email']);
            $stmt->bindParam(':role', $data['role']);

            if (!empty($data['password'])) {
                $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);
                $sql .= ", password = :password";
                $stmt = $this->db->prepare($sql);
                $stmt->bindParam(':fullname', $data['fullname']);
                $stmt->bindParam(':email', $data['email']);
                $stmt->bindParam(':role', $data['role']);
                $stmt->bindParam(':password', $hashedPassword);
            }

            $sql .= " WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':fullname', $data['fullname']);
            $stmt->bindParam(':email', $data['email']);
            $stmt->bindParam(':role', $data['role']);
            if (!empty($data['password'])) {
                $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);
                $stmt->bindParam(':password', $hashedPassword);
            }
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
            return false;
        }
    }

    public function updateRole($id, $role)
    {
        try {
            $sql = "UPDATE users SET role = :role WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':role', $role);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
            return false;
        }
    }

    public function deleteUser($id)
    {
        try {
            $sql = "DELETE FROM users WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
            return false;
        }
    }
}
