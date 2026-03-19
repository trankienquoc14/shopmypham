<?php require "view/layout/header.php"; ?>

<div class="container text-center mt-5">

    <div class="alert alert-success py-4 shadow-sm mb-5" style="border-radius: 15px;">
        <h2 class="display-6 fw-bold">🎉 Đặt hàng thành công!</h2>
        <p class="fs-5 mb-0">Cửa hàng đã nhận được đơn hàng của bạn và đang chuẩn bị xử lý.</p>
    </div>

    <?php if(isset($_SESSION['last_order_id'])): ?>

        <div class="card shadow-sm border-0 mb-4" style="max-width: 600px; margin: 0 auto; border-radius: 20px;">
            <div class="card-body p-5">
                <h4 class="card-title mb-4 text-secondary">Chi tiết giao dịch</h4>
                
                <div class="d-flex justify-content-between mb-3 border-bottom pb-2">
                    <span class="text-muted">Mã đơn hàng:</span>
                    <span class="fw-bold text-dark">#<?= $_SESSION['last_order_id'] ?></span>
                </div>

                <div class="d-flex justify-content-between mb-3 border-bottom pb-2">
                    <span class="text-muted">Trạng thái đơn hàng:</span>
                    <?php if(isset($_SESSION['payment_result'])): ?>
                        <span class="badge bg-success">Đã thanh toán</span>
                    <?php else: ?>
                        <span class="badge bg-warning text-dark">Chờ xác nhận</span>
                    <?php endif; ?>
                </div>

                <div class="payment-box mt-4 p-3 bg-light" style="border-radius: 10px;">
                    <?php if(isset($_SESSION['payment_result'])): ?>
                        <div class="text-start">
                            <p class="mb-1 text-primary fw-bold">
                                <i class="bi bi-credit-card-2-front-fill"></i> Thanh toán trực tuyến (VNPAY)
                            </p>
                            <p class="mb-0 small text-muted">
                                <strong>Mã giao dịch:</strong> <?= $_SESSION['payment_result']['transaction_id'] ?? 'N/A' ?>
                            </p>
                            <p class="mb-0 small text-success">
                                <i class="bi bi-check-circle-fill"></i> Tiền đã được chuyển thành công.
                            </p>
                        </div>
                        <?php unset($_SESSION['payment_result']); ?>
                    <?php else: ?>
                        <div class="text-start">
                            <p class="mb-1 text-info fw-bold">
                                <i class="bi bi-truck"></i> Thanh toán khi nhận hàng (COD)
                            </p>
                            <p class="mb-0 small text-muted">
                                Vui lòng chuẩn bị sẵn số tiền tương ứng khi nhận được cuộc gọi giao hàng.
                            </p>
                        </div>
                    <?php endif; ?>
                </div>

                <p class="mt-4 text-muted small">
                    Chúng tôi sẽ liên hệ với bạn qua số điện thoại đăng ký để xác nhận sớm nhất.
                </p>
            </div>
        </div>

    <?php unset($_SESSION['last_order_id']); endif; ?>

    <div class="mt-5 pb-5">
        <a href="index.php" class="btn btn-primary btn-lg px-5 shadow" style="border-radius: 30px;">
            <i class="bi bi-house-door"></i> Về trang chủ
        </a>
        
        <a href="index.php?page=my-orders" class="btn btn-outline-secondary btn-lg px-4 ms-2" style="border-radius: 30px;">
            <i class="bi bi-bag-check"></i> Xem đơn của tôi
        </a>
    </div>

</div>

<?php require "view/layout/footer.php"; ?>