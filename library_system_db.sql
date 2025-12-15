-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 24, 2025 at 03:04 AM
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
-- Database: `library_system_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `book`
--

CREATE TABLE `book` (
  `book_id` int(11) NOT NULL,
  `book_title` varchar(255) NOT NULL,
  `author` varchar(255) NOT NULL,
  `category` varchar(100) NOT NULL,
  `isbn` varchar(50) NOT NULL,
  `publisher` varchar(255) NOT NULL,
  `year_published` varchar(4) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 0,
  `book_type` enum('borrowable','reference') NOT NULL DEFAULT 'borrowable',
  `book_image` varchar(255) DEFAULT NULL,
  `date_added` timestamp NOT NULL DEFAULT current_timestamp(),
  `last_updated` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `book`
--

INSERT INTO `book` (`book_id`, `book_title`, `author`, `category`, `isbn`, `publisher`, `year_published`, `quantity`, `book_type`, `book_image`, `date_added`, `last_updated`) VALUES
(1, 'Discrete Mathematics and Its Applications', 'Kenneth H. Rosen', 'Mathematics', '978-0073383095', 'McGraw-Hill', '2018', 9, 'borrowable', 'discrete.jpg', '2025-11-01 09:50:37', '2025-11-23 07:48:09'),
(2, 'Python Algorithms', 'Magnus Lie Hetland', 'Computer Science', '978-1430232377', 'Apress', '2010', 6, 'borrowable', 'python.jpg', '2025-11-01 09:50:37', '2025-11-01 09:50:37'),
(3, 'An Introduction to Data', 'Francesco Corea', 'Data Science', '978-3030044688', 'Springer', '2019', 2, 'borrowable', 'data.jpg', '2025-11-01 09:50:37', '2025-11-01 09:50:37'),
(4, 'Algorithms', 'Rodney R. Howell', 'Computer Science', '978-1484257234', 'Tech Publishers', '2020', 1, 'borrowable', 'algo.jpg', '2025-11-01 09:50:37', '2025-11-01 09:50:37'),
(5, 'Introduction to Programming', 'Norysven Golocino', 'Computer Science', '978-1234567890', 'Packt', '2021', 13, 'borrowable', 'ITP.jpg', '2025-11-01 09:50:37', '2025-11-01 09:50:37'),
(6, 'The History of the World', 'Roshen Dalal', 'History', '978-0143428060', 'Penguin', '2015', 15, 'reference', 'history.jpg', '2025-11-01 09:50:37', '2025-11-01 09:50:37'),
(7, 'The Computer Book', 'Simson Garfinkel & Rachel Grunspan', 'Technology', '978-1454919025', 'Sterling', '2018', 3, 'reference', 'computer.jpg', '2025-11-01 09:50:37', '2025-11-01 09:50:37'),
(8, 'The Merriam-Webster Dictionary', 'Noah Webster', 'Reference', '978-0877792956', 'Merriam-Webster', '2016', 4, 'reference', 'merriandict.jpg', '2025-11-01 09:50:37', '2025-11-01 14:24:37'),
(9, 'Reference World Atlas', 'Abraham Ortelius', 'Geography', '978-1465453525', 'DK Publishing', '2017', 6, 'reference', 'worldatlas.jpg', '2025-11-01 09:50:37', '2025-11-01 09:50:37'),
(10, 'Introduction to Network Security', 'Jie Wang & Zachary Kissel', 'Computer Security', '978-1118939581', 'Wiley', '2015', 7, 'reference', 'netsec.jpg', '2025-11-01 09:50:37', '2025-11-23 06:24:46'),
(16, 'The Fall of Twin', 'Bin', 'Documentary', '911', 'lad-en', '2001', 911, 'borrowable', 'book_692319ab40909.jpg', '2025-11-23 14:26:51', '2025-11-23 14:26:51');

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `transaction_id` int(11) NOT NULL,
  `borrower_name` varchar(255) NOT NULL,
  `book_id` int(11) DEFAULT NULL,
  `book_title` varchar(255) NOT NULL,
  `checkout_date` date NOT NULL,
  `due_date` date NOT NULL,
  `checkin_date` date DEFAULT NULL,
  `overdue_days` int(11) NOT NULL DEFAULT 0,
  `status` enum('Pending','Returned','Overdue') NOT NULL DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`transaction_id`, `borrower_name`, `book_id`, `book_title`, `checkout_date`, `due_date`, `checkin_date`, `overdue_days`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Tarant A. Doe', NULL, 'Python Algorithms', '2025-10-27', '2025-11-01', NULL, 0, 'Returned', '2025-11-22 23:04:31', '2025-11-22 23:34:14'),
(2, 'Osama Bin ladin', NULL, 'An Introduction to Data', '2025-10-27', '2025-11-03', '2025-11-24', 21, 'Overdue', '2025-11-22 23:04:31', '2025-11-22 23:36:09'),
(3, 'Adolf Hitler', NULL, 'The History of the World', '2025-10-27', '2025-10-30', '2025-10-31', 1, 'Overdue', '2025-11-22 23:04:31', '2025-11-22 23:04:31'),
(4, 'Taylor Swift', NULL, 'Discrete Math', '2025-10-27', '2025-10-30', '2025-10-30', 0, 'Returned', '2025-11-22 23:04:31', '2025-11-22 23:04:31'),
(6, 'Angelica', 9, 'Reference World Atlas', '2025-11-22', '2025-11-30', NULL, 0, 'Pending', '2025-11-22 23:33:38', '2025-11-22 23:33:38'),
(7, 'Ben', 7, 'The Computer Book', '2025-11-23', '2025-11-28', '2025-11-22', 0, 'Returned', '2025-11-23 07:55:02', '2025-11-23 07:56:28'),
(8, 'Chromosomes', 2, 'Python Algorithms', '2025-11-23', '2025-11-24', NULL, 0, 'Pending', '2025-11-23 07:58:49', '2025-11-23 07:58:49'),
(9, 'Hoo Lee S. het', 8, 'The Merriam-Webster Dictionary', '2025-11-23', '2025-12-01', NULL, 0, 'Pending', '2025-11-23 14:15:30', '2025-11-23 14:15:30'),
(10, 'Bwe E. Sit', 16, 'The Fall of Twin', '2025-11-23', '2025-11-25', NULL, 0, 'Pending', '2025-11-23 14:33:00', '2025-11-23 14:33:00');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('Admin','Staff') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `name`, `email`, `password`, `role`) VALUES
(1, 'sean', 'sean@gmail.com', '$2y$10$pm8a6fOtuiq.PSt7D6Kmd.ufF6XzQfwumrZHZGte8aK8gT8kZtzJ6', 'Admin'),
(2, 'david', 'david@gmail.com', '$2y$10$M5N7PeyhvZ.ugu2X12ouDO7BCVHxYycQ2sLqlF25r6ouF01cUV.1K', 'Staff');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `book`
--
ALTER TABLE `book`
  ADD PRIMARY KEY (`book_id`),
  ADD UNIQUE KEY `isbn` (`isbn`) USING BTREE;

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`transaction_id`),
  ADD KEY `book_id` (`book_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `book`
--
ALTER TABLE `book`
  MODIFY `book_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `transaction_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `transactions`
--
ALTER TABLE `transactions`
  ADD CONSTRAINT `transactions_ibfk_1` FOREIGN KEY (`book_id`) REFERENCES `book` (`book_id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
