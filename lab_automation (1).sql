-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 04, 2026 at 04:27 PM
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
-- Database: `lab_automation`
--

-- --------------------------------------------------------

--
-- Table structure for table `product_test`
--

CREATE TABLE `product_test` (
  `id` int(11) NOT NULL,
  `testing_id` varchar(12) NOT NULL,
  `product_id` varchar(10) NOT NULL,
  `product_code` varchar(20) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `product_type` varchar(100) DEFAULT NULL,
  `product_category` varchar(100) DEFAULT NULL,
  `manufacturer` varchar(150) DEFAULT NULL,
  `tester_id` int(11) DEFAULT NULL,
  `tester_name` varchar(150) DEFAULT NULL,
  `testing_type` varchar(100) DEFAULT NULL,
  `test_cycle` varchar(50) DEFAULT NULL,
  `testing_date` date DEFAULT NULL,
  `test_result` varchar(50) DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `status` enum('pending','completed','failed') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_test`
--

INSERT INTO `product_test` (`id`, `testing_id`, `product_id`, `product_code`, `product_name`, `product_type`, `product_category`, `manufacturer`, `tester_id`, `tester_name`, `testing_type`, `test_cycle`, `testing_date`, `test_result`, `remarks`, `status`, `created_at`, `updated_at`) VALUES
(1, '273655411203', 'PRD00001A2', 'EL-CP-001', 'Electrolytic Capacitor', 'Electronic Component', 'High Voltage', 'Siemens', 1, 'Laiba', 'Current Test', 'Initial Test', '2026-01-29', 'Pass', 'N/A', 'completed', '2026-01-29 09:07:42', '2026-01-29 09:07:42'),
(2, '107790993308', 'PRD00001V5', 'EL-R-0012', 'resistor', 'Power Equipment', 'Passive Components', 'Vishay Intertechnology', 3, 'Amna', 'Resistance Test', 'Re-Test', '2026-01-29', 'Fail', '', 'failed', '2026-01-29 09:09:47', '2026-02-04 14:50:58'),
(3, '219152343468', 'PRD00001D3', 'EL-FU-006', 'fuses', 'Power Equipment', 'High Voltage', 'Siemens', 1, 'Laiba', 'Current Test', 'Final-Test', '2026-01-31', 'Pass', '', 'completed', '2026-01-31 18:39:08', '2026-01-31 18:39:08'),
(4, '173440468671', 'PRD00001e3', 'EL-CP-006', 'Electrolytic Capacitor', 'Electronic Component', 'protection device', 'ABB', 5, 'Kashaf', 'Performance Test', 'Initial Test', '2026-01-31', 'Fail', '', 'failed', '2026-01-31 18:41:27', '2026-01-31 18:52:13'),
(5, '091881047125', 'PRD00001D3', 'EL-R-0009', 'resistor', 'Power Equipment', 'Low Voltage', 'ABB', 6, 'Amimah', 'Insulation Test', 'Re-Test', '2026-01-31', 'Fail', '', 'pending', '2026-01-31 18:45:29', '2026-01-31 18:45:29'),
(6, '143302350631', 'PRD00001U2', 'EL-CP-006', 'Electrolytic Capacitor', 'Electronic Component', 'protection device', 'ABB', 8, 'Hareem', 'Current Test', 'Initial Test', '2026-02-04', 'Pass', '', 'completed', '2026-02-04 15:07:17', '2026-02-04 15:14:28'),
(7, '890032991812', 'PRD00001D3', 'EL-R-0009', 'resistor', 'Power Equipment', 'High Voltage', 'Vishay Intertechnology', 4, 'aisha', 'Resistance Test', 'Re-Test', '2026-02-04', 'Fail', '', 'completed', '2026-02-04 15:09:38', '2026-02-04 15:09:50'),
(8, '846018454638', 'PRD00001U5', 'EL-R-0012', 'resistor', 'Power Equipment', 'Low Voltage', 'Vishay Intertechnology', 8, 'Hareem', 'Resistance Test', 'Re-Test', '2026-02-04', 'Fail', '', 'pending', '2026-02-04 15:14:18', '2026-02-04 15:14:18'),
(9, '061616463925', 'PRD00001R4', 'EL-R-0009', 'resistor', 'Power Equipment', 'High Voltage', 'Vishay Intertechnology', 6, 'Amimah', 'Resistance Test', 'Re-Test', '2026-02-04', 'Pass', '', 'completed', '2026-02-04 15:19:10', '2026-02-04 15:19:19');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','staff') DEFAULT 'staff',
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `created_at`, `updated_at`) VALUES
(1, 'Laiba Ajaz', 'laibaajaz089@gmail.com', '$2y$10$C5mJrGPiGwckEI19dnml8OIrxsvqqSLOrjE7AByMaKsWX8R6cLydO', 'admin', '2026-01-15 20:43:26', '2026-02-04 20:21:09'),
(2, 'Anusha', 'anushamadani20@gmail.com', '$2y$10$HWCBjGvloYy5K7nxUNpFHe/3G/8KEcLGtAl3HAfS/e5cTC0G8QTBu', 'admin', '2026-01-15 20:45:48', '2026-01-15 20:46:09'),
(3, 'Amna', 'amnaa@gmail.com', '$2y$10$1U/l.l9tn7drSM1EyTtn1OlWylrmtHuJ7vnVJyVkE4qVw8CLVhO6i', 'staff', '2026-01-17 00:14:18', '2026-01-20 00:17:16'),
(4, 'aisha', 'aisha123@gmail.com', '$2y$10$P431/g1JySFQFeP4KPv82.LMezD0qMHUJ6AORwZpu01/PN7dS.NnW', 'staff', '2026-01-29 00:51:04', '2026-01-29 00:51:04'),
(5, 'Kashaf', 'kashaf@gmail.com', '$2y$10$vbuA5GyNqvgU12zg5bTHr.2nR0BturvQmzDufsmi4wJKXYlPVqNgG', 'staff', '2026-01-29 22:38:41', '2026-01-29 22:38:41'),
(6, 'Amimah', 'amimah@gmail.com', '$2y$10$8iS.zHgu7/0FINxofzcX9.og0M2UYgyuYSeaG0MDl278xrCezdSNa', 'staff', '2026-01-31 23:43:32', '2026-01-31 23:43:32'),
(7, 'Fatima ', 'fatimazehrasajjad299@gmail.com', '$2y$10$42POnJngZaBpbJuvV63se.WWIOQj2oipAnGcJQBker1ftuzWyFi6W', 'admin', '2026-02-04 19:58:53', '2026-02-04 20:17:21'),
(8, 'Hareem', 'hareem@gmail.com', '$2y$10$2FbSx2YkkE7VgzH7DrsY9uZ94vUsesH027E5eK7XpBx1lcovBNTNS', 'staff', '2026-02-04 20:05:42', '2026-02-04 20:05:42');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `product_test`
--
ALTER TABLE `product_test`
  ADD PRIMARY KEY (`id`);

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
-- AUTO_INCREMENT for table `product_test`
--
ALTER TABLE `product_test`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
