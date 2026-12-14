<?php
// app/models/MajorModel.php
require_once __DIR__ . '/../../config/DataBase.php';
class MajorModel {
    public $major_code;
    public $major_name;
    private $db;
    public function __construct(DataBase $db) {
        $this->db = $db;
    }
    /**
     * Lấy danh sách tất cả chuyên ngành.
     */
    public function all() {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("SELECT * FROM majors ORDER BY major_name ASC");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Tìm chuyên ngành theo mã ngành.
     */
    public function findById($major_code) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("SELECT * FROM majors WHERE major_code = :code LIMIT 1");
        $stmt->bindValue(':code', $major_code, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch();
    }

    /**
     * Thêm mới chuyên ngành.
     */
    public function create($major_code, $major_name) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("INSERT INTO majors (major_code, major_name) VALUES (:code, :name)");
        $stmt->bindValue(':code', $major_code, PDO::PARAM_STR);
        $stmt->bindValue(':name', $major_name, PDO::PARAM_STR);
        return $stmt->execute();
    }

    /**
     * Cập nhật tên chuyên ngành theo mã ngành.
     */
    public function update($major_code, $major_name) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("UPDATE majors SET major_name = :name WHERE major_code = :code");
        $stmt->bindValue(':code', $major_code, PDO::PARAM_STR);
        $stmt->bindValue(':name', $major_name, PDO::PARAM_STR);
        return $stmt->execute();
    }

    /**
     * Xóa chuyên ngành theo mã ngành.
     */
    public function delete($major_code) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("DELETE FROM majors WHERE major_code = :code");
        $stmt->bindValue(':code', $major_code, PDO::PARAM_STR);
        return $stmt->execute();
    }
}