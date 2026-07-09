-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server-Version:               10.4.28-MariaDB - mariadb.org binary distribution
-- Server-Betriebssystem:        Win64
-- HeidiSQL Version:             12.6.0.6765
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

-- Exportiere Daten aus Tabelle db_music.genre: ~25 rows (ungefähr)
use db_symfony_project_music;

INSERT INTO `genre` (`id`, `name`) VALUES
	(1, 'Rock'),
	(2, 'Jazz'),
	(3, 'Metal'),
	(4, 'Alternative & Punk'),
	(5, 'Rock And Roll'),
	(6, 'Blues'),
	(7, 'Latin'),
	(8, 'Reggae'),
	(9, 'Pop'),
	(10, 'Soundtrack'),
	(11, 'Bossa Nova'),
	(12, 'Easy Listening'),
	(13, 'Heavy Metal'),
	(14, 'R&B/Soul'),
	(15, 'Electronica/Dance'),
	(16, 'World'),
	(17, 'Hip Hop/Rap'),
	(18, 'Science Fiction'),
	(19, 'TV Shows'),
	(20, 'Sci Fi & Fantasy'),
	(21, 'Drama'),
	(22, 'Comedy'),
	(23, 'Alternative'),
	(24, 'Classical'),
	(25, 'Opera');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
