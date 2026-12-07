-- phpMyAdmin SQL Dump
-- version 5.1.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:8889
-- Generation Time: Dec 07, 2026 at 01:17 AM
-- Server version: 5.7.24
-- PHP Version: 8.3.1

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `theater_production_system`
--
CREATE DATABASE IF NOT EXISTS `theater_production_system` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `theater_production_system`;

-- --------------------------------------------------------

--
-- Table structure for table `actor`
--

CREATE TABLE `actor` (
  `actor_id` int(11) NOT NULL,
  `first_name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(25) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `headshot_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `actor`
--

INSERT INTO `actor` (`actor_id`, `first_name`, `last_name`, `email`, `phone`, `headshot_image`) VALUES
(1, 'Jordan', 'Smith', 'jordan@example.com', '555-0101', NULL),
(2, 'Taylor', 'Brown', 'taylor@example.com', '555-0102', NULL),
(3, 'Morgan', 'Davis', 'morgan@example.com', '555-0103', NULL),
(4, 'Alex', 'Wilson', 'alex@example.com', '555-0104', NULL),
(5, 'Jamie', 'Johnson', 'jamie@example.com', '555-0105', NULL),
(6, 'Casey', 'Williams', 'casey@example.com', '555-0106', NULL),
(7, 'Riley', 'Jones', 'riley@example.com', '555-0107', NULL),
(8, 'Avery', 'Thomas', 'avery@example.com', '555-0108', NULL),
(9, 'Cameron', 'White', 'cameron@example.com', '555-0109', NULL),
(10, 'Sydney', 'Harris', 'sydney@example.com', '555-0110', NULL),
(11, 'Aubrey', 'Graham', 'drake@ovo.com', '1234567890', '');

-- --------------------------------------------------------

--
-- Table structure for table `costume`
--

CREATE TABLE `costume` (
  `costume_id` int(11) NOT NULL,
  `production_id` int(11) NOT NULL,
  `role_id` int(11) NOT NULL,
  `costume_name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `costume_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `costume`
--

INSERT INTO `costume` (`costume_id`, `production_id`, `role_id`, `costume_name`, `description`, `costume_image`) VALUES
(1, 1, 1, 'Royal Outfit', 'Traditional royal clothing', NULL),
(2, 2, 2, 'Juliet Dress', 'Renaissance dress', NULL),
(3, 3, 3, 'Royal Armor', 'Medieval costume', NULL),
(4, 4, 4, 'Lion Costume', 'Animal-inspired costume', NULL),
(5, 5, 5, 'Witch Costume', 'Black fantasy dress', NULL),
(6, 6, 6, 'Jazz Dress', '1920s inspired dress', NULL),
(7, 7, 7, 'Red Dress', 'Classic red costume', NULL),
(8, 8, 8, 'Stage Gown', 'Performance gown', NULL),
(9, 9, 9, 'Retro Dress', '1960s inspired outfit', NULL),
(10, 10, 10, 'Dorothy Outfit', 'Fantasy adventure costume', NULL),
(11, 10, 10, 'test', 'test', '');

-- --------------------------------------------------------

--
-- Table structure for table `performance`
--

CREATE TABLE `performance` (
  `performance_id` int(11) NOT NULL,
  `production_id` int(11) NOT NULL,
  `performance_date` date NOT NULL,
  `performance_time` time NOT NULL,
  `location` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `performance`
--

INSERT INTO `performance` (`performance_id`, `production_id`, `performance_date`, `performance_time`, `location`) VALUES
(1, 1, '2027-01-10', '19:00:00', 'Main Theater'),
(2, 2, '2027-01-11', '19:00:00', 'Main Theater'),
(3, 3, '2027-01-12', '19:00:00', 'Main Theater'),
(4, 4, '2027-01-13', '18:00:00', 'Main Theater'),
(5, 5, '2027-01-14', '19:00:00', 'Main Theater'),
(6, 6, '2027-01-15', '20:00:00', 'Main Theater'),
(7, 7, '2027-01-16', '15:00:00', 'Main Theater'),
(8, 8, '2027-01-17', '19:00:00', 'Main Theater'),
(9, 9, '2027-01-18', '18:00:00', 'Main Theater'),
(10, 10, '2027-01-19', '19:00:00', 'Main Theater');

-- --------------------------------------------------------

--
-- Table structure for table `production`
--

CREATE TABLE `production` (
  `production_id` int(11) NOT NULL,
  `production_name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `poster_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `production`
--

INSERT INTO `production` (`production_id`, `production_name`, `description`, `poster_image`) VALUES
(1, 'Hamlet', 'A Shakespeare tragedy.', 'images/theater.jpg'),
(2, 'Romeo and Juliet', 'A romantic tragedy.', 'images/theater.jpg'),
(3, 'Macbeth', 'A story of ambition and power.', 'images/theater.jpg'),
(4, 'The Lion King', 'A musical adventure with family.', 'images/theater.jpg'),
(5, 'Wicked', 'A fantasy musical.', 'images/theater.jpg'),
(6, 'Chicago', 'A musical crime drama.', 'images/theater.jpg'),
(7, 'Annie', 'A family musical.', 'images/theater.jpg'),
(8, 'Dreamgirls', 'A musical about fame.', 'images/theater.jpg'),
(9, 'Hairspray', 'A musical comedy.', 'images/theater.jpg'),
(10, 'The Wiz', 'A magical musical adventure.', 'images/theater.jpg'),
(11, 'Cinderella', 'A magical fairytale', 'images/theater.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `rehearsal`
--

CREATE TABLE `rehearsal` (
  `rehearsal_id` int(11) NOT NULL,
  `production_id` int(11) NOT NULL,
  `rehearsal_date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `location` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `rehearsal`
--

INSERT INTO `rehearsal` (`rehearsal_id`, `production_id`, `rehearsal_date`, `start_time`, `end_time`, `location`) VALUES
(1, 1, '2026-12-10', '10:00:00', '12:00:00', 'Studio A'),
(2, 2, '2026-12-11', '11:00:00', '13:00:00', 'Studio B'),
(3, 3, '2026-12-12', '12:00:00', '14:00:00', 'Studio A'),
(4, 4, '2026-12-13', '13:00:00', '15:00:00', 'Main Stage'),
(5, 5, '2026-12-14', '14:00:00', '16:00:00', 'Studio B'),
(6, 6, '2026-12-15', '15:00:00', '17:00:00', 'Studio A'),
(7, 7, '2026-12-16', '10:00:00', '12:00:00', 'Main Stage'),
(8, 8, '2026-12-17', '11:00:00', '13:00:00', 'Studio B'),
(9, 9, '2026-12-18', '12:00:00', '14:00:00', 'Studio A'),
(10, 10, '2026-12-19', '13:00:00', '15:00:00', 'Main Stage'),
(11, 4, '2026-12-25', '12:12:00', '14:04:00', 'tba');

-- --------------------------------------------------------

--
-- Table structure for table `role`
--

CREATE TABLE `role` (
  `role_id` int(11) NOT NULL,
  `production_id` int(11) NOT NULL,
  `role_name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `actor_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role`
--

INSERT INTO `role` (`role_id`, `production_id`, `role_name`, `description`, `actor_id`) VALUES
(1, 1, 'Hamlet', 'Lead character', 1),
(2, 2, 'Juliet', 'Lead character', 2),
(3, 3, 'Macbeth', 'Lead character', 3),
(4, 4, 'Simba', 'Lead character', 4),
(5, 5, 'Elphaba', 'Lead character', 5),
(6, 6, 'Roxie', 'Lead character', 6),
(7, 7, 'Annie', 'Lead character', 7),
(8, 8, 'Effie', 'Lead character', 8),
(9, 9, 'Tracy', 'Lead character', 9),
(10, 10, 'Dorothy', 'Lead character', 10),
(11, 6, 'Test', 'test', 11);

-- --------------------------------------------------------

--
-- Table structure for table `ticketsale`
--

CREATE TABLE `ticketsale` (
  `ticket_sale_id` int(11) NOT NULL,
  `performance_id` int(11) NOT NULL,
  `ticket_price` decimal(10,2) NOT NULL,
  `quantity_sold` int(11) NOT NULL,
  `sale_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `ticketsale`
--

INSERT INTO `ticketsale` (`ticket_sale_id`, `performance_id`, `ticket_price`, `quantity_sold`, `sale_date`) VALUES
(1, 1, '25.00', 50, '2026-12-01'),
(2, 2, '30.00', 45, '2026-12-01'),
(3, 3, '25.00', 35, '2026-12-02'),
(4, 4, '40.00', 80, '2026-12-02'),
(5, 5, '45.00', 90, '2026-12-03'),
(6, 6, '35.00', 60, '2026-12-03'),
(7, 7, '20.00', 55, '2026-12-04'),
(8, 8, '40.00', 75, '2026-12-04'),
(9, 9, '30.00', 65, '2026-12-05'),
(10, 10, '35.00', 70, '2026-12-05');

-- --------------------------------------------------------

--
-- Table structure for table `useraccount`
--

CREATE TABLE `useraccount` (
  `user_id` int(11) NOT NULL,
  `actor_id` int(11) DEFAULT NULL,
  `first_name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password_hash` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `account_role` enum('Actor','Director','Administrator') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Actor',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `useraccount`
--

INSERT INTO `useraccount` (`user_id`, `actor_id`, `first_name`, `last_name`, `email`, `password_hash`, `account_role`, `created_at`) VALUES
(1, NULL, 'Test', 'Actor', 'testactor2@example.com', '$2y$10$wIGoBk/AnSFd/bHJ2RWmHuQ.klM6/NsPHSEVdhllPXC9R51epWgZO', 'Actor', '2026-12-06 23:35:43'),
(3, NULL, 'Test', 'Actors', 'testactor3@example.com', '$2y$10$sf4mJ.AaHmAgwluXshNlqemZiVtTHyOtHSGG5zEyLAQ36Qe2CNybC', 'Actor', '2026-12-06 23:37:44'),
(4, NULL, 'Test', 'Demo', 'test@test.com', '$2y$10$5E5yFdBLX6vLbGK3RC7DQOWsB0SMjTZjIhez.zE5V7XqomzfzmWHi', 'Actor', '2026-12-07 00:29:27'),
(5, 1, 'Jordan', 'Smith', 'jordan@example.com', '$2y$10$Unpd16M8yyiOdHS/ZHw.aejVcmuUIuHzFo5gI1W1n9MgB2skJPSbm', 'Actor', '2026-12-07 00:43:51'),
(6, 2, 'Taylor', 'Brown', 'taylor@example.com', '$2y$10$Unpd16M8yyiOdHS/ZHw.aejVcmuUIuHzFo5gI1W1n9MgB2skJPSbm', 'Actor', '2026-12-07 00:43:51'),
(7, 3, 'Morgan', 'Davis', 'morgan@example.com', '$2y$10$Unpd16M8yyiOdHS/ZHw.aejVcmuUIuHzFo5gI1W1n9MgB2skJPSbm', 'Actor', '2026-12-07 00:43:51'),
(8, 4, 'Alex', 'Wilson', 'alex@example.com', '$2y$10$Unpd16M8yyiOdHS/ZHw.aejVcmuUIuHzFo5gI1W1n9MgB2skJPSbm', 'Actor', '2026-12-07 00:43:51'),
(9, 5, 'Jamie', 'Johnson', 'jamie@example.com', '$2y$10$Unpd16M8yyiOdHS/ZHw.aejVcmuUIuHzFo5gI1W1n9MgB2skJPSbm', 'Actor', '2026-12-07 00:43:51'),
(10, 6, 'Casey', 'Williams', 'casey@example.com', '$2y$10$Unpd16M8yyiOdHS/ZHw.aejVcmuUIuHzFo5gI1W1n9MgB2skJPSbm', 'Actor', '2026-12-07 00:43:51'),
(11, 7, 'Riley', 'Jones', 'riley@example.com', '$2y$10$Unpd16M8yyiOdHS/ZHw.aejVcmuUIuHzFo5gI1W1n9MgB2skJPSbm', 'Actor', '2026-12-07 00:43:51'),
(12, 8, 'Avery', 'Thomas', 'avery@example.com', '$2y$10$Unpd16M8yyiOdHS/ZHw.aejVcmuUIuHzFo5gI1W1n9MgB2skJPSbm', 'Actor', '2026-12-07 00:43:51'),
(13, NULL, 'Demo', 'Director', 'director@example.com', '$2y$10$Unpd16M8yyiOdHS/ZHw.aejVcmuUIuHzFo5gI1W1n9MgB2skJPSbm', 'Director', '2026-12-07 00:43:51'),
(14, NULL, 'Demo', 'Admin', 'admin@example.com', '$2y$10$Unpd16M8yyiOdHS/ZHw.aejVcmuUIuHzFo5gI1W1n9MgB2skJPSbm', 'Administrator', '2026-12-07 00:43:51');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `actor`
--
ALTER TABLE `actor`
  ADD PRIMARY KEY (`actor_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `costume`
--
ALTER TABLE `costume`
  ADD PRIMARY KEY (`costume_id`),
  ADD KEY `production_id` (`production_id`),
  ADD KEY `role_id` (`role_id`,`production_id`);

--
-- Indexes for table `performance`
--
ALTER TABLE `performance`
  ADD PRIMARY KEY (`performance_id`),
  ADD KEY `production_id` (`production_id`);

--
-- Indexes for table `production`
--
ALTER TABLE `production`
  ADD PRIMARY KEY (`production_id`);

--
-- Indexes for table `rehearsal`
--
ALTER TABLE `rehearsal`
  ADD PRIMARY KEY (`rehearsal_id`),
  ADD KEY `production_id` (`production_id`);

--
-- Indexes for table `role`
--
ALTER TABLE `role`
  ADD PRIMARY KEY (`role_id`),
  ADD UNIQUE KEY `role_id` (`role_id`,`production_id`),
  ADD KEY `production_id` (`production_id`),
  ADD KEY `actor_id` (`actor_id`);

--
-- Indexes for table `ticketsale`
--
ALTER TABLE `ticketsale`
  ADD PRIMARY KEY (`ticket_sale_id`),
  ADD KEY `performance_id` (`performance_id`);

--
-- Indexes for table `useraccount`
--
ALTER TABLE `useraccount`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `actor_id` (`actor_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `actor`
--
ALTER TABLE `actor`
  MODIFY `actor_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `costume`
--
ALTER TABLE `costume`
  MODIFY `costume_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `performance`
--
ALTER TABLE `performance`
  MODIFY `performance_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `production`
--
ALTER TABLE `production`
  MODIFY `production_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `rehearsal`
--
ALTER TABLE `rehearsal`
  MODIFY `rehearsal_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `role`
--
ALTER TABLE `role`
  MODIFY `role_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `ticketsale`
--
ALTER TABLE `ticketsale`
  MODIFY `ticket_sale_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `useraccount`
--
ALTER TABLE `useraccount`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `costume`
--
ALTER TABLE `costume`
  ADD CONSTRAINT `costume_ibfk_1` FOREIGN KEY (`production_id`) REFERENCES `production` (`production_id`),
  ADD CONSTRAINT `costume_ibfk_2` FOREIGN KEY (`role_id`,`production_id`) REFERENCES `role` (`role_id`, `production_id`);

--
-- Constraints for table `performance`
--
ALTER TABLE `performance`
  ADD CONSTRAINT `performance_ibfk_1` FOREIGN KEY (`production_id`) REFERENCES `production` (`production_id`);

--
-- Constraints for table `rehearsal`
--
ALTER TABLE `rehearsal`
  ADD CONSTRAINT `rehearsal_ibfk_1` FOREIGN KEY (`production_id`) REFERENCES `production` (`production_id`);

--
-- Constraints for table `role`
--
ALTER TABLE `role`
  ADD CONSTRAINT `role_ibfk_1` FOREIGN KEY (`production_id`) REFERENCES `production` (`production_id`),
  ADD CONSTRAINT `role_ibfk_2` FOREIGN KEY (`actor_id`) REFERENCES `actor` (`actor_id`);

--
-- Constraints for table `ticketsale`
--
ALTER TABLE `ticketsale`
  ADD CONSTRAINT `ticketsale_ibfk_1` FOREIGN KEY (`performance_id`) REFERENCES `performance` (`performance_id`);

--
-- Constraints for table `useraccount`
--
ALTER TABLE `useraccount`
  ADD CONSTRAINT `useraccount_ibfk_1` FOREIGN KEY (`actor_id`) REFERENCES `actor` (`actor_id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
