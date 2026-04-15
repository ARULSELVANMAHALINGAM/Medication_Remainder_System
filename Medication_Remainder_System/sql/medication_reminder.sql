-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 01, 2025 at 07:58 PM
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
-- Database: `medication_reminder`
--

-- --------------------------------------------------------

--
-- Table structure for table `call_requests`
--

CREATE TABLE `call_requests` (
  `id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `status` enum('pending','accepted','rejected') DEFAULT 'pending',
  `requested_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `call_requests`
--

INSERT INTO `call_requests` (`id`, `patient_id`, `doctor_id`, `status`, `requested_at`, `created_at`) VALUES
(3, 5, 1, 'pending', '2025-05-31 06:37:51', '2025-05-31 12:07:51'),
(4, 1, 6, 'pending', '2025-06-01 16:39:43', '2025-06-01 22:09:43');

-- --------------------------------------------------------

--
-- Table structure for table `doctors`
--

CREATE TABLE `doctors` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `specialization` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `password_hash` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `doctors`
--

INSERT INTO `doctors` (`id`, `name`, `email`, `password`, `phone`, `specialization`, `created_at`, `password_hash`) VALUES
(1, 'Dr. Alice Smith', 'alice@example.com', 'alice123', '1234567890', 'General Physician', '2025-05-30 06:06:33', 'alice123'),
(2, 'Dr. Bob Jones', 'bob@example.com', 'bob123', '0987654321', 'Cardiologist', '2025-05-30 06:06:33', 'bob123'),
(6, 'P ABHI YAMINI', 'abhi222006@gmail.com', '', NULL, NULL, '2025-05-30 14:44:05', '$2y$10$lipTfQ4/9RrgDxD39fAtqep1U6d4PaSZu5qVfjeWU8uINsJzqUxx2'),
(7, 'P ABHI YAZHINI', '927623bcs001@mkce.ac.in', '', NULL, NULL, '2025-05-31 04:45:56', '$2y$10$7L1CH2m01wq3ZWrfgDm5deC1foXbGCRyeva5TolNkuLRC0G0KRpqy');

-- --------------------------------------------------------

--
-- Table structure for table `medications`
--

CREATE TABLE `medications` (
  `id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `dosage` varchar(100) NOT NULL,
  `frequency` varchar(50) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `instructions` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `medications`
--

INSERT INTO `medications` (`id`, `patient_id`, `name`, `dosage`, `frequency`, `start_date`, `end_date`, `instructions`, `created_at`) VALUES
(1, 4, 'dolo', '500', 'Twice daily', '2025-05-31', '2025-06-06', 'take medicines', '2025-05-31 04:49:10'),
(2, 5, 'colpol', '400', 'Once daily', '2025-06-06', '2025-06-06', '..', '2025-05-31 06:13:47'),
(3, 5, 'dolo', '300', 'Once daily', '2025-06-05', '2025-06-07', '..', '2025-05-31 06:37:15'),
(5, 1, 'yana', '200', 'Twice daily', '2025-06-16', '2025-06-30', 'eat daily', '2025-06-01 16:33:22'),
(6, 1, 'yana', '200', 'Twice daily', '2025-06-16', '2025-06-30', 'eat daily', '2025-06-01 16:33:31');

-- --------------------------------------------------------

--
-- Table structure for table `medication_logs`
--

CREATE TABLE `medication_logs` (
  `id` int(11) NOT NULL,
  `medication_id` int(11) NOT NULL,
  `reminder_id` int(11) DEFAULT NULL,
  `patient_id` int(11) NOT NULL,
  `taken_at` datetime NOT NULL DEFAULT current_timestamp(),
  `status` enum('taken','missed','snoozed') DEFAULT 'taken',
  `notes` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `patients`
--

CREATE TABLE `patients` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `timezone` varchar(50) DEFAULT 'UTC',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `doctor_id` int(11) DEFAULT NULL,
  `age` int(11) DEFAULT NULL,
  `gender` varchar(10) DEFAULT NULL,
  `problem` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `patients`
--

INSERT INTO `patients` (`id`, `name`, `email`, `password_hash`, `phone`, `timezone`, `created_at`, `doctor_id`, `age`, `gender`, `problem`) VALUES
(1, 'John Doe', 'john@example.com', '', '5551234567', 'America/New_York', '2025-05-30 06:06:33', NULL, NULL, NULL, NULL),
(2, 'Jane Roe', 'jane@example.com', '', '5559876543', 'Europe/London', '2025-05-30 06:06:33', NULL, NULL, NULL, NULL),
(3, 'P ABHI YAMINI', 'abhiyamini22@gmail.com', '$2y$10$B8qcMVDQaR6Bx2C6JL3D7.LoMMIk.hqYy5oQyXOfjhEjR2MA5MvNq', NULL, 'UTC', '2025-05-30 06:08:49', NULL, NULL, NULL, NULL),
(4, 'yazhini', 'abhiyazhini22@gmail.com', '$2y$10$5j1HnWzqgBzqe.ti8IIp5.dqRHJ0NrsgS1u8MJi87s09iRnRsFhgi', NULL, 'UTC', '2025-05-30 08:30:42', NULL, NULL, NULL, NULL),
(5, 'ARUL', 'arulselvanmahalingin@gmail.com', '$2y$10$D7guHuIXb7RXCaJJSeAKLuUEn/4zaIM2yAi5zbE3pfpbGrKNVqRgG', NULL, 'UTC', '2025-05-31 06:11:58', NULL, NULL, NULL, NULL),
(7, 'P ABHI YAZHINI', 'abhi222006@gmail.com', '', '09952129933', 'UTC', '2025-06-01 16:57:03', 2, 19, 'Male', 'fever');

-- --------------------------------------------------------

--
-- Table structure for table `prescriptions`
--

CREATE TABLE `prescriptions` (
  `id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `medicine_name` varchar(100) NOT NULL,
  `dosage` varchar(100) DEFAULT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `morning_time` time DEFAULT NULL,
  `afternoon_time` time DEFAULT NULL,
  `night_time` time DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `prescriptions`
--

INSERT INTO `prescriptions` (`id`, `patient_id`, `doctor_id`, `medicine_name`, `dosage`, `start_date`, `end_date`, `morning_time`, `afternoon_time`, `night_time`, `created_at`, `updated_at`) VALUES
(1, 7, 2, 'dolo650', '1-0-1', '2025-06-08', '2025-06-29', '02:35:00', '23:32:00', '03:36:00', '2025-06-01 17:00:43', '2025-06-01 17:00:43');

-- --------------------------------------------------------

--
-- Table structure for table `prescription_responses`
--

CREATE TABLE `prescription_responses` (
  `id` int(11) NOT NULL,
  `prescription_id` int(11) NOT NULL,
  `token` varchar(32) NOT NULL,
  `action` enum('taken','later','skipped') NOT NULL,
  `response_time` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reminders`
--

CREATE TABLE `reminders` (
  `id` int(11) NOT NULL,
  `medication_id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `reminder_time` time NOT NULL,
  `repeat_type` enum('daily','weekly','custom') NOT NULL,
  `repeat_interval` varchar(50) DEFAULT NULL,
  `snoozed_until` time DEFAULT NULL,
  `sent` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reminders`
--

INSERT INTO `reminders` (`id`, `medication_id`, `patient_id`, `reminder_time`, `repeat_type`, `repeat_interval`, `snoozed_until`, `sent`, `created_at`) VALUES
(1, 1, 4, '13:19:00', 'daily', NULL, NULL, 0, '2025-05-31 04:49:52'),
(2, 2, 5, '14:45:00', 'daily', NULL, NULL, 0, '2025-05-31 06:14:20'),
(3, 3, 5, '12:45:00', 'daily', NULL, NULL, 0, '2025-05-31 06:37:43'),
(4, 5, 1, '23:04:00', 'daily', NULL, NULL, 0, '2025-06-01 16:34:26'),
(5, 5, 1, '23:42:00', 'weekly', NULL, NULL, 0, '2025-06-01 17:01:57');

-- --------------------------------------------------------

--
-- Table structure for table `scheduled_reminders`
--

CREATE TABLE `scheduled_reminders` (
  `id` int(11) NOT NULL,
  `prescription_id` int(11) NOT NULL,
  `time_slot` enum('morning','afternoon','night') NOT NULL,
  `scheduled_time` time NOT NULL,
  `last_sent_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `email`, `password_hash`, `role`) VALUES
(1, 'yamini22@gmail.com', '$2y$10$DCtv8UA82O0i3AOAyjUktubsUioOtABFL1/ivV.xly1m5mizDmiNi', 'patient'),
(2, 'abhi222006@gmail.com', '$2y$10$OD5uY4ZY38eYGXKlZ3Q3O.iMp0oMITk8qyz1EVd/54GyFox9dmioq', 'doctor');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `call_requests`
--
ALTER TABLE `call_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `patient_id` (`patient_id`),
  ADD KEY `doctor_id` (`doctor_id`);

--
-- Indexes for table `doctors`
--
ALTER TABLE `doctors`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `medications`
--
ALTER TABLE `medications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_medication_patient` (`patient_id`);

--
-- Indexes for table `medication_logs`
--
ALTER TABLE `medication_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `medication_id` (`medication_id`),
  ADD KEY `idx_log_patient` (`patient_id`),
  ADD KEY `fk_logs_reminder` (`reminder_id`);

--
-- Indexes for table `patients`
--
ALTER TABLE `patients`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `prescriptions`
--
ALTER TABLE `prescriptions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `patient_id` (`patient_id`),
  ADD KEY `doctor_id` (`doctor_id`);

--
-- Indexes for table `prescription_responses`
--
ALTER TABLE `prescription_responses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `prescription_id` (`prescription_id`);

--
-- Indexes for table `reminders`
--
ALTER TABLE `reminders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `medication_id` (`medication_id`),
  ADD KEY `patient_id` (`patient_id`),
  ADD KEY `idx_reminder_time` (`reminder_time`);

--
-- Indexes for table `scheduled_reminders`
--
ALTER TABLE `scheduled_reminders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `prescription_id` (`prescription_id`);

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
-- AUTO_INCREMENT for table `call_requests`
--
ALTER TABLE `call_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `doctors`
--
ALTER TABLE `doctors`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `medications`
--
ALTER TABLE `medications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `medication_logs`
--
ALTER TABLE `medication_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `patients`
--
ALTER TABLE `patients`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `prescriptions`
--
ALTER TABLE `prescriptions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `prescription_responses`
--
ALTER TABLE `prescription_responses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `reminders`
--
ALTER TABLE `reminders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `scheduled_reminders`
--
ALTER TABLE `scheduled_reminders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `call_requests`
--
ALTER TABLE `call_requests`
  ADD CONSTRAINT `call_requests_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `call_requests_ibfk_2` FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `medications`
--
ALTER TABLE `medications`
  ADD CONSTRAINT `medications_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `medication_logs`
--
ALTER TABLE `medication_logs`
  ADD CONSTRAINT `fk_logs_reminder` FOREIGN KEY (`reminder_id`) REFERENCES `reminders` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `medication_logs_ibfk_1` FOREIGN KEY (`medication_id`) REFERENCES `medications` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `medication_logs_ibfk_2` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `prescriptions`
--
ALTER TABLE `prescriptions`
  ADD CONSTRAINT `prescriptions_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `prescriptions_ibfk_2` FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `prescription_responses`
--
ALTER TABLE `prescription_responses`
  ADD CONSTRAINT `prescription_responses_ibfk_1` FOREIGN KEY (`prescription_id`) REFERENCES `prescriptions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reminders`
--
ALTER TABLE `reminders`
  ADD CONSTRAINT `reminders_ibfk_1` FOREIGN KEY (`medication_id`) REFERENCES `medications` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reminders_ibfk_2` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `scheduled_reminders`
--
ALTER TABLE `scheduled_reminders`
  ADD CONSTRAINT `scheduled_reminders_ibfk_1` FOREIGN KEY (`prescription_id`) REFERENCES `prescriptions` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
