-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 19, 2025 at 02:30 PM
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
-- Database: `test2`
--

-- --------------------------------------------------------

--
-- Table structure for table `card_game`
--

CREATE TABLE `card_game` (
  `room_id` int(11) NOT NULL,
  `player1_name` text NOT NULL,
  `player2_name` text NOT NULL,
  `cards` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`cards`)),
  `revealed_cards` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL DEFAULT '[]',
  `player1_removed` text NOT NULL,
  `player2_removed` text NOT NULL,
  `player_turn` text NOT NULL DEFAULT 'player1',
  `card_indices` text NOT NULL,
  `player1score` int(11) NOT NULL DEFAULT 0,
  `player2score` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `card_game`
--

INSERT INTO `card_game` (`room_id`, `player1_name`, `player2_name`, `cards`, `revealed_cards`, `player1_removed`, `player2_removed`, `player_turn`, `card_indices`, `player1score`, `player2score`, `created_at`) VALUES
(1256439, 'Himank', '', '[\"diamonds\\/4.png\",\"clubs\\/Q.png\",\"clubs\\/J.png\",\"hearts\\/Q.png\",\"hearts\\/K.png\",\"clubs\\/5.png\",\"hearts\\/3.png\",\"clubs\\/6.png\",\"clubs\\/3.png\",\"hearts\\/2.png\",\"hearts\\/4.png\",\"diamonds\\/Q.png\",\"diamonds\\/K.png\",\"spades\\/10.png\",\"spades\\/5.png\",\"diamonds\\/8.png\",\"clubs\\/7.png\",\"spades\\/6.png\",\"hearts\\/7.png\",\"hearts\\/J.png\",\"hearts\\/8.png\",\"hearts\\/A.png\",\"diamonds\\/7.png\",\"spades\\/4.png\",\"spades\\/A.png\",\"clubs\\/9.png\",\"spades\\/2.png\",\"hearts\\/10.png\",\"diamonds\\/A.png\",\"spades\\/Q.png\",\"clubs\\/K.png\",\"hearts\\/6.png\",\"diamonds\\/5.png\",\"spades\\/K.png\",\"diamonds\\/9.png\",\"spades\\/9.png\",\"diamonds\\/3.png\",\"diamonds\\/J.png\",\"spades\\/7.png\",\"spades\\/8.png\",\"clubs\\/8.png\",\"spades\\/3.png\",\"hearts\\/9.png\",\"diamonds\\/6.png\",\"diamonds\\/10.png\",\"clubs\\/4.png\",\"clubs\\/A.png\",\"clubs\\/2.png\",\"clubs\\/10.png\",\"diamonds\\/2.png\",\"spades\\/J.png\",\"hearts\\/5.png\"]', '[\"\\/hearts\\/7.png\",\"\\/spades\\/Q.png\",\"\\/hearts\\/6.png\",\"\\/diamonds\\/5.png\",\"..\\/clubs\\/4.png\",\"..\\/clubs\\/A.png\",\"..\\/spades\\/K.png\",\"..\\/hearts\\/8.png\",\"..\\/hearts\\/A.png\",\"..\\/diamonds\\/7.png\",\"..\\/clubs\\/2.png\",\"..\\/spades\\/9.png\",\"..\\/hearts\\/J.png\",\"..\\/spades\\/4.png\",\"..\\/spades\\/A.png\",\"..\\/clubs\\/10.png\",\"..\\/clubs\\/3.png\",\"..\\/clubs\\/5.png\",\"..\\/clubs\\/6.png\",\"..\\/diamonds\\/10.png\",\"..\\/diamonds\\/6.png\"]', '', '', 'player1', '{\"35\":\"9\",\"20\":\"8\",\"22\":\"7\",\"19\":\"J\",\"21\":\"A\",\"23\":\"4\",\"24\":\"A\",\"48\":\"10\",\"8\":\"3\",\"5\":\"5\",\"7\":\"6\",\"44\":\"10\",\"43\":\"6\"}', 0, 0, '2025-07-19 09:31:49'),
(1624397, 'Himank', 'sambhav', '[\"diamonds\\/J.png\",\"spades\\/6.png\",\"game\\/blank.png\",\"game\\/blank.png\",\"hearts\\/8.png\",\"game\\/blank.png\",\"game\\/blank.png\",\"game\\/blank.png\",\"clubs\\/7.png\",\"clubs\\/5.png\",\"game\\/blank.png\",\"clubs\\/6.png\",\"spades\\/7.png\",\"spades\\/2.png\",\"clubs\\/8.png\",\"hearts\\/4.png\",\"hearts\\/6.png\",\"clubs\\/10.png\",\"hearts\\/2.png\",\"game\\/blank.png\",\"game\\/blank.png\",\"game\\/blank.png\",\"clubs\\/4.png\",\"diamonds\\/5.png\",\"diamonds\\/7.png\",\"clubs\\/J.png\",\"diamonds\\/K.png\",\"clubs\\/2.png\",\"game\\/blank.png\",\"spades\\/J.png\",\"hearts\\/7.png\",\"game\\/blank.png\",\"game\\/blank.png\",\"game\\/blank.png\",\"game\\/blank.png\",\"game\\/blank.png\",\"hearts\\/9.png\",\"spades\\/9.png\",\"spades\\/10.png\",\"clubs\\/3.png\",\"diamonds\\/3.png\",\"spades\\/8.png\",\"diamonds\\/2.png\",\"game\\/blank.png\",\"game\\/blank.png\",\"game\\/blank.png\",\"diamonds\\/6.png\",\"hearts\\/3.png\",\"spades\\/3.png\",\"hearts\\/J.png\",\"diamonds\\/8.png\",\"spades\\/K.png\"]', '[\"..\\/hearts\\/7.png\",\"..\\/spades\\/Q.png\",\"..\\/hearts\\/2.png\",\"..\\/hearts\\/K.png\",\"..\\/hearts\\/6.png\",\"..\\/spades\\/5.png\",\"..\\/spades\\/4.png\",\"..\\/diamonds\\/A.png\",\"..\\/hearts\\/10.png\",\"..\\/clubs\\/Q.png\",\"..\\/spades\\/8.png\",\"..\\/diamonds\\/2.png\",\"..\\/hearts\\/A.png\",\"..\\/diamonds\\/4.png\",\"..\\/clubs\\/9.png\",\"..\\/diamonds\\/6.png\",\"..\\/spades\\/3.png\",\"..\\/hearts\\/Q.png\",\"..\\/hearts\\/5.png\",\"..\\/clubs\\/8.png\",\"..\\/clubs\\/5.png\",\"..\\/diamonds\\/10.png\",\"..\\/diamonds\\/9.png\",\"..\\/clubs\\/K.png\",\"..\\/diamonds\\/Q.png\",\"..\\/spades\\/A.png\",\"..\\/clubs\\/A.png\",\"..\\/spades\\/J.png\"]', '[\"\\/hearts\\/10.png\",\"\\/diamonds\\/10.png\",\"\\/clubs\\/9.png\",\"\\/diamonds\\/9.png\",\"\\/hearts\\/K.png\",\"\\/clubs\\/K.png\",\"\\/hearts\\/Q.png\",\"\\/diamonds\\/Q.png\",\"\\/hearts\\/A.png\",\"\\/spades\\/A.png\",\"\\/game\\/blank.png\",\"\\/clubs\\/A.png\"]', '[\"\\/spades\\/4.png\",\"\\/diamonds\\/4.png\",\"\\/spades\\/5.png\",\"\\/hearts\\/5.png\"]', 'player2', '{\"30\":\"7\",\"31\":null,\"18\":\"2\",\"32\":null,\"16\":\"6\",\"19\":null,\"3\":null,\"7\":null,\"2\":null,\"21\":\"Q\",\"41\":\"8\",\"42\":\"2\",\"28\":null,\"34\":null,\"46\":\"6\",\"48\":\"3\",\"35\":\"Q\",\"9\":\"5\",\"29\":\"J\"}', 5, 0, '2025-07-19 10:48:49'),
(9653742, 'Himank', 'sambhav', '[\"hearts\\/6.png\",\"diamonds\\/2.png\",\"spades\\/J.png\",\"clubs\\/7.png\",\"clubs\\/5.png\",\"hearts\\/5.png\",\"diamonds\\/7.png\",\"hearts\\/2.png\",\"..\\/blank.png\",\"..\\/blank.png\",\"clubs\\/J.png\",\"diamonds\\/6.png\",\"hearts\\/K.png\",\"diamonds\\/8.png\",\"hearts\\/10.png\",\"hearts\\/3.png\",\"clubs\\/2.png\",\"diamonds\\/A.png\",\"spades\\/5.png\",\"spades\\/4.png\",\"game\\/blank.png\",\"game\\/blank.png\",\"clubs\\/A.png\",\"hearts\\/Q.png\",\"diamonds\\/3.png\",\"diamonds\\/4.png\",\"diamonds\\/5.png\",\"diamonds\\/Q.png\",\"diamonds\\/J.png\",\"game\\/blank.png\",\"hearts\\/8.png\",\"diamonds\\/K.png\",\"clubs\\/6.png\",\"spades\\/10.png\",\"clubs\\/K.png\",\"spades\\/Q.png\",\"blank.png\",\"clubs\\/Q.png\",\"clubs\\/4.png\",\"spades\\/A.png\",\"hearts\\/A.png\",\"blank.png\",\"spades\\/6.png\",\"game\\/blank.png\",\"hearts\\/4.png\",\"spades\\/K.png\",\"spades\\/8.png\",\"spades\\/2.png\",\"spades\\/9.png\",\"hearts\\/9.png\",\"hearts\\/J.png\",\"clubs\\/8.png\"]', '[\"..\\/hearts\\/7.png\",\"..\\/spades\\/7.png\",\"..\\/spades\\/K.png\",\"..\\/diamonds\\/9.png\",\"..\\/spades\\/8.png\",\"..\\/diamonds\\/10.png\",\"..\\/clubs\\/10.png\",\"..\\/clubs\\/9.png\",\"..\\/spades\\/Q.png\",\"..\\/spades\\/3.png\",\"..\\/clubs\\/3.png\",\"..\\/clubs\\/6.png\"]', '', '[\"\\/hearts\\/7.png\",\"\\/spades\\/7.png\",\"\\/diamonds\\/10.png\",\"\\/clubs\\/10.png\",\"\\/diamonds\\/9.png\",\"\\/clubs\\/9.png\",\"\\/spades\\/3.png\",\"\\/clubs\\/3.png\"]', 'player1', '{\"20\":null,\"45\":\"K\",\"43\":null,\"46\":\"8\",\"29\":null,\"35\":\"Q\",\"36\":null,\"32\":\"6\"}', 0, 4, '2025-07-19 11:17:26');

-- --------------------------------------------------------

--
-- Table structure for table `card_game2`
--

CREATE TABLE `card_game2` (
  `room_id` varchar(11) NOT NULL,
  `cards` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
