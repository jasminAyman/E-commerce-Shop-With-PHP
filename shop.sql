-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 02, 2026 at 09:35 PM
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
-- Database: `shop`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `ID` int(11) NOT NULL,
  `Name` varchar(255) NOT NULL,
  `Description` text NOT NULL,
  `parent` int(11) NOT NULL,
  `Ordering` int(11) DEFAULT NULL,
  `Visibility` tinyint(1) NOT NULL DEFAULT 0,
  `Allow_Comment` tinyint(1) NOT NULL DEFAULT 0,
  `Allow_Ads` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`ID`, `Name`, `Description`, `parent`, `Ordering`, `Visibility`, `Allow_Comment`, `Allow_Ads`) VALUES
(1, 'Hand Made', 'Hand Made Item', 0, 1, 1, 1, 1),
(2, 'Cell Phones', 'Cell Phones Item', 0, 2, 0, 0, 0),
(3, 'Computers', 'Computers Item', 0, 3, 0, 0, 1),
(4, 'Clothing', 'Clothing and Fashion', 0, 4, 0, 0, 0),
(6, 'Tools', 'Home Tools', 0, 5, 0, 0, 0),
(7, 'Samsung', 'Samsung Phones', 2, 1, 0, 0, 0),
(9, 'Bracelet', 'Bracelet Hand Made', 1, 6, 0, 0, 0),
(10, 'Games', 'Hand Made Games', 6, 6, 0, 0, 0);

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `C_ID` int(11) NOT NULL,
  `comment` text NOT NULL,
  `status` tinyint(1) NOT NULL,
  `comment_date` date NOT NULL DEFAULT current_timestamp(),
  `item_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `comments`
--

INSERT INTO `comments` (`C_ID`, `comment`, `status`, `comment_date`, `item_id`, `user_id`) VALUES
(1, 'Thanks Good this is very good item.    ', 1, '2026-01-06', 3, 14),
(2, 'Thanks Million', 1, '2026-01-06', 2, 3),
(5, 'Nice Item', 0, '2026-01-13', 1, 4),
(6, 'This is Very Good Mouse', 0, '2026-02-20', 5, 14),
(7, 'comment', 0, '2026-02-23', 5, 14),
(8, 'comment', 0, '2026-02-23', 5, 14),
(9, 'Very Cool', 1, '2026-02-23', 5, 14),
(12, 'Very Nice This is Second Comment', 1, '2026-02-23', 5, 14);

-- --------------------------------------------------------

--
-- Table structure for table `items`
--

CREATE TABLE `items` (
  `Item_ID` int(11) NOT NULL,
  `Name` varchar(255) NOT NULL,
  `Description` text NOT NULL,
  `Price` varchar(255) NOT NULL,
  `Add_Date` date NOT NULL DEFAULT current_timestamp(),
  `Country_Made` varchar(255) NOT NULL,
  `Image` varchar(255) NOT NULL,
  `Status` varchar(255) NOT NULL,
  `Rating` smallint(6) NOT NULL,
  `Approve` tinyint(1) NOT NULL DEFAULT 0,
  `Cat_ID` int(11) NOT NULL,
  `User_ID` int(11) NOT NULL,
  `tags` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `items`
--

INSERT INTO `items` (`Item_ID`, `Name`, `Description`, `Price`, `Add_Date`, `Country_Made`, `Image`, `Status`, `Rating`, `Approve`, `Cat_ID`, `User_ID`, `tags`) VALUES
(1, 'iphone 17 Pro Max', 'Apple iphone 17 Pro Max', '$150', '2026-01-04', 'Japan', '', '2', 0, 1, 2, 3, ''),
(2, 'Yeti Blue Mic', 'Very Good Microphone', '$200', '2026-01-04', 'USA', '', '1', 0, 1, 3, 2, ''),
(3, 'Speakers', 'Very Good Speakers', '$210', '2026-01-04', 'Europe', '', '1', 0, 1, 3, 10, ''),
(5, 'Magic Mouse', 'Apple Magic Mouse', '$150', '2026-01-13', 'China', '', '2', 0, 1, 3, 14, ''),
(6, 'Game', 'Test Game for Item', '$120', '2026-02-17', 'USA', '', '2', 0, 1, 3, 15, ''),
(7, 'Handmade Jewelry', 'Decoration for item', '$300', '2026-03-04', 'USA', '', '2', 0, 1, 1, 14, ''),
(8, 'T-shirt', 'Amazing Tshirt', '$400', '2026-03-29', 'Saudi Arabia', '', '1', 0, 1, 4, 14, 'Discount'),
(9, 'Wooden Games', 'A Good Wooden Game', '$200', '2026-04-02', 'Egypt', '', '1', 0, 1, 1, 3, 'Hand, Discount, Gurantee'),
(10, 'Diablo |||', 'Good Playstation4  Game', '$300', '2026-04-05', 'USA', '', '1', 0, 1, 10, 14, 'RPG, Online, Game'),
(11, 'Ys Oath In Felghana', 'A Good Ps Game', '$100', '2026-04-05', 'Japan', '', '1', 0, 1, 10, 14, 'Online, RPG, Game'),
(13, 'Cluc Diamond Fit Table Lamb', 'A Good Fit Table Lamb Black', '$320', '2026-04-05', 'Egypt', '', '1', 0, 1, 6, 14, 'Black, Discount');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `UserID` int(11) NOT NULL COMMENT 'to identify user',
  `Username` varchar(255) NOT NULL COMMENT 'Username to login',
  `Password` varchar(255) NOT NULL COMMENT 'Password to login',
  `Email` varchar(255) NOT NULL,
  `FullName` varchar(255) NOT NULL,
  `GroupID` int(11) DEFAULT 0 COMMENT 'Identify user group',
  `TrustStatus` int(11) NOT NULL DEFAULT 0 COMMENT 'Saller Rank',
  `RagStatus` int(11) NOT NULL DEFAULT 0 COMMENT 'User Approval',
  `Date` date NOT NULL DEFAULT current_timestamp(),
  `userImage` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`UserID`, `Username`, `Password`, `Email`, `FullName`, `GroupID`, `TrustStatus`, `RagStatus`, `Date`, `userImage`) VALUES
(1, 'yasmin', '601f1889667efaebb33b8c12572835da3f027f78', 'yasmin@gmail.com', 'Yasmin Ayman', 1, 0, 1, '2025-12-28', ''),
(2, 'Ahmed', '40bd001563085fc35165329ea1ff5c5ecbdbbeef', 'ahmed@gmail.com', 'Ahmed Saber', 0, 0, 1, '2025-12-25', ''),
(3, 'Abdallah', '7c4a8d09ca3762af61e59520943dc26494f8941b', 'abdallah@gmail.com', 'Abdallah Ayman', 0, 0, 1, '2025-12-25', ''),
(4, 'Mayoush', 'f7c3bc1d808e04732adf679965ccc34ca7ae3441', 'mai@gmail.com', 'Mayoush', 0, 0, 1, '2025-12-28', ''),
(10, 'Alii', '66f4a5fdce45bed1b1b99474956e530c4671c3a7', 'ali@gmail.com', 'Ali Ahmed', 0, 0, 1, '2025-12-29', ''),
(11, 'Mena', '40bd001563085fc35165329ea1ff5c5ecbdbbeef', 'mena@gmail.com', 'Mena Mohamed', 0, 0, 1, '2025-12-29', ''),
(12, 'Mona', '7c4a8d09ca3762af61e59520943dc26494f8941b', 'mona@gmail.com', 'Mona Ibrahim', 0, 0, 1, '2025-12-29', ''),
(14, 'Malek', '601f1889667efaebb33b8c12572835da3f027f78', 'malek@email.com', 'Malek', 0, 0, 1, '2026-02-16', ''),
(15, 'Omar', '601f1889667efaebb33b8c12572835da3f027f78', 'oo@11.com', 'Omar', 0, 0, 1, '2026-02-17', ''),
(16, 'Amira', '905d40592ba44c0d76a1d6be7363dc0f1e9d40c0', 'amira@gmail.com', 'Amira Mohamed', 0, 0, 1, '2026-04-18', '1015420_imagegirl.jpg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`ID`),
  ADD UNIQUE KEY `Name` (`Name`);

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`C_ID`),
  ADD KEY `items_comment` (`item_id`),
  ADD KEY `users_comment` (`user_id`);

--
-- Indexes for table `items`
--
ALTER TABLE `items`
  ADD PRIMARY KEY (`Item_ID`),
  ADD UNIQUE KEY `Name` (`Name`),
  ADD KEY `user_1` (`User_ID`),
  ADD KEY `cat_1` (`Cat_ID`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`UserID`),
  ADD UNIQUE KEY `Username` (`Username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `C_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `items`
--
ALTER TABLE `items`
  MODIFY `Item_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `UserID` int(11) NOT NULL AUTO_INCREMENT COMMENT 'to identify user', AUTO_INCREMENT=17;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `comments`
--
ALTER TABLE `comments`
  ADD CONSTRAINT `items_comment` FOREIGN KEY (`item_id`) REFERENCES `items` (`Item_ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `users_comment` FOREIGN KEY (`user_id`) REFERENCES `users` (`UserID`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `items`
--
ALTER TABLE `items`
  ADD CONSTRAINT `cat_1` FOREIGN KEY (`Cat_ID`) REFERENCES `categories` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `user_1` FOREIGN KEY (`User_ID`) REFERENCES `users` (`UserID`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
