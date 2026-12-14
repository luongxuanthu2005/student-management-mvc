<?php
// app/models/ClassModel.php
require_once __DIR__ . '/../../config/DataBase.php';
class ClassModel {
    public $class_code;
    public $class_name;
    public $major_code;
    private $db;
    public function __construct(DataBase $db) {
        $this->db = $db;
    }
    /**
     * Lấy danh sách lớp học kèm tên chuyên ngành (tùy chọn lọc theo mã ngành).
     */
    public function all($major_code_filter = null) {
        $pdo = $this->db->getConnection();
        $sql = "SELECT c.*, m.major_name 
                FROM classes c 
                JOIN majors m ON c.major_code = m.major_code";
        if ($major_code_filter) {
            $sql .= " WHERE c.major_code = :major_code";
        }
        $sql .= " ORDER BY c.class_code ASC";
        $stmt = $pdo->prepare($sql);
        if ($major_code_filter) {
            $stmt->bindValue(':major_code', $major_code_filter, PDO::PARAM_STR);
        }
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Tìm lớp học theo mã lớp.
     */
    public function findById($class_code) {
        $pdo = $this->db->getConnection();
        $sql = "SELECT c.*, m.major_name 
                FROM classes c 
                JOIN majors m ON c.major_code = m.major_code 
                WHERE c.class_code = :code LIMIT 1";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':code', $class_code, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch();
    }

    /**
     * Thêm mới lớp học.
     */
    public function create($class_code, $class_name, $major_code) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("INSERT INTO classes (class_code, class_name, major_code) VALUES (:code, :name, :major_code)");
        $stmt->bindValue(':code', $class_code, PDO::PARAM_STR);
        $stmt->bindValue(':name', $class_name, PDO::PARAM_STR);
        $stmt->bindValue(':major_code', $major_code, PDO::PARAM_STR);
        return $stmt->execute();
    }

    /**
     * Cập nhật thông tin lớp học theo mã lớp.
     */
    public function update($class_code, $class_name, $major_code) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("UPDATE classes SET class_name = :name, major_code = :major_code WHERE class_code = :code");
        $stmt->bindValue(':code', $class_code, PDO::PARAM_STR);
        $stmt->bindValue(':name', $class_name, PDO::PARAM_STR);
        $stmt->bindValue(':major_code', $major_code, PDO::PARAM_STR);
        return $stmt->execute();
    }

    /**
     * Xóa lớp học theo mã lớp.
     */
    public function delete($class_code) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("DELETE FROM classes WHERE class_code = :code");
        $stmt->bindValue(':code', $class_code, PDO::PARAM_STR);
        return $stmt->execute();
    }
}