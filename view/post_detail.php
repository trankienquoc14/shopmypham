<?php require "view/layout/header.php"; ?>

<div class="container py-5">
    <div class="row">
        <div class="col-lg-8">
            <?php if (!$post): ?>
                <div class="alert alert-danger shadow-sm border-0 py-4 text-center">
                    <i class="bi bi-exclamation-triangle display-4 d-block mb-3"></i>
                    h4 class="fw-bold">Rất tiếc! Không tìm thấy bài viết này.</h4>
                    <a href="index.php?page=posts" class="btn btn-outline-danger mt-3 rounded-pill">Quay lại danh sách</a>
                </div>
            <?php else: ?>

                <article class="bg-white rounded-4 shadow-sm overflow-hidden">
                    <?php if (!empty($post['image_url'])): ?>
                        <div class="post-detail-thumb">
                            <img src="<?= $post['image_url'] ?>" class="w-100" style="max-height: 450px; object-fit: cover;" alt="<?= $post['title'] ?>">
                        </div>
                    <?php endif; ?>

                    <div class="p-4 p-md-5">
                        <nav aria-label="breadcrumb" class="mb-3">
                            <ol class="breadcrumb small">
                                <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none">Trang chủ</a></li>
                                <li class="breadcrumb-item"><a href="index.php?page=posts" class="text-decoration-none">Blog</a></li>
                                <li class="breadcrumb-item active"><?= mb_strimwidth($post['title'], 0, 30, "...") ?></li>
                            </ol>
                        </nav>

                        <h1 class="display-5 fw-bold text-dark mb-4"><?= $post['title'] ?></h1>
                        
                        <div class="d-flex align-items-center mb-5 pb-3 border-bottom">
                            <div class="me-3">
                                <i class="bi bi-person-circle fs-2 text-muted"></i>
                            </div>
                            <div class="small">
                                <div class="fw-bold">Ban biên tập MyPhamShop</div>
                                <div class="text-muted">
                                    <i class="bi bi-calendar3 me-1"></i> 
                                    Đăng ngày <?= date('d/m/Y', strtotime($post['created_at'])) ?> 
                                    <span class="mx-2">|</span>
                                    <i class="bi bi-clock me-1"></i> 5 phút đọc
                                </div>
                            </div>
                        </div>

                        <div class="post-content lh-lg fs-5 text-secondary" style="text-align: justify;">
                            <?= nl2br($post['content']) ?>
                        </div>

                        <div class="mt-5 pt-4 border-top d-flex justify-content-between align-items-center">
                            <a href="index.php?page=posts" class="btn btn-light rounded-pill px-4">
                                <i class="bi bi-arrow-left me-2"></i> Quay lại Blog
                            </a>
                            <div class="social-share">
                                <span class="small text-muted me-2">Chia sẻ:</span>
                                <a href="#" class="text-primary me-2"><i class="bi bi-facebook fs-5"></i></a>
                                <a href="#" class="text-info"><i class="bi bi-twitter fs-5"></i></a>
                            </div>
                        </div>
                    </div>
                </article>

            <?php endif; ?>
        </div>

        <div class="col-lg-4">
            <div class="sticky-top" style="top: 20px;">
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-3">Tìm kiếm bài viết</h5>
                        <div class="input-group">
                            <input type="text" class="form-control border-end-0" placeholder="Nhập từ khóa...">
                            <button class="btn btn-danger"><i class="bi bi-search"></i></button>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-3">Chủ đề làm đẹp</h5>
                        <ul class="list-unstyled mb-0">
                            <li class="mb-2"><a href="#" class="text-decoration-none text-dark hover-danger">🌿 Chăm sóc da mụn</a></li>
                            <li class="mb-2"><a href="#" class="text-decoration-none text-dark hover-danger">✨ Serum dưỡng trắng</a></li>
                            <li class="mb-2"><a href="#" class="text-decoration-none text-dark hover-danger">💄 Mẹo trang điểm</a></li>
                        </ul>
                    </div>
                </div>

                <div class="card bg-dark text-white rounded-4 border-0 shadow-sm">
                    <div class="card-body p-4 text-center">
                        <h5 class="fw-bold">Bạn cần tư vấn da?</h5>
                        <p class="small opacity-75">Liên hệ ngay với chuyên gia để được soi da miễn phí.</p>
                        <a href="#" class="btn btn-danger w-100 rounded-pill">Chat Zalo ngay</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .hover-danger:hover { color: #dc3545 !important; }
    .post-content p { margin-bottom: 1.5rem; }
    .post-content img { max-width: 100%; border-radius: 15px; margin: 20px 0; }
    .breadcrumb-item + .breadcrumb-item::before { content: "›"; }
</style>

<?php require "view/layout/footer.php"; ?>