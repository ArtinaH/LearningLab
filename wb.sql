-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 22, 2026 at 05:58 AM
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
-- Database: `wb`
--

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `id` int(11) NOT NULL,
  `c_img` varchar(255) NOT NULL,
  `c_name` varchar(150) NOT NULL,
  `c_description` text NOT NULL,
  `c_price` decimal(10,2) NOT NULL,
  `c_teacher` varchar(150) NOT NULL,
  `c_rating` decimal(2,1) NOT NULL,
  `c_cat` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`id`, `c_img`, `c_name`, `c_description`, `c_price`, `c_teacher`, `c_rating`, `c_cat`, `created_at`) VALUES
(5, 'w5.png', 'Cyber Security', 'Cyber Security SW5 is a beginner-to-intermediate course designed to introduce learners to the essential concepts of cybersecurity.', 49.99, 'Alex Morgan', 4.0, 'Cybersecurity', '2026-01-22 04:39:42'),
(6, 'c2.webp', 'Digital Media Mastery – Content Creation & Strategy', 'Digital Media Mastery is designed for aspiring content creators, marketers, and media enthusiasts. This course teaches the fundamentals of media production, including video, audio, photography, graphic design, and social media strategy.', 79.99, 'Jamie Rivera', 5.0, 'Media & Communication', '2026-01-22 04:41:16'),
(7, 'w2.jpg', 'Social Media Marketing Mastery – Strategy & Growth', 'Social Media Marketing Mastery teaches students how to build, manage, and grow social media accounts for brands or personal projects', 39.99, 'Taylor Morgan', 4.0, 'Marketing & Business', '2026-01-22 04:42:49'),
(8, 'w3.jpg', 'Python Programming – From Zero to Advanced', 'Python Programming – From Zero to Advanced is a comprehensive course designed for beginners and intermediate learners.', 99.99, 'Jordan Lee', 5.0, 'Programming & Technology', '2026-01-22 04:43:44'),
(9, 'w1.webp', 'Full-Stack Web Development – HTML, CSS, JavaScript & Beyond', 'This course teaches the core languages and tools needed for full-stack web development. Students will learn HTML, CSS, JavaScript, front-end frameworks, and back-end basics, including databases and server-side programming.', 110.00, 'Samir Patel', 3.2, 'Web Development & Programming', '2026-01-22 04:46:37'),
(10, 'a2.jpg', 'Mastering Foreign Languages – Beginner to Fluent', 'Mastering Foreign Languages is a comprehensive course for anyone who wants to learn a new language. The course focuses on speaking, listening, reading, and writing skills, with practical exercises, cultural insights, and conversational practice.', 200.00, 'Maria Gonzalez', 4.5, 'Language Learning', '2026-01-22 04:47:40');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `confirm_password` varchar(255) NOT NULL,
  `is_admin` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `username`, `email`, `password`, `confirm_password`, `is_admin`, `created_at`) VALUES
(1, 'Adminnnn', 'admin', 'admin@example.com', '$2y$10$examplehashedpassword', '$2y$10$examplehashedpassword', 1, '2026-01-21 15:59:05'),
(2, 'artina', 'tina', 'artinahaziri@gmail.com', '$2y$10$ZQYRU9qgU3ivi0PnwqsiQeMIfEEcwpVbmhNl6RtGnK8Z5Ah9yaUpq', '$2y$10$VLbhpUxHb.JwNheKEkFfQ.0K7Tolgkt04lbpkRyBfBOV9MWWxj80e', 1, '2026-01-21 16:10:30');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`id`);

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
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
