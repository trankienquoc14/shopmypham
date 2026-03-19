<?php include "layout/header.php"; ?>

<div class="container py-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold text-uppercase" style="letter-spacing: 2px; color: #333;">
            <i class="bi bi-journal-richtext text-danger"></i> Bí quyết làm đẹp
        </h2>
        <p class="text-muted">Cập nhật những xu hướng và mẹo chăm sóc da mới nhất</p>
        <hr class="mx-auto" style="width: 50px; height: 3px; background-color: #dc3545; border: none;">
    </div>

    <div class="row g-4">
        <?php foreach ($posts as $p) { ?>
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm border-0 post-card">
                    
                    <div class="post-image-container">
                        <a href="index.php?page=post_detail&id=<?= $p['post_id'] ?>">
                            <?php if (!empty($p['image_url'])): ?>
                                <img src="<?= $p['image_url'] ?>" class="card-img-top" alt="<?= $p['title'] ?>">
                            <?php else: ?>
                                <img src="img/default-post.jpg" class="card-img-top" alt="Default Image">
                            <?php endif; ?>
                        </a>
                        <div class="post-date-badge">
                            <?= date('d/m', strtotime($p['created_at'])) ?>
                        </div>
                    </div>

                    <div class="card-body d-flex flex-column p-4">
                        <h5 class="card-title fw-bold mb-3 text-truncate-2">
                            <a href="index.php?page=post_detail&id=<?= $p['post_id'] ?>" class="text-decoration-none text-dark hover-danger">
                                <?= $p['title'] ?>
                            </a>
                        </h5>

                        <p class="card-text text-muted mb-4 text-truncate-3">
                            <?= strip_tags($p['content']) ?>
                        </p>

                        <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                            <small class="text-muted">
                                <i class="bi bi-clock"></i> <?= date('Y', strtotime($p['created_at'])) ?>
                            </small>
                            <a href="index.php?page=post_detail&id=<?= $p['post_id'] ?>" class="btn btn-link text-danger fw-bold p-0 text-decoration-none">
                                Đọc thêm <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>

                </div>
            </div>
        <?php } ?>
    </div>
</div>

<style>
    .post-card {
        transition: all 0.3s ease;
        border-radius: 15px !important;
        overflow: hidden;
    }

    .post-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.1) !important;
    }

    .post-image-container {
        position: relative;
        overflow: hidden;
        height: 220px;
    }

    .post-image-container img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .post-card:hover .post-image-container img {
        transform: scale(1.1);
    }

    /* Badge ngày tháng nằm đè lên ảnh */
    .post-date-badge {
        position: absolute;
        bottom: 15px;
        right: 15px;
        background-color: #dc3545;
        color: white;
        padding: 5px 12px;
        border-radius: 50px;
        font-weight: bold;
        font-size: 0.8rem;
    }

    /* Rút gọn tiêu đề 2 dòng */
    .text-truncate-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        line-height: 1.4;
        height: 2.8em;
    }

    /* Rút gọn nội dung 3 dòng */
    .text-truncate-3 {
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
        font-size: 0.9rem;
    }

    .hover-danger:hover {
        color: #dc3545 !important;
    }
</style>

<?php include "layout/footer.php"; ?>