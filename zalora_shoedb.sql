-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 27, 2025 at 06:16 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `zalora_shoedb`
--

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `size` varchar(10) DEFAULT NULL,
  `quantity` int(11) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`id`, `user_id`, `product_id`, `size`, `quantity`) VALUES
(55, 2, 8, '7.5', 1);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `order_ref` varchar(8) DEFAULT NULL,
  `status` varchar(20) DEFAULT 'Processing',
  `user_id` int(11) DEFAULT NULL,
  `total_amount` decimal(10,2) DEFAULT NULL,
  `shipping_fee` decimal(10,2) DEFAULT 0.00,
  `payment_method` varchar(50) DEFAULT 'COD',
  `shipping_address` text DEFAULT NULL,
  `order_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `order_ref`, `status`, `user_id`, `total_amount`, `shipping_fee`, `payment_method`, `shipping_address`, `order_date`) VALUES
(18, '82279896', 'Delivered', 2, 200.00, 20.00, 'Cash On Delivery', 'sdgsd, gsdg sdgsd', '2025-11-27 10:09:26'),
(19, '72622975', 'Cancelled', 2, 200.00, 20.00, 'Cash On Delivery', 'sdgsd, gsdg sdgsd', '2025-11-27 10:11:32'),
(20, '95415660', 'Cancelled', 2, 200.00, 20.00, 'Cash On Delivery', 'sdgsd, gsdg sdgsd', '2025-11-27 10:11:55'),
(21, '93062343', 'Cancelled', 2, 200.00, 20.00, 'Cash On Delivery', 'sdgsd, gsdg sdgsd', '2025-11-27 10:12:04'),
(22, '45531636', 'Processing', 3, 350.00, 0.00, 'Cash On Delivery', 'sfasf, fsa asfsaf', '2025-11-27 10:13:01'),
(23, '75131479', 'Processing', 3, 1210.00, 0.00, 'Cash On Delivery', 'sfasf, fsa asfsaf', '2025-11-27 12:18:24'),
(24, '12372838', 'Processing', 3, 350.00, 0.00, 'Cash On Delivery', 'sfasf, fsa asfsaf', '2025-11-27 12:39:02'),
(25, '93228621', 'Cancelled', 2, 510.00, 0.00, 'Cash On Delivery', 'sdgsd, gsdg sdgsd', '2025-11-27 13:24:56'),
(26, '33021619', 'Cancelled', 2, 540.00, 0.00, 'Cash On Delivery', 'sdgsd, gsdg sdgsd', '2025-11-27 13:27:29'),
(27, '31725693', 'Cancelled', 2, 520.00, 0.00, 'Cash On Delivery', 'sdgsd, gsdg sdgsd', '2025-11-27 15:48:47'),
(28, '81416057', 'Delivered', 2, 210.00, 0.00, 'Cash On Delivery', 'sdgsd, gsdg sdgsd', '2025-11-27 16:58:08'),
(29, '45915037', 'Cancelled', 2, 200.00, 90.00, 'Cash On Delivery', 'sdgsd, gsdg sdgsd', '2025-11-27 17:00:21');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `product_name` varchar(100) DEFAULT NULL,
  `product_brand` varchar(50) DEFAULT NULL,
  `product_price` decimal(10,2) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `product_image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_name`, `product_brand`, `product_price`, `quantity`, `product_image`) VALUES
(21, 18, 'Ultraboost 22', 'Adidas', 180.00, 1, 'https://via.placeholder.com/300'),
(22, 19, 'Ultraboost 22', 'Adidas', 180.00, 1, 'https://via.placeholder.com/300'),
(23, 20, 'Ultraboost 22', 'Adidas', 180.00, 1, 'https://via.placeholder.com/300'),
(24, 21, 'Ultraboost 22', 'Adidas', 180.00, 1, 'https://via.placeholder.com/300'),
(25, 22, 'Air Max 97', 'Nike', 170.00, 1, 'https://www.google.com/url?sa=i&url=https%3A%2F%2Fwww.kickscrew.com%2Fproducts%2Fair-max-91-gcel-fb1851-131&psig=AOvVaw3r24--sQ25XZAAdweCFB5Z&ust=1764315866928000&source=images&cd=vfe&opi=89978449&ved=0CBUQjRxqFwoTCOjrq_nqkZEDFQAAAAAdAAAAABAE'),
(26, 22, 'Ultraboost 22', 'Adidas', 180.00, 1, 'https://via.placeholder.com/300'),
(27, 23, 'Ultraboost 22', 'Adidas', 180.00, 1, 'https://via.placeholder.com/300'),
(28, 23, 'Ultraboost 22', 'Adidas', 180.00, 1, 'https://via.placeholder.com/300'),
(29, 23, 'Air Max 97', 'Nike', 170.00, 2, 'images/product-1.jpg'),
(30, 23, 'Air Max 97', 'Nike', 170.00, 1, 'images/product-1.jpg'),
(31, 23, 'Air Max 97', 'Nike', 170.00, 2, 'images/product-1.jpg'),
(32, 24, 'Air Max 97', 'Nike', 170.00, 1, 'images/product-1.jpg'),
(33, 24, 'Ultraboost 22', 'Adidas', 180.00, 1, 'https://via.placeholder.com/300'),
(34, 25, 'Air Max 97', 'Nike', 170.00, 1, 'images/product-1.jpg'),
(35, 25, 'Air Max 97', 'Nike', 170.00, 1, 'images/product-1.jpg'),
(36, 25, 'Air Max 97', 'Nike', 170.00, 1, 'images/product-1.jpg'),
(37, 26, 'Ultraboost 22', 'Adidas', 180.00, 1, 'https://via.placeholder.com/300'),
(38, 26, 'Ultraboost 22', 'Adidas', 180.00, 1, 'https://via.placeholder.com/300'),
(39, 26, 'Ultraboost 22', 'Adidas', 180.00, 1, 'https://via.placeholder.com/300'),
(40, 27, 'Air Max 97', 'Nike', 170.00, 2, 'images/product-1.jpg'),
(41, 27, 'Ultraboost 22', 'Adidas', 180.00, 1, 'https://via.placeholder.com/300'),
(42, 28, 'Court Vapor Lite', 'Nike', 80.00, 1, 'images/product-5.jpg'),
(43, 28, 'Air Max 90 Essential', 'Nike', 130.00, 1, 'images/product-3.jpg'),
(44, 29, 'Air Max Thea Berry', 'Nike', 110.00, 1, 'images/product-7.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `brand` varchar(50) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `category` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `brand`, `price`, `image`, `category`) VALUES
(1, 'Air Max 97', 'Nike', 170.00, 'images/product-1.jpg', 'Men'),
(3, 'Blue Velocity Runner', 'Generic', 85.00, 'images/product-8.jpg', 'Men'),
(4, 'Air Zoom Pegasus 38', 'Nike', 120.00, 'images/product-2.jpg', 'Men'),
(5, 'Air Huarache Red', 'Nike', 115.00, 'images/product-6.jpg', 'Men'),
(6, 'Ignite Orange Knit', 'Puma', 95.00, 'images/product-4.jpg', 'Women'),
(7, 'Court Vapor Lite', 'Nike', 80.00, 'images/product-5.jpg', 'Men'),
(8, 'Air Max Thea Berry', 'Nike', 110.00, 'images/product-7.jpg', 'Women'),
(9, 'Air Max 90 Essential', 'Nike', 130.00, 'images/product-3.jpg', 'Men');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `rating` int(11) NOT NULL,
  `comment` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `user_id`, `product_id`, `rating`, `comment`, `created_at`) VALUES
(16, 2, 1, 5, 'Super comfortable and looks exactly like the picture! Highly recommend.', '2025-11-27 16:57:21'),
(17, 2, 3, 4, 'Great running shoes, but the size runs a little small. Order half a size up.', '2025-11-27 16:57:21'),
(18, 2, 4, 5, 'The red color is vibrant and the quality is top-notch. Love Nike!', '2025-11-27 16:57:21'),
(19, 2, 5, 3, 'Okay quality, but shipping took longer than expected.', '2025-11-27 16:57:21'),
(20, 2, 6, 5, 'Best purchase I made this year. Very durable for tennis.', '2025-11-27 16:57:21'),
(21, 2, 7, 1, 'Bulok erp', '2025-11-27 17:02:51');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `city` varchar(50) DEFAULT NULL,
  `zip` varchar(20) DEFAULT NULL,
  `birthdate` date DEFAULT NULL,
  `gender` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `address`, `city`, `zip`, `birthdate`, `gender`) VALUES
(2, 'Lance', 'J@gmail.com', '$2y$10$SJMTa3hcneLE3phaCsTDVeymCEwmK07WByT9RRDjDaVmmrDLlXLcq', 'sdgsd', 'gsdg', 'sdgsd', NULL, NULL),
(3, 'Maski', 'N@gmail.com', '$2y$10$lifi4cZ4GF9vZjCZRbVWleS2FIX3o2H4Bnhx04QfZ/mOdmt2IWY5G', 'sfasf', 'fsa', 'asfsaf', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `wishlist`
--

CREATE TABLE `wishlist` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `wishlist`
--

INSERT INTO `wishlist` (`id`, `user_id`, `product_id`) VALUES
(1, 3, 2),
(2, 3, 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `wishlist`
--
ALTER TABLE `wishlist`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=56;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `wishlist`
--
ALTER TABLE `wishlist`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
