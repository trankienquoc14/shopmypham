<?php require "view/layout/header.php"; ?>

<div class="row justify-content-center">
    <div class="col-md-8"> <h2 class="mb-4">
            <i class="bi bi-pencil-square"></i> Sửa sản phẩm: <span class="text-primary"><?= $data['product_name'] ?></span>
        </h2>

        <div class="card shadow">
            <div class="card-body">
                <form method="POST" action="index.php?page=admin_update_product" enctype="multipart/form-data">
                    
                    <input type="hidden" name="product_id" value="<?= $data['product_id'] ?>">

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Tên sản phẩm <span class="text-danger">*</span></label>
                            <input type="text" name="product_name" value="<?= $data['product_name'] ?>" class="form-control" required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Giá bán (VND) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" name="price" value="<?= $data['price'] ?>" class="form-control" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Danh mục <span class="text-danger">*</span></label>
                            <select name="category_id" class="form-select" required>
                                <option value="">-- Chọn danh mục --</option>
                                <?php foreach ($categories as $cat): ?>
                                    <?php $selected = ($cat['category_id'] == $data['category_id']) ? 'selected' : ''; ?>
                                    <option value="<?= $cat['category_id'] ?>" <?= $selected ?>><?= $cat['category_name'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Thương hiệu</label>
                            <select name="brand_id" class="form-select">
                                <option value="">-- Chọn thương hiệu --</option>
                                <?php foreach ($brands as $brand): ?>
                                    <?php $selected = ($brand['brand_id'] == $data['brand_id']) ? 'selected' : ''; ?>
                                    <option value="<?= $brand['brand_id'] ?>" <?= $selected ?>><?= $brand['brand_name'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Số lượng tồn kho (Stock) <span class="text-danger">*</span></label>
                            <input type="number" name="stock" value="<?= $data['stock'] ?? 0 ?>" class="form-control" min="0" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Nổi bật / Bán chạy</label>
                            <select name="is_best_seller" class="form-select">
                                <option value="0" <?= (isset($data['is_best_seller']) && $data['is_best_seller'] == 0) ? 'selected' : '' ?>>Sản phẩm bình thường</option>
                                <option value="1" <?= (isset($data['is_best_seller']) && $data['is_best_seller'] == 1) ? 'selected' : '' ?>>Sản phẩm Bán chạy (Hot)</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3 p-3 bg-light rounded border">
                        <label class="form-label fw-bold">Ảnh đại diện</label>
                        
                        <?php if (!empty($data['featured_image_url'])): ?>
                            <div class="mb-3">
                                <p class="mb-1 text-muted small">Ảnh hiện tại:</p>
                                <img src="<?= $data['featured_image_url'] ?>" alt="Current Image" style="height: 120px; object-fit: cover;" class="rounded border shadow-sm">
                            </div>
                        <?php endif; ?>

                        <input type="file" name="featured_image" class="form-control" accept="image/*">
                        <div class="form-text text-danger mt-2">
                            <i class="bi bi-info-circle"></i> Chỉ tải lên ảnh mới nếu bạn muốn thay đổi. Nếu không chọn, ảnh cũ sẽ được giữ nguyên!
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Mô tả sản phẩm</label>
                        <textarea name="description" class="form-control" rows="5"><?= $data['description'] ?></textarea>
                    </div>

                    <div class="d-flex gap-2">
                        <a href="index.php?page=admin_products" class="btn btn-secondary w-50 py-2 fw-bold">
                            <i class="bi bi-x-circle"></i> Hủy & Quay lại
                        </a>
                        <button type="submit" class="btn btn-warning w-50 py-2 fw-bold">
                            <i class="bi bi-check-circle"></i> CẬP NHẬT SẢN PHẨM
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

<?php require "view/layout/footer.php"; ?>