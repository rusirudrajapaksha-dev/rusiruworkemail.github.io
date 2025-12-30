-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 24, 2024 at 03:43 PM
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
-- Database: `telecare`
--

-- --------------------------------------------------------

--
-- Table structure for table `iterms`
--

CREATE TABLE `iterms` (
  `id` int(50) NOT NULL,
  `title` varchar(50) NOT NULL,
  `description` longtext NOT NULL,
  `price` varchar(50) NOT NULL,
  `quantity` varchar(50) NOT NULL,
  `image` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `iterms`
--

INSERT INTO `iterms` (`id`, `title`, `description`, `price`, `quantity`, `image`) VALUES
(10, 'Com 2', 'Computer', '2', '2', '1734968229.png'),
(11, 'Com 3', 'Computer', '3', '3', '1734967089.jpg'),
(12, 'Com 5', 'Computer', '5', '5', '1735018526.jpg'),
(15, 'Com 98', 'Computer ', '23', '45', '1735047233.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(50) NOT NULL,
  `title` varchar(50) NOT NULL,
  `price` varchar(50) NOT NULL,
  `image` varchar(255) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `phone` varchar(50) NOT NULL,
  `address` varchar(50) NOT NULL,
  `status` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `title`, `price`, `image`, `username`, `email`, `phone`, `address`, `status`) VALUES
(21, 'Com 6', '7', '1734968184.jpg', 'test', 'test@gmail.com', '0751234567', 'Sri Lanka', 'In Progress'),
(22, 'Com 6', '7', '1734968184.jpg', 'test', 'test@gmail.com', '0751234567', 'Sri Lanka', 'In Progress'),
(24, 'Com 6', '7', '1734968184.jpg', 'user', 'user@gmail.com', '0751234567', 'Sri Lanka', 'In Progress'),
(25, 'Com 3', '3', '1734967089.jpg', 'test', 'test@gmail.com', '0751234567', 'Sri Lanka', 'In Progress'),
(26, 'Com 2', '2', '1734968229.png', 'user', 'user@gmail.com', '0751234567', 'Sri Lanka', 'In Progress');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(50) NOT NULL,
  `name` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `phone` varchar(50) NOT NULL,
  `address` varchar(50) NOT NULL,
  `usertype` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `phone`, `address`, `usertype`) VALUES
(1, 'test', 'test@gmail.com', '123456', '0751234567', 'Sri Lanka', 'user'),
(4, 'admin', 'admin@gmail.com', '123456', '0751234567', 'Sri Lanka', 'admin'),
(5, 'user', 'user@gmail.com', '123456', '0751234567', 'Sri Lanka', 'user'),
(8, 'user1', 'user2@gmail.com', '123456', '0756260004', 'Sri Lanka', 'user');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `iterms`
--
ALTER TABLE `iterms`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `iterms`
--
ALTER TABLE `iterms`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
