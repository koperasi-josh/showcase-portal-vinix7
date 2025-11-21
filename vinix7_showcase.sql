-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 21, 2025 at 11:29 AM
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
-- Database: `vinix7_showcase`
--

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `id` int(11) NOT NULL,
  `project_id` int(11) NOT NULL,
  `mentor_name` varchar(150) NOT NULL,
  `comment` text NOT NULL,
  `rating` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`id`, `project_id`, `mentor_name`, `comment`, `rating`, `created_at`) VALUES
(1, 2, 'agus', 'Project sudah bagus', 5, '2025-11-21 01:59:21');

-- --------------------------------------------------------

--
-- Table structure for table `group_members`
--

CREATE TABLE `group_members` (
  `id` int(11) NOT NULL,
  `project_id` int(11) NOT NULL,
  `member_name` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `group_members`
--

INSERT INTO `group_members` (`id`, `project_id`, `member_name`) VALUES
(1, 1, 'nanda'),
(2, 1, 'amara'),
(3, 1, 'novita'),
(4, 1, 'firyal'),
(5, 2, 'nanda'),
(6, 2, 'amara'),
(7, 2, 'novita'),
(8, 2, 'firyal'),
(9, 3, 'nanda'),
(10, 3, 'amara'),
(11, 3, 'novita'),
(12, 3, 'firyal'),
(13, 4, 'agus'),
(14, 4, 'nana'),
(15, 4, 'nini'),
(16, 5, 'mimin'),
(17, 5, 'maman'),
(18, 5, 'mumun');

-- --------------------------------------------------------

--
-- Table structure for table `likes`
--

CREATE TABLE `likes` (
  `id` int(11) NOT NULL,
  `project_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `projects`
--

CREATE TABLE `projects` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `category` varchar(50) NOT NULL,
  `demo_url` varchar(255) DEFAULT NULL,
  `file_path` varchar(255) DEFAULT NULL,
  `thumbnail_path` varchar(255) DEFAULT NULL,
  `short_description` text DEFAULT NULL,
  `full_description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `projects`
--

INSERT INTO `projects` (`id`, `user_id`, `title`, `category`, `demo_url`, `file_path`, `thumbnail_path`, `short_description`, `full_description`, `created_at`) VALUES
(1, 6, 'showcase portal', 'Web', 'https://google.com', '../uploads/laporan_Kelompok 11_1763648960_691f25c09d3b8.pdf', '/uploads/thumbnail_project_1_1763706818.png', 'Proyek ini merupakan pengembangan website portal pengumpulan tugas akhir untuk peserta magang di PT Vinix Seven Aurum. Fitur utama mencakup upload pro...', 'Proyek ini merupakan pengembangan website portal pengumpulan tugas akhir untuk peserta magang di PT Vinix Seven Aurum. Fitur utama mencakup upload proyek, menampilkan proyek, serta feedback mentor.', '2025-11-20 14:29:20'),
(2, 6, 'vinix7 showcase', 'Web', 'https://showcase.com', '../uploads/laporan_Kelompok 11_1763684634_691fb11ab92fc.pdf', '/uploads/thumbnail_project_2_1763702402.png', 'Test upload proyek', 'Test upload proyek', '2025-11-21 00:23:54'),
(3, 6, 'test', 'Web', 'https://test.com', '/uploads/laporan_Kelompok 11_1763707402_69200a0a73cc9.pdf', NULL, 'test', 'test', '2025-11-21 06:43:22'),
(4, 2, 'proyek agus', 'Web', 'https://agus.com', '/uploads/laporan_kelompok 3_1763718498_6920356203dc1.pdf', NULL, 'contoh proyek agus', 'contoh proyek agus', '2025-11-21 09:48:18'),
(5, 3, 'mimin', 'Web', 'https://mimin.com', '/uploads/laporan_kelompok 7_1763718578_692035b2b995d.pdf', NULL, 'proyek akhir mimin', 'proyek akhir mimin', '2025-11-21 09:49:38');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `group_name` varchar(150) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `email`, `group_name`, `created_at`) VALUES
(2, 'agus', 'agus123', 'agus@gmail.com', 'kelompok 3', '2025-11-21 09:42:29'),
(3, 'mimin', 'mimin123', 'mimin@gmail.com', 'kelompok 7', '2025-11-21 09:43:38'),
(6, 'amara', 'amara123', 'amara@vinix7.com', 'Kelompok 11', '2025-11-20 14:00:41'),
(7, 'nanda', 'nanda123', 'nanda@vinix7.com', 'Kelompok 11', '2025-11-20 14:05:22'),
(9, 'novita', 'novita123', 'novita@vinix7.com', 'Kelompok 11', '2025-11-20 14:06:38'),
(10, 'firyal', 'firyal123', 'firyal@vinix7.com', 'Kelompok 11', '2025-11-20 14:07:19'),
(11, 'user', 'user123', 'user@example.com', 'mentor', '2025-11-21 04:05:08');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`id`),
  ADD KEY `project_id` (`project_id`);

--
-- Indexes for table `group_members`
--
ALTER TABLE `group_members`
  ADD PRIMARY KEY (`id`),
  ADD KEY `project_id` (`project_id`);

--
-- Indexes for table `likes`
--
ALTER TABLE `likes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `project_id` (`project_id`,`user_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `projects`
--
ALTER TABLE `projects`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `group_members`
--
ALTER TABLE `group_members`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `likes`
--
ALTER TABLE `likes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `projects`
--
ALTER TABLE `projects`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `feedback`
--
ALTER TABLE `feedback`
  ADD CONSTRAINT `feedback_ibfk_1` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `group_members`
--
ALTER TABLE `group_members`
  ADD CONSTRAINT `group_members_ibfk_1` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `likes`
--
ALTER TABLE `likes`
  ADD CONSTRAINT `likes_ibfk_1` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `likes_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `projects`
--
ALTER TABLE `projects`
  ADD CONSTRAINT `projects_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
