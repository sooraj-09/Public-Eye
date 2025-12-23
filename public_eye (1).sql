/*
SQLyog Community v13.1.5  (32 bit)
MySQL - 8.0.41-0ubuntu0.22.04.1 : Database - forge
*********************************************************************
*/

/*!40101 SET NAMES utf8 */;

/*!40101 SET SQL_MODE=''*/;

/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
CREATE DATABASE /*!32312 IF NOT EXISTS*/`forge` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;

USE `forge`;

/*Table structure for table `attachments` */

DROP TABLE IF EXISTS `attachments`;

CREATE TABLE `attachments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `complaint_id` bigint unsigned NOT NULL,
  `attachment` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `attachments_complaint_id_foreign` (`complaint_id`),
  CONSTRAINT `attachments_complaint_id_foreign` FOREIGN KEY (`complaint_id`) REFERENCES `complaints` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `attachments` */

insert  into `attachments`(`id`,`complaint_id`,`attachment`,`created_at`,`updated_at`) values 
(1,3,'hgjh-01-05-2025.jpg','2025-05-01 04:06:17','2025-05-01 04:06:17'),
(2,4,'test-01-05-2025.jpg','2025-05-01 09:25:39','2025-05-01 09:25:39'),
(3,5,'test-01-05-2025.jpg','2025-05-01 09:27:18','2025-05-01 09:27:18'),
(4,12,'Road Condition Complaint-02-05-2025.jpg','2025-05-02 05:10:20','2025-05-02 05:43:59'),
(5,13,'Road Condition Complaint-02-05-2025.jpg','2025-05-02 05:16:54','2025-05-02 05:16:54'),
(6,14,'Road Condition Complaint-02-05-2025.jpg','2025-05-02 05:17:10','2025-05-02 05:17:10'),
(7,15,'Road Condition Complaint-02-05-2025.jpg','2025-05-02 05:17:36','2025-05-02 05:17:36'),
(8,16,'Road Condition Complaint-02-05-2025.jpg','2025-05-02 05:19:00','2025-05-02 05:19:00'),
(9,17,'Complaint against Provided machine complaints-02-05-2025.jpg','2025-05-02 07:20:17','2025-05-02 07:25:35'),
(10,18,'Salary pending-02-05-2025.png','2025-05-02 09:33:26','2025-05-02 09:33:26'),
(12,20,'test-02-05-2025.png','2025-05-02 10:20:46','2025-05-02 10:20:46'),
(13,21,'test9-02-05-2025.png','2025-05-02 18:06:53','2025-05-02 18:06:53'),
(14,22,'test-05-05-2025.png','2025-05-05 06:46:48','2025-05-05 06:46:48');

/*Table structure for table `categories` */

DROP TABLE IF EXISTS `categories`;

CREATE TABLE `categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `categories` */

insert  into `categories`(`id`,`title`,`created_at`,`updated_at`) values 
(1,'TV Ads Not Showing','2025-04-29 12:08:08','2025-04-29 12:08:08'),
(2,'TV Display Broken','2025-04-29 12:08:08','2025-04-29 12:08:08'),
(3,'TV Ads Not Showing','2025-04-29 12:10:19','2025-04-29 12:10:19'),
(4,'TV Display Broken','2025-04-29 12:10:19','2025-04-29 12:10:19');

/*Table structure for table `cities` */

DROP TABLE IF EXISTS `cities`;

CREATE TABLE `cities` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `state_id` bigint unsigned NOT NULL,
  `city` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `cities_state_id_foreign` (`state_id`),
  CONSTRAINT `cities_state_id_foreign` FOREIGN KEY (`state_id`) REFERENCES `states` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `cities` */

insert  into `cities`(`id`,`state_id`,`city`,`created_at`,`updated_at`) values 
(5,4,'Kanchipuram','2025-05-05 11:25:40',NULL),
(6,4,'chennai','2025-05-05 11:26:19',NULL),
(7,4,'thoothukudi','2025-05-05 11:26:34',NULL),
(9,4,'madurai','2025-05-05 11:26:50',NULL),
(10,3,'idukki','2025-05-05 11:27:26',NULL),
(11,3,'kollam','2025-05-05 11:27:40',NULL),
(12,3,'trivandrum','2025-05-05 11:28:22',NULL),
(13,3,'pathanamthitta','2025-05-05 11:28:53',NULL),
(14,5,'Jagtial','2025-05-05 11:31:01',NULL),
(15,5,'Jangaon','2025-05-05 11:31:14',NULL),
(16,5,'Kamareddy','2025-05-05 11:31:29',NULL),
(17,5,'Khammam','2025-05-05 11:31:44',NULL);

/*Table structure for table `comments` */

DROP TABLE IF EXISTS `comments`;

CREATE TABLE `comments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `complaint_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `parent_id` int unsigned DEFAULT NULL,
  `commentable_id` int unsigned NOT NULL,
  `commentable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `comment` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `comments_complaint_id_foreign` (`complaint_id`),
  KEY `comments_user_id_foreign` (`user_id`),
  CONSTRAINT `comments_complaint_id_foreign` FOREIGN KEY (`complaint_id`) REFERENCES `complaints` (`id`),
  CONSTRAINT `comments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `comments` */

insert  into `comments`(`id`,`complaint_id`,`user_id`,`parent_id`,`commentable_id`,`commentable_type`,`comment`,`created_at`,`updated_at`) values 
(1,4,28,NULL,4,'App\\Models\\Complaint','test test test','2025-05-01 11:47:09','2025-05-01 11:47:09'),
(2,12,28,NULL,12,'App\\Models\\Complaint','Here some sample remark','2025-05-02 06:12:53','2025-05-02 06:12:53'),
(3,12,28,NULL,12,'App\\Models\\Complaint','Here some sample remark','2025-05-02 06:13:05','2025-05-02 06:13:05'),
(4,12,28,NULL,12,'App\\Models\\Complaint','Here some sample remark','2025-05-02 06:13:50','2025-05-02 06:13:50'),
(5,12,28,NULL,12,'App\\Models\\Complaint','test test111','2025-05-02 06:14:14','2025-05-02 06:14:14'),
(6,17,33,NULL,17,'App\\Models\\Complaint','assign to another','2025-05-02 07:51:49','2025-05-02 07:51:49');

/*Table structure for table `complaint_assignments` */

DROP TABLE IF EXISTS `complaint_assignments`;

CREATE TABLE `complaint_assignments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `complaint_id` bigint unsigned NOT NULL,
  `assigned_to_id` bigint unsigned NOT NULL,
  `assigned_by_id` bigint unsigned DEFAULT NULL,
  `assigned_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `note` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `complaint_assignments_complaint_id_foreign` (`complaint_id`),
  KEY `complaint_assignments_assigned_to_id_foreign` (`assigned_to_id`),
  KEY `complaint_assignments_assigned_by_id_foreign` (`assigned_by_id`),
  CONSTRAINT `complaint_assignments_assigned_by_id_foreign` FOREIGN KEY (`assigned_by_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `complaint_assignments_assigned_to_id_foreign` FOREIGN KEY (`assigned_to_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `complaint_assignments_complaint_id_foreign` FOREIGN KEY (`complaint_id`) REFERENCES `complaints` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `complaint_assignments` */

insert  into `complaint_assignments`(`id`,`complaint_id`,`assigned_to_id`,`assigned_by_id`,`assigned_at`,`note`,`created_at`,`updated_at`) values 
(2,20,33,32,'2025-05-02 10:20:46',NULL,'2025-05-02 10:20:46','2025-05-02 10:20:46'),
(3,20,35,33,'2025-05-02 10:41:22',NULL,'2025-05-02 10:41:22','2025-05-02 10:41:22'),
(4,20,35,35,'2025-05-02 10:42:39',NULL,'2025-05-02 10:42:39','2025-05-02 10:42:39'),
(5,21,34,36,'2025-05-02 18:06:53',NULL,'2025-05-02 18:06:53','2025-05-02 18:06:53'),
(6,22,40,35,'2025-05-05 06:46:48',NULL,'2025-05-05 06:46:48','2025-05-05 06:46:48');

/*Table structure for table `complaints` */

DROP TABLE IF EXISTS `complaints`;

CREATE TABLE `complaints` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `reporting_user` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `department_id` bigint unsigned DEFAULT NULL,
  `office_id` int NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `section_id` bigint unsigned DEFAULT NULL,
  `detail` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `priority` enum('High','Low') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Low',
  `status` enum('Pending','Resolved','Closed','Reopened') COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `complaints_user_id_foreign` (`user_id`),
  KEY `complaints_department_id_foreign` (`department_id`),
  KEY `complaints_section_id_foreign` (`section_id`),
  CONSTRAINT `complaints_department_id_foreign` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`),
  CONSTRAINT `complaints_section_id_foreign` FOREIGN KEY (`section_id`) REFERENCES `sections` (`id`),
  CONSTRAINT `complaints_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `complaints` */

insert  into `complaints`(`id`,`uuid`,`user_id`,`reporting_user`,`department_id`,`office_id`,`title`,`section_id`,`detail`,`priority`,`status`,`created_at`,`updated_at`) values 
(3,'87a162db-36bc-4942-a048-d1a5132d8708',NULL,'',3,6,'hgjh',3,'jlhkjg','Low','Pending','2025-05-01 04:06:17','2025-05-01 04:06:17'),
(4,'dc2a1725-9e0e-4125-976e-41b4e6a59235',28,'28',3,7,'test',2,'test','Low','Pending','2025-05-01 09:25:39','2025-05-01 12:21:19'),
(5,'4f407e81-93c6-4dea-b88f-14473cd42abc',28,'24',3,7,'test',3,'test','Low','Pending','2025-05-01 09:27:18','2025-05-01 09:27:18'),
(6,'06f792a4-40ba-4c92-bd1d-77c7b7e6216f',NULL,'24',NULL,7,'test',NULL,'test12','Low','Pending','2025-05-02 04:20:30','2025-05-02 04:20:30'),
(7,'5d87d3ba-88b3-4f28-bfff-e21063b7db33',NULL,'24',NULL,7,'test',NULL,'sstest','Low','Pending','2025-05-02 04:20:37','2025-05-02 04:20:37'),
(8,'4d4d8a1c-ba88-455b-8aae-7ad5d808e98e',NULL,'24',NULL,7,'test',NULL,'testssss ddfsf sdsd','Low','Pending','2025-05-02 04:21:26','2025-05-02 04:21:26'),
(9,'5f42f414-2b6d-4980-9fb4-623288b5a41f',NULL,'24',NULL,7,'test',NULL,'testssss ddfsf sdsd','Low','Pending','2025-05-02 04:22:29','2025-05-02 04:22:29'),
(10,'212afeed-9abc-469c-8edd-27290f459829',NULL,'24',NULL,7,'test',NULL,'test ss sss ssss','Low','Pending','2025-05-02 04:23:30','2025-05-02 04:23:30'),
(11,'fc8016e3-dfb4-492d-8ec2-e8200d84aacc',NULL,'24',NULL,7,'test',NULL,'test ss sss ssss','Low','Pending','2025-05-02 04:24:43','2025-05-02 04:24:43'),
(12,'0bc642b1-d8b1-4172-b97c-5f08dbff93c7',28,'28',3,7,'Road Condition Complaint',2,'Poor Road Conditions at kerala','Low','Pending','2025-05-02 05:10:20','2025-05-02 06:15:19'),
(13,'826f718d-77e8-4a93-9268-02dee99f8b66',NULL,'32',NULL,7,'Road Condition Complaint',NULL,'Poor Road Conditions at kerala, Please take action','Low','Pending','2025-05-02 05:16:54','2025-05-02 05:45:19'),
(14,'87021583-4bd1-4ac4-b44f-a0e3d1df75a3',NULL,'32',NULL,7,'Road Condition Complaint',NULL,'Poor Road Conditions at kerala','Low','Pending','2025-05-02 05:17:10','2025-05-02 05:17:10'),
(15,'7699e061-434e-4709-8224-d53a4b2cb988',NULL,'32',NULL,7,'Road Condition Complaint',NULL,'Poor Road Conditions at kerala','Low','Pending','2025-05-02 05:17:36','2025-05-02 05:17:36'),
(16,'d2517121-6f86-4347-8fb1-2634b4e1ed82',NULL,'32',NULL,7,'Road Condition Complaint',NULL,'Poor Road Conditions at kerala','Low','Pending','2025-05-02 05:19:00','2025-05-02 05:19:00'),
(17,'29c1e1f2-a2c0-498f-b382-1fdcb30189e1',35,'33',8,8,'Complaint against Provided machine complaints',4,'Complaint against Provided machine complaints\r\n\r\nName - renuka devi\r\nEmployee code - GC/105','High','Closed','2025-05-02 07:20:17','2025-05-02 10:36:38'),
(18,'cb5e781b-3188-402a-b0b5-3bc7810b6991',35,'35',8,10,'Salary pending',4,'Salary pending','High','Closed','2025-05-02 09:33:26','2025-05-02 09:41:27'),
(20,'73f4dbb7-bb14-4d93-98af-33b5266b7772',35,'35',8,10,'test',4,'test','High','Reopened','2025-05-02 10:20:46','2025-05-03 02:18:21'),
(21,'d72fc3eb-11bc-4283-b099-c14fdb2579b2',34,'36',8,9,'test9',5,'test9','Low','Pending','2025-05-02 18:06:53','2025-05-02 18:06:53'),
(22,'adbca508-e22d-4e66-800c-6ac01534760e',40,'35',11,14,'test',9,'test','Low','Pending','2025-05-05 06:46:48','2025-05-05 06:46:48');

/*Table structure for table `contact` */

DROP TABLE IF EXISTS `contact`;

CREATE TABLE `contact` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `contact` */

/*Table structure for table `departments` */

DROP TABLE IF EXISTS `departments`;

CREATE TABLE `departments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `department_title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `department_code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('active','inactive') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `departments_department_code_unique` (`department_code`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `departments` */

insert  into `departments`(`id`,`department_title`,`department_code`,`description`,`status`,`created_at`,`updated_at`,`deleted_at`) values 
(2,'Water authority','WAH',NULL,'active','2025-04-30 04:12:06','2025-04-30 06:15:34','2025-04-30 06:15:34'),
(3,'tests','ddd','jjjhjkh','active','2025-04-30 04:12:28','2025-04-30 06:33:38',NULL),
(4,'test','test','test','active','2025-05-01 00:49:36','2025-05-01 00:49:36',NULL),
(5,'Water authority','WHS','Test department','active','2025-05-01 13:15:44','2025-05-01 13:15:44',NULL),
(6,'test department','fsfs','test department','active','2025-05-01 13:21:30','2025-05-01 13:21:30',NULL),
(7,'rere','rere','rere','active','2025-05-01 13:26:59','2025-05-01 13:26:59',NULL),
(8,'Human resource','HR','Human resource','active','2025-05-02 06:16:27','2025-05-02 06:16:47',NULL),
(9,'kerala university','KER2025','test','active','2025-05-02 11:01:46','2025-05-02 11:01:46',NULL),
(10,'department of computer Applications','mca01','test dept','active','2025-05-02 17:54:56','2025-05-02 17:54:56',NULL),
(11,'Dept of management studeies','MS01','test dept2','active','2025-05-03 04:38:14','2025-05-03 04:38:14',NULL);

/*Table structure for table `districts` */

DROP TABLE IF EXISTS `districts`;

CREATE TABLE `districts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `city_id` bigint unsigned NOT NULL,
  `district` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `districts_city_id_foreign` (`city_id`),
  CONSTRAINT `districts_city_id_foreign` FOREIGN KEY (`city_id`) REFERENCES `cities` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=54 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `districts` */

insert  into `districts`(`id`,`city_id`,`district`,`created_at`,`updated_at`) values 
(3,5,'Chengalpattu','2025-05-05 11:34:21',NULL),
(4,5,'Sriperumbudur','2025-05-05 11:34:41',NULL),
(5,5,'Uthiramerur','2025-05-05 11:34:53',NULL),
(6,5,'Tambaram','2025-05-05 11:35:07',NULL),
(7,6,'Adyar','2025-05-05 11:36:00',NULL),
(8,6,'Thyagaraya Nagar','2025-05-05 11:36:14',NULL),
(9,6,'Velachery','2025-05-05 11:36:24',NULL),
(10,6,'Kodambakkam','2025-05-05 11:36:34',NULL),
(11,7,'Tiruchendur','2025-05-05 11:41:42',NULL),
(12,7,'Sankarankovil','2025-05-05 11:41:46',NULL),
(13,7,'Srivaikuntam','2025-05-05 11:41:49',NULL),
(14,7,'Valliyur','2025-05-05 11:41:51',NULL),
(15,9,'Tirumangalam','2025-05-05 11:45:10',NULL),
(16,9,'Melur','2025-05-05 11:45:22',NULL),
(17,9,'Usilampatti','2025-05-05 11:45:39',NULL),
(18,9,'Sholavandan','2025-05-05 11:45:53',NULL),
(19,9,'Alanganallur','2025-05-05 11:46:04',NULL),
(20,10,'Painavu','2025-05-05 11:47:36',NULL),
(21,10,'Thodupuzha','2025-05-05 11:47:39',NULL),
(22,10,'Kattappana','2025-05-05 11:47:43',NULL),
(23,10,'Munnar','2025-05-05 11:47:46',NULL),
(24,10,'Nedumkandam','2025-05-05 11:47:48',NULL),
(25,10,'Vagamon','2025-05-05 11:47:50',NULL),
(26,11,'kottiyam','2025-05-05 11:48:17',NULL),
(27,11,'karunagapalli','2025-05-05 11:48:30',NULL),
(28,11,'anjal','2025-05-05 11:48:46',NULL),
(29,11,'chadayamangalam','2025-05-05 11:49:02',NULL),
(30,12,'Neyyattinkara','2025-05-05 11:49:35',NULL),
(31,12,'Attingal','2025-05-05 11:50:23',NULL),
(32,12,'Varkala','2025-05-05 11:50:25',NULL),
(33,12,'Kattakada','2025-05-05 11:50:28',NULL),
(34,13,'Adoor','2025-05-05 11:53:00',NULL),
(35,13,'Thiruvalla','2025-05-05 11:53:03',NULL),
(36,13,'Ranni','2025-05-05 11:53:06',NULL),
(37,13,'Pandalam','2025-05-05 11:53:09',NULL),
(38,13,'Kozhencherry','2025-05-05 11:53:12',NULL),
(39,14,'Jagtial','2025-05-05 11:53:14',NULL),
(40,14,'Korutla','2025-05-05 11:53:17',NULL),
(41,14,'Metpally','2025-05-05 11:53:19',NULL),
(42,14,'Dharmapuri','2025-05-05 11:53:23',NULL),
(43,15,'Jangaon','2025-05-05 11:54:09',NULL),
(44,15,'Ghanpur','2025-05-05 11:54:41',NULL),
(45,15,'Raghunathpalle','2025-05-05 11:54:54',NULL),
(46,15,'Kodakandla','2025-05-05 11:55:13',NULL),
(47,16,'Kamareddy','2025-05-05 11:55:44',NULL),
(48,16,'Banswada','2025-05-05 11:55:56',NULL),
(49,16,'Bhiknoor','2025-05-05 11:56:08',NULL),
(50,17,'Khammam','2025-05-05 11:56:39',NULL),
(51,17,'Kothagudem','2025-05-05 11:56:52',NULL),
(52,17,'Sathupalli','2025-05-05 11:57:05',NULL),
(53,17,'Yellandu','2025-05-05 11:57:20',NULL);

/*Table structure for table `failed_jobs` */

DROP TABLE IF EXISTS `failed_jobs`;

CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `failed_jobs` */

/*Table structure for table `guests` */

DROP TABLE IF EXISTS `guests`;

CREATE TABLE `guests` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `guests_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `guests` */

insert  into `guests`(`id`,`name`,`email`,`phone`,`created_at`,`updated_at`) values 
(1,'Ahmad Fareed','fareed@example.com','0191234456','2025-04-29 12:08:08','2025-04-29 12:08:08'),
(2,'Amir Fikri','amir@example.com','0191230001','2025-04-29 12:08:08','2025-04-29 12:08:08'),
(3,'Muhd Fakri','fakri@example.com','0134005020','2025-04-29 12:08:08','2025-04-29 12:08:08');

/*Table structure for table `jobs` */

DROP TABLE IF EXISTS `jobs`;

CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `jobs` */

/*Table structure for table `migrations` */

DROP TABLE IF EXISTS `migrations`;

CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=38 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `migrations` */

insert  into `migrations`(`id`,`migration`,`batch`) values 
(1,'2014_04_01_043359_create_departments_table',1),
(2,'2014_10_12_000000_create_users_table',1),
(3,'2014_10_12_100000_create_password_resets_table',1),
(4,'2019_08_19_000000_create_failed_jobs_table',1),
(5,'2021_04_01_045402_create_sections_table',1),
(6,'2021_04_01_045723_create_offices_table',1),
(7,'2021_04_01_045812_create_seats_table',1),
(8,'2021_04_05_054942_create_states_table',1),
(9,'2021_04_06_054730_create_cities_table',1),
(10,'2021_04_07_054710_create_districts_table',1),
(11,'2021_04_08_033128_create_guests_table',1),
(12,'2021_04_08_034155_create_categories_table',1),
(13,'2021_04_08_034330_create_panels_table',1),
(14,'2021_04_08_034826_create_person_in_charges_table',1),
(15,'2021_04_09_063222_create_complaints_table',1),
(16,'2021_04_23_050501_create_comments_table',1),
(17,'2021_04_23_052820_create_attachments_table',1),
(18,'2021_05_07_015730_alter_users_table_add_picture',1),
(19,'2021_05_07_065256_create_notifications_table',1),
(20,'2021_05_07_065322_create_jobs_table',1),
(21,'2021_05_07_071709_alter_complaints_table_add_uuid',1),
(22,'2021_05_07_074759_alter_users_table_add_uuid',1),
(24,'2025_04_29_164407_update_department_table',2),
(25,'2025_04_29_185331_add_mobile_to_users_table',3),
(26,'2025_04_29_191846_add_isverified_to_users_table',4),
(27,'2025_04_30_034325_altering_section_table',5),
(29,'2025_04_30_040234_add_delete_at',7),
(31,'2025_05_01_035346_drop_guestid_from_complaintd',9),
(32,'2025_04_30_053758_altering_office_table',10),
(33,'2025_05_01_035346_drop_guestid_from_complaints',11),
(34,'2025_05_01_091046_adding_reporting_from_to_complaints',12),
(35,'2025_05_01_161417_create_contact_table',13),
(36,'2025_05_02_095309_creating_complaint_assignment_table',14),
(37,'2025_05_03_021614_update_status_enum_in_complaints_table',15);

/*Table structure for table `notifications` */

DROP TABLE IF EXISTS `notifications`;

CREATE TABLE `notifications` (
  `id` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `notifiable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `notifiable_id` bigint unsigned NOT NULL,
  `data` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `notifications_notifiable_type_notifiable_id_index` (`notifiable_type`,`notifiable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `notifications` */

insert  into `notifications`(`id`,`type`,`notifiable_type`,`notifiable_id`,`data`,`read_at`,`created_at`,`updated_at`) values 
('0d008499-d932-406a-8547-3f508a0282d2','App\\Notifications\\NewRemarkAdded','App\\Models\\User',33,'{\"data\":\"A new remark was added by crew\"}',NULL,'2025-05-02 07:51:51','2025-05-02 07:51:51'),
('ef2e0db1-4b6a-41f8-a7db-662353e49b01','App\\Notifications\\NewRemarkAdded','App\\Models\\User',28,'{\"data\":\"A new remark was added by crew\"}',NULL,'2025-05-02 06:14:16','2025-05-02 06:14:16'),
('f8acd62a-97b9-46d2-87c6-8b06ca8e0c94','App\\Notifications\\NewRemarkAdded','App\\Models\\User',28,'{\"data\":\"A new remark was added by crew\"}',NULL,'2025-05-02 06:13:51','2025-05-02 06:13:51');

/*Table structure for table `offices` */

DROP TABLE IF EXISTS `offices`;

CREATE TABLE `offices` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `department_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `section_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `city` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `district` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `state` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `offices` */

insert  into `offices`(`id`,`title`,`department_id`,`section_id`,`address`,`city`,`district`,`state`,`status`,`created_at`,`updated_at`,`deleted_at`) values 
(5,'sdf','','',NULL,'','','','','2025-04-30 07:57:30','2025-04-30 07:57:30',NULL),
(6,'test','','',NULL,'','','','','2025-05-01 00:51:03','2025-05-01 00:51:03',NULL),
(7,'test','3','3',NULL,'2','1','1','1','2025-05-01 09:20:14','2025-05-01 09:20:14',NULL),
(8,'Gcode technologies','8','4','test','1','1','1','1','2025-05-02 06:20:34','2025-05-02 07:07:20',NULL),
(9,'gcode marketing','8','5','gcode marketing','3','1','2','1','2025-05-02 07:55:14','2025-05-02 07:55:14',NULL),
(10,'new office','8','4','test','2','2','1','1','2025-05-02 08:01:12','2025-05-02 08:01:12',NULL),
(11,'new','10','7','new address','3','2','2','1','2025-05-03 01:32:19','2025-05-03 01:32:19',NULL),
(12,'Test office','11','8','test office','3','1','3','1','2025-05-03 04:53:10','2025-05-03 04:53:10',NULL),
(13,'test','4','9','test','3','1','2','1','2025-05-03 05:10:50','2025-05-03 05:10:50',NULL),
(14,'test1','11','9','test1','1','1','1','1','2025-05-03 05:25:27','2025-05-03 05:25:27',NULL);

/*Table structure for table `panels` */

DROP TABLE IF EXISTS `panels`;

CREATE TABLE `panels` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `district_id` bigint unsigned NOT NULL,
  `type` enum('Clinic','Hospital') COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `postcode` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `latitude` double DEFAULT NULL,
  `longitude` double DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `panels_district_id_foreign` (`district_id`),
  CONSTRAINT `panels_district_id_foreign` FOREIGN KEY (`district_id`) REFERENCES `districts` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `panels` */

/*Table structure for table `password_resets` */

DROP TABLE IF EXISTS `password_resets`;

CREATE TABLE `password_resets` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  KEY `password_resets_email_index` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `password_resets` */

insert  into `password_resets`(`email`,`token`,`created_at`) values 
('renukavignesh96@gmail.com','$2y$10$vH/7gAhvzEQSOQj9nRAZM.OypvPmp4bSlsyXNVCS0rXTnZmALgpTG','2025-04-29 11:59:49');

/*Table structure for table `person_in_charges` */

DROP TABLE IF EXISTS `person_in_charges`;

CREATE TABLE `person_in_charges` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `panel_id` bigint unsigned NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `person_in_charges_panel_id_foreign` (`panel_id`),
  CONSTRAINT `person_in_charges_panel_id_foreign` FOREIGN KEY (`panel_id`) REFERENCES `panels` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `person_in_charges` */

/*Table structure for table `seats` */

DROP TABLE IF EXISTS `seats`;

CREATE TABLE `seats` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `seat_no` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `seats` */

/*Table structure for table `sections` */

DROP TABLE IF EXISTS `sections`;

CREATE TABLE `sections` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `department_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `section_code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `sections_section_code_unique` (`section_code`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `sections` */

insert  into `sections`(`id`,`title`,`department_id`,`section_code`,`description`,`status`,`created_at`,`updated_at`,`deleted_at`) values 
(1,'test','2','ddd','ddd','1','2025-04-30 04:34:24','2025-04-30 06:43:29','2025-04-30 06:43:29'),
(2,'testssss','3','testsss','new sectionssss','1','2025-04-30 06:44:02','2025-04-30 06:49:52',NULL),
(3,'test','3','WAH','test','1','2025-05-01 00:49:52','2025-05-01 00:49:52',NULL),
(4,'IT','8','IT','Information technologies','1','2025-05-02 06:17:14','2025-05-02 06:18:27',NULL),
(5,'Marketing','8','MR','Marketing','1','2025-05-02 07:53:20','2025-05-02 07:53:20',NULL),
(6,'E-grant','9','Eg01','Test','1','2025-05-02 11:02:37','2025-05-02 11:02:37',NULL),
(7,'mca second year','10','mca03','test section','1','2025-05-02 17:55:32','2025-05-02 17:55:32',NULL),
(8,'MBA s4','11','s4','test complaint','1','2025-05-03 04:38:53','2025-05-03 04:38:53',NULL),
(9,'mba s3','11','s3','test','1','2025-05-03 04:54:45','2025-05-03 04:54:45',NULL);

/*Table structure for table `states` */

DROP TABLE IF EXISTS `states`;

CREATE TABLE `states` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `state` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `states` */

insert  into `states`(`id`,`state`,`created_at`,`updated_at`) values 
(3,'kerala','2025-04-29 12:14:07','2025-04-29 12:14:07'),
(4,'Tamil Nadu',NULL,NULL),
(5,'.Telungana',NULL,NULL);

/*Table structure for table `users` */

DROP TABLE IF EXISTS `users`;

CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mobile` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_verified` tinyint(1) NOT NULL DEFAULT '0',
  `picture` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `role` enum('officer','admin','staff','superadmin') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'admin',
  `department_id` bigint unsigned DEFAULT NULL,
  `office_id` int NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  UNIQUE KEY `users_mobile_unique` (`mobile`),
  KEY `users_department_id_foreign` (`department_id`),
  CONSTRAINT `users_department_id_foreign` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=42 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `users` */

insert  into `users`(`id`,`uuid`,`name`,`email`,`mobile`,`is_verified`,`picture`,`role`,`department_id`,`office_id`,`email_verified_at`,`password`,`remember_token`,`created_at`,`updated_at`) values 
(4,'e7f4a513-cdf2-4590-b15a-18317274c1d9','admin','admin@gmail.com',NULL,1,'admin_01-05-2025.png','admin',NULL,0,NULL,'$2y$10$M6DAImCkdRpiaCmTlAtc.ejF8B0md71gNW1KJVc7Npagz4yEhr8Ge','pi32QTTtOCYRvOb45xaxlleFfbLr91C81oRMj8EAk1IGYercNB3ZXLMeiJxk','2025-04-29 12:08:08','2025-05-01 13:30:44'),
(26,'a176d362-fbdc-46ee-8c58-6cc46c4d3eb3','officer','officer@gcode.com','8667630000',1,NULL,'officer',NULL,0,NULL,'$2y$10$M6DAImCkdRpiaCmTlAtc.ejF8B0md71gNW1KJVc7Npagz4yEhr8Ge',NULL,'2025-04-30 07:57:31','2025-04-30 07:57:31'),
(27,'2f5e0c84-f973-42d0-8a1c-4140d4e0b998','test','renuka@xminds.com','8669626354',1,NULL,'officer',NULL,6,NULL,'$2y$10$M6DAImCkdRpiaCmTlAtc.ejF8B0md71gNW1KJVc7Npagz4yEhr8Ge',NULL,'2025-05-01 00:51:03','2025-05-01 00:51:03'),
(28,'d718fb7c-9715-4ead-b98f-6bcf32540a78','test','renuka+officer1@xminds.com','8654789654',1,NULL,'officer',NULL,7,NULL,'$2y$10$M6DAImCkdRpiaCmTlAtc.ejF8B0md71gNW1KJVc7Npagz4yEhr8Ge',NULL,'2025-05-01 09:20:14','2025-05-01 09:20:14'),
(29,'61b79267-0bae-47eb-9268-55f10687a3be','Renuka','renukaravi96@gmail.com','8667639298',1,NULL,'admin',NULL,0,NULL,'$2y$10$B2WFo8dfe3TvlzMV0WXIy.rBRAKbXuvmVHqsd40Hh2zdfbxRpdBNO',NULL,'2025-05-01 13:04:03','2025-05-01 13:05:00'),
(31,'cd800078-a24d-4b15-b1ff-26a5b943cb5e','george','george@gmail.com','5632147896',1,NULL,'admin',NULL,0,NULL,'$2y$10$/iDrsQMX1FUSXNJ0KqRwr.sWiThqMOf4rHPmLzQYqXcomrZe1qUyq',NULL,'2025-05-02 05:05:22','2025-05-02 05:05:50'),
(32,'6493b29b-30ea-4477-a5fb-2ccc32b67ae5','peter','peter@gmail.com','8563214756',1,NULL,'staff',NULL,0,NULL,'$2y$10$ABv5KmpkR1GD6GTQskALWO0KJDc3e9E9vf3WpKsaqm5f6UMBy2KiS',NULL,'2025-05-02 05:08:09','2025-05-02 05:08:24'),
(33,'714c2d05-997b-457f-9228-23f9a70dc389','Gcode technologies','hrofficer@gcode.com','9654125785',1,NULL,'officer',NULL,8,NULL,'$2y$10$ULrCFCgzd5TWkaQBJ2OruOm8Ddtz3/Nu9jO5pOZ2CqERXhrYDqZue',NULL,'2025-05-02 06:20:34','2025-05-02 06:20:34'),
(34,'b3d0d34c-86fb-468b-94bf-3664995b61bf','gcode marketing','marketing@gcode.com','8563214755',1,NULL,'officer',NULL,9,NULL,'$2y$10$hHa1xk7tPazlC6BJ7lsSfORGrUAj6CS8.a7JSAGdp.mPkU4uHN1Ty',NULL,'2025-05-02 07:55:14','2025-05-02 07:55:14'),
(35,'02a6ce05-f790-457c-814f-14726716dd2f','pm','pm@gmail.com','8965421458',1,NULL,'officer',NULL,10,NULL,'$2y$10$ITU1FeiET5/70cHqkVYVGuZ4/hGFGLAFVCnafLbApF1NgHmmGHKCi',NULL,'2025-05-02 08:01:12','2025-05-02 08:01:12'),
(36,'61e49fa9-987e-4440-8917-b82fe768e925','srj','soorajudayn@gmail.com','7356679209',1,NULL,'staff',NULL,0,NULL,'$2y$10$6y5GOh2.Her5sa/jLXvgHeuZkPqoja03r.MS4JSXDn6j.x2Dbt936',NULL,'2025-05-02 10:55:27','2025-05-02 10:57:34'),
(37,'672e9850-99f3-4784-98da-14d854efdb26','new','sooraj@gmail.com','9632587400',1,NULL,'officer',NULL,11,NULL,'$2y$10$xq9rJYlw0c6Vd3aS1xWMOOn6DSnWF89loVI4vi3pu5dF1dh7iroa.',NULL,'2025-05-03 01:32:19','2025-05-03 01:32:19'),
(38,'446baa54-ccca-48a5-8a84-5dabd1cc1e37','Test office','testoffice@gcode.com','8662534563',1,NULL,'officer',NULL,12,NULL,'$2y$10$sq.IIstxO3Eah4sYlkUVpeWYXWN1QyHIROXl52VehijpzvU1sGxcS',NULL,'2025-05-03 04:53:10','2025-05-03 04:53:10'),
(40,'8f129597-f6cb-4467-b260-5b4aae5ca4b2','test1','test1@gmail.com','9605375832',1,NULL,'officer',NULL,14,NULL,'$2y$10$YD3.wubpDwNHA0d8IpyJoedeOxA5sMLL0uBCrmfQvr7HoVbW1eG/O',NULL,'2025-05-03 05:25:27','2025-05-03 05:25:27'),
(41,'6a972ed9-4f46-43b2-9cc7-50eba1716a38','pub1 user','pubuser1@gmail.com','8963258563',1,NULL,'staff',NULL,0,NULL,'$2y$10$rXcGtCWY6nJILn0Od6Hze.ds30zXBYhUXc6bVfv9R3VSf/SboWrda',NULL,'2025-05-03 05:39:57','2025-05-03 05:40:22');

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
