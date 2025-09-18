-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: May 15, 2024 at 03:56 AM
-- Server version: 10.5.20-MariaDB
-- PHP Version: 7.3.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `id22160340_brithday`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` varchar(20) DEFAULT NULL,
  `name` varchar(60) NOT NULL,
  `email` varchar(30) NOT NULL,
  `password` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `name`, `email`, `password`) VALUES
('hack_korte_parbi_na', 'Sk Dilraj Mahammad', 'anud7067@gmail.com', 'dilraj@132003');

-- --------------------------------------------------------

--
-- Table structure for table `details`
--

CREATE TABLE `details` (
  `id` bigint(10) NOT NULL,
  `name` varchar(40) NOT NULL,
  `dob` date NOT NULL,
  `gender` varchar(7) NOT NULL,
  `ph_no` varchar(15) NOT NULL,
  `email` varchar(30) NOT NULL,
  `w_time` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `details`
--

INSERT INTO `details` (`id`, `name`, `dob`, `gender`, `ph_no`, `email`, `w_time`) VALUES
(1, 'SK DILRAJ MAHAMMAD', '2003-05-13', 'male', '9907617407', 'anud7067@gmail.com', '00:00:00'),
(2, 'Sudip singha', '2002-12-12', 'male', '8391090533', 'sudipsingha1718@gmail.com', '00:08:00'),
(3, 'Sougoto Roy', '2003-12-15', 'male', '6295894696', 'rsougata088@gmail.com', '00:01:00'),
(4, 'Akash sahoo', '2003-12-07', 'male', '9679187080', 'sahooakaash1998@gmail.com', '00:01:00'),
(5, 'Srijita Jana', '2002-05-14', 'female', '7047228428', 'janasrijita02@gmail.com', '12:03:00'),
(6, 'Srija Dutta', '2002-11-10', 'female', '8167347587', 'srija0980@gmail.com', '00:01:00'),
(7, 'Soumyadeep Samanta', '2003-06-03', 'male', '8670512124', 'samantasoumyadeep71@gmail.com', '01:11:00'),
(8, 'Tathagata Mahapatra', '2003-05-14', 'male', '8388830308', 'tmahapatra2003@gmail.com', '00:00:00'),
(9, 'Arpita Mandal', '2003-09-05', 'female', '7029612431', 'arpitamandal7029@gmail.com', '13:00:00'),
(10, 'Santanu Mukherjee ', '2003-12-04', 'male', '7001189845', 'santanu7677@gmail.com', '12:04:00'),
(11, 'Sandip Dutta', '2004-04-05', 'male', '8918967564', 'sandipdutta0909@gmail.com', '00:26:00'),
(12, '@69', '2024-05-15', 'male', '7865833454', 'bibekgorai2002@gmail.com', '00:00:00'),
(13, 'Sreya Chandra', '2003-02-11', 'female', '09531508816', 'sreyachandra20@gmail.com', '12:14:00'),
(14, 'Koushik ', '2002-06-17', 'male', '8436510212', 'patrakoushik483@gmail.com', '12:01:00'),
(15, 'Suprabhat Maity', '2003-10-13', 'male', '7586099241', 'suprabhatmaityjgm@gmail.com', '00:00:00'),
(16, 'Achena Parya', '2002-08-07', 'female', '8597306058', 'achena2002@gmail.com', '00:00:00'),
(17, 'Sushobhan Patra', '2003-01-11', 'male', '7551818409', 'patrasushobhan2003@gmail.com', '00:00:00'),
(18, 'Ranajit Bhatta', '2003-09-28', 'male', '9609941218', 'ranajitbhatta2003@gmail.com', '00:04:00'),
(19, 'Sumana das', '2004-03-15', 'female', '7001153415', 'sumanadas32004@gmail.com', '00:00:00'),
(20, 'Aritra Dutta', '2003-04-24', 'male', '8653200263', 'aritra0303@gmail.com', '12:00:00'),
(21, 'Animesh Maity ', '2003-09-02', 'male', '9002132846', 'animeshmaity231@gmail.com', '14:40:00'),
(22, 'Susmita Patra ', '2002-12-09', 'female', '7501492840', 'patrasusmita71291@gmail.com', '03:55:00'),
(23, 'Soumya Pati ', '2002-12-26', 'male', '7029140249', 'soumyapati1983@gmail.com', '20:50:00'),
(24, 'Rajdip Das', '2003-12-08', 'male', '7063397678', 'drajdip321@gmail.com', '05:15:00'),
(25, 'Nirnoy Bhattacharya', '2002-10-03', 'male', '7477313602', 'nirnoybhattacharya01@gmail.com', '00:00:00'),
(26, 'Sunil Chandra Giri', '2003-09-20', 'male', '9932923196', 'sunilchgiri@gmail.com', '00:00:00');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `details`
--
ALTER TABLE `details`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `details`
--
ALTER TABLE `details`
  MODIFY `id` bigint(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
