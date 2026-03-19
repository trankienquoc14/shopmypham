<?php require "view/layout/header.php"; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0 text-dark fw-bold">
        <i class="bi bi-journal-text text-danger me-2"></i> Quản lý bài viết
    </h2>
</div>

<?php if (isset($_GET['msg']) && $_GET['msg'] == "deleted") { ?>
    <div class="alert alert-success shadow-sm">
        <i class="bi bi-check-circle"></i> Xóa bài viết thành công!
    </div>
<?php } ?>

<div class="mb-3">
    <a href="index.php?page=admin_create_post" class="btn btn-primary fw-bold shadow-sm">
        <i class="bi bi-plus-circle me-1"></i> Viết bài mới
    </a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle text-center mb-0">
                <thead class="table-dark">
                    <tr>
                        <th class="py-3">ID</th>
                        <th class="py-3">Ảnh bìa</th>
                        <th class="py-3 text-start">Tiêu đề bài viết</th>
                        <th class="py-3">Ngày đăng</th>
                        <th class="py-3">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($posts) && is_array($posts)) { ?>
                        <?php foreach ($posts as $p) { ?>
                            <tr>
                                <td class="fw-bold text-muted">#<?= $p['post_id'] ?></td>
                                
                                <td>
                                    <?php if (!empty($p['image_url'])) { ?>
                                        <img src="<?= $p['image_url'] ?>" style="width: 80px; height: 50px; object-fit: cover;" class="rounded border shadow-sm">
                                    <?php } else { ?>
                                        <span class="badge bg-light text-muted border">Không có ảnh</span>
                                    <?php } ?>
                                </td>

                                <td class="text-start fw-bold text-dark">
                                    <?= $p['title'] ?>
                                </td>

                                <td class="text-muted">
                                    <?php 
                                        // Kiểm tra xem có cột created_at không, nếu không lấy ngày hiện tại tạm
                                        $date = isset($p['created_at']) ? $p['created_at'] : 'now'; 
                                        echo date('d/m/Y', strtotime($date)); 
                                    ?>
                                </td>

                                <td>
                                    <a href="index.php?page=admin_edit_post&id=<?= $p['post_id'] ?>" class="btn btn-warning btn-sm me-1 shadow-sm">
                                        <i class="bi bi-pencil"></i> Sửa
                                    </a>
                                    <a href="index.php?page=admin_delete_post&id=<?= $p['post_id'] ?>" class="btn btn-danger btn-sm shadow-sm" onclick="return confirm('Bạn có chắc chắn muốn xóa bài viết này không?')">
                                        <i class="bi bi-trash"></i> Xóa
                                    </a>
                                </td>
                            </tr>
                        <?php } ?>
                    <?php } else { ?>
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="bi bi-journal-x display-4 d-block mb-3 opacity-50"></i>
                                Chưa có bài viết nào. Hãy bấm "Viết bài mới" để bắt đầu!
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require "view/layout/footer.php"; ?>