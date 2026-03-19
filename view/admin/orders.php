<?php require "view/layout/header.php"; ?>

<h2 class="mb-4">
<i class="bi bi-receipt"></i> Quản lý đơn hàng
</h2>

<div class="card shadow">

<div class="card-body">

<table class="table table-hover align-middle">

<thead class="table-dark">
<tr>
<th>ID</th>
<th>Khách hàng</th>
<th>Tổng tiền</th>
<th>Trạng thái</th>
<th>Action</th>
</tr>
</thead>

<tbody>

<?php foreach($orders as $o): ?>

<tr>

<td class="fw-bold">
#<?= $o['order_id'] ?>
</td>

<td>
<i class="bi bi-person"></i>
<?= $o['full_name'] ?>
</td>

<td class="text-danger fw-bold">
<?= number_format($o['total_amount']) ?> đ
</td>

<td>

<?php if($o['status']=="pending"){ ?>
<span class="badge bg-warning text-dark">Chờ xử lý</span>
<?php } ?>

<?php if($o['status']=="processing"){ ?>
<span class="badge bg-info">Đang xử lý</span>
<?php } ?>

<?php if($o['status']=="completed"){ ?>
<span class="badge bg-success">Hoàn thành</span>
<?php } ?>

</td>

<td>

<a href="index.php?page=admin_order_detail&id=<?= $o['order_id'] ?>"
class="btn btn-primary btn-sm">
Chi tiết
</a>

</td>

</tr>

<?php endforeach; ?>

</tbody>

</table>

</div>
</div>

<?php require "view/layout/footer.php"; ?>