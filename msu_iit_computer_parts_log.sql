-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 07, 2024 at 07:16 PM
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
-- Database: `msu_iit_computer_parts_log`
--

DELIMITER $$
--
-- Procedures
--
CREATE DEFINER=`root`@`localhost` PROCEDURE `SearchItems` (IN `searchTerm` VARCHAR(255), IN `userId` INT, IN `isAdmin` BOOLEAN)   BEGIN
    SELECT 
        i.item_id, 
        i.name, 
        i.type, 
        i.quantity, 
        i.description, 
        i.borrowed_by,
        b.username AS borrowed_by_username,
        i.date_borrowed
    FROM 
        items i
    LEFT JOIN 
        users b ON i.borrowed_by = b.user_id
    WHERE 
        (i.name LIKE CONCAT('%', searchTerm, '%') 
        OR i.type LIKE CONCAT('%', searchTerm, '%')
        OR i.description LIKE CONCAT('%', searchTerm, '%'))
        AND (isAdmin = TRUE OR i.borrowed_by = userId);
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `search_items_for_admin` (IN `search_term` VARCHAR(255))   BEGIN
    SELECT items.item_id, items.name, items.type, items.quantity, items.description, users.username AS borrowed_by_username
    FROM items
    LEFT JOIN users ON items.borrowed_by = users.user_id
    WHERE items.name LIKE search_term OR items.type LIKE search_term;
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `search_items_with_users` (IN `search_term` VARCHAR(255), IN `user_id` INT)   BEGIN
    SELECT items.item_id, items.name, items.type, items.quantity, items.description, users.username AS borrowed_by_username
    FROM items
    LEFT JOIN users ON items.borrowed_by = users.user_id
    WHERE (items.name LIKE search_term OR items.type LIKE search_term)
    AND (items.borrowed_by = user_id OR user_id IS NULL);
END$$

DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `items`
--

CREATE TABLE `items` (
  `item_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `type` varchar(255) NOT NULL,
  `quantity` int(11) NOT NULL,
  `description` text DEFAULT NULL,
  `borrowed_by` int(11) DEFAULT NULL,
  `date_borrowed` datetime DEFAULT NULL,
  `borrow_date` date DEFAULT NULL,
  `borrowed_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `items`
--

INSERT INTO `items` (`item_id`, `name`, `type`, `quantity`, `description`, `borrowed_by`, `date_borrowed`, `borrow_date`, `borrowed_date`) VALUES
(4, 'Mous', 'External Hard Drives', 3, '5', 7, '2024-08-07 18:36:30', NULL, NULL),
(5, 'Logitech', 'Furniture', 5, '2', 9, '2024-08-07 18:36:56', NULL, NULL),
(6, 'Mouse', 'Furniture', 2, 'c', 8, '2024-08-07 18:53:14', NULL, NULL),
(15, '2', 'Laptops', 3, '5', 9, '2024-08-07 15:59:56', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `record`
--

CREATE TABLE `record` (
  `record_id` int(11) NOT NULL,
  `item_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `borrow_date` datetime DEFAULT NULL,
  `return_date` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('user','admin') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `email`, `password`, `role`) VALUES
(7, 'user2', '123@gmail.com', '$2y$10$tk9webtb4nXtX4lw8VtUtOeI5WjYNhUIAHlhvDrXDb.FG2mQB7enW', 'user'),
(8, 'user1', 'email2@gmail.com', '$2y$10$Um6nLRMdekoTzJ3UYiG0YePdaE4q68lRT4A99I7usiyWtJfJf9F9S', 'user'),
(9, 'admin', 'email4@gmail.com', '$2y$10$wOKvWBU2UwwrcYnqHe1yzeiT/dfhf2P2waDb8R02TDI.xFitHi76q', 'admin'),
(10, '1234', 'adrienn@gmail.com', '$2y$10$pA8xkMFmr2ie2b4A96ox5eUgxDYsAI6xm9r97wlankuWtn7oFKH9.', 'admin'),
(11, '22', 'emai6l@gmail.com', '$2y$10$lExJhTnILxC/R7GNmziSKOTqcD517ZBT5Rrx9mzPz7TLlH/q9d6Te', 'user');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `items`
--
ALTER TABLE `items`
  ADD PRIMARY KEY (`item_id`);

--
-- Indexes for table `record`
--
ALTER TABLE `record`
  ADD PRIMARY KEY (`record_id`),
  ADD KEY `item_id` (`item_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `items`
--
ALTER TABLE `items`
  MODIFY `item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `record`
--
ALTER TABLE `record`
  MODIFY `record_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `record`
--
ALTER TABLE `record`
  ADD CONSTRAINT `record_ibfk_1` FOREIGN KEY (`item_id`) REFERENCES `items` (`item_id`),
  ADD CONSTRAINT `record_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
