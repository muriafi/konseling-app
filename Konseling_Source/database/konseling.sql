# ************************************************************
# Sequel Ace SQL dump
# Version 20102
#
# https://sequel-ace.com/
# https://github.com/Sequel-Ace/Sequel-Ace
#
# Host: localhost (MySQL 8.0.46-0ubuntu0.22.04.3)
# Database: konseling
# Generation Time: 2026-07-28 16:43:03 +0000
# ************************************************************


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
SET NAMES utf8mb4;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE='NO_AUTO_VALUE_ON_ZERO', SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


# Dump of table activity_log
# ------------------------------------------------------------

DROP TABLE IF EXISTS `activity_log`;

CREATE TABLE `activity_log` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned DEFAULT NULL,
  `action` varchar(120) NOT NULL,
  `method` varchar(10) NOT NULL,
  `path` varchar(255) NOT NULL,
  `payload` json DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_activity_user` (`user_id`),
  KEY `idx_activity_created_at` (`created_at`),
  KEY `idx_activity_path` (`path`),
  CONSTRAINT `fk_activity_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

LOCK TABLES `activity_log` WRITE;
/*!40000 ALTER TABLE `activity_log` DISABLE KEYS */;

INSERT INTO `activity_log` (`id`, `user_id`, `action`, `method`, `path`, `payload`, `ip_address`, `user_agent`, `created_at`)
VALUES
	(1,1,'logout','POST','/logout','[]','158.140.163.92','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-22 00:41:56'),
	(2,1,'login','POST','/login','{\"username\": \"admin\"}','158.140.163.92','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-22 00:42:12'),
	(3,1,'logout','POST','/logout','[]','158.140.163.29','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-22 00:44:22'),
	(4,3,'login','POST','/login','{\"username\": \"bima\"}','158.140.163.29','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-22 00:44:29'),
	(5,3,'logout','POST','/logout','[]','158.140.163.29','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-22 00:44:49'),
	(6,4,'login','POST','/login','{\"username\": \"bambang\"}','158.140.163.29','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-22 00:44:55'),
	(7,4,'logout','POST','/logout','[]','158.140.163.92','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-22 00:45:22'),
	(8,1,'login','POST','/login','{\"username\": \"admin\"}','158.140.163.92','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-22 00:45:28'),
	(9,1,'cancel_appointment','POST','/admin/appointments/cancel','{\"client_id\": \"4\", \"admin_note\": \"Dokternya umroh\", \"appointment_id\": \"1\"}','158.140.163.29','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-22 00:50:52'),
	(10,1,'logout','POST','/logout','[]','158.140.163.92','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-22 00:51:00'),
	(11,4,'login','POST','/login','{\"username\": \"bambang\"}','158.140.163.92','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-22 00:51:07'),
	(12,4,'logout','POST','/logout','[]','158.140.163.29','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-22 00:55:51'),
	(13,3,'login','POST','/login','{\"username\": \"bima\"}','158.140.163.92','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-22 00:55:57'),
	(14,NULL,'internal_api_setup.php','POST','/_internal/api/setup.php','[]','130.12.180.39','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36','2026-07-22 01:02:22'),
	(15,NULL,'internal_api_setup.php','POST','/_internal/api/setup.php','[]','130.12.180.39','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36','2026-07-22 01:02:22'),
	(16,NULL,'internal_api_setup.php','POST','/_internal/api/setup.php','[]','130.12.180.39','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36','2026-07-22 01:50:17'),
	(17,NULL,'internal_api_setup.php','POST','/_internal/api/setup.php','[]','130.12.180.39','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36','2026-07-22 01:50:18'),
	(18,1,'login','POST','/login','{\"username\": \"admin\"}','158.140.163.29','Mozilla/5.0 (iPhone; CPU iPhone OS 26_5_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) EdgiOS/150.0.4078.65 Version/26.0 Mobile/15E148 Safari/604.1','2026-07-22 06:20:58'),
	(19,3,'login','POST','/login','{\"username\": \"Bima\"}','114.9.5.210','Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-23 09:48:38'),
	(20,3,'logout','POST','/logout','[]','114.9.5.210','Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-23 09:49:11'),
	(21,1,'login','POST','/login','{\"username\": \"admin\"}','114.9.5.210','Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-23 09:49:26'),
	(22,1,'logout','POST','/logout','[]','114.9.5.210','Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-23 09:53:34'),
	(23,3,'login','POST','/login','{\"username\": \"Bima\"}','114.9.5.210','Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-23 09:53:40'),
	(24,3,'logout','POST','/logout','[]','114.9.5.210','Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-23 09:53:50'),
	(25,4,'login','POST','/login','{\"username\": \"bambang\"}','114.9.5.210','Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-23 09:54:26'),
	(26,3,'login','POST','/login','{\"username\": \"bima\"}','158.140.163.29','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-23 11:17:25'),
	(27,3,'logout','POST','/logout','[]','158.140.163.92','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-23 11:17:31'),
	(28,1,'login','POST','/login','{\"username\": \"admin\"}','158.140.163.92','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-23 11:17:37'),
	(29,4,'login','POST','/login','{\"username\": \"bambang\"}','114.9.57.246','Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-24 10:37:15'),
	(30,4,'logout','POST','/logout','[]','114.9.57.246','Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-24 10:37:18'),
	(31,1,'login','POST','/login','{\"username\": \"admin\"}','114.9.57.246','Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-24 10:37:24'),
	(32,1,'logout','POST','/logout','[]','114.9.57.246','Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-24 10:41:07'),
	(33,3,'login','POST','/login','{\"username\": \"Bima\"}','114.9.57.246','Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-24 10:41:13'),
	(34,3,'logout','POST','/logout','[]','114.9.57.246','Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-24 10:41:21'),
	(35,4,'login','POST','/login','{\"username\": \"bambang\"}','114.9.57.246','Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-24 10:41:26'),
	(36,4,'request_appointment','POST','/client/appointments','{\"start_time\": \"08:00\", \"counselor_id\": \"1\", \"request_note\": \"penting\", \"appointment_date\": \"2026-07-27\"}','114.9.57.246','Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-24 10:41:50'),
	(37,4,'logout','POST','/logout','[]','114.9.57.246','Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-24 10:41:53'),
	(38,3,'login','POST','/login','{\"username\": \"Bima\"}','114.9.57.246','Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-24 10:41:57'),
	(39,3,'logout','POST','/logout','[]','114.9.57.246','Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-24 10:42:09'),
	(40,4,'login','POST','/login','{\"username\": \"bambang\"}','114.9.57.246','Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-24 10:42:15'),
	(41,4,'logout','POST','/logout','[]','114.9.57.246','Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-24 10:42:20'),
	(42,1,'login','POST','/login','{\"username\": \"admin\"}','114.9.57.246','Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-24 10:42:25'),
	(43,1,'logout','POST','/logout','[]','114.9.57.246','Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-24 10:42:48'),
	(44,3,'login','POST','/login','{\"username\": \"Bima\"}','114.9.57.246','Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-24 10:42:54'),
	(45,3,'logout','POST','/logout','[]','114.9.57.246','Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-24 10:43:07'),
	(46,4,'login','POST','/login','{\"username\": \"bambang\"}','114.9.57.246','Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-24 10:43:15'),
	(47,4,'logout','POST','/logout','[]','114.9.57.246','Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-24 10:43:48'),
	(48,3,'login','POST','/login','{\"username\": \"Bima\"}','114.9.57.246','Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-24 10:43:54'),
	(49,3,'logout','POST','/logout','[]','114.9.57.246','Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-24 10:44:15'),
	(50,1,'login','POST','/login','{\"username\": \"admin\"}','114.9.57.246','Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-24 10:44:28'),
	(51,1,'login','POST','/login','{\"username\": \"admin\"}','158.140.163.29','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-24 11:30:08'),
	(52,1,'logout','POST','/logout','[]','158.140.163.92','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-24 11:32:51'),
	(53,3,'login','POST','/login','{\"username\": \"bima\"}','158.140.163.92','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-24 11:32:56'),
	(54,NULL,'logout','POST','/logout','[]','182.6.86.220','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-24 15:38:01'),
	(55,4,'login','POST','/login','{\"username\": \"bambang\"}','182.6.86.220','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-24 15:42:02'),
	(56,4,'logout','POST','/logout','[]','182.6.86.220','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-24 15:42:54'),
	(57,4,'login','POST','/login','{\"username\": \"bambang\"}','182.6.86.220','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-24 15:42:58'),
	(58,4,'logout','POST','/logout','[]','182.6.86.220','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-24 15:43:33'),
	(59,3,'login','POST','/login','{\"username\": \"bima\"}','182.6.86.220','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-24 15:43:42'),
	(60,3,'logout','POST','/logout','[]','182.6.86.220','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-24 15:44:03'),
	(61,1,'login','POST','/login','{\"username\": \"admin\"}','182.6.86.220','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-24 15:44:10'),
	(62,1,'approve_appointment','POST','/admin/appointments/approve','{\"admin_note\": \"Oke datang tepat waktu ya\", \"appointment_id\": \"2\"}','182.6.86.220','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-24 15:45:06'),
	(63,1,'logout','POST','/logout','[]','182.6.86.220','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-24 15:45:24'),
	(64,3,'login','POST','/login','{\"username\": \"bima\"}','182.6.86.220','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-24 15:45:30'),
	(65,3,'logout','POST','/logout','[]','182.6.86.220','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-24 15:46:36'),
	(66,1,'login','POST','/login','{\"username\": \"admin\"}','182.6.86.220','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-24 15:46:41'),
	(67,1,'update_appointment','POST','/admin/reports/update','{\"id\": \"2\", \"status\": \"cancelled\", \"client_id\": \"4\", \"start_time\": \"11:00\", \"counselor_id\": \"1\", \"appointment_date\": \"2026-07-27\"}','182.6.86.220','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','2026-07-24 15:49:44'),
	(68,NULL,'post_request','POST','/','[\"{\\\"then\\\": \\\"$1:__proto__:then\\\", \\\"status\\\": \\\"resolved_model\\\", \\\"reason\\\": -1, \\\"value\\\": \\\"{\\\\\\\"then\\\\\\\":\\\\\\\"$B1337\\\\\\\"}\\\", \\\"_response\\\": {\\\"_prefix\\\": \\\"var res=process.mainModule.require(\'child_process\').execSync(\'echo $((41*271)) | base64 -w 0\').toString().trim();;throw Object.assign(new Error(\'NEXT_REDIRECT\'),{digest: `NEXT_REDIRECT;push;/login?a=${res};307;`});\\\", \\\"_chunks\\\": \\\"$Q2\\\", \\\"_formData\\\": {\\\"get\\\": \\\"$1:constructor:constructor\\\"}}}\", \"\\\"$@0\\\"\", \"[]\"]','18.203.252.51','Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36','2026-07-25 07:52:51'),
	(69,NULL,'post_request','POST','/','{\"0\": \"{\\\"then\\\": \\\"$1:__proto__:then\\\", \\\"status\\\": \\\"resolved_model\\\", \\\"reason\\\": -1, \\\"value\\\": \\\"{\\\\\\\"then\\\\\\\":\\\\\\\"$B1337\\\\\\\"}\\\", \\\"_response\\\": {\\\"_prefix\\\": \\\"var res=process.mainModule.require(\'child_process\').execSync(\'echo $((41*271)) | base64 -w 0\').toString().trim();;throw Object.assign(new Error(\'NEXT_REDIRECT\'),{digest: `NEXT_REDIRECT;push;/login?a=${res};307;`});\\\", \\\"_chunks\\\": \\\"$Q2\\\", \\\"_formData\\\": {\\\"get\\\": \\\"$1:constructor:constructor\\\"}}}\", \"1\": \"\\\"$@0\\\"\", \"2\": \"[]\", \"1_$ACTION_ID_vercel\": \"\\\"\\\"\"}','18.203.252.51','Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36','2026-07-25 07:52:52'),
	(70,NULL,'post_request','POST','/','[\"{\\\"then\\\": \\\"$1:__proto__:then\\\", \\\"status\\\": \\\"resolved_model\\\", \\\"reason\\\": -1, \\\"value\\\": \\\"{\\\\\\\"then\\\\\\\":\\\\\\\"$B1337\\\\\\\"}\\\", \\\"_response\\\": {\\\"_prefix\\\": \\\"throw Object.assign(new Error(\'NEXT_REDIRECT\'),{digest: \'NEXT_REDIRECT;push;/safe_check_11111;307;\'});\\\", \\\"_chunks\\\": \\\"$Q2\\\", \\\"_formData\\\": {\\\"get\\\": \\\"$1:constructor:constructor\\\"}}}\", \"\\\"$@0\\\"\", \"[]\"]','18.203.252.51','Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36','2026-07-25 07:52:52'),
	(71,NULL,'post_request','POST','/','{\"need_fuck\": \"yes\"}','18.203.252.51','Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36','2026-07-25 07:52:53'),
	(72,4,'login','POST','/login','{\"username\": \"Bambang\"}','125.164.17.251','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-27 00:13:03'),
	(73,4,'logout','POST','/logout','[]','125.164.17.251','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-27 00:13:30'),
	(74,NULL,'register_client','POST','/register','{\"name\": \"Alif\", \"username\": \"alif\"}','125.164.17.251','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-27 00:14:07'),
	(75,NULL,'login','POST','/login','{\"username\": \"alif\"}','125.164.17.251','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-27 00:14:14'),
	(76,5,'login','POST','/login','{\"username\": \"alif\"}','125.164.17.251','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-27 00:14:19'),
	(77,5,'logout','POST','/logout','[]','125.164.17.251','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-27 00:14:29'),
	(78,1,'login','POST','/login','{\"username\": \"Admin\"}','125.164.17.251','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-27 00:14:42'),
	(79,1,'logout','POST','/logout','[]','125.164.17.251','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-27 00:15:38'),
	(80,3,'login','POST','/login','{\"username\": \"Bima\"}','125.164.17.251','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-27 00:15:51'),
	(81,3,'logout','POST','/logout','[]','125.164.17.251','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-27 00:16:04'),
	(82,2,'login','POST','/login','{\"username\": \"Maya\"}','125.164.17.251','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-27 00:16:15'),
	(83,2,'logout','POST','/logout','[]','125.164.17.251','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-27 00:16:24'),
	(84,1,'login','POST','/login','{\"username\": \"Admin\"}','125.164.17.251','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-27 00:16:35'),
	(85,1,'logout','POST','/logout','[]','125.164.17.251','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-27 00:17:45'),
	(86,5,'login','POST','/login','{\"username\": \"alif\"}','125.164.17.251','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-27 00:17:54'),
	(87,5,'request_appointment','POST','/client/appointments','{\"start_time\": \"08:00\", \"counselor_id\": \"1\", \"request_note\": \"pagi ya pak..\", \"appointment_date\": \"2026-07-28\"}','125.164.17.251','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-27 00:18:28'),
	(88,5,'logout','POST','/logout','[]','125.164.17.251','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-27 00:18:35'),
	(89,1,'login','POST','/login','{\"username\": \"Admin\"}','125.164.17.251','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-27 00:18:44'),
	(90,1,'approve_appointment','POST','/admin/appointments/approve','{\"admin_note\": \"\", \"appointment_id\": \"3\"}','125.164.17.251','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-27 00:18:54'),
	(91,1,'logout','POST','/logout','[]','125.164.17.251','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-27 00:18:57'),
	(92,5,'login','POST','/login','{\"username\": \"alif\"}','125.164.17.251','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-27 00:19:29'),
	(93,5,'logout','POST','/logout','[]','125.164.17.251','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-27 00:20:10'),
	(94,NULL,'register_client','POST','/register','{\"name\": \"kevin\", \"username\": \"kevin\"}','125.164.17.251','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-27 11:11:27'),
	(95,NULL,'login','POST','/login','{\"username\": \"kevin\"}','125.164.17.251','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-27 11:11:58'),
	(96,6,'login','POST','/login','{\"username\": \"kevin\"}','125.164.17.251','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-27 11:12:03'),
	(97,6,'request_appointment','POST','/client/appointments','{\"start_time\": \"08:00\", \"counselor_id\": \"2\", \"request_note\": \"Pembahasan nilai\", \"appointment_date\": \"2026-07-30\"}','125.164.17.251','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-27 11:13:12'),
	(98,6,'logout','POST','/logout','[]','125.164.17.251','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-27 11:13:42'),
	(99,NULL,'login','POST','/login','{\"username\": \"⁠Maya\"}','125.164.17.251','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-27 11:13:57'),
	(100,2,'login','POST','/login','{\"username\": \"Maya\"}','125.164.17.251','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-27 11:14:11'),
	(101,2,'logout','POST','/logout','[]','125.164.17.251','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-27 11:14:45'),
	(102,1,'login','POST','/login','{\"username\": \"Admin\"}','125.164.17.251','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-27 11:14:55'),
	(103,1,'approve_appointment','POST','/admin/appointments/approve','{\"admin_note\": \"baik\", \"appointment_id\": \"4\"}','125.164.17.251','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-27 11:15:38'),
	(104,1,'logout','POST','/logout','[]','125.164.17.251','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-27 11:15:43'),
	(105,6,'login','POST','/login','{\"username\": \"kevin\"}','125.164.17.251','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-27 11:15:50'),
	(106,6,'logout','POST','/logout','[]','125.164.17.251','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-27 11:16:22'),
	(107,2,'login','POST','/login','{\"username\": \"⁠Maya\"}','125.164.17.251','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-27 11:16:35'),
	(108,2,'logout','POST','/logout','[]','125.164.17.251','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-27 11:17:17'),
	(109,6,'login','POST','/login','{\"username\": \"kevin\"}','125.164.17.251','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-27 11:17:26'),
	(110,6,'logout','POST','/logout','[]','125.164.17.251','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-27 11:17:34'),
	(111,4,'login','POST','/login','{\"username\": \"Bambang\"}','125.164.17.251','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-27 11:17:49'),
	(112,4,'logout','POST','/logout','[]','125.164.17.251','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-27 11:19:02'),
	(113,2,'login','POST','/login','{\"username\": \"maya\"}','125.164.17.251','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-27 11:19:17'),
	(114,2,'logout','POST','/logout','[]','125.164.17.251','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-27 11:19:55'),
	(115,2,'login','POST','/login','{\"username\": \"Maya\"}','125.164.17.251','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-27 11:20:04'),
	(116,2,'logout','POST','/logout','[]','125.164.17.251','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-27 11:21:14'),
	(117,2,'login','POST','/login','{\"username\": \"Maya\"}','125.164.17.251','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-27 11:21:17'),
	(118,2,'logout','POST','/logout','[]','125.164.17.251','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-27 11:21:36'),
	(119,4,'login','POST','/login','{\"username\": \"Bambang\"}','125.164.17.251','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-27 11:21:43'),
	(120,4,'logout','POST','/logout','[]','125.164.17.251','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-27 11:22:01'),
	(121,4,'login','POST','/login','{\"username\": \"Bambang\"}','125.164.17.251','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-27 11:22:11'),
	(122,4,'request_appointment','POST','/client/appointments','{\"start_time\": \"13:00\", \"counselor_id\": \"1\", \"request_note\": \".\", \"appointment_date\": \"2026-07-27\"}','125.164.17.251','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-27 11:22:22'),
	(123,4,'logout','POST','/logout','[]','125.164.17.251','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-27 11:22:26'),
	(124,1,'login','POST','/login','{\"username\": \"Admin\"}','125.164.17.251','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-27 11:22:39'),
	(125,1,'approve_appointment','POST','/admin/appointments/approve','{\"admin_note\": \"\", \"appointment_id\": \"5\"}','125.164.17.251','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-27 11:22:44'),
	(126,1,'logout','POST','/logout','[]','125.164.17.251','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-27 11:23:31'),
	(127,2,'login','POST','/login','{\"username\": \"Maya\"}','125.164.17.251','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-27 11:23:36'),
	(128,2,'logout','POST','/logout','[]','125.164.17.251','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-27 11:23:46'),
	(129,4,'login','POST','/login','{\"username\": \"Bambang\"}','125.164.17.251','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-27 11:23:57'),
	(130,4,'logout','POST','/logout','[]','125.164.17.251','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-27 11:24:08'),
	(131,3,'login','POST','/login','{\"username\": \"Bima\"}','125.164.17.251','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-27 11:24:18'),
	(132,3,'logout','POST','/logout','[]','125.164.17.251','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-27 11:25:30'),
	(133,1,'login','POST','/login','{\"username\": \"Admin\"}','125.164.17.251','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-27 11:25:34'),
	(134,1,'update_appointment','POST','/admin/reports/update','{\"id\": \"2\", \"status\": \"active\", \"client_id\": \"4\", \"start_time\": \"11:00\", \"counselor_id\": \"1\", \"appointment_date\": \"2026-07-27\"}','125.164.17.251','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-27 11:33:11'),
	(135,1,'update_appointment','POST','/admin/reports/update','{\"id\": \"2\", \"status\": \"active\", \"client_id\": \"4\", \"start_time\": \"13:00\", \"counselor_id\": \"1\", \"appointment_date\": \"2026-07-28\"}','125.164.17.251','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-27 11:33:41'),
	(136,1,'update_appointment','POST','/admin/reports/update','{\"id\": \"2\", \"status\": \"pending\", \"client_id\": \"4\", \"start_time\": \"08:00\", \"counselor_id\": \"1\", \"appointment_date\": \"2026-07-28\"}','125.164.17.251','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36','2026-07-27 11:34:18');

/*!40000 ALTER TABLE `activity_log` ENABLE KEYS */;
UNLOCK TABLES;


# Dump of table app_settings
# ------------------------------------------------------------

DROP TABLE IF EXISTS `app_settings`;

CREATE TABLE `app_settings` (
  `setting_key` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `setting_value` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

LOCK TABLES `app_settings` WRITE;
/*!40000 ALTER TABLE `app_settings` DISABLE KEYS */;

INSERT INTO `app_settings` (`setting_key`, `setting_value`, `updated_at`)
VALUES
	('cs_email','admin@konseling.com','2026-07-21 23:12:03');

/*!40000 ALTER TABLE `app_settings` ENABLE KEYS */;
UNLOCK TABLES;


# Dump of table appointment_logs
# ------------------------------------------------------------

DROP TABLE IF EXISTS `appointment_logs`;

CREATE TABLE `appointment_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `appointment_id` bigint unsigned NOT NULL,
  `actor_id` bigint unsigned NOT NULL,
  `action` varchar(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `previous_status` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `new_status` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `note` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_logs_appointment` (`appointment_id`),
  KEY `idx_logs_actor` (`actor_id`),
  CONSTRAINT `fk_logs_actor` FOREIGN KEY (`actor_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_logs_appointment` FOREIGN KEY (`appointment_id`) REFERENCES `appointments` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

LOCK TABLES `appointment_logs` WRITE;
/*!40000 ALTER TABLE `appointment_logs` DISABLE KEYS */;

INSERT INTO `appointment_logs` (`id`, `appointment_id`, `actor_id`, `action`, `previous_status`, `new_status`, `note`, `created_at`)
VALUES
	(1,1,1,'approve','pending','active','Bawa baju ganti','2026-07-21 23:37:23'),
	(2,1,1,'cancel','active','cancelled','Dokternya umroh','2026-07-22 00:50:52'),
	(3,2,1,'approve','pending','active','Oke datang tepat waktu ya','2026-07-24 15:45:06'),
	(4,3,1,'approve','pending','active','','2026-07-27 00:18:54'),
	(5,4,1,'approve','pending','active','baik','2026-07-27 11:15:38'),
	(6,5,1,'approve','pending','active','','2026-07-27 11:22:44');

/*!40000 ALTER TABLE `appointment_logs` ENABLE KEYS */;
UNLOCK TABLES;


# Dump of table appointments
# ------------------------------------------------------------

DROP TABLE IF EXISTS `appointments`;

CREATE TABLE `appointments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `client_id` bigint unsigned NOT NULL,
  `counselor_id` bigint unsigned NOT NULL,
  `appointment_date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `status` enum('pending','active','rejected','completed','expired','cancelled') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `request_note` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `admin_note` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `approved_by` bigint unsigned DEFAULT NULL,
  `approved_at` datetime DEFAULT NULL,
  `rejected_by` bigint unsigned DEFAULT NULL,
  `rejected_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `bookable_slot_key` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci GENERATED ALWAYS AS ((case when (`status` in (_utf8mb4'pending',_utf8mb4'active')) then concat(`appointment_date`,_utf8mb4' ',`start_time`,_utf8mb4'-',`end_time`) else NULL end)) STORED,
  `client_open_status_key` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci GENERATED ALWAYS AS ((case when (`status` in (_utf8mb4'pending',_utf8mb4'active')) then _utf8mb4'open' else NULL end)) STORED,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_appointments_counselor_bookable_slot` (`counselor_id`,`bookable_slot_key`),
  UNIQUE KEY `uk_appointments_client_open` (`client_id`,`client_open_status_key`),
  KEY `idx_appointments_client_status` (`client_id`,`status`),
  KEY `idx_appointments_counselor_schedule` (`counselor_id`,`appointment_date`,`start_time`,`end_time`),
  KEY `idx_appointments_status_date` (`status`,`appointment_date`),
  KEY `fk_appointments_approved_by` (`approved_by`),
  KEY `fk_appointments_rejected_by` (`rejected_by`),
  CONSTRAINT `fk_appointments_approved_by` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_appointments_client` FOREIGN KEY (`client_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_appointments_counselor` FOREIGN KEY (`counselor_id`) REFERENCES `counselors` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_appointments_rejected_by` FOREIGN KEY (`rejected_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `chk_appointments_time` CHECK ((`start_time` < `end_time`))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

LOCK TABLES `appointments` WRITE;
/*!40000 ALTER TABLE `appointments` DISABLE KEYS */;

INSERT INTO `appointments` (`id`, `client_id`, `counselor_id`, `appointment_date`, `start_time`, `end_time`, `status`, `request_note`, `admin_note`, `approved_by`, `approved_at`, `rejected_by`, `rejected_at`, `created_at`, `updated_at`)
VALUES
	(1,4,1,'2026-07-23','10:00:00','11:00:00','cancelled','Saya mau konsultasi dok','Dokternya umroh',1,'2026-07-21 23:37:23',NULL,NULL,'2026-07-21 23:36:32','2026-07-22 00:50:52'),
	(2,4,1,'2026-07-27','11:00:00','12:00:00','cancelled','penting','Oke datang tepat waktu ya',1,'2026-07-24 15:45:06',NULL,NULL,'2026-07-24 10:41:50','2026-07-24 15:49:44'),
	(3,5,1,'2026-07-28','08:00:00','09:00:00','active','pagi ya pak..',NULL,1,'2026-07-27 00:18:54',NULL,NULL,'2026-07-27 00:18:28','2026-07-27 00:18:54'),
	(4,6,2,'2026-07-30','08:00:00','09:00:00','active','Pembahasan nilai','baik',1,'2026-07-27 11:15:38',NULL,NULL,'2026-07-27 11:13:12','2026-07-27 11:15:38'),
	(5,4,1,'2026-07-27','13:00:00','14:00:00','active','.',NULL,1,'2026-07-27 11:22:44',NULL,NULL,'2026-07-27 11:22:22','2026-07-27 11:22:44');

/*!40000 ALTER TABLE `appointments` ENABLE KEYS */;
UNLOCK TABLES;


# Dump of table counseling_notes
# ------------------------------------------------------------

DROP TABLE IF EXISTS `counseling_notes`;

CREATE TABLE `counseling_notes` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `appointment_id` bigint unsigned NOT NULL,
  `counselor_id` bigint unsigned NOT NULL,
  `summary` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `recommendation` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `visible_to_client` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_notes_appointment` (`appointment_id`),
  KEY `idx_notes_counselor` (`counselor_id`),
  CONSTRAINT `fk_notes_appointment` FOREIGN KEY (`appointment_id`) REFERENCES `appointments` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_notes_counselor` FOREIGN KEY (`counselor_id`) REFERENCES `counselors` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;



# Dump of table counselor_working_hours
# ------------------------------------------------------------

DROP TABLE IF EXISTS `counselor_working_hours`;

CREATE TABLE `counselor_working_hours` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `counselor_id` bigint unsigned NOT NULL,
  `day_of_week` tinyint unsigned NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_working_hours_slot` (`counselor_id`,`day_of_week`,`start_time`,`end_time`),
  KEY `idx_working_hours_counselor_day` (`counselor_id`,`day_of_week`),
  CONSTRAINT `fk_working_hours_counselor` FOREIGN KEY (`counselor_id`) REFERENCES `counselors` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `chk_working_hours_day` CHECK ((`day_of_week` between 1 and 7)),
  CONSTRAINT `chk_working_hours_time` CHECK ((`start_time` < `end_time`))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;



# Dump of table counselors
# ------------------------------------------------------------

DROP TABLE IF EXISTS `counselors`;

CREATE TABLE `counselors` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `display_name` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `specialization` varchar(160) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bio` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_counselors_user_id` (`user_id`),
  KEY `idx_counselors_active` (`is_active`),
  CONSTRAINT `fk_counselors_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

LOCK TABLES `counselors` WRITE;
/*!40000 ALTER TABLE `counselors` DISABLE KEYS */;

INSERT INTO `counselors` (`id`, `user_id`, `display_name`, `specialization`, `bio`, `is_active`, `created_at`, `updated_at`)
VALUES
	(1,3,'Bima Prasetyo','Konseling umum','Konselor tersedia untuk sesi konseling terjadwal.',1,'2026-07-21 23:28:05','2026-07-21 23:28:05'),
	(2,2,'Dr. Maya Lestari','Konseling umum','Konselor tersedia untuk sesi konseling terjadwal.',1,'2026-07-21 23:28:05','2026-07-21 23:28:05');

/*!40000 ALTER TABLE `counselors` ENABLE KEYS */;
UNLOCK TABLES;


# Dump of table holidays
# ------------------------------------------------------------

DROP TABLE IF EXISTS `holidays`;

CREATE TABLE `holidays` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `counselor_id` bigint unsigned DEFAULT NULL,
  `holiday_date` date NOT NULL,
  `title` varchar(160) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_by` bigint unsigned NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_holidays_scope_date` (`counselor_id`,`holiday_date`),
  KEY `idx_holidays_date` (`holiday_date`),
  KEY `fk_holidays_created_by` (`created_by`),
  CONSTRAINT `fk_holidays_counselor` FOREIGN KEY (`counselor_id`) REFERENCES `counselors` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_holidays_created_by` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

LOCK TABLES `holidays` WRITE;
/*!40000 ALTER TABLE `holidays` DISABLE KEYS */;

INSERT INTO `holidays` (`id`, `counselor_id`, `holiday_date`, `title`, `description`, `created_by`, `created_at`, `updated_at`)
VALUES
	(1,NULL,'2026-08-17','Hari Kemerdekaan',NULL,1,'2026-07-22 00:12:18','2026-07-22 00:12:18'),
	(2,2,'2026-12-25','Hari Raya Natal','Dokternya Natalan',1,'2026-07-22 00:13:21','2026-07-22 00:13:21');

/*!40000 ALTER TABLE `holidays` ENABLE KEYS */;
UNLOCK TABLES;


# Dump of table users
# ------------------------------------------------------------

DROP TABLE IF EXISTS `users`;

CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nrp` char(8) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `username` varchar(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `password_hash` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('client','counselor','admin') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'client',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_users_username` (`username`),
  UNIQUE KEY `uk_users_nrp` (`nrp`),
  KEY `idx_users_role` (`role`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;

INSERT INTO `users` (`id`, `name`, `nrp`, `phone`, `username`, `password_hash`, `role`, `is_active`, `created_at`, `updated_at`)
VALUES
	(1,'Admin Konseling',NULL,NULL,'admin','$2y$12$.P7fA4eW/zvwprHHNkKg4.LhK9orAtALfd3v9UZxmDy53ZKTrT7fy','admin',1,'2026-07-21 23:27:45','2026-07-21 23:27:45'),
	(2,'Dr. Maya Lestari',NULL,NULL,'maya','$2y$12$.P7fA4eW/zvwprHHNkKg4.LhK9orAtALfd3v9UZxmDy53ZKTrT7fy','counselor',1,'2026-07-21 23:27:45','2026-07-21 23:27:45'),
	(3,'Bima Prasetyo',NULL,NULL,'bima','$2y$12$.P7fA4eW/zvwprHHNkKg4.LhK9orAtALfd3v9UZxmDy53ZKTrT7fy','counselor',1,'2026-07-21 23:27:45','2026-07-21 23:27:45'),
	(4,'Bambang Pamungkas',NULL,NULL,'bambang','$2y$10$BjK4vROsD9py3Wcsnu07t.hejSVWx.W578mQuKBMlIMW4JrTRnNU2','client',1,'2026-07-21 23:35:34','2026-07-21 23:35:34'),
	(5,'Alif',NULL,NULL,'alif','$2y$10$X2D3IC3opZTRCkYcgMD.te1UKK1lPfUQIMsJNWPsddSibBz16I2Km','client',1,'2026-07-27 00:14:07','2026-07-27 00:14:07'),
	(6,'kevin',NULL,NULL,'kevin','$2y$10$EPNiu.Pkn032bm3CY35E.OsKAH0i6svxRhNdZGy7oInwY6v5BQsjO','client',1,'2026-07-27 11:11:27','2026-07-27 11:11:27');

/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;



/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
