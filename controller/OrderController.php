<?php

require_once "model/Order.php";
require_once "model/OrderItem.php";
require_once "model/Payment.php";
require_once "model/Product.php";

class OrderController {

    public function checkout() {
        if (!isset($_SESSION['user'])) {
            header("Location:index.php?page=login&redirect=checkout");
            exit;
        }
        if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
            echo "Giỏ hàng trống";
            return;
        }
        require_once "view/checkout.php";
    }

    public function placeOrder() {
        if (!isset($_SESSION['user'])) {
            header("Location:index.php?page=login");
            exit;
        }
        if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
            die("Giỏ hàng trống");
        }

        $orderModel = new Order();
        $orderItemModel = new OrderItem();
        $paymentModel = new Payment();

        $user_id = $_SESSION['user']['user_id'];
        $total = $_POST['total'];
        $address = $_POST['address'];
        $payment_method = $_POST['payment_method'] ?? 'cod';

        $order_id = $orderModel->createOrder($user_id, $total, $address);

        foreach ($_SESSION['cart'] as $id => $item) {
            $orderItemModel->addItem($order_id, $id, $item['qty'], $item['price']);
        }

        $paymentModel->create([
            'order_id' => $order_id,
            'payment_method' => $payment_method,
            'payment_status' => 'pending'
        ]);

        $_SESSION['last_order_id'] = $order_id;

        if ($payment_method === "mock") {
            $_SESSION['mock_payment_order_id'] = $order_id;
            header("Location:index.php?page=mock_payment&order_id=" . $order_id . "&amount=" . $total);
            return;
        }

        if ($payment_method === "vnpay") {
            $_SESSION['vnpay_order_id'] = $order_id;
            $this->vnpay($total, $order_id);
            return;
        }

        // Logic cho COD
        if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
            $productModel = new Product();
            foreach ($_SESSION['cart'] as $product_id => $item) {
                $productModel->decreaseStock($product_id, $item['qty'] ?? 1);
            }
        }
        unset($_SESSION['cart']);
        header("Location:index.php?page=order-success");
    }

    private function vnpay($amount, $order_id) {
        date_default_timezone_set('Asia/Ho_Chi_Minh');
        require_once "config/vnpay.php";
        
        $vnp_TxnRef = $order_id . "_" . date('YmdHis');
        $vnp_OrderInfo = "Thanh toan don hang #" . $order_id;
        $vnp_OrderType = "billpayment";
        $vnp_Amount = (int)($amount * 100);
        $vnp_Locale = "vn";
        
        $vnp_IpAddr = $_SERVER['REMOTE_ADDR'];
        if (strpos($vnp_IpAddr, ':') !== false) {
            $vnp_IpAddr = '127.0.0.1';
        }

        $inputData = array(
            "vnp_Version" => "2.1.0",
            "vnp_TmnCode" => $vnp_TmnCode,
            "vnp_Amount" => $vnp_Amount,
            "vnp_Command" => "pay",
            "vnp_CreateDate" => date('YmdHis'),
            "vnp_CurrCode" => "VND",
            "vnp_IpAddr" => $vnp_IpAddr,
            "vnp_Locale" => $vnp_Locale,
            "vnp_OrderInfo" => $vnp_OrderInfo,
            "vnp_OrderType" => $vnp_OrderType,
            "vnp_ReturnUrl" => $vnp_ReturnUrl,
            "vnp_TxnRef" => $vnp_TxnRef
        );

        ksort($inputData);
        $query = "";
        $i = 0;
        $hashdata = "";
        foreach ($inputData as $key => $value) {
            if ($i == 1) {
                $hashdata .= '&' . urlencode($key) . "=" . urlencode($value);
            } else {
                $hashdata .= urlencode($key) . "=" . urlencode($value);
                $i = 1;
            }
            $query .= urlencode($key) . "=" . urlencode($value) . '&';
        }

        $vnp_Url = $vnp_Url . "?" . $query;
        if (isset($vnp_HashSecret)) {
            $vnpSecureHash = hash_hmac('sha512', $hashdata, $vnp_HashSecret);
            $vnp_Url .= 'vnp_SecureHash=' . $vnpSecureHash;
        }

        header('Location: ' . $vnp_Url);
        exit;
    }

    public function vnpayReturn() {
        require_once "config/vnpay.php";

        $vnp_SecureHash = $_GET['vnp_SecureHash'] ?? '';
        $vnp_Params = array();
        foreach ($_GET as $key => $value) {
            if (substr($key, 0, 4) == "vnp_") {
                $vnp_Params[$key] = $value;
            }
        }

        unset($vnp_Params['vnp_SecureHash']);
        ksort($vnp_Params);
        
        $i = 0;
        $hashData = "";
        foreach ($vnp_Params as $key => $value) {
            if ($i == 1) {
                $hashData .= '&' . urlencode($key) . "=" . urlencode($value);
            } else {
                $hashData .= urlencode($key) . "=" . urlencode($value);
                $i = 1;
            }
        }

        $secureHash = hash_hmac('sha512', $hashData, $vnp_HashSecret);

        if ($secureHash === $vnp_SecureHash) {
            if ($_GET['vnp_ResponseCode'] == '00') {
                $order_id_real = explode('_', $_GET['vnp_TxnRef'])[0]; 

                $paymentModel = new Payment();
                $payment = $paymentModel->getByOrderId($order_id_real);
                if ($payment) {
                    $paymentModel->updateStatus($payment['payment_id'], 'paid', $_GET['vnp_TransactionNo']);
                }
                
                $productModel = new Product();
                if (isset($_SESSION['cart'])) {
                    foreach ($_SESSION['cart'] as $p_id => $item) {
                        $productModel->decreaseStock($p_id, $item['qty']);
                    }
                }

                // ✅ FIX: Gán kết quả để trang view nhận diện được VNPAY
                $_SESSION['payment_result'] = [
                    'transaction_id' => $_GET['vnp_TransactionNo']
                ];

                unset($_SESSION['cart']);
                header("Location:index.php?page=order-success");
                exit;
            } else {
                require "view/payment_error.php";
                exit;
            }
        } else {
            die("Lỗi bảo mật: Chữ ký không khớp!");
        }
    }

    public function mockPayment(){
        require "view/mock_payment.php";
    }

    public function mockPaymentProcess(){
        require_once "config/mock_payment.php";
        $order_id = $_POST['order_id'] ?? null;
        $amount = $_POST['amount'] ?? null;

        if(!$order_id || !$amount){
            header("Location:index.php?page=mock_payment&order_id=$order_id&amount=$amount");
            exit;
        }

        $result = processMockPayment($amount, $order_id);

        if($result['status'] === 'success'){
            $paymentModel = new Payment();
            $payment = $paymentModel->getByOrderId($order_id);
            if($payment){
                $paymentModel->updateStatus($payment['payment_id'], 'paid', $result['transaction_id']);
            }

            if(isset($_SESSION['cart'])){
                $productModel = new Product();
                foreach($_SESSION['cart'] as $p_id => $item){
                    $productModel->decreaseStock($p_id, $item['qty']);
                }
                unset($_SESSION['cart']);
            }

            $_SESSION['payment_result'] = $result;
            header("Location:index.php?page=order-success");
            exit;
        } else {
            require "view/payment_error.php";
            exit;
        }
    }
}