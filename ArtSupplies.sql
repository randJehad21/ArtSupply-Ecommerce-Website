-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: May 08, 2024 at 07:41 PM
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
-- Database: `ArtSupplies`
--

-- --------------------------------------------------------

--
-- Table structure for table `Bills`
--

CREATE TABLE `Bills` (
  `Bill_ID` int(11) NOT NULL,
  `pay_mothed` varchar(30) NOT NULL,
  `address` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `Bills`
--

INSERT INTO `Bills` (`Bill_ID`, `pay_mothed`, `address`) VALUES
(1, 'cash', 'KSA');

-- --------------------------------------------------------

--
-- Table structure for table `contact`
--

CREATE TABLE `contact` (
  `id` int(100) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `mobile` varchar(255) NOT NULL,
  `area` varchar(255) NOT NULL,
  `message_type` varchar(255) NOT NULL,
  `message_content` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `contact`
--

INSERT INTO `contact` (`id`, `name`, `email`, `mobile`, `area`, `message_type`, `message_content`) VALUES
(1, 'test', 'admin@test.com', '0000', 'aaaa', 'Feedback', 'gggg'),
(2, 'test', 'admin@test.com', '0000', 'aaaa', 'General Inquiry', 'llll');

-- --------------------------------------------------------

--
-- Table structure for table `Products`
--

CREATE TABLE `Products` (
  `ProductsID` int(11) NOT NULL,
  `ProductName` varchar(100) NOT NULL,
  `ProductDescription` text NOT NULL,
  `ProductPrice` int(11) NOT NULL,
  `ProductQuantity` int(11) NOT NULL,
  `ProductImage` blob DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `Products`
--

INSERT INTO `Products` (`ProductsID`, `ProductName`, `ProductDescription`, `ProductPrice`, `ProductQuantity`, `ProductImage`) VALUES
(1, 'Marker Color - 168 markers', '168 Colors Dual Tip Art Markers, Alcohol Markers, Sketch Markers Pens Permanent Alcohol Based Markers With Case For Drawing Sketching, Black Barrel, Party Favors, Christmas Ornaments, Home Decoration', 30, 20, NULL),
(2, 'Marker Color - 60 markers', 'Super Markers 60 Colors Permanent Marker Set Bulk Pack,\r\n    Assorted Colors, Chisel & Fine Point Tips Super Markers  \r\n     60 Colors Permanent Marker Set Bulk Pack, Assorted Colors,\r\n     Chisel & Fine Point Tips', 15, 50, NULL),
(3, 'Marker Color - 40 markers', 'Dual Tip Brush Pen, 40 Colors Marker Pens Set, Kids Adults Artist Fine Point Coloring Markers, Watercolor Pens for Lettering, Drawing, Journaling,Note taking, Writing', 20, 28, NULL),
(4, 'Water Color - 12 colors', '12 Colors Watercolour Paint Set, Professional Watercolor Kit,Metallic Glitter Art Supplies, Lightweight and Portable,Perfect for Artists, Students & Hobbyists', 25, 20, NULL),
(5, 'Powder Water Color - 6 bottle', 'Powder Water Color - This set includes 6 vibrant bottles, ideal for diverse artistic expressions', 50, 10, NULL),
(6, '18 Colors Watercolor Paints', 'LinJie 18 Color Watercolor Set, Painting Set, With Brushes And Portable Children\'s Watercolor Palette,Suitable For Children/Adults/Beginners And Artists Watercolor Pigments.', 18, 24, NULL),
(7, '17Pcs Artist Paint Brush Set with Carrying Black Case Paint Knife ', '17Pcs Artist Paint Brush Set with Carrying Black Case Paint Knife Sponge for Watercolor Brush Oil Acrylic Drawing Painting', 34, 30, NULL),
(8, 'NOVOLAN Paint Brush Set 18Pcs', 'NOVOLAN Paint Brush Set 18Pcs Artist Paint Drawing Painting Watercolor Brush Painting Brush, Multi-Purpose Nylon Wool Watercolor Brush 18 Sets Of Acrylic Brush Canvas Painting Bag Painting Material', 24, 17, NULL),
(9, 'Andraw Easy to Use Drawing Brush', 'Andraw Easy to Use Drawing Brush, Comfortable to Hold Strong Water Absorption Exquisite Workmanship Painting Brush, for Acrylic Painting Oil Painting Watercolor', 80, 20, NULL),
(10, '176 Pcs Art SuppliesWhaline 18Pcs Chinese\r\nCalligraphy Brushes Set', '176 Pcs Deluxe Art Set Art Supplies for Kids,Painting Sketching Color Pencils Crayon Oil Pastel Watercolor Markers for Beginners and Children Suitable for Painting Birthday Gift Set (Black)', 55, 20, NULL),
(11, 'Whaline 18Pcs Chinese Calligraphy Brushes Set', 'Whaline 18Pcs Chinese Calligraphy Brushes Set with Writing Paper Roll-up Brush Holder Shanlian Hubi Writing Brush Kanji Japanese Sumi Drawing Brushes for Watercolor Art Ceramic Ink Writing Painting', 60, 30, NULL),
(12, 'KEFF Acrylic Paint Set for Adults & Kids', 'KEFF Acrylic Paint Set for Adults & Kids - 51Pcs Art Painting Kit Supplies with 24 Acrylic Paints, Wooden Easel, Canvases, Palette, Paint Knives, \r\nWater Basin & Bag', 140, 20, NULL),
(13, 'Arabest Drawing Pencils Set, Sketch Pencils and Drawing Kit', 'H & B Drawing Pencils Set, 32-Piece Sketch Pencils and Drawing Kit, Complete Artist Kit Includes Graphite Pencils, Charcoal Sticks, Sharpener & Eraser, Professional Sketch Pencils Set for Drawing', 100, 10, NULL),
(14, 'Aesthetic Scrapbook Kit', 'Aesthetic Scrapbook Kit, Journaling Supplies, Stationery, Vintage Oil Painting b6 Notebook Supplies,Art Stickers for Junk Bullet Journals, Daily Planner DIY Craft Decor Gifts(Monet Garden)', 120, 15, NULL),
(15, 'Sunnyglade 145 Piece Deluxe Art Set', 'Sunnyglade 145 Piece Deluxe Art Set, Wooden Box & Drawing Kit with Crayons, Oil Pastels,Colored Pencils, Watercolor Cakes, Sketch Pencils, Paint Brush, Sharpener, Eraser, Color Chart (Cherry)', 200, 60, NULL),
(16, 'Empire 80 Pieces Colouring Pencil Set', 'Empire 80 Pieces Colouring Pencil Set, \r\n30 Pages A4 Sketchbook and FREE DRAWING TECHNIQUES E-BOOK, Colored Pencils for Adults and Kid, Art Supplies, Watercolour Paint Set', 42, 10, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(50) NOT NULL,
  `email` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `email`) VALUES
(1, 'test', '12345678', 'admin@test.com'),
(2, 'rand.909', '123456', 'rand.909d@gmail.com'),
(3, 'Khalid.2003', '12345678', 'khalid.2002@gmail.com');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `Bills`
--
ALTER TABLE `Bills`
  ADD PRIMARY KEY (`Bill_ID`);

--
-- Indexes for table `contact`
--
ALTER TABLE `contact`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `Products`
--
ALTER TABLE `Products`
  ADD PRIMARY KEY (`ProductsID`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `Bills`
--
ALTER TABLE `Bills`
  MODIFY `Bill_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `contact`
--
ALTER TABLE `contact`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `Products`
--
ALTER TABLE `Products`
  MODIFY `ProductsID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
