<?php require "view/layout/header.php"; ?>

<h2 class="mb-4">
  <i class="bi bi-tag"></i> Sản phẩm theo danh mục
</h2>

<?php if (empty($products)): ?>

  <div class="alert alert-info">
    <i class="bi bi-info-circle"></i> Danh mục này chưa có sản phẩm
  </div>

<?php else: ?>

  <div class="row">

    <?php foreach ($products as $p) { ?>

      <div class="col-md-4 col-lg-3 mb-4">

        <div class="card h-100 shadow-sm border-0 overflow-hidden">

          <?php if (isset($p['featured_image_url']) && !empty($p['featured_image_url'])): ?>
            <img src="<?= $p['featured_image_url'] ?>" class="card-img-top" style="height: 200px; object-fit: cover;"
              alt="<?= $p['product_name'] ?>">
          <?php else: ?>
            <div
              style="height: 200px; background-color: #e9ecef; display: flex; align-items: center; justify-content: center;">
              <i class="bi bi-image" style="font-size: 64px; color: #ccc;"></i>
            </div>
          <?php endif; ?>

          <div class="card-body">

            <h5 class="card-title">
              <?= $p['product_name'] ?>
            </h5>

            <p class="text-danger fw-bold fs-5">
              <?= number_format($p['price']) ?> VND
            </p>

            <div class="d-grid gap-2">

              <a class="btn btn-outline-primary btn-sm" href="index.php?page=product_detail&id=<?= $p['product_id'] ?>">
                <i class="bi bi-eye"></i> Chi tiết
              </a>

              <?php if (isset($p['stock']) && $p['stock'] > 0): ?>
                <a href="index.php?page=add-cart&id=<?= $p['product_id'] ?>&qty=1" class="btn btn-danger btn-sm w-100">
                  <i class="bi bi-cart-plus"></i> Thêm giỏ
                </a>
              <?php else: ?>
                <button class="btn btn-secondary btn-sm w-100" disabled>
                  <i class="bi bi-exclamation-circle"></i> Hết hàng
                </button>
              <?php endif; ?>

            </div>

          </div>

        </div>

      </div>

    <?php } ?>

  </div>

<?php endif; ?>

<div class="mt-4">
  <a href="index.php" class="btn btn-secondary">
    <i class="bi bi-arrow-left"></i> Quay lại
  </a>
</div>

<?php require "view/layout/footer.php"; ?>