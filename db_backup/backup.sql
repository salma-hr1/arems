-- MySQL dump 10.13  Distrib 8.0.42, for Linux (x86_64)
--
-- Host: localhost    Database: app
-- ------------------------------------------------------
-- Server version	8.0.42-0ubuntu0.24.04.2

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
-- Table structure for table `action_environnementale`
--

DROP TABLE IF EXISTS `action_environnementale`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `action_environnementale` (
  `id` int NOT NULL AUTO_INCREMENT,
  `titre` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` longtext COLLATE utf8mb4_unicode_ci,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(180) COLLATE utf8mb4_unicode_ci NOT NULL,
  `lieu` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_creation` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `UNIQ_507C7821989D9B62` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `action_environnementale`
--

LOCK TABLES `action_environnementale` WRITE;
/*!40000 ALTER TABLE `action_environnementale` DISABLE KEYS */;
INSERT INTO `action_environnementale` VALUES (1,'Postes d\'observation','Installation de tours d\'observation pour l\'étude des oiseaux migrateurs','tower.jpeg','postes-observation',NULL,'2025-06-29 13:43:56'),(2,'Panneaux d\'information et de sensibilisation','Installation de panneaux éducatifs sur la biodiversité locale','image4.jpeg','panneaux-information',NULL,'2025-06-29 13:43:56'),(3,'Gestion des déchets','Campagnes de nettoyage et sensibilisation au tri sélectif','image8.jpeg','gestion-dechets',NULL,'2025-06-29 13:43:56'),(4,'Plantation d\'arbres','Restauration des écosystèmes par la plantation d\'espèces locales','image6.jpeg','plantation-arbres',NULL,'2025-06-29 13:43:56');
/*!40000 ALTER TABLE `action_environnementale` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `activite`
--

DROP TABLE IF EXISTS `activite`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `activite` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `zone` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `activite`
--

LOCK TABLES `activite` WRITE;
/*!40000 ALTER TABLE `activite` DISABLE KEYS */;
/*!40000 ALTER TABLE `activite` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categorie_espece`
--

DROP TABLE IF EXISTS `categorie_espece`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `categorie_espece` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categorie_espece`
--

LOCK TABLES `categorie_espece` WRITE;
/*!40000 ALTER TABLE `categorie_espece` DISABLE KEYS */;
INSERT INTO `categorie_espece` VALUES (1,'Plantes','arbre.jpeg','plantes'),(2,'Oiseaux aquatiques','eau.jpeg','oiseaux'),(3,'Reptiles','croc.jpeg','reptiles'),(4,'Insectes','insecte.jpeg','insectes');
/*!40000 ALTER TABLE `categorie_espece` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `details_action`
--

DROP TABLE IF EXISTS `details_action`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `details_action` (
  `id` int NOT NULL AUTO_INCREMENT,
  `action_id` int DEFAULT NULL,
  `titre` varchar(255) NOT NULL,
  `contenu` longtext,
  `images` varchar(1000) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `IDX_77E99CDD9D32F035` (`action_id`),
  CONSTRAINT `FK_77E99CDD9D32F035` FOREIGN KEY (`action_id`) REFERENCES `action_environnementale` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `details_action`
--

LOCK TABLES `details_action` WRITE;
/*!40000 ALTER TABLE `details_action` DISABLE KEYS */;
INSERT INTO `details_action` VALUES (3,1,'Objectif','Cette action contribue à la protection de l\'environnement','capture1.png,Capture3.png,capture2.png'),(4,2,'Public visé','Ouverte à la participation du public','cap2.png,cap5.jpg,cap5.png,/image4.jpeg'),(5,3,'Encadrement','Encadrée par des professionnels','cap8.png,ca7.png,cap3.png'),(6,4,'Plantation d’arbres','Pour fournir des abris naturels aux visiteurs et préserver le caractère naturel du site, des arbres de Tamarix africana (tamaris d’Afrique) et de Nerium oleander (laurier rose) seront plantés.<br><br>Ces espèces locales non envahissantes s’intégreront bien au paysage et offriront une ombre bienvenue.','flower.jpeg,arbre3.jpeg');
/*!40000 ALTER TABLE `details_action` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `doctrine_migration_versions`
--

DROP TABLE IF EXISTS `doctrine_migration_versions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `doctrine_migration_versions` (
  `version` varchar(191) COLLATE utf8mb3_unicode_ci NOT NULL,
  `executed_at` datetime DEFAULT NULL,
  `execution_time` int DEFAULT NULL,
  PRIMARY KEY (`version`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `doctrine_migration_versions`
--

LOCK TABLES `doctrine_migration_versions` WRITE;
/*!40000 ALTER TABLE `doctrine_migration_versions` DISABLE KEYS */;
INSERT INTO `doctrine_migration_versions` VALUES ('DoctrineMigrations\\Version20250620153157','2025-06-20 15:31:58',29),('DoctrineMigrations\\Version20250620154437','2025-06-20 15:44:38',22),('DoctrineMigrations\\Version20250620155826','2025-06-20 15:58:27',18),('DoctrineMigrations\\Version20250620160245','2025-06-20 16:02:46',52),('DoctrineMigrations\\Version20250620161949','2025-06-20 16:19:50',43),('DoctrineMigrations\\Version20250620173912','2025-06-20 17:39:15',27),('DoctrineMigrations\\Version20250620174330','2025-06-20 17:43:33',41),('DoctrineMigrations\\Version20250620174750','2025-06-20 17:47:51',22),('DoctrineMigrations\\Version20250620182846','2025-06-20 18:28:48',36),('DoctrineMigrations\\Version20250620192523','2025-06-20 19:25:28',77),('DoctrineMigrations\\Version20250629102144','2025-06-29 10:24:25',20),('DoctrineMigrations\\Version20250629114440','2025-06-29 11:44:40',54),('DoctrineMigrations\\Version20250629123454','2025-06-29 12:36:59',14),('DoctrineMigrations\\Version20250629134006','2025-06-29 13:40:09',77);
/*!40000 ALTER TABLE `doctrine_migration_versions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `espece`
--

DROP TABLE IF EXISTS `espece`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `espece` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(255) NOT NULL,
  `habitat` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `son` varchar(255) DEFAULT NULL,
  `description` varchar(255) NOT NULL,
  `categorie_id` int NOT NULL,
  `slug` varchar(255) NOT NULL,
  `famille` varchar(255) DEFAULT NULL,
  `ordre` varchar(255) DEFAULT NULL,
  `importance_ecologique` varchar(255) DEFAULT NULL,
  `conservation_status` varchar(255) DEFAULT NULL,
  `nom_scientifique` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `UNIQ_1A2A1B1989D9B62` (`slug`),
  KEY `IDX_1A2A1B1BCF5E72D` (`categorie_id`),
  CONSTRAINT `fk_categorie` FOREIGN KEY (`categorie_id`) REFERENCES `categorie_espece` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=57 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `espece`
--

LOCK TABLES `espece` WRITE;
/*!40000 ALTER TABLE `espece` DISABLE KEYS */;
INSERT INTO `espece` VALUES (20,'Râle d’eau','zones humides','coot.jpeg','atra.wav','Le râle d’eau est une espèce d’oiseau aquatique appartenant à la famille des Râles.',2,'slug-temp-20','Rallidae (Râles)','Gruiformes','Indicateur de la qualité des zones humides','Préoccupation mineure','Rallus aquaticus'),(21,'Canard colvert','lacs et rivières','mallard.jpeg','ducks.wav','Le canard colvert est une espèce vivant dans les lacs et les rivières.',2,'slug-temp-21','Anatidae (Canards)','Anseriformes','Important pour la biodiversité des milieux aquatiques','Vulnérable','Anas platyrhynchos'),(22,'Spatule blanche','marais d’eau salée','spatule.jpeg','spatula.mp3','La spatule blanche est un oiseau aquatique aux longues pattes et au bec plat.',2,'slug-temp-22','Threskiornithidae (Ibis et spatules)','Pelecaniformes','Filtre les eaux et équilibre les populations d’invertébrés','Quasi menacé','Platalea leucorodia'),(23,'Flamant rose','marais salants','flammant.jpeg','lamingo.mp3','Le flamant rose est un grand oiseau aquatique connu pour son plumage rose.',2,'slug-temp-23','Phoenicopteridae (Flamants)','Phoenicopteriformes','Maintien des écosystèmes salins','Vulnérable','Phoenicopterus roseus'),(24,'Avocette élégante','zones côtières et marais','avocette.jpeg','Recurvirostra.wav','L’avocette élégante est un oiseau au long bec incurvé vers le haut.',2,'slug-temp-24','Recurvirostridae (Avocettes)','Charadriiformes','Contrôle des populations d’invertébrés','Préoccupation mineure','Recurvirostra avosetta'),(25,'Crabier chevelu','zones humides','crabier.jpeg','squacco.wav','Le crabier chevelu vit dans les marais et zones humides.',2,'slug-temp-25','Ardeidae (Hérons et aigrettes)','Pelecaniformes','Indicateur de la santé des zones humides','Quasi menacé','Ardeola ralloides'),(26,'Héron cendré','zones humides','gris.jpeg','Adrea.mp3','Le héron cendré est un grand oiseau vivant près des rivières et lacs.',2,'slug-temp-26','Alcedinidae (Martin-pêcheurs)','Coraciiformes','Régulateur des populations de poissons','Préoccupation mineure','Alcedo atthis'),(27,'Grèbe castagneux','lacs et marais','crebeg.jpeg','Tachybaptus.mp3','Le grèbe castagneux est un oiseau aquatique capable de plonger pour se nourrir.',2,'slug-temp-27','Podicipedidae (Grèbes)','Podicipediformes','Indicateur de la qualité de l’eau','Préoccupation mineure','Tachybaptus ruficollis'),(28,'Gallinule poule-d’eau','zones humides','poule.jpeg','moorhen.mp3','La poule d’eau vit près des marais, rivières et lacs.',2,'slug-temp-28','Rallidae (Râles)','Gruiformes','Présence essentielle dans la chaîne alimentaire des zones humides','Préoccupation mineure','Gallinula chloropus'),(29,'Mouette rieuse','côtes et marais','railleur.jpeg','Chroicocephalus.mp3','La mouette rieuse se distingue par son bec rouge et son cri caractéristique.',2,'slug-temp-29','Laridae (Mouettes et goélands)','Charadriiformes','Nettoyeur des plages et zones côtières','Préoccupation mineure','Chroicocephalus ridibundus'),(30,'Tadorne de Belon','zones côtières et humides','belon.jpeg','Tadorna.mp3','Le tadorne de Belon est un grand canard au plumage blanc et noir.',2,'slug-temp-30','Anatidae (Canards)','Anseriformes','Maintien des écosystèmes aquatiques côtiers','Préoccupation mineure','Tadorna tadorna'),(42,'Jonc maritime','zones humides','plante4.jpeg',NULL,'Le jonc maritime pousse dans les zones humides côtières. Il joue un rôle important dans la stabilisation des sols salins.',1,'juncus','Plantes vasculaires','Angiospermes','Indicateur de la qualité écologique','Non évalué','Juncus maritimus'),(43,'Roseau commun','zones humides','plante2.jpeg',NULL,'Le roseau commun est une plante typique des marais, essentielle pour filtrer l\'eau et offrir un habitat aux oiseaux aquatiques.',1,'phragmites','Plantes vasculaires','Angiospermes','Indicateur de la qualité écologique','Non évalué','Phragmites communis'),(44,'Massette à feuilles étroites','zones humides','plante5.jpeg',NULL,'Cette plante aquatique contribue à l\'épuration naturelle de l\'eau et abrite de nombreuses espèces.',1,'typha','Plantes vasculaires','Angiospermes','Indicateur de la qualité écologique','Non évalué','Typha angustifolia'),(45,'Tamaris africain','zones humides','arbre.jpeg',NULL,'Le tamaris résiste aux sols salins et participe à la protection contre l’érosion dans les zones côtières.',1,'tamarix','Plantes vasculaires','Angiospermes','Indicateur de la qualité écologique','Non évalué','Tamarix africana'),(46,'Salicorne européenne','zones humides','plante6.jpeg',NULL,'La salicorne pousse dans les marais salés et est un indicateur écologique des écosystèmes halophiles.',1,'salicornia','Plantes vasculaires','Angiospermes','Indicateur de la qualité écologique','Non évalué','Salicornia europaea'),(47,'Lavande de mer','zones humides','plante3.jpeg',NULL,'Plante halophyte typique des zones humides salées, contribuant à la biodiversité florale.',1,'limonium','Plantes vasculaires','Angiospermes','Indicateur de la qualité écologique','Non évalué','Limonium monopetalum'),(48,'Nigelle des champs','zones humides','flower1.jpeg',NULL,'Plante herbacée reconnaissable à ses fleurs fines, souvent utilisée en phytothérapie traditionnelle.',1,'nigella','Plantes vasculaires','Angiospermes','Indicateur de la qualité écologique','Non évalué','Nigella arvensis'),(49,'Reichardie de Tanger','zones humides','flower2.jpeg',NULL,'Plante spontanée des milieux ouverts, résistante à la sécheresse et aux sols pauvres.',1,'reichardia','Plantes vasculaires','Angiospermes','Indicateur de la qualité écologique','Non évalué','Reichardia tingitana'),(50,'Datura stramoine','zones humides','flower3.jpeg',NULL,'Plante aux grandes fleurs en trompette, connue pour ses propriétés médicinales mais aussi toxiques.',1,'datura','Plantes vasculaires','Angiospermes','Indicateur de la qualité écologique','Non évalué','Datura stramonium'),(51,'Tortue d’Hermann','zones sèches et humides','tort.jpeg',NULL,'Espèce terrestre protégée, indicatrice de la biodiversité des milieux ouverts.',3,'hermann','Testudinidae (Tortues terrestres)','Testudines','Espèce parapluie pour la conservation des habitats','Quasi menacé','Testudo hermanni'),(52,'Cistude d’Europe','zones humides','tor.jpeg',NULL,'Tortue aquatique vivant dans les étangs et rivières calmes, indicatrice de la qualité de l’eau.',3,'emys','Emydidae (Tortues d’eau douce)','Testudines','Indicateur de la qualité des milieux aquatiques','Vulnérable','Emys orbicularis'),(53,'Couleuvre à collier','zones humides','croc.jpeg',NULL,'Serpent non venimeux, excellent nageur, vivant près des mares, rivières et étangs.',3,'natrix','Colubridae (Couleuvres)','Squamata','Régulateur naturel des populations de batraciens','Préoccupation mineure','Natrix natrix'),(54,'Libellule','zones humides, marais, étangs','inse1.jpeg',NULL,'La libellule est un insecte aux ailes transparentes qui chasse les moustiques en vol.',4,'libellule','Libellulidae','Odonata','Contrôle naturel des populations de moustiques','Préoccupation mineure','Libellula depressa'),(55,'Mouche','divers habitats','images.webp',NULL,'La mouche est un insecte commun que l’on trouve dans presque tous les environnements.',4,'mouche','Muscidae','Diptera','Participant à la décomposition de la matière organique','Non menacé','Musca domestica'),(56,'Papillon monarque','zones ouvertes, prairies','papillon.jpeg',NULL,'Le papillon monarque est célèbre pour sa migration annuelle sur plusieurs milliers de kilomètres.',4,'papillon-monarque','Nymphalidae','Lepidoptera','Pollinisateur important','Préoccupation mineure','Danaus plexippus');
/*!40000 ALTER TABLE `espece` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `messenger_messages`
--

DROP TABLE IF EXISTS `messenger_messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `messenger_messages` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `body` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `headers` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue_name` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` datetime NOT NULL COMMENT '(DC2Type:datetime_immutable)',
  `available_at` datetime NOT NULL COMMENT '(DC2Type:datetime_immutable)',
  `delivered_at` datetime DEFAULT NULL COMMENT '(DC2Type:datetime_immutable)',
  PRIMARY KEY (`id`),
  KEY `IDX_75EA56E0FB7336F0` (`queue_name`),
  KEY `IDX_75EA56E0E3BD61CE` (`available_at`),
  KEY `IDX_75EA56E016BA31DB` (`delivered_at`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `messenger_messages`
--

LOCK TABLES `messenger_messages` WRITE;
/*!40000 ALTER TABLE `messenger_messages` DISABLE KEYS */;
INSERT INTO `messenger_messages` VALUES (1,'O:36:\\\"Symfony\\\\Component\\\\Messenger\\\\Envelope\\\":2:{s:44:\\\"\\0Symfony\\\\Component\\\\Messenger\\\\Envelope\\0stamps\\\";a:1:{s:46:\\\"Symfony\\\\Component\\\\Messenger\\\\Stamp\\\\BusNameStamp\\\";a:1:{i:0;O:46:\\\"Symfony\\\\Component\\\\Messenger\\\\Stamp\\\\BusNameStamp\\\":1:{s:55:\\\"\\0Symfony\\\\Component\\\\Messenger\\\\Stamp\\\\BusNameStamp\\0busName\\\";s:21:\\\"messenger.bus.default\\\";}}}s:45:\\\"\\0Symfony\\\\Component\\\\Messenger\\\\Envelope\\0message\\\";O:51:\\\"Symfony\\\\Component\\\\Mailer\\\\Messenger\\\\SendEmailMessage\\\":2:{s:60:\\\"\\0Symfony\\\\Component\\\\Mailer\\\\Messenger\\\\SendEmailMessage\\0message\\\";O:28:\\\"Symfony\\\\Component\\\\Mime\\\\Email\\\":6:{i:0;N;i:1;N;i:2;s:134:\\\"<p><strong>Nom :</strong> user</p><p><strong>Email :</strong> hrabisalma205@gmail.com</p><p><strong>Message :</strong><br>salmasm,</p>\\\";i:3;s:5:\\\"utf-8\\\";i:4;a:0:{}i:5;a:2:{i:0;O:37:\\\"Symfony\\\\Component\\\\Mime\\\\Header\\\\Headers\\\":2:{s:46:\\\"\\0Symfony\\\\Component\\\\Mime\\\\Header\\\\Headers\\0headers\\\";a:3:{s:4:\\\"from\\\";a:1:{i:0;O:47:\\\"Symfony\\\\Component\\\\Mime\\\\Header\\\\MailboxListHeader\\\":5:{s:50:\\\"\\0Symfony\\\\Component\\\\Mime\\\\Header\\\\AbstractHeader\\0name\\\";s:4:\\\"From\\\";s:56:\\\"\\0Symfony\\\\Component\\\\Mime\\\\Header\\\\AbstractHeader\\0lineLength\\\";i:76;s:50:\\\"\\0Symfony\\\\Component\\\\Mime\\\\Header\\\\AbstractHeader\\0lang\\\";N;s:53:\\\"\\0Symfony\\\\Component\\\\Mime\\\\Header\\\\AbstractHeader\\0charset\\\";s:5:\\\"utf-8\\\";s:58:\\\"\\0Symfony\\\\Component\\\\Mime\\\\Header\\\\MailboxListHeader\\0addresses\\\";a:1:{i:0;O:30:\\\"Symfony\\\\Component\\\\Mime\\\\Address\\\":2:{s:39:\\\"\\0Symfony\\\\Component\\\\Mime\\\\Address\\0address\\\";s:23:\\\"hrabisalma205@gmail.com\\\";s:36:\\\"\\0Symfony\\\\Component\\\\Mime\\\\Address\\0name\\\";s:0:\\\"\\\";}}}}s:2:\\\"to\\\";a:1:{i:0;O:47:\\\"Symfony\\\\Component\\\\Mime\\\\Header\\\\MailboxListHeader\\\":5:{s:50:\\\"\\0Symfony\\\\Component\\\\Mime\\\\Header\\\\AbstractHeader\\0name\\\";s:2:\\\"To\\\";s:56:\\\"\\0Symfony\\\\Component\\\\Mime\\\\Header\\\\AbstractHeader\\0lineLength\\\";i:76;s:50:\\\"\\0Symfony\\\\Component\\\\Mime\\\\Header\\\\AbstractHeader\\0lang\\\";N;s:53:\\\"\\0Symfony\\\\Component\\\\Mime\\\\Header\\\\AbstractHeader\\0charset\\\";s:5:\\\"utf-8\\\";s:58:\\\"\\0Symfony\\\\Component\\\\Mime\\\\Header\\\\MailboxListHeader\\0addresses\\\";a:1:{i:0;O:30:\\\"Symfony\\\\Component\\\\Mime\\\\Address\\\":2:{s:39:\\\"\\0Symfony\\\\Component\\\\Mime\\\\Address\\0address\\\";s:22:\\\"salmahrabi91@gmaim.com\\\";s:36:\\\"\\0Symfony\\\\Component\\\\Mime\\\\Address\\0name\\\";s:0:\\\"\\\";}}}}s:7:\\\"subject\\\";a:1:{i:0;O:48:\\\"Symfony\\\\Component\\\\Mime\\\\Header\\\\UnstructuredHeader\\\":5:{s:50:\\\"\\0Symfony\\\\Component\\\\Mime\\\\Header\\\\AbstractHeader\\0name\\\";s:7:\\\"Subject\\\";s:56:\\\"\\0Symfony\\\\Component\\\\Mime\\\\Header\\\\AbstractHeader\\0lineLength\\\";i:76;s:50:\\\"\\0Symfony\\\\Component\\\\Mime\\\\Header\\\\AbstractHeader\\0lang\\\";N;s:53:\\\"\\0Symfony\\\\Component\\\\Mime\\\\Header\\\\AbstractHeader\\0charset\\\";s:5:\\\"utf-8\\\";s:55:\\\"\\0Symfony\\\\Component\\\\Mime\\\\Header\\\\UnstructuredHeader\\0value\\\";s:38:\\\"Nouveau message depuis la page Contact\\\";}}}s:49:\\\"\\0Symfony\\\\Component\\\\Mime\\\\Header\\\\Headers\\0lineLength\\\";i:76;}i:1;N;}}s:61:\\\"\\0Symfony\\\\Component\\\\Mailer\\\\Messenger\\\\SendEmailMessage\\0envelope\\\";N;}}','[]','default','2025-07-05 12:59:54','2025-07-05 12:59:54',NULL),(2,'O:36:\\\"Symfony\\\\Component\\\\Messenger\\\\Envelope\\\":2:{s:44:\\\"\\0Symfony\\\\Component\\\\Messenger\\\\Envelope\\0stamps\\\";a:1:{s:46:\\\"Symfony\\\\Component\\\\Messenger\\\\Stamp\\\\BusNameStamp\\\";a:1:{i:0;O:46:\\\"Symfony\\\\Component\\\\Messenger\\\\Stamp\\\\BusNameStamp\\\":1:{s:55:\\\"\\0Symfony\\\\Component\\\\Messenger\\\\Stamp\\\\BusNameStamp\\0busName\\\";s:21:\\\"messenger.bus.default\\\";}}}s:45:\\\"\\0Symfony\\\\Component\\\\Messenger\\\\Envelope\\0message\\\";O:51:\\\"Symfony\\\\Component\\\\Mailer\\\\Messenger\\\\SendEmailMessage\\\":2:{s:60:\\\"\\0Symfony\\\\Component\\\\Mailer\\\\Messenger\\\\SendEmailMessage\\0message\\\";O:28:\\\"Symfony\\\\Component\\\\Mime\\\\Email\\\":6:{i:0;N;i:1;N;i:2;s:130:\\\"<p><strong>Nom :</strong> olfa</p><p><strong>Email :</strong> hrabisalma205@gmail.com</p><p><strong>Message :</strong><br>jjgu</p>\\\";i:3;s:5:\\\"utf-8\\\";i:4;a:0:{}i:5;a:2:{i:0;O:37:\\\"Symfony\\\\Component\\\\Mime\\\\Header\\\\Headers\\\":2:{s:46:\\\"\\0Symfony\\\\Component\\\\Mime\\\\Header\\\\Headers\\0headers\\\";a:3:{s:4:\\\"from\\\";a:1:{i:0;O:47:\\\"Symfony\\\\Component\\\\Mime\\\\Header\\\\MailboxListHeader\\\":5:{s:50:\\\"\\0Symfony\\\\Component\\\\Mime\\\\Header\\\\AbstractHeader\\0name\\\";s:4:\\\"From\\\";s:56:\\\"\\0Symfony\\\\Component\\\\Mime\\\\Header\\\\AbstractHeader\\0lineLength\\\";i:76;s:50:\\\"\\0Symfony\\\\Component\\\\Mime\\\\Header\\\\AbstractHeader\\0lang\\\";N;s:53:\\\"\\0Symfony\\\\Component\\\\Mime\\\\Header\\\\AbstractHeader\\0charset\\\";s:5:\\\"utf-8\\\";s:58:\\\"\\0Symfony\\\\Component\\\\Mime\\\\Header\\\\MailboxListHeader\\0addresses\\\";a:1:{i:0;O:30:\\\"Symfony\\\\Component\\\\Mime\\\\Address\\\":2:{s:39:\\\"\\0Symfony\\\\Component\\\\Mime\\\\Address\\0address\\\";s:23:\\\"hrabisalma205@gmail.com\\\";s:36:\\\"\\0Symfony\\\\Component\\\\Mime\\\\Address\\0name\\\";s:0:\\\"\\\";}}}}s:2:\\\"to\\\";a:1:{i:0;O:47:\\\"Symfony\\\\Component\\\\Mime\\\\Header\\\\MailboxListHeader\\\":5:{s:50:\\\"\\0Symfony\\\\Component\\\\Mime\\\\Header\\\\AbstractHeader\\0name\\\";s:2:\\\"To\\\";s:56:\\\"\\0Symfony\\\\Component\\\\Mime\\\\Header\\\\AbstractHeader\\0lineLength\\\";i:76;s:50:\\\"\\0Symfony\\\\Component\\\\Mime\\\\Header\\\\AbstractHeader\\0lang\\\";N;s:53:\\\"\\0Symfony\\\\Component\\\\Mime\\\\Header\\\\AbstractHeader\\0charset\\\";s:5:\\\"utf-8\\\";s:58:\\\"\\0Symfony\\\\Component\\\\Mime\\\\Header\\\\MailboxListHeader\\0addresses\\\";a:1:{i:0;O:30:\\\"Symfony\\\\Component\\\\Mime\\\\Address\\\":2:{s:39:\\\"\\0Symfony\\\\Component\\\\Mime\\\\Address\\0address\\\";s:22:\\\"salmahrabi91@gmaim.com\\\";s:36:\\\"\\0Symfony\\\\Component\\\\Mime\\\\Address\\0name\\\";s:0:\\\"\\\";}}}}s:7:\\\"subject\\\";a:1:{i:0;O:48:\\\"Symfony\\\\Component\\\\Mime\\\\Header\\\\UnstructuredHeader\\\":5:{s:50:\\\"\\0Symfony\\\\Component\\\\Mime\\\\Header\\\\AbstractHeader\\0name\\\";s:7:\\\"Subject\\\";s:56:\\\"\\0Symfony\\\\Component\\\\Mime\\\\Header\\\\AbstractHeader\\0lineLength\\\";i:76;s:50:\\\"\\0Symfony\\\\Component\\\\Mime\\\\Header\\\\AbstractHeader\\0lang\\\";N;s:53:\\\"\\0Symfony\\\\Component\\\\Mime\\\\Header\\\\AbstractHeader\\0charset\\\";s:5:\\\"utf-8\\\";s:55:\\\"\\0Symfony\\\\Component\\\\Mime\\\\Header\\\\UnstructuredHeader\\0value\\\";s:38:\\\"Nouveau message depuis la page Contact\\\";}}}s:49:\\\"\\0Symfony\\\\Component\\\\Mime\\\\Header\\\\Headers\\0lineLength\\\";i:76;}i:1;N;}}s:61:\\\"\\0Symfony\\\\Component\\\\Mailer\\\\Messenger\\\\SendEmailMessage\\0envelope\\\";N;}}','[]','default','2025-07-05 13:00:43','2025-07-05 13:00:43',NULL),(3,'O:36:\\\"Symfony\\\\Component\\\\Messenger\\\\Envelope\\\":2:{s:44:\\\"\\0Symfony\\\\Component\\\\Messenger\\\\Envelope\\0stamps\\\";a:1:{s:46:\\\"Symfony\\\\Component\\\\Messenger\\\\Stamp\\\\BusNameStamp\\\";a:1:{i:0;O:46:\\\"Symfony\\\\Component\\\\Messenger\\\\Stamp\\\\BusNameStamp\\\":1:{s:55:\\\"\\0Symfony\\\\Component\\\\Messenger\\\\Stamp\\\\BusNameStamp\\0busName\\\";s:21:\\\"messenger.bus.default\\\";}}}s:45:\\\"\\0Symfony\\\\Component\\\\Messenger\\\\Envelope\\0message\\\";O:51:\\\"Symfony\\\\Component\\\\Mailer\\\\Messenger\\\\SendEmailMessage\\\":2:{s:60:\\\"\\0Symfony\\\\Component\\\\Mailer\\\\Messenger\\\\SendEmailMessage\\0message\\\";O:28:\\\"Symfony\\\\Component\\\\Mime\\\\Email\\\":6:{i:0;N;i:1;N;i:2;s:127:\\\"<p><strong>Nom :</strong> olfa</p><p><strong>Email :</strong> hrabisalma205@gmail.com</p><p><strong>Message :</strong><br>j</p>\\\";i:3;s:5:\\\"utf-8\\\";i:4;a:0:{}i:5;a:2:{i:0;O:37:\\\"Symfony\\\\Component\\\\Mime\\\\Header\\\\Headers\\\":2:{s:46:\\\"\\0Symfony\\\\Component\\\\Mime\\\\Header\\\\Headers\\0headers\\\";a:3:{s:4:\\\"from\\\";a:1:{i:0;O:47:\\\"Symfony\\\\Component\\\\Mime\\\\Header\\\\MailboxListHeader\\\":5:{s:50:\\\"\\0Symfony\\\\Component\\\\Mime\\\\Header\\\\AbstractHeader\\0name\\\";s:4:\\\"From\\\";s:56:\\\"\\0Symfony\\\\Component\\\\Mime\\\\Header\\\\AbstractHeader\\0lineLength\\\";i:76;s:50:\\\"\\0Symfony\\\\Component\\\\Mime\\\\Header\\\\AbstractHeader\\0lang\\\";N;s:53:\\\"\\0Symfony\\\\Component\\\\Mime\\\\Header\\\\AbstractHeader\\0charset\\\";s:5:\\\"utf-8\\\";s:58:\\\"\\0Symfony\\\\Component\\\\Mime\\\\Header\\\\MailboxListHeader\\0addresses\\\";a:1:{i:0;O:30:\\\"Symfony\\\\Component\\\\Mime\\\\Address\\\":2:{s:39:\\\"\\0Symfony\\\\Component\\\\Mime\\\\Address\\0address\\\";s:23:\\\"hrabisalma205@gmail.com\\\";s:36:\\\"\\0Symfony\\\\Component\\\\Mime\\\\Address\\0name\\\";s:0:\\\"\\\";}}}}s:2:\\\"to\\\";a:1:{i:0;O:47:\\\"Symfony\\\\Component\\\\Mime\\\\Header\\\\MailboxListHeader\\\":5:{s:50:\\\"\\0Symfony\\\\Component\\\\Mime\\\\Header\\\\AbstractHeader\\0name\\\";s:2:\\\"To\\\";s:56:\\\"\\0Symfony\\\\Component\\\\Mime\\\\Header\\\\AbstractHeader\\0lineLength\\\";i:76;s:50:\\\"\\0Symfony\\\\Component\\\\Mime\\\\Header\\\\AbstractHeader\\0lang\\\";N;s:53:\\\"\\0Symfony\\\\Component\\\\Mime\\\\Header\\\\AbstractHeader\\0charset\\\";s:5:\\\"utf-8\\\";s:58:\\\"\\0Symfony\\\\Component\\\\Mime\\\\Header\\\\MailboxListHeader\\0addresses\\\";a:1:{i:0;O:30:\\\"Symfony\\\\Component\\\\Mime\\\\Address\\\":2:{s:39:\\\"\\0Symfony\\\\Component\\\\Mime\\\\Address\\0address\\\";s:22:\\\"salmahrabi91@gmaim.com\\\";s:36:\\\"\\0Symfony\\\\Component\\\\Mime\\\\Address\\0name\\\";s:0:\\\"\\\";}}}}s:7:\\\"subject\\\";a:1:{i:0;O:48:\\\"Symfony\\\\Component\\\\Mime\\\\Header\\\\UnstructuredHeader\\\":5:{s:50:\\\"\\0Symfony\\\\Component\\\\Mime\\\\Header\\\\AbstractHeader\\0name\\\";s:7:\\\"Subject\\\";s:56:\\\"\\0Symfony\\\\Component\\\\Mime\\\\Header\\\\AbstractHeader\\0lineLength\\\";i:76;s:50:\\\"\\0Symfony\\\\Component\\\\Mime\\\\Header\\\\AbstractHeader\\0lang\\\";N;s:53:\\\"\\0Symfony\\\\Component\\\\Mime\\\\Header\\\\AbstractHeader\\0charset\\\";s:5:\\\"utf-8\\\";s:55:\\\"\\0Symfony\\\\Component\\\\Mime\\\\Header\\\\UnstructuredHeader\\0value\\\";s:38:\\\"Nouveau message depuis la page Contact\\\";}}}s:49:\\\"\\0Symfony\\\\Component\\\\Mime\\\\Header\\\\Headers\\0lineLength\\\";i:76;}i:1;N;}}s:61:\\\"\\0Symfony\\\\Component\\\\Mailer\\\\Messenger\\\\SendEmailMessage\\0envelope\\\";N;}}','[]','default','2025-07-05 13:04:24','2025-07-05 13:04:24',NULL);
/*!40000 ALTER TABLE `messenger_messages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `parcours_touristique`
--

DROP TABLE IF EXISTS `parcours_touristique`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `parcours_touristique` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `resume` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `duree` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `difficulte` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `parcours_touristique`
--

LOCK TABLES `parcours_touristique` WRITE;
/*!40000 ALTER TABLE `parcours_touristique` DISABLE KEYS */;
INSERT INTO `parcours_touristique` VALUES (1,'Oued Soud - Circuit écologique','Le circuit n°2 dans l\'Oued Soud offre une expérience immersive au cœur de la biodiversité locale avec un parcours de 740 mètres, combinant sensibilisation environnementale et observation de la faune.','image12.png',NULL,NULL,'oued-soud---circuit-écologique'),(2,'Sebkhet Halk El Menzel','Découverte de l\'écosystème unique de cette sebkha, habitat crucial pour les oiseaux migrateurs et la flore halophile.','image11.png',NULL,NULL,'sebkhet-halk-el-menzel');
/*!40000 ALTER TABLE `parcours_touristique` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `partenaire`
--

DROP TABLE IF EXISTS `partenaire`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `partenaire` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `logo` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `site_web` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `partenaire`
--

LOCK TABLES `partenaire` WRITE;
/*!40000 ALTER TABLE `partenaire` DISABLE KEYS */;
INSERT INTO `partenaire` VALUES (1,'Sponsor 1','cap.png',NULL),(2,'Sponsor 2','capt1.png',NULL),(3,'Sponsor 3','capt2.png',NULL),(4,'Sponsor 4','capt3.png',NULL),(5,'Sponsor 5','capt4.png',NULL),(6,'Sponsor 7','capt6.png',NULL),(7,'Sponsor 8','capt7.png',NULL),(8,'Sponsor 9','capt8.png',NULL),(9,'Sponsor 9','capt9.png',NULL),(10,'Sponsor 9','capt10.png',NULL),(11,'Sponsor 9','capt11.png',NULL),(12,'Sponsor 9','cap12.png',NULL),(13,'Sponsor 9','cap13.png',NULL),(14,'Sponsor 9','cap14.png',NULL),(15,'Sponsor 9','cap15.png',NULL);
/*!40000 ALTER TABLE `partenaire` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `point_interet`
--

DROP TABLE IF EXISTS `point_interet`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `point_interet` (
  `id` int NOT NULL AUTO_INCREMENT,
  `parcours_id` int NOT NULL,
  `titre` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `position` int DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `parcours_id` (`parcours_id`),
  CONSTRAINT `point_interet_ibfk_1` FOREIGN KEY (`parcours_id`) REFERENCES `parcours_touristique` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `point_interet`
--

LOCK TABLES `point_interet` WRITE;
/*!40000 ALTER TABLE `point_interet` DISABLE KEYS */;
INSERT INTO `point_interet` VALUES (16,1,'Point A : Départ du circuit','Début de la visite depuis le point A, point de départ pour découvrir la zone humide de Wadi Soud. Ce lieu est reconnu pour son importance écologique et sert de refuge à de nombreuses espèces. Un panneau d’accueil fournit des informations générales sur le site, son rôle dans la préservation de la biodiversité et les efforts de conservation en cours.','image12.png',1,'2025-07-05 13:18:13','2025-07-05 13:18:51'),(17,1,'Premier arrêt : Panneau sur la faune','Au premier arrêt, vous trouverez un panneau d’information dédié à la faune locale de Wadi Soud. L’accent est mis sur les oiseaux aquatiques et autres espèces visibles dans les zones humides : Canards sarcelés, foulques, hérons, ibis, et râles. Ils se nourrissent principalement de petits poissons, crustacés et insectes aquatiques.','image10.png',2,'2025-07-05 13:18:13','2025-07-05 13:20:01'),(18,1,'Troisième arrêt : Observation des insectes et petites espèces aquatiques','Ce point met l’accent sur la surveillance des insectes et des petites espèces aquatiques qui habitent les zones humides de Wadi Soud. La présence de libellules et de papillons est un indicateur de la santé de l’écosystème aquatique.','image15.jpg',3,'2025-07-05 13:18:13','2025-07-05 13:20:08'),(19,1,'Quatrième arrêt : Point d’observation naturelle','Ce point d’observation naturelle offre une vue panoramique sur les oiseaux aquatiques fréquentant les zones humides. Le matin est idéal pour observer canards, oies et hérons. En fin de journée, limicoles et flamants roses retournent à leurs zones de repos. Wadi Soud est une halte migratoire importante, où l’on peut voir des espèces rares selon la saison.','cap2.png',4,'2025-07-05 13:18:13','2025-07-05 13:23:38'),(20,1,'Cinquième arrêt : Observation des insectes et point d’observation naturelle combinés','Cet arrêt combine la surveillance des insectes et des petites espèces aquatiques avec un point d’observation naturelle. Les libellules et papillons indiquent un écosystème sain. On peut aussi observer les oiseaux aquatiques comme les canards, oies, hérons, limicoles et flamants roses. Wadi Soud sert de halte importante pour les oiseaux migrateurs, avec des espèces rares à observer selon la saison.','image124.jpg',5,'2025-07-05 13:18:13','2025-07-05 13:22:21'),(21,2,'Point A : Départ','Le sentier commence au point A, représentant l’entrée du site Ramsar de Sebkha Halk El Menzel. Une première signalétique informe les visiteurs de l’importance écologique du site et de son rôle dans la conservation des zones humides. Coordonnées : 35°58\'18.10\"N, 10°31\'27.65\"E.','cap2.png',1,'2025-07-05 13:32:40','2025-07-05 13:32:40'),(22,2,'Zone de reboisement','Le parcours passe par une zone de reboisement où les visiteurs peuvent observer des espèces locales comme le tamaris et le casuarina. Cette zone a été restaurée après un nettoyage de 5400 m² et un périmètre reboisé de 300 mètres.','cap3.png',2,'2025-07-05 13:32:40','2025-07-05 13:32:40'),(23,2,'Passage du cours d’eau','Ce tronçon traverse un cours d’eau se déversant dans la sebkha principale. C’est l’occasion pour les visiteurs de comprendre l’hydrologie locale et l’importance de ces systèmes pour la régulation de l’eau.','cap4.png',3,'2025-07-05 13:32:40','2025-07-05 13:32:40'),(24,2,'Point B : Arrivée','La visite se termine au point B avec un panneau explicatif sur la faune et la flore locales. Les informations fournies permettent de mieux comprendre l’écosystème unique de la sebkha. Coordonnées : 35°58\'15.59\"N, 10°31\'8.48\"E.','cap5.png',4,'2025-07-05 13:32:40','2025-07-05 13:32:40'),(25,2,'Observatoire d’oiseaux','Une plateforme d’observation permet de voir diverses espèces d’oiseaux selon la saison. Le site est un lieu de repos important pour les oiseaux migrateurs. On peut observer des flamants, hérons, canards et autres espèces aquatiques.','cap6.png',5,'2025-07-05 13:32:40','2025-07-05 13:32:40');
/*!40000 ALTER TABLE `point_interet` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `zone`
--

DROP TABLE IF EXISTS `zone`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `zone` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `region` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `zone`
--

LOCK TABLES `zone` WRITE;
/*!40000 ALTER TABLE `zone` DISABLE KEYS */;
/*!40000 ALTER TABLE `zone` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-08-08 14:22:19
