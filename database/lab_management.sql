-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 07, 2026 at 11:54 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `lab_management`
--

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `student_name` varchar(100) DEFAULT NULL,
  `lab_name` varchar(50) DEFAULT NULL,
  `pc_number` varchar(20) DEFAULT NULL,
  `booking_date` date DEFAULT NULL,
  `booking_time` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `student_name`, `lab_name`, `pc_number`, `booking_date`, `booking_time`) VALUES
(1, 'Manikanta', '1', 'Pc101', '2026-05-08', '9 AM - 11 AM');

-- --------------------------------------------------------

--
-- Table structure for table `issues`
--

CREATE TABLE `issues` (
  `id` int(11) NOT NULL,
  `student_name` varchar(100) DEFAULT NULL,
  `lab_name` varchar(50) DEFAULT NULL,
  `pc_number` varchar(20) DEFAULT NULL,
  `issue_text` text DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `issues`
--

INSERT INTO `issues` (`id`, `student_name`, `lab_name`, `pc_number`, `issue_text`, `status`) VALUES
(1, 'Manikanta', '1', 'Pc101', 'Keyboard not working', 'Resolved');

-- --------------------------------------------------------

--
-- Table structure for table `labs`
--

CREATE TABLE `labs` (
  `id` int(11) NOT NULL,
  `lab_name` varchar(50) DEFAULT NULL,
  `total_systems` int(11) DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `labs`
--

INSERT INTO `labs` (`id`, `lab_name`, `total_systems`, `status`) VALUES
(1, 'Lab 1', 40, 'Available'),
(2, 'Lab 2', 35, 'Available'),
(3, 'Lab 3', 30, 'Available'),
(4, 'Lab 4', 45, 'Under Maintenance'),
(5, 'Lab 5', 50, 'Available'),
(6, 'Lab 6', 25, 'Available'),
(7, 'Lab 7', 40, 'Available'),
(8, 'Lab 8', 30, 'Available'),
(9, 'Lab 9', 35, 'Available'),
(10, 'Lab 10', 20, 'Available'),
(11, 'Lab 4', 45, 'Available');

-- --------------------------------------------------------

--
-- Table structure for table `lab_allocations`
--

CREATE TABLE `lab_allocations` (
  `id` int(11) NOT NULL,
  `branch` varchar(50) DEFAULT NULL,
  `year` varchar(20) DEFAULT NULL,
  `section` varchar(10) DEFAULT NULL,
  `lab_name` varchar(50) DEFAULT NULL,
  `allocation_date` date DEFAULT NULL,
  `time_slot` varchar(50) DEFAULT NULL,
  `faculty_name` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `software`
--

CREATE TABLE `software` (
  `id` int(11) NOT NULL,
  `lab_name` varchar(50) DEFAULT NULL,
  `software_name` varchar(100) DEFAULT NULL,
  `version` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `software`
--

INSERT INTO `software` (`id`, `lab_name`, `software_name`, `version`) VALUES
(1, 'Lab 1', 'Python', '3.12'),
(2, 'Lab 1', 'VS Code', '1.90'),
(3, 'Lab 2', 'Java', 'JDK 21'),
(4, 'Lab 2', 'NetBeans', '17'),
(5, 'Lab 3', 'C Language', 'GCC Compiler'),
(6, 'Lab 3', 'CodeBlocks', '20.03'),
(7, 'Lab 4', 'Python', '3.11'),
(8, 'Lab 4', 'Jupyter Notebook', '7.0'),
(9, 'Lab 5', 'PHP', '8.2'),
(10, 'Lab 5', 'XAMPP', '8.2'),
(11, 'Lab 6', 'JavaScript', 'ES6'),
(12, 'Lab 6', 'Node.js', '20'),
(13, 'Lab 7', 'MySQL', '8.0'),
(14, 'Lab 7', 'phpMyAdmin', '5.2'),
(15, 'Lab 8', 'Android Studio', '2024'),
(16, 'Lab 8', 'Kotlin', '1.9'),
(17, 'Lab 9', 'Arduino IDE', '2.3'),
(18, 'Lab 9', 'Embedded C', 'Latest'),
(19, 'Lab 10', 'Machine Learning', 'Python Libraries'),
(20, 'Lab 10', 'TensorFlow', '2.16');

-- --------------------------------------------------------

--
-- Table structure for table `systems`
--

CREATE TABLE `systems` (
  `id` int(11) NOT NULL,
  `lab_name` varchar(50) DEFAULT NULL,
  `pc_number` varchar(20) DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `systems`
--

INSERT INTO `systems` (`id`, `lab_name`, `pc_number`, `status`) VALUES
(1, 'Lab 1', 'Pc101', 'Working');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(100) DEFAULT NULL,
  `role` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`) VALUES
(1, 'Manikanta', 'mani123@gmail.com', 'Manu1234', 'student'),
(2, 'Manikanta Admin', 'maniadmin123@gmail.com', 'Manu1234', 'admin'),
(3, 'Manikanta', 'manifaculty123@gmail.com', 'Manu1234', 'faculty');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `issues`
--
ALTER TABLE `issues`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `labs`
--
ALTER TABLE `labs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `lab_allocations`
--
ALTER TABLE `lab_allocations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `software`
--
ALTER TABLE `software`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `systems`
--
ALTER TABLE `systems`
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
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `issues`
--
ALTER TABLE `issues`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `labs`
--
ALTER TABLE `labs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `lab_allocations`
--
ALTER TABLE `lab_allocations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `software`
--
ALTER TABLE `software`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `systems`
--
ALTER TABLE `systems`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
