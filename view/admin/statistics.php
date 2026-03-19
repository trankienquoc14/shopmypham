<?php require "view/layout/header.php"; ?>

<h2 class="mb-4">
<i class="bi bi-graph-up"></i> Thống kê bán hàng
</h2>

<!-- ===== TỔNG QUAN ===== -->
<div class="row g-4 mb-5">

<div class="col-md-3">
<div class="card shadow border-0">
<div class="card-body text-center">
<i class="bi bi-box-seam fs-1 text-primary"></i>
<h6 class="mt-2">Tổng đơn hàng</h6>
<h3 class="fw-bold"><?= $stats['total_orders'] ?? 0 ?></h3>
</div>
</div>
</div>

<div class="col-md-3">
<div class="card shadow border-0">
<div class="card-body text-center">
<i class="bi bi-cash-stack fs-1 text-success"></i>
<h6 class="mt-2">Tổng doanh thu</h6>
<h3 class="fw-bold text-success"><?= number_format($stats['total_revenue'] ?? 0) ?> đ</h3>
</div>
</div>
</div>

<div class="col-md-3">
<div class="card shadow border-0">
<div class="card-body text-center">
<i class="bi bi-graph-up fs-1 text-info"></i>
<h6 class="mt-2">Giá trị TB</h6>
<h3 class="fw-bold text-info"><?= number_format($stats['avg_order_value'] ?? 0) ?> đ</h3>
</div>
</div>
</div>

</div>

<!-- ===== DOANH THU THEO THÁNG ===== -->
<h3 class="mt-5 mb-3">Doanh thu theo tháng</h3>

<div class="card shadow">
<div class="card-body">

<table class="table table-striped align-middle">

<thead class="table-dark">
<tr>
<th>Tháng</th>
<th>Số đơn</th>
<th>Doanh thu</th>
</tr>
</thead>

<tbody>

<?php foreach($monthly_stats as $m): ?>

<tr>
<td class="fw-bold"><?= $m['month'] ?></td>
<td><?= $m['orders'] ?? 0 ?></td>
<td class="text-success fw-bold"><?= number_format($m['revenue'] ?? 0) ?> đ</td>
</tr>

<?php endforeach; ?>

</tbody>

</table>

</div>
</div>

<!-- ===== SẢN PHẨM BÁN CHẠY ===== -->
<h3 class="mt-5 mb-3">Top 10 sản phẩm bán chạy</h3>

<div class="card shadow">
<div class="card-body">

<table class="table table-striped align-middle">

<thead class="table-dark">
<tr>
<th>Sản phẩm</th>
<th>Số lượng bán</th>
<th>Doanh thu</th>
</tr>
</thead>

<tbody>

<?php foreach($top_products as $p): ?>

<tr>
<td><?= $p['product_name'] ?></td>
<td class="text-center"><span class="badge bg-info"><?= $p['total_sold'] ?></span></td>
<td class="text-success fw-bold"><?= number_format($p['revenue'] ?? 0) ?> đ</td>
</tr>

<?php endforeach; ?>

</tbody>

</table>

</div>
</div>

<?php require "view/layout/footer.php"; ?>
