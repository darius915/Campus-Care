-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 05, 2025 at 11:40 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `kabarak_finance`
--

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--

CREATE TABLE `audit_logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `action` varchar(100) NOT NULL,
  `details` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `audit_logs`
--

INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES
(1, 2, 'Student registered', 'methur (bscsf/mg/2006/09/20)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-05 07:54:05'),
(2, 2, 'Login successful', 'Role: student', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-05 07:54:18'),
(3, 2, 'Loan applied', 'Ksh 1000', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-05 07:56:22'),
(4, 2, 'User logged out', '', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-05 07:56:34'),
(5, 1, 'Login successful', 'Role: kabarak_admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-05 08:00:57'),
(6, 1, 'User logged out', '', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-05 08:35:47'),
(7, 2, 'Login successful', 'Role: student', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-05 08:36:13'),
(8, 2, 'Loan applied', 'Ksh 16000', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-05 08:36:52'),
(9, 2, 'User logged out', '', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-05 08:37:10'),
(10, 1, 'Login successful', 'Role: kabarak_admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-05 08:37:30'),
(11, 1, 'User logged out', '', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-05 08:37:45'),
(12, 2, 'Login successful', 'Role: student', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-05 08:37:55'),
(13, 2, 'User logged out', '', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-05 08:38:15'),
(14, 1, 'Login successful', 'Role: kabarak_admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-05 08:38:28'),
(15, 1, 'Loan approved', 'ID #2, Ksh 16,000.00', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-05 08:41:48'),
(16, 1, 'User logged out', '', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-05 08:42:04'),
(17, 2, 'Login successful', 'Role: student', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-05 08:42:15'),
(18, 2, 'Sent money', 'Ksh 12000 to 0722104303', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-05 08:42:41'),
(19, 2, 'Loan applied', 'Ksh 10000', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-05 08:43:56'),
(20, 2, 'User logged out', '', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-05 08:44:12'),
(21, 1, 'Login successful', 'Role: kabarak_admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-05 08:44:32'),
(22, 1, 'Loan approved', 'ID #3, Ksh 10,000.00', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-05 08:44:50'),
(23, 1, 'User logged out', '', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-05 08:54:39'),
(24, 3, 'Student registered', 'victor (bscsf/mg/2022/09/21)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-05 08:55:40'),
(25, 3, 'Login successful', 'Role: student', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-05 08:55:55'),
(26, 3, 'Loan applied', 'Ksh 18000', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-05 08:58:40'),
(27, 3, 'User logged out', '', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-05 08:58:53'),
(28, 1, 'Login successful', 'Role: kabarak_admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-05 08:59:12'),
(29, 1, 'Loan approved', 'ID #4, Ksh 18,000.00', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-05 09:01:13'),
(30, 1, 'User logged out', '', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-05 09:04:20'),
(31, 3, 'Login successful', 'Role: student', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-05 09:04:30'),
(32, 3, 'Loan applied', 'Ksh 3800', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-05 09:05:26'),
(33, 3, 'User logged out', '', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-05 09:05:35'),
(34, 1, 'Login successful', 'Role: kabarak_admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-05 09:05:51'),
(35, 1, 'User logged out', '', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-05 09:10:43'),
(36, 3, 'Login successful', 'Role: student', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-05 09:10:57'),
(37, 3, 'Loan applied', 'Ksh 2,000.00', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-05 09:12:13'),
(38, 3, 'User logged out', '', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-05 09:12:28'),
(39, 1, 'Login successful', 'Role: kabarak_admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-05 09:12:40'),
(40, 1, 'Loan approved', 'ID #6, Ksh 2,000.00', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-05 09:12:48'),
(41, 1, 'User logged out', '', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-05 09:13:45'),
(42, 3, 'Login successful', 'Role: student', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-05 09:17:30'),
(43, 3, 'User logged out', '', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-05 09:17:45'),
(44, 2, 'Login successful', 'Role: student', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-05 09:17:55'),
(45, 2, 'User logged out', '', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-05 09:18:02'),
(46, 4, 'Student registered', 'sigei victor (kabu/2005/09/2022)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-05 09:18:40'),
(47, 4, 'Login successful', 'Role: student', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-05 09:18:53'),
(48, 4, 'Profile picture updated', '4_1762334718.png', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-05 09:25:18'),
(49, 4, 'Profile picture updated', '4_1762335020.png', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-05 09:30:20'),
(50, 4, 'Profile picture updated', '4_1762335298.png', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-05 09:34:58'),
(51, 4, 'Profile picture updated', '4_1762335325.png', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-05 09:35:25'),
(52, 4, 'Profile pic updated', '4_1762335608.png', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-05 09:40:08'),
(53, 4, 'Loan applied', 'Ksh 20,000.00', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-05 09:48:40'),
(54, 4, 'User logged out', '', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-05 10:00:06'),
(55, 1, 'Login successful', 'Role: kabarak_admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-05 10:00:19'),
(56, 1, 'Profile pic updated', '1_1762336863.png', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-05 10:01:03'),
(57, 1, 'User logged out', '', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-05 10:04:58'),
(58, 3, 'Login successful', 'Role: student', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-05 10:08:23'),
(59, 3, 'Profile pic updated', '3_1762337322.png', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-05 10:08:42'),
(60, 3, 'User logged out', '', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-05 10:09:25'),
(61, 5, 'Student registered', 'cleo (cleo@kabarak.ac.ke)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-05 10:11:41'),
(62, 5, 'Login successful', 'Role: student', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-05 10:11:54'),
(63, 5, 'Profile pic updated', '5_1762337740.png', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-05 10:15:40'),
(64, 5, 'Loan applied', 'Ksh 6,600.00', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-05 10:21:18'),
(65, 5, 'User logged out', '', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-05 10:23:45'),
(66, 1, 'Login successful', 'Role: kabarak_admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-05 10:23:56'),
(67, 1, 'Loan approved', 'ID #8, Ksh 6,600.00', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-05 10:28:45'),
(68, 1, 'User logged out', '', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-05 10:28:50'),
(69, 5, 'Login successful', 'Role: student', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-05 10:29:00'),
(70, 5, 'User logged out', '', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-05 10:32:40'),
(71, 3, 'Login successful', 'Role: student', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-05 10:32:50'),
(72, 3, 'User logged out', '', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-05 10:37:39');

-- --------------------------------------------------------

--
-- Table structure for table `loans`
--

CREATE TABLE `loans` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `total_payable` decimal(12,2) NOT NULL,
  `fullname` varchar(100) DEFAULT NULL,
  `reg_no` varchar(50) DEFAULT NULL,
  `id_number` varchar(20) DEFAULT NULL,
  `school_email` varchar(100) DEFAULT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `parent_name` varchar(100) DEFAULT NULL,
  `parent_email` varchar(100) DEFAULT NULL,
  `parent_phone` varchar(15) DEFAULT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `loans`
--

INSERT INTO `loans` (`id`, `user_id`, `amount`, `total_payable`, `fullname`, `reg_no`, `id_number`, `school_email`, `phone`, `parent_name`, `parent_email`, `parent_phone`, `status`, `created_at`) VALUES
(1, 2, 1000.00, 1030.00, 'methur', 'bscsf/mg/2006/09/20', '38990240', 'methur@kabarak.ac.ke', '0706082767', 'mercy korir', 'lil@gmail.com', '0787878787', 'approved', '2025-11-05 07:56:22'),
(2, 2, 16000.00, 16480.00, 'methur', 'bscsf/mg/2006/09/20', '38990240', 'methur@kabarak.ac.ke', '0722104303', 'juliet', 'lil@gmail.com', '0712420442', 'approved', '2025-11-05 08:36:52'),
(3, 2, 10000.00, 10300.00, 'methur', 'bscsf/mg/2006/09/20', '38990240', 'methur@kabarak.ac.ke', '0722104303', 'mercy korir', 'marc@gmail.com', '0712420442', 'approved', '2025-11-05 08:43:56'),
(4, 3, 18000.00, 18540.00, 'victor', 'bscsf/mg/2022/09/21', '38990240', 'victor@kabarak.ac.ke', '0706082767', 'mercy korir', 'marc@gmail.com', '0786543234', 'approved', '2025-11-05 08:58:40'),
(5, 3, 3800.00, 3914.00, 'victor', 'bscsf/mg/2022/09/21', '38990240', 'victor@kabarak.ac.ke', '0756474664', 'mercy korir', 'marc@gmail.com', '0712420442', 'pending', '2025-11-05 09:05:26'),
(6, 3, 2000.00, 2060.00, 'victor', 'bscsf/mg/2022/09/21', '38990240', 'victor@kabarak.ac.ke', '0722104303', 'juliet', 'juli@gmail.com', '0786543234', 'approved', '2025-11-05 09:12:13'),
(7, 4, 20000.00, 20600.00, 'sigei victor', 'kabu/2005/09/2022', '38990240', 'kabu@kabarak.ac.ke', '0757666159', 'mercy korir', 'marc@gmail.com', '0787878787', 'pending', '2025-11-05 09:48:40'),
(8, 5, 6600.00, 6798.00, 'cleo', 'cleo@kabarak.ac.ke', '34534353', 'cleo@kabarak.ac.ke', '0754321876', 'juliet', 'lil@gmail.com', '0786543234', 'approved', '2025-11-05 10:21:18');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `reg_no` varchar(50) DEFAULT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('student','kabarak_admin') DEFAULT 'student',
  `wallet` decimal(12,2) DEFAULT 0.00,
  `loan_limit` decimal(12,2) DEFAULT 20000.00,
  `loan_taken` decimal(12,2) DEFAULT 0.00,
  `profile_pic` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `fullname`, `reg_no`, `email`, `password`, `role`, `wallet`, `loan_limit`, `loan_taken`, `profile_pic`) VALUES
(1, 'Kabarak Admin', NULL, 'admin@kabarak.ac.ke', '$2y$10$FnxPCdps4FyISSDBrYLiMObHUFz1VDdCxvrNOTf/DtZCADgoXRqXC', 'kabarak_admin', 0.00, 1000000.00, 0.00, 'assets/uploads/1_1762336863.png'),
(2, 'methur', 'bscsf/mg/2006/09/20', 'methur@kabarak.ac.ke', '$2y$10$IzZ/jccO4kl67iLmFgbMvuGZM8FRa3S8YMyYtQMMZXPqPmDzti2Ge', 'student', 15000.00, 20000.00, 27000.00, NULL),
(3, 'victor', 'bscsf/mg/2022/09/21', 'victor@kabarak.ac.ke', '$2y$10$F4HD0H3E3drf8ujKyJ1YLup1O7kgrNfiQP0X9aWuebbZdl.JBwuyC', 'student', 20000.00, 20000.00, 20000.00, 'assets/uploads/3_1762337322.png'),
(4, 'sigei victor', 'kabu/2005/09/2022', 'kabu@kabarak.ac.ke', '$2y$10$k43PUWBpjYrb2dqhjfi7HOO9mGQOOw72Iaz2Z00bvu/swiZlHd.na', 'student', 0.00, 20000.00, 0.00, 'assets/uploads/4_1762335608.png'),
(5, 'cleo', 'cleo@kabarak.ac.ke', 'cleo@kabarak.ac.ke', '$2y$10$ocRUUI5E4lOOymCPExBAMuvVGcuFnR7crNhEHHh4B/1tqjgbmk/Fy', 'student', 6600.00, 20000.00, 6600.00, 'assets/uploads/5_1762337740.png');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user_id` (`user_id`),
  ADD KEY `idx_action` (`action`),
  ADD KEY `idx_created_at` (`created_at`);

--
-- Indexes for table `loans`
--
ALTER TABLE `loans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_user_id` (`user_id`),
  ADD KEY `idx_created_at` (`created_at`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `reg_no` (`reg_no`),
  ADD KEY `idx_email` (`email`),
  ADD KEY `idx_reg_no` (`reg_no`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=73;

--
-- AUTO_INCREMENT for table `loans`
--
ALTER TABLE `loans`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD CONSTRAINT `fk_audit_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `loans`
--
ALTER TABLE `loans`
  ADD CONSTRAINT `fk_loans_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
