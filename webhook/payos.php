<?php

/**
 * ============================================================================
 * PAYOS WEBHOOK HANDLER
 * ============================================================================
 * 
 * Endpoint để PayOS gửi thông báo thanh toán
 * URL: https://yoursite.com/webhook/payos.php
 * 
 * ============================================================================
 */

require_once dirname(__DIR__) . '/config/payos.php';
require_once dirname(__DIR__) . '/model/Order.php';

// 🔐 Verify webhook signature
function verifyPayOSSignature($data, $signature){
    
    $signatureData = "";
    if(isset($data['orderCode'])){
        $signatureData .= $data['orderCode'];
    }
    if(isset($data['amount'])){
        $signatureData .= "|" . $data['amount'];
    }
    if(isset($data['description'])){
        $signatureData .= "|" . $data['description'];
    }
    if(isset($data['accountNumber'])){
        $signatureData .= "|" . $data['accountNumber'];
    }
    if(isset($data['referenceCode'])){
        $signatureData .= "|" . $data['referenceCode'];
    }
    if(isset($data['transactionDateTime'])){
        $signatureData .= "|" . $data['transactionDateTime'];
    }
    
    $expectedSignature = hash_hmac('sha256', $signatureData, PAYOS_CHECKSUM_KEY);
    
    return hash_equals($expectedSignature, $signature);
}

// ✅ Process webhook
try {

    // 1️⃣ Get webhook data
    $payload = file_get_contents('php://input');
    $data = json_decode($payload, true);
    
    // 2️⃣ Log webhook
    error_log("PayOS Webhook Received: " . json_encode($data));
    
    // 3️⃣ Verify signature
    $signature = $_SERVER['HTTP_X_PAYOS_SIGNATURE'] ?? '';
    
    if(!verifyPayOSSignature($data, $signature)){
        error_log("PayOS Webhook Signature Invalid!");
        http_response_code(401);
        echo json_encode(['error' => 'Invalid signature']);
        exit;
    }
    
    // 4️⃣ Extract order ID from orderCode
    // orderCode format: {$order_id}{time()}
    // We'll search by checking orders
    $orderCode = $data['orderCode'] ?? '';
    
    // Look for matching order
    $orderModel = new Order();
    
    // For now, we'll log and mark as processed
    // In production, you may need to implement order search by payment reference
    
    error_log("PayOS payment processed: $orderCode");
    
    // 5️⃣ Return success
    http_response_code(200);
    echo json_encode([
        'code' => 'OK',
        'message' => 'Received'
    ]);
    
} catch (Exception $e) {
    
    error_log("PayOS Webhook Error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
    
}

?>
