-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 26, 2026 at 05:07 PM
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
-- Database: `pos_system_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `full_name`, `email`, `phone`, `created_at`) VALUES
(72, 'Ana Reyes', 'ana.reyes@gmail.com', '09123456789', '2026-11-26 21:59:37'),
(73, 'Miguel Santos', 'miguel.santos@gmail.com', '09456123789', '2026-11-26 22:00:32'),
(74, 'Patricia Cruz', 'pat.cruz@gmail.com', '09789456123', '2026-11-26 22:01:01'),
(75, 'Sophia Ramos', 'sophia.ramos@gmail.com', '09963784512', '2026-11-26 22:02:11');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `version` varchar(255) NOT NULL,
  `class` varchar(255) NOT NULL,
  `group` varchar(255) NOT NULL,
  `namespace` varchar(255) NOT NULL,
  `time` int(11) NOT NULL,
  `batch` int(11) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `version`, `class`, `group`, `namespace`, `time`, `batch`) VALUES
(1, '2026-11-24-000001', 'App\\Database\\Migrations\\CreateProducts', 'default', 'App', 1795510887, 1),
(2, '2026-11-24-000002', 'App\\Database\\Migrations\\CreateCustomers', 'default', 'App', 1795510887, 1),
(3, '2026-11-24-000003', 'App\\Database\\Migrations\\CreateUsers', 'default', 'App', 1795510887, 1),
(4, '2026-11-24-000004', 'App\\Database\\Migrations\\CreateSales', 'default', 'App', 1795510887, 1);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock_quantity` int(11) NOT NULL DEFAULT 0,
  `image` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `price`, `stock_quantity`, `image`, `created_at`) VALUES
(57, 'Bottled Water 500 mL', 15.00, 44, 'e9016d8e66de95be55b64c33de8c2a36.jpg', '2026-11-26 22:14:00'),
(58, 'Instant Noodles - Chicken', 18.50, 36, 'fbeea8dfa1ccfc051cd90844b3fd838c.jpg', '2026-11-26 22:14:46'),
(59, 'Canned Sardines 155 g', 27.50, 24, '667e51d10b3cdee314ea835190cf3a49.jpg', '2026-11-26 22:15:15'),
(60, 'White Sugar 1 kg', 85.00, 5, 'deebe1fbdede930585dfe8a6273a20a1.png', '2026-11-26 22:18:45'),
(61, 'Bath Soap 135 g', 38.00, 20, '7aee95bd9a98a3c672fb0faa39ec7ac9.jpg', '2026-11-26 22:19:16'),
(62, 'White Bread Loaf', 72.00, 6, '752158a857460bedc55f48adfc639fb9.jpg', '2026-11-26 22:19:41'),
(63, 'Powdered Milk 300 g', 125.00, 12, '188c15a82cb89ff705950659863e2192.jpg', '2026-11-26 22:20:49'),
(64, 'Coffee Sachet', 12.50, 57, '8e465fdd68b0bf92cec97775d58492c5.jpg', '2026-11-26 22:21:18'),
(65, 'Laundry Detergent 500 g', 64.00, 15, '2fd43fd83b4f31ea46f1efc366f388e4.jpg', '2026-11-26 22:22:05'),
(66, 'Canned Corned Beef 150 g', 42.00, 18, '6f98a15d6d4c7f5f9dc85e56f7a276ea.jpg', '2026-11-26 22:22:46');

-- --------------------------------------------------------

--
-- Table structure for table `sales`
--

CREATE TABLE `sales` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `sold_by` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sales`
--

INSERT INTO `sales` (`id`, `product_id`, `customer_id`, `sold_by`, `quantity`, `total_price`, `created_at`) VALUES
(54, 57, 72, 65, 2, 30.00, '2026-11-26 22:26:02'),
(55, 60, 74, 65, 3, 255.00, '2026-11-26 22:27:37');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `full_name`, `password`, `avatar`, `created_at`) VALUES
(65, 'criscana.cadag', 'Criscana Cadag', '$2y$10$2JlDeQA7xx2IVsHkk55OludI50GoDrO1ltG/rl3DFV4vL7TGBb61y', '618c6ca96da1e7cfd27ca504148f4459.jpg', '2026-11-25 09:47:48'),
(66, 'mat.quevedo', 'Franz Matthew Quevedo', '$2y$10$aOt6qvFDt.b2clLcaFts6Ok9y6YHN0l.ZCCrQV00I2hRUbkGxToR.', '4974d19d0f6ec3801c292ec16c3490bb.jpg', '2026-11-26 21:55:46'),
(67, 'rafael.palima', 'Rafael Palima', '$2y$10$8VWqZ7MZuDsbPsVJEzyQzOAQm9XGFOsxjIWMc6i8IZFkJjvTd7jLK', 'd0bed671d8e8592d21fa7fe00aa715d5.jpg', '2026-11-26 21:57:53');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sales`
--
ALTER TABLE `sales`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sales_product_id_foreign` (`product_id`),
  ADD KEY `sales_customer_id_foreign` (`customer_id`),
  ADD KEY `sales_sold_by_foreign` (`sold_by`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=76;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=67;

--
-- AUTO_INCREMENT for table `sales`
--
ALTER TABLE `sales`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=56;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=68;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `sales`
--
ALTER TABLE `sales`
  ADD CONSTRAINT `sales_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`),
  ADD CONSTRAINT `sales_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`),
  ADD CONSTRAINT `sales_sold_by_foreign` FOREIGN KEY (`sold_by`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
