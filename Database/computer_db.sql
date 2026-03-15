-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 28, 2025 at 04:05 PM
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
-- Database: `computer_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `computer`
--

CREATE TABLE `computer` (
  `Computer_ID` int(11) NOT NULL,
  `Brand` varchar(20) NOT NULL,
  `Name` varchar(100) NOT NULL,
  `CPU` varchar(50) NOT NULL,
  `GPU` varchar(50) NOT NULL,
  `RAM` varchar(15) NOT NULL,
  `Storage` varchar(15) NOT NULL,
  `Price` double NOT NULL,
  `Type` varchar(15) NOT NULL,
  `Details` text NOT NULL,
  `Image` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `computer`
--

INSERT INTO `computer` (`Computer_ID`, `Brand`, `Name`, `CPU`, `GPU`, `RAM`, `Storage`, `Price`, `Type`, `Details`, `Image`) VALUES
(1, 'MSI', 'MSI Codex R2C Gaming Desktop', 'Intel Core i7-14700F', 'GeForce RTX 4060', '32GB', '2TB', 1699.99, 'Desktop', '<br><br>\r\n• MSI AI Ready Gaming Desktop\r\n<br><br>\r\n• Improved airflow design allowing the system to run at peak performance\r\n<br><br>\r\n• MSI\'s LED Button - Customize your desktop with 60 lighting effects. Press and Hold for Mystic Light software compatibility\r\n<br><br>\r\n• Easy to upgrade with standard MSI components and case\r\n<br><br>\r\n• Up to an MSI B760 Motherboard - A durable high-performance motherboard made for gaming\r\n<br><br>\r\n• Air RGB Cooling - Keeps system stable and running great during continuous gaming sessions\r\n<br><br>\r\n• Powerful Wi-Fi 7 for an ultra-fast wireless gaming experience\r\n<br><br>\r\n• Assembled in America - Assembled with standardized PC components for easy expandability', 'MSI1.jpg'),
(2, 'MSI', 'MSI Codex R2 Gaming Desktop', 'AMD Ryzen 7 8700F', 'GeForce RTX 4060', '16GB', '1TB', 1499.99, 'Desktop', '<br><br>\r\n• MSI AI Ready Gaming Desktop\r\n<br><br>\r\n• Improved airflow design allowing the system to run at peak performance\r\n<br><br>\r\n• MSI\'s LED Button - Customize your desktop with 60 lighting effects. Press and Hold for Mystic Light software compatibility\r\n<br><br>\r\n• Easy to upgrade with standard MSI components and case\r\n<br><br>\r\n• Up to an MSI B760 Motherboard - A durable high-performance motherboard made for gaming\r\n<br><br>\r\n• Air RGB Cooling - Keeps system stable and running great during continuous gaming sessions\r\n<br><br>\r\n• Powerful Wi-Fi 7 for an ultra-fast wireless gaming experience\r\n<br><br>\r\n• Assembled in America - Assembled with standardized PC components for easy expandability', 'MSI2.jpg'),
(3, 'MSI', 'MSI Aegis R2 Gaming Desktop', 'Intel Core i9-14900F', 'GeForce RTX 4070', '32GB', '2TB', 2299, 'Desktop', '<br><br>\r\n• Upgrade-Friendly Design - Standardized Components for easy maintenance\r\n<br><br>\r\n• MSI B670 Motherboard - A durable, high-performance motherboard made for gaming\r\n<br><br>\r\n• RGB Cooling - Keeps system stable and running great during long gaming sessions\r\n<br><br>\r\n• MSI\'s LED Button - Customize your desktop with a myriad of lighting effects. Press and Hold for Mystic Light software compatibility\r\n<br><br>\r\n• Powerful Wi-Fi 7 for unprecedented wireless network speeds and a stable gaming experience\r\n<br><br>\r\n• Supports the latest DDR5 memory\r\nPCIe Gen 5 bandwidth support, improved workloads, and render capabilities\r\n<br><br>\r\n• Enrich your experience with the included MSI Center software', 'MSI3.jpg'),
(4, 'Acer', 'Acer Nitro 60 Gaming Desktop', 'AMD Ryzen 7 7700', 'GeForce RTX 4060 Ti', '16GB', '1TB', 1799.99, 'Desktop', '<br><br>\r\n• Beyond Fast. NVIDIA GeForce RTX 4060 GPU is beyond fast for gamers and creators. Powered by the ultra-efficient NVIDIA ADA Lovelace architecture, experience lifelike virtual worlds, ultra-high FPS gaming, revolutionary new ways to create, and unprecedented workflow acceleration.\r\n<br><br>\r\n• Game Without Compromise - Be everything you want to be –in-game and out –with optimized performance and new features.\r\n<br><br>\r\n• Sleek & Bold Aesthetics - Dive into 2024 with the Nitro 60\'s striking design\r\n<br><br>\r\n• Stay Connected. High-speed Realtek 802.11ac and Realtek Dragon LAN work hard to keep our pings low and joys high. Connect, zip through your transfer, done! Easy access USB 3.2 Gen1 5 Gbps Type A Ports on top and USB 3.2 Gen2 10Gbps Type A and USB 3.2 Gen2x2 20 Gbps, Type-C in the back providing ultra-fast data transfers and quick device charging in a port that is one-third the size of a current USB Port and reversible - no need to worry about plugging it in upside down.\r\n<br><br>\r\n• Cooling Performance and Visual Effects, Keep frames high and temps low with the reliable ARGB Lighting CPU Cooler that features high air flow blades and U-shape copper heat pipes to generate a high steady air flow. Built-in aRGB LEDs with 16.8 million colors deliver vibrant lighting effects.', 'Acer1.jpg'),
(5, 'Acer', 'Acer Predator Orion 3000 Gaming Desktop', 'Intel Core i7-14700F', 'GeForce RTX 4070', '32GB', '1TB', 2499, 'Desktop', '<br><br>\r\n• Game, stream, edit - do it all - with the latest lntel Core i7-14700F 20-Core Processor and NVIDIA GeForce RTX 4070 graphics at your beck and call.\r\n<br><br>\r\n• Intel Core i7-14700F 20-Core Processor (Up to 5.4GHz) | 32GB DDR5-4400 Memory (expandable to 64GB) | 1TB M.2 2280 PCIe Gen 4 SSD\r\n<br><br>\r\n• NVIDIA GeForce RTX 4070 Graphics with 12GB of GDDR6X Video Memory (3 x Display Ports 1.4a & 1 x HDMI 2.1 Port)\r\n<br><br>\r\n• DTS X: Ultra Audio | Intel Wireless Wi-Fi 6E AX211 (Gig+) supports dual-stream Wi-Fi in the 2.4GHz, 5GHz and 6GHz bands, including UL MU-MIMO | Killer Ethernet E2600\r\n<br><br>\r\n• 1 - USB 3.2 Gen2x2 20 Gbps, Type-C Port (Front) | 1 - USB 3.2 Gen2 10Gbps Type A Port (Front) | 2 - USB 3.2 Gen1 5Gbps Port (Rear) | 4 - USB 2.0 480Mbps Ports (Rear) | 2 - Audio Jacks (Front) | 3 - Audio Jacks (Rear) | 1 - RJ-45 Ethernet Port\r\n<br><br>\r\n• See Through EMI-Compliant Tempered Glass Panel | USB Keyboard and Mouse Included | Windows 11 Home', 'Acer2.jpg'),
(6, 'Lenovo', 'Lenovo Legion 5i Gaming Desktop', 'Intel Core i7-14700F', 'GeForce RTX 4070 SUPER', '16GB', '1TB', 2199, 'Desktop', '<br><br>\r\n• Built for great gaming with with Intel® Core™ processors\r\n<br><br>\r\n• New-look, highly expandable chassis with mesh venting\r\n<br><br>\r\n• Up to 150W air cooling for intense game action\r\n<br><br>\r\n• Eye-catching RGB lighting & optional glass panel\r\n<br><br>\r\n• Includes 3 free months of Xbox PC Game Pass & over 100-game library', 'Lenovo1.jpg'),
(7, 'Lenovo', 'Lenovo Legion T5 Gaming Desktop', 'AMD Ryzen 5 7600', 'GeForce RTX 4060', '16GB', '1TB', 1299.99, 'Desktop', '<br><br>\r\n• Future-ready processing & graphics\r\n<br><br>\r\n• Extreme air cooling & added vents for long sessions\r\n<br><br>\r\n• Updated, highly expandable, mesh-vented chassis\r\n<br><br>\r\n• RGB lighting & glass side panel\r\n<br><br>\r\n• Includes 3 free months of Xbox PC Game Pass & over 100-game library', 'Lenovo2.jpg'),
(8, 'HP', 'HP VICTUS TG02-0149 Gaming Desktop', 'Intel Core i5-12400F', 'GeForce RTX 4060', '16GB', '1TB', 1199.88, 'Desktop', '<br><br>\r\nSay hello to the Victus Desktop Gaming PC, everything you need to play. With an Intel® processor and NVIDIA® GeForce RTX™ graphics\r\n<br><br>\r\n• Get a fresh perspective with Windows 11: From a rejuvenated Start menu, to new ways to connect to your favorite people, news, games, and content—Windows 11 is the place to think, express, and create in a natural way\r\n<br><br>\r\n• A dynamic processor that adapts to you for superior multi-tasking performance: 12th Gen Intel® Core™ processor distributes performance where you need it the most — saving you time and increasing your ability to do the things you actually want\r\n<br><br>\r\n• NVIDIA® GeForce RTX™ 4060: The NVIDIA® GeForce RTX™ 4060 graphics are beyond fast for gamers and creators. Experience lifelike virtual worlds, ultra-high FPS gaming, revolutionary new ways to create, and unprecedented workflow acceleration\r\n<br><br>\r\n• PCIe® NVMe™ SSD storage: Get up to 10x faster performance than a traditional hard drive', 'HP1.jpg'),
(9, 'HP', 'HP VICTUS TG02-2019 Gaming Desktop', 'Intel Core i7-14700F', 'GeForce RTX 4060 Ti', '32GB', '1TB', 1649.88, 'Desktop', '<br><br>\r\nSay hello to the Victus Desktop Gaming PC, everything you need to play. With an Intel® processor and NVIDIA® GeForce RTX™ graphics\r\n<br><br>\r\n• Get a fresh perspective with Windows 11: From a rejuvenated Start menu, to new ways to connect to your favorite people, news, games, and content—Windows 11 is the place to think, express, and create in a natural way\r\n<br><br>\r\n• A dynamic processor that adapts to you for superior multi-tasking performance: 14th Gen Intel® Core™ processor distributes performance where you need it the most — saving you time and increasing your ability to do the things you actually want\r\n<br><br>\r\n• NVIDIA® GeForce RTX™ 4060 Ti: The NVIDIA® GeForce RTX™ 4060 Ti graphics are beyond fast for gamers and creators. Experience lifelike virtual worlds, ultra-high FPS gaming, revolutionary new ways to create, and unprecedented workflow acceleration\r\n<br><br>\r\n• PCIe® NVMe™ SSD storage: Get up to 10x faster performance than a traditional hard drive', 'HP2.jpg'),
(10, 'MSI', 'MSI Raider GE68HX Gaming Laptop 16\"', 'Intel Core i9-13950HX', 'GeForce RTX 4060', '32GB', '1TB', 1799, 'Laptop', '<br><br>\r\n• Mystic Light with brand new matrix lightbar design\r\n<br><br>\r\n• 16\" UHD+(3840x2400), 120Hz Refresh Rate, 100% DCI-P3 (Typical), IPS-level panel (Optional)\r\n<br><br>\r\n• 16\" QHD+ (2560x1600), 240 Hz Refresh Rate, 100% DCI-P3(Typical), IPS-Level panel (Optional)\r\n<br><br>\r\n• 99.9Whr Battery Capacity\r\n<br><br>\r\n• Cooler Boost 5 with 2 fans and 6 heat pipes\r\n<br><br>\r\n• MSI Center provides exclusive Gaming Mode and SmartAuto for best user experience.\r\n<br><br>\r\n• Per-Key RGB gaming keyboard with highlighted WASD Keys by SteelSeries\r\n<br><br>\r\n• Sound by Dynaudio sound system', 'MSI_Laptop.jpg'),
(11, 'Acer', 'Acer Predator Helios Gaming Laptop 16\"', 'Intel Core i9-14900HX', 'GeForce RTX 4080', '32GB', '2TB', 2699, 'Laptop', '<br><br>\r\n• Trust Your Eyes: At 16 inches with a 16:10 aspect ratio, the pristine WQXGA LED panel clocks in with a fast 165Hz refresh and 3ms Overdrive response time. Alongside the suite of features from NVIDIA G-SYNC and NVIDIA Advanced Optimus, you\'re guaranteed that games, movies, and whatever\'s on-screen – all benefit from extreme levels of performance.\r\n<br><br>\r\n• Start Your Engines: This Predator Helios 16 laptop will take your game library, place it in front of you, and dare you to give it a challenge. Not only does Helios look good while dishing out frame after frame, but this RTX-empowered machine is fully optimized for maximum 140W MGP usage, so you always have two things: Full Power.\r\n<br><br>\r\n• Keyed For Total Control: Make that per-key RGB keyboard shine with Mini LED backlights that are brighter, require less power and are more uniform in color (with less halo) than their non-Mini LED counterparts. Access PredatorSense to further personalize the RGB to your own style.\r\n<br><br>\r\n• Personalize With PredatorSense: Pop open PredatorSense and mix and match colors to your heart’s content. Whether you want to adjust your RGB via Pulsar Lighting for a particular theme, manage overclocking, or max out fan speeds – you can do it all from one easily accessible app.', 'Acer_Laptop.jpg'),
(12, 'Lenovo', 'Lenovo Legion Slim 5 Gaming Laptop 16\"', 'AMD Ryzen 7 8845HS', 'GeForce RTX 4060', '32GB', '1TB', 1799, 'Laptop', '<br><br>\r\n• Push gameplay beyond performance with AMD Ryzen™ 7000 series processors\r\n<br><br>\r\n• NVIDIA® GeForce RTX™ 40 Series Laptop GPUs offer new ways to create & ultimate speed\r\n<br><br>\r\n• Beat the competition with AI-tuned performance via Lenovo AI Engine+ with LA1 AI chip\r\n<br><br>\r\n• Lenovo Legion ColdFront 5.0 thermal technology keeps things chill, smooth & whisper-quiet\r\n<br><br>\r\n• Massive 16″ 16:10 Lenovo PureSight gaming display with true-to-life colours, lightning-fast refresh rate', 'Lenovo_Laptop.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `favorite`
--

CREATE TABLE `favorite` (
  `User_ID` int(11) NOT NULL,
  `Computer_ID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ratings`
--

CREATE TABLE `ratings` (
  `User_ID` int(11) NOT NULL,
  `Computer_ID` int(11) NOT NULL,
  `Stars` int(11) NOT NULL,
  `Comment` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `User_ID` int(11) NOT NULL,
  `Email` varchar(100) NOT NULL,
  `Username` varchar(25) NOT NULL,
  `Password` varchar(255) NOT NULL,
  `Salt` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`User_ID`, `Email`, `Username`, `Password`, `Salt`) VALUES
(1, 'demo@gmail.com', 'demo', '$2a$05$fe01ce2a7fbac8fafaed7Ox7.YZOJLWkeffuYjT8Oi6SQKQO0i.7m', '$2a$05$fe01ce2a7fbac8fafaed7c$'),
(2, 'test@gmail.com', 'test', '$2y$05$098f6bcd4621d373cade4eBT2m5ZALTx77o4vaXGiWKukbwFQdHd.', '$2y$05$098f6bcd4621d373cade4e$');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `computer`
--
ALTER TABLE `computer`
  ADD PRIMARY KEY (`Computer_ID`),
  ADD KEY `Role_ID_FK` (`Brand`);

--
-- Indexes for table `favorite`
--
ALTER TABLE `favorite`
  ADD PRIMARY KEY (`User_ID`,`Computer_ID`),
  ADD KEY `Computer_FK` (`Computer_ID`);

--
-- Indexes for table `ratings`
--
ALTER TABLE `ratings`
  ADD PRIMARY KEY (`User_ID`,`Computer_ID`),
  ADD KEY `Computer_ID_FK` (`Computer_ID`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`User_ID`),
  ADD UNIQUE KEY `Email` (`Email`),
  ADD UNIQUE KEY `Username` (`Username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `computer`
--
ALTER TABLE `computer`
  MODIFY `Computer_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `User_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `favorite`
--
ALTER TABLE `favorite`
  ADD CONSTRAINT `Computer_FK` FOREIGN KEY (`Computer_ID`) REFERENCES `computer` (`Computer_ID`),
  ADD CONSTRAINT `User_ID_FK` FOREIGN KEY (`User_ID`) REFERENCES `user` (`User_ID`);

--
-- Constraints for table `ratings`
--
ALTER TABLE `ratings`
  ADD CONSTRAINT `Computer_ID_FK` FOREIGN KEY (`Computer_ID`) REFERENCES `computer` (`Computer_ID`),
  ADD CONSTRAINT `User_FK` FOREIGN KEY (`User_ID`) REFERENCES `user` (`User_ID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
