-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 01, 2027 at 08:21 AM
-- Server version: 10.11.20-MariaDB
-- PHP Version: 8.6.1

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `staynest_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_activity_logs`
--

CREATE TABLE `admin_activity_logs` (
  `id` int(11) NOT NULL,
  `admin_id` int(11) DEFAULT NULL,
  `action` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin_activity_logs`
--

INSERT INTO `admin_activity_logs` (`id`, `admin_id`, `action`, `description`, `created_at`) VALUES
(1, 1, 'Added Property', 'Added property: Sunrise Student PG (Property ID: 7)', '2026-12-29 17:35:07'),
(2, 1, 'Updated Property', 'Updated property: Sunrise Student PG (Property ID: 7)', '2026-12-29 17:37:37'),
(3, 1, 'Deleted Property', 'Deleted property: Sunrise Student PG (Property ID: 7)', '2026-12-29 17:39:14'),
(4, 1, 'Added Property', 'Added property: JEETENDRA SIRVI (Property ID: 8)', '2026-12-29 18:27:53'),
(5, 1, 'Sent Notification', 'Sent notification: 1541415 (Recipients: 1)', '2026-12-29 18:31:01');

-- --------------------------------------------------------

--
-- Table structure for table `amenities`
--

CREATE TABLE `amenities` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `amenities`
--

INSERT INTO `amenities` (`id`, `name`) VALUES
(9, '24/7 Security'),
(3, 'AC'),
(8, 'Attached Bathroom'),
(2, 'Food'),
(4, 'Laundry'),
(5, 'Parking'),
(6, 'Power Backup'),
(7, 'Study Table'),
(1, 'WiFi');

-- --------------------------------------------------------

--
-- Table structure for table `interested_users`
--

CREATE TABLE `interested_users` (
  `user_id` int(11) NOT NULL,
  `property_id` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `interested_users`
--

INSERT INTO `interested_users` (`user_id`, `property_id`, `created_at`) VALUES
(2, 1, '2026-12-29 17:05:26'),
(2, 5, '2026-12-29 17:07:42');

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `properties`
--

CREATE TABLE `properties` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `city` varchar(100) NOT NULL,
  `location` varchar(255) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `gender` varchar(20) NOT NULL,
  `rating` decimal(2,1) DEFAULT 0.0,
  `room_type` varchar(50) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(500) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `owner_name` varchar(100) DEFAULT NULL,
  `owner_phone` varchar(15) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `properties`
--

INSERT INTO `properties` (`id`, `name`, `city`, `location`, `price`, `gender`, `rating`, `room_type`, `description`, `image`, `created_at`, `owner_name`, `owner_phone`) VALUES
(1, 'Comfort Living PG', 'Vadodara', 'Near Parul University', 5500.00, 'Male', 4.5, 'Shared Room', 'Comfortable student accommodation with WiFi, food and security.', 'https://images.unsplash.com/photo-1555854877-bab0e564b8d5?w=800', '2026-12-29 13:52:25', NULL, NULL),
(2, 'Green Valley Residency', 'Ahmedabad', 'Near University Area', 8000.00, 'Female', 4.7, 'Private Room', 'Peaceful accommodation with modern amenities.', 'https://images.unsplash.com/photo-1611892440504-42a792e24d32?w=800', '2026-12-29 13:52:25', NULL, NULL),
(3, 'Student Comfort House', 'Surat', 'Near College Road', 6000.00, 'Male', 4.3, 'Double Sharing', 'Affordable accommodation for students.', 'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=800', '2026-12-29 13:52:25', NULL, NULL),
(4, 'Royal Student Stay', 'Vadodara', 'Near Akota', 7500.00, 'Any', 4.6, 'Double Sharing', 'Well-maintained rooms with food and laundry facilities.', 'https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?w=800', '2026-12-29 13:52:25', NULL, NULL),
(5, 'Peaceful Girls Residency', 'Rajkot', 'University Road', 6500.00, 'Female', 4.4, 'Shared Room', 'Student-friendly accommodation with WiFi and security.', 'https://images.unsplash.com/photo-1616594039964-ae9021a400a0?w=800', '2026-12-29 13:52:25', NULL, NULL),
(8, 'JEETENDRA SIRVI', 'Vadodara', 'Near Parul University', 100000.00, 'Male', 4.0, 'Shared Room', 'add', 'https://www.google.com/search?sca_esv=c94f0ac440078868&sxsrf=AKL5yDjfPPiiUTermj9KKVleFF8FcN_NMg:1798562658648&udm=2&fbs=ACAhTvwdifjn2dKXmjtOfBxVFl_koHVe5RLSnJlTH2QYaq_YVdbYfq_upmJPcFgYr-v9gSTAIQEOuzyhFqt8W8FJFzaCBHHB7ccG-C-SKFvWqUwLna5RNB-ZMFcFtQDobhylwIdqe_NxiVyTrm_CTUxCi56_yZTWQ4CI3Vtks2zV7Ht7-hqRmKCoZDRqIqWeTPBcepNktDD6BObVm5sZaAYHycrZfZwVfw&q=shop+images&sa=X&sqi=2&ved=2ahUKEwitwv-CiPmYAxUPVmwGHaNTLmcQtKgLegQIEhAB&biw=1397&bih=670&dpr=1.38#sv=CAMSURoyKhBlLTdtMkZmUWpKWVJjRHpNMg43bTJGZlFqSllSY', '2026-12-29 18:27:53', '12313', '444444444444');

-- --------------------------------------------------------

--
-- Table structure for table `property_amenities`
--

CREATE TABLE `property_amenities` (
  `property_id` int(11) NOT NULL,
  `amenity_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `property_amenities`
--

INSERT INTO `property_amenities` (`property_id`, `amenity_id`) VALUES
(1, 1),
(1, 2),
(1, 3),
(2, 1),
(2, 4);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `role` enum('student','admin') NOT NULL DEFAULT 'student',
  `profile_photo` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `phone`, `created_at`, `role`, `profile_photo`) VALUES
(1, 'Jitendra', 'jitendrachoudhary5656@gmail.com', '$2y$12$8hMZ2Elv4sUfR9qct6id7exh7i4j00/h4DXTKo2s7PGNUAoLn2e4a', '8356915006', '2026-12-29 14:15:29', 'admin', 'bcb22cc123d1b5a8e727d117f7a9f9a1.webp'),
(2, 'student', 'studenttest@gmail.com', '$2y$12$7Tdj7XwQ.fzCBKuEH7/7Sukv.l6xSdU34DfoiVQIXgclsvePtj1F.', '9876543210', '2026-12-29 16:59:29', 'student', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_activity_logs`
--
ALTER TABLE `admin_activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `admin_id` (`admin_id`);

--
-- Indexes for table `amenities`
--
ALTER TABLE `amenities`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `interested_users`
--
ALTER TABLE `interested_users`
  ADD PRIMARY KEY (`user_id`,`property_id`),
  ADD KEY `property_id` (`property_id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `properties`
--
ALTER TABLE `properties`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `property_amenities`
--
ALTER TABLE `property_amenities`
  ADD PRIMARY KEY (`property_id`,`amenity_id`),
  ADD KEY `amenity_id` (`amenity_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_activity_logs`
--
ALTER TABLE `admin_activity_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `amenities`
--
ALTER TABLE `amenities`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `properties`
--
ALTER TABLE `properties`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `admin_activity_logs`
--
ALTER TABLE `admin_activity_logs`
  ADD CONSTRAINT `admin_activity_logs_ibfk_1` FOREIGN KEY (`admin_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `interested_users`
--
ALTER TABLE `interested_users`
  ADD CONSTRAINT `interested_users_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `interested_users_ibfk_2` FOREIGN KEY (`property_id`) REFERENCES `properties` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `property_amenities`
--
ALTER TABLE `property_amenities`
  ADD CONSTRAINT `property_amenities_ibfk_1` FOREIGN KEY (`property_id`) REFERENCES `properties` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `property_amenities_ibfk_2` FOREIGN KEY (`amenity_id`) REFERENCES `amenities` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
