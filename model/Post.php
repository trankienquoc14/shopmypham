<?php
require_once "Database.php";

class Post
{
    private $conn;

    public function __construct()
    {
        $this->conn = Database::connect();
    }

    // Lấy tất cả bài viết
    public function getAll()
    {
        return $this->conn
            ->query("SELECT * FROM posts ORDER BY created_at DESC")
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    // Lấy chi tiết 1 bài viết
    public function getById($id)
    {
        $stmt = $this->conn->prepare(
            "SELECT * FROM posts WHERE post_id=?"
        );
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // ==========================================
    // BỔ SUNG HÀM INSERT (FIX LỖI CỦA BẠN)
    // ==========================================
    public function insert($data)
    {
        $sql = "INSERT INTO posts (title, content, image_url, author_id) VALUES (?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        
        return $stmt->execute([
            $data['title'],
            $data['content'],
            $data['image_url'] ?? '',
            $data['author_id'] ?? 1
        ]);
    }

    // ==========================================
    // BỔ SUNG HÀM UPDATE (CHO TÍNH NĂNG SỬA)
    // ==========================================
    public function update($data)
    {
        // Nếu có upload ảnh mới
        if (!empty($data['image_url'])) {
            $sql = "UPDATE posts SET title = ?, content = ?, image_url = ? WHERE post_id = ?";
            $stmt = $this->conn->prepare($sql);
            return $stmt->execute([
                $data['title'],
                $data['content'],
                $data['image_url'],
                $data['post_id']
            ]);
        } else {
            // Giữ nguyên ảnh cũ
            $sql = "UPDATE posts SET title = ?, content = ? WHERE post_id = ?";
            $stmt = $this->conn->prepare($sql);
            return $stmt->execute([
                $data['title'],
                $data['content'],
                $data['post_id']
            ]);
        }
    }

    // ==========================================
    // BỔ SUNG HÀM DELETE (CHO TÍNH NĂNG XÓA)
    // ==========================================
    public function delete($id)
    {
        $sql = "DELETE FROM posts WHERE post_id = ?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$id]);
    }
}