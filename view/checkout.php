<?php require "view/layout/header.php"; ?>

<div class="container mt-4 mb-5">

  <h2 class="mb-4">
    <i class="bi bi-credit-card text-danger"></i> Thanh toán đơn hàng
  </h2>

  <div class="row g-4">

    <div class="col-md-7">

      <div class="card shadow-sm border-0 mb-4">

        <div class="card-body p-4">

          <h5 class="card-title mb-4 fw-bold">
            <i class="bi bi-box-seam"></i> Sản phẩm trong đơn hàng
          </h5>

          <table class="table align-middle">
            <thead class="table-light">
              <tr>
                <th colspan="2">Sản phẩm</th> <th class="text-center">SL</th>
                <th class="text-end">Giá</th>
                <th class="text-end">Tổng</th>
              </tr>
            </thead>

            <tbody>
            <?php
            $total = 0;

            foreach ($_SESSION['cart'] as $item):
              $subtotal = $item['price'] * $item['qty'];
              $total += $subtotal;
              ?>

              <tr>
                <td style="width: 70px;">
                    <?php if (!empty($item['image_url'])): ?>
                        <img src="<?= $item['image_url'] ?>" class="rounded border shadow-sm" style="width: 60px; height: 60px; object-fit: cover;">
                    <?php else: ?>
                        <img src="https://via.placeholder.com/60" class="rounded border shadow-sm" style="width: 60px; height: 60px; object-fit: cover;">
                    <?php endif; ?>
                </td>
                
                <td>
                    <div class="fw-bold text-dark"><?= $item['name'] ?></div>
                    <small class="text-muted">Đơn giá: <?= number_format($item['price']) ?>đ</small>
                </td>
                
                <td class="text-center">x<?= $item['qty'] ?></td>
                
                <td class="text-end text-muted"><?= number_format($item['price']) ?>đ</td>
                
                <td class="fw-bold text-danger text-end"><?= number_format($subtotal) ?>đ</td>
              </tr>

            <?php endforeach; ?>
            </tbody>

            <tfoot>
                <tr class="table-warning fw-bold fs-5">
                  <td colspan="4" class="text-end">TỔNG CỘNG:</td>
                  <td class="text-end text-danger"><?= number_format($total) ?> đ</td>
                </tr>
            </tfoot>

          </table>

        </div>

      </div>

    </div>

    <div class="col-md-5">

      <div class="card shadow-sm border-0 sticky-top" style="top: 20px;">

        <div class="card-body p-4">

          <h5 class="card-title mb-4 fw-bold">
            <i class="bi bi-person-badge"></i> Thông tin giao hàng
          </h5>

          <form method="POST" action="index.php?page=place-order">

            <input type="hidden" name="total" value="<?= $total ?>">

            <div class="mb-3">
              <label class="form-label fw-bold small text-uppercase">Họ tên người nhận</label>
              <input class="form-control bg-light border-0 py-2" name="name" value="<?= $_SESSION['user']['full_name'] ?? '' ?>"
                placeholder="Nhập tên đầy đủ" required>
            </div>

            <div class="mb-3">
              <label class="form-label fw-bold small text-uppercase">Số điện thoại</label>
              <input class="form-control bg-light border-0 py-2" type="tel" name="phone" placeholder="0900000000" required>
            </div>

            <div class="mb-3">
              <label class="form-label fw-bold small text-uppercase">Địa chỉ giao hàng</label>
              <textarea class="form-control bg-light border-0" name="address" rows="3"
                placeholder="Ví dụ: 123 Đường A, Phường B, Quận C, TP HCM" required></textarea>
            </div>

            <hr class="my-4 opacity-25">

            <h6 class="fw-bold mb-3">
              <i class="bi bi-wallet2 text-primary"></i> Phương thức thanh toán
            </h6>

            <div class="form-check mb-3 custom-payment-option">
              <input class="form-check-input" type="radio" name="payment_method" value="cod" id="payment_cod" checked>
              <label class="form-check-label w-100" for="payment_cod">
                <strong>Thanh toán khi nhận hàng (COD)</strong>
                <div class="text-muted small">Phí thu hộ 0đ</div>
              </label>
            </div>

            <div class="form-check mb-3 custom-payment-option">
              <input class="form-check-input" type="radio" name="payment_method" value="mock" id="payment_mock">
              <label class="form-check-label w-100" for="payment_mock">
                <strong>Thanh toán trực tuyến (Demo)</strong>
                <div class="text-muted small">Dùng thẻ ảo để test hệ thống</div>
              </label>
            </div>

            <div class="form-check mb-4 custom-payment-option">
              <input class="form-check-input" type="radio" name="payment_method" value="vnpay" id="payment_vnpay">
              <label class="form-check-label w-100" for="payment_vnpay">
                <strong>Ví điện tử VNPAY</strong>
                <div class="text-muted small">Thanh toán qua QR hoặc ứng dụng ngân hàng</div>
              </label>
            </div>

            <button class="btn btn-danger btn-lg w-100 py-3 fw-bold rounded-3 shadow-sm">
              <i class="bi bi-bag-check-fill me-2"></i> ĐẶT HÀNG NGAY
            </button>

            <a href="index.php?page=cart" class="btn btn-link w-100 mt-2 text-decoration-none text-muted small">
              <i class="bi bi-arrow-left"></i> Chỉnh sửa giỏ hàng
            </a>

          </form>

        </div>

      </div>

    </div>

  </div>

</div>

<style>
    .custom-payment-option {
        padding: 12px;
        border: 1px solid #eee;
        border-radius: 8px;
        transition: 0.2s;
    }
    .custom-payment-option:hover {
        background-color: #f8f9fa;
    }
    .form-check-input:checked + label {
        color: #dc3545;
    }
</style>

<?php require "view/layout/footer.php"; ?>