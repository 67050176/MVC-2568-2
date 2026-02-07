-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 07, 2026 at 08:19 AM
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
-- Database: `rumor_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `reports`
--

CREATE TABLE `reports` (
  `report_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `rumour_id` char(8) DEFAULT NULL,
  `reported_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `report_type` enum('distort','provoking','hoax') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reports`
--

INSERT INTO `reports` (`report_id`, `user_id`, `rumour_id`, `reported_at`, `report_type`) VALUES
(1, 9, '12345678', '2026-02-07 04:35:06', 'distort'),
(2, 1, '12345678', '2026-02-07 04:37:11', 'distort'),
(3, 2, '12345678', '2026-02-07 04:37:32', 'hoax'),
(4, 3, '12345678', '2026-02-07 04:38:03', 'hoax'),
(5, 4, '12345678', '2026-02-07 04:38:20', 'hoax'),
(6, 5, '12345678', '2026-02-07 04:38:36', 'hoax'),
(7, 6, '12345678', '2026-02-07 04:38:50', 'distort'),
(8, 7, '12345678', '2026-02-07 04:39:17', 'hoax'),
(9, 8, '44556677', '2026-02-07 04:47:32', 'provoking'),
(11, 8, '33445566', '2026-02-07 04:55:12', 'distort'),
(12, 4, '44556677', '2026-02-07 04:55:44', 'distort'),
(13, 3, '44556677', '2026-02-07 05:15:47', 'hoax'),
(14, 5, '44556677', '2026-02-07 05:16:01', 'hoax'),
(15, 8, '12345678', '2026-02-07 05:49:45', 'distort'),
(16, 8, '88990011', '2026-02-07 05:51:37', 'distort'),
(17, 4, '88990011', '2026-02-07 05:51:55', 'distort'),
(18, 10, '55667788', '2026-02-07 06:12:41', 'distort'),
(19, 5, '88990011', '2026-02-07 06:19:35', 'distort'),
(20, 5, '33445566', '2026-02-07 06:19:42', 'provoking'),
(21, 3, '22334455', '2026-02-07 06:39:48', 'provoking');

-- --------------------------------------------------------

--
-- Table structure for table `rumours`
--

CREATE TABLE `rumours` (
  `id` char(8) NOT NULL,
  `topic` varchar(255) NOT NULL,
  `content` text DEFAULT NULL,
  `source` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `credibility_score` int(11) DEFAULT 0,
  `status` enum('normal','panic','verified - true','verified - fake') DEFAULT 'normal'
) ;

--
-- Dumping data for table `rumours`
--

INSERT INTO `rumours` (`id`, `topic`, `content`, `source`, `created_at`, `credibility_score`, `status`) VALUES
('12345678', 'Aliens landed in Bangkok', 'พบวัตถุประหลาดคล้ายยานอวกาศร่อนลงจอดกลางสวนสาธารณะในกรุงเทพฯ สร้างความตื่นตระหนกให้กับประชาชนที่มาออกกำลังกายในช่วงเช้ามืด', 'Twitter', '2026-02-07 04:14:41', 100, 'verified - true'),
('22334455', 'Free electricity for everyone', 'มีข่าวลือสะพัดในสื่อสังคมออนไลน์ว่ารัฐบาลเตรียมประกาศนโยบายช่วยเหลืองบประมาณด้านพลังงาน โดยจะให้ใช้ไฟฟ้าฟรีทุกครัวเรือนเป็นเวลา 3 เดือน', 'Facebook', '2026-02-07 04:14:41', 5, 'panic'),
('33445566', 'New virus outbreak', 'ศูนย์เฝ้าระวังระบุพบเชื้อไวรัสสายพันธุ์ใหม่ที่แพร่กระจายได้รวดเร็วผ่านทางอากาศ ขอให้ประชาชนสวมหน้ากากอนามัยและหลีกเลี่ยงที่ชุมชน', 'WhatsApp', '2026-02-07 04:14:41', 15, 'panic'),
('44556677', 'School holiday extended', 'กระทรวงศึกษาธิการพิจารณาขยายวันหยุดยาวในช่วงเทศกาลเพิ่มเติม เพื่อกระตุ้นการท่องเที่ยวภายในประเทศและให้เจ้าหน้าที่ได้พักผ่อน', 'Line', '2026-02-07 04:14:41', 70, 'normal'),
('55667788', 'Gold price drops 50%', 'ตลาดทองคำโลกผันผวนหนัก ส่งผลให้ราคาทองคำในประเทศดิ่งลงกว่า 50% นักลงทุนแห่ซื้อเก็บเก็งกำไรจนร้านทองหลายแห่งต้องปิดชั่วคราว', 'Webboard', '2026-02-07 04:14:41', 35, 'normal'),
('66778899', 'Traffic hack in Silom', 'กลุ่มแฮกเกอร์นิรนามอ้างว่าสามารถเจาะระบบสัญญาณไฟจราจรทั่วเขตสีลม ทำให้การจราจรเป็นอัมพาตเพื่อเรียกร้องความสนใจด้านไซเบอร์', 'TikTok', '2026-02-07 04:14:41', 60, 'normal'),
('77889900', 'Water supply shortage', 'ประกาศเตือนภัยแล้งรุนแรงส่งผลให้ระดับน้ำในเขื่อนหลักลดต่ำลงอย่างวิกฤต อาจมีการตัดการจ่ายน้ำประปาในบางพื้นที่ของกรุงเทพฯ และปริมณฑล', 'Official News', '2026-02-07 04:14:41', 90, 'normal'),
('88990011', 'Internet shutdown tomorrow', 'กลุ่มผู้ไม่หวังดีปล่อยข่าวลือเรื่องการปิดปรับปรุงระบบอินเทอร์เน็ตทั่วประเทศขนานใหญ่ในวันพรุ่งนี้ ซึ่งอาจส่งผลกระทบต่อธุรกรรมออนไลน์ทั้งหมด', 'Telegram', '2026-02-07 04:14:41', 0, 'verified - fake');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `role` enum('user','admin') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `name`, `role`) VALUES
(1, 'Somchai', 'user'),
(2, 'Ratree', 'user'),
(3, 'John Doe', 'user'),
(4, 'Jane Smith', 'user'),
(5, 'Alice', 'user'),
(6, 'Bob', 'user'),
(7, 'Charlie', 'user'),
(8, 'David', 'user'),
(9, 'Admin_01', 'admin'),
(10, 'Admin_02', 'admin');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `reports`
--
ALTER TABLE `reports`
  ADD PRIMARY KEY (`report_id`),
  ADD UNIQUE KEY `user_id` (`user_id`,`rumour_id`),
  ADD KEY `rumour_id` (`rumour_id`);

--
-- Indexes for table `rumours`
--
ALTER TABLE `rumours`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `reports`
--
ALTER TABLE `reports`
  MODIFY `report_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `reports`
--
ALTER TABLE `reports`
  ADD CONSTRAINT `reports_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `reports_ibfk_2` FOREIGN KEY (`rumour_id`) REFERENCES `rumours` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
