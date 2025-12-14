-- HOTEL MANAGEMENT SYSTEM DATABASE SCHEMA

-- (A) USERS TABLE (Already exists, but including for reference)
CREATE TABLE IF NOT EXISTS `users` (
  `user_id` bigint(20) NOT NULL AUTO_INCREMENT,
  `user_email` varchar(255) NOT NULL,
  `user_name` varchar(255) NOT NULL,
  `user_password` varchar(255) NOT NULL,
  `user_role` varchar(50) DEFAULT 'customer',
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `user_email` (`user_email`),
  KEY `user_name` (`user_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- (B) ROOMS TABLE
CREATE TABLE IF NOT EXISTS `rooms` (
  `room_id` int(11) NOT NULL AUTO_INCREMENT,
  `room_number` varchar(10) NOT NULL,
  `room_type` varchar(50) NOT NULL,
  `description` text,
  `price_per_night` decimal(10,2) NOT NULL,
  `max_occupancy` int(11) DEFAULT 2,
  `status` enum('available','occupied','maintenance') DEFAULT 'available',
  `amenities` text,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`room_id`),
  UNIQUE KEY `room_number` (`room_number`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- (C) RESERVATIONS TABLE (with Hold Now Pay Later support)
CREATE TABLE IF NOT EXISTS `reservations` (
  `reservation_id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) NOT NULL,
  `room_id` int(11) NOT NULL,
  `check_in` date NOT NULL,
  `check_out` date NOT NULL,
  `guests` int(11) DEFAULT 1,
  `total_amount` decimal(10,2) NOT NULL,
  `payment_status` enum('pending','paid','cancelled') DEFAULT 'pending',
  `reservation_status` enum('hold','confirmed','cancelled','completed') DEFAULT 'hold',
  `hold_until` datetime DEFAULT NULL,
  `special_requests` text,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`reservation_id`),
  KEY `user_id` (`user_id`),
  KEY `room_id` (`room_id`),
  FOREIGN KEY (`user_id`) REFERENCES `users`(`user_id`) ON DELETE CASCADE,
  FOREIGN KEY (`room_id`) REFERENCES `rooms`(`room_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- (D) HOUSEKEEPING REQUESTS TABLE
CREATE TABLE IF NOT EXISTS `housekeeping_requests` (
  `request_id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) NOT NULL,
  `reservation_id` int(11) DEFAULT NULL,
  `room_number` varchar(10) NOT NULL,
  `request_type` enum('cleaning','towels','toiletries','other') DEFAULT 'cleaning',
  `description` text,
  `priority` enum('low','medium','high') DEFAULT 'medium',
  `status` enum('pending','in_progress','completed','cancelled') DEFAULT 'pending',
  `requested_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `completed_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`request_id`),
  KEY `user_id` (`user_id`),
  KEY `reservation_id` (`reservation_id`),
  FOREIGN KEY (`user_id`) REFERENCES `users`(`user_id`) ON DELETE CASCADE,
  FOREIGN KEY (`reservation_id`) REFERENCES `reservations`(`reservation_id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- (E) ROOM SERVICE ORDERS TABLE
CREATE TABLE IF NOT EXISTS `room_service_orders` (
  `order_id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) NOT NULL,
  `reservation_id` int(11) DEFAULT NULL,
  `room_number` varchar(10) NOT NULL,
  `items` text NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `delivery_time` datetime DEFAULT NULL,
  `special_instructions` text,
  `status` enum('pending','preparing','out_for_delivery','delivered','cancelled') DEFAULT 'pending',
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`order_id`),
  KEY `user_id` (`user_id`),
  KEY `reservation_id` (`reservation_id`),
  FOREIGN KEY (`user_id`) REFERENCES `users`(`user_id`) ON DELETE CASCADE,
  FOREIGN KEY (`reservation_id`) REFERENCES `reservations`(`reservation_id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- (F) SPA BOOKINGS TABLE
CREATE TABLE IF NOT EXISTS `spa_bookings` (
  `booking_id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) NOT NULL,
  `reservation_id` int(11) DEFAULT NULL,
  `service_type` varchar(100) NOT NULL,
  `booking_date` date NOT NULL,
  `booking_time` time NOT NULL,
  `duration` int(11) DEFAULT 60,
  `guests` int(11) DEFAULT 1,
  `total_amount` decimal(10,2) NOT NULL,
  `payment_status` enum('pending','paid','cancelled') DEFAULT 'pending',
  `status` enum('pending','confirmed','completed','cancelled') DEFAULT 'pending',
  `special_requests` text,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`booking_id`),
  KEY `user_id` (`user_id`),
  KEY `reservation_id` (`reservation_id`),
  FOREIGN KEY (`user_id`) REFERENCES `users`(`user_id`) ON DELETE CASCADE,
  FOREIGN KEY (`reservation_id`) REFERENCES `reservations`(`reservation_id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- (G) INSERT SAMPLE ROOMS
INSERT INTO `rooms` (`room_number`, `room_type`, `description`, `price_per_night`, `max_occupancy`, `amenities`) VALUES
('101', 'Standard', 'Comfortable standard room with city view', 89.00, 2, 'WiFi, TV, AC, Mini Bar'),
('102', 'Standard', 'Comfortable standard room with city view', 89.00, 2, 'WiFi, TV, AC, Mini Bar'),
('201', 'Deluxe', 'Spacious deluxe room with balcony', 149.00, 3, 'WiFi, TV, AC, Mini Bar, Balcony, Coffee Maker'),
('202', 'Deluxe', 'Spacious deluxe room with balcony', 149.00, 3, 'WiFi, TV, AC, Mini Bar, Balcony, Coffee Maker'),
('301', 'Suite', 'Luxurious suite with living area', 249.00, 4, 'WiFi, TV, AC, Mini Bar, Balcony, Coffee Maker, Living Room, Jacuzzi'),
('302', 'Suite', 'Luxurious suite with living area', 249.00, 4, 'WiFi, TV, AC, Mini Bar, Balcony, Coffee Maker, Living Room, Jacuzzi');

