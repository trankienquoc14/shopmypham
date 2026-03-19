-- phpMyAdmin SQL Dump
-- version 4.9.0.1
-- https://www.phpmyadmin.net/
--
-- Host: sql100.infinityfree.com
-- Generation Time: Mar 18, 2026 at 01:45 AM
-- Server version: 11.4.10-MariaDB
-- PHP Version: 7.2.22

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `if0_41412817_cosmetics_ecommerce`
--

-- --------------------------------------------------------

--
-- Table structure for table `brands`
--

CREATE TABLE `brands` (
  `brand_id` int(11) NOT NULL,
  `brand_name` varchar(150) NOT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `brands`
--

INSERT INTO `brands` (`brand_id`, `brand_name`, `description`) VALUES
(1, 'Innisfree', 'Korean cosmetics brand'),
(2, 'Laneige', 'Premium skincare brand'),
(3, 'Maybelline', 'Makeup brand'),
(4, 'L’Oreal', 'Global beauty brand'),
(5, 'Garnier', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `carts`
--

CREATE TABLE `carts` (
  `cart_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cart_items`
--

CREATE TABLE `cart_items` (
  `cart_item_id` int(11) NOT NULL,
  `cart_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(150) NOT NULL,
  `parent_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`category_id`, `category_name`, `parent_id`) VALUES
(1, 'Skincare', NULL),
(2, 'Makeup', NULL),
(3, 'Son môi', 2),
(4, 'Kem dưỡng da', 1),
(5, 'Sữa rửa mặt', 1);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `total_amount` decimal(12,2) DEFAULT NULL,
  `status` enum('pending','processing','shipping','completed','cancelled') DEFAULT 'pending',
  `shipping_address` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `user_id`, `total_amount`, `status`, `shipping_address`, `created_at`) VALUES
(1, 2, '1100000.00', 'completed', 'Hanoi', '2026-03-14 15:06:23'),
(2, 3, '290000.00', 'processing', 'Da Nang', '2026-03-14 15:06:23'),
(3, 1, '250000.00', 'pending', 'Yên Thành', '2026-03-15 03:58:02'),
(4, 1, '290000.00', 'pending', 'Yên Thành', '2026-03-15 03:58:13'),
(5, 1, '1350000.00', 'pending', 'Yên Thành', '2026-03-15 04:33:29'),
(6, 1, '950000.00', 'pending', 'Yên Thành', '2026-03-15 05:43:53'),
(7, 1, '850000.00', 'pending', 'Yên Thành', '2026-03-15 05:44:00'),
(8, 2, '250000.00', 'pending', 'Yên Thành', '2026-03-15 23:47:42'),
(26, 5, '850000.00', 'pending', 'ẽdwds', '2026-03-17 08:09:38'),
(27, 5, '950000.00', 'pending', 'ffd', '2026-03-17 08:17:51'),
(28, 5, '950000.00', 'pending', 'ffd', '2026-03-17 08:26:29'),
(29, 5, '290000.00', 'pending', 'dewd', '2026-03-17 08:30:09'),
(30, 5, '850000.00', 'pending', 'TPHCM', '2026-03-17 08:43:54'),
(31, 5, '1700000.00', 'pending', 'éh', '2026-03-17 08:45:11'),
(32, 5, '850000.00', 'pending', 'Thị xã Kiến Tường', '2026-03-17 08:48:26'),
(33, 5, '850000.00', 'pending', 'edw', '2026-03-17 08:48:56'),
(34, 5, '850000.00', 'pending', 'fsdf', '2026-03-17 08:49:26'),
(35, 5, '1700000.00', 'pending', 'rfs', '2026-03-17 08:52:17'),
(36, 5, '1700000.00', 'pending', 'dfs', '2026-03-17 08:52:47'),
(37, 5, '250000.00', 'pending', 'rèegg', '2026-03-17 08:53:19'),
(38, 5, '250000.00', 'pending', 'trre', '2026-03-17 09:08:27'),
(39, 5, '950000.00', 'pending', 'TPHCM', '2026-03-17 11:17:02'),
(40, 5, '950000.00', 'pending', 'TPHCM', '2026-03-17 11:28:27'),
(41, 5, '950000.00', 'pending', 'TPHCM', '2026-03-17 11:29:07'),
(42, 5, '950000.00', 'pending', 'TPHCM', '2026-03-17 11:31:19'),
(43, 5, '950000.00', 'pending', 'TPHCM', '2026-03-17 11:39:14'),
(44, 5, '950000.00', 'pending', 'TPHCM', '2026-03-17 11:43:32'),
(45, 5, '950000.00', 'pending', 'TPHCM', '2026-03-17 11:48:30'),
(46, 5, '950000.00', 'pending', 'TPHCM', '2026-03-17 11:54:07'),
(47, 5, '950000.00', 'pending', 'TPHCM', '2026-03-17 12:06:16'),
(48, 5, '250000.00', 'pending', 'HÀ NỘi', '2026-03-17 12:18:40'),
(49, 5, '950000.00', 'pending', 'TÂY NINH', '2026-03-17 12:19:26'),
(50, 5, '950000.00', 'pending', 'TÂY NINH', '2026-03-17 12:20:52'),
(51, 2, '290000.00', 'completed', 'Yên Thành', '2026-03-17 13:36:36'),
(52, 2, '250000.00', 'completed', 'Yên Thành', '2026-03-17 13:37:13'),
(53, 5, '1100000.00', 'pending', 'Tphcm', '2026-03-17 23:20:30'),
(54, 5, '1100000.00', 'pending', 'Tphcm', '2026-03-17 23:20:55'),
(55, 1, '250000.00', 'pending', 'Can Tho', '2026-03-18 02:07:02');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `order_item_id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`order_item_id`, `order_id`, `product_id`, `quantity`, `price`) VALUES
(1, 1, 1, 2, '250000.00'),
(2, 1, 3, 1, '320000.00'),
(3, 2, 4, 1, '290000.00'),
(4, 3, NULL, NULL, '250000.00'),
(5, 4, NULL, NULL, '290000.00'),
(6, 5, NULL, NULL, '250000.00'),
(7, 5, NULL, NULL, '850000.00'),
(8, 6, 5, 1, '950000.00'),
(9, 7, 2, 1, '850000.00'),
(10, 8, 1, 1, '250000.00'),
(30, 26, 2, 1, '850000.00'),
(31, 27, 5, 1, '950000.00'),
(32, 28, 5, 1, '950000.00'),
(33, 29, 4, 1, '290000.00'),
(34, 30, 2, 1, '850000.00'),
(35, 31, 2, 2, '850000.00'),
(36, 32, 2, 1, '850000.00'),
(37, 33, 2, 1, '850000.00'),
(38, 34, 2, 1, '850000.00'),
(39, 35, 2, 2, '850000.00'),
(40, 36, 2, 2, '850000.00'),
(41, 37, 1, 1, '250000.00'),
(42, 38, 1, 1, '250000.00'),
(43, 39, 5, 1, '950000.00'),
(44, 40, 5, 1, '950000.00'),
(45, 41, 5, 1, '950000.00'),
(46, 42, 5, 1, '950000.00'),
(47, 43, 5, 1, '950000.00'),
(48, 44, 5, 1, '950000.00'),
(49, 45, 5, 1, '950000.00'),
(50, 46, 5, 1, '950000.00'),
(51, 47, 5, 1, '950000.00'),
(52, 48, 8, 1, '250000.00'),
(53, 49, 5, 1, '950000.00'),
(54, 50, 5, 1, '950000.00'),
(55, 51, 4, 1, '290000.00'),
(56, 52, 1, 1, '250000.00'),
(57, 53, 2, 1, '850000.00'),
(58, 53, 8, 1, '250000.00'),
(59, 54, 2, 1, '850000.00'),
(60, 54, 8, 1, '250000.00'),
(61, 55, 1, 1, '250000.00');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `payment_id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `payment_method` enum('cod','momo','vnpay','paypal','stripe') DEFAULT NULL,
  `payment_status` enum('pending','paid','failed') DEFAULT 'pending',
  `transaction_code` varchar(255) DEFAULT NULL,
  `paid_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`payment_id`, `order_id`, `payment_method`, `payment_status`, `transaction_code`, `paid_at`) VALUES
(1, 1, 'cod', 'paid', 'TXN123456', NULL),
(2, 2, 'cod', 'pending', 'TXN123457', NULL),
(3, 30, 'cod', 'pending', NULL, NULL),
(6, 33, 'cod', 'pending', NULL, NULL),
(7, 34, '', 'paid', 'MOCK3420260317095137', '2026-03-17 08:51:37'),
(12, 39, 'vnpay', 'pending', NULL, NULL),
(13, 40, 'vnpay', 'pending', NULL, NULL),
(14, 41, 'vnpay', 'pending', NULL, NULL),
(15, 42, 'vnpay', 'pending', NULL, NULL),
(16, 43, 'vnpay', 'pending', NULL, NULL),
(17, 44, 'vnpay', 'pending', NULL, NULL),
(18, 45, 'vnpay', 'pending', NULL, NULL),
(19, 46, 'vnpay', 'pending', NULL, NULL),
(20, 47, 'vnpay', 'paid', '15454821', '2026-03-17 12:08:07'),
(21, 48, 'cod', 'pending', NULL, NULL),
(22, 49, 'vnpay', 'pending', NULL, NULL),
(23, 50, 'vnpay', 'paid', '15454833', '2026-03-17 12:22:37'),
(24, 51, '', 'paid', 'MOCK5120260317093652', '2026-03-17 13:36:53'),
(25, 52, 'vnpay', 'pending', NULL, NULL),
(26, 53, 'vnpay', 'pending', NULL, NULL),
(27, 54, 'vnpay', 'paid', '15455250', '2026-03-17 23:25:34'),
(28, 55, 'vnpay', 'pending', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `posts`
--

CREATE TABLE `posts` (
  `post_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text DEFAULT NULL,
  `author_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `posts`
--

INSERT INTO `posts` (`post_id`, `title`, `content`, `author_id`, `created_at`) VALUES
(1, 'Cách chăm sóc da cơ bản', 'Hướng dẫn skincare cơ bản cho người mới bắt đầu...', 1, '2026-03-14 15:06:00'),
(2, 'Top 5 son môi đẹp nhất 2025', 'Danh sách các loại son môi hot nhất...', 1, '2026-03-14 15:06:00'),
(3, 'Routine skincare ban đêm', 'Các bước skincare ban đêm hiệu quả...', 1, '2026-03-14 15:06:00');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `product_id` int(11) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock` int(11) DEFAULT 0,
  `category_id` int(11) DEFAULT NULL,
  `brand_id` int(11) DEFAULT NULL,
  `is_best_seller` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` tinyint(4) DEFAULT 1,
  `featured_image_url` varchar(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`product_id`, `product_name`, `description`, `price`, `stock`, `category_id`, `brand_id`, `is_best_seller`, `created_at`, `status`, `featured_image_url`) VALUES
(1, 'Son Tint Innisfree', 'Son tint dưỡng môi tự nhiên', '250000.00', 50, 3, 1, 1, '2026-03-14 15:05:19', 1, 'img/SonTintInnisfree.png'),
(2, 'Kem dưỡng Laneige Water Bank', 'Kem dưỡng ẩm sâu cho da', '850000.00', 24, 4, 2, 1, '2026-03-14 15:05:19', 1, 'img/waterbank.png'),
(3, 'Sữa rửa mặt Innisfree Green Tea', 'Làm sạch da dịu nhẹ', '320000.00', 60, 5, 1, 0, '2026-03-14 15:05:19', 1, 'img/InnisfreeGreenTea.png'),
(4, 'Son Maybelline SuperStay', 'Son lì lâu trôi', '290000.00', 39, 3, 3, 1, '2026-03-14 15:05:19', 1, 'img/son.png'),
(5, 'Kem dưỡng L’Oreal Revitalift', 'Chống lão hóa da', '950000.00', 18, 4, 4, 0, '2026-03-14 15:05:19', 1, 'img/kemduong.png'),
(6, 'Mặt nạ tái tạo colorkey 10k', 'Sáng da căng bóng', '70000.00', 0, NULL, NULL, 0, '2026-03-16 01:10:12', 1, 'img/mat_na_tai_tao_colorkey_10k.png'),
(7, 'Nước Tẩy Trang Garnier Dành Cho Da Dầu Và Mụn 400ml (Mới)', 'Micellar Cleansing Water For Oily & Acne-Prone Skin New', '200000.00', 30, 1, 5, 0, '2026-03-17 10:03:40', 1, 'img/taytrang.png'),
(8, 'Kem Chống Nắng L\'Oreal X20 ', 'Thoáng Da Mỏng Nhẹ 50ml', '250000.00', 58, 1, 4, 0, '2026-03-17 10:11:52', 1, 'img/chongnang.png');

-- --------------------------------------------------------

--
-- Table structure for table `product_images`
--

CREATE TABLE `product_images` (
  `image_id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `image_url` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_images`
--

INSERT INTO `product_images` (`image_id`, `product_id`, `image_url`) VALUES
(1, 1, 'img/em_duong_da_tay_55k.jpg'),
(2, 2, 'img/mat_na_tai_tao_colorkey_10k.png\r\n'),
(3, 3, 'img/suaruamat1.jpg'),
(4, 4, 'img/son2.jpg'),
(5, 5, 'img/kemduong2.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `review_id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `rating` int(11) DEFAULT NULL
) ;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`review_id`, `product_id`, `user_id`, `rating`, `comment`, `created_at`) VALUES
(1, 1, 2, 5, 'Son rất đẹp và mềm môi', '2026-03-14 15:07:16'),
(2, 2, 3, 4, 'Kem dưỡng tốt', '2026-03-14 15:07:16'),
(3, 3, 2, 5, 'Sữa rửa mặt dịu nhẹ', '2026-03-14 15:07:16');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `role_id` int(11) NOT NULL,
  `role_name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`role_id`, `role_name`) VALUES
(1, 'admin'),
(2, 'customer');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `full_name` varchar(150) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `role_id` int(11) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `email`, `password_hash`, `full_name`, `phone`, `address`, `role_id`, `is_active`, `created_at`) VALUES
(1, 'admin', 'admin@gmail.com', '123456', 'Administrator', '0900000001', 'HCM City', 1, 1, '2026-03-14 15:04:17'),
(2, 'user1', 'user1@gmail.com', '123456', 'Nguyen Van A', '0900000002', 'Hanoi', 2, 1, '2026-03-14 15:04:17'),
(3, 'user2', 'user2@gmail.com', '123456', 'Tran Thi B', '0900000003', 'Da Nang', 2, 1, '2026-03-14 15:04:17'),
(4, 'guest', 'doanthitramyt2004@gmail.com', '12345', 'tdoan', NULL, NULL, 2, 1, '2026-03-14 15:46:41'),
(5, 'thinh', 'thinh@gmail.com', '123', 'nguyen', NULL, NULL, 2, 1, '2026-03-17 00:26:19');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `brands`
--
ALTER TABLE `brands`
  ADD PRIMARY KEY (`brand_id`);

--
-- Indexes for table `carts`
--
ALTER TABLE `carts`
  ADD PRIMARY KEY (`cart_id`),
  ADD UNIQUE KEY `user_id` (`user_id`);

--
-- Indexes for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD PRIMARY KEY (`cart_item_id`),
  ADD KEY `cart_id` (`cart_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`category_id`),
  ADD KEY `parent_id` (`parent_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`order_item_id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`payment_id`),
  ADD KEY `order_id` (`order_id`);

--
-- Indexes for table `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`post_id`),
  ADD KEY `author_id` (`author_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`product_id`),
  ADD KEY `category_id` (`category_id`),
  ADD KEY `brand_id` (`brand_id`);

--
-- Indexes for table `product_images`
--
ALTER TABLE `product_images`
  ADD PRIMARY KEY (`image_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`role_id`),
  ADD UNIQUE KEY `role_name` (`role_name`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `role_id` (`role_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `brands`
--
ALTER TABLE `brands`
  MODIFY `brand_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `carts`
--
ALTER TABLE `carts`
  MODIFY `cart_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `cart_items`
--
ALTER TABLE `cart_items`
  MODIFY `cart_item_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=56;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `order_item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=62;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `payment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `posts`
--
ALTER TABLE `posts`
  MODIFY `post_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `product_images`
--
ALTER TABLE `product_images`
  MODIFY `image_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `review_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `role_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `carts`
--
ALTER TABLE `carts`
  ADD CONSTRAINT `carts_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD CONSTRAINT `cart_items_ibfk_1` FOREIGN KEY (`cart_id`) REFERENCES `carts` (`cart_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`);

--
-- Constraints for table `categories`
--
ALTER TABLE `categories`
  ADD CONSTRAINT `categories_ibfk_1` FOREIGN KEY (`parent_id`) REFERENCES `categories` (`category_id`);

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`);

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`) ON DELETE CASCADE;

--
-- Constraints for table `posts`
--
ALTER TABLE `posts`
  ADD CONSTRAINT `posts_ibfk_1` FOREIGN KEY (`author_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`),
  ADD CONSTRAINT `products_ibfk_2` FOREIGN KEY (`brand_id`) REFERENCES `brands` (`brand_id`);

--
-- Constraints for table `product_images`
--
ALTER TABLE `product_images`
  ADD CONSTRAINT `product_images_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`) ON DELETE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`role_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
