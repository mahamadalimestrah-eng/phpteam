-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 15, 2025 at 03:46 PM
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
-- Database: `project database`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `Admin_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`Admin_id`, `username`, `password`) VALUES
(1, 'Wiaam', 'Wiaam2006'),
(2, 'Hadi', 'Hadi2000');

-- --------------------------------------------------------

--
-- Table structure for table `coach`
--

CREATE TABLE `coach` (
  `cid` int(11) NOT NULL,
  `Admin_id` int(11) NOT NULL,
  `fname` varchar(50) NOT NULL,
  `lname` varchar(50) NOT NULL,
  `age` int(11) NOT NULL,
  `rate` decimal(2,1) DEFAULT NULL COMMENT 'Coach rating from 0.0 to 5.0 stars',
  `gender` varchar(50) NOT NULL,
  `salary` int(11) NOT NULL,
  `section_id` int(50) NOT NULL,
  `experience` varchar(50) NOT NULL,
  `trainingdays` varchar(100) NOT NULL,
  `phonenb` int(11) NOT NULL,
  `locknb` int(11) NOT NULL,
  `limitnb` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL
) ;

--
-- Dumping data for table `coach`
--

INSERT INTO `coach` (`cid`, `Admin_id`, `fname`, `lname`, `age`, `rate`, `gender`, `salary`, `section_id`, `experience`, `trainingdays`, `phonenb`, `locknb`, `limitnb`, `username`, `password`) VALUES
(2, 2, 'hassan', 'abdo', 64, 5.0, 'male', 300, 3, 'verygood', 'tuesday and friday', 3869846, 2, 5, 'Hassan', 'Hassan1964'),
(3, 1, 'hassan', 'abdo', 18, 3.0, 'Male', 400, 1, '', 'monday and tuseday', 81627527, 10, 10, 'Hassan', 'hassan1964');

-- --------------------------------------------------------

--
-- Table structure for table `member`
--

CREATE TABLE `member` (
  `fname` varchar(50) NOT NULL,
  `lname` varchar(50) NOT NULL,
  `age` int(11) NOT NULL,
  `gender` varchar(50) NOT NULL,
  `mid` int(11) NOT NULL,
  `cid` int(11) DEFAULT NULL,
  `sub_date` date NOT NULL,
  `end_date` date NOT NULL,
  `section_id` int(11) NOT NULL,
  `Admin_id` int(11) NOT NULL,
  `weight` double NOT NULL,
  `height` int(11) NOT NULL,
  `locknb` int(11) NOT NULL,
  `phonenb` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `member`
--

INSERT INTO `member` (`fname`, `lname`, `age`, `gender`, `mid`, `cid`, `sub_date`, `end_date`, `section_id`, `Admin_id`, `weight`, `height`, `locknb`, `phonenb`) VALUES
('wiaam', 'abdo', 19, 'Male', 2, 2, '2025-12-15', '2026-01-15', 1, 1, 71, 165, 2, '70579751');

-- --------------------------------------------------------

--
-- Table structure for table `product`
--

CREATE TABLE `product` (
  `product_id` int(11) NOT NULL,
  `Admin_id` int(11) NOT NULL,
  `type` varchar(50) NOT NULL,
  `price` double NOT NULL,
  `quantity` int(11) NOT NULL,
  `product_img` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product`
--

INSERT INTO `product` (`product_id`, `Admin_id`, `type`, `price`, `quantity`, `product_img`) VALUES
(1, 1, 'protein', 100, 0, 'protein.png'),
(2, 1, 'creatine', 200, 17, 'creatine.png'),
(3, 1, 'proteinpower', 30, 2, 'proteinpower.jpg'),
(4, 1, 'WheyProtein', 85, 10, 'wheyprotein.jpg'),
(5, 1, 'MuscleTech', 15, 5, 'musqcletech.jpg'),
(6, 1, 'Creatine Biotech', 30, 15, 'creatine biotech.jpg'),
(7, 1, 'Himalaya', 25, 7, 'himalaya.jpg'),
(8, 1, 'Collagen Quamtrax', 27, 30, 'collagenquamtrax.jpg'),
(9, 1, 'Ultra Albion Magnesium Glycinate', 35, 10, 'ultraalbion.jpg'),
(10, 1, 'LiteBar', 3, 50, 'LiteBar.jpg'),
(11, 1, 'FitBar', 3, 100, 'FitBar.jpg'),
(12, 1, 'HandPaws', 20, 10, 'HandPaws.png');

-- --------------------------------------------------------

--
-- Table structure for table `sales`
--

CREATE TABLE `sales` (
  `sale_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `mid` int(11) DEFAULT NULL,
  `quantity` int(11) NOT NULL,
  `sale_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `section`
--

CREATE TABLE `section` (
  `section_id` int(11) NOT NULL,
  `Admin_id` int(11) NOT NULL,
  `sectype` varchar(50) NOT NULL,
  `secprice` double NOT NULL,
  `coursetype` varchar(50) NOT NULL,
  `sessiontime` varchar(30) NOT NULL,
  `sessiondate` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `section`
--

INSERT INTO `section` (`section_id`, `Admin_id`, `sectype`, `secprice`, `coursetype`, `sessiontime`, `sessiondate`) VALUES
(1, 1, 'gym', 20, 'removefat', 'from monday to friday', '2:00:00'),
(2, 1, 'karate', 50, 'strength', 'tuesday', '2:00:00'),
(3, 1, 'Kickboxing', 30, 'strength', 'Wenesday and Thursday', '1:30:00'),
(4, 1, 'Taekwondo', 50, 'Advanced Taekwondo', 'Friday', '2:00:00');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`Admin_id`);

--
-- Indexes for table `coach`
--
ALTER TABLE `coach`
  ADD PRIMARY KEY (`cid`),
  ADD KEY `sectype` (`section_id`),
  ADD KEY `section_id` (`section_id`),
  ADD KEY `Admin_id` (`Admin_id`);

--
-- Indexes for table `member`
--
ALTER TABLE `member`
  ADD PRIMARY KEY (`mid`),
  ADD KEY `cid` (`cid`),
  ADD KEY `Admin_id` (`Admin_id`),
  ADD KEY `section_id` (`section_id`);

--
-- Indexes for table `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`product_id`),
  ADD KEY `Admin_id` (`Admin_id`);

--
-- Indexes for table `sales`
--
ALTER TABLE `sales`
  ADD PRIMARY KEY (`sale_id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `mid` (`mid`);

--
-- Indexes for table `section`
--
ALTER TABLE `section`
  ADD PRIMARY KEY (`section_id`),
  ADD KEY `Admin_id` (`Admin_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `Admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `coach`
--
ALTER TABLE `coach`
  MODIFY `cid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `member`
--
ALTER TABLE `member`
  MODIFY `mid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `product`
--
ALTER TABLE `product`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `sales`
--
ALTER TABLE `sales`
  MODIFY `sale_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `section`
--
ALTER TABLE `section`
  MODIFY `section_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `coach`
--
ALTER TABLE `coach`
  ADD CONSTRAINT `coach_ibfk_1` FOREIGN KEY (`section_id`) REFERENCES `section` (`section_id`),
  ADD CONSTRAINT `coach_ibfk_2` FOREIGN KEY (`Admin_id`) REFERENCES `admin` (`Admin_id`);

--
-- Constraints for table `member`
--
ALTER TABLE `member`
  ADD CONSTRAINT `member_ibfk_2` FOREIGN KEY (`cid`) REFERENCES `coach` (`cid`),
  ADD CONSTRAINT `member_ibfk_4` FOREIGN KEY (`Admin_id`) REFERENCES `admin` (`Admin_id`),
  ADD CONSTRAINT `member_ibfk_5` FOREIGN KEY (`section_id`) REFERENCES `section` (`section_id`);

--
-- Constraints for table `product`
--
ALTER TABLE `product`
  ADD CONSTRAINT `product_ibfk_1` FOREIGN KEY (`Admin_id`) REFERENCES `admin` (`Admin_id`);

--
-- Constraints for table `sales`
--
ALTER TABLE `sales`
  ADD CONSTRAINT `sales_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `product` (`product_id`),
  ADD CONSTRAINT `sales_ibfk_2` FOREIGN KEY (`mid`) REFERENCES `member` (`mid`);

--
-- Constraints for table `section`
--
ALTER TABLE `section`
  ADD CONSTRAINT `section_ibfk_1` FOREIGN KEY (`Admin_id`) REFERENCES `admin` (`Admin_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
