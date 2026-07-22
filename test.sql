-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 15, 2025 at 05:57 AM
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
-- Database: `test`
--

-- --------------------------------------------------------

--
-- Table structure for table `customerinformation`
--

CREATE TABLE `customerinformation` (
  `Customer_ID` int(5) NOT NULL COMMENT 'รหัสลูกค้า',
  `CustumeName` text NOT NULL,
  `lastName` text NOT NULL,
  `Phone_number` varchar(11) NOT NULL,
  `Room_mumber` int(3) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customerinformation`
--

INSERT INTO `customerinformation` (`Customer_ID`, `CustumeName`, `lastName`, `Phone_number`, `Room_mumber`) VALUES
(100, 'ธนกร', 'แก้วสม', '0822652599', 103),
(102, 'สุพัฒน์', 'เตียว', '0549875698', 101),
(103, 'เปมทัต', 'เชื้อตะกูล', '0644145399', 100),
(104, 'ฮัจซัน', 'หีมพงค์', '0829408269', 104),
(105, 'ฮัจซัน', 'หีมพงค์', '0829408269', 105),
(106, 'ฮัจซัน', 'หีมพงค์', '0805184971', 102);

-- --------------------------------------------------------

--
-- Table structure for table `log in`
--

CREATE TABLE `log in` (
  `Username` char(50) CHARACTER SET geostd8 COLLATE geostd8_general_ci NOT NULL,
  `password` char(10) CHARACTER SET geostd8 COLLATE geostd8_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `log in`
--

INSERT INTO `log in` (`Username`, `password`) VALUES
('std26658@anw.ac.th', '123456');

-- --------------------------------------------------------

--
-- Table structure for table `receipt`
--

CREATE TABLE `receipt` (
  `receipt_id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `rental_id` int(11) NOT NULL,
  `receipt_date` datetime NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `payment_method` varchar(50) NOT NULL,
  `notes` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `rental_information`
--

CREATE TABLE `rental_information` (
  `rental_id` int(11) NOT NULL,
  `customer_id` int(5) NOT NULL,
  `room_number` int(5) NOT NULL,
  `rental_start_date` date NOT NULL,
  `rental_end_date` date DEFAULT NULL,
  `rental_status` varchar(255) NOT NULL,
  `payment_status` varchar(255) NOT NULL,
  `payment_method` varchar(50) DEFAULT NULL,
  `notes` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rental_information`
--

INSERT INTO `rental_information` (`rental_id`, `customer_id`, `room_number`, `rental_start_date`, `rental_end_date`, `rental_status`, `payment_status`, `payment_method`, `notes`) VALUES
(19, 100, 103, '2024-12-31', '2025-01-13', 'เช่าอยู่', 'ชำระแล้ว', 'โอนเงินผ่านธนาคาร', ''),
(21, 102, 101, '2025-01-14', '2025-01-17', 'เช่าอยู่', 'ชำระเงินแล้ว', 'โอนเงินผ่านธนาคาร', ''),
(23, 104, 104, '2025-01-15', '2025-02-15', 'เช่าอยู่', 'ชำระเงินแล้ว', 'เงินสด', ''),
(24, 105, 105, '2025-01-15', '2025-02-15', 'เช่าอยู่', 'ชำระเงินแล้ว', 'โอนเงินผ่านธนาคาร', '');

-- --------------------------------------------------------

--
-- Table structure for table `room information`
--

CREATE TABLE `room information` (
  `Room_mumber` int(5) NOT NULL,
  `Room_price` decimal(10,2) NOT NULL,
  `Type_code` varchar(5) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `room information`
--

INSERT INTO `room information` (`Room_mumber`, `Room_price`, `Type_code`) VALUES
(100, 3000.00, 'แอร์'),
(101, 2500.00, 'แอร์'),
(102, 2500.00, 'พัดลม'),
(103, 3000.00, 'แอร์'),
(104, 3000.00, 'แอร์'),
(105, 2500.00, 'พัดลม'),
(106, 2500.00, 'พัดลม'),
(107, 3000.00, 'แอร์'),
(108, 3000.00, 'แอร์'),
(109, 3000.00, 'แอร์'),
(110, 3000.00, 'แอร์'),
(201, 3000.00, 'แอร์');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `customerinformation`
--
ALTER TABLE `customerinformation`
  ADD PRIMARY KEY (`Customer_ID`);

--
-- Indexes for table `log in`
--
ALTER TABLE `log in`
  ADD PRIMARY KEY (`Username`);

--
-- Indexes for table `receipt`
--
ALTER TABLE `receipt`
  ADD PRIMARY KEY (`receipt_id`),
  ADD KEY `fk_customer` (`customer_id`),
  ADD KEY `fk_rental` (`rental_id`);

--
-- Indexes for table `rental_information`
--
ALTER TABLE `rental_information`
  ADD PRIMARY KEY (`rental_id`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `room_number` (`room_number`);

--
-- Indexes for table `room information`
--
ALTER TABLE `room information`
  ADD PRIMARY KEY (`Room_mumber`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `customerinformation`
--
ALTER TABLE `customerinformation`
  MODIFY `Customer_ID` int(5) NOT NULL AUTO_INCREMENT COMMENT 'รหัสลูกค้า', AUTO_INCREMENT=107;

--
-- AUTO_INCREMENT for table `receipt`
--
ALTER TABLE `receipt`
  MODIFY `receipt_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `rental_information`
--
ALTER TABLE `rental_information`
  MODIFY `rental_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `receipt`
--
ALTER TABLE `receipt`
  ADD CONSTRAINT `fk_customer` FOREIGN KEY (`customer_id`) REFERENCES `customerinformation` (`Customer_ID`),
  ADD CONSTRAINT `fk_rental` FOREIGN KEY (`rental_id`) REFERENCES `rental_information` (`rental_id`);

--
-- Constraints for table `rental_information`
--
ALTER TABLE `rental_information`
  ADD CONSTRAINT `rental_information_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customerinformation` (`Customer_ID`),
  ADD CONSTRAINT `rental_information_ibfk_2` FOREIGN KEY (`room_number`) REFERENCES `room information` (`Room_mumber`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
