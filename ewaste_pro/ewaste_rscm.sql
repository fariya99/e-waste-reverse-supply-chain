-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Jul 31, 2026 at 10:30 PM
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
-- Database: `ewaste_rscm`
--

-- --------------------------------------------------------

--
-- Table structure for table `Batch_Transfer`
--

CREATE TABLE `Batch_Transfer` (
  `batch_id` int(11) NOT NULL,
  `point_id` int(11) DEFAULT NULL,
  `center_id` int(11) DEFAULT NULL,
  `transfer_date` date DEFAULT NULL,
  `device_count` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `Batch_Transfer`
--

INSERT INTO `Batch_Transfer` (`batch_id`, `point_id`, `center_id`, `transfer_date`, `device_count`) VALUES
(1, 1, 1, '2026-07-26', 2),
(2, 2, 2, '2026-07-27', 2),
(3, 3, 1, '2026-07-28', 1);

-- --------------------------------------------------------

--
-- Table structure for table `Carbon_Credit_Log`
--

CREATE TABLE `Carbon_Credit_Log` (
  `credit_id` int(11) NOT NULL,
  `recycle_id` int(11) DEFAULT NULL,
  `recorded_id` int(11) DEFAULT NULL,
  `credits` decimal(10,2) DEFAULT NULL,
  `action` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `Carbon_Credit_Log`
--

INSERT INTO `Carbon_Credit_Log` (`credit_id`, `recycle_id`, `recorded_id`, `credits`, `action`) VALUES
(1, 1, 1, 12.50, 'Recovered Metals'),
(2, 2, 2, 8.00, 'Battery Recycling'),
(3, 3, 3, 5.50, 'Plastic Recovery');

-- --------------------------------------------------------

--
-- Table structure for table `Collection_Point`
--

CREATE TABLE `Collection_Point` (
  `point_id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `location` varchar(150) DEFAULT NULL,
  `type` varchar(50) DEFAULT NULL,
  `capacity` int(11) DEFAULT NULL,
  `current_load` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `Collection_Point`
--

INSERT INTO `Collection_Point` (`point_id`, `name`, `location`, `type`, `capacity`, `current_load`) VALUES
(1, 'green drop karachi', 'north walk ', 'Drop-box', 50, 1),
(2, 'Clifton Center', 'Karachi', 'Public', 500, 120),
(3, 'Gulberg Point', 'Lahore', 'Public', 450, 95),
(4, 'Blue Area Point', 'Islamabad', 'Private', 350, 80);

-- --------------------------------------------------------

--
-- Table structure for table `Customer`
--

CREATE TABLE `Customer` (
  `consumer_id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `contact` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `Customer`
--

INSERT INTO `Customer` (`consumer_id`, `name`, `city`, `contact`) VALUES
(1, 'Maryam Yasha', 'Karachi', '03142799752'),
(2, 'Ali Khan', 'Karachi', '03001234567'),
(3, 'Sara Ahmed', 'Lahore', '03111234567'),
(4, 'Ahmed Raza', 'Islamabad', '03221234567'),
(5, 'Fatima Noor', 'Karachi', '03331234567'),
(6, 'Usman Tariq', 'Hyderabad', '03441234567');

-- --------------------------------------------------------

--
-- Table structure for table `Device`
--

CREATE TABLE `Device` (
  `device_id` int(11) NOT NULL,
  `category` varchar(100) DEFAULT NULL,
  `brand` varchar(100) DEFAULT NULL,
  `model` varchar(100) DEFAULT NULL,
  `manufacture_year` int(11) DEFAULT NULL,
  `weight_kg` decimal(10,2) DEFAULT NULL,
  `hazardous_material` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `Device`
--

INSERT INTO `Device` (`device_id`, `category`, `brand`, `model`, `manufacture_year`, `weight_kg`, `hazardous_material`) VALUES
(1, 'Laptop', 'mac', 'air pro', 2017, 1.24, 0),
(2, 'Laptop', 'Dell', 'Latitude 5490', 2019, 2.10, 1),
(3, 'Mobile', 'Samsung', 'Galaxy S20', 2021, 0.20, 1),
(4, 'Printer', 'HP', 'LaserJet P1102', 2018, 7.50, 1),
(5, 'Monitor', 'LG', '24MK600', 2020, 3.80, 0),
(6, 'Desktop', 'Lenovo', 'ThinkCentre', 2017, 8.20, 1);

-- --------------------------------------------------------

--
-- Table structure for table `Hazardous_Disposal`
--

CREATE TABLE `Hazardous_Disposal` (
  `disposal_id` int(11) NOT NULL,
  `assignment_id` int(11) DEFAULT NULL,
  `device_id` int(11) DEFAULT NULL,
  `recycle_id` int(11) DEFAULT NULL,
  `method` varchar(100) DEFAULT NULL,
  `certified_disposal` tinyint(1) DEFAULT NULL,
  `disposal_date` date DEFAULT NULL,
  `certification_name` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `Hazardous_Disposal`
--

INSERT INTO `Hazardous_Disposal` (`disposal_id`, `assignment_id`, `device_id`, `recycle_id`, `method`, `certified_disposal`, `disposal_date`, `certification_name`) VALUES
(1, 2, 2, 2, 'Battery Neutralization', 1, '2026-07-28', 'EPA Certified'),
(2, 3, 3, 3, 'Chemical Disposal', 1, '2026-07-29', 'Green Waste Authority');

-- --------------------------------------------------------

--
-- Table structure for table `Material_Recovery`
--

CREATE TABLE `Material_Recovery` (
  `recovery_id` int(11) NOT NULL,
  `assignment_id` int(11) DEFAULT NULL,
  `device_id` int(11) DEFAULT NULL,
  `recycle_id` int(11) DEFAULT NULL,
  `material_name` varchar(100) DEFAULT NULL,
  `quantity_recovered` decimal(10,2) DEFAULT NULL,
  `market_value_pkr` decimal(10,2) DEFAULT NULL,
  `recovery_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `Material_Recovery`
--

INSERT INTO `Material_Recovery` (`recovery_id`, `assignment_id`, `device_id`, `recycle_id`, `material_name`, `quantity_recovered`, `market_value_pkr`, `recovery_date`) VALUES
(1, 1, 1, 1, 'Copper', 2.50, 5000.00, '2026-07-27'),
(2, 2, 2, 2, 'Lithium', 0.80, 2500.00, '2026-07-28'),
(3, 3, 3, 3, 'Plastic', 4.00, 1200.00, '2026-07-29');

-- --------------------------------------------------------

--
-- Table structure for table `Sorting_Assignment`
--

CREATE TABLE `Sorting_Assignment` (
  `assignment_id` int(11) NOT NULL,
  `center_id` int(11) DEFAULT NULL,
  `device_id` int(11) DEFAULT NULL,
  `recycle_id` int(11) DEFAULT NULL,
  `assigned_date` date DEFAULT NULL,
  `outcome` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `Sorting_Assignment`
--

INSERT INTO `Sorting_Assignment` (`assignment_id`, `center_id`, `device_id`, `recycle_id`, `assigned_date`, `outcome`) VALUES
(1, 1, 1, 1, '2026-07-26', 'Ready for Recycling'),
(2, 2, 2, 2, '2026-07-27', 'Battery Removed'),
(3, 1, 3, 3, '2026-07-28', 'Plastic Separated'),
(4, 1, 4, 4, '2026-07-29', 'Metal Recovery'),
(5, 2, 5, 5, '2026-07-30', 'Completed');

-- --------------------------------------------------------

--
-- Table structure for table `Sorting_Center`
--

CREATE TABLE `Sorting_Center` (
  `center_id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `location` varchar(150) DEFAULT NULL,
  `specialization` varchar(150) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `Sorting_Center`
--

INSERT INTO `Sorting_Center` (`center_id`, `name`, `location`, `specialization`) VALUES
(1, 'Karachi Sorting Hub', 'Karachi', 'Mixed E-Waste'),
(2, 'Lahore Recycling Hub', 'Lahore', 'Electronics');

-- --------------------------------------------------------

--
-- Table structure for table `Submission`
--

CREATE TABLE `Submission` (
  `submission_id` int(11) NOT NULL,
  `consumer_id` int(11) DEFAULT NULL,
  `device_id` int(11) DEFAULT NULL,
  `point_id` int(11) DEFAULT NULL,
  `submission_date` date DEFAULT NULL,
  `condition` varchar(100) DEFAULT NULL,
  `pickup_address` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `Submission`
--

INSERT INTO `Submission` (`submission_id`, `consumer_id`, `device_id`, `point_id`, `submission_date`, `condition`, `pickup_address`) VALUES
(1, 1, 1, 1, '2026-08-01', 'Damaged', ''),
(2, 1, 1, 1, '2026-07-25', 'Working', 'Clifton Block 5'),
(3, 2, 2, 2, '2026-07-26', 'Damaged', 'Gulberg III'),
(4, 3, 3, 3, '2026-07-27', 'Non-working', 'Blue Area'),
(5, 4, 4, 1, '2026-07-28', 'Working', 'DHA Phase 6'),
(6, 5, 5, 2, '2026-07-29', 'Damaged', 'Johar Town');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `Batch_Transfer`
--
ALTER TABLE `Batch_Transfer`
  ADD PRIMARY KEY (`batch_id`);

--
-- Indexes for table `Carbon_Credit_Log`
--
ALTER TABLE `Carbon_Credit_Log`
  ADD PRIMARY KEY (`credit_id`);

--
-- Indexes for table `Collection_Point`
--
ALTER TABLE `Collection_Point`
  ADD PRIMARY KEY (`point_id`);

--
-- Indexes for table `Customer`
--
ALTER TABLE `Customer`
  ADD PRIMARY KEY (`consumer_id`);

--
-- Indexes for table `Device`
--
ALTER TABLE `Device`
  ADD PRIMARY KEY (`device_id`);

--
-- Indexes for table `Hazardous_Disposal`
--
ALTER TABLE `Hazardous_Disposal`
  ADD PRIMARY KEY (`disposal_id`);

--
-- Indexes for table `Material_Recovery`
--
ALTER TABLE `Material_Recovery`
  ADD PRIMARY KEY (`recovery_id`);

--
-- Indexes for table `Sorting_Assignment`
--
ALTER TABLE `Sorting_Assignment`
  ADD PRIMARY KEY (`assignment_id`);

--
-- Indexes for table `Sorting_Center`
--
ALTER TABLE `Sorting_Center`
  ADD PRIMARY KEY (`center_id`);

--
-- Indexes for table `Submission`
--
ALTER TABLE `Submission`
  ADD PRIMARY KEY (`submission_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `Batch_Transfer`
--
ALTER TABLE `Batch_Transfer`
  MODIFY `batch_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `Carbon_Credit_Log`
--
ALTER TABLE `Carbon_Credit_Log`
  MODIFY `credit_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `Collection_Point`
--
ALTER TABLE `Collection_Point`
  MODIFY `point_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `Customer`
--
ALTER TABLE `Customer`
  MODIFY `consumer_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `Device`
--
ALTER TABLE `Device`
  MODIFY `device_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `Hazardous_Disposal`
--
ALTER TABLE `Hazardous_Disposal`
  MODIFY `disposal_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `Material_Recovery`
--
ALTER TABLE `Material_Recovery`
  MODIFY `recovery_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `Sorting_Assignment`
--
ALTER TABLE `Sorting_Assignment`
  MODIFY `assignment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `Sorting_Center`
--
ALTER TABLE `Sorting_Center`
  MODIFY `center_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `Submission`
--
ALTER TABLE `Submission`
  MODIFY `submission_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
