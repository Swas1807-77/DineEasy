-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.4.3 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.8.0.6908
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Dumping database structure for dineregistrationdata
DROP DATABASE IF EXISTS `dineregistrationdata`;
CREATE DATABASE IF NOT EXISTS `dineregistrationdata` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `dineregistrationdata`;

-- Dumping structure for table dineregistrationdata.favdata
DROP TABLE IF EXISTS `favdata`;
CREATE TABLE IF NOT EXISTS `favdata` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `FAVID` int NOT NULL,
  `UNAME` varchar(200) NOT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table dineregistrationdata.favdata: ~11 rows (approximately)
INSERT INTO `favdata` (`ID`, `FAVID`, `UNAME`) VALUES
	(1, 8, 'Ritika Giri'),
	(2, 9, 'Ritika Giri'),
	(3, 7, 'Ritika Giri'),
	(4, 1, 'Ritika Giri'),
	(5, 1, 'Ritika Giri'),
	(6, 6, 'Soumi Sarkar'),
	(7, 11, 'Soumi Sarkar'),
	(8, 12, 'Soumi Sarkar'),
	(9, 4, 'Soumi Sarkar'),
	(10, 8, 'Poulomi'),
	(11, 7, 'Poulomi');

-- Dumping structure for table dineregistrationdata.registrationdata
DROP TABLE IF EXISTS `registrationdata`;
CREATE TABLE IF NOT EXISTS `registrationdata` (
  `UNAME` varchar(100) NOT NULL,
  `UEMAIL` varchar(200) NOT NULL,
  `UPASSWORD` varchar(50) NOT NULL,
  PRIMARY KEY (`UNAME`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table dineregistrationdata.registrationdata: ~9 rows (approximately)
INSERT INTO `registrationdata` (`UNAME`, `UEMAIL`, `UPASSWORD`) VALUES
	('Alice Channing', 'alice1234@gmail.com', '123456'),
	('Max Black', 'maxflower234@gmail.com', '987654'),
	('Poulomi', 'poulomisweet345@gmail.com', '134679'),
	('Pradip', 'pra45632@gmail.com', 'abcd'),
	('Preeti', 'preeti57@gmail.com', '258'),
	('Ritika Giri', 'ritikagiri987@gmail.com', '2345'),
	('Soma Das', 'somadassss34567@gmail.com', '3456'),
	('Soumi Sarkar', 'soumi2345@gmail.com', '789456'),
	('Swastika', 'swas1234@gmail.com', '1234swas');

-- Dumping structure for table dineregistrationdata.restaurants
DROP TABLE IF EXISTS `restaurants`;
CREATE TABLE IF NOT EXISTS `restaurants` (
  `RID` int NOT NULL AUTO_INCREMENT,
  `RNAME` varchar(100) NOT NULL,
  `CUISINE` varchar(50) DEFAULT NULL,
  `LOCATION` varchar(100) NOT NULL,
  `PRICE` decimal(10,2) NOT NULL,
  `RATING` decimal(3,1) DEFAULT NULL,
  `VEGITARIAN` varchar(10) DEFAULT NULL,
  `AMBIENCE` varchar(100) DEFAULT NULL,
  `DESCRIPTION_H` text,
  `IMAGE` varchar(250) DEFAULT NULL,
  `RESERVATION_LINK` varchar(500) DEFAULT NULL,
  PRIMARY KEY (`RID`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table dineregistrationdata.restaurants: ~12 rows (approximately)
INSERT INTO `restaurants` (`RID`, `RNAME`, `CUISINE`, `LOCATION`, `PRICE`, `RATING`, `VEGITARIAN`, `AMBIENCE`, `DESCRIPTION_H`, `IMAGE`, `RESERVATION_LINK`) VALUES
	(1, 'Fabbrica - Originale', 'Italian', 'Park Street', 1200.00, 4.4, 'Veg', 'Modern', 'Italian restaurant known for pizzas and pasta in the Park Street area.', 'image\\r1.jpg', 'https://fabbricaoriginale.com'),
	(2, 'La Cucina', 'Italian', 'Salt Lake', 2000.00, 4.4, 'Veg', 'Elegant', 'Italian dining with pasta and other Italian specialities in Salt Lake.', 'image\\res2.jpg', 'https://www.hyattdiningclub.com/hotel/restaurantdetail/en/la-cucina'),
	(3, '6 Ballygunge Place', 'Bengali', 'Ballygunge', 1200.00, 4.4, 'Veg', 'Traditional', 'A Bengali restaurant offering traditional Bengali cuisine.', 'image\\res3.jpg', 'https://www.6ballygungeplace.in/6-ballygunge-place.php'),
	(4, 'Peter Cat', 'North Indian,Kebab', 'Park Street', 900.00, 4.2, 'Non Veg', 'Classic', 'Popular Park Street restaurant known for kebabs and North Indian dishes.', 'image\\res4.jpg', 'https://www.zomato.com/kolkata/peter-cat-park-street-area?amp=1'),
	(5, 'Barbeque Nation - Salt Lake', 'Barbecue,Buffet', 'Salt Lake', 900.00, 4.5, 'Veg', 'Casual', 'Buffet-style restaurant offering barbecue and a wide variety of dishes.', 'image\\res5.jpg', 'https://www.barbequenation.com/restaurants/kolkata/park-street'),
	(6, 'The Blue Poppy Thakali', 'Tibetan,Nepalese,Chinese', 'Park Street', 500.00, 4.3, 'Veg', 'Casual', 'Restaurant offering Tibetan, Nepalese and Chinese food.', 'image\\res6.jpg', 'https://www.zomato.com/kolkata/blue-poppy-thakali-camac-street-area?amp=1'),
	(7, 'Kolkata Rajbari', 'Bengali', 'Kalighat', 900.00, 4.6, 'Veg', 'Traditional', 'Bengali restaurant offering traditional cuisine in a heritage-inspired setting.', 'image\\res7.jpg', 'https://www.kolkatarajbari.com/'),
	(8, 'Soul of Bengal', 'Bengali', 'Kolkata', 1000.00, 4.7, 'Veg', 'Family', 'Bengali cuisine including thalis and traditional dishes.', 'image\\res8.jpg', 'https://soulofbengalindia.com/menu.php'),
	(9, '25 Main Street Cafe', 'Cafe', 'Salt Lake', 800.00, 4.7, 'Veg', 'Casual', 'Cafe suitable for casual meals, coffee and relaxed dining.', 'image\\res9.jpg', 'https://25mainstreetcafe.in/menu/'),
	(10, 'Motherland Cafe', 'Cafe', 'Kolkata', 800.00, 4.7, 'Veg', 'Quiet', 'Cafe offering a relaxed setting for coffee and casual dining.', 'image\\res10.jpg', 'https://www.zomato.com/kolkata/motherland-studio-cafe-chowringhee?amp=1'),
	(11, 'Mainland China', 'Pan-Asian,Chinese', 'Ballygunge', 1500.00, 4.5, 'Veg', 'Elegant', 'Pan-Asian restaurant offering Chinese and other Asian dishes.', 'image\\res11.jpg', 'https://www.mainlandchina.in/'),
	(12, 'Tamarind Restaurant', 'South Indian', 'Kolkata', 800.00, 4.3, 'Veg', 'Casual', 'South Indian restaurant offering traditional South Indian dishes.', 'image\\res12.jpg', 'https://tamarindkolkata.com/');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
