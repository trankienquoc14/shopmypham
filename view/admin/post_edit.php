<?php require "view/layout/header.php"; ?>

<div class="row justify-content-center">
    <div class="col-md-9">
        <h2 class="mb-4 text-dark fw-bold">
            <i class="bi bi-pencil-square text-warning"></i> Chỉnh sửa bài viết
        </h2>

        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                
                <form method="POST" action="index.php?page=admin_update_post" enctype="multipart/form-data">
                    
                    <input type="hidden" name="post_id" value="<?= $data['post_id'] ?>">

                    <div class="mb-4">
                        <label class="form-label fw-bold">Tiêu đề bài viết <span class="text-danger">*</span></label>
                        <input type="text" name="title" value="<?= $data['title'] ?>" class="form-control form-control-lg" required>
                    </div>

                    <div class="mb-4 p-3 bg-light rounded border">
                        <label class="form-label fw-bold d-block mb-3">Ảnh bìa bài viết</label>
                        
                        <?php if (!empty($data['image_url'])): ?>
                            <div class="mb-3">
                                <p class="small text-muted mb-2">Ảnh hiện tại:</p>
                                <img src="<?= $data['image_url'] ?>" alt="Thumbnail" class="rounded shadow-sm" style="height: 150px; object-fit: cover;">
                            </div>
                        <?php endif; ?>

                        <input type="file" name="image" class="form-control" accept="image/*">
                        <div class="form-text text-danger">
                            <i class="bi bi-info-circle"></i> Chỉ chọn ảnh nếu bạn muốn thay đổi ảnh bìa.
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Nội dung chi tiết <span class="text-danger">*</span></label>
                        <textarea name="content" class="form-control" rows="15" required><?= $data['content'] ?></textarea>
                    </div>

                    <div class="d-flex gap-3 mt-4">
                        <a href="index.php?page=admin_posts" class="btn btn-outline-secondary w-50 py-2 fw-bold">
                            <i class="bi bi-x-circle"></i> Hủy bỏ
                        </a>
                        <button type="submit" class="btn btn-warning w-50 py-2 fw-bold text-dark">
                            <i class="bi bi-check-all"></i> CẬP NHẬT BÀI VIẾT
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

<?php require "view/layout/footer.php"; ?>