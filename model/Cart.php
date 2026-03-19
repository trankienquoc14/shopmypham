<?php

class Cart {

    public static function add($product){
        // $product là một mảng chứa đầy đủ thông tin sản phẩm từ Database
        $id = $product['product_id'];

        if(!isset($_SESSION['cart'])){
            $_SESSION['cart'] = [];
        }

        if(isset($_SESSION['cart'][$id])){
            // Nếu đã có thì chỉ tăng số lượng
            $_SESSION['cart'][$id]['qty']++;
        } else {
            // Nếu chưa có, lưu toàn bộ thông tin cần thiết để hiển thị
            $_SESSION['cart'][$id] = [
                'name'      => $product['product_name'],
                'price'     => $product['price'],
                'image_url' => $product['featured_image_url'], // Đây là chìa khóa để hiện ảnh
                'qty'       => 1
            ];
        }
    }

    public static function update($id, $qty){
        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]['qty'] = $qty;
        }
    }

    public static function remove($id){
        unset($_SESSION['cart'][$id]);
    }

    public static function clear(){
        unset($_SESSION['cart']);
    }
}