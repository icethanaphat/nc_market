-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 03, 2026 at 04:17 AM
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
-- Database: `nc_market`
--

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` int(11) NOT NULL,
  `category` varchar(50) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `line_id` varchar(100) DEFAULT NULL,
  `ig_username` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('available','sold_out') DEFAULT 'available'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `rating` int(11) NOT NULL,
  `comment` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `product_id`, `user_id`, `rating`, `comment`, `image`, `created_at`) VALUES
(1, 6, 6, 5, 'ดีมากก', NULL, '2026-01-29 09:40:37');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `first_name` varchar(100) DEFAULT NULL,
  `last_name` varchar(100) DEFAULT NULL,
  `grade` varchar(20) DEFAULT NULL,
  `major` varchar(100) DEFAULT NULL,
  `student_id` varchar(11) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `profile_image` varchar(255) DEFAULT NULL,
  `card_image` varchar(255) DEFAULT NULL,
  `role` enum('user','admin') DEFAULT 'user',
  `status` enum('active','banned') DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `first_name`, `last_name`, `grade`, `major`, `student_id`, `password`, `created_at`, `profile_image`, `card_image`, `role`, `status`) VALUES
(3, 'บีบี', 'ดีดี', 'ปวช.1', 'คอมธุ', '11111111111', '$2y$10$f1Elk.cq8WPrL2e6DESc/esoPkzGNpB1I3Ej5Ef5ytrVsjx9E3QoO', '2025-12-25 13:56:21', NULL, NULL, 'user', 'active'),
(4, 'อิอิ', 'อุอุ', 'ปวช.2', 'คอมธุ', '11111111112', '$2y$10$3OPX9dcga9OXmOkxWGv/g.ig4PTbwBJPCk.Lu7V71qY6eFBgnARRK', '2025-12-25 14:54:00', 'uploads/users/profile_1766674440_3866.jpg', NULL, 'user', 'active'),
(6, 'สมชาย', 'แย้มสรวล', 'ปวช.2', 'คอมธุ', '11111111113', '$2y$10$yomlT9Dsa6xhlOOX5FGHzenY3Ng4AmCwu.jL7jRWKxjCU2.1p/5KS', '2025-12-25 15:11:54', 'uploads/users/profile_1766675514_4894.jpg', NULL, 'admin', 'active'),
(7, 'ออออ', 'ออ', 'ปวช.1', 'คอมธุ', '11111111114', '$2y$10$tDtzDOoC9K1NkFJa2HSh0ufGq1nATr/2xGWe4T2.fNfe23eBQROZu', '2025-12-29 15:01:26', 'uploads/profile/profile_1767020486_4835.png', 'uploads/card/card_1767020486_6894.png', 'user', 'active'),
(8, '00', 'แสส', 'ปวช.1', 'คอมธุ', '11111111118', '$2y$10$ycCphLrnvJ8pWfqplDM0N.VSLt/FdkKFppjiIB8Idk4UwwwVa/Nea', '2026-01-29 08:53:36', 'uploads/profile/profile_1769676816_2822.jpg', 'uploads/card/card_1769676816_5338.png', 'user', 'active');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_review` (`product_id`,`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `student_id` (`student_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
