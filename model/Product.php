<?php
require_once 'Database.php';

class Product {

    private $conn;
    private $table = "products";

    public function __construct(){
        $this->conn = Database::connect();
    }

    // lấy tất cả sản phẩm
    public function getAll(){
        $sql="SELECT * FROM products WHERE status=1";
        $stmt=$this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // lấy 1 sản phẩm theo id
    public function getById($id){
        $query = "SELECT * FROM {$this->table} WHERE product_id=?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getBestSeller(){
        $sql="
        SELECT 
            p.product_id,
            p.product_name,
            p.description,
            p.price,
            p.stock,
            p.category_id,
            p.brand_id,
            p.featured_image_url,
            p.created_at,
            p.status,
            COALESCE(SUM(oi.quantity), 0) as total_sold
        FROM products p
        LEFT JOIN order_items oi ON p.product_id = oi.product_id
        WHERE p.status = 1
        GROUP BY p.product_id
        ORDER BY total_sold DESC, p.is_best_seller DESC, p.product_id DESC
        LIMIT 6
        ";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getByCategory($category_id){
        $sql="SELECT * FROM products WHERE category_id=?";
        $stmt=$this->conn->prepare($sql);
        $stmt->execute([$category_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ==========================================
    // THÊM SẢN PHẨM (ĐÃ BỔ SUNG ĐẦY ĐỦ CÁC CỘT)
    // ==========================================
    public function insert($data){
        $sql="INSERT INTO products
        (product_name, price, description, category_id, brand_id, stock, is_best_seller, featured_image_url)
        VALUES (?,?,?,?,?,?,?,?)";

        $stmt=$this->conn->prepare($sql);

        return $stmt->execute([
            $data['product_name'],
            $data['price'],
            $data['description'],
            $data['category_id'] ?? null,
            $data['brand_id'] ?? null,
            $data['stock'] ?? 0,
            $data['is_best_seller'] ?? 0,
            $data['featured_image_url'] ?? ''
        ]);
    }

    // ==========================================
    // CẬP NHẬT SẢN PHẨM (XỬ LÝ ĐÚNG ẢNH MỚI/CŨ)
    // ==========================================
    public function update($data){
        // Nếu người dùng có upload ảnh mới, ta cập nhật cột featured_image_url
        if (!empty($data['featured_image_url'])) {
            $sql="UPDATE products SET 
            product_name=?, price=?, description=?, category_id=?, 
            brand_id=?, stock=?, is_best_seller=?, featured_image_url=?
            WHERE product_id=?";

            $stmt=$this->conn->prepare($sql);
            return $stmt->execute([
                $data['product_name'],
                $data['price'],
                $data['description'],
                $data['category_id'] ?? null,
                $data['brand_id'] ?? null,
                $data['stock'] ?? 0,
                $data['is_best_seller'] ?? 0,
                $data['featured_image_url'],
                $data['product_id']
            ]);
        } else {
            // Nếu người dùng KHÔNG upload ảnh mới, giữ nguyên ảnh cũ (không update cột featured_image_url)
            $sql="UPDATE products SET 
            product_name=?, price=?, description=?, category_id=?, 
            brand_id=?, stock=?, is_best_seller=?
            WHERE product_id=?";

            $stmt=$this->conn->prepare($sql);
            return $stmt->execute([
                $data['product_name'],
                $data['price'],
                $data['description'],
                $data['category_id'] ?? null,
                $data['brand_id'] ?? null,
                $data['stock'] ?? 0,
                $data['is_best_seller'] ?? 0,
                $data['product_id']
            ]);
        }
    }

    public function delete($id){
        $sql="UPDATE products SET status=0 WHERE product_id=?";
        $stmt=$this->conn->prepare($sql);
        return $stmt->execute([$id]);
    }

    // ✅ Decrease stock when order is placed
    public function decreaseStock($product_id, $quantity){
        $sql = "UPDATE products SET stock = stock - ? WHERE product_id = ? AND stock >= ?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$quantity, $product_id, $quantity]);
    }

    // ✅ Increase stock if order is cancelled
    public function increaseStock($product_id, $quantity){
        $sql = "UPDATE products SET stock = stock + ? WHERE product_id = ?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$quantity, $product_id]);
    }

    // ✅ Get all images for a product
    public function getAllImages($product_id){
        $sql = "SELECT * FROM product_images WHERE product_id = ? ORDER BY image_id ASC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$product_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}