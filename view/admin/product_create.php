<?php require "view/layout/header.php"; ?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <h2 class="mb-4">
            <i class="bi bi-plus-circle"></i> Thêm sản phẩm mới
        </h2>

        <div class="card shadow">
            <div class="card-body">
                <form method="POST" action="index.php?page=admin_save_product" enctype="multipart/form-data">

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Tên sản phẩm <span class="text-danger">*</span></label>
                            <input type="text" name="product_name" class="form-control" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Giá bán (VND) <span class="text-danger">*</span></label>
                            <input type="number" name="price" class="form-control" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Danh mục <span class="text-danger">*</span></label>
                            <select name="category_id" class="form-select" required>
                                <option value="">-- Chọn danh mục --</option>
                                <?php
                                require_once "model/Category.php";
                                $catModel = new Category();
                                $categories = $catModel->getAll();
                                foreach ($categories as $cat) {
                                    echo '<option value="' . $cat['category_id'] . '">' . $cat['category_name'] . '</option>';
                                }
                                ?>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Thương hiệu</label>
                            <select name="brand_id" class="form-select">
                                <option value="">-- Chọn thương hiệu --</option>
                                <?php foreach ($brands as $brand): ?>
                                    <option value="<?= $brand['brand_id'] ?>"><?= $brand['brand_name'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Số lượng tồn kho (Stock) <span
                                    class="text-danger">*</span></label>
                            <input type="number" name="stock" class="form-control" value="0" min="0" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Nổi bật / Bán chạy</label>
                            <select name="is_best_seller" class="form-select">
                                <option value="0">Sản phẩm bình thường</option>
                                <option value="1">Sản phẩm Bán chạy (Hot)</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Ảnh đại diện</label>
                        <input type="file" name="featured_image" class="form-control" accept="image/*">
                        <div class="form-text text-muted">Hỗ trợ định dạng: JPG, PNG, WEBP, GIF.</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Mô tả sản phẩm</label>
                        <textarea name="description" class="form-control" rows="4"></textarea>
                    </div>

                    <button type="submit" class="btn btn-success w-100 mt-3 py-2 fw-bold">
                        <i class="bi bi-save"></i> LƯU SẢN PHẨM
                    </button>

                </form>
            </div>
        </div>
    </div>
</div>

<?php require "view/layout/footer.php"; ?>