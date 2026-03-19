<?php

require_once "model/Database.php";
require_once "model/Order.php";
require_once "model/Product.php";
require_once "model/Post.php";
require_once "model/User.php";
require_once "model/Category.php"; // Load model Category

// Kiểm tra nếu có file Brand.php thì load vào
if (file_exists("model/Brand.php")) {
    require_once "model/Brand.php";
}

class AdminController
{

    // ===============================
    // CHECK ADMIN
    // ===============================
    private function checkAdmin()
    {
        if (!isset($_SESSION['user']) || $_SESSION['user']['role_id'] != '1') {
            die("Bạn không có quyền truy cập");
        }
    }

    // ===============================
    // DASHBOARD (THỐNG KÊ)
    // ===============================
    public function dashboard()
    {
        $this->checkAdmin();

        $database = new Database();
        $db = $database->connect();

        // 1. Lấy tổng đơn hàng và doanh thu
        $query = "
        SELECT 
        COUNT(*) as total_orders,
        SUM(total_amount) as revenue
        FROM orders
        WHERE status='paid' OR status='completed'
        ";
        $stmt = $db->prepare($query);
        $stmt->execute();
        $stats = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$stats['revenue'])
            $stats['revenue'] = 0;

        // 2. Lấy tổng sản phẩm
        $stmtProd = $db->query("SELECT COUNT(*) as total FROM products");
        $stats['total_products'] = $stmtProd->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

        // 3. Lấy tổng khách hàng
        $stmtUser = $db->query("SELECT COUNT(*) as total FROM users WHERE role_id = 2");
        $stats['total_users'] = $stmtUser->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

        require "view/admin/dashboard.php";
    }

    // ===============================
    // DANH SÁCH ĐƠN HÀNG
    // ===============================
    public function orders()
    {
        $this->checkAdmin();

        $database = new Database();
        $db = $database->connect();

        $order = new Order($db);
        $orders = $order->getAll();

        require "view/admin/orders.php";
    }

    // ===============================
    // CHI TIẾT ĐƠN HÀNG
    // ===============================
    public function orderDetail()
    {
        $this->checkAdmin();

        $id = $_GET['id'];

        $database = new Database();
        $db = $database->connect();

        $order = new Order($db);
        $orderItems = $order->getOrderItems($id);

        require "view/admin/order_detail.php";
    }

    // ===============================
    // CẬP NHẬT TRẠNG THÁI ĐƠN
    // ===============================
    public function updateStatus()
    {
        $this->checkAdmin();

        $order_id = $_POST['order_id'];
        $status = $_POST['status'];

        $order = new Order();
        $order->updateStatus($order_id, $status);

        header("Location: index.php?page=admin_orders");
    }

    // ===============================
    // TẠO SẢN PHẨM (ĐÃ FIX LỖI TRỐNG DANH MỤC & THƯƠNG HIỆU)
    // ===============================
    public function createProduct()
    {
        $this->checkAdmin();

        // 1. Lấy danh sách Category truyền ra view
        $catModel = new Category();
        $categories = $catModel->getAll();

        // 2. Lấy danh sách Brand truyền ra view
        $brands = [];
        if (class_exists('Brand')) {
            $brandModel = new Brand();
            $brands = $brandModel->getAll();
        }

        // Gọi view (view sẽ sử dụng biến $categories và $brands ở trên)
        require "view/admin/product_create.php";
    }

    // ===============================
    // LƯU SẢN PHẨM
    // ===============================
    public function saveProduct()
    {
        $this->checkAdmin();

        $database = new Database();
        $db = $database->connect();
        $product = new Product($db);

        $data = $_POST;
        $data['featured_image_url'] = "";

        // Xử lý upload file ảnh
        if (isset($_FILES['featured_image']) && $_FILES['featured_image']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = 'img/';

            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }

            $file_extension = strtolower(pathinfo($_FILES['featured_image']['name'], PATHINFO_EXTENSION));
            $new_file_name = time() . '_' . rand(100, 999) . '.' . $file_extension;
            $target_file = $upload_dir . $new_file_name;

            $allowed_types = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            if (in_array($file_extension, $allowed_types)) {
                if (move_uploaded_file($_FILES['featured_image']['tmp_name'], $target_file)) {
                    $data['featured_image_url'] = $target_file;
                }
            }
        }

        $product->insert($data);
        header("Location:index.php?page=admin_products");
    }

    public function products()
    {
        $this->checkAdmin();

        $db = (new Database())->connect();
        $product = new Product($db);
        $products = $product->getAll();

        require "view/admin/products.php";
    }

    // ===============================
    // SỬA SẢN PHẨM (ĐÃ BỔ SUNG CATEGORIES VÀ BRANDS)
    // ===============================
    public function editProduct()
    {
        $this->checkAdmin();

        $id = $_GET['id'];

        $db = (new Database())->connect();
        $product = new Product($db);
        $data = $product->getById($id);

        // Lấy danh sách Category và Brand cho trang Sửa
        $catModel = new Category();
        $categories = $catModel->getAll();

        $brands = [];
        if (class_exists('Brand')) {
            $brandModel = new Brand();
            $brands = $brandModel->getAll();
        }

        require "view/admin/product_edit.php";
    }

    // ===============================
    // CẬP NHẬT SẢN PHẨM
    // ===============================
    public function updateProduct()
    {
        $this->checkAdmin();

        $database = new Database();
        $db = $database->connect();
        $product = new Product($db);

        $data = $_POST;

        if (isset($_FILES['featured_image']) && $_FILES['featured_image']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = 'img/';

            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }

            $file_extension = strtolower(pathinfo($_FILES['featured_image']['name'], PATHINFO_EXTENSION));
            $new_file_name = time() . '_' . rand(100, 999) . '.' . $file_extension;
            $target_file = $upload_dir . $new_file_name;

            $allowed_types = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            if (in_array($file_extension, $allowed_types)) {
                if (move_uploaded_file($_FILES['featured_image']['tmp_name'], $target_file)) {
                    $data['featured_image_url'] = $target_file;
                }
            }
        }

        $product->update($data);
        header("Location:index.php?page=admin_products");
    }

    public function deleteProduct()
    {
        $this->checkAdmin();

        $id = $_GET['id'];

        $db = (new Database())->connect();
        $product = new Product($db);
        $product->delete($id);

        header("Location:index.php?page=admin_products&msg=deleted");
    }

    public function posts()
    {
        $this->checkAdmin();

        $db = (new Database())->connect();
        $post = new Post($db);
        $posts = $post->getAll();

        require "view/admin/posts.php";
    }

    public function users()
    {
        $this->checkAdmin();

        $db = (new Database())->connect();
        $user = new User($db);
        $users = $user->getAll();

        require "view/admin/users.php";
    }

    // ===============================
    // THỐNG KÊ
    // ===============================
    public function statistics()
    {
        $this->checkAdmin();

        $database = new Database();
        $db = $database->connect();

        $sql = "
        SELECT 
        COUNT(*) as total_orders,
        SUM(total_amount) as total_revenue,
        AVG(total_amount) as avg_order_value
        FROM orders
        WHERE status != 'cancelled'
        ";
        $stmt = $db->prepare($sql);
        $stmt->execute();
        $stats = $stmt->fetch(PDO::FETCH_ASSOC);

        $sql = "
        SELECT 
        DATE_FORMAT(created_at, '%Y-%m') as month,
        COUNT(*) as orders,
        SUM(total_amount) as revenue
        FROM orders
        GROUP BY DATE_FORMAT(created_at, '%Y-%m')
        ORDER BY month DESC
        ";
        $stmt = $db->prepare($sql);
        $stmt->execute();
        $monthly_stats = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $sql = "
        SELECT 
        p.product_id,
        p.product_name,
        SUM(oi.quantity) as total_sold,
        SUM(oi.quantity * oi.price) as revenue
        FROM order_items oi
        JOIN products p ON oi.product_id = p.product_id
        GROUP BY oi.product_id
        ORDER BY total_sold DESC
        LIMIT 10
        ";
        $stmt = $db->prepare($sql);
        $stmt->execute();
        $top_products = $stmt->fetchAll(PDO::FETCH_ASSOC);

        require "view/admin/statistics.php";
    }
    // ===============================
    // HIỂN THỊ FORM VIẾT BÀI
    // ===============================
    public function createPost()
    {
        $this->checkAdmin();
        require "view/admin/post_create.php";
    }

    // ===============================
    // LƯU BÀI VIẾT MỚI (CÓ UPLOAD ẢNH BÌA)
    // ===============================
    public function savePost()
    {
        $this->checkAdmin();

        $database = new Database();
        $db = $database->connect();

        // Cần đảm bảo bạn đã tạo file model/Post.php và có hàm insert()
        $postModel = new Post($db);

        $data = $_POST;

        // Lấy ID của Admin đang đăng nhập làm tác giả bài viết
        $data['author_id'] = $_SESSION['user']['user_id'] ?? 1;
        $data['image_url'] = "";

        // Xử lý upload ảnh bìa bài viết
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = 'img/';
            if (!is_dir($upload_dir))
                mkdir($upload_dir, 0777, true);

            $file_extension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            $new_file_name = 'post_' . time() . rand(10, 99) . '.' . $file_extension;
            $target_file = $upload_dir . $new_file_name;

            if (in_array($file_extension, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
                    $data['image_url'] = $target_file;
                }
            }
        }

        $postModel->insert($data);
        header("Location:index.php?page=admin_posts");
    }
    // ===============================
    // HIỂN THỊ FORM SỬA BÀI VIẾT
    // ===============================
    public function editPost()
    {
        $this->checkAdmin();
        $id = $_GET['id'];
        
        $db = (new Database())->connect();
        $postModel = new Post($db);
        $data = $postModel->getById($id);

        require "view/admin/post_edit.php";
    }

    // ===============================
    // CẬP NHẬT BÀI VIẾT (XỬ LÝ ẢNH MỚI/CŨ)
    // ===============================
    public function updatePost()
    {
        $this->checkAdmin();
        $db = (new Database())->connect();
        $postModel = new Post($db);

        $data = $_POST;

        // Xử lý upload ảnh bìa mới nếu người dùng chọn thay đổi
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = 'img/';
            $file_extension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            $new_file_name = 'post_' . time() . rand(10, 99) . '.' . $file_extension;
            $target_file = $upload_dir . $new_file_name;

            if (in_array($file_extension, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
                    $data['image_url'] = $target_file;
                }
            }
        }

        $postModel->update($data);
        header("Location:index.php?page=admin_posts");
    }

    // ===============================
    // XÓA BÀI VIẾT
    // ===============================
    public function deletePost()
    {
        $this->checkAdmin();
        $id = $_GET['id'];
        
        $db = (new Database())->connect();
        $postModel = new Post($db);
        $postModel->delete($id);

        header("Location:index.php?page=admin_posts&msg=deleted");
    }
}