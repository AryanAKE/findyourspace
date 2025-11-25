-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Apr 03, 2025 at 01:50 AM
-- Server version: 8.2.0
-- PHP Version: 8.2.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `findyourspace`
--

-- --------------------------------------------------------

--
-- Table structure for table `addowner`
--

DROP TABLE IF EXISTS `addowner`;
CREATE TABLE IF NOT EXISTS `addowner` (
  `id` int NOT NULL AUTO_INCREMENT,
  `pid` varchar(100) NOT NULL,
  `ptype` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `fname` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `phone` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `addowner`
--

INSERT INTO `addowner` (`id`, `pid`, `ptype`, `fname`, `phone`, `email`, `password`) VALUES
(9, 'Property/738', 'Hostel', 'Aman Rajbonshi', '6900846822', 'badalrajbanshi@gmail.com', '123'),
(3, 'Property/733', 'Rent', 'Harjinder Singh', '07002345114', 'h@gmail.com', '111'),
(4, 'Property/311', 'Rent', 'Abhishek Kumar Singh', '789456236547', 'abhishek@gmail.com', '1236'),
(8, 'Property/171', 'Rent', 'Pratham Debnath', '7894561235', 'pratham@gmail.com', '12'),
(17, 'Property/471', 'Rent', 'Dipankar', '789456123', 'd@gamil.com', '123'),
(18, 'Property/133', 'Rent', 'HARSHITA NATH', '7099651207', 'hn@gmail.com', '1234');

-- --------------------------------------------------------

--
-- Table structure for table `addroom`
--

DROP TABLE IF EXISTS `addroom`;
CREATE TABLE IF NOT EXISTS `addroom` (
  `id` int NOT NULL AUTO_INCREMENT,
  `pid` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `state` varchar(100) NOT NULL,
  `district` varchar(100) NOT NULL,
  `city` varchar(100) NOT NULL,
  `pin_code` int NOT NULL,
  `landmark` varchar(250) NOT NULL,
  `faddress` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `pname` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `gender` varchar(50) NOT NULL,
  `htype` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `troom` int NOT NULL,
  `aroom` int NOT NULL,
  `oroom` int NOT NULL,
  `ftype` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `amenities` varchar(250) NOT NULL,
  `mamount` int NOT NULL,
  `samount` int NOT NULL,
  `abills` int NOT NULL,
  `latitude` varchar(1000) NOT NULL,
  `longitude` varchar(1000) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `property_id_fk` (`pid`)
) ENGINE=MyISAM AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `addroom`
--

INSERT INTO `addroom` (`id`, `pid`, `state`, `district`, `city`, `pin_code`, `landmark`, `faddress`, `pname`, `gender`, `htype`, `troom`, `aroom`, `oroom`, `ftype`, `amenities`, `mamount`, `samount`, `abills`, `latitude`, `longitude`) VALUES
(4, 'Property/733', 'Assam', 'Dibrugarh', 'Dibrugarh', 786001, 'Podum Nagar By-Lane 2', 'opposite public high school', 'Singh rent house', 'Male', 'Attached Room', 12, 12, 1, 'Unfurnished', 'Geyser, Bed, Cupboard, AC, Gas Pipeline, Power Backup, Pet Allowed', 7000, 20000, 5000, '', ''),
(5, 'Property/311', 'Assam', 'DIBRUGARH', 'DIBRUGARH', 786614, 'Dhsk College', 'JOYPUR TANTI PATHER, DIBRUGARH\r\nJOYPUR, DIBRUGARH', 'Abhishek Khan pg', 'Co-living', 'Independent House', 16, 5, 2, 'Fully Furnished', 'Geyser,Bed,Water Purifier,Cupboard,Dining Table,AC,Fridge,Gas Pipeline,Power Backup,Pet Allowed', 6000, 6000, 6000, '', ''),
(9, 'Property/738', 'Assam', 'DIBRUGARH', 'DIBRUGARH', 786614, 'hariya maandir', 'Basbari, amlaputty', 'Badal rental house', 'Female', 'Independent House', 20, 5, 2, 'Fully Furnished', 'Geyser,Bed,Water Purifier,Cupboard,Dining Table,AC,Fridge,Gas Pipeline,Power Backup,Pet Allowed', 20000, 2000, 5000, '', ''),
(8, 'Property/171', 'Assam', 'TINSUKIA', 'Margerita', 786181, 'Near Block Tinali', 'Near Block tiniali, Margerita, Assam, 786181', 'Pratham pg', 'Female', 'Attached Room', 15, 10, 5, 'Unfurnished', 'Geyser,Bed', 5000, 2000, 500, '', ''),
(17, 'Property/133', 'ASSAM', 'SIBSAGAR', 'SIBSAGAR', 785640, 'SAMPREETI HOSPITAL', 'KANAK NAGAR\r\n', 'NATH RENT HOUSE', 'Co-living', 'Apartment', 10, 6, 2, 'Fully Furnished', 'Geyser,Bed,Water Purifier,Dining Table,AC,Fridge,Gas Pipeline', 6000, 3000, 1200, '', ''),
(16, 'Property/471', 'Assam', 'DIBRUGARH', 'Naharkatia', 786610, 'Podum nagar', 'Teenali T.E.\r\n265', 'D pg', 'Male', 'Independent Floor', 10, 5, 2, 'Unfurnished', 'Cupboard,Dining Table,AC,Gas Pipeline', 6000, 2000, 500, '', '');

-- --------------------------------------------------------

--
-- Table structure for table `booking`
--

DROP TABLE IF EXISTS `booking`;
CREATE TABLE IF NOT EXISTS `booking` (
  `bid` int NOT NULL AUTO_INCREMENT,
  `pid` varchar(100) NOT NULL,
  `username` varchar(100) NOT NULL,
  `joindate` varchar(100) NOT NULL,
  `duration` varchar(100) NOT NULL,
  `ucomment` varchar(1000) NOT NULL,
  `status` varchar(100) NOT NULL,
  PRIMARY KEY (`bid`)
) ENGINE=MyISAM AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `booking`
--

INSERT INTO `booking` (`bid`, `pid`, `username`, `joindate`, `duration`, `ucomment`, `status`) VALUES
(12, 'Property/733', 'Aryan Kumar Ekka', '2025-04-03', '12', 'kjkhj', 'Approved'),
(13, 'Property/133', 'Aman Rajbonshi', '2025-04-15', '12', 'hello', 'Approved'),
(11, 'Property/733', 'user', '2025-04-03', '12', 'kkk', 'Approved');

-- --------------------------------------------------------

--
-- Table structure for table `mainuser`
--

DROP TABLE IF EXISTS `mainuser`;
CREATE TABLE IF NOT EXISTS `mainuser` (
  `userid` int NOT NULL AUTO_INCREMENT,
  `username` varchar(250) NOT NULL,
  `useremail` varchar(100) NOT NULL,
  `userphone` varchar(50) NOT NULL,
  `userpassword` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `date_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`userid`)
) ENGINE=MyISAM AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `mainuser`
--

INSERT INTO `mainuser` (`userid`, `username`, `useremail`, `userphone`, `userpassword`, `date_time`) VALUES
(1, 'Aryan Kumar Ekka', 'aryankumarekka@gmail.com', '9365056857', '123', '2024-07-14 16:09:52'),
(2, 'Aman Rajbonshi', 'aman@gmail.com', '1236547893', '1234', '2024-07-14 20:00:42'),
(3, 'Rohit Ekka', 'rohit@gmail.com', '9957058389', '12345', '2024-07-14 20:02:21'),
(5, 'Abhishek Kumar Singh', 'abhishek@gmail.com', '9958757468', '12345', '2024-07-14 20:41:26'),
(6, 'user', 'user@gmail.com', '7894561234', '111', '2025-03-26 13:31:16'),
(7, 'Sudarshana Sharma', 's123@gmail.com', '7099311104', '444', '2025-03-31 07:16:55');

-- --------------------------------------------------------

--
-- Table structure for table `photo`
--

DROP TABLE IF EXISTS `photo`;
CREATE TABLE IF NOT EXISTS `photo` (
  `id` int NOT NULL AUTO_INCREMENT,
  `pid` varchar(100) NOT NULL,
  `photo1` varchar(1000) NOT NULL,
  `photo2` varchar(1000) NOT NULL,
  `photo3` varchar(1000) NOT NULL,
  `photo4` varchar(1000) NOT NULL,
  `photo5` varchar(1000) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `photo`
--

INSERT INTO `photo` (`id`, `pid`, `photo1`, `photo2`, `photo3`, `photo4`, `photo5`) VALUES
(15, 'Property/133', 'Wa7pQTmRYg.jpg', 'BrAZSdVSnD.jpg', 'zCS4qKksTN.jpg', 'POhLba3Jl9.jpg', 'Qmftfn6hTH.jpg'),
(4, 'Property/733', 'Wzcz9PD2yD.jpg', 'P8xcQK8258.jpg', 't0uvj47zVj.jpg', 'MvU5e1RhrV.jpg', 'F7wJ8PKwWc.jpg'),
(5, 'Property/311', 'eXT1jaBiVx.jpg', '9ZbRbREjli.jpg', 'ELdeRp5fKP.jpg', 'xeLHpU33x3.jpg', 'DeUWaILcBb.jpg'),
(8, 'Property/738', '2TsId93CpR.jpg', '39wJjXpNFN.jpg', 'V6h8AedUt9.jpg', 'Muro1XqSys.jpg', 'AD4x08a8PS.jpg'),
(7, 'Property/171', 'EXIXpYUXj4.jpg', 'r87BpVqNXO.jpg', '0OPrss6qup.jpg', 'gMN4SoETLE.jpg', 'XWPlNQB8K8.jpg'),
(14, 'Property/471', 'myr9jPAsHb.jpg', 'e4vAjXGU8G.jpg', 'VLyXdDk1xE.jpg', 'nPxl63wY1Y.jpg', 'rWRVKKn9nE.jpg'),
(13, 'Property/894', 'MLlNip7tsH.jpg', 'a2JlhCGt9n.jpg', 'n1cCCFZCjl.jpg', 'oCMbCw8IVc.jpg', 'yH2oOohAfx.jpg'),
(12, 'Property/586', 'legsZVAqeA.jpg', 'oUS0Bvk8zi.jpg', '36RbZSWhHX.jpg', 'iP3Rspj78K.jpg', '2zizwPYZt8.jpg');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
