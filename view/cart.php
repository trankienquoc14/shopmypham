<?php require "view/layout/header.php"; ?>

<div class="container mt-5 mb-5">
    <h2 class="mb-4 fw-bold">
        <i class="bi bi-cart3 text-danger"></i> Giỏ hàng của bạn
    </h2>

    <?php
    // Hiển thị thông báo thành công hoặc lỗi
    if (isset($_SESSION['success'])) {
        echo '<div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4">
                <i class="bi bi-check-circle-fill"></i> ' . $_SESSION['success'] . '
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
              </div>';
        unset($_SESSION['success']);
    }

    if (isset($_SESSION['error'])) {
        echo '<div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4">
                <i class="bi bi-exclamation-triangle-fill"></i> ' . $_SESSION['error'] . '
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
              </div>';
        unset($_SESSION['error']);
    }
    ?>

    <?php if (!isset($_SESSION['cart']) || count($_SESSION['cart']) == 0): ?>
        <div class="card border-0 shadow-sm py-5 text-center">
            <div class="card-body">
                <i class="bi bi-bag-x text-muted opacity-25" style="font-size: 5rem;"></i>
                <h4 class="mt-3 fw-bold">Giỏ hàng của bạn đang trống</h4>
                <p class="text-muted">Hãy chọn cho mình những món đồ yêu thích nhé!</p>
                <a href="index.php" class="btn btn-danger px-4 py-2 mt-2 rounded-pill">
                    <i class="bi bi-arrow-left"></i> Tiếp tục mua sắm
                </a>
            </div>
        </div>

    <?php else: ?>
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-3">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="p-3">Sản phẩm</th>
                                    <th class="p-3 text-center">Giá</th>
                                    <th class="p-3 text-center">Số lượng</th>
                                    <th class="p-3 text-end">Thành tiền</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $total = 0;
                                foreach ($_SESSION['cart'] as $id => $item):
                                    $subtotal = $item['price'] * $item['qty'];
                                    $total += $subtotal;
                                ?>
                                    <tr>
                                        <td class="p-3">
                                            <div class="d-flex align-items-center gap-3">
                                                <div class="cart-img-wrapper">
    <?php 
    // Controller đã gán đầy đủ đường dẫn (ví dụ: img/sanpham.jpg) 
    // nên ở đây ta chỉ cần gọi ra:
    $src = !empty($item['image_url']) ? $item['image_url'] : 'img/default.jpg'; 
    ?>
    <img src="<?= $src ?>" 
         class="rounded shadow-sm" 
         style="width: 60px; height: 60px; object-fit: cover;"
         onerror="this.src='https://via.placeholder.com/60'">
</div>
                                                <span class="fw-bold text-dark"><?= $item['name'] ?></span>
                                            </div>
                                        </td>
                                        <td class="p-3 text-center text-muted">
                                            <?= number_format($item['price']) ?> đ
                                        </td>
                                        <td class="p-3 text-center">
                                            <div class="btn-group shadow-sm rounded">
                                                <a href="index.php?page=decrease-cart&id=<?= $id ?>" 
                                                   class="btn btn-sm btn-outline-secondary px-3"
                                                   <?= ($item['qty'] == 1) ? 'onclick="return confirm(\'Xóa sản phẩm này khỏi giỏ hàng?\')"' : '' ?>>
                                                    −
                                                </a>
                                                <span class="btn btn-sm btn-white border-top border-bottom text-dark fw-bold px-3 disabled">
                                                    <?= $item['qty'] ?>
                                                </span>
                                                <a href="index.php?page=increase-cart&id=<?= $id ?>" class="btn btn-sm btn-outline-secondary px-3">
                                                    +
                                                </a>
                                            </div>
                                            <?php if($item['qty'] == 1): ?>
                                                <div class="small text-danger mt-1" style="font-size: 0.7rem;"></div>
                                            <?php endif; ?>
                                        </td>
                                        <td class="p-3 text-end fw-bold text-danger">
                                            <?= number_format($subtotal) ?> đ
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-3">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-4">Tóm tắt đơn hàng</h5>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Tạm tính:</span>
                            <span class="fw-bold"><?= number_format($total) ?> đ</span>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted">Phí vận chuyển:</span>
                            <span class="text-success fw-bold">Miễn phí</span>
                        </div>
                        <hr class="opacity-25">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h5 class="fw-bold mb-0">Tổng tiền:</h5>
                            <h4 class="text-danger fw-bold mb-0"><?= number_format($total) ?> đ</h4>
                        </div>

                        <?php if (isset($_SESSION['user'])): ?>
                            <a href="index.php?page=checkout" class="btn btn-danger w-100 btn-lg rounded-3 py-3 shadow-sm mb-3">
                                <i class="bi bi-credit-card me-2"></i> TIẾN HÀNH THANH TOÁN
                            </a>
                        <?php else: ?>
                            <a href="index.php?page=login" class="btn btn-warning w-100 btn-lg rounded-3 py-3 shadow-sm mb-3">
                                <i class="bi bi-lock me-2"></i> ĐĂNG NHẬP ĐỂ ĐẶT HÀNG
                            </a>
                        <?php endif; ?>

                        <a href="index.php" class="btn btn-outline-secondary w-100 py-2 border-0">
                            <i class="bi bi-arrow-left me-1"></i> Tiếp tục mua sắm
                        </a>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<style>
    body { background-color: #f8f9fa; }
    .btn-white { background-color: #fff !important; cursor: default; }
    .table thead th { font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.5px; color: #6c757d; }
</style>

<?php require "view/layout/footer.php"; ?>