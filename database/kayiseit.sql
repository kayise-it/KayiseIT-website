/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19  Distrib 10.11.19-MariaDB, for Linux (x86_64)
--
-- Host: 127.0.0.1    Database: kayiseit
-- ------------------------------------------------------
-- Server version	10.11.19-MariaDB-cll-lve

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
-- Table structure for table `academy_courses`
--

DROP TABLE IF EXISTS `academy_courses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `academy_courses` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(191) NOT NULL,
  `description` text NOT NULL,
  `category` varchar(191) NOT NULL,
  `icon_key` varchar(32) NOT NULL,
  `display_order` int(10) unsigned NOT NULL DEFAULT 0,
  `show_on_frontend` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `academy_courses`
--

LOCK TABLES `academy_courses` WRITE;
/*!40000 ALTER TABLE `academy_courses` DISABLE KEYS */;
INSERT INTO `academy_courses` VALUES
(1,'ICT Skills Training','A practical course that develops computer literacy, internet skills, and digital communication. Ideal for learners who need strong technology foundations for study and work readiness.','Digital Foundations','monitor',1,1,'2026-06-22 17:04:42','2026-06-22 17:04:42'),
(2,'Build a Drone Course','Learners assemble and test drones while understanding core STEM concepts, including electronics and systems thinking. This course promotes hands-on problem-solving and innovation.','STEM + Hands-On','drone_hex',2,1,'2026-06-22 17:04:42','2026-06-22 17:04:42'),
(3,'Microsoft Office Training','Structured training in Word, Excel, PowerPoint, and Outlook to improve academic and workplace performance. Learners gain practical document, data, and presentation skills.','Office Productivity','document',3,1,'2026-06-22 17:04:42','2026-06-22 17:04:42'),
(4,'Computer Productivity','Focuses on digital efficiency, file management, collaboration tools, and workflow habits that help learners and staff work smarter and complete tasks faster.','Workflow Skills','bars',4,1,'2026-06-22 17:04:42','2026-06-22 17:04:42'),
(5,'Cyber Security Training','Builds awareness of digital threats and teaches practical online safety, password protection, and data security practices for classrooms, offices, and institutions.','Cyber Awareness','shield',5,1,'2026-06-22 17:04:42','2026-06-22 17:04:42'),
(6,'Entrepreneurship Training','Introduces learners to business thinking, opportunity identification, and practical startup skills. Supports youth empowerment and enterprise development in local communities.','Business Readiness','plus',6,1,'2026-06-22 17:04:42','2026-06-22 17:04:42');
/*!40000 ALTER TABLE `academy_courses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `announcements`
--

DROP TABLE IF EXISTS `announcements`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `announcements` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `description` text DEFAULT NULL,
  `link` varchar(191) DEFAULT NULL,
  `badge` varchar(191) DEFAULT NULL,
  `title` varchar(191) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `image` varchar(191) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `expires_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `announcements`
--

LOCK TABLES `announcements` WRITE;
/*!40000 ALTER TABLE `announcements` DISABLE KEYS */;
/*!40000 ALTER TABLE `announcements` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `applications`
--

DROP TABLE IF EXISTS `applications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `applications` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(10) unsigned DEFAULT NULL,
  `name` varchar(191) NOT NULL,
  `surname` varchar(191) NOT NULL,
  `dob` varchar(191) NOT NULL,
  `gender` varchar(191) NOT NULL,
  `age` int(11) NOT NULL,
  `highest_level` varchar(191) NOT NULL,
  `School_name` varchar(191) NOT NULL,
  `number` varchar(191) NOT NULL,
  `address` varchar(191) NOT NULL,
  `guardian_name` varchar(191) NOT NULL,
  `relation` varchar(191) NOT NULL,
  `guardian_number` varchar(191) NOT NULL,
  `guardian_email` varchar(191) NOT NULL,
  `guardian_address` varchar(191) NOT NULL,
  `kin_name` varchar(191) NOT NULL,
  `kin_relation` varchar(191) NOT NULL,
  `kin_number` varchar(191) NOT NULL,
  `course` varchar(191) NOT NULL,
  `status` varchar(191) NOT NULL DEFAULT 'pending',
  `paid` tinyint(1) NOT NULL,
  `payment_date` varchar(191) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `applications_user_id_foreign` (`user_id`),
  CONSTRAINT `applications_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `applications`
--

LOCK TABLES `applications` WRITE;
/*!40000 ALTER TABLE `applications` DISABLE KEYS */;
/*!40000 ALTER TABLE `applications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `blogs`
--

DROP TABLE IF EXISTS `blogs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `blogs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `icon` varchar(191) DEFAULT NULL,
  `title` varchar(191) NOT NULL,
  `category_no` bigint(20) unsigned DEFAULT NULL,
  `subtitle` varchar(191) NOT NULL,
  `meta_title` varchar(191) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `content` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `blogs_category_no_foreign` (`category_no`),
  CONSTRAINT `blogs_category_no_foreign` FOREIGN KEY (`category_no`) REFERENCES `post_categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `blogs`
--

LOCK TABLES `blogs` WRITE;
/*!40000 ALTER TABLE `blogs` DISABLE KEYS */;
INSERT INTO `blogs` VALUES
(1,'images/blogs/4ir-research-chair-symposium-2026.png','4IR Research Chair Symposium + Expo 2026',NULL,'KAYISE IT at the MICT SETA and Cape Peninsula University of Technology programme on research, skills, and the fourth industrial revolution.','4IR Research Chair Symposium + Expo 2026 | KAYISE IT','KAYISE IT recap of the 4IR Research Chair Symposium + Expo 2026, convened with MICT SETA and Cape Peninsula University of Technology.','<p>On 29 May 2026, KAYISE IT was honoured to attend the <strong>4IR Research Chair Symposium + Expo 2026</strong>, convened with MICT SETA and the Cape Peninsula University of Technology (CPUT).</p>\n\n<p>The programme brought research, skills delivery, and industry into one room. That is the work South Africa has to get right if the fourth industrial revolution is going to produce jobs, not only slides: a SETA that funds training, a university that holds a research chair, and partners who can turn both into workplace capability.</p>\n\n<h3>What this symposium is for</h3>\n<p>MICT SETA’s mandate is the media, information, and communication technologies sector — the pipeline of people who will build, secure, and run digital systems. CPUT’s 4IR Research Chair is there to ask what that sector actually needs from universities, and to test the answers in public.</p>\n<p>The expo sits beside the symposium for a reason. Talks without a floor of working technology stay theoretical. A floor of technology without a skills story stays a trade show. This format is meant to hold both: the panel on stage, and the partners who have to employ, host, or train the next cohort.</p>\n\n<h3>On the floor</h3>\n<p>The hall was set as a demonstration of that brief. The central screen and side banners carried a single identity — 4IR Research Chair, Symposium + Expo, 2026 — with MICT SETA and CPUT on the programme, and industry marks along the base. A panel sat in discussion under that identity while the hall watched.</p>\n<p>For a company that trains young people in digital skills, this is not a distant policy event. It is the upstream conversation about what internships, learnerships, and 4IR programmes must be ready to deliver.</p>\n\n<h3>Why KAYISE IT was there</h3>\n<p>KAYISE IT runs as a technology business that also develops South African youth: software and web delivery on one side of the house; internships, SETA-aligned programmes, and 4IR skills training on the other. Those two sides only make sense together. A learner who never touches a live system is not ready for work. A company that never trains is not building the sector it sells into.</p>\n<p>Days like this are where those relationships are kept in view — with MICT SETA, with universities, and with employers who will take people on after the classroom.</p>\n\n<h3>What we take back</h3>\n<p>The symposium does not replace the work of placing learners or writing curriculum. It does set the bar. Research has to reach training. Training has to reach a workplace. SETAs, universities, and delivery partners have to sit in the same conversation, or the pipeline breaks between them.</p>\n<p>That is the standard we hold our own programmes to. If you are a college, a SETA partner, or an employer looking for a training host that already works this way, <a href=\"/contact\">speak to us</a>. You can also see the <a href=\"/services\">4IR and ICT training</a> we deliver, and the <a href=\"/blogs\">rest of our notes</a> from the field.</p>','2026-08-17 21:17:59','2026-08-17 21:44:40');
/*!40000 ALTER TABLE `blogs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `call_logs`
--

DROP TABLE IF EXISTS `call_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `call_logs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `call_sid` varchar(191) NOT NULL,
  `from` varchar(191) NOT NULL,
  `to` varchar(191) NOT NULL,
  `status` enum('initiating','ringing','in-progress','completed','failed','busy','no-answer','canceled') NOT NULL DEFAULT 'initiating',
  `duration` int(11) NOT NULL DEFAULT 0,
  `recording_url` varchar(191) DEFAULT NULL,
  `metadata` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`metadata`)),
  `transferred_to` varchar(191) DEFAULT NULL,
  `started_at` timestamp NULL DEFAULT NULL,
  `ended_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `call_logs_call_sid_unique` (`call_sid`),
  KEY `call_logs_from_index` (`from`),
  KEY `call_logs_status_index` (`status`),
  KEY `call_logs_created_at_index` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `call_logs`
--

LOCK TABLES `call_logs` WRITE;
/*!40000 ALTER TABLE `call_logs` DISABLE KEYS */;
/*!40000 ALTER TABLE `call_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `career_step_module`
--

DROP TABLE IF EXISTS `career_step_module`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `career_step_module` (
  `steps_id` int(10) unsigned NOT NULL,
  `module_id` bigint(20) unsigned NOT NULL,
  PRIMARY KEY (`steps_id`,`module_id`),
  KEY `career_step_module_module_id_foreign` (`module_id`),
  CONSTRAINT `career_step_module_module_id_foreign` FOREIGN KEY (`module_id`) REFERENCES `modules` (`id`) ON DELETE CASCADE,
  CONSTRAINT `career_step_module_steps_id_foreign` FOREIGN KEY (`steps_id`) REFERENCES `career_steps` (`steps_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `career_step_module`
--

LOCK TABLES `career_step_module` WRITE;
/*!40000 ALTER TABLE `career_step_module` DISABLE KEYS */;
INSERT INTO `career_step_module` VALUES
(1,1);
/*!40000 ALTER TABLE `career_step_module` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `career_steps`
--

DROP TABLE IF EXISTS `career_steps`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `career_steps` (
  `steps_id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `u_id` int(10) unsigned DEFAULT NULL,
  `occup_id` int(10) unsigned DEFAULT NULL,
  `spec_id` int(10) unsigned DEFAULT NULL,
  `step_number` int(11) NOT NULL,
  `qualification` varchar(191) NOT NULL,
  `title` varchar(191) DEFAULT NULL,
  `summary` text DEFAULT NULL,
  `nqf_level` tinyint(3) unsigned DEFAULT NULL,
  `duration` varchar(191) DEFAULT NULL,
  `typical_cost` varchar(191) DEFAULT NULL,
  `prerequisites` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`prerequisites`)),
  `providers` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`providers`)),
  `next_action` varchar(191) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`steps_id`),
  KEY `career_steps_u_id_foreign` (`u_id`),
  KEY `career_steps_occup_id_foreign` (`occup_id`),
  KEY `career_steps_spec_id_foreign` (`spec_id`),
  CONSTRAINT `career_steps_occup_id_foreign` FOREIGN KEY (`occup_id`) REFERENCES `occupations` (`occup_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `career_steps_spec_id_foreign` FOREIGN KEY (`spec_id`) REFERENCES `specializations` (`spec_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `career_steps_u_id_foreign` FOREIGN KEY (`u_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=393 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `career_steps`
--

LOCK TABLES `career_steps` WRITE;
/*!40000 ALTER TABLE `career_steps` DISABLE KEYS */;
INSERT INTO `career_steps` VALUES
(1,NULL,1,1,1,'Diploma','Get a Diploma in IT','Build skills step by step toward a Software Architect role.',6,'2-3 years','R0 with NSFAS at public institutions','[\"Matric with Maths or Maths Lit\"]',NULL,'Start researching providers and application deadlines this month.',NULL,NULL),
(2,NULL,1,1,2,'Bachelor\'s Degree','Earn a Bachelor\'s Degree','Build skills step by step toward a Software Architect role.',7,'3-4 years','R0 with NSFAS at public institutions','[\"Matric with Maths or Maths Lit\"]',NULL,'Start researching providers and application deadlines this month.',NULL,NULL),
(3,NULL,1,1,3,'Internship','Complete an Internship','Build skills step by step toward a Software Architect role.',NULL,'6-12 months','Varies by provider','[\"Matric with Maths or Maths Lit\"]',NULL,'Start researching providers and application deadlines this month.',NULL,NULL),
(4,NULL,1,1,4,'MCSD Certification','Get MCSD Certification','Build skills step by step toward a Software Architect role.',NULL,'3-6 months','Varies by provider','[\"Matric with Maths or Maths Lit\"]',NULL,'Start researching providers and application deadlines this month.',NULL,NULL),
(5,NULL,1,1,5,'Scrum Certification','Get Scrum Certification','Build skills step by step toward a Software Architect role.',NULL,'1-2 months','Varies by provider','[\"Matric with Maths or Maths Lit\"]',NULL,'Start researching providers and application deadlines this month.',NULL,NULL),
(6,NULL,1,2,1,'Diploma',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(7,NULL,1,2,2,'Bachelor\'s Degree',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(8,NULL,1,2,3,'Internship',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(9,NULL,1,2,4,'MCSD Certification',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(10,NULL,1,2,5,'Scrum Certification',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(11,NULL,1,3,1,'Diploma',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(12,NULL,1,3,2,'Bachelor\'s Degree',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(13,NULL,1,3,3,'Internship',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(14,NULL,1,3,4,'MCSD Certification',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(15,NULL,1,3,5,'Scrum Certification',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(16,NULL,1,4,1,'Diploma','Get a Diploma in IT','A key step toward becoming a Software Engineer.',6,'2-3 years','R0 with NSFAS at public institutions','[\"Matric with Maths or Maths Lit\"]',NULL,'Apply at your nearest TVET or university before intake closes.',NULL,NULL),
(17,NULL,1,4,2,'Bachelor\'s Degree','Earn a Bachelor\'s Degree','A key step toward becoming a Software Engineer.',7,'2-3 years','R0 with NSFAS at public institutions','[\"Matric with Maths or Maths Lit\"]',NULL,'Research NSFAS and bursary deadlines for your chosen institution.',NULL,NULL),
(18,NULL,1,4,3,'Internship','Complete an Internship','A key step toward becoming a Software Engineer.',NULL,'6-12 months','Varies by provider','[\"Matric with Maths or Maths Lit\"]',NULL,'Search internship programmes on company websites and LinkedIn.',NULL,NULL),
(19,NULL,1,4,4,'MCSD Certification','Get MCSD Certification','A key step toward becoming a Software Engineer.',NULL,'3-6 months','Varies by provider','[\"Matric with Maths or Maths Lit\"]',NULL,'Research accredited certification providers.',NULL,NULL),
(20,NULL,1,4,5,'Scrum Certification','Get Scrum Certification','A key step toward becoming a Software Engineer.',NULL,'3-6 months','Varies by provider','[\"Matric with Maths or Maths Lit\"]',NULL,'Research accredited certification providers.',NULL,NULL),
(21,NULL,1,5,1,'Diploma',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(22,NULL,1,5,2,'Bachelor\'s Degree',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(23,NULL,1,5,3,'Internship',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(24,NULL,1,5,4,'MCSD Certification',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(25,NULL,1,5,5,'Scrum Certification',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(26,NULL,2,6,1,'Diploma',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(27,NULL,2,6,2,'Bachelor\'s Degree',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(28,NULL,2,6,3,'Internship',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(29,NULL,2,6,4,'CISCO Certification',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(30,NULL,2,6,5,'CompTIA Network+ Certification',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(31,NULL,2,7,1,'Diploma',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(32,NULL,2,7,2,'Bachelor\'s Degree',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(33,NULL,2,7,3,'Internship',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(34,NULL,2,7,4,'CISCO Certification',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(35,NULL,2,7,5,'CompTIA Network+ Certification',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(36,NULL,2,8,1,'Diploma',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(37,NULL,2,8,2,'Bachelor\'s Degree',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(38,NULL,2,8,3,'Internship',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(39,NULL,2,8,4,'CISCO Certification',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(40,NULL,2,8,5,'CompTIA Network+ Certification',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(41,NULL,2,9,1,'Diploma',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(42,NULL,2,9,2,'Bachelor\'s Degree',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(43,NULL,2,9,3,'Internship',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(44,NULL,2,9,4,'CISCO Certification',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(45,NULL,2,9,5,'CompTIA Network+ Certification',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(46,NULL,2,10,1,'Diploma',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(47,NULL,2,10,2,'Bachelor\'s Degree',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(48,NULL,2,10,3,'Internship',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(49,NULL,2,10,4,'CISCO Certification',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(50,NULL,2,10,5,'CompTIA Network+ Certification',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(51,NULL,2,11,1,'Diploma',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(52,NULL,2,11,2,'Bachelor\'s Degree',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(53,NULL,2,11,3,'Internship',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(54,NULL,2,11,4,'CISCO Certification',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(55,NULL,2,11,5,'CompTIA Network+ Certification',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(56,NULL,2,12,1,'Diploma',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(57,NULL,2,12,2,'Bachelor\'s Degree',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(58,NULL,2,12,3,'Internship',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(59,NULL,2,12,4,'CISCO Certification',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(60,NULL,2,12,5,'CompTIA Network+ Certification',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(61,NULL,2,13,1,'Diploma',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(62,NULL,2,13,2,'Bachelor\'s Degree',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(63,NULL,2,13,3,'Internship',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(64,NULL,2,13,4,'CISCO Certification',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(65,NULL,2,13,5,'CompTIA Network+ Certification',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(66,NULL,2,14,1,'Diploma',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(67,NULL,2,14,2,'Bachelor\'s Degree',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(68,NULL,2,14,3,'Internship',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(69,NULL,2,14,4,'CISCO Certification',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(70,NULL,2,14,5,'CompTIA Network+ Certification',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(71,NULL,2,15,1,'Diploma',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(72,NULL,2,15,2,'Bachelor\'s Degree',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(73,NULL,2,15,3,'Internship',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(74,NULL,2,15,4,'CISCO Certification',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(75,NULL,2,15,5,'CompTIA Network+ Certification',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(76,NULL,3,16,1,'Diploma',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(77,NULL,3,16,2,'Bachelor\'s Degree',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(78,NULL,3,16,3,'Internship',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(79,NULL,3,16,4,'MCSA Certification',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(80,NULL,3,16,5,'MCSE Certification',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(81,NULL,3,16,6,'Work Integrated Learning',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(82,NULL,3,17,1,'Diploma',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(83,NULL,3,17,2,'Bachelor\'s Degree',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(84,NULL,3,17,3,'Internship',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(85,NULL,3,17,4,'MCSA Certification',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(86,NULL,3,17,5,'MCSE Certification',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(87,NULL,3,17,6,'Work Integrated Learning',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(88,NULL,3,18,1,'Diploma',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(89,NULL,3,18,2,'Bachelor\'s Degree',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(90,NULL,3,18,3,'Internship',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(91,NULL,3,18,4,'MCSA Certification',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(92,NULL,3,18,5,'MCSE Certification',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(93,NULL,3,18,6,'Work Integrated Learning',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(94,NULL,3,19,1,'Diploma',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(95,NULL,3,19,2,'Bachelor\'s Degree',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(96,NULL,3,19,3,'Internship',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(97,NULL,3,19,4,'MCSA Certification',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(98,NULL,3,19,5,'MCSE Certification',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(99,NULL,3,19,6,'Work Integrated Learning',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(100,NULL,3,20,1,'Diploma',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(101,NULL,3,20,2,'Bachelor\'s Degree',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(102,NULL,3,20,3,'Internship',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(103,NULL,3,20,4,'MCSA Certification',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(104,NULL,3,20,5,'MCSE Certification',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(105,NULL,3,20,6,'Work Integrated Learning',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(106,NULL,3,21,1,'Diploma',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(107,NULL,3,21,2,'Bachelor\'s Degree',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(108,NULL,3,21,3,'Internship',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(109,NULL,3,21,4,'MCSA Certification',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(110,NULL,3,21,5,'MCSE Certification',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(111,NULL,3,21,6,'Work Integrated Learning',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(112,NULL,3,22,1,'Diploma',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(113,NULL,3,22,2,'Bachelor\'s Degree',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(114,NULL,3,22,3,'Internship',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(115,NULL,3,22,4,'MCSA Certification',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(116,NULL,3,22,5,'MCSE Certification',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(117,NULL,3,22,6,'Work Integrated Learning',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(118,NULL,3,23,1,'Diploma',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(119,NULL,3,23,2,'Bachelor\'s Degree',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(120,NULL,3,23,3,'Internship',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(121,NULL,3,23,4,'MCSA Certification',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(122,NULL,3,23,5,'MCSE Certification',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(123,NULL,3,23,6,'Work Integrated Learning',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(124,NULL,3,24,1,'Diploma',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(125,NULL,3,24,2,'Bachelor\'s Degree',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(126,NULL,3,24,3,'Internship',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(127,NULL,3,24,4,'MCSA Certification',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(128,NULL,3,24,5,'MCSE Certification',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(129,NULL,3,24,6,'Work Integrated Learning',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(130,NULL,3,25,1,'Diploma',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(131,NULL,3,25,2,'Bachelor\'s Degree',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(132,NULL,3,25,3,'Internship',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(133,NULL,3,25,4,'MCSA Certification',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(134,NULL,3,25,5,'MCSE Certification',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(135,NULL,3,25,6,'Work Integrated Learning',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(136,NULL,3,26,1,'Diploma',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(137,NULL,3,26,2,'Bachelor\'s Degree',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(138,NULL,3,26,3,'Internship',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(139,NULL,3,26,4,'MCSA Certification',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(140,NULL,3,26,5,'MCSE Certification',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(141,NULL,3,26,6,'Work Integrated Learning',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(142,NULL,3,27,1,'Diploma',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(143,NULL,3,27,2,'Bachelor\'s Degree',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(144,NULL,3,27,3,'Internship',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(145,NULL,3,27,4,'MCSA Certification',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(146,NULL,3,27,5,'MCSE Certification',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(147,NULL,3,27,6,'Work Integrated Learning',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(148,NULL,3,28,1,'Diploma',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(149,NULL,3,28,2,'Bachelor\'s Degree',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(150,NULL,3,28,3,'Internship',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(151,NULL,3,28,4,'MCSA Certification',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(152,NULL,3,28,5,'MCSE Certification',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(153,NULL,3,28,6,'Work Integrated Learning',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(154,NULL,3,29,1,'Diploma',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(155,NULL,3,29,2,'Bachelor\'s Degree',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(156,NULL,3,29,3,'Internship',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(157,NULL,3,29,4,'MCSA Certification',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(158,NULL,3,29,5,'MCSE Certification',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(159,NULL,3,29,6,'Work Integrated Learning',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(160,NULL,4,30,1,'Diploma',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(161,NULL,4,30,2,'Bachelor\'s Degree',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(162,NULL,4,30,3,'IIBA Certification Business Analysis Body of Knowledge',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(163,NULL,4,30,4,'Work Integrated Learning',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(168,NULL,4,32,1,'Diploma',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(169,NULL,4,32,2,'Bachelor\'s Degree',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(170,NULL,4,32,3,'IIBA Certification Business Analysis Body of Knowledge',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(171,NULL,4,32,4,'Work Integrated Learning',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(172,NULL,4,33,1,'Diploma',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(173,NULL,4,33,2,'Bachelor\'s Degree',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(174,NULL,4,33,3,'IIBA Certification Business Analysis Body of Knowledge',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(175,NULL,4,33,4,'Work Integrated Learning',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(204,NULL,4,41,1,'Diploma',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(205,NULL,4,41,2,'Bachelor\'s Degree',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(206,NULL,4,41,3,'IIBA Certification Business Analysis Body of Knowledge',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(207,NULL,4,41,4,'Work Integrated Learning',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(224,NULL,4,46,1,'Diploma',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(225,NULL,4,46,2,'Bachelor\'s Degree',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(226,NULL,4,46,3,'IIBA Certification Business Analysis Body of Knowledge',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(227,NULL,4,46,4,'Work Integrated Learning',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(228,NULL,4,47,1,'Diploma',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(229,NULL,4,47,2,'Bachelor\'s Degree',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(230,NULL,4,47,3,'IIBA Certification Business Analysis Body of Knowledge',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(231,NULL,4,47,4,'Work Integrated Learning',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(236,NULL,4,49,1,'Diploma',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(237,NULL,4,49,2,'Bachelor\'s Degree',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(238,NULL,4,49,3,'IIBA Certification Business Analysis Body of Knowledge',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(239,NULL,4,49,4,'Work Integrated Learning',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(240,NULL,5,50,1,'Diploma',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(241,NULL,5,50,2,'Bachelor\'s Degree',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(242,NULL,5,50,3,'Internship',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(243,NULL,5,50,4,'CompTIA Security+ Certification',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(244,NULL,5,50,5,'CISSP Certification',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(245,NULL,5,50,6,'Work Integrated Learning',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(246,NULL,5,51,1,'Diploma',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(247,NULL,5,51,2,'Bachelor\'s Degree',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(248,NULL,5,51,3,'Internship',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(249,NULL,5,51,4,'CompTIA Security+ Certification',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(250,NULL,5,51,5,'CISSP Certification',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(251,NULL,5,51,6,'Work Integrated Learning',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(252,NULL,5,52,1,'Diploma',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(253,NULL,5,52,2,'Bachelor\'s Degree',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(254,NULL,5,52,3,'Internship',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(255,NULL,5,52,4,'CompTIA Security+ Certification',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(256,NULL,5,52,5,'CISSP Certification',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(257,NULL,5,52,6,'Work Integrated Learning',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(258,NULL,5,53,1,'Diploma',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(259,NULL,5,53,2,'Bachelor\'s Degree',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(260,NULL,5,53,3,'Internship',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(261,NULL,5,53,4,'CompTIA Security+ Certification',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(262,NULL,5,53,5,'CISSP Certification',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(263,NULL,5,53,6,'Work Integrated Learning',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(264,NULL,5,54,1,'Diploma',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(265,NULL,5,54,2,'Bachelor\'s Degree',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(266,NULL,5,54,3,'Internship',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(267,NULL,5,54,4,'CompTIA Security+ Certification',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(268,NULL,5,54,5,'CISSP Certification',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(269,NULL,5,54,6,'Work Integrated Learning',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(270,NULL,6,55,1,'Degree/ Diploma/ National Certificate',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(271,NULL,6,55,2,'Work Integrated Learning',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(272,NULL,6,55,3,'Internship',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(273,NULL,6,55,4,'Learnership',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(274,NULL,6,55,5,'Skills Programme',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(275,NULL,6,56,1,'Degree/ Diploma/ National Certificate',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(276,NULL,6,56,2,'Work Integrated Learning',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(277,NULL,6,56,3,'Internship',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(278,NULL,6,56,4,'Learnership',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(279,NULL,6,56,5,'Skills Programme',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(280,NULL,6,57,1,'Degree/ Diploma/ National Certificate',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(281,NULL,6,57,2,'Work Integrated Learning',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(282,NULL,6,57,3,'Internship',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(283,NULL,6,57,4,'Learnership',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(284,NULL,6,57,5,'Skills Programme',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(285,NULL,6,58,1,'Degree/ Diploma/ National Certificate',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(286,NULL,6,58,2,'Work Integrated Learning',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(287,NULL,6,58,3,'Internship',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(288,NULL,6,58,4,'Learnership',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(289,NULL,6,58,5,'Skills Programme',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(290,NULL,6,59,1,'Degree/ Diploma/ National Certificate',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(291,NULL,6,59,2,'Work Integrated Learning',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(292,NULL,6,59,3,'Internship',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(293,NULL,6,59,4,'Learnership',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(294,NULL,6,59,5,'Skills Programme',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(295,NULL,6,60,1,'Degree/ Diploma/ National Certificate',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(296,NULL,6,60,2,'Work Integrated Learning',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(297,NULL,6,60,3,'Internship',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(298,NULL,6,60,4,'Learnership',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(299,NULL,6,60,5,'Skills Programme',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(300,NULL,7,61,1,'Diploma',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(301,NULL,7,61,2,'Bachelor\'s Degree',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(302,NULL,7,61,3,'Internship',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(303,NULL,7,61,4,'Work Integrated Learning',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(304,NULL,7,62,1,'Diploma',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(305,NULL,7,62,2,'Bachelor\'s Degree',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(306,NULL,7,62,3,'Internship',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(307,NULL,7,62,4,'Work Integrated Learning',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(308,NULL,7,63,1,'Diploma',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(309,NULL,7,63,2,'Bachelor\'s Degree',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(310,NULL,7,63,3,'Internship',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(311,NULL,7,63,4,'Work Integrated Learning',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(312,NULL,7,64,1,'Diploma',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(313,NULL,7,64,2,'Bachelor\'s Degree',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(314,NULL,7,64,3,'Internship',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(315,NULL,7,64,4,'Work Integrated Learning',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(316,NULL,7,65,1,'Diploma',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(317,NULL,7,65,2,'Bachelor\'s Degree',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(318,NULL,7,65,3,'Internship',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(319,NULL,7,65,4,'Work Integrated Learning',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(320,NULL,7,66,1,'Diploma',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(321,NULL,7,66,2,'Bachelor\'s Degree',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(322,NULL,7,66,3,'Internship',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(323,NULL,7,66,4,'Work Integrated Learning',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(324,NULL,7,67,1,'Diploma',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(325,NULL,7,67,2,'Bachelor\'s Degree',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(326,NULL,7,67,3,'Internship',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(327,NULL,7,67,4,'Work Integrated Learning',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(328,NULL,7,68,1,'Diploma',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(329,NULL,7,68,2,'Bachelor\'s Degree',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(330,NULL,7,68,3,'Internship',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(331,NULL,7,68,4,'Work Integrated Learning',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(332,NULL,7,69,1,'Diploma',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(333,NULL,7,69,2,'Bachelor\'s Degree',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(334,NULL,7,69,3,'Internship',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(335,NULL,7,69,4,'Work Integrated Learning',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(336,NULL,8,70,1,'Diploma',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(337,NULL,8,70,2,'Bachelor\'s Degree',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(338,NULL,8,70,3,'Internship',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(339,NULL,8,70,4,'MCSD Certification',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(340,NULL,8,71,1,'Diploma',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(341,NULL,8,71,2,'Bachelor\'s Degree',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(342,NULL,8,71,3,'Internship',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(343,NULL,8,71,4,'MCSD Certification',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(344,NULL,8,72,1,'Diploma',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(345,NULL,8,72,2,'Bachelor\'s Degree',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(346,NULL,8,72,3,'Internship',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(347,NULL,8,72,4,'MCSD Certification',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(348,NULL,9,73,1,'Diploma',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(349,NULL,9,73,2,'Bachelor\'s Degree',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(350,NULL,9,73,3,'Internship',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(351,NULL,9,73,4,'Learnership',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(352,NULL,9,73,5,'Skills Programme',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(353,NULL,9,73,6,'PRINCE2 Certification',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(354,NULL,9,74,1,'Diploma',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(355,NULL,9,74,2,'Bachelor\'s Degree',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(356,NULL,9,74,3,'Internship',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(357,NULL,9,74,4,'Learnership',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(358,NULL,9,74,5,'Skills Programme',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(359,NULL,9,74,6,'PRINCE2 Certification',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(360,NULL,9,75,1,'Diploma',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(361,NULL,9,75,2,'Bachelor\'s Degree',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(362,NULL,9,75,3,'Internship',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(363,NULL,9,75,4,'Learnership',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(364,NULL,9,75,5,'Skills Programme',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(365,NULL,9,75,6,'PRINCE2 Certification',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(366,NULL,9,76,1,'Diploma',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(367,NULL,9,76,2,'Bachelor\'s Degree',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(368,NULL,9,76,3,'Internship',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(369,NULL,9,76,4,'Learnership',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(370,NULL,9,76,5,'Skills Programme',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(371,NULL,9,76,6,'PRINCE2 Certification',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(372,NULL,9,77,1,'Diploma',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(373,NULL,9,77,2,'Bachelor\'s Degree',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(374,NULL,9,77,3,'Internship',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(375,NULL,9,77,4,'Learnership',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(376,NULL,9,77,5,'Skills Programme',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(377,NULL,9,77,6,'PRINCE2 Certification',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(378,NULL,9,78,1,'Diploma',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(379,NULL,9,78,2,'Bachelor\'s Degree',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(380,NULL,9,78,3,'Internship',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(381,NULL,9,78,4,'Learnership',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(382,NULL,9,78,5,'Skills Programme',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(383,NULL,9,78,6,'PRINCE2 Certification',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(384,NULL,10,79,1,'Bursary (National Certificate)',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(385,NULL,10,79,2,'Short Programme',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(386,NULL,10,79,3,'Internship',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(387,NULL,10,80,1,'Bursary (National Certificate)',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(388,NULL,10,80,2,'Short Programme',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(389,NULL,10,80,3,'Internship',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(390,NULL,10,81,1,'Bursary (National Certificate)',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(391,NULL,10,81,2,'Short Programme',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(392,NULL,10,81,3,'Internship',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL);
/*!40000 ALTER TABLE `career_steps` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `carousels`
--

DROP TABLE IF EXISTS `carousels`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `carousels` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(10) unsigned DEFAULT NULL,
  `title` varchar(191) DEFAULT NULL,
  `middletxt` varchar(191) DEFAULT NULL,
  `btmtxt` varchar(191) DEFAULT NULL,
  `image` varchar(191) NOT NULL,
  `template` varchar(32) NOT NULL DEFAULT 'classic',
  `link_type` varchar(32) NOT NULL DEFAULT 'services',
  `blog_id` bigint(20) unsigned DEFAULT NULL,
  `from_blog` tinyint(1) NOT NULL DEFAULT 0,
  `cta_url` varchar(500) DEFAULT NULL,
  `cta_label` varchar(80) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `carousels_user_id_foreign` (`user_id`),
  CONSTRAINT `carousels_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `carousels`
--

LOCK TABLES `carousels` WRITE;
/*!40000 ALTER TABLE `carousels` DISABLE KEYS */;
INSERT INTO `carousels` VALUES
(1,NULL,'We Specialize In','Software Development','Tailored I.T Solutions For Your Needs','../images/carousel/cara1.png','classic','services',NULL,0,NULL,NULL,NULL,NULL),
(2,NULL,'We Specialize In','Web Development','Tailored I.T Solutions For Your Needs','../images/carousel/cara2.png','classic','services',NULL,0,NULL,NULL,NULL,NULL),
(3,NULL,'We Specialize In','Tech Support','Tailored I.T Solutions For Your Needs','../images/carousel/cara3.png','classic','services',NULL,0,NULL,NULL,NULL,NULL),
(4,NULL,'We Specialize In','4IR Skills Training','Tailored I.T Solutions For Your Needs','../images/carousel/cara4.png','classic','services',NULL,0,NULL,NULL,NULL,NULL),
(5,NULL,'We Specialize In','Office Automation','Tailored For Your I.T Needs','../images/carousel/cara2.png','classic','services',NULL,0,NULL,NULL,NULL,NULL),
(6,1,'4IR Research Chair Symposium + Expo 2026',NULL,'KAYISE IT at the MICT SETA and CPUT programme — 29 May 2026.','/images/carousel/4ir-research-chair-symposium-2026.png','campaign','blog',1,1,NULL,'Read the recap','2026-08-17 21:17:59','2026-08-26 19:55:18');
/*!40000 ALTER TABLE `carousels` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `case_studies`
--

DROP TABLE IF EXISTS `case_studies`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `case_studies` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(191) NOT NULL,
  `slug` varchar(191) DEFAULT NULL,
  `headline` varchar(191) DEFAULT NULL,
  `image` varchar(191) DEFAULT NULL,
  `hyperlink` varchar(191) DEFAULT NULL,
  `has_gallery` tinyint(1) NOT NULL DEFAULT 0,
  `problem` text DEFAULT NULL,
  `solution` text DEFAULT NULL,
  `results` text DEFAULT NULL,
  `quote` text DEFAULT NULL,
  `quote_name` varchar(191) DEFAULT NULL,
  `quote_role` varchar(191) DEFAULT NULL,
  `results_list` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`results_list`)),
  `client_name` varchar(191) DEFAULT NULL,
  `sector` varchar(191) DEFAULT NULL,
  `type` varchar(32) NOT NULL DEFAULT 'website',
  `type_meta` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`type_meta`)),
  `year` varchar(191) DEFAULT NULL,
  `duration` varchar(191) DEFAULT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `case_studies_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `case_studies`
--

LOCK TABLES `case_studies` WRITE;
/*!40000 ALTER TABLE `case_studies` DISABLE KEYS */;
INSERT INTO `case_studies` VALUES
(1,'Web Development for MyGigGuide.co.za','web-development-for-mygigguidecoza','MyGigGuide got a site that could handle real traffic','/images/case-studies/cover_1787745301_ULePMZ.jpg','https://mygigguide.co.za/',0,'The old site was built for a brochure, not for people posting and applying for gigs. It broke on phones, and the team was still moving applications around by email.','We rebuilt the site in Laravel: accounts, gig listings, search, and a simple admin so staff could manage posts without calling a developer. Mobile was the default, not an afterthought.','Sign-ups picked up in the first quarter after launch, and most visits now come from phones.',NULL,NULL,NULL,'[{\"text\":\"Registrations roughly doubled in three months\"},{\"text\":\"About 85% of traffic is on mobile\"},{\"text\":\"Uptime held above 99.5% after go-live\"}]','My Gig Guide','Web','website','{\"tech_stack\":\"\",\"before_url\":\"\"}','2024','12 weeks',1,1,1,'2026-08-24 21:19:56','2026-08-26 20:55:01'),
(2,'Custom LMS WordPress Plugin for NDS Academy','custom-lms-wordpress-plugin-for-nds-academy','NDS Academy stopped stitching courses together by hand',NULL,NULL,0,'Off-the-shelf LMS plugins did not match how NDS runs courses: enrolment, assignments, and certificates all lived in different places.','We wrote a WordPress plugin for their actual workflow — courses, progress, submissions, and certificates — and fitted it to the theme they already had.','The first intake ran on the new plugin instead of spreadsheets.',NULL,NULL,NULL,'[{\"text\":\"500+ students enrolled in the first month\"},{\"text\":\"Certificates generated automatically, saving about 40 hours a month\"},{\"text\":\"Instructors can see progress without exporting CSVs\"}]','NDS Academy','Software','software',NULL,'2024',NULL,0,1,2,'2026-08-24 21:19:56','2026-08-26 19:25:48'),
(3,'Network Infrastructure Setup at Child Welfare Nelspruit','network-infrastructure-setup-at-child-welfare-nelspruit','Child Welfare Nelspruit got a network that stayed up',NULL,NULL,0,'Offices were on ageing kit. Links dropped, files were hard to share, and remote staff had no safe way in.','We put in a proper LAN, firewall, VPN, and shared file access, then tested failover before staff moved over.','Outages stopped being a weekly event. Support tickets for “the internet is down” fell.',NULL,NULL,NULL,'[{\"text\":\"Uptime sat at 99.9% after cutover\"},{\"text\":\"50+ staff on VPN without sharing passwords\"},{\"text\":\"No security incidents recorded since go-live\"}]','Child Welfare Nelspruit','Infrastructure','infrastructure',NULL,'2023',NULL,0,1,3,'2026-08-24 21:19:56','2026-08-24 23:28:24'),
(4,'Youth Training Program in Partnership with Unisa Enterprise and NYDA','youth-training-program-in-partnership-with-unisa-enterprise-and-nyda','300 youth finished a digital skills programme on time',NULL,NULL,0,'The partners had the learners. They did not have a way to register 300 people, run labs, and issue certificates without drowning in paper.','We stood up the training platform, the lab machines, and the assessments, then stayed on site for the intake.','The cohort completed. Most went on to work or further study.',NULL,NULL,NULL,'[{\"text\":\"300 youth trained and certified\"},{\"text\":\"92% completed the programme\"},{\"text\":\"75% moved into work or further study\"}]','Unisa Enterprise & NYDA','Training','training',NULL,'2023',NULL,0,1,4,'2026-08-24 21:19:56','2026-08-26 19:25:48'),
(5,'Website Revamp and Digital Presence Growth for a Local Business','website-revamp-and-digital-presence-growth-for-a-local-business','A slow brochure site started bringing in enquiries',NULL,NULL,0,'Pages took too long on a phone. Contact details were buried, and Google barely saw the business.','We rebuilt the public pages, cleaned the copy, and pointed the contact paths at one form and one number.','The site is usable on a phone. Enquiries come through the form instead of Facebook DMs.',NULL,NULL,NULL,'[{\"text\":\"Pages load faster on mobile\"},{\"text\":\"More organic visits after the SEO pass\"},{\"text\":\"Direct enquiries up through the contact form\"}]','Local Business Client','Web','website',NULL,'2026',NULL,0,1,5,'2026-08-24 21:19:56','2026-08-24 23:28:24');
/*!40000 ALTER TABLE `case_studies` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `case_study_images`
--

DROP TABLE IF EXISTS `case_study_images`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `case_study_images` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `case_study_id` bigint(20) unsigned NOT NULL,
  `image_path` varchar(191) NOT NULL,
  `order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `case_study_images_case_study_id_foreign` (`case_study_id`),
  CONSTRAINT `case_study_images_case_study_id_foreign` FOREIGN KEY (`case_study_id`) REFERENCES `case_studies` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `case_study_images`
--

LOCK TABLES `case_study_images` WRITE;
/*!40000 ALTER TABLE `case_study_images` DISABLE KEYS */;
/*!40000 ALTER TABLE `case_study_images` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `certificate_downloads`
--

DROP TABLE IF EXISTS `certificate_downloads`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `certificate_downloads` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `id_number` varchar(20) NOT NULL,
  `name` varchar(191) DEFAULT NULL,
  `surname` varchar(191) DEFAULT NULL,
  `email` varchar(191) DEFAULT NULL,
  `storage_path` varchar(191) NOT NULL COMMENT 'Path relative to storage disk or absolute',
  `download_token` varchar(64) NOT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `downloaded_at` timestamp NULL DEFAULT NULL,
  `certificate_pdf_emailed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `certificate_downloads_download_token_unique` (`download_token`),
  KEY `certificate_downloads_id_number_index` (`id_number`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `certificate_downloads`
--

LOCK TABLES `certificate_downloads` WRITE;
/*!40000 ALTER TABLE `certificate_downloads` DISABLE KEYS */;
INSERT INTO `certificate_downloads` VALUES
(1,'9801270552088','SILINDILE MAGARET','CIBI',NULL,'certificates/output/cert_1165f8bcd244d88e/Certificate_SILINDILE_MAGARET_CIBI.pdf','1165f8bcd244d88ebde9bfbd8a8ef997ba8a7fa5e6b7ac36','2026-08-07 16:50:20',NULL,NULL,'2026-08-06 16:50:20','2026-08-06 16:50:20'),
(2,'9804056045087','PRINCE MNCEDISI','MNCINA','siyabonga@kayiseit.co.za','certificates/output/cert_25cbd4a2940f4a96/Certificate_PRINCE_MNCEDISI_MNCINA.pdf','25cbd4a2940f4a967c1e2902572b23e27ced1f3cb2291ac2','2026-08-07 16:51:16',NULL,NULL,'2026-08-06 16:51:16','2026-08-06 16:51:16'),
(3,'9804056045087','PRINCE MNCEDISI','MNCINA','siyabonga@kayiseit.co.za','certificates/output/cert_c07d47f3584b24c6/Certificate_PRINCE_MNCEDISI_MNCINA.pdf','c07d47f3584b24c6697f08296427df83ba0c36919c7fd075','2026-08-07 16:52:54','2026-08-06 16:54:01',NULL,'2026-08-06 16:52:54','2026-08-06 16:54:01'),
(4,'9804056045087','PRINCE MNCEDISI','MNCINA','nomcebo@kayiseit.co.za','certificates/output/cert_e78745e7ab3ebc40/Certificate_PRINCE_MNCEDISI_MNCINA.pdf','e78745e7ab3ebc403165e13e65e98fb814edb40fba5df4ef','2026-08-07 16:53:42',NULL,NULL,'2026-08-06 16:53:42','2026-08-06 16:53:42'),
(5,'9804056045087','PRINCE MNCEDISI','MNCINA',NULL,'certificates/output/cert_870c49ed6e5705ec/Certificate_PRINCE_MNCEDISI_MNCINA.pdf','870c49ed6e5705ecf0e2ae8f00095c947ce154d59ec1146f','2026-08-07 16:54:15','2026-08-06 16:54:18',NULL,'2026-08-06 16:54:15','2026-08-06 16:54:18'),
(6,'9807146122089','MBUSO','PHATHWA',NULL,'certificates/output/cert_f8accf638b100ec4/Certificate_MBUSO_PHATHWA.pdf','f8accf638b100ec415a2251e23a29ef1d215cbf87058ef70','2026-11-10 15:44:26',NULL,NULL,'2026-11-09 15:44:26','2026-11-09 15:44:26'),
(7,'9807146122089','MBUSO','PHATHWA',NULL,'certificates/output/cert_59358f50171650e5/Certificate_MBUSO_PHATHWA.pdf','59358f50171650e55bc2629e9bce51769ac0529048f4db59','2026-11-10 15:44:34',NULL,NULL,'2026-11-09 15:44:34','2026-11-09 15:44:34'),
(8,'9807146122089','MBUSO','PHATHWA',NULL,'certificates/output/cert_66f67d61b38f80fd/Certificate_MBUSO_PHATHWA.pdf','66f67d61b38f80fd5e9925a2f498f796ecbb4a1fcef107bc','2026-11-10 15:55:20','2026-11-09 15:55:26',NULL,'2026-11-09 15:55:20','2026-11-09 15:55:26'),
(9,'9807146122089','MBUSO','PHATHWA',NULL,'certificates/output/cert_d2c04dd703364473/Certificate_MBUSO_PHATHWA.pdf','d2c04dd7033644734f15e78c5f6e581530c15b127ca19ff6','2026-11-10 15:56:54','2026-11-09 15:57:01',NULL,'2026-11-09 15:56:54','2026-11-09 15:57:01'),
(10,'9807146122089','MBUSO','PHATHWA',NULL,'certificates/output/cert_182ca5a96fdd1db2/Certificate_MBUSO_PHATHWA.pdf','182ca5a96fdd1db210237b0437af5e2b0775791d78b0a631','2026-11-10 15:57:57',NULL,NULL,'2026-11-09 15:57:57','2026-11-09 15:57:57'),
(11,'9807146122089','MBUSO','PHATHWA','karabombuso@gmail.com','certificates/output/cert_5ff45e7c37f2b6ec/Certificate_MBUSO_PHATHWA.pdf','5ff45e7c37f2b6ec00e43f51be300006a7a6f7704e0cdede','2026-11-10 16:12:43','2026-11-09 16:12:57','2026-11-09 16:12:52','2026-11-09 16:12:43','2026-11-09 16:12:57'),
(12,'9706090724082','NTANDO','KHUMALO','ntandokhumalo9797@gmail.com','certificates/output/cert_e79f940a1669db27/Certificate_NTANDO_KHUMALO.pdf','e79f940a1669db2707cc22c76998765db7ec0381fdc9fcc6','2026-11-20 15:50:16','2026-11-19 15:50:29','2026-11-19 15:50:25','2026-11-19 15:50:16','2026-11-19 15:50:29');
/*!40000 ALTER TABLE `certificate_downloads` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `clients`
--

DROP TABLE IF EXISTS `clients`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `clients` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(10) unsigned DEFAULT NULL,
  `name` varchar(191) DEFAULT NULL,
  `surname` varchar(191) DEFAULT NULL,
  `email` varchar(191) NOT NULL,
  `phone` varchar(191) DEFAULT NULL,
  `company` varchar(191) DEFAULT NULL,
  `address` varchar(191) DEFAULT NULL,
  `province` varchar(191) DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'client',
  `inquiry_subject` varchar(191) DEFAULT NULL,
  `inquiry_message` text DEFAULT NULL,
  `converted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `clients_email_unique` (`email`),
  KEY `clients_user_id_foreign` (`user_id`),
  CONSTRAINT `clients_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `clients`
--

LOCK TABLES `clients` WRITE;
/*!40000 ALTER TABLE `clients` DISABLE KEYS */;
INSERT INTO `clients` VALUES
(1,13,'Musa','Silwana','musasilwana@gmail.com','0749003271','Art is Alive','Sandton, Joburg','Gauteng','client',NULL,NULL,NULL,'2026-08-26 20:43:17','2026-08-26 20:43:17'),
(3,NULL,'Cliopattra','Mzimba','cleopatramzimba@gmail.com',NULL,NULL,NULL,NULL,'lead','Internship opportunity request','Internship opportunity request\nGood day, I would really appreciate it if you notified me should any internship opportunities become available in future. I would be grateful for the opportunity to be considered',NULL,'2026-09-15 18:30:17','2026-09-15 18:30:17');
/*!40000 ALTER TABLE `clients` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `email_logs`
--

DROP TABLE IF EXISTS `email_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `email_logs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `to_email` varchar(191) NOT NULL,
  `to_name` varchar(191) DEFAULT NULL,
  `subject` varchar(191) NOT NULL,
  `mailable` varchar(191) DEFAULT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`payload`)),
  `status` enum('sent','failed') NOT NULL DEFAULT 'sent',
  `error` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `email_logs_to_email_index` (`to_email`),
  KEY `email_logs_created_at_index` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `email_logs`
--

LOCK TABLES `email_logs` WRITE;
/*!40000 ALTER TABLE `email_logs` DISABLE KEYS */;
/*!40000 ALTER TABLE `email_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `employees`
--

DROP TABLE IF EXISTS `employees`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `employees` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(10) unsigned DEFAULT NULL,
  `manager_id` int(10) unsigned DEFAULT NULL,
  `sort_order` int(10) unsigned NOT NULL DEFAULT 0,
  `first_name` varchar(191) NOT NULL,
  `last_name` varchar(191) NOT NULL,
  `job_title` varchar(191) DEFAULT NULL,
  `job_title_id` bigint(20) unsigned DEFAULT NULL,
  `email` varchar(191) NOT NULL,
  `personal_email` varchar(191) DEFAULT NULL,
  `phone` varchar(191) NOT NULL,
  `address` varchar(191) NOT NULL,
  `province` varchar(191) NOT NULL,
  `ID_number` varchar(191) NOT NULL,
  `profile_picture` varchar(191) DEFAULT NULL,
  `id_copy_path` varchar(191) DEFAULT NULL,
  `bank_confirmation_path` varchar(191) DEFAULT NULL,
  `cv_path` varchar(191) DEFAULT NULL,
  `sars_income_tax_path` varchar(191) DEFAULT NULL,
  `id_verifi_doc` tinyint(1) NOT NULL DEFAULT 0,
  `proof_address_verifi_doc` tinyint(1) NOT NULL DEFAULT 0,
  `bank_confi_verifi` tinyint(1) NOT NULL DEFAULT 0,
  `date_of_birth` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `employees_email_unique` (`email`),
  UNIQUE KEY `employees_id_number_unique` (`ID_number`),
  KEY `employees_user_id_foreign` (`user_id`),
  KEY `employees_manager_id_foreign` (`manager_id`),
  KEY `employees_job_title_id_foreign` (`job_title_id`),
  CONSTRAINT `employees_job_title_id_foreign` FOREIGN KEY (`job_title_id`) REFERENCES `job_titles` (`id`) ON DELETE SET NULL,
  CONSTRAINT `employees_manager_id_foreign` FOREIGN KEY (`manager_id`) REFERENCES `employees` (`id`) ON DELETE SET NULL,
  CONSTRAINT `employees_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `employees`
--

LOCK TABLES `employees` WRITE;
/*!40000 ALTER TABLE `employees` DISABLE KEYS */;
INSERT INTO `employees` VALUES
(4,1,NULL,0,'Thando','Hlophe','Founder CEO',1,'thando@kayiseit.com',NULL,'0000000000','Kayise IT','Mpumalanga','9001015800080','Staff/thando_hlophe/profile.jpg',NULL,NULL,NULL,NULL,0,0,0,'1990-01-01','2026-08-20 16:10:48','2026-09-05 18:37:21'),
(5,13,4,1,'Nomcebo','Zulu','Communications',4,'nomcebo@kayiseit.co.za',NULL,'0000000000','Kayise IT','Mpumalanga','9001015800081',NULL,NULL,NULL,NULL,NULL,0,0,0,'1990-01-01','2026-08-20 16:10:48','2026-08-26 19:06:31'),
(6,4,4,0,'Fana','Makhubela','IoT Specialist',6,'fana@kayiseit.com',NULL,'0000000000','Kayise IT','Mpumalanga','9001015800082',NULL,NULL,NULL,NULL,NULL,0,0,0,'1990-01-01','2026-08-20 16:10:48','2026-08-26 18:34:37'),
(7,27,4,2,'Fay','Matjele','Project Manager',5,'fay@kayiseit.co.za',NULL,'0000000000','Kayise IT','Mpumalanga','9001015800083',NULL,NULL,NULL,NULL,NULL,0,0,0,'1990-01-01','2026-08-20 16:10:48','2026-08-26 19:06:32'),
(8,28,4,3,'Tabudi','Mpe','Business Advisor',3,'tabudi@kayiseit.co.za',NULL,'0000000000','Kayise IT','Mpumalanga','9001015800084',NULL,NULL,NULL,NULL,NULL,0,0,0,'1990-01-01','2026-08-20 16:10:48','2026-08-26 19:06:32'),
(9,29,7,0,'Siyabonga','Mashimane','Software Dev Intern',7,'siyabonga@kayiseit.co.za',NULL,'0000000000','Kayise IT','Mpumalanga','9001015800085',NULL,NULL,NULL,NULL,NULL,0,0,0,'1990-01-01','2026-08-20 16:10:48','2026-08-26 19:06:32'),
(10,30,5,0,'Nonjabulo','Ngomane','Marketing Intern',8,'nonjabulo@kayiseit.co.za','nonjabuloshereen@gmail.com','0000000000','Kayise IT','Mpumalanga','9001015800086',NULL,NULL,NULL,NULL,NULL,0,0,0,'1990-01-01','2026-08-20 16:10:48','2026-08-26 19:06:32'),
(11,32,4,4,'Simon','Khumalo','Business Developer',2,'simon@kayiseit.co.za',NULL,'0000000000','Kayise IT','Mpumalanga','9001015800087',NULL,NULL,NULL,NULL,NULL,0,0,0,'1990-01-01','2026-08-26 15:53:11','2026-08-26 19:06:32');
/*!40000 ALTER TABLE `employees` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(191) NOT NULL,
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
-- Table structure for table `gallery_groups`
--

DROP TABLE IF EXISTS `gallery_groups`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `gallery_groups` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(10) unsigned DEFAULT NULL,
  `name` varchar(191) NOT NULL,
  `description` text DEFAULT NULL,
  `featured_on_homepage` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `gallery_groups_user_id_foreign` (`user_id`),
  CONSTRAINT `gallery_groups_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `gallery_groups`
--

LOCK TABLES `gallery_groups` WRITE;
/*!40000 ALTER TABLE `gallery_groups` DISABLE KEYS */;
INSERT INTO `gallery_groups` VALUES
(1,1,'Digital Skills Experience Hackathon','',0,'2026-08-17 18:39:41','2026-08-17 18:39:41'),
(3,1,'UMP Vice-Chancellor Inauguration','KAYISE IT was honoured to attend the inauguration of Professor Thenjiwe Meyiwa as Vice-Chancellor and Principal of the University of Mpumalanga. The ceremony was held on Friday, 7 August 2026 at the Great Hall on UMP’s West Campus in Mbombela, and officiated by the University Chancellor, Chief Justice Mandisa Maya, who formally invested Professor Meyiwa with the Vice-Chancellor’s robes.\r\n\r\nThe occasion marked a defining chapter in UMP’s history. Professor Meyiwa assumed office on 1 October 2025, succeeding founding Vice-Chancellor Professor Thoko Mayekiso, and is the second woman to lead the University since its establishment in 2014. In her inaugural address she set out a people-centred vision for UMP — grounded in inclusivity, collaboration and impact, and in strengthening teaching, research, innovation and community partnerships as the institution enters its next decade.\r\n\r\nAs a partner of the University of Mpumalanga, KAYISE IT was proud to stand with academic, government and community leaders in celebrating this milestone for higher education in the province.',1,'2026-08-17 20:16:04','2026-08-24 22:18:12'),
(4,1,'Electrical Engineering TVET WIL','Electrical Engineering TVET WIL Programme 2022 - 2023',0,'2026-08-26 18:33:02','2026-08-26 18:33:02'),
(5,1,'SETA Skills Summit','SETA Skills Summit 2024',0,'2026-08-26 18:35:03','2026-08-26 18:35:03'),
(6,1,'Hackathon TVET 2025','Hackathon TVET 2025',0,'2026-08-26 18:36:59','2026-08-26 18:36:59');
/*!40000 ALTER TABLE `gallery_groups` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `group_photo`
--

DROP TABLE IF EXISTS `group_photo`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `group_photo` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `group_id` bigint(20) unsigned NOT NULL,
  `photo_id` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `group_photo_group_id_foreign` (`group_id`),
  KEY `group_photo_photo_id_foreign` (`photo_id`),
  CONSTRAINT `group_photo_group_id_foreign` FOREIGN KEY (`group_id`) REFERENCES `gallery_groups` (`id`),
  CONSTRAINT `group_photo_photo_id_foreign` FOREIGN KEY (`photo_id`) REFERENCES `photos` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=54 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `group_photo`
--

LOCK TABLES `group_photo` WRITE;
/*!40000 ALTER TABLE `group_photo` DISABLE KEYS */;
INSERT INTO `group_photo` VALUES
(1,1,1,'2026-08-17 18:39:41','2026-08-17 18:39:41'),
(2,1,2,'2026-08-17 18:39:41','2026-08-17 18:39:41'),
(3,1,3,'2026-08-17 18:39:41','2026-08-17 18:39:41'),
(4,1,4,'2026-08-17 18:39:41','2026-08-17 18:39:41'),
(5,1,5,'2026-08-17 18:39:41','2026-08-17 18:39:41'),
(6,1,6,'2026-08-17 18:39:41','2026-08-17 18:39:41'),
(7,1,7,'2026-08-17 18:39:41','2026-08-17 18:39:41'),
(8,1,8,'2026-08-17 18:39:41','2026-08-17 18:39:41'),
(9,1,9,'2026-08-17 18:39:41','2026-08-17 18:39:41'),
(10,3,10,'2026-08-17 20:16:05','2026-08-17 20:16:05'),
(11,3,11,'2026-08-17 20:16:05','2026-08-17 20:16:05'),
(12,3,12,'2026-08-17 20:16:05','2026-08-17 20:16:05'),
(13,3,13,'2026-08-17 20:16:05','2026-08-17 20:16:05'),
(14,4,14,'2026-08-26 18:33:02','2026-08-26 18:33:02'),
(15,4,15,'2026-08-26 18:33:02','2026-08-26 18:33:02'),
(16,4,16,'2026-08-26 18:33:02','2026-08-26 18:33:02'),
(17,4,17,'2026-08-26 18:33:02','2026-08-26 18:33:02'),
(18,4,18,'2026-08-26 18:33:02','2026-08-26 18:33:02'),
(19,4,19,'2026-08-26 18:33:02','2026-08-26 18:33:02'),
(20,4,20,'2026-08-26 18:33:02','2026-08-26 18:33:02'),
(21,4,21,'2026-08-26 18:33:02','2026-08-26 18:33:02'),
(22,4,22,'2026-08-26 18:33:02','2026-08-26 18:33:02'),
(23,4,23,'2026-08-26 18:33:02','2026-08-26 18:33:02'),
(24,5,24,'2026-08-26 18:35:03','2026-08-26 18:35:03'),
(25,5,25,'2026-08-26 18:35:03','2026-08-26 18:35:03'),
(26,5,26,'2026-08-26 18:35:03','2026-08-26 18:35:03'),
(27,5,27,'2026-08-26 18:35:03','2026-08-26 18:35:03'),
(28,5,28,'2026-08-26 18:35:03','2026-08-26 18:35:03'),
(29,5,29,'2026-08-26 18:35:03','2026-08-26 18:35:03'),
(30,5,30,'2026-08-26 18:35:03','2026-08-26 18:35:03'),
(31,5,31,'2026-08-26 18:35:03','2026-08-26 18:35:03'),
(32,5,32,'2026-08-26 18:35:03','2026-08-26 18:35:03'),
(33,5,33,'2026-08-26 18:35:03','2026-08-26 18:35:03'),
(34,6,34,'2026-08-26 18:36:59','2026-08-26 18:36:59'),
(35,6,35,'2026-08-26 18:36:59','2026-08-26 18:36:59'),
(36,6,36,'2026-08-26 18:36:59','2026-08-26 18:36:59'),
(37,6,37,'2026-08-26 18:36:59','2026-08-26 18:36:59'),
(38,6,38,'2026-08-26 18:36:59','2026-08-26 18:36:59'),
(39,6,39,'2026-08-26 18:36:59','2026-08-26 18:36:59'),
(40,6,40,'2026-08-26 18:36:59','2026-08-26 18:36:59'),
(41,6,41,'2026-08-26 18:36:59','2026-08-26 18:36:59'),
(42,6,42,'2026-08-26 18:36:59','2026-08-26 18:36:59'),
(43,6,43,'2026-08-26 18:36:59','2026-08-26 18:36:59'),
(44,6,44,'2026-08-26 18:36:59','2026-08-26 18:36:59'),
(45,6,45,'2026-08-26 18:36:59','2026-08-26 18:36:59'),
(46,6,46,'2026-08-26 18:36:59','2026-08-26 18:36:59'),
(47,6,47,'2026-08-26 18:36:59','2026-08-26 18:36:59'),
(48,6,48,'2026-08-26 18:36:59','2026-08-26 18:36:59'),
(49,6,49,'2026-08-26 18:36:59','2026-08-26 18:36:59'),
(50,6,50,'2026-08-26 18:36:59','2026-08-26 18:36:59'),
(51,6,51,'2026-08-26 18:36:59','2026-08-26 18:36:59'),
(52,6,52,'2026-08-26 18:36:59','2026-08-26 18:36:59'),
(53,6,53,'2026-08-26 18:36:59','2026-08-26 18:36:59');
/*!40000 ALTER TABLE `group_photo` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `interns_learners`
--

DROP TABLE IF EXISTS `interns_learners`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `interns_learners` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `person_id` bigint(20) unsigned DEFAULT NULL,
  `program_id` bigint(20) unsigned DEFAULT NULL,
  `first_name` varchar(191) NOT NULL,
  `middle_name` varchar(191) DEFAULT NULL,
  `surname` varchar(191) NOT NULL,
  `email` varchar(191) NOT NULL,
  `phone` varchar(191) DEFAULT NULL,
  `id_number` varchar(191) DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `gender` varchar(191) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `status` varchar(191) NOT NULL DEFAULT 'active',
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `interns_learners_program_id_foreign` (`program_id`),
  KEY `interns_learners_person_id_foreign` (`person_id`),
  CONSTRAINT `interns_learners_person_id_foreign` FOREIGN KEY (`person_id`) REFERENCES `people` (`id`) ON DELETE SET NULL,
  CONSTRAINT `interns_learners_program_id_foreign` FOREIGN KEY (`program_id`) REFERENCES `internship_programs` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `interns_learners`
--

LOCK TABLES `interns_learners` WRITE;
/*!40000 ALTER TABLE `interns_learners` DISABLE KEYS */;
/*!40000 ALTER TABLE `interns_learners` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `internship_programs`
--

DROP TABLE IF EXISTS `internship_programs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `internship_programs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) NOT NULL,
  `program_type` varchar(191) NOT NULL DEFAULT 'Internship',
  `partner_id` bigint(20) unsigned DEFAULT NULL,
  `description` text NOT NULL,
  `image_path` varchar(191) DEFAULT NULL,
  `gallery` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`gallery`)),
  `duration` varchar(191) NOT NULL,
  `recruitment_start_date` date NOT NULL,
  `recruitment_end_date` date NOT NULL,
  `number_needed` int(11) NOT NULL,
  `sponsors_partners` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`sponsors_partners`)),
  `has_stipend` tinyint(1) NOT NULL DEFAULT 0,
  `stipend_amount` decimal(10,2) DEFAULT NULL,
  `stipend_currency` varchar(3) NOT NULL DEFAULT 'ZAR',
  `has_accreditation` tinyint(1) NOT NULL DEFAULT 0,
  `accreditation_body` varchar(191) DEFAULT NULL,
  `accreditation_details` text DEFAULT NULL,
  `youth_beneficiaries` tinyint(1) NOT NULL DEFAULT 0,
  `requirements` text NOT NULL,
  `qr_code_path` varchar(191) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `allows_enquiry` tinyint(1) NOT NULL DEFAULT 0,
  `application_form_schema` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`application_form_schema`)),
  `announcement_id` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `internship_programs_partner_id_foreign` (`partner_id`),
  KEY `internship_programs_announcement_id_foreign` (`announcement_id`),
  CONSTRAINT `internship_programs_announcement_id_foreign` FOREIGN KEY (`announcement_id`) REFERENCES `announcements` (`id`) ON DELETE SET NULL,
  CONSTRAINT `internship_programs_partner_id_foreign` FOREIGN KEY (`partner_id`) REFERENCES `partners` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `internship_programs`
--

LOCK TABLES `internship_programs` WRITE;
/*!40000 ALTER TABLE `internship_programs` DISABLE KEYS */;
INSERT INTO `internship_programs` VALUES
(1,'Software AI','Short Program',NULL,'Software AI Programme',NULL,NULL,'12 months','2026-01-01','2026-12-31',50,NULL,0,NULL,'ZAR',0,NULL,NULL,0,'TBD',NULL,0,0,'[\"name\",\"surname\",\"id_number\",\"email\",\"phone\",\"age\",\"address\",\"high_school\",\"year_of_completion\",\"id_copy\",\"motivation\"]',NULL,'2026-06-22 08:32:42','2026-08-20 17:15:48'),
(4,'Coding and Robotics','Short Program',NULL,'Coding and Robotics Programme',NULL,NULL,'3 months','2026-07-06','2026-07-20',25,NULL,0,2100.00,'ZAR',0,NULL,NULL,0,'- Age: Open to learners 8 years and older.\r\n- Educational Level: Suitable for primary, secondary, and high school learners. Activities are adapted to the participant\'s age and skill level.\r\n- No Prior Experience Required: Beginners are welcome. The program starts with foundational coding and robotics concepts before progressing to more advanced topics.\r\n- Commitment: Participants are expected to attend sessions regularly, actively participate in practical activities, and complete assigned projects.',NULL,0,0,NULL,NULL,'2026-07-06 19:33:36','2026-08-20 17:15:48'),
(5,'Computer Literacy','Short Program',NULL,'Computer Literacy Programme',NULL,NULL,'3 months','2026-07-06','2026-07-20',15,NULL,0,2500.00,'ZAR',0,NULL,NULL,0,'- No prior computer experience is required.\r\n- Commitment to attend all training sessions and complete practical assignments.',NULL,1,0,NULL,NULL,'2026-07-06 20:04:54','2026-08-20 17:16:21');
/*!40000 ALTER TABLE `internship_programs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `invoices`
--

DROP TABLE IF EXISTS `invoices`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `invoices` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `invoice_no` varchar(191) NOT NULL,
  `total_price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `vat` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total_vat` decimal(10,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `invoices`
--

LOCK TABLES `invoices` WRITE;
/*!40000 ALTER TABLE `invoices` DISABLE KEYS */;
/*!40000 ALTER TABLE `invoices` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `items`
--

DROP TABLE IF EXISTS `items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `QI_id` varchar(191) NOT NULL,
  `unq_id` varchar(191) NOT NULL,
  `user_id` int(10) unsigned DEFAULT NULL,
  `item` varchar(191) NOT NULL,
  `qty` int(11) DEFAULT NULL,
  `price` decimal(8,2) DEFAULT NULL,
  `sub_total` decimal(8,2) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `items_user_id_foreign` (`user_id`),
  KEY `items_qi_id_foreign` (`QI_id`),
  CONSTRAINT `items_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `items`
--

LOCK TABLES `items` WRITE;
/*!40000 ALTER TABLE `items` DISABLE KEYS */;
/*!40000 ALTER TABLE `items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_title_permission_group`
--

DROP TABLE IF EXISTS `job_title_permission_group`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_title_permission_group` (
  `job_title_id` bigint(20) unsigned NOT NULL,
  `permission_group_id` bigint(20) unsigned NOT NULL,
  PRIMARY KEY (`job_title_id`,`permission_group_id`),
  KEY `job_title_permission_group_permission_group_id_foreign` (`permission_group_id`),
  CONSTRAINT `job_title_permission_group_job_title_id_foreign` FOREIGN KEY (`job_title_id`) REFERENCES `job_titles` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `job_title_permission_group_permission_group_id_foreign` FOREIGN KEY (`permission_group_id`) REFERENCES `permission_groups` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `job_title_permission_group`
--

LOCK TABLES `job_title_permission_group` WRITE;
/*!40000 ALTER TABLE `job_title_permission_group` DISABLE KEYS */;
INSERT INTO `job_title_permission_group` VALUES
(1,3),
(2,1),
(3,1),
(4,1),
(5,2),
(6,2),
(7,2),
(8,1),
(9,1),
(10,1),
(10,2),
(11,2),
(11,3);
/*!40000 ALTER TABLE `job_title_permission_group` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_titles`
--

DROP TABLE IF EXISTS `job_titles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_titles` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) NOT NULL,
  `slug` varchar(191) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `job_titles_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `job_titles`
--

LOCK TABLES `job_titles` WRITE;
/*!40000 ALTER TABLE `job_titles` DISABLE KEYS */;
INSERT INTO `job_titles` VALUES
(1,'Founder CEO','founder-ceo',1,'2026-08-26 19:06:31','2026-08-26 19:06:31'),
(2,'Business Developer','business-developer',1,'2026-08-26 19:06:31','2026-08-26 19:06:31'),
(3,'Business Advisor','business-advisor',1,'2026-08-26 19:06:31','2026-08-26 19:06:31'),
(4,'Communications','communications',1,'2026-08-26 19:06:31','2026-08-26 19:06:31'),
(5,'Project Manager','project-manager',1,'2026-08-26 19:06:31','2026-08-26 19:06:31'),
(6,'IoT Specialist','iot-specialist',1,'2026-08-26 19:06:31','2026-08-26 19:06:31'),
(7,'Software Dev Intern','software-dev-intern',1,'2026-08-26 19:06:31','2026-08-26 19:06:31'),
(8,'Marketing Intern','marketing-intern',1,'2026-08-26 19:06:31','2026-08-26 19:06:31'),
(9,'Sales Consultant','sales-consultant',1,'2026-08-26 19:06:31','2026-08-26 19:06:31'),
(10,'Programme Manager','programme-manager',1,'2026-08-26 19:06:31','2026-08-26 19:06:31'),
(11,'Operations Manager','operations-manager',1,'2026-08-26 19:06:31','2026-08-26 19:06:31');
/*!40000 ALTER TABLE `job_titles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `lmis_sync_outbox`
--

DROP TABLE IF EXISTS `lmis_sync_outbox`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `lmis_sync_outbox` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `entity_type` varchar(32) NOT NULL,
  `entity_id` bigint(20) unsigned NOT NULL,
  `external_id` varchar(191) NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`payload`)),
  `status` varchar(16) NOT NULL DEFAULT 'pending',
  `attempts` int(10) unsigned NOT NULL DEFAULT 0,
  `last_error` text DEFAULT NULL,
  `lmis_id` varchar(191) DEFAULT NULL,
  `synced_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `lmis_sync_outbox_external_id_unique` (`external_id`),
  KEY `lmis_sync_outbox_status_updated_at_index` (`status`,`updated_at`),
  KEY `lmis_sync_outbox_entity_type_entity_id_index` (`entity_type`,`entity_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `lmis_sync_outbox`
--

LOCK TABLES `lmis_sync_outbox` WRITE;
/*!40000 ALTER TABLE `lmis_sync_outbox` DISABLE KEYS */;
/*!40000 ALTER TABLE `lmis_sync_outbox` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `messages`
--

DROP TABLE IF EXISTS `messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `messages` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) NOT NULL,
  `email` varchar(191) NOT NULL,
  `subject` varchar(191) NOT NULL,
  `message` varchar(191) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `messages`
--

LOCK TABLES `messages` WRITE;
/*!40000 ALTER TABLE `messages` DISABLE KEYS */;
INSERT INTO `messages` VALUES
(1,'Cliopattra Mzimba','Cleopatramzimba@gmail.com','Internship opportunity request','Good day, I would really appreciate it if you notified me should any internship opportunities become available in future. I would be grateful for the opportunity to be considered','2026-09-15 18:30:17','2026-09-15 18:30:17');
/*!40000 ALTER TABLE `messages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mict_beneficiaries`
--

DROP TABLE IF EXISTS `mict_beneficiaries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `mict_beneficiaries` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `person_id` bigint(20) unsigned DEFAULT NULL,
  `program_id` bigint(20) unsigned DEFAULT NULL,
  `learner_title` varchar(191) DEFAULT NULL,
  `first_name` varchar(191) NOT NULL,
  `middle_name` varchar(191) DEFAULT NULL,
  `surname` varchar(191) NOT NULL,
  `maiden_name` varchar(191) DEFAULT NULL,
  `type_of_id` varchar(191) DEFAULT NULL,
  `id_number` varchar(191) DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `residence_status` varchar(191) DEFAULT NULL,
  `marital_status` varchar(191) DEFAULT NULL,
  `gender` varchar(191) DEFAULT NULL,
  `race` varchar(191) DEFAULT NULL,
  `disabled` tinyint(1) NOT NULL DEFAULT 0,
  `type_of_disability` varchar(191) DEFAULT NULL,
  `age` int(11) DEFAULT NULL,
  `sa_citizen` tinyint(1) NOT NULL DEFAULT 1,
  `nationality` varchar(191) DEFAULT NULL,
  `first_language` varchar(191) DEFAULT NULL,
  `employed` tinyint(1) NOT NULL DEFAULT 0,
  `length_of_unemployment_years` int(11) DEFAULT NULL,
  `employment_start_date` date DEFAULT NULL,
  `learner_agreement_start_date` date DEFAULT NULL,
  `learner_agreement_end_date` date DEFAULT NULL,
  `program_start_date` date DEFAULT NULL,
  `amount_allocated` decimal(10,2) DEFAULT NULL,
  `previous_internship` tinyint(1) NOT NULL DEFAULT 0,
  `year_of_study` varchar(191) DEFAULT NULL,
  `physical_address_1` varchar(191) DEFAULT NULL,
  `physical_address_2` varchar(191) DEFAULT NULL,
  `physical_address_3` varchar(191) DEFAULT NULL,
  `physical_postal_code` varchar(191) DEFAULT NULL,
  `postal_address_1` varchar(191) DEFAULT NULL,
  `postal_address_2` varchar(191) DEFAULT NULL,
  `postal_address_3` varchar(191) DEFAULT NULL,
  `postal_address_postal_code` varchar(191) DEFAULT NULL,
  `type_of_area` varchar(191) DEFAULT NULL,
  `email_address` varchar(191) NOT NULL,
  `cellphone` varchar(191) DEFAULT NULL,
  `telephone` varchar(191) DEFAULT NULL,
  `fax` varchar(191) DEFAULT NULL,
  `highest_nqf_qualification` varchar(191) DEFAULT NULL,
  `other_qualification` varchar(191) DEFAULT NULL,
  `title_of_highest_qualification` varchar(191) DEFAULT NULL,
  `has_matriculated` tinyint(1) NOT NULL DEFAULT 0,
  `matriculated_in_sa` tinyint(1) NOT NULL DEFAULT 0,
  `province_of_high_school` varchar(191) DEFAULT NULL,
  `year_of_national_senior_certificate` varchar(191) DEFAULT NULL,
  `guardian_first_name` varchar(191) DEFAULT NULL,
  `guardian_last_name` varchar(191) DEFAULT NULL,
  `guardian_type_of_id` varchar(191) DEFAULT NULL,
  `guardian_id_number` varchar(191) DEFAULT NULL,
  `guardian_telephone` varchar(191) DEFAULT NULL,
  `guardian_cellphone` varchar(191) DEFAULT NULL,
  `guardian_home_address` text DEFAULT NULL,
  `guardian_postal_address` text DEFAULT NULL,
  `guardian_email_address` varchar(191) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `mict_beneficiaries_program_id_foreign` (`program_id`),
  KEY `mict_beneficiaries_person_id_foreign` (`person_id`),
  CONSTRAINT `mict_beneficiaries_person_id_foreign` FOREIGN KEY (`person_id`) REFERENCES `people` (`id`) ON DELETE SET NULL,
  CONSTRAINT `mict_beneficiaries_program_id_foreign` FOREIGN KEY (`program_id`) REFERENCES `internship_programs` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mict_beneficiaries`
--

LOCK TABLES `mict_beneficiaries` WRITE;
/*!40000 ALTER TABLE `mict_beneficiaries` DISABLE KEYS */;
/*!40000 ALTER TABLE `mict_beneficiaries` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(191) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=101 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES
(1,'2014_10_12_000000_create_users_table',1),
(2,'2014_10_12_100000_create_password_resets_table',1),
(3,'2019_08_19_000000_create_failed_jobs_table',1),
(4,'2019_12_14_000001_create_personal_access_tokens_table',1),
(5,'2022_12_20_180441_laratrust_setup_tables',1),
(6,'2023_01_09_083235_create_services_table',1),
(7,'2023_02_26_195455_create_subservices_table',1),
(8,'2023_02_26_200541_create_options_table',1),
(9,'2023_02_28_093002_create_post_categories_table',1),
(10,'2023_03_05_182148_create_quotations_table',1),
(11,'2023_03_06_123408_create_items_table',1),
(12,'2023_03_25_150435_create_testimonials_table',1),
(13,'2023_03_27_171726_create_blogs_table',1),
(14,'2023_04_05_063309_create_subscriptions_table',1),
(15,'2023_04_18_080513_create_invoices_table',1),
(16,'2023_05_16_122919_create_messages_table',1),
(17,'2023_06_12_111406_create_occupations_table',1),
(18,'2023_06_12_112523_create_specializations_table',1),
(19,'2023_06_12_112602_create_career_steps_table',1),
(20,'2023_07_15_115448_create_employees_table',1),
(21,'2023_07_16_211604_create_clients_table',1),
(22,'2023_07_19_123133_create_carousels_table',1),
(23,'2023_10_31_155622_create_photos_table',1),
(24,'2023_12_04_135705_create_applications_table',1),
(25,'2024_02_28_131156_create_internship_applications_table',1),
(26,'2024_03_24_create_call_logs_table',1),
(27,'2024_04_25_093108_add_columns_to_internship_applications_table',1),
(28,'2025_01_27_000000_add_kayise_it_services',1),
(29,'2025_09_27_122911_create_internship_programs_table',1),
(30,'2025_09_27_194155_update_internship_programs_table_add_accreditation_details',1),
(31,'2025_10_07_000000_create_usina_registrations_table',1),
(32,'2025_10_21_191953_add_name_email_status_to_internship_applications_table',1),
(33,'2025_10_21_192056_update_internship_applications_file_paths_nullable',1),
(34,'2025_11_24_192229_create_announcements_table',1),
(35,'2025_11_24_193708_add_image_to_announcements_table',1),
(36,'2025_11_24_200040_add_fields_to_announcements_table',1),
(37,'2025_11_25_061628_create_case_studies_table',1),
(38,'2025_11_25_063718_add_image_to_case_studies_table',1),
(39,'2025_11_25_064332_add_hyperlink_to_case_studies_table',1),
(40,'2025_11_25_064951_add_has_gallery_to_case_studies_table',1),
(41,'2025_11_25_064951_create_case_study_images_table',1),
(42,'2025_11_25_081915_make_message_nullable_in_announcements_table',1),
(43,'2026_01_08_082336_add_featured_on_homepage_to_gallery_groups_table',1),
(44,'2026_01_09_122320_add_missing_fields_to_announcements_table',1),
(45,'2026_01_09_122655_add_expires_at_to_announcements_table',1),
(46,'2026_01_13_164949_create_partners_table',1),
(47,'2026_01_14_102412_create_products_table',1),
(48,'2026_01_22_132958_add_program_partner_to_internship_applications_table',1),
(49,'2026_01_22_133050_create_interns_learners_table',1),
(50,'2026_01_22_133052_create_mict_beneficiaries_table',1),
(51,'2026_01_22_145230_add_program_type_to_internship_programs_table',1),
(52,'2026_01_22_150530_add_partner_type_to_partners_table',1),
(53,'2026_01_22_150531_add_partner_id_to_internship_programs_table',1),
(54,'2026_02_01_000001_add_student_role',1),
(55,'2026_02_23_192223_create_certificate_downloads_table',1),
(56,'2026_02_26_000001_allow_items_qi_id_for_invoices',1),
(57,'2026_03_26_000000_add_admin_response_to_internship_applications',1),
(58,'2026_03_30_000001_add_mou_fields_to_partners_table',1),
(59,'2026_03_31_000001_add_internship_program_id_to_internship_applications_table',1),
(60,'2026_04_07_000001_add_status_to_applications_table',1),
(61,'2026_04_16_120000_create_service_tier_pricing_tables',1),
(62,'2026_04_16_120001_backfill_service_tiers_from_legacy_services',1),
(63,'2026_04_16_120002_make_services_legacy_columns_nullable',1),
(64,'2026_04_20_120000_create_academy_courses_table',1),
(65,'2026_04_20_210000_create_site_settings_table',1),
(66,'2026_05_09_000001_add_seo_fields_to_blogs_table',1),
(67,'2026_05_16_100001_add_career_fields_to_occupations_table',1),
(68,'2026_05_16_100002_add_structured_fields_to_career_steps_table',1),
(69,'2026_05_16_100003_create_modules_table',1),
(70,'2026_05_16_100004_create_career_step_module_table',1),
(71,'2026_05_16_100005_add_media_and_quiz_fields_to_occupations_table',1),
(72,'2026_05_23_000001_add_allows_enquiry_to_internship_programs_table',1),
(73,'2026_05_23_000002_create_people_table',1),
(74,'2026_05_23_120000_create_nav_menu_items_table',1),
(75,'2026_06_19_154044_add_unique_id_number_to_people_table',1),
(76,'2026_06_22_100308_create_user_projects_table',1),
(77,'2026_06_22_104035_create_email_logs_table',2),
(78,'2026_05_03_000001_add_download_and_email_tracking_to_certificate_downloads_table',3),
(79,'2026_06_22_113937_add_personal_info_to_users_table',4),
(80,'2026_06_22_120009_add_education_docs_to_users_table',5),
(81,'2026_06_24_000001_add_announcement_id_to_internship_programs_table',6),
(82,'2026_07_09_130000_create_staff_invites_table',7),
(83,'2026_07_07_000001_add_proof_of_payment_path_to_internship_applications_table',8),
(84,'2026_07_09_140000_add_application_form_schema_to_internship_programs',9),
(85,'2026_08_16_140000_add_lmis_fields_to_site_settings',10),
(86,'2026_08_16_140100_create_lmis_sync_outbox_table',10),
(87,'2026_07_09_000001_consolidate_applications_into_people',11),
(88,'2026_08_17_140000_add_template_and_cta_to_carousels',12),
(89,'2026_08_20_090000_add_organogram_fields_to_employees_table',13),
(90,'2026_08_24_161500_add_personal_email_to_employees_table',14),
(91,'2026_08_24_160000_add_public_fields_to_case_studies_table',15),
(92,'2026_08_24_162000_add_document_paths_to_employees_table',16),
(93,'2026_08_26_100000_create_staff_sales_table',17),
(94,'2026_08_26_100001_add_staff_role',18),
(95,'2026_08_26_120000_create_permission_groups_and_job_titles',19),
(96,'2026_08_26_130000_job_title_multiple_permission_groups',20),
(97,'2026_08_26_121900_add_type_fields_to_case_studies_table',21),
(98,'2026_08_26_150000_add_from_blog_to_carousels_table',22),
(99,'2026_08_26_170000_merge_leads_and_customers_into_clients_permissions',23),
(100,'2026_08_26_180000_add_status_to_clients_and_client_id_to_staff_sales',24);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `modules`
--

DROP TABLE IF EXISTS `modules`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `modules` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(191) NOT NULL,
  `slug` varchar(191) NOT NULL,
  `nqf_level` tinyint(3) unsigned DEFAULT NULL,
  `duration_months` smallint(5) unsigned DEFAULT NULL,
  `description` text DEFAULT NULL,
  `registration_url` varchar(191) DEFAULT NULL,
  `accreditation_body` enum('QCTO','MICT_SETA','NONE') NOT NULL DEFAULT 'NONE',
  `accreditation_status` enum('accredited','pending','not_accredited') NOT NULL DEFAULT 'not_accredited',
  `accreditation_number` varchar(191) DEFAULT NULL,
  `accreditation_expires_at` date DEFAULT NULL,
  `is_registration_open` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `modules_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `modules`
--

LOCK TABLES `modules` WRITE;
/*!40000 ALTER TABLE `modules` DISABLE KEYS */;
INSERT INTO `modules` VALUES
(1,'Systems Development NQF Level 5','systems-development-nqf-5',5,18,'QCTO-aligned occupational certificate preparing learners for software development roles.','/contact','QCTO','accredited','QCTO-SAMPLE-001','2028-06-22',1,'2026-06-22 17:04:42','2026-06-22 17:04:42'),
(2,'End User Computing NQF Level 3','end-user-computing-nqf-3',3,12,'Foundational ICT skills programme for school leavers and career changers.','/contact','MICT_SETA','pending',NULL,NULL,0,'2026-06-22 17:04:42','2026-06-22 17:04:42');
/*!40000 ALTER TABLE `modules` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `nav_menu_items`
--

DROP TABLE IF EXISTS `nav_menu_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `nav_menu_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `parent_id` bigint(20) unsigned DEFAULT NULL,
  `label` varchar(191) NOT NULL,
  `type` varchar(32) NOT NULL DEFAULT 'link',
  `route_name` varchar(191) DEFAULT NULL,
  `url` varchar(191) DEFAULT NULL,
  `url_hash` varchar(64) DEFAULT NULL,
  `active_key` varchar(64) DEFAULT NULL,
  `active_patterns` text DEFAULT NULL,
  `badge_label` varchar(64) DEFAULT NULL,
  `title_attr` varchar(191) DEFAULT NULL,
  `sort_order` int(10) unsigned NOT NULL DEFAULT 0,
  `is_visible` tinyint(1) NOT NULL DEFAULT 1,
  `open_in_new_tab` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `nav_menu_items_parent_id_foreign` (`parent_id`),
  CONSTRAINT `nav_menu_items_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `nav_menu_items` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `nav_menu_items`
--

LOCK TABLES `nav_menu_items` WRITE;
/*!40000 ALTER TABLE `nav_menu_items` DISABLE KEYS */;
INSERT INTO `nav_menu_items` VALUES
(1,NULL,'Home','link','home',NULL,'#starfield','home','home',NULL,NULL,0,1,0,'2026-06-22 15:05:25','2026-06-22 15:05:25'),
(2,NULL,'About','link','about',NULL,NULL,'about','about',NULL,NULL,1,1,0,'2026-06-22 15:05:25','2026-06-22 15:05:25'),
(3,NULL,'Explore','dropdown',NULL,NULL,NULL,'explore','programs,opportunities,training-skills,career-mapping,careers.show,viewoccupations,toolkit,toolkit.download',NULL,NULL,2,1,0,'2026-06-22 15:05:25','2026-10-23 16:48:36'),
(4,3,'Programs','link','programs',NULL,NULL,'programs','programs',NULL,NULL,0,1,0,'2026-06-22 15:05:25','2026-06-22 15:05:25'),
(5,3,'Opportunities','link','opportunities',NULL,NULL,'opportunities','opportunities',NULL,NULL,1,1,0,'2026-06-22 15:05:25','2026-06-22 15:05:25'),
(6,3,'Training & Skills','link','training-skills',NULL,NULL,'training-skills','training-skills',NULL,NULL,2,1,0,'2026-06-22 15:05:25','2026-06-22 15:05:25'),
(7,3,'Career Mapping','link','career-mapping',NULL,NULL,'career-mapping','career-mapping,careers.show,viewoccupations',NULL,NULL,3,1,0,'2026-06-22 15:05:25','2026-06-22 15:05:25'),
(9,NULL,'Gallery','link','gallery',NULL,NULL,'gallery','gallery',NULL,NULL,5,1,0,'2026-06-22 15:05:25','2026-10-16 00:34:22'),
(10,NULL,'Contact','link','contact',NULL,NULL,'contact','contact',NULL,NULL,6,1,0,'2026-06-22 15:05:25','2026-10-16 00:34:22'),
(11,NULL,'Certification','certification','certification.form',NULL,NULL,'certification','certification.*','Urgent','UNISA Enterprise & NYDA — download your certificate',4,1,0,'2026-10-16 00:34:22','2026-10-16 00:34:22'),
(12,3,'Toolkit','link','toolkit',NULL,NULL,'toolkit','toolkit,toolkit.download',NULL,NULL,4,1,0,'2026-10-23 16:48:36','2026-10-23 16:48:36');
/*!40000 ALTER TABLE `nav_menu_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `occupations`
--

DROP TABLE IF EXISTS `occupations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `occupations` (
  `occup_id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `u_id` int(10) unsigned DEFAULT NULL,
  `occupation_name` varchar(191) NOT NULL,
  `slug` varchar(191) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `day_in_life` varchar(191) DEFAULT NULL,
  `entry_salary_min` int(10) unsigned DEFAULT NULL,
  `entry_salary_max` int(10) unsigned DEFAULT NULL,
  `is_published` tinyint(1) NOT NULL DEFAULT 1,
  `display_order` int(10) unsigned NOT NULL DEFAULT 0,
  `quiz_tags` varchar(191) DEFAULT NULL,
  `school_subjects` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`school_subjects`)),
  `occupation_banner` varchar(191) NOT NULL,
  `video_url` varchar(191) DEFAULT NULL,
  `image` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`occup_id`),
  UNIQUE KEY `occupations_slug_unique` (`slug`),
  KEY `occupations_u_id_foreign` (`u_id`),
  CONSTRAINT `occupations_u_id_foreign` FOREIGN KEY (`u_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `occupations`
--

LOCK TABLES `occupations` WRITE;
/*!40000 ALTER TABLE `occupations` DISABLE KEYS */;
INSERT INTO `occupations` VALUES
(1,NULL,'Software Developer','software-developer','Build apps, websites, and software that millions of people use every day.','You write code, fix bugs, and ship features with a team.',180000,350000,1,1,NULL,NULL,'softwareDeveloper.png',NULL,'<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n                <svg id=\"Layer_1\" data-name=\"Layer 1\" xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 595.28 595.28\">\n                  <defs>\n                    <style>\n                      .cls-1 {\n                        fill: #fff;\n                      }\n                \n                      .cls-2 {\n                        fill: #32499c;\n                      }\n                    </style>\n                  </defs>\n                  <rect class=\"cls-2\" y=\"0\" width=\"595.28\" height=\"595.28\"/>\n                  <g>\n                    <path class=\"cls-2\" d=\"M489.64,225.4V489.64H105.64c0-128,0-256,0-384,128,0,256,0,384,0,0,37.43,0,74.85,0,112.28-.27-1.71-.7-3.41-.8-5.12-.28-5.1-2.03-8.87-7.66-9.91-2.17-.4-4.2-1.57-6.35-2.16-2.82-.77-3.18-2.2-1.86-4.66,1.47-2.74,3.11-5.51,3.86-8.47,.54-2.15,.66-5.43-.59-6.84-5.42-6.12-11.35-11.8-17.23-17.49-2.1-2.04-4.72-1.92-7.31-.63-2.9,1.45-5.86,2.76-8.73,4.24-2.01,1.04-3.18,.68-3.9-1.56-1.02-3.2-2.26-6.32-3.34-9.5-.89-2.62-2.61-4.4-5.39-4.44-8.18-.12-16.37-.12-24.55-.02-2.78,.04-4.55,1.72-5.45,4.36-1.01,2.94-2.23,5.81-3.11,8.79-.82,2.79-1.99,3.7-4.78,2.07-2.68-1.56-5.49-3.15-8.45-3.9-2.14-.54-5.4-.58-6.81,.67-6.11,5.43-11.79,11.36-17.49,17.23-2.05,2.11-1.99,4.64-.62,7.26,1.5,2.87,2.68,5.89,4.21,8.75,1.11,2.09,.61,3.21-1.53,3.93-3.07,1.03-6.08,2.21-9.17,3.18-2.8,.88-4.75,2.69-4.82,5.54-.2,8.19-.2,16.38-.03,24.57,.06,2.87,2,4.7,4.75,5.62,3.07,1.02,6.09,2.18,9.17,3.17,2.13,.69,2.78,1.74,1.67,3.88-1.56,2.98-3.29,5.95-4.23,9.13-.59,2-.61,4.88,.44,6.53,4.58,7.23,10.61,13.26,17.83,17.86,1.66,1.06,4.53,1.1,6.53,.52,3.18-.92,6.15-2.68,9.12-4.23,2.03-1.06,3.19-.72,3.91,1.54,1.02,3.2,2.29,6.31,3.35,9.5,.94,2.82,2.91,4.5,5.76,4.55,7.94,.16,15.89,.16,23.84,.02,3.01-.06,5.02-1.8,5.95-4.81,.91-2.97,2.13-5.85,3.06-8.81,.76-2.42,1.86-3.27,4.34-1.9,2.83,1.56,5.84,2.79,8.73,4.25,2.49,1.26,4.96,1.25,6.95-.67,5.88-5.69,11.68-11.48,17.38-17.36,2.05-2.11,1.92-4.72,.64-7.31-1.43-2.9-2.75-5.86-4.21-8.75-1.03-2.04-.57-3.23,1.64-3.94,3.08-.98,6.11-2.11,9.17-3.17,2.69-.93,4.4-2.59,4.73-5.62,.31-2.82,.92-5.6,1.4-8.4ZM133.98,403.66c-7.27,0-13.99,0-20.72,0-3.21,0-6.25,1.18-6.29,4.52-.09,7.8-.5,15.84,1.17,23.34,2.13,9.56,10.7,14.26,22.34,14.26,104.67,0,209.33,0,314,0,1.62,0,3.24-.06,4.86-.21,9.9-.93,17.69-8.37,18.64-18.33,.52-5.44,.36-10.96,.35-16.44-.02-5.25-1.99-7.09-7.35-7.12-4.58-.03-9.16,0-14.13,0v-4.78c0-32.31,0-64.62,0-96.93,0-4.81-1.92-7.48-5.36-7.57-3.57-.1-5.59,2.67-5.62,7.68,0,.87,0,1.75,0,2.62,0,31.44,0,62.87,0,94.31v4.37H144.76c-.05-1.03-.12-1.77-.12-2.5,0-63.62-.01-127.25,0-190.87,0-4.94,1.47-6.32,6.56-6.32,41.67,0,83.33,0,125,0,20.71,0,41.42,.09,62.12-.13,2.12-.02,5.01-1.34,6.17-3.01,2.59-3.73-.84-7.77-6.45-7.78-62.5-.03-125-.02-187.5,0-4.5,0-8.6,1.15-11.96,4.4-3.8,3.68-4.65,8.23-4.65,13.31,.06,62.63,.04,125.25,.04,187.88,0,1.6,0,3.2,0,5.35Zm34.22-176.78h4.89c52.89,0,105.77,0,158.66,0,1.25,0,2.53,.16,3.73-.09,2.77-.58,4.37-2.39,4.37-5.25,0-2.67-1.44-4.48-4.07-5.09-1.2-.28-2.48-.23-3.72-.23-55.63-.01-111.26-.01-166.89,0-6.5,0-7.86,1.4-7.86,7.89,0,53.01,0,106.02,0,159.03,0,6.67,1.48,8.2,8.04,8.2,83.32,0,166.64,0,249.96,0,6.54,0,8.17-1.64,8.17-8.23,.01-25.82,0-51.64,0-77.46,0-1.36-.04-2.76-.34-4.08-.64-2.81-2.61-4.29-5.41-4.15-2.81,.14-4.55,1.89-5.05,4.67-.2,1.09-.08,2.24-.08,3.36,0,23.57,0,47.15,0,70.72,0,1.32,0,2.65,0,3.98H168.2V226.89Zm149.16,131.83c-.47-.3-.93-.6-1.4-.89,0-2.73,0-5.45,0-8.18,0-18.34,.02-36.67-.01-55.01,0-4.67-3.2-7.46-7.04-6.16-3.37,1.13-3.71,3.97-3.7,6.99,.02,21.95,0,43.9,.02,65.86,0,6.4,1.46,7.78,8,7.78,28.19,0,56.38,0,84.57,0,1,0,2.01,.07,2.99-.04,3.01-.35,4.82-2.06,4.95-5.09,.13-3.04-1.49-4.9-4.52-5.45-1.18-.22-2.37-.38-3.68-.58,0-5.01,.04-9.74-.01-14.47-.04-3.85-2.17-6.35-5.33-6.38-3.1-.03-5.34,2.45-5.45,6.32-.11,3.74,.09,7.49-.11,11.22-.06,1.22-.92,2.4-1.41,3.6-.39-1.15-1.1-2.29-1.11-3.44-.09-9.73,0-19.46-.09-29.19-.03-3.31-2.36-5.76-5.28-5.6-3.13,.17-5.05,1.92-5.38,5.15-.11,1.11-.1,2.24-.1,3.36,0,8.86,.04,17.71-.06,26.57-.01,1.14-.78,2.26-1.19,3.39-.48-.13-.95-.26-1.43-.38,0-5.08,.02-10.16,0-15.24-.02-4.39-1.81-6.63-5.27-6.69-3.52-.06-5.41,2.09-5.51,6.49-.09,4.36,.06,8.73-.1,13.09-.03,.9-.95,1.77-1.46,2.65-.38-.19-.75-.38-1.13-.56,0-13.33,0-26.66,0-39.99,0-5.79-1.81-8.56-5.51-8.45-3.57,.11-5.28,2.8-5.28,8.38,0,12.47,.03,24.95-.06,37.42,0,1.09-.83,2.17-1.28,3.26-.44-.15-.89-.3-1.33-.45,0-1.34,0-2.69,0-4.03,0-7.73,.05-15.47-.04-23.2-.04-3.28-2.38-5.75-5.29-5.59-3.14,.18-5.04,1.95-5.35,5.17-.11,1.11-.09,2.24-.09,3.36,0,7.23,.05,14.47-.07,21.7-.02,1.01-.93,2-1.43,3-.4-.19-.8-.38-1.21-.57,0-3.85,.05-7.7-.01-11.55-.06-3.62-2.15-6.01-5.21-6.1-3-.09-5.35,2.28-5.51,5.84-.15,3.24,.11,6.5-.15,9.72-.08,1.04-1.25,1.99-1.93,2.98Zm-79.65-38.92c-10.33,0-20.67-.02-31,.01-4.21,.01-6.65,2.01-6.73,5.33-.08,3.52,2.36,5.6,6.84,5.61,20.67,.03,41.34,.03,62,0,4.5,0,6.95-2.03,6.91-5.53-.04-3.47-2.5-5.4-7.02-5.41-10.33-.02-20.67,0-31,0Zm.11,19.4c-10.35,0-20.7,0-31.06,0-4.37,0-6.7,1.8-6.79,5.16-.09,3.47,2.16,5.49,6.49,5.49,20.95,.04,41.91,.04,62.86,0,4.28,0,6.52-2.09,6.39-5.57-.13-3.31-2.32-5.07-6.46-5.08-10.48-.02-20.95,0-31.43,0Zm.15,29.91c10.48,0,20.96,.02,31.43-.01,4.05-.01,6.26-1.91,6.31-5.26,.05-3.34-2.1-5.45-6.16-5.46-21.08-.07-42.16-.07-63.24,0-4.13,.01-6.29,2-6.33,5.31-.05,3.42,2.31,5.41,6.56,5.42,10.48,.02,20.96,0,31.43,0Zm5.76-126.26c-1.11-1.39-2.02-3.58-3.53-4.14-1.67-.61-4,0-5.84,.63-.95,.33-1.57,1.84-2.19,2.91-9.09,15.71-18.18,31.42-27.18,47.18-.88,1.54-1.95,3.74-1.46,5.1,.65,1.79,2.52,3.73,4.31,4.36,2.88,1.03,4.79-1.15,6.19-3.57,9.25-16.05,18.52-32.09,27.75-48.15,.67-1.17,1.12-2.46,1.95-4.33Zm-51.84,25.62c2.87-3.01,5.66-5.83,8.33-8.76,2.59-2.84,2.68-6.12,.38-8.3-2.29-2.16-5.6-1.88-8.25,.86-3.81,3.94-7.58,7.93-11.29,11.96-2.82,3.07-2.83,5.47-.02,8.52,3.71,4.04,7.47,8.02,11.29,11.96,2.72,2.81,5.91,3.12,8.24,.95,2.31-2.14,2.22-5.42-.35-8.28-2.66-2.95-5.41-5.81-8.33-8.92Zm62.61,.03c-2.88,3.09-5.72,6.06-8.46,9.12-2.48,2.77-2.52,5.77-.27,7.96,2.23,2.16,5.44,2.05,7.97-.53,4.02-4.09,7.98-8.25,11.84-12.49,2.56-2.82,2.46-5.39-.19-8.28-3.71-4.04-7.48-8.03-11.3-11.97-2.69-2.77-5.94-3.07-8.24-.91-2.39,2.25-2.32,5.28,.36,8.25,2.67,2.96,5.44,5.82,8.29,8.84Zm-63.95,56.96c.11-3.06-2.45-5.6-5.67-5.64-3.08-.04-5.62,2.18-5.83,5.09-.22,3.08,2.21,5.67,5.46,5.83,3.19,.16,5.93-2.24,6.04-5.28Zm-5.51,13.75c-3.38-.1-5.9,2.08-5.99,5.16-.09,3.12,2.34,5.45,5.7,5.48,3.22,.03,5.61-2.03,5.79-5.01,.19-3.16-2.13-5.54-5.49-5.64Zm5.5,24.53c0-3.09-2.54-5.4-5.87-5.34-3.18,.06-5.54,2.24-5.63,5.21-.09,3.09,2.38,5.47,5.69,5.5,3.4,.03,5.81-2.21,5.81-5.37Z\"/>\n                    <path class=\"cls-1\" d=\"M489.64,225.4c-.48,2.8-1.09,5.58-1.4,8.4-.33,3.02-2.04,4.68-4.73,5.62-3.05,1.06-6.09,2.19-9.17,3.17-2.21,.7-2.67,1.9-1.64,3.94,1.46,2.89,2.78,5.85,4.21,8.75,1.27,2.59,1.4,5.2-.64,7.31-5.7,5.88-11.5,11.66-17.38,17.36-1.99,1.92-4.46,1.93-6.95,.67-2.89-1.46-5.9-2.69-8.73-4.25-2.48-1.37-3.59-.51-4.34,1.9-.93,2.96-2.15,5.84-3.06,8.81-.92,3.01-2.94,4.75-5.95,4.81-7.94,.15-15.89,.14-23.84-.02-2.84-.06-4.82-1.73-5.76-4.55-1.06-3.19-2.32-6.3-3.35-9.5-.72-2.26-1.88-2.6-3.91-1.54-2.98,1.55-5.94,3.31-9.12,4.23-2,.58-4.87,.54-6.53-.52-7.23-4.59-13.25-10.63-17.83-17.86-1.04-1.65-1.02-4.53-.44-6.53,.93-3.19,2.67-6.16,4.23-9.13,1.12-2.13,.46-3.19-1.67-3.88-3.08-.99-6.1-2.14-9.17-3.17-2.75-.92-4.69-2.75-4.75-5.62-.17-8.19-.18-16.38,.03-24.57,.07-2.85,2.02-4.66,4.82-5.54,3.08-.97,6.1-2.15,9.17-3.18,2.15-.72,2.65-1.84,1.53-3.93-1.52-2.85-2.71-5.88-4.21-8.75-1.37-2.62-1.42-5.15,.62-7.26,5.71-5.87,11.38-11.8,17.49-17.23,1.41-1.25,4.67-1.2,6.81-.67,2.96,.74,5.77,2.33,8.45,3.9,2.79,1.63,3.96,.72,4.78-2.07,.88-2.98,2.1-5.85,3.11-8.79,.9-2.64,2.68-4.32,5.45-4.36,8.18-.11,16.37-.11,24.55,.02,2.78,.04,4.5,1.82,5.39,4.44,1.08,3.18,2.32,6.31,3.34,9.5,.72,2.24,1.89,2.6,3.9,1.56,2.87-1.49,5.84-2.8,8.73-4.24,2.59-1.29,5.2-1.41,7.31,.63,5.88,5.7,11.81,11.38,17.23,17.49,1.24,1.4,1.13,4.69,.59,6.84-.75,2.96-2.39,5.73-3.86,8.47-1.32,2.46-.96,3.89,1.86,4.66,2.15,.59,4.17,1.76,6.35,2.16,5.64,1.03,7.38,4.81,7.66,9.91,.09,1.72,.52,3.41,.8,5.12v7.49Zm-23.43-40.29c-1.21-1.47-2.44-3.13-3.85-4.64-7.08-7.58-7.13-7.62-16.34-3.05-2.98,1.48-5.57,1.5-8.86,.53-5.56-1.64-7.32-5.68-8.85-10.46-2.04-6.37-2.17-6.32-8.77-6.47-9.56-.22-9.61-.23-12.75,8.81-1.09,3.14-2.45,5.5-5.76,7.22-4.89,2.53-8.87,1.62-13.33-.71-6.45-3.37-6.54-3.2-11.65,1.65-6.63,6.3-6.69,6.33-2.7,14.5,1.64,3.35,2.35,6.33,.95,10.25-1.77,4.92-5.17,6.84-9.63,8.27-6.87,2.2-6.82,2.34-7.06,9.29-.32,9.37-.35,9.47,8.51,12.39,3.49,1.15,5.84,2.81,7.61,6.36,2.42,4.86,1.16,8.72-1.03,12.99-3.22,6.28-3.09,6.35,1.57,11.26,6.49,6.84,6.53,6.91,15.13,2.68,3.18-1.56,6-1.92,9.58-.76,5.15,1.67,7.01,5.25,8.46,9.86,2.13,6.77,2.3,6.72,9.44,6.99,9.09,.35,9.13,.32,12.09-8.1,.04-.12,.06-.24,.1-.36,3-8.53,9.71-11.32,17.89-7.42,1.35,.64,2.83,1.1,4.01,1.97,2.67,1.95,4.77,1.15,6.78-.97,.6-.63,1.29-1.18,1.92-1.78q6.93-6.61,2.85-15.18c-3.65-7.65-.83-14.57,7.07-17.39,1.17-.42,2.3-1.09,3.5-1.26,4.36-.63,5.41-3.29,5.41-7.33,0-10.72,.13-10.72-9.82-14.31-6.45-2.33-9.6-9.77-6.71-15.92,1.32-2.81,2.66-5.62,4.22-8.92Z\"/>\n                    <path class=\"cls-1\" d=\"M133.98,403.66c0-2.15,0-3.75,0-5.35,0-62.63,.02-125.25-.04-187.88,0-5.08,.84-9.63,4.65-13.31,3.36-3.25,7.46-4.4,11.96-4.4,62.5-.02,125-.02,187.5,0,5.6,0,9.03,4.05,6.45,7.78-1.16,1.67-4.05,2.99-6.17,3.01-20.71,.22-41.42,.13-62.12,.13-41.67,0-83.33,0-125,0-5.08,0-6.55,1.38-6.56,6.32-.02,63.62,0,127.25,0,190.87,0,.74,.07,1.47,.12,2.5H435.86v-4.37c0-31.44,0-62.87,0-94.31,0-.87,0-1.75,0-2.62,.03-5.01,2.06-7.78,5.62-7.68,3.44,.1,5.36,2.76,5.36,7.57,0,32.31,0,64.62,0,96.93v4.78c4.97,0,9.55-.02,14.13,0,5.35,.03,7.33,1.87,7.35,7.12,.02,5.48,.17,11-.35,16.44-.95,9.96-8.73,17.4-18.64,18.33-1.61,.15-3.24,.21-4.86,.21-104.67,0-209.33,.01-314,0-11.63,0-20.21-4.71-22.34-14.26-1.67-7.51-1.26-15.55-1.17-23.34,.04-3.33,3.08-4.52,6.29-4.52,6.72,.01,13.45,0,20.72,0Zm323.48,11.23H117.55c0,2.6-.04,4.95,.01,7.29,.04,1.73-.06,3.54,.37,5.19,1.34,5.13,5.46,7.64,12.18,7.64,104.89,0,209.79,0,314.68,0,1.12,0,2.26,.04,3.36-.09,5.16-.65,8.97-4.54,9.26-9.67,.19-3.34,.04-6.7,.04-10.35Z\"/>\n                    <path class=\"cls-1\" d=\"M168.2,226.89v153.26h244.38c0-1.33,0-2.66,0-3.98,0-23.57,0-47.15,0-70.72,0-1.12-.11-2.27,.08-3.36,.5-2.78,2.24-4.53,5.05-4.67,2.81-.14,4.77,1.34,5.41,4.15,.3,1.32,.34,2.72,.34,4.08,.02,25.82,.02,51.64,0,77.46,0,6.59-1.63,8.23-8.17,8.23-83.32,0-166.64,0-249.96,0-6.57,0-8.04-1.53-8.04-8.2,0-53.01,0-106.02,0-159.03,0-6.49,1.37-7.88,7.86-7.89,55.63,0,111.26,0,166.89,0,1.24,0,2.53-.04,3.72,.23,2.63,.61,4.07,2.42,4.07,5.09,0,2.86-1.6,4.67-4.37,5.25-1.2,.25-2.48,.09-3.73,.09-52.89,0-105.77,0-158.66,0h-4.89Z\"/>\n                    <path class=\"cls-1\" d=\"M317.36,358.71c.67-.99,1.84-1.94,1.93-2.98,.26-3.22,0-6.48,.15-9.72,.16-3.56,2.51-5.93,5.51-5.84,3.06,.09,5.15,2.48,5.21,6.1,.06,3.85,.01,7.7,.01,11.55,.4,.19,.8,.38,1.21,.57,.5-1,1.41-1.99,1.43-3,.12-7.23,.06-14.47,.07-21.7,0-1.12-.01-2.25,.09-3.36,.31-3.22,2.22-4.99,5.35-5.17,2.91-.16,5.25,2.31,5.29,5.59,.09,7.73,.03,15.47,.04,23.2,0,1.34,0,2.69,0,4.03,.44,.15,.89,.3,1.33,.45,.45-1.09,1.27-2.17,1.28-3.26,.09-12.47,.05-24.95,.06-37.42,0-5.58,1.71-8.27,5.28-8.38,3.7-.11,5.51,2.67,5.51,8.45,0,13.33,0,26.66,0,39.99,.38,.19,.75,.38,1.13,.56,.51-.88,1.42-1.75,1.46-2.65,.16-4.36,0-8.73,.1-13.09,.1-4.4,1.99-6.55,5.51-6.49,3.46,.06,5.25,2.3,5.27,6.69,.03,5.08,0,10.16,0,15.24,.48,.13,.95,.26,1.43,.38,.42-1.13,1.18-2.26,1.19-3.39,.1-8.85,.05-17.71,.06-26.57,0-1.12-.01-2.25,.1-3.36,.32-3.23,2.25-4.97,5.38-5.15,2.93-.16,5.26,2.29,5.28,5.6,.08,9.73,0,19.46,.09,29.19,.01,1.15,.72,2.29,1.11,3.44,.49-1.2,1.35-2.38,1.41-3.6,.19-3.73,0-7.48,.11-11.22,.12-3.87,2.35-6.35,5.45-6.32,3.15,.03,5.29,2.53,5.33,6.38,.05,4.73,.01,9.47,.01,14.47,1.31,.21,2.5,.37,3.68,.58,3.02,.55,4.64,2.41,4.52,5.45-.13,3.04-1.94,4.75-4.95,5.09-.99,.11-1.99,.04-2.99,.04-28.19,0-56.38,0-84.57,0-6.55,0-8-1.39-8-7.78-.02-21.95,0-43.9-.02-65.86,0-3.03,.34-5.86,3.7-6.99,3.84-1.29,7.03,1.49,7.04,6.16,.03,18.34,.01,36.67,.01,55.01,0,2.73,0,5.45,0,8.18,.47,.3,.93,.6,1.4,.89Z\"/>\n                    <path class=\"cls-1\" d=\"M237.71,319.8c10.33,0,20.67-.02,31,0,4.52,.01,6.98,1.95,7.02,5.41,.04,3.5-2.41,5.52-6.91,5.53-20.67,.03-41.34,.03-62,0-4.48,0-6.92-2.08-6.84-5.61,.07-3.32,2.51-5.32,6.73-5.33,10.33-.04,20.67-.01,31-.01Z\"/>\n                    <path class=\"cls-1\" d=\"M237.83,339.2c10.48,0,20.95-.01,31.43,0,4.14,0,6.33,1.77,6.46,5.08,.13,3.48-2.11,5.56-6.39,5.57-20.95,.04-41.91,.04-62.86,0-4.33,0-6.58-2.03-6.49-5.49,.09-3.36,2.42-5.16,6.79-5.16,10.35-.01,20.7,0,31.06,0Z\"/>\n                    <path class=\"cls-1\" d=\"M237.98,369.11c-10.48,0-20.96,.02-31.43,0-4.25,0-6.61-2-6.56-5.42,.05-3.31,2.2-5.3,6.33-5.31,21.08-.06,42.16-.06,63.24,0,4.06,.01,6.21,2.12,6.16,5.46-.05,3.35-2.26,5.25-6.31,5.26-10.48,.03-20.96,.01-31.43,.01Z\"/>\n                    <path class=\"cls-1\" d=\"M243.74,242.85c-.83,1.87-1.28,3.16-1.95,4.33-9.23,16.06-18.5,32.1-27.75,48.15-1.4,2.42-3.31,4.6-6.19,3.57-1.79-.64-3.66-2.58-4.31-4.36-.49-1.36,.58-3.56,1.46-5.1,9-15.76,18.09-31.47,27.18-47.18,.62-1.07,1.23-2.58,2.19-2.91,1.84-.64,4.17-1.25,5.84-.63,1.52,.56,2.43,2.76,3.53,4.14Z\"/>\n                    <path class=\"cls-1\" d=\"M191.9,268.47c2.91,3.11,5.67,5.97,8.33,8.92,2.57,2.86,2.66,6.14,.35,8.28-2.33,2.17-5.52,1.86-8.24-.95-3.81-3.94-7.58-7.93-11.29-11.96-2.81-3.06-2.8-5.46,.02-8.52,3.71-4.03,7.47-8.02,11.29-11.96,2.66-2.74,5.97-3.02,8.25-.86,2.3,2.17,2.21,5.46-.38,8.3-2.67,2.93-5.45,5.75-8.33,8.76Z\"/>\n                    <path class=\"cls-1\" d=\"M254.51,268.5c-2.84-3.02-5.62-5.88-8.29-8.84-2.67-2.97-2.75-6-.36-8.25,2.3-2.16,5.55-1.87,8.24,.91,3.82,3.94,7.59,7.93,11.3,11.97,2.65,2.88,2.75,5.46,.19,8.28-3.86,4.24-7.82,8.4-11.84,12.49-2.53,2.58-5.74,2.69-7.97,.53-2.26-2.19-2.21-5.2,.27-7.96,2.74-3.06,5.58-6.03,8.46-9.12Z\"/>\n                    <path class=\"cls-1\" d=\"M190.56,325.45c-.1,3.04-2.85,5.44-6.04,5.28-3.25-.16-5.68-2.75-5.46-5.83,.2-2.9,2.75-5.13,5.83-5.09,3.22,.04,5.78,2.58,5.67,5.64Z\"/>\n                    <path class=\"cls-1\" d=\"M185.04,339.2c3.37,.09,5.69,2.48,5.49,5.64-.18,2.97-2.56,5.03-5.79,5.01-3.36-.03-5.78-2.36-5.7-5.48,.09-3.09,2.61-5.26,5.99-5.16Z\"/>\n                    <path class=\"cls-1\" d=\"M190.55,363.73c0,3.16-2.41,5.4-5.81,5.37-3.31-.03-5.78-2.41-5.69-5.5,.09-2.97,2.45-5.16,5.63-5.21,3.33-.06,5.86,2.25,5.87,5.34Z\"/>\n                    <path class=\"cls-2\" d=\"M466.21,185.12c-1.56,3.3-2.9,6.1-4.22,8.92-2.89,6.15,.25,13.59,6.71,15.92,9.95,3.59,9.82,3.59,9.82,14.31,0,4.04-1.05,6.7-5.41,7.33-1.2,.17-2.33,.85-3.5,1.26-7.91,2.82-10.72,9.73-7.07,17.39q4.08,8.57-2.85,15.18c-.63,.6-1.32,1.15-1.92,1.78-2.01,2.13-4.11,2.92-6.78,.97-1.18-.87-2.67-1.33-4.01-1.97-8.17-3.9-14.89-1.12-17.89,7.42-.04,.12-.06,.24-.1,.36-2.96,8.42-3,8.45-12.09,8.1-7.14-.28-7.31-.22-9.44-6.99-1.45-4.61-3.32-8.2-8.46-9.86-3.59-1.16-6.4-.8-9.58,.76-8.61,4.23-8.64,4.16-15.13-2.68-4.66-4.91-4.79-4.98-1.57-11.26,2.19-4.27,3.44-8.12,1.03-12.99-1.76-3.55-4.12-5.21-7.61-6.36-8.87-2.92-8.83-3.02-8.51-12.39,.24-6.95,.19-7.09,7.06-9.29,4.46-1.43,7.86-3.35,9.63-8.27,1.41-3.91,.69-6.89-.95-10.25-3.99-8.18-3.93-8.21,2.7-14.5,5.11-4.85,5.2-5.03,11.65-1.65,4.46,2.33,8.44,3.24,13.33,.71,3.32-1.72,4.67-4.07,5.76-7.22,3.14-9.04,3.19-9.02,12.75-8.81,6.6,.15,6.73,.11,8.77,6.47,1.53,4.78,3.28,8.81,8.85,10.46,3.29,.97,5.89,.95,8.86-.53,9.21-4.57,9.26-4.52,16.34,3.05,1.41,1.5,2.64,3.17,3.85,4.64Zm-85.39,36.43c-.04,20.37,16.57,37.14,36.98,37.34,20.22,.2,37.29-16.65,37.38-36.91,.1-20.68-16.47-37.56-36.96-37.65-20.57-.09-37.36,16.62-37.4,37.23Z\"/>\n                    <path class=\"cls-2\" d=\"M457.46,414.9c0,3.65,.15,7.01-.04,10.35-.29,5.13-4.1,9.02-9.26,9.67-1.11,.14-2.24,.09-3.36,.09-104.89,0-209.79,0-314.68,0-6.72,0-10.84-2.51-12.18-7.64-.43-1.65-.33-3.45-.37-5.19-.06-2.35-.01-4.69-.01-7.29H457.46Z\"/>\n                    <path class=\"cls-1\" d=\"M380.82,221.54c.04-20.61,16.84-37.32,37.4-37.23,20.49,.09,37.05,16.97,36.96,37.65-.09,20.26-17.16,37.11-37.38,36.91-20.41-.2-37.02-16.97-36.98-37.34Zm37.09,26.38c14.62,.02,26.4-11.67,26.46-26.27,.06-14.62-11.61-26.32-26.29-26.37-14.63-.04-26.48,11.66-26.52,26.2-.04,14.52,11.81,26.41,26.34,26.43Z\"/>\n                    <path class=\"cls-2\" d=\"M417.91,247.93c-14.53-.02-26.38-11.91-26.34-26.43,.04-14.54,11.89-26.25,26.52-26.2,14.68,.04,26.35,11.75,26.29,26.37-.06,14.6-11.84,26.29-26.46,26.27Z\"/>\n                  </g>\n                </svg>',NULL,NULL),
(2,NULL,'Computer Network and Systems Engineer','network-systems-engineer','Keep computers and networks connected, fast, and secure.','You set up servers, fix network issues, and protect systems.',160000,320000,1,2,NULL,NULL,'computerNetworkAndSystemsEngineer.png',NULL,'<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n                <svg id=\"Layer_1\" data-name=\"Layer 1\" xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 595.28 595.28\">\n                  <defs>\n                    <style>\n                      .cls-1 {\n                        fill: #fff;\n                      }\n                \n                      .cls-2 {\n                        fill: #32499c;\n                      }\n                    </style>\n                  </defs>\n                  <rect class=\"cls-2\" y=\"0\" width=\"595.28\" height=\"595.28\"/>\n                  <g>\n                    <path class=\"cls-2\" d=\"M105.64,489.64V105.64H489.64V489.64H105.64Zm168.23-17.68h-11.6v11.58h71.46v-11.74h-11.8c0-2.26,0-4.11,0-5.96,0-1.94,0-3.89,0-6.01,4.39,0,8.24,.03,12.1,0,8.16-.08,14.95-5.18,17.12-13.04,.55-2,.68-4.17,.7-6.27,.07-9.44,.03-18.88,.03-28.36h23.98c0,9.97-.03,19.69,0,29.41,.04,10.49,7.7,18.18,18.14,18.25,3.83,.03,7.66,0,11.55,0v12.18h-11.51v11.51h71.41v-11.77h-11.48v-11.92c4.15,0,8.01,.04,11.87,0,9.96-.12,17.72-7.88,17.76-17.88,.06-15.97,.05-31.95,0-47.92-.03-10.25-7.76-17.97-17.97-18.03-8.73-.05-17.46-.01-26.2-.01-1.19,0-2.37,0-3.84,0v-36.02h-35.82c0-7.76,.12-15.1-.07-22.44-.07-2.61,1.01-3.31,3.3-3.78,52.07-10.69,87.41-61.36,79.69-114.15-7.97-54.47-57.62-92.99-112.44-86.42-36.92,4.42-63.58,24.23-80.39,57.3-2.24,4.4-3.83,9.14-5.78,13.87-.69-.38-1.34-.71-1.97-1.09-43.41-26.44-97.68-3.22-108.39,46.41-.48,2.23-1.55,2.97-3.69,3.36-17.81,3.28-31.93,18.81-33.65,36.84-1.78,18.65,8.94,36.67,26.29,43.07,5.14,1.9,10.86,2.52,16.37,3.01,5.63,.5,11.34,.11,16.92,.11v24.09h-35.92v35.85c-10.02,0-19.62-.02-29.22,0-10.92,.03-18.47,7.64-18.49,18.65-.02,15.47-.02,30.95,0,46.42,.01,11.23,7.53,18.73,18.76,18.77,3.68,.01,7.37,0,10.98,0v12.09h-11.47v11.65h71.25v-11.85h-11.45v-11.89c1.59,0,2.95-.1,4.3,.02,18.28,1.61,26.89-6.56,25.49-25.63-.54-7.29-.09-14.64-.09-22.08h23.65c.14,.46,.28,.69,.28,.92,.03,9.48,.02,18.97,.06,28.45,.05,10.68,7.7,18.27,18.45,18.32,3.71,.02,7.42,0,11.3,0v12.14Z\"/>\n                    <path class=\"cls-1\" d=\"M273.87,471.96v-12.14c-3.88,0-7.59,.02-11.3,0-10.75-.06-18.4-7.64-18.45-18.32-.04-9.48-.04-18.97-.06-28.45,0-.23-.13-.46-.28-.92h-23.65c0,7.43-.45,14.79,.09,22.08,1.41,19.08-7.21,27.24-25.49,25.63-1.34-.12-2.71-.02-4.3-.02v11.89h11.45v11.85h-71.25v-11.65h11.47v-12.09c-3.62,0-7.3,.01-10.98,0-11.22-.04-18.74-7.54-18.76-18.77-.02-15.47-.02-30.95,0-46.42,.02-11.01,7.57-18.62,18.49-18.65,9.6-.03,19.2,0,29.22,0v-35.85h35.92v-24.09c-5.58,0-11.29,.39-16.92-.11-5.52-.49-11.23-1.11-16.37-3.01-17.35-6.4-28.07-24.42-26.29-43.07,1.72-18.03,15.84-33.57,33.65-36.84,2.14-.39,3.21-1.13,3.69-3.36,10.71-49.63,64.98-72.85,108.39-46.41,.63,.38,1.28,.71,1.97,1.09,1.95-4.73,3.54-9.47,5.78-13.87,16.81-33.07,43.47-52.88,80.39-57.3,54.82-6.57,104.47,31.95,112.44,86.42,7.72,52.79-27.62,103.46-79.69,114.15-2.3,.47-3.37,1.17-3.3,3.78,.19,7.34,.07,14.69,.07,22.44h35.82v36.02c1.46,0,2.65,0,3.84,0,8.73,0,17.46-.04,26.2,.01,10.21,.06,17.94,7.78,17.97,18.03,.05,15.97,.06,31.95,0,47.92-.04,10-7.81,17.76-17.76,17.88-3.86,.05-7.72,0-11.87,0v11.92h11.48v11.77h-71.41v-11.51h11.51v-12.18c-3.89,0-7.72,.02-11.55,0-10.44-.08-18.1-7.76-18.14-18.25-.04-9.72,0-19.44,0-29.41h-23.98c0,9.48,.04,18.92-.03,28.36-.02,2.09-.15,4.26-.7,6.27-2.17,7.86-8.96,12.96-17.12,13.04-3.85,.04-7.71,0-12.1,0,0,2.13,0,4.07,0,6.01s0,3.7,0,5.96h11.8v11.74h-71.46v-11.58h11.6Zm30.4-223.41c.79-37.18-26.15-62.16-56.34-64.14-13.6-.89-26.24,2.46-37.5,10.2-17.38,11.95-25.42,29.06-26.41,49.86-1.59-.09-2.7-.14-3.81-.21-21.23-1.33-37.07,19.29-30.29,39.42,4.18,12.42,15.62,20.36,29.62,20.38,34.92,.04,69.84,.01,104.76,.01,12.6,0,25.2,.18,37.79-.06,17.54-.33,31.36-15.41,29.71-32.08-1.82-18.35-17.86-30.52-35.84-27.01-3.86,.75-7.56,2.32-11.69,3.62Zm83.59,67.35c-14.62,.8-28.29-1.36-41.54-6.26-.68-.25-1.77-.11-2.39,.28-8.75,5.42-18.38,6.59-28.4,6.14-3.8-.17-7.62-.03-11.37-.03v59.94c10.14,0,20.09-.06,30.04,.02,9.76,.07,17.51,7.84,17.67,17.59,.03,2.06,0,4.13,0,6.17h23.99c0-2.02-.01-3.85,0-5.69,.09-10.26,7.75-18.01,17.94-18.08,8.23-.05,16.47-.01,24.7-.01,1.69,0,3.38,0,4.96,0v-24.15h-35.6v-35.92Zm-179.74,36.2h-35.6v23.87c9.41,0,18.54,.42,27.61-.1,12.2-.7,21.09,9.13,20.01,19.89-.13,1.3-.02,2.63-.02,3.89h23.98c0-1.91,0-3.52,0-5.14,.05-10.95,7.62-18.49,18.61-18.53,3.87-.01,7.73,0,11.6,0,5.82,0,11.63,0,17.42,0v-59.63h-83.62v35.76Zm.05,71.62c0-9.92,.06-19.4-.03-28.88-.04-4.54-2.43-6.89-7.02-6.89-23.2-.05-46.41-.04-69.61,0-4.94,0-7.17,2.38-7.2,7.49-.04,8.61-.02,17.22,0,25.83,0,.82,.19,1.65,.29,2.46h83.56Zm131.75,0c0-9.62,.03-18.96-.01-28.3-.03-5.25-2.29-7.47-7.57-7.49-9.23-.04-18.46-.01-27.69-.01-13.72,0-27.44-.02-41.17,.01-4.46,.01-7.23,1.97-7.31,5.78-.2,9.94-.07,19.89-.07,30h83.83Zm131.75,0c0-9.63,.03-18.96-.01-28.3-.03-5.24-2.29-7.47-7.58-7.49-9.23-.04-18.46-.01-27.69-.01-13.72,0-27.44-.02-41.17,.01-4.46,.01-7.23,1.97-7.31,5.79-.2,9.94-.07,19.89-.07,30h83.83Zm-52.4-251.48c-24.74,0-48.53-.02-72.32,.07-.8,0-2.14,.95-2.32,1.68-2.67,11.12-4.21,22.4-4.39,33.98h83.87c-1.64-12.11-3.24-23.87-4.84-35.73Zm5.03,48.2h-84.16c.4,4.89,.63,9.49,1.24,14.05,.18,1.32,1.2,2.93,2.32,3.65,6.2,4.01,11.25,9.07,14.78,15.54,.95,1.74,1.9,2.52,3.98,2.5,17.82-.09,35.64-.09,53.47,0,2.21,.01,3.09-.76,3.4-2.87,1.59-10.81,3.26-21.61,4.97-32.88Zm-9.43-60.33c-4.3-11.59-9.43-22.3-18.96-30.19-8.43-6.99-17.8-7.46-26.46-1.23-10.8,7.77-16.08,19.25-20.69,31.42h66.1Zm-60.32,140.62c9.2,1.19,17.39,2.42,25.62,3.25,5.14,.52,9.86-1.21,14.01-4.25,10.73-7.88,16.07-19.28,20.65-31.32h-51.24c1.3,11.67-1.6,22-9.04,32.33Zm81.66-80.4c-1.52,12.16-2.98,23.86-4.48,35.8,9.11,0,18.44,.06,27.78-.09,.89-.01,2.17-1.13,2.57-2.04,2.03-4.67,4.27-9.32,5.61-14.2,1.72-6.26,2.66-12.75,4-19.47h-35.48Zm-.02-12.44h34.95c-.72-12.18-3.85-23.36-9.22-33.91-.4-.79-1.61-1.66-2.46-1.67-9.34-.12-18.67-.07-27.73-.07,1.49,11.97,2.96,23.69,4.45,35.65Zm-104.29-35.65c-9.03,0-18.36-.06-27.69,.09-.9,.01-2.23,1.09-2.6,1.99-2.26,5.51-4.43,11.07-6.32,16.72-.35,1.06,.4,2.81,1.15,3.87,2.75,3.84,5.69,7.55,8.63,11.25,.64,.8,1.56,1.94,2.37,1.96,6.8,.16,13.61,.09,19.97,.09,1.53-12.28,2.99-23.99,4.49-35.96ZM124.44,436.06c-.05,.91-.11,1.63-.12,2.35-.13,7.63,1.67,9.46,9.37,9.46,7.24,0,14.47,0,21.71,0,14.97,0,29.94,.02,44.91,0,5.71,0,7.84-2.2,7.88-7.96,0-1.22,0-2.43,0-3.84H124.44Zm131.63-.06c0,1.98-.06,3.59,.01,5.2,.19,4.14,2.44,6.61,6.54,6.63,23.58,.07,47.15,.07,70.73,0,4.11-.01,6.37-2.47,6.57-6.6,.08-1.7,.01-3.4,.01-5.23h-83.86Zm215.62,.12h-83.67c-.75,10.11,.76,11.75,10.49,11.75,13.35,0,26.7,0,40.04,0,8.48,0,16.97,.03,25.45,0,5.47-.02,7.63-2.25,7.69-7.77,.01-1.24,0-2.47,0-3.97Zm-122.49-305.51c-15.05,5.84-28.14,15.55-39.06,29.67,8.7,0,16.51,.03,24.32-.06,.62,0,1.52-.72,1.8-1.34,4.41-9.52,8.74-19.07,12.94-28.28Zm103.96,29.68c-8.31-12.53-30.38-28.68-38.47-29.25,3.98,8.71,8.15,17.95,12.45,27.13,.42,.89,1.59,2.01,2.43,2.03,7.67,.16,15.34,.09,23.59,.09Zm.17,107.97h-24.66c-5,10.18-9.79,19.93-14.52,29.56,15.34-5.88,28.36-15.62,39.18-29.56Zm-35.39,203.33h23.51v-11.56h-23.51v11.56Zm-263.47-11.57v11.59h23.49v-11.59h-23.49Zm155.45,.05h-23.64v11.49h23.64v-11.49Zm18.02-239.57h-15.82c1.11,4.22,2.12,8.1,3.09,11.8h13.59c-.29-3.99-.57-7.8-.87-11.8Z\"/>\n                    <path class=\"cls-2\" d=\"M304.27,248.56c4.12-1.3,7.83-2.86,11.69-3.62,17.99-3.52,34.02,8.66,35.84,27.01,1.65,16.67-12.17,31.75-29.71,32.08-12.59,.24-25.19,.06-37.79,.06-34.92,0-69.84,.03-104.76-.01-14-.02-25.44-7.96-29.62-20.38-6.78-20.13,9.06-40.76,30.29-39.42,1.11,.07,2.22,.12,3.81,.21,.99-20.8,9.03-37.92,26.41-49.86,11.26-7.74,23.9-11.1,37.5-10.2,30.18,1.98,57.13,26.97,56.34,64.14Zm-102.03,43.51c10.03-.02,17.93-8.02,17.89-18.12-.04-9.86-7.96-17.76-17.83-17.8-10.09-.03-18.06,7.87-18.07,17.92,0,10.07,7.94,18.01,18.01,17.99Zm65.8-17.87c.02-10.09-7.89-18.04-17.95-18.04-9.91,0-17.87,7.85-17.95,17.68-.08,10.14,7.76,18.19,17.76,18.24,10.1,.05,18.11-7.84,18.14-17.87Zm47.91-.06c0-10.07-7.93-18-18.01-17.99-9.88,.01-17.83,7.89-17.89,17.73-.06,10.12,7.81,18.15,17.82,18.18,10.08,.04,18.07-7.88,18.08-17.93Zm-26.16-43.61c-4.31-19.14-27.44-36.3-45.48-33.92v11.45c16.94,1.31,28.39,9.83,34.38,25.86,3.88-1.19,7.5-2.3,11.09-3.4Z\"/>\n                    <path class=\"cls-2\" d=\"M387.86,315.91v35.92h35.6v24.15c-1.58,0-3.27,0-4.96,0-8.23,0-16.47-.04-24.7,.01-10.19,.06-17.85,7.81-17.94,18.08-.02,1.84,0,3.68,0,5.69h-23.99c0-2.04,.03-4.11,0-6.17-.15-9.75-7.9-17.52-17.67-17.59-9.95-.07-19.9-.02-30.04-.02v-59.94c3.75,0,7.56-.14,11.37,.03,10.02,.45,19.65-.72,28.4-6.14,.63-.39,1.71-.53,2.39-.28,13.25,4.89,26.92,7.06,41.54,6.26Z\"/>\n                    <path class=\"cls-2\" d=\"M208.13,352.11v-35.76h83.62v59.63c-5.79,0-11.61,0-17.42,0-3.87,0-7.73-.01-11.6,0-10.99,.04-18.56,7.58-18.61,18.53,0,1.62,0,3.23,0,5.14h-23.98c0-1.25-.11-2.58,.02-3.89,1.08-10.76-7.81-20.59-20.01-19.89-9.07,.52-18.2,.1-27.61,.1v-23.87h35.6Z\"/>\n                    <path class=\"cls-2\" d=\"M208.18,423.73H124.62c-.1-.82-.29-1.64-.29-2.46-.02-8.61-.05-17.22,0-25.83,.03-5.11,2.25-7.48,7.2-7.49,23.2-.04,46.41-.04,69.61,0,4.59,0,6.98,2.36,7.02,6.89,.08,9.48,.03,18.96,.03,28.88Z\"/>\n                    <path class=\"cls-2\" d=\"M339.93,423.73h-83.83c0-10.11-.13-20.06,.07-30,.08-3.81,2.85-5.77,7.31-5.78,13.72-.03,27.44-.01,41.17-.01,9.23,0,18.46-.03,27.69,.01,5.29,.02,7.55,2.25,7.57,7.49,.05,9.34,.01,18.67,.01,28.3Z\"/>\n                    <path class=\"cls-2\" d=\"M471.68,423.73h-83.83c0-10.11-.13-20.06,.07-30,.08-3.81,2.85-5.78,7.31-5.79,13.72-.03,27.44-.01,41.17-.01,9.23,0,18.46-.03,27.69,.01,5.29,.02,7.55,2.25,7.58,7.49,.05,9.34,.01,18.67,.01,28.3Z\"/>\n                    <path class=\"cls-2\" d=\"M419.29,172.25c1.61,11.86,3.2,23.63,4.84,35.73h-83.87c.18-11.58,1.72-22.85,4.39-33.98,.17-.73,1.52-1.68,2.32-1.68,23.79-.09,47.58-.07,72.32-.07Z\"/>\n                    <path class=\"cls-2\" d=\"M424.32,220.46c-1.71,11.27-3.38,22.06-4.97,32.88-.31,2.11-1.19,2.88-3.4,2.87-17.82-.09-35.64-.09-53.47,0-2.08,.01-3.03-.76-3.98-2.5-3.53-6.48-8.58-11.54-14.78-15.54-1.12-.72-2.14-2.33-2.32-3.65-.62-4.55-.84-9.16-1.24-14.05h84.16Z\"/>\n                    <path class=\"cls-2\" d=\"M414.88,160.12h-66.1c4.61-12.17,9.89-23.65,20.69-31.42,8.66-6.23,18.03-5.76,26.46,1.23,9.52,7.9,14.65,18.61,18.96,30.19Z\"/>\n                    <path class=\"cls-2\" d=\"M354.56,300.74c7.44-10.33,10.34-20.66,9.04-32.33h51.24c-4.57,12.04-9.92,23.44-20.65,31.32-4.15,3.04-8.87,4.77-14.01,4.25-8.23-.83-16.41-2.06-25.62-3.25Z\"/>\n                    <path class=\"cls-2\" d=\"M436.23,220.35h35.48c-1.34,6.73-2.28,13.21-4,19.47-1.34,4.88-3.58,9.53-5.61,14.2-.4,.91-1.68,2.03-2.57,2.04-9.33,.15-18.67,.09-27.78,.09,1.49-11.95,2.96-23.65,4.48-35.8Z\"/>\n                    <path class=\"cls-2\" d=\"M436.2,207.91c-1.49-11.97-2.96-23.68-4.45-35.65,9.05,0,18.39-.04,27.73,.07,.84,.01,2.05,.88,2.46,1.67,5.37,10.55,8.5,21.73,9.22,33.91h-34.95Z\"/>\n                    <path class=\"cls-2\" d=\"M331.91,172.25c-1.49,11.97-2.96,23.68-4.49,35.96-6.36,0-13.16,.07-19.97-.09-.81-.02-1.74-1.16-2.37-1.96-2.94-3.7-5.88-7.41-8.63-11.25-.76-1.06-1.51-2.81-1.15-3.87,1.89-5.65,4.06-11.21,6.32-16.72,.37-.9,1.7-1.97,2.6-1.99,9.33-.15,18.67-.09,27.69-.09Z\"/>\n                    <path class=\"cls-2\" d=\"M124.44,436.06h83.74c0,1.41,0,2.62,0,3.84-.04,5.76-2.16,7.95-7.88,7.96-14.97,.02-29.94,0-44.91,0-7.24,0-14.47,0-21.71,0-7.7,0-9.51-1.82-9.37-9.46,.01-.72,.08-1.44,.12-2.35Z\"/>\n                    <path class=\"cls-2\" d=\"M256.07,436h83.86c0,1.83,.07,3.53-.01,5.23-.2,4.14-2.46,6.59-6.57,6.6-23.58,.07-47.15,.07-70.73,0-4.1-.01-6.35-2.49-6.54-6.63-.07-1.61-.01-3.22-.01-5.2Z\"/>\n                    <path class=\"cls-2\" d=\"M471.69,436.12c0,1.49,.01,2.73,0,3.97-.06,5.52-2.22,7.75-7.69,7.77-8.48,.04-16.97,0-25.45,0-13.35,0-26.7,0-40.04,0-9.73,0-11.23-1.64-10.49-11.75h83.67Z\"/>\n                    <path class=\"cls-2\" d=\"M349.2,130.61c-4.2,9.21-8.53,18.76-12.94,28.28-.28,.61-1.18,1.33-1.8,1.34-7.81,.09-15.62,.06-24.32,.06,10.92-14.12,24.01-23.83,39.06-29.67Z\"/>\n                    <path class=\"cls-2\" d=\"M453.16,160.29c-8.26,0-15.93,.06-23.59-.09-.84-.02-2.01-1.14-2.43-2.03-4.3-9.18-8.47-18.42-12.45-27.13,8.09,.57,30.16,16.71,38.47,29.25Z\"/>\n                    <path class=\"cls-2\" d=\"M453.33,268.26c-10.82,13.94-23.84,23.68-39.18,29.56,4.73-9.63,9.52-19.38,14.52-29.56h24.66Z\"/>\n                    <path class=\"cls-2\" d=\"M417.94,471.58v-11.56h23.51v11.56h-23.51Z\"/>\n                    <path class=\"cls-2\" d=\"M154.47,460.01h23.49v11.59h-23.49v-11.59Z\"/>\n                    <path class=\"cls-2\" d=\"M309.92,460.06v11.49h-23.64v-11.49h23.64Z\"/>\n                    <path class=\"cls-2\" d=\"M327.94,220.49c.29,4,.57,7.81,.87,11.8h-13.59c-.97-3.7-1.99-7.58-3.09-11.8h15.82Z\"/>\n                    <path class=\"cls-1\" d=\"M202.24,292.07c-10.07,.02-18.02-7.92-18.01-17.99,0-10.05,7.98-17.96,18.07-17.92,9.87,.03,17.78,7.94,17.83,17.8,.04,10.1-7.86,18.1-17.89,18.12Zm.11-23.92c-3.06-.11-6.02,2.67-6.13,5.78-.11,3.06,2.67,6.02,5.77,6.14,3.05,.11,6.02-2.69,6.13-5.78,.11-3.06-2.68-6.02-5.77-6.13Z\"/>\n                    <path class=\"cls-1\" d=\"M268.04,274.2c-.02,10.03-8.04,17.92-18.14,17.87-10-.05-17.84-8.1-17.76-18.24,.07-9.83,8.04-17.68,17.95-17.68,10.06,0,17.98,7.95,17.95,18.04Zm-12-.24c-.09-3.1-3.03-5.9-6.1-5.81-3.1,.09-5.9,3.03-5.81,6.1,.09,3.1,3.03,5.91,6.1,5.81,3.09-.09,5.9-3.04,5.81-6.11Z\"/>\n                    <path class=\"cls-1\" d=\"M315.95,274.14c0,10.04-8,17.96-18.08,17.93-10.01-.04-17.88-8.07-17.82-18.18,.06-9.84,8.01-17.72,17.89-17.73,10.08-.02,18.02,7.91,18.01,17.99Zm-12-.02c0-3.08-2.86-5.96-5.94-5.97-3.08,0-5.96,2.86-5.97,5.94,0,3.08,2.86,5.96,5.94,5.97,3.07,0,5.96-2.87,5.97-5.95Z\"/>\n                    <path class=\"cls-1\" d=\"M289.79,230.54c-3.59,1.1-7.21,2.21-11.09,3.4-5.99-16.03-17.44-24.55-34.38-25.86v-11.45c18.03-2.38,41.17,14.78,45.48,33.92Z\"/>\n                    <path class=\"cls-2\" d=\"M202.35,268.15c3.1,.11,5.88,3.07,5.77,6.13-.11,3.1-3.08,5.89-6.13,5.78-3.1-.11-5.88-3.07-5.77-6.14,.11-3.11,3.07-5.89,6.13-5.78Z\"/>\n                    <path class=\"cls-2\" d=\"M256.04,273.96c.09,3.06-2.71,6.01-5.81,6.11-3.06,.09-6-2.71-6.1-5.81-.09-3.07,2.71-6.01,5.81-6.1,3.07-.09,6,2.71,6.1,5.81Z\"/>\n                    <path class=\"cls-2\" d=\"M303.95,274.12c0,3.08-2.89,5.95-5.97,5.95-3.08,0-5.95-2.89-5.94-5.97,0-3.08,2.89-5.95,5.97-5.94,3.08,0,5.95,2.89,5.94,5.97Z\"/>\n                  </g>\n                </svg>',NULL,NULL),
(3,NULL,'ICT Systems Analyst','ict-systems-analyst','Bridge business needs and technology solutions.','You analyse problems and design systems that work for real users.',170000,340000,1,3,NULL,NULL,'systemsAnalyst.png',NULL,'<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n                <svg id=\"Layer_1\" data-name=\"Layer 1\" xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 595.28 595.28\">\n                  <defs>\n                    <style>\n                      .cls-1 {\n                        fill: #fff;\n                      }\n                \n                      .cls-2 {\n                        fill: #32499c;\n                      }\n                    </style>\n                  </defs>\n                  <rect class=\"cls-2\" y=\"0\" width=\"595.28\" height=\"595.28\"/>\n                  <g>\n                    <path class=\"cls-2\" d=\"M489.64,489.64c-127.98,0-255.97,0-384,0V105.64H489.64V489.64Zm-351.74-100.86c0,2.06,0,3.54,0,5.03,0,24.96-.01,49.91,0,74.87,0,9.79,5.22,14.96,15.02,14.96,40.43,0,80.85-.05,121.28,.07,5.13,.02,9.09-1.64,12.64-5.23,12.28-12.43,24.62-24.79,37.06-37.05,3.7-3.65,5.43-7.78,5.43-12.99-.07-55.4-.04-110.81-.05-166.21,0-10.3-5.04-15.37-15.42-15.37-53.53-.02-107.05-.02-160.58,0-10.37,0-15.37,5.07-15.38,15.41,0,24.83,0,49.66,0,74.5,0,1.45,0,2.91,0,4.67-6.66,0-12.87-.02-19.08,0-5.15,.03-7.22,2.1-7.23,7.27-.02,10.48,0,20.96,0,31.45,0,7.02,1.57,8.62,8.52,8.64,5.83,.02,11.67,0,17.8,0Zm212.57-151.7c0,8.66,.06,16.74-.03,24.82-.03,3.21,.51,6.06,3.73,7.48,3.45,1.52,5.9-.3,8.19-2.71,8.16-8.59,16.48-17.03,24.53-25.72,2.47-2.66,4.95-3.82,8.66-3.79,21.45,.18,42.9,.14,64.35,.07,13.55-.05,22.96-9.6,22.96-23.16,.02-26.19,.01-52.39,0-78.58,0-13.92-9.27-23.17-23.2-23.18-38.54-.01-77.08-.01-115.61,0-13.42,0-23.02,8.67-23.19,22.08-.34,26.81-.28,53.64-.03,80.45,.11,11.99,8.14,20.68,19.69,22.19,3.06,.4,6.21,.06,9.93,.06Zm2.13,174.06c.98,1.56,1.72,3.29,2.93,4.58,3.23,3.46,6.66,6.75,10.01,10.1,4.26,4.25,5.33,4.41,10.87,2.03,1.91-.82,4.46-2.53,5.8-1.89,5.6,2.64,13.17,2.91,14.53,11.31,.6,3.69,3.54,5.16,7.24,5.11,4.74-.06,9.48,0,14.22-.02,5.29-.01,6.63-.99,8.62-5.94,.82-2.05,1.39-5.27,2.86-5.8,5.8-2.09,11.29-7.42,18.23-2.38,3.18,2.31,6.34,1.11,8.99-1.69,3-3.17,6.16-6.19,9.24-9.28,4.75-4.76,4.86-5.59,2.18-11.78-.77-1.78-2.26-4.16-1.66-5.48,2.61-5.78,3.22-13.3,11.78-14.55,3.14-.46,4.55-3.14,4.47-6.46-.09-3.74-.02-7.48-.02-11.23q0-9.93-9.08-13.53c-1-.4-2.52-.85-2.75-1.6-1.84-6.06-7.09-11.72-1.88-18.67,2.05-2.73,.86-5.7-1.54-8.06-3.38-3.33-6.7-6.7-10.06-10.05-4.26-4.25-5.34-4.41-10.87-2.04-1.91,.82-4.48,2.58-5.79,1.94-5.53-2.69-13.22-2.7-14.51-11.25-.54-3.55-3.4-5.22-7.22-5.09-4.73,.17-9.48,.04-14.22,.04-5.67,0-6.69,.75-8.83,6.1-.77,1.94-1.29,5.03-2.65,5.51-5.83,2.04-11.33,7.41-18.27,2.39-3.22-2.33-6.31-1.15-8.97,1.66-3.17,3.35-6.51,6.54-9.77,9.81-4.02,4.04-4.25,5.39-2.01,10.57,.83,1.92,2.71,4.51,2.07,5.73-2.78,5.35-2.44,13.14-10.81,14.53-3.5,.58-5.67,3.03-5.69,6.86-.02,5.49-.04,10.98,0,16.46,.03,3.02,1.31,5.62,4.3,6.31,5.85,1.34,9.14,4.86,10.42,10.56,.11,.48,.32,.97,.61,1.36,1.74,2.31,1.27,4.54,.05,6.92-1.07,2.08-1.81,4.32-2.86,6.89Z\"/>\n                    <path class=\"cls-1\" d=\"M137.9,388.78c-6.13,0-11.96,.01-17.8,0-6.94-.02-8.51-1.62-8.52-8.64,0-10.48-.02-20.96,0-31.45,.01-5.17,2.07-7.24,7.23-7.27,6.21-.03,12.42,0,19.08,0,0-1.76,0-3.22,0-4.67,0-24.83,0-49.66,0-74.5,0-10.34,5.01-15.4,15.38-15.41,53.53-.02,107.05-.02,160.58,0,10.38,0,15.42,5.07,15.42,15.37,0,55.4-.02,110.81,.05,166.21,0,5.21-1.72,9.34-5.43,12.99-12.44,12.27-24.78,24.63-37.06,37.05-3.55,3.59-7.51,5.25-12.64,5.23-40.42-.12-80.85-.07-121.28-.07-9.8,0-15.02-5.17-15.02-14.96-.02-24.96,0-49.91,0-74.87,0-1.48,0-2.97,0-5.03Zm178.9-129.47H150.34v81.92h10.88c0-2.32-.17-4.44,.03-6.52,.84-8.51,9.43-12.57,16.18-7.38,12.85,9.89,25.54,19.98,38.15,30.18,5.49,4.44,5.42,11.34-.13,15.78-12.66,10.13-25.47,20.07-38.28,30.01-3.21,2.49-6.84,2.88-10.54,1-3.69-1.87-5.4-5.03-5.54-9.08-.07-1.95-.01-3.91-.01-5.93h-10.95c0,1.56,0,2.79,0,4.02,0,24.58,.09,49.17-.09,73.75-.03,3.92,1.2,4.7,4.89,4.69,37.93-.14,75.86-.08,113.79-.08h4.24c0-1.89,0-3.24,0-4.59,0-9.61-.08-19.22,.04-28.83,.09-7.21,3.78-10.72,10.96-10.74,9.48-.02,18.96,0,28.45,0h4.41v-168.21Zm-193.11,117.35c1.4,0,2.39,0,3.38,0,12.71,.04,25.41,.06,38.12,.11,6,.03,7.99,2.07,8.04,8.14,.02,1.77,0,3.55,0,6.16,11.37-8.91,21.91-17.17,32.82-25.73-10.91-8.62-21.44-16.94-32.63-25.78,0,2.36,0,3.72,0,5.08-.05,7.32-1.69,8.97-9.08,8.95-12.58-.03-25.16-.1-37.75-.13-.95,0-1.9,.13-2.91,.21v23Zm184.14,63.1h-22.36v22.28c7.47-7.44,14.77-14.71,22.36-22.28Z\"/>\n                    <path class=\"cls-1\" d=\"M350.47,237.08c-3.72,0-6.87,.34-9.93-.06-11.55-1.51-19.58-10.2-19.69-22.19-.26-26.82-.31-53.64,.03-80.45,.17-13.41,9.77-22.08,23.19-22.08,38.54,0,77.08-.01,115.61,0,13.94,0,23.19,9.26,23.2,23.18,.01,26.19,.02,52.39,0,78.58,0,13.57-9.41,23.12-22.96,23.16-21.45,.07-42.9,.11-64.35-.07-3.71-.03-6.2,1.13-8.66,3.79-8.05,8.69-16.37,17.13-24.53,25.72-2.29,2.41-4.74,4.23-8.19,2.71-3.22-1.42-3.77-4.27-3.73-7.48,.08-8.08,.03-16.16,.03-24.82Zm12.12,9.39c6.01-5.49,12.63-11.15,18.77-17.29,2.9-2.9,5.8-4.14,9.84-4.12,22.45,.14,44.89,.09,67.34,.05,8.3-.01,12.36-3.8,12.38-11.55,.04-25.94,.04-51.88,0-77.83-.01-7.29-4.11-11.46-11.32-11.47-38.41-.04-76.82-.04-115.23,0-7.4,0-11.32,3.94-11.33,11.31-.03,26.07-.03,52.13,0,78.2,0,7.3,3.64,11.03,10.94,11.32,3.36,.13,6.73,.02,10.1,.03,6.89,.02,8.48,1.65,8.5,8.67,.01,4.6,0,9.2,0,12.67Z\"/>\n                    <path class=\"cls-1\" d=\"M352.6,411.14c1.05-2.57,1.79-4.81,2.86-6.89,1.23-2.39,1.69-4.61-.05-6.92-.29-.39-.51-.88-.61-1.36-1.28-5.7-4.57-9.21-10.42-10.56-2.99-.69-4.28-3.28-4.3-6.31-.05-5.49-.03-10.98,0-16.46,.01-3.83,2.19-6.28,5.69-6.86,8.37-1.39,8.03-9.18,10.81-14.53,.64-1.23-1.24-3.82-2.07-5.73-2.24-5.18-2.01-6.53,2.01-10.57,3.26-3.27,6.6-6.46,9.77-9.81,2.65-2.81,5.75-3.99,8.97-1.66,6.94,5.03,12.44-.35,18.27-2.39,1.36-.48,1.87-3.57,2.65-5.51,2.13-5.35,3.16-6.09,8.83-6.1,4.74,0,9.48,.13,14.22-.04,3.83-.14,6.69,1.54,7.22,5.09,1.29,8.55,8.98,8.57,14.51,11.25,1.31,.64,3.87-1.12,5.79-1.94,5.53-2.38,6.61-2.21,10.87,2.04,3.36,3.35,6.68,6.72,10.06,10.05,2.4,2.36,3.58,5.33,1.54,8.06-5.22,6.95,.04,12.61,1.88,18.67,.23,.75,1.75,1.21,2.75,1.6q9.07,3.61,9.08,13.53c0,3.74-.07,7.49,.02,11.23,.08,3.31-1.33,6-4.47,6.46-8.56,1.25-9.17,8.76-11.78,14.55-.59,1.31,.89,3.69,1.66,5.48,2.68,6.19,2.57,7.02-2.18,11.78-3.08,3.09-6.24,6.11-9.24,9.28-2.65,2.8-5.81,3.99-8.99,1.69-6.94-5.04-12.44,.29-18.23,2.38-1.46,.53-2.04,3.75-2.86,5.8-1.99,4.95-3.33,5.93-8.62,5.94-4.74,.01-9.48-.04-14.22,.02-3.7,.04-6.63-1.42-7.24-5.11-1.37-8.4-8.94-8.68-14.53-11.31-1.35-.63-3.89,1.07-5.8,1.89-5.53,2.38-6.61,2.22-10.87-2.03-3.35-3.35-6.78-6.63-10.01-10.1-1.21-1.29-1.95-3.02-2.93-4.58Zm118.21-44.85c-1.16-.5-2.26-1.16-3.44-1.45-4.59-1.15-7.15-3.89-8.15-8.62-.63-2.99-1.83-6.06-3.53-8.58-2.8-4.17-2.98-8.17-.28-12.14,1.99-2.92,.39-4.46-1.53-6.22-2.01-1.83-3.47-4.67-7.02-2.24-4,2.75-7.99,2.44-12.13-.33-2.42-1.63-5.37-2.77-8.24-3.38-4.98-1.05-8.05-3.77-9.03-8.67-.85-4.26-4.07-2.92-6.72-3.2-2.69-.28-4.49,.31-5.13,3.32-1,4.7-3.88,7.42-8.75,8.48-3.1,.68-6.2,2.03-8.91,3.7-3.8,2.35-7.35,2.78-11.14,.35-2.52-1.61-4.54-1.59-6.66,.98-1.97,2.39-4.78,4.05-2.19,7.8,2.51,3.64,2.12,7.29-.3,11.13-1.76,2.79-3,6.05-3.83,9.26-1.09,4.28-3.19,7.23-7.63,8.15-3.06,.64-4.17,2.34-3.97,5.55,.19,3.17-.24,6.2,4.04,6.99,4.27,.79,6.41,3.65,7.49,7.81,.84,3.21,2.07,6.46,3.78,9.28,2.38,3.92,3.07,7.66,.38,11.47-2.68,3.79,.4,5.4,2.3,7.76,1.97,2.45,3.92,2.63,6.37,1.03,3.9-2.55,7.56-2.11,11.48,.32,2.71,1.67,5.82,2.91,8.92,3.68,4.42,1.1,7.6,3.3,8.37,7.88,.73,4.32,3.75,3.65,6.73,3.85,3.06,.21,4.98-.61,5.64-3.8,.94-4.55,3.88-6.84,8.37-7.87,2.99-.69,6.03-1.86,8.59-3.52,4.13-2.68,8.04-3.15,12.13-.37,3.93,2.66,5.33-1.04,7.64-2.76,2.29-1.71,2.22-3.51,.89-5.69-2.51-4.12-2.31-7.96,.35-12.18,1.95-3.09,2.52-7.02,4.22-10.31,1.11-2.15,2.75-4.56,4.8-5.6,6.22-3.17,6.35-2.94,6.22-9.9-.01-.62-.08-1.24-.12-1.94Z\"/>\n                    <path class=\"cls-2\" d=\"M316.8,259.31v168.21h-4.41c-9.48,0-18.96-.02-28.45,0-7.18,.02-10.87,3.53-10.96,10.74-.12,9.61-.03,19.22-.04,28.83,0,1.35,0,2.71,0,4.59h-4.24c-37.93,0-75.86-.05-113.79,.08-3.68,.01-4.91-.77-4.89-4.69,.18-24.58,.09-49.16,.09-73.75,0-1.23,0-2.47,0-4.02h10.95c0,2.02-.06,3.98,.01,5.93,.14,4.05,1.85,7.2,5.54,9.08,3.7,1.88,7.34,1.49,10.54-1,12.81-9.94,25.62-19.88,38.28-30.01,5.55-4.44,5.61-11.34,.13-15.78-12.6-10.2-25.3-20.29-38.15-30.18-6.75-5.19-15.35-1.14-16.18,7.38-.2,2.08-.03,4.19-.03,6.52h-10.88v-81.92h166.46Zm-83.19,42.71c9.61,0,19.21,0,28.82,0,7.11,0,14.22,.08,21.33-.1,3.64-.09,5.94-2.61,5.97-5.89,.03-3.24-2.3-5.73-5.82-6.14-.99-.11-1.99-.06-2.99-.06-31.56,0-63.13-.01-94.69,.03-1.71,0-3.54,.1-5.12,.68-2.78,1.03-3.98,3.34-3.58,6.27,.38,2.75,2.04,4.51,4.82,4.97,1.34,.22,2.73,.22,4.1,.22,15.72,.01,31.44,0,47.16,0Zm12.67,34.74c11.48,0,22.95,0,34.43,0,6.08,0,8.93-1.89,9.02-5.99,.1-4.29-2.75-6.26-9.11-6.27-22.95,0-45.9,0-68.85,.01-1.49,0-3.01,.05-4.45,.36-2.74,.6-4.29,2.42-4.49,5.24-.21,2.95,1.02,5.15,3.89,6.07,1.39,.44,2.93,.55,4.4,.55,11.72,.04,23.45,.02,35.17,.02Zm-.14,69.1c11.97,0,23.95,.05,35.92-.05,1.79-.02,3.82-.33,5.29-1.24,2.35-1.44,2.98-4.01,2.07-6.61-1.1-3.11-3.59-4.15-6.79-4.15-24.2,.04-48.39,.01-72.59,.03-4.7,0-7.3,2.25-7.26,6.12,.04,3.75,2.5,5.86,7.07,5.87,12.1,.04,24.2,.01,36.3,.01Zm-31.37,34.78c2.12,0,4.24,0,6.36,0,8.23,0,16.47,.22,24.68-.18,2.09-.1,4.82-1.77,5.89-3.54,.86-1.43,.39-4.73-.79-6.05-1.33-1.5-4.1-2.37-6.25-2.39-19.82-.17-39.65-.11-59.47-.08-1.34,0-2.78,.15-4.01,.64-2.57,1.01-3.87,3.04-3.69,5.87,.18,2.82,1.71,4.65,4.4,5.34,1.31,.33,2.71,.37,4.07,.38,9.6,.03,19.2,.02,28.8,.02Zm43.89-69.34c7.98,0,15.97,.03,23.95,0,4.46-.02,7.05-2.22,7.11-5.92,.06-3.73-2.47-6.06-6.9-6.07-16.09-.04-32.19-.04-48.28,0-4.48,.01-6.96,2.28-6.91,6.05,.05,3.71,2.62,5.92,7.07,5.94,7.98,.04,15.97,.01,23.95,.01Z\"/>\n                    <path class=\"cls-2\" d=\"M123.7,376.66v-23c1.02-.08,1.96-.21,2.91-.21,12.58,.03,25.16,.1,37.75,.13,7.39,.02,9.03-1.63,9.08-8.95,0-1.36,0-2.72,0-5.08,11.19,8.84,21.72,17.17,32.63,25.78-10.92,8.56-21.46,16.82-32.82,25.73,0-2.61,.01-4.38,0-6.16-.05-6.06-2.05-8.11-8.04-8.14-12.71-.06-25.41-.08-38.12-.11-.99,0-1.98,0-3.38,0Z\"/>\n                    <path class=\"cls-2\" d=\"M307.84,439.76c-7.59,7.57-14.89,14.84-22.36,22.28v-22.28h22.36Z\"/>\n                    <path class=\"cls-2\" d=\"M362.59,246.47c0-3.48,0-8.08,0-12.67-.02-7.02-1.62-8.65-8.5-8.67-3.37-.01-6.74,.1-10.1-.03-7.31-.29-10.94-4.03-10.94-11.32-.03-26.07-.03-52.13,0-78.2,0-7.37,3.93-11.3,11.33-11.31,38.41-.03,76.82-.04,115.23,0,7.21,0,11.31,4.18,11.32,11.47,.04,25.94,.04,51.88,0,77.83-.01,7.75-4.08,11.53-12.38,11.55-22.45,.04-44.89,.08-67.34-.05-4.05-.02-6.95,1.22-9.84,4.12-6.14,6.14-12.76,11.81-18.77,17.29Zm26-86.31c.49,0,.98,0,1.48,0,0,6.84-.1,13.69,.03,20.53,.13,6.83,4.85,11.69,11.32,11.95,6.52,.27,12.01-4.46,12.37-11.38,.71-13.67,1.22-27.36,1.48-41.05,.15-7.74-5.45-12.27-14.2-12.17-7.54,.09-12.45,4.93-12.47,12.34-.02,6.59,0,13.18,0,19.78Zm12.85,60.75c7.6,.16,13.74-5.53,14-12.97,.25-7.35-5.73-13.74-13.08-13.98-7.46-.24-13.71,5.64-13.89,13.07-.18,7.67,5.47,13.72,12.97,13.88Z\"/>\n                    <path class=\"cls-2\" d=\"M470.81,366.29c.05,.7,.11,1.32,.12,1.94,.12,6.96,0,6.73-6.22,9.9-2.04,1.04-3.69,3.45-4.8,5.6-1.69,3.29-2.27,7.22-4.22,10.31-2.66,4.22-2.86,8.06-.35,12.18,1.33,2.18,1.4,3.98-.89,5.69-2.31,1.72-3.71,5.42-7.64,2.76-4.09-2.77-8-2.31-12.13,.37-2.56,1.66-5.6,2.83-8.59,3.52-4.49,1.04-7.44,3.32-8.37,7.87-.66,3.2-2.58,4.01-5.64,3.8-2.98-.2-6,.48-6.73-3.85-.77-4.58-3.95-6.77-8.37-7.88-3.1-.77-6.21-2.01-8.92-3.68-3.92-2.42-7.58-2.86-11.48-.32-2.44,1.6-4.39,1.41-6.37-1.03-1.9-2.36-4.98-3.97-2.3-7.76,2.69-3.81,2-7.55-.38-11.47-1.72-2.83-2.95-6.07-3.78-9.28-1.08-4.16-3.22-7.02-7.49-7.81-4.28-.79-3.84-3.81-4.04-6.99-.2-3.21,.91-4.91,3.97-5.55,4.45-.93,6.54-3.88,7.63-8.15,.82-3.22,2.06-6.47,3.83-9.26,2.42-3.84,2.81-7.49,.3-11.13-2.58-3.75,.22-5.4,2.19-7.8,2.12-2.57,4.14-2.59,6.66-.98,3.79,2.43,7.34,1.99,11.14-.35,2.71-1.67,5.81-3.02,8.91-3.7,4.87-1.06,7.75-3.78,8.75-8.48,.64-3.01,2.44-3.61,5.13-3.32,2.65,.28,5.87-1.06,6.72,3.2,.98,4.9,4.05,7.62,9.03,8.67,2.87,.61,5.81,1.75,8.24,3.38,4.14,2.78,8.13,3.08,12.13,.33,3.54-2.43,5.01,.41,7.02,2.24,1.92,1.75,3.52,3.29,1.53,6.22-2.7,3.98-2.52,7.97,.28,12.14,1.7,2.52,2.9,5.59,3.53,8.58,.99,4.73,3.56,7.47,8.15,8.62,1.18,.3,2.28,.95,3.44,1.45Zm-22.38,4.68c.03-20.33-16.5-36.97-36.77-37.01-20.27-.04-36.94,16.51-37.07,36.8-.13,20.08,16.66,36.97,36.85,37.08,20.14,.11,36.95-16.65,36.98-36.88Z\"/>\n                    <path class=\"cls-1\" d=\"M233.61,302.02c-15.72,0-31.44,0-47.16,0-1.37,0-2.76,0-4.1-.22-2.78-.46-4.44-2.22-4.82-4.97-.4-2.93,.8-5.24,3.58-6.27,1.58-.59,3.4-.68,5.12-.68,31.56-.04,63.13-.03,94.69-.03,1,0,2.01-.06,2.99,.06,3.52,.41,5.85,2.9,5.82,6.14-.03,3.28-2.33,5.79-5.97,5.89-7.11,.18-14.22,.09-21.33,.1-9.61,0-19.21,0-28.82,0Z\"/>\n                    <path class=\"cls-1\" d=\"M246.28,336.76c-11.72,0-23.45,.02-35.17-.02-1.47,0-3.02-.11-4.4-.55-2.87-.92-4.09-3.12-3.89-6.07,.2-2.82,1.75-4.64,4.49-5.24,1.44-.31,2.97-.36,4.45-.36,22.95-.02,45.9-.02,68.85-.01,6.36,0,9.21,1.98,9.11,6.27-.09,4.1-2.93,5.99-9.02,5.99-11.48,0-22.95,0-34.43,0Z\"/>\n                    <path class=\"cls-1\" d=\"M246.14,405.86c-12.1,0-24.2,.02-36.3-.01-4.57-.01-7.03-2.13-7.07-5.87-.04-3.87,2.56-6.12,7.26-6.12,24.2-.02,48.39,.01,72.59-.03,3.2,0,5.69,1.04,6.79,4.15,.92,2.6,.28,5.16-2.07,6.61-1.47,.91-3.5,1.22-5.29,1.24-11.97,.1-23.95,.05-35.92,.05Z\"/>\n                    <path class=\"cls-1\" d=\"M214.77,440.65c-9.6,0-19.2,.01-28.8-.02-1.36,0-2.77-.05-4.07-.38-2.7-.68-4.22-2.52-4.4-5.34-.18-2.82,1.12-4.85,3.69-5.87,1.23-.49,2.67-.63,4.01-.64,19.82-.04,39.65-.1,59.47,.08,2.15,.02,4.92,.89,6.25,2.39,1.17,1.32,1.65,4.62,.79,6.05-1.07,1.77-3.8,3.44-5.89,3.54-8.21,.4-16.45,.18-24.68,.18-2.12,0-4.24,0-6.36,0Z\"/>\n                    <path class=\"cls-1\" d=\"M258.66,371.3c-7.98,0-15.97,.03-23.95-.01-4.45-.02-7.02-2.23-7.07-5.94-.05-3.77,2.43-6.04,6.91-6.05,16.09-.04,32.19-.04,48.28,0,4.43,.01,6.96,2.34,6.9,6.07-.06,3.69-2.65,5.9-7.11,5.92-7.98,.04-15.97,0-23.95,0Z\"/>\n                    <path class=\"cls-1\" d=\"M388.59,160.15c0-6.59-.02-13.18,0-19.78,.03-7.41,4.93-12.25,12.47-12.34,8.75-.1,14.35,4.43,14.2,12.17-.26,13.69-.77,27.37-1.48,41.05-.36,6.91-5.85,11.65-12.37,11.38-6.47-.27-11.19-5.13-11.32-11.95-.13-6.84-.03-13.68-.03-20.53-.49,0-.98,0-1.48,0Zm13.75,5.92v-25.78c-1.77,.7-2.14,13.42,0,25.78Z\"/>\n                    <path class=\"cls-1\" d=\"M401.44,220.9c-7.5-.16-13.16-6.21-12.97-13.88,.18-7.43,6.43-13.31,13.89-13.07,7.35,.24,13.34,6.64,13.08,13.98-.26,7.44-6.4,13.13-14,12.97Z\"/>\n                    <path class=\"cls-1\" d=\"M448.43,370.97c-.03,20.23-16.84,36.99-36.98,36.88-20.2-.11-36.98-17.01-36.85-37.08,.13-20.29,16.8-36.84,37.07-36.8,20.26,.04,36.8,16.68,36.77,37.01Zm-37.02,24.58c13.65,.07,24.81-10.83,25.01-24.45,.2-13.55-11.26-25.1-24.89-25.08-13.57,.01-24.61,11.12-24.63,24.78-.02,13.81,10.74,24.67,24.52,24.75Z\"/>\n                    <path class=\"cls-2\" d=\"M402.34,166.08c-2.14-12.36-1.77-25.08,0-25.78v25.78Z\"/>\n                    <path class=\"cls-2\" d=\"M411.4,395.55c-13.78-.07-24.54-10.94-24.52-24.75,.02-13.67,11.06-24.77,24.63-24.78,13.63-.01,25.09,11.53,24.89,25.08-.2,13.61-11.36,24.52-25.01,24.45Z\"/>\n                  </g>\n                </svg>',NULL,NULL),
(4,NULL,'Management Consultant (Business Analyst)','management-consultant-business-analyst','Help organisations improve how they use technology and data.','You study processes and recommend smarter digital solutions.',150000,300000,0,99,NULL,NULL,'businessAnalyst.png',NULL,'<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n                <svg id=\"Layer_1\" data-name=\"Layer 1\" xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 595.28 595.28\">\n                  <defs>\n                    <style>\n                      .cls-1 {\n                        fill: #fff;\n                      }\n                \n                      .cls-2 {\n                        fill: #32499c;\n                      }\n                    </style>\n                  </defs>\n                  <rect class=\"cls-2\" y=\"0\" width=\"595.28\" height=\"595.28\"/>\n                  <g>\n                    <path class=\"cls-2\" d=\"M105.64,105.64c128,0,256,0,384,0,0,128,0,256,0,384-128,0-256,0-384,0,0-128,0-256,0-384Zm294.89,232.61c2.08,0,3.57,0,5.06,0,21.7,0,43.41,.03,65.11-.02,8.23-.02,12.18-4.01,12.18-12.16,0-59.25-.02-118.5,.05-177.75,0-4.04-1.29-7.17-4.15-9.96-7.31-7.15-14.57-14.37-21.69-21.7-2.99-3.08-6.33-4.34-10.64-4.33-42.54,.1-85.07,.19-127.61-.05-7.99-.05-12.97,4.09-12.95,12.98,.16,66.61,.08,133.22,.09,199.83,0,9.43,3.73,13.16,13.12,13.16,21.58,.01,43.16,0,64.74,0h4.65c0,5.4-.07,10.24,.03,15.08,.05,2.34,.08,4.21-2.83,5.18-1.33,.45-2.4,2.43-3.08,3.94-2.12,4.7-6.6,6.71-11.28,4.62-3.26-1.45-6-1.08-8.48,1.52-2.07,2.16-4.14,4.33-6.36,6.34-3.1,2.81-3.77,5.81-1.92,9.7,.68,1.42,.44,3.49,.09,5.16-.62,2.94-2.27,4.98-5.5,5.79-1.38,.34-3.13,1.75-3.5,3.03-.78,2.7-2.48,2.6-4.56,2.6-25.32-.03-50.64-.02-75.97-.03-1.12,0-2.37,.18-3.33-.25-7.12-3.18-14.18-6.49-21.18-9.72,30.34-20.76,30.94-59.83,9.95-82-21.28-22.47-56.2-22.78-77.82-.72-21.39,21.82-21.59,61.77,9.7,83.03-.77,.33-1.42,.66-2.1,.89-19.51,6.4-35.58,17.73-48.22,33.86-11.24,14.34-17.86,30.68-20.35,48.7-.8,5.81,1.43,8.68,6.74,8.68,61.87,.02,123.74,.02,185.61,0,5.16,0,7.38-2.69,6.74-7.91-2.83-23.24-12.78-42.98-29.25-59.53-.79-.79-1.56-1.6-2.87-2.96,21.32,0,41.64,.03,61.97-.03,2.35,0,4.15-.01,5.13,2.83,.46,1.33,2.45,2.38,3.96,3.06,4.63,2.08,6.57,6.56,4.47,11.31-1.46,3.29-.93,5.99,1.67,8.44,2.36,2.22,4.65,4.52,6.89,6.87,2.48,2.6,5.16,2.99,8.45,1.52,4.75-2.13,9.31-.18,11.24,4.76,1.31,3.36,3.54,4.91,7.14,4.73,2.74-.13,5.49-.02,8.23-.03,5.9,0,6.58-.46,8.89-5.95,1.13-2.7,6.51-5.67,8.87-4.29,5.57,3.25,9.37,1.06,12.91-3.22,1.27-1.53,2.76-2.89,4.22-4.24,2.71-2.52,3.28-5.28,1.7-8.74-2.15-4.71-.17-9.1,4.82-11.16,3.09-1.28,4.82-3.31,4.68-6.83-.13-3.36-.11-6.74,0-10.1,.11-3.46-1.42-5.58-4.61-6.85-5.14-2.06-6.95-6.4-4.76-11.5,1.36-3.16,.92-5.76-1.53-8.14-2.6-2.52-5.1-5.13-7.7-7.65-1.98-1.91-4.24-2.3-6.88-1.3-6.24,2.37-9.51,.89-12.56-5.05-.78-1.51-2.55-2.5-3.81-3.78-.61-.62-1.54-1.36-1.56-2.06-.13-5.71-.07-11.42-.07-17.57Z\"/>\n                    <path class=\"cls-1\" d=\"M400.53,338.25c0,6.16-.06,11.87,.07,17.57,.02,.7,.95,1.44,1.56,2.06,1.26,1.28,3.04,2.27,3.81,3.78,3.05,5.94,6.32,7.43,12.56,5.05,2.64-1,4.9-.62,6.88,1.3,2.6,2.51,5.1,5.13,7.7,7.65,2.45,2.37,2.89,4.98,1.53,8.14-2.19,5.1-.37,9.44,4.76,11.5,3.18,1.27,4.72,3.4,4.61,6.85-.11,3.36-.13,6.74,0,10.1,.14,3.52-1.59,5.55-4.68,6.83-4.99,2.06-6.97,6.45-4.82,11.16,1.58,3.46,1.01,6.22-1.7,8.74-1.46,1.36-2.95,2.71-4.22,4.24-3.54,4.28-7.35,6.47-12.91,3.22-2.35-1.37-7.73,1.59-8.87,4.29-2.3,5.49-2.99,5.94-8.89,5.95-2.74,0-5.49-.11-8.23,.03-3.61,.18-5.83-1.37-7.14-4.73-1.93-4.94-6.48-6.89-11.24-4.76-3.29,1.47-5.97,1.09-8.45-1.52-2.24-2.35-4.53-4.65-6.89-6.87-2.6-2.45-3.13-5.14-1.67-8.44,2.1-4.75,.16-9.22-4.47-11.31-1.52-.68-3.51-1.73-3.96-3.06-.98-2.85-2.78-2.84-5.13-2.83-20.33,.06-40.65,.03-61.97,.03,1.31,1.36,2.08,2.17,2.87,2.96,16.46,16.54,26.42,36.28,29.25,59.53,.63,5.22-1.58,7.9-6.74,7.91-61.87,.02-123.74,.02-185.61,0-5.31,0-7.55-2.87-6.74-8.68,2.49-18.02,9.11-34.36,20.35-48.7,12.64-16.13,28.71-27.46,48.22-33.86,.68-.22,1.33-.56,2.1-.89-31.29-21.26-31.09-61.21-9.7-83.03,21.62-22.06,56.54-21.75,77.82,.72,20.99,22.17,20.4,61.24-9.95,82,7,3.23,14.06,6.54,21.18,9.72,.96,.43,2.21,.25,3.33,.25,25.32,.01,50.64,0,75.97,.03,2.07,0,3.78,.1,4.56-2.6,.37-1.27,2.12-2.68,3.5-3.03,3.23-.81,4.88-2.85,5.5-5.79,.35-1.67,.59-3.74-.09-5.16-1.86-3.88-1.19-6.89,1.92-9.7,2.22-2,4.29-4.17,6.36-6.34,2.48-2.6,5.23-2.97,8.48-1.52,4.68,2.09,9.15,.08,11.28-4.62,.68-1.51,1.75-3.5,3.08-3.94,2.91-.97,2.87-2.84,2.83-5.18-.1-4.84-.03-9.68-.03-15.08h-4.65c-21.58,0-43.16,0-64.74,0-9.39,0-13.12-3.73-13.12-13.16,0-66.61,.07-133.22-.09-199.83-.02-8.88,4.96-13.02,12.95-12.98,42.53,.25,85.07,.16,127.61,.05,4.31-.01,7.65,1.25,10.64,4.33,7.13,7.34,14.38,14.55,21.69,21.7,2.85,2.79,4.15,5.92,4.15,9.96-.07,59.25-.05,118.5-.05,177.75,0,8.14-3.95,12.14-12.18,12.16-21.7,.04-43.41,.01-65.11,.02-1.49,0-2.98,0-5.06,0Zm-82.18-213.78v201.25h152.3V151.19c-5.65,0-11.01,.02-16.36,0-7.08-.03-10.19-3.16-10.21-10.3-.02-5.44,0-10.87,0-16.42h-125.72Zm-106.88,262.9c22.96-.08,41.67-18.81,41.57-41.62-.1-22.8-19.08-41.69-41.78-41.55-23.02,.14-41.43,18.71-41.4,41.74,.03,23.05,18.57,41.5,41.6,41.43Zm86.7,84.14c-6.05-28.26-21.59-48.95-47.05-62.61-.78,1.3-1.43,2.33-2.03,3.4-4.4,7.81-8.65,15.72-13.26,23.4-1.48,2.47-3.91,4.37-6.63,7.31,.67,3.29,1.33,7.99,2.63,12.5,1.38,4.81,.81,8.76-3.13,12.09-1.18,.99-2.04,2.36-3.36,3.92h72.84Zm-104.58-28.7c-2.63-2.66-4.96-4.31-6.33-6.54-3.78-6.15-7.14-12.55-10.69-18.84-1.56-2.77-3.17-5.51-4.72-8.19-22.27,8.82-46.98,41.97-46.66,62.15h72.32c-1.37-1.52-2.26-2.75-3.38-3.71-3.74-3.21-4.62-6.97-3.25-11.73,1.33-4.64,1.99-9.48,2.72-13.12Zm175.12-64.08c-.52,2.06-1.54,3.73-1.09,4.78,1.41,3.35,.96,6.22-.82,9.22-1,1.69-1.71,3.61-2.23,5.51-.84,3.1-2.37,5.38-5.56,6.48-.81,.28-1.87,1.49-1.82,2.19,.08,.95,.93,2.33,1.78,2.64,3.16,1.15,4.73,3.37,5.58,6.47,.56,2.02,1.3,4.06,2.37,5.85,1.74,2.92,2.11,5.72,.66,8.87-.34,.75-.12,2.23,.44,2.79,.58,.58,2.14,.93,2.81,.56,3.29-1.84,6.13-1.04,9.13,.73,1.8,1.06,3.83,1.86,5.86,2.36,3.05,.76,5.04,2.39,6.17,5.36,.34,.91,1.59,2.02,2.43,2.03,.84,0,2.1-1.09,2.46-1.99,1.17-2.92,3.1-4.61,6.16-5.4,2.15-.55,4.29-1.4,6.2-2.53,2.92-1.73,5.66-2.28,8.8-.58,.7,.38,2.23,.09,2.83-.47,.58-.55,.91-2.11,.55-2.78-1.78-3.28-1.13-6.14,.7-9.13,1.03-1.67,1.84-3.59,2.27-5.5,.75-3.36,2.48-5.56,5.78-6.7,.79-.27,1.69-1.5,1.71-2.32,.02-.78-.87-2.05-1.64-2.31-3.43-1.2-5.15-3.54-5.95-7.02-.46-2.02-1.46-3.98-2.51-5.8-1.54-2.68-2.02-5.22-.57-8.13,.42-.83,.24-2.52-.36-3.14-.58-.6-2.24-.75-3.12-.38-2.9,1.22-5.49,1.01-8.19-.59-1.7-1.01-3.56-1.9-5.46-2.37-3.51-.86-6.18-2.38-7.35-6.08-.23-.73-1.59-1.43-2.49-1.5-.67-.05-1.83,.79-2.06,1.47-1.21,3.62-3.82,5.22-7.36,6.09-5.06,1.24-9.47,6.57-16.14,1.3Zm-157.36,89.87c2.33-2.54,4.25-4.83,6.39-6.9,1.76-1.71,2.34-3.39,1.77-5.91-2.15-9.56-4.01-19.19-6.07-28.77-.26-1.21-1.08-2.3-2.17-4.53-1.04,2.45-1.88,3.8-2.19,5.26-2.06,9.58-4.05,19.18-5.92,28.8-.23,1.17,.04,2.82,.75,3.72,2.22,2.81,4.75,5.38,7.44,8.34Zm28.53-64.69c-2.15-.15-4.22-.96-5.24-.25-4.97,3.45-9.65,7.3-14.57,11.11,2.87,3.36,5.41,6.34,8.27,9.68,3.88-6.9,7.5-13.36,11.54-20.54Zm-56.62,.64c3.62,6.48,7.26,13.02,11.15,19.98,2.83-3.37,5.43-6.47,8.23-9.81-4.41-3.41-8.63-6.46-12.59-9.83-2.11-1.8-3.99-2.27-6.79-.34Zm20.19-4.7c3.06,2.45,5.44,4.34,7.93,6.34,2.55-2.05,4.86-3.89,7.91-6.34h-15.84ZM456.18,133.63c.1,2.12,.17,3.65,.25,5.17h5.03c-1.76-1.73-3.26-3.19-5.28-5.17Z\"/>\n                    <path class=\"cls-2\" d=\"M318.35,124.46h125.72c0,5.55-.01,10.98,0,16.42,.02,7.14,3.13,10.28,10.21,10.3,5.36,.02,10.72,0,16.36,0v174.52h-152.3V124.46Zm27.38,71.2c-.08,26.83,21.71,48.83,48.52,49.01,26.52,.17,48.84-21.81,48.96-48.21,.12-27.37-21.66-49.52-48.72-49.55-26.74-.02-48.68,21.92-48.76,48.75Zm45.83,113.72c18.58,0,37.16,0,55.73,0,1.37,0,3.04,.4,4.04-.23,1.84-1.16,4.23-2.74,4.62-4.54,.4-1.8-.92-4.49-2.32-6-1.02-1.1-3.43-1.24-5.21-1.24-37.65-.06-75.31-.05-112.96-.05-1,0-2.01-.07-2.99,.1-3.15,.53-5.49,3.32-5.15,6.34,.36,3.23,2.16,5.24,5.52,5.54,1.24,.11,2.49,.09,3.74,.09,18.33,0,36.66,0,54.99,0Zm-14.57-34.04c-9.6,0-19.21,0-28.81,0-4.99,0-9.98-.08-14.97,.07-3.42,.11-5.73,2.46-5.93,5.55-.2,3.17,2.15,5.93,5.56,6.4,1.23,.17,2.49,.09,3.74,.09,24.94,0,49.89,0,74.83,0,2.87,0,5.75,.13,8.6-.06,4.47-.3,7.23-4.17,5.77-8.08-1.16-3.12-3.73-4.01-6.89-4-13.97,.06-27.94,.02-41.91,.02Zm-11.47-10.12c10.46,0,20.93,.04,31.39-.04,1.56-.01,3.3-.2,4.65-.89,2.68-1.37,3.43-3.94,2.65-6.71-.95-3.39-3.6-4.44-6.92-4.43-20.8,.03-41.6,0-62.4,.02-4.82,0-7.73,2.44-7.61,6.25,.11,3.71,2.76,5.78,7.6,5.79,10.21,.03,20.43,0,30.64,0Z\"/>\n                    <path class=\"cls-2\" d=\"M211.47,387.36c-23.04,.08-41.57-18.38-41.6-41.43-.03-23.03,18.38-41.6,41.4-41.74,22.69-.14,41.68,18.74,41.78,41.55,.1,22.81-18.61,41.54-41.57,41.62Z\"/>\n                    <path class=\"cls-2\" d=\"M298.16,471.5h-72.84c1.32-1.56,2.18-2.92,3.36-3.92,3.95-3.33,4.51-7.28,3.13-12.09-1.29-4.51-1.96-9.21-2.63-12.5,2.72-2.94,5.15-4.84,6.63-7.31,4.61-7.69,8.86-15.59,13.26-23.4,.6-1.07,1.25-2.1,2.03-3.4,25.46,13.66,41.01,34.35,47.05,62.61Z\"/>\n                    <path class=\"cls-2\" d=\"M193.58,442.8c-.73,3.64-1.38,8.48-2.72,13.12-1.37,4.77-.49,8.52,3.25,11.73,1.12,.96,2,2.18,3.38,3.71H125.17c-.32-20.18,24.39-53.33,46.66-62.15,1.55,2.69,3.16,5.43,4.72,8.19,3.55,6.29,6.91,12.69,10.69,18.84,1.37,2.23,3.7,3.88,6.33,6.54Z\"/>\n                    <path class=\"cls-2\" d=\"M368.7,378.71c6.68,5.27,11.09-.06,16.14-1.3,3.54-.87,6.15-2.47,7.36-6.09,.23-.68,1.39-1.52,2.06-1.47,.89,.07,2.26,.77,2.49,1.5,1.17,3.7,3.85,5.22,7.35,6.08,1.9,.47,3.76,1.36,5.46,2.37,2.69,1.59,5.28,1.81,8.19,.59,.88-.37,2.53-.22,3.12,.38,.6,.62,.78,2.31,.36,3.14-1.46,2.91-.98,5.45,.57,8.13,1.05,1.82,2.04,3.78,2.51,5.8,.79,3.47,2.51,5.82,5.95,7.02,.77,.27,1.66,1.53,1.64,2.31-.02,.81-.93,2.04-1.71,2.32-3.3,1.14-5.03,3.34-5.78,6.7-.43,1.91-1.24,3.82-2.27,5.5-1.84,2.99-2.48,5.86-.7,9.13,.37,.68,.03,2.23-.55,2.78-.59,.56-2.13,.85-2.83,.47-3.14-1.7-5.88-1.15-8.8,.58-1.9,1.13-4.05,1.98-6.2,2.53-3.06,.78-4.99,2.48-6.16,5.4-.36,.9-1.62,2-2.46,1.99-.84,0-2.08-1.13-2.43-2.03-1.13-2.97-3.12-4.6-6.17-5.36-2.03-.51-4.06-1.3-5.86-2.36-2.99-1.77-5.84-2.57-9.13-.73-.67,.37-2.23,.02-2.81-.56-.56-.56-.78-2.04-.44-2.79,1.44-3.15,1.08-5.94-.66-8.87-1.07-1.79-1.81-3.83-2.37-5.85-.86-3.1-2.42-5.32-5.58-6.47-.85-.31-1.7-1.69-1.78-2.64-.06-.7,1.01-1.91,1.82-2.19,3.19-1.11,4.71-3.39,5.56-6.48,.52-1.9,1.23-3.82,2.23-5.51,1.78-3.01,2.24-5.87,.82-9.22-.44-1.05,.58-2.72,1.09-4.78Zm25.93,54.22c14.36-.09,25.81-11.74,25.62-26.06-.19-14.13-11.78-25.65-25.8-25.64-14.13,.01-25.98,11.89-25.93,26,.05,14.19,11.83,25.8,26.1,25.7Z\"/>\n                    <path class=\"cls-2\" d=\"M211.34,468.59c-2.69-2.96-5.22-5.52-7.44-8.34-.71-.9-.98-2.55-.75-3.72,1.87-9.62,3.86-19.22,5.92-28.8,.31-1.46,1.15-2.81,2.19-5.26,1.09,2.23,1.91,3.32,2.17,4.53,2.06,9.58,3.92,19.21,6.07,28.77,.57,2.52-.01,4.2-1.77,5.91-2.14,2.07-4.06,4.36-6.39,6.9Z\"/>\n                    <path class=\"cls-2\" d=\"M239.87,403.9c-4.04,7.19-7.66,13.64-11.54,20.54-2.85-3.34-5.4-6.32-8.27-9.68,4.92-3.81,9.6-7.66,14.57-11.11,1.02-.71,3.09,.1,5.24,.25Z\"/>\n                    <path class=\"cls-2\" d=\"M183.25,404.54c2.8-1.93,4.67-1.46,6.79,.34,3.96,3.37,8.18,6.42,12.59,9.83-2.8,3.34-5.4,6.44-8.23,9.81-3.88-6.96-7.53-13.5-11.15-19.98Z\"/>\n                    <path class=\"cls-2\" d=\"M203.44,399.84h15.84c-3.05,2.44-5.35,4.29-7.91,6.34-2.5-1.99-4.87-3.89-7.93-6.34Z\"/>\n                    <path class=\"cls-2\" d=\"M456.18,133.63c2.01,1.97,3.51,3.44,5.28,5.17h-5.03c-.07-1.52-.15-3.04-.25-5.17Z\"/>\n                    <path class=\"cls-1\" d=\"M345.73,195.67c.08-26.83,22.02-48.77,48.76-48.75,27.05,.02,48.83,22.18,48.72,49.55-.11,26.41-22.43,48.38-48.96,48.21-26.81-.18-48.6-22.18-48.52-49.01Zm48.43,36.7c20.21,.19,36.72-15.93,37.05-36.18,.33-20.13-16.28-36.92-36.63-37.03-19.86-.1-36.53,16.08-36.74,35.68-.23,20.91,15.67,37.34,36.32,37.53Z\"/>\n                    <path class=\"cls-1\" d=\"M391.55,309.38c-18.33,0-36.66,0-54.99,0-1.25,0-2.5,.02-3.74-.09-3.36-.3-5.16-2.31-5.52-5.54-.34-3.02,2-5.81,5.15-6.34,.97-.16,1.99-.1,2.99-.1,37.65,0,75.31-.02,112.96,.05,1.79,0,4.19,.14,5.21,1.24,1.41,1.51,2.72,4.2,2.32,6-.39,1.79-2.78,3.38-4.62,4.54-1,.63-2.67,.23-4.04,.23-18.58,0-37.16,0-55.73,0Z\"/>\n                    <path class=\"cls-1\" d=\"M376.98,275.34c13.97,0,27.94,.03,41.91-.02,3.17-.01,5.73,.88,6.89,4,1.46,3.91-1.3,7.78-5.77,8.08-2.86,.19-5.73,.06-8.6,.06-24.94,0-49.89,0-74.83,0-1.25,0-2.51,.08-3.74-.09-3.41-.47-5.76-3.23-5.56-6.4,.19-3.09,2.51-5.44,5.93-5.55,4.98-.16,9.98-.07,14.97-.07,9.6,0,19.21,0,28.81,0Z\"/>\n                    <path class=\"cls-1\" d=\"M365.51,265.22c-10.21,0-20.43,.02-30.64,0-4.84-.01-7.49-2.08-7.6-5.79-.12-3.81,2.79-6.25,7.61-6.25,20.8-.02,41.6,0,62.4-.02,3.32,0,5.97,1.04,6.92,4.43,.77,2.77,.02,5.34-2.65,6.71-1.35,.69-3.09,.88-4.65,.89-10.46,.07-20.93,.04-31.39,.04Z\"/>\n                    <path class=\"cls-1\" d=\"M394.63,432.94c-14.27,.09-26.05-11.51-26.1-25.7-.05-14.11,11.79-25.99,25.93-26,14.02-.01,25.61,11.51,25.8,25.64,.19,14.32-11.27,25.97-25.62,26.06Zm13.5-25.72c.01-7.71-6.02-13.76-13.71-13.73-7.73,.03-13.67,6.06-13.61,13.82,.06,7.55,6,13.5,13.51,13.54,7.72,.05,13.79-5.95,13.8-13.63Z\"/>\n                    <path class=\"cls-2\" d=\"M394.16,232.37c-20.65-.2-36.55-16.63-36.32-37.53,.21-19.6,16.88-35.79,36.74-35.68,20.35,.11,36.96,16.9,36.63,37.03-.33,20.25-16.84,36.38-37.05,36.18Zm19.95-25.46c-.01-7.08-3.85-12.52-11.15-15.15-3.61-1.3-7.51-1.79-11.1-3.13-1.42-.53-3.47-2.75-3.22-3.6,.46-1.53,2.23-3.24,3.82-3.74,4.04-1.27,6.4,.06,9.24,4.27,2.17,3.23,5.36,4.15,8.35,2.4,2.83-1.65,3.78-4.83,2.27-8.1-1.89-4.1-4.9-7.09-8.92-9.22-1.28-.68-2.39-2.14-3.03-3.49-1.22-2.62-2.97-4.46-5.88-4.43-3.04,.03-4.94,1.75-5.97,4.73-.44,1.27-1.66,2.57-2.86,3.21-7.26,3.82-10.76,10.43-9.12,17.81,1.86,8.38,8.35,11.14,15.69,12.93,2.64,.64,5.33,1.3,7.78,2.4,.97,.44,1.88,2.12,1.9,3.24,.01,.86-1.26,2.06-2.25,2.57-5.3,2.71-10.7,.81-13.34-4.52-1.59-3.21-4.61-4.55-7.73-3.42-2.98,1.08-4.45,4.2-3.47,7.68,1.59,5.67,5.4,9.33,10.62,11.83,1.2,.57,2.34,1.93,2.83,3.19,1.08,2.78,3.06,4.82,5.76,4.37,2.09-.35,4.68-2.13,5.56-3.98,.97-2.03,2.04-2.99,3.94-3.75,6.79-2.71,10.29-7.59,10.28-14.09Z\"/>\n                    <path class=\"cls-2\" d=\"M408.13,407.21c-.01,7.68-6.09,13.68-13.8,13.63-7.52-.05-13.45-5.99-13.51-13.54-.06-7.76,5.88-13.79,13.61-13.82,7.69-.03,13.72,6.02,13.71,13.73Z\"/>\n                    <path class=\"cls-1\" d=\"M414.12,206.91c.01,6.5-3.48,11.38-10.28,14.09-1.9,.76-2.97,1.72-3.94,3.75-.88,1.85-3.48,3.63-5.56,3.98-2.7,.45-4.68-1.59-5.76-4.37-.49-1.26-1.63-2.62-2.83-3.19-5.22-2.5-9.03-6.16-10.62-11.83-.97-3.48,.5-6.6,3.47-7.68,3.12-1.13,6.15,.21,7.73,3.42,2.63,5.33,8.04,7.23,13.34,4.52,.98-.5,2.26-1.7,2.25-2.57-.01-1.13-.92-2.8-1.9-3.24-2.46-1.11-5.14-1.76-7.78-2.4-7.33-1.79-13.83-4.55-15.69-12.93-1.64-7.38,1.86-13.99,9.12-17.81,1.21-.63,2.43-1.94,2.86-3.21,1.03-2.98,2.93-4.7,5.97-4.73,2.92-.03,4.66,1.81,5.88,4.43,.64,1.36,1.74,2.81,3.03,3.49,4.02,2.13,7.03,5.12,8.92,9.22,1.51,3.28,.56,6.45-2.27,8.1-2.99,1.74-6.18,.83-8.35-2.4-2.84-4.21-5.19-5.54-9.24-4.27-1.58,.5-3.36,2.21-3.82,3.74-.25,.84,1.8,3.06,3.22,3.6,3.58,1.35,7.49,1.84,11.1,3.13,7.3,2.63,11.14,8.06,11.15,15.15Z\"/>\n                  </g>\n                </svg>',NULL,NULL),
(5,NULL,'ICT Security Specialist','ict-security-specialist','Protect companies from hackers and cyber threats.','You monitor systems, test security, and stop attacks before they spread.',200000,400000,1,4,NULL,NULL,'securitySpecialist.png',NULL,'<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n                <svg id=\"Layer_1\" data-name=\"Layer 1\" xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 595.28 595.28\">\n                  <defs>\n                    <style>\n                      .cls-1 {\n                        fill: #fff;\n                      }\n                \n                      .cls-2 {\n                        fill: #32499c;\n                      }\n                    </style>\n                  </defs>\n                  <rect class=\"cls-2\" y=\"0\" width=\"595.28\" height=\"595.28\"/>\n                  <g>\n                    <path class=\"cls-2\" d=\"M105.64,489.64V105.64H489.64V489.64H105.64Zm134.34-52.22c-1.65,0-3.1-.02-4.56,0-10.84,.19-21.73-.13-32.52,.72-11.56,.92-20.86,9.87-21.97,20.59-.65,6.3-.38,12.71-.16,19.06,.13,3.83,2.72,5.82,6.83,5.82,73.13,.02,146.25,.02,219.38,0,4.57,0,6.87-2.26,6.99-6.88,.11-4.36,.03-8.73,.03-13.1,0-13.91-8.76-24.17-22.57-25.56-7.79-.78-15.69-.52-23.54-.66-4.33-.08-8.67-.01-13.12-.01v-27.39h4.76c24.08,0,48.17,.08,72.25-.08,4.31-.03,8.79-.48,12.88-1.75,13.45-4.16,21.29-15.89,21.29-31.25,.03-56.02,.01-112.03,0-168.05,0-1.37-.05-2.74-.12-4.11-.74-15.55-13.81-28.53-29.42-28.81-14.47-.26-28.95-.1-43.42-.13-1.3,0-2.6,0-4.39,0,1.66-3.77,3.02-6.95,4.47-10.1,1.46-3.18,1.17-5.97-1.41-8.52-6.83-6.75-13.62-13.55-20.39-20.37-2.42-2.44-5.1-2.85-8.18-1.46-3.97,1.79-7.9,3.72-11.98,5.21-1.52,.55-3.62,.48-5.15-.11-6.38-2.45-12.68-5.1-18.9-7.92-1.48-.67-3.01-2.06-3.68-3.51-1.89-4.05-3.35-8.3-4.98-12.48-1.12-2.86-3.11-4.33-6.28-4.32-9.86,.05-19.72,.05-29.57,0-3.16-.02-5.19,1.4-6.31,4.27-1.14,2.89-2.61,5.71-3.34,8.7-1.22,5-3.91,7.98-9.13,8.77-1.92,.29-3.75,1.3-5.59,2.05-4.32,1.77-8.65,5.05-12.92,4.98-4.35-.08-8.68-3.37-12.97-5.37-3.59-1.68-6.58-1.32-9.45,1.65-6.33,6.54-12.77,13-19.33,19.31-3.08,2.97-3.54,6.01-1.7,9.74,1.47,2.96,2.69,6.05,4.19,9.47-14.96,0-29.3-.09-43.64,.06-3.95,.04-8.05,.28-11.8,1.38-13.83,4.05-21.88,15.85-21.89,31.56-.03,46.53-.02,93.07,0,139.6,0,10.73,.03,21.46,.11,32.19,.04,5.79,2.01,11.01,5.28,15.7,6.78,9.7,16.38,13.71,27.98,13.69,24.46-.03,48.92,0,73.38,0,1.45,0,2.91,0,4.56,0v27.39Z\"/>\n                    <path class=\"cls-1\" d=\"M239.98,437.41v-27.39c-1.65,0-3.11,0-4.56,0-24.46,0-48.92-.02-73.38,0-11.6,.02-21.21-3.99-27.98-13.69-3.27-4.69-5.24-9.91-5.28-15.7-.08-10.73-.11-21.46-.11-32.19-.01-46.53-.02-93.07,0-139.6,0-15.71,8.06-27.51,21.89-31.56,3.75-1.1,7.85-1.34,11.8-1.38,14.34-.16,28.68-.06,43.64-.06-1.5-3.42-2.72-6.5-4.19-9.47-1.84-3.73-1.39-6.77,1.7-9.74,6.56-6.32,12.99-12.77,19.33-19.31,2.87-2.97,5.86-3.33,9.45-1.65,4.28,2,8.61,5.3,12.97,5.37,4.28,.07,8.6-3.21,12.92-4.98,1.84-.75,3.67-1.76,5.59-2.05,5.22-.79,7.92-3.77,9.13-8.77,.73-2.99,2.2-5.81,3.34-8.7,1.13-2.87,3.15-4.28,6.31-4.27,9.86,.06,19.72,.05,29.57,0,3.17-.02,5.16,1.45,6.28,4.32,1.63,4.17,3.09,8.43,4.98,12.48,.68,1.45,2.2,2.84,3.68,3.51,6.22,2.82,12.53,5.47,18.9,7.92,1.53,.59,3.62,.66,5.15,.11,4.09-1.48,8.01-3.41,11.98-5.21,3.08-1.39,5.75-.99,8.18,1.46,6.76,6.82,13.55,13.62,20.39,20.37,2.58,2.55,2.87,5.33,1.41,8.52-1.44,3.15-2.81,6.33-4.47,10.1,1.78,0,3.09,0,4.39,0,14.47,.03,28.95-.12,43.42,.13,15.61,.28,28.68,13.26,29.42,28.81,.07,1.37,.12,2.74,.12,4.11,0,56.02,.02,112.03,0,168.05,0,15.36-7.85,27.09-21.29,31.25-4.09,1.26-8.57,1.72-12.88,1.75-24.08,.16-48.17,.08-72.25,.08h-4.76v27.39c4.45,0,8.78-.06,13.12,.01,7.85,.14,15.75-.12,23.54,.66,13.8,1.38,22.56,11.65,22.57,25.56,0,4.37,.08,8.74-.03,13.1-.12,4.63-2.42,6.88-6.99,6.88-73.13,.02-146.25,.02-219.38,0-4.11,0-6.7-2-6.83-5.82-.21-6.35-.49-12.77,.16-19.06,1.11-10.72,10.41-19.67,21.97-20.59,10.79-.86,21.68-.54,32.52-.72,1.45-.03,2.91,0,4.56,0ZM308.37,124.25c-6.81,0-13.54-.09-20.26,.1-.95,.03-2.27,1.24-2.71,2.22-1.67,3.75-3.11,7.6-4.5,11.46-.96,2.69-2.77,4.05-5.45,5.09-8.44,3.26-16.69,7.02-25.13,10.26-2.1,.8-4.88,1.01-7,.35-4.02-1.24-7.73-3.41-11.68-4.93-.98-.38-2.77-.14-3.5,.54-4.37,4.09-8.61,8.33-12.71,12.69-.69,.73-.96,2.5-.59,3.47,1.51,3.95,3.68,7.67,4.92,11.68,.66,2.12,.51,4.9-.29,7-3.24,8.45-6.72,16.81-10.46,25.05-.98,2.15-2.88,4.32-4.93,5.44-3.57,1.95-7.66,2.93-11.37,4.68-1.1,.52-2.26,2.21-2.31,3.41-.24,5.73-.22,11.48,0,17.2,.04,1.1,1.15,2.68,2.17,3.15,3.84,1.75,8.02,2.82,11.73,4.78,1.96,1.04,3.76,3.15,4.68,5.21,3.71,8.25,6.91,16.74,10.59,25,1.17,2.63,1.45,4.87,.23,7.44-1.7,3.6-3.16,7.32-4.92,10.88-.94,1.9-.61,3.09,.9,4.52,4.07,3.86,8.07,7.81,11.9,11.91,1.5,1.61,2.74,1.6,4.53,.73,3.58-1.73,7.14-3.68,10.93-4.78,2.24-.65,5.12-.45,7.32,.38,8.35,3.15,16.49,6.84,24.82,10.05,2.78,1.07,4.7,2.49,5.68,5.36,1.3,3.76,2.95,7.4,4.25,11.16,.63,1.83,1.6,2.5,3.52,2.46,5.61-.11,11.23-.13,16.84,.01,2.07,.05,3.15-.57,3.83-2.56,1.29-3.76,2.97-7.39,4.26-11.15,.99-2.89,2.98-4.23,5.74-5.3,8.32-3.23,16.46-6.92,24.81-10.07,2.2-.83,5.09-.97,7.33-.3,3.9,1.16,7.49,3.34,11.33,4.78,1.04,.39,2.93,.06,3.73-.68,4.29-3.99,8.44-8.15,12.42-12.44,.74-.8,1.03-2.69,.64-3.75-1.43-3.84-3.17-7.57-4.92-11.28-1.22-2.59-.85-4.83,.31-7.44,3.65-8.15,7.09-16.39,10.28-24.72,1.07-2.8,2.46-4.72,5.3-5.72,3.75-1.32,7.42-2.89,11.16-4.24,1.7-.61,2.59-1.42,2.54-3.45-.15-5.73-.13-11.48-.01-17.21,.04-1.95-.65-2.87-2.48-3.5-3.88-1.34-7.84-2.61-11.44-4.52-1.97-1.05-3.84-3.1-4.76-5.14-3.77-8.36-7.28-16.84-10.59-25.4-.77-2-.99-4.65-.36-6.66,1.22-3.89,3.09-7.61,4.94-11.26,1.04-2.06,.62-3.33-.97-4.83-3.98-3.78-7.85-7.67-11.64-11.64-1.43-1.5-2.64-1.8-4.55-.85-3.56,1.77-7.31,3.17-10.89,4.9-2.75,1.32-5.07,.79-7.78-.43-8.03-3.61-16.15-7.04-24.38-10.15-2.82-1.06-4.73-2.39-5.76-5.22-1.66-4.55-3.5-9.04-5.32-13.71Zm-146.45,84.66v146.55H432.72V208.98h-22.07c3.16,1.6,5.72,3.47,5.7,7.46-.04,9.86-.02,19.71,0,29.57,0,3.11-1.45,5.19-4.33,6.31-2.67,1.03-5.28,2.3-8.03,3.02-5.23,1.38-8.89,3.98-9.52,9.8-.16,1.44-.94,2.82-1.53,4.2-1.95,4.54-5.54,9.09-5.47,13.59,.07,4.71,3.62,9.37,5.69,14.03,1.36,3.07,1.03,5.73-1.43,8.17-6.83,6.75-13.63,13.54-20.37,20.39-2.54,2.58-5.26,2.98-8.48,1.49-3.95-1.83-7.9-3.72-11.97-5.23-1.39-.52-3.33-.41-4.73,.13-6.49,2.5-12.92,5.17-19.27,8-1.38,.61-2.82,1.92-3.44,3.27-1.81,3.95-3.28,8.07-4.78,12.15-1.29,3.5-3.72,5.03-7.43,5-9.36-.08-18.72-.06-28.08,0-3.55,.02-5.9-1.48-7.15-4.84-1.51-4.08-2.97-8.2-4.81-12.14-.68-1.46-2.18-2.89-3.66-3.56-6.23-2.8-12.55-5.41-18.94-7.83-1.5-.57-3.56-.61-5.07-.06-4.08,1.49-8.02,3.4-11.99,5.19-3.08,1.39-5.72,1.01-8.16-1.46-6.75-6.84-13.53-13.64-20.39-20.37-2.61-2.56-2.94-5.29-1.49-8.48,1.8-3.97,3.7-7.9,5.2-11.98,.52-1.41,.43-3.37-.12-4.79-2.51-6.49-5.19-12.91-8.03-19.26-.62-1.38-1.96-2.8-3.32-3.43-3.95-1.81-8.06-3.29-12.15-4.78-3.36-1.23-4.9-3.49-4.86-7.09,.09-8.23,.13-16.47-.01-24.7-.09-4.97-.43-9.88,5.69-11.83h-22.01Zm228.97-21c.63,1.64,1.34,2.95,1.65,4.36,.8,3.69,2.89,4.68,6.64,4.58,11.22-.29,22.46-.12,33.69-.1,9.11,.01,12.2,3.05,12.21,12.07,.01,50.03,0,100.06,0,150.1,0,7.25-1.56,8.82-8.75,8.82-92.72,0-185.45,0-278.17,0-6.96,0-8.6-1.63-8.6-8.59,0-50.16-.01-100.31,0-150.47,0-8.78,3.16-11.91,11.96-11.93,11.86-.02,23.71,.04,35.57-.07,1.25-.01,3.08-.58,3.63-1.49,1.3-2.14,1.99-4.66,3.03-7.29-15.46,0-30.43-.26-45.39,.09-9.91,.23-17.59,8.73-17.59,18.82-.04,57.39-.04,114.79,0,172.18,0,8.54,5.45,15.67,13.7,17.94,2.36,.65,4.92,.77,7.38,.77,90.35,.04,180.71,.03,271.06,.03,.87,0,1.75-.01,2.62-.05,10.41-.38,18.33-8.37,18.34-18.82,.05-57.39,.05-114.79,0-172.18,0-9.87-7.58-18.39-17.35-18.66-15.07-.42-30.17-.11-45.63-.11Zm10.81,283.63c0-3.42-.11-6.52,.03-9.61,.2-4.69-1.93-8.23-6.06-9.79-3.73-1.41-7.9-2.33-11.88-2.34-57.63-.14-115.26-.1-172.89-.09-1.99,0-4,0-5.98,.23-5.49,.62-11.12,4.47-11.61,8.6-.5,4.24-.11,8.58-.11,13.01h208.5Zm-149.19-61.37v27.02h89.55v-27.02h-89.55Z\"/>\n                    <path class=\"cls-2\" d=\"M308.37,124.25c1.82,4.67,3.67,9.15,5.32,13.71,1.03,2.83,2.94,4.16,5.76,5.22,8.23,3.11,16.36,6.53,24.38,10.15,2.71,1.22,5.03,1.75,7.78,.43,3.58-1.73,7.33-3.13,10.89-4.9,1.91-.95,3.12-.65,4.55,.85,3.79,3.97,7.66,7.86,11.64,11.64,1.59,1.51,2.02,2.77,.97,4.83-1.85,3.66-3.73,7.37-4.94,11.26-.63,2.01-.41,4.66,.36,6.66,3.31,8.56,6.82,17.04,10.59,25.4,.92,2.05,2.79,4.1,4.76,5.14,3.6,1.92,7.56,3.18,11.44,4.52,1.82,.63,2.51,1.55,2.48,3.5-.12,5.74-.14,11.48,.01,17.21,.05,2.03-.84,2.84-2.54,3.45-3.74,1.35-7.41,2.92-11.16,4.24-2.84,1-4.23,2.92-5.3,5.72-3.19,8.33-6.64,16.58-10.28,24.72-1.17,2.61-1.53,4.85-.31,7.44,1.75,3.71,3.49,7.44,4.92,11.28,.39,1.06,.11,2.95-.64,3.75-3.98,4.3-8.13,8.45-12.42,12.44-.8,.75-2.68,1.07-3.73,.68-3.84-1.43-7.43-3.61-11.33-4.78-2.24-.67-5.13-.53-7.33,.3-8.35,3.15-16.49,6.84-24.81,10.07-2.76,1.07-4.75,2.41-5.74,5.3-1.29,3.76-2.96,7.39-4.26,11.15-.69,1.99-1.76,2.61-3.83,2.56-5.61-.14-11.23-.12-16.84-.01-1.93,.04-2.89-.62-3.52-2.46-1.3-3.76-2.96-7.4-4.25-11.16-.99-2.87-2.9-4.29-5.68-5.36-8.32-3.22-16.47-6.9-24.82-10.05-2.21-.83-5.09-1.04-7.32-.38-3.79,1.1-7.34,3.05-10.93,4.78-1.79,.86-3.03,.88-4.53-.73-3.83-4.1-7.83-8.05-11.9-11.91-1.51-1.43-1.83-2.62-.9-4.52,1.77-3.57,3.22-7.28,4.92-10.88,1.22-2.57,.94-4.81-.23-7.44-3.69-8.26-6.89-16.74-10.59-25-.92-2.05-2.73-4.17-4.68-5.21-3.71-1.97-7.89-3.03-11.73-4.78-1.02-.47-2.13-2.04-2.17-3.15-.22-5.73-.23-11.48,0-17.2,.05-1.2,1.21-2.89,2.31-3.41,3.7-1.75,7.79-2.73,11.37-4.68,2.05-1.12,3.96-3.29,4.93-5.44,3.74-8.24,7.22-16.6,10.46-25.05,.8-2.09,.95-4.87,.29-7-1.25-4.01-3.41-7.73-4.92-11.68-.37-.97-.1-2.74,.59-3.47,4.1-4.36,8.34-8.6,12.71-12.69,.73-.69,2.52-.92,3.5-.54,3.95,1.51,7.66,3.69,11.68,4.93,2.12,.65,4.9,.45,7-.35,8.45-3.24,16.7-6.99,25.13-10.26,2.68-1.03,4.48-2.4,5.45-5.09,1.38-3.86,2.83-7.71,4.5-11.46,.44-.98,1.76-2.19,2.71-2.22,6.72-.19,13.46-.1,20.26-.1Zm-54.25,81.39c-11.27,1.38-14.74,5.36-14.74,16.71,0,22.07-.02,44.15,0,66.22,.01,9.92,4.79,14.66,14.67,14.66,28.69,0,57.39-.23,86.07,.14,9.26,.12,15.39-5.61,15.21-15.12-.34-17.95-.1-35.92-.1-53.88,0-5.11,.11-10.23-.05-15.34-.24-7.64-5.01-12.51-12.57-13.1-.71-.06-1.41-.19-2.09-.28,.67-31.82-24.71-46.71-43.38-46.59-19.51,.12-43.84,15.84-43.03,46.58Z\"/>\n                    <path class=\"cls-2\" d=\"M161.91,208.91h22.01c-6.12,1.95-5.77,6.86-5.69,11.83,.14,8.23,.1,16.47,.01,24.7-.04,3.6,1.49,5.86,4.86,7.09,4.09,1.49,8.2,2.97,12.15,4.78,1.36,.62,2.7,2.04,3.32,3.43,2.84,6.35,5.52,12.77,8.03,19.26,.55,1.42,.64,3.38,.12,4.79-1.51,4.08-3.4,8.01-5.2,11.98-1.45,3.19-1.11,5.93,1.49,8.48,6.86,6.73,13.64,13.53,20.39,20.37,2.44,2.47,5.08,2.85,8.16,1.46,3.97-1.79,7.9-3.7,11.99-5.19,1.5-.55,3.56-.51,5.07,.06,6.39,2.42,12.71,5.03,18.94,7.83,1.48,.66,2.98,2.1,3.66,3.56,1.84,3.94,3.29,8.06,4.81,12.14,1.25,3.36,3.6,4.86,7.15,4.84,9.36-.05,18.72-.07,28.08,0,3.72,.03,6.14-1.49,7.43-5,1.5-4.09,2.97-8.2,4.78-12.15,.62-1.35,2.06-2.65,3.44-3.27,6.35-2.83,12.78-5.5,19.27-8,1.41-.54,3.35-.65,4.73-.13,4.08,1.52,8.02,3.4,11.97,5.23,3.22,1.49,5.94,1.08,8.48-1.49,6.74-6.84,13.54-13.63,20.37-20.39,2.47-2.44,2.8-5.1,1.43-8.17-2.07-4.66-5.62-9.33-5.69-14.03-.07-4.5,3.52-9.05,5.47-13.59,.59-1.37,1.38-2.76,1.53-4.2,.63-5.82,4.29-8.43,9.52-9.8,2.75-.72,5.36-1.99,8.03-3.02,2.87-1.11,4.33-3.19,4.33-6.31-.01-9.86-.03-19.71,0-29.57,.02-3.98-2.54-5.86-5.7-7.46h22.07v146.48H161.91V208.91Z\"/>\n                    <path class=\"cls-2\" d=\"M390.88,187.91c15.46,0,30.55-.31,45.63,.11,9.76,.27,17.34,8.8,17.35,18.66,.05,57.39,.05,114.79,0,172.18,0,10.44-7.93,18.43-18.34,18.82-.87,.03-1.75,.05-2.62,.05-90.35,0-180.71,0-271.06-.03-2.47,0-5.03-.12-7.38-.77-8.25-2.27-13.69-9.4-13.7-17.94-.04-57.39-.04-114.79,0-172.18,0-10.08,7.69-18.59,17.59-18.82,14.96-.35,29.94-.09,45.39-.09-1.04,2.63-1.73,5.14-3.03,7.29-.56,.92-2.38,1.48-3.63,1.49-11.85,.11-23.71,.05-35.57,.07-8.8,.02-11.96,3.15-11.96,11.93-.01,50.16-.01,100.31,0,150.47,0,6.95,1.64,8.59,8.6,8.59,92.72,0,185.45,0,278.17,0,7.19,0,8.75-1.57,8.75-8.82,0-50.03,0-100.06,0-150.1,0-9.02-3.09-12.05-12.21-12.07-11.23-.02-22.47-.19-33.69,.1-3.75,.1-5.84-.89-6.64-4.58-.3-1.41-1.02-2.72-1.65-4.36Z\"/>\n                    <path class=\"cls-2\" d=\"M401.69,471.55H193.19c0-4.42-.39-8.77,.11-13.01,.49-4.13,6.12-7.98,11.61-8.6,1.98-.22,3.98-.22,5.98-.23,57.63-.01,115.26-.05,172.89,.09,3.98,0,8.15,.93,11.88,2.34,4.13,1.56,6.26,5.1,6.06,9.79-.13,3.09-.03,6.19-.03,9.61Z\"/>\n                    <path class=\"cls-2\" d=\"M252.5,410.18h89.55v27.02h-89.55v-27.02Z\"/>\n                    <path class=\"cls-1\" d=\"M254.12,205.64c-.81-30.74,23.52-46.46,43.03-46.58,18.67-.11,44.05,14.77,43.38,46.59,.68,.09,1.38,.22,2.09,.28,7.57,.6,12.34,5.46,12.57,13.1,.16,5.11,.05,10.23,.05,15.34,0,17.96-.24,35.92,.1,53.88,.18,9.51-5.95,15.24-15.21,15.12-28.69-.37-57.38-.13-86.07-.14-9.88,0-14.66-4.74-14.67-14.66-.03-22.07-.01-44.15,0-66.22,0-11.35,3.47-15.33,14.74-16.71Zm-2.44,85.35h91.12v-72.69h-91.12v72.69Zm19.35-85.25c1.04-17.98,9.89-28.69,24.31-29.69,6.45-.45,12.32,1.3,17.52,5.17,8.2,6.11,10.88,14.74,10.71,24.46h4.45c.73-13-3.79-23.28-14.85-29.91-10.89-6.54-22.18-6.29-32.8,.68-10.36,6.8-14.54,16.83-13.72,29.3h4.38Zm40.1-.02c.57-6.78-.95-12.27-6.86-15.68-4.95-2.86-10.02-2.67-14.76,.52-5.34,3.59-6.65,8.88-5.94,15.15h27.56Z\"/>\n                    <path class=\"cls-2\" d=\"M251.68,290.99v-72.69h91.12v72.69h-91.12Zm32.76-24.76s.04,0,.05,0c0,2.62-.11,5.24,.02,7.85,.35,6.92,5.77,12.1,12.63,12.19,6.98,.1,12.66-5.18,12.95-12.24,.19-4.48,.16-8.97,.05-13.45-.07-2.59,.53-4.62,2.26-6.74,6.27-7.67,5.24-18.79-2.07-25.67-7.08-6.66-18.27-6.86-25.53-.47-7.57,6.67-9.1,17.79-2.99,25.56,2.15,2.73,2.84,5.31,2.64,8.49-.1,1.49-.02,2.99-.02,4.48Z\"/>\n                    <path class=\"cls-2\" d=\"M271.03,205.74h-4.38c-.83-12.46,3.36-22.5,13.72-29.3,10.62-6.97,21.91-7.22,32.8-.68,11.06,6.64,15.58,16.91,14.85,29.91h-4.45c.17-9.72-2.51-18.34-10.71-24.46-5.2-3.87-11.07-5.62-17.52-5.17-14.42,1.01-23.27,11.71-24.31,29.69Z\"/>\n                    <path class=\"cls-2\" d=\"M311.13,205.73h-27.56c-.71-6.27,.6-11.56,5.94-15.15,4.74-3.19,9.81-3.38,14.76-.52,5.9,3.4,7.43,8.9,6.86,15.68Z\"/>\n                    <path class=\"cls-1\" d=\"M284.44,266.23c0-1.49-.08-2.99,.02-4.48,.2-3.18-.49-5.77-2.64-8.49-6.11-7.76-4.58-18.88,2.99-25.56,7.26-6.39,18.45-6.19,25.53,.47,7.32,6.88,8.35,18,2.07,25.67-1.73,2.12-2.33,4.15-2.26,6.74,.12,4.48,.14,8.97-.05,13.45-.29,7.07-5.98,12.34-12.95,12.24-6.86-.09-12.28-5.28-12.63-12.19-.13-2.61-.02-5.23-.02-7.85-.02,0-.04,0-.05,0Zm12.33,7.66c.45-.01,.9-.03,1.35-.04,0-5.44,.15-10.89-.05-16.33-.16-4.2,.45-7.68,4.15-10.51,3-2.3,2.73-7,.14-9.69-2.83-2.95-7.14-2.98-10.01-.09-2.65,2.67-3.01,7.41-.03,9.69,3.84,2.92,4.43,6.54,4.23,10.85-.19,4.23-.06,8.48-.03,12.72,0,1.13,.16,2.27,.25,3.4Z\"/>\n                    <path class=\"cls-2\" d=\"M296.77,273.89c-.09-1.13-.24-2.27-.25-3.4-.03-4.24-.16-8.49,.03-12.72,.2-4.31-.39-7.93-4.23-10.85-2.99-2.28-2.62-7.02,.03-9.69,2.87-2.89,7.18-2.86,10.01,.09,2.59,2.7,2.86,7.4-.14,9.69-3.7,2.83-4.31,6.31-4.15,10.51,.2,5.44,.05,10.89,.05,16.33-.45,.01-.9,.03-1.35,.04Z\"/>\n                  </g>\n                </svg>',NULL,NULL),
(6,NULL,'Multi-media Specialist','multimedia-specialist','Create games, animations, and digital media experiences.','You design visuals, code interactive content, and tell stories digitally.',140000,280000,1,5,NULL,NULL,'multiMediaSpecialist.png',NULL,'<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n                <svg id=\"Layer_1\" data-name=\"Layer 1\" xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 595.28 595.28\">\n                  <defs>\n                    <style>\n                      .cls-1 {\n                        fill: #fff;\n                      }\n                \n                      .cls-2 {\n                        fill: #32499c;\n                      }\n                    </style>\n                  </defs>\n                  <rect class=\"cls-2\" y=\"0\" width=\"595.28\" height=\"595.28\"/>\n                  <g>\n                    <path class=\"cls-2\" d=\"M101.89,249.98c0-49.36,0-98.72,0-148.08,93.87,0,187.74,0,281.61,0-.51,.28-1,.67-1.55,.83-13.31,3.87-21.01,15.62-19.03,29.4,.42,2.92,1.54,5.74,2.38,8.76h-16.43c1.32-12.55-2.16-20.04-11.01-24-7.65-3.42-16.67-1.54-22.32,4.66-6.71,7.36-6.7,15.25-.56,26.07-3.36,5.86-6.67,11.05-9.34,16.55-1.12,2.3-2.08,3.23-4.65,3.16-7.12-.18-14.24-.13-21.36-.04-6.45,.08-8.95,3.15-8.09,9.48,.99,7.3,1.94,14.6,2.83,21.91,.61,4.98,3.44,7.96,7.33,7.53,4.08-.45,6.16-3.54,5.66-8.74-.53-5.53-1.23-11.04-1.88-16.76h18.01v38.68c-6.34,0-12.31,.03-18.28-.01-3.09-.02-5.53,1.08-6.78,3.98-1.92,4.47,1.29,8.93,6.55,9.03,6.46,.11,12.93,.03,19.41,.03,.33,1.01,.57,1.72,.8,2.43,4.64,14.57,16.3,23.44,31.51,23.54,21.49,.14,42.98,.14,64.47,0,15.23-.1,27.17-9.14,31.53-23.5,.88-2.9,.76-7.24,2.65-8.4,2.41-1.49,6.41-.21,9.69-.51,4.8-.44,8.83,.98,12.85,3.56,7.69,4.94,15.61,9.52,23.48,14.18,6.29,3.73,11.22,.98,11.23-6.23,.02-25.06,.02-50.11,0-75.17,0-7.22-4.91-10-11.16-6.32-7.55,4.45-15.44,8.46-22.45,13.64-7.89,5.83-16.34,3.63-24.95,3.99-.14-7.49-2.45-13.85-6.65-19.47-4.26-5.72-10.19-9.27-16.89-11.7,.51-1.04,.78-1.61,1.07-2.17,5.46-10.77,3.95-22.65-4.87-30.72-3.68-3.37-8.82-5.15-13.29-7.65,33.31,0,66.63,0,99.96,0V493.38H101.89c0-62.55,0-125.12,0-187.69,.42,1.95,.74,3.93,1.27,5.85,4.34,15.73,16.07,24.9,33.12,25.01,33.7,.21,67.4,.27,101.09-.02,20.82-.18,33.95-13.99,33.98-34.88,.02-17.04,.2-34.09-.14-51.12-.31-15.44-12.05-28.37-27.25-30.78-1.59-.25-3.19-.38-4.14-.49-.99-5.2-1.19-10.17-2.93-14.53-3.41-8.51-12.75-12.9-21.63-11.05-8.8,1.84-15.14,9.63-15.57,19.23-.09,2.09-.01,4.18-.01,6.45-2.21,0-3.72,0-5.24,0-20.22,.02-40.44-.18-60.65,.16-12.43,.21-21.88,6.24-27.62,17.25-2.11,4.04-2.9,8.78-4.29,13.2Zm215.13,105.96c0-4.42,.12-8.47-.03-12.51-.16-4.14-3.06-7.02-6.65-6.95-3.48,.07-6.17,2.76-6.35,6.77-.19,4.06-.2,8.14-.06,12.21,.3,8.62,5.45,13.57,14.06,13.59,13.1,.03,26.2-.06,39.3,.07,2.34,.02,4.8,.48,6.97,1.34,19.48,7.66,38.9,15.46,58.34,23.21,7.84,3.13,11.46,.77,11.47-7.55,.02-33.07,.02-66.14,0-99.22,0-7.97-3.85-10.58-11.21-7.64-15.08,6.02-30.33,11.65-45.16,18.23-11.05,4.9-22.18,7.35-34.27,6.57-8.61-.56-17.29-.1-25.94-.07-2.89,.01-5.19,1.14-6.45,3.88-2.14,4.67,1.23,9.16,7.1,9.21,10.43,.09,20.86,.03,31.29,.03,2.11,0,4.22,0,6.24,0v38.85h-38.64Zm-19.59,136.76c23.02,0,46.04,0,69.06,0,21.31,0,35.14-13.73,35.18-34.97,.04-17.68,.01-35.36,0-53.04,0-6.36-2.33-9.66-6.74-9.6-4.39,.05-6.58,3.27-6.59,9.75-.01,17.81-.25,35.62,.08,53.42,.24,12.97-8.78,21.55-21.74,21.51-46.17-.14-92.33-.04-138.5-.06-13.87,0-21.79-7.94-21.8-21.74-.01-24.3,0-48.59,0-72.89,0-9.29,0-18.57,0-27.86,0-3.17-.98-5.8-4.09-7.11-4.86-2.06-8.98,1.39-8.99,7.67-.03,33.71-.04,67.42,.03,101.13,0,3.02,.23,6.15,1,9.06,4.05,15.22,16.35,24.67,32.12,24.72,23.66,.07,47.31,.02,70.97,.02Zm16.42-90.95c11.31,0,22.62,0,33.93,0,4.7,0,9.41,.13,14.1-.06,4.33-.18,7.01-2.82,7.07-6.49,.06-3.68-2.5-6.22-6.85-6.71-1.01-.11-2.03-.07-3.05-.07-30.24,0-60.48,0-90.73,.02-1.64,0-3.3,.14-4.9,.46-3.16,.63-4.85,2.8-4.99,5.89-.15,3.29,1.52,5.61,4.78,6.45,1.45,.37,3,.49,4.51,.5,15.38,.03,30.75,.02,46.13,.02Zm15.84-117.33c12.84,0,25.69,.05,38.53-.03,4.46-.03,7.39-2.82,7.3-6.59-.09-3.67-2.94-6.38-7.17-6.39-25.56-.05-51.13-.07-76.69,.07-1.84,0-4.41,.85-5.33,2.19-1.18,1.73-1.72,4.51-1.28,6.57,.64,3.02,3.37,4.19,6.48,4.18,12.72-.02,25.44,0,38.15,0Zm-71.37,71.63c-8.26,0-16.51-.03-24.77,.01-4.74,.03-7.81,2.67-7.78,6.53,.04,3.87,3.09,6.43,7.88,6.43,16.51,.03,33.03,.03,49.54,0,4.71,0,7.82-2.69,7.78-6.53-.04-3.86-3.09-6.4-7.88-6.43-8.26-.04-16.51-.01-24.77-.01Zm.16,78.03s0,0,0,.01c8.51,0,17.03,.1,25.54-.04,4.18-.07,7.04-2.97,6.96-6.54-.08-3.47-2.85-6.4-6.79-6.42-17.28-.11-34.56-.16-51.83,.13-1.96,.03-4.6,1.88-5.69,3.65-2.55,4.15,.64,9.04,5.9,9.16,8.63,.2,17.28,.06,25.92,.06Zm81.14,.05c7.24,0,14.48,.07,21.71-.02,4.87-.06,7.69-2.61,7.62-6.59-.06-3.91-3.03-6.46-7.84-6.47-14.22-.05-28.44-.04-42.67,0-4.98,.01-8.16,2.73-8.08,6.69,.08,3.86,3.03,6.33,7.91,6.38,7.11,.08,14.22,.02,21.33,.02Zm-16.02,12.88c-6.09,0-12.2-.26-18.27,.13-2.28,.15-5.08,1.3-6.49,2.96-1.14,1.35-1.19,4.34-.62,6.27,.96,3.25,4.09,3.86,7.14,3.88,11.55,.04,23.1,.04,34.65,0,1.51,0,3.06-.09,4.53-.43,2.92-.67,4.54-2.66,4.78-5.63,.24-2.96-.99-5.27-3.76-6.37-1.48-.59-3.2-.76-4.82-.79-5.71-.09-11.42-.03-17.13-.03Zm-71.77,13.27s0-.01,0-.02c6.22,0,12.44,.13,18.66-.04,4.55-.13,7.43-2.85,7.44-6.53,.02-3.84-3.03-6.56-7.76-6.65-5.33-.1-10.66-.03-15.99-.03-6.98,0-13.97-.14-20.94,.05-6.08,.16-9.57,5.77-6.11,10.01,1.43,1.75,4.44,2.9,6.82,3.07,5.94,.43,11.92,.14,17.89,.14Zm221.34-136.92c-3.8,0-7.6,0-11.41,0-.13,0-.25,0-.38,0-4.82,.18-7.67,2.61-7.7,6.58-.03,3.92,2.52,6.51,7.2,6.61,8.11,.18,16.22,.17,24.33,0,4.68-.1,7.34-2.67,7.37-6.5,.03-3.94-2.88-6.56-7.63-6.68-3.93-.1-7.86-.02-11.79-.02Zm-20.3,38.5c-1.72,1.62-4.01,3.03-5.2,5.07-1.73,2.99-.17,5.77,2.42,7.58,6.04,4.22,12.18,8.29,18.35,12.32,3.98,2.6,7.93,2.06,10.09-1.18,2.19-3.29,1.17-7-2.83-9.72-5.78-3.93-11.59-7.81-17.45-11.61-1.35-.88-2.95-1.37-5.37-2.46Zm.09-57.07l.71-.68c.61-.15,1.33-.14,1.82-.46,7.48-4.94,15.08-9.73,22.33-15,2.64-1.92,2.43-5.25,.55-7.91-2.02-2.86-5.18-3.76-8.06-1.99-7.21,4.44-14.32,9.09-21.07,14.19-1.45,1.1-2.13,4.77-1.48,6.69,.7,2.07,3.38,3.47,5.19,5.16Z\"/>\n                    <path class=\"cls-1\" d=\"M393.42,101.89c4.47,2.5,9.61,4.29,13.29,7.65,8.82,8.07,10.32,19.95,4.87,30.72-.28,.56-.55,1.12-1.07,2.17,6.71,2.43,12.63,5.98,16.89,11.7,4.19,5.62,6.51,11.99,6.65,19.47,8.61-.36,17.05,1.84,24.95-3.99,7.01-5.18,14.91-9.19,22.45-13.64,6.25-3.69,11.16-.9,11.16,6.32,.02,25.06,.02,50.11,0,75.17,0,7.21-4.94,9.95-11.23,6.23-7.87-4.66-15.79-9.24-23.48-14.18-4.02-2.58-8.05-4-12.85-3.56-3.28,.3-7.28-.98-9.69,.51-1.89,1.17-1.77,5.51-2.65,8.4-4.36,14.36-16.29,23.4-31.53,23.5-21.49,.14-42.98,.14-64.47,0-15.21-.1-26.87-8.97-31.51-23.54-.23-.71-.46-1.41-.8-2.43-6.48,0-12.95,.09-19.41-.03-5.26-.09-8.47-4.56-6.55-9.03,1.24-2.89,3.69-4,6.78-3.98,5.97,.04,11.94,.01,18.28,.01v-38.68h-18.01c.65,5.71,1.35,11.23,1.88,16.76,.5,5.2-1.58,8.29-5.66,8.74-3.89,.43-6.72-2.55-7.33-7.53-.89-7.31-1.84-14.61-2.83-21.91-.86-6.33,1.64-9.39,8.09-9.48,7.12-.09,14.24-.14,21.36,.04,2.56,.06,3.53-.86,4.65-3.16,2.67-5.5,5.97-10.68,9.34-16.55-6.14-10.82-6.15-18.71,.56-26.07,5.65-6.19,14.67-8.07,22.32-4.66,8.85,3.96,12.33,11.44,11.01,24h16.43c-.84-3.01-1.96-5.84-2.38-8.76-1.98-13.78,5.72-25.53,19.03-29.4,.55-.16,1.03-.55,1.55-.83,3.31,0,6.61,0,9.92,0Zm-24.43,52.54c-10.55,0-21.11-.07-31.66,.02-12.21,.1-20.23,8.17-20.27,20.4-.05,16.66-.05,33.32,0,49.98,.04,11.95,7.96,20.37,19.9,20.5,21.36,.23,42.73,.23,64.09,0,11.94-.13,19.86-8.56,19.9-20.51,.05-16.53,.04-33.07,0-49.6-.03-12.72-7.97-20.71-20.67-20.78-10.43-.06-20.85-.01-31.28-.01Zm110.34,72.69v-54.56c-6.19,3.7-11.99,7.05-17.62,10.66-.89,.57-1.42,2.31-1.43,3.52-.12,8.76-.12,17.53,0,26.29,.02,1.19,.64,2.87,1.54,3.45,5.63,3.61,11.41,6.98,17.51,10.64Zm-90.72-111.69c-7.24-.04-12.81,5.41-12.89,12.61-.07,7.27,5.32,12.87,12.51,12.99,7.39,.12,13.12-5.47,13.12-12.79,0-7.19-5.54-12.76-12.73-12.8Zm45.47,96.99h12.64v-25.59c-3.72,0-7.24-.11-10.74,.1-.67,.04-1.8,1.36-1.82,2.11-.13,7.7-.08,15.41-.08,23.38Zm-104.12-71.45c3.57,0,6.24-2.62,6.29-6.15,.05-3.7-2.74-6.43-6.48-6.34-3.53,.08-6.12,2.79-6.07,6.35,.05,3.53,2.72,6.15,6.27,6.15Z\"/>\n                    <path class=\"cls-1\" d=\"M101.89,249.98c1.39-4.42,2.18-9.15,4.29-13.2,5.74-11.02,15.19-17.05,27.62-17.25,20.21-.34,40.43-.13,60.65-.16,1.51,0,3.03,0,5.24,0,0-2.27-.08-4.37,.01-6.45,.43-9.6,6.76-17.39,15.57-19.23,8.88-1.86,18.22,2.53,21.63,11.05,1.74,4.36,1.94,9.33,2.93,14.53,.95,.11,2.55,.24,4.14,.49,15.19,2.41,26.93,15.34,27.25,30.78,.34,17.04,.17,34.08,.14,51.12-.03,20.89-13.16,34.7-33.98,34.88-33.69,.29-67.39,.23-101.09,.02-17.04-.11-28.78-9.28-33.12-25.01-.53-1.92-.85-3.9-1.27-5.85,0-18.57,0-37.15,0-55.72Zm84.91,73.37c16.91,0,33.82,.03,50.72-.01,12.64-.03,20.76-8.08,20.82-20.7,.07-16.4,.06-32.8,0-49.21-.04-12.82-8.19-21-21-21.01-33.69-.04-67.38-.04-101.06,0-12.71,.01-20.77,7.94-20.86,20.63-.12,16.53-.11,33.06,0,49.59,.08,13,7.97,20.69,21.05,20.72,16.78,.03,33.56,0,50.34,0Zm26.16-104.26h12.67c-.29-4.29,1.59-9.05-3.13-11.5-1.76-.91-4.89-.81-6.62,.18-4.37,2.51-2.59,7.09-2.92,11.32Z\"/>\n                    <path class=\"cls-1\" d=\"M317.03,355.93h38.64v-38.85c-2.02,0-4.13,0-6.24,0-10.43,0-20.86,.06-31.29-.03-5.87-.05-9.24-4.54-7.1-9.21,1.26-2.74,3.55-3.87,6.45-3.88,8.65-.03,17.33-.49,25.94,.07,12.09,.78,23.22-1.67,34.27-6.57,14.83-6.58,30.08-12.21,45.16-18.23,7.36-2.94,11.21-.33,11.21,7.64,.02,33.07,.02,66.14,0,99.22,0,8.32-3.63,10.68-11.47,7.55-19.44-7.75-38.86-15.55-58.34-23.21-2.17-.85-4.64-1.31-6.97-1.34-13.1-.13-26.2-.04-39.3-.07-8.61-.02-13.76-4.96-14.06-13.59-.14-4.06-.13-8.14,.06-12.21,.19-4.01,2.87-6.7,6.35-6.77,3.59-.07,6.49,2.81,6.65,6.95,.16,4.04,.03,8.09,.03,12.51Zm103.78,22.85v-84.08c-.39-.02-.67-.12-.88-.04-16.39,6.51-32.78,12.99-49.11,19.64-.89,.36-1.74,2.07-1.75,3.16-.12,12.72-.02,25.44-.13,38.16-.02,2.09,.91,2.85,2.6,3.49,5.33,2.04,10.63,4.17,15.93,6.29,10.93,4.37,21.86,8.76,33.35,13.38Z\"/>\n                    <path class=\"cls-1\" d=\"M297.44,492.69c-23.66,0-47.31,.05-70.97-.02-15.77-.05-28.06-9.5-32.12-24.72-.77-2.91-1-6.03-1-9.06-.07-33.71-.06-67.42-.03-101.13,0-6.28,4.13-9.73,8.99-7.67,3.11,1.32,4.09,3.95,4.09,7.11,0,9.29,0,18.57,0,27.86,0,24.3,0,48.59,0,72.89,0,13.81,7.92,21.74,21.8,21.74,46.17,.02,92.33-.08,138.5,.06,12.95,.04,21.97-8.54,21.74-21.51-.33-17.8-.09-35.62-.08-53.42,0-6.48,2.2-9.7,6.59-9.75,4.41-.05,6.73,3.25,6.74,9.6,0,17.68,.03,35.36,0,53.04-.05,21.24-13.88,34.96-35.18,34.97-23.02,0-46.04,0-69.06,0Z\"/>\n                    <path class=\"cls-1\" d=\"M313.86,401.74c-15.38,0-30.75,.01-46.13-.02-1.51,0-3.06-.12-4.51-.5-3.26-.84-4.93-3.16-4.78-6.45,.14-3.09,1.82-5.26,4.99-5.89,1.6-.32,3.27-.46,4.9-.46,30.24-.03,60.48-.02,90.73-.02,1.02,0,2.04-.04,3.05,.07,4.35,.49,6.91,3.02,6.85,6.71-.06,3.68-2.75,6.32-7.07,6.49-4.69,.19-9.4,.06-14.1,.06-11.31,0-22.62,0-33.93,0Z\"/>\n                    <path class=\"cls-1\" d=\"M329.7,284.41c-12.72,0-25.44-.02-38.15,0-3.11,0-5.84-1.16-6.48-4.18-.44-2.06,.1-4.84,1.28-6.57,.92-1.35,3.49-2.18,5.33-2.19,25.56-.14,51.13-.12,76.69-.07,4.23,0,7.08,2.72,7.17,6.39,.09,3.77-2.84,6.57-7.3,6.59-12.84,.07-25.69,.03-38.53,.02Z\"/>\n                    <path class=\"cls-1\" d=\"M258.33,356.05c8.26,0,16.51-.03,24.77,.01,4.79,.02,7.84,2.57,7.88,6.43,.04,3.84-3.08,6.53-7.78,6.53-16.51,.03-33.03,.03-49.54,0-4.78,0-7.84-2.56-7.88-6.43-.04-3.86,3.03-6.5,7.78-6.53,8.26-.05,16.51-.01,24.77-.01Z\"/>\n                    <path class=\"cls-1\" d=\"M258.49,434.08c-8.64,0-17.28,.15-25.92-.06-5.26-.12-8.45-5.01-5.9-9.16,1.09-1.77,3.72-3.62,5.69-3.65,17.27-.29,34.55-.24,51.83-.13,3.94,.03,6.71,2.95,6.79,6.42,.08,3.58-2.78,6.48-6.96,6.54-8.51,.14-17.02,.04-25.54,.04,0,0,0,0,0-.01Z\"/>\n                    <path class=\"cls-1\" d=\"M339.63,434.13c-7.11,0-14.22,.06-21.33-.02-4.89-.05-7.83-2.53-7.91-6.38-.08-3.97,3.1-6.68,8.08-6.69,14.22-.04,28.44-.04,42.67,0,4.81,.02,7.78,2.56,7.84,6.47,.06,3.98-2.75,6.53-7.62,6.59-7.24,.1-14.48,.02-21.71,.03Z\"/>\n                    <path class=\"cls-1\" d=\"M323.61,447.01c5.71,0,11.42-.06,17.13,.03,1.62,.03,3.34,.2,4.82,.79,2.77,1.1,4,3.41,3.76,6.37-.24,2.98-1.86,4.96-4.78,5.63-1.47,.34-3.01,.42-4.53,.43-11.55,.03-23.1,.04-34.65,0-3.04-.01-6.18-.63-7.14-3.88-.57-1.94-.53-4.93,.62-6.27,1.42-1.67,4.21-2.82,6.49-2.96,6.07-.4,12.17-.13,18.27-.14Z\"/>\n                    <path class=\"cls-1\" d=\"M251.84,460.27c-5.97,0-11.95,.29-17.89-.14-2.38-.17-5.39-1.31-6.82-3.07-3.47-4.24,.03-9.85,6.11-10.01,6.98-.19,13.96-.05,20.94-.05,5.33,0,10.66-.08,15.99,.03,4.73,.09,7.78,2.81,7.76,6.65-.02,3.68-2.89,6.4-7.44,6.53-6.22,.17-12.44,.04-18.66,.04,0,0,0,.01,0,.02Z\"/>\n                    <path class=\"cls-1\" d=\"M473.18,323.35c3.93,0,7.86-.08,11.79,.02,4.75,.12,7.66,2.74,7.63,6.68-.03,3.83-2.69,6.4-7.37,6.5-8.11,.17-16.22,.18-24.33,0-4.68-.1-7.23-2.69-7.2-6.61,.03-3.97,2.88-6.41,7.7-6.58,.13,0,.25,0,.38,0,3.8,0,7.6,0,11.41,0Z\"/>\n                    <path class=\"cls-1\" d=\"M452.88,361.85c2.43,1.09,4.03,1.59,5.37,2.46,5.86,3.81,11.67,7.68,17.45,11.61,4,2.72,5.02,6.44,2.83,9.72-2.15,3.23-6.11,3.78-10.09,1.18-6.17-4.03-12.31-8.1-18.35-12.32-2.59-1.81-4.15-4.59-2.42-7.58,1.19-2.05,3.48-3.45,5.2-5.07Z\"/>\n                    <path class=\"cls-1\" d=\"M452.96,304.78c-1.81-1.69-4.49-3.09-5.19-5.16-.65-1.92,.02-5.59,1.48-6.69,6.75-5.1,13.86-9.75,21.07-14.19,2.88-1.77,6.04-.87,8.06,1.99,1.88,2.66,2.09,5.99-.55,7.91-7.25,5.27-14.84,10.06-22.33,15-.49,.33-1.21,.32-1.82,.46l-.71,.68Z\"/>\n                    <path class=\"cls-2\" d=\"M369,154.44c10.43,0,20.85-.05,31.28,.01,12.7,.07,20.65,8.06,20.67,20.78,.04,16.53,.04,33.07,0,49.6-.04,11.95-7.96,20.38-19.9,20.51-21.36,.23-42.73,.23-64.09,0-11.94-.13-19.87-8.55-19.9-20.5-.05-16.66-.05-33.32,0-49.98,.04-12.23,8.06-20.3,20.27-20.4,10.55-.08,21.11-.02,31.66-.02Zm.8,64.97v-.03c6.48,0,12.97,.17,19.45-.04,10.21-.32,18.26-8.33,18.66-18.49,.2-5.08,.19-10.17-.01-15.25-.39-9.57-7.84-17.5-17.35-18.01-8.37-.45-16.77-.28-25.15-.32-5.34-.03-10.68-.12-16.01,.15-4.37,.22-6.82,3.37-6.28,7.38,.47,3.49,3.31,5.6,7.86,5.62,12.2,.05,24.4-.02,36.61,.04,4.82,.02,7.24,2.45,7.38,7.27,.09,3.05,.02,6.1,.02,9.15,0,7.4-2.09,9.48-9.54,9.49-11.57,.01-23.13-.03-34.7,.02-4.99,.02-7.68,2.39-7.69,6.47,0,4.02,2.84,6.5,7.69,6.54,6.35,.05,12.71,.01,19.07,.01Z\"/>\n                    <path class=\"cls-2\" d=\"M479.34,227.13c-6.09-3.66-11.88-7.03-17.51-10.64-.9-.58-1.52-2.27-1.54-3.45-.13-8.76-.12-17.53,0-26.29,.02-1.21,.55-2.95,1.43-3.52,5.63-3.61,11.44-6.96,17.62-10.66v54.56Z\"/>\n                    <path class=\"cls-2\" d=\"M388.61,115.44c7.19,.04,12.73,5.61,12.73,12.8,0,7.33-5.72,12.91-13.12,12.79-7.19-.12-12.58-5.71-12.51-12.99,.07-7.2,5.65-12.65,12.89-12.61Z\"/>\n                    <path class=\"cls-2\" d=\"M434.09,212.44c0-7.97-.05-15.67,.08-23.38,.01-.75,1.14-2.07,1.82-2.11,3.5-.21,7.02-.1,10.74-.1v25.59h-12.64Z\"/>\n                    <path class=\"cls-2\" d=\"M329.97,140.99c-3.55,0-6.22-2.61-6.27-6.15-.05-3.56,2.54-6.28,6.07-6.35,3.74-.08,6.53,2.65,6.48,6.34-.04,3.53-2.72,6.15-6.29,6.15Z\"/>\n                    <path class=\"cls-2\" d=\"M186.8,323.35c-16.78,0-33.56,.02-50.34,0-13.08-.02-20.97-7.72-21.05-20.72-.1-16.53-.11-33.06,0-49.59,.09-12.69,8.16-20.61,20.86-20.63,33.69-.04,67.38-.04,101.06,0,12.81,.02,20.96,8.19,21,21.01,.06,16.4,.07,32.8,0,49.21-.06,12.62-8.18,20.67-20.82,20.7-16.91,.04-33.82,.01-50.72,.01Zm-32.53-45.3c.21,2.06,.19,4.39,.7,6.6,5.24,22.37,29.32,32.7,49.02,20.8,9.95-6.02,14.82-15.41,15.33-26.98,.17-3.84-2.57-6.79-6.08-7.04-3.31-.23-6.16,2.21-6.79,5.83-.22,1.25-.38,2.52-.6,3.77-1.48,8.19-6.26,13.47-14.26,15.6-7.92,2.11-14.64-.31-19.78-6.51-4.76-5.73-5.74-12.37-2.98-19.32,3.08-7.75,9.19-11.46,17.29-12.36,4.8-.53,7.59-3.42,7.19-7.13-.42-3.87-3.58-6.09-8.36-5.85-17,.85-30.56,15.16-30.69,32.58Zm-19.62,32.3c3.62,.04,6.63-2.87,6.63-6.4,0-3.42-3.23-6.59-6.64-6.53-3.29,.06-6.31,3.04-6.42,6.35-.12,3.55,2.8,6.54,6.43,6.58Z\"/>\n                    <path class=\"cls-2\" d=\"M212.96,219.08c.34-4.23-1.45-8.81,2.92-11.32,1.73-.99,4.86-1.09,6.62-.18,4.72,2.45,2.84,7.21,3.13,11.5h-12.67Z\"/>\n                    <path class=\"cls-2\" d=\"M420.81,378.78c-11.49-4.61-22.42-9-33.35-13.38-5.3-2.12-10.6-4.25-15.93-6.29-1.69-.65-2.62-1.4-2.6-3.49,.11-12.72,.01-25.44,.13-38.16,.01-1.09,.86-2.8,1.75-3.16,16.33-6.65,32.73-13.13,49.11-19.64,.21-.08,.48,.02,.88,.04v84.08Z\"/>\n                    <path class=\"cls-1\" d=\"M369.8,219.4c-6.36,0-12.71,.04-19.07-.01-4.85-.04-7.69-2.52-7.69-6.54,0-4.08,2.71-6.44,7.69-6.47,11.57-.06,23.13-.01,34.7-.02,7.45,0,9.53-2.09,9.54-9.49,0-3.05,.07-6.1-.02-9.15-.15-4.82-2.56-7.24-7.38-7.27-12.2-.06-24.4,0-36.61-.04-4.55-.02-7.39-2.14-7.86-5.62-.54-4.01,1.91-7.15,6.28-7.38,5.32-.27,10.67-.18,16.01-.15,8.38,.04,16.79-.13,25.15,.32,9.51,.51,16.96,8.44,17.35,18.01,.21,5.08,.21,10.17,.01,15.25-.39,10.16-8.45,18.17-18.66,18.49-6.48,.2-12.96,.04-19.45,.04v.03Z\"/>\n                    <path class=\"cls-1\" d=\"M154.27,278.05c.13-17.42,13.69-31.73,30.69-32.58,4.78-.24,7.94,1.98,8.36,5.85,.4,3.71-2.4,6.59-7.19,7.13-8.1,.9-14.21,4.6-17.29,12.36-2.76,6.94-1.78,13.58,2.98,19.32,5.14,6.2,11.86,8.62,19.78,6.51,8-2.13,12.78-7.41,14.26-15.6,.23-1.25,.38-2.51,.6-3.77,.64-3.63,3.49-6.06,6.79-5.83,3.5,.25,6.24,3.19,6.08,7.04-.51,11.57-5.37,20.96-15.33,26.98-19.7,11.9-43.78,1.57-49.02-20.8-.52-2.21-.5-4.54-.7-6.6Z\"/>\n                    <path class=\"cls-1\" d=\"M134.65,310.35c-3.62-.04-6.54-3.03-6.43-6.58,.11-3.3,3.12-6.28,6.42-6.35,3.41-.06,6.63,3.11,6.64,6.53,0,3.53-3.01,6.44-6.63,6.4Z\"/>\n                  </g>\n                </svg>',NULL,NULL),
(7,NULL,'Programmer Analyst','programmer-analyst','Analyse requirements and turn them into working software.','You plan solutions, write code, and support business systems.',170000,330000,1,6,NULL,NULL,'programmerAnalyst.png',NULL,'<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n                <svg id=\"Layer_1\" data-name=\"Layer 1\" xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 595.28 595.28\">\n                  <defs>\n                    <style>\n                      .cls-1 {\n                        fill: #fff;\n                      }\n                \n                      .cls-2 {\n                        fill: #32499c;\n                      }\n                    </style>\n                  </defs>\n                  <rect class=\"cls-2\" y=\"0\" width=\"595.28\" height=\"595.28\"/>\n                  <g>\n                    <path class=\"cls-2\" d=\"M489.64,461.19v28.44H105.64c0-128,0-256,0-384,128,0,256,0,384,0,0,115.52,0,231.05,0,346.57-.24-.41-.57-.8-.72-1.25-3.35-10.4-10.72-16.07-21.51-16.45-2.46-.09-4.92-.01-7.75-.01,0-1.76,0-3.1,0-4.44,0-18.96,.06-37.92-.04-56.88-.02-4.73-.08-9.53-.9-14.16-6.75-38.22-28.2-64.28-64.85-77.51-4.64-1.67-9.52-2.67-14.3-3.98,45.55-30.71,48.97-93.01,18.11-129.37-30.26-35.65-83.14-41.72-120.51-13.35-19.15,14.54-30.95,33.87-34.18,57.63-4.88,35.88,9.3,63.97,37.13,85.23-7.24,2.31-14.42,4.67-21.66,6.85-2.56,.77-5.27,1.53-7.91,1.54-34.55,.1-69.11,.04-103.66,.08-15.21,.02-24.74,11.16-22.98,26.15,1.45,12.37,2.34,24.81,3.48,37.22,1.4,15.26,2.78,30.53,4.19,45.79,1.2,12.96,2.43,25.93,3.67,39.19-1.77,0-3.74-.06-5.71,0-15.7,.52-26.42,14.2-22.27,28.41,2.86,9.79,11.72,16.19,22.6,16.19,51.52,.02,103.03,0,154.55,0,60.5,0,121,0,181.5,0,11.3,0,19.42-5.96,22.99-16.71,.14-.44,.48-.81,.73-1.21Z\"/>\n                    <path class=\"cls-1\" d=\"M489.64,461.19c-.25,.4-.59,.77-.73,1.21-3.57,10.75-11.69,16.71-22.99,16.71-60.5,.01-121,0-181.5,0-51.52,0-103.03,.01-154.55,0-10.88,0-19.75-6.41-22.6-16.19-4.15-14.21,6.57-27.89,22.27-28.41,1.97-.07,3.95,0,5.71,0-1.24-13.26-2.47-26.22-3.67-39.19-1.41-15.26-2.8-30.52-4.19-45.79-1.14-12.41-2.02-24.85-3.48-37.22-1.76-14.99,7.77-26.13,22.98-26.15,34.55-.04,69.11,.02,103.66-.08,2.64,0,5.34-.77,7.91-1.54,7.24-2.18,14.42-4.55,21.66-6.85-27.83-21.26-42.01-49.35-37.13-85.23,3.23-23.76,15.03-43.1,34.18-57.63,37.38-28.37,90.26-22.3,120.51,13.35,30.86,36.36,27.44,98.66-18.11,129.37,4.79,1.31,9.67,2.3,14.3,3.98,36.64,13.22,58.09,39.29,64.85,77.51,.82,4.63,.88,9.44,.9,14.16,.1,18.96,.04,37.92,.04,56.88,0,1.34,0,2.68,0,4.44,2.83,0,5.3-.07,7.75,.01,10.79,.38,18.16,6.04,21.51,16.45,.14,.45,.47,.83,.72,1.25v8.98Zm-141.82-26.7c-.49-5.92-.89-11.13-1.37-16.34-1.64-17.74-3.31-35.48-4.95-53.22-1.69-18.24-3.29-36.48-5.07-54.71-.72-7.38-1.79-8.16-9.11-8.16-59.49,0-118.98,0-178.47,0-1.25,0-2.51-.06-3.74,.1-3.59,.45-5.64,2.81-5.39,6.36,.37,5.34,.88,10.68,1.37,16.02,1.64,17.99,3.29,35.98,4.93,53.97,1.4,15.26,2.68,30.53,4.25,45.77,.83,8.1,3.47,10.2,11.66,10.2,60.49,0,120.98,0,181.47,0,1.34,0,2.68,0,4.43,0Zm53.83-229.81c-.02-39.93-32.03-71.61-72.26-71.52-39.78,.09-71.34,31.96-71.34,72.04,0,39.75,32.01,71.66,71.84,71.63,39.92-.03,71.78-32.07,71.76-72.15Zm-55.52,87.74c5.04,5.49,6.14,11.8,6.48,18.36,.06,1.24,.16,2.49,.28,3.73,1.66,17.86,3.32,35.73,4.99,53.59,1.05,11.26,2.12,22.51,3.22,34.14,1.56,0,2.9,0,4.25,0,14.34,0,28.69-.04,43.03,.02,6.87,.03,10.09,3.96,8.88,10.57-1.29,7.06-2.57,14.11-3.84,21.09h30.35c.08-.78,.17-1.27,.17-1.75,0-20.08,.44-40.18-.12-60.24-.77-27.56-12.62-49.59-35.2-65.58-18.6-13.17-39.75-15.48-62.48-13.92Zm-48.12,158.1c-55.38,0-110.77,0-166.15,0-1.37,0-2.75-.06-4.11,.07-4.17,.39-6.54,4.09-5.23,8.06,1.29,3.9,4.3,4.72,7.97,4.72,111.64-.02,223.28-.02,334.93-.05,1.58,0,3.32-.14,4.72-.79,2.73-1.25,4.28-3.59,3.63-6.66-.64-3.03-2.41-5.2-5.85-5.31-1.37-.04-2.74-.04-4.12-.04-55.26,0-110.52,0-165.78,0Zm101.68-31.79h-36.79c.46,5.27,.89,10.29,1.33,15.43,8.31,0,16.17,.27,24-.08,7.33-.32,10.89-5.36,11.46-15.36Z\"/>\n                    <path class=\"cls-2\" d=\"M347.82,434.49c-1.76,0-3.1,0-4.43,0-60.49,0-120.98,0-181.47,0-8.19,0-10.83-2.1-11.66-10.2-1.56-15.24-2.85-30.51-4.25-45.77-1.65-17.99-3.3-35.98-4.93-53.97-.49-5.34-.99-10.67-1.37-16.02-.25-3.55,1.8-5.91,5.39-6.36,1.23-.16,2.49-.1,3.74-.1,59.49,0,118.98,0,178.47,0,7.32,0,8.39,.78,9.11,8.16,1.79,18.23,3.38,36.47,5.07,54.71,1.64,17.74,3.32,35.48,4.95,53.22,.48,5.21,.88,10.42,1.37,16.34Zm-103.41-81.82c-8.6,0-15.8,7.16-15.79,15.67,.02,8.43,7.36,15.72,15.83,15.71,8.52,0,15.75-7.25,15.73-15.75-.02-8.59-7.13-15.64-15.77-15.63Z\"/>\n                    <path class=\"cls-2\" d=\"M401.65,204.68c.02,40.08-31.84,72.12-71.76,72.15-39.83,.03-71.83-31.88-71.84-71.63,0-40.08,31.55-71.95,71.34-72.04,40.23-.09,72.24,31.59,72.26,71.52Z\"/>\n                    <path class=\"cls-2\" d=\"M346.13,292.42c22.73-1.56,43.87,.75,62.48,13.92,22.59,15.99,34.43,38.02,35.2,65.58,.56,20.07,.12,40.16,.12,60.24,0,.49-.09,.98-.17,1.75h-30.35c1.27-6.98,2.55-14.03,3.84-21.09,1.21-6.61-2.01-10.54-8.88-10.57-14.34-.06-28.69-.02-43.03-.02-1.34,0-2.69,0-4.25,0-1.1-11.63-2.16-22.88-3.22-34.14-1.67-17.86-3.33-35.73-4.99-53.59-.12-1.24-.21-2.48-.28-3.73-.34-6.56-1.44-12.87-6.48-18.36Z\"/>\n                    <path class=\"cls-2\" d=\"M298.01,450.53c55.26,0,110.52,0,165.78,0,1.37,0,2.74,0,4.12,.04,3.44,.11,5.21,2.28,5.85,5.31,.65,3.08-.9,5.41-3.63,6.66-1.4,.64-3.14,.79-4.72,.79-111.64,.03-223.28,.03-334.93,.05-3.67,0-6.68-.82-7.97-4.72-1.31-3.96,1.06-7.67,5.23-8.06,1.36-.13,2.74-.07,4.11-.07,55.38,0,110.77,0,166.15,0Z\"/>\n                    <path class=\"cls-2\" d=\"M399.69,418.74c-.58,10-4.13,15.03-11.46,15.36-7.83,.34-15.69,.08-24,.08-.44-5.15-.88-10.16-1.33-15.43h36.79Z\"/>\n                    <path class=\"cls-1\" d=\"M244.42,352.67c8.64,0,15.75,7.04,15.77,15.63,.02,8.5-7.22,15.74-15.73,15.75-8.47,0-15.81-7.28-15.83-15.71-.02-8.51,7.18-15.66,15.79-15.67Z\"/>\n                  </g>\n                </svg>',NULL,NULL),
(8,NULL,'Developer Programmer','developer-programmer','Code applications from mobile apps to enterprise software.','You build features, test code, and deploy updates.',180000,360000,1,7,NULL,NULL,'developerProgrammer.png',NULL,'<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n                <svg id=\"Layer_1\" data-name=\"Layer 1\" xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 595.28 595.28\">\n                  <defs>\n                    <style>\n                      .cls-1 {\n                        fill: #fff;\n                      }\n                \n                      .cls-2 {\n                        fill: #32499c;\n                      }\n                    </style>\n                  </defs>\n                  <rect class=\"cls-2\" x=\"3.62\" y=\"0\" width=\"595.28\" height=\"595.28\"/>\n                  <g>\n                    <path class=\"cls-2\" d=\"M105.64,105.64c128,0,256,0,384,0,0,128,0,256,0,384-128,0-256,0-384,0,0-128,0-256,0-384Zm156.87,310.63c-2.67,9.44-5.3,18.24-7.58,27.13-.69,2.67-1.95,3.26-4.43,3.2-5.98-.15-11.98-.11-17.96,0-1.83,.03-3.79,.24-5.46,.91-3.29,1.32-5.16,5.3-4.44,8.64,.87,4.06,4.08,6.51,8.8,6.51,24.45,.02,48.9,.01,73.36,.01,18.59,0,37.18,0,55.77,0,1,0,2,.02,2.99,0,4.81-.14,8.29-3.31,8.48-7.71,.19-4.35-3.08-8.09-7.88-8.27-6.85-.27-13.72-.02-20.58-.21-1.19-.03-3.14-.93-3.4-1.82-2.75-9.28-5.22-18.64-7.88-28.38,1.82,0,3.29,0,4.76,0,33.81,0,67.62,.05,101.43-.03,14.69-.03,27.13-12.23,27.15-26.85,.09-57.01,.08-114.02,0-171.04-.02-13.52-10.59-25.21-24.11-26.62-5.27-.55-10.64-.09-16.38-.09,0-2.16,0-3.49,0-4.83,0-8.61,.14-17.22-.04-25.82-.32-15.42-12.48-27.59-27.72-27.6-66.74-.06-133.49-.05-200.23,0-13.62,0-25.13,9.68-27.11,23.16-.87,5.87-.54,11.93-.66,17.9-.09,4.44-.02,8.88-.02,13.61-4.21,0-7.93-.03-11.65,0-16.98,.14-28.87,12.05-28.88,29.07-.03,56.76-.03,113.53,0,170.29,0,17.05,11.91,28.84,28.97,28.84,33.18,.01,66.37,0,99.55,0,1.49,0,2.97,0,5.14,0Z\"/>\n                    <path class=\"cls-1\" d=\"M262.51,416.27c-2.17,0-3.66,0-5.14,0-33.18,0-66.37,0-99.55,0-17.07,0-28.96-11.79-28.97-28.84-.03-56.76-.03-113.53,0-170.29,0-17.02,11.9-28.93,28.88-29.07,3.72-.03,7.44,0,11.65,0,0-4.72-.07-9.17,.02-13.61,.12-5.97-.21-12.03,.66-17.9,1.99-13.48,13.49-23.15,27.11-23.16,66.74-.05,133.49-.06,200.23,0,15.24,.01,27.4,12.18,27.72,27.6,.18,8.6,.04,17.22,.04,25.82,0,1.34,0,2.67,0,4.83,5.74,0,11.11-.46,16.38,.09,13.52,1.41,24.09,13.1,24.11,26.62,.08,57.01,.09,114.03,0,171.04-.02,14.62-12.46,26.82-27.15,26.85-33.81,.08-67.62,.03-101.43,.03-1.47,0-2.94,0-4.76,0,2.66,9.74,5.13,19.1,7.88,28.38,.26,.89,2.21,1.78,3.4,1.82,6.86,.19,13.73-.06,20.58,.21,4.8,.19,8.07,3.93,7.88,8.27-.19,4.4-3.67,7.56-8.48,7.71-1,.03-2,0-2.99,0-18.59,0-37.18,0-55.77,0-24.45,0-48.9,.01-73.36-.01-4.72,0-7.93-2.45-8.8-6.51-.72-3.34,1.16-7.31,4.44-8.64,1.68-.67,3.63-.88,5.46-.91,5.99-.11,11.98-.14,17.96,0,2.48,.06,3.74-.53,4.43-3.2,2.29-8.89,4.92-17.69,7.58-27.13Zm-76.89-226.71c0,1.91,0,3.38,0,4.85,0,45.54,0,91.07,0,136.61,0,6.96-2.83,10.85-7.96,10.99-5.23,.14-8.29-3.92-8.29-11.03,0-40.67,0-81.34,0-122.01v-4.65c-3.83,0-7.17,0-10.52,0-9.93,.02-14.03,4.11-14.03,14.11-.01,45.66,0,91.32,0,136.98,0,1.32,.11,2.65,.17,3.98H449.55c.06-1.44,.16-2.54,.16-3.65,0-44.79,0-89.57,0-134.36,0-1.37-.08-2.75-.28-4.1-.76-5.12-4.39-9.17-9.49-9.65-4.78-.45-9.64-.1-14.78-.1v4.71c0,39.3,0,78.6,0,117.89,0,1.25,.06,2.5-.03,3.74-.36,4.69-3.9,8.18-8.18,8.12-4.32-.06-7.71-3.54-8.02-8.28-.07-1.12-.03-2.24-.03-3.37,0-39.55,0-79.09,0-118.64v-4.45c-2.26,0-3.87,0-5.49,0-38.3,0-76.6-.05-114.9,.07-4.55,.01-8.17-1.18-11.46-4.32-4.15-3.96-8.48-7.74-12.97-11.3-1.49-1.18-3.71-2.04-5.6-2.05-19.46-.15-38.92-.09-58.38-.09-4.6,0-9.21,0-14.47,0Zm-40.81,186.4c0,3.87-.02,7.34,.01,10.81,.01,1.24,.1,2.49,.29,3.72,.8,5.12,4.52,8.82,9.61,9.5,1.6,.22,3.23,.26,4.85,.26,91.79,.01,183.58,.01,275.38,0,1.86,0,3.77-.02,5.58-.37,4.44-.86,7.86-3.61,8.47-7.93,.73-5.19,.17-10.57,.17-15.98H144.82Zm40.87-202.34c1.95,0,3.42,0,4.89,0,24.06,0,48.12,.04,72.19-.05,3.58-.01,6.47,.92,9.12,3.39,4.37,4.08,8.87,8.05,13.56,11.75,1.59,1.25,3.91,2.22,5.89,2.23,37.78,.13,75.55,.1,113.33,.1h4.18c0-10.82,.28-21.16-.2-31.46-.12-2.6-2.06-5.97-4.22-7.39-2.68-1.77-6.45-2.59-9.75-2.6-64.95-.14-129.91-.11-194.87-.1-1.49,0-3,.03-4.48,.21-5.07,.62-9.31,4.84-9.59,9.91-.24,4.47-.05,8.95-.05,14Zm138.11,272.72c-2.7-9.8-5.17-19.02-7.86-28.18-.25-.84-1.91-1.79-2.92-1.8-10.34-.13-20.69-.02-31.03-.13-2.16-.02-3.03,.69-3.56,2.75-1.64,6.38-3.5,12.7-5.28,19.04-.75,2.68-1.51,5.36-2.35,8.33h52.99Z\"/>\n                    <path class=\"cls-2\" d=\"M185.62,189.55c5.26,0,9.87,0,14.47,0,19.46,0,38.92-.06,58.38,.09,1.89,.01,4.1,.87,5.6,2.05,4.49,3.56,8.83,7.34,12.97,11.3,3.29,3.14,6.91,4.34,11.46,4.32,38.3-.12,76.6-.07,114.9-.07,1.62,0,3.24,0,5.49,0v4.45c0,39.55,0,79.09,0,118.64,0,1.12-.05,2.25,.03,3.37,.31,4.74,3.7,8.22,8.02,8.28,4.27,.06,7.81-3.43,8.18-8.12,.1-1.24,.03-2.49,.03-3.74,0-39.3,0-78.6,0-117.89v-4.71c5.14,0,10-.35,14.78,.1,5.1,.48,8.72,4.53,9.49,9.65,.2,1.35,.28,2.73,.28,4.1,.01,44.79,.01,89.57,0,134.36,0,1.11-.09,2.21-.16,3.65H144.99c-.06-1.33-.17-2.65-.17-3.98,0-45.66-.01-91.32,0-136.98,0-10,4.1-14.09,14.03-14.11,3.34,0,6.69,0,10.52,0v4.65c0,40.67,0,81.34,0,122.01,0,7.11,3.06,11.17,8.29,11.03,5.13-.14,7.96-4.03,7.96-10.99,0-45.54,0-91.07,0-136.61,0-1.47,0-2.93,0-4.85Zm131.76,45.41c-.08-4.56-3.07-7.86-7.17-8.48-3.83-.58-7.53,1.91-8.86,6.44-8.01,27.17-15.95,54.36-23.83,81.56-.39,1.34-.29,2.99,.09,4.36,1,3.59,4.27,5.86,7.82,5.76,3.74-.11,6.6-2.49,7.87-6.83,7.83-26.71,15.63-53.42,23.42-80.14,.31-1.07,.53-2.16,.66-2.68Zm-72.79,40.5c7.25-7.34,14.33-14.53,21.43-21.69,2.29-2.31,4.01-4.86,3.24-8.28-.67-2.98-2.42-5.11-5.47-6.05-3.52-1.09-6.35,.14-8.79,2.56-8.93,8.85-17.86,17.72-26.76,26.61-4.9,4.9-4.91,8.9,0,13.8,8.72,8.72,17.47,17.41,26.22,26.09,.88,.87,1.82,1.72,2.87,2.36,3.23,1.97,6.93,1.52,9.61-1.05,2.75-2.64,3.33-6.59,1.23-9.87-.93-1.45-2.2-2.69-3.41-3.93-6.68-6.84-13.39-13.66-20.16-20.55Zm106,.56c-1.13,.87-2.2,1.53-3.07,2.39-6.65,6.56-13.34,13.09-19.85,19.78-3.48,3.57-3.43,8.11-.3,11.39,3.12,3.26,7.86,3.56,11.37,.15,9.74-9.46,19.35-19.05,28.87-28.73,3.17-3.23,3.28-7.62,.17-10.79-9.68-9.87-19.41-19.7-29.44-29.21-4.67-4.43-12.61-1.41-12.9,4.86-.12,2.59,1.43,5.84,3.26,7.83,6.83,7.41,14.08,14.43,21.9,22.31Z\"/>\n                    <path class=\"cls-2\" d=\"M144.82,375.95H449.18c0,5.41,.56,10.78-.17,15.98-.61,4.32-4.03,7.07-8.47,7.93-1.82,.35-3.72,.37-5.58,.37-91.79,.02-183.58,.02-275.38,0-1.62,0-3.25-.04-4.85-.26-5.09-.69-8.81-4.38-9.61-9.5-.19-1.23-.27-2.48-.29-3.72-.04-3.47-.01-6.94-.01-10.81Z\"/>\n                    <path class=\"cls-2\" d=\"M185.68,173.61c0-5.05-.19-9.54,.05-14,.28-5.07,4.52-9.29,9.59-9.91,1.48-.18,2.98-.21,4.48-.21,64.96,0,129.91-.04,194.87,.1,3.3,0,7.07,.83,9.75,2.6,2.16,1.42,4.1,4.79,4.22,7.39,.47,10.3,.2,20.64,.2,31.46h-4.18c-37.78,0-75.55,.03-113.33-.1-1.99,0-4.31-.97-5.89-2.23-4.69-3.71-9.18-7.67-13.56-11.75-2.65-2.47-5.54-3.4-9.12-3.39-24.06,.09-48.12,.05-72.19,.05-1.47,0-2.94,0-4.89,0Zm194.91-14.35c-5.38,.07-9.78,4.54-9.68,9.85,.1,5.27,4.73,9.78,9.94,9.68,5.28-.1,9.77-4.71,9.69-9.94-.09-5.33-4.58-9.66-9.95-9.59Zm-67.58,9.93c.09-5.49-4.04-9.83-9.46-9.93-5.37-.11-9.86,4.17-9.97,9.5-.11,5.28,4.25,9.85,9.55,10.01,5.31,.16,9.8-4.19,9.88-9.59Zm39.7-.02c.08-5.5-4.04-9.81-9.48-9.91-5.36-.1-9.86,4.2-9.97,9.52-.11,5.24,4.31,9.85,9.58,10,5.32,.15,9.78-4.19,9.86-9.6Z\"/>\n                    <path class=\"cls-2\" d=\"M323.79,446.33h-52.99c.84-2.97,1.6-5.65,2.35-8.33,1.78-6.34,3.64-12.66,5.28-19.04,.53-2.05,1.4-2.77,3.56-2.75,10.34,.11,20.69,0,31.03,.13,1.01,.01,2.67,.96,2.92,1.8,2.7,9.16,5.17,18.38,7.86,28.18Z\"/>\n                    <path class=\"cls-1\" d=\"M317.38,234.97c-.13,.52-.34,1.61-.66,2.68-7.8,26.72-15.59,53.43-23.42,80.14-1.27,4.34-4.13,6.72-7.87,6.83-3.55,.1-6.82-2.17-7.82-5.76-.38-1.37-.48-3.02-.09-4.36,7.88-27.21,15.82-54.4,23.83-81.56,1.33-4.53,5.03-7.02,8.86-6.44,4.09,.62,7.09,3.92,7.17,8.48Z\"/>\n                    <path class=\"cls-1\" d=\"M244.59,275.47c6.77,6.89,13.48,13.71,20.16,20.55,1.21,1.24,2.48,2.48,3.41,3.93,2.1,3.28,1.52,7.24-1.23,9.87-2.68,2.57-6.38,3.02-9.61,1.05-1.05-.64-1.99-1.49-2.87-2.36-8.76-8.68-17.5-17.37-26.22-26.09-4.9-4.91-4.9-8.91,0-13.8,8.9-8.89,17.83-17.75,26.76-26.61,2.45-2.43,5.27-3.65,8.79-2.56,3.05,.94,4.8,3.08,5.47,6.05,.77,3.42-.95,5.97-3.24,8.28-7.1,7.16-14.18,14.34-21.43,21.69Z\"/>\n                    <path class=\"cls-1\" d=\"M350.59,276.03c-7.81-7.89-15.07-14.9-21.9-22.31-1.83-1.99-3.38-5.24-3.26-7.83,.29-6.27,8.23-9.29,12.9-4.86,10.03,9.51,19.76,19.34,29.44,29.21,3.1,3.16,3,7.56-.17,10.79-9.52,9.68-19.13,19.27-28.87,28.73-3.51,3.41-8.25,3.11-11.37-.15-3.14-3.28-3.18-7.81,.3-11.39,6.51-6.69,13.2-13.22,19.85-19.78,.87-.86,1.95-1.53,3.07-2.39Z\"/>\n                    <path class=\"cls-1\" d=\"M380.59,159.26c5.37-.07,9.86,4.25,9.95,9.59,.08,5.23-4.41,9.84-9.69,9.94-5.21,.1-9.84-4.41-9.94-9.68-.1-5.3,4.3-9.77,9.68-9.85Z\"/>\n                    <path class=\"cls-1\" d=\"M313.01,169.19c-.08,5.4-4.57,9.75-9.88,9.59-5.3-.16-9.66-4.74-9.55-10.01,.11-5.34,4.6-9.61,9.97-9.5,5.42,.11,9.55,4.44,9.46,9.93Z\"/>\n                    <path class=\"cls-1\" d=\"M352.71,169.18c-.08,5.41-4.54,9.76-9.86,9.6-5.28-.15-9.69-4.76-9.58-10,.11-5.32,4.61-9.62,9.97-9.52,5.43,.1,9.56,4.42,9.48,9.91Z\"/>\n                  </g>\n                </svg>',NULL,NULL),
(9,NULL,'ICT Project Manager','ict-project-manager','Lead tech projects on time and within budget.','You coordinate teams, track progress, and deliver ICT projects.',220000,450000,1,8,NULL,NULL,'projectManager.png',NULL,'<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n                <svg id=\"Layer_1\" data-name=\"Layer 1\" xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 595.28 595.28\">\n                  <defs>\n                    <style>\n                      .cls-1 {\n                        fill: #fff;\n                      }\n                \n                      .cls-2 {\n                        fill: #32499c;\n                      }\n                    </style>\n                  </defs>\n                  <rect class=\"cls-2\" y=\"0\" width=\"595.28\" height=\"595.28\"/>\n                  <g>\n                    <path class=\"cls-1\" d=\"M446.11,304.87v127.34c-3.47,9.99-10.73,13.42-20.99,13.4-89.6-.16-179.21-.09-268.81-.09-5.24,0-6.55-1.27-6.55-6.39,0-94.52,0-189.05-.05-283.57,0-2.73,.6-4.88,2.93-6.4h204.33c2.31,1.53,2.93,3.67,2.93,6.4-.07,39.8-.05,79.61-.05,119.41,0,1.15,0,2.29,0,3.44,.19-.15,.38-.31,.56-.46,2.24,1.68,5.05,2.96,6.57,5.14,1.59,2.28,1.93,5.42,2.88,8.37h22.43c.06-.89,.11-1.64,.16-2.39,.41-6.14,4.1-10.03,10.2-10.46,2.58-.18,5.22-.15,7.79,.14,5.24,.59,8.86,4.71,9.04,9.95,.03,.92,.1,1.84,.16,2.92,3.24,0,6.22-.07,9.19,.02,4.91,.15,9.39,1.7,12.61,5.46,1.94,2.27,3.15,5.16,4.68,7.78Zm-154.62-13.47c.04-.71,.08-1.27,.1-1.84,.17-6.61,3.94-10.6,10.52-11.01,2.11-.13,4.25-.13,6.36,.03,6.08,.48,9.86,4.43,10.19,10.49,.04,.75,.09,1.5,.14,2.3h23.18c-.32-6.56,2.34-10.96,8.48-12.77v-120.02H159.18V436.12h109.28c-.33-3.74-.92-7.35-.94-10.95-.09-19-.04-38-.04-57,0-19.58-.03-39.16,.02-58.74,.02-9.3,5.34-15.74,14.49-17.41,3-.55,6.12-.41,9.51-.61Zm145.37,43.15h-159.9v3.01c0,29.81,0,59.61,0,89.42,0,6.36,2.92,9.28,9.4,9.29,46.98,.02,93.95,.02,140.93,0,6.59,0,9.57-3,9.57-9.5,0-29.71,0-59.42,0-89.13,0-.95,0-1.91,0-3.09Zm0-9.57c0-5.49,.04-10.77-.01-16.05-.04-4.13-2.35-7.11-6.46-7.59-3.49-.4-7.06-.08-10.94-.08,.52,7.84-.09,15.36-10.31,16.2-4.14,.34-8.49,.8-12.3-1.91-5.13-3.64-4.22-9.24-4.55-14.42h-22.52c-.74,3.92-.89,7.77-2.26,11.12-1.53,3.75-5.19,5.28-9.25,5.27-4.29,0-8.71,.68-12.45-2.41-4.51-3.72-3.71-8.94-3.88-14.01h-22.59c-.72,3.83-.85,7.68-2.21,11.03-1.57,3.87-5.29,5.42-9.47,5.4-4.2-.02-8.5,.59-12.2-2.33-4.72-3.72-3.65-9.11-3.99-14.42-3.04,.2-5.83,.16-8.55,.61-2.97,.49-5.5,2.36-5.7,5.37-.38,6.01-.11,12.06-.11,18.22h159.77Zm-85.46-27.14c0,1.63-.02,3.26,0,4.9,.07,5.99-.88,5.34,5.62,5.47,2.21,.04,2.82-.87,2.76-2.92-.11-3.84,.02-7.68-.04-11.52-.1-6.6,1.17-5.68-6.07-5.82-1.84-.04-2.33,.76-2.28,2.41,.07,2.49,.02,4.99,.01,7.49Zm50.55,.37h0c0,1.44-.03,2.88,0,4.32,.16,6.17-1.41,5.61,5.95,5.65,1.72,.01,2.38-.68,2.35-2.41-.08-4.03,.03-8.06-.04-12.09-.1-6.43,1.21-5.63-5.85-5.7-.19,0-.46-.08-.56,.02-.63,.6-1.71,1.21-1.76,1.87-.2,2.77-.08,5.56-.08,8.35Zm-92.74-.21c0-1.54,.02-3.09,0-4.63-.11-6.27,.95-5.23-5.6-5.44-2.25-.07-2.81,.83-2.75,2.89,.12,3.95,.03,7.91,.03,11.86,0,5.83,0,5.78,5.93,5.52,1.7-.07,2.46-.63,2.41-2.39-.08-2.6-.02-5.21-.01-7.81Z\"/>\n                    <path class=\"cls-2\" d=\"M446.11,304.87c-1.54-2.61-2.74-5.51-4.68-7.78-3.22-3.76-7.7-5.31-12.61-5.46-2.97-.09-5.95-.02-9.19-.02-.06-1.08-.12-2-.16-2.92-.18-5.24-3.79-9.36-9.04-9.95-2.57-.29-5.2-.33-7.79-.14-6.09,.43-9.79,4.32-10.2,10.46-.05,.75-.1,1.5-.16,2.39h-22.43c-.95-2.95-1.29-6.09-2.88-8.37-1.52-2.18-4.33-3.46-6.57-5.14-.19,.15-.38,.31-.56,.46,0-1.15,0-2.29,0-3.44,0-39.8-.02-79.61,.05-119.41,0-2.73-.62-4.87-2.93-6.4h89.14v155.71Z\"/>\n                    <path class=\"cls-2\" d=\"M152.64,149.17c-2.32,1.52-2.93,3.67-2.93,6.4,.06,94.52,.05,189.05,.05,283.57,0,5.12,1.31,6.39,6.55,6.39,89.6,0,179.21-.07,268.81,.09,10.26,.02,17.52-3.4,20.99-13.4v13.89H149.17c0-98.98,0-197.96,0-296.95,1.16,0,2.32,0,3.47,0Z\"/>\n                    <path class=\"cls-2\" d=\"M291.49,291.4c-3.39,.2-6.51,.06-9.51,.61-9.15,1.67-14.47,8.11-14.49,17.41-.05,19.58-.02,39.16-.02,58.74,0,19-.05,38,.04,57,.02,3.61,.6,7.21,.94,10.95h-109.28V158.59h191.28v120.02c-6.14,1.81-8.8,6.21-8.48,12.77h-23.18c-.05-.8-.09-1.55-.14-2.3-.33-6.06-4.12-10.01-10.19-10.49-2.11-.17-4.25-.16-6.36-.03-6.58,.41-10.34,4.4-10.52,11.01-.01,.56-.06,1.13-.1,1.84Zm-104-14.29c1.28,0,2.31,0,3.35,0,14.95,0,29.9,.01,44.84-.01,3.48,0,5.45-1.7,5.48-4.55,.04-2.88-1.97-4.69-5.36-4.69-17.46-.02-34.91-.02-52.37,0-3.6,0-5.3,1.72-5.31,5.33-.02,16.11-.02,32.21,0,48.32,0,3.61,1.72,5.33,5.31,5.34,17.46,.02,34.91,.02,52.37,0,3.73,0,5.35-1.71,5.37-5.56,.03-5.4,.41-10.84-.09-16.19-.65-6.85,.65-12.48,6.97-16.14,.08-.05,.15-.13,.22-.19,2.56-2.46,2.88-5.24,.87-7.33-1.95-2.01-4.61-1.89-7.16,.41-6.44,5.82-12.85,11.67-19.28,17.49-.75,.68-1.54,1.33-2.55,2.19-2.34-2.45-4.42-4.73-6.61-6.89-2.42-2.39-5.14-2.55-7.13-.57-2.05,2.03-1.9,4.64,.52,7.13,2.96,3.04,5.98,6.02,9,9,3.13,3.1,5.22,3.14,8.45,.24,2.38-2.14,4.77-4.28,7.32-6.56v13.5h-44.19v-40.27Zm32.67,114.77c-2.46-2.59-4.59-4.95-6.87-7.17-2.28-2.22-4.99-2.28-6.92-.34-1.97,1.97-1.89,4.58,.36,6.91,2.95,3.05,5.98,6.02,8.99,9.01,3.4,3.38,5.32,3.41,8.87,.21,2.3-2.07,4.62-4.12,7.18-6.39v13.56h-44.21v-40.26h3.29c14.75,0,29.51,.02,44.26-.04,1.39,0,2.96-.22,4.11-.9,1.83-1.08,2.39-3.04,1.73-5.07-.8-2.42-2.66-3.29-5.17-3.28-17.26,.04-34.52,.02-51.79,.02-4.35,0-5.88,1.54-5.88,5.92,0,15.72,0,31.44,0,47.16,0,4.36,1.55,5.92,5.9,5.92,17.07,.01,34.14,0,51.21,0,4.39,0,5.94-1.53,5.94-5.86,.01-7.91-.06-15.82,.07-23.72,.02-1.16,.68-2.56,1.49-3.42,1.98-2.1,4.31-3.86,6.33-5.92,1.91-1.95,1.83-4.67,.06-6.5-1.69-1.74-4.19-1.89-6.29-.34-.54,.4-1.01,.89-1.51,1.34-6.92,6.27-13.84,12.53-21.17,19.16Zm-32.63-205.07c1.32,0,2.37,0,3.41,0,14.86,0,29.71,0,44.57,0,3.68,0,5.69-1.71,5.65-4.68-.04-2.85-2.04-4.57-5.48-4.57-17.36-.02-34.73-.02-52.09,0-3.78,0-5.46,1.69-5.46,5.47-.02,16.01-.02,32.03,0,48.04,0,3.81,1.66,5.48,5.45,5.48,17.36,.02,34.73,.02,52.09,0,3.84,0,5.48-1.63,5.5-5.42,.03-5.88,.44-11.81-.11-17.64-.59-6.26,1-11.05,6.45-14.36,.4-.25,.73-.63,1.07-.97,2.22-2.24,2.47-4.93,.64-6.93-1.85-2.02-4.56-2.05-6.94,.03-2.32,2.03-4.57,4.15-6.86,6.22-4.98,4.51-9.97,9.02-15.16,13.73-2.4-2.45-4.58-4.76-6.86-6.96-2.43-2.35-5.15-2.43-7.12-.35-1.9,2.01-1.76,4.56,.54,6.92,3.03,3.11,6.11,6.16,9.21,9.21,2.99,2.94,5.14,2.97,8.25,.19,2.4-2.15,4.79-4.3,7.46-6.71v13.66h-44.2v-40.36Zm114.64,0c9.64,0,19.28,.01,28.92-.02,1.04,0,2.19,.01,3.11-.39,2.05-.9,3.06-2.62,2.75-4.89-.34-2.47-2.29-3.96-5.2-3.96-19.47-.02-38.94-.01-58.42,0-3.6,0-5.76,1.75-5.78,4.6-.02,2.89,2.09,4.65,5.7,4.65,9.64,.02,19.28,0,28.92,0Zm.29,15.62c-9.83,0-19.66-.01-29.5,0-3.33,0-5.44,1.86-5.41,4.66,.03,2.79,2.12,4.57,5.49,4.57,19.47,.01,38.94,.01,58.42,0,3.39,0,5.51-1.75,5.59-4.51,.08-2.85-2.13-4.72-5.67-4.72-9.64-.01-19.28,0-28.92,0Z\"/>\n                    <path class=\"cls-2\" d=\"M436.86,334.55c0,1.19,0,2.14,0,3.09,0,29.71,0,59.42,0,89.13,0,6.49-2.98,9.49-9.57,9.5-46.98,.02-93.95,.02-140.93,0-6.48,0-9.39-2.93-9.4-9.29,0-29.81,0-59.61,0-89.42v-3.01h159.9Zm-63.8,71c0-3.47,.02-6.93,0-10.4-.03-4.43-1.71-6.17-6.1-6.19-7.03-.04-14.06-.04-21.09,0-4.26,.03-5.99,1.72-6.02,5.96-.05,7.12-.05,14.25,0,21.38,.03,4.13,1.72,5.85,5.78,5.88,7.22,.06,14.44,.06,21.66,0,4.04-.03,5.71-1.81,5.75-5.93,.04-3.56,0-7.12,0-10.69Zm0-40.49c0-3.56,.03-7.13,0-10.69-.05-4.11-1.74-5.9-5.75-5.93-7.22-.05-14.44-.05-21.66,0-3.95,.02-5.73,1.7-5.77,5.59-.08,7.32-.07,14.64,0,21.95,.04,3.79,1.73,5.59,5.43,5.64,7.41,.1,14.83,.1,22.24,0,3.71-.05,5.44-1.89,5.51-5.59,.07-3.66,.01-7.32,.02-10.98Zm44.62,40.47c0-3.66,.04-7.32-.01-10.98-.05-3.67-1.81-5.54-5.51-5.58-7.41-.08-14.83-.09-22.24,0-3.6,.04-5.32,1.78-5.35,5.38-.08,7.51-.08,15.02,0,22.53,.04,3.48,1.72,5.22,5.15,5.26,7.61,.1,15.21,.1,22.82,0,3.34-.05,5.06-1.96,5.12-5.34,.07-3.75,.02-7.51,.02-11.27Zm-121.55-40.46c0,3.75-.04,7.51,.01,11.26,.05,3.42,1.66,5.22,5.11,5.28,7.6,.12,15.21,.12,22.82,0,3.41-.06,5.06-1.95,5.07-5.35,.04-7.51,.04-15.02,0-22.53-.02-3.34-1.8-5.23-5.16-5.27-7.6-.09-15.21-.09-22.82,0-3.36,.04-4.98,1.88-5.03,5.34-.05,3.75-.01,7.51,0,11.26Zm121.55-.02c0-3.56,.02-7.13,0-10.69-.03-4.12-1.71-5.89-5.74-5.92-7.22-.05-14.44-.05-21.67,0-3.97,.02-5.68,1.66-5.71,5.6-.07,7.32-.06,14.64,0,21.95,.03,3.84,1.65,5.58,5.39,5.64,7.41,.1,14.83,.1,22.24,0,3.71-.05,5.43-1.91,5.48-5.6,.05-3.66,.01-7.32,.01-10.98Zm-121.54,40.31c0,3.95-.06,7.9,.02,11.84,.06,2.95,1.64,4.84,4.56,4.89,7.89,.15,15.79,.14,23.68,.02,3.03-.05,4.72-2.01,4.74-5.07,.05-7.61,.05-15.21,0-22.82-.02-3.21-1.72-5.17-4.9-5.22-7.7-.13-15.4-.13-23.1-.01-3.37,.05-4.95,1.92-4.99,5.39-.05,3.66-.01,7.32,0,10.98Z\"/>\n                    <path class=\"cls-2\" d=\"M436.86,324.98h-159.77c0-6.16-.27-12.21,.11-18.22,.19-3.02,2.73-4.88,5.7-5.37,2.72-.45,5.51-.41,8.55-.61,.34,5.31-.73,10.7,3.99,14.42,3.7,2.92,8,2.31,12.2,2.33,4.18,.02,7.9-1.53,9.47-5.4,1.36-3.35,1.5-7.2,2.21-11.03h22.59c.17,5.07-.63,10.29,3.88,14.01,3.75,3.09,8.16,2.41,12.45,2.41,4.06,0,7.72-1.52,9.25-5.27,1.37-3.36,1.52-7.21,2.26-11.12h22.52c.33,5.17-.58,10.77,4.55,14.42,3.81,2.71,8.16,2.25,12.3,1.91,10.22-.84,10.83-8.36,10.31-16.2,3.89,0,7.45-.32,10.94,.08,4.11,.48,6.42,3.46,6.46,7.59,.05,5.28,.01,10.56,.01,16.05Z\"/>\n                    <path class=\"cls-2\" d=\"M351.4,297.84c0-2.5,.05-4.99-.02-7.49-.04-1.64,.45-2.44,2.28-2.41,7.24,.14,5.97-.78,6.07,5.82,.06,3.84-.07,7.68,.04,11.52,.06,2.05-.55,2.97-2.76,2.92-6.5-.13-5.55,.51-5.62-5.47-.02-1.63,0-3.26,0-4.9Z\"/>\n                    <path class=\"cls-2\" d=\"M401.95,298.22c0-2.78-.11-5.58,.08-8.35,.05-.67,1.12-1.27,1.76-1.87,.1-.1,.37-.02,.56-.02,7.06,.07,5.75-.73,5.85,5.7,.06,4.03-.05,8.06,.04,12.09,.04,1.74-.63,2.42-2.35,2.41-7.36-.04-5.79,.52-5.95-5.65-.04-1.44,0-2.88,0-4.32h0Z\"/>\n                    <path class=\"cls-2\" d=\"M309.21,298.01c0,2.6-.06,5.21,.02,7.81,.05,1.75-.7,2.32-2.41,2.39-5.93,.26-5.93,.31-5.93-5.52,0-3.95,.08-7.91-.03-11.86-.06-2.06,.5-2.96,2.75-2.89,6.55,.21,5.49-.83,5.6,5.44,.03,1.54,0,3.09,0,4.63Z\"/>\n                    <path class=\"cls-1\" d=\"M187.5,277.11v40.27h44.19v-13.5c-2.55,2.28-4.94,4.42-7.32,6.56-3.23,2.91-5.32,2.86-8.45-.24-3.01-2.99-6.04-5.97-9-9-2.43-2.49-2.57-5.1-.52-7.13,1.99-1.98,4.71-1.81,7.13,.57,2.19,2.16,4.27,4.44,6.61,6.89,1.01-.86,1.8-1.51,2.55-2.19,6.43-5.83,12.84-11.68,19.28-17.49,2.55-2.31,5.21-2.43,7.16-.41,2.02,2.09,1.69,4.86-.87,7.33-.07,.07-.13,.14-.22,.19-6.32,3.66-7.62,9.3-6.97,16.14,.51,5.35,.12,10.79,.09,16.19-.02,3.85-1.64,5.56-5.37,5.56-17.46,.02-34.91,.02-52.37,0-3.59,0-5.3-1.73-5.31-5.34-.02-16.11-.02-32.21,0-48.32,0-3.61,1.71-5.33,5.31-5.33,17.46-.02,34.91-.02,52.37,0,3.39,0,5.39,1.81,5.36,4.69-.04,2.86-2.01,4.55-5.48,4.55-14.95,.02-29.9,.01-44.84,.01-1.04,0-2.07,0-3.35,0Z\"/>\n                    <path class=\"cls-1\" d=\"M220.17,391.89c7.33-6.63,14.25-12.9,21.17-19.16,.5-.45,.97-.94,1.51-1.34,2.1-1.55,4.6-1.4,6.29,.34,1.77,1.83,1.85,4.55-.06,6.5-2.02,2.06-4.35,3.82-6.33,5.92-.81,.86-1.47,2.26-1.49,3.42-.13,7.91-.06,15.81-.07,23.72,0,4.33-1.55,5.86-5.94,5.86-17.07,0-34.14,0-51.21,0-4.35,0-5.9-1.56-5.9-5.92,0-15.72,0-31.44,0-47.16,0-4.38,1.53-5.92,5.88-5.92,17.26,0,34.52,.02,51.79-.02,2.51,0,4.38,.87,5.17,3.28,.67,2.03,.1,3.99-1.73,5.07-1.15,.68-2.73,.89-4.11,.9-14.75,.06-29.51,.04-44.26,.04h-3.29v40.26h44.21v-13.56c-2.56,2.27-4.88,4.32-7.18,6.39-3.55,3.2-5.46,3.17-8.87-.21-3.01-2.99-6.04-5.96-8.99-9.01-2.25-2.33-2.33-4.94-.36-6.91,1.93-1.93,4.64-1.88,6.92,.34,2.27,2.22,4.4,4.59,6.87,7.17Z\"/>\n                    <path class=\"cls-1\" d=\"M187.54,186.81v40.36h44.2v-13.66c-2.67,2.4-5.06,4.56-7.46,6.71-3.1,2.78-5.26,2.75-8.25-.19-3.09-3.04-6.18-6.1-9.21-9.21-2.3-2.36-2.44-4.91-.54-6.92,1.97-2.08,4.7-2,7.12,.35,2.28,2.2,4.45,4.51,6.86,6.96,5.2-4.7,10.18-9.21,15.16-13.73,2.29-2.07,4.53-4.19,6.86-6.22,2.38-2.08,5.09-2.05,6.94-.03,1.83,2,1.58,4.69-.64,6.93-.34,.34-.67,.72-1.07,.97-5.45,3.32-7.04,8.11-6.45,14.36,.55,5.83,.14,11.76,.11,17.64-.02,3.79-1.67,5.41-5.5,5.42-17.36,.02-34.73,.02-52.09,0-3.78,0-5.44-1.67-5.45-5.48-.02-16.01-.02-32.03,0-48.04,0-3.79,1.68-5.47,5.46-5.47,17.36-.02,34.73-.02,52.09,0,3.44,0,5.44,1.72,5.48,4.57,.04,2.97-1.97,4.67-5.65,4.68-14.86,.02-29.71,0-44.57,0-1.05,0-2.09,0-3.41,0Z\"/>\n                    <path class=\"cls-1\" d=\"M302.18,186.81c-9.64,0-19.28,.01-28.92,0-3.61,0-5.72-1.77-5.7-4.65,.02-2.85,2.18-4.6,5.78-4.6,19.47,0,38.94-.01,58.42,0,2.92,0,4.87,1.49,5.2,3.96,.31,2.27-.7,3.99-2.75,4.89-.92,.4-2.06,.39-3.11,.39-9.64,.03-19.28,.02-28.92,.02Z\"/>\n                    <path class=\"cls-1\" d=\"M302.47,202.43c9.64,0,19.28,0,28.92,0,3.54,0,5.75,1.87,5.67,4.72-.08,2.76-2.2,4.5-5.59,4.51-19.47,.01-38.94,.01-58.42,0-3.38,0-5.47-1.78-5.49-4.57-.03-2.8,2.08-4.65,5.41-4.66,9.83-.02,19.66,0,29.5,0Z\"/>\n                    <path class=\"cls-1\" d=\"M373.06,405.55c0,3.56,.03,7.13,0,10.69-.05,4.12-1.72,5.89-5.75,5.93-7.22,.06-14.44,.06-21.66,0-4.06-.03-5.75-1.75-5.78-5.88-.06-7.12-.05-14.25,0-21.38,.03-4.23,1.76-5.93,6.02-5.96,7.03-.04,14.06-.04,21.09,0,4.39,.03,6.06,1.76,6.1,6.19,.03,3.47,0,6.93,0,10.4Zm-23.61,7.01h13.93v-13.89h-13.93v13.89Z\"/>\n                    <path class=\"cls-1\" d=\"M373.06,365.06c0,3.66,.05,7.32-.02,10.98-.07,3.7-1.8,5.55-5.51,5.59-7.41,.09-14.83,.1-22.24,0-3.71-.05-5.4-1.85-5.43-5.64-.07-7.32-.08-14.64,0-21.95,.04-3.89,1.82-5.56,5.77-5.59,7.22-.04,14.44-.05,21.66,0,4.01,.03,5.71,1.82,5.75,5.93,.04,3.56,0,7.13,0,10.69Zm-9.65,6.95v-13.94h-13.87v13.94h13.87Z\"/>\n                    <path class=\"cls-1\" d=\"M417.68,405.53c0,3.76,.05,7.51-.02,11.27-.06,3.38-1.78,5.29-5.12,5.34-7.61,.11-15.21,.1-22.82,0-3.43-.04-5.11-1.78-5.15-5.26-.08-7.51-.08-15.02,0-22.53,.04-3.6,1.75-5.33,5.35-5.38,7.41-.09,14.83-.08,22.24,0,3.69,.04,5.46,1.91,5.51,5.58,.05,3.66,.01,7.32,.01,10.98Zm-9.55,7.04v-13.96h-14.03v13.96h14.03Z\"/>\n                    <path class=\"cls-1\" d=\"M296.13,365.08c0-3.75-.04-7.51,.01-11.26,.05-3.46,1.67-5.3,5.03-5.34,7.6-.1,15.21-.09,22.82,0,3.36,.04,5.14,1.93,5.16,5.27,.04,7.51,.04,15.02,0,22.53-.02,3.4-1.66,5.29-5.07,5.35-7.6,.13-15.21,.12-22.82,0-3.45-.05-5.06-1.86-5.11-5.28-.06-3.75-.01-7.51-.01-11.26Zm23.6,6.95v-13.96h-14.13v13.96h14.13Z\"/>\n                    <path class=\"cls-1\" d=\"M417.68,365.05c0,3.66,.04,7.32-.01,10.98-.05,3.69-1.77,5.55-5.48,5.6-7.41,.1-14.83,.1-22.24,0-3.75-.05-5.36-1.8-5.39-5.64-.06-7.32-.06-14.64,0-21.95,.04-3.93,1.74-5.57,5.71-5.6,7.22-.04,14.44-.05,21.67,0,4.03,.03,5.71,1.8,5.74,5.92,.03,3.56,0,7.13,0,10.69Zm-23.57-7.03v13.97h14v-13.97h-14Z\"/>\n                    <path class=\"cls-1\" d=\"M296.13,405.37c0-3.66-.04-7.32,0-10.98,.04-3.47,1.63-5.34,4.99-5.39,7.7-.12,15.4-.12,23.1,.01,3.18,.05,4.89,2.02,4.9,5.22,.04,7.61,.05,15.21,0,22.82-.02,3.06-1.71,5.02-4.74,5.07-7.89,.13-15.79,.13-23.68-.02-2.92-.05-4.51-1.94-4.56-4.89-.07-3.95-.02-7.89-.02-11.84Zm23.59-6.7h-14.1v13.9h14.1v-13.9Z\"/>\n                    <path class=\"cls-2\" d=\"M349.45,412.56v-13.89h13.93v13.89h-13.93Z\"/>\n                    <path class=\"cls-2\" d=\"M363.4,372.02h-13.87v-13.94h13.87v13.94Z\"/>\n                    <path class=\"cls-2\" d=\"M408.13,412.57h-14.03v-13.96h14.03v13.96Z\"/>\n                    <path class=\"cls-2\" d=\"M319.73,372.03h-14.13v-13.96h14.13v13.96Z\"/>\n                    <path class=\"cls-2\" d=\"M394.11,358.03h14v13.97h-14v-13.97Z\"/>\n                    <path class=\"cls-2\" d=\"M319.72,398.67v13.9h-14.1v-13.9h14.1Z\"/>\n                  </g>\n                </svg>',NULL,NULL),
(10,NULL,'ICT Sales Representative','ict-sales-representative','Help businesses choose the right technology products and services.','You meet clients, demo solutions, and close tech deals.',120000,280000,1,9,NULL,NULL,'salesRepresentative.png',NULL,'<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n                <svg id=\"Layer_1\" data-name=\"Layer 1\" xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 595.28 595.28\">\n                  <defs>\n                    <style>\n                      .cls-1 {\n                        fill: #fff;\n                      }\n                \n                      .cls-2 {\n                        fill: #32499c;\n                      }\n                    </style>\n                  </defs>\n                  <rect class=\"cls-2\" y=\"0\" width=\"595.28\" height=\"595.28\"/>\n                  <g>\n                    <path class=\"cls-2\" d=\"M131.33,131.33c110.87,0,221.74,0,332.61,0,0,110.87,0,221.74,0,332.61-110.87,0-221.74,0-332.61,0,0-110.87,0-221.74,0-332.61Zm213.31,189.98c-.42,.28-.84,.57-1.28,.85-9.3,5.86-14.26,14.19-14.29,25.26-.04,13.29,.04,26.58-.04,39.87-.02,4.3,1.76,7.44,5.29,9.74,2.71,1.77,5.34,3.67,8.1,5.36,1.65,1.01,2.26,2.2,2.24,4.18-.1,13.61-.09,27.23-.03,40.84,.03,6.47,4.33,10.66,10.83,10.69,6.37,.03,12.75,.02,19.12,0,7.48-.01,11.52-4.1,11.53-11.67,.01-13.29,0-26.58,.02-39.87,0-.94-.14-2.33,.38-2.74,2.19-1.74,4.44-3.64,7.01-4.52,1.16-.4,3.05,1.55,4.68,2.27,2.84,1.26,3.59,3.29,3.55,6.38-.19,13.18-.12,26.36-.06,39.54,.03,6.24,4.39,10.54,10.63,10.59,6.59,.06,13.18,.04,19.77,0,6.79-.03,11.05-4.34,11.07-11.19,.03-10.26-.01-20.53,.02-30.79,.01-4.09-1.08-8.79,.58-12.09,1.52-3.03,6.06-4.55,9.27-6.74,.18-.12,.35-.25,.53-.37,3.55-2.3,5.21-5.53,5.19-9.8-.06-13.29,.05-26.58-.05-39.87-.07-10.36-4.61-18.44-13.09-24.34-.86-.59-1.71-1.19-2.56-1.79,9.4-13.65,5.04-27.61-2.88-34.99-8.92-8.31-22.48-9.36-32.53-2.36-5.06,3.53-8.52,8.26-10.18,14.18-2.35,8.41-.58,16.16,4.38,23.13-2.89,2.18-5.51,4.17-7.99,6.04-2.73-2.09-5.28-4.04-7.81-5.98,7.91-14.41,6.45-27.11-4.07-35.99-9.25-7.8-23.11-8.03-32.62-.52-11.04,8.71-12.67,21.11-4.73,36.68Zm-30.24-50.42c7.74-.75,15.04-1.45,22.33-2.15,14.61-1.4,29.22-2.81,43.83-4.21,12.57-1.2,25.12-2.71,37.71-3.48,13.78-.85,24.91-11.93,24.92-25.69,.02-24.09,.01-48.19-.01-72.28-.02-15.39-11.18-26.54-26.58-26.54-54.89-.01-109.78-.01-164.66,0-15.39,0-26.56,11.17-26.57,26.56-.02,25.5-.01,51,0,76.5,0,10.48,5.11,17.77,15.33,19.93,6.46,1.36,13.26,1.21,19.92,1.4,2.76,.08,4.77,.72,6.77,2.75,13.5,13.69,27.15,27.25,40.75,40.84,.76,.76,1.46,1.92,2.37,2.14,1.76,.42,3.95,.93,5.41,.24,1.31-.61,2.17-2.7,2.7-4.3,.37-1.12-.1-2.55-.28-3.83-1.29-9.18-2.59-18.36-3.94-27.85Zm-57.94,63.4c5.02,.57,9.52,1.08,14.02,1.59,8.47,.95,16.94,1.92,25.41,2.85,2.56,.28,5.01,.17,6.56-2.39,1.58-2.63,.78-5.32-2.38-7.78-12.27-9.55-24.39-19.31-36.9-28.54-4.83-3.56-7.27-7.14-6.87-13.48,.54-8.45-6.68-15.13-15.18-15.14-29.49-.04-58.99-.04-88.48,0-8.64,.01-15.41,6.78-15.44,15.41-.05,17.39-.05,34.79,0,52.18,.03,8.45,6.79,15.32,15.19,15.34,29.6,.05,59.2,.05,88.8,0,8.42-.01,15.13-6.85,15.26-15.28,.02-1.49,0-2.99,0-4.76Zm-10.03,30.46c-15.66,0-31.33-.03-46.99,.01-8.83,.02-15.54,6.76-15.56,15.62-.04,20.74-.04,41.48,0,62.22,.02,8.63,6.78,15.46,15.38,15.47,31.22,.04,62.43,.04,93.65,0,8.61-.01,15.32-6.82,15.41-15.46,.04-3.46,.12-6.92-.04-10.37-.09-1.96,.63-3.12,2.2-4.25,5.08-3.66,10.04-7.48,15.04-11.25,4.86-3.66,4.9-6.96,.13-10.56-2.5-1.89-5.01-3.75-7.5-5.65-3.25-2.49-7.68-4.4-9.37-7.7-1.63-3.18-.44-7.81-.46-11.8-.05-9.73-6.53-16.27-16.22-16.28-15.23-.02-30.46,0-45.69,0Z\"/>\n                    <path class=\"cls-1\" d=\"M344.64,321.31c-7.94-15.58-6.31-27.97,4.73-36.68,9.51-7.5,23.37-7.28,32.62,.52,10.52,8.88,11.98,21.58,4.07,35.99,2.53,1.94,5.08,3.89,7.81,5.98,2.48-1.87,5.1-3.85,7.99-6.04-4.96-6.97-6.73-14.73-4.38-23.13,1.66-5.92,5.13-10.66,10.18-14.18,10.04-7,23.61-5.95,32.53,2.36,7.92,7.38,12.28,21.35,2.88,34.99,.85,.6,1.7,1.19,2.56,1.79,8.48,5.9,13.01,13.97,13.09,24.34,.1,13.29-.02,26.58,.05,39.87,.02,4.27-1.64,7.5-5.19,9.8-.18,.12-.36,.24-.53,.37-3.21,2.19-7.74,3.71-9.27,6.74-1.66,3.3-.57,8-.58,12.09-.03,10.26,0,20.53-.02,30.79-.02,6.85-4.28,11.15-11.07,11.19-6.59,.03-13.18,.05-19.77,0-6.24-.05-10.6-4.35-10.63-10.59-.06-13.18-.14-26.36,.06-39.54,.05-3.09-.71-5.13-3.55-6.38-1.63-.72-3.52-2.67-4.68-2.27-2.56,.88-4.82,2.79-7.01,4.52-.53,.42-.38,1.8-.38,2.74-.02,13.29,0,26.58-.02,39.87,0,7.57-4.05,11.66-11.53,11.67-6.37,.01-12.75,.03-19.12,0-6.5-.03-10.8-4.21-10.83-10.69-.06-13.61-.07-27.23,.03-40.84,.01-1.98-.59-3.17-2.24-4.18-2.76-1.69-5.39-3.6-8.1-5.36-3.53-2.3-5.32-5.43-5.29-9.74,.07-13.29,0-26.58,.04-39.87,.03-11.07,4.99-19.4,14.29-25.26,.44-.28,.86-.57,1.28-.85Zm88.2,126.25v-3.82c0-13.07,.06-26.14-.03-39.22-.03-4.29,1.66-7.47,5.2-9.78,2.89-1.89,5.81-3.74,8.57-5.82,.87-.65,1.74-1.97,1.75-2.99,.11-12.96,.19-25.93,.02-38.89-.11-8.46-5.69-15.48-13.62-17.71-1.45-.41-3-.49-4.42-.95-3.96-1.29-4.95-6-1.86-8.8,.71-.64,1.6-1.09,2.41-1.62,5.93-3.95,8.46-10.88,6.42-17.54-1.95-6.35-8.24-10.95-14.91-10.9-6.65,.04-12.94,4.77-14.76,11.1-1.94,6.76,.59,13.55,6.68,17.42,2.41,1.53,4.48,3.14,3.87,6.38-.61,3.25-3.13,4.06-5.94,4.55-9.2,1.62-15.54,8.86-15.64,18.28-.14,12.85-.08,25.71,.03,38.57,0,1.04,.81,2.39,1.66,3.04,2.84,2.14,5.87,4.03,8.83,6.01,3.41,2.27,5.04,5.4,5.02,9.55-.07,13.18-.03,26.36-.03,39.54,0,1.15,0,2.31,0,3.61h20.77Zm-77.83-.04h20.77c0-1.08,0-1.93,0-2.78,0-13.5,.03-27-.02-40.5-.01-4.01,1.58-7.07,4.92-9.26,1.35-.89,2.82-1.66,3.99-2.74,.74-.68,1.47-1.85,1.47-2.8,.07-14.04-.01-28.08,.04-42.11,0-2.35-.01-4.92,.88-7,1.44-3.36,.14-5.56-2.38-7.05-3-1.76-6.28-3.14-9.58-4.27-2.45-.84-4.77-1.48-5.31-4.45-.52-2.86,.78-4.76,3.21-6.07,.57-.31,1.11-.68,1.63-1.06,5.88-4.37,7.9-12.23,4.85-18.81-3.07-6.63-10.35-10.26-17.41-8.58-6.82,1.62-10.92,6.06-11.95,12.88-1,6.6,1.77,11.79,7.4,15.34,2.37,1.5,4.04,3.23,3.49,6.28-.5,2.79-2.5,3.82-5,4.33-10.99,2.23-16.53,8.97-16.55,20.13-.01,9.07-.02,18.14,0,27.21,.01,3.87-1.05,8.37,.55,11.44,1.54,2.95,5.83,4.53,9.03,6.53,4.24,2.65,6.1,6.25,6.03,11.32-.18,13.92-.06,27.84-.06,42Z\"/>\n                    <path class=\"cls-1\" d=\"M314.4,270.89c1.35,9.5,2.65,18.67,3.94,27.85,.18,1.28,.65,2.7,.28,3.83-.53,1.61-1.39,3.69-2.7,4.3-1.47,.69-3.65,.18-5.41-.24-.91-.22-1.61-1.38-2.37-2.14-13.6-13.6-27.25-27.15-40.75-40.84-2-2.03-4.01-2.67-6.77-2.75-6.66-.19-13.47-.04-19.92-1.4-10.22-2.15-15.32-9.45-15.33-19.93-.01-25.5-.02-51,0-76.5,.01-15.39,11.17-26.55,26.57-26.56,54.89-.01,109.78-.01,164.66,0,15.4,0,26.57,11.16,26.58,26.54,.03,24.09,.03,48.19,.01,72.28-.01,13.76-11.14,24.84-24.92,25.69-12.6,.78-25.15,2.28-37.71,3.48-14.61,1.39-29.22,2.8-43.83,4.21-7.29,.7-14.58,1.4-22.33,2.15Zm-8.68,16.35c0-1.6,.1-2.45-.02-3.27-.74-5.12-1.51-10.24-2.32-15.35-.78-4.95,.74-7.15,5.69-7.7,6.11-.69,12.24-1.23,18.36-1.82,14.72-1.42,29.44-2.83,44.15-4.23,14.93-1.42,29.86-3,44.81-4.15,10.12-.78,16.42-6.95,16.43-17.05,.03-23.23,.02-46.46,0-69.69,0-10.64-6.52-17.09-17.23-17.09-54.24-.01-108.48-.01-162.72,0-10.64,0-17.12,6.51-17.13,17.2-.02,24.96-.01,49.92,0,74.88,0,6.81,2.79,10.32,9.66,11,6.21,.62,12.5,.71,18.75,.59,3.55-.07,6.07,1.04,8.53,3.55,10.73,10.95,21.62,21.73,33.01,33.14Z\"/>\n                    <path class=\"cls-1\" d=\"M256.45,334.29c0,1.78,.02,3.27,0,4.76-.13,8.43-6.84,15.27-15.26,15.28-29.6,.05-59.2,.05-88.8,0-8.39-.02-15.16-6.89-15.19-15.34-.05-17.39-.05-34.79,0-52.18,.02-8.63,6.8-15.4,15.44-15.41,29.49-.04,58.99-.04,88.48,0,8.5,.01,15.72,6.69,15.18,15.14-.4,6.34,2.04,9.92,6.87,13.48,12.51,9.23,24.63,18.98,36.9,28.54,3.16,2.46,3.96,5.16,2.38,7.78-1.54,2.56-4,2.67-6.56,2.39-8.47-.93-16.94-1.89-25.41-2.85-4.5-.51-9-1.02-14.02-1.59Zm22.39-8.05c.07-.2,.14-.4,.2-.59-.49-.39-.97-.79-1.46-1.18-9.36-7.31-18.67-14.67-28.1-21.89-2.36-1.8-3.63-3.78-3.42-6.81,.19-2.69,.1-5.4,.02-8.1-.11-3.77-2.1-5.9-5.83-5.9-28.94-.04-57.89-.04-86.83,0-3.76,0-5.86,2.1-5.87,5.85-.06,16.85-.06,33.7,0,50.54,.01,3.78,2.1,5.83,5.85,5.84,28.94,.03,57.89,.03,86.83,0,3.74,0,5.73-2.07,5.85-5.85,.08-2.37,.18-4.76-.01-7.13-.56-7.08,3.2-8.29,8.7-7.54,8,1.09,16.04,1.86,24.07,2.77Z\"/>\n                    <path class=\"cls-1\" d=\"M246.42,364.76c15.23,0,30.46-.01,45.69,0,9.69,.01,16.17,6.55,16.22,16.28,.02,3.99-1.17,8.62,.46,11.8,1.69,3.3,6.12,5.21,9.37,7.7,2.48,1.9,5,3.77,7.5,5.65,4.77,3.6,4.73,6.9-.13,10.56-5,3.77-9.96,7.59-15.04,11.25-1.56,1.13-2.29,2.29-2.2,4.25,.16,3.45,.07,6.91,.04,10.37-.09,8.63-6.8,15.44-15.41,15.46-31.22,.04-62.43,.04-93.65,0-8.59-.01-15.36-6.84-15.38-15.47-.04-20.74-.04-41.48,0-62.22,.02-8.86,6.73-15.59,15.56-15.62,15.66-.04,31.33-.01,46.99-.01Zm68.72,46.68c-4.99-3.75-9.79-7.06-14.19-10.83-1.5-1.29-2.65-3.67-2.84-5.65-.42-4.39-.1-8.85-.14-13.28-.04-4.57-1.96-6.55-6.5-6.56-30.25-.02-60.5-.02-90.75,0-4.54,0-6.49,1.98-6.49,6.55-.02,19.88-.03,39.76,0,59.64,0,4.37,1.99,6.42,6.3,6.42,30.36,.03,60.72,.03,91.08,0,4.34,0,6.32-2.02,6.36-6.37,.05-4.43,.11-8.86-.02-13.29-.08-2.65,.91-4.5,3.01-6.03,4.62-3.37,9.16-6.85,14.18-10.61Z\"/>\n                    <path class=\"cls-2\" d=\"M432.83,447.56h-20.77c0-1.3,0-2.45,0-3.61,0-13.18-.05-26.36,.03-39.54,.02-4.15-1.61-7.28-5.02-9.55-2.96-1.98-5.99-3.87-8.83-6.01-.86-.65-1.65-2-1.66-3.04-.11-12.85-.17-25.71-.03-38.57,.11-9.42,6.44-16.66,15.64-18.28,2.81-.49,5.33-1.3,5.94-4.55,.61-3.25-1.46-4.85-3.87-6.38-6.08-3.87-8.62-10.66-6.68-17.42,1.82-6.33,8.11-11.06,14.76-11.1,6.67-.04,12.96,4.56,14.91,10.9,2.04,6.66-.49,13.59-6.42,17.54-.81,.54-1.7,.98-2.41,1.62-3.09,2.8-2.1,7.51,1.86,8.8,1.43,.46,2.97,.55,4.42,.95,7.93,2.22,13.51,9.24,13.62,17.71,.17,12.96,.09,25.93-.02,38.89,0,1.02-.88,2.33-1.75,2.99-2.75,2.08-5.68,3.93-8.57,5.82-3.54,2.32-5.23,5.49-5.2,9.78,.09,13.07,.03,26.14,.03,39.22v3.82Z\"/>\n                    <path class=\"cls-2\" d=\"M355.01,447.52c0-14.16-.12-28.09,.06-42,.07-5.07-1.8-8.68-6.03-11.32-3.2-2-7.49-3.58-9.03-6.53-1.6-3.08-.54-7.57-.55-11.44-.03-9.07-.02-18.14,0-27.21,.02-11.16,5.56-17.9,16.55-20.13,2.5-.51,4.5-1.54,5-4.33,.55-3.05-1.12-4.78-3.49-6.28-5.63-3.56-8.4-8.74-7.4-15.34,1.03-6.82,5.13-11.26,11.95-12.88,7.06-1.68,14.33,1.96,17.41,8.58,3.05,6.58,1.03,14.44-4.85,18.81-.52,.39-1.06,.75-1.63,1.06-2.42,1.32-3.73,3.21-3.21,6.07,.54,2.97,2.86,3.61,5.31,4.45,3.3,1.14,6.58,2.51,9.58,4.27,2.52,1.48,3.83,3.68,2.38,7.05-.89,2.08-.87,4.65-.88,7-.05,14.04,.03,28.08-.04,42.11,0,.95-.73,2.11-1.47,2.8-1.18,1.08-2.64,1.85-3.99,2.74-3.33,2.19-4.93,5.25-4.92,9.26,.04,13.5,.02,27,.02,40.5,0,.85,0,1.7,0,2.78h-20.77Z\"/>\n                    <path class=\"cls-2\" d=\"M305.71,287.24c-11.39-11.41-22.29-22.19-33.01-33.14-2.46-2.51-4.99-3.61-8.53-3.55-6.25,.12-12.54,.02-18.75-.59-6.87-.68-9.66-4.19-9.66-11-.01-24.96-.02-49.92,0-74.88,0-10.69,6.49-17.19,17.13-17.2,54.24-.01,108.48-.01,162.72,0,10.71,0,17.22,6.45,17.23,17.09,.02,23.23,.02,46.46,0,69.69-.01,10.1-6.31,16.27-16.43,17.05-14.95,1.15-29.88,2.74-44.81,4.15-14.72,1.4-29.44,2.81-44.15,4.23-6.12,.59-12.25,1.14-18.36,1.82-4.95,.56-6.47,2.75-5.69,7.7,.81,5.11,1.57,10.23,2.32,15.35,.12,.82,.02,1.67,.02,3.27Zm15.64-110.32c.15-.02,.29-.04,.44-.06-.36-1-.47-2.23-1.14-2.95-2.62-2.85-5.23-5.77-8.24-8.16-1.16-.92-3.46-.93-5.1-.61-3.86,.75-8.03-.82-10-4.25-2.73-4.74-15.92-5.38-19.08-.92-.12,.18-.22,.37-.34,.55-2.54,4.13-5.97,5.34-10.74,4.51-1.68-.29-3.88,.25-5.31,1.21-2.21,1.48-3.97,3.63-5.89,5.52-2.37,2.32-3.2,4.94-1.93,8.22,.87,2.25-1.12,7.42-3.28,8.34-3.66,1.56-4.86,4.3-4.7,8,.09,2.05,.07,4.1,.07,6.15,0,2.85,1.17,4.88,3.81,6.21,3.12,1.57,5.04,6.17,3.93,9.47-.85,2.54-.46,4.68,1.31,6.57,1.92,2.04,3.92,4,5.91,5.99,2.04,2.04,4.4,2.44,7.14,1.6,3.24-.98,7.73,.85,9.22,3.86,1.31,2.64,3.37,3.85,6.16,3.97,2.37,.1,4.75,.08,7.13,.05,3.17-.04,5.53-1.28,6.96-4.33,1.19-2.55,6.08-4.56,8.77-3.65,3,1.02,5.5,.48,7.69-1.73,1.9-1.92,4.15-3.62,5.53-5.86,1.06-1.73,1.63-4.22,1.34-6.22-.59-4.13,.7-7.78,4.39-9.94,4.59-2.7,5.24-15.76,.94-18.9-.09-.06-.17-.15-.27-.18-2.76-.87-4.24-3-4.67-5.63-.36-2.22-.07-4.54-.07-6.82Zm23.46-4.32h77.36v-9.98h-77.36v9.98Zm77.54,31.57h-77.44v9.88h77.44v-9.88Zm-41.57-20.74h-35.87v9.97h35.87v-9.97Zm0,41.5h-35.87v9.96h35.87v-9.96Z\"/>\n                    <path class=\"cls-2\" d=\"M278.84,326.24c-8.02-.91-16.07-1.68-24.07-2.77-5.5-.75-9.27,.47-8.7,7.54,.19,2.36,.09,4.75,.01,7.13-.12,3.78-2.11,5.85-5.85,5.85-28.94,.03-57.89,.03-86.83,0-3.75,0-5.84-2.06-5.85-5.84-.05-16.85-.06-33.7,0-50.54,.01-3.75,2.11-5.84,5.87-5.85,28.94-.04,57.89-.04,86.83,0,3.73,0,5.72,2.13,5.83,5.9,.08,2.7,.17,5.41-.02,8.1-.21,3.03,1.06,5.01,3.42,6.81,9.43,7.21,18.75,14.58,28.1,21.89,.49,.39,.98,.79,1.46,1.18-.07,.2-.14,.4-.2,.59Zm-109.1-9.6c4.82,4.79,9.49,9.42,14.15,14.06,4.28,4.25,7.02,4.06,10.48-.77,7.73-10.79,15.45-21.59,23.16-32.4,.54-.76,.98-1.58,1.56-2.53-2.89-2.04-5.57-3.94-8.39-5.93-7.54,10.55-14.86,20.79-22.58,31.6-3.83-4.03-7.36-7.75-10.95-11.53-2.54,2.57-4.81,4.86-7.43,7.5Z\"/>\n                    <path class=\"cls-2\" d=\"M315.14,411.43c-5.02,3.77-9.56,7.24-14.18,10.61-2.1,1.53-3.09,3.39-3.01,6.03,.13,4.43,.07,8.86,.02,13.29-.05,4.34-2.03,6.36-6.36,6.37-30.36,.02-60.72,.03-91.08,0-4.3,0-6.29-2.05-6.3-6.42-.03-19.88-.03-39.76,0-59.64,0-4.58,1.95-6.55,6.49-6.55,30.25-.02,60.5-.02,90.75,0,4.53,0,6.46,1.98,6.5,6.56,.04,4.43-.28,8.89,.14,13.28,.19,1.99,1.34,4.37,2.84,5.65,4.4,3.77,9.19,7.08,14.19,10.83Zm-87.79,19.81c-.1,4.69,3.61,7.3,7.47,5.58,2.95-1.31,5.81-2.84,8.59-4.48,1.78-1.05,3.27-1.12,5.07-.06,2.69,1.59,5.4,3.26,8.31,4.28,1.7,.59,4.41,.67,5.62-.31,1.34-1.09,2.05-3.64,2.04-5.56-.02-2.86-.87-5.73-1.43-8.58-.4-2.03-.18-3.67,1.6-5.15,2.39-2,4.6-4.25,6.72-6.55,3.17-3.43,1.9-7.79-2.65-8.96-2.18-.56-4.45-.89-6.7-1.01-3.95-.22-6.93-1.43-8.14-5.67-.58-2.04-1.52-4.16-2.88-5.73-1.28-1.47-3.31-3.08-5.06-3.13-1.58-.04-3.66,1.62-4.71,3.1-1.72,2.43-2.91,5.28-4.07,8.05-.81,1.93-1.93,2.77-4.07,2.91-3.11,.2-6.3,.47-9.23,1.43-1.79,.59-3.82,2.26-4.47,3.94-.51,1.34,.48,3.75,1.55,5.09,2,2.51,4.7,4.46,6.78,6.92,.89,1.04,1.43,2.83,1.3,4.2-.32,3.42-1.12,6.79-1.64,9.7Z\"/>\n                    <path class=\"cls-1\" d=\"M321.36,176.92c0,2.28-.29,4.6,.07,6.82,.43,2.63,1.91,4.75,4.67,5.63,.1,.03,.18,.12,.27,.18,4.3,3.14,3.65,16.2-.94,18.9-3.69,2.17-4.98,5.81-4.39,9.94,.29,2-.28,4.5-1.34,6.22-1.38,2.24-3.63,3.94-5.53,5.86-2.19,2.21-4.69,2.75-7.69,1.73-2.69-.91-7.58,1.1-8.77,3.65-1.42,3.04-3.78,4.29-6.96,4.33-2.37,.03-4.75,.05-7.13-.05-2.79-.11-4.86-1.33-6.16-3.97-1.49-3-5.99-4.84-9.22-3.86-2.74,.83-5.11,.43-7.14-1.6-1.98-1.98-3.99-3.94-5.91-5.99-1.77-1.89-2.17-4.03-1.31-6.57,1.1-3.3-.81-7.9-3.93-9.47-2.64-1.33-3.81-3.35-3.81-6.21,0-2.05,.02-4.1-.07-6.15-.16-3.7,1.04-6.44,4.7-8,2.17-.92,4.16-6.09,3.28-8.34-1.27-3.28-.44-5.89,1.93-8.22,1.93-1.89,3.69-4.04,5.89-5.52,1.43-.96,3.63-1.5,5.31-1.21,4.77,.83,8.2-.38,10.74-4.51,.11-.18,.21-.38,.34-.55,3.16-4.46,16.34-3.82,19.08,.92,1.98,3.43,6.14,5,10,4.25,1.64-.32,3.94-.31,5.1,.61,3.01,2.39,5.62,5.31,8.24,8.16,.66,.72,.77,1.95,1.14,2.95-.15,.02-.29,.04-.44,.06Zm-56.01,41.32c-.65,2.24,.79,3.12,3.04,3.02,2.23-.1,4.54,.32,6.74,.83,1.65,.38,3.3,1.09,4.75,1.98,1.92,1.18,3.91,2.44,5.37,4.1,1.73,1.97,3.08,1.98,4.79-.04,1.36-1.62,3.24-2.89,5.08-3.99,1.64-.99,3.48-1.74,5.34-2.22,1.99-.51,4.14-.97,6.15-.75,2.89,.31,3.83-.59,3.53-3.44-.21-2.01,.2-4.15,.71-6.14,.5-1.96,1.26-3.92,2.29-5.65,1.04-1.76,2.33-3.52,3.91-4.77,2.25-1.77,2.21-3.09-.07-4.91-1.58-1.25-2.82-3.06-3.86-4.83-1.02-1.74-1.78-3.69-2.31-5.64-.51-1.89-.98-3.95-.75-5.84,.39-3.13-.48-4.04-3.55-3.66-1.9,.24-3.96-.17-5.85-.67-1.85-.49-3.69-1.26-5.32-2.25-1.92-1.17-3.89-2.48-5.33-4.16-1.71-1.99-3.01-1.97-4.73,.03-1.45,1.68-3.44,2.95-5.36,4.14-1.44,.89-3.1,1.57-4.75,1.95-2.2,.5-4.5,.96-6.72,.82-2.6-.16-3.53,.84-3.32,3.5,.17,2.12-.34,4.33-.84,6.44-.34,1.44-1.39,2.72-1.72,4.16-.68,2.89-1.95,5.07-4.76,6.48-2,1.01-1.84,2.72-.05,4.05,5.97,4.42,6.93,10.88,7.61,17.47Z\"/>\n                    <path class=\"cls-1\" d=\"M344.82,172.6v-9.98h77.36v9.98h-77.36Z\"/>\n                    <path class=\"cls-1\" d=\"M422.35,204.17v9.88h-77.44v-9.88h77.44Z\"/>\n                    <path class=\"cls-1\" d=\"M380.79,183.43v9.97h-35.87v-9.97h35.87Z\"/>\n                    <path class=\"cls-1\" d=\"M380.79,224.93v9.96h-35.87v-9.96h35.87Z\"/>\n                    <path class=\"cls-1\" d=\"M169.74,316.64c2.62-2.64,4.89-4.94,7.43-7.5,3.59,3.78,7.12,7.49,10.95,11.53,7.73-10.81,15.04-21.04,22.58-31.6,2.82,1.99,5.5,3.89,8.39,5.93-.58,.95-1.02,1.78-1.56,2.53-7.71,10.81-15.43,21.61-23.16,32.4-3.46,4.83-6.2,5.02-10.48,.77-4.66-4.64-9.33-9.27-14.15-14.06Z\"/>\n                    <path class=\"cls-1\" d=\"M227.34,431.25c.52-2.91,1.32-6.28,1.64-9.7,.13-1.37-.41-3.15-1.3-4.2-2.08-2.46-4.78-4.41-6.78-6.92-1.07-1.34-2.07-3.76-1.55-5.09,.65-1.68,2.68-3.35,4.47-3.94,2.92-.96,6.12-1.23,9.23-1.43,2.14-.14,3.26-.99,4.07-2.91,1.17-2.77,2.36-5.62,4.07-8.05,1.05-1.48,3.14-3.14,4.71-3.1,1.74,.05,3.78,1.66,5.06,3.13,1.36,1.57,2.3,3.7,2.88,5.73,1.21,4.25,4.19,5.46,8.14,5.67,2.25,.12,4.52,.45,6.7,1.01,4.55,1.18,5.82,5.53,2.65,8.96-2.12,2.29-4.33,4.54-6.72,6.55-1.77,1.48-1.99,3.12-1.6,5.15,.56,2.85,1.41,5.71,1.43,8.58,.01,1.91-.7,4.47-2.04,5.56-1.21,.98-3.91,.9-5.62,.31-2.92-1.01-5.63-2.69-8.31-4.28-1.8-1.06-3.29-.99-5.07,.06-2.78,1.64-5.64,3.17-8.59,4.48-3.87,1.72-7.57-.89-7.47-5.58Zm25.08-8.85c-1.52-4.92-.47-8.9,3.76-12.14-5.47,.08-8.5-2.72-10.47-7.5-1.11,5.58-5.05,7.11-10.79,7.5,5.46,3.21,6.09,7.27,4.31,12.88,4.8-3.85,8.79-4.08,13.2-.74Z\"/>\n                    <path class=\"cls-2\" d=\"M265.34,218.24c-.68-6.59-1.64-13.05-7.61-17.47-1.8-1.33-1.95-3.04,.05-4.05,2.8-1.41,4.08-3.59,4.76-6.48,.34-1.44,1.39-2.72,1.72-4.16,.49-2.1,1-4.32,.84-6.44-.21-2.67,.72-3.67,3.32-3.5,2.22,.14,4.53-.32,6.72-.82,1.65-.38,3.31-1.06,4.75-1.95,1.92-1.18,3.91-2.46,5.36-4.14,1.72-2,3.02-2.02,4.73-.03,1.44,1.68,3.41,2.99,5.33,4.16,1.63,1,3.47,1.77,5.32,2.25,1.89,.5,3.95,.91,5.85,.67,3.07-.38,3.94,.53,3.55,3.66-.24,1.89,.24,3.95,.75,5.84,.53,1.95,1.29,3.9,2.31,5.64,1.04,1.77,2.28,3.57,3.86,4.83,2.29,1.82,2.32,3.14,.07,4.91-1.58,1.25-2.87,3.01-3.91,4.77-1.03,1.73-1.79,3.69-2.29,5.65-.51,1.99-.92,4.13-.71,6.14,.3,2.85-.65,3.74-3.53,3.44-2.01-.21-4.16,.24-6.15,.75-1.85,.48-3.7,1.23-5.34,2.22-1.84,1.11-3.71,2.38-5.08,3.99-1.7,2.02-3.06,2.02-4.79,.04-1.46-1.66-3.45-2.92-5.37-4.1-1.45-.89-3.09-1.6-4.75-1.98-2.2-.51-4.5-.93-6.74-.83-2.25,.1-3.69-.79-3.04-3.02Zm22.19-37.62c-10.03,.01-18.06,8.01-18.09,18.02-.03,10.21,8,18.27,18.19,18.26,10.02-.01,18.07-8.03,18.09-18.03,.03-10.22-7.99-18.26-18.19-18.25Z\"/>\n                    <path class=\"cls-2\" d=\"M252.42,422.4c-4.41-3.34-8.4-3.11-13.2,.74,1.78-5.61,1.15-9.67-4.31-12.88,5.74-.39,9.68-1.92,10.79-7.5,1.97,4.78,5,7.58,10.47,7.5-4.23,3.24-5.28,7.22-3.76,12.14Z\"/>\n                    <path class=\"cls-1\" d=\"M287.54,180.62c10.2-.01,18.22,8.03,18.19,18.25-.03,10-8.07,18.02-18.09,18.03-10.19,.01-18.22-8.04-18.19-18.26,.03-10.01,8.06-18.01,18.09-18.02Zm7.8,18.13c0-4.04-3.53-7.64-7.6-7.75-4.15-.11-7.91,3.58-7.91,7.76,0,4.05,3.52,7.64,7.59,7.75,4.14,.11,7.91-3.59,7.91-7.76Z\"/>\n                    <path class=\"cls-2\" d=\"M295.34,198.75c0,4.17-3.77,7.87-7.91,7.76-4.07-.11-7.59-3.7-7.59-7.75,0-4.18,3.76-7.86,7.91-7.76,4.07,.1,7.6,3.7,7.6,7.75Z\"/>\n                  </g>\n                </svg>',NULL,NULL);
/*!40000 ALTER TABLE `occupations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `options`
--

DROP TABLE IF EXISTS `options`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `options` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `unq_id` varchar(20) NOT NULL,
  `subservice_id` varchar(20) NOT NULL,
  `name` varchar(191) NOT NULL,
  `quantified` tinyint(1) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `options_unq_id_index` (`unq_id`),
  KEY `options_subservice_id_index` (`subservice_id`),
  CONSTRAINT `options_subservice_id_foreign` FOREIGN KEY (`subservice_id`) REFERENCES `subservices` (`subserv_id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `options`
--

LOCK TABLES `options` WRITE;
/*!40000 ALTER TABLE `options` DISABLE KEYS */;
INSERT INTO `options` VALUES
(1,'SUB2345','subserv001','Graphics Design',1,750.00,'2026-06-22 17:04:42','2026-06-22 17:04:42'),
(2,'SUB4568','subserv001','Photo Outsourcing',1,500.00,'2026-06-22 17:04:42','2026-06-22 17:04:42'),
(3,'SUB5462','subserv001','Custom Form',1,1000.00,'2026-06-22 17:04:42','2026-06-22 17:04:42');
/*!40000 ALTER TABLE `options` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `partners`
--

DROP TABLE IF EXISTS `partners`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `partners` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) NOT NULL,
  `partner_type` varchar(191) DEFAULT NULL,
  `logo_path` varchar(191) NOT NULL,
  `website_url` varchar(191) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `display_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `mou_signed` tinyint(1) NOT NULL DEFAULT 0,
  `mou_date` date DEFAULT NULL,
  `mou_document` varchar(191) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `partners`
--

LOCK TABLES `partners` WRITE;
/*!40000 ALTER TABLE `partners` DISABLE KEYS */;
INSERT INTO `partners` VALUES
(1,'MICT SETA',NULL,'images/partners/mict.png',NULL,'Media, Information and Communication Technologies Sector Education and Training Authority',1,1,0,NULL,NULL,'2026-06-24 15:38:19','2026-06-24 15:38:38'),
(2,'Ehlanzeni TVET College',NULL,'images/partners/Ehlanzeni.png',NULL,'Technical and Vocational Education and Training institution supporting skills development',2,1,0,NULL,NULL,'2026-06-24 15:38:19','2026-06-24 15:38:38'),
(3,'Tarsus on Demand',NULL,'images/partners/tarsus.png',NULL,'Leading technology distribution and solutions provider',3,1,0,NULL,NULL,'2026-06-24 15:38:19','2026-06-24 15:38:38'),
(5,'UMP CFERI',NULL,'images/partners/ump-cferi.jpg','https://www.ump.ac.za/Engagement/CFERI.aspx','University of Mpumalanga Centre for Entrepreneurship Rapid Incubator',5,1,0,NULL,NULL,'2026-06-24 15:40:22','2026-06-24 15:40:22');
/*!40000 ALTER TABLE `partners` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_resets`
--

DROP TABLE IF EXISTS `password_resets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_resets` (
  `email` varchar(191) NOT NULL,
  `token` varchar(191) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  KEY `password_resets_email_index` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_resets`
--

LOCK TABLES `password_resets` WRITE;
/*!40000 ALTER TABLE `password_resets` DISABLE KEYS */;
INSERT INTO `password_resets` VALUES
('nonjabulo@kayiseit.co.za','$2y$10$oCY8fhJlNlxVzIhkdH556.oEqk7wOZ9bEvj4ezi.hgnlC0FxaMqCa','2026-08-26 17:31:57'),
('siyabonga@kayiseit.co.za','$2y$10$mhQtxVFUHoWSaXLNWqe2JeNDrTcg0GL0FkTnOb5EfGIHksRLyeENG','2026-08-26 20:32:12'),
('fana@kayiseit.com','$2y$10$4OXlAh9YBH3W2pYf10V5Re.49uoWEp.1Xv44WsZYQJ3GgeOQM5xMy','2026-08-26 21:36:21');
/*!40000 ALTER TABLE `password_resets` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `people`
--

DROP TABLE IF EXISTS `people`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `people` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `record_type` varchar(191) NOT NULL DEFAULT 'enquiry',
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `legacy_application_id` bigint(20) unsigned DEFAULT NULL,
  `app_id` varchar(191) DEFAULT NULL,
  `name` varchar(191) NOT NULL,
  `surname` varchar(191) NOT NULL,
  `id_number` varchar(191) NOT NULL,
  `email` varchar(191) NOT NULL,
  `cellphone` varchar(50) DEFAULT NULL,
  `age` varchar(191) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `country` varchar(191) NOT NULL DEFAULT 'South Africa',
  `province` varchar(100) DEFAULT NULL,
  `location_type` enum('town','township') DEFAULT NULL,
  `location_name` varchar(255) DEFAULT NULL,
  `internship_program_id` bigint(20) unsigned DEFAULT NULL,
  `source` varchar(191) NOT NULL DEFAULT 'admin',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `high_school` varchar(191) DEFAULT NULL,
  `year_of_completion` varchar(191) DEFAULT NULL,
  `qualification` varchar(191) DEFAULT NULL,
  `year_obtained` varchar(191) DEFAULT NULL,
  `institution` varchar(191) DEFAULT NULL,
  `app_type` varchar(191) DEFAULT NULL,
  `field` varchar(191) DEFAULT NULL,
  `program_partner` varchar(191) DEFAULT NULL,
  `status` varchar(191) DEFAULT NULL,
  `cv_path` varchar(191) DEFAULT NULL,
  `id_copy_path` varchar(191) DEFAULT NULL,
  `qualification_copy_path` varchar(191) DEFAULT NULL,
  `proof_of_payment_path` varchar(191) DEFAULT NULL,
  `admin_message` text DEFAULT NULL,
  `responded_at` timestamp NULL DEFAULT NULL,
  `responded_by` bigint(20) unsigned DEFAULT NULL,
  `custom_fields` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`custom_fields`)),
  PRIMARY KEY (`id`),
  UNIQUE KEY `people_id_number_unique` (`id_number`),
  KEY `people_internship_program_id_foreign` (`internship_program_id`),
  CONSTRAINT `people_internship_program_id_foreign` FOREIGN KEY (`internship_program_id`) REFERENCES `internship_programs` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=35 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `people`
--

LOCK TABLES `people` WRITE;
/*!40000 ALTER TABLE `people` DISABLE KEYS */;
INSERT INTO `people` VALUES
(13,'enquiry',NULL,NULL,NULL,'Nikholethu','Matsimbe','9708111005087','nicholletmatsimbel@gmail.com','0608112385',NULL,NULL,'South Africa','Mpumalanga','township','Nelspruit',1,'public','2026-06-22 08:33:42','2026-06-22 08:33:42',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(14,'enquiry',NULL,NULL,NULL,'Phumlani','Ceko','0005305339086','phumlanigino457@gmail.com','0646380608',NULL,NULL,'South Africa','Mpumalanga','township','Mpumalanga kamhlushwa',1,'public','2026-06-22 08:33:42','2026-06-22 08:33:42',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(15,'enquiry',NULL,NULL,NULL,'Sinothile','Matsimbe','0710040883088','matsimbesinothile@gmail.com','0761166801',NULL,NULL,'South Africa','Mpumalanga','town','Malelane',1,'public','2026-06-22 08:33:42','2026-06-22 08:33:42',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(16,'enquiry',NULL,NULL,NULL,'Thandi Verah','Ndukuya','0102200717084','ndukuyathandi234@gmail.com','0769125708',NULL,NULL,'South Africa','Mpumalanga','town','Malelane',1,'public','2026-06-22 08:33:42','2026-06-22 08:33:42',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(17,'enquiry',NULL,NULL,NULL,'Cleopatra','Ngwenya','9611060514085','cleopatraurma@gmail.com','0636952827',NULL,NULL,'South Africa','Mpumalanga','town','White River',1,'public','2026-06-22 08:33:42','2026-06-22 08:33:42',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(18,'enquiry',NULL,NULL,NULL,'Allen','Mgwenya','0106075699087','allenmgwenya43@gmail.com','0727947031',NULL,NULL,'South Africa','Mpumalanga','township','Nelpruit',1,'public','2026-06-22 19:00:54','2026-06-22 19:00:54',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(21,'enquiry',NULL,NULL,NULL,'Ayandiswa','Thambekwayo','0803201211080','prosper.sl18@icloud.com','0682357040',NULL,NULL,'South Africa','Mpumalanga','town','Nelspruit',1,'public','2026-06-23 00:12:02','2026-06-23 00:12:02',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(23,'enquiry',NULL,NULL,NULL,'Sihle Vannesa','Moru','0202250680081','sihlemoru@gmail.com','0799109126',NULL,NULL,'South Africa','Mpumalanga','town','MALELANE',1,'public','2026-06-23 21:34:21','2026-06-23 21:34:21',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(26,'enquiry',NULL,NULL,NULL,'Siyabonga','Fakude','050104 5761 084','siyafakude86@gmail.com','0798970027',NULL,NULL,'South Africa','Mpumalanga','township','Lydenburg',1,'public','2026-06-26 04:13:47','2026-06-26 04:13:47',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(27,'enquiry',NULL,NULL,NULL,'Nonduduzo Valentine','Mlambo','0402140405083','nonduduzovalentine@icloud.com','0649526596',NULL,NULL,'South Africa','Mpumalanga','town','Malelane',1,'public','2026-06-29 01:19:31','2026-06-29 01:19:31',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(28,'application',10,NULL,'10_nonjabulo','nonjabulo','Ngomane','9706110622084','nonjabuloshereen@gmail.com','0729670182','29','stand no 30, mjejane trust, kabokweni 1245','South Africa','','town','',4,'application','2026-07-17 16:09:28','2026-07-17 16:09:28','Ngazi Ndhlovu Secondary School','2014',NULL,NULL,NULL,NULL,NULL,NULL,'pending',NULL,'Internships/10_nonjabulo/id_copy_10_nonjabulo.pdf',NULL,NULL,NULL,NULL,NULL,NULL),
(29,'application',8,1,'8_Thabang_Magaele','Thabang','Magaele','0512135296089','magaelethabang@gmail.com','0760915274','20','Southern acres estate,Mbombela','South Africa',NULL,NULL,NULL,1,'application','2026-06-25 01:27:11','2026-06-25 01:27:11','Lowveld High School','2023','Diploma in ICT in Application Development','2026','University of Mpumalanga','Internship','Software and Web Development',NULL,'pending','Internships/8_Thabang_Magaele/cv_8_Thabang_Magaele.pdf','Internships/8_Thabang_Magaele/id_copy_8_Thabang_Magaele.pdf','Internships/8_Thabang_Magaele/qualification_copy_8_Thabang_Magaele.pdf',NULL,NULL,NULL,NULL,NULL),
(30,'application',34,NULL,'34_Tracy_Mabunda','Zinhle Tracy','Mabunda','0304120416082','zinhleaccet1234@gmail.com','0663623534','23','303 Eastgate','South Africa','','town','',5,'application','2026-08-27 02:53:52','2026-08-27 02:53:52','Sidlamafa secondary school','2021',NULL,NULL,NULL,NULL,NULL,NULL,'pending',NULL,'Internships/34_Tracy_Mabunda/id_copy_34_Tracy_Mabunda.pdf',NULL,NULL,NULL,NULL,NULL,'{\"motivation\":\"Computer literacy\"}'),
(31,'application',35,NULL,'35_Tinyiko_Ta-Louise_Khoza','Tinyiko Ta-Louise','Khoza','0903110158081','tinyikotalouisekhoza@gmail.com','0691386383','17','1082 Mgcobaneni Trust','South Africa','','town','',5,'application','2026-09-01 04:44:45','2026-09-01 04:44:45','Hazyview private college','2025',NULL,NULL,NULL,NULL,NULL,NULL,'pending',NULL,'Internships/35_Tinyiko_Ta-Louise_Khoza/id_copy_35_Tinyiko_Ta-Louise_Khoza.pdf',NULL,NULL,NULL,NULL,NULL,'{\"motivation\":\"I WANT TO LEARN MORE ABOUT COMPUTER AND RAISE FUNDS FOR MY  UNIVERSITY APPLICATIONS FEES.\"}'),
(32,'application',45,NULL,'45_Tebogo_Matsana','Tebogo','Matsana','0402161259088','tebogomatsane5@gmail.com','0720363571','22','Standno 3926, Master Street, Kanyamazane 1214','South Africa','','town','',5,'application','2026-09-24 21:31:43','2026-09-24 21:31:43','Edgeview Academy','2021',NULL,NULL,NULL,NULL,NULL,NULL,'pending',NULL,'Internships/45_Tebogo_Matsana/id_copy_45_Tebogo_Matsana.pdf',NULL,NULL,NULL,NULL,NULL,'{\"motivation\":\"As an unemployed young person, I want to join this programme because digital skills are now the minimum requirement for almost every job, and three months of structured training will give me the practical ability to search for work, apply online, and build toward longer-term career training \\u2014 turning my current unemployment into a period of real progress\"}'),
(33,'application',52,NULL,'52_Nomonde_Samboi','Nomonde','Samboi','04090311089','mondehxoli039@gmail.com','0661781640','23','Matsulu 1203','South Africa','','town','',5,'application','2026-11-13 10:17:54','2026-11-13 10:17:54','Sikhwahlane Senior Secondary School','2021',NULL,NULL,NULL,NULL,NULL,NULL,'pending',NULL,'Internships/52_Nomonde_Samboi/id_copy_52_Nomonde_Samboi.pdf',NULL,NULL,NULL,NULL,NULL,'{\"motivation\":\"I want to be placed for an internship. I currently have a Bcom General and Bcom Honours in Economics. I want to learn coding so that I can align it with my degree\"}'),
(34,'application',55,NULL,'55_Luvuyo_Wiseman','Luvuyo Wiseman','Mpika','0403226031082','wisemanluvuyo10@gmail.com','0726447018','22','53 Merlin circle stonehenge','South Africa','','town','',5,'application','2026-11-16 18:06:14','2026-11-16 18:06:14','Shinyukane secondary school','2021',NULL,NULL,NULL,NULL,NULL,NULL,'pending',NULL,'Internships/55_Luvuyo_Wiseman/id_copy_55_Luvuyo_Wiseman.pdf',NULL,NULL,NULL,NULL,NULL,'{\"motivation\":\"To acquire more Technology skills\"}');
/*!40000 ALTER TABLE `people` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `permission_group_permission`
--

DROP TABLE IF EXISTS `permission_group_permission`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `permission_group_permission` (
  `permission_group_id` bigint(20) unsigned NOT NULL,
  `permission_id` bigint(20) unsigned NOT NULL,
  PRIMARY KEY (`permission_group_id`,`permission_id`),
  KEY `permission_group_permission_permission_id_foreign` (`permission_id`),
  CONSTRAINT `permission_group_permission_permission_group_id_foreign` FOREIGN KEY (`permission_group_id`) REFERENCES `permission_groups` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `permission_group_permission_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `permission_group_permission`
--

LOCK TABLES `permission_group_permission` WRITE;
/*!40000 ALTER TABLE `permission_group_permission` DISABLE KEYS */;
INSERT INTO `permission_group_permission` VALUES
(1,24),
(1,26),
(1,27),
(1,28),
(1,29),
(1,30),
(1,31),
(2,19),
(2,20),
(2,21),
(2,24),
(2,26),
(3,19),
(3,20),
(3,21),
(3,22),
(3,23),
(3,24),
(3,26),
(3,27),
(3,28),
(3,29),
(3,30),
(3,31);
/*!40000 ALTER TABLE `permission_group_permission` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `permission_groups`
--

DROP TABLE IF EXISTS `permission_groups`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `permission_groups` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) NOT NULL,
  `display_name` varchar(191) NOT NULL,
  `description` varchar(191) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `permission_groups_name_unique` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `permission_groups`
--

LOCK TABLES `permission_groups` WRITE;
/*!40000 ALTER TABLE `permission_groups` DISABLE KEYS */;
INSERT INTO `permission_groups` VALUES
(1,'sales','Sales','Clients and inquiries','2026-08-26 18:26:56','2026-08-26 18:59:56'),
(2,'programme_officer','Programme officer','Draft and manage programmes pending approval','2026-08-26 18:26:56','2026-08-26 18:26:56'),
(3,'leadership','Leadership','Leadership / ops with approval rights','2026-08-26 19:06:31','2026-08-26 19:06:31');
/*!40000 ALTER TABLE `permission_groups` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `permission_role`
--

DROP TABLE IF EXISTS `permission_role`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `permission_role` (
  `permission_id` bigint(20) unsigned NOT NULL,
  `role_id` bigint(20) unsigned NOT NULL,
  PRIMARY KEY (`permission_id`,`role_id`),
  KEY `permission_role_role_id_foreign` (`role_id`),
  CONSTRAINT `permission_role_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `permission_role_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `permission_role`
--

LOCK TABLES `permission_role` WRITE;
/*!40000 ALTER TABLE `permission_role` DISABLE KEYS */;
INSERT INTO `permission_role` VALUES
(1,1),
(1,2),
(2,1),
(2,2),
(3,1),
(3,2),
(4,1),
(4,2),
(5,1),
(6,1),
(7,1),
(8,1),
(9,1),
(9,2),
(9,3),
(9,4),
(9,5),
(10,1),
(10,2),
(10,3),
(10,4),
(10,5),
(11,3),
(11,4),
(12,3),
(12,4);
/*!40000 ALTER TABLE `permission_role` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `permission_user`
--

DROP TABLE IF EXISTS `permission_user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `permission_user` (
  `permission_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `user_type` varchar(191) NOT NULL,
  PRIMARY KEY (`user_id`,`permission_id`,`user_type`),
  KEY `permission_user_permission_id_foreign` (`permission_id`),
  CONSTRAINT `permission_user_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `permission_user`
--

LOCK TABLES `permission_user` WRITE;
/*!40000 ALTER TABLE `permission_user` DISABLE KEYS */;
INSERT INTO `permission_user` VALUES
(24,13,'App\\Models\\User'),
(26,13,'App\\Models\\User'),
(27,13,'App\\Models\\User'),
(28,13,'App\\Models\\User'),
(29,13,'App\\Models\\User'),
(30,13,'App\\Models\\User'),
(31,13,'App\\Models\\User'),
(19,27,'App\\Models\\User'),
(20,27,'App\\Models\\User'),
(21,27,'App\\Models\\User'),
(24,27,'App\\Models\\User'),
(26,27,'App\\Models\\User'),
(24,28,'App\\Models\\User'),
(26,28,'App\\Models\\User'),
(27,28,'App\\Models\\User'),
(28,28,'App\\Models\\User'),
(29,28,'App\\Models\\User'),
(30,28,'App\\Models\\User'),
(31,28,'App\\Models\\User'),
(19,29,'App\\Models\\User'),
(20,29,'App\\Models\\User'),
(21,29,'App\\Models\\User'),
(24,29,'App\\Models\\User'),
(26,29,'App\\Models\\User'),
(24,30,'App\\Models\\User'),
(26,30,'App\\Models\\User'),
(27,30,'App\\Models\\User'),
(28,30,'App\\Models\\User'),
(29,30,'App\\Models\\User'),
(30,30,'App\\Models\\User'),
(31,30,'App\\Models\\User'),
(24,32,'App\\Models\\User'),
(26,32,'App\\Models\\User'),
(27,32,'App\\Models\\User'),
(28,32,'App\\Models\\User'),
(29,32,'App\\Models\\User'),
(30,32,'App\\Models\\User'),
(31,32,'App\\Models\\User');
/*!40000 ALTER TABLE `permission_user` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `permissions`
--

DROP TABLE IF EXISTS `permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `permissions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) NOT NULL,
  `display_name` varchar(191) DEFAULT NULL,
  `description` varchar(191) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `permissions_name_unique` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=32 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `permissions`
--

LOCK TABLES `permissions` WRITE;
/*!40000 ALTER TABLE `permissions` DISABLE KEYS */;
INSERT INTO `permissions` VALUES
(1,'users-create','Create Users','Create Users','2026-06-22 17:04:42','2026-06-22 17:04:42'),
(2,'users-read','Read Users','Read Users','2026-06-22 17:04:42','2026-06-22 17:04:42'),
(3,'users-update','Update Users','Update Users','2026-06-22 17:04:42','2026-06-22 17:04:42'),
(4,'users-delete','Delete Users','Delete Users','2026-06-22 17:04:42','2026-06-22 17:04:42'),
(5,'payments-create','Create Payments','Create Payments','2026-06-22 17:04:42','2026-06-22 17:04:42'),
(6,'payments-read','Read Payments','Read Payments','2026-06-22 17:04:42','2026-06-22 17:04:42'),
(7,'payments-update','Update Payments','Update Payments','2026-06-22 17:04:42','2026-06-22 17:04:42'),
(8,'payments-delete','Delete Payments','Delete Payments','2026-06-22 17:04:42','2026-06-22 17:04:42'),
(9,'profile-read','Read Profile','Read Profile','2026-06-22 17:04:42','2026-06-22 17:04:42'),
(10,'profile-update','Update Profile','Update Profile','2026-06-22 17:04:42','2026-06-22 17:04:42'),
(11,'profile-delete','Delete Profile','Delete Profile','2026-06-22 17:04:42','2026-06-22 17:04:42'),
(12,'profile-create','Create Profile','Create Profile','2026-06-22 17:04:42','2026-06-22 17:04:42'),
(19,'programs.create','Create programs','Create internship / training programs (draft until approved)','2026-08-26 18:26:56','2026-08-26 18:26:56'),
(20,'programs.read','View programs','View programs in the dashboard','2026-08-26 18:26:56','2026-08-26 18:26:56'),
(21,'programs.update','Update programs','Edit program details (not publish)','2026-08-26 18:26:56','2026-08-26 18:26:56'),
(22,'programs.delete','Delete programs','Delete programs','2026-08-26 18:26:56','2026-08-26 18:26:56'),
(23,'programs.approve','Approve programs','Publish programs for public display','2026-08-26 18:26:56','2026-08-26 18:26:56'),
(24,'settings.own','Own settings','Edit personal dashboard settings','2026-08-26 18:26:56','2026-08-26 18:26:56'),
(25,'site-settings.manage','Site settings','Manage website / LMIS settings','2026-08-26 18:26:56','2026-08-26 18:26:56'),
(26,'profile.own','Own profile','View and edit own staff profile','2026-08-26 18:26:56','2026-08-26 18:26:56'),
(27,'clients.read','View clients','View client records and inbound inquiries','2026-08-26 18:59:56','2026-08-26 18:59:56'),
(28,'clients.create','Create clients','Create client records','2026-08-26 18:59:56','2026-08-26 18:59:56'),
(29,'clients.update','Update clients','Edit client records','2026-08-26 18:59:56','2026-08-26 18:59:56'),
(30,'clients.delete','Delete clients','Delete client records','2026-08-26 18:59:56','2026-08-26 18:59:56'),
(31,'clients.upload','Import clients','Import client / inquiry lists','2026-08-26 18:59:56','2026-08-26 18:59:56');
/*!40000 ALTER TABLE `permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `personal_access_tokens`
--

DROP TABLE IF EXISTS `personal_access_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(191) NOT NULL,
  `tokenable_id` bigint(20) unsigned NOT NULL,
  `name` varchar(191) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `personal_access_tokens`
--

LOCK TABLES `personal_access_tokens` WRITE;
/*!40000 ALTER TABLE `personal_access_tokens` DISABLE KEYS */;
INSERT INTO `personal_access_tokens` VALUES
(3,'App\\Models\\User',1,'api-client','1f8670ddc7ad56f211960d6aab18592e431da3dad7729998335633c68234238a','[\"*\"]','2026-12-01 20:13:28',NULL,'2026-10-16 00:06:28','2026-12-01 20:13:28'),
(4,'App\\Models\\User',49,'kayise-os:setup','5111eeb8cef9a16e5a70c11294ebc00a1729933198db9136dc3a4068de5802e9','[\"*\"]','2026-10-16 00:26:50',NULL,'2026-10-16 00:26:45','2026-10-16 00:26:50');
/*!40000 ALTER TABLE `personal_access_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `photos`
--

DROP TABLE IF EXISTS `photos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `photos` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(10) unsigned DEFAULT NULL,
  `description` text DEFAULT NULL,
  `path` varchar(191) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `photos_user_id_foreign` (`user_id`),
  CONSTRAINT `photos_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=54 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `photos`
--

LOCK TABLES `photos` WRITE;
/*!40000 ALTER TABLE `photos` DISABLE KEYS */;
INSERT INTO `photos` VALUES
(1,1,'','images/gallery/digital-skills-experience-hackathon/2b8bd467-d9d8-4486-a5c2-b53fb94b069c.JPG','2026-08-17 18:39:41','2026-08-17 18:39:41'),
(2,1,'','images/gallery/digital-skills-experience-hackathon/08bd6a8c-b212-4ced-bf3c-5ded00843659.JPG','2026-08-17 18:39:41','2026-08-17 18:39:41'),
(3,1,'','images/gallery/digital-skills-experience-hackathon/16bebcd8-e240-4f32-bdef-89749fc2cfba.JPG','2026-08-17 18:39:41','2026-08-17 18:39:41'),
(4,1,'','images/gallery/digital-skills-experience-hackathon/908d9f3f-2a85-4cfd-b4a2-c6c7209aa49e.JPG','2026-08-17 18:39:41','2026-08-17 18:39:41'),
(5,1,'','images/gallery/digital-skills-experience-hackathon/25164144-161c-4f9c-87ae-0720a696007b.JPG','2026-08-17 18:39:41','2026-08-17 18:39:41'),
(6,1,'','images/gallery/digital-skills-experience-hackathon/98408193-c60a-4584-aaef-1253923f0f1e.JPG','2026-08-17 18:39:41','2026-08-17 18:39:41'),
(7,1,'','images/gallery/digital-skills-experience-hackathon/ce749519-24d4-45e7-b91f-323a2c5c7246.JPG','2026-08-17 18:39:41','2026-08-17 18:39:41'),
(8,1,'','images/gallery/digital-skills-experience-hackathon/d56eeaca-4d5a-4081-a457-ed06ff6d4aa0.JPG','2026-08-17 18:39:41','2026-08-17 18:39:41'),
(9,1,'','images/gallery/digital-skills-experience-hackathon/f86c2063-4b3d-4ad2-bfb8-625412d9cd42.JPG','2026-08-17 18:39:41','2026-08-17 18:39:41'),
(10,1,'','images/gallery/ump-vice-chancellor-inauguration/IMG_5164.jpg','2026-08-17 20:16:05','2026-08-20 16:30:28'),
(11,1,'','images/gallery/ump-vice-chancellor-inauguration/IMG_5167.jpg','2026-08-17 20:16:05','2026-08-20 16:30:28'),
(12,1,'','images/gallery/ump-vice-chancellor-inauguration/IMG_5184.jpg','2026-08-17 20:16:05','2026-08-20 16:30:28'),
(13,1,'','images/gallery/ump-vice-chancellor-inauguration/IMG_5186.jpg','2026-08-17 20:16:05','2026-08-20 16:30:28'),
(14,1,'','images/gallery/electrical-engineering-tvet-wil/315542916_539853984817585_1301454589993731756_n.jpg','2026-08-26 18:33:02','2026-08-26 18:33:02'),
(15,1,'','images/gallery/electrical-engineering-tvet-wil/315747933_539853951484255_6342118499849064502_n.jpg','2026-08-26 18:33:02','2026-08-26 18:33:02'),
(16,1,'','images/gallery/electrical-engineering-tvet-wil/328683738_670750258069637_8948008525544162933_n.jpg','2026-08-26 18:33:02','2026-08-26 18:33:02'),
(17,1,'','images/gallery/electrical-engineering-tvet-wil/339628844_593481289384820_1408594051752137324_n.jpg','2026-08-26 18:33:02','2026-08-26 18:33:02'),
(18,1,'','images/gallery/electrical-engineering-tvet-wil/340640216_173722112229861_4916638929939262486_n-1.jpg','2026-08-26 18:33:02','2026-08-26 18:33:02'),
(19,1,'','images/gallery/electrical-engineering-tvet-wil/340765074_788172082871720_516820811020368128_n.jpg','2026-08-26 18:33:02','2026-08-26 18:33:02'),
(20,1,'','images/gallery/electrical-engineering-tvet-wil/340903899_3488284168110487_1861838173762232376_n.jpg','2026-08-26 18:33:02','2026-08-26 18:33:02'),
(21,1,'','images/gallery/electrical-engineering-tvet-wil/341011769_981038812844103_721137616425253595_n.jpg','2026-08-26 18:33:02','2026-08-26 18:33:02'),
(22,1,'','images/gallery/electrical-engineering-tvet-wil/341012376_254922147026820_3590751522559198277_n.jpg','2026-08-26 18:33:02','2026-08-26 18:33:02'),
(23,1,'','images/gallery/electrical-engineering-tvet-wil/341259179_2814171865396903_4418575516282473478_n.jpg','2026-08-26 18:33:02','2026-08-26 18:33:02'),
(24,1,'','images/gallery/seta-skills-summit/IMG_0267.jpg','2026-08-26 18:35:03','2026-08-26 18:35:03'),
(25,1,'','images/gallery/seta-skills-summit/IMG_0284.jpg','2026-08-26 18:35:03','2026-08-26 18:35:03'),
(26,1,'','images/gallery/seta-skills-summit/IMG_0291.jpg','2026-08-26 18:35:03','2026-08-26 18:35:03'),
(27,1,'','images/gallery/seta-skills-summit/IMG_0294.jpg','2026-08-26 18:35:03','2026-08-26 18:35:03'),
(28,1,'','images/gallery/seta-skills-summit/IMG_0296.jpg','2026-08-26 18:35:03','2026-08-26 18:35:03'),
(29,1,'','images/gallery/seta-skills-summit/WhatsApp Image 2024-04-23 at 15.53.51.jpg','2026-08-26 18:35:03','2026-08-26 18:35:03'),
(30,1,'','images/gallery/seta-skills-summit/WhatsApp Image 2024-04-23 at 15.53.52.jpg','2026-08-26 18:35:03','2026-08-26 18:35:03'),
(31,1,'','images/gallery/seta-skills-summit/WhatsApp Image 2024-04-23 at 15.54.00.jpg','2026-08-26 18:35:03','2026-08-26 18:35:03'),
(32,1,'','images/gallery/seta-skills-summit/WhatsApp Image 2024-04-23 at 15.54.01.jpg','2026-08-26 18:35:03','2026-08-26 18:35:03'),
(33,1,'','images/gallery/seta-skills-summit/WhatsApp Image 2024-04-23 at 15.54.03.jpg','2026-08-26 18:35:03','2026-08-26 18:35:03'),
(34,1,'','images/gallery/hackathon-tvet-2025/IMG_0697.jpg','2026-08-26 18:36:59','2026-08-26 18:36:59'),
(35,1,'','images/gallery/hackathon-tvet-2025/IMG_0707.jpg','2026-08-26 18:36:59','2026-08-26 18:36:59'),
(36,1,'','images/gallery/hackathon-tvet-2025/IMG_0719.jpg','2026-08-26 18:36:59','2026-08-26 18:36:59'),
(37,1,'','images/gallery/hackathon-tvet-2025/IMG_0808.jpg','2026-08-26 18:36:59','2026-08-26 18:36:59'),
(38,1,'','images/gallery/hackathon-tvet-2025/IMG_0814.jpg','2026-08-26 18:36:59','2026-08-26 18:36:59'),
(39,1,'','images/gallery/hackathon-tvet-2025/IMG_0819.jpg','2026-08-26 18:36:59','2026-08-26 18:36:59'),
(40,1,'','images/gallery/hackathon-tvet-2025/IMG_0823.jpg','2026-08-26 18:36:59','2026-08-26 18:36:59'),
(41,1,'','images/gallery/hackathon-tvet-2025/IMG_0824.jpg','2026-08-26 18:36:59','2026-08-26 18:36:59'),
(42,1,'','images/gallery/hackathon-tvet-2025/IMG_0833.jpg','2026-08-26 18:36:59','2026-08-26 18:36:59'),
(43,1,'','images/gallery/hackathon-tvet-2025/IMG_0834.jpg','2026-08-26 18:36:59','2026-08-26 18:36:59'),
(44,1,'','images/gallery/hackathon-tvet-2025/IMG_0850.jpg','2026-08-26 18:36:59','2026-08-26 18:36:59'),
(45,1,'','images/gallery/hackathon-tvet-2025/IMG_0851.jpg','2026-08-26 18:36:59','2026-08-26 18:36:59'),
(46,1,'','images/gallery/hackathon-tvet-2025/IMG_0859.jpg','2026-08-26 18:36:59','2026-08-26 18:36:59'),
(47,1,'','images/gallery/hackathon-tvet-2025/IMG_0860.jpg','2026-08-26 18:36:59','2026-08-26 18:36:59'),
(48,1,'','images/gallery/hackathon-tvet-2025/IMG_0865.jpg','2026-08-26 18:36:59','2026-08-26 18:36:59'),
(49,1,'','images/gallery/hackathon-tvet-2025/IMG_0983.jpg','2026-08-26 18:36:59','2026-08-26 18:36:59'),
(50,1,'','images/gallery/hackathon-tvet-2025/IMG_0984.jpg','2026-08-26 18:36:59','2026-08-26 18:36:59'),
(51,1,'','images/gallery/hackathon-tvet-2025/IMG_0985.jpg','2026-08-26 18:36:59','2026-08-26 18:36:59'),
(52,1,'','images/gallery/hackathon-tvet-2025/IMG_1027.jpg','2026-08-26 18:36:59','2026-08-26 18:36:59'),
(53,1,'','images/gallery/hackathon-tvet-2025/IMG_1028.jpg','2026-08-26 18:36:59','2026-08-26 18:36:59');
/*!40000 ALTER TABLE `photos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `post_categories`
--

DROP TABLE IF EXISTS `post_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `post_categories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `cat_id` varchar(191) NOT NULL,
  `category_name` varchar(191) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `post_categories`
--

LOCK TABLES `post_categories` WRITE;
/*!40000 ALTER TABLE `post_categories` DISABLE KEYS */;
/*!40000 ALTER TABLE `post_categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `products` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) NOT NULL,
  `slug` varchar(191) NOT NULL,
  `description` text NOT NULL,
  `status` varchar(191) NOT NULL DEFAULT 'available',
  `icon_color` varchar(191) NOT NULL DEFAULT 'green',
  `features` text DEFAULT NULL,
  `cta_text` varchar(191) NOT NULL DEFAULT 'Learn More',
  `cta_route` varchar(191) DEFAULT NULL,
  `show_on_frontend` tinyint(1) NOT NULL DEFAULT 1,
  `display_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `products_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `products`
--

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` VALUES
(1,'KIT Accounting','kit-accounting','Comprehensive accounting software for businesses of all sizes','available','green','[\"Invoice Management & Tracking\",\"Financial Reporting & Analytics\",\"Expense Tracking\"]','Learn More','contact',1,1,'2026-06-24 18:35:03','2026-06-24 18:35:03'),
(2,'QR Code Generator','qr-code-generator','Generate QR codes for various business needs and applications','available','blue','[\"Multiple QR Code Types\",\"Customizable Design & Colors\",\"High-Quality Export Options\"]','Generate QR Code','qr-code-generator',1,2,'2026-06-24 18:35:03','2026-06-24 18:35:03'),
(3,'Asset Management','asset-management','Track and manage company assets efficiently','coming_soon','purple',NULL,'Learn More','contact',0,3,'2026-06-24 18:35:03','2026-06-24 18:35:03'),
(4,'Project Management','project-management','Streamline project workflows and collaboration','coming_soon','indigo',NULL,'Learn More','contact',0,4,'2026-06-24 18:35:03','2026-06-24 18:35:03'),
(5,'Document Management','document-management','Organize and manage documents securely','coming_soon','teal',NULL,'Learn More','contact',0,5,'2026-06-24 18:35:03','2026-06-24 18:35:03');
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `quotations`
--

DROP TABLE IF EXISTS `quotations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `quotations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(10) unsigned DEFAULT NULL,
  `quotation_no` varchar(191) NOT NULL DEFAULT 'QAIueIH',
  `job_type` varchar(191) DEFAULT NULL,
  `total_price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `vat` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total_vat` decimal(10,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `quotations_quotation_no_unique` (`quotation_no`),
  KEY `quotations_user_id_foreign` (`user_id`),
  CONSTRAINT `quotations_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `quotations`
--

LOCK TABLES `quotations` WRITE;
/*!40000 ALTER TABLE `quotations` DISABLE KEYS */;
/*!40000 ALTER TABLE `quotations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `role_user`
--

DROP TABLE IF EXISTS `role_user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `role_user` (
  `role_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `user_type` varchar(191) NOT NULL,
  PRIMARY KEY (`user_id`,`role_id`,`user_type`),
  KEY `role_user_role_id_foreign` (`role_id`),
  CONSTRAINT `role_user_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `role_user`
--

LOCK TABLES `role_user` WRITE;
/*!40000 ALTER TABLE `role_user` DISABLE KEYS */;
INSERT INTO `role_user` VALUES
(1,1,'App\\Models\\User'),
(1,2,'App\\Models\\User'),
(1,3,'App\\Models\\User'),
(1,4,'App\\Models\\User'),
(4,6,'App\\Models\\User'),
(4,10,'App\\Models\\User'),
(4,11,'App\\Models\\User'),
(4,12,'App\\Models\\User'),
(4,13,'App\\Models\\User'),
(6,13,'App\\Models\\User'),
(4,14,'App\\Models\\User'),
(4,15,'App\\Models\\User'),
(4,16,'App\\Models\\User'),
(4,17,'App\\Models\\User'),
(4,18,'App\\Models\\User'),
(4,19,'App\\Models\\User'),
(4,20,'App\\Models\\User'),
(4,21,'App\\Models\\User'),
(4,22,'App\\Models\\User'),
(4,23,'App\\Models\\User'),
(6,27,'App\\Models\\User'),
(6,28,'App\\Models\\User'),
(6,29,'App\\Models\\User'),
(6,30,'App\\Models\\User'),
(4,31,'App\\Models\\User'),
(6,32,'App\\Models\\User'),
(4,34,'App\\Models\\User'),
(4,35,'App\\Models\\User'),
(1,40,'App\\Models\\User'),
(1,41,'App\\Models\\User'),
(4,43,'App\\Models\\User'),
(4,44,'App\\Models\\User'),
(1,47,'App\\Models\\User'),
(1,48,'App\\Models\\User'),
(1,49,'App\\Models\\User'),
(4,50,'App\\Models\\User'),
(4,51,'App\\Models\\User'),
(4,52,'App\\Models\\User'),
(4,54,'App\\Models\\User'),
(4,56,'App\\Models\\User'),
(4,57,'App\\Models\\User'),
(4,58,'App\\Models\\User');
/*!40000 ALTER TABLE `role_user` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `roles` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) NOT NULL,
  `display_name` varchar(191) DEFAULT NULL,
  `description` varchar(191) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_name_unique` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `roles`
--

LOCK TABLES `roles` WRITE;
/*!40000 ALTER TABLE `roles` DISABLE KEYS */;
INSERT INTO `roles` VALUES
(1,'admin','Admin','Admin','2026-06-22 17:04:42','2026-06-22 17:04:42'),
(2,'business','Business','Business','2026-06-22 17:04:42','2026-06-22 17:04:42'),
(3,'client','Client','Client','2026-06-22 17:04:42','2026-06-22 17:04:42'),
(4,'applicant','Applicant','Applicant','2026-06-22 17:04:42','2026-06-22 17:04:42'),
(5,'student','Student','Student','2026-06-22 17:04:42','2026-06-22 17:04:42'),
(6,'staff','Staff','Internal staff member with tailored dashboard access','2026-08-26 17:50:18','2026-08-26 17:50:18');
/*!40000 ALTER TABLE `roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `service_addons`
--

DROP TABLE IF EXISTS `service_addons`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `service_addons` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `service_tier_id` bigint(20) unsigned NOT NULL,
  `name` varchar(191) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `pricing_type` varchar(16) NOT NULL DEFAULT 'fixed',
  `unit_label` varchar(191) DEFAULT NULL,
  `min_qty` int(10) unsigned DEFAULT NULL,
  `max_qty` int(10) unsigned DEFAULT NULL,
  `sort_order` int(10) unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `service_addons_service_tier_id_foreign` (`service_tier_id`),
  CONSTRAINT `service_addons_service_tier_id_foreign` FOREIGN KEY (`service_tier_id`) REFERENCES `service_tiers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `service_addons`
--

LOCK TABLES `service_addons` WRITE;
/*!40000 ALTER TABLE `service_addons` DISABLE KEYS */;
/*!40000 ALTER TABLE `service_addons` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `service_package_features`
--

DROP TABLE IF EXISTS `service_package_features`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `service_package_features` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `service_package_id` bigint(20) unsigned NOT NULL,
  `feature` text NOT NULL,
  `sort_order` int(10) unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `service_package_features_service_package_id_foreign` (`service_package_id`),
  CONSTRAINT `service_package_features_service_package_id_foreign` FOREIGN KEY (`service_package_id`) REFERENCES `service_packages` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `service_package_features`
--

LOCK TABLES `service_package_features` WRITE;
/*!40000 ALTER TABLE `service_package_features` DISABLE KEYS */;
/*!40000 ALTER TABLE `service_package_features` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `service_packages`
--

DROP TABLE IF EXISTS `service_packages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `service_packages` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `service_tier_id` bigint(20) unsigned NOT NULL,
  `name` varchar(191) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `description` text DEFAULT NULL,
  `sort_order` int(10) unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `service_packages_service_tier_id_foreign` (`service_tier_id`),
  CONSTRAINT `service_packages_service_tier_id_foreign` FOREIGN KEY (`service_tier_id`) REFERENCES `service_tiers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `service_packages`
--

LOCK TABLES `service_packages` WRITE;
/*!40000 ALTER TABLE `service_packages` DISABLE KEYS */;
/*!40000 ALTER TABLE `service_packages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `service_tier_pages`
--

DROP TABLE IF EXISTS `service_tier_pages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `service_tier_pages` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `service_tier_id` bigint(20) unsigned NOT NULL,
  `meta_title` varchar(191) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `hero_heading` varchar(191) DEFAULT NULL,
  `hero_subheading` text DEFAULT NULL,
  `body` longtext DEFAULT NULL,
  `sections` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`sections`)),
  `primary_cta_label` varchar(191) DEFAULT NULL,
  `primary_cta_href` varchar(191) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `service_tier_pages_service_tier_id_unique` (`service_tier_id`),
  CONSTRAINT `service_tier_pages_service_tier_id_foreign` FOREIGN KEY (`service_tier_id`) REFERENCES `service_tiers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=25 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `service_tier_pages`
--

LOCK TABLES `service_tier_pages` WRITE;
/*!40000 ALTER TABLE `service_tier_pages` DISABLE KEYS */;
INSERT INTO `service_tier_pages` VALUES
(1,1,NULL,NULL,'Software Development','Tailored for small businesses.','Custom software solutions tailored to your business needs. We develop enterprise applications, APIs, and integration solutions that drive efficiency and growth.',NULL,'Contact us','http://127.0.0.1:8000/contact','2026-06-22 17:04:23','2026-06-22 17:04:23'),
(2,2,NULL,NULL,'Software Development — Medium','Packages and add-ons for growing teams.','Custom software solutions tailored to your business needs. We develop enterprise applications, APIs, and integration solutions that drive efficiency and growth.',NULL,'View packages','#packages','2026-06-22 17:04:23','2026-06-22 17:04:23'),
(3,3,NULL,NULL,'Software Development — Enterprise','Tender-based and custom engagements.','Custom software solutions tailored to your business needs. We develop enterprise applications, APIs, and integration solutions that drive efficiency and growth.',NULL,'Request a quote','http://127.0.0.1:8000/contact','2026-06-22 17:04:23','2026-06-22 17:04:23'),
(4,4,NULL,NULL,'Web Development','Tailored for small businesses.','Our company specializes in creating contemporary and adaptable websites. You can view our available packages listed below.',NULL,'Contact us','http://127.0.0.1:8000/contact','2026-06-22 17:04:23','2026-06-22 17:04:23'),
(5,5,NULL,NULL,'Web Development — Medium','Packages and add-ons for growing teams.','Our company specializes in creating contemporary and adaptable websites. You can view our available packages listed below.',NULL,'View packages','#packages','2026-06-22 17:04:23','2026-06-22 17:04:23'),
(6,6,NULL,NULL,'Web Development — Enterprise','Tender-based and custom engagements.','Our company specializes in creating contemporary and adaptable websites. You can view our available packages listed below.',NULL,'Request a quote','http://127.0.0.1:8000/contact','2026-06-22 17:04:23','2026-06-22 17:04:23'),
(7,7,NULL,NULL,'IT Consulting','Tailored for small businesses.','Strategic IT consulting services to help your business optimize technology infrastructure, plan digital transformation, and maximize operational efficiency.',NULL,'Contact us','http://127.0.0.1:8000/contact','2026-06-22 17:04:23','2026-06-22 17:04:23'),
(8,8,NULL,NULL,'IT Consulting — Medium','Packages and add-ons for growing teams.','Strategic IT consulting services to help your business optimize technology infrastructure, plan digital transformation, and maximize operational efficiency.',NULL,'View packages','#packages','2026-06-22 17:04:23','2026-06-22 17:04:23'),
(9,9,NULL,NULL,'IT Consulting — Enterprise','Tender-based and custom engagements.','Strategic IT consulting services to help your business optimize technology infrastructure, plan digital transformation, and maximize operational efficiency.',NULL,'Request a quote','http://127.0.0.1:8000/contact','2026-06-22 17:04:23','2026-06-22 17:04:23'),
(10,10,NULL,NULL,'Tech Support','Tailored for small businesses.','We offer support to companies and customers when they have problems using tech equipment, software, and/or services.',NULL,'Contact us','http://127.0.0.1:8000/contact','2026-06-22 17:04:23','2026-06-22 17:04:23'),
(11,11,NULL,NULL,'Tech Support — Medium','Packages and add-ons for growing teams.','We offer support to companies and customers when they have problems using tech equipment, software, and/or services.',NULL,'View packages','#packages','2026-06-22 17:04:23','2026-06-22 17:04:23'),
(12,12,NULL,NULL,'Tech Support — Enterprise','Tender-based and custom engagements.','We offer support to companies and customers when they have problems using tech equipment, software, and/or services.',NULL,'Request a quote','http://127.0.0.1:8000/contact','2026-06-22 17:04:23','2026-06-22 17:04:23'),
(13,13,NULL,NULL,'4IR Skills Training','Tailored for small businesses.','We provide 4th Industrial Revolution skills training programmes',NULL,'Contact us','http://127.0.0.1:8000/contact','2026-06-22 17:04:23','2026-06-22 17:04:23'),
(14,14,NULL,NULL,'4IR Skills Training — Medium','Packages and add-ons for growing teams.','We provide 4th Industrial Revolution skills training programmes',NULL,'View packages','#packages','2026-06-22 17:04:23','2026-06-22 17:04:23'),
(15,15,NULL,NULL,'4IR Skills Training — Enterprise','Tender-based and custom engagements.','We provide 4th Industrial Revolution skills training programmes',NULL,'Request a quote','http://127.0.0.1:8000/contact','2026-06-22 17:04:23','2026-06-22 17:04:23'),
(16,16,NULL,NULL,'Cloud Hosting Services','Tailored for small businesses.','Comprehensive cloud hosting solutions on Microsoft Azure, Amazon AWS, and other leading platforms. We help you migrate, manage, and optimize your cloud infrastructure.',NULL,'Contact us','http://127.0.0.1:8000/contact','2026-06-22 17:04:23','2026-06-22 17:04:23'),
(17,17,NULL,NULL,'Cloud Hosting Services — Medium','Packages and add-ons for growing teams.','Comprehensive cloud hosting solutions on Microsoft Azure, Amazon AWS, and other leading platforms. We help you migrate, manage, and optimize your cloud infrastructure.',NULL,'View packages','#packages','2026-06-22 17:04:23','2026-06-22 17:04:23'),
(18,18,NULL,NULL,'Cloud Hosting Services — Enterprise','Tender-based and custom engagements.','Comprehensive cloud hosting solutions on Microsoft Azure, Amazon AWS, and other leading platforms. We help you migrate, manage, and optimize your cloud infrastructure.',NULL,'Request a quote','http://127.0.0.1:8000/contact','2026-06-22 17:04:23','2026-06-22 17:04:23'),
(19,19,NULL,NULL,'Data Backup & Recovery','Tailored for small businesses.','Professional data backup, recovery, and cleaning services. We protect your critical data with automated backups and provide fast recovery solutions when disaster strikes.',NULL,'Contact us','http://127.0.0.1:8000/contact','2026-06-22 17:04:23','2026-06-22 17:04:23'),
(20,20,NULL,NULL,'Data Backup & Recovery — Medium','Packages and add-ons for growing teams.','Professional data backup, recovery, and cleaning services. We protect your critical data with automated backups and provide fast recovery solutions when disaster strikes.',NULL,'View packages','#packages','2026-06-22 17:04:23','2026-06-22 17:04:23'),
(21,21,NULL,NULL,'Data Backup & Recovery — Enterprise','Tender-based and custom engagements.','Professional data backup, recovery, and cleaning services. We protect your critical data with automated backups and provide fast recovery solutions when disaster strikes.',NULL,'Request a quote','http://127.0.0.1:8000/contact','2026-06-22 17:04:23','2026-06-22 17:04:23'),
(22,22,NULL,NULL,'Networking','Tailored for small businesses.','Complete networking solutions including network design, installation, configuration, and maintenance. We ensure reliable connectivity and optimal performance for your business.',NULL,'Contact us','http://127.0.0.1:8000/contact','2026-06-22 17:04:23','2026-06-22 17:04:23'),
(23,23,NULL,NULL,'Networking — Medium','Packages and add-ons for growing teams.','Complete networking solutions including network design, installation, configuration, and maintenance. We ensure reliable connectivity and optimal performance for your business.',NULL,'View packages','#packages','2026-06-22 17:04:23','2026-06-22 17:04:23'),
(24,24,NULL,NULL,'Networking — Enterprise','Tender-based and custom engagements.','Complete networking solutions including network design, installation, configuration, and maintenance. We ensure reliable connectivity and optimal performance for your business.',NULL,'Request a quote','http://127.0.0.1:8000/contact','2026-06-22 17:04:23','2026-06-22 17:04:23');
/*!40000 ALTER TABLE `service_tier_pages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `service_tier_prices`
--

DROP TABLE IF EXISTS `service_tier_prices`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `service_tier_prices` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `service_tier_id` bigint(20) unsigned NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `service_tier_prices_service_tier_id_foreign` (`service_tier_id`),
  CONSTRAINT `service_tier_prices_service_tier_id_foreign` FOREIGN KEY (`service_tier_id`) REFERENCES `service_tiers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `service_tier_prices`
--

LOCK TABLES `service_tier_prices` WRITE;
/*!40000 ALTER TABLE `service_tier_prices` DISABLE KEYS */;
/*!40000 ALTER TABLE `service_tier_prices` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `service_tiers`
--

DROP TABLE IF EXISTS `service_tiers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `service_tiers` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `service_id` bigint(20) unsigned NOT NULL,
  `tier_key` varchar(32) NOT NULL,
  `label` varchar(191) DEFAULT NULL,
  `pricing_mode` varchar(32) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `service_tiers_service_id_tier_key_unique` (`service_id`,`tier_key`),
  CONSTRAINT `service_tiers_service_id_foreign` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=25 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `service_tiers`
--

LOCK TABLES `service_tiers` WRITE;
/*!40000 ALTER TABLE `service_tiers` DISABLE KEYS */;
INSERT INTO `service_tiers` VALUES
(1,1,'small','Small business','fixed','2026-06-22 17:04:23','2026-06-22 17:04:23'),
(2,1,'medium','Medium business','packages','2026-06-22 17:04:23','2026-06-22 17:04:23'),
(3,1,'enterprise','Enterprise','quote','2026-06-22 17:04:23','2026-06-22 17:04:23'),
(4,2,'small','Small business','fixed','2026-06-22 17:04:23','2026-06-22 17:04:23'),
(5,2,'medium','Medium business','packages','2026-06-22 17:04:23','2026-06-22 17:04:23'),
(6,2,'enterprise','Enterprise','quote','2026-06-22 17:04:23','2026-06-22 17:04:23'),
(7,3,'small','Small business','fixed','2026-06-22 17:04:23','2026-06-22 17:04:23'),
(8,3,'medium','Medium business','packages','2026-06-22 17:04:23','2026-06-22 17:04:23'),
(9,3,'enterprise','Enterprise','quote','2026-06-22 17:04:23','2026-06-22 17:04:23'),
(10,4,'small','Small business','fixed','2026-06-22 17:04:23','2026-06-22 17:04:23'),
(11,4,'medium','Medium business','packages','2026-06-22 17:04:23','2026-06-22 17:04:23'),
(12,4,'enterprise','Enterprise','quote','2026-06-22 17:04:23','2026-06-22 17:04:23'),
(13,5,'small','Small business','fixed','2026-06-22 17:04:23','2026-06-22 17:04:23'),
(14,5,'medium','Medium business','packages','2026-06-22 17:04:23','2026-06-22 17:04:23'),
(15,5,'enterprise','Enterprise','quote','2026-06-22 17:04:23','2026-06-22 17:04:23'),
(16,6,'small','Small business','fixed','2026-06-22 17:04:23','2026-06-22 17:04:23'),
(17,6,'medium','Medium business','packages','2026-06-22 17:04:23','2026-06-22 17:04:23'),
(18,6,'enterprise','Enterprise','quote','2026-06-22 17:04:23','2026-06-22 17:04:23'),
(19,7,'small','Small business','fixed','2026-06-22 17:04:23','2026-06-22 17:04:23'),
(20,7,'medium','Medium business','packages','2026-06-22 17:04:23','2026-06-22 17:04:23'),
(21,7,'enterprise','Enterprise','quote','2026-06-22 17:04:23','2026-06-22 17:04:23'),
(22,8,'small','Small business','fixed','2026-06-22 17:04:23','2026-06-22 17:04:23'),
(23,8,'medium','Medium business','packages','2026-06-22 17:04:23','2026-06-22 17:04:23'),
(24,8,'enterprise','Enterprise','quote','2026-06-22 17:04:23','2026-06-22 17:04:23');
/*!40000 ALTER TABLE `service_tiers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `services`
--

DROP TABLE IF EXISTS `services`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `services` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `service_id` varchar(191) NOT NULL,
  `icon` varchar(191) DEFAULT NULL,
  `name` varchar(191) NOT NULL,
  `slug` varchar(191) NOT NULL,
  `description` text NOT NULL,
  `service_type` varchar(32) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `services_service_id_unique` (`service_id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `services`
--

LOCK TABLES `services` WRITE;
/*!40000 ALTER TABLE `services` DISABLE KEYS */;
INSERT INTO `services` VALUES
(1,'S001','software.svg','Software Development','software_development','Custom software solutions tailored to your business needs. We develop enterprise applications, APIs, and integration solutions that drive efficiency and growth.','dynamic',0.00,'2026-06-22 17:04:22','2026-06-22 17:04:22'),
(2,'S002','web.svg','Web Development','web_development','Our company specializes in creating contemporary and adaptable websites. You can view our available packages listed below.','dynamic',0.00,'2026-06-22 17:04:22','2026-06-22 17:04:22'),
(3,'S003','tele.svg','IT Consulting','it_consulting','Strategic IT consulting services to help your business optimize technology infrastructure, plan digital transformation, and maximize operational efficiency.','dynamic',0.00,'2026-06-22 17:04:22','2026-06-22 17:04:22'),
(4,'S004','tech.svg','Tech Support','tech_support','We offer support to companies and customers when they have problems using tech equipment, software, and/or services.','dynamic',0.00,'2026-06-22 17:04:22','2026-06-22 17:04:22'),
(5,'S005','4ir.svg','4IR Skills Training','4ir_skills_training','We provide 4th Industrial Revolution skills training programmes','dynamic',0.00,'2026-06-22 17:04:22','2026-06-22 17:04:22'),
(6,'S006','saas.svg','Cloud Hosting Services','cloud_hosting_services','Comprehensive cloud hosting solutions on Microsoft Azure, Amazon AWS, and other leading platforms. We help you migrate, manage, and optimize your cloud infrastructure.','dynamic',0.00,'2026-06-22 17:04:22','2026-06-22 17:04:22'),
(7,'S007','brand.svg','Data Backup & Recovery','data_backup_recovery','Professional data backup, recovery, and cleaning services. We protect your critical data with automated backups and provide fast recovery solutions when disaster strikes.','dynamic',0.00,'2026-06-22 17:04:22','2026-06-22 17:04:22'),
(8,'S008','tele.svg','Networking','networking','Complete networking solutions including network design, installation, configuration, and maintenance. We ensure reliable connectivity and optimal performance for your business.','dynamic',0.00,'2026-06-22 17:04:22','2026-06-22 17:04:22'),
(9,'S009','software.svg','Automation Transformation','automation_transformation','End-to-end business process automation and digital transformation services. We help organizations streamline workflows, reduce manual effort, and integrate intelligent automation across operations — from RPA and AI-assisted workflows to full enterprise digital transformation strategies.','dynamic',0.00,'2026-06-22 17:04:42','2026-06-22 17:04:42');
/*!40000 ALTER TABLE `services` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `site_settings`
--

DROP TABLE IF EXISTS `site_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `site_settings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `show_whatsapp_floating` tinyint(1) NOT NULL DEFAULT 1,
  `show_chatbot_floating` tinyint(1) NOT NULL DEFAULT 1,
  `lmis_enabled` tinyint(1) NOT NULL DEFAULT 0,
  `lmis_base_url` varchar(191) DEFAULT NULL,
  `lmis_api_token` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `site_settings`
--

LOCK TABLES `site_settings` WRITE;
/*!40000 ALTER TABLE `site_settings` DISABLE KEYS */;
INSERT INTO `site_settings` VALUES
(1,1,1,0,NULL,NULL,'2026-06-22 17:04:23','2026-06-22 17:04:23');
/*!40000 ALTER TABLE `site_settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `specializations`
--

DROP TABLE IF EXISTS `specializations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `specializations` (
  `spec_id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `occup_id` int(10) unsigned DEFAULT NULL,
  `u_id` int(10) unsigned DEFAULT NULL,
  `specialization_name` varchar(191) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`spec_id`),
  KEY `specializations_u_id_foreign` (`u_id`),
  KEY `specializations_occup_id_foreign` (`occup_id`),
  CONSTRAINT `specializations_occup_id_foreign` FOREIGN KEY (`occup_id`) REFERENCES `occupations` (`occup_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `specializations_u_id_foreign` FOREIGN KEY (`u_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=82 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `specializations`
--

LOCK TABLES `specializations` WRITE;
/*!40000 ALTER TABLE `specializations` DISABLE KEYS */;
INSERT INTO `specializations` VALUES
(1,1,NULL,'Software Architect',NULL,NULL),
(2,1,NULL,'Information Architect Software',NULL,NULL),
(3,1,NULL,'Software Designer',NULL,NULL),
(4,1,NULL,'Software Engineer',NULL,NULL),
(5,1,NULL,'ICT Risk Specialist',NULL,NULL),
(6,2,NULL,'Computer Systems/Service Engineer',NULL,NULL),
(7,2,NULL,'Systems Integrator',NULL,NULL),
(8,2,NULL,'Computer Systems Integrator',NULL,NULL),
(9,2,NULL,'Network Engineer',NULL,NULL),
(10,2,NULL,'Communications Analyst (Computers)',NULL,NULL),
(11,2,NULL,'Systems Engineer',NULL,NULL),
(12,2,NULL,'Network Support Engineer',NULL,NULL),
(13,2,NULL,'ICT Customer Support Officer',NULL,NULL),
(14,2,NULL,'Network Programmer/Analyst',NULL,NULL),
(15,2,NULL,'Computer Network Engineer',NULL,NULL),
(16,3,NULL,'Computer Analyst',NULL,NULL),
(17,3,NULL,'ICT Systems Contractor',NULL,NULL),
(18,3,NULL,'ICT Systems Coordinator',NULL,NULL),
(19,3,NULL,'Capacity Planner Computing',NULL,NULL),
(20,3,NULL,'LAN/WAN Consultant/Specialist',NULL,NULL),
(21,3,NULL,'ICT Systems Architect',NULL,NULL),
(22,3,NULL,'Systems Programmer',NULL,NULL),
(23,3,NULL,'Internet Consultant/Specialist',NULL,NULL),
(24,3,NULL,'ICT Systems Consultant',NULL,NULL),
(25,3,NULL,'ICT Business Systems Analyst',NULL,NULL),
(26,3,NULL,'ICT Systems Specialist',NULL,NULL),
(27,3,NULL,'ICT Systems Advisor',NULL,NULL),
(28,3,NULL,'ICT Systems Designer',NULL,NULL),
(29,3,NULL,'ICT Systems Strategist',NULL,NULL),
(30,4,NULL,'Management Consulting Specialist',NULL,NULL),
(32,4,NULL,'Technology Development Coordinator',NULL,NULL),
(33,4,NULL,'Operations Analyst',NULL,NULL),
(41,4,NULL,'Financial Systems Advisor',NULL,NULL),
(46,4,NULL,'Business Consultant',NULL,NULL),
(47,4,NULL,'Management Reporting Analyst',NULL,NULL),
(49,4,NULL,'E-commerce Programme Manager',NULL,NULL),
(50,5,NULL,'Internet Security Architect/Engineer/Consultant',NULL,NULL),
(51,5,NULL,'Security Administrator',NULL,NULL),
(52,5,NULL,'ICT Security Architect',NULL,NULL),
(53,5,NULL,'Database Security Expert',NULL,NULL),
(54,5,NULL,'Information Technology Security Manager',NULL,NULL),
(55,6,NULL,'Digital Media Specialist',NULL,NULL),
(56,6,NULL,'Multimedia Developer',NULL,NULL),
(57,6,NULL,'Graphical Programmer',NULL,NULL),
(58,6,NULL,'Computer Games Programmer',NULL,NULL),
(59,6,NULL,'Multimedia Programmer',NULL,NULL),
(60,6,NULL,'Animation Programmer',NULL,NULL),
(61,7,NULL,'Software Configuration/Licensing Specialist',NULL,NULL),
(62,7,NULL,'Designer(Hardware - Digital/Software)',NULL,NULL),
(63,7,NULL,'Architect (Applications/Call Center/Computing/Desktop/E-commerce)',NULL,NULL),
(64,7,NULL,'Education Systems Coordinator',NULL,NULL),
(65,7,NULL,'Computing (Development/Field) Engineer',NULL,NULL),
(66,7,NULL,'Cross Enterprise Integrator',NULL,NULL),
(67,7,NULL,'Engineer (Applications/Content/IT/Software/Systems/WAN)',NULL,NULL),
(68,7,NULL,'Architect (Enterprise/Internet/IT/Network/Software/Unix/Web)',NULL,NULL),
(69,7,NULL,'Database Designer',NULL,NULL),
(70,8,NULL,'ICT Developer',NULL,NULL),
(71,8,NULL,'ICT Programmer',NULL,NULL),
(72,8,NULL,'Applications Developer',NULL,NULL),
(73,9,NULL,'ICT/IT/Computer Service Manager',NULL,NULL),
(74,9,NULL,'ICT/IT/Computer Marketing Executive',NULL,NULL),
(75,9,NULL,'ICT/IT/Computer Support Manager',NULL,NULL),
(76,9,NULL,'Hardware Developer Manager',NULL,NULL),
(77,9,NULL,'ICT Project Director',NULL,NULL),
(78,9,NULL,'ICT/IT/Computer Operations Manager',NULL,NULL),
(79,10,NULL,'Computer Consultant',NULL,NULL),
(80,10,NULL,'Computer Software Support Consultant',NULL,NULL),
(81,10,NULL,'Computer Systems Consultant',NULL,NULL);
/*!40000 ALTER TABLE `specializations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `staff_invites`
--

DROP TABLE IF EXISTS `staff_invites`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `staff_invites` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `email` varchar(191) NOT NULL,
  `token` varchar(64) NOT NULL,
  `invited_by` int(10) unsigned DEFAULT NULL,
  `expires_at` timestamp NOT NULL,
  `accepted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `staff_invites_token_unique` (`token`),
  KEY `staff_invites_invited_by_foreign` (`invited_by`),
  KEY `staff_invites_email_index` (`email`),
  CONSTRAINT `staff_invites_invited_by_foreign` FOREIGN KEY (`invited_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `staff_invites`
--

LOCK TABLES `staff_invites` WRITE;
/*!40000 ALTER TABLE `staff_invites` DISABLE KEYS */;
INSERT INTO `staff_invites` VALUES
(1,'thapelo@kayiseit.com','eNSbI3aGh2SEPRz4fn1LlXRH6XdOOMclXLTEbhIMGn6DtiLV2JpvaFXqjXcqseEp',NULL,'2026-07-16 20:43:03',NULL,'2026-07-09 20:43:03','2026-07-09 20:43:03');
/*!40000 ALTER TABLE `staff_invites` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `staff_sales`
--

DROP TABLE IF EXISTS `staff_sales`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `staff_sales` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `employee_id` int(10) unsigned NOT NULL,
  `client_id` int(10) unsigned DEFAULT NULL,
  `amount` decimal(12,2) NOT NULL,
  `commission` decimal(12,2) DEFAULT NULL,
  `sale_date` date NOT NULL,
  `client_name` varchar(191) DEFAULT NULL,
  `notes` varchar(191) DEFAULT NULL,
  `recorded_by` int(10) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `staff_sales_recorded_by_foreign` (`recorded_by`),
  KEY `staff_sales_employee_id_sale_date_index` (`employee_id`,`sale_date`),
  KEY `staff_sales_sale_date_index` (`sale_date`),
  KEY `staff_sales_client_id_index` (`client_id`),
  CONSTRAINT `staff_sales_employee_id_foreign` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON DELETE CASCADE,
  CONSTRAINT `staff_sales_recorded_by_foreign` FOREIGN KEY (`recorded_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `staff_sales`
--

LOCK TABLES `staff_sales` WRITE;
/*!40000 ALTER TABLE `staff_sales` DISABLE KEYS */;
/*!40000 ALTER TABLE `staff_sales` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `subscriptions`
--

DROP TABLE IF EXISTS `subscriptions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `subscriptions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) NOT NULL,
  `email` varchar(191) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `subscriptions_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `subscriptions`
--

LOCK TABLES `subscriptions` WRITE;
/*!40000 ALTER TABLE `subscriptions` DISABLE KEYS */;
/*!40000 ALTER TABLE `subscriptions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `subservices`
--

DROP TABLE IF EXISTS `subservices`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `subservices` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `subserv_id` varchar(191) NOT NULL,
  `service_id` varchar(191) NOT NULL,
  `name` varchar(191) NOT NULL,
  `slug` varchar(191) NOT NULL,
  `icon` varchar(191) DEFAULT NULL,
  `subservice_type` enum('static','dynamic') NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `subservices_subserv_id_unique` (`subserv_id`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `subservices`
--

LOCK TABLES `subservices` WRITE;
/*!40000 ALTER TABLE `subservices` DISABLE KEYS */;
INSERT INTO `subservices` VALUES
(1,'subserv001','S001','WordPress One Page','wordpress_one_page','wordpress.png','static',1000.00,'2026-06-22 17:04:42','2026-06-22 17:04:42'),
(2,'subserv002','S001','WordPress Standard','wordpress_standard','wordpress.png','static',1000.00,'2026-06-22 17:04:42','2026-06-22 17:04:42'),
(3,'subserv004','S003','Tech Support','tech_support','tech.png','static',1000.00,'2026-06-22 17:04:42','2026-06-22 17:04:42'),
(4,'subserv005','S004','Coding','coding','coding.png','static',1000.00,'2026-06-22 17:04:42','2026-06-22 17:04:42'),
(5,'subserv006','S004','Robotics','robotics','robot.png','static',1000.00,'2026-06-22 17:04:42','2026-06-22 17:04:42'),
(6,'subserv007','S004','Cyber Security For SMEs','cyber_security_for_smes','cyber.png','static',1000.00,'2026-06-22 17:04:42','2026-06-22 17:04:42'),
(7,'subserv009','S004','Microsoft PowerPoint Advanced','microsoft_powerpoint_advanced','power.png','static',1000.00,'2026-06-22 17:04:42','2026-06-22 17:04:42'),
(8,'subserv010','S004','Microsoft Word Advanced','microsoft_word_advanced','word.png','static',1000.00,'2026-06-22 17:04:42','2026-06-22 17:04:42'),
(9,'subserv011','S004','Microsoft Excel Advanced','microsoft_excel_advanced','excel.png','static',1000.00,'2026-06-22 17:04:42','2026-06-22 17:04:42'),
(10,'subserv012','S004','Microsoft Office Hybrid','microsoft_office_hybrid','office.png','static',1000.00,'2026-06-22 17:04:42','2026-06-22 17:04:42'),
(11,'subserv013','S005','IT Integration Solution','it_integration_solution','inter.png','static',1000.00,'2026-06-22 17:04:42','2026-06-22 17:04:42'),
(12,'subserv014','S006','IT Outsourcing','it_outsourcing','out.png','static',1000.00,'2026-06-22 17:04:42','2026-06-22 17:04:42'),
(13,'subserv015','S007','Company Profile Design','company_profile_design','comp.png','static',1000.00,'2026-06-22 17:04:42','2026-06-22 17:04:42'),
(14,'subserv016','S008','Logo Design','logo design','log.png','static',500.00,'2026-06-22 17:04:42','2026-06-22 17:04:42');
/*!40000 ALTER TABLE `subservices` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `testimonials`
--

DROP TABLE IF EXISTS `testimonials`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `testimonials` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `icon` varchar(191) DEFAULT NULL,
  `name` varchar(191) NOT NULL,
  `ratings` varchar(191) NOT NULL,
  `testimony` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `testimonials`
--

LOCK TABLES `testimonials` WRITE;
/*!40000 ALTER TABLE `testimonials` DISABLE KEYS */;
INSERT INTO `testimonials` VALUES
(1,'gundo.jpg','Mudau Gundo','5','Great customer service and even better delivery. I was relly happy with the quality of their work.\n                           They are the best at what they do.',NULL,NULL),
(2,'Tshepiso.jpg','Tshepiso Pitsi','4','I recommend Kayise IT to everyone for IT solutions and needs.They have a dedicated team that knows\n                            what they are doing.',NULL,NULL),
(3,'Mduduzi.jpg','Mduduzi Magagula','5','It was way easier starting my business with the help of Kayise IT with their IT solutions and\n                            great marketing skills',NULL,NULL);
/*!40000 ALTER TABLE `testimonials` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_projects`
--

DROP TABLE IF EXISTS `user_projects`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_projects` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(10) unsigned NOT NULL,
  `title` varchar(191) NOT NULL,
  `description` text DEFAULT NULL,
  `status` enum('published','in_progress') NOT NULL DEFAULT 'in_progress',
  `live_url` varchar(191) DEFAULT NULL,
  `github_url` varchar(191) DEFAULT NULL,
  `gitlab_url` varchar(191) DEFAULT NULL,
  `bitbucket_url` varchar(191) DEFAULT NULL,
  `other_platform_label` varchar(191) DEFAULT NULL,
  `other_platform_url` varchar(191) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_projects_user_id_foreign` (`user_id`),
  CONSTRAINT `user_projects_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_projects`
--

LOCK TABLES `user_projects` WRITE;
/*!40000 ALTER TABLE `user_projects` DISABLE KEYS */;
INSERT INTO `user_projects` VALUES
(3,8,'FuelTrack - Fuel Administration System','A prototype fuel administration system that streamlines fuel requests and approvals between users and administrators. It features secure, role-based authentication — users submit requests stored in an SQLite database, while administrators manage, approve or reject them through a clean JavaFX interface.\r\n\r\nEvery new request automatically triggers an SMS notification to administrators via the BulkSMS API, ensuring real-time oversight. The result is a fast, organized and automated workflow that replaces manual fuel management.','published','https://thabangmagaele.vercel.app/projects.html','https://github.com/Thabang-Magaele/FuelTrack.git',NULL,NULL,NULL,NULL,'2026-06-25 01:37:05','2026-06-25 01:37:05'),
(4,8,'Thabang\'s Portfolio Website','A look into my journey as an aspiring Software Developer, this site features details about who I am, my projects, education, and certifications.','published','https://thabangmagaele.vercel.app','https://github.com/Thabang-Magaele/portfolio-site.git',NULL,NULL,NULL,NULL,'2026-06-25 01:40:03','2026-06-25 01:40:03'),
(5,8,'BudgetBuddy - Android App','BudgetBuddy is a native Android app I built in Java for South African students on NSFAS allowances, to track income, expenses, and savings goals. Features include multi-account login, a 3-step onboarding flow, a spending breakdown pie chart, per-category budget limits with traffic-light alerts, and curated financial education content from a registered FSP (Capitec Bank). All data is stored locally on-device with no backend dependency.','published','https://github.com/Thabang-Magaele/BudgetBuddy-android-app/releases/tag/v1.1','https://github.com/Thabang-Magaele/BudgetBuddy-android-app.git',NULL,NULL,NULL,NULL,'2026-06-25 01:45:54','2026-06-25 01:45:54'),
(6,8,'Freelance Websites for SMEs','I run a web development practice helping South African small businesses build a professional online presence. I handle every project end-to-end, from the first client consultation through design, development, deployment and ongoing maintenance. All Developments viewable on https://corestacktechnologies.co.za','published','https://corestacktechnologies.co.za','https://github.com/Thabang-Magaele/it-solutions-portfolio.git',NULL,NULL,NULL,NULL,'2026-06-25 01:48:33','2026-06-25 01:48:33');
/*!40000 ALTER TABLE `user_projects` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) NOT NULL,
  `surname` varchar(191) DEFAULT NULL,
  `id_number` varchar(20) DEFAULT NULL,
  `age` smallint(5) unsigned DEFAULT NULL,
  `address` varchar(500) DEFAULT NULL,
  `province` varchar(100) DEFAULT NULL,
  `high_school` varchar(191) DEFAULT NULL,
  `year_of_completion` varchar(4) DEFAULT NULL,
  `qualification` varchar(191) DEFAULT NULL,
  `institution` varchar(191) DEFAULT NULL,
  `year_obtained` varchar(4) DEFAULT NULL,
  `cv_path` varchar(191) DEFAULT NULL,
  `id_copy_path` varchar(191) DEFAULT NULL,
  `qualification_copy_path` varchar(191) DEFAULT NULL,
  `phone` varchar(191) DEFAULT NULL,
  `email` varchar(191) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(191) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=59 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES
(1,'Thando',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'thando@kayiseit.com','2026-08-26 17:33:08','$2y$10$SzqSIPtPoI9C9IPcW0YTKeDIUtVnxyS9ZYFZ5BDDGn3dVvPFXMn3e','MvTnHkp20dMVjkOmqd9BF11NSVhtSz6brGT9XSOQfMKJJiSGk1pgoaWZ8b7V','2026-06-22 17:04:42','2026-10-15 23:18:21'),
(2,'Thapelo Maluka',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'thapelo@kayiseit.com',NULL,'$2y$10$BgVO3.u/vyhwJ3hsGMlpZexOirSHqOE7GeCbPR3Ntxmp38O0VXfNq',NULL,'2026-06-22 17:04:42','2026-06-22 17:04:42'),
(3,'Mandla',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'mandla@kayiseit.co.za',NULL,'$2y$10$Pda4jkf50IYzxVtDxI8n5OzjmH8LsU7tA2L2zOQY5/br6iBV6CODq',NULL,'2026-06-22 17:04:42','2026-06-22 17:04:42'),
(4,'Fana',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'fana@kayiseit.com',NULL,'$2y$10$75aollOeK9.iUpt3m7IWHuJFFI37gCXSZIX3cdkcAga80WiT3nSJS',NULL,'2026-06-22 17:04:42','2026-08-26 18:34:37'),
(5,'pink',NULL,'9103165414080',35,'21 cu','Mpumalanga','Lowveld High School','2009','asUDH','UIH','2010',NULL,NULL,NULL,'0795587795','pink@pink.com',NULL,'$2y$10$uvq66mi3kqLuYFSimRgRReiX9QL6ft6l2vRaryyqDOISP4r5vu4C.',NULL,'2026-06-22 16:41:44','2026-06-22 19:24:05'),
(6,'sihle Vannesa moru',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'sihlemoru@gmail.com',NULL,'$2y$10$hqvuOK9V9FZk7vzvcq2J1OPGf95paPGCIjKLut48uD7652Lbel0Iq',NULL,'2026-06-23 21:36:28','2026-06-23 21:36:28'),
(7,'Thabang Magaele',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'magaelethabang@gmail.ccom',NULL,'$2y$10$Ov80lZVQ7a5kaCXYLykysuuucJWathkcnmV7Kuh1hXPCq1Uuhfaa.',NULL,'2026-06-25 01:21:30','2026-06-25 01:21:30'),
(8,'Thabang Magaele',NULL,'0512135296089',20,'Southern acres estate,Mbombela','Mpumalanga','Lowveld High School','2023','Diploma in ICT in Application Development','University of Mpumalanga','2026','User_Files/8_Thabang_Magaele/cv_8_Thabang_Magaele.pdf','User_Files/8_Thabang_Magaele/id_copy_8_Thabang_Magaele.pdf','User_Files/8_Thabang_Magaele/qualification_copy_8_Thabang_Magaele.pdf','0760915274','magaelethabang@gmail.com','2026-06-25 01:27:19','$2y$10$6lVaVqu4o3uQG6.X4is63e1b2HXr96i8TWOweUU1R5GmKiI8cibxe',NULL,'2026-06-25 01:22:36','2026-06-25 01:27:19'),
(9,'NfeHNUmKjjwwPlgrVBygHP',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'m.e.i.hubg.67.0@gmail.com',NULL,'$2y$10$SoZc.CaL5Ptg9yLeKw9bpuRUVwt9Fi5el2rIwdSslqGyf7A8ty4yq',NULL,'2026-07-04 06:50:00','2026-07-04 06:50:00'),
(10,'nonjabulo',NULL,'9706118934084',29,'stand no 30 mjejane trust, kabokweni 1245','Mpumalanga','ngazi ndhlovu secondary','2014',NULL,NULL,NULL,'User_Files/10_nonjabulo/cv_10_nonjabulo.pdf','User_Files/10_nonjabulo/id_copy_10_nonjabulo.pdf','User_Files/10_nonjabulo/qualification_copy_10_nonjabulo.pdf','0729670182','nonjabuloshereen@gmail.com',NULL,'$2y$10$BGV3ErKFNPfZvrdwLuT6h.9IXpbB/nlom/TBtlY78fzwomqZ5MWdS',NULL,'2026-07-06 19:40:26','2026-07-17 16:21:00'),
(11,'Fana Makhubela',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'fanafortune720@gmail.com',NULL,'$2y$10$fG3aE3FHbPzH1ZPTrmu12enW20AO9DO6x9eyMQV1AixM3WCawA8Mi',NULL,'2026-07-06 19:42:17','2026-07-06 19:42:17'),
(12,'Ayandiswa',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'prosper.sl18@icloud.com',NULL,'$2y$10$FxQ7GyDUANH05o8Xrrnv4eR/tw780LUCF9ltuj.0hzsIdXPlg2KA.',NULL,'2026-07-07 16:35:14','2026-07-07 16:35:14'),
(13,'Nomcebo Zulu',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'nomcebo@kayiseit.co.za','2026-08-26 20:36:22','$2y$10$MWOq5qDPafvfU6gtphOb7ONa.iVrEiVcQgXDmnoemHtc/gMKHNfLq','lHLLKz1RgEvUVRzssbZaihBgAWCD6M2acz4bLL38CaIZlkiBaLSlv7dLSmjR','2026-07-08 16:59:41','2026-08-26 20:36:22'),
(14,'Sinenhlanhla juniordavy masinga',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'juniorsnenhlanhla30@gmail.com',NULL,'$2y$10$E3b2xL8hcxzxtCZoci31qe5FXd/LwVbdDVM1NE0ZjmDPhLHKwxe02',NULL,'2026-07-09 00:15:21','2026-07-09 00:15:21'),
(15,'Nkosinathi',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'mashabans999@gmail.com',NULL,'$2y$10$HSQ7kvrOj9aYYh6RANwXUOAAQeV4dstLVTteEiaIY867lxQo1rErO',NULL,'2026-07-10 23:59:41','2026-07-10 23:59:41'),
(16,'Gugu',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'melokuhleasi772@gmail.com',NULL,'$2y$10$kbfPyOFLQcWQ.QMJejdS5uRPZe5CpI7C5pTZYuQ..gWPM4JOr4TdO',NULL,'2026-07-11 00:07:17','2026-07-11 00:07:17'),
(17,'Nompendulo',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'wenzokimberly@gmail.com',NULL,'$2y$10$54TjJ8f.XEYc4x379btZBerrgCLr8bBcNwJ/ROMbHEYtkPjGwIsxe',NULL,'2026-07-11 00:48:06','2026-07-11 00:48:06'),
(18,'Akon',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'akoneric6@gmail.com',NULL,'$2y$10$WBbXCbIhWRQpW0/y6cQGVegCY0iV474FCizBYALMmQ.GLiZqO4mYy','aavRM60LLXOfPHcCzOfk7AEbnjuMxhWaFavsGoEU9KyH194PKP4dNh364gEX','2026-07-11 04:43:46','2026-07-11 04:43:46'),
(19,'Gugu Thobela',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'lutriciagugu@gmail.com',NULL,'$2y$10$ipwd8FIPWB1MfuG8Ty9t.eemlgocS5gD5OkY9oqmd9ii9zOX0W7Jy',NULL,'2026-07-20 02:37:40','2026-07-20 02:37:40'),
(20,'Jin Levine',NULL,'9236547896325',50,'Qui omnis consequatu','Mpumalanga','Howard Colon','1970','Quod eu beatae paria','Odit perspiciatis c','1978',NULL,NULL,NULL,'+1 (588) 781-7729','tozetasad@mailinator.com',NULL,'$2y$10$gCj/0JF4Cfo1x86GoWr7BuyXr0.Ii8gCTAuE92tdhE0D0aRQkIaoW',NULL,'2026-07-21 16:43:15','2026-07-21 16:45:24'),
(21,'SIPHESIHLE SIYABONGA',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'galajangamakhulu@gmail.com',NULL,'$2y$10$tzueM7D/lFkAOFtWo8t3z.Ih.1ql/BYyzoar0QOBMHXwRtrw6Ja6W',NULL,'2026-07-27 17:54:02','2026-07-27 17:54:02'),
(22,'Ivan Gregory Moollan',NULL,NULL,NULL,'375 Lena Ahrens Road','KwaZulu-Natal','Bechet','1992','BCom (Hons)','UNISA','2021','User_Files/22_Ivan_Gregory_Moollan/cv_22_Ivan_Gregory_Moollan.pdf','User_Files/22_Ivan_Gregory_Moollan/id_copy_22_Ivan_Gregory_Moollan.pdf','User_Files/22_Ivan_Gregory_Moollan/qualification_copy_22_Ivan_Gregory_Moollan.pdf','0838254822','gregmoollan@gmail.com',NULL,'$2y$10$yEzSy7Uo0zJx.2jGRYY8vuulEYJceWQQddSdeGOb.tmyrF/crB3eG',NULL,'2026-08-08 19:28:12','2026-08-08 20:15:20'),
(23,'Alfred Mokgohloa',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'mokgohloally95@gmail.com',NULL,'$2y$10$TTCOuGq1OmrqtQCGCnYDKuP62nI/RGH4CJfcdGT9pNJEw9oT1CZbe',NULL,'2026-08-19 18:59:09','2026-08-19 18:59:09'),
(27,'Fay Matjele',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'fay@kayiseit.co.za',NULL,'$2y$10$lbA2ce6l9W1EbozTWrjpK.odtLH3kowhDE30ops2SMGRjABXMEQfK',NULL,'2026-08-20 16:10:48','2026-08-24 23:09:38'),
(28,'Tabudi Mpe',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'tabudi@kayiseit.co.za',NULL,'$2y$10$.INAwW237vq2ZRzdcdoF4uRse66BRc7xDF/6YpN0Auf6Vvfqa.fWm',NULL,'2026-08-20 16:10:48','2026-08-24 23:09:38'),
(29,'Siyabonga Mashimane',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'siyabonga@kayiseit.co.za',NULL,'$2y$10$Mhs5EC2FBGvXpopqyxweGeg6Kepk/slLG.RtMIhmU.3cQ711S3Szi',NULL,'2026-08-20 16:10:48','2026-08-24 23:09:38'),
(30,'Nonjabulo Ngomane',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'nonjabulo@kayiseit.co.za','2026-08-26 17:26:09','$2y$10$0zn2Cab0wfj4/swBWB24mumu6XigIo9b8NvBY3JQnugYRg0srcb9u','MGuSg2wZcklX4B6L5PuBV2spvKwuE0SRA0v6NfIh2j6ILQSsGAvjiVFVR4si','2026-08-20 16:10:48','2026-08-26 17:26:09'),
(31,'Promise',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'promisencabane4@gmail.com',NULL,'$2y$10$Ho7FZIkNxalkY8wJhER.cuhF.XVLL5gNLdcf8sg8jI0PE1710dlsq',NULL,'2026-08-21 20:40:17','2026-08-21 20:40:17'),
(32,'Simon Khumalo',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'simon@kayiseit.co.za','2026-08-26 17:55:46','$2y$10$dnvwbfq0pFIrBP26TJYOOeySgTJ4W6df0h27CWshiWbutQhMWeIFq','StNYbGmS4hhECAv8qL4kDECQ08VugqBEcH66F3dDbdgKhLp1kqUCG2ZmNpnd','2026-08-26 15:53:11','2026-08-26 17:55:46'),
(33,'ANDILE SKHOSANA',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'Skhosanaa688@gmail.com','2026-08-26 20:13:33','$2y$10$/y6QuMB83IbQMd7c8lSKNuldpefmCvs6djwrNa5w9GEKy/JB.gDYa','VfYrjg4SEE98Hdx5FS6Yx0YF6cRkTAOcW54UalCBSLJeAdHbSsEPpTTAc4t0','2026-08-26 20:11:42','2026-08-26 20:13:33'),
(34,'Tracy Mabunda',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'0663623534','zinhleaccet1234@gmail.com',NULL,'$2y$10$Bf8DjCtsaMmLLqr07RJNmu382LElM5UXka4Dx6ASqPvmRVnMPoNFG',NULL,'2026-08-27 02:51:31','2026-08-27 02:53:52'),
(35,'Tinyiko Ta-Louise Khoza',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'0691386383','tinyikotalouisekhoza@gmail.com',NULL,'$2y$10$pbY78KiPo2Ba3aYHQTV7xu0qiBNHCdyeu3TM/fuV./q7wtKz9MCwu',NULL,'2026-09-01 04:41:02','2026-09-01 04:44:45'),
(36,'Lilly Stark',NULL,'9001015800088',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'private/cv.pdf',NULL,NULL,NULL,'kirlin.patsy@example.org','2026-09-05 18:09:04','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','5c1u2yIIwC','2026-09-05 18:09:04','2026-09-05 18:09:04'),
(37,'Daphney Hegmann',NULL,'9001015800088',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'private/cv.pdf',NULL,NULL,NULL,'schamberger.elaina@example.org','2026-09-05 18:09:16','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','e5lLxYjW8q','2026-09-05 18:09:16','2026-09-05 18:09:16'),
(38,'Dr. Dayne Kling DVM',NULL,'9001015800088',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'private/cv.pdf',NULL,NULL,NULL,'guido.kassulke@example.net','2026-09-05 18:09:30','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','e8LXyQskZg','2026-09-05 18:09:30','2026-09-05 18:09:30'),
(39,'Luigi Stehr',NULL,'9001015800088',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'private/cv.pdf',NULL,NULL,NULL,'pvon@example.net','2026-09-05 19:06:26','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','dsppWcPJv7','2026-09-05 19:06:26','2026-09-05 19:06:26'),
(40,'Amina Carroll',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'anibal.bogan@example.org','2026-09-05 19:06:27','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','kCvReVMO1s','2026-09-05 19:06:27','2026-09-05 19:06:27'),
(41,'Bette Rice',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'bschneider@example.com','2026-09-05 19:06:27','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','vDDRz5LFtf','2026-09-05 19:06:27','2026-09-05 19:06:27'),
(42,'Ariana Lester',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'qopirice@mailinator.com',NULL,'$2y$10$MaSHuf.j2.XPDbmCV/zUT.CsfArx95zrcwGw4s/WVlbHtHkILkED6',NULL,'2026-09-18 15:27:10','2026-09-18 15:27:10'),
(43,'Simphiwe',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'simphiwemavimbela992@gmail.com',NULL,'$2y$10$MvCBIVajpmGk8uCbhcPoCOI5lwoyzZlwQYcjf5.0.0kuWxEbMEj2W',NULL,'2026-09-23 08:28:06','2026-09-23 08:28:06'),
(44,'Nosifiso Witness Mhlongo',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'nosfisomhlongo@gmail.com',NULL,'$2y$10$R//E9oVz2lgJX1pF/t3RjuAHuZh.2dPmtWNRenvPRLJuw9As9WxJ.',NULL,'2026-09-23 21:16:31','2026-09-23 21:16:31'),
(45,'Tebogo Matsana',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'0720363571','tebogomatsane5@gmail.com',NULL,'$2y$10$TvV4TwLWhYfyr/xcJj/I5uZRWSsjj0DV9s9BvvtbwkfhMcURJdQv2',NULL,'2026-09-24 21:23:24','2026-09-24 21:31:43'),
(46,'Craig Kuphal',NULL,'9001015800088',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'private/cv.pdf',NULL,NULL,NULL,'irma.upton@example.net','2026-10-15 23:22:52','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','STY3judO2c','2026-10-15 23:22:52','2026-10-15 23:22:52'),
(47,'Mrs. April Deckow',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'abbott.nicklaus@example.org','2026-10-15 23:22:52','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','xy9NBdLwiD','2026-10-15 23:22:52','2026-10-15 23:22:52'),
(48,'Rubye Jakubowski',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'oswald.hagenes@example.org','2026-10-15 23:22:52','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','pYIn4te3ip','2026-10-15 23:22:52','2026-10-15 23:22:52'),
(49,'KAYISE OS','Bot',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'os-bot@kayiseit.com','2026-10-16 00:26:45','$2y$10$V/9hXLKDC3q/Bf8Jp.9RVeqbRSaawAsIqucEBQBWo4dDHOk0AThhm',NULL,'2026-10-16 00:26:45','2026-10-16 00:26:45'),
(50,'Thubelihle Malaza',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'thubelihlemalaza1@gmail.com',NULL,'$2y$10$EC.Ul7CRlzEEf.kKZFIH/e6rT31TpLJ/W8sEsBpxR3vMTzCe/OMWW',NULL,'2026-10-28 05:36:10','2026-10-28 05:36:10'),
(51,'Lethukuthula',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'lethucollette@gmail.com',NULL,'$2y$10$dF9EQRiS.a/OUSk7ZKbu4Omt32rkA6CFlp.brhPYmic31pkKYc48y',NULL,'2026-11-10 21:14:47','2026-11-10 21:14:47'),
(52,'Nomonde Samboi',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'0661781640','mondehxoli039@gmail.com',NULL,'$2y$10$X1UC3j3XXukfhJrS5.tu0.XG5dz8ZtNp.boLrJ9k9W1ECjdBNmO9K',NULL,'2026-11-13 10:14:36','2026-11-13 10:17:54'),
(53,'Ndumiso Khanyile',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'ndumisoykz@outlook.com',NULL,'$2y$10$oaNFWQ8FZpr/HxF46XkgnuEoVx8y6YdvqfuBm/r8ducyBu.TREzZu',NULL,'2026-11-13 10:25:16','2026-11-13 10:25:16'),
(54,'Dineo',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'dineohlophe35@gmail.com',NULL,'$2y$10$qFTmN65B/vNNfAoGQooxeuF17VOuvSPCwTwFngfXWxO3r0XzttciO','zKsygGaoRvMgpkcUTlGmHJZsiSL72o23NtjKEIJlGbp85Rf230vBE4tRvEB4','2026-11-15 13:41:07','2026-11-15 13:41:07'),
(55,'Luvuyo Wiseman',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'0726447018','wisemanluvuyo10@gmail.com','2026-11-16 18:02:51','$2y$10$cbMlEZef8iQKBKPTxZl/HuR6wEKLaeo0GXmLVzYe5tUQUSDr3hc5u',NULL,'2026-11-16 18:01:10','2026-11-16 18:06:14'),
(56,'Kutlwano Maja',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'majakutlwano@gmail.com',NULL,'$2y$10$PPGZ/1SyF2svN3m6Vc2i7.VNPZhN9LRCGw2/DRAznJzIgy1nDQdTC',NULL,'2026-11-22 14:08:17','2026-11-22 14:08:17'),
(57,'Rinae',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'innocentrinae4@gmail.com',NULL,'$2y$10$p3EHgiQbO.7DfVFJJCgs5e30BkhslOFy.Pb17M3k8vl5oNsWfW5Vq',NULL,'2026-11-29 03:00:25','2026-11-29 03:00:25'),
(58,'Thabiso Zitha',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'thabisozitha806@gmail.com',NULL,'$2y$10$e8LezrcVH20J8YYblx672eXBE1S15uPMYquP6XLWFXT./46aoz0aO',NULL,'2026-11-30 15:01:36','2026-11-30 15:01:36');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `usina_registrations`
--

DROP TABLE IF EXISTS `usina_registrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `usina_registrations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) NOT NULL,
  `surname` varchar(191) NOT NULL,
  `id_number` varchar(191) NOT NULL,
  `contact` varchar(191) NOT NULL,
  `email` varchar(191) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `unemployed` tinyint(1) DEFAULT NULL,
  `youth` tinyint(1) DEFAULT NULL,
  `highest_qualification` varchar(191) DEFAULT NULL,
  `own_business` tinyint(1) DEFAULT NULL,
  `id_upload_path` varchar(191) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `usina_registrations`
--

LOCK TABLES `usina_registrations` WRITE;
/*!40000 ALTER TABLE `usina_registrations` DISABLE KEYS */;
/*!40000 ALTER TABLE `usina_registrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'kayiseit'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-01 13:13:32
-- Kayise IT database dump
-- Restore: mysql -u USER -p DB_NAME < database/kayiseit.sql

