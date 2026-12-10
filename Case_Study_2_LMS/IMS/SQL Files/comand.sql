-- phpMyAdmin SQL Dump
-- version 4.6.4
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 26, 2024 at 12:04 PM
-- Server version: 5.7.14
-- PHP Version: 5.6.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `comand`
--

-- --------------------------------------------------------

--
-- Table structure for table `accounts`
--

CREATE TABLE `accounts` (
  `id` int(11) NOT NULL,
  `title` varchar(30) NOT NULL,
  `description` varchar(30) NOT NULL,
  `current_balance` varchar(30) NOT NULL,
  `is_active` tinyint(1) NOT NULL,
  `date_last_updated` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `accounts`
--

INSERT INTO `accounts` (`id`, `title`, `description`, `current_balance`, `is_active`, `date_last_updated`) VALUES
(1, 'Bank Alfalah', 'no desc', '6666', 1, '2015-09-30 19:01:15');

-- --------------------------------------------------------

--
-- Table structure for table `admission_status`
--

CREATE TABLE `admission_status` (
  `id` int(11) NOT NULL,
  `status_text` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `admission_status`
--

INSERT INTO `admission_status` (`id`, `status_text`) VALUES
(1, 'Admitted'),
(2, 'Not Admitted');

-- --------------------------------------------------------

--
-- Table structure for table `campus`
--

CREATE TABLE `campus` (
  `id` int(11) NOT NULL,
  `campus_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `campus`
--

INSERT INTO `campus` (`id`, `campus_name`) VALUES
(1, 'COMAND Sahiwal');

-- --------------------------------------------------------

--
-- Table structure for table `ci_sessions`
--

CREATE TABLE `ci_sessions` (
  `id` varchar(40) NOT NULL,
  `ip_address` varchar(45) NOT NULL,
  `timestamp` int(10) UNSIGNED NOT NULL DEFAULT '0',
  `data` blob NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `ci_sessions`
--


-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `id` int(11) NOT NULL,
  `name` varchar(30) NOT NULL,
  `company_name` varchar(30) NOT NULL,
  `email` varchar(20) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `address` varchar(300) NOT NULL,
  `city` varchar(50) NOT NULL,
  `state` varchar(50) NOT NULL,
  `zip_code` varchar(30) NOT NULL,
  `country` varchar(30) NOT NULL,
  `tags` varchar(20) DEFAULT NULL,
  `image` varchar(300) DEFAULT NULL,
  `date_last_updated` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `contacts`
--

INSERT INTO `contacts` (`id`, `name`, `company_name`, `email`, `phone`, `address`, `city`, `state`, `zip_code`, `country`, `tags`, `image`, `date_last_updated`) VALUES
(18, 'Demo Contact', 'demo', 'demo@example.com', '03000000000', 'Laleka BWN', 'Bahawalnagar', '', '123', '17', 'tag1', '', '2015-08-22 00:54:52');

-- --------------------------------------------------------

--
-- Table structure for table `expenses`
--

CREATE TABLE `expenses` (
  `id` int(11) NOT NULL,
  `expense_head_id` varchar(30) NOT NULL,
  `comment` varchar(30) NOT NULL,
  `expense_date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `amount` varchar(30) NOT NULL,
  `added_by_user_id` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `expenses`
--

INSERT INTO `expenses` (`id`, `expense_head_id`, `comment`, `expense_date`, `amount`, `added_by_user_id`) VALUES
(12, 'new expense 1 to update', 'paid', '2015-08-27 07:00:00', '1111', ''),
(13, 'new expense 2', 'good', '2015-08-27 07:00:00', '2222', ''),
(14, 'Paymnet to UOS1', 'dfg', '2015-08-27 07:00:00', '333', ''),
(15, 'Paymnet to UOS1', 'paid', '2015-08-28 07:00:00', '333', ''),
(16, 'Paymnet to UOS1', 'dfg', '2015-08-28 07:00:00', '6665', ''),
(17, 'new expense 2', 'paid', '2015-08-28 07:00:00', '333', ''),
(18, 'Paymnet to UOS1', 'fdgsgfas', '2015-08-28 07:00:00', '4', ''),
(19, 'new expense 1 to update', 'ABC', '2015-08-28 07:00:00', '12345', ''),
(20, 'new expense 1 to update', 'ABC', '2015-08-28 07:00:00', '12345', ''),
(21, 'Some New Added', 'ASD', '2015-08-28 07:00:00', '00000111', ''),
(22, '17', 'FGHJ', '2015-08-28 07:00:00', '1110000', ''),
(23, 'new expense 2', '123', '2015-08-30 19:00:00', '321', ''),
(24, 'pay', '', '0000-00-00 00:00:00', '', ''),
(25, '', '323322323', '0000-00-00 00:00:00', '32323223', ''),
(26, '', 'qewrqwerqew', '0000-00-00 00:00:00', '24234234234234', ''),
(27, 'pay', '', '0000-00-00 00:00:00', '', ''),
(28, 'Paymnet to UOS1', 'sadfasfd', '2015-08-10 19:00:00', '2342423423', ''),
(29, 'pay', '', '0000-00-00 00:00:00', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `expense_heads`
--

CREATE TABLE `expense_heads` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` varchar(100) NOT NULL,
  `date_last_updated` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `is_active` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `expense_heads`
--

INSERT INTO `expense_heads` (`id`, `name`, `description`, `date_last_updated`, `is_active`) VALUES
(13, 'new expense 2', 'description goes here for 2nd ', '2015-08-03 20:15:08', 1),
(17, 'Paymnet to UOS1', 'this is the payment of registr', '2015-08-22 19:09:34', 1),
(19, 'Some New Added', 'Some New Added', '2015-08-26 17:27:52', 1),
(26, '32232323232323232323', '2323423423423423423', '2015-08-29 12:07:14', 1),
(27, 'Discount', '', '2015-09-18 13:08:00', 1);

-- --------------------------------------------------------

--
-- Table structure for table `fee_due_after`
--

CREATE TABLE `fee_due_after` (
  `id` int(11) NOT NULL,
  `fee_due_after` varchar(30) NOT NULL,
  `duration_in_months` float NOT NULL,
  `is_active` tinyint(1) NOT NULL,
  `date_last_updated` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `fee_due_after`
--

INSERT INTO `fee_due_after` (`id`, `fee_due_after`, `duration_in_months`, `is_active`, `date_last_updated`) VALUES
(1, 'At Start', 0, 1, '2015-08-01 20:17:54'),
(2, 'After 10 Days', 0.1, 1, '2015-08-01 20:17:54'),
(3, 'After 20 Days', 0.2, 1, '2015-08-01 20:18:22'),
(4, 'After 1 Month', 1, 1, '2015-08-01 20:18:22');

-- --------------------------------------------------------

--
-- Table structure for table `generated_student_fee_structure`
--

CREATE TABLE `generated_student_fee_structure` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `income_head_id` int(11) NOT NULL,
  `amount_pending` int(11) NOT NULL,
  `program_type_components_id` int(11) NOT NULL,
  `due_date` date NOT NULL,
  `date_last_updated` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `generated_student_fee_structure`
--

INSERT INTO `generated_student_fee_structure` (`id`, `student_id`, `income_head_id`, `amount_pending`, `program_type_components_id`, `due_date`, `date_last_updated`) VALUES
(292, 310, 24, 2000, 11, '2015-09-01', '2015-10-19 06:48:38'),
(293, 310, 21, 2000, 11, '2015-09-01', '2015-10-19 06:48:38'),
(294, 310, 20, 1000, 11, '2015-09-01', '2015-10-19 06:48:38');

-- --------------------------------------------------------

--
-- Table structure for table `income_heads`
--

CREATE TABLE `income_heads` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` varchar(100) NOT NULL,
  `date_last_updated` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `is_active` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `income_heads`
--

INSERT INTO `income_heads` (`id`, `name`, `description`, `date_last_updated`, `is_active`) VALUES
(20, 'UOS Exam Fee', 'UOS Exam Fee', '2015-09-22 10:14:07', 1),
(21, 'Library Fee', 'Library Fee', '2015-09-22 10:24:03', 1),
(22, 'UOS Mid Term Exam Fee', 'UOS Mid Term Exam Fee', '2015-09-22 10:57:46', 1),
(23, 'UOS Thesis Fee', 'UOS Thesis Fee', '2015-09-22 10:58:02', 1),
(24, 'Examination Fee (BZU)', 'Examination Fee (BZU)', '2015-10-17 05:30:42', 1);

-- --------------------------------------------------------

--
-- Table structure for table `options`
--

CREATE TABLE `options` (
  `id` int(11) NOT NULL,
  `tag` varchar(30) NOT NULL,
  `tag_value` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `options`
--

INSERT INTO `options` (`id`, `tag`, `tag_value`) VALUES
(1, 'deactivate_reason', 'By student himself/herself'),
(2, 'deactivate_reason', 'Due to shortage of fee'),
(3, 'deactivate_reason', 'Due to college authority');

-- --------------------------------------------------------

--
-- Table structure for table `payment_period`
--

CREATE TABLE `payment_period` (
  `id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `payment_period_in_month` varchar(30) NOT NULL,
  `is_active` tinyint(1) NOT NULL,
  `date_last_updated` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `payment_period`
--

INSERT INTO `payment_period` (`id`, `title`, `payment_period_in_month`, `is_active`, `date_last_updated`) VALUES
(51, 'One Time', '0', 1, '2015-08-27 16:20:59'),
(52, '1 Month', '1', 1, '2015-08-27 16:20:59'),
(53, '2 Months', '2', 1, '2015-08-27 16:20:59'),
(54, '3 Months', '3', 1, '2015-08-27 16:20:59'),
(55, '4 Months', '4', 1, '2015-08-27 16:20:59'),
(56, '5 Months', '5', 1, '2015-09-20 07:08:13'),
(57, '6 Months', '6', 1, '2015-09-20 07:08:13'),
(58, '7 Months', '7', 1, '2015-09-20 07:09:24'),
(59, '8 Months', '8', 1, '2015-09-20 07:09:24'),
(60, '9 Months', '9', 1, '2015-09-20 07:09:24'),
(61, '10 Months', '10', 1, '2015-09-20 07:09:24'),
(62, '11 Months', '11', 1, '2015-09-20 07:09:24'),
(63, '12 Months', '12', 1, '2015-09-20 07:09:35');

-- --------------------------------------------------------

--
-- Table structure for table `program_detail`
--

CREATE TABLE `program_detail` (
  `id` int(11) NOT NULL,
  `program_name` varchar(30) NOT NULL,
  `affiliative_body` varchar(30) NOT NULL,
  `program_level` varchar(30) NOT NULL,
  `program_type` varchar(30) NOT NULL,
  `is_active` tinyint(1) NOT NULL,
  `date_last_updated` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `program_detail`
--

INSERT INTO `program_detail` (`id`, `program_name`, `affiliative_body`, `program_level`, `program_type`, `is_active`, `date_last_updated`) VALUES
(208, 'MSCS', '60', '2', '2', 0, '2015-09-30 18:59:49');

-- --------------------------------------------------------

--
-- Table structure for table `program_fee_structure`
--

CREATE TABLE `program_fee_structure` (
  `id` int(11) NOT NULL,
  `program_id` int(11) NOT NULL,
  `program_type_components_id` varchar(30) NOT NULL,
  `income_head_id` int(11) DEFAULT NULL,
  `amount_period` varchar(30) DEFAULT NULL,
  `payment_period_id` varchar(30) DEFAULT NULL,
  `fee_due_after_id` varchar(30) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL,
  `date_last_updated` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `program_fee_structure`
--

INSERT INTO `program_fee_structure` (`id`, `program_id`, `program_type_components_id`, `income_head_id`, `amount_period`, `payment_period_id`, `fee_due_after_id`, `is_active`, `date_last_updated`) VALUES
(6, 208, '11', 24, '2000', '51', '1', 1, '2015-10-19 06:48:14'),
(7, 208, '11', 21, '2000', '51', '1', 1, '2015-10-19 06:48:14'),
(8, 208, '11', 20, '1000', '51', '4', 1, '2015-10-19 06:48:14');

-- --------------------------------------------------------

--
-- Table structure for table `program_level`
--

CREATE TABLE `program_level` (
  `id` int(11) NOT NULL,
  `program_level_name` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `program_level`
--

INSERT INTO `program_level` (`id`, `program_level_name`) VALUES
(1, 'Post Graduation'),
(2, 'Masters'),
(3, 'Bachelor/Graduation'),
(4, 'Intermediate'),
(5, 'Diploma');

-- --------------------------------------------------------

--
-- Table structure for table `program_sessions`
--

CREATE TABLE `program_sessions` (
  `id` int(11) NOT NULL,
  `program_id` int(11) NOT NULL,
  `session_id` int(11) NOT NULL,
  `is_active` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `program_sessions`
--

INSERT INTO `program_sessions` (`id`, `program_id`, `session_id`, `is_active`) VALUES
(19, 208, 18, 1);

-- --------------------------------------------------------

--
-- Table structure for table `program_type`
--

CREATE TABLE `program_type` (
  `id` int(11) NOT NULL,
  `program_type_name` varchar(30) NOT NULL,
  `total_duration_in_months` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `program_type`
--

INSERT INTO `program_type` (`id`, `program_type_name`, `total_duration_in_months`) VALUES
(1, '2 Semester', 12),
(2, '4 Semester', 24),
(4, '6 Semester', 36),
(5, '8 Semester', 48),
(6, '1 Year', 12),
(7, '2 Year', 24),
(8, '3 Year', 36),
(9, '4 Year', 48);

-- --------------------------------------------------------

--
-- Table structure for table `program_type_components`
--

CREATE TABLE `program_type_components` (
  `id` int(11) NOT NULL,
  `program_type_part_name` varchar(300) NOT NULL,
  `duration_in_months` int(11) NOT NULL,
  `program_type_id` int(11) NOT NULL,
  `internal_sort_order` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `program_type_components`
--

INSERT INTO `program_type_components` (`id`, `program_type_part_name`, `duration_in_months`, `program_type_id`, `internal_sort_order`) VALUES
(1, '1st Semester', 6, 5, 1),
(2, '2nd Semester', 6, 5, 2),
(3, '3rd Semester', 6, 5, 3),
(4, '4th Semester', 6, 5, 4),
(5, '5th Semester', 6, 5, 5),
(6, '6th Semester', 6, 5, 6),
(7, '7th Semester', 6, 5, 7),
(8, '8th Semester', 6, 5, 8),
(9, '1st Semester', 6, 1, 1),
(10, '2nd Semester', 6, 1, 2),
(11, '1st Semester', 6, 2, 1),
(12, '2nd Semester', 6, 2, 2),
(13, '3rd Semester', 6, 2, 3),
(14, '4th Semester', 6, 2, 4),
(15, '1st Semester', 6, 4, 1),
(16, '2nd Semester', 6, 4, 2),
(17, '3rd Semester', 6, 4, 3),
(18, '4th Semester', 6, 4, 4),
(19, '5th Semester', 6, 4, 5),
(20, '6th Semester', 6, 4, 6),
(21, '1st Year', 12, 6, 1),
(22, '1st Year', 12, 7, 1),
(23, '2nd Year', 6, 7, 2),
(24, '1st Year', 12, 8, 1),
(25, '2nd Year', 12, 8, 2),
(26, '3rd Year', 12, 8, 3),
(27, '1st Year', 12, 9, 1),
(28, '2nd Year', 12, 9, 2),
(29, '3rd Year', 12, 9, 3),
(30, '4th Year', 12, 9, 4);

-- --------------------------------------------------------

--
-- Table structure for table `received_payment_record`
--

CREATE TABLE `received_payment_record` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `voucher_no` int(11) NOT NULL,
  `income_head_id` int(11) NOT NULL,
  `amount` int(11) NOT NULL,
  `transaction_date` date NOT NULL,
  `received_by` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `received_payment_record`
--

INSERT INTO `received_payment_record` (`id`, `student_id`, `voucher_no`, `income_head_id`, `amount`, `transaction_date`, `received_by`) VALUES
(50, 310, 24, 20, 500, '2015-10-19', 1),
(51, 310, 24, 21, 1000, '2015-10-19', 1);

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` int(11) NOT NULL,
  `name` varchar(30) NOT NULL,
  `start_date` date NOT NULL,
  `date_last_updated` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `is_active` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `name`, `start_date`, `date_last_updated`, `is_active`) VALUES
(18, 'Fall 2015-2016', '2015-09-01', '2015-09-22 10:18:57', 1),
(19, 'Spring 2015-2016', '2015-04-01', '2015-09-22 11:04:33', 1);

-- --------------------------------------------------------

--
-- Table structure for table `student_detail`
--

CREATE TABLE `student_detail` (
  `id` int(11) NOT NULL,
  `admission_date` date NOT NULL,
  `form_serial_no` varchar(20) NOT NULL,
  `session` int(11) DEFAULT NULL,
  `campus` int(11) NOT NULL,
  `college_roll_number` varchar(50) NOT NULL,
  `student_full_name` varchar(50) NOT NULL,
  `student_father_name` varchar(50) NOT NULL,
  `student_cnic` varchar(20) NOT NULL,
  `student_father_cnic` varchar(20) NOT NULL,
  `date_of_birth` date NOT NULL,
  `caste` varchar(20) DEFAULT NULL,
  `student_image` varchar(300) DEFAULT NULL,
  `matric_roll_no` varchar(30) NOT NULL,
  `matric_board` varchar(30) NOT NULL,
  `matric_year` varchar(30) NOT NULL,
  `matric_subject` varchar(30) NOT NULL,
  `matric_total_marks` varchar(30) NOT NULL,
  `matric_obtain_marks` varchar(30) NOT NULL,
  `matric_devision` varchar(30) NOT NULL,
  `inter_roll_no` varchar(30) NOT NULL,
  `inter_board` varchar(30) NOT NULL,
  `inter_year` varchar(30) NOT NULL,
  `inter_subject` varchar(30) NOT NULL,
  `inter_total_marks` varchar(30) NOT NULL,
  `inter_obtain_marks` varchar(30) NOT NULL,
  `inter_devision` varchar(30) NOT NULL,
  `bs_roll_no` varchar(30) NOT NULL,
  `bs_board` varchar(30) NOT NULL,
  `bs_year` varchar(30) NOT NULL,
  `bs_subject` varchar(30) NOT NULL,
  `bs_total_marks` varchar(30) NOT NULL,
  `bs_obtain_marks` varchar(30) NOT NULL,
  `bs_devision` varchar(30) NOT NULL,
  `master_roll_no` varchar(30) NOT NULL,
  `master_board` varchar(30) NOT NULL,
  `master_year` varchar(30) NOT NULL,
  `master_subject` varchar(30) NOT NULL,
  `master_total_marks` varchar(30) NOT NULL,
  `master_obtain_marks` varchar(30) NOT NULL,
  `master_devision` varchar(30) NOT NULL,
  `other_roll_no` varchar(30) NOT NULL,
  `other_board` varchar(30) NOT NULL,
  `other_year` varchar(30) NOT NULL,
  `other_subject` varchar(30) NOT NULL,
  `other_total_marks` varchar(30) NOT NULL,
  `other_obtain_marks` varchar(30) NOT NULL,
  `other_devision` varchar(30) NOT NULL,
  `complusry_subject` varchar(300) NOT NULL,
  `relative_name1` varchar(50) NOT NULL,
  `relation1` varchar(50) NOT NULL,
  `relative_class1` varchar(50) NOT NULL,
  `relative_name2` varchar(50) NOT NULL,
  `relation2` varchar(50) NOT NULL,
  `relative_class2` varchar(50) NOT NULL,
  `relative_name3` varchar(50) NOT NULL,
  `relation3` varchar(50) NOT NULL,
  `relative_class3` varchar(50) NOT NULL,
  `relative_name4` varchar(50) NOT NULL,
  `relation4` varchar(50) NOT NULL,
  `relative_class4` varchar(50) NOT NULL,
  `relative_name5` varchar(50) NOT NULL,
  `relation5` varchar(50) NOT NULL,
  `relative_class5` varchar(50) NOT NULL,
  `relative_name6` varchar(50) NOT NULL,
  `relation6` varchar(50) DEFAULT NULL,
  `relative_class6` varchar(50) NOT NULL,
  `university` int(11) NOT NULL,
  `level` int(11) DEFAULT NULL,
  `program` int(11) DEFAULT NULL,
  `father_occupation` varchar(30) NOT NULL,
  `gender` varchar(30) NOT NULL,
  `religion` varchar(30) NOT NULL,
  `telephone` varchar(30) NOT NULL,
  `mobile` varchar(30) NOT NULL,
  `mail_address` varchar(300) NOT NULL,
  `optional_subject` varchar(300) NOT NULL,
  `admission_status` int(11) NOT NULL,
  `committee_views` varchar(300) DEFAULT NULL,
  `deactivation_reason` varchar(500) NOT NULL,
  `is_active` tinyint(1) NOT NULL,
  `date_last_updated` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `student_detail`
--

INSERT INTO `student_detail` (`id`, `admission_date`, `form_serial_no`, `session`, `campus`, `college_roll_number`, `student_full_name`, `student_father_name`, `student_cnic`, `student_father_cnic`, `date_of_birth`, `caste`, `student_image`, `matric_roll_no`, `matric_board`, `matric_year`, `matric_subject`, `matric_total_marks`, `matric_obtain_marks`, `matric_devision`, `inter_roll_no`, `inter_board`, `inter_year`, `inter_subject`, `inter_total_marks`, `inter_obtain_marks`, `inter_devision`, `bs_roll_no`, `bs_board`, `bs_year`, `bs_subject`, `bs_total_marks`, `bs_obtain_marks`, `bs_devision`, `master_roll_no`, `master_board`, `master_year`, `master_subject`, `master_total_marks`, `master_obtain_marks`, `master_devision`, `other_roll_no`, `other_board`, `other_year`, `other_subject`, `other_total_marks`, `other_obtain_marks`, `other_devision`, `complusry_subject`, `relative_name1`, `relation1`, `relative_class1`, `relative_name2`, `relation2`, `relative_class2`, `relative_name3`, `relation3`, `relative_class3`, `relative_name4`, `relation4`, `relative_class4`, `relative_name5`, `relation5`, `relative_class5`, `relative_name6`, `relation6`, `relative_class6`, `university`, `level`, `program`, `father_occupation`, `gender`, `religion`, `telephone`, `mobile`, `mail_address`, `optional_subject`, `admission_status`, `committee_views`, `deactivation_reason`, `is_active`, `date_last_updated`) VALUES
(310, '2015-10-18', '2', 18, 1, '33', 'Ali Ahmad', 'M Ali', '3333333333333', '3333333333333', '2015-10-18', '', 'Hydrangeas12345.jpg', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', 60, 2, 208, '', 'Male', '', '', '', '', '', 1, '', '', 1, '2015-10-18 23:37:16');

-- --------------------------------------------------------

--
-- Table structure for table `student_fee_structure`
--

CREATE TABLE `student_fee_structure` (
  `id` int(11) NOT NULL,
  `student_id` int(11) DEFAULT NULL,
  `income_head_id` int(11) NOT NULL,
  `payment_period_id` int(11) NOT NULL,
  `fee_due_after_id` int(11) NOT NULL,
  `amount_period` float NOT NULL,
  `program_type_components_id` int(11) NOT NULL,
  `is_active` tinyint(1) NOT NULL,
  `date_last_updated` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `student_fee_structure`
--

INSERT INTO `student_fee_structure` (`id`, `student_id`, `income_head_id`, `payment_period_id`, `fee_due_after_id`, `amount_period`, `program_type_components_id`, `is_active`, `date_last_updated`) VALUES
(287, 310, 24, 51, 1, 2000, 11, 1, '2015-10-19 06:48:38'),
(288, 310, 21, 51, 1, 2000, 11, 1, '2015-10-19 06:48:38'),
(289, 310, 20, 51, 4, 1000, 11, 1, '2015-10-19 06:48:38');

-- --------------------------------------------------------

--
-- Table structure for table `student_program_components`
--

CREATE TABLE `student_program_components` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `program_component_id` int(11) NOT NULL,
  `is_active` tinyint(1) NOT NULL,
  `date_last_updated` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `student_program_components`
--

INSERT INTO `student_program_components` (`id`, `student_id`, `program_component_id`, `is_active`, `date_last_updated`) VALUES
(3, 310, 11, 1, '2015-10-19 06:37:16');

-- --------------------------------------------------------

--
-- Table structure for table `university`
--

CREATE TABLE `university` (
  `id` int(11) NOT NULL,
  `uni_name` varchar(300) NOT NULL,
  `contact_name` varchar(50) NOT NULL,
  `contact_telephone` varchar(20) NOT NULL,
  `contact_email` varchar(50) NOT NULL,
  `general_contact_name` varchar(50) NOT NULL,
  `general_contact_telephone1` varchar(20) NOT NULL,
  `general_contact_telephone2` varchar(20) NOT NULL,
  `general_email` text NOT NULL,
  `uni_address` varchar(300) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `university`
--

INSERT INTO `university` (`id`, `uni_name`, `contact_name`, `contact_telephone`, `contact_email`, `general_contact_name`, `general_contact_telephone1`, `general_contact_telephone2`, `general_email`, `uni_address`, `is_active`) VALUES
(60, 'UOS', '', '', '', '', '', '', '', '', 0);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `user_name` text NOT NULL,
  `password` text NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '0',
  `display_name` varchar(50) NOT NULL,
  `user_role` int(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `user_name`, `password`, `is_active`, `display_name`, `user_role`) VALUES
(1, 'admin', '0192023a7bbd73250516f069df18b500', 1, 'Administrator', 1);

-- --------------------------------------------------------

--
-- Table structure for table `voucher`
--

CREATE TABLE `voucher` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `generated_date` date NOT NULL,
  `voucher_amount` int(11) NOT NULL,
  `comments` text NOT NULL,
  `no_of_time_generated` int(11) NOT NULL,
  `voucher_discount` int(11) NOT NULL DEFAULT '0',
  `date_last_updated` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `voucher`
--

INSERT INTO `voucher` (`id`, `student_id`, `generated_date`, `voucher_amount`, `comments`, `no_of_time_generated`, `voucher_discount`, `date_last_updated`) VALUES
(24, 310, '2015-10-19', 1493, '7 rupeez discount is given to the student ', 1, 7, '2015-10-19 06:50:05');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `accounts`
--
ALTER TABLE `accounts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admission_status`
--
ALTER TABLE `admission_status`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `campus`
--
ALTER TABLE `campus`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ci_sessions`
--
ALTER TABLE `ci_sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ci_sessions_timestamp` (`timestamp`);

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `expenses`
--
ALTER TABLE `expenses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `expense_heads`
--
ALTER TABLE `expense_heads`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `fee_due_after`
--
ALTER TABLE `fee_due_after`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `generated_student_fee_structure`
--
ALTER TABLE `generated_student_fee_structure`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `income_heads`
--
ALTER TABLE `income_heads`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `options`
--
ALTER TABLE `options`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `payment_period`
--
ALTER TABLE `payment_period`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `program_detail`
--
ALTER TABLE `program_detail`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `program_fee_structure`
--
ALTER TABLE `program_fee_structure`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `program_level`
--
ALTER TABLE `program_level`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `program_sessions`
--
ALTER TABLE `program_sessions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id` (`id`);

--
-- Indexes for table `program_type`
--
ALTER TABLE `program_type`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `program_type_components`
--
ALTER TABLE `program_type_components`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `received_payment_record`
--
ALTER TABLE `received_payment_record`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `student_detail`
--
ALTER TABLE `student_detail`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `student_fee_structure`
--
ALTER TABLE `student_fee_structure`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `student_program_components`
--
ALTER TABLE `student_program_components`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `university`
--
ALTER TABLE `university`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `voucher`
--
ALTER TABLE `voucher`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `accounts`
--
ALTER TABLE `accounts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
--
-- AUTO_INCREMENT for table `admission_status`
--
ALTER TABLE `admission_status`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
--
-- AUTO_INCREMENT for table `campus`
--
ALTER TABLE `campus`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;
--
-- AUTO_INCREMENT for table `expenses`
--
ALTER TABLE `expenses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;
--
-- AUTO_INCREMENT for table `expense_heads`
--
ALTER TABLE `expense_heads`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;
--
-- AUTO_INCREMENT for table `fee_due_after`
--
ALTER TABLE `fee_due_after`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
--
-- AUTO_INCREMENT for table `generated_student_fee_structure`
--
ALTER TABLE `generated_student_fee_structure`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=295;
--
-- AUTO_INCREMENT for table `income_heads`
--
ALTER TABLE `income_heads`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;
--
-- AUTO_INCREMENT for table `options`
--
ALTER TABLE `options`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
--
-- AUTO_INCREMENT for table `payment_period`
--
ALTER TABLE `payment_period`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=64;
--
-- AUTO_INCREMENT for table `program_detail`
--
ALTER TABLE `program_detail`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=209;
--
-- AUTO_INCREMENT for table `program_fee_structure`
--
ALTER TABLE `program_fee_structure`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
--
-- AUTO_INCREMENT for table `program_level`
--
ALTER TABLE `program_level`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
--
-- AUTO_INCREMENT for table `program_sessions`
--
ALTER TABLE `program_sessions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;
--
-- AUTO_INCREMENT for table `program_type`
--
ALTER TABLE `program_type`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
--
-- AUTO_INCREMENT for table `program_type_components`
--
ALTER TABLE `program_type_components`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;
--
-- AUTO_INCREMENT for table `received_payment_record`
--
ALTER TABLE `received_payment_record`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;
--
-- AUTO_INCREMENT for table `sessions`
--
ALTER TABLE `sessions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;
--
-- AUTO_INCREMENT for table `student_detail`
--
ALTER TABLE `student_detail`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=311;
--
-- AUTO_INCREMENT for table `student_fee_structure`
--
ALTER TABLE `student_fee_structure`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=290;
--
-- AUTO_INCREMENT for table `student_program_components`
--
ALTER TABLE `student_program_components`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
--
-- AUTO_INCREMENT for table `university`
--
ALTER TABLE `university`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=61;
--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
--
-- AUTO_INCREMENT for table `voucher`
--
ALTER TABLE `voucher`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
