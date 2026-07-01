-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: tp7_digital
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
-- Current Database: `tp7_digital`
--

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `tp7_digital` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */;

USE `tp7_digital`;

--
-- Table structure for table `audit_logs`
--

DROP TABLE IF EXISTS `audit_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `audit_logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `actor_name` varchar(120) DEFAULT NULL,
  `action` varchar(100) NOT NULL,
  `entity_type` varchar(80) DEFAULT NULL,
  `entity_id` int(11) DEFAULT NULL,
  `old_value` text DEFAULT NULL,
  `new_value` text DEFAULT NULL,
  `ip_address` varchar(80) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `action` (`action`),
  KEY `entity_type` (`entity_type`),
  KEY `created_at` (`created_at`),
  CONSTRAINT `audit_user_fk` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `audit_logs`
--

LOCK TABLES `audit_logs` WRITE;
/*!40000 ALTER TABLE `audit_logs` DISABLE KEYS */;
INSERT INTO `audit_logs` VALUES (1,1,'Super Admin','admin_login_success','user',1,NULL,'{\"role\":\"super_admin\"}','127.0.0.1','2026-06-09 16:45:15'),(2,1,'Super Admin','settings_updated','settings',NULL,NULL,'[\"currency\",\"tax_rate\",\"payment_gateway\"]','127.0.0.1','2026-06-09 12:45:15'),(3,1,'Super Admin','product_updated','product',34,NULL,'{\"status\":\"active\"}','127.0.0.1','2026-06-09 08:45:15'),(4,1,'Super Admin','coupon_created','coupon',1,NULL,'{\"code\":\"SAVE10\"}','127.0.0.1','2026-06-09 04:45:15'),(5,1,'Super Admin','order_status_updated','order',35,NULL,'{\"status\":\"completed\"}','127.0.0.1','2026-06-09 00:45:15'),(6,1,'Super Admin','support_ticket_replied','support_ticket',3,NULL,'{\"status\":\"in_progress\"}','127.0.0.1','2026-06-08 20:45:15'),(7,2,'Prince Pushpendra Rajak','login_success','user',2,NULL,'{\"role\":\"user\"}','127.0.0.1','2026-06-08 16:45:15'),(8,2,'Prince Pushpendra Rajak','order_completed','order',34,NULL,'{\"payment_status\":\"paid\"}','127.0.0.1','2026-06-08 12:45:15'),(9,3,'Aarav Sharma','download_success','download',35,NULL,'{\"file\":\"ui-kit-pro.txt\"}','127.0.0.1','2026-06-08 08:45:15'),(10,NULL,'System','daily_report_generated','report',NULL,NULL,'{\"period\":\"month\"}','127.0.0.1','2026-06-08 04:45:15'),(11,3,'Aarav Sharma','login_success','user',3,'null','{\"role\":\"user\"}','::1','2026-06-09 20:47:37'),(12,3,'Aarav Sharma','order_completed','order',42,'null','{\"payment_status\":\"paid\"}','::1','2026-06-09 20:47:37'),(13,1,'Super Admin','admin_login_success','user',1,'null','{\"role\":\"super_admin\"}','::1','2026-06-09 20:47:38'),(14,1,'Super Admin','admin_login_success','user',1,'null','{\"role\":\"super_admin\"}','::1','2026-06-09 20:49:17'),(15,1,'Super Admin','admin_login_success','user',1,'null','{\"role\":\"super_admin\"}','::1','2026-06-09 20:49:37'),(16,3,'Aarav Sharma','login_success','user',3,'null','{\"role\":\"user\"}','::1','2026-06-09 20:50:01'),(17,1,'Super Admin','admin_login_success','user',1,'null','{\"role\":\"super_admin\"}','::1','2026-06-09 20:53:57');
/*!40000 ALTER TABLE `audit_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  `slug` varchar(50) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_category_slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES (1,'E-books','ebooks'),(2,'Software','software'),(3,'Templates','templates'),(4,'Graphics','graphics'),(5,'Courses','courses'),(6,'Assets','assets'),(7,'Guides','guides'),(8,'Kits','kits'),(9,'Productivity Tools','productivity-tools'),(10,'Marketing','marketing'),(11,'Tools','tools'),(12,'Support Tools','support-tools');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `coupons`
--

DROP TABLE IF EXISTS `coupons`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `coupons` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `code` varchar(50) NOT NULL,
  `type` enum('flat','percentage') DEFAULT 'flat',
  `value` decimal(10,2) NOT NULL,
  `min_amount` decimal(10,2) DEFAULT 0.00,
  `expiry_date` date DEFAULT NULL,
  `usage_limit` int(11) DEFAULT NULL,
  `used_count` int(11) DEFAULT 0,
  `status` enum('active','inactive') DEFAULT 'active',
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`),
  KEY `idx_coupons_status_expiry` (`status`,`expiry_date`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `coupons`
--

LOCK TABLES `coupons` WRITE;
/*!40000 ALTER TABLE `coupons` DISABLE KEYS */;
INSERT INTO `coupons` VALUES (1,'WELCOME10','percentage',10.00,0.00,'2026-06-30',100,0,'active'),(2,'SAVE10','percentage',10.00,299.00,'2026-08-29',200,13,'active'),(3,'WELCOME20','percentage',20.00,0.00,'2026-07-15',150,34,'active'),(4,'FESTIVAL50','flat',50.00,499.00,'2026-06-30',75,18,'active'),(5,'DISCOUNT25','percentage',25.00,999.00,'2026-06-15',50,7,'active'),(6,'EXPIRED15','percentage',15.00,0.00,'2026-05-21',25,25,'inactive');
/*!40000 ALTER TABLE `coupons` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `downloads_log`
--

DROP TABLE IF EXISTS `downloads_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `downloads_log` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `order_item_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `file_path` varchar(255) DEFAULT NULL,
  `status` enum('success','failed') DEFAULT 'success',
  `ip_address` varchar(80) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `downloaded_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `product_id` (`product_id`),
  KEY `status` (`status`),
  KEY `downloaded_at` (`downloaded_at`),
  CONSTRAINT `downloads_user_fk` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `downloads_log`
--

LOCK TABLES `downloads_log` WRITE;
/*!40000 ALTER TABLE `downloads_log` DISABLE KEYS */;
INSERT INTO `downloads_log` VALUES (1,17,41,82,27,'ai-prompt-course.txt','success','127.0.0.1','Seed Analytics Bot','2026-06-09 19:45:14'),(2,16,40,81,27,'ai-prompt-course.txt','success','127.0.0.1','Seed Analytics Bot','2026-06-09 18:45:14'),(3,15,39,80,27,'ai-prompt-course.txt','success','127.0.0.1','Seed Analytics Bot','2026-06-09 17:45:14'),(4,14,38,79,1,'sample.pdf','success','127.0.0.1','Seed Analytics Bot','2026-06-09 16:45:14'),(5,13,37,78,30,'ecommerce-product-page-pack.txt','success','127.0.0.1','Seed Analytics Bot','2026-06-09 15:45:14'),(6,2,36,77,1,'sample.pdf','success','127.0.0.1','Seed Analytics Bot','2026-06-09 14:45:14'),(7,3,35,76,4,'seo-content-planner.txt','success','127.0.0.1','Seed Analytics Bot','2026-06-09 13:45:14'),(8,2,34,75,27,'ai-prompt-course.txt','success','127.0.0.1','Seed Analytics Bot','2026-06-09 12:45:14'),(9,11,33,74,28,'startup-legal-docs-kit.txt','failed','127.0.0.1','Seed Analytics Bot','2026-06-09 11:45:15'),(10,11,33,73,11,'resume-builder-spreadsheet.txt','success','127.0.0.1','Seed Analytics Bot','2026-06-09 10:45:15'),(11,10,32,72,27,'ai-prompt-course.txt','success','127.0.0.1','Seed Analytics Bot','2026-06-09 09:45:15'),(12,10,32,71,10,'business-proposal-templates.txt','success','127.0.0.1','Seed Analytics Bot','2026-06-09 08:45:15'),(13,7,29,65,12,'marketing-swipe-file.txt','success','127.0.0.1','Seed Analytics Bot','2026-06-09 07:45:15'),(14,7,29,64,7,'portfolio-template.txt','success','127.0.0.1','Seed Analytics Bot','2026-06-09 06:45:15'),(15,6,28,63,29,'no-code-automation-toolkit.txt','success','127.0.0.1','Seed Analytics Bot','2026-06-09 05:45:15'),(16,6,28,62,11,'resume-builder-spreadsheet.txt','success','127.0.0.1','Seed Analytics Bot','2026-06-09 04:45:15'),(17,6,28,61,6,'php-invoice-script.txt','success','127.0.0.1','Seed Analytics Bot','2026-06-09 03:45:15'),(18,5,27,60,10,'business-proposal-templates.txt','failed','127.0.0.1','Seed Analytics Bot','2026-06-09 02:45:15'),(19,5,27,59,5,'javascript-mini-projects.txt','success','127.0.0.1','Seed Analytics Bot','2026-06-09 01:45:15'),(20,4,26,58,9,'wordpress-landing-bundle.txt','success','127.0.0.1','Seed Analytics Bot','2026-06-09 00:45:15'),(21,4,26,57,4,'seo-content-planner.txt','success','127.0.0.1','Seed Analytics Bot','2026-06-08 23:45:15'),(22,3,25,56,14,'web-development-master-guide.txt','success','127.0.0.1','Seed Analytics Bot','2026-06-08 22:45:15'),(23,3,25,55,8,'canva-social-kit.txt','success','127.0.0.1','Seed Analytics Bot','2026-06-08 21:45:15'),(24,3,25,54,3,'stock-photo-bundle.txt','success','127.0.0.1','Seed Analytics Bot','2026-06-08 20:45:15'),(25,2,24,53,7,'portfolio-template.txt','success','127.0.0.1','Seed Analytics Bot','2026-06-08 19:45:15'),(26,2,24,52,2,'ui-kit-pro.txt','success','127.0.0.1','Seed Analytics Bot','2026-06-08 18:45:15'),(27,12,23,51,6,'php-invoice-script.txt','failed','127.0.0.1','Seed Analytics Bot','2026-06-08 17:45:15'),(28,12,23,50,1,'sample.pdf','success','127.0.0.1','Seed Analytics Bot','2026-06-08 16:45:15'),(29,10,21,46,4,'seo-content-planner.txt','success','127.0.0.1','Seed Analytics Bot','2026-06-08 15:45:15'),(30,10,21,45,33,'php-login-system-pro.txt','success','127.0.0.1','Seed Analytics Bot','2026-06-08 14:45:15');
/*!40000 ALTER TABLE `downloads_log` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `invoices`
--

DROP TABLE IF EXISTS `invoices`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `invoices` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) NOT NULL,
  `invoice_number` varchar(80) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `generated_at` datetime NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `order_id` (`order_id`),
  UNIQUE KEY `invoice_number` (`invoice_number`),
  CONSTRAINT `invoices_order_fk` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=62 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `invoices`
--

LOCK TABLES `invoices` WRITE;
/*!40000 ALTER TABLE `invoices` DISABLE KEYS */;
INSERT INTO `invoices` VALUES (1,2,'INV-20260531-00002','invoices/INV-20260531-00002.html','2026-05-31 15:22:00','2026-05-31 09:51:59'),(2,3,'INV-20260531-00003','invoices/INV-20260531-00003.html','2026-05-31 15:22:00','2026-05-31 09:51:59'),(3,4,'INV-20260531-00004','invoices/INV-20260531-00004.html','2026-05-31 15:22:00','2026-05-31 09:51:59'),(4,5,'INV-20260531-00005','invoices/INV-20260531-00005.html','2026-05-31 15:22:00','2026-05-31 09:51:59'),(5,8,'INV-20260531-00008','invoices/INV-20260531-00008.html','2026-05-31 15:22:00','2026-05-31 09:51:59'),(6,9,'INV-20260531-00009','invoices/INV-20260531-00009.html','2026-05-31 15:22:00','2026-05-31 09:51:59'),(7,10,'INV-20260531-00010','invoices/INV-20260531-00010.html','2026-05-31 15:22:00','2026-05-31 09:51:59'),(8,11,'INV-20260531-00011','invoices/INV-20260531-00011.html','2026-05-31 15:22:00','2026-05-31 09:51:59'),(9,12,'INV-20260531-00012','invoices/INV-20260531-00012.html','2026-05-31 15:22:00','2026-05-31 09:51:59'),(10,13,'INV-20260531-00013','invoices/INV-20260531-00013.html','2026-05-31 15:22:00','2026-05-31 09:51:59'),(11,14,'INV-20260531-00014','invoices/INV-20260531-00014.html','2026-05-31 15:22:00','2026-05-31 09:51:59'),(12,15,'INV-20260531-00015','invoices/INV-20260531-00015.html','2026-05-31 15:22:00','2026-05-31 09:51:59'),(13,16,'INV-20260531-00016','invoices/INV-20260531-00016.html','2026-05-31 15:22:00','2026-05-31 09:51:59'),(14,17,'INV-20260531-00017','invoices/INV-20260531-00017.html','2026-05-31 15:22:00','2026-05-31 09:51:59'),(15,20,'INV-20260531-00020','invoices/INV-20260531-00020.html','2026-05-31 15:22:00','2026-05-31 09:51:59'),(16,21,'INV-20260531-00021','invoices/INV-20260531-00021.html','2026-05-31 15:22:00','2026-05-31 09:51:59'),(17,22,'INV-20260531-00022','invoices/INV-20260531-00022.html','2026-05-31 15:22:00','2026-05-31 09:51:59'),(18,23,'INV-20260531-00023','invoices/INV-20260531-00023.html','2026-05-31 15:22:00','2026-05-31 09:51:59'),(19,24,'INV-20260531-00024','invoices/INV-20260531-00024.html','2026-05-31 15:22:00','2026-05-31 09:51:59'),(20,25,'INV-20260531-00025','invoices/INV-20260531-00025.html','2026-05-31 15:22:00','2026-05-31 09:51:59'),(21,26,'INV-20260531-00026','invoices/INV-20260531-00026.html','2026-05-31 15:22:00','2026-05-31 09:51:59'),(22,27,'INV-20260531-00027','invoices/INV-20260531-00027.html','2026-05-31 15:22:00','2026-05-31 09:51:59'),(23,28,'INV-20260531-00028','invoices/INV-20260531-00028.html','2026-05-31 15:22:00','2026-05-31 09:51:59'),(24,29,'INV-20260531-00029','invoices/INV-20260531-00029.html','2026-05-31 15:22:00','2026-05-31 09:51:59'),(25,32,'INV-20260531-00032','invoices/INV-20260531-00032.html','2026-05-31 15:22:00','2026-05-31 09:51:59'),(26,33,'INV-20260531-00033','invoices/INV-20260531-00033.html','2026-05-31 15:22:00','2026-05-31 09:52:00'),(53,34,'INV-20260531-00034','invoices/INV-20260531-00034.html','2026-05-31 15:37:36','2026-05-31 10:07:36'),(54,35,'INV-20260531-00035','invoices/INV-20260531-00035.html','2026-05-31 15:39:35','2026-05-31 10:09:35'),(55,36,'INV-20260531-00036','invoices/INV-20260531-00036.html','2026-05-31 16:02:10','2026-05-31 10:32:10'),(56,37,'INV-20260601-00037','invoices/INV-20260601-00037.html','2026-06-01 11:09:44','2026-06-01 05:39:44'),(57,38,'INV-20260601-00038','invoices/INV-20260601-00038.html','2026-06-01 11:25:36','2026-06-01 05:55:36'),(58,39,'INV-20260601-00039','invoices/INV-20260601-00039.html','2026-06-01 13:58:08','2026-06-01 08:28:08'),(59,40,'INV-20260607-00040','invoices/INV-20260607-00040.html','2026-06-07 08:32:12','2026-06-07 03:02:12'),(60,41,'INV-20260607-00041','invoices/INV-20260607-00041.html','2026-06-07 09:32:52','2026-06-07 04:02:52'),(61,42,'INV-20260610-00042','invoices/INV-20260610-00042.html','2026-06-10 02:17:37','2026-06-09 20:47:37');
/*!40000 ALTER TABLE `invoices` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `messages`
--

DROP TABLE IF EXISTS `messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `messages` (
  `msg_id` int(11) NOT NULL,
  `incoming_msg_id` int(255) NOT NULL,
  `outgoing_msg_id` int(255) NOT NULL,
  `msg` varchar(1000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `messages`
--

LOCK TABLES `messages` WRITE;
/*!40000 ALTER TABLE `messages` DISABLE KEYS */;
/*!40000 ALTER TABLE `messages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `notifications`
--

DROP TABLE IF EXISTS `notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `notifications` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `role_scope` enum('user','admin','all') DEFAULT 'user',
  `type` varchar(60) NOT NULL,
  `title` varchar(180) NOT NULL,
  `message` text NOT NULL,
  `link` varchar(255) DEFAULT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `read_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `role_scope` (`role_scope`),
  KEY `is_read` (`is_read`),
  KEY `created_at` (`created_at`),
  CONSTRAINT `notifications_user_fk` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=24 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notifications`
--

LOCK TABLES `notifications` WRITE;
/*!40000 ALTER TABLE `notifications` DISABLE KEYS */;
INSERT INTO `notifications` VALUES (1,NULL,'all','offer','WELCOME20 coupon is live','Use WELCOME20 for a limited-time discount on digital products.','product-list.php',0,'2026-06-09 19:46:05',NULL),(2,NULL,'all','launch','New premium kits launched','Explore the latest tools, templates and productivity kits.','product-list.php?sort=latest',0,'2026-06-09 19:46:05',NULL),(3,1,'admin','analytics','Dashboard data refreshed','Revenue, downloads, coupons and support metrics are ready.','admin/index.php',0,'2026-06-09 19:46:05',NULL),(4,1,'admin','support','Support queue needs review','Open and in-progress tickets are waiting in the support desk.','admin/support.php',0,'2026-06-09 19:46:05',NULL),(5,2,'user','order_success','Order completed','Your latest demo order is paid and ready for download.','orders.php?order_success=1',0,'2026-06-09 17:45:14',NULL),(6,2,'user','download_available','Download available','Your purchased files are available in the Download Center.','downloads.php',0,'2026-06-09 14:45:14',NULL),(7,3,'user','coupon_alert','WELCOME20 unlocked','Use WELCOME20 on your next digital product purchase.','product-list.php',1,'2026-06-09 11:45:14',NULL),(8,4,'user','product_launch','New AI course launched','AI Prompt Engineering Course is now live.','product-detail.php?id=27',0,'2026-06-09 08:45:14',NULL),(9,5,'user','refund_update','Refund request updated','Your refund query has been reviewed by support.','orders.php',0,'2026-06-09 05:45:14',NULL),(10,6,'user','security','Login security alert','Your account was accessed successfully.','profile.php',1,'2026-06-09 02:45:14',NULL),(11,NULL,'admin','new_order','New paid order','A demo payment order has been completed.','admin/orders.php',0,'2026-06-08 23:45:14',NULL),(12,NULL,'admin','new_support_ticket','New support ticket','A customer reported a download issue.','admin/support.php',0,'2026-06-08 20:45:14',NULL),(13,NULL,'admin','refund_request','Refund request','A customer has asked about refund options.','admin/orders.php?status=refunded',1,'2026-06-08 17:45:14',NULL),(14,NULL,'admin','failed_payment','Failed payment','A demo checkout failed and needs review.','admin/orders.php?status=failed',0,'2026-06-08 14:45:14',NULL),(15,NULL,'all','offer_alert','Limited time offer','Top templates are discounted for this week.','product-list.php?sort=popular',0,'2026-06-08 11:45:14',NULL),(16,3,'user','security','Security login alert','Your account was accessed successfully.','profile.php',0,'2026-06-09 20:47:37',NULL),(17,3,'user','order_success','Order completed','Your order has been paid and downloads are ready.','orders.php?order_id=42',0,'2026-06-09 20:47:37',NULL),(18,NULL,'admin','new_order','New paid order','A demo payment order was completed.','admin/orders.php?view=42',0,'2026-06-09 20:47:37',NULL),(19,NULL,'admin','security','Admin login alert','An administrator signed in successfully.','admin/index.php',0,'2026-06-09 20:47:38',NULL),(20,NULL,'admin','security','Admin login alert','An administrator signed in successfully.','admin/index.php',0,'2026-06-09 20:49:17',NULL),(21,NULL,'admin','security','Admin login alert','An administrator signed in successfully.','admin/index.php',0,'2026-06-09 20:49:37',NULL),(22,3,'user','security','Security login alert','Your account was accessed successfully.','profile.php',0,'2026-06-09 20:50:01',NULL),(23,NULL,'admin','security','Admin login alert','An administrator signed in successfully.','admin/index.php',0,'2026-06-09 20:53:57',NULL);
/*!40000 ALTER TABLE `notifications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_items`
--

DROP TABLE IF EXISTS `order_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `order_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `product_name` varchar(200) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `subtotal` decimal(10,2) NOT NULL DEFAULT 0.00,
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`),
  KEY `product_id` (`product_id`),
  KEY `idx_order_items_product` (`product_id`),
  CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=84 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_items`
--

LOCK TABLES `order_items` WRITE;
/*!40000 ALTER TABLE `order_items` DISABLE KEYS */;
INSERT INTO `order_items` VALUES (1,2,2,'UI Kit Pro',899.00,1,899.00),(2,2,7,'Portfolio Website Template',799.00,1,799.00),(3,3,3,'Stock Photo Bundle',1299.00,1,1299.00),(4,3,8,'Social Media Canva Kit',699.00,1,699.00),(5,4,4,'SEO Content Planner',499.00,1,499.00),(6,4,9,'WordPress Landing Page Bundle',1099.00,1,1099.00),(7,4,27,'AI Prompt Engineering Course',1599.00,1,1599.00),(8,5,5,'JavaScript Mini Projects Pack',599.00,1,599.00),(9,5,10,'Business Proposal Templates',549.00,1,549.00),(10,6,6,'Invoice & Billing PHP Script',1499.00,1,1499.00),(11,6,11,'Resume Builder Spreadsheet',399.00,1,399.00),(12,7,7,'Portfolio Website Template',799.00,1,799.00),(13,7,12,'Digital Marketing Swipe File',349.00,1,349.00),(14,7,30,'Ecommerce Product Page Pack',749.00,1,749.00),(15,8,8,'Social Media Canva Kit',699.00,1,699.00),(16,8,13,'Icon Pack Essentials',299.00,1,299.00),(17,9,9,'WordPress Landing Page Bundle',1099.00,1,1099.00),(18,9,14,'Web Development Master Guide',399.00,1,399.00),(19,10,10,'Business Proposal Templates',549.00,1,549.00),(20,10,27,'AI Prompt Engineering Course',1599.00,1,1599.00),(21,10,33,'PHP Login System Pro',1299.00,1,1299.00),(22,11,11,'Resume Builder Spreadsheet',399.00,1,399.00),(23,11,28,'Startup Legal Docs Kit',1199.00,1,1199.00),(24,12,12,'Digital Marketing Swipe File',349.00,1,349.00),(25,12,29,'No-Code Automation Toolkit',999.00,1,999.00),(26,13,13,'Icon Pack Essentials',299.00,1,299.00),(27,13,30,'Ecommerce Product Page Pack',749.00,1,749.00),(28,13,2,'UI Kit Pro',899.00,1,899.00),(29,14,14,'Web Development Master Guide',399.00,1,399.00),(30,14,31,'Finance Dashboard Spreadsheet',649.00,1,649.00),(31,15,27,'AI Prompt Engineering Course',1599.00,1,1599.00),(32,15,32,'Creator Brand Asset Pack',899.00,1,899.00),(33,16,28,'Startup Legal Docs Kit',1199.00,1,1199.00),(34,16,33,'PHP Login System Pro',1299.00,1,1299.00),(35,16,5,'JavaScript Mini Projects Pack',599.00,1,599.00),(36,17,29,'No-Code Automation Toolkit',999.00,1,999.00),(37,17,34,'Tools Mega Kit',1399.00,1,1399.00),(38,18,30,'Ecommerce Product Page Pack',749.00,1,749.00),(39,18,1,'Web Development Guide',29.99,1,29.99),(40,19,31,'Finance Dashboard Spreadsheet',649.00,1,649.00),(41,19,2,'UI Kit Pro',899.00,1,899.00),(42,19,8,'Social Media Canva Kit',699.00,1,699.00),(43,20,32,'Creator Brand Asset Pack',899.00,1,899.00),(44,20,3,'Stock Photo Bundle',1299.00,1,1299.00),(45,21,33,'PHP Login System Pro',1299.00,1,1299.00),(46,21,4,'SEO Content Planner',499.00,1,499.00),(47,22,34,'Tools Mega Kit',1399.00,1,1399.00),(48,22,5,'JavaScript Mini Projects Pack',599.00,1,599.00),(49,22,11,'Resume Builder Spreadsheet',399.00,1,399.00),(50,23,1,'Web Development Guide',29.99,1,29.99),(51,23,6,'Invoice & Billing PHP Script',1499.00,1,1499.00),(52,24,2,'UI Kit Pro',899.00,1,899.00),(53,24,7,'Portfolio Website Template',799.00,1,799.00),(54,25,3,'Stock Photo Bundle',1299.00,1,1299.00),(55,25,8,'Social Media Canva Kit',699.00,1,699.00),(56,25,14,'Web Development Master Guide',399.00,1,399.00),(57,26,4,'SEO Content Planner',499.00,1,499.00),(58,26,9,'WordPress Landing Page Bundle',1099.00,1,1099.00),(59,27,5,'JavaScript Mini Projects Pack',599.00,1,599.00),(60,27,10,'Business Proposal Templates',549.00,1,549.00),(61,28,6,'Invoice & Billing PHP Script',1499.00,1,1499.00),(62,28,11,'Resume Builder Spreadsheet',399.00,1,399.00),(63,28,29,'No-Code Automation Toolkit',999.00,1,999.00),(64,29,7,'Portfolio Website Template',799.00,1,799.00),(65,29,12,'Digital Marketing Swipe File',349.00,1,349.00),(66,30,8,'Social Media Canva Kit',699.00,1,699.00),(67,30,13,'Icon Pack Essentials',299.00,1,299.00),(68,31,9,'WordPress Landing Page Bundle',1099.00,1,1099.00),(69,31,14,'Web Development Master Guide',399.00,1,399.00),(70,31,32,'Creator Brand Asset Pack',899.00,1,899.00),(71,32,10,'Business Proposal Templates',549.00,1,549.00),(72,32,27,'AI Prompt Engineering Course',1599.00,1,1599.00),(73,33,11,'Resume Builder Spreadsheet',399.00,1,399.00),(74,33,28,'Startup Legal Docs Kit',1199.00,1,1199.00),(75,34,27,'AI Prompt Engineering Course',1599.00,1,1599.00),(76,35,4,'SEO Content Planner',499.00,1,499.00),(77,36,1,'Web Development Guide',29.99,1,29.99),(78,37,30,'Ecommerce Product Page Pack',749.00,1,749.00),(79,38,1,'Web Development Guide',29.99,1,29.99),(80,39,27,'AI Prompt Engineering Course',1599.00,2,3198.00),(81,40,27,'AI Prompt Engineering Course',1599.00,1,1599.00),(82,41,27,'AI Prompt Engineering Course',1599.00,1,1599.00),(83,42,34,'Tools Mega Kit',1399.00,1,1399.00);
/*!40000 ALTER TABLE `order_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `orders` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `order_number` varchar(50) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `discount_amount` decimal(10,2) DEFAULT 0.00,
  `tax_amount` decimal(10,2) DEFAULT 0.00,
  `coupon_code` varchar(50) DEFAULT NULL,
  `payment_method` varchar(50) DEFAULT NULL,
  `transaction_id` varchar(255) DEFAULT NULL,
  `invoice_number` varchar(80) DEFAULT NULL,
  `invoice_path` varchar(255) DEFAULT NULL,
  `status` enum('pending','processing','paid','completed','failed','cancelled','refunded') DEFAULT 'pending',
  `payment_status` enum('pending','paid','failed','refunded') DEFAULT 'pending',
  `billing_name` varchar(100) DEFAULT NULL,
  `billing_email` varchar(100) DEFAULT NULL,
  `billing_address` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `completed_at` datetime DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `order_number` (`order_number`),
  KEY `user_id` (`user_id`),
  KEY `idx_orders_payment_status` (`payment_status`),
  KEY `idx_orders_status_created` (`status`,`created_at`),
  KEY `idx_orders_user_created` (`user_id`,`created_at`),
  CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=43 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `orders`
--

LOCK TABLES `orders` WRITE;
/*!40000 ALTER TABLE `orders` DISABLE KEYS */;
INSERT INTO `orders` VALUES (2,2,'DEMO-00001',2003.64,0.00,305.64,NULL,'Demo Payment','DEMO-TXN-00001','INV-20260531-00002','invoices/INV-20260531-00002.html','completed','paid','Prince Pushpendra Rajak','pushpendrarajak150@gmail.com','Demo Billing Address, India','2026-04-28 05:21:59','2026-04-28 10:51:59','2026-05-31 09:51:59'),(3,3,'DEMO-00002',2357.64,0.00,359.64,NULL,'Demo Payment','DEMO-TXN-00002','INV-20260531-00003','invoices/INV-20260531-00003.html','completed','paid','Aarav Sharma','aarav.sharma@example.com','Demo Billing Address, India','2026-04-29 06:21:59','2026-04-29 11:51:59','2026-05-31 09:51:59'),(4,4,'DEMO-00003',3772.46,0.00,575.46,NULL,'Demo Payment','DEMO-TXN-00003','INV-20260531-00004','invoices/INV-20260531-00004.html','completed','paid','Priya Mehta','priya.mehta@example.com','Demo Billing Address, India','2026-04-30 07:21:59','2026-04-30 12:51:59','2026-05-31 09:51:59'),(5,5,'DEMO-00004',1219.18,114.80,185.98,'SAVE10','Demo Payment','DEMO-TXN-00004','INV-20260531-00005','invoices/INV-20260531-00005.html','processing','paid','Rohan Verma','rohan.verma@example.com','Demo Billing Address, India','2026-05-01 08:21:59','2026-05-01 13:51:59','2026-05-31 09:51:59'),(6,6,'DEMO-00005',2239.64,0.00,341.64,NULL,'Demo Payment','DEMO-TXN-00005',NULL,NULL,'pending','pending','Neha Kapoor','neha.kapoor@example.com','Demo Billing Address, India','2026-05-02 09:21:59',NULL,NULL),(7,7,'DEMO-00006',2238.46,0.00,341.46,NULL,'Demo Payment','DEMO-TXN-00006',NULL,NULL,'cancelled','failed','Vikram Singh','vikram.singh@example.com','Demo Billing Address, India','2026-05-03 10:21:59',NULL,NULL),(8,8,'DEMO-00007',942.11,199.60,143.71,'WELCOME20','Demo Payment','DEMO-TXN-00007','INV-20260531-00008','invoices/INV-20260531-00008.html','completed','paid','Ananya Rao','ananya.rao@example.com','Demo Billing Address, India','2026-05-04 11:21:59','2026-05-04 16:51:59','2026-05-31 09:51:59'),(9,9,'DEMO-00008',1590.88,149.80,242.68,'SAVE10','Demo Payment','DEMO-TXN-00008','INV-20260531-00009','invoices/INV-20260531-00009.html','completed','paid','Kabir Khan','kabir.khan@example.com','Demo Billing Address, India','2026-05-05 04:21:59','2026-05-05 09:51:59','2026-05-31 09:51:59'),(10,10,'DEMO-00009',4067.46,0.00,620.46,NULL,'Demo Payment','DEMO-TXN-00009','INV-20260531-00010','invoices/INV-20260531-00010.html','refunded','refunded','Meera Iyer','meera.iyer@example.com','Demo Billing Address, India','2026-05-06 05:21:59','2026-05-06 10:51:59','2026-05-31 09:51:59'),(11,11,'DEMO-00010',1885.64,0.00,287.64,NULL,'Demo Payment','DEMO-TXN-00010','INV-20260531-00011','invoices/INV-20260531-00011.html','completed','paid','Siddharth Jain','siddharth.jain@example.com','Demo Billing Address, India','2026-05-07 06:21:59','2026-05-07 11:51:59','2026-05-31 09:51:59'),(12,12,'DEMO-00011',1590.64,0.00,242.64,NULL,'Demo Payment','DEMO-TXN-00011','INV-20260531-00012','invoices/INV-20260531-00012.html','processing','paid','Isha Patel','isha.patel@example.com','Demo Billing Address, India','2026-05-08 07:21:59','2026-05-08 12:51:59','2026-05-31 09:51:59'),(13,2,'DEMO-00012',2067.71,194.70,315.41,'SAVE10','Demo Payment','DEMO-TXN-00012','INV-20260531-00013','invoices/INV-20260531-00013.html','completed','paid','Prince Pushpendra Rajak','pushpendrarajak150@gmail.com','Demo Billing Address, India','2026-05-09 08:21:59','2026-05-09 13:51:59','2026-05-31 09:51:59'),(14,3,'DEMO-00013',1236.64,0.00,188.64,NULL,'Demo Payment','DEMO-TXN-00013','INV-20260531-00014','invoices/INV-20260531-00014.html','completed','paid','Aarav Sharma','aarav.sharma@example.com','Demo Billing Address, India','2026-05-10 09:21:59','2026-05-10 14:51:59','2026-05-31 09:51:59'),(15,4,'DEMO-00014',2358.11,499.60,359.71,'WELCOME20','Demo Payment','DEMO-TXN-00014','INV-20260531-00015','invoices/INV-20260531-00015.html','completed','paid','Priya Mehta','priya.mehta@example.com','Demo Billing Address, India','2026-05-11 10:21:59','2026-05-11 15:51:59','2026-05-31 09:51:59'),(16,5,'DEMO-00015',3654.46,0.00,557.46,NULL,'Demo Payment','DEMO-TXN-00015','INV-20260531-00016','invoices/INV-20260531-00016.html','completed','paid','Rohan Verma','rohan.verma@example.com','Demo Billing Address, India','2026-05-12 11:21:59','2026-05-12 16:51:59','2026-05-31 09:51:59'),(17,6,'DEMO-00016',2546.68,239.80,388.48,'SAVE10','Demo Payment','DEMO-TXN-00016','INV-20260531-00017','invoices/INV-20260531-00017.html','processing','paid','Neha Kapoor','neha.kapoor@example.com','Demo Billing Address, India','2026-05-13 04:21:59','2026-05-13 09:51:59','2026-05-31 09:51:59'),(18,7,'DEMO-00017',919.21,0.00,140.22,NULL,'Demo Payment','DEMO-TXN-00017',NULL,NULL,'pending','pending','Vikram Singh','vikram.singh@example.com','Demo Billing Address, India','2026-05-14 05:21:59',NULL,NULL),(19,8,'DEMO-00018',2651.46,0.00,404.46,NULL,'Demo Payment','DEMO-TXN-00018',NULL,NULL,'cancelled','failed','Ananya Rao','ananya.rao@example.com','Demo Billing Address, India','2026-05-15 06:21:59',NULL,NULL),(20,9,'DEMO-00019',2593.64,0.00,395.64,NULL,'Demo Payment','DEMO-TXN-00019','INV-20260531-00020','invoices/INV-20260531-00020.html','completed','paid','Kabir Khan','kabir.khan@example.com','Demo Billing Address, India','2026-05-16 07:21:59','2026-05-16 12:51:59','2026-05-31 09:51:59'),(21,10,'DEMO-00020',1909.48,179.80,291.28,'SAVE10','Demo Payment','DEMO-TXN-00020','INV-20260531-00021','invoices/INV-20260531-00021.html','completed','paid','Meera Iyer','meera.iyer@example.com','Demo Billing Address, India','2026-05-17 08:21:59','2026-05-17 13:51:59','2026-05-31 09:51:59'),(22,11,'DEMO-00021',2262.77,479.40,345.17,'WELCOME20','Demo Payment','DEMO-TXN-00021','INV-20260531-00022','invoices/INV-20260531-00022.html','refunded','refunded','Siddharth Jain','siddharth.jain@example.com','Demo Billing Address, India','2026-05-18 09:21:59','2026-05-18 14:51:59','2026-05-31 09:51:59'),(23,12,'DEMO-00022',1804.21,0.00,275.22,NULL,'Demo Payment','DEMO-TXN-00022','INV-20260531-00023','invoices/INV-20260531-00023.html','completed','paid','Isha Patel','isha.patel@example.com','Demo Billing Address, India','2026-05-19 10:21:59','2026-05-19 15:51:59','2026-05-31 09:51:59'),(24,2,'DEMO-00023',2003.64,0.00,305.64,NULL,'Demo Payment','DEMO-TXN-00023','INV-20260531-00024','invoices/INV-20260531-00024.html','processing','paid','Prince Pushpendra Rajak','pushpendrarajak150@gmail.com','Demo Billing Address, India','2026-05-20 11:21:59','2026-05-20 16:51:59','2026-05-31 09:51:59'),(25,3,'DEMO-00024',2545.61,239.70,388.31,'SAVE10','Demo Payment','DEMO-TXN-00024','INV-20260531-00025','invoices/INV-20260531-00025.html','completed','paid','Aarav Sharma','aarav.sharma@example.com','Demo Billing Address, India','2026-05-21 04:21:59','2026-05-21 09:51:59','2026-05-31 09:51:59'),(26,4,'DEMO-00025',1885.64,0.00,287.64,NULL,'Demo Payment','DEMO-TXN-00025','INV-20260531-00026','invoices/INV-20260531-00026.html','completed','paid','Priya Mehta','priya.mehta@example.com','Demo Billing Address, India','2026-05-22 05:21:59','2026-05-22 10:51:59','2026-05-31 09:51:59'),(27,5,'DEMO-00026',1354.64,0.00,206.64,NULL,'Demo Payment','DEMO-TXN-00026','INV-20260531-00027','invoices/INV-20260531-00027.html','completed','paid','Rohan Verma','rohan.verma@example.com','Demo Billing Address, India','2026-05-23 06:21:59','2026-05-23 11:51:59','2026-05-31 09:51:59'),(28,6,'DEMO-00027',3418.46,0.00,521.46,NULL,'Demo Payment','DEMO-TXN-00027','INV-20260531-00028','invoices/INV-20260531-00028.html','completed','paid','Neha Kapoor','neha.kapoor@example.com','Demo Billing Address, India','2026-05-24 07:21:59','2026-05-24 12:51:59','2026-05-31 09:51:59'),(29,7,'DEMO-00028',1219.18,114.80,185.98,'SAVE10','Demo Payment','DEMO-TXN-00028','INV-20260531-00029','invoices/INV-20260531-00029.html','processing','paid','Vikram Singh','vikram.singh@example.com','Demo Billing Address, India','2026-05-25 08:21:59','2026-05-25 13:51:59','2026-05-31 09:51:59'),(30,8,'DEMO-00029',1177.64,0.00,179.64,NULL,'Demo Payment','DEMO-TXN-00029',NULL,NULL,'pending','pending','Ananya Rao','ananya.rao@example.com','Demo Billing Address, India','2026-05-26 09:21:59',NULL,NULL),(31,9,'DEMO-00030',2828.46,0.00,431.46,NULL,'Demo Payment','DEMO-TXN-00030',NULL,NULL,'cancelled','failed','Kabir Khan','kabir.khan@example.com','Demo Billing Address, India','2026-05-27 10:21:59',NULL,NULL),(32,10,'DEMO-00031',2534.64,0.00,386.64,NULL,'Demo Payment','DEMO-TXN-00031','INV-20260531-00032','invoices/INV-20260531-00032.html','completed','paid','Meera Iyer','meera.iyer@example.com','Demo Billing Address, India','2026-05-28 11:21:59','2026-05-28 16:51:59','2026-05-31 09:51:59'),(33,11,'DEMO-00032',1697.08,159.80,258.88,'SAVE10','Demo Payment','DEMO-TXN-00032','INV-20260531-00033','invoices/INV-20260531-00033.html','completed','paid','Siddharth Jain','siddharth.jain@example.com','Demo Billing Address, India','2026-05-29 04:21:59','2026-05-29 09:51:59','2026-05-31 09:52:00'),(34,2,'ORD-7AFBC7FC-100736',1886.82,0.00,287.82,NULL,'Demo Payment','DEMO-4F1876A6DEC7','INV-20260531-00034','invoices/INV-20260531-00034.html','completed','paid','Prince Pushpendra Rajak','pushpendrarajak150@gmail.com','Demo Billing Address, India','2026-05-31 10:07:36','2026-05-31 10:07:36','2026-05-31 10:07:36'),(35,3,'ORD-071E8C0A-100935',588.82,0.00,89.82,NULL,'Demo Payment','DEMO-3174C7ACA317','INV-20260531-00035','invoices/INV-20260531-00035.html','completed','paid','Aarav Sharma','aarav.sharma@example.com','Demo Billing Address, India','2026-05-31 10:09:35','2026-05-31 10:09:35','2026-05-31 10:09:35'),(36,2,'ORD-8309A573-103210',35.39,0.00,5.40,NULL,'Demo Payment','DEMO-4E92A4911A10','INV-20260531-00036','invoices/INV-20260531-00036.html','completed','paid','Prince Pushpendra Rajak','pushpendrarajak150@gmail.com','Demo Billing Address, India','2026-05-31 10:32:10','2026-05-31 10:32:10','2026-05-31 10:32:10'),(37,13,'ORD-4FA9BCE8-053944',883.82,0.00,134.82,NULL,'Demo Payment','DEMO-2619AF6CF972','INV-20260601-00037','invoices/INV-20260601-00037.html','completed','paid','Simran Tamrkar','simran123@gmail.com','Sihora, Jabalpur, India','2026-06-01 05:39:44','2026-06-01 05:39:44','2026-06-01 05:39:44'),(38,14,'ORD-AAB4D4EE-055536',35.39,0.00,5.40,NULL,'Demo Payment','DEMO-354B42280A67','INV-20260601-00038','invoices/INV-20260601-00038.html','completed','paid','vishal nikose','vishalnikose@gmail.com','Demo Billing Address, India','2026-06-01 05:55:36','2026-06-01 05:55:36','2026-06-01 05:55:36'),(39,15,'ORD-7D279E9A-082808',3773.64,0.00,575.64,NULL,'Demo Payment','DEMO-50590392729D','INV-20260601-00039','invoices/INV-20260601-00039.html','completed','paid','Pragya Rajak','pragyarajak@gmail.com','Demo Billing Address, India','2026-06-01 08:28:08','2026-06-01 08:28:08','2026-06-01 08:28:08'),(40,16,'ORD-E9A0B0B3-030212',1886.82,0.00,287.82,NULL,'Demo Payment','DEMO-169FF3F84E38','INV-20260607-00040','invoices/INV-20260607-00040.html','completed','paid','Nilesh Athiya','nileshathiya@gmail.com','hata, Damoh, India','2026-06-07 03:02:12','2026-06-07 03:02:12','2026-06-07 03:02:12'),(41,17,'ORD-62F9B4EA-040252',1726.92,159.90,287.82,'SAVE10','Demo Payment','DEMO-F002538101E9','INV-20260607-00041','invoices/INV-20260607-00041.html','completed','paid','Manish Kumar','bainmanishinfo@gmail.com','BEHIND INDIA HOTEL BESIDE OF MUKESH TENT KUTHALA KATNI 483501','2026-06-07 04:02:52','2026-06-07 04:02:52','2026-06-07 04:02:52'),(42,3,'ORD-5EC01BC2-021737',1650.82,0.00,251.82,NULL,'Demo Payment','DEMO-C86CEC37FEFF','INV-20260610-00042','invoices/INV-20260610-00042.html','completed','paid','Aarav Sharma','aarav.sharma@example.com','Demo Billing Address, India','2026-06-09 20:47:37','2026-06-10 02:17:37','2026-06-09 20:47:37');
/*!40000 ALTER TABLE `orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `payments`
--

DROP TABLE IF EXISTS `payments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `payments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `currency` varchar(10) NOT NULL DEFAULT 'USD',
  `payment_method` varchar(50) NOT NULL,
  `transaction_id` varchar(120) NOT NULL,
  `status` enum('pending','paid','failed','refunded') DEFAULT 'pending',
  `gateway_response` text DEFAULT NULL,
  `paid_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `transaction_id` (`transaction_id`),
  KEY `order_id` (`order_id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `payments_order_fk` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `payments_user_fk` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=39 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payments`
--

LOCK TABLES `payments` WRITE;
/*!40000 ALTER TABLE `payments` DISABLE KEYS */;
INSERT INTO `payments` VALUES (1,2,2,2003.64,'INR','Demo Payment','DEMO-TXN-00001','paid','{\"mode\":\"seed\",\"status\":\"paid\"}','2026-04-28 10:51:59','2026-04-28 05:21:59'),(2,3,3,2357.64,'INR','Demo Payment','DEMO-TXN-00002','paid','{\"mode\":\"seed\",\"status\":\"paid\"}','2026-04-29 11:51:59','2026-04-29 06:21:59'),(3,4,4,3772.46,'INR','Demo Payment','DEMO-TXN-00003','paid','{\"mode\":\"seed\",\"status\":\"paid\"}','2026-04-30 12:51:59','2026-04-30 07:21:59'),(4,5,5,1219.18,'INR','Demo Payment','DEMO-TXN-00004','paid','{\"mode\":\"seed\",\"status\":\"paid\"}','2026-05-01 13:51:59','2026-05-01 08:21:59'),(5,7,7,2238.46,'INR','Demo Payment','DEMO-TXN-00006','failed','{\"mode\":\"seed\",\"status\":\"failed\"}',NULL,'2026-05-03 10:21:59'),(6,8,8,942.11,'INR','Demo Payment','DEMO-TXN-00007','paid','{\"mode\":\"seed\",\"status\":\"paid\"}','2026-05-04 16:51:59','2026-05-04 11:21:59'),(7,9,9,1590.88,'INR','Demo Payment','DEMO-TXN-00008','paid','{\"mode\":\"seed\",\"status\":\"paid\"}','2026-05-05 09:51:59','2026-05-05 04:21:59'),(8,10,10,4067.46,'INR','Demo Payment','DEMO-TXN-00009','refunded','{\"mode\":\"seed\",\"status\":\"refunded\"}',NULL,'2026-05-06 05:21:59'),(9,11,11,1885.64,'INR','Demo Payment','DEMO-TXN-00010','paid','{\"mode\":\"seed\",\"status\":\"paid\"}','2026-05-07 11:51:59','2026-05-07 06:21:59'),(10,12,12,1590.64,'INR','Demo Payment','DEMO-TXN-00011','paid','{\"mode\":\"seed\",\"status\":\"paid\"}','2026-05-08 12:51:59','2026-05-08 07:21:59'),(11,13,2,2067.71,'INR','Demo Payment','DEMO-TXN-00012','paid','{\"mode\":\"seed\",\"status\":\"paid\"}','2026-05-09 13:51:59','2026-05-09 08:21:59'),(12,14,3,1236.64,'INR','Demo Payment','DEMO-TXN-00013','paid','{\"mode\":\"seed\",\"status\":\"paid\"}','2026-05-10 14:51:59','2026-05-10 09:21:59'),(13,15,4,2358.11,'INR','Demo Payment','DEMO-TXN-00014','paid','{\"mode\":\"seed\",\"status\":\"paid\"}','2026-05-11 15:51:59','2026-05-11 10:21:59'),(14,16,5,3654.46,'INR','Demo Payment','DEMO-TXN-00015','paid','{\"mode\":\"seed\",\"status\":\"paid\"}','2026-05-12 16:51:59','2026-05-12 11:21:59'),(15,17,6,2546.68,'INR','Demo Payment','DEMO-TXN-00016','paid','{\"mode\":\"seed\",\"status\":\"paid\"}','2026-05-13 09:51:59','2026-05-13 04:21:59'),(16,19,8,2651.46,'INR','Demo Payment','DEMO-TXN-00018','failed','{\"mode\":\"seed\",\"status\":\"failed\"}',NULL,'2026-05-15 06:21:59'),(17,20,9,2593.64,'INR','Demo Payment','DEMO-TXN-00019','paid','{\"mode\":\"seed\",\"status\":\"paid\"}','2026-05-16 12:51:59','2026-05-16 07:21:59'),(18,21,10,1909.48,'INR','Demo Payment','DEMO-TXN-00020','paid','{\"mode\":\"seed\",\"status\":\"paid\"}','2026-05-17 13:51:59','2026-05-17 08:21:59'),(19,22,11,2262.77,'INR','Demo Payment','DEMO-TXN-00021','refunded','{\"mode\":\"seed\",\"status\":\"refunded\"}',NULL,'2026-05-18 09:21:59'),(20,23,12,1804.21,'INR','Demo Payment','DEMO-TXN-00022','paid','{\"mode\":\"seed\",\"status\":\"paid\"}','2026-05-19 15:51:59','2026-05-19 10:21:59'),(21,24,2,2003.64,'INR','Demo Payment','DEMO-TXN-00023','paid','{\"mode\":\"seed\",\"status\":\"paid\"}','2026-05-20 16:51:59','2026-05-20 11:21:59'),(22,25,3,2545.61,'INR','Demo Payment','DEMO-TXN-00024','paid','{\"mode\":\"seed\",\"status\":\"paid\"}','2026-05-21 09:51:59','2026-05-21 04:21:59'),(23,26,4,1885.64,'INR','Demo Payment','DEMO-TXN-00025','paid','{\"mode\":\"seed\",\"status\":\"paid\"}','2026-05-22 10:51:59','2026-05-22 05:21:59'),(24,27,5,1354.64,'INR','Demo Payment','DEMO-TXN-00026','paid','{\"mode\":\"seed\",\"status\":\"paid\"}','2026-05-23 11:51:59','2026-05-23 06:21:59'),(25,28,6,3418.46,'INR','Demo Payment','DEMO-TXN-00027','paid','{\"mode\":\"seed\",\"status\":\"paid\"}','2026-05-24 12:51:59','2026-05-24 07:21:59'),(26,29,7,1219.18,'INR','Demo Payment','DEMO-TXN-00028','paid','{\"mode\":\"seed\",\"status\":\"paid\"}','2026-05-25 13:51:59','2026-05-25 08:21:59'),(27,31,9,2828.46,'INR','Demo Payment','DEMO-TXN-00030','failed','{\"mode\":\"seed\",\"status\":\"failed\"}',NULL,'2026-05-27 10:21:59'),(28,32,10,2534.64,'INR','Demo Payment','DEMO-TXN-00031','paid','{\"mode\":\"seed\",\"status\":\"paid\"}','2026-05-28 16:51:59','2026-05-28 11:21:59'),(29,33,11,1697.08,'INR','Demo Payment','DEMO-TXN-00032','paid','{\"mode\":\"seed\",\"status\":\"paid\"}','2026-05-29 09:51:59','2026-05-29 04:21:59'),(30,34,2,1886.82,'INR','Demo Payment','DEMO-4F1876A6DEC7','paid','{\"mode\":\"demo\",\"message\":\"Simulated successful demo payment\"}','2026-05-31 15:37:36','2026-05-31 10:07:36'),(31,35,3,588.82,'INR','Demo Payment','DEMO-3174C7ACA317','paid','{\"mode\":\"demo\",\"message\":\"Simulated successful demo payment\"}','2026-05-31 15:39:35','2026-05-31 10:09:35'),(32,36,2,35.39,'INR','Demo Payment','DEMO-4E92A4911A10','paid','{\"mode\":\"demo\",\"message\":\"Simulated successful demo payment\"}','2026-05-31 16:02:10','2026-05-31 10:32:10'),(33,37,13,883.82,'INR','Demo Payment','DEMO-2619AF6CF972','paid','{\"mode\":\"demo\",\"message\":\"Simulated successful demo payment\"}','2026-06-01 11:09:44','2026-06-01 05:39:44'),(34,38,14,35.39,'INR','Demo Payment','DEMO-354B42280A67','paid','{\"mode\":\"demo\",\"message\":\"Simulated successful demo payment\"}','2026-06-01 11:25:36','2026-06-01 05:55:36'),(35,39,15,3773.64,'INR','Demo Payment','DEMO-50590392729D','paid','{\"mode\":\"demo\",\"message\":\"Simulated successful demo payment\"}','2026-06-01 13:58:08','2026-06-01 08:28:08'),(36,40,16,1886.82,'INR','Demo Payment','DEMO-169FF3F84E38','paid','{\"mode\":\"demo\",\"message\":\"Simulated successful demo payment\"}','2026-06-07 08:32:12','2026-06-07 03:02:12'),(37,41,17,1726.92,'INR','Demo Payment','DEMO-F002538101E9','paid','{\"mode\":\"demo\",\"message\":\"Simulated successful demo payment\"}','2026-06-07 09:32:52','2026-06-07 04:02:52'),(38,42,3,1650.82,'INR','Demo Payment','DEMO-C86CEC37FEFF','paid','{\"mode\":\"demo\",\"message\":\"Simulated successful demo payment\"}','2026-06-10 02:17:37','2026-06-09 20:47:37');
/*!40000 ALTER TABLE `payments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `product_views`
--

DROP TABLE IF EXISTS `product_views`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `product_views` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `product_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `session_id` varchar(128) DEFAULT NULL,
  `ip_address` varchar(80) DEFAULT NULL,
  `viewed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `product_id` (`product_id`),
  KEY `user_id` (`user_id`),
  KEY `viewed_at` (`viewed_at`),
  CONSTRAINT `views_product_fk` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  CONSTRAINT `views_user_fk` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=66 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `product_views`
--

LOCK TABLES `product_views` WRITE;
/*!40000 ALTER TABLE `product_views` DISABLE KEYS */;
INSERT INTO `product_views` VALUES (1,13,NULL,'hl56ktpl7qo8vmjqftvo5e4unb','::1','2026-06-09 20:25:42'),(2,3,NULL,'hl56ktpl7qo8vmjqftvo5e4unb','::1','2026-06-09 20:25:55'),(3,2,3,'pv-seed-1','127.0.0.1','2026-06-09 19:45:14'),(4,3,4,'pv-seed-2','127.0.0.1','2026-06-09 18:45:14'),(5,4,5,'pv-seed-3','127.0.0.1','2026-06-09 17:45:14'),(6,5,6,'pv-seed-4','127.0.0.1','2026-06-09 16:45:14'),(7,6,7,'pv-seed-5','127.0.0.1','2026-06-09 15:45:14'),(8,7,8,'pv-seed-6','127.0.0.1','2026-06-09 14:45:14'),(9,8,9,'pv-seed-7','127.0.0.1','2026-06-09 13:45:14'),(10,9,10,'pv-seed-8','127.0.0.1','2026-06-09 12:45:14'),(11,10,11,'pv-seed-9','127.0.0.1','2026-06-09 11:45:14'),(12,11,2,'pv-seed-10','127.0.0.1','2026-06-09 10:45:14'),(13,12,3,'pv-seed-11','127.0.0.1','2026-06-09 09:45:14'),(14,13,4,'pv-seed-12','127.0.0.1','2026-06-09 08:45:14'),(15,14,5,'pv-seed-13','127.0.0.1','2026-06-09 07:45:14'),(16,27,6,'pv-seed-14','127.0.0.1','2026-06-09 06:45:14'),(17,28,7,'pv-seed-15','127.0.0.1','2026-06-09 05:45:14'),(18,29,8,'pv-seed-16','127.0.0.1','2026-06-09 04:45:14'),(19,30,9,'pv-seed-17','127.0.0.1','2026-06-09 03:45:14'),(20,31,10,'pv-seed-18','127.0.0.1','2026-06-09 02:45:14'),(21,32,11,'pv-seed-19','127.0.0.1','2026-06-09 01:45:14'),(22,33,2,'pv-seed-20','127.0.0.1','2026-06-09 00:45:14'),(23,34,3,'pv-seed-21','127.0.0.1','2026-06-08 23:45:14'),(24,35,4,'pv-seed-22','127.0.0.1','2026-06-08 22:45:14'),(25,1,5,'pv-seed-23','127.0.0.1','2026-06-08 21:45:14'),(26,2,6,'pv-seed-24','127.0.0.1','2026-06-08 20:45:14'),(27,3,7,'pv-seed-25','127.0.0.1','2026-06-08 19:45:14'),(28,4,8,'pv-seed-26','127.0.0.1','2026-06-08 18:45:14'),(29,5,9,'pv-seed-27','127.0.0.1','2026-06-08 17:45:14'),(30,6,10,'pv-seed-28','127.0.0.1','2026-06-08 16:45:14'),(31,7,11,'pv-seed-29','127.0.0.1','2026-06-08 15:45:14'),(32,8,2,'pv-seed-30','127.0.0.1','2026-06-08 14:45:14'),(33,9,3,'pv-seed-31','127.0.0.1','2026-06-08 13:45:14'),(34,10,4,'pv-seed-32','127.0.0.1','2026-06-08 12:45:14'),(35,11,5,'pv-seed-33','127.0.0.1','2026-06-08 11:45:14'),(36,12,6,'pv-seed-34','127.0.0.1','2026-06-08 10:45:14'),(37,13,7,'pv-seed-35','127.0.0.1','2026-06-08 09:45:14'),(38,14,8,'pv-seed-36','127.0.0.1','2026-06-08 08:45:14'),(39,27,9,'pv-seed-37','127.0.0.1','2026-06-08 07:45:14'),(40,28,10,'pv-seed-38','127.0.0.1','2026-06-08 06:45:14'),(41,29,11,'pv-seed-39','127.0.0.1','2026-06-08 05:45:14'),(42,30,2,'pv-seed-40','127.0.0.1','2026-06-08 04:45:14'),(43,31,3,'pv-seed-41','127.0.0.1','2026-06-08 03:45:14'),(44,32,4,'pv-seed-42','127.0.0.1','2026-06-08 02:45:14'),(45,33,5,'pv-seed-43','127.0.0.1','2026-06-08 01:45:14'),(46,34,6,'pv-seed-44','127.0.0.1','2026-06-08 00:45:14'),(47,35,7,'pv-seed-45','127.0.0.1','2026-06-07 23:45:14'),(48,1,8,'pv-seed-46','127.0.0.1','2026-06-07 22:45:14'),(49,2,9,'pv-seed-47','127.0.0.1','2026-06-07 21:45:14'),(50,3,10,'pv-seed-48','127.0.0.1','2026-06-07 20:45:14'),(51,4,11,'pv-seed-49','127.0.0.1','2026-06-07 19:45:14'),(52,5,2,'pv-seed-50','127.0.0.1','2026-06-07 18:45:14'),(53,6,3,'pv-seed-51','127.0.0.1','2026-06-07 17:45:14'),(54,7,4,'pv-seed-52','127.0.0.1','2026-06-07 16:45:14'),(55,8,5,'pv-seed-53','127.0.0.1','2026-06-07 15:45:14'),(56,9,6,'pv-seed-54','127.0.0.1','2026-06-07 14:45:14'),(57,10,7,'pv-seed-55','127.0.0.1','2026-06-07 13:45:14'),(58,11,8,'pv-seed-56','127.0.0.1','2026-06-07 12:45:14'),(59,12,9,'pv-seed-57','127.0.0.1','2026-06-07 11:45:14'),(60,13,10,'pv-seed-58','127.0.0.1','2026-06-07 10:45:14'),(61,14,11,'pv-seed-59','127.0.0.1','2026-06-07 09:45:14'),(62,27,2,'pv-seed-60','127.0.0.1','2026-06-07 08:45:14'),(63,34,NULL,'egfutu7ac51bqk4jqkklerbrdk','::1','2026-06-09 20:46:12'),(64,34,NULL,'f5tvtl12rjm5572b48ccbjctus','::1','2026-06-09 20:46:37'),(65,34,NULL,'oshmucc7a1dp559bt0vg7746a6','::1','2026-06-09 20:53:56');
/*!40000 ALTER TABLE `product_views` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(200) NOT NULL,
  `description` text NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `file_path` varchar(255) NOT NULL,
  `screenshot` varchar(255) DEFAULT NULL,
  `featured` tinyint(1) DEFAULT 0,
  `status` enum('active','inactive') DEFAULT 'active',
  `rating` decimal(3,2) NOT NULL DEFAULT 4.50,
  `reviews_count` int(11) NOT NULL DEFAULT 0,
  `tags` varchar(255) DEFAULT NULL,
  `download_count` int(11) NOT NULL DEFAULT 0,
  `views_count` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_product_title` (`title`),
  KEY `category_id` (`category_id`),
  KEY `idx_products_status_category` (`status`,`category_id`),
  KEY `idx_products_rating` (`rating`),
  KEY `idx_products_downloads` (`download_count`),
  KEY `idx_products_views` (`views_count`),
  CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=36 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `products`
--

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` VALUES (1,'Web Development Guide','Complete guide to modern web development',29.99,1,'sample.pdf','product_1780226448_e7e59550.png',1,'active',4.50,0,'',4,94,'2026-05-31 06:43:29'),(2,'UI Kit Pro','Professional UI components, forms, dashboards and ecommerce sections for fast design work.',899.00,3,'ui-kit-pro.txt','product_1780226540_61ae57c8.png',1,'active',4.70,214,'ui,template,figma',86,399,'2026-05-31 06:43:29'),(3,'Stock Photo Bundle','A curated bundle of premium digital lifestyle, business and creator stock images.',1299.00,6,'stock-photo-bundle.txt','product_1780226666_6105561a.png',0,'active',4.50,86,'photos,assets,bundle',97,425,'2026-05-31 06:43:29'),(4,'SEO Content Planner','Keyword mapping sheets, blog calendar, audit checklist and publishing tracker.',499.00,10,'seo-content-planner.txt','product_1780226827_1ec2cf6c.png',1,'active',4.90,172,'seo,content,planner',131,558,'2026-05-31 06:43:29'),(5,'JavaScript Mini Projects Pack','Ten beginner friendly JavaScript projects with source files and notes.',599.00,5,'javascript-mini-projects.txt','product_1780226844_b097bd59.png',1,'active',4.80,155,'javascript,course,projects',87,430,'2026-05-31 06:43:29'),(6,'Invoice & Billing PHP Script','A practical PHP billing script with invoices, customers and payment status screens.',1499.00,2,'php-invoice-script.txt','product_1780226929_42f28750.png',1,'active',4.60,94,'php,invoice,software',171,624,'2026-05-31 06:43:29'),(7,'Portfolio Website Template','Responsive portfolio template for freelancers, developers and creatives.',799.00,3,'portfolio-template.txt','product_1780227030_22287e4c.png',1,'active',4.70,137,'portfolio,template',120,467,'2026-05-31 06:43:29'),(8,'Social Media Canva Kit','Editable posts, stories, banners and campaign templates for social media.',699.00,8,'canva-social-kit.txt','product_1780225402_47056098.png',0,'active',4.60,101,'canva,social,kit',80,373,'2026-05-31 06:43:29'),(9,'WordPress Landing Page Bundle','Conversion-focused page sections, copy blocks and layout assets.',1099.00,3,'wordpress-landing-bundle.txt','product_1780227133_f7972a01.png',1,'active',4.80,143,'wordpress,landing',144,512,'2026-05-31 06:43:29'),(10,'Business Proposal Templates','Professional proposal documents for agencies, consultants and service businesses.',549.00,3,'business-proposal-templates.txt','product_1780227429_1088d66c.png',0,'active',4.40,73,'proposal,business',168,661,'2026-05-31 06:43:29'),(11,'Resume Builder Spreadsheet','Spreadsheet system to manage resumes, jobs, contacts and interview follow-ups.',399.00,9,'resume-builder-spreadsheet.txt','product_1780227568_f7b2e1a4.png',0,'active',4.50,62,'resume,spreadsheet',178,593,'2026-05-31 06:43:29'),(12,'Digital Marketing Swipe File','High-performing headline, email, ad and landing page examples.',349.00,10,'marketing-swipe-file.txt','product_1780227669_50c76f9d.png',0,'active',4.70,118,'marketing,copywriting',48,288,'2026-05-31 06:43:29'),(13,'Icon Pack Essentials','Clean essential icon pack for dashboards, ecommerce pages and mobile UI.',299.00,6,'icon-pack-essentials.txt','product_1780227735_e96ff75c.png',0,'active',4.60,91,'icons,assets',181,622,'2026-05-31 06:43:29'),(14,'Web Development Master Guide','A complete e-book for HTML, CSS, PHP, MySQL and deployment workflows.',399.00,7,'web-development-master-guide.txt','product_1780226329_72f69025.png',1,'active',4.80,128,'web,php,guide',176,654,'2026-05-31 09:50:41'),(27,'AI Prompt Engineering Course','Video notes, exercises and prompt templates for practical AI workflows.',1599.00,5,'ai-prompt-course.txt','product_1780225024_6a4546f6.jpeg',1,'active',4.90,201,'ai,course,prompts',167,576,'2026-05-31 09:50:42'),(28,'Startup Legal Docs Kit','Editable founder agreement, NDA, invoice and policy document templates.',1199.00,8,'startup-legal-docs-kit.txt','product_1780225174_8882938e.png',0,'active',4.50,66,'startup,docs,kit',130,562,'2026-05-31 09:50:42'),(29,'No-Code Automation Toolkit','Automation recipes for forms, sheets, CRM tasks and email notifications.',999.00,11,'no-code-automation-toolkit.txt','product_1780225574_8c54a864.png',1,'active',4.80,132,'automation,tools',38,187,'2026-05-31 09:50:42'),(30,'Ecommerce Product Page Pack','Product detail layouts, trust badges, checkout sections and conversion copy.',749.00,3,'ecommerce-product-page-pack.txt','product_1780225826_6539ab14.png',1,'active',4.70,109,'ecommerce,template',131,554,'2026-05-31 09:50:42'),(31,'Finance Dashboard Spreadsheet','Revenue, expense, tax and monthly KPI dashboard for small businesses.',649.00,9,'finance-dashboard-spreadsheet.txt','product_1780225910_6d2420b7.png',0,'active',4.60,78,'finance,spreadsheet',216,694,'2026-05-31 09:50:42'),(32,'Creator Brand Asset Pack','Logo placeholders, color boards, typography sheets and social profile assets.',899.00,6,'creator-brand-asset-pack.txt','product_1780226104_e64d7eba.png',0,'active',4.70,99,'brand,assets',155,516,'2026-05-31 09:50:42'),(33,'PHP Login System Pro','Secure login, signup, password reset and role management starter script.',1299.00,2,'php-login-system-pro.txt','product_1780226116_108e0834.png',1,'active',4.80,147,'php,auth,software',63,205,'2026-05-31 09:50:42'),(34,'Tools Mega Kit','Utility templates, calculators, scripts and checklists for digital entrepreneurs.',1399.00,11,'tools-mega-kit.txt','product_1780225701_44f84f1e.png',1,'active',4.90,176,'tools,kit,productivity',137,502,'2026-05-31 09:50:42'),(35,'Customer Support Macro Kit','Reusable response macros, ticket triage templates, escalation notes and support workflow checklists.',499.00,12,'1780222281_81d665bd.zip','product_1780222281_5e1949d2.jpg',1,'active',4.60,42,'support,templates,productivity',0,107,'2026-05-31 10:11:21');
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `search_logs`
--

DROP TABLE IF EXISTS `search_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `search_logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `session_id` varchar(128) DEFAULT NULL,
  `query` varchar(255) NOT NULL,
  `results_count` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `query_idx` (`query`),
  KEY `user_id` (`user_id`),
  KEY `created_at` (`created_at`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `search_logs`
--

LOCK TABLES `search_logs` WRITE;
/*!40000 ALTER TABLE `search_logs` DISABLE KEYS */;
INSERT INTO `search_logs` VALUES (1,3,'seed-session-1','templates',12,'2026-06-09 18:45:14'),(2,4,'seed-session-2','php script',4,'2026-06-09 16:45:14'),(3,5,'seed-session-3','ai course',2,'2026-06-09 14:45:14'),(4,6,'seed-session-4','invoice',3,'2026-06-09 12:45:14'),(5,7,'seed-session-5','canva kit',1,'2026-06-09 10:45:14'),(6,8,'seed-session-6','productivity tools',5,'2026-06-09 08:45:14'),(7,9,'seed-session-7','seo planner',1,'2026-06-09 06:45:14'),(8,2,'seed-session-8','resume spreadsheet',1,'2026-06-09 04:45:14'),(9,3,'seed-session-9','icons',2,'2026-06-09 02:45:14'),(10,4,'seed-session-10','support macros',1,'2026-06-09 00:45:14'),(11,5,'seed-session-11','automation',2,'2026-06-08 22:45:14'),(12,6,'seed-session-12','landing page',3,'2026-06-08 20:45:14'),(13,NULL,'pg3ruol698rs3a90pchn43ducu','php',3,'2026-06-09 20:46:11'),(14,NULL,'ded884nu8fv4dplce4aq0eejml','php',3,'2026-06-09 20:46:37'),(15,NULL,'kvkmhmmilcg47ajvu1vp3tkv99','php',3,'2026-06-09 20:46:37'),(16,NULL,'f04sng9kmq0m9fklgcph3knbaj','php',3,'2026-06-09 20:53:56');
/*!40000 ALTER TABLE `search_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `settings`
--

DROP TABLE IF EXISTS `settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `setting_key` (`setting_key`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `settings`
--

LOCK TABLES `settings` WRITE;
/*!40000 ALTER TABLE `settings` DISABLE KEYS */;
INSERT INTO `settings` VALUES (1,'site_name','TP7 Digital'),(2,'site_logo',''),(3,'footer_text','Copyright 2026 TP7 Digital. All rights reserved.'),(4,'currency','INR'),(5,'tax_rate','18.00'),(6,'payment_gateway','demo'),(7,'stripe_publishable_key',''),(8,'stripe_secret_key',''),(9,'razorpay_key_id',''),(10,'razorpay_key_secret',''),(11,'paypal_client_id',''),(12,'paypal_client_secret',''),(18,'email_notifications','enabled');
/*!40000 ALTER TABLE `settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `support_tickets`
--

DROP TABLE IF EXISTS `support_tickets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `support_tickets` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `subject` varchar(200) NOT NULL,
  `message` text NOT NULL,
  `status` enum('open','in_progress','closed') DEFAULT 'open',
  `priority` enum('low','medium','high','urgent') DEFAULT 'medium',
  `admin_reply` text DEFAULT NULL,
  `user_response` text DEFAULT NULL,
  `resolution_status` enum('unresolved','waiting_user','resolved') DEFAULT 'unresolved',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_ticket_subject_email` (`email`,`subject`),
  KEY `user_id` (`user_id`),
  KEY `idx_tickets_status_priority` (`status`,`priority`),
  CONSTRAINT `support_tickets_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `support_tickets`
--

LOCK TABLES `support_tickets` WRITE;
/*!40000 ALTER TABLE `support_tickets` DISABLE KEYS */;
INSERT INTO `support_tickets` VALUES (2,2,'Prince Pushpendra Rajak','pushpendrarajak150@gmail.com','Download issue','I purchased the PHP script but the download button did not work on mobile.','closed','urgent','The download permission was refreshed and the product is available again.','Thanks, it is working now.','resolved','2026-05-19 04:22:00',NULL),(3,3,'Aarav Sharma','aarav.sharma@example.com','Payment issue','My demo payment showed pending after checkout. Please check the order.','in_progress','high','We are checking the payment log and will update the order status shortly.','I can share the transaction ID if needed.','waiting_user','2026-05-20 04:22:00',NULL),(4,4,'Priya Mehta','priya.mehta@example.com','Login issue','I forgot my password and reset email is not arriving.','open','medium',NULL,NULL,'unresolved','2026-05-21 04:22:00',NULL),(5,5,'Rohan Verma','rohan.verma@example.com','Refund query','I bought the wrong template and want to understand refund options.','closed','medium','Refund policy details were shared and the request was marked resolved.','Understood, thank you.','resolved','2026-05-22 04:22:00',NULL),(6,6,'Neha Kapoor','neha.kapoor@example.com','Product access issue','The Canva kit is not visible in my orders after purchase.','in_progress','high','We found the order item mismatch and are refreshing your access.','Please update me when done.','waiting_user','2026-05-23 04:22:00',NULL),(7,7,'Vikram Singh','vikram.singh@example.com','Invoice request','Can you provide invoice with GST information for my order?','closed','low','The invoice download button is now available in your order history.','Downloaded successfully.','resolved','2026-05-24 04:22:00',NULL),(8,8,'Ananya Rao','ananya.rao@example.com','Course files missing','The AI course package seems to be missing the prompt workbook.','open','medium',NULL,NULL,'unresolved','2026-05-25 04:22:00',NULL),(9,2,'Prince Pushpendra Rajak','pushpendrarajak150@gmail.com','dgssdgdgsdv','sdfdffdbgb','open','medium',NULL,NULL,'unresolved','2026-06-01 08:32:49',NULL);
/*!40000 ALTER TABLE `support_tickets` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('user','admin','super_admin') DEFAULT 'user',
  `status` enum('active','blocked') DEFAULT 'active',
  `reset_token` varchar(255) DEFAULT NULL,
  `reset_expires` datetime DEFAULT NULL,
  `remember_token` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `last_login_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Super Admin','admin@tp7.com','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','super_admin','active',NULL,NULL,NULL,'2026-05-31 06:43:29','2026-06-10 02:23:57'),(2,'Prince Pushpendra Rajak','pushpendrarajak150@gmail.com','$2y$10$7mUSsWe30rN8K7uEsR/h8.BnAO2B9BeUsiKCQvAs.HCeYX18tekS.','user','active',NULL,NULL,NULL,'2026-05-31 06:43:44',NULL),(3,'Aarav Sharma','aarav.sharma@example.com','$2y$10$PhHJ.UGSctSxBgexdMcUY.q960JmmxjtwVFkEkKhZeR8JLJUHw6my','user','active',NULL,NULL,NULL,'2026-01-08 04:45:00','2026-06-10 02:20:01'),(4,'Priya Mehta','priya.mehta@example.com','$2y$10$PhHJ.UGSctSxBgexdMcUY.q960JmmxjtwVFkEkKhZeR8JLJUHw6my','user','active',NULL,NULL,NULL,'2026-01-17 10:10:00',NULL),(5,'Rohan Verma','rohan.verma@example.com','$2y$10$PhHJ.UGSctSxBgexdMcUY.q960JmmxjtwVFkEkKhZeR8JLJUHw6my','user','active',NULL,NULL,NULL,'2026-02-04 03:50:00',NULL),(6,'Neha Kapoor','neha.kapoor@example.com','$2y$10$PhHJ.UGSctSxBgexdMcUY.q960JmmxjtwVFkEkKhZeR8JLJUHw6my','user','active',NULL,NULL,NULL,'2026-02-21 12:35:00',NULL),(7,'Vikram Singh','vikram.singh@example.com','$2y$10$PhHJ.UGSctSxBgexdMcUY.q960JmmxjtwVFkEkKhZeR8JLJUHw6my','user','blocked',NULL,NULL,NULL,'2026-03-02 07:00:00',NULL),(8,'Ananya Rao','ananya.rao@example.com','$2y$10$PhHJ.UGSctSxBgexdMcUY.q960JmmxjtwVFkEkKhZeR8JLJUHw6my','user','active',NULL,NULL,NULL,'2026-03-14 11:25:00',NULL),(9,'Kabir Khan','kabir.khan@example.com','$2y$10$PhHJ.UGSctSxBgexdMcUY.q960JmmxjtwVFkEkKhZeR8JLJUHw6my','user','active',NULL,NULL,NULL,'2026-04-03 05:40:00',NULL),(10,'Meera Iyer','meera.iyer@example.com','$2y$10$PhHJ.UGSctSxBgexdMcUY.q960JmmxjtwVFkEkKhZeR8JLJUHw6my','user','active',NULL,NULL,NULL,'2026-04-18 03:15:00',NULL),(11,'Siddharth Jain','siddharth.jain@example.com','$2y$10$PhHJ.UGSctSxBgexdMcUY.q960JmmxjtwVFkEkKhZeR8JLJUHw6my','user','active',NULL,NULL,NULL,'2026-05-06 08:05:00',NULL),(12,'Isha Patel','isha.patel@example.com','$2y$10$PhHJ.UGSctSxBgexdMcUY.q960JmmxjtwVFkEkKhZeR8JLJUHw6my','user','active',NULL,NULL,NULL,'2026-05-19 13:55:00',NULL),(13,'Simran Tamrkar','simran123@gmail.com','$2y$10$k5gTYWR/G/pntysaBkwRlueWGRS.8C7UDa26z4fTMY.KEie1KnrOS','user','active',NULL,NULL,NULL,'2026-06-01 05:37:51',NULL),(14,'vishal nikose','vishalnikose@gmail.com','$2y$10$HlZ395lJjfUhLtO.Pt2MqeXrEyHb6fhjlAl1qGe.LTPLCk2TncAze','user','active',NULL,NULL,NULL,'2026-06-01 05:54:23',NULL),(15,'Pragya Rajak','pragyarajak@gmail.com','$2y$10$lgJOt7q.ST2nWJuMBPcYeuuHc41OqaDgxBA3o//JfNK4PwpewC4Dy','user','active',NULL,NULL,NULL,'2026-06-01 08:26:26',NULL),(16,'Nilesh Athiya','nileshathiya@gmail.com','$2y$10$1axaKfoOZ.VNpvF2fRS1IOrIhzfwhDo77ZjbgdMq5eCLbU7xfjAS2','user','active',NULL,NULL,NULL,'2026-06-07 03:01:15',NULL),(17,'Manish Kumar','bainmanishinfo@gmail.com','$2y$10$UPCVNJi9J3f3wG53raTe6OojffdqXTQ9JJPJmvAutAQjBHm2hzYTa','user','active',NULL,NULL,NULL,'2026-06-07 04:00:47',NULL);
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `wishlist`
--

DROP TABLE IF EXISTS `wishlist`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `wishlist` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `session_id` varchar(128) DEFAULT NULL,
  `product_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_user_product` (`user_id`,`product_id`),
  KEY `session_id` (`session_id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `wishlist_product_fk` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  CONSTRAINT `wishlist_user_fk` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wishlist`
--

LOCK TABLES `wishlist` WRITE;
/*!40000 ALTER TABLE `wishlist` DISABLE KEYS */;
INSERT INTO `wishlist` VALUES (1,2,NULL,4,'2026-06-08 20:45:14'),(2,2,NULL,27,'2026-06-07 20:45:14'),(3,2,NULL,34,'2026-06-06 20:45:14'),(4,3,NULL,5,'2026-06-05 20:45:14'),(5,3,NULL,7,'2026-06-04 20:45:14'),(6,4,NULL,30,'2026-06-03 20:45:14'),(7,4,NULL,32,'2026-06-02 20:45:14'),(8,5,NULL,6,'2026-06-01 20:45:14'),(9,5,NULL,29,'2026-05-31 20:45:14'),(10,6,NULL,8,'2026-05-30 20:45:14'),(11,8,NULL,13,'2026-05-29 20:45:14'),(12,9,NULL,33,'2026-05-28 20:45:14');
/*!40000 ALTER TABLE `wishlist` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-06-10  2:24:39
