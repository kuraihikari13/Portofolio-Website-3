-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 14, 2021 at 03:32 AM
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
(13, 'Batako', 'tes@tes.com', '05186148686', 'Jl bandung', '12312', 'Reguler'),
(14, 'dgghqh', 'admin@tes.com', '0845621784556', 'Jl Jalan', '20111', 'Express'),
(15, 'asd', 'admin@tes.com', '0554651453113', 'Jl Jalan 2', '', 'Reguler'),
(16, 'Ragnar Asta', 'admin@tes.com', '0845644564', 'Jl Jalan 3', '', 'Express');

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
-- Table structure for table `payment_details`
--

CREATE TABLE `payment_details` (
  `sales_id` int(11) NOT NULL,
  `transfer` tinyint(1) NOT NULL,
  `transfer_dest` int(11) NOT NULL,
  `transfer_img` varchar(600) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `payment_details`
--

INSERT INTO `payment_details` (`sales_id`, `transfer`, `transfer_dest`, `transfer_img`) VALUES
(11, 0, 0, ''),
(12, 0, 0, ''),
(13, 0, 0, ''),
(14, 0, 0, ''),
(15, 1, 3, 'logo.png'),
(16, 1, 4, 'WhatsApp Image 2021-07-31 at 13.14.13.jpeg');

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
(13, 2, '2021-08-01', '16:07:52'),
(14, 2, '2021-08-14', '00:51:29'),
(15, 2, '2021-08-14', '02:47:29'),
(16, 2, '2021-08-14', '02:58:29');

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
(38, 9, 1, '2021-07-28 11:54:32'),
(39, 28, 2, '2021-07-28 11:54:50'),
(40, 12, 3, '2021-07-28 11:55:10'),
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
(13, 40, 1),
(14, 40, 1),
(15, 38, 1),
(16, 39, 1);

-- --------------------------------------------------------

--
-- Table structure for table `transfer`
--

CREATE TABLE `transfer` (
  `transfer_id` int(11) NOT NULL,
  `name` text NOT NULL,
  `account` varchar(20) NOT NULL,
  `acc_name` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `transfer`
--

INSERT INTO `transfer` (`transfer_id`, `name`, `account`, `acc_name`) VALUES
(1, 'OVO', '0895601834794', 'Valimar'),
(2, 'GoPay', '0895601834794', 'Valimar'),
(3, 'DANA', '0895601834794', 'Valimar'),
(4, 'BNI', '084553158', 'Valimar'),
(5, 'BRI', '07548215', 'Valimar');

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
-- Indexes for table `payment_details`
--
ALTER TABLE `payment_details`
  ADD KEY `fk_payment` (`sales_id`);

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
-- Indexes for table `transfer`
--
ALTER TABLE `transfer`
  ADD PRIMARY KEY (`transfer_id`);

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
  MODIFY `sales_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `product_type`
--
ALTER TABLE `product_type`
  MODIFY `type_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `transfer`
--
ALTER TABLE `transfer`
  MODIFY `transfer_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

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
-- Constraints for table `payment_details`
--
ALTER TABLE `payment_details`
  ADD CONSTRAINT `fk_payment` FOREIGN KEY (`sales_id`) REFERENCES `product_sales` (`sales_id`) ON DELETE CASCADE ON UPDATE CASCADE;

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
