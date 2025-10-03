-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 01, 2021 at 04:21 PM
-- Server version: 10.4.20-MariaDB
-- PHP Version: 8.0.8

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `project-01`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_login`
--

CREATE TABLE `admin_login` (
  `admin_id` int(11) NOT NULL,
  `name` text NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `admin_login`
--

INSERT INTO `admin_login` (`admin_id`, `name`, `email`, `password`) VALUES
(1, 'Admin', 'admin@tes.com', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `buy_details`
--

CREATE TABLE `buy_details` (
  `sales_id` int(11) NOT NULL,
  `name` text NOT NULL,
  `email` varchar(30) NOT NULL,
  `phone` varchar(16) NOT NULL,
  `address` text NOT NULL,
  `postal` varchar(6) NOT NULL,
  `delivery` enum('Reguler','Express','','') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `buy_details`
--

INSERT INTO `buy_details` (`sales_id`, `name`, `email`, `phone`, `address`, `postal`, `delivery`) VALUES
(11, 'Ragnar Asta', 'admin@tes.com', '089565236312', 'Jl Medan', '20202', 'Reguler'),
(12, 'Valimar', 'tes@tes.com', '0564715486', 'Jl jakarta', '20121', 'Express'),
(13, 'Batako', 'tes@tes.com', '05186148686', 'Jl bandung', '12312', 'Reguler');

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `product_details`
--

CREATE TABLE `product_details` (
  `product_id` int(11) NOT NULL,
  `name` text NOT NULL,
  `type_id` int(11) NOT NULL,
  `price` int(11) NOT NULL,
  `images` varchar(600) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `product_details`
--

INSERT INTO `product_details` (`product_id`, `name`, `type_id`, `price`, `images`) VALUES
(29, 'Bimoli', 2, 11000, 'minyak.jpg'),
(31, 'Tabung Gas', 2, 149000, 'tabung gas.jpg'),
(32, 'Deterjen', 2, 15000, 'deterjen.png'),
(33, 'Dress Wanita', 4, 75000, 'pakaian.jpg'),
(34, 'Kaos Pria', 4, 55000, 'pakaian 5.jpg'),
(35, 'Hijab', 4, 75000, 'pakaian4.jpg'),
(36, 'Baju Olahraga', 4, 55000, 'bola.jpg'),
(37, 'Gula', 2, 12000, 'gula.jpg'),
(38, 'Bola Basket', 1, 500000, 'basket.jpg'),
(39, 'Bola Kaki', 1, 300000, 'bola sepak.jpg'),
(40, 'Raket', 1, 1050000, 'raket.jpg'),
(41, 'Bola Voli', 1, 550000, 'voli.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `product_sales`
--

CREATE TABLE `product_sales` (
  `sales_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `buy_date` date NOT NULL,
  `buy_time` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `product_sales`
--

INSERT INTO `product_sales` (`sales_id`, `user_id`, `buy_date`, `buy_time`) VALUES
(11, 2, '2021-07-31', '00:34:43'),
(12, 2, '2021-07-31', '01:01:47'),
(13, 2, '2021-08-01', '16:07:52');

-- --------------------------------------------------------

--
-- Table structure for table `product_stock`
--

CREATE TABLE `product_stock` (
  `product_id` int(11) NOT NULL,
  `stock` int(11) NOT NULL,
  `sold` int(11) NOT NULL,
  `update_date` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `product_stock`
--

INSERT INTO `product_stock` (`product_id`, `stock`, `sold`, `update_date`) VALUES
(29, 199, 1, '2021-07-28 11:33:05'),
(31, 50, 0, '2021-07-28 11:43:39'),
(32, 97, 3, '2021-07-28 11:44:13'),
(33, 14, 0, '2021-07-28 11:36:00'),
(34, 20, 0, '2021-07-28 11:36:23'),
(35, 23, 0, '2021-07-28 11:37:33'),
(36, 30, 0, '2021-07-28 11:38:07'),
(37, 25, 0, '2021-07-28 11:47:03'),
(38, 10, 0, '2021-07-28 11:54:32'),
(39, 29, 1, '2021-07-28 11:54:50'),
(40, 13, 2, '2021-07-28 11:55:10'),
(41, 13, 1, '2021-07-28 11:55:29');

-- --------------------------------------------------------

--
-- Table structure for table `product_type`
--

CREATE TABLE `product_type` (
  `type_id` int(11) NOT NULL,
  `name` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `product_type`
--

INSERT INTO `product_type` (`type_id`, `name`) VALUES
(1, 'Alat Olahraga'),
(2, 'Dapur'),
(4, 'Pakaian');

-- --------------------------------------------------------

--
-- Table structure for table `sales_details`
--

CREATE TABLE `sales_details` (
  `sales_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `sales_details`
--

INSERT INTO `sales_details` (`sales_id`, `product_id`, `quantity`) VALUES
(11, 29, 1),
(12, 32, 3),
(12, 39, 2),
(13, 40, 1);

-- --------------------------------------------------------

--
-- Table structure for table `user_login`
--

CREATE TABLE `user_login` (
  `user_id` int(11) NOT NULL,
  `name` text NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `user_login`
--

INSERT INTO `user_login` (`user_id`, `name`, `email`, `password`) VALUES
(1, 'Ragnar Asta', 'admin@tes.com', '123'),
(2, 'tes', 'tes@tes.com', '123'),
(3, 'coba', 'coba@coba.com', '123');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_login`
--
ALTER TABLE `admin_login`
  ADD PRIMARY KEY (`admin_id`);

--
-- Indexes for table `buy_details`
--
ALTER TABLE `buy_details`
  ADD UNIQUE KEY `sales_id` (`sales_id`);

--
-- Indexes for table `product_details`
--
ALTER TABLE `product_details`
  ADD PRIMARY KEY (`product_id`);

--
-- Indexes for table `product_sales`
--
ALTER TABLE `product_sales`
  ADD PRIMARY KEY (`sales_id`),
  ADD KEY `fk_user_id` (`user_id`);

--
-- Indexes for table `product_stock`
--
ALTER TABLE `product_stock`
  ADD UNIQUE KEY `product_id` (`product_id`);

--
-- Indexes for table `product_type`
--
ALTER TABLE `product_type`
  ADD PRIMARY KEY (`type_id`);

--
-- Indexes for table `user_login`
--
ALTER TABLE `user_login`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_login`
--
ALTER TABLE `admin_login`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `product_details`
--
ALTER TABLE `product_details`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT for table `product_sales`
--
ALTER TABLE `product_sales`
  MODIFY `sales_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `product_type`
--
ALTER TABLE `product_type`
  MODIFY `type_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `user_login`
--
ALTER TABLE `user_login`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `buy_details`
--
ALTER TABLE `buy_details`
  ADD CONSTRAINT `fk_sales_id` FOREIGN KEY (`sales_id`) REFERENCES `product_sales` (`sales_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `product_sales`
--
ALTER TABLE `product_sales`
  ADD CONSTRAINT `fk_user_id` FOREIGN KEY (`user_id`) REFERENCES `user_login` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `product_stock`
--
ALTER TABLE `product_stock`
  ADD CONSTRAINT `fk_product-stock` FOREIGN KEY (`product_id`) REFERENCES `product_details` (`product_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `sales_details`
--
ALTER TABLE `sales_details`
  ADD CONSTRAINT `fk_product_sales_id` FOREIGN KEY (`product_id`) REFERENCES `product_details` (`product_id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
