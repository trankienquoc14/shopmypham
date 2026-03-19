<?php
require_once "Database.php"; // Đảm bảo đã load Database

class Brand {
    private $conn;

    // Constructor không yêu cầu biến truyền vào, tự động kết nối
    public function __construct() {
        $db = new Database();
        $this->conn = $db->connect();
    }

    public function getAll() {
        $query = "SELECT * FROM brands ORDER BY brand_name ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>