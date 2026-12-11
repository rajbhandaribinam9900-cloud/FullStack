-- phpMyAdmin SQL Dump
-- version 5.2.3deb1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 11, 2026 at 07:52 AM
-- Server version: 11.8.6-MariaDB-5ubuntu0.1 from Ubuntu
-- PHP Version: 8.5.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `np03cs4a250133`
--

-- --------------------------------------------------------

--
-- Table structure for table `Course`
--

CREATE TABLE `Course` (
  `CourseID` int(11) NOT NULL,
  `CourseName` varchar(100) NOT NULL,
  `Description` varchar(255) NOT NULL,
  `ImageURL` varchar(500) NOT NULL,
  `ImageAlt` varchar(150) NOT NULL,
  `DurationWeeks` int(11) NOT NULL,
  `LevelID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Course`
--

INSERT INTO `Course` (`CourseID`, `CourseName`, `Description`, `ImageURL`, `ImageAlt`, `DurationWeeks`, `LevelID`) VALUES
(1, 'Full Stack Development', 'Learn Full Stack Development with the best Professors.', 'https://imgs.search.brave.com/wIZmNjrE9NUrJurjQjORyRosvH8d8qYxVG4qa4-3VRk/rs:fit:500:0:1:0/g:ce/aHR0cHM6Ly93d3cu/aW50dXouY29tL3dw/LWNvbnRlbnQvdXBs/b2Fkcy8yMDI2LzA1/L0J1aWxkaW5nLWJs/b2Nrcy1vZi1mdWxs/LXN0YWNrLWRldmVs/b3BtZW50LS0xMDI0/eDc2Ni53ZWJw', 'Full Stack Development illustration', 6, 1),
(2, 'Object Oriented Programming', 'Learn Object Oriented Programming with the best Professors.', 'https://imgs.search.brave.com/--NllNpYpyrNZuXixraAx7C9hQIFxvq80m4q1SBLLT4/rs:fit:500:0:1:0/g:ce/aHR0cHM6Ly9pLnBp/bmltZy5jb20vb3Jp/Z2luYWxzLzY5LzFm/LzY0LzY5MWY2NDdl/ZDU4MTVkNDFkMWIy/N2U5YTlhY2M2MGI0/LmpwZw', 'Object Oriented Programming diagram', 5, 1),
(3, 'Concepts and Technologies of AI', 'Learn Concepts and Technologies of AI with the best Professors.', 'https://imgs.search.brave.com/iYM4-2ALLhvZ7Boe4NTfPY6VRMFpnOQZZg96E0tk17M/rs:fit:500:0:1:0/g:ce/aHR0cHM6Ly93d3cu/dHV0b3JpYWxzcG9p/bnQuY29tL2FydGlm/aWNpYWxfaW50ZWxs/aWdlbmNlL2ltYWdl/cy9jb21wb25lbnRz/X29mX2FpLmpwZw', 'Concepts and Technologies of AI diagram', 8, 2);

-- --------------------------------------------------------

--
-- Table structure for table `CourseLevel`
--

CREATE TABLE `CourseLevel` (
  `LevelID` int(11) NOT NULL,
  `LevelName` varchar(50) NOT NULL,
  `LevelDescription` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `CourseLevel`
--

INSERT INTO `CourseLevel` (`LevelID`, `LevelName`, `LevelDescription`) VALUES
(1, 'Beginner', 'Foundation building courses.'),
(2, 'Intermediate', 'Courses focused on core programming.');

-- --------------------------------------------------------

--
-- Stand-in structure for view `course_resources`
-- (See below for the actual view)
--
CREATE TABLE `course_resources` (
`CourseName` varchar(100)
,`LevelName` varchar(50)
,`Title` varchar(150)
,`ResourceType` varchar(50)
);

-- --------------------------------------------------------

--
-- Table structure for table `Resource`
--

CREATE TABLE `Resource` (
  `ResourceID` int(11) NOT NULL,
  `Title` varchar(150) NOT NULL,
  `ResourceType` varchar(50) NOT NULL,
  `ResourceURL` varchar(500) NOT NULL,
  `CourseID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Resource`
--

INSERT INTO `Resource` (`ResourceID`, `Title`, `ResourceType`, `ResourceURL`, `CourseID`) VALUES
(1, 'MDN HTML Reference', 'Documentation', 'https://developer.mozilla.org/en-US/docs/Web/HTML', 1),
(2, 'CSS Tutorial - W3Schools', 'Guide', 'https://www.w3schools.com/css/', 1),
(3, 'Java OOP Concepts Guide', 'Notes', 'https://docs.oracle.com/javase/tutorial/java/concepts/', 2);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `Course`
--
ALTER TABLE `Course`
  ADD PRIMARY KEY (`CourseID`),
  ADD KEY `LevelID` (`LevelID`);

--
-- Indexes for table `CourseLevel`
--
ALTER TABLE `CourseLevel`
  ADD PRIMARY KEY (`LevelID`);

--
-- Indexes for table `Resource`
--
ALTER TABLE `Resource`
  ADD PRIMARY KEY (`ResourceID`),
  ADD KEY `CourseID` (`CourseID`);

-- --------------------------------------------------------

--
-- Structure for view `course_resources`
--
DROP TABLE IF EXISTS `course_resources`;

CREATE ALGORITHM=UNDEFINED DEFINER=`np03cs4a250133`@`localhost` SQL SECURITY DEFINER VIEW `course_resources`  AS SELECT `c`.`CourseName` AS `CourseName`, `l`.`LevelName` AS `LevelName`, `r`.`Title` AS `Title`, `r`.`ResourceType` AS `ResourceType` FROM ((`Course` `c` join `CourseLevel` `l` on(`c`.`LevelID` = `l`.`LevelID`)) left join `Resource` `r` on(`c`.`CourseID` = `r`.`CourseID`)) ;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `Course`
--
ALTER TABLE `Course`
  ADD CONSTRAINT `Course_ibfk_1` FOREIGN KEY (`LevelID`) REFERENCES `CourseLevel` (`LevelID`);

--
-- Constraints for table `Resource`
--
ALTER TABLE `Resource`
  ADD CONSTRAINT `Resource_ibfk_1` FOREIGN KEY (`CourseID`) REFERENCES `Course` (`CourseID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
