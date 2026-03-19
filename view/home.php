<?php require "view/layout/header.php"; ?>

<div class="alert alert-danger alert-dismissible fade show" role="alert">
  <h4 class="alert-heading">💄 Chào mừng đến Cosmetics Shop!</h4>
  <p>Khám phá bộ sưu tập mỹ phẩm chính hãng của chúng tôi</p>
  <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>

<h2 class="mb-4">
  <i class="bi bi-fire"></i> Sản phẩm bán chạy
</h2>

<?php if (count($bestsellers) > 0): ?>
  <div class="row">
    <?php foreach ($bestsellers as $p) { ?>
      <div class="col-md-4 col-lg-2 mb-4">
        <div class="card h-100 shadow-sm border-0 text-center overflow-hidden">
          
          <?php if (isset($p['featured_image_url']) && !empty($p['featured_image_url'])): ?>
            <img src="<?= $p['featured_image_url'] ?>" class="card-img-top" style="height: 150px; object-fit: cover;" alt="<?= $p['product_name'] ?>">
          <?php else: ?>
            <div style="height: 150px; background-color: #e9ecef; display: flex; align-items: center; justify-content: center;">
              <i class="bi bi-image" style="font-size: 48px; color: #ccc;"></i>
            </div>
          <?php endif; ?>

          <div class="card-body d-flex flex-column">
            
            <div class="badge bg-danger mb-2">
              <?= isset($p['total_sold']) && $p['total_sold'] > 0 ? 'BÁN CHẠY (' . $p['total_sold'] . ')' : 'NỔI BẬT' ?>
            </div>

            <h6 class="card-title" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; min-height: 40px;">
              <?= $p['product_name'] ?>
            </h6>

            <?php if (isset($p['stock']) && $p['stock'] <= 0): ?>
              <span class="badge bg-danger mb-2 mx-auto">Hết hàng</span>
            <?php elseif (isset($p['stock']) && $p['stock'] < 10): ?>
              <span class="badge bg-warning mb-2 mx-auto">Sắp hết</span>
            <?php endif; ?>

            <p class="text-danger fw-bold">
              <?= number_format($p['price']) ?>đ
            </p>

            <div class="d-grid gap-2 mt-auto">
              <a href="index.php?page=product_detail&id=<?= $p['product_id'] ?>" class="btn btn-sm btn-dark">
                <i class="bi bi-eye"></i> Xem chi tiết
              </a>

              <?php if (isset($p['stock']) && $p['stock'] > 0): ?>
                <a href="index.php?page=add-cart&id=<?= $p['product_id'] ?>&qty=1" class="btn btn-sm btn-danger w-100">
                  <i class="bi bi-cart-plus"></i> Thêm giỏ
                </a>
              <?php else: ?>
                <button class="btn btn-sm btn-secondary w-100" disabled>
                  <i class="bi bi-exclamation-circle"></i> Hết hàng
                </button>
              <?php endif; ?>
            </div>

          </div>
        </div>
      </div>
    <?php } ?>
  </div>
<?php else: ?>
  <div class="alert alert-info">
    <i class="bi bi-info-circle"></i> Chưa có dữ liệu sản phẩm bán chạy
  </div>
<?php endif; ?>

<hr class="my-5">

<h2 class="mb-4">
  <i class="bi bi-star"></i> Sản phẩm nổi bật
</h2>

<?php if (count($products) > 0): ?>
  <div class="row">
    <?php foreach ($products as $row) { ?>
      <div class="col-md-4 col-lg-3 mb-4">
        <div class="card h-100 shadow-sm border-0 overflow-hidden">
          
          <?php if (isset($row['featured_image_url']) && !empty($row['featured_image_url'])): ?>
            <img src="<?= $row['featured_image_url'] ?>" class="card-img-top" style="height: 200px; object-fit: cover;" alt="<?= $row['product_name'] ?>">
          <?php else: ?>
            <div style="height: 200px; background-color: #e9ecef; display: flex; align-items: center; justify-content: center;">
              <i class="bi bi-image" style="font-size: 64px; color: #ccc;"></i>
            </div>
          <?php endif; ?>

          <div class="card-body d-flex flex-column">
            
            <h5 class="card-title" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; min-height: 48px;">
              <?= $row['product_name']; ?>
            </h5>

            <div class="mb-2">
              <?php if (isset($row['stock']) && $row['stock'] <= 0): ?>
                <span class="badge bg-danger">Hết hàng</span>
              <?php elseif (isset($row['stock']) && $row['stock'] < 10): ?>
                <span class="badge bg-warning">Sắp hết (<?= $row['stock'] ?>)</span>
              <?php else: ?>
                <span class="badge bg-success">Còn hàng</span>
              <?php endif; ?>
            </div>

            <p class="card-text text-muted" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; min-height: 40px; margin-bottom: 10px;">
              <?= strip_tags($row['description'] ?? '') ?>
            </p>

            <p class="text-danger fw-bold fs-5">
              <?= number_format($row['price']); ?> VND
            </p>

            <div class="d-grid gap-2 mt-auto">
              <a class="btn btn-outline-primary btn-sm" href="index.php?page=product_detail&id=<?= $row['product_id']; ?>">
                <i class="bi bi-eye"></i> Chi tiết
              </a>

              <?php if (isset($row['stock']) && $row['stock'] > 0): ?>
                <a href="index.php?page=add-cart&id=<?= $row['product_id']; ?>&qty=1" class="btn btn-danger btn-sm w-100">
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
<?php else: ?>
  <div class="alert alert-info">
    <i class="bi bi-info-circle"></i> Chưa có sản phẩm nào
  </div>
<?php endif; ?>

</div>

<?php require "view/layout/footer.php"; ?>