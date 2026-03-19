<?php
// BƯỚC 1: TRUY VẤN DỮ LIỆU TỪ CSDL BẰNG PDO
require_once "./model/Database.php";

$stats = [
    'total_orders' => 0,
    'revenue' => 0,
    'total_products' => 0,
    'total_users' => 0
];

$db = new Database();
$conn = $db->connect(); 

if ($conn) { 
    try {
        $stmt = $conn->query("SELECT COUNT(*) as total FROM orders");
        $stats['total_orders'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

        $stmt = $conn->query("SELECT SUM(total_amount) as total FROM orders WHERE status = 'completed'");
        $stats['revenue'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

        $stmt = $conn->query("SELECT COUNT(*) as total FROM products");
        $stats['total_products'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

        $stmt = $conn->query("SELECT COUNT(*) as total FROM users WHERE role_id = 2");
        $stats['total_users'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

    } catch (PDOException $e) {
    }
}
?>

<?php require "view/layout/header.php"; ?>

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0 text-dark">
            <i class="bi bi-speedometer2 text-primary me-2"></i> Bảng điều khiển
        </h2>
        <span class="text-muted">Xin chào, Admin!</span>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm bg-primary text-white h-100">
                <div class="card-body d-flex align-items-center justify-content-between p-4">
                    <div>
                        <h6 class="text-white-50 mb-1">Tổng đơn hàng</h6>
                        <h3 class="fw-bold mb-0"><?= $stats['total_orders'] ?></h3>
                    </div>
                    <div class="bg-white bg-opacity-25 rounded-circle p-3 d-flex align-items-center justify-content-center"
                        style="width: 60px; height: 60px;">
                        <i class="bi bi-cart-check fs-2"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm bg-success text-white h-100">
                <div class="card-body d-flex align-items-center justify-content-between p-4">
                    <div>
                        <h6 class="text-white-50 mb-1">Doanh thu</h6>
                        <h3 class="fw-bold mb-0"><?= number_format($stats['revenue']) ?> đ</h3>
                    </div>
                    <div class="bg-white bg-opacity-25 rounded-circle p-3 d-flex align-items-center justify-content-center"
                        style="width: 60px; height: 60px;">
                        <i class="bi bi-cash-stack fs-2"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm bg-warning text-dark h-100">
                <div class="card-body d-flex align-items-center justify-content-between p-4">
                    <div>
                        <h6 class="text-dark-50 opacity-75 mb-1">Sản phẩm</h6>
                        <h3 class="fw-bold mb-0"><?= $stats['total_products'] ?></h3>
                    </div>
                    <div class="bg-dark bg-opacity-10 rounded-circle p-3 d-flex align-items-center justify-content-center"
                        style="width: 60px; height: 60px;">
                        <i class="bi bi-box-seam fs-2"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm bg-info text-white h-100">
                <div class="card-body d-flex align-items-center justify-content-between p-4">
                    <div>
                        <h6 class="text-white-50 mb-1">Khách hàng</h6>
                        <h3 class="fw-bold mb-0"><?= $stats['total_users'] ?></h3>
                    </div>
                    <div class="bg-white bg-opacity-25 rounded-circle p-3 d-flex align-items-center justify-content-center"
                        style="width: 60px; height: 60px;">
                        <i class="bi bi-people fs-2"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <h4 class="mb-4 text-dark"><i class="bi bi-grid-1x2 me-2"></i> Truy cập nhanh</h4>

    <div class="row g-4">
        <div class="col-md-6 col-lg-3">
            <a href="index.php?page=admin_products" class="text-decoration-none">
                <div class="card border-0 shadow-sm h-100 text-center custom-hover-card">
                    <div class="card-body py-5">
                        <i class="bi bi-box text-primary display-4 mb-3 d-block"></i>
                        <h5 class="card-title text-dark fw-bold">Sản phẩm</h5>
                        <p class="text-muted small mb-0">Thêm, sửa, xóa kho hàng</p>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-6 col-lg-3">
            <a href="index.php?page=admin_orders" class="text-decoration-none">
                <div class="card border-0 shadow-sm h-100 text-center custom-hover-card">
                    <div class="card-body py-5">
                        <i class="bi bi-receipt text-success display-4 mb-3 d-block"></i>
                        <h5 class="card-title text-dark fw-bold">Đơn hàng</h5>
                        <p class="text-muted small mb-0">Cập nhật trạng thái đơn</p>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-6 col-lg-3">
            <a href="index.php?page=admin_posts" class="text-decoration-none">
                <div class="card border-0 shadow-sm h-100 text-center custom-hover-card">
                    <div class="card-body py-5">
                        <i class="bi bi-journal-text text-danger display-4 mb-3 d-block"></i>
                        <h5 class="card-title text-dark fw-bold">Bài viết</h5>
                        <p class="text-muted small mb-0">Đăng blog, cẩm nang</p>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-6 col-lg-3">
            <a href="index.php?page=admin_statistics" class="text-decoration-none">
                <div class="card border-0 shadow-sm h-100 text-center custom-hover-card">
                    <div class="card-body py-5">
                        <i class="bi bi-graph-up text-info display-4 mb-3 d-block"></i>
                        <h5 class="card-title text-dark fw-bold">Thống kê</h5>
                        <p class="text-muted small mb-0">Xem biểu đồ doanh thu</p>
                    </div>
                </div>
            </a>
        </div>
    </div>
</div>

<style>
    .custom-hover-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .custom-hover-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1) !important;
    }
</style>

<?php require "view/layout/footer.php"; ?>