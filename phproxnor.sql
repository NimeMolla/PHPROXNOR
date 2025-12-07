-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 07, 2025 at 06:17 PM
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
-- Database: `phproxnor`
--

-- --------------------------------------------------------

--
-- Table structure for table `submissions`
--

CREATE TABLE `submissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `amount` int(10) NOT NULL,
  `buyer` varchar(255) NOT NULL,
  `receipt_id` varchar(20) NOT NULL,
  `items` varchar(255) NOT NULL,
  `buyer_email` varchar(50) NOT NULL,
  `buyer_ip` varchar(50) NOT NULL,
  `note` text DEFAULT NULL,
  `city` varchar(20) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `hash_key` varchar(255) DEFAULT NULL,
  `entry_at` date DEFAULT NULL,
  `entry_by` varchar(10) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `entry_user_id` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `submissions`
--

INSERT INTO `submissions` (`id`, `amount`, `buyer`, `receipt_id`, `items`, `buyer_email`, `buyer_ip`, `note`, `city`, `phone`, `hash_key`, `entry_at`, `entry_by`, `created_at`, `entry_user_id`) VALUES
(1, 45455, 'Amet dolores', 'Apopka', 'Annamarie', 'your.email+fakedata98002@gmail.com', '127.0.0.1', '298', 'Bellevue', '8802731302346', '3bd6ae24fe8d8d7646d2dbef06b9deeea9646d5e29bb84b2e168ac068c57387c67e83adec00d75d21e7058e75c2952359ba10a2c1a3c80512be7317172c2c871', '2025-12-07', '127', '2025-12-07 17:20:50', 1),
(2, 574239514, 'Exercitationem', 'Odessa', 'Charley', 'your.email+fakedata37665@gmail.com', '::1', '149', 'Parma', '8804872751158', '07f2b5182a2dbcfe7f3d91f5d8fc9cc40417704cd2538d24593f1fef990ceb66ab8172cc3528608ed7df65ab5332c1c9cc59773b6745debccd12f074a88edab9', '2025-12-07', '40', '2025-12-07 20:28:48', 1),
(3, 857412369, 'Eligendi dolores qu', 'Port Arthur', 'Ike', 'your.email+fakedata50516@gmail.com', '::1', '219', 'Salinas', '880147852369', 'f20242f661f51b5469687bdd28a5e2e0209f229e4774bdafddf557dcdca87b77d506bb39e58a580fd25e7ded5a27e5e7fd4ee433024a690bdd0d82b3f0e14f3f', '2025-12-07', '580', '2025-12-07 23:01:31', 1),
(4, 595, 'Vito88', 'Bristol', 'Brendan', 'your.email+fakedata86967@gmail.com', '127.0.0.1', '450', 'South Valley', '880595', '0dc8722c774cb6cd1eb68fc0df2b4d10c8d80201c2cb8e36b956f437c0ab7f4fb36aeb1e7fbd6e3ff40e8edd014fe79b1534a6f8ee32a0b56bb7460ab0412448', '2025-12-07', '199', '2025-12-07 23:02:55', 1),
(5, 197, 'OswaldLangosh19', 'Broken Arrow', 'Trenton', 'your.email+fakedata56573@gmail.com', '127.0.0.1', '435', 'Costa Mesa', '880396', '4e58ee2647e985fbd66d859753ffafe193b4188b05e3a437e4f84f8fcf3a345c79e8bc5afbedc96db97dee57e3425e330478db0bf376dd58f39aca1c743639ca', '2025-12-07', '155', '2025-12-07 23:03:18', 1),
(6, 88, 'ut sequi deserunt', 'Azusa', 'Micah', 'your.email+fakedata52272@gmail.com', '127.0.0.1', '119', 'Rowlett', '880577', '27df278f1b51fd843fc44c17025a309494d000ea4d16aa17fef7543895cf03b55c25cedeb16b9f227cbd43e9e85bcfa21d13d37a6ff2ccd5c84abc8d97e2b3d7', '2025-12-07', '4', '2025-12-07 23:04:16', 1),
(7, 657, 'adipisci', 'Deltona', 'Eldora', 'your.email+fakedata78183@gmail.com', '::1', '52', 'San Tan Valley', '8807650973381', '00a34a2a60f22bde5276c9777c1da5d1c1cbd6025877a16a97baa421f225be2b42c929fc236d9c1a86c865a8bbae437e91bea0d9e9eb8d8e09169eed697c56b7', '2025-12-07', '297', '2025-12-07 23:13:07', 1),
(8, 476, 'minus voluptas vero', 'Warren', 'Enoch', 'your.email+fakedata92544@gmail.com', '::1', '97', 'Spring Valley', '8802415667695', 'b9db65b80c36d360b2b4170d721590c0c04324ddef329887b739a44c5e548216455201de94e9482ccbadbe065a2a5f90a77eeea4095838a84a43d4126c73e41c', '2025-12-07', '604', '2025-12-07 23:16:24', 1),
(9, 145, 'quod', 'Temecula', 'Obie', 'your.email+fakedata69916@gmail.com', '::1', '370', 'Linden', '880565', '5b3223b83d6f673cadd96dc9a7247aacc298c4b06af6ad617b5d95c5d59758209811ed223025e6e8685c91e39d76237b376a059e0776f5a7fdedd6da4c06f1e8', '2025-12-07', '333', '2025-12-07 23:16:43', 1);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `created_at`) VALUES
(1, 'admin', 'admin@gmail.com', '$2y$10$.X1r.s9mEkVt2zQl30.eqekBd9SV/5KERWCJVMUuKs2vfbe6AIvZa', '2025-12-07 17:19:58');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `submissions`
--
ALTER TABLE `submissions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `entry_user_id` (`entry_user_id`);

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
-- AUTO_INCREMENT for table `submissions`
--
ALTER TABLE `submissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `submissions`
--
ALTER TABLE `submissions`
  ADD CONSTRAINT `submissions_ibfk_1` FOREIGN KEY (`entry_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
