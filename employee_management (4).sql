-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 26, 2026 at 04:23 PM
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
-- Database: `employee_management`
--

DELIMITER $$
--
-- Procedures
--
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_calculate_net_salary` (IN `p_emp_id` VARCHAR(4))   BEGIN
    SELECT 
        e.emp_name,
        pos.base_salary,
        pos.allowance AS tunjangan_jabatan,
        COALESCE(s.allowance, 0) AS tunjangan_bulanan,
        COALESCE(s.deduction, 0) AS potongan,
        (pos.base_salary + pos.allowance + COALESCE(s.allowance,0) - COALESCE(s.deduction,0)) AS gaji_bersih
    FROM employee e
    JOIN positions pos ON e.position_id = pos.position_id
    LEFT JOIN salary s ON e.emp_id = s.emp_id
    WHERE e.emp_id = p_emp_id;
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_update_overdue_projects` ()   BEGIN
    UPDATE projects
    SET status = 'Overdue'
    WHERE deadline < CURDATE()
    AND status IN ('Planning', 'Ongoing');
END$$

DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `absence`
--

CREATE TABLE `absence` (
  `absence_id` int(11) NOT NULL,
  `emp_id` varchar(4) NOT NULL,
  `absence_date` date NOT NULL,
  `checkin_time` time DEFAULT NULL,
  `late_minutes` int(11) DEFAULT 0,
  `type` enum('present','sick','permission','alpha','late') NOT NULL,
  `reason` text DEFAULT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `absence`
--

INSERT INTO `absence` (`absence_id`, `emp_id`, `absence_date`, `checkin_time`, `late_minutes`, `type`, `reason`, `status`) VALUES
(1, 'E001', '2026-04-24', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(2, 'E002', '2026-04-24', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(3, 'E003', '2026-04-24', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(4, 'E004', '2026-04-24', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(5, 'E005', '2026-04-24', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(6, 'E006', '2026-04-24', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(7, 'E007', '2026-04-24', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(8, 'E008', '2026-04-24', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(9, 'E009', '2026-04-24', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(10, 'E010', '2026-04-24', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(11, 'E011', '2026-04-24', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(12, 'E012', '2026-04-24', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(13, 'E013', '2026-04-24', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(14, 'E014', '2026-04-24', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(15, 'E015', '2026-04-24', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(16, 'E016', '2026-04-24', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(17, 'E017', '2026-04-24', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(18, 'E018', '2026-04-24', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(19, 'E019', '2026-04-24', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(20, 'E020', '2026-04-24', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(21, 'E021', '2026-04-24', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(22, 'E022', '2026-04-24', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(23, 'E023', '2026-04-24', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(24, 'E024', '2026-04-24', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(26, 'E026', '2026-04-24', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(27, 'E027', '2026-04-24', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(28, 'E028', '2026-04-24', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(29, 'E029', '2026-04-24', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(30, 'E030', '2026-04-24', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(31, 'E031', '2026-04-24', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(32, 'E032', '2026-04-24', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(33, 'E033', '2026-04-24', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(34, 'E034', '2026-04-24', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(35, 'E035', '2026-04-24', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(37, 'E037', '2026-04-24', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(38, 'E038', '2026-04-24', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(39, 'E039', '2026-04-24', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(40, 'E040', '2026-04-24', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(41, 'E041', '2026-04-24', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(42, 'E042', '2026-04-24', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(43, 'E043', '2026-04-24', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(44, 'E044', '2026-04-24', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(45, 'E045', '2026-04-24', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(46, 'E046', '2026-04-24', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(47, 'E047', '2026-04-24', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(48, 'E048', '2026-04-24', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(49, 'E049', '2026-04-24', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(50, 'E050', '2026-04-24', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(53, 'E007', '2026-04-25', NULL, 0, 'permission', 'sakit', 'rejected'),
(54, 'E001', '2026-04-25', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(55, 'E002', '2026-04-25', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(56, 'E003', '2026-04-25', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(57, 'E004', '2026-04-25', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(58, 'E005', '2026-04-25', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(59, 'E006', '2026-04-25', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(60, 'E008', '2026-04-25', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(61, 'E009', '2026-04-25', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(62, 'E010', '2026-04-25', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(63, 'E011', '2026-04-25', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(64, 'E012', '2026-04-25', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(65, 'E013', '2026-04-25', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(66, 'E014', '2026-04-25', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(67, 'E015', '2026-04-25', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(68, 'E016', '2026-04-25', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(69, 'E017', '2026-04-25', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(70, 'E018', '2026-04-25', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(71, 'E019', '2026-04-25', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(72, 'E020', '2026-04-25', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(73, 'E021', '2026-04-25', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(74, 'E022', '2026-04-25', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(75, 'E023', '2026-04-25', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(76, 'E024', '2026-04-25', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(77, 'E026', '2026-04-25', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(78, 'E027', '2026-04-25', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(79, 'E028', '2026-04-25', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(80, 'E029', '2026-04-25', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(81, 'E030', '2026-04-25', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(82, 'E031', '2026-04-25', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(83, 'E032', '2026-04-25', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(84, 'E033', '2026-04-25', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(85, 'E034', '2026-04-25', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(86, 'E035', '2026-04-25', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(87, 'E037', '2026-04-25', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(88, 'E038', '2026-04-25', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(89, 'E039', '2026-04-25', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(90, 'E040', '2026-04-25', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(91, 'E041', '2026-04-25', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(92, 'E042', '2026-04-25', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(93, 'E043', '2026-04-25', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(94, 'E044', '2026-04-25', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(95, 'E045', '2026-04-25', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(96, 'E046', '2026-04-25', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(97, 'E047', '2026-04-25', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(98, 'E048', '2026-04-25', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(99, 'E049', '2026-04-25', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(100, 'E050', '2026-04-25', NULL, 0, 'alpha', 'Sistem: Tanpa Keterangan (Alpha)', 'approved'),
(102, 'E007', '2026-04-26', '16:22:31', 563, 'late', NULL, 'approved'),
(103, 'E001', '2026-04-26', NULL, 0, 'sick', 'saber', 'approved'),
(104, 'E020', '2026-04-26', NULL, 0, 'permission', 'hytghjkm', 'rejected'),
(105, 'E033', '2026-04-26', '16:36:06', 576, 'late', NULL, 'approved'),
(106, 'E003', '2026-04-26', '17:10:32', 611, 'late', NULL, 'approved'),
(107, 'E041', '2026-04-26', '17:10:35', 611, 'late', NULL, 'approved'),
(108, 'E048', '2026-04-26', '17:10:38', 611, 'late', NULL, 'approved'),
(109, 'E019', '2026-04-26', '17:10:40', 611, 'late', NULL, 'approved'),
(110, 'E028', '2026-04-26', '17:10:45', 611, 'late', NULL, 'approved'),
(111, 'E046', '2026-04-26', '17:10:47', 611, 'late', NULL, 'approved'),
(112, 'E004', '2026-04-26', '17:10:50', 611, 'late', NULL, 'approved'),
(113, 'E011', '2026-04-26', '17:10:53', 611, 'late', NULL, 'approved'),
(114, 'E032', '2026-04-26', '17:10:56', 611, 'late', NULL, 'approved'),
(115, 'E049', '2026-04-26', '17:10:58', 611, 'late', NULL, 'approved'),
(116, 'E024', '2026-04-26', '17:11:00', 611, 'late', NULL, 'approved'),
(117, 'E009', '2026-04-26', '17:11:24', 611, 'late', NULL, 'approved'),
(118, 'E050', '2026-04-26', '17:12:35', 613, 'late', NULL, 'approved'),
(119, 'E013', '2026-04-26', '17:12:39', 613, 'late', NULL, 'approved'),
(120, 'E002', '2026-04-26', '17:12:41', 613, 'late', NULL, 'approved'),
(121, 'E016', '2026-04-26', '17:12:45', 613, 'late', NULL, 'approved'),
(122, 'E005', '2026-04-26', '17:49:32', 650, 'late', NULL, 'approved'),
(123, 'E040', '2026-04-26', NULL, 0, 'permission', 'nabrak kucing', 'approved'),
(124, 'E022', '2026-04-26', NULL, 0, 'alpha', 'khjb', 'approved'),
(125, 'E015', '2026-04-26', '19:08:19', 728, 'late', NULL, 'approved'),
(126, 'E039', '2026-04-26', '19:08:29', 728, 'late', NULL, 'approved'),
(127, 'E047', '2026-04-26', NULL, 0, 'permission', 'nikahan', 'approved');

--
-- Triggers `absence`
--
DELIMITER $$
CREATE TRIGGER `trg_calculate_late_minutes` BEFORE INSERT ON `absence` FOR EACH ROW BEGIN
        DECLARE checkin_expected TIME DEFAULT '08:00:00';
        IF NEW.checkin_time IS NOT NULL AND NEW.checkin_time > checkin_expected THEN
            SET NEW.late_minutes = TIMESTAMPDIFF(MINUTE, CAST(CONCAT('1970-01-01 ', checkin_expected) AS DATETIME), CAST(CONCAT('1970-01-01 ', NEW.checkin_time) AS DATETIME));
        ELSE
            SET NEW.late_minutes = 0;
        END IF;
    END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `activity_log`
--

CREATE TABLE `activity_log` (
  `id` int(11) NOT NULL,
  `admin_id` int(11) DEFAULT NULL,
  `activity_type` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `activity_log`
--

INSERT INTO `activity_log` (`id`, `admin_id`, `activity_type`, `description`, `created_at`) VALUES
(1, 1, 'LOGIN', 'Admin login ke dalam sistem.', '2026-04-24 11:17:11'),
(2, 1, 'LOGIN', 'Admin login ke dalam sistem.', '2026-04-24 11:18:21'),
(3, 2, 'LOGIN', 'Admin login ke dalam sistem.', '2026-04-24 11:45:25'),
(4, 1, 'LOGIN', 'Admin login ke dalam sistem.', '2026-04-24 13:24:17'),
(5, 1, 'ADD_SALARY', 'Menambahkan laporan gaji untuk Emp ID: E006', '2026-04-24 13:53:12'),
(6, 1, 'ADD_SALARY', 'Menambahkan laporan gaji untuk Emp ID: E004', '2026-04-24 13:55:03'),
(7, 2, 'LOGIN', 'Admin login ke dalam sistem.', '2026-04-24 14:04:07'),
(8, 3, 'LOGIN', 'Admin login ke dalam sistem.', '2026-04-24 14:09:19'),
(9, 1, 'LOGIN', 'Admin login ke dalam sistem.', '2026-04-24 14:18:42'),
(10, 1, 'LOGIN', 'Admin login ke dalam sistem.', '2026-04-24 14:27:59'),
(11, 3, 'LOGIN', 'Admin login ke dalam sistem.', '2026-04-24 14:28:47'),
(12, 2, 'LOGIN', 'Admin login ke dalam sistem.', '2026-04-24 14:31:51'),
(13, 1, 'LOGIN', 'Admin login ke dalam sistem.', '2026-04-24 14:36:12'),
(14, 2, 'LOGIN', 'Admin login ke dalam sistem.', '2026-04-24 15:29:42'),
(15, 3, 'LOGIN', 'Admin login ke dalam sistem.', '2026-04-24 15:30:42'),
(16, 3, 'LOGIN', 'Admin login ke dalam sistem.', '2026-04-24 15:46:21'),
(17, 2, 'LOGIN', 'Admin login ke dalam sistem.', '2026-04-24 15:46:38'),
(18, 2, 'LOGIN', 'Admin login ke dalam sistem.', '2026-04-24 16:05:06'),
(19, 1, 'LOGIN', 'Admin login ke dalam sistem.', '2026-04-24 16:05:29'),
(20, 3, 'LOGIN', 'Admin login ke dalam sistem.', '2026-04-24 16:05:40'),
(21, 2, 'LOGIN', 'Admin login ke dalam sistem.', '2026-04-24 16:20:28'),
(22, 2, 'LOGIN', 'Admin login ke dalam sistem.', '2026-04-24 17:47:16'),
(23, 1, 'LOGIN', 'Admin login ke dalam sistem.', '2026-04-24 17:50:22'),
(24, 1, 'LOGIN', 'Admin login ke dalam sistem.', '2026-04-25 02:53:59'),
(25, 1, 'LOGIN', 'Admin login ke dalam sistem.', '2026-04-25 03:24:54'),
(26, 1, 'ADD_SALARY', 'Menambahkan laporan gaji untuk Emp ID: E004', '2026-04-25 03:29:08'),
(27, 1, 'LOGIN', 'Admin login ke dalam sistem.', '2026-04-25 07:43:12'),
(28, 1, 'EDIT_PROJECT', 'Edit project ID: 5 — AI Data Analytics', '2026-04-25 08:14:26'),
(29, 1, 'LOGIN', 'Admin login ke dalam sistem.', '2026-04-25 08:30:41'),
(30, 1, 'LOGIN', 'Admin login ke dalam sistem.', '2026-04-25 17:25:46'),
(31, 1, 'LOGIN', 'Admin login ke dalam sistem.', '2026-04-25 17:59:54'),
(32, 1, 'LOGIN', 'Admin login ke dalam sistem.', '2026-04-25 18:19:39'),
(33, 2, 'LOGIN', 'Admin login ke dalam sistem.', '2026-04-25 18:21:27'),
(34, 1, 'LOGIN', 'Admin login ke dalam sistem.', '2026-04-25 18:44:36'),
(35, 1, 'LOGIN', 'Admin login ke dalam sistem.', '2026-04-26 09:17:50'),
(36, 1, 'ADD_SALARY', 'Menambahkan laporan gaji untuk Emp ID: E019', '2026-04-26 09:27:03'),
(37, 2, 'LOGIN', 'Admin login ke dalam sistem.', '2026-04-26 09:34:10'),
(38, 3, 'LOGIN', 'Admin login ke dalam sistem.', '2026-04-26 09:35:51'),
(39, 1, 'LOGIN', 'Admin login ke dalam sistem.', '2026-04-26 09:43:52'),
(40, 1, 'LOGIN', 'Admin login ke dalam sistem.', '2026-04-26 10:26:53'),
(41, 1, 'EDIT_PROJECT', 'Edit project ID: 12 — web perpustakaan', '2026-04-26 11:18:44'),
(42, 1, 'EDIT_PROJECT', 'Edit project ID: 12 — web perpustakaan', '2026-04-26 11:18:48'),
(43, 2, 'LOGIN', 'Admin login ke dalam sistem.', '2026-04-26 11:26:12'),
(44, 3, 'LOGIN', 'Admin login ke dalam sistem.', '2026-04-26 11:27:22'),
(45, 1, 'LOGIN', 'Admin login ke dalam sistem.', '2026-04-26 11:56:25'),
(46, 1, 'LOGIN', 'Admin login ke dalam sistem.', '2026-04-26 13:01:32'),
(47, 1, 'LOGIN', 'Admin login ke dalam sistem.', '2026-04-26 14:03:10');

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `admin_id` int(11) NOT NULL,
  `emp_id` varchar(4) DEFAULT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `role` enum('admin','hr_specialist','hr_admin') DEFAULT 'hr_admin'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`admin_id`, `emp_id`, `username`, `password`, `full_name`, `role`) VALUES
(1, 'E011', 'E011', '$2y$10$gK7uKZtrA7JONwsJgVzileVRu5zF0oK4J74d1kxpf3PuZMz/JscYG', 'HR Manager', 'admin'),
(2, 'E012', 'E012', '$2y$10$gK7uKZtrA7JONwsJgVzileVRu5zF0oK4J74d1kxpf3PuZMz/JscYG', 'HR Specialist', 'hr_specialist'),
(3, 'E013', 'E013', '$2y$10$gK7uKZtrA7JONwsJgVzileVRu5zF0oK4J74d1kxpf3PuZMz/JscYG', 'HR Administrator', 'hr_admin');

-- --------------------------------------------------------

--
-- Table structure for table `department`
--

CREATE TABLE `department` (
  `dept_id` int(11) NOT NULL,
  `dept_name` varchar(100) NOT NULL,
  `dept_location` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `department`
--

INSERT INTO `department` (`dept_id`, `dept_name`, `dept_location`, `created_at`) VALUES
(1, 'Human Resources', 'Gedung A - Lantai 9', '2026-04-07 06:29:40'),
(2, 'finance', 'Gedung A - Lantai 9', '2026-04-07 06:29:40'),
(3, 'Engineering', 'Gedung B - Lantai 1', '2026-04-07 06:29:40'),
(4, 'Marketing', 'Gedung B - Lantai 2', '2026-04-07 06:29:40'),
(8, 'Software Development', 'Gedung A, Lt 3', '2026-04-24 11:01:11'),
(9, 'Cybersecurity', 'Gedung A, Lt 4', '2026-04-24 11:01:11'),
(11, 'IT Operations', 'Gedung C, Lt 2', '2026-04-24 11:01:11'),
(12, 'Cloud Services', 'Cloud Hub A', '2026-04-24 11:01:11'),
(13, 'Network Engineering', 'Gedung C, Lt 1', '2026-04-24 11:01:11'),
(14, 'Quality Assurance', 'Gedung A, Lt 2', '2026-04-24 11:01:11'),
(15, 'UX/UI Design', 'Creative Studio', '2026-04-24 11:01:11'),
(16, 'DevOps Engineering', 'Gedung A, Lt 5', '2026-04-24 11:01:11'),
(17, 'Project Management', 'Gedung B, Lt 3', '2026-04-24 11:01:11'),
(19, 'Database Management', 'Server Room 1', '2026-04-24 11:01:11'),
(20, 'Mobile App Dev', 'Gedung A, Lt 3', '2026-04-24 11:01:11'),
(21, 'AI & Machine Learning', 'Research Lab', '2026-04-24 11:01:11'),
(22, 'IT Support Hub', 'Gedung C, Lt G', '2026-04-24 11:01:11'),
(23, 'Human Resource Department', 'Gedung A, Lt 1', '2026-04-24 11:23:27');

-- --------------------------------------------------------

--
-- Table structure for table `employee`
--

CREATE TABLE `employee` (
  `emp_id` varchar(4) NOT NULL,
  `emp_name` varchar(100) NOT NULL,
  `gender` enum('Laki-laki','Perempuan') DEFAULT NULL,
  `birth_date` date DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `hire_date` date NOT NULL,
  `dept_id` int(11) NOT NULL,
  `position_id` int(11) NOT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive','resigned') DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `employee`
--

INSERT INTO `employee` (`emp_id`, `emp_name`, `gender`, `birth_date`, `email`, `phone`, `address`, `hire_date`, `dept_id`, `position_id`, `photo`, `status`) VALUES
('E001', 'Ahmad Subarjo', 'Laki-laki', '2003-11-27', 'ahmad.subarjo@perusahaan.co.id', '081133431413', 'Jalan Kemang Raya No. 101, Jakarta Selatan', '2026-09-25', 17, 18, NULL, 'active'),
('E002', 'Siti Maryam', 'Perempuan', '2000-07-14', 'siti.maryam@perusahaan.co.id', '081198398926', 'Jalan Kemang Raya No. 47, Jakarta Selatan', '2024-05-07', 4, 8, NULL, 'active'),
('E003', 'Bambang Pamungkas', 'Laki-laki', '2002-12-11', 'bambang.pamungkas@perusahaan.co.id', '081183524805', 'Jalan Kemang Raya No. 28, Jakarta Selatan', '2023-10-28', 9, 37, NULL, 'active'),
('E004', 'Dewi Sartika', 'Perempuan', '1982-03-22', 'dewi.sartika@perusahaan.co.id', '081174304813', 'Jalan Kemang Raya No. 110, Jakarta Selatan', '2023-06-12', 16, 44, NULL, 'active'),
('E005', 'Eko Patrio', 'Laki-laki', '1996-06-16', 'eko.patrio@perusahaan.co.id', '081144562789', 'Jalan Kemang Raya No. 75, Jakarta Selatan', '2025-03-19', 12, 13, NULL, 'active'),
('E006', 'Rina Gunawan', 'Perempuan', '1988-02-19', 'rina.gunawan@perusahaan.co.id', '081125551700', 'Jalan Kemang Raya No. 3, Jakarta Selatan', '2024-07-19', 2, 31, NULL, 'active'),
('E007', 'Agus Ringgo', 'Laki-laki', '1999-03-18', 'agus.ringgo@perusahaan.co.id', '081154577497', 'Jalan Kemang Raya No. 45, Jakarta Selatan', '2026-02-13', 11, 14, NULL, 'active'),
('E008', 'Lani Wijaya', 'Perempuan', '1993-12-27', 'lani.wijaya@perusahaan.co.id', '081140699660', 'Jalan Kemang Raya No. 15, Jakarta Selatan', '2025-11-24', 17, 18, NULL, 'active'),
('E009', 'Ferry Salim', 'Laki-laki', '2003-12-19', 'ferry.salim@perusahaan.co.id', '081172958555', 'Jalan Kemang Raya No. 143, Jakarta Selatan', '2026-12-22', 16, 44, NULL, 'active'),
('E010', 'Maya Estianty', 'Perempuan', '1981-03-10', 'maya.estianty@perusahaan.co.id', '081125637134', 'Jalan Kemang Raya No. 106, Jakarta Selatan', '2026-10-27', 16, 44, NULL, 'active'),
('E011', 'Doni Tata', 'Laki-laki', '1998-05-04', 'doni.tata@perusahaan.co.id', '081182060043', 'Jalan Kemang Raya No. 68, Jakarta Selatan', '2026-09-16', 20, 21, NULL, 'active'),
('E012', 'Indah Kalalo', 'Perempuan', '1995-03-22', 'indah.kalalo@perusahaan.co.id', '081157988718', 'Jalan Kemang Raya No. 33, Jakarta Selatan', '2024-03-27', 20, 46, NULL, 'active'),
('E013', 'Rudi Salam', 'Laki-laki', '1999-01-28', 'rudi.salam@perusahaan.co.id', '081139318669', 'Jalan Kemang Raya No. 52, Jakarta Selatan', '2025-02-12', 17, 18, NULL, 'active'),
('E014', 'Siska Monica', 'Perempuan', '2003-05-09', 'siska.monica@perusahaan.co.id', '081146761657', 'Jalan Kemang Raya No. 29, Jakarta Selatan', '2023-01-24', 17, 18, NULL, 'active'),
('E015', 'Toni Fernando', 'Laki-laki', '1995-04-02', 'toni.fernando@perusahaan.co.id', '081128838978', 'Jalan Kemang Raya No. 67, Jakarta Selatan', '2023-06-16', 12, 40, NULL, 'active'),
('E016', 'Linda Gumelar', 'Perempuan', '1998-05-22', 'linda.gumelar@perusahaan.co.id', '081156008978', 'Jalan Kemang Raya No. 31, Jakarta Selatan', '2023-08-05', 21, 22, NULL, 'active'),
('E017', 'Hendra Setiawan', 'Laki-laki', '1994-10-10', 'hendra.setiawan@perusahaan.co.id', '081110131429', 'Jalan Kemang Raya No. 18, Jakarta Selatan', '2024-09-04', 11, 14, NULL, 'active'),
('E018', 'Yanti Isfandiari', 'Perempuan', '1984-11-09', 'yanti.isfandiari@perusahaan.co.id', '081120316793', 'Jalan Kemang Raya No. 92, Jakarta Selatan', '2023-01-09', 22, 23, NULL, 'active'),
('E019', 'Budi Do Re Mi', 'Laki-laki', '1993-10-28', 'budi.do.re.mi@perusahaan.co.id', '081194245946', 'Jalan Kemang Raya No. 118, Jakarta Selatan', '2025-02-03', 12, 40, NULL, 'active'),
('E020', 'Ani Yudhoyono', 'Perempuan', '1984-12-20', 'ani.yudhoyono@perusahaan.co.id', '081129246378', 'Jalan Kemang Raya No. 27, Jakarta Selatan', '2025-12-08', 13, 41, NULL, 'active'),
('E021', 'Iwan Fals', 'Laki-laki', '1997-12-12', 'iwan.fals@perusahaan.co.id', '081167384933', 'Jalan Kemang Raya No. 149, Jakarta Selatan', '2026-10-05', 20, 46, NULL, 'active'),
('E022', 'Raisa Andriana', 'Perempuan', '1993-09-24', 'raisa.andriana@perusahaan.co.id', '081194909632', 'Jalan Kemang Raya No. 142, Jakarta Selatan', '2023-12-27', 12, 40, NULL, 'active'),
('E023', 'Tulus Rusydi', 'Laki-laki', '1982-06-19', 'tulus.rusydi@perusahaan.co.id', '081151154813', 'Jalan Kemang Raya No. 141, Jakarta Selatan', '2026-09-20', 23, 27, NULL, 'active'),
('E024', 'Isyana Sarasvati', 'Perempuan', '1984-10-23', 'isyana.sarasvati@perusahaan.co.id', '081123599085', 'Jalan Kemang Raya No. 98, Jakarta Selatan', '2024-05-14', 9, 12, NULL, 'active'),
('E026', 'Yura Yunita', 'Perempuan', '1992-10-17', 'yura.yunita@perusahaan.co.id', '081199108489', 'Jalan Kemang Raya No. 25, Jakarta Selatan', '2025-08-22', 17, 18, NULL, 'active'),
('E027', 'Vidi Aldiano', 'Laki-laki', '2002-05-24', 'vidi.aldiano@perusahaan.co.id', '081195704607', 'Jalan Kemang Raya No. 138, Jakarta Selatan', '2025-05-08', 16, 44, NULL, 'active'),
('E028', 'Bunga Citra Lestari', 'Perempuan', '2001-10-25', 'bunga.citra.lestari@perusahaan.co.id', '081192784497', 'Jalan Kemang Raya No. 33, Jakarta Selatan', '2023-03-18', 17, 18, NULL, 'active'),
('E029', 'Nazril Irham', 'Laki-laki', '1999-12-25', 'nazril.irham@perusahaan.co.id', '081165952077', 'Jalan Kemang Raya No. 33, Jakarta Selatan', '2024-10-18', 15, 43, NULL, 'active'),
('E030', 'Gibran Rakabuming', 'Laki-laki', '1997-04-17', 'gibran.rakabuming@perusahaan.co.id', '081139761018', 'Jalan Kemang Raya No. 7, Jakarta Selatan', '2023-04-04', 8, 36, NULL, 'active'),
('E031', 'Prabowo Subianto', 'Laki-laki', '1993-01-17', 'prabowo.subianto@perusahaan.co.id', '081169052538', 'Jalan Kemang Raya No. 9, Jakarta Selatan', '2023-07-04', 22, 23, NULL, 'active'),
('E032', 'Ganjar Pranowo', 'Laki-laki', '1985-12-19', 'ganjar.pranowo@perusahaan.co.id', '081177216533', 'Jalan Kemang Raya No. 135, Jakarta Selatan', '2023-10-01', 21, 22, NULL, 'active'),
('E033', 'Anies Baswedan', 'Perempuan', '1981-12-09', 'anies.baswedan@perusahaan.co.id', '081119831983', 'Jalan Kemang Raya No. 51, Jakarta Selatan', '2025-03-18', 11, 14, NULL, 'active'),
('E034', 'Mahfud MD', 'Laki-laki', '2002-12-25', 'mahfud.md@perusahaan.co.id', '081180630282', 'Jalan Kemang Raya No. 92, Jakarta Selatan', '2023-02-04', 14, 17, NULL, 'active'),
('E035', 'Muhaimin Iskandar', 'Laki-laki', '1991-05-01', 'muhaimin.iskandar@perusahaan.co.id', '081130183932', 'Jalan Kemang Raya No. 102, Jakarta Selatan', '2024-03-18', 4, 7, NULL, 'active'),
('E037', 'Puan Maharani', 'Perempuan', '2000-07-15', 'puan.maharani@perusahaan.co.id', '081148241109', 'Jalan Kemang Raya No. 121, Jakarta Selatan', '2025-12-13', 4, 35, NULL, 'active'),
('E038', 'Sandiaga Uno', 'Laki-laki', '2002-12-28', 'sandiaga.uno@perusahaan.co.id', '081127959544', 'Jalan Kemang Raya No. 138, Jakarta Selatan', '2024-07-01', 4, 34, NULL, 'active'),
('E039', 'Erick Thohir', 'Laki-laki', '1990-07-17', 'erick.thohir@perusahaan.co.id', '081194993841', 'Jalan Kemang Raya No. 143, Jakarta Selatan', '2025-10-06', 9, 37, NULL, 'active'),
('E040', 'Sri Mulyani', 'Perempuan', '1988-12-05', 'sri.mulyani@perusahaan.co.id', '081142210001', 'Jalan Kemang Raya No. 51, Jakarta Selatan', '2026-05-09', 21, 22, NULL, 'active'),
('E041', 'Basuki Hadimuljono', 'Laki-laki', '2000-06-12', 'basuki.hadimuljono@perusahaan.co.id', '081190182554', 'Jalan Kemang Raya No. 66, Jakarta Selatan', '2023-10-22', 16, 44, NULL, 'active'),
('E042', 'Retno Marsudi', 'Perempuan', '1983-03-11', 'retno.marsudi@perusahaan.co.id', '081199710472', 'Jalan Kemang Raya No. 50, Jakarta Selatan', '2024-08-02', 1, 29, NULL, 'active'),
('E043', 'Luhut Binsar', 'Laki-laki', '2001-06-07', 'luhut.binsar@perusahaan.co.id', '081169631451', 'Jalan Kemang Raya No. 140, Jakarta Selatan', '2023-06-19', 14, 17, NULL, 'active'),
('E044', 'Nadiem Makarim', 'Laki-laki', '2003-12-28', 'nadiem.makarim@perusahaan.co.id', '081161080385', 'Jalan Kemang Raya No. 129, Jakarta Selatan', '2026-11-13', 15, 16, NULL, 'active'),
('E045', 'Tri Rismaharini', 'Perempuan', '1990-04-12', 'tri.rismaharini@perusahaan.co.id', '081138667445', 'Jalan Kemang Raya No. 40, Jakarta Selatan', '2026-02-12', 17, 18, NULL, 'active'),
('E046', 'Dahlan Iskan', 'Laki-laki', '1995-08-15', 'dahlan.iskan@perusahaan.co.id', '081141386161', 'Jalan Kemang Raya No. 30, Jakarta Selatan', '2025-11-27', 8, 24, NULL, 'active'),
('E047', 'Jusuf Kalla', 'Laki-laki', '1998-08-24', 'jusuf.kalla@perusahaan.co.id', '081174670796', 'Jalan Kemang Raya No. 83, Jakarta Selatan', '2026-10-04', 19, 45, NULL, 'active'),
('E048', 'Boediono', 'Laki-laki', '1989-03-17', 'boediono@perusahaan.co.id', '081195980778', 'Jalan Kemang Raya No. 40, Jakarta Selatan', '2024-10-25', 23, 25, NULL, 'active'),
('E049', 'Hamzah Haz', 'Laki-laki', '1983-04-06', 'hamzah.haz@perusahaan.co.id', '081177421539', 'Jalan Kemang Raya No. 141, Jakarta Selatan', '2024-03-08', 1, 29, NULL, 'active'),
('E050', 'Megawati Soekarnoputri', 'Perempuan', '1990-04-01', 'megawati.soekarnoputri@perusahaan.co.id', '081135674719', 'Jalan Kemang Raya No. 99, Jakarta Selatan', '2024-02-08', 3, 5, NULL, 'active');

--
-- Triggers `employee`
--
DELIMITER $$
CREATE TRIGGER `trg_log_employee_status` AFTER UPDATE ON `employee` FOR EACH ROW BEGIN
        DECLARE v_admin_id INT;
        IF OLD.status <> NEW.status THEN
            -- Ambil satu admin id sebagai default logger (atau NULL jika database mengizinkan)
            SELECT admin_id INTO v_admin_id FROM admins LIMIT 1;
            
            INSERT INTO activity_log (admin_id, activity_type, description, created_at)
            VALUES (
                v_admin_id, 
                'STATUS_CHANGE', 
                CONCAT('Status Karyawan ', NEW.emp_name, ' berubah dari ', OLD.status, ' menjadi ', NEW.status), 
                NOW()
            );
        END IF;
    END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `trg_prevent_delete_employee` BEFORE DELETE ON `employee` FOR EACH ROW BEGIN
        DECLARE ongoing_count INT;
        
        SELECT COUNT(*) INTO ongoing_count
        FROM project_assignments pa
        JOIN projects p ON pa.project_id = p.project_id
        WHERE pa.emp_id = OLD.emp_id AND p.status = 'Ongoing';
        
        IF ongoing_count > 0 THEN
            SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Karyawan tidak dapat dihapus karena masih tergabung dalam project Ongoing';
        END IF;
    END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `employee_tasks`
--

CREATE TABLE `employee_tasks` (
  `task_id` int(11) NOT NULL,
  `emp_id` varchar(4) NOT NULL,
  `task_name` varchar(255) NOT NULL,
  `deadline_date` date NOT NULL,
  `status` enum('Pending','Completed') DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `login_history`
--

CREATE TABLE `login_history` (
  `id` int(11) NOT NULL,
  `admin_id` int(11) DEFAULT NULL,
  `login_time` datetime DEFAULT NULL,
  `ip_address` varchar(50) DEFAULT NULL,
  `user_agent` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `login_history`
--

INSERT INTO `login_history` (`id`, `admin_id`, `login_time`, `ip_address`, `user_agent`) VALUES
(1, 1, '2026-04-24 18:17:11', '182.1.22.45', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0'),
(2, 1, '2026-04-24 18:18:21', '182.1.22.45', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0'),
(3, 2, '2026-04-24 18:45:25', '114.122.34.12', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0'),
(4, 1, '2026-04-24 20:24:17', '182.1.22.45', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0'),
(5, 2, '2026-04-24 21:04:07', '114.122.34.12', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0'),
(6, 3, '2026-04-24 21:09:19', '103.21.44.89', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0'),
(7, 1, '2026-04-24 21:18:42', '182.1.22.45', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0'),
(8, 1, '2026-04-24 21:27:59', '182.1.22.45', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0'),
(9, 3, '2026-04-24 21:28:47', '103.21.44.89', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0'),
(10, 2, '2026-04-24 21:31:51', '114.122.34.12', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0'),
(11, 1, '2026-04-24 21:36:12', '182.1.22.45', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0'),
(12, 2, '2026-04-24 22:29:42', '192.168.1.13', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0'),
(13, 3, '2026-04-24 22:30:42', '192.168.1.27', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0'),
(14, 3, '2026-04-24 22:46:21', '192.168.1.194', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0'),
(15, 2, '2026-04-24 22:46:38', '192.168.1.229', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0'),
(16, 2, '2026-04-24 23:05:06', '192.168.1.100', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0'),
(17, 1, '2026-04-24 23:05:29', '192.168.1.99', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0'),
(18, 3, '2026-04-24 23:05:40', '192.168.1.170', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0'),
(19, 2, '2026-04-24 23:20:28', '192.168.1.73', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0'),
(20, 2, '2026-04-25 00:47:16', '192.168.1.175', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0'),
(21, 1, '2026-04-25 00:50:22', '192.168.1.129', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0'),
(22, 1, '2026-04-25 09:53:59', '192.168.1.174', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0'),
(23, 1, '2026-04-25 10:24:54', '192.168.1.235', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0'),
(24, 1, '2026-04-25 14:43:12', '192.168.1.103', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0'),
(25, 1, '2026-04-25 15:30:41', '192.168.1.152', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0'),
(26, 1, '2026-04-26 00:25:45', '192.168.1.142', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0'),
(27, 1, '2026-04-26 00:59:54', '192.168.1.126', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0'),
(28, 1, '2026-04-26 01:19:39', '192.168.1.232', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0'),
(29, 2, '2026-04-26 01:21:27', '192.168.1.10', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0'),
(30, 1, '2026-04-26 01:44:36', '192.168.1.78', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0'),
(31, 1, '2026-04-26 16:17:50', '192.168.1.134', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0'),
(32, 2, '2026-04-26 16:34:10', '192.168.1.161', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0'),
(33, 3, '2026-04-26 16:35:51', '192.168.1.125', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0'),
(34, 1, '2026-04-26 16:43:52', '192.168.1.241', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0'),
(35, 1, '2026-04-26 17:26:53', '192.168.1.207', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0'),
(36, 2, '2026-04-26 18:26:12', '192.168.1.213', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0'),
(37, 3, '2026-04-26 18:27:22', '192.168.1.74', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0'),
(38, 1, '2026-04-26 18:56:25', '192.168.1.115', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0'),
(39, 1, '2026-04-26 20:01:32', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0'),
(40, 1, '2026-04-26 21:03:10', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0');

-- --------------------------------------------------------

--
-- Table structure for table `office_expenses`
--

CREATE TABLE `office_expenses` (
  `expense_id` int(11) NOT NULL,
  `expense_date` date NOT NULL,
  `item_name` varchar(255) NOT NULL,
  `amount` decimal(15,2) NOT NULL,
  `category` varchar(100) DEFAULT NULL,
  `note` text DEFAULT NULL,
  `admin_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `office_expenses`
--

INSERT INTO `office_expenses` (`expense_id`, `expense_date`, `item_name`, `amount`, `category`, `note`, `admin_id`, `created_at`) VALUES
(2, '2026-04-24', 'dsfdgfd', 8765.00, 'Food', ' nhgyrlf', NULL, '2026-04-24 13:50:51'),
(4, '2026-04-24', 'kihuihoi', 800008.00, 'Operational', 'hjyu', NULL, '2026-04-24 15:32:12'),
(5, '2026-04-24', 'kihuihoi', 800008.00, 'Operational', 'bhyu', NULL, '2026-04-24 15:37:55'),
(6, '2026-04-24', 'kihuihoi', 800008.00, 'Operational', '', NULL, '2026-04-24 16:08:44'),
(7, '2026-04-25', 'aaaaa', 8000000.00, 'Food', 'konsumsi', 1, '2026-04-25 03:27:23'),
(8, '2026-04-26', 'komputer', 9000000.00, 'Operational', 'untuk keperluan kantor', 1, '2026-04-26 09:24:50');

-- --------------------------------------------------------

--
-- Table structure for table `positions`
--

CREATE TABLE `positions` (
  `position_id` int(11) NOT NULL,
  `position_name` varchar(100) NOT NULL,
  `dept_id` int(11) NOT NULL,
  `base_salary` decimal(12,2) NOT NULL,
  `allowance` decimal(12,2) DEFAULT 0.00,
  `level` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `positions`
--

INSERT INTO `positions` (`position_id`, `position_name`, `dept_id`, `base_salary`, `allowance`, `level`) VALUES
(1, 'HR Manager', 1, 12500000.00, 2500000.00, 'Manager'),
(2, 'HR Staff', 1, 6500000.00, 1000000.00, 'Staff'),
(3, 'Finance Manager', 2, 15000000.00, 3000000.00, 'Manager'),
(4, 'Finance Staff', 2, 7000000.00, 1200000.00, 'Staff'),
(5, 'Software Engineer', 3, 8500000.00, 1500000.00, 'Staff'),
(6, 'Tech Lead', 3, 22000000.00, 4500000.00, 'Manager'),
(7, 'Marketing Manager', 4, 14000000.00, 2500000.00, 'Manager'),
(8, 'Marketing Staff', 4, 6000000.00, 1000000.00, 'Staff'),
(9, 'Senior Backend Developer', 8, 18500000.00, 3500000.00, 'Senior'),
(10, 'Frontend Engineer', 8, 12000000.00, 2000000.00, 'Middle'),
(12, 'Cybersecurity Analyst', 9, 13500000.00, 2500000.00, 'Middle'),
(13, 'Cloud Architect', 12, 28000000.00, 5500000.00, 'Specialist'),
(14, 'System Administrator', 11, 11000000.00, 2000000.00, 'Middle'),
(15, 'DevOps Specialist', 16, 19500000.00, 3500000.00, 'Senior'),
(16, 'UI/UX Designer', 15, 10500000.00, 1800000.00, 'Middle'),
(17, 'QA Automation Engineer', 14, 11500000.00, 2000000.00, 'Middle'),
(18, 'IT Project Manager', 17, 24000000.00, 4500000.00, 'Lead'),
(19, 'SQL Database Admin', 19, 14500000.00, 2800000.00, 'Middle'),
(20, 'Network Engineer', 13, 12500000.00, 2200000.00, 'Middle'),
(21, 'Android Developer', 20, 13000000.00, 2500000.00, 'Middle'),
(22, 'AI Researcher', 21, 32000000.00, 6000000.00, 'Expert'),
(23, 'Helpdesk Level 2', 22, 7500000.00, 1200000.00, 'Junior'),
(24, 'Fullstack Engineer', 8, 15000000.00, 2800000.00, 'Middle'),
(25, 'HR Manager', 23, 18000000.00, 3500000.00, 'Lead'),
(26, 'HR Specialist', 23, 13000000.00, 2400000.00, 'Middle'),
(27, 'HR Administrator', 23, 8500000.00, 1500000.00, 'Junior'),
(28, 'HR Director', 1, 45000000.00, 8000000.00, 'Executive'),
(29, 'Training Coordinator', 1, 9500000.00, 1500000.00, 'Middle'),
(30, 'Internal Auditor', 2, 11000000.00, 2000000.00, 'Middle'),
(31, 'Tax Specialist', 2, 13500000.00, 2500000.00, 'Middle'),
(32, 'Civil Engineer', 3, 11000000.00, 1800000.00, 'Middle'),
(33, 'Electrician', 3, 6500000.00, 1000000.00, 'Junior'),
(34, 'Content Strategist', 4, 10500000.00, 2000000.00, 'Middle'),
(35, 'SEO Expert', 4, 12000000.00, 2200000.00, 'Senior'),
(36, 'Blockchain Developer', 8, 22000000.00, 4000000.00, 'Specialist'),
(37, 'Security Architect', 9, 26000000.00, 5000000.00, 'Senior'),
(38, 'Pentester', 9, 17000000.00, 3000000.00, 'Senior'),
(40, 'Cloud Engineer', 12, 15000000.00, 2800000.00, 'Middle'),
(41, 'NOC Engineer', 13, 9000000.00, 1500000.00, 'Junior'),
(42, 'QA Lead', 14, 18000000.00, 3500000.00, 'Lead'),
(43, 'Visual Designer', 15, 9500000.00, 1500000.00, 'Middle'),
(44, 'Site Reliability Engineer', 16, 23000000.00, 4200000.00, 'Senior'),
(45, 'Data Engineer', 19, 18000000.00, 3200000.00, 'Senior'),
(46, 'iOS Developer', 20, 14000000.00, 2600000.00, 'Middle');

-- --------------------------------------------------------

--
-- Table structure for table `projects`
--

CREATE TABLE `projects` (
  `project_id` int(11) NOT NULL,
  `project_name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `deadline` date NOT NULL,
  `status` enum('Planning','Ongoing','Finished','Overdue') DEFAULT 'Planning',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `projects`
--

INSERT INTO `projects` (`project_id`, `project_name`, `description`, `deadline`, `status`, `created_at`) VALUES
(1, 'EMS System Migration', 'Migrasi basis data ke server utama Cloud.', '2026-05-08', 'Ongoing', '2026-04-24 12:29:38'),
(2, 'Marketing Campaign Q2', 'Persiapan iklan media sosial untuk kuartal kedua.', '2026-05-01', 'Ongoing', '2026-04-24 12:29:38'),
(3, 'Security Audit 2024', 'Audit kepatuhan keamanan siber tahunan.', '2026-04-22', 'Overdue', '2026-04-24 12:29:38'),
(4, 'Mobile App Redesign', 'Pembaruan UI/UX aplikasi mobile untuk nasabah.', '2026-05-24', 'Ongoing', '2026-04-24 12:33:25'),
(5, 'AI Data Analytics', 'Implementasi model ML untuk prediksi trend penjualan.', '2026-06-08', 'Ongoing', '2026-04-24 12:33:25'),
(6, 'Infrastructure Upgrade', 'Upgrade server rack dan pemasangan fiber optic baru.', '2026-04-29', 'Ongoing', '2026-04-24 12:33:25'),
(7, 'Employee Wellness Program', 'Program kesehatan mental dan fisik terpadu bagi staff.', '2026-05-14', 'Ongoing', '2026-04-24 12:33:25'),
(8, 'Cyber Security ISO Audit', 'Audit eksternal untuk sertifikasi ISO 27001.', '2026-06-23', 'Planning', '2026-04-24 12:33:25'),
(9, 'Website SEO Optimization', 'Optimasi kata kunci untuk meningkatkan traffic 50%.', '2026-04-14', 'Overdue', '2026-04-24 12:33:25'),
(10, 'New Branch Setup - Bandung', 'Persiapan infrastruktur IT cabang baru Bandung.', '2026-05-09', 'Ongoing', '2026-04-24 12:33:25'),
(11, 'bdut', 'menjadi badut', '3000-01-05', 'Planning', '2026-04-24 15:16:56'),
(12, 'web perpustakaan', ' bvgftyu.ilhk,nm nbg', '2026-04-10', 'Overdue', '2026-04-24 17:51:48'),
(13, 'web marketing', ' bvgftyu.ilhk,nm nbg', '2026-04-10', 'Overdue', '2026-04-24 17:52:04'),
(14, 'web perpustakaan', 'sssssss', '2026-04-29', 'Overdue', '2026-04-25 03:40:58'),
(15, 'Security Audit 2024', 'aaaaaa', '2026-04-30', 'Planning', '2026-04-25 03:42:37');

-- --------------------------------------------------------

--
-- Table structure for table `project_assignments`
--

CREATE TABLE `project_assignments` (
  `assignment_id` int(11) NOT NULL,
  `project_id` int(11) NOT NULL,
  `emp_id` varchar(4) NOT NULL,
  `role_in_project` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `project_assignments`
--

INSERT INTO `project_assignments` (`assignment_id`, `project_id`, `emp_id`, `role_in_project`) VALUES
(6, 13, 'E007', 'backend'),
(7, 14, 'E048', 'lead'),
(8, 14, 'E019', 'dev'),
(9, 14, 'E028', 'ui/ux'),
(10, 15, 'E005', 'lead'),
(11, 15, 'E039', 'dev'),
(12, 5, 'E042', 'lead'),
(13, 5, 'E006', 'design'),
(15, 12, 'E007', 'backend');

-- --------------------------------------------------------

--
-- Table structure for table `role_permissions`
--

CREATE TABLE `role_permissions` (
  `perm_id` int(11) NOT NULL,
  `role` enum('admin','hr_specialist','hr_admin') NOT NULL,
  `page_path` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `role_permissions`
--

INSERT INTO `role_permissions` (`perm_id`, `role`, `page_path`) VALUES
(22, 'admin', 'projects/detail.php'),
(6, 'hr_specialist', 'absensi/edit.php'),
(4, 'hr_specialist', 'absensi/index.php'),
(5, 'hr_specialist', 'absensi/tambah.php'),
(7, 'hr_specialist', 'department/index.php'),
(2, 'hr_specialist', 'employee/index.php'),
(3, 'hr_specialist', 'employee/info.php'),
(1, 'hr_specialist', 'index.php'),
(9, 'hr_specialist', 'laporan/absensi.php'),
(8, 'hr_specialist', 'laporan/index.php'),
(10, 'hr_specialist', 'laporan/projects.php'),
(20, 'hr_specialist', 'projects/detail.php'),
(11, 'hr_specialist', 'projects/index.php'),
(15, 'hr_admin', 'absensi/edit.php'),
(13, 'hr_admin', 'absensi/index.php'),
(14, 'hr_admin', 'absensi/tambah.php'),
(12, 'hr_admin', 'index.php'),
(17, 'hr_admin', 'laporan/absensi.php'),
(16, 'hr_admin', 'laporan/index.php'),
(18, 'hr_admin', 'laporan/projects.php'),
(21, 'hr_admin', 'projects/detail.php'),
(19, 'hr_admin', 'projects/index.php');

-- --------------------------------------------------------

--
-- Table structure for table `salary`
--

CREATE TABLE `salary` (
  `salary_id` int(11) NOT NULL,
  `emp_id` varchar(4) NOT NULL,
  `allowance` decimal(12,2) DEFAULT 0.00,
  `deduction` decimal(12,2) DEFAULT 0.00,
  `pay_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `salary`
--

INSERT INTO `salary` (`salary_id`, `emp_id`, `allowance`, `deduction`, `pay_date`) VALUES
(1, 'E004', 5000000.00, 999999.00, '2026-04-01'),
(2, 'E019', 3000000.00, 1000000.00, '2026-05-01');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `absence`
--
ALTER TABLE `absence`
  ADD PRIMARY KEY (`absence_id`),
  ADD UNIQUE KEY `unique_attendance` (`emp_id`,`absence_date`);

--
-- Indexes for table `activity_log`
--
ALTER TABLE `activity_log`
  ADD PRIMARY KEY (`id`),
  ADD KEY `admin_id` (`admin_id`);

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`admin_id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `username_2` (`username`),
  ADD KEY `fk_admins_employee` (`emp_id`);

--
-- Indexes for table `department`
--
ALTER TABLE `department`
  ADD PRIMARY KEY (`dept_id`);

--
-- Indexes for table `employee`
--
ALTER TABLE `employee`
  ADD PRIMARY KEY (`emp_id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `dept_id` (`dept_id`),
  ADD KEY `position_id` (`position_id`);

--
-- Indexes for table `employee_tasks`
--
ALTER TABLE `employee_tasks`
  ADD PRIMARY KEY (`task_id`),
  ADD KEY `fk_et_employee` (`emp_id`);

--
-- Indexes for table `login_history`
--
ALTER TABLE `login_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `admin_id` (`admin_id`);

--
-- Indexes for table `office_expenses`
--
ALTER TABLE `office_expenses`
  ADD PRIMARY KEY (`expense_id`),
  ADD KEY `fk_oe_admins` (`admin_id`);

--
-- Indexes for table `positions`
--
ALTER TABLE `positions`
  ADD PRIMARY KEY (`position_id`),
  ADD KEY `dept_id` (`dept_id`);

--
-- Indexes for table `projects`
--
ALTER TABLE `projects`
  ADD PRIMARY KEY (`project_id`);

--
-- Indexes for table `project_assignments`
--
ALTER TABLE `project_assignments`
  ADD PRIMARY KEY (`assignment_id`),
  ADD KEY `project_id` (`project_id`),
  ADD KEY `fk_pa_employee` (`emp_id`);

--
-- Indexes for table `role_permissions`
--
ALTER TABLE `role_permissions`
  ADD PRIMARY KEY (`perm_id`),
  ADD UNIQUE KEY `unique_role_page` (`role`,`page_path`);

--
-- Indexes for table `salary`
--
ALTER TABLE `salary`
  ADD PRIMARY KEY (`salary_id`),
  ADD KEY `emp_id` (`emp_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `absence`
--
ALTER TABLE `absence`
  MODIFY `absence_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=128;

--
-- AUTO_INCREMENT for table `activity_log`
--
ALTER TABLE `activity_log`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `department`
--
ALTER TABLE `department`
  MODIFY `dept_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `employee_tasks`
--
ALTER TABLE `employee_tasks`
  MODIFY `task_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `login_history`
--
ALTER TABLE `login_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `office_expenses`
--
ALTER TABLE `office_expenses`
  MODIFY `expense_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `positions`
--
ALTER TABLE `positions`
  MODIFY `position_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT for table `projects`
--
ALTER TABLE `projects`
  MODIFY `project_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `project_assignments`
--
ALTER TABLE `project_assignments`
  MODIFY `assignment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `role_permissions`
--
ALTER TABLE `role_permissions`
  MODIFY `perm_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `salary`
--
ALTER TABLE `salary`
  MODIFY `salary_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `absence`
--
ALTER TABLE `absence`
  ADD CONSTRAINT `absence_ibfk_1` FOREIGN KEY (`emp_id`) REFERENCES `employee` (`emp_id`);

--
-- Constraints for table `activity_log`
--
ALTER TABLE `activity_log`
  ADD CONSTRAINT `activity_log_ibfk_1` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`admin_id`);

--
-- Constraints for table `admins`
--
ALTER TABLE `admins`
  ADD CONSTRAINT `fk_admins_employee` FOREIGN KEY (`emp_id`) REFERENCES `employee` (`emp_id`) ON DELETE SET NULL;

--
-- Constraints for table `employee`
--
ALTER TABLE `employee`
  ADD CONSTRAINT `employee_ibfk_1` FOREIGN KEY (`dept_id`) REFERENCES `department` (`dept_id`),
  ADD CONSTRAINT `employee_ibfk_2` FOREIGN KEY (`position_id`) REFERENCES `positions` (`position_id`);

--
-- Constraints for table `employee_tasks`
--
ALTER TABLE `employee_tasks`
  ADD CONSTRAINT `fk_et_employee` FOREIGN KEY (`emp_id`) REFERENCES `employee` (`emp_id`) ON DELETE CASCADE;

--
-- Constraints for table `login_history`
--
ALTER TABLE `login_history`
  ADD CONSTRAINT `login_history_ibfk_1` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`admin_id`);

--
-- Constraints for table `office_expenses`
--
ALTER TABLE `office_expenses`
  ADD CONSTRAINT `fk_oe_admins` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`admin_id`) ON DELETE SET NULL;

--
-- Constraints for table `positions`
--
ALTER TABLE `positions`
  ADD CONSTRAINT `positions_ibfk_1` FOREIGN KEY (`dept_id`) REFERENCES `department` (`dept_id`);

--
-- Constraints for table `project_assignments`
--
ALTER TABLE `project_assignments`
  ADD CONSTRAINT `fk_pa_employee` FOREIGN KEY (`emp_id`) REFERENCES `employee` (`emp_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `project_assignments_ibfk_1` FOREIGN KEY (`project_id`) REFERENCES `projects` (`project_id`) ON DELETE CASCADE;

--
-- Constraints for table `salary`
--
ALTER TABLE `salary`
  ADD CONSTRAINT `salary_ibfk_1` FOREIGN KEY (`emp_id`) REFERENCES `employee` (`emp_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
