-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 20, 2026 at 08:02 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bookhub_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `books`
--

CREATE TABLE `books` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `author` varchar(100) DEFAULT NULL,
  `genre` varchar(50) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `cover_image` varchar(255) DEFAULT NULL,
  `stock` int(11) DEFAULT 1,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `category` varchar(100) DEFAULT NULL,
  `is_featured` tinyint(1) DEFAULT 0,
  `old_price` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `books`
--

INSERT INTO `books` (`id`, `title`, `author`, `genre`, `price`, `cover_image`, `stock`, `description`, `created_at`, `category`, `is_featured`, `old_price`) VALUES
(2, 'Peer-e-Kamil', 'Umera Ahmed', 'novel', 500.00, 'img/photo1.jpg', 1, NULL, '2026-03-07 15:19:50', NULL, 0, NULL),
(3, 'Raja Gidh', 'Bano Qudsia', 'Classic Urdu Literature', 900.00, 'img/photo2.jpg', 10, 'Insani fitrat aur khwahishat par mabni aik lajawab novel', '2026-03-07 15:28:40', NULL, 0, NULL),
(4, 'Atomic Habits', 'James Clear', 'Self Help', 1200.00, 'img/photo.jpg', 20, 'Apni aadat ko badalne ka behtareen guide', '2026-03-07 15:31:14', NULL, 0, NULL),
(5, 'Shadows', 'L.M Winters', NULL, 1500.00, 'img/photo5.jpg', 15, 'Whishpers In The Shadows', '2026-03-31 05:12:56', 'Fiction', 0, NULL),
(6, 'Ab-e-Hayyat', 'Aumaira Ahmed', NULL, 2000.00, 'img/1_22bqhKx2-HrkR72oc6jNHA.jpg', 15, 'Nice Book.', '2026-07-05 05:12:56', 'Novel', 0, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `name`, `email`, `message`, `created_at`) VALUES
(1, 'Jalal Shah', 'js9083155@gmail.com', 'Mujhe ye book chaye ', '2026-03-08 03:52:03'),
(2, 'Hina Noor', 'hina@gmail.com', 'Very Nice Book.', '2026-03-31 05:54:39');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `status` varchar(50) DEFAULT 'Pending',
  `order_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `address` text DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `name` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `book_id`, `status`, `order_date`, `address`, `phone`, `name`) VALUES
(1, 1, 2, 'Pending', '2026-03-07 23:55:31', NULL, NULL, NULL),
(2, 1, 2, 'Pending', '2026-03-08 00:03:01', 'Naseerabad, Street No:21', '03125524868', 'Sundas Maqbool'),
(3, 2, 3, 'Pending', '2026-03-08 01:13:11', 'Naseerabad, Street No:22', '9213452345', 'Wania'),
(4, 1, 2, 'Pending', '2026-03-08 04:33:33', 'Naseerabad, Street no:14', '03125524868', 'Jalal Shah'),
(5, 4, 2, 'Pending', '2026-03-08 05:12:35', 'Naseerabad, street no:23', '03124365743', 'Rida'),
(6, 5, 4, 'Pending', '2026-03-30 05:56:15', 'Street No 14, Naseerabad, Rawalpindi', '92134532645', 'Hina'),
(7, 5, 2, 'Delivered', '2026-03-30 07:36:23', 'House No 5, Street No 20, Naseerabad', '03123453421', 'Afsana'),
(8, 5, 2, 'Pending', '2026-03-30 08:10:16', 'Naseerabad, Rawalpindi, Street No 20', '92345564321', 'Mahnoor'),
(9, 5, 3, 'Delivered', '2026-03-30 08:25:59', 'Naseerabad, Rawalpindi, Street No 13', '9213453214', 'Muneeba'),
(10, 8, 5, 'Shipped', '2026-03-31 05:53:29', 'Street No 25, Naseerabad, Rawalpindi', '92 309 9778475', 'Hina Noor'),
(11, 10, 3, 'Pending', '2026-07-02 14:58:45', 'Street no 21, Naseerabad', '03125524868', 'Noor ul ain'),
(12, 5, 4, 'Delivered', '2026-07-03 03:43:44', 'Street No 21, Naseerabad', '03125524868', 'Rida Maqbool'),
(13, 11, 2, 'Pending', '2026-07-03 03:51:15', 'Street No 13, Naseerabad', '03125524868', 'Rida Maqbool'),
(14, 11, 4, 'Pending', '2026-07-03 03:55:34', 'Street No 14, Naseerabad', '03125524868', 'Kinza '),
(15, 11, 5, 'Pending', '2026-07-03 03:59:11', 'Street No 23, Naseerabad', '03131519024', 'Aleeza'),
(16, 11, 3, 'Pending', '2026-07-03 06:13:59', 'Street No 22, Naseerabad', '03125524868', 'Aleeza'),
(17, 12, 3, 'Pending', '2026-07-11 06:38:53', 'Street No 21, Naseerabad', '03125524868', 'Noor');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `book_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `rating` int(11) DEFAULT NULL CHECK (`rating` >= 1 and `rating` <= 5),
  `comment` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `review_text` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `book_id`, `user_id`, `rating`, `comment`, `created_at`, `review_text`) VALUES
(1, 2, 1, 5, NULL, '2026-03-07 23:39:57', 'Nice Book'),
(2, 4, 1, 4, NULL, '2026-03-07 23:42:25', 'Nice Book'),
(3, 2, 1, 4, NULL, '2026-03-07 23:50:27', 'Nice Book'),
(4, 2, 2, 3, NULL, '2026-03-08 00:37:51', 'Nice '),
(5, 2, 2, 5, NULL, '2026-03-08 01:09:52', NULL),
(6, 2, 2, 4, NULL, '2026-03-08 01:09:53', NULL),
(7, 2, 2, 4, NULL, '2026-03-08 01:09:54', NULL),
(8, 2, 2, 4, NULL, '2026-03-08 01:09:55', NULL),
(9, 2, 2, 4, NULL, '2026-03-08 01:09:55', NULL),
(10, 3, 2, 3, NULL, '2026-03-08 01:10:01', NULL),
(11, 3, 2, 4, NULL, '2026-03-08 01:10:03', NULL),
(12, 3, 2, 5, NULL, '2026-03-08 01:10:05', NULL),
(13, 3, 2, 5, NULL, '2026-03-08 01:10:05', NULL),
(14, 3, 2, 5, NULL, '2026-03-08 01:10:06', NULL),
(15, 3, 2, 5, NULL, '2026-03-08 01:10:07', NULL),
(16, 3, 2, 4, NULL, '2026-03-08 01:10:08', NULL),
(17, 3, 2, 3, NULL, '2026-03-08 01:10:09', NULL),
(18, 3, 2, 3, NULL, '2026-03-08 01:10:10', NULL),
(19, 3, 2, 3, NULL, '2026-03-08 01:10:11', NULL),
(20, 3, 2, 3, NULL, '2026-03-08 01:10:11', NULL),
(21, 3, 2, 3, NULL, '2026-03-08 01:10:12', NULL),
(22, 2, 2, 4, NULL, '2026-03-08 01:10:15', NULL),
(23, 2, 2, 4, NULL, '2026-03-08 01:10:15', NULL),
(24, 2, 2, 4, NULL, '2026-03-08 01:10:15', NULL),
(25, 2, 2, 4, NULL, '2026-03-08 01:10:16', NULL),
(26, 4, 2, 4, NULL, '2026-03-08 01:10:19', NULL),
(27, 4, 2, 4, NULL, '2026-03-08 01:10:19', NULL),
(28, 4, 2, 3, NULL, '2026-03-08 01:10:20', NULL),
(29, 4, 2, 2, NULL, '2026-03-08 01:10:22', NULL),
(30, 3, 2, 3, NULL, '2026-03-08 01:10:24', NULL),
(31, 3, 2, 2, NULL, '2026-03-08 01:10:25', NULL),
(32, 2, 2, 4, NULL, '2026-03-08 01:10:31', NULL),
(33, 2, 2, 3, NULL, '2026-03-08 01:10:32', NULL),
(34, 4, 2, 3, NULL, '2026-03-08 01:47:20', NULL),
(35, 4, 2, 2, NULL, '2026-03-08 01:47:22', NULL),
(36, 3, 2, 5, NULL, '2026-03-08 01:47:25', NULL),
(37, 3, 2, 5, NULL, '2026-03-08 01:47:27', NULL),
(38, 3, 2, 4, NULL, '2026-03-08 01:47:28', NULL),
(39, 3, 2, 3, NULL, '2026-03-08 01:47:30', NULL),
(40, 4, 2, 3, NULL, '2026-03-08 01:47:37', NULL),
(41, 4, 1, 3, NULL, '2026-03-08 02:53:19', NULL),
(42, 4, 1, 4, NULL, '2026-03-08 02:53:21', NULL),
(43, 4, 1, 5, NULL, '2026-03-08 02:53:24', NULL),
(44, 4, 4, 3, NULL, '2026-03-08 05:14:55', NULL),
(45, 4, 4, 2, NULL, '2026-03-08 05:14:56', NULL),
(46, 4, 4, 3, NULL, '2026-03-08 05:14:58', NULL),
(47, 4, 4, 4, NULL, '2026-03-08 05:14:59', NULL),
(48, 4, 4, 5, NULL, '2026-03-08 05:15:01', NULL),
(49, 4, 5, 4, NULL, '2026-03-30 05:54:27', NULL),
(50, 4, 5, 4, NULL, '2026-03-30 05:54:28', NULL),
(51, 4, 5, 4, NULL, '2026-03-30 05:54:28', NULL),
(52, 4, 5, 4, NULL, '2026-03-30 05:54:29', NULL),
(53, 3, 5, 4, NULL, '2026-03-30 05:54:32', NULL),
(54, 3, 5, 3, NULL, '2026-03-30 05:54:32', NULL),
(55, 2, 5, 4, NULL, '2026-03-30 06:58:03', 'Like'),
(56, 2, 5, 5, NULL, '2026-03-30 07:03:03', NULL),
(57, 2, 5, 5, NULL, '2026-03-30 07:03:30', 'So Nice'),
(58, 5, 5, 1, NULL, '2026-03-31 05:14:07', NULL),
(59, 5, 5, 2, NULL, '2026-03-31 05:14:08', NULL),
(60, 5, 5, 4, NULL, '2026-03-31 05:14:13', NULL),
(61, 5, 5, 4, NULL, '2026-03-31 05:14:14', NULL),
(62, 5, 5, 3, NULL, '2026-03-31 05:14:16', NULL),
(63, 2, 10, 5, NULL, '2026-07-02 14:57:18', NULL),
(64, 2, 10, 4, NULL, '2026-07-02 14:57:20', NULL),
(65, 2, 10, 4, NULL, '2026-07-02 14:57:21', NULL),
(66, 2, 10, 4, NULL, '2026-07-02 14:57:22', NULL),
(67, 2, 10, 4, NULL, '2026-07-02 14:57:22', NULL),
(68, 2, 10, 4, NULL, '2026-07-02 14:57:23', NULL),
(69, 2, 10, 2, NULL, '2026-07-02 14:57:25', NULL),
(70, 2, 10, 3, NULL, '2026-07-02 14:57:26', NULL),
(71, 3, 10, 3, NULL, '2026-07-02 14:58:00', 'Nice'),
(72, 2, 5, 4, NULL, '2026-07-02 15:04:16', NULL),
(73, 2, 5, 3, NULL, '2026-07-02 15:04:18', NULL),
(74, 2, 11, 4, NULL, '2026-07-03 03:48:38', NULL),
(75, 2, 11, 3, NULL, '2026-07-03 03:48:39', NULL),
(76, 2, 11, 4, NULL, '2026-07-03 03:48:42', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `topics`
--

CREATE TABLE `topics` (
  `id` int(11) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `topics`
--

INSERT INTO `topics` (`id`, `title`, `description`, `created_at`) VALUES
(1, 'peer e kamil', 'reading', '2026-03-08 00:42:01'),
(2, 'Roh-e-yaram', 'Peacefull', '2026-03-30 05:57:35'),
(3, 'Peer e Kamil', 'Reading', '2026-03-30 08:36:04'),
(4, 'Roh-e-Yaram', 'Nice Book', '2026-07-03 03:53:10');

-- --------------------------------------------------------

--
-- Table structure for table `topic_comments`
--

CREATE TABLE `topic_comments` (
  `id` int(11) NOT NULL,
  `topic_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `comment` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `topic_comments`
--

INSERT INTO `topic_comments` (`id`, `topic_id`, `user_id`, `comment`, `created_at`) VALUES
(1, 1, 1, 'Nice book', '2026-03-08 03:41:29'),
(2, 1, 1, 'Thanks❤', '2026-03-08 04:40:32'),
(3, 1, 4, 'Deep Book', '2026-03-08 05:13:40'),
(4, 1, 5, 'Thanks', '2026-03-30 08:36:44'),
(5, 4, 11, 'Thanks', '2026-07-03 03:53:35');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `profile_pic` varchar(255) DEFAULT 'default_user.png',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `role` varchar(10) DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `profile_pic`, `created_at`, `role`) VALUES
(3, 'Test User', 'test@test.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'default_user.png', '2026-03-08 04:58:59', 'user'),
(4, 'Rida maqbool', 'rida@gmail.com', '$2y$10$VtTGEnMJzQDUEegW3IJEGOd.54c13GoIOPwmGTnqredQtCeKVml4a', 'default_user.png', '2026-03-08 05:09:19', 'user'),
(5, 'Jalal Shah', 'js9083155@gmail.com', '$2y$10$LQe8NiA0Gbqt4cNLdQ2dUuykPZD1BhxHyC8PrpgpeUvb0aQtUxkUq', 'default_admin.png', '2026-03-08 06:01:11', 'admin'),
(6, 'Sundas Maqbool', 'sundasmaqbool69@gmail.com', '$2y$10$WjhFMCiIKQW4kDp115IX5ea9.0FHyVCk7UvY/Y3e3K5F6lpYh2UWu', 'default_user.png', '2026-03-12 06:37:53', 'user'),
(7, 'Shaista Khalil', 'Shaista@gmail.com', '$2y$10$6cM4ihr9hygFtovGA.LeVOiiZ.9Q29N9KWidRvfq1cOpRU32dOeXe', 'default_user.png', '2026-03-31 04:41:55', 'user'),
(8, 'Hina Noor', 'hina@gmail.com', '$2y$10$Vp9g6KgSzg9lrG8H1BwBo.91hqHIU6n5fKk27dofO1phUw7E5ZV.y', 'default_user.png', '2026-03-31 05:49:13', 'user'),
(9, 'Shahzeb', 'asdfh@gmail.com', '$2y$10$v3W/PRajs489l8H68PybGuNrNgRNECLoqbWyLz55ChtOR/.FjG5kC', 'default_user.png', '2026-07-02 14:50:13', 'user'),
(10, 'Noor ul ain', 'ttttt@gmail.com', '$2y$10$tn9EODVhhCYVbwQy/DOXUO/G0kTx.rjTEOgOf46UEMQ.EQ10VIbs.', 'default_user.png', '2026-07-02 14:51:36', 'user'),
(11, 'Rida Maqbool', 'dddd@gmail.com', '$2y$10$dEXjoRuQY2SnjEu1pBVqauENQ0Ol/sNvaxgkBH8e1iW4vBcBXPdOK', 'default_user.png', '2026-07-03 03:46:05', 'user'),
(12, 'Aleeza', 'Aleeza@gmail.com', '$2y$10$In8Mr.qQN3vMjWuDVhv3peAh5uShfC0Z/UGPvC.udVo6W54A3uQna', 'default_user.png', '2026-07-11 06:37:56', 'user');

-- --------------------------------------------------------

--
-- Table structure for table `user_books`
--

CREATE TABLE `user_books` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `list_type` varchar(50) DEFAULT 'wishlist',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_books`
--

INSERT INTO `user_books` (`id`, `user_id`, `book_id`, `list_type`, `created_at`) VALUES
(1, 1, 2, 'wishlist', '2026-03-07 23:23:42'),
(2, 1, 3, 'wishlist', '2026-03-07 23:30:26'),
(3, 1, 3, 'wishlist', '2026-03-07 23:49:35'),
(4, 2, 2, 'wishlist', '2026-03-08 00:36:57'),
(5, 2, 3, 'wishlist', '2026-03-08 01:12:10');

-- --------------------------------------------------------

--
-- Table structure for table `user_lists`
--

CREATE TABLE `user_lists` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `book_id` int(11) DEFAULT NULL,
  `list_type` enum('wishlist','read_list') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `wishlist`
--

CREATE TABLE `wishlist` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `book_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `wishlist`
--

INSERT INTO `wishlist` (`id`, `user_id`, `book_id`) VALUES
(2, 1, 2),
(3, 1, 3),
(4, 4, 2),
(5, 4, 4),
(6, 6, 2),
(7, 6, 3),
(10, 5, 2),
(12, 8, 5),
(13, 10, 3),
(14, 5, 4),
(15, 11, 4),
(16, 11, 2),
(17, 11, 5),
(18, 11, 3);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `topics`
--
ALTER TABLE `topics`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `topic_comments`
--
ALTER TABLE `topic_comments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `user_books`
--
ALTER TABLE `user_books`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_lists`
--
ALTER TABLE `user_lists`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `wishlist`
--
ALTER TABLE `wishlist`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `books`
--
ALTER TABLE `books`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=77;

--
-- AUTO_INCREMENT for table `topics`
--
ALTER TABLE `topics`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `topic_comments`
--
ALTER TABLE `topic_comments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `user_books`
--
ALTER TABLE `user_books`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `user_lists`
--
ALTER TABLE `user_lists`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `wishlist`
--
ALTER TABLE `wishlist`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `user_lists`
--
ALTER TABLE `user_lists`
  ADD CONSTRAINT `user_lists_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
