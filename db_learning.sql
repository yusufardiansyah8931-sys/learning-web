-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 13, 2026 at 08:23 PM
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
-- Database: `db_learning`
--

-- --------------------------------------------------------

--
-- Table structure for table `kuis`
--

CREATE TABLE `kuis` (
  `id` int(11) NOT NULL,
  `materi_id` int(11) NOT NULL,
  `tipe_soal` enum('pilgan','susun_kata','ketik','terjemah') NOT NULL,
  `pertanyaan` text NOT NULL,
  `opsi_a` varchar(255) DEFAULT NULL,
  `opsi_b` varchar(255) DEFAULT NULL,
  `opsi_c` varchar(255) DEFAULT NULL,
  `opsi_d` varchar(255) DEFAULT NULL,
  `kata_acak` text DEFAULT NULL,
  `jawaban_benar` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kuis`
--

INSERT INTO `kuis` (`id`, `materi_id`, `tipe_soal`, `pertanyaan`, `opsi_a`, `opsi_b`, `opsi_c`, `opsi_d`, `kata_acak`, `jawaban_benar`) VALUES
(1, 1, 'pilgan', 'Apa bahasa Inggris dari \"Selamat pagi\"?', 'Good night', 'Good morning', 'Good afternoon', 'Goodbye', NULL, 'Good morning'),
(2, 1, 'pilgan', 'Ungkapan yang tepat untuk menanyakan kabar adalah...', 'Who are you?', 'Where are you?', 'How are you?', 'What is this?', NULL, 'How are you?'),
(3, 1, 'susun_kata', 'Susun kata berikut menjadi: \"Nama saya adalah Bima\"', NULL, NULL, NULL, NULL, 'is|My|Bima|name|you', 'My name is Bima'),
(4, 1, 'susun_kata', 'Susun kata berikut menjadi: \"Senang bertemu denganmu\"', NULL, NULL, NULL, NULL, 'meet|to|Nice|morning|you', 'Nice to meet you'),
(5, 1, 'ketik', 'Ketik bahasa Inggris dari kata \"Halo\" (1 kata):', NULL, NULL, NULL, NULL, NULL, 'Hello'),
(6, 1, 'ketik', 'Lengkapi kalimat berikut: \"Good ______\" (Selamat pagi)', NULL, NULL, NULL, NULL, NULL, 'morning'),
(7, 1, 'terjemah', 'Terjemahkan kalimat ini ke Bahasa Inggris (pilih kotak kata): \"Nama saya adalah Siska\"', NULL, NULL, NULL, NULL, 'Siska|name|My|is|hello', 'My name is Siska'),
(8, 1, 'terjemah', 'Terjemahkan kalimat ini ke Bahasa Inggris (ketik manual): \"Apa kabarmu?\"', NULL, NULL, NULL, NULL, NULL, 'How are you?'),
(9, 1, 'pilgan', 'Apa arti dari \"Nice to meet you\"?', 'Sampai jumpa besok', 'Senang bertemu denganmu', 'Siapa namamu?', 'Terima kasih banyak', NULL, 'Senang bertemu denganmu'),
(10, 1, 'susun_kata', 'Susun sapaan yang benar: \"Halo, selamat pagi\"', NULL, NULL, NULL, NULL, 'morning|Hello,|good|night', 'Hello, good morning'),
(11, 1, 'pilgan', 'Apa bahasa Inggris dari \"Selamat pagi\"?', 'Good night', 'Good morning', 'Good afternoon', 'Goodbye', NULL, 'Good morning'),
(12, 1, 'pilgan', 'Ungkapan yang tepat untuk menanyakan kabar adalah...', 'Who are you?', 'Where are you?', 'How are you?', 'What is this?', NULL, 'How are you?'),
(13, 1, 'susun_kata', 'Susun kata berikut menjadi: \"Nama saya adalah Bima\"', NULL, NULL, NULL, NULL, 'is|My|Bima|name|you', 'My name is Bima'),
(14, 1, 'susun_kata', 'Susun kata berikut menjadi: \"Senang bertemu denganmu\"', NULL, NULL, NULL, NULL, 'meet|to|Nice|morning|you', 'Nice to meet you'),
(15, 1, 'ketik', 'Ketik bahasa Inggris dari kata \"Halo\" (1 kata):', NULL, NULL, NULL, NULL, NULL, 'Hello'),
(16, 1, 'ketik', 'Lengkapi kalimat berikut: \"Good ______\" (Selamat pagi)', NULL, NULL, NULL, NULL, NULL, 'morning'),
(17, 1, 'terjemah', 'Terjemahkan kalimat ini ke Bahasa Inggris (pilih kotak kata): \"Nama saya adalah Siska\"', NULL, NULL, NULL, NULL, 'Siska|name|My|is|hello', 'My name is Siska'),
(18, 1, 'terjemah', 'Terjemahkan kalimat ini ke Bahasa Inggris (ketik manual): \"Apa kabarmu?\"', NULL, NULL, NULL, NULL, NULL, 'How are you?'),
(19, 1, 'pilgan', 'Apa arti dari \"Nice to meet you\"?', 'Sampai jumpa besok', 'Senang bertemu denganmu', 'Siapa namamu?', 'Terima kasih banyak', NULL, 'Senang bertemu denganmu'),
(20, 1, 'susun_kata', 'Susun sapaan yang benar: \"Halo, selamat pagi\"', NULL, NULL, NULL, NULL, 'morning|Hello,|good|night', 'Hello, good morning'),
(21, 7, 'pilgan', 'Who was the main character in the previous story ?', 'pip', 'asmo', 'sea', 'vir', '', 'pip'),
(24, 5, 'susun_kata', 'Susun kata-kata ini menjadi kalimat panjang yang utuh !', '', '', '', '', 'Hello cassandra ! im your new construktor | can you help me with the matras please | nice to meet you i hope we can be good partner', 'Hello cassandra ! im your new construktor | nice to meet you i hope we can be good partner | can you help me with the matras please');

-- --------------------------------------------------------

--
-- Table structure for table `materi`
--

CREATE TABLE `materi` (
  `id` int(11) NOT NULL,
  `kelas` enum('pemula','mahir') NOT NULL,
  `bahasa` enum('Inggris','Arab') NOT NULL,
  `nomor_level` int(11) NOT NULL,
  `judul` varchar(100) NOT NULL,
  `konten` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `materi`
--

INSERT INTO `materi` (`id`, `kelas`, `bahasa`, `nomor_level`, `judul`, `konten`) VALUES
(1, 'pemula', 'Inggris', 1, 'Level 1: Salam & Perkenalan Diri', '<b>Kosakata Dasar:</b><br>• Hello / Hi = Halo<br>• Good morning = Selamat pagi<br>• My name is... = Nama saya adalah...<br>• Nice to meet you = Senang bertemu denganmu'),
(2, 'pemula', 'Inggris', 2, 'Level 2: Angka, Hari & Waktu', '<b>Ungkapan Waktu:</b><br>• Today = Hari ini<br>• Tomorrow = Besok<br>• What time is it? = Jam berapa sekarang?'),
(3, 'pemula', 'Inggris', 3, 'Level 3: Percakapan Sehari-hari & Public Speaking Dasar', '<b>Kalimat Praktik:</b><br>• Excuse me, may I ask a question? = Permisi, bolehkah saya bertanya?<br>• In my opinion... = Menurut pendapat saya...'),
(4, 'pemula', 'Arab', 1, 'Level 1: Sapaan & Ta\'aruf Dasar (التعارف)', '<b>Kosakata Dasar:</b><br>• Assalamualaikum = Semoga keselamatan tercurah padamu<br>• Ahlan wa sahlan = Selamat datang<br>• Ismi... = Nama saya...'),
(5, 'mahir', 'Inggris', 1, 'Level 1: Advanced Idioms & Debate Expressions', '<b>Ekspresi Tingkat Lanjut:</b><br>• On the other hand... = Di sisi lain...<br>• To cut a long story short = Singkat cerita...'),
(6, 'mahir', 'Arab', 1, 'Level 1: Hiwar & Muhadatsah Aktif (المحادثة)', '<b>Percakapan Aktif:</b><br>• Ma ra\'yuka fi hadza al-maudhu\'? = Bagaimana pendapatmu tentang topik ini?'),
(7, 'mahir', 'Inggris', 2, 'Write a little story', '[ Aku minta kamu baca cerita singkat ini. ]<br />\r\n<br />\r\n<br />\r\n#The Little Blue Fish<br />\r\n<br />\r\nDeep in a quiet river, a little blue fish named Pip loved to race the water currents. Every morning, he darted between smooth stones and waved his tail at passing dragonflies.<br />\r\nOne sunny afternoon, a big net drifted down from above. Pip panicked and swam straight into a tangled patch of reeds. He held his breath as the net passed right over his hiding spot.<br />\r\nWhen the water grew calm again, Pip peeked out. He was safe! From that day on, Pip still loved adventure, but he always checked his surroundings before rushing ahead.<br />\r\n<br />\r\n[ aku mau kamu pahami cerita ini, lalu jawab apa yang terjadi sama PIP dalam cerita, dan buatlah cerita pendek dengan ide pokok yang sama kayak cerita ini, judul dan tema bebas terserah kalian. ]');

-- --------------------------------------------------------

--
-- Table structure for table `progres_user`
--

CREATE TABLE `progres_user` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `kelas` enum('pemula','mahir') NOT NULL,
  `bahasa` enum('Inggris','Arab') NOT NULL,
  `level_terbuka` int(11) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `progres_user`
--

INSERT INTO `progres_user` (`id`, `user_id`, `kelas`, `bahasa`, `level_terbuka`) VALUES
(1, 3, 'pemula', 'Inggris', 2),
(2, 3, 'pemula', 'Arab', 1),
(3, 3, 'mahir', 'Inggris', 1),
(4, 3, 'mahir', 'Arab', 1);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(225) NOT NULL,
  `role` enum('admin','user') DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama`, `username`, `password`, `role`) VALUES
(1, 'Yusuf Ardiansyah', 'Ucup', '$2y$10$5YpmiUHN1onrXfZn4KrK4OTvL1Z6FY.na0CjDnc5V4dO2aZd28dEO', 'user'),
(2, 'Bima Rakabuming', 'bima', '$2y$10$ip/JclOXUlT1ZtLhn5ZF9O2H1cSqqOudygCfH7rZxGWch3gNPRAbK', 'user'),
(3, 'Siska Cantik', 'siska', '$2y$10$J0vo3B6daGPvu/ofYSkGv.9vW/yb5JeGhCnWfNINl/gg7A8tJz29S', 'user'),
(4, 'Administrator UKM', 'admin', '$2y$10$J0vo3B6daGPvu/ofYSkGv.9vW/yb5JeGhCnWfNINl/gg7A8tJz29S', 'admin');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `kuis`
--
ALTER TABLE `kuis`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `materi`
--
ALTER TABLE `materi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `progres_user`
--
ALTER TABLE `progres_user`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `kuis`
--
ALTER TABLE `kuis`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `materi`
--
ALTER TABLE `materi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `progres_user`
--
ALTER TABLE `progres_user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
