-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Linux (x86_64)
--
-- Host: localhost    Database: db_spk_kuliner
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `hasil_wp`
--

DROP TABLE IF EXISTS `hasil_wp`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `hasil_wp` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `lokasi_id` int(11) NOT NULL,
  `vektor_s` double NOT NULL,
  `vektor_v` double NOT NULL,
  `peringkat` int(11) NOT NULL,
  `label_wp` enum('Layak','Pertimbangkan','Hindari') NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `lokasi_id` (`lokasi_id`),
  CONSTRAINT `fk_hasil_lokasi` FOREIGN KEY (`lokasi_id`) REFERENCES `lokasi` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=61 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `hasil_wp`
--

LOCK TABLES `hasil_wp` WRITE;
/*!40000 ALTER TABLE `hasil_wp` DISABLE KEYS */;
INSERT INTO `hasil_wp` VALUES (1,1,1.76172959,0.02035501,13,'Layak','2026-12-10 16:36:21'),(2,2,1.73205081,0.0200121,15,'Layak','2026-12-10 16:36:21'),(3,3,2.15766928,0.02492969,1,'Layak','2026-12-10 16:36:21'),(4,4,2.01317662,0.02326022,5,'Layak','2026-12-10 16:36:21'),(5,5,1.23114441,0.01422463,38,'Pertimbangkan','2026-12-10 16:36:21'),(6,6,1.68293272,0.01944459,19,'Layak','2026-12-10 16:36:21'),(7,7,2.07193321,0.02393909,4,'Layak','2026-12-10 16:36:21'),(8,8,1.41421356,0.01633981,29,'Pertimbangkan','2026-12-10 16:36:21'),(9,9,2.15766928,0.02492969,2,'Layak','2026-12-10 16:36:21'),(10,10,1.76172959,0.02035501,14,'Layak','2026-12-10 16:36:21'),(11,11,1.87836021,0.02170255,9,'Layak','2026-12-10 16:36:21'),(12,12,2.15766928,0.02492969,3,'Layak','2026-12-10 16:36:21'),(13,13,1.61606055,0.01867195,24,'Pertimbangkan','2026-12-10 16:36:21'),(14,14,1,0.01155399,52,'Hindari','2026-12-10 16:36:21'),(15,15,1.73205081,0.0200121,16,'Layak','2026-12-10 16:36:21'),(16,16,1.68293272,0.01944459,20,'Layak','2026-12-10 16:36:21'),(17,17,1.37410881,0.01587644,30,'Pertimbangkan','2026-12-10 16:36:21'),(18,18,1.28208885,0.01481324,35,'Pertimbangkan','2026-12-10 16:36:21'),(19,19,1.28208885,0.01481324,36,'Pertimbangkan','2026-12-10 16:36:21'),(20,20,1.61606055,0.01867195,25,'Pertimbangkan','2026-12-10 16:36:21'),(21,21,1.61606055,0.01867195,26,'Pertimbangkan','2026-12-10 16:36:21'),(22,22,1.68293272,0.01944459,21,'Layak','2026-12-10 16:36:21'),(23,23,1.93318204,0.02233597,6,'Layak','2026-12-10 16:36:21'),(24,24,1.1962312,0.01382124,40,'Hindari','2026-12-10 16:36:21'),(25,25,1.85636609,0.02144843,10,'Layak','2026-12-10 16:36:21'),(26,26,1.1962312,0.01382124,41,'Hindari','2026-12-10 16:36:21'),(27,27,1.93318204,0.02233597,7,'Layak','2026-12-10 16:36:21'),(28,28,1.85636609,0.02144843,11,'Layak','2026-12-10 16:36:21'),(29,29,1.85636609,0.02144843,12,'Layak','2026-12-10 16:36:21'),(30,30,1.11612317,0.01289568,45,'Hindari','2026-12-10 16:36:21'),(31,31,1.57843653,0.01823724,27,'Pertimbangkan','2026-12-10 16:36:21'),(32,32,1.35801908,0.01569054,33,'Pertimbangkan','2026-12-10 16:36:21'),(33,33,1.04137974,0.01203209,50,'Hindari','2026-12-10 16:36:21'),(34,34,1.07177346,0.01238326,48,'Hindari','2026-12-10 16:36:21'),(35,35,1.26707661,0.01463979,37,'Pertimbangkan','2026-12-10 16:36:21'),(36,36,1.68293272,0.01944459,22,'Layak','2026-12-10 16:36:21'),(37,37,1.37410881,0.01587644,31,'Pertimbangkan','2026-12-10 16:36:21'),(38,38,1.23114441,0.01422463,39,'Pertimbangkan','2026-12-10 16:36:21'),(39,39,1.135248,0.01311664,43,'Hindari','2026-12-10 16:36:21'),(40,40,1.135248,0.01311664,44,'Hindari','2026-12-10 16:36:21'),(41,41,0.87055056,0.01005833,57,'Hindari','2026-12-10 16:36:21'),(42,42,0.97164166,0.01122634,55,'Hindari','2026-12-10 16:36:21'),(43,43,1.37410881,0.01587644,32,'Pertimbangkan','2026-12-10 16:36:21'),(44,44,1.68293272,0.01944459,23,'Layak','2026-12-10 16:36:21'),(45,45,1.08447177,0.01252998,46,'Hindari','2026-12-10 16:36:21'),(46,46,0.8603571,0.00994056,58,'Hindari','2026-12-10 16:36:21'),(47,47,0.80274156,0.00927487,59,'Hindari','2026-12-10 16:36:21'),(48,48,0.74898436,0.00865376,60,'Hindari','2026-12-10 16:36:21'),(49,49,1.91054601,0.02207443,8,'Layak','2026-12-10 16:36:21'),(50,50,1.08447177,0.01252998,47,'Hindari','2026-12-10 16:36:21'),(51,51,1,0.01155399,53,'Hindari','2026-12-10 16:36:21'),(52,52,1.07177346,0.01238326,49,'Hindari','2026-12-10 16:36:21'),(53,53,1.73205081,0.0200121,17,'Layak','2026-12-10 16:36:21'),(54,54,1.73205081,0.0200121,18,'Layak','2026-12-10 16:36:21'),(55,55,1.47273336,0.01701595,28,'Pertimbangkan','2026-12-10 16:36:21'),(56,56,1.01184794,0.01169088,51,'Hindari','2026-12-10 16:36:21'),(57,57,0.93303299,0.01078025,56,'Hindari','2026-12-10 16:36:21'),(58,58,1.31950791,0.01524558,34,'Pertimbangkan','2026-12-10 16:36:21'),(59,59,1,0.01155399,54,'Hindari','2026-12-10 16:36:21'),(60,60,1.16230807,0.0134293,42,'Hindari','2026-12-10 16:36:21');
/*!40000 ALTER TABLE `hasil_wp` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `kriteria`
--

DROP TABLE IF EXISTS `kriteria`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `kriteria` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `kode` varchar(10) NOT NULL,
  `nama_kriteria` varchar(100) NOT NULL,
  `jenis` enum('Benefit','Cost') NOT NULL,
  `bobot` double NOT NULL,
  `alasan_bobot` text DEFAULT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kode` (`kode`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `kriteria`
--

LOCK TABLES `kriteria` WRITE;
/*!40000 ALTER TABLE `kriteria` DISABLE KEYS */;
INSERT INTO `kriteria` VALUES (1,'C1','Tingkat Keramaian Lalu Lintas','Benefit',20,'Makin banyak orang lewat makin bagus untuk potensi pembeli',1),(2,'C2','Ketersediaan Area Parkir','Benefit',10,'Semakin luas area parkir semakin baik kenyamanan pelanggan',1),(3,'C3','Kepadatan Pesaing Sejenis (±100 m)','Cost',10,'Narasumber menilai pesaing tidak masalah (efek sentra kuliner), bobot terkecil',1),(4,'C4','Jarak ke Gerbang Kampus','Cost',20,'Lebih dekat ke gerbang kampus lebih baik menjangkau mahasiswa',1),(5,'C5','Lebar Muka / Visibilitas Lapak','Benefit',40,'Sangat penting: makin luas makin bagus agar pembeli mudah melihat produk',1);
/*!40000 ALTER TABLE `kriteria` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `lokasi`
--

DROP TABLE IF EXISTS `lokasi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `lokasi` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `kode` varchar(10) NOT NULL,
  `nama_lokasi` varchar(150) NOT NULL,
  `area` varchar(100) NOT NULL,
  `sumber_data` varchar(50) NOT NULL DEFAULT 'Survei Tim',
  `penginput` varchar(50) NOT NULL,
  `vonis_narasumber` varchar(30) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `kode` (`kode`)
) ENGINE=InnoDB AUTO_INCREMENT=61 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `lokasi`
--

LOCK TABLES `lokasi` WRITE;
/*!40000 ALTER TABLE `lokasi` DISABLE KEYS */;
INSERT INTO `lokasi` VALUES (1,'L01','Pujasera Gerbang Belakang UIN','Sampel Wawancara','Wawancara Narasumber','Taufiq','Layak','2026-12-10 16:36:21'),(2,'L02','Maliki Plaza','Sampel Wawancara','Wawancara Narasumber','Taufiq','Pertimbangkan','2026-12-10 16:36:21'),(3,'L03','Halaman Parkir Gedung D Kampus UIN','Sampel Wawancara','Wawancara Narasumber','Taufiq','Layak','2026-12-10 16:36:21'),(4,'L04','Lahan Parkir Sport Center UIN Maalang','Sampel Wawancara','Wawancara Narasumber','Taufiq','Layak','2026-12-10 16:36:21'),(5,'L05','Lokasi Parkir Di Bawah Gedung Perpustakaan UIN','Sampel Wawancara','Wawancara Narasumber','Taufiq','Pertimbangkan','2026-12-10 16:36:21'),(6,'L06','Taman Merjosari','Sampel Wawancara','Wawancara Narasumber','Taufiq','Layak','2026-12-10 16:36:21'),(7,'L07','Gerbang Depan UIN Malang','Sampel Wawancara','Wawancara Narasumber','Taufiq','Layak','2026-12-10 16:36:21'),(8,'L08','Pujasera Kebon Ndeso','Sampel Wawancara','Wawancara Narasumber','Taufiq','Layak','2026-12-10 16:36:21'),(9,'L09','Lahan Depan Bento KOPI','Sampel Wawancara','Wawancara Narasumber','Taufiq','Layak','2026-12-10 16:36:21'),(10,'L10','Ruko di Gerbang Depan UIN','Sampel Wawancara','Wawancara Narasumber','Taufiq','Layak','2026-12-10 16:36:21'),(11,'L11','Lahan Parkir di depan alfamart JL.Gajayana no 20','Sekitar Gajayana','Survei Tim','Taufiq',NULL,'2026-12-10 16:36:21'),(12,'L12','Ruko di depan perumahan Istana Gajayana','Sekitar Gajayana','Survei Tim','Taufiq',NULL,'2026-12-10 16:36:21'),(13,'L13','Ruko Di Sekitar jalan simpang gajayana','Sekitar Gajayana','Survei Tim','Taufiq',NULL,'2026-12-10 16:36:21'),(14,'L14','Ruko Sebelum lampu merah Jalan Gajayana no 12','Sekitar Gajayana','Survei Tim','Taufiq',NULL,'2026-12-10 16:36:21'),(15,'L15','Rumah Kosong Di depan Jl simpang gajayana / Jl Gajayana no 5','Sekitar Gajayana','Survei Tim','Taufiq',NULL,'2026-12-10 16:36:21'),(16,'L16','Rujak Ndower Sigura - Gura','Sekitar Sumbersari','Survei Tim','Erlangga',NULL,'2026-12-10 16:36:21'),(17,'L17','Bakso Cak Cull Sigura - Gura','Sekitar Sumbersari','Survei Tim','Erlangga',NULL,'2026-12-10 16:36:21'),(18,'L18','Ruko bekas Bakso UB Sigura - Gura','Sekitar Sumbersari','Survei Tim','Erlangga',NULL,'2026-12-10 16:36:21'),(19,'L19','Ruko di Depan Aston Hotel','Sekitar Sumbersari','Survei Tim','Erlangga',NULL,'2026-12-10 16:36:21'),(20,'L20','Padang Murah Sigura - Gura','Sekitar Sumbersari','Survei Tim','Erlangga',NULL,'2026-12-10 16:36:21'),(21,'L21','Cobek Kitchen Sigura - Gura','Sekitar Sumbersari','Survei Tim','Erlangga',NULL,'2026-12-10 16:36:21'),(22,'L22','Ruko Mixue Sigura - Gura','Sekitar Sumbersari','Survei Tim','Erlangga',NULL,'2026-12-10 16:36:21'),(23,'L23','Lahan Indomaret Sigura - Gura','Sekitar Sumbersari','Survei Tim','Erlangga',NULL,'2026-12-10 16:36:21'),(24,'L24','Lahan Sebelah Indomaret Sigura - Gura','Sekitar Sumbersari','Survei Tim','Erlangga',NULL,'2026-12-10 16:36:21'),(25,'L25','Ruko Soto Gunung Mbah Djie Sigura - Gura','Sekitar Sumbersari','Survei Tim','Erlangga',NULL,'2026-12-10 16:36:21'),(26,'L26','Teras rumah depan Masjid Muhajirin Sigura - Gura','Sekitar Sumbersari','Survei Tim','Erlangga',NULL,'2026-12-10 16:36:21'),(27,'L27','RedDoorz sebelah Masjid Muhajirin','Sekitar Sumbersari','Survei Tim','Erlangga',NULL,'2026-12-10 16:36:21'),(28,'L28','Ruko depan RedDoorz Sigura - Gura','Sekitar Sumbersari','Survei Tim','Erlangga',NULL,'2026-12-10 16:36:21'),(29,'L29','Ruko sebelah Kampus ITN','Sekitar Sumbersari','Survei Tim','Erlangga',NULL,'2026-12-10 16:36:21'),(30,'L30','Ruko depan Kampus ITN','Sekitar Sumbersari','Survei Tim','Erlangga',NULL,'2026-12-10 16:36:21'),(31,'L31','Jl.Bandung Gacoan dekat UM','Sekitar Dinoyo','Survei Tim','Geraldy',NULL,'2026-12-10 16:36:21'),(32,'L32','Jalan Dekat Gerbang Watugong UB','Sekitar Dinoyo','Survei Tim','Geraldy',NULL,'2026-12-10 16:36:21'),(33,'L33','Sebelah pintu masuk/keluar Mall Dinoyo City Jl. MT. Haryono','Sekitar Dinoyo','Survei Tim','Geraldy',NULL,'2026-12-10 16:36:21'),(34,'L34','Halaman Rumah / Lapak di Jl. Kerto Raharjo','Sekitar Dinoyo','Survei Tim','Geraldy',NULL,'2026-12-10 16:36:21'),(35,'L35','Depan pintu masuk Pasar Dinoyo','Sekitar Dinoyo','Survei Tim','Geraldy',NULL,'2026-12-10 16:36:21'),(36,'L36','Ruko sebelah RS Universitas Brawijaya (RSUB)','Sekitar Dinoyo','Survei Tim','Geraldy',NULL,'2026-12-10 16:36:21'),(37,'L37','Seberang Bank BRI / BCA KCP Dinoyo','Sekitar Dinoyo','Survei Tim','Geraldy',NULL,'2026-12-10 16:36:21'),(38,'L38','Sebelah warung / fotokopian Jl. MT. Haryono Gang 8','Sekitar Dinoyo','Survei Tim','Geraldy',NULL,'2026-12-10 16:36:21'),(39,'L39','Ruko / lapak dekat Masjid Jami\' Al-Hidayah','Sekitar Dinoyo','Survei Tim','Geraldy',NULL,'2026-12-10 16:36:21'),(40,'L40','Ruko dekat SDN Dinoyo 2 perempatan Jl. Joyo Raharjo','Sekitar Dinoyo','Survei Tim','Geraldy',NULL,'2026-12-10 16:36:21'),(41,'L41','Kios Jl. MT. Haryono Gang 3 dekat area kos dalam','Sekitar Dinoyo','Survei Tim','Geraldy',NULL,'2026-12-10 16:36:21'),(42,'L42','Kios dekat area tunggu ojol/halte Jl. MT. Haryono','Sekitar Dinoyo','Survei Tim','Geraldy',NULL,'2026-12-10 16:36:21'),(43,'L43','Pelataran dekat Indomaret/Alfamart pertigaan Jl. Tata Surya','Sekitar Dinoyo','Survei Tim','Geraldy',NULL,'2026-12-10 16:36:21'),(44,'L44','Ruko dekat Simpang Empat McDonald\'s Dinoyo','Sekitar Dinoyo','Survei Tim','Geraldy',NULL,'2026-12-10 16:36:21'),(45,'L45','Kios / ruko dekat SPBU Dinoyo / Jembatan Dinoyo','Sekitar Dinoyo','Survei Tim','Geraldy',NULL,'2026-12-10 16:36:21'),(46,'L46','Pujasera sebelah Warung Azmi','Sekitar Sigura-gura & Watugong','Survei Tim','Sofwan',NULL,'2026-12-10 16:36:21'),(47,'L47','Trotoar dekat Omah Teras Malang','Sekitar Sigura-gura & Watugong','Survei Tim','Sofwan',NULL,'2026-12-10 16:36:21'),(48,'L48','Depan Citra Kendedes Cake & Bakery','Sekitar Sigura-gura & Watugong','Survei Tim','Sofwan',NULL,'2026-12-10 16:36:21'),(49,'L49','Ruko sebeleah Pisang Keju 89 Sigura-gura','Sekitar Sigura-gura & Watugong','Survei Tim','Sofwan',NULL,'2026-12-10 16:36:21'),(50,'L50','Pujasera depan Alam Nirwana Residence','Sekitar Sigura-gura & Watugong','Survei Tim','Sofwan',NULL,'2026-12-10 16:36:21'),(51,'L51','Stand depan Griya Vauza Tamma','Sekitar Sigura-gura & Watugong','Survei Tim','Sofwan',NULL,'2026-12-10 16:36:21'),(52,'L52','Stand depan Soto Rempah','Sekitar Sigura-gura & Watugong','Survei Tim','Sofwan',NULL,'2026-12-10 16:36:21'),(53,'L53','Ruko sebelah Quest Car Audio Malang','Sekitar Sigura-gura & Watugong','Survei Tim','Sofwan',NULL,'2026-12-10 16:36:21'),(54,'L54','Rulo sebelah Lalapan Cak Siman','Sekitar Sigura-gura & Watugong','Survei Tim','Sofwan',NULL,'2026-12-10 16:36:21'),(55,'L55','Ruko sebelah Lapis Tugu Malang','Sekitar Sigura-gura & Watugong','Survei Tim','Sofwan',NULL,'2026-12-10 16:36:21'),(56,'L56','Kantin Juwita','Sekitar Sigura-gura & Watugong','Survei Tim','Sofwan',NULL,'2026-12-10 16:36:21'),(57,'L57','Pujasera  depan Karisma Academy','Sekitar Sigura-gura & Watugong','Survei Tim','Sofwan',NULL,'2026-12-10 16:36:21'),(58,'L58','Stand di Jl. Kertosentono','Sekitar Sigura-gura & Watugong','Survei Tim','Sofwan',NULL,'2026-12-10 16:36:21'),(59,'L59','Tempat makan di Jl. Watugong 2','Sekitar Sigura-gura & Watugong','Survei Tim','Sofwan',NULL,'2026-12-10 16:36:21'),(60,'L60','Stand depan / seberang SDN Ketawanggede','Sekitar Sigura-gura & Watugong','Survei Tim','Sofwan',NULL,'2026-12-10 16:36:21');
/*!40000 ALTER TABLE `lokasi` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `penilaian_lokasi`
--

DROP TABLE IF EXISTS `penilaian_lokasi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `penilaian_lokasi` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `lokasi_id` int(11) NOT NULL,
  `kriteria_id` int(11) NOT NULL,
  `nilai` tinyint(4) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_lokasi_kriteria` (`lokasi_id`,`kriteria_id`),
  KEY `fk_nilai_kriteria` (`kriteria_id`),
  CONSTRAINT `fk_nilai_kriteria` FOREIGN KEY (`kriteria_id`) REFERENCES `kriteria` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_nilai_lokasi` FOREIGN KEY (`lokasi_id`) REFERENCES `lokasi` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=301 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `penilaian_lokasi`
--

LOCK TABLES `penilaian_lokasi` WRITE;
/*!40000 ALTER TABLE `penilaian_lokasi` DISABLE KEYS */;
INSERT INTO `penilaian_lokasi` VALUES (1,1,1,3),(2,1,2,2),(3,1,3,1),(4,1,4,1),(5,1,5,2),(6,2,1,1),(7,2,2,3),(8,2,3,1),(9,2,4,1),(10,2,5,3),(11,3,1,3),(12,3,2,3),(13,3,3,1),(14,3,4,1),(15,3,5,3),(16,4,1,3),(17,4,2,3),(18,4,3,2),(19,4,4,1),(20,4,5,3),(21,5,1,2),(22,5,2,2),(23,5,3,1),(24,5,4,1),(25,5,5,1),(26,6,1,3),(27,6,2,3),(28,6,3,3),(29,6,4,2),(30,6,5,3),(31,7,1,3),(32,7,2,2),(33,7,3,1),(34,7,4,1),(35,7,5,3),(36,8,1,2),(37,8,2,2),(38,8,3,1),(39,8,4,2),(40,8,5,2),(41,9,1,3),(42,9,2,3),(43,9,3,1),(44,9,4,1),(45,9,5,3),(46,10,1,3),(47,10,2,2),(48,10,3,1),(49,10,4,1),(50,10,5,2),(51,11,1,3),(52,11,2,3),(53,11,3,1),(54,11,4,2),(55,11,5,3),(56,12,1,3),(57,12,2,3),(58,12,3,1),(59,12,4,1),(60,12,5,3),(61,13,1,3),(62,13,2,2),(63,13,3,3),(64,13,4,2),(65,13,5,3),(66,14,1,3),(67,14,2,1),(68,14,3,1),(69,14,4,3),(70,14,5,1),(71,15,1,3),(72,15,2,3),(73,15,3,1),(74,15,4,3),(75,15,5,3),(76,16,1,3),(77,16,2,3),(78,16,3,3),(79,16,4,2),(80,16,5,3),(81,17,1,3),(82,17,2,2),(83,17,3,3),(84,17,4,2),(85,17,5,2),(86,18,1,3),(87,18,2,1),(88,18,3,3),(89,18,4,2),(90,18,5,2),(91,19,1,3),(92,19,2,1),(93,19,3,3),(94,19,4,2),(95,19,5,2),(96,20,1,3),(97,20,2,2),(98,20,3,3),(99,20,4,2),(100,20,5,3),(101,21,1,3),(102,21,2,2),(103,21,3,3),(104,21,4,2),(105,21,5,3),(106,22,1,3),(107,22,2,2),(108,22,3,2),(109,22,4,2),(110,22,5,3),(111,23,1,3),(112,23,2,3),(113,23,3,3),(114,23,4,1),(115,23,5,3),(116,24,1,3),(117,24,2,2),(118,24,3,3),(119,24,4,1),(120,24,5,1),(121,25,1,3),(122,25,2,2),(123,25,3,3),(124,25,4,1),(125,25,5,3),(126,26,1,3),(127,26,2,2),(128,26,3,3),(129,26,4,1),(130,26,5,1),(131,27,1,3),(132,27,2,3),(133,27,3,3),(134,27,4,1),(135,27,5,3),(136,28,1,3),(137,28,2,2),(138,28,3,3),(139,28,4,1),(140,28,5,3),(141,29,1,3),(142,29,2,2),(143,29,3,3),(144,29,4,1),(145,29,5,3),(146,30,1,3),(147,30,2,1),(148,30,3,3),(149,30,4,1),(150,30,5,1),(151,31,1,3),(152,31,2,2),(153,31,3,3),(154,31,4,1),(155,31,5,2),(156,32,1,2),(157,32,2,1),(158,32,3,3),(159,32,4,1),(160,32,5,2),(161,33,1,3),(162,33,2,2),(163,33,3,3),(164,33,4,2),(165,33,5,1),(166,34,1,2),(167,34,2,1),(168,34,3,2),(169,34,4,1),(170,34,5,1),(171,35,1,2),(172,35,2,2),(173,35,3,3),(174,35,4,2),(175,35,5,2),(176,36,1,3),(177,36,2,3),(178,36,3,3),(179,36,4,2),(180,36,5,3),(181,37,1,3),(182,37,2,2),(183,37,3,3),(184,37,4,2),(185,37,5,2),(186,38,1,2),(187,38,2,1),(188,38,3,2),(189,38,4,2),(190,38,5,2),(191,39,1,1),(192,39,2,2),(193,39,3,1),(194,39,4,3),(195,39,5,2),(196,40,1,1),(197,40,2,2),(198,40,3,1),(199,40,4,3),(200,40,5,2),(201,41,1,1),(202,41,2,1),(203,41,3,1),(204,41,4,2),(205,41,5,1),(206,42,1,3),(207,42,2,1),(208,42,3,3),(209,42,4,2),(210,42,5,1),(211,43,1,3),(212,43,2,2),(213,43,3,3),(214,43,4,2),(215,43,5,2),(216,44,1,3),(217,44,2,2),(218,44,3,2),(219,44,4,2),(220,44,5,3),(221,45,1,3),(222,45,2,2),(223,45,3,2),(224,45,4,2),(225,45,5,1),(226,46,1,1),(227,46,2,2),(228,46,3,1),(229,46,4,3),(230,46,5,1),(231,47,1,1),(232,47,2,1),(233,47,3,1),(234,47,4,3),(235,47,5,1),(236,48,1,1),(237,48,2,1),(238,48,3,2),(239,48,4,3),(240,48,5,1),(241,49,1,2),(242,49,2,2),(243,49,3,1),(244,49,4,1),(245,49,5,3),(246,50,1,3),(247,50,2,2),(248,50,3,2),(249,50,4,2),(250,50,5,1),(251,51,1,2),(252,51,2,1),(253,51,3,1),(254,51,4,2),(255,51,5,1),(256,52,1,2),(257,52,2,2),(258,52,3,1),(259,52,4,2),(260,52,5,1),(261,53,1,2),(262,53,2,3),(263,53,3,1),(264,53,4,2),(265,53,5,3),(266,54,1,2),(267,54,2,3),(268,54,3,1),(269,54,4,2),(270,54,5,3),(271,55,1,2),(272,55,2,3),(273,55,3,1),(274,55,4,2),(275,55,5,2),(276,56,1,3),(277,56,2,1),(278,56,3,2),(279,56,4,2),(280,56,5,1),(281,57,1,2),(282,57,2,1),(283,57,3,2),(284,57,4,2),(285,57,5,1),(286,58,1,2),(287,58,2,2),(288,58,3,2),(289,58,4,2),(290,58,5,2),(291,59,1,2),(292,59,2,1),(293,59,3,1),(294,59,4,2),(295,59,5,1),(296,60,1,3),(297,60,2,1),(298,60,3,2),(299,60,4,1),(300,60,5,1);
/*!40000 ALTER TABLE `penilaian_lokasi` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `riwayat_analisis`
--

DROP TABLE IF EXISTS `riwayat_analisis`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `riwayat_analisis` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `nama_calon` varchar(150) NOT NULL,
  `c1` tinyint(4) NOT NULL,
  `c2` tinyint(4) NOT NULL,
  `c3` tinyint(4) NOT NULL,
  `c4` tinyint(4) NOT NULL,
  `c5` tinyint(4) NOT NULL,
  `vektor_s` double NOT NULL,
  `label_wp` varchar(30) NOT NULL,
  `prediksi_ai` varchar(30) NOT NULL,
  `probabilitas_json` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_riwayat_user` (`user_id`),
  CONSTRAINT `fk_riwayat_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `riwayat_analisis`
--

LOCK TABLES `riwayat_analisis` WRITE;
/*!40000 ALTER TABLE `riwayat_analisis` DISABLE KEYS */;
/*!40000 ALTER TABLE `riwayat_analisis` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `skala_kriteria`
--

DROP TABLE IF EXISTS `skala_kriteria`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `skala_kriteria` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `kriteria_id` int(11) NOT NULL,
  `nilai` tinyint(4) NOT NULL,
  `label_skala` varchar(120) NOT NULL,
  `keterangan` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_kriteria_nilai` (`kriteria_id`,`nilai`),
  CONSTRAINT `fk_skala_kriteria` FOREIGN KEY (`kriteria_id`) REFERENCES `kriteria` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `skala_kriteria`
--

LOCK TABLES `skala_kriteria` WRITE;
/*!40000 ALTER TABLE `skala_kriteria` DISABLE KEYS */;
INSERT INTO `skala_kriteria` VALUES (1,1,1,'Sepi (<20 orang/jam)','Arus pejalan kaki dan kendaraan sangat rendah'),(2,1,2,'Ramai jam makan (20–60 orang/jam)','Ramai pada jam berangkat/pulang kuliah dan makan siang'),(3,1,3,'Ramai seharian (>60 orang/jam)','Arus lalu lintas padat hampir sepanjang hari'),(4,2,1,'Sulit / memakan badan jalan','Tidak tersedia lahan parkir khusus'),(5,2,2,'Muat motor aman (mobil sulit)','Cukup untuk parkir beberapa sepeda motor'),(6,2,3,'Muat motor & mobil aman','Halaman luas memadai untuk motor dan mobil'),(7,3,1,'Sedikit (0–1 usaha sejenis)','Persaingan kuliner dalam radius 100 m masih longgar'),(8,3,2,'Sedang (2–3 usaha sejenis)','Terdapat beberapa usaha kuliner di sekitar titik'),(9,3,3,'Padat (>3 usaha sejenis)','Kawasan kuliner padat dengan banyak pesaing'),(10,4,1,'Dekat (<300 meter)','Jarak jalan kaki sangat dekat dari gerbang kampus'),(11,4,2,'Sedang (300 meter – 1 km)','Masih terjangkau jalan kaki ringan atau kendaraan singkat'),(12,4,3,'Jauh (>1 km)','Membutuhkan kendaraan dari area kampus utama'),(13,5,1,'Sempit (<2,5 meter)','Muka lapak sempit atau kurang terlihat dari jalan'),(14,5,2,'Sedang (2,5 – 4 meter)','Lebar lapak standar kios tunggal'),(15,5,3,'Lebar & terlihat jelas (>4 meter)','Tampak depan lebar, terbuka, dan mudah dikenali');
/*!40000 ALTER TABLE `skala_kriteria` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `nim` varchar(25) DEFAULT NULL,
  `role` enum('admin','user','penilai','pimpinan') NOT NULL DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'admin','pbkdf2:sha256:1000000$bMCgb3UouNJQNYhW$d8e78b0c2d59af8fd3825158d66a9a80f3133391c10ee8f78e1668e450b725d1','Muhammad Taufiq Muzakky','240605110077','admin','2026-12-10 16:36:21'),(2,'penilai','pbkdf2:sha256:1000000$wJd1Gcz34o3jBfMm$b2de216ad1d1edecef55b9f93bf7d23b94738a147148f2409bbfcb7daa277e3b','Tim Surveior Lapangan','240605110079','penilai','2026-12-10 16:36:21'),(3,'pimpinan','pbkdf2:sha256:1000000$PlA8KzpgjikfEUEJ$1d83b5a162b685ae1f535b67f94c70ae83d60fb67db770ea98c62f4c5a2c24a9','Fajri (Pengelola Toko Buah Segar)','-','pimpinan','2026-12-10 16:36:21'),(4,'user','$2y$10$oK3v6AyiYjcdhJoHqUnkeuCQluuyew59yoA1dBo00dNmLzkubi1Ru','Pelaku Usaha Kuliner',NULL,'user','2026-12-10 18:02:05');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-11  2:17:59
