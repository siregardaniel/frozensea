/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19  Distrib 10.11.14-MariaDB, for debian-linux-gnu (x86_64)
--
-- Host: 127.0.0.1    Database: frozensea
-- ------------------------------------------------------
-- Server version	10.11.14-MariaDB-0ubuntu0.24.04.1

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
-- Table structure for table `cart_items`
--

DROP TABLE IF EXISTS `cart_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cart_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `cart_id` bigint(20) unsigned NOT NULL,
  `product_id` bigint(20) unsigned NOT NULL,
  `quantity` int(10) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `cart_items_cart_id_product_id_unique` (`cart_id`,`product_id`),
  KEY `cart_items_product_id_foreign` (`product_id`),
  CONSTRAINT `cart_items_cart_id_foreign` FOREIGN KEY (`cart_id`) REFERENCES `carts` (`id`) ON DELETE CASCADE,
  CONSTRAINT `cart_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cart_items`
--

LOCK TABLES `cart_items` WRITE;
/*!40000 ALTER TABLE `cart_items` DISABLE KEYS */;
/*!40000 ALTER TABLE `cart_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `carts`
--

DROP TABLE IF EXISTS `carts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `carts` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `carts_user_id_unique` (`user_id`),
  CONSTRAINT `carts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `carts`
--

LOCK TABLES `carts` WRITE;
/*!40000 ALTER TABLE `carts` DISABLE KEYS */;
/*!40000 ALTER TABLE `carts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `categories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categories_name_unique` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES
(1,'Ikan','Fillet dan potongan ikan laut pilihan yang dibekukan cepat (IQF) untuk menjaga kesegaran dan nutrisi.','2026-12-29 08:51:37','2026-12-29 08:51:37'),
(2,'Udang','Udang windu, vannamei, dan udang kupas beku berkualitas ekspor, siap diolah untuk berbagai hidangan.','2026-12-29 08:51:37','2026-12-29 08:51:37'),
(3,'Cumi','Cumi tube kupas bersih dan cumi ring segar beku dengan tekstur kenyal alami tanpa bahan pengawet.','2026-12-29 08:51:37','2026-12-29 08:51:37'),
(4,'Kepiting','Kaki kepiting dan rajungan beku kaya daging manis, higienis dan praktis disajikan.','2026-12-29 08:51:37','2026-12-29 08:51:37'),
(5,'Kerang','Scallop dan kerang pilihan yang telah dibersihkan dan dibekukan langsung dari perairan dingin.','2026-12-29 08:51:37','2026-12-29 08:51:37'),
(6,'Seafood lainnya','Paket campuran seafood beku dan aneka hasil laut legal pilihan untuk kebutuhan rumah tangga dan kuliner.','2026-12-29 08:51:37','2026-12-29 08:51:37');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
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
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES
(1,'2014_10_12_000000_create_users_table',1),
(2,'2014_10_12_100000_create_password_reset_tokens_table',1),
(3,'2019_08_19_000000_create_failed_jobs_table',1),
(4,'2019_12_14_000001_create_personal_access_tokens_table',1),
(5,'2026_01_01_000001_create_categories_table',1),
(6,'2026_01_01_000002_create_products_table',1),
(7,'2026_01_01_000003_create_carts_table',1),
(8,'2026_01_01_000004_create_cart_items_table',1),
(9,'2026_01_01_000005_create_orders_table',1),
(10,'2026_01_01_000006_create_order_items_table',1),
(11,'2026_01_01_000007_create_payments_table',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_items`
--

DROP TABLE IF EXISTS `order_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `order_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint(20) unsigned NOT NULL,
  `product_id` bigint(20) unsigned NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `quantity` int(10) unsigned NOT NULL,
  `price` bigint(20) unsigned NOT NULL,
  `subtotal` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `order_items_order_id_foreign` (`order_id`),
  KEY `order_items_product_id_foreign` (`product_id`),
  CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `order_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_items`
--

LOCK TABLES `order_items` WRITE;
/*!40000 ALTER TABLE `order_items` DISABLE KEYS */;
INSERT INTO `order_items` VALUES
(1,1,1,'Fillet Salmon Atlantik Norwegia',2,145000,290000,'2026-12-29 08:51:37','2026-12-29 08:51:37'),
(2,1,4,'Udang Windu Jumbo (Tiger Prawn)',1,135000,135000,'2026-12-29 08:51:37','2026-12-29 08:51:37'),
(3,2,10,'Hokkaido Sea Scallop Kupas',1,165000,165000,'2026-12-29 08:51:37','2026-12-29 08:51:37'),
(4,2,6,'Cumi Tube Kupas Bersih',1,68000,68000,'2026-12-29 08:51:37','2026-12-29 08:51:37'),
(5,3,12,'Paket Seafood Mix Komplit',2,155000,310000,'2026-12-29 08:51:37','2026-12-29 08:51:37'),
(6,4,1,'Fillet Salmon Atlantik Norwegia',1,145000,145000,'2026-12-29 08:51:37','2026-12-29 08:51:37');
/*!40000 ALTER TABLE `order_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `orders` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `order_number` varchar(50) NOT NULL,
  `order_date` datetime NOT NULL,
  `recipient_name` varchar(255) NOT NULL,
  `recipient_phone` varchar(30) NOT NULL,
  `shipping_address` text NOT NULL,
  `total_amount` bigint(20) unsigned NOT NULL,
  `status` enum('Menunggu Pembayaran','Menunggu Verifikasi','Diproses','Dikirim','Selesai','Dibatalkan') NOT NULL DEFAULT 'Menunggu Pembayaran',
  `cancelled_at` timestamp NULL DEFAULT NULL,
  `cancel_reason` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `orders_order_number_unique` (`order_number`),
  KEY `orders_user_id_status_index` (`user_id`,`status`),
  KEY `orders_order_date_index` (`order_date`),
  CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `orders`
--

LOCK TABLES `orders` WRITE;
/*!40000 ALTER TABLE `orders` DISABLE KEYS */;
INSERT INTO `orders` VALUES
(1,2,'FS-20261225-0001','2026-12-25 08:51:37','Budi Santoso','081234567890','Jl. Melati Indah No. 45, Kebayoran Baru, Jakarta Selatan',425000,'Selesai',NULL,NULL,'2026-12-29 08:51:37','2026-12-29 08:51:37'),
(2,3,'FS-20261227-0002','2026-12-27 08:51:37','Siti Rahmawati','081398765432','Jl. Diponegoro No. 88, Citarum, Bandung',233000,'Diproses',NULL,NULL,'2026-12-29 08:51:37','2026-12-29 08:51:37'),
(3,2,'FS-20261229-0003','2026-12-29 05:51:37','Budi Santoso','081234567890','Jl. Melati Indah No. 45, Kebayoran Baru, Jakarta Selatan',310000,'Menunggu Verifikasi',NULL,NULL,'2026-12-29 08:51:37','2026-12-29 08:51:37'),
(4,3,'FS-20261229-0004','2026-12-29 07:51:37','Siti Rahmawati','081398765432','Jl. Diponegoro No. 88, Citarum, Bandung',145000,'Menunggu Pembayaran',NULL,NULL,'2026-12-29 08:51:37','2026-12-29 08:51:37');
/*!40000 ALTER TABLE `orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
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
-- Table structure for table `payments`
--

DROP TABLE IF EXISTS `payments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `payments` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint(20) unsigned NOT NULL,
  `payment_method` varchar(100) NOT NULL,
  `amount` bigint(20) unsigned NOT NULL,
  `proof` varchar(255) DEFAULT NULL,
  `status` enum('Menunggu Pembayaran','Menunggu Verifikasi','Terverifikasi','Ditolak') NOT NULL DEFAULT 'Menunggu Pembayaran',
  `rejection_reason` text DEFAULT NULL,
  `paid_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `payments_order_id_unique` (`order_id`),
  CONSTRAINT `payments_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payments`
--

LOCK TABLES `payments` WRITE;
/*!40000 ALTER TABLE `payments` DISABLE KEYS */;
INSERT INTO `payments` VALUES
(1,1,'Transfer BCA',425000,'payment_proofs/demo-bukti-transfer.png','Terverifikasi',NULL,'2026-12-25 10:51:37','2026-12-29 08:51:37','2026-12-29 08:51:37'),
(2,2,'Transfer Mandiri',233000,'payment_proofs/demo-bukti-transfer.png','Terverifikasi',NULL,'2026-12-27 09:51:37','2026-12-29 08:51:37','2026-12-29 08:51:37'),
(3,3,'Transfer BCA',310000,'payment_proofs/demo-bukti-transfer.png','Menunggu Verifikasi',NULL,NULL,'2026-12-29 08:51:37','2026-12-29 08:51:37'),
(4,4,'Transfer BNI',145000,NULL,'Menunggu Pembayaran',NULL,NULL,'2026-12-29 08:51:37','2026-12-29 08:51:37');
/*!40000 ALTER TABLE `payments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `personal_access_tokens`
--

DROP TABLE IF EXISTS `personal_access_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `personal_access_tokens`
--

LOCK TABLES `personal_access_tokens` WRITE;
/*!40000 ALTER TABLE `personal_access_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `personal_access_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `products` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `category_id` bigint(20) unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `price` bigint(20) unsigned NOT NULL,
  `weight` int(10) unsigned NOT NULL,
  `unit` varchar(50) NOT NULL,
  `stock` int(10) unsigned NOT NULL DEFAULT 0,
  `image` varchar(255) DEFAULT NULL,
  `status` enum('Aktif','Tidak Aktif') NOT NULL DEFAULT 'Aktif',
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `products_category_id_foreign` (`category_id`),
  KEY `products_status_is_featured_index` (`status`,`is_featured`),
  KEY `products_name_index` (`name`),
  CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `products`
--

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` VALUES
(1,1,'Fillet Salmon Atlantik Norwegia','Potongan fillet salmon Atlantik pilihan dengan kulit (skin-on), kaya omega-3, tekstur lembut dan gurih. Dibekukan dengan teknologi IQF segera setelah pemotongan sehingga kualitas sashimi-grade tetap terjaga.',145000,500,'pack',24,'products/salmon-fillet.jpg','Aktif',1,NULL,'2026-12-29 08:51:37','2026-12-29 08:51:37'),
(2,1,'Salmon Portion Steak Cut','Potongan porsi salmon siap panggang atau pan-sear tanpa tulang kecil. Praktis untuk menu makan malam sehat keluarga maupun meal prep harian.',89000,300,'pack',18,'products/salmon-steak.jpg','Aktif',0,NULL,'2026-12-29 08:51:37','2026-12-29 08:51:37'),
(3,1,'Fillet Ikan Dori Putih Premium','Fillet ikan putih tanpa duri dan tanpa kulit, rendah lemak, tidak amis, dan sangat cocok untuk fish & chips, kukus, atau menu anak-anak.',58000,1000,'pack',30,'products/fish-fillet.jpg','Aktif',0,NULL,'2026-12-29 08:51:37','2026-12-29 08:51:37'),
(4,2,'Udang Windu Jumbo (Tiger Prawn)','Udang windu ukuran jumbo utuh (head-on shell-on) isi 12-15 ekor per kg. Daging padat, manis alami, ideal untuk dibakar, goreng mentega, atau saus padang.',135000,500,'pack',20,'products/tiger-prawn.jpg','Aktif',1,NULL,'2026-12-29 08:51:37','2026-12-29 08:51:37'),
(5,2,'Udang Vannamei Segar Beku','Udang vannamei ukuran sedang (size 30-40), telah disortir dan dicuci bersih sebelum dibekukan. Serbaguna untuk tumisan, sup tom yum, hingga pasta.',76000,500,'pack',4,'products/vannamei-prawn.jpg','Aktif',0,NULL,'2026-12-29 08:51:37','2026-12-29 08:51:37'),
(6,3,'Cumi Tube Kupas Bersih','Cumi-cumi tabung yang sudah dibersihkan kulit, tinta, dan tulang rawannya. Praktis langsung diiris sesuai kebutuhan tanpa ribet membersihkan.',68000,500,'pack',22,'products/squid-clean.jpg','Aktif',1,NULL,'2026-12-29 08:51:37','2026-12-29 08:51:37'),
(7,3,'Cumi Ring Siap Masak','Potongan cumi berbentuk cincin seragam dengan tekstur lembut dan tidak alot. Favorit untuk calamari krispi, tumis saus tiram, atau capcay.',55000,400,'pack',16,'products/squid-ring.jpg','Aktif',0,NULL,'2026-12-29 08:51:37','2026-12-29 08:51:37'),
(8,4,'Kaki Kepiting Raja Beku','Kaki kepiting merah beku pilihan yang kaya daging manis bertekstur lembut. Telah dikukus ringan sebelum pembekuan sehingga mudah dipanaskan kembali.',295000,500,'pack',8,'products/king-crab.jpg','Aktif',1,NULL,'2026-12-29 08:51:37','2026-12-29 08:51:37'),
(9,4,'Cluster Kaki Kepiting Laut','Set cluster kaki kepiting ukuran sedang untuk hidangan spesial keluarga atau restoran. Dikemas rapat agar kelembapan daging tetap maksimal.',185000,500,'pack',0,'products/crab-cluster.jpg','Aktif',0,NULL,'2026-12-29 08:51:37','2026-12-29 08:51:37'),
(10,5,'Hokkaido Sea Scallop Kupas','Daging kerang kampak (scallop) ukuran besar tanpa cangkang dengan rasa manis gurih khas laut dingin. Sempurna untuk butter pan-sear.',165000,300,'pack',14,'products/scallop.jpg','Aktif',1,NULL,'2026-12-29 08:51:37','2026-12-29 08:51:37'),
(11,5,'Kerang & Scallop Assortment','Kombinasi kerang kupas pilihan yang telah dibersihkan dari pasir, cocok untuk hotpot, pasta aglio olio, dan sup seafood.',92000,450,'pack',11,'products/mussel-mix.jpg','Aktif',0,NULL,'2026-12-29 08:51:37','2026-12-29 08:51:37'),
(12,6,'Paket Seafood Mix Komplit','Perpaduan praktis salmon, udang windu, scallop, cumi, dan potongan kepiting dalam satu kemasan beku. Hemat untuk steamboat atau paella.',155000,600,'pack',15,'products/seafood-mix.jpg','Aktif',1,NULL,'2026-12-29 08:51:37','2026-12-29 08:51:37');
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `password` varchar(255) NOT NULL,
  `address` text NOT NULL,
  `role` enum('admin','customer') NOT NULL DEFAULT 'customer',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES
(1,'Admin FrozenSea','admin@frozensea.id','081200001111','$2y$12$6AfzszjxioOt/UPMVRu9rOVglqSPL/L/fuFKKl74evpEmrkOeOQwy','Jl. Pelabuhan Perikanan No. 12, Jakarta Utara','admin',NULL,'2026-12-29 08:51:36','2026-12-29 08:51:36'),
(2,'Budi Santoso','budi@example.com','081234567890','$2y$12$r8/elM6Vi3Y9WG5mz8HCYu/NMQ6k2JQhESsKdFbvqXuyAg8tTn5rW','Jl. Melati Indah No. 45, Kebayoran Baru, Jakarta Selatan','customer',NULL,'2026-12-29 08:51:36','2026-12-29 08:51:36'),
(3,'Siti Rahmawati','siti@example.com','081398765432','$2y$12$v6WpZrXqCxQgSu4zEQFDSegIL79kpJ6IpUWXQsaizsVAsv00gcGS2','Jl. Diponegoro No. 88, Citarum, Bandung','customer',NULL,'2026-12-29 08:51:37','2026-12-29 08:51:37');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'frozensea'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-29  8:59:07
