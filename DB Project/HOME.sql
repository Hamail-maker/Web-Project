-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Jun 05, 2023 at 08:39 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.0.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `HOME`
--

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL,
  `order_cost` decimal(6,2) NOT NULL,
  `order_status` varchar(100) NOT NULL DEFAULT 'on_hold',
  `user_id` int(11) NOT NULL,
  `user_phone` int(11) NOT NULL,
  `user_city` varchar(255) NOT NULL,
  `user_address` varchar(255) NOT NULL,
  `order_date` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `order_cost`, `order_status`, `user_id`, `user_phone`, `user_city`, `user_address`, `order_date`) VALUES
(1, 19.00, 'on_hold', 1, 123456, 'Multan', '1234street', '2023-06-03 15:19:17'),
(2, 29.00, 'on_hold', 1, 123456, 'Multan', '1234street', '2023-06-03 15:36:45'),
(3, 19.00, 'on_hold', 1, 123456, 'Multan', '1234street', '2023-06-03 16:04:27'),
(4, 9.00, 'on_hold', 1, 123456, 'Multan', '1234street', '2023-06-03 21:25:33'),
(5, 69.00, 'on_hold', 1, 123456, 'Multan', '1234street', '2023-06-04 05:51:41'),
(6, 29.00, 'on_hold', 1, 123456, 'Multan', '1234street', '2023-06-04 23:42:06');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `item_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` varchar(255) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `product_image` varchar(255) NOT NULL,
  `product_price` decimal(6,2) NOT NULL,
  `product_quantity` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `order_date` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`item_id`, `order_id`, `product_id`, `product_name`, `product_image`, `product_price`, `product_quantity`, `user_id`, `order_date`) VALUES
(1, 2, '5', 'Awesome T-shirt', 'clothes1.jpg', 9.00, 1, 1, '2023-06-03 15:36:45'),
(2, 2, '2', 'Blue Bag', 'featurepro2.jpg', 9.00, 2, 1, '2023-06-03 15:36:45'),
(3, 3, '10', 'Black Jordans', 'shoe1.jpg', 9.00, 2, 1, '2023-06-03 16:04:27'),
(4, 4, '2', 'Blue Bag', 'featurepro2.jpg', 9.00, 1, 1, '2023-06-03 21:25:33'),
(5, 5, '3', 'Black Bag', 'featurepro3.jpg', 9.00, 2, 1, '2023-06-04 05:51:41'),
(6, 5, '7', 'Green Suit', 'clothes3.jpg', 9.00, 5, 1, '2023-06-04 05:51:41'),
(7, 6, '3', 'Black Bag', 'featurepro3.jpg', 9.00, 1, 1, '2023-06-04 23:42:06'),
(8, 6, '1', 'Awesome Shoes', 'featurepro1.jpg', 9.00, 2, 1, '2023-06-04 23:42:06');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `payment_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `transaction_id` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `product_id` int(11) NOT NULL,
  `product_name` varchar(100) NOT NULL,
  `product_category` varchar(100) NOT NULL,
  `product_description` varchar(255) NOT NULL,
  `product_image` varchar(255) NOT NULL,
  `product_image2` varchar(255) NOT NULL,
  `product_image3` varchar(255) NOT NULL,
  `product_image4` varchar(255) NOT NULL,
  `product_price` decimal(6,2) NOT NULL,
  `product_special_offer` int(2) NOT NULL,
  `product_color` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`product_id`, `product_name`, `product_category`, `product_description`, `product_image`, `product_image2`, `product_image3`, `product_image4`, `product_price`, `product_special_offer`, `product_color`) VALUES
(1, 'Awesome Shoes', 'feature_shoes', 'Awesome white shoes.', 'featurepro1.jpg', 'featurepro1.jpg', 'featurepro1.jpg', 'featurepro1.jpg', 9.99, 0, 'Blue'),
(2, 'Blue Bag', 'feature_bag', 'This is an example product description.', 'featurepro2.jpg', 'featurepro2.jpg', 'featurepro2.jpg', 'featurepro2.jpg', 9.99, 0, 'Blue'),
(3, 'Black Bag', 'feature_bag', 'This is an example product description.', 'featurepro3.jpg', 'featurepro3.jpg', 'featurepro3.jpg', 'featurepro3.jpg', 9.99, 0, 'Black'),
(4, 'Brown Jacket', 'feature_clothes', 'This is an example product description.', 'featurepro4.jpg', 'featurepro4.jpg', 'featurepro4.jpg', 'featurepro4.jpg', 9.99, 0, 'Green'),
(5, 'Awesome T-shirt', 'clothes', 'This is an example product description.', 'clothes1.jpg', 'clothes1.jpg', 'clothes1.jpg', 'clothes1.jpg', 9.99, 0, 'Black'),
(6, 'Shirt', 'clothes', 'This is an example product description.', 'clothes2.jpg', 'clothes2.jpg', 'clothes2.jpg', 'clothes2.jpg', 10.25, 0, 'Blue'),
(7, 'Green Suit', 'clothes', 'This is an example product description.', 'clothes3.jpg', 'clothes3.jpg', 'clothes3.jpg', 'clothes3.jpg', 9.99, 0, 'Green'),
(8, 'Blue Coat', 'clothes', 'This is an example product description.', 'clothes4.jpg', 'clothes4.jpg', 'clothes4.jpg', 'clothes4.jpg', 9.99, 0, 'Blue'),
(10, 'Black Jordans', 'shoes', 'This is an Example descripiton', 'shoe1.jpg', 'shoe1.jpg', 'shoe1.jpg', 'shoe1.jpg', 9.99, 0, 'Black'),
(11, 'Navy Blue', 'shoes', 'This is an Example descripiton', 'shoe2.jpg', 'shoe2.jpg', 'shoe2.jpg', 'shoe2.jpg', 9.99, 0, 'Navy blue'),
(12, 'Black Nike shoes', 'shoes', 'This is an Example descripiton', 'shoe3.jpg', 'shoe3.jpg', 'shoe3.jpg', 'shoe3.jpg', 9.99, 0, 'Black'),
(13, 'Blue Jordans', 'shoes', 'This is an Example descripiton', 'shoe4.jpg', 'shoe4.jpg', 'shoe4.jpg', 'shoe4.jpg', 9.99, 0, 'Blue');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `user_name` varchar(100) NOT NULL,
  `user_email` varchar(100) NOT NULL,
  `user_password` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `user_name`, `user_email`, `user_password`) VALUES
(1, 'Ali', 'A@gmail.com', '25d55ad283aa400af464c76d713c07ad');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`item_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`payment_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`product_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `UX_Constraint` (`user_email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `payment_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
