<?php

require_once "model/Database.php";
require_once "model/Product.php";

class ProductController {

    public function index(){

        $database = new Database();
        $db = $database->connect();

        $product = new Product($db);

        $products = $product->getAll();

        require "view/products.php";
    }

     public function detail(){

        if(!isset($_GET['id'])){
            die("Product not found");
        }

        $id = $_GET['id'];

        $productModel = new Product();
        $product = $productModel->getById($id);
        
        // ✅ Get product images
        $images = !empty($product) ? $productModel->getAllImages($id) : [];

        // DEBUG thử
        // var_dump($product); die;

        require "view/product_detail.php";
    }

}