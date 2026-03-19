<?php
$vnp_TmnCode = "VELZ8TJ7"; // Mã website của bạn
$vnp_HashSecret = "1W4Y9CBUXJVGPBG2F6E0XZ3SQPIDQ6EW"; // Chuỗi bí mật
$vnp_Url = "https://sandbox.vnpayment.vn/paymentv2/vpcpay.html";

// Tự động tạo Return URL phù hợp với cả Localhost và Hosting InfinityFree
$protocol = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'];
$path = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
// Loại bỏ dấu gạch chéo thừa ở cuối nếu có
$path = ($path == '/') ? '' : $path; 

$vnp_ReturnUrl = $protocol . "://" . $host . $path . "/index.php?page=vnpay_return";

// Nhận diện chế độ dựa vào URL
$VNPAY_MODE = (strpos($vnp_Url, 'sandbox') !== false) ? "SANDBOX (Test)" : "PRODUCTION (Real)";
?>