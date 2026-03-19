<div class="row">

<?php require "view/layout/header.php"; ?>

<?php if(!$product): ?>
    <div class="alert alert-danger">
        Không tìm thấy sản phẩm
    </div>
<?php else: ?>

<!-- LEFT: Product Images -->
<div class="col-md-5">

    <!-- Main Image -->
    <div class="mb-3">
        <?php if(isset($product['featured_image_url']) && !empty($product['featured_image_url'])): ?>
            <img id="mainImage" src="<?= $product['featured_image_url'] ?>" 
                 class="img-fluid rounded border" style="width: 100%; max-height: 400px; object-fit: cover;"
                 alt="<?= $product['product_name'] ?>">
        <?php else: ?>
            <div class="bg-light rounded border d-flex align-items-center justify-content-center" 
                 style="width: 100%; height: 400px;">
                <i class="bi bi-image" style="font-size: 100px; color: #ccc;"></i>
            </div>
        <?php endif; ?>
    </div>

</div>

<!-- RIGHT: Product Details -->
<div class="col-md-7">

    <h3><?= $product['product_name'] ?></h3>

    <h4 class="text-danger">
    <?= number_format($product['price']) ?>đ
    </h4>

    <p><?= $product['description'] ?></p>

    <div class="alert alert-info">
        Kho hàng: <strong><?= $product['stock'] ?? 'N/A' ?></strong>
    </div>

    <form method="POST" action="index.php?page=add-cart">

        <input type="hidden" name="id"
               value="<?= $product['product_id'] ?>">

        <div class="mb-3">
            <label>Số lượng</label>
            <input type="number" name="qty"
                   value="1" min="1" max="<?= $product['stock'] ?? 100 ?>"
                   class="form-control" style="width: 150px;">
        </div>

        <button class="btn btn-success btn-lg">
            <i class="bi bi-cart-plus"></i>
            Thêm vào giỏ
        </button>

    </form>

</div>

<?php endif; ?>

</div>
<?php require "view/layout/footer.php"; ?>
