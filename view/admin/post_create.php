<?php require "view/layout/header.php"; ?>

<div class="row justify-content-center">
    <div class="col-md-9"> <h2 class="mb-4 text-dark fw-bold">
            <i class="bi bi-pencil-square text-primary"></i> Viết bài mới
        </h2>

        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                
                <form method="POST" action="index.php?page=admin_save_post" enctype="multipart/form-data">

                    <div class="mb-4">
                        <label class="form-label fw-bold">Tiêu đề bài viết <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control form-control-lg" placeholder="Nhập tiêu đề thật hấp dẫn..." required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Ảnh bìa bài viết</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                        <div class="form-text text-muted">
                            <i class="bi bi-image"></i> Ảnh này sẽ hiển thị ở trang danh sách bài viết. Hỗ trợ: JPG, PNG, WEBP.
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Nội dung chi tiết <span class="text-danger">*</span></label>
                        <textarea name="content" class="form-control" rows="15" placeholder="Bạn muốn chia sẻ bí quyết làm đẹp gì hôm nay?" required></textarea>
                    </div>

                    <div class="d-flex gap-3 mt-5">
                        <a href="index.php?page=admin_posts" class="btn btn-light border w-50 py-2 fw-bold text-muted custom-hover-btn">
                            <i class="bi bi-arrow-left"></i> Quay lại danh sách
                        </a>
                        <button type="submit" class="btn btn-primary w-50 py-2 fw-bold custom-hover-btn">
                            <i class="bi bi-send-check"></i> ĐĂNG BÀI VIẾT
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

<style>
    .custom-hover-btn {
        transition: all 0.3s ease;
    }
    .custom-hover-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
</style>

<?php require "view/layout/footer.php"; ?>