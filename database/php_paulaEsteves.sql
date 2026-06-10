-- MySQL dump 10.13  Distrib 9.6.0, for macos26.3 (arm64)
--
-- Host: localhost    Database: php_paulaEsteves
-- ------------------------------------------------------
-- Server version	9.7.0

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `author`
--

DROP TABLE IF EXISTS `author`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `author` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `country` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=99 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `author`
--

LOCK TABLES `author` WRITE;
/*!40000 ALTER TABLE `author` DISABLE KEYS */;
INSERT INTO `author` VALUES (1,'George Orwell','United Kingdom'),(2,'Jane Austen','United Kingdom'),(3,'George RR Martin','United States'),(4,'Sarah J Maas','United States'),(5,'Rebecca Yarros','United States'),(6,'Gabriel Garcia Marquez','Colombia'),(7,'J. R. R. Tolkien','United Kingdom'),(8,'J. K. Rowling','United Kingdom'),(9,'Brandon Sanderson','United States'),(10,'Patrick Rothfuss','United States'),(11,'Neil Gaiman','United Kingdom'),(12,'Stephen King','United States'),(13,'Agatha Christie','United Kingdom'),(14,'Haruki Murakami','Japan'),(15,'Isabel Allende','Chile'),(16,'Toni Morrison','United States'),(17,'Margaret Atwood','Canada'),(18,'Kazuo Ishiguro','United Kingdom'),(19,'Ernest Hemingway','United States'),(20,'F. Scott Fitzgerald','United States'),(21,'Mary Shelley','United Kingdom'),(22,'Bram Stoker','Ireland'),(23,'Arthur Conan Doyle','United Kingdom'),(24,'Dan Brown','United States'),(25,'Suzanne Collins','United States'),(26,'Veronica Roth','United States'),(27,'Cassandra Clare','United States'),(28,'Rick Riordan','United States'),(29,'Leigh Bardugo','United States'),(30,'Holly Black','United States'),(31,'Colleen Hoover','United States'),(32,'Nicholas Sparks','United States'),(33,'Emily Bronte','United Kingdom'),(34,'Charlotte Bronte','United Kingdom'),(35,'Victor Hugo','France'),(36,'Leo Tolstoy','Russia'),(37,'Fyodor Dostoevsky','Russia'),(38,'Hermann Hesse','Germany'),(39,'Franz Kafka','Czech Republic'),(40,'Albert Camus','France'),(41,'Virginia Woolf','United Kingdom'),(42,'Oscar Wilde','Ireland'),(43,'Mark Twain','United States'),(44,'Charles Dickens','United Kingdom'),(45,'Louisa May Alcott','United States'),(46,'Diana Gabaldon','United States'),(47,'John Green','United States'),(48,'Khaled Hosseini','Afghanistan'),(49,'Paulo Coelho','Brazil'),(50,'Madeline Miller','United States'),(66,'Eiichiro Oda','Japan'),(67,'Masashi Kishimoto','Japan'),(68,'Tite Kubo','Japan'),(69,'Koyoharu Gotouge','Japan'),(70,'Gege Akutami','Japan'),(71,'Kohei Horikoshi','Japan'),(72,'Hajime Isayama','Japan'),(73,'Tsugumi Ohba','Japan'),(74,'Hiromu Arakawa','Japan'),(75,'Naoko Takeuchi','Japan'),(76,'Akira Toriyama','Japan'),(77,'Tatsuya Endo','Japan'),(78,'Tatsuki Fujimoto','Japan'),(79,'Kentaro Miura','Japan'),(80,'Natsuki Takaya','Japan'),(81,'Alan Moore','United Kingdom'),(82,'Frank Miller','United States'),(83,'Art Spiegelman','United States'),(84,'Marjane Satrapi','Iran'),(85,'Brian K. Vaughan','United States'),(86,'G. Willow Wilson','United States'),(87,'Chip Zdarsky','Canada'),(88,'Matt Fraction','United States'),(89,'EK Johnston','Canada'),(90,'William Shakespeare','United Kingdom'),(91,'Alexandre Dumas','France'),(92,'Miguel de Cervantes','Spain'),(93,'Homer','Greece'),(94,'Ursula K. Le Guin','United States'),(95,'Robin Hobb','United States'),(96,'Andrzej Sapkowski','Poland'),(97,'Naomi Novik','United States'),(98,'V. E. Schwab','United States');
/*!40000 ALTER TABLE `author` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `book`
--

DROP TABLE IF EXISTS `book`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `book` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(160) COLLATE utf8mb4_unicode_ci NOT NULL,
  `numberOfPages` int NOT NULL,
  `year` int NOT NULL,
  `cover_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `author_id` int NOT NULL,
  `genre_id` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_book_author` (`author_id`),
  KEY `fk_book_genre` (`genre_id`),
  CONSTRAINT `fk_book_author` FOREIGN KEY (`author_id`) REFERENCES `author` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `fk_book_genre` FOREIGN KEY (`genre_id`) REFERENCES `Genre` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=233 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `book`
--

LOCK TABLES `book` WRITE;
/*!40000 ALTER TABLE `book` DISABLE KEYS */;
INSERT INTO `book` VALUES (1,'A Game of Thrones',694,1996,'uploads/cover_6a2951b9c899f9.50678318.jpeg',3,2),(2,'A Clash of Kings',768,1998,'uploads/cover_6a2951608004b2.17485239.webp',3,2),(3,'Throne of Glass',406,2012,'uploads/cover_openlibrary_3.jpg',4,2),(4,'A Court of Thorns and Roses',419,2015,'uploads/cover_6a29517546ca53.13291992.webp',4,2),(5,'Fourth Wing',528,2023,'uploads/cover_openlibrary_5.jpg',5,2),(6,'Iron Flame',640,2023,'uploads/cover_openlibrary_6.jpg',5,2),(7,'One Hundred Years of Solitude',417,1967,'uploads/cover_openlibrary_7.jpg',6,7),(8,'Love in the Time of Cholera',348,1985,'uploads/cover_openlibrary_8.jpg',6,5),(9,'The Hobbit',310,1937,'uploads/cover_openlibrary_9.jpg',7,2),(10,'The Fellowship of the Ring',423,1954,'uploads/cover_openlibrary_10.jpg',7,2),(11,'Harry Potter and the Philosopher\'s Stone',223,1997,'uploads/cover_openlibrary_11.jpg',8,2),(12,'Harry Potter and the Chamber of Secrets',251,1998,'uploads/cover_openlibrary_12.jpg',8,2),(13,'Mistborn',541,2006,'uploads/cover_openlibrary_13.jpg',9,2),(14,'The Way of Kings',1007,2010,'uploads/cover_openlibrary_14.jpg',9,2),(15,'The Name of the Wind',662,2007,'uploads/cover_openlibrary_15.jpg',10,2),(16,'The Wise Man\'s Fear',994,2011,'uploads/cover_openlibrary_16.jpg',10,2),(17,'American Gods',465,2001,'uploads/cover_6a29528d3fa398.70564578.jpg',11,2),(18,'Coraline',162,2002,'uploads/cover_6a299502d102a6.17459077.webp',11,2),(19,'The Shining',447,1977,'uploads/cover_openlibrary_19.jpg',12,10),(20,'It',1138,1986,'uploads/cover_openlibrary_20.jpg',12,10),(21,'Murder on the Orient Express',256,1934,'uploads/cover_openlibrary_21.jpg',13,8),(22,'And Then There Were None',272,1939,'uploads/cover_6a2952a5790573.47694289.webp',13,8),(23,'Pride and Prejudice',432,1813,'uploads/cover_openlibrary_23.jpg',2,12),(24,'Sense and Sensibility',409,1811,'uploads/cover_openlibrary_24.jpg',2,12),(25,'1984',328,1949,'uploads/cover_6a295125a149c4.78057301.webp',1,4),(26,'Animal Farm',112,1945,'uploads/cover_6a2952dfd25c57.64576997.webp',1,12),(27,'Norwegian Wood',296,1987,'uploads/cover_openlibrary_27.jpg',14,7),(28,'Kafka on the Shore',505,2002,NULL,14,7),(29,'The House of the Spirits',448,1982,NULL,15,6),(30,'Eva Luna',320,1987,'uploads/cover_6a2995b2179f98.73227754.webp',15,7),(31,'Beloved',324,1987,'uploads/cover_6a29532872e715.35979111.webp',16,7),(32,'Song of Solomon',337,1977,'uploads/cover_openlibrary_32.jpg',16,7),(33,'The Handmaid\'s Tale',311,1985,'uploads/cover_openlibrary_33.jpg',17,4),(34,'Oryx and Crake',376,2003,'uploads/cover_openlibrary_34.jpg',17,4),(35,'Never Let Me Go',288,2005,'uploads/cover_openlibrary_35.jpg',18,4),(36,'The Remains of the Day',258,1989,'uploads/cover_openlibrary_36.jpg',18,7),(37,'The Old Man and the Sea',127,1952,'uploads/cover_openlibrary_37.jpg',19,12),(38,'A Farewell to Arms',355,1929,'uploads/cover_6a295199948949.79910675.webp',19,12),(39,'The Great Gatsby',180,1925,'uploads/cover_openlibrary_39.jpg',20,12),(40,'Tender Is the Night',317,1934,'uploads/cover_openlibrary_40.jpg',20,12),(41,'Frankenstein',280,1818,'uploads/cover_openlibrary_41.jpg',21,10),(42,'The Last Man',432,1826,'uploads/cover_openlibrary_42.jpg',21,4),(43,'Dracula',418,1897,'uploads/cover_6a29954ac211e9.57540376.webp',22,10),(44,'The Jewel of Seven Stars',320,1903,'uploads/cover_openlibrary_44.jpg',22,10),(45,'A Study in Scarlet',188,1887,'uploads/cover_6a2951df71f6d6.02345154.webp',23,8),(46,'The Hound of the Baskervilles',256,1902,'uploads/cover_openlibrary_46.jpg',23,8),(47,'The Da Vinci Code',489,2003,'uploads/cover_openlibrary_47.jpg',24,9),(48,'Angels and Demons',616,2000,'uploads/cover_6a2952c4be3eb4.75224241.jpeg',24,9),(49,'The Hunger Games',374,2008,'uploads/cover_openlibrary_49.jpg',25,11),(50,'Catching Fire',391,2009,'uploads/cover_6a29536ea59877.78056375.jpeg',25,11),(51,'Divergent',487,2011,'uploads/cover_6a2994f1590c03.49896450.jpg',26,11),(52,'Insurgent',525,2012,'uploads/cover_openlibrary_52.jpg',26,11),(53,'City of Bones',485,2007,'uploads/cover_6a299465d8f036.21317073.jpg',27,2),(54,'Clockwork Angel',476,2010,'uploads/cover_6a2994f94514d8.39832824.webp',27,2),(55,'The Lightning Thief',377,2005,'uploads/cover_openlibrary_55.jpg',28,2),(56,'The Sea of Monsters',279,2006,'uploads/cover_openlibrary_56.jpg',28,2),(57,'Shadow and Bone',358,2012,'uploads/cover_openlibrary_57.jpg',29,2),(58,'Six of Crows',465,2015,'uploads/cover_openlibrary_58.jpg',29,2),(59,'The Cruel Prince',370,2018,'uploads/cover_openlibrary_59.jpg',30,2),(60,'Tithe',331,2002,'uploads/cover_openlibrary_60.jpg',30,2),(61,'It Ends with Us',376,2016,'uploads/cover_openlibrary_61.jpg',31,5),(62,'Verity',336,2018,'uploads/cover_6a29940c937544.84266060.webp',31,9),(63,'The Notebook',214,1996,'uploads/cover_openlibrary_63.jpg',32,5),(64,'A Walk to Remember',240,1999,'uploads/cover_6a295239283af9.04137768.jpeg',32,5),(65,'Wuthering Heights',416,1847,'uploads/cover_6a29939ba79f41.43001463.webp',33,12),(66,'Poems by Currer, Ellis, and Acton Bell',165,1846,'uploads/cover_openlibrary_66.jpg',33,12),(67,'Jane Eyre',532,1847,'uploads/cover_openlibrary_67.jpg',34,12),(68,'Villette',657,1853,'uploads/cover_6a2993e7802370.98387329.webp',34,12),(69,'Les Miserables',1463,1862,'uploads/cover_openlibrary_69.jpg',35,6),(70,'The Hunchback of Notre-Dame',512,1831,'uploads/cover_openlibrary_70.jpg',35,6),(71,'War and Peace',1225,1869,'uploads/cover_openlibrary_71.jpg',36,6),(72,'Anna Karenina',864,1877,'uploads/cover_6a295305413cc6.01840244.jpeg',36,12),(73,'Crime and Punishment',671,1866,'uploads/cover_openlibrary_73.jpg',37,12),(74,'The Brothers Karamazov',824,1880,'uploads/cover_openlibrary_74.jpg',37,12),(75,'Siddhartha',152,1922,'uploads/cover_openlibrary_75.jpg',38,7),(76,'Steppenwolf',256,1927,'uploads/cover_openlibrary_76.jpg',38,7),(77,'The Trial',255,1925,'uploads/cover_openlibrary_77.jpg',39,12),(78,'The Metamorphosis',201,1915,'uploads/cover_openlibrary_78.jpg',39,12),(79,'The Stranger',123,1942,'uploads/cover_openlibrary_79.jpg',40,12),(80,'The Plague',308,1947,'uploads/cover_openlibrary_80.jpg',40,7),(81,'Mrs Dalloway',194,1925,'uploads/cover_openlibrary_81.jpg',41,12),(82,'To the Lighthouse',209,1927,'uploads/cover_openlibrary_82.jpg',41,12),(83,'The Picture of Dorian Gray',254,1890,'uploads/cover_openlibrary_83.jpg',42,12),(84,'The Canterville Ghost',128,1887,'uploads/cover_openlibrary_84.jpg',42,12),(85,'The Adventures of Tom Sawyer',274,1876,'uploads/cover_openlibrary_85.jpg',43,12),(86,'Adventures of Huckleberry Finn',366,1884,'uploads/cover_6a29525bd21135.34109774.jpeg',43,12),(87,'Oliver Twist',554,1838,'uploads/cover_openlibrary_87.jpg',44,12),(88,'Great Expectations',544,1861,'uploads/cover_openlibrary_88.jpg',44,12),(89,'Little Women',759,1868,'uploads/cover_openlibrary_89.jpg',45,12),(90,'Good Wives',352,1869,'uploads/cover_openlibrary_90.jpg',45,12),(91,'Outlander',850,1991,'uploads/cover_openlibrary_91.jpg',46,6),(92,'Dragonfly in Amber',947,1992,'uploads/cover_6a29955fbae6e2.15434783.webp',46,6),(93,'The Fault in Our Stars',313,2012,'uploads/cover_openlibrary_93.jpg',47,11),(94,'Looking for Alaska',221,2005,'uploads/cover_openlibrary_94.jpg',47,11),(95,'The Kite Runner',371,2003,'uploads/cover_openlibrary_95.jpg',48,6),(96,'A Thousand Splendid Suns',384,2007,'uploads/cover_6a29520376cb78.48564632.webp',48,6),(97,'The Alchemist',208,1988,'uploads/cover_openlibrary_97.jpg',49,7),(98,'Brida',212,1990,'uploads/cover_6a295346194375.82400969.webp',49,7),(99,'Circe',393,2018,'uploads/cover_6a29943cd5e6d0.23792077.jpeg',50,2),(100,'The Song of Achilles',378,2011,'uploads/cover_openlibrary_100.jpg',50,6),(128,'A Court of Mist and Fury',432,2016,'uploads/cover_6a2999d64b9bc5.41067371.jpeg',4,2),(129,'A Court of Wings and Ruin',720,2017,'uploads/cover_6a299a1c0cc2b8.49252313.jpeg',4,2),(130,'A Court of Frost and Starlight',272,2018,'uploads/cover_6a299a80ab0543.46900523.webp',4,2),(131,'A Court of Silver Flames',768,2021,'uploads/cover_6a299af2e36bc7.95664746.webp',4,2),(132,'Harry Potter and the Prisoner of Azkaban',317,1999,'uploads/cover_openlibrary_132.jpg',8,2),(133,'Harry Potter and the Goblet of Fire',636,2000,'uploads/cover_openlibrary_133.jpg',8,2),(134,'Harry Potter and the Order of the Phoenix',766,2003,'uploads/cover_openlibrary_134.jpg',8,2),(135,'Harry Potter and the Half-Blood Prince',607,2005,'uploads/cover_openlibrary_135.jpg',8,2),(136,'Harry Potter and the Deathly Hallows',607,2007,'uploads/cover_openlibrary_136.jpg',8,2),(137,'Crown of Midnight',418,2013,'uploads/cover_openlibrary_137.jpg',4,2),(138,'The Assassin\'s Blade',435,2014,'uploads/cover_openlibrary_138.jpg',4,2),(139,'Heir of Fire',562,2014,'uploads/cover_openlibrary_139.jpg',4,2),(140,'Queen of Shadows',648,2015,'uploads/cover_openlibrary_140.jpg',4,2),(141,'Empire of Storms',693,2016,'uploads/cover_openlibrary_141.jpg',4,2),(142,'Tower of Dawn',664,2017,'uploads/cover_openlibrary_142.jpg',4,2),(143,'Kingdom of Ash',984,2018,'uploads/cover_openlibrary_143.jpg',4,2),(144,'Catwoman: Soulstealer',384,2018,NULL,4,2),(145,'House of Earth and Blood',803,2020,'uploads/cover_openlibrary_145.jpg',4,2),(146,'House of Sky and Breath',805,2022,'uploads/cover_openlibrary_146.jpg',4,2),(147,'House of Flame and Shadow',848,2024,'uploads/cover_openlibrary_147.jpg',4,2),(148,'One Piece, Vol. 1: Romance Dawn',216,1997,NULL,66,15),(149,'Naruto, Vol. 1: Uzumaki Naruto',192,1999,NULL,67,15),(150,'Bleach, Vol. 1: Strawberry and the Soul Reapers',192,2002,NULL,68,15),(151,'Demon Slayer, Vol. 1: Cruelty',192,2016,NULL,69,15),(152,'Jujutsu Kaisen, Vol. 1: Ryomen Sukuna',192,2018,NULL,70,15),(153,'My Hero Academia, Vol. 1: Izuku Midoriya: Origin',192,2014,NULL,71,15),(154,'Attack on Titan, Vol. 1',208,2010,'uploads/cover_openlibrary_154.jpg',72,15),(155,'Death Note, Vol. 1: Boredom',200,2004,NULL,73,15),(156,'Fullmetal Alchemist, Vol. 1',192,2002,NULL,74,15),(157,'Sailor Moon, Vol. 1',240,1992,'uploads/cover_openlibrary_157.jpg',75,15),(158,'Dragon Ball, Vol. 1: The Monkey King',192,1985,NULL,76,15),(159,'Spy x Family, Vol. 1',220,2019,'uploads/cover_openlibrary_159.jpg',77,15),(160,'Chainsaw Man, Vol. 1: Dog and Chainsaw',192,2019,NULL,78,15),(161,'Berserk, Vol. 1',224,1990,'uploads/cover_openlibrary_161.jpg',79,15),(162,'Fruits Basket, Vol. 1',216,1999,NULL,80,15),(163,'Watchmen',416,1987,'uploads/cover_openlibrary_163.jpg',81,16),(164,'V for Vendetta',296,1988,'uploads/cover_openlibrary_164.jpg',81,16),(165,'Batman: The Killing Joke',64,1988,NULL,81,16),(166,'Batman: Year One',144,1987,NULL,82,16),(167,'Batman: The Dark Knight Returns',224,1986,NULL,82,16),(168,'The Sandman, Vol. 1: Preludes & Nocturnes',240,1989,NULL,11,16),(169,'Maus',296,1991,'uploads/cover_openlibrary_169.jpg',83,16),(170,'Persepolis',352,2000,'uploads/cover_openlibrary_170.jpg',84,16),(171,'Saga, Vol. 1',160,2012,'uploads/cover_openlibrary_171.jpg',85,16),(172,'Ms. Marvel, Vol. 1: No Normal',120,2014,NULL,86,16),(173,'Spider-Man: Life Story',240,2019,NULL,87,16),(174,'Hawkeye, Vol. 1: My Life as a Weapon',136,2013,NULL,88,16),(175,'Ahsoka',400,2016,'uploads/cover_6a29a17797e370.65165878.jpeg',89,4),(176,'Hamlet',342,1603,'uploads/cover_openlibrary_176.jpg',90,12),(177,'Macbeth',249,1606,'uploads/cover_openlibrary_177.jpg',90,12),(178,'Romeo and Juliet',336,1597,'uploads/cover_openlibrary_178.jpg',90,12),(179,'Othello',314,1604,'uploads/cover_openlibrary_179.jpg',90,12),(180,'King Lear',384,1606,'uploads/cover_openlibrary_180.jpg',90,12),(181,'A Midsummer Night\'s Dream',256,1600,'uploads/cover_openlibrary_181.jpg',90,12),(182,'The Tempest',224,1611,'uploads/cover_openlibrary_182.jpg',90,12),(183,'Much Ado About Nothing',288,1600,'uploads/cover_openlibrary_183.jpg',90,12),(184,'Twelfth Night',272,1602,'uploads/cover_openlibrary_184.jpg',90,12),(185,'Julius Caesar',256,1599,'uploads/cover_openlibrary_185.jpg',90,12),(186,'Emma',474,1815,'uploads/cover_openlibrary_186.jpg',2,12),(187,'Mansfield Park',496,1814,'uploads/cover_openlibrary_187.jpg',2,12),(188,'Northanger Abbey',288,1817,'uploads/cover_openlibrary_188.jpg',2,12),(189,'Persuasion',272,1817,'uploads/cover_openlibrary_189.jpg',2,12),(190,'A Tale of Two Cities',489,1859,'uploads/cover_openlibrary_190.jpg',44,12),(191,'David Copperfield',882,1850,'uploads/cover_openlibrary_191.jpg',44,12),(192,'Bleak House',1017,1853,'uploads/cover_openlibrary_192.jpg',44,12),(193,'A Christmas Carol',104,1843,'uploads/cover_openlibrary_193.jpg',44,12),(194,'The Count of Monte Cristo',1276,1844,'uploads/cover_openlibrary_194.jpg',91,12),(195,'The Three Musketeers',700,1844,'uploads/cover_openlibrary_195.jpg',91,12),(196,'Don Quixote',992,1605,'uploads/cover_openlibrary_196.jpg',92,12),(197,'The Odyssey',541,-700,'uploads/cover_openlibrary_197.jpg',93,12),(198,'The Iliad',683,-750,'uploads/cover_openlibrary_198.jpg',93,12),(199,'Onyx Storm',544,2025,'uploads/cover_openlibrary_199.jpg',5,2),(200,'The Two Towers',352,1954,'uploads/cover_openlibrary_200.jpg',7,2),(201,'The Return of the King',416,1955,'uploads/cover_openlibrary_201.jpg',7,2),(202,'The Silmarillion',365,1977,'uploads/cover_openlibrary_202.jpg',7,2),(203,'The Well of Ascension',590,2007,'uploads/cover_openlibrary_203.jpg',9,2),(204,'The Hero of Ages',572,2008,'uploads/cover_openlibrary_204.jpg',9,2),(205,'Words of Radiance',1087,2014,'uploads/cover_openlibrary_205.jpg',9,2),(206,'Oathbringer',1248,2017,'uploads/cover_openlibrary_206.jpg',9,2),(207,'Rhythm of War',1232,2020,'uploads/cover_openlibrary_207.jpg',9,2),(208,'A Storm of Swords',973,2000,'uploads/cover_openlibrary_208.jpg',3,2),(209,'A Feast for Crows',753,2005,'uploads/cover_openlibrary_209.jpg',3,2),(210,'A Dance with Dragons',1056,2011,'uploads/cover_openlibrary_210.jpg',3,2),(211,'The Wicked King',336,2019,'uploads/cover_openlibrary_211.jpg',30,2),(212,'The Queen of Nothing',308,2019,'uploads/cover_openlibrary_212.jpg',30,2),(213,'Siege and Storm',435,2013,'uploads/cover_openlibrary_213.jpg',29,2),(214,'Ruin and Rising',417,2014,'uploads/cover_openlibrary_214.jpg',29,2),(215,'Crooked Kingdom',536,2016,'uploads/cover_openlibrary_215.jpg',29,2),(216,'The Titan\'s Curse',312,2007,'uploads/cover_openlibrary_216.jpg',28,2),(217,'The Battle of the Labyrinth',361,2008,'uploads/cover_openlibrary_217.jpg',28,2),(218,'The Last Olympian',381,2009,'uploads/cover_openlibrary_218.jpg',28,2),(219,'A Wizard of Earthsea',205,1968,'uploads/cover_openlibrary_219.jpg',94,2),(220,'The Tombs of Atuan',180,1971,'uploads/cover_openlibrary_220.jpg',94,2),(221,'The Farthest Shore',223,1972,'uploads/cover_openlibrary_221.jpg',94,2),(222,'Assassin\'s Apprentice',435,1995,'uploads/cover_openlibrary_222.jpg',95,2),(223,'Royal Assassin',648,1996,'uploads/cover_openlibrary_223.jpg',95,2),(224,'Assassin\'s Quest',757,1997,'uploads/cover_openlibrary_224.jpg',95,2),(225,'The Last Wish',288,1993,NULL,96,2),(226,'Sword of Destiny',384,1992,'uploads/cover_openlibrary_226.jpg',96,2),(227,'Blood of Elves',320,1994,NULL,96,2),(228,'Uprooted',438,2015,'uploads/cover_openlibrary_228.jpg',97,2),(229,'Spinning Silver',466,2018,'uploads/cover_openlibrary_229.jpg',97,2),(230,'A Darker Shade of Magic',400,2015,'uploads/cover_openlibrary_230.jpg',98,2),(231,'A Gathering of Shadows',512,2016,'uploads/cover_openlibrary_231.jpg',98,2),(232,'A Conjuring of Light',624,2017,'uploads/cover_openlibrary_232.jpg',98,2);
/*!40000 ALTER TABLE `book` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `Genre`
--

DROP TABLE IF EXISTS `Genre`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `Genre` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `Genre`
--

LOCK TABLES `Genre` WRITE;
/*!40000 ALTER TABLE `Genre` DISABLE KEYS */;
INSERT INTO `Genre` VALUES (12,'Classic'),(16,'Comics'),(2,'Fantasy'),(6,'Historical Fiction'),(3,'History'),(10,'Horror'),(7,'Literary Fiction'),(15,'Manga'),(8,'Mystery'),(1,'Novel'),(5,'Romance'),(4,'Science Fiction'),(9,'Thriller'),(11,'Young Adult');
/*!40000 ALTER TABLE `Genre` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user`
--

DROP TABLE IF EXISTS `user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_type` enum('admin','user') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'user',
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user`
--

LOCK TABLES `user` WRITE;
/*!40000 ALTER TABLE `user` DISABLE KEYS */;
INSERT INTO `user` VALUES (1,'Paula','admin@books.test','$2y$12$eHv60MyKy6vUEycZMJ1zE.vjmLvFQxG2GJEamHlSYdCevPO2eCJam','admin'),(2,'Ambrósio Ferrero Rocher','ambrosio@apetecemealgo.pt','$2y$12$M7lIZ5yEMcbTd9JCS4Om0eCxZl8lTtQCsv8o2e8pAaib0PiWzu9e.','user');
/*!40000 ALTER TABLE `user` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_book`
--

DROP TABLE IF EXISTS `user_book`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_book` (
  `user_id` int NOT NULL,
  `book_id` int NOT NULL,
  `status` enum('want_to_read','read') COLLATE utf8mb4_unicode_ci NOT NULL,
  `rating` tinyint unsigned DEFAULT NULL,
  `comments` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`user_id`,`book_id`),
  KEY `fk_user_book_book` (`book_id`),
  CONSTRAINT `fk_user_book_book` FOREIGN KEY (`book_id`) REFERENCES `book` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_user_book_user` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_book`
--

LOCK TABLES `user_book` WRITE;
/*!40000 ALTER TABLE `user_book` DISABLE KEYS */;
INSERT INTO `user_book` VALUES (1,1,'read',5,NULL,'2026-06-10 16:38:50','2026-06-10 16:38:50'),(1,2,'read',4,NULL,'2026-06-10 16:38:38','2026-06-10 16:38:38'),(1,3,'want_to_read',NULL,NULL,'2026-06-10 16:58:08','2026-06-10 16:58:08'),(1,4,'read',4,NULL,'2026-06-10 16:38:43','2026-06-10 16:38:43'),(1,5,'want_to_read',NULL,NULL,'2026-06-10 16:39:58','2026-06-10 16:39:58'),(1,12,'read',4,NULL,'2026-06-10 16:59:05','2026-06-10 16:59:05'),(1,23,'read',5,NULL,'2026-06-10 19:50:54','2026-06-10 19:50:54'),(1,25,'read',3,NULL,'2026-06-10 16:38:28','2026-06-10 16:38:28'),(1,26,'read',3,NULL,'2026-06-10 16:39:05','2026-06-10 16:39:05'),(1,39,'read',3,NULL,'2026-06-10 19:50:33','2026-06-10 19:50:33'),(1,51,'read',4,NULL,'2026-06-10 16:39:35','2026-06-10 16:39:35'),(1,65,'read',1,'What a boring tragedy.','2026-06-10 16:41:06','2026-06-10 17:34:43'),(1,78,'read',2,NULL,'2026-06-10 19:51:08','2026-06-10 19:51:08'),(1,88,'read',4,NULL,'2026-06-10 16:58:26','2026-06-10 16:58:26'),(1,89,'read',4,NULL,'2026-06-10 16:58:38','2026-06-10 16:58:38'),(1,98,'read',1,NULL,'2026-06-10 16:39:15','2026-06-10 16:39:15'),(1,99,'want_to_read',NULL,NULL,'2026-06-10 16:39:23','2026-06-10 16:39:23'),(1,129,'read',5,NULL,'2026-06-10 17:08:56','2026-06-10 17:23:49'),(1,130,'read',3,NULL,'2026-06-10 17:10:56','2026-06-10 17:10:56'),(1,131,'read',5,NULL,'2026-06-10 17:12:22','2026-06-10 17:23:37'),(1,154,'read',4,NULL,'2026-06-10 17:37:45','2026-06-10 17:37:45'),(1,175,'read',5,NULL,'2026-06-10 17:40:16','2026-06-10 17:40:16');
/*!40000 ALTER TABLE `user_book` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping events for database 'php_paulaEsteves'
--

--
-- Dumping routines for database 'php_paulaEsteves'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-06-10 22:21:19
