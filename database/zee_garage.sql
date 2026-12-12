-- MySQL dump 10.13  Distrib 26.7.0, for macos15 (arm64)
--
-- Host: localhost    Database: zee_garage
-- ------------------------------------------------------
-- Server version	26.7.0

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
-- Table structure for table `articles`
--

DROP TABLE IF EXISTS `articles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `articles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `judul` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kategori` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ringkasan` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `konten` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `gambar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Published',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `articles_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `articles`
--

LOCK TABLES `articles` WRITE;
/*!40000 ALTER TABLE `articles` DISABLE KEYS */;
INSERT INTO `articles` VALUES (1,'Kapan Waktu Terbaik Melakukan Tune-Up & Carbon Clean?','waktu-terbaik-tune-up-carbon-clean','Tips Perawatan','Penumpukan kerak karbon di ruang bakar dapat menurunkan efisiensi bahan bakar dan membuat tarikan mesin terasa berat.','Setiap kendaraan yang beroperasi di jalanan macet perkotaan sangat rentan mengalami penumpukan kerak karbon di ruang bakar. Untuk menjaga performa mesin tetap responsif dan konsumsi bahan bakar tetap irit, disarankan melakukan Tune-Up & Carbon Clean setiap 10.000 km atau minimal 6 bulan sekali.\n\nDi Zee Garage, proses pembersihan dilakukan dengan cairan khusus dan scanner diagnostik komputerisasi sehingga aman bagi sensor dan komponen internal mesin.','images/seed/cabang-2.jpg','Published','2026-12-11 08:25:07','2026-12-11 08:25:07'),(2,'Mengenal Manfaat 4WD Dyno Tuning & ECU Remap untuk Harian','manfaat-4wd-dyno-tuning-ecu-remap','Performance Tuning','Kalibrasi ulang ECU tidak hanya untuk mobil balap, tetapi juga membuat respons throttle mobil harian jauh lebih halus dan efisien.','Banyak pemilik mobil mengira ECU Remap hanya ditujukan untuk kebutuhan lintasan balap. Padahal, optimasi mapping bahan bakar dan pengapian sesuai kualitas BBM di Indonesia dapat meningkatkan torsi pada putaran bawah hingga menengah.\n\nDengan mesin Dyno Test 4WD di Zee Garage BSD City, hasil tenaga dan air-fuel ratio diukur secara presisi dan aman untuk penggunaan harian.','images/seed/cabang-1.jpg','Published','2026-12-11 08:25:07','2026-12-11 08:25:07'),(3,'Perawatan Sistem Pengereman & Kaki-Kaki Sebelum Perjalanan Jauh','perawatan-pengereman-kaki-kaki-perjalanan-jauh','Tips Berkendara','Pemeriksaan ketebalan kampas rem, minyak rem, serta spooring 3D wajib dilakukan sebelum menempuh perjalanan antarkota.','Keselamatan berkendara jarak jauh sangat bergantung pada kondisi sistem pengereman dan suspensi. Getaran pada setir saat kecepatan tinggi atau bunyi saat melewati jalan bergelombang merupakan tanda kaki-kaki memerlukan pengecekan segera.\n\nSeluruh cabang Zee Garage dilengkapi alat Spooring 3D dan inspeksi suspensi 24 titik untuk memastikan kenyamanan dan keamanan kendaraan Anda.','images/seed/cabang-3.jpg','Published','2026-12-11 08:25:07','2026-12-11 08:25:07'),(4,'Pembukaan Layanan EV & Hybrid Diagnostic di Cabang Puri Indah','layanan-ev-hybrid-diagnostic-puri-indah','Info Cabang','Zee Garage Puri Indah kini menyediakan pit khusus pengecekan baterai tegangan tinggi, inverter, dan sistem pendingin kendaraan listrik.','Menjawab pertumbuhan pesat kendaraan listrik dan hybrid di Jabodetabek, Zee Garage Puri Indah resmi menghadirkan fasilitas diagnostik khusus EV & Hybrid yang ditangani teknisi bersertifikasi high-voltage safety.','images/seed/cabang-6.jpg','Published','2026-12-11 08:25:07','2026-12-11 08:25:07');
/*!40000 ALTER TABLE `articles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache_locks`
--

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `company_profiles`
--

DROP TABLE IF EXISTS `company_profiles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `company_profiles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_perusahaan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tagline` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `telepon` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `logo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `jam_operasional` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Senin - Sabtu: 08.00 - 18.00 WIB',
  `tentang` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `visi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `misi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `company_profiles`
--

LOCK TABLES `company_profiles` WRITE;
/*!40000 ALTER TABLE `company_profiles` DISABLE KEYS */;
INSERT INTO `company_profiles` VALUES (1,'Zee Garage','Performa Maksimal, Perawatan Total untuk Kendaraan Anda','+62 811-9876-001','cs@zeegarage.co.id',NULL,'Jl. BSD Grand Boulevard Kav. Commercial No. 01, BSD City, Tangerang Selatan','Senin - Sabtu: 08.00 - 18.00 WIB','Zee Garage berawal dari semangat para antusias otomotif dan teknisi mesin yang ingin menghadirkan layanan perawatan kendaraan bermotor tanpa rasa khawatir. Kami mengedepankan keterbukaan estimasi biaya, alat uji diagnostik terkomputerisasi, serta kecepatan pengerjaan di seluruh cabang resmi kami.','Menjadi jaringan bengkel modern dan pusat performance tuning nomor satu di Indonesia yang terpercaya melalui inovasi diagnostik komputerisasi presisi, integritas tinggi, dan kepuasan pelanggan seutuhnya.','Menyediakan servis standar dealer resmi dengan biaya transparan dan terjangkau.\nMenjamin kualitas teknisi melalui sertifikasi berkala EFI, remap, dan perawatan EV.\nMenjamin ketersediaan suku cadang 100% asli dan fasilitas servis yang nyaman.','2026-12-11 08:25:07','2026-12-11 08:25:07');
/*!40000 ALTER TABLE `company_profiles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `contact_messages`
--

DROP TABLE IF EXISTS `contact_messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `contact_messages` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `telepon` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `cabang_tujuan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pesan` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `contact_messages`
--

LOCK TABLES `contact_messages` WRITE;
/*!40000 ALTER TABLE `contact_messages` DISABLE KEYS */;
/*!40000 ALTER TABLE `contact_messages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `failed_jobs`
--

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `galleries`
--

DROP TABLE IF EXISTS `galleries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `galleries` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `judul` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kategori` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `gambar` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Tampil',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `galleries`
--

LOCK TABLES `galleries` WRITE;
/*!40000 ALTER TABLE `galleries` DISABLE KEYS */;
INSERT INTO `galleries` VALUES (1,'Workshop & Pit Servis Modern BSD City','Workshop','Area servis utama dengan lift hidrolik kapasitas tinggi dan pencahayaan standar dealership.','images/seed/cabang-1.jpg','Tampil','2026-12-11 08:25:07','2026-12-11 08:25:07'),(2,'Kalibrasi & Diagnostik Mesin Presisi','Dyno Tuning','Pengecekan sensor dan kalibrasi performa mesin menggunakan scanner komputerisasi.','images/seed/workshop-11.jpg','Tampil','2026-12-11 08:25:07','2026-12-11 08:25:07'),(3,'Perawatan Kaki-Kaki & Big Brake Kit','Kaki-Kaki','Instalasi sistem pengereman performa tinggi dan penyetelan suspensi presisi.','images/seed/cabang-5.jpg','Tampil','2026-12-11 08:25:07','2026-12-11 08:25:07'),(4,'Detailing & Nano Ceramic Coating Studio','Detailing','Ruang bebas debu khusus untuk poles bodi dan aplikasi proteksi cat Nano Ceramic 9H+.','images/seed/cabang-8.jpg','Tampil','2026-12-11 08:25:07','2026-12-11 08:25:07');
/*!40000 ALTER TABLE `galleries` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `garages`
--

DROP TABLE IF EXISTS `garages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `garages` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_cabang` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kota` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `telepon` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jam_operasional` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `spesialisasi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `gambar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Aktif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `garages`
--

LOCK TABLES `garages` WRITE;
/*!40000 ALTER TABLE `garages` DISABLE KEYS */;
INSERT INTO `garages` VALUES (1,'Zee Garage BSD City','Tangerang Selatan','Jl. BSD Grand Boulevard Kav. Commercial No. 01, BSD City','0811-9876-001','07.30 - 20.00 WIB','Supercar & ECU Remapping','images/seed/cabang-1.jpg','Aktif','2026-12-11 08:25:07','2026-12-11 08:25:07'),(2,'Zee Garage Bintaro','Tangerang Selatan','Jl. Bintaro Utama Sektor 7 No. 25, Bintaro Jaya','0811-9876-002','08.00 - 18.00 WIB','Suspensi & Big Brake Kit','images/seed/cabang-2.jpg','Aktif','2026-12-11 08:25:07','2026-12-11 08:25:07'),(3,'Zee Garage Pamulang','Tangerang Selatan','Jl. Surya Kencana No. 88, Pamulang Barat (Dekat UNPAM)','0811-9876-003','08.00 - 17.30 WIB','Tune-up & Servis Berkala','images/seed/cabang-3.jpg','Aktif','2026-12-11 08:25:07','2026-12-11 08:25:07'),(4,'Zee Garage Kebayoran Baru','Jakarta Selatan','Jl. Radio Dalam Raya No. 45, Kebayoran Baru','0811-9876-004','08.00 - 19.00 WIB','Spesialis Mobil Eropa (BMW & Mercy)','images/seed/cabang-4.jpg','Aktif','2026-12-11 08:25:07','2026-12-11 08:25:07'),(5,'Zee Garage Kelapa Gading','Jakarta Utara','Jl. Boulevard Barat Raya Blok LC7 No. 12','0811-9876-005','08.00 - 18.00 WIB','JDM Tuning & Custom Exhaust','images/seed/cabang-5.jpg','Aktif','2026-12-11 08:25:07','2026-12-11 08:25:07'),(6,'Zee Garage Puri Indah','Jakarta Barat','Jl. Puri Lingkar Luar No. 10B, Kembangan Selatan','0811-9876-006','08.00 - 18.00 WIB','Servis EV & Mobil Hybrid','images/seed/cabang-6.jpg','Aktif','2026-12-11 08:25:07','2026-12-11 08:25:07'),(7,'Zee Garage Cibubur','Depok','Jl. Alternatif Cibubur Km. 4 No. 16','0811-9876-007','08.00 - 17.30 WIB','SUV & 4x4 Offroad','images/seed/cabang-7.jpg','Aktif','2026-12-11 08:25:07','2026-12-11 08:25:07'),(8,'Zee Garage Dago','Bandung','Jl. Ir. H. Juanda No. 235, Dago','0811-9876-008','08.30 - 18.30 WIB','Body Works & Nano Ceramic Coating','images/seed/cabang-8.jpg','Aktif','2026-12-11 08:25:07','2026-12-11 08:25:07'),(9,'Zee Garage Semarang','Semarang','Jl. Sultan Agung No. 108, Gajahmungkur','0811-9876-009','08.00 - 17.30 WIB','Overhaul Mesin & Ganti Oli Express','images/seed/cabang-9.jpg','Aktif','2026-12-11 08:25:07','2026-12-11 08:25:07'),(10,'Zee Garage Surabaya','Surabaya','Jl. Mayjen Sungkono No. 192','0811-9876-010','08.00 - 19.00 WIB','Performance Tuning & Dyno','images/seed/cabang-10.jpg','Aktif','2026-12-11 08:25:07','2026-12-11 08:25:07');
/*!40000 ALTER TABLE `garages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `job_batches`
--

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobs`
--

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_10_16_135731_create_garages_table',1),(5,'2026_12_11_000001_create_company_profiles_table',1),(6,'2026_12_11_000002_create_articles_table',1),(7,'2026_12_11_000003_create_services_table',1),(8,'2026_12_11_000004_create_galleries_table',1),(9,'2026_12_11_000005_create_contact_messages_table',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_reset_tokens`
--

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `services`
--

DROP TABLE IF EXISTS `services`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `services` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_layanan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `harga` bigint unsigned NOT NULL DEFAULT '0',
  `fasilitas` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `gambar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Aktif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `services`
--

LOCK TABLES `services` WRITE;
/*!40000 ALTER TABLE `services` DISABLE KEYS */;
INSERT INTO `services` VALUES (1,'Servis Berkala & Tune-Up Carbon Clean','Perawatan Berkala',650000,'Oli Full Sintetik 4L, Filter Oli OEM, Pembersihan Ruang Bakar, Scan OBD-II, General Check-up 24 Titik','images/seed/cabang-3.jpg','Aktif','2026-12-11 08:25:07','2026-12-11 08:25:07'),(2,'4WD Dyno Tuning & ECU Remap Stage 1','Tuning & Remap',3500000,'Dyno Run Before-After, Custom Mapping ECU, Optimasi AFR & Ignition, Printout Grafik Horsepower & Torsi','images/seed/cabang-1.jpg','Aktif','2026-12-11 08:25:07','2026-12-11 08:25:07'),(3,'Spooring 3D, Balancing & Cek Kaki-Kaki','Kaki-Kaki & Rem',350000,'Hunter 3D Alignment, Balancing 4 Roda, Nitrogen Tyre Fill, Inspeksi Bushing, Ball Joint & Shockbreaker','images/seed/cabang-5.jpg','Aktif','2026-12-11 08:25:07','2026-12-11 08:25:07'),(4,'Nano Ceramic Coating 9H+ & Interior Detailing','Detailing & Coating',2800000,'3-Step Paint Correction, Coating 3 Layer 9H+, Deep Interior Cleaning, Engine Bay Dressing, Garansi Kilap 2 Tahun','images/seed/cabang-8.jpg','Aktif','2026-12-11 08:25:07','2026-12-11 08:25:07');
/*!40000 ALTER TABLE `services` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sessions`
--

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Admin Zee Garage','admin@zeegarage.com',NULL,'$2y$12$4ohP6PKYuvgR6gAA161W1.5wFRr3ye4Ib4D5wuzcvz3RxSZacKdUa',NULL,'2026-12-11 08:25:07','2026-12-11 08:25:07');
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

-- Dump completed on 2026-12-11 22:25:08
