-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 12, 2025 at 09:50 AM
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
-- Database: `db_valsyntrix`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_admin`
--

CREATE TABLE `tbl_admin` (
  `admin_id` int(11) NOT NULL,
  `admin_fullName` varchar(255) DEFAULT NULL,
  `admin_email` varchar(255) DEFAULT NULL,
  `admin_password` varchar(255) DEFAULT NULL,
  `admin_age` int(11) DEFAULT NULL,
  `admin_role` varchar(100) NOT NULL,
  `admin_status` tinyint(1) DEFAULT NULL,
  `admin_joinedDate` date DEFAULT NULL,
  `admin_lastActive` date DEFAULT NULL,
  `user_controlID` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_admin`
--

INSERT INTO `tbl_admin` (`admin_id`, `admin_fullName`, `admin_email`, `admin_password`, `admin_age`, `admin_role`, `admin_status`, `admin_joinedDate`, `admin_lastActive`, `user_controlID`) VALUES
(7, 'Trisha Mae Par', 'example@example.com', '$2y$10$7xnOSC1B4d1MB61sSHyO5.2ZcHt7PEGz3WV3veUD3ez3H65vlM6KS', 20, '', 1, '2025-11-10', '2025-11-10', NULL),
(8, 'shksjhdks', 'example@example.com', '$2y$10$x5gwR3/TM6aiwUf/Jvl97e04bfeRrrcxyr1OJ.sftHzQfIYavdyna', 20, '', 1, '2025-11-15', '2025-11-15', NULL),
(9, 'Trisha Mae Par', 'trisha@trisha.com', '$2y$10$9G5L8aDb.E7dYBTAQcV.tuaxD3YnvE9OKnltnx6bDrV/D4PYCn2gm', 20, '', 1, '2025-11-15', '2025-12-12', NULL),
(10, 'kdkdkdkd', 'popo@popo.com', '$2y$10$aFDqPs3yLSx36fbKeeY7IuxYOhjSsuG57xTKvXUSxv.ZqmuXIn6DC', 20, '', 1, '2025-11-16', '2025-11-16', NULL),
(11, 'lili', 'yes@yes.com', '$2y$10$bPnG.K4ojiMWWjz3EnSqm.gM4D2x4J18h2ajbHdu0J5gbHssXFjJu', 25, '', 1, '2025-11-21', '2025-12-03', NULL),
(12, 'mae', 'mae@mae.com', '$2y$10$cf6Lhyy3tIFXF5NqTYr9oe7H1vkn8phgjnDwpxDhGrLXHiQKwoAQ2', 20, '', 1, '2025-12-01', '2025-12-01', NULL),
(13, 'Trisha Mae Par', 'partrishamae@gmail.com', '$2y$10$b/PPMlUjTbUoQCW5aQjVkOcCkrpUo3Prc1fYz.SJn4FXuO5U.I2BO', 20, 'user', 1, '2025-12-01', '2025-12-01', NULL),
(14, 'trisha', 'email@email.com', '$2y$10$mZUJaYoJy7c5MYkiy6pOtem8CPzTZoqlRwY2/2HFZmkv2947t5bby', 20, 'user', 1, '2025-12-03', '2025-12-03', NULL),
(15, 'haedrian bernardino', 'haedrianbernardino4@gmail.com', '$2y$10$DVjGbgZPcP3usyj.bk5ajus//VSQE6bmfoj75AxG8Por3QrdvAhYW', 20, 'admin', 1, '2025-12-10', '2025-12-10', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_survey`
--

CREATE TABLE `tbl_survey` (
  `survey_id` int(11) NOT NULL,
  `survey_type` varchar(100) NOT NULL,
  `survey_question` varchar(255) DEFAULT NULL,
  `survey_options` varchar(250) NOT NULL,
  `question_category` varchar(5) NOT NULL DEFAULT 'CC',
  `survey_status` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_survey`
--

INSERT INTO `tbl_survey` (`survey_id`, `survey_type`, `survey_question`, `survey_options`, `question_category`, `survey_status`) VALUES
(74, 'CC1', 'Which of the following best describes your awareness of a CC?', 'I know what a CC is and I saw this office’s CC., I know what a CC is but I did NOT see this office’s CC., I learned of the CC only when I saw this office’s CC., I do not know what is and I did not see one in this office.', 'CC', 1),
(75, 'CC2', 'If aware of CC (answered 1-3 in CC1), would you say that the CC of this office was ...?', 'Easy to use., Somewhat easy to use., Difficult to use., Not visible at all., Not Applicable (N/A).', 'CC', 1),
(76, 'CC3', 'If aware of CC (answered codes 1-3 in CC1), how much did the CC helped you in your transaction?', 'Helped so much, Somewhat helped, Did not help, Not Applicable (N/A)', 'CC', 1),
(77, 'SQD0', 'I am satisfied with the service that I availed.', '', 'SQD', 1),
(78, 'SQD1', 'I spent a reasonable amount of time for my transaction.', '', 'SQD', 1),
(79, 'SQD2', 'The office followed the transaction\'s requirements and steps based on the information involved.', '', 'SQD', 1),
(80, 'SQD3', 'The steps (including payment) I needed to do for my transactions were easy and simple.', '', 'SQD', 1),
(81, 'SQD4', 'I easily found information about my transaction from the office or its website.', '', 'SQD', 1),
(82, 'SQD5', 'I paid a reasonable amount of fees for my transaction, (if services was free, mark the \'N/A\').', '', 'SQD', 1),
(83, 'SQD6', 'I feel the office was fair to everyone, or \"walang palakasan\", during my transaction.', '', 'SQD', 1),
(84, 'SQD7', 'I was treated courteously by the staff, and (if asked for help) the staff was helpful.', '', 'SQD', 1),
(85, 'SQD8', 'I got what I needed form the government office, or (if denied) denial of request was sufficiently explained to me.', '', 'SQD', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_survey_answer`
--

CREATE TABLE `tbl_survey_answer` (
  `answer_id` int(11) NOT NULL,
  `survey_id` int(11) NOT NULL,
  `control_no` varchar(50) NOT NULL,
  `answer_value` int(11) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_survey_answer`
--

INSERT INTO `tbl_survey_answer` (`answer_id`, `survey_id`, `control_no`, `answer_value`, `created_at`) VALUES
(427, 74, 'VAL-2025-000107', 3, '2025-12-10 16:30:25'),
(428, 75, 'VAL-2025-000107', 3, '2025-12-10 16:30:25'),
(429, 76, 'VAL-2025-000107', 3, '2025-12-10 16:30:25'),
(430, 83, 'VAL-2025-000107', 3, '2025-12-10 09:30:30'),
(431, 84, 'VAL-2025-000107', 3, '2025-12-10 09:30:30'),
(432, 85, 'VAL-2025-000107', 3, '2025-12-10 09:30:30'),
(433, 77, 'VAL-2025-000107', 3, '2025-12-10 09:30:30'),
(434, 78, 'VAL-2025-000107', 3, '2025-12-10 09:30:30'),
(435, 79, 'VAL-2025-000107', 3, '2025-12-10 09:30:30'),
(436, 80, 'VAL-2025-000107', 3, '2025-12-10 09:30:30'),
(437, 81, 'VAL-2025-000107', 3, '2025-12-10 09:30:30'),
(438, 82, 'VAL-2025-000107', 3, '2025-12-10 09:30:30'),
(439, 74, 'VAL-2025-000108', 4, '2025-12-10 16:39:31'),
(440, 75, 'VAL-2025-000108', 4, '2025-12-10 16:39:31'),
(441, 76, 'VAL-2025-000108', 4, '2025-12-10 16:39:31'),
(442, 83, 'VAL-2025-000108', 4, '2025-12-10 09:39:52'),
(443, 84, 'VAL-2025-000108', 4, '2025-12-10 09:39:52'),
(444, 85, 'VAL-2025-000108', 4, '2025-12-10 09:39:52'),
(445, 77, 'VAL-2025-000108', 4, '2025-12-10 09:39:52'),
(446, 78, 'VAL-2025-000108', 4, '2025-12-10 09:39:52'),
(447, 79, 'VAL-2025-000108', 4, '2025-12-10 09:39:52'),
(448, 80, 'VAL-2025-000108', 4, '2025-12-10 09:39:52'),
(449, 81, 'VAL-2025-000108', 4, '2025-12-10 09:39:52'),
(450, 82, 'VAL-2025-000108', 4, '2025-12-10 09:39:52'),
(451, 74, 'VAL-2025-000109', 4, '2025-12-10 16:58:33'),
(452, 75, 'VAL-2025-000109', 4, '2025-12-10 16:58:33'),
(453, 76, 'VAL-2025-000109', 4, '2025-12-10 16:58:33'),
(454, 105, 'VAL-2025-000109', 4, '2025-12-10 16:58:35'),
(455, 83, 'VAL-2025-000109', 3, '2025-12-10 09:58:38'),
(456, 84, 'VAL-2025-000109', 3, '2025-12-10 09:58:38'),
(457, 85, 'VAL-2025-000109', 3, '2025-12-10 09:58:38'),
(458, 77, 'VAL-2025-000109', 3, '2025-12-10 09:58:38'),
(459, 78, 'VAL-2025-000109', 3, '2025-12-10 09:58:38'),
(460, 79, 'VAL-2025-000109', 3, '2025-12-10 09:58:38'),
(461, 80, 'VAL-2025-000109', 3, '2025-12-10 09:58:38'),
(462, 81, 'VAL-2025-000109', 3, '2025-12-10 09:58:38'),
(463, 82, 'VAL-2025-000109', 3, '2025-12-10 09:58:38'),
(464, 74, 'VAL-2025-000110', 1, '2025-12-10 17:20:00'),
(465, 75, 'VAL-2025-000110', 1, '2025-12-10 17:20:00'),
(466, 76, 'VAL-2025-000110', 1, '2025-12-10 17:20:00'),
(467, 105, 'VAL-2025-000110', 1, '2025-12-10 17:20:03'),
(468, 83, 'VAL-2025-000110', 3, '2025-12-10 10:20:07'),
(469, 84, 'VAL-2025-000110', 3, '2025-12-10 10:20:07'),
(470, 85, 'VAL-2025-000110', 3, '2025-12-10 10:20:07'),
(471, 77, 'VAL-2025-000110', 3, '2025-12-10 10:20:07'),
(472, 78, 'VAL-2025-000110', 3, '2025-12-10 10:20:07'),
(473, 79, 'VAL-2025-000110', 3, '2025-12-10 10:20:07'),
(474, 80, 'VAL-2025-000110', 3, '2025-12-10 10:20:07'),
(475, 81, 'VAL-2025-000110', 3, '2025-12-10 10:20:07'),
(476, 82, 'VAL-2025-000110', 3, '2025-12-10 10:20:07'),
(477, 74, 'VAL-2025-000111', 1, '2025-12-12 14:59:21'),
(478, 75, 'VAL-2025-000111', 2, '2025-12-12 14:59:21'),
(479, 76, 'VAL-2025-000111', 1, '2025-12-12 14:59:21'),
(480, 74, 'VAL-2025-000111', 1, '2025-12-12 15:01:11'),
(481, 75, 'VAL-2025-000111', 2, '2025-12-12 15:01:11'),
(482, 76, 'VAL-2025-000111', 1, '2025-12-12 15:01:11'),
(483, 83, 'VAL-2025-000111', 3, '2025-12-12 08:01:44'),
(484, 84, 'VAL-2025-000111', 3, '2025-12-12 08:01:44'),
(485, 85, 'VAL-2025-000111', 3, '2025-12-12 08:01:44'),
(486, 77, 'VAL-2025-000111', 3, '2025-12-12 08:01:44'),
(487, 78, 'VAL-2025-000111', 3, '2025-12-12 08:01:44'),
(488, 79, 'VAL-2025-000111', 3, '2025-12-12 08:01:44'),
(489, 80, 'VAL-2025-000111', 3, '2025-12-12 08:01:44'),
(490, 81, 'VAL-2025-000111', 3, '2025-12-12 08:01:44'),
(491, 82, 'VAL-2025-000111', 3, '2025-12-12 08:01:44'),
(492, 74, 'VAL-2025-000111', 1, '2025-12-12 15:02:29'),
(493, 75, 'VAL-2025-000111', 2, '2025-12-12 15:02:29'),
(494, 76, 'VAL-2025-000111', 1, '2025-12-12 15:02:29'),
(495, 74, 'VAL-2025-000112', 1, '2025-12-12 15:12:06'),
(496, 75, 'VAL-2025-000112', 1, '2025-12-12 15:12:06'),
(497, 76, 'VAL-2025-000112', 1, '2025-12-12 15:12:06'),
(498, 74, 'VAL-2025-000112', 1, '2025-12-12 15:15:49'),
(499, 75, 'VAL-2025-000112', 1, '2025-12-12 15:15:49'),
(500, 76, 'VAL-2025-000112', 1, '2025-12-12 15:15:49'),
(501, 74, 'VAL-2025-000112', 1, '2025-12-12 15:16:38'),
(502, 75, 'VAL-2025-000112', 1, '2025-12-12 15:16:38'),
(503, 76, 'VAL-2025-000112', 1, '2025-12-12 15:16:38'),
(504, 83, 'VAL-2025-000112', 3, '2025-12-12 08:16:47'),
(505, 84, 'VAL-2025-000112', 3, '2025-12-12 08:16:47'),
(506, 85, 'VAL-2025-000112', 3, '2025-12-12 08:16:47'),
(507, 77, 'VAL-2025-000112', 3, '2025-12-12 08:16:47'),
(508, 78, 'VAL-2025-000112', 3, '2025-12-12 08:16:47'),
(509, 79, 'VAL-2025-000112', 3, '2025-12-12 08:16:47'),
(510, 80, 'VAL-2025-000112', 3, '2025-12-12 08:16:47'),
(511, 81, 'VAL-2025-000112', 3, '2025-12-12 08:16:47'),
(512, 82, 'VAL-2025-000112', 3, '2025-12-12 08:16:47'),
(513, 83, 'VAL-2025-000112', 3, '2025-12-12 08:18:05'),
(514, 84, 'VAL-2025-000112', 3, '2025-12-12 08:18:05'),
(515, 85, 'VAL-2025-000112', 3, '2025-12-12 08:18:05'),
(516, 77, 'VAL-2025-000112', 3, '2025-12-12 08:18:05'),
(517, 78, 'VAL-2025-000112', 3, '2025-12-12 08:18:05'),
(518, 79, 'VAL-2025-000112', 3, '2025-12-12 08:18:05'),
(519, 80, 'VAL-2025-000112', 3, '2025-12-12 08:18:05'),
(520, 81, 'VAL-2025-000112', 3, '2025-12-12 08:18:05'),
(521, 82, 'VAL-2025-000112', 3, '2025-12-12 08:18:05'),
(522, 83, 'VAL-2025-000112', 3, '2025-12-12 08:20:58'),
(523, 84, 'VAL-2025-000112', 3, '2025-12-12 08:20:58'),
(524, 85, 'VAL-2025-000112', 3, '2025-12-12 08:20:58'),
(525, 74, 'VAL-2025-000112', 1, '2025-12-12 15:21:05'),
(526, 75, 'VAL-2025-000112', 1, '2025-12-12 15:21:05'),
(527, 76, 'VAL-2025-000112', 1, '2025-12-12 15:21:05'),
(528, 83, 'VAL-2025-000112', 3, '2025-12-12 08:21:09'),
(529, 84, 'VAL-2025-000112', 3, '2025-12-12 08:21:09'),
(530, 85, 'VAL-2025-000112', 3, '2025-12-12 08:21:09'),
(531, 80, 'VAL-2025-000112', 3, '2025-12-12 08:21:09'),
(532, 81, 'VAL-2025-000112', 3, '2025-12-12 08:21:09'),
(533, 82, 'VAL-2025-000112', 3, '2025-12-12 08:21:09'),
(534, 77, 'VAL-2025-000112', 3, '2025-12-12 08:21:09'),
(535, 78, 'VAL-2025-000112', 3, '2025-12-12 08:21:09'),
(536, 79, 'VAL-2025-000112', 3, '2025-12-12 08:21:09'),
(537, 74, 'VAL-2025-000113', 2, '2025-12-12 15:57:59'),
(538, 75, 'VAL-2025-000113', 5, '2025-12-12 15:57:59'),
(539, 76, 'VAL-2025-000113', 1, '2025-12-12 15:57:59'),
(540, 74, 'VAL-2025-000113', 2, '2025-12-12 16:00:04'),
(541, 75, 'VAL-2025-000113', 5, '2025-12-12 16:00:04'),
(542, 76, 'VAL-2025-000113', 1, '2025-12-12 16:00:04'),
(543, 74, 'VAL-2025-000113', 2, '2025-12-12 16:00:55'),
(544, 75, 'VAL-2025-000113', 5, '2025-12-12 16:00:55'),
(545, 76, 'VAL-2025-000113', 1, '2025-12-12 16:00:55'),
(546, 74, 'VAL-2025-000113', 2, '2025-12-12 16:05:20'),
(547, 75, 'VAL-2025-000113', 5, '2025-12-12 16:05:20'),
(548, 76, 'VAL-2025-000113', 1, '2025-12-12 16:05:20'),
(549, 83, 'VAL-2025-000113', 3, '2025-12-12 09:05:25'),
(550, 84, 'VAL-2025-000113', 3, '2025-12-12 09:05:25'),
(551, 85, 'VAL-2025-000113', 3, '2025-12-12 09:05:25'),
(552, 77, 'VAL-2025-000113', 3, '2025-12-12 09:05:25'),
(553, 78, 'VAL-2025-000113', 3, '2025-12-12 09:05:25'),
(554, 79, 'VAL-2025-000113', 3, '2025-12-12 09:05:25'),
(555, 80, 'VAL-2025-000113', 3, '2025-12-12 09:05:25'),
(556, 81, 'VAL-2025-000113', 3, '2025-12-12 09:05:25'),
(557, 82, 'VAL-2025-000113', 3, '2025-12-12 09:05:25');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_user`
--

CREATE TABLE `tbl_user` (
  `user_id` int(11) NOT NULL,
  `user_controlID` varchar(20) DEFAULT NULL,
  `user_type` varchar(100) DEFAULT NULL,
  `user_sex` tinyint(1) DEFAULT NULL,
  `user_residency` varchar(100) DEFAULT NULL,
  `user_serviceAvail` text DEFAULT NULL,
  `user_date` timestamp NULL DEFAULT NULL,
  `user_age` int(11) DEFAULT NULL,
  `user_suggestion` text DEFAULT NULL,
  `user_email` varchar(255) DEFAULT NULL,
  `survey_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_user`
--

INSERT INTO `tbl_user` (`user_id`, `user_controlID`, `user_type`, `user_sex`, `user_residency`, `user_serviceAvail`, `user_date`, `user_age`, `user_suggestion`, `user_email`, `survey_id`) VALUES
(107, 'VAL-2025-000107', 'citizen', 0, 'Bisig', 'Building Permit', '2025-12-09 16:00:00', 18, 'bvbvb', 'partrishamae@gmail.com', NULL),
(108, 'VAL-2025-000108', 'government', 0, 'Bisig', 'Health Services', '2025-12-09 16:00:00', 18, 'asdasd', 'partrishamae@gmail.com', NULL),
(109, 'VAL-2025-000109', 'citizen', 0, 'Bisig', 'Building Permit', '2025-12-09 16:00:00', 18, 'asas', '', NULL),
(110, 'VAL-2025-000110', 'government', 0, 'Bignay', 'Building Permit', '2025-12-10 09:19:56', 18, 'asasa', 'partrishamae@gmail.com', NULL),
(111, 'VAL-2025-000111', 'citizen', 0, 'Bisig', 'Civil Registry Services', '2025-12-12 06:53:22', 18, NULL, NULL, NULL),
(112, 'VAL-2025-000112', 'citizen', 0, 'Bisig', 'Civil Registry Services', '2025-12-12 07:03:04', 18, 'asdasd', 'partrishamae@gmail.com', NULL),
(113, 'VAL-2025-000113', 'business', 0, 'Bignay', 'Community Tax Certificate (Cedula)', '2025-12-12 07:42:39', 18, NULL, NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_admin`
--
ALTER TABLE `tbl_admin`
  ADD PRIMARY KEY (`admin_id`),
  ADD KEY `fk_admin_user` (`user_controlID`);

--
-- Indexes for table `tbl_survey`
--
ALTER TABLE `tbl_survey`
  ADD PRIMARY KEY (`survey_id`);

--
-- Indexes for table `tbl_survey_answer`
--
ALTER TABLE `tbl_survey_answer`
  ADD PRIMARY KEY (`answer_id`);

--
-- Indexes for table `tbl_user`
--
ALTER TABLE `tbl_user`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `user_controlID` (`user_controlID`),
  ADD KEY `fk_user_survey` (`survey_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_admin`
--
ALTER TABLE `tbl_admin`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `tbl_survey`
--
ALTER TABLE `tbl_survey`
  MODIFY `survey_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=106;

--
-- AUTO_INCREMENT for table `tbl_survey_answer`
--
ALTER TABLE `tbl_survey_answer`
  MODIFY `answer_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=558;

--
-- AUTO_INCREMENT for table `tbl_user`
--
ALTER TABLE `tbl_user`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=114;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
