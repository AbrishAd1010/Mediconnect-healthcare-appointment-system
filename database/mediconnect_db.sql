-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 31, 2026 at 09:21 PM
-- Server version: 10.11.19-MariaDB
-- PHP Version: 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `mediconnect_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `appointment_id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `schedule_id` int(11) NOT NULL,
  `reason` text DEFAULT NULL,
  `status` enum('pending','confirmed','completed','cancelled') DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`appointment_id`, `patient_id`, `doctor_id`, `schedule_id`, `reason`, `status`, `created_at`) VALUES
(1, 1, 1, 1, 'Regular checkup', 'cancelled', '2026-12-18 18:54:58'),
(2, 4, 1, 17, 'regular check up', 'confirmed', '2026-12-29 18:28:32'),
(3, 7, 2, 18, 'regular checkup', 'cancelled', '2026-12-30 08:58:08'),
(4, 7, 2, 19, 'regular checkup', 'cancelled', '2026-12-30 09:00:51'),
(8, 4, 2, 18, 'regular checkup', 'completed', '2026-12-30 09:40:41'),
(9, 7, 2, 19, 'checkup', 'completed', '2026-12-31 18:15:20'),
(10, 7, 2, 24, 'checkup', 'cancelled', '2026-12-31 18:40:30'),
(11, 4, 2, 24, 'emergency', 'confirmed', '2026-12-31 18:45:33');

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `message_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `subject` varchar(200) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`message_id`, `name`, `email`, `subject`, `message`, `created_at`) VALUES
(1, 'abrham', 'admin@gmail.com', 'information', 'need more info aboout your services', '2026-12-31 19:24:50'),
(2, 'dagm', 'dagm@gmail.com', 'information', 'want to know more', '2026-12-31 20:06:51');

-- --------------------------------------------------------

--
-- Table structure for table `doctors`
--

CREATE TABLE `doctors` (
  `doctor_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `specialization` varchar(100) NOT NULL,
  `qualification` varchar(100) DEFAULT NULL,
  `experiance` int(11) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `gender` enum('male','female','other') DEFAULT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `doctors`
--

INSERT INTO `doctors` (`doctor_id`, `user_id`, `specialization`, `qualification`, `experiance`, `phone`, `gender`, `status`) VALUES
(1, 2, 'Cardiologist', 'MD', NULL, '0923456789', 'male', 'rejected'),
(2, 19, 'physiotherapist', 'MD', 7, '0913786711', 'male', 'approved'),
(3, 21, 'physiotherapist', 'MD', 7, '092825287', 'male', 'approved'),
(4, 23, 'Cardiologist', 'MD', 12, '09000000', 'male', 'pending'),
(5, 24, 'General Physician', 'MD', 10, '09000000', 'male', 'pending'),
(6, 26, 'General Physician', 'MD', 10, '09000000', 'male', 'pending');

-- --------------------------------------------------------

--
-- Table structure for table `patients`
--

CREATE TABLE `patients` (
  `patient_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `gender` enum('male','female','other') DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `patients`
--

INSERT INTO `patients` (`patient_id`, `user_id`, `phone`, `gender`, `date_of_birth`, `address`) VALUES
(1, 1, '0912345678', 'male', '2000-05-15', 'Bahir Dar'),
(4, 16, '0927095829', 'female', NULL, NULL),
(5, 17, '09202020', 'male', '2026-12-14', 'bahirda'),
(6, 18, '0956384783', 'male', NULL, NULL),
(7, 20, '093475645', 'male', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `schedules`
--

CREATE TABLE `schedules` (
  `schedule_id` int(11) NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `available_date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `is_booked` tinyint(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `schedules`
--

INSERT INTO `schedules` (`schedule_id`, `doctor_id`, `available_date`, `start_time`, `end_time`, `is_booked`, `created_at`) VALUES
(1, 1, '2026-12-20', '09:00:00', '10:00:00', 0, '2026-12-18 18:53:40'),
(14, 1, '2026-12-24', '14:07:00', '15:07:00', 0, '2026-12-28 19:07:58'),
(15, 1, '2026-12-10', '14:20:00', '14:20:00', 0, '2026-12-28 19:20:28'),
(17, 1, '2027-01-09', '21:31:00', '13:27:00', 1, '2026-12-29 18:27:40'),
(18, 2, '2026-12-31', '02:56:00', '04:56:00', 1, '2026-12-30 08:56:53'),
(19, 2, '2027-01-04', '02:57:00', '04:57:00', 1, '2026-12-30 08:57:08'),
(22, 2, '2026-12-14', '21:31:00', '14:28:00', 0, '2026-12-31 18:28:46'),
(24, 2, '2027-01-06', '13:37:00', '21:42:00', 1, '2026-12-31 18:37:55');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `role` enum('patient','doctor','admin') NOT NULL DEFAULT 'patient',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `full_name`, `email`, `role`, `created_at`, `password`) VALUES
(1, 'John Smith', 'john@gmail.com', 'patient', '2026-12-18 18:49:36', 'test123'),
(2, 'Sarah Johnson', 'sarah@gmail.com', 'doctor', '2026-12-18 18:49:36', '$2y$12$NJ5TuY9pmS/L54lt0mxrh.HrUBiQPY4G9JCr04QmFX29vZLxFevHS'),
(3, 'Adminstrator', 'admin@gmail.com', 'admin', '2026-12-18 18:49:36', '$2y$12$NJ5TuY9pmS/L54lt0mxrh.HrUBiQPY4G9JCr04QmFX29vZLxFevHS'),
(5, 'Michael Brown', 'mi1223@gmail.com', 'patient', '2026-12-22 10:50:35', '12345'),
(6, 'Abrham Adguachew', 'abrhamdagm859@outlook.com', 'patient', '2026-12-23 06:20:55', '12345678'),
(16, 'Bezawit Getu', 'beza@gmail.com', 'patient', '2026-12-23 07:05:27', '$2y$12$T6LRCpmeD8hE5y7XNlBzeOCXxDK1PksS95iuUuK5QNx/QMC/B0yeG'),
(17, 'Abebe', 'abebe@gmail.com', 'patient', '2026-12-23 07:16:37', '$2y$12$Eq8wE4YAx3Qm0QOyUWN9Iu.6J9hMLCuQ9gIAeBVrm.LPJCWTcHRTq'),
(18, 'Abrham Adguachwe', 'abrham@gmail.com', 'patient', '2026-12-30 06:46:35', '$2y$12$FEg9XI.1d4tLgRdcsPgZu.kNwwiRwrzgnpYN7Fnm/0EQINQcSGxC.'),
(19, 'Dagm', 'dagm@gmail.com', 'doctor', '2026-12-30 06:48:40', '$2y$12$7Dh4P2uxlQ9IiDhvwlbDd.3OSJtf6WVjlKeok802booGZte5jV05m'),
(20, 'Jhonson', 'jhon@gmail.com', 'patient', '2026-12-30 08:17:14', '$2y$12$tniNIyGE7IiWMzoYp6iICOapxo52fecPmEtLMmMzjpoyCksvJbFhC'),
(21, 'doctor', 'doctor@gmail.com', 'doctor', '2026-12-30 08:19:13', '$2y$12$f.JzUC/Y7bQ7wjuDt6ForueWLVQkZTy6GlsTwXZsydv9TZzCfji5O'),
(23, 'Dr. Jhon Smith', 'jhonsmith@gmail.com', 'doctor', '2026-12-31 20:16:38', '$2y$12$QwemhohYtvVeLYdA6SA7De41WYzhAzEgbgz6oBsYkNQJ4tzauCOl2'),
(24, 'Dr. Michael Brown', 'michael@gmail.com', 'doctor', '2026-12-31 20:19:39', '$2y$12$U9A2y1wWjP6lHqsJNHAS/uZA6K6FCp.RhN2ze15hsvjEN95VqA65e'),
(26, 'Dr. Michael Brown', 'michaelbrown@gmail.com', 'doctor', '2026-12-31 20:20:02', '$2y$12$C1i34lfeEcFqdMBj7HyOMuqBvPhbjQJMtESFnjeP1RSc3v90cxBdS');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`appointment_id`),
  ADD KEY `patient_id` (`patient_id`),
  ADD KEY `doctor_id` (`doctor_id`),
  ADD KEY `schedule_id` (`schedule_id`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`message_id`);

--
-- Indexes for table `doctors`
--
ALTER TABLE `doctors`
  ADD PRIMARY KEY (`doctor_id`),
  ADD UNIQUE KEY `user_id` (`user_id`);

--
-- Indexes for table `patients`
--
ALTER TABLE `patients`
  ADD PRIMARY KEY (`patient_id`),
  ADD UNIQUE KEY `user_id` (`user_id`);

--
-- Indexes for table `schedules`
--
ALTER TABLE `schedules`
  ADD PRIMARY KEY (`schedule_id`),
  ADD UNIQUE KEY `doctor_id` (`doctor_id`,`available_date`,`start_time`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `appointment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `message_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `doctors`
--
ALTER TABLE `doctors`
  MODIFY `doctor_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `patients`
--
ALTER TABLE `patients`
  MODIFY `patient_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `schedules`
--
ALTER TABLE `schedules`
  MODIFY `schedule_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `appointments_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`patient_id`),
  ADD CONSTRAINT `appointments_ibfk_2` FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`doctor_id`),
  ADD CONSTRAINT `appointments_ibfk_3` FOREIGN KEY (`schedule_id`) REFERENCES `schedules` (`schedule_id`);

--
-- Constraints for table `doctors`
--
ALTER TABLE `doctors`
  ADD CONSTRAINT `doctors_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `patients`
--
ALTER TABLE `patients`
  ADD CONSTRAINT `patients_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `schedules`
--
ALTER TABLE `schedules`
  ADD CONSTRAINT `schedules_ibfk_1` FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`doctor_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
