<?php require "view/layout/header.php"; ?>

<h2 class="mb-4">
    <i class="bi bi-box"></i> Quản lý sản phẩm
</h2>

<?php if (isset($_GET['msg']) && $_GET['msg'] == "deleted") { ?>
    <div class="alert alert-success">
        <i class="bi bi-check-circle"></i>
        Xóa sản phẩm thành công
    </div>
<?php } ?>

<div class="mb-3">
    <a href="index.php?page=admin_create_product" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i>
        Thêm sản phẩm
    </a>
</div>

<div class="card shadow">
    <div class="card-body">
        <table class="table table-hover align-middle text-center">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Ảnh</th>
                    <th class="text-start">Tên sản phẩm</th>
                    <th>Giá</th>
                    <th>Số lượng</th> <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $p) { ?>
                    <tr>
                        <td>#<?= $p['product_id'] ?></td>
                        
                        <td>
                            <?php if (!empty($p['featured_image_url'])) { ?>
                                <img src="<?= $p['featured_image_url'] ?>" style="width: 60px; height: 60px; object-fit: cover;" class="rounded border shadow-sm">
                            <?php } else { ?>
                                <span class="badge bg-secondary">Chưa có ảnh</span>
                            <?php } ?>
                        </td>

                        <td class="fw-bold text-start">
                            <?= $p['product_name'] ?>
                        </td>

                        <td class="text-danger fw-bold">
                            <?= number_format($p['price']) ?> đ
                        </td>

                        <td>
                            <?php if (isset($p['stock']) && $p['stock'] > 0) { ?>
                                <span class="badge bg-success px-3 py-2 fs-6"><?= $p['stock'] ?></span>
                            <?php } else { ?>
                                <span class="badge bg-danger px-3 py-2">Hết hàng</span>
                            <?php } ?>
                        </td>

                        <td>
                            <a href="index.php?page=admin_edit_product&id=<?= $p['product_id'] ?>" class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil"></i> Sửa
                            </a>
                            <a href="index.php?page=admin_delete_product&id=<?= $p['product_id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này không?')">
                                <i class="bi bi-trash"></i> Xóa
                            </a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<?php require "view/layout/footer.php"; ?>