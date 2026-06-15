-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 15, 2026 at 02:00 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_booking_kursus`
--

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `whatsapp` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `program_id` int(11) DEFAULT NULL,
  `level` varchar(50) NOT NULL,
  `class_type` varchar(50) NOT NULL,
  `schedule_id` int(11) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `status` enum('Menunggu','Dikonfirmasi','Selesai','Dibatalkan') DEFAULT 'Menunggu',
  `booking_date` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `full_name`, `whatsapp`, `email`, `program_id`, `level`, `class_type`, `schedule_id`, `notes`, `status`, `booking_date`, `created_at`) VALUES
(1, 'Harya Rachmat Suzan', '085826156452', 'haryarahmat576@gmail.com', 2, 'Intermediate', 'Online (Zoom)', 1, '', 'Menunggu', '2026-06-11', '2026-06-11 16:21:40'),
(2, 'Harya Rachmat Suzan', '085826156452', 'haryarahmat576@gmail.com', 3, 'Advanced', 'Offline (Tatap Muka)', 13, 'Im the envithble', 'Menunggu', '2026-06-15', '2026-06-14 23:13:21');

-- --------------------------------------------------------

--
-- Table structure for table `programs`
--

CREATE TABLE `programs` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `level` varchar(50) NOT NULL,
  `tutor` varchar(100) NOT NULL,
  `duration` int(11) NOT NULL,
  `max_students` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `rating` float DEFAULT 5,
  `badge` varchar(20) DEFAULT NULL,
  `tutor_type` enum('Lokal','Native') DEFAULT 'Lokal',
  `tutor_bio` varchar(255) DEFAULT NULL,
  `image_url` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `programs`
--

INSERT INTO `programs` (`id`, `name`, `level`, `tutor`, `duration`, `max_students`, `price`, `rating`, `badge`, `tutor_type`, `tutor_bio`, `image_url`) VALUES
(1, 'General English', 'Intermediate', 'Mr. David Thornton', 90, 8, 250000.00, 4.9, 'Popular', 'Native', 'Sertifikasi CELTA dengan pengalaman mengajar kelas internasional selama 5 tahun.', 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=400&q=80'),
(2, 'Business English', 'Intermediate', 'Ms. Sarah Williams', 120, 6, 400000.00, 4.8, 'Premium', 'Native', 'Spesialis Business English dan komunikasi korporat asal London, Inggris.', 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=400&q=80'),
(3, 'IELTS Preparation', 'Advanced', 'Ms. Emily Carter', 120, 5, 500000.00, 4.9, 'Terlaris', 'Native', 'Pakar uji kompetensi IELTS dengan rekam jejak meluluskan ratusan siswa ke luar negeri.', 'https://images.unsplash.com/photo-1543269865-cbf427effbad?auto=format&fit=crop&w=400&q=80'),
(4, 'TOEFL Preparation', 'Advanced', 'Mr. Alexander Cole', 120, 6, 450000.00, 4.9, 'Popular', 'Native', 'Berfokus pada persiapan TOEFL iBT dan pendaftaran beasiswa akademik.', 'https://images.unsplash.com/photo-1506784983877-45594efa4cbe?auto=format&fit=crop&w=400&q=80'),
(5, 'English for Kids', 'Basic', 'Ms. Olivia Bennett', 60, 10, 180000.00, 4.7, 'Baru', 'Lokal', 'Lulusan Sastra Inggris UI, ramah dan ahli dalam mengajar fondasi bahasa untuk anak-anak.', 'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=400&q=80'),
(6, 'Public Speaking Masterclass', 'Intermediate', 'Mr. James Dumont', 90, 4, 350000.00, 5, 'Premium', 'Lokal', 'Trainer public speaking profesional yang siap mendongkrak rasa percaya diri Anda.', 'https://images.unsplash.com/photo-1475721027785-f74eccf877e2?auto=format&fit=crop&w=400&q=80'),
(7, 'Conversation Club', 'Intermediate', 'Ms. Chloe Laurent', 90, 12, 150000.00, 4.8, 'Terlaris', 'Lokal', 'Ahli dalam metode pengajaran interaktif untuk kelas percakapan santai (Conversation).', 'https://images.unsplash.com/photo-1517486808906-6ca8b3f04846?auto=format&fit=crop&w=400&q=80'),
(8, 'Academic Writing', 'Advanced', 'Dr. Rachel Adams', 120, 5, 400000.00, 4.6, NULL, 'Lokal', 'Dosen bahasa Inggris akademik yang berfokus pada struktur penulisan jurnal.', 'https://images.unsplash.com/photo-1455390582262-044cdead277a?auto=format&fit=crop&w=400&q=80'),
(9, 'Corporate English Training', 'Advanced', 'Mr. Robert Foster', 150, 8, 600000.00, 4.9, 'Premium', 'Lokal', 'Konsultan bahasa untuk kebutuhan industri kerja dan pelatihan karyawan perusahaan.', 'https://images.unsplash.com/photo-1556761175-5973dc0f32e7?auto=format&fit=crop&w=400&q=80'),
(10, 'IELTS Advanced Speaking', 'Advanced', 'Mr. Alistair Cook', 90, 4, 480000.00, 5, 'Premium', 'Native', 'Pengajar asal Melbourne, Australia. Fokus melatih kelancaran, aksen natural, dan ketepatan tata bahasa untuk meraih band 8+.', NULL),
(11, 'Daily Everyday Conversation', 'Intermediate', 'Ms. Sophia Martinez', 90, 8, 220000.00, 4.8, 'Popular', 'Native', 'Native speaker ramah asal California, AS. Sangat interaktif dalam membangun suasana kelas kasual agar siswa tidak takut salah bicara.', NULL),
(12, 'English Grammar & Structure', 'Basic', 'Mrs. Sri Lestari', 90, 10, 175000.00, 4.7, NULL, 'Lokal', 'Lulusan Magister Pendidikan Bahasa Inggris. Memiliki metode jitu menjabarkan tenses rumit menjadi sangat mudah dipahami pemula.', NULL),
(13, 'Job Interview & CV Prep', 'Intermediate', 'Mr. Aditya Wijaya', 120, 5, 300000.00, 4.9, 'Baru', 'Lokal', 'HR Consultant di perusahaan multinasional. Siap membimbing simulasi interview kerja dan menyusun CV standar internasional.', NULL),
(14, 'English for Business Presentation', 'Advanced', 'Mr. Liam Gallagher', 90, 6, 420000.00, 4.9, 'Terlaris', 'Native', 'Pakar komunikasi bisnis asal Manchester. Fokus membimbing teknik pitching, penyusunan slide profesional, dan intonasi formal.', 'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?auto=format&fit=crop&w=400&q=80'),
(15, 'Basic Vocabulary & Slang', 'Basic', 'Ms. Indah Permata', 60, 15, 160000.00, 4.8, 'Baru', 'Lokal', 'Content creator edukasi bahasa Inggris yang aktif membagikan tips kosakata gaul (slang) sehari-hari agar cara bicaramu lebih natural.', 'https://images.unsplash.com/photo-1519389950473-47ba0277781c?auto=format&fit=crop&w=400&q=80');

-- --------------------------------------------------------

--
-- Table structure for table `schedules`
--

CREATE TABLE `schedules` (
  `id` int(11) NOT NULL,
  `program_id` int(11) DEFAULT NULL,
  `day_name` varchar(20) NOT NULL,
  `time_slot` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `schedules`
--

INSERT INTO `schedules` (`id`, `program_id`, `day_name`, `time_slot`) VALUES
(1, 1, 'Senin', '08:00 - 09:30'),
(2, 1, 'Rabu', '10:00 - 11:30'),
(3, 2, 'Jumat', '14:00 - 15:30'),
(4, 3, 'Sabtu', '09:00 - 10:30'),
(5, 4, 'Selasa', '13:00 - 15:00'),
(6, 4, 'Kamis', '16:00 - 18:00'),
(7, 5, 'Sabtu', '10:00 - 11:00'),
(8, 6, 'Senin', '19:00 - 20:30'),
(9, 7, 'Rabu', '14:00 - 15:30'),
(10, 8, 'Jumat', '09:00 - 11:00'),
(11, 9, 'Sabtu', '13:00 - 15:30'),
(12, 10, 'Senin', '15:30 - 17:00'),
(13, 11, 'Selasa', '19:00 - 20:30'),
(14, 12, 'Kamis', '13:00 - 14:30'),
(15, 13, 'Sabtu', '10:00 - 12:00'),
(16, 14, 'Selasa', '16:00 - 17:30'),
(17, 15, 'Kamis', '14:00 - 15:00');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `program_id` (`program_id`),
  ADD KEY `schedule_id` (`schedule_id`);

--
-- Indexes for table `programs`
--
ALTER TABLE `programs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `schedules`
--
ALTER TABLE `schedules`
  ADD PRIMARY KEY (`id`),
  ADD KEY `program_id` (`program_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `programs`
--
ALTER TABLE `programs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `schedules`
--
ALTER TABLE `schedules`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`program_id`) REFERENCES `programs` (`id`),
  ADD CONSTRAINT `bookings_ibfk_2` FOREIGN KEY (`schedule_id`) REFERENCES `schedules` (`id`);

--
-- Constraints for table `schedules`
--
ALTER TABLE `schedules`
  ADD CONSTRAINT `schedules_ibfk_1` FOREIGN KEY (`program_id`) REFERENCES `programs` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
