-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 29, 2026 at 04:41 PM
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
-- Database: `open`
--

-- --------------------------------------------------------

--
-- Table structure for table `academic_syllabus`
--

CREATE TABLE `academic_syllabus` (
  `id` int(11) NOT NULL,
  `academic_syllabus_code` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `title` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `class_id` int(11) NOT NULL,
  `subject_id` int(11) NOT NULL,
  `description` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `uploader_type` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `uploader_id` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `session` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `timestamp` int(11) NOT NULL,
  `file_name` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `academic_terms`
--

CREATE TABLE `academic_terms` (
  `id` int(11) NOT NULL,
  `term_name` varchar(50) NOT NULL,
  `academic_year` year(4) NOT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `status` enum('open','closed') DEFAULT 'closed',
  `is_locked` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `academic_terms`
--

INSERT INTO `academic_terms` (`id`, `term_name`, `academic_year`, `start_date`, `end_date`, `status`, `is_locked`, `created_at`, `updated_at`) VALUES
(1, 'Term 1', '2026', NULL, NULL, 'open', 0, '2026-04-25 18:46:36', '2026-04-28 10:09:36'),
(2, 'Term 2', '2026', NULL, NULL, 'closed', 0, '2026-04-25 18:52:50', '2026-04-27 12:23:58'),
(3, 'Term 3', '2026', NULL, NULL, 'closed', 0, '2026-04-27 12:23:54', '2026-04-27 18:41:17');

-- --------------------------------------------------------

--
-- Table structure for table `activity`
--

CREATE TABLE `activity` (
  `activity_id` int(11) NOT NULL,
  `name` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `colour` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `icon` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `club_id` int(11) NOT NULL,
  `description` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `date` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `admin_id` int(11) NOT NULL,
  `name` longtext NOT NULL,
  `email` longtext NOT NULL,
  `phone` longtext NOT NULL,
  `password` longtext NOT NULL,
  `level` longtext NOT NULL,
  `login_status` longtext NOT NULL,
  `theme_mode` varchar(10) DEFAULT 'auto',
  `school_id` int(11) DEFAULT NULL,
  `school_number` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`admin_id`, `name`, `email`, `phone`, `password`, `level`, `login_status`, `theme_mode`, `school_id`, `school_number`) VALUES
(1, 'osxent', 'admin@admin.com', '0743946261', 'd033e22ae348aeb5660fc2140aec35850c4da997', '1', '1', 'auto', 1, '001'),
(9, 'Udemy Instructor', 'udemy@udemy.com', '+256743946261', '7110eda4d09e062aa5e4a390b0a572ac0d2c0220', '2', '0', 'auto', NULL, NULL),
(11, 'cyrus', 'cyrus@edlink.com', '0743946261', 'd033e22ae348aeb5660fc2140aec35850c4da997', '1', '0', 'auto', 1, '001'),
(12, 'Gloria', 'gloria@edlink.com', '0743946261', 'd033e22ae348aeb5660fc2140aec35850c4da997', '1', '1', 'auto', 1, '001'),
(101, 'Gilbert', 'gilbert@edlink.com', '0743946261', 'd033e22ae348aeb5660fc2140aec35850c4da997', '1', '1', 'auto', 1, '001');

-- --------------------------------------------------------

--
-- Table structure for table `admin_role`
--

CREATE TABLE `admin_role` (
  `admin_role_id` int(11) NOT NULL,
  `admin_id` int(11) NOT NULL,
  `dashboard` int(11) NOT NULL,
  `manage_academics` int(11) NOT NULL,
  `manage_employee` int(11) NOT NULL,
  `manage_student` int(11) NOT NULL,
  `manage_attendance` int(11) NOT NULL,
  `download_page` int(11) NOT NULL,
  `manage_parent` int(11) NOT NULL,
  `manage_alumni` int(11) NOT NULL,
  `manage_term` int(1) NOT NULL DEFAULT 0
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `admin_role`
--

INSERT INTO `admin_role` (`admin_role_id`, `admin_id`, `dashboard`, `manage_academics`, `manage_employee`, `manage_student`, `manage_attendance`, `download_page`, `manage_parent`, `manage_alumni`, `manage_term`) VALUES
(4, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1),
(7, 9, 0, 0, 0, 0, 1, 0, 0, 0, 0),
(8, 10, 0, 0, 0, 0, 0, 0, 0, 0, 0),
(9, 11, 0, 0, 1, 0, 1, 0, 0, 0, 0);

-- --------------------------------------------------------

--
-- Table structure for table `assignment`
--

CREATE TABLE `assignment` (
  `assignment_id` int(11) NOT NULL,
  `name` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `subject_id` int(11) NOT NULL,
  `class_id` int(11) NOT NULL,
  `teacher_id` int(11) NOT NULL,
  `description` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `file_name` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `file_type` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `timestamp` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `assignment`
--

INSERT INTO `assignment` (`assignment_id`, `name`, `subject_id`, `class_id`, `teacher_id`, `description`, `file_name`, `file_type`, `timestamp`) VALUES
(1, 'Assignment for Nursery One', 4, 2, 1, 'DESC', 'invoice.docx', 'pdf', '2018-08-19');

-- --------------------------------------------------------

--
-- Table structure for table `attendance`
--

CREATE TABLE `attendance` (
  `attendance_id` int(11) NOT NULL,
  `status` int(11) NOT NULL COMMENT '0 undefined , 1 present , 2  absent, 3 holiday, 4 half day, 5 late',
  `student_id` int(11) NOT NULL,
  `date` date NOT NULL,
  `session` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `attendance`
--

INSERT INTO `attendance` (`attendance_id`, `status`, `student_id`, `date`, `session`) VALUES
(39, 1, 45, '2019-12-20', ''),
(40, 1, 45, '2019-12-22', ''),
(41, 1, 45, '2021-12-02', ''),
(42, 2, 45, '2021-12-03', ''),
(43, 2, 45, '2026-01-31', ''),
(44, 1, 60, '2026-01-31', ''),
(45, 2, 61, '2026-01-31', ''),
(46, 1, 62, '2026-01-31', ''),
(47, 1, 63, '2026-01-31', ''),
(48, 2, 60, '2026-02-02', ''),
(49, 1, 61, '2026-02-02', ''),
(50, 2, 62, '2026-02-02', ''),
(51, 1, 64, '2026-02-02', ''),
(52, 1, 65, '2026-02-02', ''),
(53, 1, 66, '2026-02-02', ''),
(54, 1, 67, '2026-02-02', ''),
(55, 1, 60, '2026-02-04', ''),
(56, 1, 61, '2026-02-04', ''),
(57, 2, 62, '2026-02-04', ''),
(58, 2, 64, '2026-02-04', ''),
(59, 0, 65, '2026-02-04', ''),
(60, 0, 66, '2026-02-04', ''),
(61, 0, 67, '2026-02-04', ''),
(62, 0, 60, '2026-02-06', ''),
(63, 0, 61, '2026-02-06', ''),
(64, 0, 62, '2026-02-06', ''),
(65, 0, 64, '2026-02-06', ''),
(66, 0, 65, '2026-02-06', ''),
(67, 0, 66, '2026-02-06', ''),
(68, 0, 67, '2026-02-06', ''),
(69, 1, 60, '2026-02-10', ''),
(70, 1, 61, '2026-02-10', ''),
(71, 2, 62, '2026-02-10', ''),
(72, 2, 64, '2026-02-10', ''),
(73, 1, 65, '2026-02-10', ''),
(74, 1, 66, '2026-02-10', ''),
(75, 2, 67, '2026-02-10', ''),
(76, 1, 60, '2026-02-13', ''),
(77, 1, 61, '2026-02-13', ''),
(78, 4, 62, '2026-02-13', ''),
(79, 2, 64, '2026-02-13', ''),
(80, 1, 65, '2026-02-13', ''),
(81, 1, 66, '2026-02-13', ''),
(82, 3, 67, '2026-02-13', ''),
(83, 1, 60, '2026-02-14', ''),
(84, 2, 61, '2026-02-14', ''),
(85, 1, 62, '2026-02-14', ''),
(86, 0, 64, '2026-02-14', ''),
(87, 0, 65, '2026-02-14', ''),
(88, 0, 66, '2026-02-14', ''),
(89, 0, 67, '2026-02-14', ''),
(90, 1, 60, '2026-02-24', ''),
(91, 1, 61, '2026-02-24', ''),
(92, 2, 62, '2026-02-24', ''),
(93, 1, 64, '2026-02-24', ''),
(94, 1, 65, '2026-02-24', ''),
(95, 1, 66, '2026-02-24', ''),
(96, 1, 67, '2026-02-24', ''),
(97, 2, 68, '2026-02-24', ''),
(98, 1, 69, '2026-02-24', ''),
(99, 2, 70, '2026-02-24', ''),
(100, 2, 71, '2026-02-24', ''),
(101, 1, 60, '2026-02-25', ''),
(102, 1, 61, '2026-02-25', ''),
(103, 2, 62, '2026-02-25', ''),
(104, 1, 64, '2026-02-25', ''),
(105, 1, 65, '2026-02-25', ''),
(106, 1, 66, '2026-02-25', ''),
(107, 1, 67, '2026-02-25', ''),
(108, 1, 68, '2026-02-25', ''),
(109, 2, 69, '2026-02-25', ''),
(110, 2, 70, '2026-02-25', ''),
(111, 2, 71, '2026-02-25', ''),
(112, 1, 45, '2026-02-25', ''),
(113, 2, 46, '2026-02-25', ''),
(114, 0, 47, '2026-02-25', ''),
(115, 1, 63, '2026-02-25', ''),
(116, 1, 72, '2026-02-25', ''),
(117, 1, 49, '2026-02-25', ''),
(118, 2, 50, '2026-02-25', ''),
(119, 1, 51, '2026-02-25', ''),
(120, 1, 52, '2026-02-25', ''),
(121, 1, 53, '2026-02-25', ''),
(122, 1, 54, '2026-02-25', ''),
(123, 2, 55, '2026-02-25', ''),
(124, 1, 60, '2026-02-26', ''),
(125, 1, 61, '2026-02-26', ''),
(126, 2, 62, '2026-02-26', ''),
(127, 1, 64, '2026-02-26', ''),
(128, 0, 65, '2026-02-26', ''),
(129, 0, 66, '2026-02-26', ''),
(130, 0, 67, '2026-02-26', ''),
(131, 0, 68, '2026-02-26', ''),
(132, 0, 69, '2026-02-26', ''),
(133, 0, 70, '2026-02-26', ''),
(134, 0, 71, '2026-02-26', ''),
(135, 0, 45, '2026-02-27', ''),
(136, 0, 46, '2026-02-27', ''),
(137, 0, 47, '2026-02-27', ''),
(138, 0, 63, '2026-02-27', ''),
(139, 0, 72, '2026-02-27', ''),
(140, 1, 60, '2026-02-27', ''),
(141, 1, 61, '2026-02-27', ''),
(142, 1, 62, '2026-02-27', ''),
(143, 1, 64, '2026-02-27', ''),
(144, 1, 65, '2026-02-27', ''),
(145, 1, 66, '2026-02-27', ''),
(146, 1, 67, '2026-02-27', ''),
(147, 1, 68, '2026-02-27', ''),
(148, 1, 69, '2026-02-27', ''),
(149, 1, 70, '2026-02-27', ''),
(150, 1, 71, '2026-02-27', ''),
(151, 1, 60, '2026-02-28', ''),
(152, 1, 61, '2026-02-28', ''),
(153, 1, 62, '2026-02-28', ''),
(154, 1, 64, '2026-02-28', ''),
(155, 1, 65, '2026-02-28', ''),
(156, 1, 66, '2026-02-28', ''),
(157, 1, 67, '2026-02-28', ''),
(158, 1, 68, '2026-02-28', ''),
(159, 1, 69, '2026-02-28', ''),
(160, 1, 70, '2026-02-28', ''),
(161, 1, 71, '2026-02-28', ''),
(162, 1, 45, '2026-03-01', ''),
(163, 1, 46, '2026-03-01', ''),
(164, 1, 47, '2026-03-01', ''),
(165, 1, 63, '2026-03-01', ''),
(166, 1, 72, '2026-03-01', ''),
(167, 1, 73, '2026-03-01', ''),
(168, 1, 74, '2026-03-01', ''),
(169, 1, 75, '2026-03-01', ''),
(170, 1, 76, '2026-03-01', ''),
(171, 1, 77, '2026-03-01', ''),
(172, 0, 60, '2026-03-02', ''),
(173, 0, 61, '2026-03-02', ''),
(174, 0, 62, '2026-03-02', ''),
(175, 0, 64, '2026-03-02', ''),
(176, 0, 65, '2026-03-02', ''),
(177, 0, 66, '2026-03-02', ''),
(178, 0, 67, '2026-03-02', ''),
(179, 0, 68, '2026-03-02', ''),
(180, 0, 69, '2026-03-02', ''),
(181, 0, 70, '2026-03-02', ''),
(182, 0, 71, '2026-03-02', ''),
(183, 0, 45, '2026-03-02', ''),
(184, 0, 46, '2026-03-02', ''),
(185, 0, 47, '2026-03-02', ''),
(186, 0, 63, '2026-03-02', ''),
(187, 0, 72, '2026-03-02', ''),
(188, 0, 73, '2026-03-02', ''),
(189, 0, 74, '2026-03-02', ''),
(190, 0, 75, '2026-03-02', ''),
(191, 0, 76, '2026-03-02', ''),
(192, 0, 77, '2026-03-02', ''),
(193, 1, 45, '2026-03-04', ''),
(194, 1, 46, '2026-03-04', ''),
(195, 1, 47, '2026-03-04', ''),
(196, 1, 63, '2026-03-04', ''),
(197, 1, 72, '2026-03-04', ''),
(198, 1, 73, '2026-03-04', ''),
(199, 1, 74, '2026-03-04', ''),
(200, 1, 75, '2026-03-04', ''),
(201, 1, 76, '2026-03-04', ''),
(202, 1, 77, '2026-03-04', ''),
(203, 0, 45, '2026-03-03', ''),
(204, 0, 46, '2026-03-03', ''),
(205, 0, 47, '2026-03-03', ''),
(206, 0, 63, '2026-03-03', ''),
(207, 1, 72, '2026-03-03', ''),
(208, 1, 73, '2026-03-03', ''),
(209, 1, 74, '2026-03-03', ''),
(210, 1, 75, '2026-03-03', ''),
(211, 1, 76, '2026-03-03', ''),
(212, 1, 77, '2026-03-03', ''),
(213, 1, 60, '2026-03-20', ''),
(214, 1, 61, '2026-03-20', ''),
(215, 0, 62, '2026-03-20', ''),
(216, 0, 64, '2026-03-20', ''),
(217, 0, 65, '2026-03-20', ''),
(218, 0, 66, '2026-03-20', ''),
(219, 0, 67, '2026-03-20', ''),
(220, 0, 68, '2026-03-20', ''),
(221, 0, 69, '2026-03-20', ''),
(222, 0, 70, '2026-03-20', ''),
(223, 0, 71, '2026-03-20', ''),
(224, 1, 62, '2026-04-27', ''),
(225, 1, 66, '2026-04-27', ''),
(226, 1, 68, '2026-04-27', ''),
(227, 1, 69, '2026-04-27', ''),
(228, 1, 70, '2026-04-27', ''),
(229, 1, 71, '2026-04-27', ''),
(230, 1, 189, '2026-04-27', '');

-- --------------------------------------------------------

--
-- Table structure for table `bank`
--

CREATE TABLE `bank` (
  `bank_id` int(11) NOT NULL,
  `account_holder_name` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `account_number` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `bank_name` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `branch` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `bank`
--

INSERT INTO `bank` (`bank_id`, `account_holder_name`, `account_number`, `bank_name`, `branch`) VALUES
(2, 'Osxent Instructor', '1234567', 'Payoneer or paypal', 'USA'),
(5, 'juko', '99', 'juk', 'hj'),
(6, 'ff', 'fff', 'ff', 'ff'),
(7, 'ggg', 'gg', 'ggg', 'ggg'),
(8, 'ggg', 'gg', 'ggg', 'ggg'),
(9, 'ggg', 'gg', 'ggg', 'ggg'),
(10, 'cxc', 'cc', 'cc', 'ccc'),
(11, 'cxc', 'cc', 'cc', 'ccc'),
(12, 'cxc', 'cc', 'cc', 'ccc'),
(13, 'cxc', 'cc', 'cc', 'ccc'),
(14, 'cxc', '1235676576535345', 'equity bank', 'ndeba');

-- --------------------------------------------------------

--
-- Table structure for table `book`
--

CREATE TABLE `book` (
  `book_id` int(11) NOT NULL,
  `name` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `description` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `author_id` int(11) NOT NULL,
  `publisher_id` int(11) NOT NULL,
  `book_category_id` int(11) NOT NULL,
  `isbn` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `edition` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `subject_id` int(11) NOT NULL,
  `quantity` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `timestamp` int(11) NOT NULL,
  `class_id` int(11) NOT NULL,
  `status` varchar(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `price` varchar(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `book`
--

INSERT INTO `book` (`book_id`, `name`, `description`, `author_id`, `publisher_id`, `book_category_id`, `isbn`, `edition`, `subject_id`, `quantity`, `timestamp`, `class_id`, `status`, `price`) VALUES
(1, 'Advance Java.', 'This is the newly released book by Sheg', 2, 1, 2, 'DS34FD', '1st', 0, '1', 1576951200, 2, '1', '200'),
(2, 'Python', 'Python', 2, 1, 2, 'DS34FD', '1st', 4, '2', 1574186400, 2, '2', '500');

-- --------------------------------------------------------

--
-- Table structure for table `book_category`
--

CREATE TABLE `book_category` (
  `book_category_id` int(11) NOT NULL,
  `name` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `description` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `book_category`
--

INSERT INTO `book_category` (`book_category_id`, `name`, `description`) VALUES
(2, 'Non fictional.', 'This is another non-fictional book');

-- --------------------------------------------------------

--
-- Table structure for table `circular`
--

CREATE TABLE `circular` (
  `circular_id` int(11) NOT NULL,
  `title` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `reference` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `content` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `date` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `circular`
--

INSERT INTO `circular` (`circular_id`, `title`, `reference`, `content`, `date`) VALUES
(2, 'Meeting for all the members of the school', 'DF46SFGH', 'This is for all the teaching staff. Ensure you are all present.', '2026-02-24'),
(4, 'PTA Meeting', '123', 'Meeting for both parents teachers and students aboutacademivsa', '2026-02-26'),
(5, 'MDD', '12#', 'MDD', '2026-02-27'),
(6, 'International Women’s Day', 'Public Holiday', 'Celebration of women and their achievements.', '2026-03-08'),
(7, 'Eid Al Fitir', '123', 'moslem', '2026-03-20');

-- --------------------------------------------------------

--
-- Table structure for table `ci_sessions`
--

CREATE TABLE `ci_sessions` (
  `id` varchar(40) NOT NULL,
  `ip_address` varchar(45) NOT NULL,
  `timestamp` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `data` blob NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `ci_sessions`
--

INSERT INTO `ci_sessions` (`id`, `ip_address`, `timestamp`, `data`) VALUES
('2v226mks8nadq32kf6knatui73suh2n2', '::1', 1777467240, 0x5f5f63695f6c6173745f726567656e65726174657c693a313737373436373234303b7363686f6f6c5f6e756d6265727c733a333a22303031223b6c6f67696e5f747970657c733a353a2261646d696e223b61646d696e5f6c6f67696e7c733a313a2231223b61646d696e5f69647c733a313a2231223b6c6f67696e5f757365725f69647c733a313a2231223b6e616d657c733a363a226f7378656e74223b666c6173685f6d6573736167657c733a32393a2253616c61727920446973627572736564205375636365737366756c6c79223b5f5f63695f766172737c613a313a7b733a31333a22666c6173685f6d657373616765223b733a333a226f6c64223b7d),
('58acu5jept8nepjbmsf1a19e2g3r624q', '::1', 1777466127, 0x5f5f63695f6c6173745f726567656e65726174657c693a313737373436363132373b7363686f6f6c5f6e756d6265727c733a333a22303031223b6c6f67696e5f747970657c733a353a2261646d696e223b61646d696e5f6c6f67696e7c733a313a2231223b61646d696e5f69647c733a313a2231223b6c6f67696e5f757365725f69647c733a313a2231223b6e616d657c733a363a226f7378656e74223b666c6173685f6d6573736167657c733a32393a2253616c61727920446973627572736564205375636365737366756c6c79223b5f5f63695f766172737c613a313a7b733a31333a22666c6173685f6d657373616765223b733a333a226f6c64223b7d),
('6ot1bhcvrgokc5tuf1g4sfof9v3q1ujt', '::1', 1777468261, 0x5f5f63695f6c6173745f726567656e65726174657c693a313737373436383236313b7363686f6f6c5f6e756d6265727c733a333a22303031223b6c6f67696e5f747970657c733a353a2261646d696e223b61646d696e5f6c6f67696e7c733a313a2231223b61646d696e5f69647c733a313a2231223b6c6f67696e5f757365725f69647c733a313a2231223b6e616d657c733a363a226f7378656e74223b666c6173685f6d6573736167657c733a33393a22417474656e64616e6365207265636f7264732075706461746564207375636365737366756c6c79223b5f5f63695f766172737c613a313a7b733a31333a22666c6173685f6d657373616765223b733a333a226f6c64223b7d),
('h1qp8bap2e30mmhhrt51lqfjc4f3ho2e', '::1', 1777473113, 0x5f5f63695f6c6173745f726567656e65726174657c693a313737373437333131333b6d61737465725f6c6f67696e7c733a313a2231223b666c6173685f6d6573736167657c733a31383a225375636365737366756c6c79204c6f67696e223b5f5f63695f766172737c613a323a7b733a31333a22666c6173685f6d657373616765223b733a333a226f6c64223b733a31333a226572726f725f6d657373616765223b733a333a226f6c64223b7d6572726f725f6d6573736167657c733a34343a224c6963656e736520657870697265642e20436f6e746163742076656e646f7220666f722072656e6577616c2e223b7363686f6f6c5f6e756d6265727c733a333a22303031223b6c6f67696e5f747970657c733a353a2261646d696e223b61646d696e5f6c6f67696e7c733a313a2231223b61646d696e5f69647c733a313a2231223b6c6f67696e5f757365725f69647c733a313a2231223b6e616d657c733a363a226f7378656e74223b),
('hqbbcmnnjovrbe842b3ecf6gs1blf9ol', '::1', 1777473449, 0x5f5f63695f6c6173745f726567656e65726174657c693a313737373437333434393b7363686f6f6c5f6e756d6265727c733a333a22303031223b6c6f67696e5f747970657c733a353a2261646d696e223b61646d696e5f6c6f67696e7c733a313a2231223b61646d696e5f69647c733a323a223131223b6c6f67696e5f757365725f69647c733a323a223131223b6e616d657c733a353a226379727573223b666c6173685f6d6573736167657c733a31383a225061796d656e74205375636365737366756c223b5f5f63695f766172737c613a313a7b733a31333a22666c6173685f6d657373616765223b733a333a226f6c64223b7d),
('ng4ut0n2pv5aomkjnqogoeb338dg87cq', '::1', 1777467582, 0x5f5f63695f6c6173745f726567656e65726174657c693a313737373436373538323b7363686f6f6c5f6e756d6265727c733a333a22303031223b6c6f67696e5f747970657c733a353a2261646d696e223b61646d696e5f6c6f67696e7c733a313a2231223b61646d696e5f69647c733a313a2231223b6c6f67696e5f757365725f69647c733a313a2231223b6e616d657c733a363a226f7378656e74223b666c6173685f6d6573736167657c733a32393a2253616c61727920446973627572736564205375636365737366756c6c79223b5f5f63695f766172737c613a313a7b733a31333a22666c6173685f6d657373616765223b733a333a226f6c64223b7d),
('oe9odktovanm4ckveb9avje871fgrlnk', '::1', 1777466592, 0x5f5f63695f6c6173745f726567656e65726174657c693a313737373436363539323b7363686f6f6c5f6e756d6265727c733a333a22303031223b6c6f67696e5f747970657c733a353a2261646d696e223b61646d696e5f6c6f67696e7c733a313a2231223b61646d696e5f69647c733a313a2231223b6c6f67696e5f757365725f69647c733a313a2231223b6e616d657c733a363a226f7378656e74223b666c6173685f6d6573736167657c733a32393a2253616c61727920446973627572736564205375636365737366756c6c79223b5f5f63695f766172737c613a313a7b733a31333a22666c6173685f6d657373616765223b733a333a226f6c64223b7d),
('ptlk013612cpum52nakbrfneadrtmp86', '::1', 1777473590, 0x5f5f63695f6c6173745f726567656e65726174657c693a313737373437333438303b7363686f6f6c5f6e756d6265727c733a333a22303031223b6c6f67696e5f747970657c733a353a2261646d696e223b61646d696e5f6c6f67696e7c733a313a2231223b61646d696e5f69647c733a313a2231223b6c6f67696e5f757365725f69647c733a313a2231223b6e616d657c733a363a226f7378656e74223b666c6173685f6d6573736167657c733a31383a225375636365737366756c6c79204c6f67696e223b5f5f63695f766172737c613a313a7b733a31333a22666c6173685f6d657373616765223b733a333a226f6c64223b7d),
('sgouuuk30a5kdhqusmc8pr4bqkr969u6', '::1', 1777467927, 0x5f5f63695f6c6173745f726567656e65726174657c693a313737373436373932373b7363686f6f6c5f6e756d6265727c733a333a22303031223b6c6f67696e5f747970657c733a353a2261646d696e223b61646d696e5f6c6f67696e7c733a313a2231223b61646d696e5f69647c733a313a2231223b6c6f67696e5f757365725f69647c733a313a2231223b6e616d657c733a363a226f7378656e74223b666c6173685f6d6573736167657c733a33393a22417474656e64616e6365207265636f7264732075706461746564207375636365737366756c6c79223b5f5f63695f766172737c613a313a7b733a31333a22666c6173685f6d657373616765223b733a333a226f6c64223b7d),
('to8v6f6erskeb1ku0ovvhlm7kk3nclit', '::1', 1777472684, 0x5f5f63695f6c6173745f726567656e65726174657c693a313737373437323638343b7363686f6f6c5f6e756d6265727c733a333a22303031223b6c6f67696e5f747970657c733a353a2261646d696e223b61646d696e5f6c6f67696e7c733a313a2231223b61646d696e5f69647c733a313a2231223b6c6f67696e5f757365725f69647c733a313a2231223b6e616d657c733a363a226f7378656e74223b666c6173685f6d6573736167657c733a33393a22417474656e64616e6365207265636f7264732075706461746564207375636365737366756c6c79223b5f5f63695f766172737c613a313a7b733a31333a22666c6173685f6d657373616765223b733a333a226f6c64223b7d);

-- --------------------------------------------------------

--
-- Table structure for table `class`
--

CREATE TABLE `class` (
  `class_id` int(11) NOT NULL,
  `name` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `name_numeric` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `teacher_id` int(11) NOT NULL,
  `fees` decimal(10,2) NOT NULL DEFAULT 0.00
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `class`
--

INSERT INTO `class` (`class_id`, `name`, `name_numeric`, `teacher_id`, `fees`) VALUES
(2, 'Nursery One', 'N1', 1, 1100.00),
(3, 'primary One', 'P1', 2, 100000.00),
(4, 'primary two', 'P2', 3, 0.00),
(5, 'primary three', 'P3', 4, 0.00),
(6, 'primary four', 'P4', 4, 0.00),
(7, 'primary five', 'P5', 3, 0.00),
(9, 'primary seven', 'P7', 1, 20000.00),
(10, 'baby', 'KG1', 1, 2000000.00);

-- --------------------------------------------------------

--
-- Table structure for table `club`
--

CREATE TABLE `club` (
  `club_id` int(11) NOT NULL,
  `club_name` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `desc` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `date` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `club`
--

INSERT INTO `club` (`club_id`, `club_name`, `desc`, `date`) VALUES
(1, 'Green House', 'This is for those who love science.', '2026-04-28');

-- --------------------------------------------------------

--
-- Table structure for table `department`
--

CREATE TABLE `department` (
  `department_id` int(11) NOT NULL,
  `name` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `department_code` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `department`
--

INSERT INTO `department` (`department_id`, `name`, `department_code`) VALUES
(2, 'Bursar', 'aed7c689d676c7c'),
(5, 'House Patron', 'ebf6b37dc713e6f');

-- --------------------------------------------------------

--
-- Table structure for table `designation`
--

CREATE TABLE `designation` (
  `designation_id` int(11) NOT NULL,
  `name` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `department_id` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `designation`
--

INSERT INTO `designation` (`designation_id`, `name`, `department_id`) VALUES
(5, 'Tutorial', 2),
(4, 'Udemy', 2),
(6, 'Student', 2),
(14, 'Blue House', 5),
(15, 'Red House', 5),
(16, 'Green House', 5),
(17, 'Yellow House', 5);

-- --------------------------------------------------------

--
-- Table structure for table `dormitory`
--

CREATE TABLE `dormitory` (
  `dormitory_id` int(11) NOT NULL,
  `name` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `hostel_room_id` int(11) NOT NULL,
  `hostel_category_id` int(11) NOT NULL,
  `capacity` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `address` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `description` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `dormitory`
--

INSERT INTO `dormitory` (`dormitory_id`, `name`, `hostel_room_id`, `hostel_category_id`, `capacity`, `address`, `description`) VALUES
(2, 'Wiz Hostel', 2, 3, '200', 'Address for hostel location', 'Address for hostel location');

-- --------------------------------------------------------

--
-- Table structure for table `enquiry`
--

CREATE TABLE `enquiry` (
  `enquiry_id` int(11) NOT NULL,
  `category` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `mobile` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `purpose` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `name` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `whom_to_meet` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `email` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `content` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `enquiry_category`
--

CREATE TABLE `enquiry_category` (
  `enquiry_category_id` int(11) NOT NULL,
  `category` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `purpose` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `whom` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `enquiry_category`
--

INSERT INTO `enquiry_category` (`enquiry_category_id`, `category`, `purpose`, `whom`) VALUES
(3, 'This is for ID 3 information.', 'Payment', 'Tutorial'),
(4, 'This is Udemy Information', 'School fees information', 'Just edited now');

-- --------------------------------------------------------

--
-- Table structure for table `exam`
--

CREATE TABLE `exam` (
  `exam_id` int(11) NOT NULL,
  `name` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `comment` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `timestamp` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `exam`
--

INSERT INTO `exam` (`exam_id`, `name`, `comment`, `timestamp`) VALUES
(1, 'First Term Examination', 'First Term', '2019-10-30'),
(3, 'Second Term Examination', 'this is the Exam for students in all classes', '2026-02-15');

-- --------------------------------------------------------

--
-- Table structure for table `exam_question`
--

CREATE TABLE `exam_question` (
  `exam_question_id` int(11) NOT NULL,
  `name` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `teacher_id` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `subject_id` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `description` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `class_id` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `file_name` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `file_type` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `timestamp` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `status` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `expense_category`
--

CREATE TABLE `expense_category` (
  `expense_category_id` int(11) NOT NULL,
  `name` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `expense_category`
--

INSERT INTO `expense_category` (`expense_category_id`, `name`) VALUES
(5, 'Reading Books.');

-- --------------------------------------------------------

--
-- Table structure for table `fee_structure`
--

CREATE TABLE `fee_structure` (
  `fee_id` int(11) NOT NULL,
  `class_id` int(11) NOT NULL,
  `term_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `hostel_category`
--

CREATE TABLE `hostel_category` (
  `hostel_category_id` int(11) NOT NULL,
  `name` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `description` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `hostel_category`
--

INSERT INTO `hostel_category` (`hostel_category_id`, `name`, `description`) VALUES
(2, 'Female', 'This is for female only.'),
(3, 'Male', 'This is for male only. Female are not allowed.');

-- --------------------------------------------------------

--
-- Table structure for table `hostel_room`
--

CREATE TABLE `hostel_room` (
  `hostel_room_id` int(11) NOT NULL,
  `name` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `room_type` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `num_bed` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `cost_bed` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `description` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `hostel_room`
--

INSERT INTO `hostel_room` (`hostel_room_id`, `name`, `room_type`, `num_bed`, `cost_bed`, `description`) VALUES
(2, 'Room One', 'Single', '2', '5000', 'This is for the big guys among us.');

-- --------------------------------------------------------

--
-- Table structure for table `house`
--

CREATE TABLE `house` (
  `house_id` int(11) NOT NULL,
  `name` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `description` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `house`
--

INSERT INTO `house` (`house_id`, `name`, `description`) VALUES
(1, 'Purple House', 'This is for students in purple house');

-- --------------------------------------------------------

--
-- Table structure for table `invoice`
--

CREATE TABLE `invoice` (
  `invoice_id` int(11) NOT NULL,
  `invoice_number` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `student_id` int(11) NOT NULL,
  `title` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `description` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `amount` int(11) NOT NULL,
  `discount` int(11) NOT NULL,
  `amount_paid` int(11) NOT NULL,
  `due` int(11) NOT NULL,
  `creation_timestamp` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `payment_method` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `status` int(11) NOT NULL,
  `year` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `invoice`
--

INSERT INTO `invoice` (`invoice_id`, `invoice_number`, `student_id`, `title`, `description`, `amount`, `discount`, `amount_paid`, `due`, `creation_timestamp`, `payment_method`, `status`, `year`) VALUES
(2, '742593INV2019', 45, 'Another Part payment for eLibrary', 'Another Part payment for eLibrary.', 7000, 0, 6200, 800, '2019-11-12', '1', 1, '2019-2020'),
(4, '1881252', 46, 'school fees', 'dd', 10000, 0, 100, 9900, '2026-02-04', '2', 1, '2024-2040'),
(5, '981138', 63, 'school fees', '', 1000, 0, 100, 900, '2026-02-04', '2', 1, '2024-2040'),
(6, '1471713', 63, 'school fees', 'fees', 1000, 0, 100, 900, '2026-02-04', '2', 1, '2024-2040'),
(7, '1130002', 46, 'school fees', 'edewd', 1000, 0, 100, 900, '2026-02-04', '2', 1, '2024-2040'),
(8, '1211369', 62, 'dsd', 'gfgfgf', 1000, 0, 100, 900, '2026-02-24', '2', 1, ''),
(9, '1364512', 46, 'sfdf', 'ewewq', 1000, 0, 122, 878, '2026-02-24', '2', 1, '');

-- --------------------------------------------------------

--
-- Table structure for table `language`
--

CREATE TABLE `language` (
  `phrase_id` int(11) NOT NULL,
  `phrase` longtext NOT NULL,
  `english` longtext DEFAULT NULL,
  `arabic` longtext DEFAULT NULL,
  `french` longtext DEFAULT NULL,
  `korea` longtext DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `language`
--

INSERT INTO `language` (`phrase_id`, `phrase`, `english`, `arabic`, `french`, `korea`) VALUES
(1, 'Manage Language', 'Manage Language', 'إدارة اللغة', NULL, NULL),
(2, 'active language', 'Active Language', 'اللغة النشطة', NULL, NULL),
(40557, 'add', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `language_list`
--

CREATE TABLE `language_list` (
  `language_list_id` int(11) NOT NULL,
  `name` varchar(500) CHARACTER SET utf8 COLLATE utf8_unicode_ci DEFAULT NULL,
  `db_field` varchar(300) DEFAULT NULL,
  `status` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `leave`
--

CREATE TABLE `leave` (
  `leave_id` int(11) NOT NULL,
  `leave_code` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `teacher_id` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `start_date` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `end_date` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `reason` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `status` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `licenses`
--

CREATE TABLE `licenses` (
  `id` int(11) NOT NULL,
  `school_id` int(11) NOT NULL,
  `license_key` varchar(100) NOT NULL,
  `start_date` date NOT NULL,
  `expiry_date` date NOT NULL,
  `status` enum('active','expired','suspended') DEFAULT 'active',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `mark`
--

CREATE TABLE `mark` (
  `mark_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `term_id` int(11) NOT NULL,
  `subject_id` int(11) NOT NULL,
  `exam_id` int(11) NOT NULL,
  `class_id` int(11) NOT NULL,
  `class_score1` int(11) NOT NULL,
  `class_score2` int(11) NOT NULL,
  `class_score3` int(11) NOT NULL,
  `exam_score` int(11) NOT NULL,
  `comment` longtext NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `mark`
--

INSERT INTO `mark` (`mark_id`, `student_id`, `term_id`, `subject_id`, `exam_id`, `class_id`, `class_score1`, `class_score2`, `class_score3`, `exam_score`, `comment`) VALUES
(1, 45, 0, 5, 1, 2, 10, 9, 8, 70, ''),
(2, 45, 0, 4, 1, 2, 10, 7, 9, 69, ''),
(3, 45, 0, 6, 1, 2, 0, 0, 0, 60, ''),
(4, 45, 0, 7, 1, 2, 0, 0, 0, 49, ''),
(5, 0, 0, 5, 1, 2, 0, 0, 0, 0, ''),
(6, 0, 0, 4, 1, 2, 0, 0, 0, 0, ''),
(7, 0, 0, 7, 1, 2, 0, 0, 0, 0, ''),
(8, 0, 0, 6, 1, 2, 0, 0, 0, 0, ''),
(9, 63, 0, 5, 1, 2, 10, 10, 10, 70, ''),
(10, 63, 0, 4, 1, 2, 10, 10, 10, 70, ''),
(11, 63, 0, 7, 1, 2, 10, 10, 10, 70, ''),
(12, 63, 0, 6, 1, 2, 10, 10, 10, 60, ''),
(13, 60, 0, 5, 1, 2, 10, 10, 10, 60, ''),
(14, 60, 0, 4, 1, 2, 10, 10, 10, 70, ''),
(15, 60, 0, 7, 1, 2, 10, 10, 10, 70, ''),
(16, 60, 0, 6, 1, 2, 2, 3, 4, 70, ''),
(17, 45, 0, 8, 1, 3, 8, 7, 6, 56, ''),
(18, 0, 0, 8, 1, 3, 0, 0, 0, 0, ''),
(19, 67, 0, 5, 1, 2, 4, 5, 4, 40, ''),
(20, 67, 0, 4, 1, 2, 5, 2, 3, 50, ''),
(21, 67, 0, 7, 1, 2, 5, 3, 4, 60, ''),
(22, 67, 0, 6, 1, 2, 3, 1, 5, 50, ''),
(23, 61, 0, 5, 1, 2, 10, 10, 10, 30, ''),
(24, 61, 0, 4, 1, 2, 2, 2, 4, 40, ''),
(25, 61, 0, 7, 1, 2, 4, 3, 2, 50, ''),
(26, 61, 0, 6, 1, 2, 4, 2, 10, 60, ''),
(27, 62, 0, 5, 1, 2, 2, 3, 3, 60, ''),
(28, 62, 0, 4, 1, 2, 2, 2, 3, 40, ''),
(29, 62, 0, 7, 1, 2, 4, 3, 2, 30, ''),
(30, 62, 0, 6, 1, 2, 3, 3, 3, 20, ''),
(31, 64, 0, 5, 1, 2, 4, 5, 4, 50, ''),
(32, 64, 0, 4, 1, 2, 4, 6, 6, 40, ''),
(33, 64, 0, 7, 1, 2, 8, 6, 8, 50, ''),
(34, 64, 0, 6, 1, 2, 6, 4, 7, 70, ''),
(35, 65, 0, 5, 1, 2, 2, 3, 4, 40, ''),
(36, 65, 0, 4, 1, 2, 4, 5, 3, 50, ''),
(37, 65, 0, 7, 1, 2, 4, 4, 3, 60, ''),
(38, 65, 0, 6, 1, 2, 3, 5, 4, 70, ''),
(39, 66, 0, 5, 1, 2, 2, 2, 2, 40, ''),
(40, 66, 0, 4, 1, 2, 5, 5, 4, 20, ''),
(41, 66, 0, 7, 1, 2, 4, 5, 2, 10, ''),
(42, 66, 0, 6, 1, 2, 6, 7, 4, 40, ''),
(43, 63, 0, 8, 1, 3, 0, 0, 0, 0, ''),
(44, 47, 0, 8, 1, 3, 0, 0, 0, 0, ''),
(45, 46, 0, 8, 1, 3, 0, 0, 0, 0, ''),
(46, 45, 0, 8, 3, 3, 9, 9, 3, 70, ''),
(47, 46, 0, 8, 3, 3, 0, 0, 0, 0, ''),
(48, 47, 0, 8, 3, 3, 0, 0, 0, 0, ''),
(49, 63, 0, 8, 3, 3, 0, 0, 0, 0, ''),
(50, 45, 0, 0, 3, 3, 0, 0, 0, 0, ''),
(51, 46, 0, 0, 3, 3, 0, 0, 0, 0, ''),
(52, 47, 0, 0, 3, 3, 0, 0, 0, 0, ''),
(53, 63, 0, 0, 3, 3, 0, 0, 0, 0, ''),
(54, 45, 0, 9, 3, 3, 9, 7, 8, 60, ''),
(55, 45, 0, 10, 3, 3, 9, 6, 7, 70, ''),
(56, 45, 0, 11, 3, 3, 9, 5, 7, 60, ''),
(57, 0, 0, 8, 3, 3, 0, 0, 0, 0, ''),
(58, 0, 0, 9, 3, 3, 0, 0, 0, 0, ''),
(59, 0, 0, 10, 3, 3, 0, 0, 0, 0, ''),
(60, 0, 0, 11, 3, 3, 0, 0, 0, 0, ''),
(61, 46, 0, 9, 3, 3, 0, 0, 0, 0, ''),
(62, 46, 0, 10, 3, 3, 0, 0, 0, 0, ''),
(63, 46, 0, 11, 3, 3, 0, 0, 0, 0, ''),
(64, 45, 0, 9, 1, 3, 7, 8, 7, 58, ''),
(65, 45, 0, 10, 1, 3, 8, 7, 6, 45, ''),
(66, 45, 0, 11, 1, 3, 7, 8, 8, 68, ''),
(67, 0, 0, 9, 1, 3, 0, 0, 0, 0, ''),
(68, 0, 0, 10, 1, 3, 0, 0, 0, 0, ''),
(69, 0, 0, 11, 1, 3, 0, 0, 0, 0, ''),
(70, 47, 0, 9, 1, 3, 0, 0, 0, 0, ''),
(71, 47, 0, 10, 1, 3, 0, 0, 0, 0, ''),
(72, 47, 0, 11, 1, 3, 0, 0, 0, 0, ''),
(73, 63, 0, 9, 1, 3, 0, 0, 0, 0, ''),
(74, 63, 0, 10, 1, 3, 0, 0, 0, 0, ''),
(75, 63, 0, 11, 1, 3, 0, 0, 0, 0, ''),
(76, 46, 0, 9, 1, 3, 0, 0, 0, 0, ''),
(77, 46, 0, 10, 1, 3, 0, 0, 0, 0, ''),
(78, 46, 0, 11, 1, 3, 0, 0, 0, 0, ''),
(79, 68, 0, 5, 1, 2, 0, 0, 0, 0, ''),
(80, 68, 0, 4, 1, 2, 0, 0, 0, 0, ''),
(81, 68, 0, 7, 1, 2, 0, 0, 0, 0, ''),
(82, 68, 0, 6, 1, 2, 0, 0, 0, 0, ''),
(83, 72, 0, 8, 1, 3, 0, 0, 0, 0, ''),
(84, 45, 0, 0, 1, 3, 0, 0, 0, 0, ''),
(85, 46, 0, 0, 1, 3, 0, 0, 0, 0, ''),
(86, 47, 0, 0, 1, 3, 0, 0, 0, 0, ''),
(87, 63, 0, 0, 1, 3, 0, 0, 0, 0, ''),
(88, 72, 0, 0, 1, 3, 0, 0, 0, 0, ''),
(89, 60, 0, 5, 3, 2, 0, 0, 0, 0, ''),
(90, 60, 0, 4, 3, 2, 0, 0, 0, 0, ''),
(91, 60, 0, 7, 3, 2, 0, 0, 0, 0, ''),
(92, 60, 0, 6, 3, 2, 0, 0, 0, 0, ''),
(93, 0, 0, 5, 3, 2, 0, 0, 0, 0, ''),
(94, 0, 0, 4, 3, 2, 0, 0, 0, 0, ''),
(95, 0, 0, 7, 3, 2, 0, 0, 0, 0, ''),
(96, 0, 0, 6, 3, 2, 0, 0, 0, 0, ''),
(97, 73, 0, 8, 1, 3, 0, 0, 0, 0, ''),
(98, 73, 0, 9, 1, 3, 0, 0, 0, 0, ''),
(99, 73, 0, 10, 1, 3, 0, 0, 0, 0, ''),
(100, 73, 0, 11, 1, 3, 0, 0, 0, 0, ''),
(101, 68, 0, 5, 3, 2, 0, 0, 0, 0, ''),
(102, 68, 0, 4, 3, 2, 0, 0, 0, 0, ''),
(103, 68, 0, 7, 3, 2, 0, 0, 0, 0, ''),
(104, 68, 0, 6, 3, 2, 0, 0, 0, 0, ''),
(105, 70, 0, 5, 1, 2, 0, 0, 0, 0, ''),
(106, 70, 0, 4, 1, 2, 0, 0, 0, 0, ''),
(107, 70, 0, 7, 1, 2, 0, 0, 0, 0, ''),
(108, 70, 0, 6, 1, 2, 0, 0, 0, 0, ''),
(109, 60, 1, 5, 1, 2, 0, 0, 0, 0, ''),
(110, 61, 1, 5, 1, 2, 0, 0, 0, 0, ''),
(111, 62, 1, 5, 1, 2, 0, 0, 0, 0, ''),
(112, 64, 1, 5, 1, 2, 0, 0, 0, 0, ''),
(113, 65, 1, 5, 1, 2, 0, 0, 0, 0, ''),
(114, 66, 1, 5, 1, 2, 0, 0, 0, 0, ''),
(115, 67, 1, 5, 1, 2, 0, 0, 0, 0, ''),
(116, 68, 1, 5, 1, 2, 0, 0, 0, 0, ''),
(117, 69, 1, 5, 1, 2, 0, 0, 0, 0, ''),
(118, 70, 1, 5, 1, 2, 0, 0, 0, 0, ''),
(119, 71, 1, 5, 1, 2, 0, 0, 0, 0, ''),
(120, 189, 1, 5, 1, 2, 0, 0, 0, 0, ''),
(121, 60, 1, 0, 1, 2, 0, 0, 0, 0, ''),
(122, 61, 1, 0, 1, 2, 0, 0, 0, 0, ''),
(123, 62, 1, 0, 1, 2, 0, 0, 0, 0, ''),
(124, 64, 1, 0, 1, 2, 0, 0, 0, 0, ''),
(125, 65, 1, 0, 1, 2, 0, 0, 0, 0, ''),
(126, 66, 1, 0, 1, 2, 0, 0, 0, 0, ''),
(127, 67, 1, 0, 1, 2, 0, 0, 0, 0, ''),
(128, 68, 1, 0, 1, 2, 0, 0, 0, 0, ''),
(129, 69, 1, 0, 1, 2, 0, 0, 0, 0, ''),
(130, 70, 1, 0, 1, 2, 0, 0, 0, 0, ''),
(131, 71, 1, 0, 1, 2, 0, 0, 0, 0, ''),
(132, 189, 1, 0, 1, 2, 0, 0, 0, 0, ''),
(133, 45, 1, 5, 1, 3, 0, 0, 0, 0, ''),
(134, 46, 1, 5, 1, 3, 0, 0, 0, 0, ''),
(135, 47, 1, 5, 1, 3, 0, 0, 0, 0, ''),
(136, 63, 1, 5, 1, 3, 0, 0, 0, 0, ''),
(137, 72, 1, 5, 1, 3, 0, 0, 0, 0, ''),
(138, 73, 1, 5, 1, 3, 0, 0, 0, 0, ''),
(139, 74, 1, 5, 1, 3, 0, 0, 0, 0, ''),
(140, 75, 1, 5, 1, 3, 0, 0, 0, 0, ''),
(141, 76, 1, 5, 1, 3, 0, 0, 0, 0, ''),
(142, 77, 1, 5, 1, 3, 0, 0, 0, 0, ''),
(143, 45, 1, 0, 1, 3, 0, 0, 0, 0, ''),
(144, 46, 1, 0, 1, 3, 0, 0, 0, 0, ''),
(145, 47, 1, 0, 1, 3, 0, 0, 0, 0, ''),
(146, 63, 1, 0, 1, 3, 0, 0, 0, 0, ''),
(147, 72, 1, 0, 1, 3, 0, 0, 0, 0, ''),
(148, 73, 1, 0, 1, 3, 0, 0, 0, 0, ''),
(149, 74, 1, 0, 1, 3, 0, 0, 0, 0, ''),
(150, 75, 1, 0, 1, 3, 0, 0, 0, 0, ''),
(151, 76, 1, 0, 1, 3, 0, 0, 0, 0, ''),
(152, 77, 1, 0, 1, 3, 0, 0, 0, 0, ''),
(153, 41, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(154, 48, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(155, 78, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(156, 79, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(157, 80, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(158, 81, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(159, 82, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(160, 83, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(161, 84, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(162, 85, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(163, 86, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(164, 87, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(165, 88, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(166, 89, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(167, 90, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(168, 91, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(169, 92, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(170, 93, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(171, 94, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(172, 95, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(173, 96, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(174, 97, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(175, 98, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(176, 99, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(177, 100, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(178, 101, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(179, 102, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(180, 103, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(181, 104, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(182, 105, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(183, 106, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(184, 107, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(185, 108, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(186, 109, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(187, 110, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(188, 111, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(189, 112, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(190, 113, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(191, 114, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(192, 115, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(193, 116, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(194, 117, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(195, 118, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(196, 119, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(197, 120, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(198, 121, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(199, 122, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(200, 123, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(201, 124, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(202, 125, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(203, 126, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(204, 127, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(205, 128, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(206, 129, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(207, 130, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(208, 131, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(209, 132, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(210, 133, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(211, 134, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(212, 135, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(213, 136, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(214, 137, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(215, 138, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(216, 139, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(217, 140, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(218, 141, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(219, 142, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(220, 143, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(221, 144, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(222, 145, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(223, 146, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(224, 147, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(225, 148, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(226, 149, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(227, 150, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(228, 151, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(229, 152, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(230, 153, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(231, 154, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(232, 155, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(233, 156, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(234, 157, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(235, 158, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(236, 159, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(237, 160, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(238, 161, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(239, 162, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(240, 163, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(241, 164, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(242, 165, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(243, 166, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(244, 167, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(245, 168, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(246, 169, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(247, 170, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(248, 171, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(249, 172, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(250, 173, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(251, 174, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(252, 175, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(253, 176, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(254, 177, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(255, 178, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(256, 179, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(257, 180, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(258, 181, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(259, 182, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(260, 183, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(261, 184, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(262, 185, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(263, 186, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(264, 187, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(265, 188, 1, 5, 1, 4, 0, 0, 0, 0, ''),
(266, 41, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(267, 48, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(268, 78, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(269, 79, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(270, 80, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(271, 81, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(272, 82, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(273, 83, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(274, 84, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(275, 85, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(276, 86, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(277, 87, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(278, 88, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(279, 89, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(280, 90, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(281, 91, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(282, 92, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(283, 93, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(284, 94, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(285, 95, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(286, 96, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(287, 97, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(288, 98, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(289, 99, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(290, 100, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(291, 101, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(292, 102, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(293, 103, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(294, 104, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(295, 105, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(296, 106, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(297, 107, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(298, 108, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(299, 109, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(300, 110, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(301, 111, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(302, 112, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(303, 113, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(304, 114, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(305, 115, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(306, 116, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(307, 117, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(308, 118, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(309, 119, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(310, 120, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(311, 121, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(312, 122, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(313, 123, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(314, 124, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(315, 125, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(316, 126, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(317, 127, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(318, 128, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(319, 129, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(320, 130, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(321, 131, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(322, 132, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(323, 133, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(324, 134, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(325, 135, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(326, 136, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(327, 137, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(328, 138, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(329, 139, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(330, 140, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(331, 141, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(332, 142, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(333, 143, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(334, 144, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(335, 145, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(336, 146, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(337, 147, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(338, 148, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(339, 149, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(340, 150, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(341, 151, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(342, 152, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(343, 153, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(344, 154, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(345, 155, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(346, 156, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(347, 157, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(348, 158, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(349, 159, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(350, 160, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(351, 161, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(352, 162, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(353, 163, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(354, 164, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(355, 165, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(356, 166, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(357, 167, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(358, 168, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(359, 169, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(360, 170, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(361, 171, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(362, 172, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(363, 173, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(364, 174, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(365, 175, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(366, 176, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(367, 177, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(368, 178, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(369, 179, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(370, 180, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(371, 181, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(372, 182, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(373, 183, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(374, 184, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(375, 185, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(376, 186, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(377, 187, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(378, 188, 1, 0, 1, 4, 0, 0, 0, 0, ''),
(379, 60, 2, 4, 3, 2, 0, 0, 0, 0, ''),
(380, 61, 2, 4, 3, 2, 0, 0, 0, 0, ''),
(381, 62, 2, 4, 3, 2, 0, 0, 0, 0, ''),
(382, 64, 2, 4, 3, 2, 0, 0, 0, 0, ''),
(383, 65, 2, 4, 3, 2, 0, 0, 0, 0, ''),
(384, 66, 2, 4, 3, 2, 0, 0, 0, 0, ''),
(385, 67, 2, 4, 3, 2, 0, 0, 0, 0, ''),
(386, 68, 2, 4, 3, 2, 0, 0, 0, 0, ''),
(387, 69, 2, 4, 3, 2, 0, 0, 0, 0, ''),
(388, 70, 2, 4, 3, 2, 0, 0, 0, 0, ''),
(389, 60, 2, 0, 3, 2, 0, 0, 0, 0, ''),
(390, 61, 2, 0, 3, 2, 0, 0, 0, 0, ''),
(391, 62, 2, 0, 3, 2, 0, 0, 0, 0, ''),
(392, 64, 2, 0, 3, 2, 0, 0, 0, 0, ''),
(393, 65, 2, 0, 3, 2, 0, 0, 0, 0, ''),
(394, 66, 2, 0, 3, 2, 0, 0, 0, 0, ''),
(395, 67, 2, 0, 3, 2, 0, 0, 0, 0, ''),
(396, 68, 2, 0, 3, 2, 0, 0, 0, 0, ''),
(397, 69, 2, 0, 3, 2, 0, 0, 0, 0, ''),
(398, 70, 2, 0, 3, 2, 0, 0, 0, 0, ''),
(399, 60, 2, 5, 1, 2, 0, 0, 0, 0, ''),
(400, 61, 2, 5, 1, 2, 0, 0, 0, 0, ''),
(401, 62, 2, 5, 1, 2, 0, 0, 0, 0, ''),
(402, 64, 2, 5, 1, 2, 0, 0, 0, 0, ''),
(403, 65, 2, 5, 1, 2, 0, 0, 0, 0, ''),
(404, 66, 2, 5, 1, 2, 0, 0, 0, 0, ''),
(405, 67, 2, 5, 1, 2, 0, 0, 0, 0, ''),
(406, 68, 2, 5, 1, 2, 0, 0, 0, 0, ''),
(407, 69, 2, 5, 1, 2, 0, 0, 0, 0, ''),
(408, 70, 2, 5, 1, 2, 0, 0, 0, 0, ''),
(409, 60, 2, 0, 1, 2, 0, 0, 0, 0, ''),
(410, 61, 2, 0, 1, 2, 0, 0, 0, 0, ''),
(411, 62, 2, 0, 1, 2, 0, 0, 0, 0, ''),
(412, 64, 2, 0, 1, 2, 0, 0, 0, 0, ''),
(413, 65, 2, 0, 1, 2, 0, 0, 0, 0, ''),
(414, 66, 2, 0, 1, 2, 0, 0, 0, 0, ''),
(415, 67, 2, 0, 1, 2, 0, 0, 0, 0, ''),
(416, 68, 2, 0, 1, 2, 0, 0, 0, 0, ''),
(417, 69, 2, 0, 1, 2, 0, 0, 0, 0, ''),
(418, 70, 2, 0, 1, 2, 0, 0, 0, 0, ''),
(419, 71, 2, 5, 1, 2, 0, 0, 0, 0, ''),
(420, 189, 2, 5, 1, 2, 0, 0, 0, 0, ''),
(421, 60, 1, 9, 1, 2, 0, 0, 0, 0, ''),
(422, 61, 1, 9, 1, 2, 0, 0, 0, 0, ''),
(423, 62, 1, 9, 1, 2, 0, 0, 0, 0, ''),
(424, 64, 1, 9, 1, 2, 0, 0, 0, 0, ''),
(425, 65, 1, 9, 1, 2, 0, 0, 0, 0, ''),
(426, 66, 1, 9, 1, 2, 0, 0, 0, 0, ''),
(427, 67, 1, 9, 1, 2, 0, 0, 0, 0, ''),
(428, 68, 1, 9, 1, 2, 0, 0, 0, 0, ''),
(429, 69, 1, 9, 1, 2, 0, 0, 0, 0, ''),
(430, 70, 1, 9, 1, 2, 0, 0, 0, 0, '');

-- --------------------------------------------------------

--
-- Table structure for table `material`
--

CREATE TABLE `material` (
  `material_id` int(11) NOT NULL,
  `name` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `class_id` int(11) NOT NULL,
  `subject_id` int(11) NOT NULL,
  `teacher_id` int(11) NOT NULL,
  `description` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `file_name` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `file_type` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `timestamp` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `material`
--

INSERT INTO `material` (`material_id`, `name`, `class_id`, `subject_id`, `teacher_id`, `description`, `file_name`, `file_type`, `timestamp`) VALUES
(1, 'Study material for Nursery One', 2, 5, 1, 'This is for class only.', 'profile.png', 'docx', '2018-08-19');

-- --------------------------------------------------------

--
-- Table structure for table `noticeboard`
--

CREATE TABLE `noticeboard` (
  `noticeboard_id` int(11) NOT NULL,
  `title` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `location` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `timestamp` int(11) NOT NULL,
  `description` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `noticeboard`
--

INSERT INTO `noticeboard` (`noticeboard_id`, `title`, `location`, `timestamp`, `description`) VALUES
(3, 'Second meeting coming up soon', 'Udemy Forum', 1575136800, 'The meeting is coming up soon. Ensure you are fully prepared.'),
(4, 'Parent Teacher Association Meeting.', 'Ontario Location', 1777485600, 'This is the new updated information as regards the meeting.');

-- --------------------------------------------------------

--
-- Table structure for table `parent`
--

CREATE TABLE `parent` (
  `parent_id` int(11) NOT NULL,
  `sname` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `mname` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `lname` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `phone` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `address` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `birthday` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `age` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `nationality` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `state` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `nin` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `gender` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `m_tongue` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `occupation` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `email` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `password` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `login_status` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `religion` varchar(50) DEFAULT NULL,
  `school_id` int(11) DEFAULT NULL,
  `school_number` varchar(50) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `parent`
--

INSERT INTO `parent` (`parent_id`, `sname`, `mname`, `lname`, `phone`, `address`, `birthday`, `age`, `nationality`, `state`, `nin`, `gender`, `m_tongue`, `occupation`, `email`, `password`, `login_status`, `religion`, `school_id`, `school_number`) VALUES
(4, 'Mr.Gilbert', 'mora', 'bargains', '0786332137', 'kitende', '09/30/2003', '24', 'ugandan', 'central', 'cm4445rtt455', 'male', 'luganda', 'employed', 'parent@parent.com', '7110eda4d09e062aa5e4a390b0a572ac0d2c0220', '0', NULL, NULL, NULL),
(7, 'mugerwa', 'ismail', 'semakadde', '0743946261', 'KITENDE', '03/03/1927', '98', 'ugandan', 'central', '3444444', 'male', 'LUGANDA', 'worker', 'oscar@school.com', '1f2c514d06da7cbe8e45a4c51d3d806543926228', '', NULL, NULL, NULL),
(6, 'Mr.bukasa', 'mora', 'bargains', '0786332137', 'kitende', '09/30/2003', '24', 'ugandan', 'central', 'cm4445rtt455', 'male', 'luganda', 'employed', 'parent@parent.com', '7110eda4d09e062aa5e4a390b0a572ac0d2c0220', '0', NULL, NULL, NULL),
(8, 'okello', 'Allana ', 'masike', '2323232323', 'KITENDE', '03/03/1927', '98', 'ugandan', 'central', '3444444', 'male', 'English', 'worker', 'adella@school.com', '75c3f5548307f9e56ee8807529e963dad03a51ab', '', 'Christian', NULL, NULL),
(9, 'mulongo ', 'Andriana ', 'jose', '0785434772', 'Kitende Entebbe. along kitende road', '03/05/2008', '17', 'iran', 'central', '123738478347CV', 'male', 'Swahili', 'fghgfhgf', 'parent@admin.com', 'd033e22ae348aeb5660fc2140aec35850c4da997', '', 'Traditional', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `payment`
--

CREATE TABLE `payment` (
  `payment_id` int(11) NOT NULL,
  `expense_category_id` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `title` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `payment_type` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `invoice_id` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `student_id` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `method` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `description` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `amount` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `discount` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `timestamp` int(11) NOT NULL,
  `year` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `term_id` int(11) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `payment`
--

INSERT INTO `payment` (`payment_id`, `expense_category_id`, `title`, `payment_type`, `invoice_id`, `student_id`, `method`, `description`, `amount`, `discount`, `timestamp`, `year`, `term_id`) VALUES
(2, '5', 'Purchase of school reading', 'expense', '', '', '2', 'This was purchase by the school administrator for the purpose of having reading books in the school.<br>', '5000', '', 556644564, '2019-2020', NULL),
(5, '5', 'Purchase of school chalks', 'expense', '', '', '1', 'Purchase of school chalks<br>', '3000', '', 556644564, '2019-2020', NULL),
(6, '', 'Part payment for eLibrary', '', '2', '45', '1', 'income', '5000', '0', 556644564, '', NULL),
(7, '', 'Another payment for eLibrary', 'income', '3', '45', '1', 'Another payment for eLibrary', '2000', '0', 445667865, '', NULL),
(8, '', 'Part payment for eLibrary', 'income', '2', '45', '1', 'Part payment for eLibrary', '1200', '', 556644564, '', NULL),
(9, '5', 'New chalk purchased', 'expense', '', '', '3', 'New chalk purchased<br>', '1000', '', 556644564, '2019-2020', NULL),
(10, '', 'Another Part payment for eLibrary.', 'income', '2', '45', '1', 'Another Part payment for eLibrary.', '5000', '', 1576951200, '2019-2020', NULL),
(11, '', 'school fees', 'income', '4', '46', '2', 'dd', '10000', '0', 1770141600, '2024-2040', NULL),
(12, '5', 'beans', 'expense', '', '', '1', '', '900', '', 2026, '2024-2040', NULL),
(13, '5', 'erp books', 'expense', '', '', '1', '', '100', '', 2026, '2024-2040', NULL),
(14, '5', 'transport', 'expense', '', '', '1', '', '100', '', 2026, '2024-2040', NULL),
(15, '5', 'posho', 'expense', '', '', '1', '', '900', '', 2026, '2024-2040', NULL),
(16, '', 'school fees', 'income', '5', '63', '2', '', '1000', '0', 1770141600, '2024-2040', NULL),
(17, '', 'school fees', 'income', '6', '63', '2', 'fees', '1000', '0', 1770141600, '2024-2040', NULL),
(18, '', 'school fees', 'income', '7', '46', '2', 'edewd', '1000', '0', 1770141600, '2024-2040', NULL),
(19, '', 'dsd', 'income', '8', '62', '2', 'gfgfgf', '1000', '0', 1771869600, '', NULL),
(20, '', 'sfdf', 'income', '9', '46', '2', 'ewewq', '1000', '0', 1771869600, '', NULL),
(21, '5', 'shoes', 'expense', '', '', '1', '', '10000', '', 2026, '', NULL),
(22, '', '', '', '', '300', 'Mobile Money', '', '500', '', 2026, '', 1),
(23, '', '', '', '', '300', 'cash', '', '5000', '', 2026, '', 2),
(24, '', '', '', '', '300', 'bank', '', '100', '', 2026, '', 1),
(25, '', '', '', '', '300', 'cash', '', '1', '', 2026, '', 1),
(26, '', '', '', '', '70', 'bank', '', '10', '', 2026, '', NULL),
(27, '', '', '', '', '189', 'cash', '', '200', '', 2026, '', NULL),
(28, '', '', '', '', '300', 'cash', '', '5000', '', 2026, '', NULL),
(29, '', '', '', '', '300', 'cash', '', '1000', '', 2026, '', 1),
(30, '', '', '', '', '300', 'cash', '', '5000', '', 2026, '', 1),
(31, '', '', '', '', '293', 'cash', '', '200', '', 2026, '', 1),
(32, '', '', '', '', '300', 'cash', '', '200', '', 2026, '', 1),
(33, '', '', '', '', '217', 'cash', '', '333', '', 2026, '', 1),
(34, '', '', '', '', '278', 'cash', '', '100', '', 2026, '', 1),
(35, '', '', '', '', '278', 'cash', '', '79900', '', 2026, '', 1);

-- --------------------------------------------------------

--
-- Table structure for table `promotion_history`
--

CREATE TABLE `promotion_history` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `from_class_id` int(11) NOT NULL,
  `to_class_id` int(11) NOT NULL,
  `from_section_id` int(11) DEFAULT NULL,
  `to_section_id` int(11) DEFAULT NULL,
  `from_session` varchar(50) NOT NULL,
  `to_session` varchar(50) NOT NULL,
  `status` varchar(20) NOT NULL,
  `promoted_on` date NOT NULL DEFAULT curdate()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `promotion_history`
--

INSERT INTO `promotion_history` (`id`, `student_id`, `from_class_id`, `to_class_id`, `from_section_id`, `to_section_id`, `from_session`, `to_session`, `status`, `promoted_on`) VALUES
(1, 45, 2, 2, 0, 0, '', '', 'Repeated', '2026-01-31'),
(2, 60, 2, 2, 2, 2, '', '', 'Repeated', '2026-01-31'),
(3, 61, 2, 2, 2, 2, '', '', 'Repeated', '2026-01-31'),
(4, 62, 2, 2, 1, 1, '', '', 'Repeated', '2026-01-31'),
(5, 63, 2, 2, 1, 1, '', '', 'Repeated', '2026-01-31'),
(6, 45, 2, 2, 0, 0, '', '', 'Repeated', '2026-01-31'),
(7, 60, 2, 2, 2, 2, '', '', 'Repeated', '2026-01-31'),
(8, 61, 2, 2, 2, 2, '', '', 'Repeated', '2026-01-31'),
(9, 62, 2, 2, 1, 1, '', '', 'Repeated', '2026-01-31'),
(10, 63, 2, 2, 1, 1, '', '', 'Repeated', '2026-01-31'),
(11, 45, 2, 2, 0, 0, '', '', 'Repeated', '2026-01-31'),
(12, 60, 2, 2, 2, 2, '', '', 'Repeated', '2026-01-31'),
(13, 61, 2, 2, 2, 2, '', '', 'Repeated', '2026-01-31'),
(14, 62, 2, 2, 1, 1, '', '', 'Repeated', '2026-01-31'),
(15, 63, 2, 2, 1, 1, '', '', 'Repeated', '2026-01-31'),
(16, 45, 2, 3, 0, 5, '', '', 'Promoted', '2026-01-31'),
(17, 60, 2, 2, 2, 2, '', '', 'Repeated', '2026-01-31'),
(18, 61, 2, 2, 2, 2, '', '', 'Repeated', '2026-01-31'),
(19, 62, 2, 2, 1, 1, '', '', 'Repeated', '2026-01-31'),
(20, 63, 2, 3, 1, 5, '', '', 'Promoted', '2026-01-31'),
(21, 60, 2, 2, 2, 2, '', '', 'Repeated', '2026-02-05'),
(22, 61, 2, 2, 2, 2, '', '', 'Repeated', '2026-02-05'),
(23, 62, 2, 2, 1, 1, '', '', 'Repeated', '2026-02-05'),
(24, 64, 2, 2, 2, 2, '', '', 'Repeated', '2026-02-05'),
(25, 65, 2, 2, 2, 2, '', '', 'Repeated', '2026-02-05'),
(26, 66, 2, 2, 1, 1, '', '', 'Repeated', '2026-02-05'),
(27, 67, 2, 2, 1, 1, '', '', 'Repeated', '2026-02-05');

-- --------------------------------------------------------

--
-- Table structure for table `schools`
--

CREATE TABLE `schools` (
  `id` int(11) NOT NULL,
  `school_number` varchar(50) NOT NULL,
  `name` varchar(255) NOT NULL,
  `status` enum('active','inactive') DEFAULT 'inactive',
  `expiry_date` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `schools`
--

INSERT INTO `schools` (`id`, `school_number`, `name`, `status`, `expiry_date`, `created_at`) VALUES
(1, '001', 'Green Valley High School', 'active', '2026-05-10', '2026-02-02 13:42:38'),
(2, 'SCH-002', 'Sunrise Primary School', 'active', '2026-03-31', '2026-02-02 13:42:38'),
(3, 'SCH-003', 'Riverdale Academy', 'inactive', '2026-12-31', '2026-02-02 13:42:38'),
(4, 'SCH-004', 'Mountain View College', 'active', '2025-12-31', '2026-02-02 13:42:38');

-- --------------------------------------------------------

--
-- Table structure for table `section`
--

CREATE TABLE `section` (
  `section_id` int(11) NOT NULL,
  `name` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `nick_name` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `class_id` int(11) NOT NULL,
  `teacher_id` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `section`
--

INSERT INTO `section` (`section_id`, `name`, `nick_name`, `class_id`, `teacher_id`) VALUES
(3, 'Stream A', ' A', 2, 1),
(4, 'stream B', 'B', 2, 1),
(5, 'south', 'S', 3, 1);

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `settings_id` int(11) NOT NULL,
  `type` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `description` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`settings_id`, `type`, `description`) VALUES
(1, 'system_name', 'ST MONICA PRIMARY SCHOOL'),
(2, 'system_title', 'st monica ps'),
(3, 'address', 'Kitende Entebbe.'),
(4, 'phone', '+256743946261'),
(6, 'currency', 'ugx'),
(7, 'system_email', 'payment@spotnet.com'),
(11, 'language', 'english'),
(12, 'text_align', 'left-to-right'),
(16, 'skin_colour', 'default'),
(21, 'session', '2026-2027'),
(22, 'footer', 'St Monica Primary school-0756722921 '),
(116, 'paypal_email', 'info@spotnet.com'),
(119, 'stripe_setting', '[{\"stripe_active\":\"1\",\"testmode\":\"off\",\"secret_key\":\"test secret key\",\"public_key\":\"test public key\",\"secret_live_key\":\"live secret key\",\"public_live_key\":\"live public key\"}]'),
(122, 'paypal_setting', '[{\"paypal_active\":\"1\",\"paypal_mode\":\"sandbox\",\"sandbox_client_id\":\"client id sandbox\",\"production_client_id\":\"client - production\"}]');

-- --------------------------------------------------------

--
-- Table structure for table `sms_settings`
--

CREATE TABLE `sms_settings` (
  `sms_setting_id` int(11) NOT NULL,
  `type` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `info` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `sms_settings`
--

INSERT INTO `sms_settings` (`sms_setting_id`, `type`, `info`) VALUES
(12, 'msg91_sender_id', 'sender id'),
(11, 'msg91_authentication_key', 'msg91 auth key'),
(10, 'clickatell_apikey', 'kB79zB4ASjS1VFri-orKmQ=='),
(9, 'clickatell_password', 'Spotnet123technologies?'),
(8, 'clickatell_username', 'sendtoosxent1777117678'),
(13, 'msg91_route', 'route'),
(14, 'msg91_country_code', 'country code'),
(15, 'active_sms_gateway', 'disabled');

-- --------------------------------------------------------

--
-- Table structure for table `social_category`
--

CREATE TABLE `social_category` (
  `social_category_id` int(11) NOT NULL,
  `name` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `colour` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `icon` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `description` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `social_category`
--

INSERT INTO `social_category` (`social_category_id`, `name`, `colour`, `icon`, `description`) VALUES
(2, 'Romance', 'danger', 'fa-male', 'This is for romance chat room'),
(3, 'Event', 'primary', 'fa-book', 'This is for event chat room');

-- --------------------------------------------------------

--
-- Table structure for table `student`
--

CREATE TABLE `student` (
  `student_id` int(11) NOT NULL,
  `sname` longtext NOT NULL,
  `mname` longtext NOT NULL,
  `lname` longtext NOT NULL,
  `birthday` longtext NOT NULL,
  `age` longtext NOT NULL,
  `place_birth` longtext NOT NULL,
  `sex` longtext NOT NULL,
  `m_tongue` longtext NOT NULL,
  `religion` longtext NOT NULL,
  `blood_group` longtext NOT NULL,
  `address` longtext NOT NULL,
  `city` longtext NOT NULL,
  `state` longtext NOT NULL,
  `nationality` longtext NOT NULL,
  `phone` longtext NOT NULL,
  `email` longtext NOT NULL,
  `ps_attended` longtext NOT NULL,
  `ps_address` longtext NOT NULL,
  `ps_purpose` longtext NOT NULL,
  `class_study` longtext NOT NULL,
  `date_of_leaving` longtext NOT NULL,
  `am_date` longtext NOT NULL,
  `tran_cert` longtext NOT NULL,
  `dob_cert` longtext NOT NULL,
  `mark_join` longtext NOT NULL,
  `physical_h` longtext NOT NULL,
  `password` longtext NOT NULL,
  `father_name` longtext NOT NULL,
  `mother_name` longtext NOT NULL,
  `class_id` longtext NOT NULL,
  `section_id` int(11) NOT NULL,
  `parent_id` int(11) NOT NULL,
  `roll` longtext NOT NULL,
  `transport_id` int(11) NOT NULL,
  `dormitory_id` int(11) NOT NULL,
  `house_id` int(11) NOT NULL,
  `student_category_id` int(11) NOT NULL,
  `club_id` int(11) NOT NULL,
  `session` longtext NOT NULL,
  `promotion_status` varchar(20) DEFAULT NULL,
  `card_number` longtext NOT NULL,
  `issue_date` longtext NOT NULL,
  `expire_date` longtext NOT NULL,
  `dormitory_room_number` longtext NOT NULL,
  `more_entries` longtext NOT NULL,
  `login_status` longtext NOT NULL,
  `school_id` int(11) DEFAULT NULL,
  `arrears` decimal(10,2) DEFAULT 0.00,
  `school_number` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `student`
--

INSERT INTO `student` (`student_id`, `sname`, `mname`, `lname`, `birthday`, `age`, `place_birth`, `sex`, `m_tongue`, `religion`, `blood_group`, `address`, `city`, `state`, `nationality`, `phone`, `email`, `ps_attended`, `ps_address`, `ps_purpose`, `class_study`, `date_of_leaving`, `am_date`, `tran_cert`, `dob_cert`, `mark_join`, `physical_h`, `password`, `father_name`, `mother_name`, `class_id`, `section_id`, `parent_id`, `roll`, `transport_id`, `dormitory_id`, `house_id`, `student_category_id`, `club_id`, `session`, `promotion_status`, `card_number`, `issue_date`, `expire_date`, `dormitory_room_number`, `more_entries`, `login_status`, `school_id`, `arrears`, `school_number`) VALUES
(41, 'nansamba poline', 'nansamba poline', 'nansamba poline', '09/30/2003', '16', 'Uganda', 'female', 'Mother Tongue', 'Muslim', 'B+', 'Address', 'City', 'Uganda', 'Ugandan', '+25674345667', 'student@student.com', 'Previous school attended', 'Previous school address', 'Purpose Of Leaving', 'Class In Which Was Studying', '2011-08-10', '2011-08-19', 'Yes', 'Yes', 'Yes', 'No', '7110eda4d09e062aa5e4a390b0a572ac0d2c0220', '', '', '4', 0, 4, '5bf8161', 0, 2, 1, 2, 1, '2019-2020', NULL, '', '', '', '', '', '1', NULL, 0.00, NULL),
(45, 'Male', 'Henry', ' Stanley', '09/30/2003', '16', 'Uganda', 'male', 'Mother Tongue', 'Muslim', 'B+', 'Address', 'City', 'Uganda', 'Ugandan', '+25674345667', 'stan@student.com', 'Previous school attended', 'Previous school address', 'Purpose Of Leaving', 'Class In Which Was Studying', '2011-08-10', '2011-08-19', 'Yes', 'Yes', 'Yes', 'No', '7110eda4d09e062aa5e4a390b0a572ac0d2c0220', '', '', '3', 0, 4, '5bf8161', 0, 2, 1, 2, 1, '2019-2020', 'Promoted', '', '', '', '', '', '1', NULL, 100000.00, NULL),
(46, 'Mutalemwa Silva', 'Mutalemwa Silva', 'Mutalemwa Silva', '09/30/2003', '16', 'Uganda', 'male', 'Mother Tongue', 'Muslim', 'B+', 'Address', 'City', 'Uganda', 'Ugandan', '+25674345667', 'student@student.com', 'Previous school attended', 'Previous school address', 'Purpose Of Leaving', 'Class In Which Was Studying', '2011-08-10', '2011-08-19', 'Yes', 'Yes', 'Yes', 'No', '7110eda4d09e062aa5e4a390b0a572ac0d2c0220', '', '', '3', 0, 4, '5bf8161', 0, 2, 1, 2, 1, '2019-2020', NULL, '', '', '', '', '', '0', NULL, 100000.00, NULL),
(47, 'Matove anold', 'Matove anold', 'Matove anold', '09/30/2003', '16', 'Uganda', 'male', 'Mother Tongue', 'Muslim', 'B+', 'Address', 'City', 'Uganda', 'Ugandan', '+25674345667', 'student@student.com', 'Previous school attended', 'Previous school address', 'Purpose Of Leaving', 'Class In Which Was Studying', '2011-08-10', '2011-08-19', 'Yes', 'Yes', 'Yes', 'No', '7110eda4d09e062aa5e4a390b0a572ac0d2c0220', '', '', '3', 0, 4, '5bf8161', 0, 2, 1, 2, 1, '2019-2020', NULL, '', '', '', '', '', '0', NULL, 100000.00, NULL),
(48, 'Nalubega Amina', 'Nalubega Amina', 'Nalubega Amina', '09/30/2003', '16', 'Uganda', 'female', 'Mother Tongue', 'Muslim', 'B+', 'Address', 'City', 'Uganda', 'Ugandan', '+25674345667', 'student@student.com', 'Previous school attended', 'Previous school address', 'Purpose Of Leaving', 'Class In Which Was Studying', '2011-08-10', '2011-08-19', 'Yes', 'Yes', 'Yes', 'No', '7110eda4d09e062aa5e4a390b0a572ac0d2c0220', '', '', '4', 0, 4, '5bf8161', 0, 2, 1, 2, 1, '2019-2020', NULL, '', '', '', '', '', '0', NULL, 0.00, NULL),
(49, 'nansamba poline', 'nansamba poline', 'nansamba poline', '09/30/2003', '16', 'Uganda', 'female', 'Mother Tongue', 'Muslim', 'B+', 'Address', 'City', 'Uganda', 'Ugandan', '+25674345667', 'student@student.com', 'Previous school attended', 'Previous school address', 'Purpose Of Leaving', 'Class In Which Was Studying', '2011-08-10', '2011-08-19', 'Yes', 'Yes', 'Yes', 'No', '7110eda4d09e062aa5e4a390b0a572ac0d2c0220', '', '', '6', 0, 4, '5bf8161', 0, 2, 1, 2, 1, '2019-2020', NULL, '', '', '', '', '', '0', NULL, 0.00, NULL),
(50, 'nansamba poline', 'nansamba poline', 'nansamba poline', '09/30/2003', '16', 'Uganda', 'female', 'Mother Tongue', 'Muslim', 'B+', 'Address', 'City', 'Uganda', 'Ugandan', '+25674345667', 'student@student.com', 'Previous school attended', 'Previous school address', 'Purpose Of Leaving', 'Class In Which Was Studying', '2011-08-10', '2011-08-19', 'Yes', 'Yes', 'Yes', 'No', '7110eda4d09e062aa5e4a390b0a572ac0d2c0220', '', '', '6', 0, 4, '5bf8161', 0, 2, 1, 2, 1, '2019-2020', NULL, '', '', '', '', '', '0', NULL, 0.00, NULL),
(51, 'nansamba poline', 'nansamba poline', 'nansamba poline', '09/30/2003', '16', 'Uganda', 'female', 'Mother Tongue', 'Muslim', 'B+', 'Address', 'City', 'Uganda', 'Ugandan', '+25674345667', 'student@student.com', 'Previous school attended', 'Previous school address', 'Purpose Of Leaving', 'Class In Which Was Studying', '2011-08-10', '2011-08-19', 'Yes', 'Yes', 'Yes', 'No', '7110eda4d09e062aa5e4a390b0a572ac0d2c0220', '', '', '6', 0, 4, '5bf8161', 0, 2, 1, 2, 1, '2019-2020', NULL, '', '', '', '', '', '0', NULL, 0.00, NULL),
(52, 'nansamba poline', 'nansamba poline', 'nansamba poline', '09/30/2003', '16', 'Uganda', 'female', 'Mother Tongue', 'Muslim', 'B+', 'Address', 'City', 'Uganda', 'Ugandan', '+25674345667', 'student@student.com', 'Previous school attended', 'Previous school address', 'Purpose Of Leaving', 'Class In Which Was Studying', '2011-08-10', '2011-08-19', 'Yes', 'Yes', 'Yes', 'No', '7110eda4d09e062aa5e4a390b0a572ac0d2c0220', '', '', '6', 0, 4, '5bf8161', 0, 2, 1, 2, 1, '2019-2020', NULL, '', '', '', '', '', '0', NULL, 0.00, NULL),
(53, 'nansamba poline', 'nansamba poline', 'nansamba poline', '09/30/2003', '16', 'Uganda', 'female', 'Mother Tongue', 'Muslim', 'B+', 'Address', 'City', 'Uganda', 'Ugandan', '+25674345667', 'student@student.com', 'Previous school attended', 'Previous school address', 'Purpose Of Leaving', 'Class In Which Was Studying', '2011-08-10', '2011-08-19', 'Yes', 'Yes', 'Yes', 'No', '7110eda4d09e062aa5e4a390b0a572ac0d2c0220', '', '', '6', 0, 4, '5bf8161', 0, 2, 1, 2, 1, '2019-2020', NULL, '', '', '', '', '', '0', NULL, 0.00, NULL),
(54, 'nansamba poline', 'nansamba poline', 'nansamba poline', '09/30/2003', '16', 'Uganda', 'female', 'Mother Tongue', 'Muslim', 'B+', 'Address', 'City', 'Uganda', 'Ugandan', '+25674345667', 'student@student.com', 'Previous school attended', 'Previous school address', 'Purpose Of Leaving', 'Class In Which Was Studying', '2011-08-10', '2011-08-19', 'Yes', 'Yes', 'Yes', 'No', '7110eda4d09e062aa5e4a390b0a572ac0d2c0220', '', '', '6', 0, 4, '5bf8161', 0, 2, 1, 2, 1, '2019-2020', NULL, '', '', '', '', '', '0', NULL, 0.00, NULL),
(55, 'nansamba poline', 'nansamba poline', 'nansamba poline', '09/30/2003', '16', 'Uganda', 'female', 'Mother Tongue', 'Muslim', 'B+', 'Address', 'City', 'Uganda', 'Ugandan', '+25674345667', 'student@student.com', 'Previous school attended', 'Previous school address', 'Purpose Of Leaving', 'Class In Which Was Studying', '2011-08-10', '2011-08-19', 'Yes', 'Yes', 'Yes', 'No', '7110eda4d09e062aa5e4a390b0a572ac0d2c0220', '', '', '6', 0, 4, '5bf8161', 0, 2, 1, 2, 1, '2019-2020', NULL, '', '', '', '', '', '0', NULL, 0.00, NULL),
(56, 'John', 'Michael', 'Doe', '5/12/2008', '17', 'Kampala', 'Male', '', '', '', '', '', '', '', '0701234567', 'john.doe@example.com', '', '', '', '', '', '', '', '', '', '', '8cb2237d0679ca88db6464eac60da96345513964', '', '', '1', 2, 4, '101', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(57, 'Jane', 'Mary', 'Smith', '3/20/2009', '16', 'Entebbe', 'Female', '', '', '', '', '', '', '', '0707654321', 'jane.smith@example.com', '', '', '', '', '', '', '', '', '', '', '03de6c570bfe24bfc328ccd7ca46b76eadaf4334', '', '', '1', 2, 5, '102', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(58, 'Peter', '', 'Okello', '11/2/2007', '18', 'Jinja', 'Male', '', '', '', '', '', '', '', '0709876543', 'peter.okello@example.com', '', '', '', '', '', '', '', '', '', '', 'aafdc23870ecbcd3d557b6423a8982134e17927e', '', '', '1', 1, 5, '103', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(59, 'Sarah', 'Ann', 'Nakato', '1/15/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '0705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '1', 1, 6, '104', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(60, 'John', 'Michael', 'Doe', '05/12/2008', '17', 'Kampala', 'male', '', 's', 's', 's', 's', 'central', 'uganda', '0701234567', 'john.doe@example.com', 's', 's', 's', 's', '2026-02-15', '2026-02-15', 'Yes', '', '', '', '8cb2237d0679ca88db6464eac60da96345513964', '', '', '3', 5, 9, '101', 0, 2, 1, 2, 1, '2025', 'Repeated', '', '', '', '', '', '', NULL, 100000.00, NULL),
(61, 'Jane', 'Mary', 'Smith', '3/20/2009', '16', 'Entebbe', 'Female', '', '', '', '', '', '', '', '0707654321', 'jane.smith@example.com', '', '', '', '', '', '', '', '', '', '', '03de6c570bfe24bfc328ccd7ca46b76eadaf4334', '', '', '3', 5, 5, '102', 0, 0, 0, 0, 0, '2025', 'Repeated', '', '', '', '', '', '', NULL, 100000.00, NULL),
(62, 'Peter', '', 'Okello', '11/2/2007', '18', 'Jinja', 'Male', '', '', '', '', '', '', '', '0709876543', 'peter.okello@example.com', '', '', '', '', '', '', '', '', '', '', 'aafdc23870ecbcd3d557b6423a8982134e17927e', '', '', '2', 1, 5, '103', 0, 0, 0, 0, 0, '2025', 'Repeated', '', '', '', '', '', '', NULL, 1100.00, NULL),
(63, 'Sarah', 'Ann', 'Nakato', '1/15/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '0705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '3', 5, 6, '104', 0, 0, 0, 0, 0, '2025', 'Promoted', '', '', '', '', '', '', NULL, 100000.00, NULL),
(64, 'John', 'Michael', 'Doe', '5/12/2008', '17', 'Kampala', 'Male', '', '', '', '', '', '', '', '0701234567', 'john.doe@example.com', '', '', '', '', '', '', '', '', '', '', '8cb2237d0679ca88db6464eac60da96345513964', '', '', '3', 5, 4, '101', 0, 0, 0, 0, 0, '2025', 'Repeated', '', '', '', '', '', '', NULL, 100000.00, NULL),
(65, 'Jane', 'Mary', 'Smith', '3/20/2009', '16', 'Entebbe', 'Female', '', '', '', '', '', '', '', '0707654321', 'jane.smith@example.com', '', '', '', '', '', '', '', '', '', '', '03de6c570bfe24bfc328ccd7ca46b76eadaf4334', '', '', '3', 5, 5, '102', 0, 0, 0, 0, 0, '2025', 'Repeated', '', '', '', '', '', '', NULL, 100000.00, NULL),
(66, 'Peter', '', 'Okello', '11/2/2007', '18', 'Jinja', 'Male', '', '', '', '', '', '', '', '0709876543', 'peter.okello@example.com', '', '', '', '', '', '', '', '', '', '', 'aafdc23870ecbcd3d557b6423a8982134e17927e', '', '', '2', 1, 5, '103', 0, 0, 0, 0, 0, '2025', 'Repeated', '', '', '', '', '', '', NULL, 1100.00, NULL),
(67, 'Sarah', 'Ann', 'Nakato', '1/15/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '0705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '3', 5, 6, '104', 0, 0, 0, 0, 0, '2025', 'Repeated', '', '', '', '', '', '', NULL, 100000.00, NULL),
(68, 'lumala', 'Michael', 'Doe', '5/12/2008', '17', 'Kampala', 'Male', '', '', '', '', '', '', '', '701234567', 'john.doe@example.com', '', '', '', '', '', '', '', '', '', '', '8cb2237d0679ca88db6464eac60da96345513964', '', '', '2', 2, 4, '101', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 1100.00, NULL),
(69, 'nankinga', 'Mary', 'Smith', '3/20/2009', '16', 'Entebbe', 'Female', '', '', '', '', '', '', '', '707654321', 'jane.smith@example.com', '', '', '', '', '', '', '', '', '', '', '03de6c570bfe24bfc328ccd7ca46b76eadaf4334', '', '', '2', 2, 5, '102', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 1100.00, NULL),
(70, 'kimera', '', 'Okello', '11/2/2007', '18', 'Jinja', 'Male', '', '', '', '', '', '', '', '709876543', 'peter.okello@example.com', '', '', '', '', '', '', '', '', '', '', 'aafdc23870ecbcd3d557b6423a8982134e17927e', '', '', '2', 1, 5, '103', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 1100.00, NULL),
(71, 'nalumu', 'Ann', 'Nakato', '1/15/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '2', 1, 6, '104', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 1100.00, NULL),
(72, 'nalweyiso', 'mellisa', 'unia', '1/16/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '3', 1, 4, '104', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 100000.00, NULL),
(73, 'lumala', 'Michael', 'Doe', '5/12/2008', '17', 'Kampala', 'Male', '', '', '', '', '', '', '', '701234567', 'john.doe@example.com', '', '', '', '', '', '', '', '', '', '', '8cb2237d0679ca88db6464eac60da96345513964', '', '', '3', 1, 4, '101', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 100000.00, NULL),
(74, 'nankinga', 'Mary', 'Smith', '3/20/2009', '16', 'Entebbe', 'Female', '', '', '', '', '', '', '', '707654321', 'jane.smith@example.com', '', '', '', '', '', '', '', '', '', '', '03de6c570bfe24bfc328ccd7ca46b76eadaf4334', '', '', '3', 1, 5, '102', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 100000.00, NULL),
(75, 'kimera', '', 'Okello', '11/2/2007', '18', 'Jinja', 'Male', '', '', '', '', '', '', '', '709876543', 'peter.okello@example.com', '', '', '', '', '', '', '', '', '', '', 'aafdc23870ecbcd3d557b6423a8982134e17927e', '', '', '3', 1, 5, '103', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 100000.00, NULL),
(76, 'nalumu', 'Ann', 'Nakato', '1/15/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '3', 1, 6, '104', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 100000.00, NULL),
(77, 'nalweyiso', 'mellisa', 'unia', '1/16/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '3', 1, 4, '104', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 100000.00, NULL),
(78, 'lumala', 'Michael', 'Doe', '5/12/2008', '17', 'Kampala', 'Male', '', '', '', '', '', '', '', '701234567', 'john.doe@example.com', '', '', '', '', '', '', '', '', '', '', '8cb2237d0679ca88db6464eac60da96345513964', '', '', '4', 1, 4, '101', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(79, 'nankinga', 'Mary', 'Smith', '3/20/2009', '16', 'Entebbe', 'Female', '', '', '', '', '', '', '', '707654321', 'jane.smith@example.com', '', '', '', '', '', '', '', '', '', '', '03de6c570bfe24bfc328ccd7ca46b76eadaf4334', '', '', '4', 1, 5, '102', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(80, 'kimera', '', 'Okello', '11/2/2007', '18', 'Jinja', 'Male', '', '', '', '', '', '', '', '709876543', 'peter.okello@example.com', '', '', '', '', '', '', '', '', '', '', 'aafdc23870ecbcd3d557b6423a8982134e17927e', '', '', '4', 1, 5, '103', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(81, 'nalumu', 'Ann', 'Nakato', '1/15/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 6, '104', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(82, 'nalweyiso', 'mellisa', 'unia', '1/16/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '104', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(83, 'lumala', 'Michael', 'Doe', '5/12/2008', '15', 'Kampala', 'Male', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '108', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(84, 'nankinga', 'Mary', 'Smith', '3/20/2009', '15', 'Entebbe', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '112', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(85, 'kimera', '', 'Okello', '11/2/2007', '15', 'Jinja', 'Male', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '116', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(86, 'nalumu', 'Ann', 'Nakato', '1/15/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '120', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(87, 'nalweyiso', 'mellisa', 'unia', '1/16/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '124', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(88, 'lumala', 'Michael', 'Doe', '5/12/2008', '15', 'Kampala', 'Male', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '128', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(89, 'nankinga', 'Mary', 'Smith', '3/20/2009', '15', 'Entebbe', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '132', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(90, 'kimera', '', 'Okello', '11/2/2007', '15', 'Jinja', 'Male', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '136', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(91, 'nalumu', 'Ann', 'Nakato', '1/15/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '140', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(92, 'nalweyiso', 'mellisa', 'unia', '1/16/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '144', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(93, 'lumala', 'Michael', 'Doe', '5/12/2008', '15', 'Kampala', 'Male', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '148', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(94, 'nankinga', 'Mary', 'Smith', '3/20/2009', '15', 'Entebbe', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '152', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(95, 'kimera', '', 'Okello', '11/2/2007', '15', 'Jinja', 'Male', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '156', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(96, 'nalumu', 'Ann', 'Nakato', '1/15/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '160', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(97, 'nalweyiso', 'mellisa', 'unia', '1/16/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '164', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(98, 'lumala', 'Michael', 'Doe', '5/12/2008', '15', 'Kampala', 'Male', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '168', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(99, 'nankinga', 'Mary', 'Smith', '3/20/2009', '15', 'Entebbe', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '172', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(100, 'kimera', '', 'Okello', '11/2/2007', '15', 'Jinja', 'Male', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '176', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(101, 'nalumu', 'Ann', 'Nakato', '1/15/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '180', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(102, 'nalweyiso', 'mellisa', 'unia', '1/16/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '184', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(103, 'lumala', 'Michael', 'Doe', '5/12/2008', '15', 'Kampala', 'Male', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '188', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(104, 'nankinga', 'Mary', 'Smith', '3/20/2009', '15', 'Entebbe', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '192', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(105, 'kimera', '', 'Okello', '11/2/2007', '15', 'Jinja', 'Male', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '196', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(106, 'nalumu', 'Ann', 'Nakato', '1/15/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '200', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(107, 'nalweyiso', 'mellisa', 'unia', '1/16/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '204', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(108, 'lumala', 'Michael', 'Doe', '5/12/2008', '15', 'Kampala', 'Male', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '208', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(109, 'nankinga', 'Mary', 'Smith', '3/20/2009', '15', 'Entebbe', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '212', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(110, 'kimera', '', 'Okello', '11/2/2007', '15', 'Jinja', 'Male', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '216', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(111, 'nalumu', 'Ann', 'Nakato', '1/15/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '220', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(112, 'nalweyiso', 'mellisa', 'unia', '1/16/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '224', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(113, 'lumala', 'Michael', 'Doe', '5/12/2008', '15', 'Kampala', 'Male', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '228', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(114, 'nankinga', 'Mary', 'Smith', '3/20/2009', '15', 'Entebbe', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '232', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(115, 'kimera', '', 'Okello', '11/2/2007', '15', 'Jinja', 'Male', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '236', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(116, 'nalumu', 'Ann', 'Nakato', '1/15/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '240', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(117, 'nalweyiso', 'mellisa', 'unia', '1/16/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '244', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(118, 'lumala', 'Michael', 'Doe', '5/12/2008', '15', 'Kampala', 'Male', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '248', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(119, 'nankinga', 'Mary', 'Smith', '3/20/2009', '15', 'Entebbe', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '252', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(120, 'kimera', '', 'Okello', '11/2/2007', '15', 'Jinja', 'Male', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '256', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(121, 'nalumu', 'Ann', 'Nakato', '1/15/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '260', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(122, 'nalweyiso', 'mellisa', 'unia', '1/16/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '264', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(123, 'lumala', 'Michael', 'Doe', '5/12/2008', '15', 'Kampala', 'Male', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '268', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(124, 'nankinga', 'Mary', 'Smith', '3/20/2009', '15', 'Entebbe', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '272', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(125, 'kimera', '', 'Okello', '11/2/2007', '15', 'Jinja', 'Male', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '276', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(126, 'nalumu', 'Ann', 'Nakato', '1/15/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '280', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(127, 'nalweyiso', 'mellisa', 'unia', '1/16/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '284', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(128, 'lumala', 'Michael', 'Doe', '5/12/2008', '15', 'Kampala', 'Male', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '288', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(129, 'nankinga', 'Mary', 'Smith', '3/20/2009', '15', 'Entebbe', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '292', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(130, 'kimera', '', 'Okello', '11/2/2007', '15', 'Jinja', 'Male', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '296', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(131, 'nalumu', 'Ann', 'Nakato', '1/15/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '300', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(132, 'nalweyiso', 'mellisa', 'unia', '1/16/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '304', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(133, 'lumala', 'Michael', 'Doe', '5/12/2008', '15', 'Kampala', 'Male', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '308', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(134, 'nankinga', 'Mary', 'Smith', '3/20/2009', '15', 'Entebbe', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '312', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(135, 'kimera', '', 'Okello', '11/2/2007', '15', 'Jinja', 'Male', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '316', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(136, 'nalumu', 'Ann', 'Nakato', '1/15/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '320', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(137, 'nalweyiso', 'mellisa', 'unia', '1/16/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '324', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(138, 'lumala', 'Michael', 'Doe', '5/12/2008', '15', 'Kampala', 'Male', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '328', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(139, 'nankinga', 'Mary', 'Smith', '3/20/2009', '15', 'Entebbe', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '332', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(140, 'kimera', '', 'Okello', '11/2/2007', '15', 'Jinja', 'Male', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '336', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(141, 'nalumu', 'Ann', 'Nakato', '1/15/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '340', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(142, 'nalweyiso', 'mellisa', 'unia', '1/16/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '344', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(143, 'lumala', 'Michael', 'Doe', '5/12/2008', '15', 'Kampala', 'Male', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '348', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(144, 'nankinga', 'Mary', 'Smith', '3/20/2009', '15', 'Entebbe', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '352', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(145, 'kimera', '', 'Okello', '11/2/2007', '15', 'Jinja', 'Male', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '356', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(146, 'nalumu', 'Ann', 'Nakato', '1/15/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '360', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(147, 'nalweyiso', 'mellisa', 'unia', '1/16/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '364', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(148, 'lumala', 'Michael', 'Doe', '5/12/2008', '15', 'Kampala', 'Male', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '368', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(149, 'nankinga', 'Mary', 'Smith', '3/20/2009', '15', 'Entebbe', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '372', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(150, 'kimera', '', 'Okello', '11/2/2007', '15', 'Jinja', 'Male', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '376', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(151, 'nalumu', 'Ann', 'Nakato', '1/15/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '380', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(152, 'nalweyiso', 'mellisa', 'unia', '1/16/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '384', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(153, 'lumala', 'Michael', 'Doe', '5/12/2008', '15', 'Kampala', 'Male', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '388', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(154, 'nankinga', 'Mary', 'Smith', '3/20/2009', '15', 'Entebbe', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '392', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(155, 'kimera', '', 'Okello', '11/2/2007', '15', 'Jinja', 'Male', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '396', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(156, 'nalumu', 'Ann', 'Nakato', '1/15/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '400', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(157, 'nalweyiso', 'mellisa', 'unia', '1/16/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '404', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(158, 'lumala', 'Michael', 'Doe', '5/12/2008', '15', 'Kampala', 'Male', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '408', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(159, 'nankinga', 'Mary', 'Smith', '3/20/2009', '15', 'Entebbe', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '412', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(160, 'kimera', '', 'Okello', '11/2/2007', '15', 'Jinja', 'Male', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '416', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(161, 'nalumu', 'Ann', 'Nakato', '1/15/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '420', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(162, 'nalweyiso', 'mellisa', 'unia', '1/16/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '424', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(163, 'lumala', 'Michael', 'Doe', '5/12/2008', '15', 'Kampala', 'Male', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '428', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(164, 'nankinga', 'Mary', 'Smith', '3/20/2009', '15', 'Entebbe', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '432', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(165, 'kimera', '', 'Okello', '11/2/2007', '15', 'Jinja', 'Male', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '436', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(166, 'nalumu', 'Ann', 'Nakato', '1/15/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '440', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(167, 'nalweyiso', 'mellisa', 'unia', '1/16/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '444', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(168, 'lumala', 'Michael', 'Doe', '5/12/2008', '15', 'Kampala', 'Male', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '448', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(169, 'nankinga', 'Mary', 'Smith', '3/20/2009', '15', 'Entebbe', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '452', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(170, 'kimera', '', 'Okello', '11/2/2007', '15', 'Jinja', 'Male', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '456', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(171, 'nalumu', 'Ann', 'Nakato', '1/15/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '460', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(172, 'nalweyiso', 'mellisa', 'unia', '1/16/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '464', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(173, 'lumala', 'Michael', 'Doe', '5/12/2008', '15', 'Kampala', 'Male', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '468', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(174, 'nankinga', 'Mary', 'Smith', '3/20/2009', '15', 'Entebbe', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '472', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(175, 'kimera', '', 'Okello', '11/2/2007', '15', 'Jinja', 'Male', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '476', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(176, 'nalumu', 'Ann', 'Nakato', '1/15/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '480', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(177, 'nalweyiso', 'mellisa', 'unia', '1/16/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '484', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(178, 'lumala', 'Michael', 'Doe', '5/12/2008', '15', 'Kampala', 'Male', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '488', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(179, 'nankinga', 'Mary', 'Smith', '3/20/2009', '15', 'Entebbe', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '492', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(180, 'kimera', '', 'Okello', '11/2/2007', '15', 'Jinja', 'Male', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '496', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(181, 'nalumu', 'Ann', 'Nakato', '1/15/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '500', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(182, 'nalweyiso', 'mellisa', 'unia', '1/16/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '504', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(183, 'lumala', 'Michael', 'Doe', '5/12/2008', '15', 'Kampala', 'Male', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '508', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(184, 'nankinga', 'Mary', 'Smith', '3/20/2009', '15', 'Entebbe', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '512', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(185, 'kimera', '', 'Okello', '11/2/2007', '15', 'Jinja', 'Male', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '516', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(186, 'nalumu', 'Ann', 'Nakato', '1/15/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '520', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(187, 'nalweyiso', 'mellisa', 'unia', '1/16/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '524', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL),
(188, 'lumala', 'Michael', 'Doe', '5/12/2008', '15', 'Kampala', 'Male', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '4', 1, 4, '528', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 0.00, NULL);
INSERT INTO `student` (`student_id`, `sname`, `mname`, `lname`, `birthday`, `age`, `place_birth`, `sex`, `m_tongue`, `religion`, `blood_group`, `address`, `city`, `state`, `nationality`, `phone`, `email`, `ps_attended`, `ps_address`, `ps_purpose`, `class_study`, `date_of_leaving`, `am_date`, `tran_cert`, `dob_cert`, `mark_join`, `physical_h`, `password`, `father_name`, `mother_name`, `class_id`, `section_id`, `parent_id`, `roll`, `transport_id`, `dormitory_id`, `house_id`, `student_category_id`, `club_id`, `session`, `promotion_status`, `card_number`, `issue_date`, `expire_date`, `dormitory_room_number`, `more_entries`, `login_status`, `school_id`, `arrears`, `school_number`) VALUES
(189, 'Osxent', 'Musisi', 'Nsamba', '01/04/2012', '14', 'buwama', 'male', 'luganda', 'christian', 'A', 'buwama', 'masaka', 'central', 'uganda', '0743926162', 'oscar@admin.com', 'kitende ps', 'kitende', 'fees', 'baby', '2011-08-18', '2011-08-03', 'Yes', 'Yes', 'Yes', '', 'd033e22ae348aeb5660fc2140aec35850c4da997', '', '', '2', 3, 7, 'c152c86', 0, 2, 1, 2, 1, '2026-2027', NULL, '', '', '', '', '', '', NULL, 1100.00, NULL),
(190, 'lumala', 'Michael', 'Doe', '05/12/2008', '17', 'Kampala', 'Male', '', '', '', '', '', '', '', '701234567', 'john.doe@example.com', '', '', '', '', '', '', '', '', '', '', '8cb2237d0679ca88db6464eac60da96345513964', '', '', '9', 1, 4, '101', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(191, 'nankinga', 'Mary', 'Smith', '3/20/2009', '16', 'Entebbe', 'Female', '', '', '', '', '', '', '', '707654321', 'jane.smith@example.com', '', '', '', '', '', '', '', '', '', '', '03de6c570bfe24bfc328ccd7ca46b76eadaf4334', '', '', '9', 1, 5, '102', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(192, 'kimera', '', 'Okello', '11/02/2007', '18', 'Jinja', 'Male', '', '', '', '', '', '', '', '709876543', 'peter.okello@example.com', '', '', '', '', '', '', '', '', '', '', 'aafdc23870ecbcd3d557b6423a8982134e17927e', '', '', '9', 1, 5, '103', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(193, 'nalumu', 'Ann', 'Nakato', '1/15/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 6, '104', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(194, 'nalweyiso', 'mellisa', 'unia', '1/16/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '104', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(195, 'lumala', 'Michael', 'Doe', '05/12/2008', '15', 'Kampala', 'Male', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '108', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(196, 'nankinga', 'Mary', 'Smith', '3/20/2009', '15', 'Entebbe', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '112', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(197, 'kimera', '', 'Okello', '11/02/2007', '15', 'Jinja', 'Male', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '116', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(198, 'nalumu', 'Ann', 'Nakato', '1/15/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '120', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(199, 'nalweyiso', 'mellisa', 'unia', '1/16/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '124', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(200, 'lumala', 'Michael', 'Doe', '05/12/2008', '15', 'Kampala', 'Male', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '128', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(201, 'nankinga', 'Mary', 'Smith', '3/20/2009', '15', 'Entebbe', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '132', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(202, 'kimera', '', 'Okello', '11/02/2007', '15', 'Jinja', 'Male', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '136', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(203, 'nalumu', 'Ann', 'Nakato', '1/15/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '140', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(204, 'nalweyiso', 'mellisa', 'unia', '1/16/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '144', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(205, 'lumala', 'Michael', 'Doe', '05/12/2008', '15', 'Kampala', 'Male', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '148', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(206, 'nankinga', 'Mary', 'Smith', '3/20/2009', '15', 'Entebbe', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '152', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(207, 'kimera', '', 'Okello', '11/02/2007', '15', 'Jinja', 'Male', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '156', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(208, 'nalumu', 'Ann', 'Nakato', '1/15/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '160', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(209, 'nalweyiso', 'mellisa', 'unia', '1/16/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '164', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(210, 'lumala', 'Michael', 'Doe', '05/12/2008', '15', 'Kampala', 'Male', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '168', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(211, 'nankinga', 'Mary', 'Smith', '3/20/2009', '15', 'Entebbe', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '172', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(212, 'kimera', '', 'Okello', '11/02/2007', '15', 'Jinja', 'Male', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '176', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(213, 'nalumu', 'Ann', 'Nakato', '1/15/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '180', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(214, 'nalweyiso', 'mellisa', 'unia', '1/16/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '184', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(215, 'lumala', 'Michael', 'Doe', '05/12/2008', '15', 'Kampala', 'Male', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '188', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(216, 'nankinga', 'Mary', 'Smith', '3/20/2009', '15', 'Entebbe', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '192', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(217, 'kimera', '', 'Okello', '11/02/2007', '15', 'Jinja', 'Male', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '196', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(218, 'nalumu', 'Ann', 'Nakato', '1/15/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '200', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(219, 'nalweyiso', 'mellisa', 'unia', '1/16/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '204', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(220, 'lumala', 'Michael', 'Doe', '05/12/2008', '15', 'Kampala', 'Male', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '208', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(221, 'nankinga', 'Mary', 'Smith', '3/20/2009', '15', 'Entebbe', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '212', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(222, 'kimera', '', 'Okello', '11/02/2007', '15', 'Jinja', 'Male', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '216', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(223, 'nalumu', 'Ann', 'Nakato', '1/15/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '220', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(224, 'nalweyiso', 'mellisa', 'unia', '1/16/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '224', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(225, 'lumala', 'Michael', 'Doe', '05/12/2008', '15', 'Kampala', 'Male', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '228', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(226, 'nankinga', 'Mary', 'Smith', '3/20/2009', '15', 'Entebbe', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '232', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(227, 'kimera', '', 'Okello', '11/02/2007', '15', 'Jinja', 'Male', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '236', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(228, 'nalumu', 'Ann', 'Nakato', '1/15/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '240', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(229, 'nalweyiso', 'mellisa', 'unia', '1/16/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '244', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(230, 'lumala', 'Michael', 'Doe', '05/12/2008', '15', 'Kampala', 'Male', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '248', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(231, 'nankinga', 'Mary', 'Smith', '3/20/2009', '15', 'Entebbe', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '252', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(232, 'kimera', '', 'Okello', '11/02/2007', '15', 'Jinja', 'Male', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '256', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(233, 'nalumu', 'Ann', 'Nakato', '1/15/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '260', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(234, 'nalweyiso', 'mellisa', 'unia', '1/16/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '264', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(235, 'lumala', 'Michael', 'Doe', '05/12/2008', '15', 'Kampala', 'Male', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '268', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(236, 'nankinga', 'Mary', 'Smith', '3/20/2009', '15', 'Entebbe', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '272', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(237, 'kimera', '', 'Okello', '11/02/2007', '15', 'Jinja', 'Male', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '276', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(238, 'nalumu', 'Ann', 'Nakato', '1/15/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '280', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(239, 'nalweyiso', 'mellisa', 'unia', '1/16/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '284', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(240, 'lumala', 'Michael', 'Doe', '05/12/2008', '15', 'Kampala', 'Male', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '288', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(241, 'nankinga', 'Mary', 'Smith', '3/20/2009', '15', 'Entebbe', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '292', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(242, 'kimera', '', 'Okello', '11/02/2007', '15', 'Jinja', 'Male', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '296', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(243, 'nalumu', 'Ann', 'Nakato', '1/15/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '300', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(244, 'nalweyiso', 'mellisa', 'unia', '1/16/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '304', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(245, 'lumala', 'Michael', 'Doe', '05/12/2008', '15', 'Kampala', 'Male', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '308', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(246, 'nankinga', 'Mary', 'Smith', '3/20/2009', '15', 'Entebbe', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '312', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(247, 'kimera', '', 'Okello', '11/02/2007', '15', 'Jinja', 'Male', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '316', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(248, 'nalumu', 'Ann', 'Nakato', '1/15/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '320', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(249, 'nalweyiso', 'mellisa', 'unia', '1/16/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '324', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(250, 'lumala', 'Michael', 'Doe', '05/12/2008', '15', 'Kampala', 'Male', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '328', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(251, 'nankinga', 'Mary', 'Smith', '3/20/2009', '15', 'Entebbe', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '332', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(252, 'kimera', '', 'Okello', '11/02/2007', '15', 'Jinja', 'Male', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '336', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(253, 'nalumu', 'Ann', 'Nakato', '1/15/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '340', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(254, 'nalweyiso', 'mellisa', 'unia', '1/16/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '344', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(255, 'lumala', 'Michael', 'Doe', '05/12/2008', '15', 'Kampala', 'Male', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '348', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(256, 'nankinga', 'Mary', 'Smith', '3/20/2009', '15', 'Entebbe', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '352', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(257, 'kimera', '', 'Okello', '11/02/2007', '15', 'Jinja', 'Male', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '356', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(258, 'nalumu', 'Ann', 'Nakato', '1/15/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '360', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(259, 'nalweyiso', 'mellisa', 'unia', '1/16/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '364', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(260, 'lumala', 'Michael', 'Doe', '05/12/2008', '15', 'Kampala', 'Male', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '368', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(261, 'nankinga', 'Mary', 'Smith', '3/20/2009', '15', 'Entebbe', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '372', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(262, 'kimera', '', 'Okello', '11/02/2007', '15', 'Jinja', 'Male', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '376', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(263, 'nalumu', 'Ann', 'Nakato', '1/15/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '380', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(264, 'nalweyiso', 'mellisa', 'unia', '1/16/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '384', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(265, 'lumala', 'Michael', 'Doe', '05/12/2008', '15', 'Kampala', 'Male', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '388', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(266, 'nankinga', 'Mary', 'Smith', '3/20/2009', '15', 'Entebbe', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '392', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(267, 'kimera', '', 'Okello', '11/02/2007', '15', 'Jinja', 'Male', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '396', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(268, 'nalumu', 'Ann', 'Nakato', '1/15/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '400', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(269, 'nalweyiso', 'mellisa', 'unia', '1/16/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '404', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(270, 'lumala', 'Michael', 'Doe', '05/12/2008', '15', 'Kampala', 'Male', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '408', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(271, 'nankinga', 'Mary', 'Smith', '3/20/2009', '15', 'Entebbe', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '412', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(272, 'kimera', '', 'Okello', '11/02/2007', '15', 'Jinja', 'Male', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '416', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(273, 'nalumu', 'Ann', 'Nakato', '1/15/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '420', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(274, 'nalweyiso', 'mellisa', 'unia', '1/16/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '424', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(275, 'lumala', 'Michael', 'Doe', '05/12/2008', '15', 'Kampala', 'Male', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '428', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(276, 'nankinga', 'Mary', 'Smith', '3/20/2009', '15', 'Entebbe', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '432', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(277, 'kimera', '', 'Okello', '11/02/2007', '15', 'Jinja', 'Male', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '436', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(278, 'nalumu', 'Ann', 'Nakato', '1/15/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '440', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(279, 'nalweyiso', 'mellisa', 'unia', '1/16/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '444', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(280, 'lumala', 'Michael', 'Doe', '05/12/2008', '15', 'Kampala', 'Male', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '448', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(281, 'nankinga', 'Mary', 'Smith', '3/20/2009', '15', 'Entebbe', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '452', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(282, 'kimera', '', 'Okello', '11/02/2007', '15', 'Jinja', 'Male', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '456', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(283, 'nalumu', 'Ann', 'Nakato', '1/15/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '460', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(284, 'nalweyiso', 'mellisa', 'unia', '1/16/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '464', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(285, 'lumala', 'Michael', 'Doe', '05/12/2008', '15', 'Kampala', 'Male', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '468', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(286, 'nankinga', 'Mary', 'Smith', '3/20/2009', '15', 'Entebbe', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '472', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(287, 'kimera', '', 'Okello', '11/02/2007', '15', 'Jinja', 'Male', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '476', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(288, 'nalumu', 'Ann', 'Nakato', '1/15/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '480', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(289, 'nalweyiso', 'mellisa', 'unia', '1/16/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '484', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(290, 'lumala', 'Michael', 'Doe', '05/12/2008', '15', 'Kampala', 'Male', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '488', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(291, 'nankinga', 'Mary', 'Smith', '3/20/2009', '15', 'Entebbe', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '492', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(292, 'kimera', '', 'Okello', '11/02/2007', '15', 'Jinja', 'Male', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '496', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(293, 'nalumu', 'Ann', 'Nakato', '1/15/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '500', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(294, 'nalweyiso', 'mellisa', 'unia', '1/16/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '504', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(295, 'lumala', 'Michael', 'Doe', '05/12/2008', '15', 'Kampala', 'Male', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '508', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(296, 'nankinga', 'Mary', 'Smith', '3/20/2009', '15', 'Entebbe', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '512', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(297, 'kimera', '', 'Okello', '11/02/2007', '15', 'Jinja', 'Male', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '516', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(298, 'nalumu', 'Ann', 'Nakato', '1/15/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '520', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(299, 'nalweyiso', 'mellisa', 'unia', '1/16/2010', '15', 'Mbarara', 'Female', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '524', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 60000.00, NULL),
(300, 'Kakeeto ', 'Michael', 'Doe', '05/12/2008', '15', 'Kampala', 'Male', '', '', '', '', '', '', '', '705555555', 'sarah.nakato@example.com', '', '', '', '', '', '', '', '', '', '', '2e9939ba6fdd1e69c3a4bcb29a9de6f9c110da6c', '', '', '9', 1, 4, '528', 0, 0, 0, 0, 0, '2025', NULL, '', '', '', '', '', '', NULL, 59399.00, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `student_category`
--

CREATE TABLE `student_category` (
  `student_category_id` int(11) NOT NULL,
  `name` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `description` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `student_category`
--

INSERT INTO `student_category` (`student_category_id`, `name`, `description`) VALUES
(2, 'Boarding Student', 'This is for the boarding student.');

-- --------------------------------------------------------

--
-- Table structure for table `student_fees`
--

CREATE TABLE `student_fees` (
  `student_fee_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `class_id` int(11) NOT NULL,
  `term_id` int(11) NOT NULL,
  `total_fee` decimal(10,2) NOT NULL,
  `total_paid` decimal(10,2) DEFAULT 0.00,
  `balance` decimal(10,2) NOT NULL,
  `status` enum('unpaid','partial','paid') DEFAULT 'unpaid'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `subject`
--

CREATE TABLE `subject` (
  `subject_id` int(11) NOT NULL,
  `name` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `class_id` int(11) NOT NULL,
  `teacher_id` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `subject`
--

INSERT INTO `subject` (`subject_id`, `name`, `class_id`, `teacher_id`) VALUES
(5, 'science', 2, 1),
(4, 'Mathematics', 2, 1),
(7, 'social studies', 2, 1),
(6, 'English', 2, 1),
(8, 'Mathematics', 3, 1),
(9, 'Science', 3, 1),
(10, 'social studies', 3, 1),
(11, 'English', 3, 1);

-- --------------------------------------------------------

--
-- Table structure for table `super_admin`
--

CREATE TABLE `super_admin` (
  `admin_id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `super_admin`
--

INSERT INTO `super_admin` (`admin_id`, `username`, `password`, `email`) VALUES
(1, 'edlink_admin', '482c811da5d5b4bc6d497ffa98491e38', 'admin@spotnet.com'),
(2, 'edlink_admin', '482c811da5d5b4bc6d497ffa98491e38', 'admin@spotnet.com');

-- --------------------------------------------------------

--
-- Table structure for table `tasks`
--

CREATE TABLE `tasks` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tasks`
--

INSERT INTO `tasks` (`id`, `title`, `date`) VALUES
(1, 'Math Assignment Due', '2026-02-25'),
(2, 'Science Exam', '2026-02-26'),
(3, 'Parent-Teacher Meeting', '2026-02-27'),
(4, 'History Assignment Due', '2026-02-28'),
(5, 'Sports Day', '2026-03-01'),
(6, 'English Quiz', '2026-03-02'),
(7, 'Holiday: National Day', '2026-03-03');

-- --------------------------------------------------------

--
-- Table structure for table `teacher`
--

CREATE TABLE `teacher` (
  `teacher_id` int(11) NOT NULL,
  `name` longtext NOT NULL,
  `role` longtext NOT NULL,
  `teacher_number` longtext NOT NULL,
  `birthday` longtext NOT NULL,
  `sex` longtext NOT NULL,
  `religion` longtext NOT NULL,
  `blood_group` longtext NOT NULL,
  `address` longtext NOT NULL,
  `phone` longtext NOT NULL,
  `email` longtext NOT NULL,
  `facebook` longtext NOT NULL,
  `twitter` longtext NOT NULL,
  `googleplus` longtext NOT NULL,
  `linkedin` longtext NOT NULL,
  `qualification` longtext NOT NULL,
  `marital_status` longtext NOT NULL,
  `file_name` longtext NOT NULL,
  `password` longtext NOT NULL,
  `department_id` int(11) NOT NULL,
  `designation_id` int(11) NOT NULL,
  `date_of_joining` longtext NOT NULL,
  `joining_salary` longtext NOT NULL,
  `status` int(11) NOT NULL,
  `date_of_leaving` longtext NOT NULL,
  `bank_id` int(11) NOT NULL,
  `login_status` longtext NOT NULL,
  `school_id` int(11) DEFAULT NULL,
  `school_number` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `teacher`
--

INSERT INTO `teacher` (`teacher_id`, `name`, `role`, `teacher_number`, `birthday`, `sex`, `religion`, `blood_group`, `address`, `phone`, `email`, `facebook`, `twitter`, `googleplus`, `linkedin`, `qualification`, `marital_status`, `file_name`, `password`, `department_id`, `designation_id`, `date_of_joining`, `joining_salary`, `status`, `date_of_leaving`, `bank_id`, `login_status`, `school_id`, `school_number`) VALUES
(1, 'Mubiru Gilbert', '1', 'f82e5cc', '2018-08-19', 'male', 'Christianity', 'B+', 'Kitende Entebbe. along kitende road', '+912345667', 'teacher@teacher.com', 'facebook', 'twitter', 'googleplus', 'linkedin', 'PhD', 'Married', 'profile.png', '7110eda4d09e062aa5e4a390b0a572ac0d2c0220', 2, 4, '2019-09-15', '5000', 1, '2019-09-18', 3, '0', NULL, NULL),
(2, 'kiryowa mable', '1', 'a463882', '2018-08-19', 'male', 'moslem', 'A', 'Kitende Entebbe. along kitende road', '076890909', 'te@admin.com', '', '', '', '', 'degree', 'Married', 'logo hex.docx', 'd033e22ae348aeb5660fc2140aec35850c4da997', 2, 5, '2026-01-03', '780000', 2, '2026-03-01', 5, '', NULL, NULL),
(3, 'Musoke Kato', '1', 'ad404a0', '2018-08-19', 'male', 'christian', 'A', 'kitende', '07899956544', 'tt@admin.com', 'facebook', '', '', '', 'degree', 'Married', 'solo logo.pdf', 'd033e22ae348aeb5660fc2140aec35850c4da997', 5, 14, '2026-01-03', '123456777', 1, '2026-03-01', 6, '', NULL, NULL),
(4, 'Robert Kyagulanyi', '2', '537a971', '2018-08-19', 'male', 's', 'A', 'Kitende Entebbe. along kitende road', '0987654778', 'ad@admin.com', 'facebook', '', '', '', 'degree', 'Divorced', 'Full.pdf', 'd033e22ae348aeb5660fc2140aec35850c4da997', 5, 16, '2026-01-03', '900000', 1, '2026-04-03', 14, '', NULL, NULL),
(6, 'oscar', '', 'TCH-2026-006', '', 'male', 'ug', '', '', '0743946261', 'tt@admin.com', '', '', '', '', 'Degree', '', '', '21232f297a57a5a743894a0e4a801fc3', 0, 0, '', '1000', 1, '', 0, '', NULL, '001');

-- --------------------------------------------------------

--
-- Table structure for table `teacher_attendance`
--

CREATE TABLE `teacher_attendance` (
  `attendance_id` int(11) NOT NULL,
  `teacher_id` int(11) NOT NULL,
  `status` int(11) NOT NULL COMMENT '1: Present, 2: Absent, 3: Late',
  `remarks` text DEFAULT NULL,
  `timestamp` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `teacher_attendance`
--

INSERT INTO `teacher_attendance` (`attendance_id`, `teacher_id`, `status`, `remarks`, `timestamp`) VALUES
(1, 1, 2, 'sick', '2026-04-29'),
(2, 2, 1, '', '2026-04-29'),
(3, 3, 1, '', '2026-04-29'),
(4, 4, 1, '', '2026-04-29'),
(5, 6, 1, '', '2026-04-29');

-- --------------------------------------------------------

--
-- Table structure for table `teacher_map`
--

CREATE TABLE `teacher_map` (
  `map_id` int(11) NOT NULL,
  `teacher_id` int(11) NOT NULL,
  `class_id` int(11) NOT NULL,
  `subject_id` int(11) NOT NULL,
  `school_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `teacher_map`
--

INSERT INTO `teacher_map` (`map_id`, `teacher_id`, `class_id`, `subject_id`, `school_id`) VALUES
(1, 6, 2, 4, NULL),
(2, 6, 2, 7, NULL),
(3, 2, 2, 4, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `teacher_payment`
--

CREATE TABLE `teacher_payment` (
  `payment_id` int(11) NOT NULL,
  `teacher_id` int(11) NOT NULL,
  `amount` varchar(100) NOT NULL,
  `month` varchar(20) NOT NULL,
  `year` varchar(20) NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'unpaid' COMMENT 'paid/unpaid',
  `timestamp` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `teacher_payment`
--

INSERT INTO `teacher_payment` (`payment_id`, `teacher_id`, `amount`, `month`, `year`, `status`, `timestamp`) VALUES
(1, 1, '5000', 'April', '2026', 'paid', 1777399200);

-- --------------------------------------------------------

--
-- Table structure for table `timetable`
--

CREATE TABLE `timetable` (
  `timetable_id` int(11) NOT NULL,
  `class_id` int(11) NOT NULL,
  `subject_id` int(11) DEFAULT NULL,
  `day` varchar(20) NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `type` varchar(20) DEFAULT 'Lesson'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `timetable`
--

INSERT INTO `timetable` (`timetable_id`, `class_id`, `subject_id`, `day`, `start_time`, `end_time`, `type`) VALUES
(1, 2, 5, 'Tuesday', '06:00:00', '06:45:00', 'Lesson'),
(2, 2, 4, 'Wednesday', '06:00:00', '06:45:00', 'Lesson'),
(3, 2, 7, 'Thursday', '06:00:00', '06:45:00', 'Lesson'),
(4, 2, 0, 'Thursday', '06:45:00', '07:15:00', 'Break');

-- --------------------------------------------------------

--
-- Table structure for table `transport`
--

CREATE TABLE `transport` (
  `transport_id` int(11) NOT NULL,
  `name` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `transport_route_id` int(11) NOT NULL,
  `vehicle_id` int(11) NOT NULL,
  `route_fare` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `description` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `transport_route`
--

CREATE TABLE `transport_route` (
  `transport_route_id` int(11) NOT NULL,
  `name` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `description` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `transport_route`
--

INSERT INTO `transport_route` (`transport_route_id`, `name`, `description`) VALUES
(2, 'Toronto to Usa', 'This is vehicle is going from Canada to Usa'),
(3, 'Lagos to Canada', 'This is going to Canada');

-- --------------------------------------------------------

--
-- Table structure for table `vehicle`
--

CREATE TABLE `vehicle` (
  `vehicle_id` int(11) NOT NULL,
  `name` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `vehicle_number` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `vehicle_model` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `vehicle_quantity` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `year_made` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `driver_name` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `driver_license` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `driver_contact` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `description` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `status` longtext CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `vehicle`
--

INSERT INTO `vehicle` (`vehicle_id`, `name`, `vehicle_number`, `vehicle_model`, `vehicle_quantity`, `year_made`, `driver_name`, `driver_license`, `driver_contact`, `description`, `status`) VALUES
(2, 'Toyota', '423', 'Camry', '2', '2019', 'Udemy Sheg', 'License', 'Contact address here', 'description here', 'available');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `academic_syllabus`
--
ALTER TABLE `academic_syllabus`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `academic_terms`
--
ALTER TABLE `academic_terms`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `activity`
--
ALTER TABLE `activity`
  ADD PRIMARY KEY (`activity_id`);

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`admin_id`);

--
-- Indexes for table `admin_role`
--
ALTER TABLE `admin_role`
  ADD PRIMARY KEY (`admin_role_id`);

--
-- Indexes for table `assignment`
--
ALTER TABLE `assignment`
  ADD PRIMARY KEY (`assignment_id`);

--
-- Indexes for table `attendance`
--
ALTER TABLE `attendance`
  ADD PRIMARY KEY (`attendance_id`);

--
-- Indexes for table `bank`
--
ALTER TABLE `bank`
  ADD PRIMARY KEY (`bank_id`);

--
-- Indexes for table `book`
--
ALTER TABLE `book`
  ADD PRIMARY KEY (`book_id`);

--
-- Indexes for table `book_category`
--
ALTER TABLE `book_category`
  ADD PRIMARY KEY (`book_category_id`);

--
-- Indexes for table `circular`
--
ALTER TABLE `circular`
  ADD PRIMARY KEY (`circular_id`);

--
-- Indexes for table `ci_sessions`
--
ALTER TABLE `ci_sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ci_sessions_timestamp` (`timestamp`);

--
-- Indexes for table `class`
--
ALTER TABLE `class`
  ADD PRIMARY KEY (`class_id`);

--
-- Indexes for table `club`
--
ALTER TABLE `club`
  ADD PRIMARY KEY (`club_id`);

--
-- Indexes for table `department`
--
ALTER TABLE `department`
  ADD PRIMARY KEY (`department_id`);

--
-- Indexes for table `designation`
--
ALTER TABLE `designation`
  ADD PRIMARY KEY (`designation_id`);

--
-- Indexes for table `dormitory`
--
ALTER TABLE `dormitory`
  ADD PRIMARY KEY (`dormitory_id`);

--
-- Indexes for table `enquiry`
--
ALTER TABLE `enquiry`
  ADD PRIMARY KEY (`enquiry_id`);

--
-- Indexes for table `enquiry_category`
--
ALTER TABLE `enquiry_category`
  ADD PRIMARY KEY (`enquiry_category_id`);

--
-- Indexes for table `exam`
--
ALTER TABLE `exam`
  ADD PRIMARY KEY (`exam_id`);

--
-- Indexes for table `exam_question`
--
ALTER TABLE `exam_question`
  ADD PRIMARY KEY (`exam_question_id`);

--
-- Indexes for table `expense_category`
--
ALTER TABLE `expense_category`
  ADD PRIMARY KEY (`expense_category_id`);

--
-- Indexes for table `fee_structure`
--
ALTER TABLE `fee_structure`
  ADD PRIMARY KEY (`fee_id`);

--
-- Indexes for table `hostel_category`
--
ALTER TABLE `hostel_category`
  ADD PRIMARY KEY (`hostel_category_id`);

--
-- Indexes for table `hostel_room`
--
ALTER TABLE `hostel_room`
  ADD PRIMARY KEY (`hostel_room_id`);

--
-- Indexes for table `house`
--
ALTER TABLE `house`
  ADD PRIMARY KEY (`house_id`);

--
-- Indexes for table `invoice`
--
ALTER TABLE `invoice`
  ADD PRIMARY KEY (`invoice_id`);

--
-- Indexes for table `language`
--
ALTER TABLE `language`
  ADD PRIMARY KEY (`phrase_id`);

--
-- Indexes for table `language_list`
--
ALTER TABLE `language_list`
  ADD PRIMARY KEY (`language_list_id`);

--
-- Indexes for table `leave`
--
ALTER TABLE `leave`
  ADD PRIMARY KEY (`leave_id`);

--
-- Indexes for table `licenses`
--
ALTER TABLE `licenses`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `school_id` (`school_id`);

--
-- Indexes for table `mark`
--
ALTER TABLE `mark`
  ADD PRIMARY KEY (`mark_id`);

--
-- Indexes for table `material`
--
ALTER TABLE `material`
  ADD PRIMARY KEY (`material_id`);

--
-- Indexes for table `noticeboard`
--
ALTER TABLE `noticeboard`
  ADD PRIMARY KEY (`noticeboard_id`);

--
-- Indexes for table `parent`
--
ALTER TABLE `parent`
  ADD PRIMARY KEY (`parent_id`);

--
-- Indexes for table `payment`
--
ALTER TABLE `payment`
  ADD PRIMARY KEY (`payment_id`);

--
-- Indexes for table `promotion_history`
--
ALTER TABLE `promotion_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `schools`
--
ALTER TABLE `schools`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `school_number` (`school_number`);

--
-- Indexes for table `section`
--
ALTER TABLE `section`
  ADD PRIMARY KEY (`section_id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`settings_id`);

--
-- Indexes for table `sms_settings`
--
ALTER TABLE `sms_settings`
  ADD PRIMARY KEY (`sms_setting_id`);

--
-- Indexes for table `social_category`
--
ALTER TABLE `social_category`
  ADD PRIMARY KEY (`social_category_id`);

--
-- Indexes for table `student`
--
ALTER TABLE `student`
  ADD PRIMARY KEY (`student_id`);

--
-- Indexes for table `student_category`
--
ALTER TABLE `student_category`
  ADD PRIMARY KEY (`student_category_id`);

--
-- Indexes for table `student_fees`
--
ALTER TABLE `student_fees`
  ADD PRIMARY KEY (`student_fee_id`);

--
-- Indexes for table `subject`
--
ALTER TABLE `subject`
  ADD PRIMARY KEY (`subject_id`);

--
-- Indexes for table `super_admin`
--
ALTER TABLE `super_admin`
  ADD PRIMARY KEY (`admin_id`);

--
-- Indexes for table `tasks`
--
ALTER TABLE `tasks`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `teacher`
--
ALTER TABLE `teacher`
  ADD PRIMARY KEY (`teacher_id`);

--
-- Indexes for table `teacher_attendance`
--
ALTER TABLE `teacher_attendance`
  ADD PRIMARY KEY (`attendance_id`);

--
-- Indexes for table `teacher_map`
--
ALTER TABLE `teacher_map`
  ADD PRIMARY KEY (`map_id`);

--
-- Indexes for table `teacher_payment`
--
ALTER TABLE `teacher_payment`
  ADD PRIMARY KEY (`payment_id`);

--
-- Indexes for table `timetable`
--
ALTER TABLE `timetable`
  ADD PRIMARY KEY (`timetable_id`);

--
-- Indexes for table `transport`
--
ALTER TABLE `transport`
  ADD PRIMARY KEY (`transport_id`);

--
-- Indexes for table `transport_route`
--
ALTER TABLE `transport_route`
  ADD PRIMARY KEY (`transport_route_id`);

--
-- Indexes for table `vehicle`
--
ALTER TABLE `vehicle`
  ADD PRIMARY KEY (`vehicle_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `academic_syllabus`
--
ALTER TABLE `academic_syllabus`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `academic_terms`
--
ALTER TABLE `academic_terms`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `activity`
--
ALTER TABLE `activity`
  MODIFY `activity_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=102;

--
-- AUTO_INCREMENT for table `admin_role`
--
ALTER TABLE `admin_role`
  MODIFY `admin_role_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `assignment`
--
ALTER TABLE `assignment`
  MODIFY `assignment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `attendance`
--
ALTER TABLE `attendance`
  MODIFY `attendance_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=231;

--
-- AUTO_INCREMENT for table `bank`
--
ALTER TABLE `bank`
  MODIFY `bank_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `book`
--
ALTER TABLE `book`
  MODIFY `book_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `book_category`
--
ALTER TABLE `book_category`
  MODIFY `book_category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `circular`
--
ALTER TABLE `circular`
  MODIFY `circular_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `class`
--
ALTER TABLE `class`
  MODIFY `class_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `club`
--
ALTER TABLE `club`
  MODIFY `club_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `department`
--
ALTER TABLE `department`
  MODIFY `department_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `designation`
--
ALTER TABLE `designation`
  MODIFY `designation_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `dormitory`
--
ALTER TABLE `dormitory`
  MODIFY `dormitory_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `enquiry`
--
ALTER TABLE `enquiry`
  MODIFY `enquiry_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `enquiry_category`
--
ALTER TABLE `enquiry_category`
  MODIFY `enquiry_category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `exam`
--
ALTER TABLE `exam`
  MODIFY `exam_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `exam_question`
--
ALTER TABLE `exam_question`
  MODIFY `exam_question_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `expense_category`
--
ALTER TABLE `expense_category`
  MODIFY `expense_category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `fee_structure`
--
ALTER TABLE `fee_structure`
  MODIFY `fee_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `hostel_category`
--
ALTER TABLE `hostel_category`
  MODIFY `hostel_category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `hostel_room`
--
ALTER TABLE `hostel_room`
  MODIFY `hostel_room_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `house`
--
ALTER TABLE `house`
  MODIFY `house_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `invoice`
--
ALTER TABLE `invoice`
  MODIFY `invoice_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `language`
--
ALTER TABLE `language`
  MODIFY `phrase_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40558;

--
-- AUTO_INCREMENT for table `language_list`
--
ALTER TABLE `language_list`
  MODIFY `language_list_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `leave`
--
ALTER TABLE `leave`
  MODIFY `leave_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `licenses`
--
ALTER TABLE `licenses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `mark`
--
ALTER TABLE `mark`
  MODIFY `mark_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=431;

--
-- AUTO_INCREMENT for table `material`
--
ALTER TABLE `material`
  MODIFY `material_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `noticeboard`
--
ALTER TABLE `noticeboard`
  MODIFY `noticeboard_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `parent`
--
ALTER TABLE `parent`
  MODIFY `parent_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `payment`
--
ALTER TABLE `payment`
  MODIFY `payment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `promotion_history`
--
ALTER TABLE `promotion_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `schools`
--
ALTER TABLE `schools`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `section`
--
ALTER TABLE `section`
  MODIFY `section_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `settings_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=123;

--
-- AUTO_INCREMENT for table `sms_settings`
--
ALTER TABLE `sms_settings`
  MODIFY `sms_setting_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `social_category`
--
ALTER TABLE `social_category`
  MODIFY `social_category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `student`
--
ALTER TABLE `student`
  MODIFY `student_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=301;

--
-- AUTO_INCREMENT for table `student_category`
--
ALTER TABLE `student_category`
  MODIFY `student_category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `student_fees`
--
ALTER TABLE `student_fees`
  MODIFY `student_fee_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `subject`
--
ALTER TABLE `subject`
  MODIFY `subject_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `super_admin`
--
ALTER TABLE `super_admin`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tasks`
--
ALTER TABLE `tasks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `teacher`
--
ALTER TABLE `teacher`
  MODIFY `teacher_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `teacher_attendance`
--
ALTER TABLE `teacher_attendance`
  MODIFY `attendance_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `teacher_map`
--
ALTER TABLE `teacher_map`
  MODIFY `map_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `teacher_payment`
--
ALTER TABLE `teacher_payment`
  MODIFY `payment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `timetable`
--
ALTER TABLE `timetable`
  MODIFY `timetable_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `transport`
--
ALTER TABLE `transport`
  MODIFY `transport_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `transport_route`
--
ALTER TABLE `transport_route`
  MODIFY `transport_route_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `vehicle`
--
ALTER TABLE `vehicle`
  MODIFY `vehicle_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `promotion_history`
--
ALTER TABLE `promotion_history`
  ADD CONSTRAINT `promotion_history_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `student` (`student_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
