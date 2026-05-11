-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: studybuddy_esb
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
-- Table structure for table `demande_sessions`
--

DROP TABLE IF EXISTS `demande_sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `demande_sessions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tutore_id` bigint(20) unsigned NOT NULL,
  `tuteur_id` bigint(20) unsigned NOT NULL,
  `matiere` varchar(100) NOT NULL,
  `objectifs` text NOT NULL,
  `creneaux_preferes` varchar(255) DEFAULT NULL,
  `statut` enum('en_attente','acceptée','refusée') NOT NULL DEFAULT 'en_attente',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `demande_sessions_tutore_id_foreign` (`tutore_id`),
  KEY `demande_sessions_tuteur_id_foreign` (`tuteur_id`),
  CONSTRAINT `demande_sessions_tuteur_id_foreign` FOREIGN KEY (`tuteur_id`) REFERENCES `profil_tuteurs` (`id`) ON DELETE CASCADE,
  CONSTRAINT `demande_sessions_tutore_id_foreign` FOREIGN KEY (`tutore_id`) REFERENCES `utilisateurs` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `demande_sessions`
--

LOCK TABLES `demande_sessions` WRITE;
/*!40000 ALTER TABLE `demande_sessions` DISABLE KEYS */;
INSERT INTO `demande_sessions` VALUES (1,8,1,'Comptabilité financière','Révision du chapitre sur les bilans comptables pour l\'examen final.','Jeudi 14h–16h','acceptée','2026-05-11 00:08:47','2026-05-11 00:08:47');
/*!40000 ALTER TABLE `demande_sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `evaluations`
--

DROP TABLE IF EXISTS `evaluations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `evaluations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `session_id` bigint(20) unsigned NOT NULL,
  `auteur_id` bigint(20) unsigned NOT NULL,
  `note` tinyint(4) NOT NULL,
  `commentaire` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `evaluations_session_id_unique` (`session_id`),
  KEY `evaluations_auteur_id_foreign` (`auteur_id`),
  CONSTRAINT `evaluations_auteur_id_foreign` FOREIGN KEY (`auteur_id`) REFERENCES `utilisateurs` (`id`) ON DELETE CASCADE,
  CONSTRAINT `evaluations_session_id_foreign` FOREIGN KEY (`session_id`) REFERENCES `sessions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `evaluations`
--

LOCK TABLES `evaluations` WRITE;
/*!40000 ALTER TABLE `evaluations` DISABLE KEYS */;
INSERT INTO `evaluations` VALUES (1,1,8,5,'Très claire, explications excellentes. Je recommande !','2026-05-11 00:08:47','2026-05-11 00:08:47');
/*!40000 ALTER TABLE `evaluations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `matieres`
--

DROP TABLE IF EXISTS `matieres`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `matieres` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `matieres_nom_unique` (`nom`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `matieres`
--

LOCK TABLES `matieres` WRITE;
/*!40000 ALTER TABLE `matieres` DISABLE KEYS */;
INSERT INTO `matieres` VALUES (1,'Comptabilité financière'),(7,'Droit bancaire'),(4,'Économie monétaire'),(2,'Finance d\'entreprise'),(3,'Marchés financiers'),(8,'Marketing bancaire'),(5,'Mathématiques financières'),(6,'Statistiques');
/*!40000 ALTER TABLE `matieres` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'2019_12_14_000001_create_personal_access_tokens_table',1),(2,'2024_01_01_000001_create_utilisateurs_table',1),(3,'2024_01_01_000002_create_matieres_table',1),(4,'2024_01_01_000003_create_profil_tuteurs_table',1),(5,'2024_01_01_000004_create_tuteur_matieres_table',1),(6,'2024_01_01_000005_create_demande_sessions_table',1),(7,'2024_01_01_000006_create_sessions_table',1),(8,'2024_01_01_000007_create_evaluations_table',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `personal_access_tokens`
--

DROP TABLE IF EXISTS `personal_access_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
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
-- Table structure for table `profil_tuteurs`
--

DROP TABLE IF EXISTS `profil_tuteurs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `profil_tuteurs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `utilisateur_id` bigint(20) unsigned NOT NULL,
  `description` text DEFAULT NULL,
  `statut` enum('en_attente','validé','refusé') NOT NULL DEFAULT 'en_attente',
  `note_moyenne` double(8,2) NOT NULL DEFAULT 0.00,
  `nb_sessions` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `profil_tuteurs_utilisateur_id_unique` (`utilisateur_id`),
  CONSTRAINT `profil_tuteurs_utilisateur_id_foreign` FOREIGN KEY (`utilisateur_id`) REFERENCES `utilisateurs` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `profil_tuteurs`
--

LOCK TABLES `profil_tuteurs` WRITE;
/*!40000 ALTER TABLE `profil_tuteurs` DISABLE KEYS */;
INSERT INTO `profil_tuteurs` VALUES (1,2,'Passionnée par la comptabilité, j\'aide mes pairs à maîtriser les concepts fondamentaux et avancés. 3ème année Licence.','validé',4.80,24,'2026-05-11 00:08:47','2026-05-11 00:08:47'),(2,3,'Spécialisé en finance d\'entreprise, je propose un accompagnement structuré et des cas pratiques. 2ème année Master.','validé',4.90,38,'2026-05-11 00:08:47','2026-05-11 00:08:47'),(3,4,'Je rends les mathématiques accessibles avec des explications claires et des exercices progressifs. 1ère année Master.','validé',4.70,19,'2026-05-11 00:08:47','2026-05-11 00:08:47'),(4,5,'Étudiant passionné d\'économie, j\'offre des sessions interactives et orientées compréhension. 3ème année Licence.','validé',4.60,15,'2026-05-11 00:08:47','2026-05-11 00:08:47'),(5,6,'Spécialisée en réglementation bancaire, j\'aide à clarifier les aspects juridiques complexes. 2ème année Master.','validé',4.90,31,'2026-05-11 00:08:47','2026-05-11 00:08:47'),(6,7,'Axé sur les stratégies marketing et le management moderne dans le secteur bancaire. 1ère année Master.','validé',4.50,12,'2026-05-11 00:08:47','2026-05-11 00:08:47');
/*!40000 ALTER TABLE `profil_tuteurs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sessions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `demande_id` bigint(20) unsigned NOT NULL,
  `creneau` datetime NOT NULL,
  `lieu_ou_lien` varchar(255) DEFAULT NULL,
  `statut` enum('planifiée','effectuée','annulée') NOT NULL DEFAULT 'planifiée',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `sessions_demande_id_unique` (`demande_id`),
  CONSTRAINT `sessions_demande_id_foreign` FOREIGN KEY (`demande_id`) REFERENCES `demande_sessions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sessions`
--

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
INSERT INTO `sessions` VALUES (1,1,'2026-05-14 14:00:00','Salle B204 — ESB Campus','planifiée','2026-05-11 00:08:47','2026-05-11 00:08:47');
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tuteur_matieres`
--

DROP TABLE IF EXISTS `tuteur_matieres`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tuteur_matieres` (
  `tuteur_id` bigint(20) unsigned NOT NULL,
  `matiere_id` bigint(20) unsigned NOT NULL,
  PRIMARY KEY (`tuteur_id`,`matiere_id`),
  KEY `tuteur_matieres_matiere_id_foreign` (`matiere_id`),
  CONSTRAINT `tuteur_matieres_matiere_id_foreign` FOREIGN KEY (`matiere_id`) REFERENCES `matieres` (`id`) ON DELETE CASCADE,
  CONSTRAINT `tuteur_matieres_tuteur_id_foreign` FOREIGN KEY (`tuteur_id`) REFERENCES `profil_tuteurs` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tuteur_matieres`
--

LOCK TABLES `tuteur_matieres` WRITE;
/*!40000 ALTER TABLE `tuteur_matieres` DISABLE KEYS */;
INSERT INTO `tuteur_matieres` VALUES (1,1),(2,2),(2,3),(3,5),(3,6),(4,4),(5,7),(6,8);
/*!40000 ALTER TABLE `tuteur_matieres` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `utilisateurs`
--

DROP TABLE IF EXISTS `utilisateurs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `utilisateurs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nom_complet` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('tutoré','tuteur','admin') NOT NULL DEFAULT 'tutoré',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `utilisateurs_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `utilisateurs`
--

LOCK TABLES `utilisateurs` WRITE;
/*!40000 ALTER TABLE `utilisateurs` DISABLE KEYS */;
INSERT INTO `utilisateurs` VALUES (1,'Admin ESB','admin@esb.tn','$2y$10$T5o.mgKbK/KyVm1107R/auhXaMOWNFuYPFYstjXZ9oZgbQwQ4AHXO','admin',NULL,'2026-05-11 00:08:46','2026-05-11 00:08:46'),(2,'Amira Ben Salem','amira.bensalem@esb.tn','$2y$10$gXPnMRPyAdYHhsWlrgMXI.74cU2lP.NOBfWpTjFmR0J01p1XPo/yK','tuteur',NULL,'2026-05-11 00:08:47','2026-05-11 00:08:47'),(3,'Mehdi Gharbi','mehdi.gharbi@esb.tn','$2y$10$DNyEXdGHaX.ewAplki.OeeeFunhBaGyFTQR9Zm5W6xxIrLe.L0hEu','tuteur',NULL,'2026-05-11 00:08:47','2026-05-11 00:08:47'),(4,'Yasmine Trabelsi','yasmine.trabelsi@esb.tn','$2y$10$fJB3TvneOLFfXXQ5bdvtbeh./lleWPYXi0yVdABhH6z6ZzBexSbWC','tuteur',NULL,'2026-05-11 00:08:47','2026-05-11 00:08:47'),(5,'Omar Jebali','omar.jebali@esb.tn','$2y$10$zGgv/Crx8i.D87hmPm5G4eqDh6Aq4CEuaVdHR7/7rKpkCU4YpwGI6','tuteur',NULL,'2026-05-11 00:08:47','2026-05-11 00:08:47'),(6,'Salma Mansouri','salma.mansouri@esb.tn','$2y$10$16hs6XXko4Rmme/PB63r3.nIDu3e.CLTEF9Vaqny8FTioKluv0T8m','tuteur',NULL,'2026-05-11 00:08:47','2026-05-11 00:08:47'),(7,'Karim Hadded','karim.hadded@esb.tn','$2y$10$gYH8g41DFCs/2LDEFHlYwO5OnHIWuejpkQRLy/G1Us9ospTfN7ZLa','tuteur',NULL,'2026-05-11 00:08:47','2026-05-11 00:08:47'),(8,'Mouhib Mejri','mouhib.mejri@esb.tn','$2y$10$4mtduUxxuPDaUObO10W3ZOUYA61KCVV00HuZKTIXYxNtsfzLwmaJ.','tutoré',NULL,'2026-05-11 00:08:47','2026-05-11 00:08:47'),(9,'Alaeddine Khalledi','alaeddine.khalledi@esb.tn','$2y$10$sEIJsPrPQNLgL5aJD21SNeo8oGAx8zXXkH6nD4fWal/efoPdd16zm','tutoré',NULL,'2026-05-11 00:08:47','2026-05-11 00:08:47'),(10,'Oussema Rebai','oussema.rebai@esb.tn','$2y$10$XGHmsLEjnnL7/l.rd6IzAOr6YgGWvXs42aPM9Z6g9h61XG4r3QsSW','tutoré',NULL,'2026-05-11 00:08:47','2026-05-11 00:08:47');
/*!40000 ALTER TABLE `utilisateurs` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-05-11  2:35:58
