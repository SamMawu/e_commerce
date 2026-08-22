-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 21, 2026 at 10:45 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `e_commerce`
--

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `sender_id` int(11) NOT NULL,
  `receiver_id` int(11) NOT NULL,
  `message_text` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `status` enum('pending','sold_out') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `total_amount`, `status`, `created_at`) VALUES
(1, 1, 200.00, 'sold_out', '2026-03-20 02:53:47'),
(2, 1, 200.00, 'sold_out', '2026-03-20 02:54:25'),
(3, 1, 70.00, 'sold_out', '2026-03-20 03:02:24'),
(4, 3, 85.00, 'sold_out', '2026-03-20 03:36:40'),
(5, 1, 3500.00, 'sold_out', '2026-03-20 08:39:30'),
(6, 2, 450.00, 'sold_out', '2026-03-20 09:07:33'),
(7, 2, 700.00, 'pending', '2026-03-20 09:55:37'),
(8, 3, 900.00, 'pending', '2026-03-20 09:57:30'),
(9, 2, 14000.00, 'pending', '2026-03-20 09:58:44'),
(10, 2, 1200.00, 'pending', '2026-03-20 10:01:47'),
(11, 2, 800.00, 'pending', '2026-05-05 11:37:38'),
(12, 3, 400.00, 'pending', '2026-05-05 11:39:12'),
(13, 2, 25.00, 'pending', '2026-05-05 11:40:28'),
(14, 2, 30.00, 'pending', '2026-05-05 11:41:05'),
(15, 6, 60.00, 'pending', '2026-05-13 22:39:28'),
(16, 7, 1200.00, 'pending', '2026-07-16 11:58:02'),
(17, 8, 700.00, 'pending', '2026-07-16 12:00:14'),
(18, 7, 3800.00, 'pending', '2026-07-16 12:01:21'),
(19, 10, 1000.00, 'pending', '2026-07-17 13:47:39'),
(20, 9, 1000.00, 'pending', '2026-07-17 13:50:42');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `price`) VALUES
(1, 1, 1, 1, 200.00),
(2, 2, 1, 1, 200.00),
(3, 3, 2, 1, 70.00),
(4, 4, 9, 1, 85.00),
(5, 5, 4, 1, 3500.00),
(6, 6, 6, 1, 450.00),
(7, 7, 5, 1, 700.00),
(8, 8, 6, 2, 450.00),
(9, 9, 4, 4, 3500.00),
(10, 10, 7, 1, 1200.00),
(11, 11, 41, 1, 800.00),
(12, 12, 25, 1, 400.00),
(13, 13, 21, 1, 25.00),
(14, 14, 12, 1, 30.00),
(15, 15, 38, 1, 60.00),
(16, 16, 37, 1, 1200.00),
(17, 17, 31, 1, 700.00),
(18, 18, 23, 1, 3800.00),
(19, 19, 34, 1, 1000.00),
(20, 20, 34, 1, 1000.00);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `category` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock` int(11) DEFAULT 0,
  `image` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('available','removed') DEFAULT 'available'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `category`, `description`, `price`, `stock`, `image`, `created_at`, `status`) VALUES
(1, 'Nike Shoe', '', 'Curvy bottom for runners', 200.00, 28, 'uploads/1773973082_Nike’s Joyride Collection Is Designed to Make Your Running Routine Easier Than Ever.jpg', '2026-03-20 02:18:02', 'removed'),
(2, 'Jersey', '', 'A white AC Milan', 70.00, 33, 'uploads/1773975729_download (2).jpg', '2026-03-20 03:02:09', 'removed'),
(3, 'Necklace', '', 'Jewelry', 150.00, 50, 'uploads/1773976022_Inspiration Image from TheFabulousJewelry.jpg', '2026-03-20 03:07:02', 'removed'),
(4, 'Iphone', '', 'Electronics', 3500.00, 1995, 'uploads/1773976102_10 amazing Apple iPhone hacks you might not be aware of.jpg', '2026-03-20 03:08:22', 'removed'),
(5, 'Headphones', '', 'Electronics', 700.00, 549, 'uploads/1773976201_MOVSSOU E7 Active Noise Cancelling Headphones Bluetooth Headphones Wireless Headphones Over Ear with Microphone Deep Bass, Comfortable Protein Earpads, 30 Hours Playtime for Travel_Work, Black.jpg', '2026-03-20 03:10:01', 'removed'),
(6, 'Wine', '', 'Beverage', 450.00, 414, 'uploads/1773976340_46 Best Cheap Red Wines Under $20.jpg', '2026-03-20 03:12:20', 'removed'),
(7, 'Dior Outfit', '', 'Outfit', 1200.00, 29, 'uploads/1773976446_outfit.jpg', '2026-03-20 03:14:06', 'removed'),
(8, 'Catholic Necklace', '', 'Jewelry', 200.00, 80, 'uploads/1773976567_Men’s Necklaces   Send a DM to buy yours now by….jpg', '2026-03-20 03:16:07', 'removed'),
(9, 'RM Jersey', '', 'Jersey', 85.00, 249, 'uploads/1773976648_download (1).jpg', '2026-03-20 03:17:28', 'removed'),
(10, 'Comic Book', 'Books', 'Comedy', 200.00, 20, 'uploads/1777977378_0a2dac54926a3a84ed74e06719736836.jpg', '2026-05-05 10:36:18', 'available'),
(11, 'Iphone', 'Phones', 'Iphone 11', 4500.00, 85, 'uploads/1777977457_0b70d3068c730905fd9811f4dfb6efe4.jpg', '2026-05-05 10:37:37', 'available'),
(12, 'Body Spray', 'Beauty Products', 'Yellow spray', 30.00, 63, 'uploads/1777977543_0bacffba5bbc39546bce20b56568bd95.jpg', '2026-05-05 10:39:03', 'available'),
(13, 'Suit', 'Fashion', 'Brown men\'s suit', 850.00, 45, 'uploads/1777977622_1b0fa16f3aca3bec8740bb42e8266c02.jpg', '2026-05-05 10:40:22', 'available'),
(14, 'Lotion', 'Beauty Products', 'Body Lotion', 80.00, 90, 'uploads/1777977669_1cce7eac7d4654204287c3ba5327cfed.jpg', '2026-05-05 10:41:09', 'available'),
(15, 'JBL', 'Home Appliances', 'Music player', 450.00, 103, 'uploads/1777977710_1fa4480560df44ee89736d4223ed5552.jpg', '2026-05-05 10:41:50', 'available'),
(16, 'Nokia Android', 'Phones', 'Nokia', 3200.00, 60, 'uploads/1777977792_03b2cc7037e33280d433f2d7061b503b.jpg', '2026-05-05 10:43:12', 'available'),
(17, 'Washing Machine', 'Home Appliances', 'electronic washer', 1800.00, 20, 'uploads/1777977844_3db779948a2086ac0721007c31171461.jpg', '2026-05-05 10:44:04', 'available'),
(18, 'Learner\'s book', 'Books', 'Exercise books', 15.00, 2000, 'uploads/1777977907_3ff119c7ae7f811609794c2d64969e46.jpg', '2026-05-05 10:45:07', 'available'),
(19, 'Spray', 'Beauty Products', 'Spray', 130.00, 100, 'uploads/1777977957_4aa4a1879bdff0ebdf280cad3af2a45d.jpg', '2026-05-05 10:45:57', 'available'),
(20, 'Lip gloss', 'Beauty Products', 'Lips stick', 20.00, 400, 'uploads/1777978118_5bb9a0805d2aa32b466277ae2ee29e61.jpg', '2026-05-05 10:48:38', 'available'),
(21, 'Vaseline', 'Beauty Products', 'Body cream. No scent', 25.00, 799, 'uploads/1777978169_5f9d6ed87c38195a32328779beef3f87.jpg', '2026-05-05 10:49:29', 'available'),
(22, 'Gloves', 'Sports', 'Keeper\'s gloves', 300.00, 150, 'uploads/1777978214_6c861c5fa3f932542688b7029ef6abc3.jpg', '2026-05-05 10:50:14', 'available'),
(23, 'DELL Desktop', 'Computers', 'Office computer', 3800.00, 74, 'uploads/1777978295_7cf85cadeffe83046f4caa5fce4aa0f8.jpg', '2026-05-05 10:51:35', 'available'),
(24, 'Book Club', 'Books', 'Reading book', 120.00, 70, 'uploads/1777978348_7f5ef9c3f7d847ab9f8f1cadf951e9d0.jpg', '2026-05-05 10:52:28', 'available'),
(25, 'World Cup 2026', 'Sports', 'football', 400.00, 249, 'uploads/1777978400_08dcd6ad97da0122ecb3c30c692c1b84.jpg', '2026-05-05 10:53:20', 'available'),
(26, 'Home apliances', 'Home Appliances', 'Home apliance', 600.00, 10, 'uploads/1777978479_9c9c9af5b47d23db3ee71fbc32575dd3.jpg', '2026-05-05 10:54:39', 'available'),
(27, 'Goggles', 'Accessories', 'Eye Glasses', 650.00, 200, 'uploads/1777978528_9d5c76693af76c460af325216e896ec1.jpg', '2026-05-05 10:55:28', 'available'),
(28, 'Samsung Ultra', 'Phones', 'Samsung', 4000.00, 300, 'uploads/1777978573_19c37020d425ab9e4923705d5caa759f.jpg', '2026-05-05 10:56:13', 'available'),
(29, 'Cooker', 'Home Appliances', 'Electric cooker', 200.00, 310, 'uploads/1777979055_030b9937ba43df59aa36b92789ce73f1.jpg', '2026-05-05 11:04:15', 'available'),
(30, 'Shoe', 'Shoes', 'Office shoes', 380.00, 30, 'uploads/1777979116_72db647c8fccbf88ef63ee78132a1358.jpg', '2026-05-05 11:05:16', 'available'),
(31, 'Rings', 'Accessories', 'Ring', 700.00, 39, 'uploads/1777979175_88c3c259a57e0b731038a6d639b4d88a.jpg', '2026-05-05 11:06:15', 'available'),
(32, 'Printer', 'Computers', 'Printing machine', 5000.00, 30, 'uploads/1777979245_91c382be2031c07666296ed9e5db4eeb.jpg', '2026-05-05 11:07:25', 'available'),
(33, 'Electric sweeper', 'Home Appliances', 'Sweeper', 480.00, 30, 'uploads/1777979317_92ee20ed5f164dc2be952a12f295cb3b.jpg', '2026-05-05 11:08:37', 'available'),
(34, 'African wear', 'Fashion', 'Me\'s african wear', 1000.00, 48, 'uploads/1777979385_108d4e27b9009140e5951c05d898a173.jpg', '2026-05-05 11:09:45', 'available'),
(35, 'Fryer', 'Home Appliances', 'Electric fryer', 400.00, 45, 'uploads/1777979446_288a74ca157de712c14b0ed6ad22e56b.jpg', '2026-05-05 11:10:46', 'available'),
(36, 'Speakers', 'Home Appliances', 'home theater', 800.00, 70, 'uploads/1777979498_1591f2734496bcf1eb48fbc48deb5993.jpg', '2026-05-05 11:11:38', 'available'),
(37, 'Apple Watch', 'Accessories', 'watch', 1200.00, 499, 'uploads/1777979548_2029d51d3f51b028d6f0d4b7bab3c44d.jpg', '2026-05-05 11:12:28', 'available'),
(38, 'Head cover', 'Fashion', 'Head cover', 60.00, 199, 'uploads/1777979605_2579f9ff7a9744b8eee130ae7a2c7b57.jpg', '2026-05-05 11:13:25', 'available'),
(39, 'Reading book', 'Books', 'Reading book', 55.00, 35, 'uploads/1777979729_7809c76667e9e92da71e031db7ec2525.jpg', '2026-05-05 11:15:29', 'available'),
(40, 'Power Bank', 'Electronics', 'Energy saver', 150.00, 82, 'uploads/1777979788_20690dd093157ed7a3786add6903ade5.jpg', '2026-05-05 11:16:28', 'available'),
(41, 'Men\'s shoe', 'Shoes', 'Office shoes', 800.00, 799, 'uploads/1777979847_48902c6521377a5af74df2cc894f451d.jpg', '2026-05-05 11:17:27', 'available'),
(42, 'Step Master', 'Electronics', 'Step climber', 5000.00, 40, 'uploads/1777979948_319010f29357ed6f00faf8ff612b93c2.jpg', '2026-05-05 11:19:08', 'available');

-- --------------------------------------------------------

--
-- Table structure for table `product_likes`
--

CREATE TABLE `product_likes` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_likes`
--

INSERT INTO `product_likes` (`id`, `user_id`, `product_id`, `created_at`) VALUES
(1, 1, 9, '2026-03-20 04:19:11'),
(3, 3, 1, '2026-03-20 04:21:14'),
(8, 3, 8, '2026-03-20 09:06:33'),
(9, 2, 6, '2026-03-20 09:07:25'),
(10, 2, 5, '2026-03-20 09:07:57'),
(11, 2, 3, '2026-03-20 09:08:12'),
(12, 2, 4, '2026-03-20 09:58:31'),
(13, 2, 7, '2026-03-20 10:01:33'),
(14, 2, 42, '2026-05-05 11:37:22'),
(15, 2, 25, '2026-05-05 11:38:28'),
(16, 3, 41, '2026-05-05 11:39:01'),
(17, 2, 20, '2026-05-05 11:40:40'),
(18, 6, 40, '2026-05-13 22:35:06'),
(19, 6, 36, '2026-05-13 22:36:51'),
(20, 6, 34, '2026-05-13 22:37:51'),
(21, 7, 32, '2026-07-16 12:01:39'),
(22, 10, 34, '2026-07-17 13:47:19'),
(23, 9, 34, '2026-07-17 13:50:24');

-- --------------------------------------------------------

--
-- Table structure for table `product_ratings`
--

CREATE TABLE `product_ratings` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `rating` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_ratings`
--

INSERT INTO `product_ratings` (`id`, `user_id`, `product_id`, `rating`, `created_at`) VALUES
(1, 1, 9, 4, '2026-03-20 04:19:55'),
(2, 3, 8, 4, '2026-03-20 09:06:43'),
(5, 2, 5, 3, '2026-03-20 09:56:08'),
(7, 2, 4, 5, '2026-03-20 09:59:51'),
(8, 2, 7, 5, '2026-03-20 10:01:41'),
(9, 2, 40, 3, '2026-05-05 11:38:08'),
(10, 2, 14, 3, '2026-05-05 11:40:51'),
(11, 6, 36, 4, '2026-05-13 22:36:44'),
(12, 7, 32, 2, '2026-07-16 12:01:47'),
(13, 10, 34, 1, '2026-07-17 13:47:32'),
(14, 9, 34, 1, '2026-07-17 13:50:34');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','user') DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `created_at`) VALUES
(1, 'Mawulorm Elorm', 'www.mawulormelorm675@gmail.com', '$2y$10$JXDCqlehPgerCrz/MDqPA.XW.qRQdHTAwY1CApMtlICB88iRJ90de', 'admin', '2026-03-20 01:27:26'),
(2, 'Nick Wolves', 'www.wolves@gmail.com', '$2y$10$3PoBI2/oDhMe6/m6mqXLfe39xtocJrkqmTk59bV5tOyRkhlSbbO1q', 'user', '2026-03-20 03:34:37'),
(3, 'Jason Greer', 'www.greer@gmail.com', '$2y$10$wzHQaWaHvWqM9tznUKCK..Kz3/oWXTfX0IH.nJYVKtNGZzQL.oCTi', 'user', '2026-03-20 03:36:05'),
(4, 'J', 'www.@j.com', '$2y$10$f.5fjRyLWumkOksX7umzI.3C6pSsPkcg9Dju2L9K5LRcBasN.mVKW', 'user', '2026-05-05 11:42:34'),
(5, 'joel', 'www.joel@gmail.com', '$2y$10$DVyQ/K0iKXCu6BCBdCz/huvM/iAzeWzR70KQw0Ll40.7wTj0sH.6O', 'user', '2026-05-05 11:43:44'),
(6, 'David Moses', 'www.moses@gmail.com', '$2y$10$8MK6ZRdxe8pvJmM6y5sCu.z.d22qHdTtG75mQT2YJ0cWqWkPJUwxK', 'user', '2026-05-13 22:32:53'),
(7, 'Bave Dean', 'bave@gmail.com', '$2y$10$yyyOzUBMzqpHTFJ/0kbY5enU5zpZkKuUaxQOgqt26kp7NzFaB.x5m', 'user', '2026-07-16 11:56:45'),
(8, 'Alice Moore', 'alice@gmail.com', '$2y$10$pF55ztrNMHNSiuCPEGOzDOLHOM1vtfDsEwf0iJv5IbL8uEBUow0um', 'user', '2026-07-16 11:59:00'),
(9, 'Wisdom Golo', 'golowisdom02@gmail.com', '$2y$10$uLK1IPMIXi/U.TqYhYCNfe/IbqxzhCAxWyrOVpJY5PebCUAdqZTHK', 'user', '2026-07-17 12:18:47'),
(10, 'kumah prince', 'kumahprince53@gmail.com', '$2y$10$DSNIFjwqVmmn25eb3y5UPe7.yX69NIvy/e47W1EDKZNhNGVQge6J6', 'user', '2026-07-17 12:21:38'),
(11, 'Demo User 1', 'demo_user1@example.com', 'x', 'user', '2026-08-14 13:57:11'),
(12, 'Demo User B', 'demo_userB@example.com', 'x', 'user', '2026-08-14 13:57:11'),
(13, 'Demo User', 'demo_live@example.com', 'x', 'user', '2026-08-14 14:17:34'),
(14, 'Demo Similar User', 'demo_similar@example.com', 'x', 'user', '2026-08-14 14:31:38');

-- --------------------------------------------------------

--
-- Table structure for table `user_interactions`
--

CREATE TABLE `user_interactions` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `interaction_type` enum('view','click','purchase','like','unlike','rate','remove_rating') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_interactions`
--

INSERT INTO `user_interactions` (`id`, `user_id`, `product_id`, `interaction_type`, `created_at`) VALUES
(1, 1, 1, 'view', '2026-03-20 02:47:57'),
(2, 1, 1, 'view', '2026-03-20 02:53:45'),
(3, 1, 1, 'purchase', '2026-03-20 02:53:47'),
(4, 1, 1, 'purchase', '2026-03-20 02:54:25'),
(5, 1, 2, 'view', '2026-03-20 03:02:22'),
(6, 1, 2, 'purchase', '2026-03-20 03:02:24'),
(7, 1, 4, 'view', '2026-03-20 03:10:27'),
(8, 1, 6, 'view', '2026-03-20 03:17:44'),
(9, 1, 7, 'view', '2026-03-20 03:26:50'),
(10, 1, 7, 'view', '2026-03-20 03:30:36'),
(11, 2, 2, 'view', '2026-03-20 03:35:01'),
(12, 3, 9, 'view', '2026-03-20 03:36:39'),
(13, 3, 9, 'purchase', '2026-03-20 03:36:41'),
(14, 1, 9, 'view', '2026-03-20 04:05:46'),
(15, 1, 9, 'view', '2026-03-20 04:18:56'),
(16, 1, 9, 'view', '2026-03-20 04:19:11'),
(17, 1, 9, 'view', '2026-03-20 04:19:56'),
(18, 3, 8, 'view', '2026-03-20 04:20:31'),
(19, 3, 8, 'view', '2026-03-20 04:20:33'),
(20, 3, 8, 'view', '2026-03-20 04:20:43'),
(21, 3, 1, 'view', '2026-03-20 04:21:11'),
(22, 3, 1, 'view', '2026-03-20 04:21:14'),
(23, 2, 9, 'view', '2026-03-20 04:22:33'),
(24, 2, 1, 'view', '2026-03-20 04:22:41'),
(25, 2, 1, 'view', '2026-03-20 04:22:44'),
(26, 2, 1, 'view', '2026-03-20 04:22:46'),
(27, 2, 1, 'view', '2026-03-20 04:22:57'),
(28, 2, 1, 'view', '2026-03-20 04:41:13'),
(29, 2, 1, 'view', '2026-03-20 04:41:16'),
(30, 2, 1, 'view', '2026-03-20 04:41:32'),
(31, 2, 1, 'view', '2026-03-20 04:41:42'),
(32, 2, 1, 'view', '2026-03-20 04:42:16'),
(33, 2, 1, 'view', '2026-03-20 04:47:19'),
(34, 2, 1, 'view', '2026-03-20 04:47:22'),
(35, 2, 1, 'view', '2026-03-20 04:47:45'),
(36, 2, 1, 'view', '2026-03-20 04:47:51'),
(37, 2, 1, 'view', '2026-03-20 04:47:52'),
(38, 2, 1, 'view', '2026-03-20 04:47:54'),
(39, 2, 1, 'view', '2026-03-20 04:54:36'),
(40, 2, 1, 'view', '2026-03-20 04:54:38'),
(41, 2, 1, 'view', '2026-03-20 04:54:41'),
(42, 2, 1, 'view', '2026-03-20 04:54:48'),
(43, 2, 1, 'view', '2026-03-20 04:54:53'),
(44, 2, 1, 'view', '2026-03-20 05:15:22'),
(45, 2, 1, 'view', '2026-03-20 05:15:24'),
(46, 2, 1, 'view', '2026-03-20 05:15:25'),
(47, 2, 1, 'view', '2026-03-20 05:15:26'),
(48, 2, 1, 'view', '2026-03-20 05:15:27'),
(49, 2, 1, 'view', '2026-03-20 05:15:28'),
(50, 2, 1, 'view', '2026-03-20 05:15:29'),
(51, 2, 1, 'view', '2026-03-20 05:15:30'),
(52, 1, 4, 'view', '2026-03-20 08:38:53'),
(53, 1, 4, 'like', '2026-03-20 08:39:05'),
(54, 1, 4, 'view', '2026-03-20 08:39:05'),
(55, 1, 4, 'unlike', '2026-03-20 08:39:12'),
(56, 1, 4, 'view', '2026-03-20 08:39:12'),
(57, 1, 4, 'purchase', '2026-03-20 08:39:30'),
(58, 3, 8, 'view', '2026-03-20 09:06:26'),
(59, 3, 8, 'unlike', '2026-03-20 09:06:29'),
(60, 3, 8, 'view', '2026-03-20 09:06:29'),
(61, 3, 8, 'like', '2026-03-20 09:06:33'),
(62, 3, 8, 'view', '2026-03-20 09:06:33'),
(63, 3, 8, 'rate', '2026-03-20 09:06:43'),
(64, 3, 8, 'view', '2026-03-20 09:06:43'),
(65, 2, 6, 'view', '2026-03-20 09:07:22'),
(66, 2, 6, 'like', '2026-03-20 09:07:25'),
(67, 2, 6, 'view', '2026-03-20 09:07:25'),
(68, 2, 6, 'purchase', '2026-03-20 09:07:33'),
(69, 2, 5, 'view', '2026-03-20 09:07:54'),
(70, 2, 5, 'like', '2026-03-20 09:07:58'),
(71, 2, 5, 'view', '2026-03-20 09:07:58'),
(72, 2, 6, 'view', '2026-03-20 09:08:05'),
(73, 2, 3, 'view', '2026-03-20 09:08:11'),
(74, 2, 3, 'like', '2026-03-20 09:08:13'),
(75, 2, 3, 'view', '2026-03-20 09:08:13'),
(76, 1, 6, 'view', '2026-03-20 09:36:13'),
(77, 2, 5, 'view', '2026-03-20 09:55:22'),
(78, 2, 5, 'purchase', '2026-03-20 09:55:37'),
(79, 2, 5, 'view', '2026-03-20 09:56:00'),
(80, 2, 5, 'rate', '2026-03-20 09:56:08'),
(81, 2, 5, 'view', '2026-03-20 09:56:08'),
(82, 3, 6, 'view', '2026-03-20 09:57:11'),
(83, 3, 6, 'rate', '2026-03-20 09:57:24'),
(84, 3, 6, 'view', '2026-03-20 09:57:24'),
(85, 3, 6, 'purchase', '2026-03-20 09:57:31'),
(86, 2, 4, 'view', '2026-03-20 09:58:28'),
(87, 2, 4, 'like', '2026-03-20 09:58:31'),
(88, 2, 4, 'view', '2026-03-20 09:58:31'),
(89, 2, 4, 'purchase', '2026-03-20 09:58:44'),
(90, 2, 4, 'view', '2026-03-20 09:59:42'),
(91, 2, 4, 'rate', '2026-03-20 09:59:51'),
(92, 2, 4, 'view', '2026-03-20 09:59:51'),
(93, 3, 6, 'view', '2026-03-20 10:00:30'),
(94, 3, 6, 'remove_rating', '2026-03-20 10:00:42'),
(95, 3, 6, 'view', '2026-03-20 10:00:42'),
(96, 2, 7, 'view', '2026-03-20 10:01:28'),
(97, 2, 7, 'like', '2026-03-20 10:01:33'),
(98, 2, 7, 'view', '2026-03-20 10:01:33'),
(99, 2, 7, 'rate', '2026-03-20 10:01:41'),
(100, 2, 7, 'view', '2026-03-20 10:01:41'),
(101, 2, 7, 'purchase', '2026-03-20 10:01:47'),
(102, 1, 7, 'view', '2026-05-04 20:10:29'),
(103, 1, 16, 'view', '2026-05-05 10:46:24'),
(104, 2, 42, 'view', '2026-05-05 11:37:19'),
(105, 2, 42, 'like', '2026-05-05 11:37:22'),
(106, 2, 42, 'view', '2026-05-05 11:37:22'),
(107, 2, 41, 'view', '2026-05-05 11:37:35'),
(108, 2, 41, 'purchase', '2026-05-05 11:37:38'),
(109, 2, 40, 'view', '2026-05-05 11:38:01'),
(110, 2, 40, 'rate', '2026-05-05 11:38:08'),
(111, 2, 40, 'view', '2026-05-05 11:38:08'),
(112, 2, 25, 'view', '2026-05-05 11:38:26'),
(113, 2, 25, 'like', '2026-05-05 11:38:28'),
(114, 2, 25, 'view', '2026-05-05 11:38:29'),
(115, 3, 41, 'view', '2026-05-05 11:38:59'),
(116, 3, 41, 'like', '2026-05-05 11:39:02'),
(117, 3, 41, 'view', '2026-05-05 11:39:02'),
(118, 3, 25, 'view', '2026-05-05 11:39:09'),
(119, 3, 25, 'purchase', '2026-05-05 11:39:12'),
(120, 3, 39, 'view', '2026-05-05 11:39:25'),
(121, 2, 21, 'view', '2026-05-05 11:40:26'),
(122, 2, 21, 'purchase', '2026-05-05 11:40:29'),
(123, 2, 20, 'view', '2026-05-05 11:40:38'),
(124, 2, 20, 'like', '2026-05-05 11:40:40'),
(125, 2, 20, 'view', '2026-05-05 11:40:40'),
(126, 2, 14, 'view', '2026-05-05 11:40:46'),
(127, 2, 14, 'rate', '2026-05-05 11:40:52'),
(128, 2, 14, 'view', '2026-05-05 11:40:52'),
(129, 2, 12, 'view', '2026-05-05 11:41:02'),
(130, 2, 12, 'purchase', '2026-05-05 11:41:05'),
(131, 3, 19, 'view', '2026-05-05 12:25:47'),
(132, 3, 25, 'view', '2026-05-05 12:26:31'),
(133, 3, 12, 'view', '2026-05-05 12:41:09'),
(134, 3, 14, 'view', '2026-05-05 13:24:35'),
(135, 3, 14, 'view', '2026-05-05 13:31:25'),
(136, 3, 23, 'view', '2026-05-06 08:10:27'),
(137, 6, 40, 'view', '2026-05-13 22:35:00'),
(138, 6, 40, 'like', '2026-05-13 22:35:06'),
(139, 6, 40, 'view', '2026-05-13 22:35:06'),
(140, 6, 40, 'view', '2026-05-13 22:35:16'),
(141, 6, 36, 'view', '2026-05-13 22:36:34'),
(142, 6, 36, 'rate', '2026-05-13 22:36:44'),
(143, 6, 36, 'view', '2026-05-13 22:36:44'),
(144, 6, 36, 'like', '2026-05-13 22:36:51'),
(145, 6, 36, 'view', '2026-05-13 22:36:51'),
(146, 6, 34, 'view', '2026-05-13 22:37:46'),
(147, 6, 34, 'like', '2026-05-13 22:37:51'),
(148, 6, 34, 'view', '2026-05-13 22:37:51'),
(149, 6, 34, 'view', '2026-05-13 22:37:53'),
(150, 6, 38, 'view', '2026-05-13 22:39:20'),
(151, 6, 38, 'purchase', '2026-05-13 22:39:29'),
(152, 6, 14, 'view', '2026-06-19 13:20:29'),
(153, 6, 20, 'view', '2026-06-19 13:34:28'),
(154, 6, 37, 'view', '2026-06-19 13:34:53'),
(155, 6, 23, 'view', '2026-06-19 13:35:07'),
(156, 6, 36, 'view', '2026-06-19 13:35:25'),
(157, 6, 11, 'view', '2026-06-19 13:35:52'),
(158, 6, 16, 'view', '2026-06-19 13:36:03'),
(159, 6, 40, 'view', '2026-06-19 13:36:21'),
(160, 7, 37, 'view', '2026-07-16 11:57:54'),
(161, 7, 37, 'purchase', '2026-07-16 11:58:02'),
(162, 8, 31, 'view', '2026-07-16 12:00:09'),
(163, 8, 31, 'purchase', '2026-07-16 12:00:14'),
(164, 7, 23, 'view', '2026-07-16 12:01:15'),
(165, 7, 23, 'purchase', '2026-07-16 12:01:21'),
(166, 7, 32, 'view', '2026-07-16 12:01:31'),
(167, 7, 32, 'like', '2026-07-16 12:01:39'),
(168, 7, 32, 'view', '2026-07-16 12:01:39'),
(169, 7, 32, 'rate', '2026-07-16 12:01:47'),
(170, 7, 32, 'view', '2026-07-16 12:01:47'),
(171, 10, 34, 'view', '2026-07-17 13:47:11'),
(172, 10, 34, 'like', '2026-07-17 13:47:19'),
(173, 10, 34, 'view', '2026-07-17 13:47:19'),
(174, 10, 34, 'rate', '2026-07-17 13:47:32'),
(175, 10, 34, 'view', '2026-07-17 13:47:32'),
(176, 10, 34, 'purchase', '2026-07-17 13:47:39'),
(177, 9, 34, 'view', '2026-07-17 13:50:17'),
(178, 9, 34, 'like', '2026-07-17 13:50:25'),
(179, 9, 34, 'view', '2026-07-17 13:50:25'),
(180, 9, 34, 'rate', '2026-07-17 13:50:35'),
(181, 9, 34, 'view', '2026-07-17 13:50:35'),
(182, 9, 34, 'purchase', '2026-07-17 13:50:42'),
(183, 11, 20, 'like', '2026-07-25 13:57:11'),
(184, 11, 21, 'purchase', '2026-07-27 13:57:11'),
(185, 12, 20, 'like', '2026-07-30 13:57:11'),
(186, 12, 21, 'purchase', '2026-08-04 13:57:11'),
(187, 11, 23, 'view', '2026-08-12 13:57:11'),
(188, 11, 23, 'purchase', '2026-08-14 13:57:11'),
(189, 13, 20, 'like', '2026-08-14 14:23:44'),
(190, 13, 21, 'rate', '2026-08-14 14:28:41'),
(191, 14, 20, 'like', '2026-08-14 14:31:38'),
(192, 14, 21, 'purchase', '2026-08-14 14:31:43'),
(193, 13, 23, 'view', '2026-08-14 14:41:43'),
(194, 13, 23, 'purchase', '2026-08-14 14:41:46');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sender_id` (`sender_id`),
  ADD KEY `receiver_id` (`receiver_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product_likes`
--
ALTER TABLE `product_likes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_like` (`user_id`,`product_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `product_ratings`
--
ALTER TABLE `product_ratings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_rating` (`user_id`,`product_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `user_interactions`
--
ALTER TABLE `user_interactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `product_id` (`product_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT for table `product_likes`
--
ALTER TABLE `product_likes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `product_ratings`
--
ALTER TABLE `product_ratings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `user_interactions`
--
ALTER TABLE `user_interactions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=195;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `messages_ibfk_1` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `messages_ibfk_2` FOREIGN KEY (`receiver_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`),
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Constraints for table `product_likes`
--
ALTER TABLE `product_likes`
  ADD CONSTRAINT `product_likes_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `product_likes_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Constraints for table `product_ratings`
--
ALTER TABLE `product_ratings`
  ADD CONSTRAINT `product_ratings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `product_ratings_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Constraints for table `user_interactions`
--
ALTER TABLE `user_interactions`
  ADD CONSTRAINT `user_interactions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `user_interactions_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
