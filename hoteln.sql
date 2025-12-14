-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Dec 13, 2025 at 01:34 PM
-- Server version: 9.1.0
-- PHP Version: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `hoteln`
--

-- --------------------------------------------------------

--
-- Table structure for table `housekeeping_requests`
--

DROP TABLE IF EXISTS `housekeeping_requests`;
CREATE TABLE IF NOT EXISTS `housekeeping_requests` (
  `request_id` int NOT NULL AUTO_INCREMENT,
  `user_id` bigint NOT NULL,
  `reservation_id` int DEFAULT NULL,
  `room_number` varchar(10) NOT NULL,
  `request_type` enum('cleaning','towels','toiletries','other') DEFAULT 'cleaning',
  `description` text,
  `priority` enum('low','medium','high') DEFAULT 'medium',
  `status` enum('pending','in_progress','completed','cancelled') DEFAULT 'pending',
  `requested_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `completed_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`request_id`),
  KEY `user_id` (`user_id`),
  KEY `reservation_id` (`reservation_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `housekeeping_requests`
--

INSERT INTO `housekeeping_requests` (`request_id`, `user_id`, `reservation_id`, `room_number`, `request_type`, `description`, `priority`, `status`, `requested_at`, `completed_at`) VALUES
(1, 2, NULL, '101', 'towels', 'Just provide towels', 'low', 'pending', '2025-12-13 12:22:43', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `reservations`
--

DROP TABLE IF EXISTS `reservations`;
CREATE TABLE IF NOT EXISTS `reservations` (
  `reservation_id` int NOT NULL AUTO_INCREMENT,
  `user_id` bigint NOT NULL,
  `room_id` int NOT NULL,
  `check_in` date NOT NULL,
  `check_out` date NOT NULL,
  `guests` int DEFAULT '1',
  `total_amount` decimal(10,2) NOT NULL,
  `payment_status` enum('pending','paid','cancelled') DEFAULT 'pending',
  `reservation_status` enum('hold','confirmed','cancelled','completed') DEFAULT 'hold',
  `hold_until` datetime DEFAULT NULL,
  `special_requests` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`reservation_id`),
  KEY `user_id` (`user_id`),
  KEY `room_id` (`room_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `rooms`
--

DROP TABLE IF EXISTS `rooms`;
CREATE TABLE IF NOT EXISTS `rooms` (
  `room_id` int NOT NULL AUTO_INCREMENT,
  `room_number` varchar(10) NOT NULL,
  `room_type` varchar(50) NOT NULL,
  `description` text,
  `price_per_night` decimal(10,2) NOT NULL,
  `max_occupancy` int DEFAULT '2',
  `status` enum('available','occupied','maintenance') DEFAULT 'available',
  `amenities` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`room_id`),
  UNIQUE KEY `room_number` (`room_number`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `rooms`
--

INSERT INTO `rooms` (`room_id`, `room_number`, `room_type`, `description`, `price_per_night`, `max_occupancy`, `status`, `amenities`, `created_at`) VALUES
(1, '101', 'Standard', 'Comfortable standard room with city view', 89.00, 2, 'available', 'WiFi, TV, AC, Mini Bar', '2025-12-12 15:13:08'),
(2, '102', 'Standard', 'Comfortable standard room with city view', 89.00, 2, 'available', 'WiFi, TV, AC, Mini Bar', '2025-12-12 15:13:08'),
(3, '201', 'Deluxe', 'Spacious deluxe room with balcony', 149.00, 3, 'available', 'WiFi, TV, AC, Mini Bar, Balcony, Coffee Maker', '2025-12-12 15:13:08'),
(4, '202', 'Deluxe', 'Spacious deluxe room with balcony', 149.00, 3, 'available', 'WiFi, TV, AC, Mini Bar, Balcony, Coffee Maker', '2025-12-12 15:13:08'),
(5, '301', 'Suite', 'Luxurious suite with living area', 249.00, 4, 'available', 'WiFi, TV, AC, Mini Bar, Balcony, Coffee Maker, Living Room, Jacuzzi', '2025-12-12 15:13:08'),
(6, '302', 'Suite', 'Luxurious suite with living area', 249.00, 4, 'available', 'WiFi, TV, AC, Mini Bar, Balcony, Coffee Maker, Living Room, Jacuzzi', '2025-12-12 15:13:08');

-- --------------------------------------------------------

--
-- Table structure for table `room_service_orders`
--

DROP TABLE IF EXISTS `room_service_orders`;
CREATE TABLE IF NOT EXISTS `room_service_orders` (
  `order_id` int NOT NULL AUTO_INCREMENT,
  `user_id` bigint NOT NULL,
  `reservation_id` int DEFAULT NULL,
  `room_number` varchar(10) NOT NULL,
  `items` text NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `delivery_time` datetime DEFAULT NULL,
  `special_instructions` text,
  `status` enum('pending','preparing','out_for_delivery','delivered','cancelled') DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`order_id`),
  KEY `user_id` (`user_id`),
  KEY `reservation_id` (`reservation_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `room_service_orders`
--

INSERT INTO `room_service_orders` (`order_id`, `user_id`, `reservation_id`, `room_number`, `items`, `total_amount`, `delivery_time`, `special_instructions`, `status`, `created_at`, `updated_at`) VALUES
(1, 2, NULL, '101', '5 plates of fried rice', 100.00, '2025-12-13 09:30:00', 'No further instructions', 'pending', '2025-12-13 12:29:18', '2025-12-13 12:29:18');

-- --------------------------------------------------------

--
-- Table structure for table `spa_bookings`
--

DROP TABLE IF EXISTS `spa_bookings`;
CREATE TABLE IF NOT EXISTS `spa_bookings` (
  `booking_id` int NOT NULL AUTO_INCREMENT,
  `user_id` bigint NOT NULL,
  `reservation_id` int DEFAULT NULL,
  `service_type` varchar(100) NOT NULL,
  `booking_date` date NOT NULL,
  `booking_time` time NOT NULL,
  `duration` int DEFAULT '60',
  `guests` int DEFAULT '1',
  `total_amount` decimal(10,2) NOT NULL,
  `payment_status` enum('pending','paid','cancelled') DEFAULT 'pending',
  `status` enum('pending','confirmed','completed','cancelled') DEFAULT 'pending',
  `special_requests` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`booking_id`),
  KEY `user_id` (`user_id`),
  KEY `reservation_id` (`reservation_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `spa_bookings`
--

INSERT INTO `spa_bookings` (`booking_id`, `user_id`, `reservation_id`, `service_type`, `booking_date`, `booking_time`, `duration`, `guests`, `total_amount`, `payment_status`, `status`, `special_requests`, `created_at`, `updated_at`) VALUES
(1, 2, NULL, 'Swedish Massage', '2025-12-14', '08:00:00', 60, 1, 80000.00, 'pending', 'pending', '', '2025-12-13 13:30:10', '2025-12-13 13:30:10');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `user_id` bigint NOT NULL AUTO_INCREMENT,
  `user_email` varchar(255) NOT NULL,
  `user_name` varchar(255) NOT NULL,
  `user_password` varchar(255) NOT NULL,
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `user_email` (`user_email`),
  KEY `user_name` (`user_name`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `user_email`, `user_name`, `user_password`) VALUES
(1, 'joy@doe.com', 'Joy Doe', '$2y$10$vZJy7y4uqQQTRN3zdi2RE.5ZJJzGEEPnzEjFXm4nEOx023XQ2Qe..'),
(2, 'justinxplicit@gmail.com', 'Newuser', '$2y$10$RcUtFCJzp5OwPmYMZ8Y8K.LSJP8mQ8JeH09Ibo7lF3jwLf.T/Ysbu');

--
-- Constraints for dumped tables
--

--
-- Constraints for table `housekeeping_requests`
--
ALTER TABLE `housekeeping_requests`
  ADD CONSTRAINT `housekeeping_requests_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `housekeeping_requests_ibfk_2` FOREIGN KEY (`reservation_id`) REFERENCES `reservations` (`reservation_id`) ON DELETE SET NULL;

--
-- Constraints for table `reservations`
--
ALTER TABLE `reservations`
  ADD CONSTRAINT `reservations_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reservations_ibfk_2` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`room_id`) ON DELETE CASCADE;

--
-- Constraints for table `room_service_orders`
--
ALTER TABLE `room_service_orders`
  ADD CONSTRAINT `room_service_orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `room_service_orders_ibfk_2` FOREIGN KEY (`reservation_id`) REFERENCES `reservations` (`reservation_id`) ON DELETE SET NULL;

--
-- Constraints for table `spa_bookings`
--
ALTER TABLE `spa_bookings`
  ADD CONSTRAINT `spa_bookings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `spa_bookings_ibfk_2` FOREIGN KEY (`reservation_id`) REFERENCES `reservations` (`reservation_id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
