-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: fast_webs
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
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL,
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
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL,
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
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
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
-- Table structure for table `faqs`
--

DROP TABLE IF EXISTS `faqs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `faqs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `page` varchar(255) NOT NULL,
  `anchor` varchar(255) DEFAULT NULL,
  `question` varchar(255) NOT NULL,
  `answer` text NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(10) unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `faqs_page_index` (`page`)
) ENGINE=InnoDB AUTO_INCREMENT=74 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `faqs`
--

LOCK TABLES `faqs` WRITE;
/*!40000 ALTER TABLE `faqs` DISABLE KEYS */;
INSERT INTO `faqs` VALUES (46,'home',NULL,'How can you build a website in 48 hours?','<p>Your project manager gets your brief ready before the clock starts, so your developer spends the first 24 hours designing and building. The next 24 go to your preview, testing, connecting your domain and putting it live. We start no more than two new websites a day, so every build gets full attention.</p>',1,1,'2026-12-21 10:45:33','2026-12-21 10:45:33'),(47,'home',NULL,'What does the $50 a month cover?','<p>Hosting, your SSL certificate, security and software updates, and the changes you ask for: text, photos, prices, new sections and new standard pages. Your first month is included in the $150.</p>',1,2,'2026-12-21 10:45:33','2026-12-21 10:45:33'),(48,'home',NULL,'What if I don’t like my website?','<p>Tell your project manager what to change before launch. If you’re still not happy before your website goes live, we refund your $150 in full.</p>',1,3,'2026-12-21 10:45:33','2026-12-21 10:45:33'),(49,'home',NULL,'Do I own my website?','<p>You can buy it outright at any time for $500. You get all the files, your domain, help moving your hosting and one more month of support. The FAST WEBS credit and link stay in your footer.</p>',1,4,'2026-12-21 10:45:33','2026-12-21 10:45:33'),(50,'home',NULL,'Is there a contract?','<p>No. You pay month to month and can stop whenever you like. If you stop without buying your website, we take it offline at the end of the month you’ve paid for.</p>',1,5,'2026-12-21 10:45:33','2026-12-21 10:45:33'),(51,'home',NULL,'Do you build online stores?','<p>Not yet. Right now we build websites for service businesses, such as clinics, consultants, trades, agencies and schools. If you mainly sell products online, a store platform like Shopify is built for that.</p>',1,6,'2026-12-21 10:45:33','2026-12-21 10:45:33'),(52,'pricing',NULL,'When do I pay the $150?','<p>When you’re ready to start. It covers the design, the build and your first month. Your $50 monthly payment starts from your second month.</p>',1,1,'2026-12-21 10:45:33','2026-12-21 10:45:33'),(53,'pricing',NULL,'Can I get my $150 back?','<p>Yes. If you’re not happy with your website before it goes live, we refund the full $150. Monthly payments of $50 aren’t refundable.</p>',1,2,'2026-12-21 10:45:33','2026-12-21 10:45:33'),(54,'pricing',NULL,'What counts as a free change?','<p>Changes to your text, photos and prices, new sections on a page, and new standard pages such as an extra service page. Send them to your project manager, and they’re usually done within 24 to 48 working hours.</p>',1,3,'2026-12-21 10:45:33','2026-12-21 10:45:33'),(55,'pricing',NULL,'What costs extra?','<p>Bigger work, such as a booking system or a full redesign. We quote it in writing before anything starts, so you always know the price first.</p>',1,4,'2026-12-21 10:45:33','2026-12-21 10:45:33'),(56,'pricing',NULL,'How do I pay?','<p>By Visa or Mastercard debit or credit card, or with Apple Pay.</p>',1,5,'2026-12-21 10:45:33','2026-12-21 10:45:33'),(57,'pricing',NULL,'Are there any other fees?','<p>If you need a new domain name, we confirm its cost with you before we buy it. Everything else your website needs is in your plan.</p>',1,6,'2026-12-21 10:45:33','2026-12-21 10:45:33'),(58,'services',NULL,'Why don’t you show prices for SEO, social media and apps?','<p>Because they depend on your goals. SEO for one town is a very different job from SEO for a whole country. Tell us what you need and we’ll send a written quote before any work starts.</p>',1,1,'2026-12-21 10:45:33','2026-12-21 10:45:33'),(59,'services',NULL,'Do I need a FAST WEBS website to use your other services?','<p>No. Each service is available with or without a FAST WEBS website. They work well together, though, because one team gets to know your whole business.</p>',1,2,'2026-12-21 10:45:33','2026-12-21 10:45:33'),(60,'services',NULL,'Which businesses do you build websites for?','<p>Service businesses: clinics, consultants, agencies, trades, schools, property firms and more. We don’t build online stores yet.</p>',1,3,'2026-12-21 10:45:33','2026-12-21 10:45:33'),(61,'services',NULL,'Who will I work with?','<p>Your own project manager, who plans your work and handles every request, and a developer, who builds it. You talk to the same people every time.</p>',1,4,'2026-12-21 10:45:33','2026-12-21 10:45:33'),(62,'how-it-works',NULL,'When does my 48-hour clock start?','<p>When your completed brief reaches us. Most clients fill it in with us on their first call, so the clock can start the same day.</p>',1,1,'2026-12-21 10:45:33','2026-12-21 10:45:33'),(63,'how-it-works',NULL,'What do I need to have ready?','<p>Your logo if you have one, any photos you’d like to use, your services and prices, and your domain login. No text? Your project manager writes it from your brief.</p>',1,2,'2026-12-21 10:45:33','2026-12-21 10:45:33'),(64,'how-it-works',NULL,'Can I see my website before it goes live?','<p>Yes. Your project manager sends you a preview, so you can check it and ask for changes before launch.</p>',1,3,'2026-12-21 10:45:33','2026-12-21 10:45:33'),(65,'how-it-works',NULL,'What if I need changes after launch?','<p>Message your project manager. Most changes are done within 24 to 48 working hours, at no extra cost.</p>',1,4,'2026-12-21 10:45:33','2026-12-21 10:45:33'),(66,'how-it-works',NULL,'Do you need my domain?','<p>If you already have one, we connect it for you. If you don’t, we can register one for you and confirm the cost with you before we buy it.</p>',1,5,'2026-12-21 10:45:33','2026-12-21 10:45:33'),(67,'compare',NULL,'Why not just use Shopify, Wix or Squarespace?','<p>They’re good tools if you have the time to design, write and update your website yourself. FAST WEBS is for owners who would rather hand that work to a team.</p>',1,1,'2026-12-21 10:45:33','2026-12-21 10:45:33'),(68,'compare',NULL,'Can I move from a website builder to FAST WEBS?','<p>Yes. Add your current website address to your brief. We design your new website from scratch and can reuse your text and photos.</p>',1,2,'2026-12-21 10:45:33','2026-12-21 10:45:33'),(69,'compare',NULL,'Will my website look like a template?','<p>No. Your developer designs every page from scratch for your business. There are no themes to pick from.</p>',1,3,'2026-12-21 10:45:33','2026-12-21 10:45:33'),(70,'compare',NULL,'Who makes changes to my website?','<p>Our team does. Message your project manager with what you need, and your developer makes the change.</p>',1,4,'2026-12-21 10:45:33','2026-12-21 10:45:33'),(71,'contact',NULL,'What happens on the call?','<p>We ask about your business and your customers, and fill in your website brief together. When it’s done, your 48-hour clock starts.</p>',1,1,'2026-12-21 10:45:33','2026-12-21 10:45:33'),(72,'contact',NULL,'How will you get back to me?','<p>By email, or by phone if you leave your number. We’ll arrange a call at a time that suits you.</p>',1,2,'2026-12-21 10:45:33','2026-12-21 10:45:33'),(73,'contact',NULL,'Do you work with businesses outside the US?','<p>Yes. We work with businesses in the US, the UK and Europe, and arrange calls around your time zone.</p>',1,3,'2026-12-21 10:45:33','2026-12-21 10:45:33');
/*!40000 ALTER TABLE `faqs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `inquiries`
--

DROP TABLE IF EXISTS `inquiries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `inquiries` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `form` varchar(255) NOT NULL DEFAULT 'Website inquiry',
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `business` varchar(255) DEFAULT NULL,
  `service` varchar(255) DEFAULT NULL,
  `best_time` varchar(255) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `details` longtext DEFAULT NULL,
  `answers` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`answers`)),
  `cta` varchar(255) DEFAULT NULL,
  `page` varchar(255) DEFAULT NULL,
  `time_zone` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'new',
  `notes` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `inquiries_status_index` (`status`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `inquiries`
--

LOCK TABLES `inquiries` WRITE;
/*!40000 ALTER TABLE `inquiries` DISABLE KEYS */;
INSERT INTO `inquiries` VALUES (3,'Website questionnaire','Test Client','test@example.com','+1 555 010 0000','Test Dental Studio','Luxury Website',NULL,NULL,'New website questionnaire\r\n\r\nAbout you\r\nYour full name: Test Client\r\nYour role in the business: Owner\r\nEmail address: test@example.com\r\nPhone or WhatsApp number: +1 555 010 0000\r\nHow should we contact you?: Either\r\nCountry you’re based in: United States\r\nWho approves the website?: Me\r\n\r\nYour business\r\nBusiness name: Test Dental Studio\r\nIndustry: Health, medical or dental\r\nWhat does your business do? Describe it as you would to a new customer.: A family dental clinic offering check-ups, whitening and Invisalign.\r\nWho do you sell to?: Consumers (B2C)\r\nHow do you operate?: From a shop, office or clinic\r\nWhere are your customers? Cities, regions or countries you serve: Austin, Texas and nearby towns\r\nYear started: 2015\r\nTeam size: 2 to 10\r\nYour story: why did you start, and what do you care about?: Started by two dentists who wanted calmer visits.\r\nWhy do customers choose you over others?: Evening appointments and no-pressure treatment plans.\r\nAwards, certifications, memberships, press or notable clients: Member of a state dental association (test).\r\n\r\nProducts and services\r\nList your main products or services, with a short description and price (or starting price) for each:\r\nCheck-up and clean: from $120\r\nWhitening: from $299\r\nInvisalign: from $3,500\r\nWhich 3 bring in the most money or matter most?: Invisalign, whitening, check-ups\r\nShould prices appear on the website?: Starting prices only\r\nHow does a customer buy from you today, step by step?: They book online, we confirm by text.\r\nCurrent offers, packages, guarantees or seasonal promotions: Free consultation for Invisalign\r\n\r\nYour customers\r\nDescribe your ideal customer: Families and young professionals, 25 to 55, in Austin\r\nWhat problem or goal brings them to you?: Nervous about the dentist, want a nicer smile\r\nWhat do they usually ask or worry about before buying?: Does it hurt? Do you take my insurance?\r\nHow do customers find you today?: Google search, Google Maps\r\nLanguages your customers speak: English, Spanish\r\n\r\nCompetitors and market\r\nYour main competitors: names and website addresses:\r\nExample Dental A: example-a.com\r\nExample Dental B: example-b.com\r\nThe top companies in your niche you look up to (any country): A well-known dental chain\r\nWebsites you love (any industry) and what you like about each: example.com: big photos and calm colors\r\nWebsites or styles you don’t want, and why: Busy sites with pop-ups\r\nWhat do competitors do badly that you do well?: Evening hours\r\nTrends or changes you’re seeing in your market: More people book online\r\n\r\nGoals\r\nMain goals for the website: More bookings or appointments, Rank higher on Google\r\nThe ONE action you most want visitors to take: Book an appointment online\r\nWhat would success look like 6 months after launch?: 40 new patients a month\r\nDo you have a website now?: Yes\r\nYour current website address: https://example.com\r\nWhat’s wrong with your current website?: Slow and old\r\nAnything on the current website you want to keep?: Our logo\r\n\r\nPages and features\r\nWhat kind of website?: Business website\r\nPages: Home, About, Services, A page for each service, FAQ, Booking, Contact\r\nFeatures: Online booking, WhatsApp button, Google Maps, Google reviews\r\nTools the website should connect to: Our booking system (test)\r\n\r\nBrand and design\r\nDo you have a logo?: Yes, I’ll send it\r\nBrand colors (names or hex codes): Soft teal and white\r\nBrand fonts or a brand guide, if you have one: None\r\nPick up to 3 words for your brand: Friendly, Trustworthy, Calm\r\nOverall look: Light and minimal\r\nHow should a visitor feel in the first 5 seconds?: Relaxed and reassured\r\nAnything to avoid (colors, images, words, styles)?: Stock photos of fake smiles\r\n\r\nContent\r\nWebsite text: Please write it for me\r\nPhotos and videos: I have phone photos\r\nLink to your files (Google Drive, Dropbox, WeTransfer): https://example.com/shared-folder\r\nWhere are your real customer reviews?: Google (test)\r\nContact details to show on the website:\r\n123 Test Street, Austin\r\nMon to Fri 9 to 7\r\nQuestions you want answered on the website: Do you take insurance?\r\n\r\nDomain and search\r\nDomain name: I have one\r\nYour domain: testdentalstudio.com\r\nDo you have business email addresses (like you@yourbusiness.com)?: Yes\r\nWhat should people be able to find you for on Google?: dentist Austin, Invisalign Austin\r\nDo you have a Google Business Profile?: Yes\r\n\r\nLaunch details\r\nAny date the website must be live by?: Before 1 January\r\nOther services you’re interested in: SEO Package\r\nHow did you hear about FAST WEBS?: Instagram\r\nAnything else we should know?: This is a test submission.\r\n\r\nSent from fastwebs.us','[{\"section\":\"About you\",\"answers\":[{\"question\":\"Your full name\",\"answer\":\"Test Client\"},{\"question\":\"Your role in the business\",\"answer\":\"Owner\"},{\"question\":\"Email address\",\"answer\":\"test@example.com\"},{\"question\":\"Phone or WhatsApp number\",\"answer\":\"+1 555 010 0000\"},{\"question\":\"How should we contact you?\",\"answer\":\"Either\"},{\"question\":\"Country you\\u2019re based in\",\"answer\":\"United States\"},{\"question\":\"Who approves the website?\",\"answer\":\"Me\"}]},{\"section\":\"Your business\",\"answers\":[{\"question\":\"Business name\",\"answer\":\"Test Dental Studio\"},{\"question\":\"Industry\",\"answer\":\"Health, medical or dental\"},{\"question\":\"What does your business do? Describe it as you would to a new customer.\",\"answer\":\"A family dental clinic offering check-ups, whitening and Invisalign.\"},{\"question\":\"Who do you sell to?\",\"answer\":\"Consumers (B2C)\"},{\"question\":\"How do you operate?\",\"answer\":\"From a shop, office or clinic\"},{\"question\":\"Where are your customers? Cities, regions or countries you serve\",\"answer\":\"Austin, Texas and nearby towns\"},{\"question\":\"Year started\",\"answer\":\"2015\"},{\"question\":\"Team size\",\"answer\":\"2 to 10\"},{\"question\":\"Your story: why did you start, and what do you care about?\",\"answer\":\"Started by two dentists who wanted calmer visits.\"},{\"question\":\"Why do customers choose you over others?\",\"answer\":\"Evening appointments and no-pressure treatment plans.\"},{\"question\":\"Awards, certifications, memberships, press or notable clients\",\"answer\":\"Member of a state dental association (test).\"}]},{\"section\":\"Products and services\",\"answers\":[{\"question\":\"List your main products or services, with a short description and price (or starting price) for each\",\"answer\":\"Check-up and clean: from $120\\nWhitening: from $299\\nInvisalign: from $3,500\"},{\"question\":\"Which 3 bring in the most money or matter most?\",\"answer\":\"Invisalign, whitening, check-ups\"},{\"question\":\"Should prices appear on the website?\",\"answer\":\"Starting prices only\"},{\"question\":\"How does a customer buy from you today, step by step?\",\"answer\":\"They book online, we confirm by text.\"},{\"question\":\"Current offers, packages, guarantees or seasonal promotions\",\"answer\":\"Free consultation for Invisalign\"}]},{\"section\":\"Your customers\",\"answers\":[{\"question\":\"Describe your ideal customer\",\"answer\":\"Families and young professionals, 25 to 55, in Austin\"},{\"question\":\"What problem or goal brings them to you?\",\"answer\":\"Nervous about the dentist, want a nicer smile\"},{\"question\":\"What do they usually ask or worry about before buying?\",\"answer\":\"Does it hurt? Do you take my insurance?\"},{\"question\":\"How do customers find you today?\",\"answer\":\"Google search, Google Maps\"},{\"question\":\"Languages your customers speak\",\"answer\":\"English, Spanish\"}]},{\"section\":\"Competitors and market\",\"answers\":[{\"question\":\"Your main competitors: names and website addresses\",\"answer\":\"Example Dental A: example-a.com\\nExample Dental B: example-b.com\"},{\"question\":\"The top companies in your niche you look up to (any country)\",\"answer\":\"A well-known dental chain\"},{\"question\":\"Websites you love (any industry) and what you like about each\",\"answer\":\"example.com: big photos and calm colors\"},{\"question\":\"Websites or styles you don\\u2019t want, and why\",\"answer\":\"Busy sites with pop-ups\"},{\"question\":\"What do competitors do badly that you do well?\",\"answer\":\"Evening hours\"},{\"question\":\"Trends or changes you\\u2019re seeing in your market\",\"answer\":\"More people book online\"}]},{\"section\":\"Goals\",\"answers\":[{\"question\":\"Main goals for the website\",\"answer\":\"More bookings or appointments, Rank higher on Google\"},{\"question\":\"The ONE action you most want visitors to take\",\"answer\":\"Book an appointment online\"},{\"question\":\"What would success look like 6 months after launch?\",\"answer\":\"40 new patients a month\"},{\"question\":\"Do you have a website now?\",\"answer\":\"Yes\"},{\"question\":\"Your current website address\",\"answer\":\"https:\\/\\/example.com\"},{\"question\":\"What\\u2019s wrong with your current website?\",\"answer\":\"Slow and old\"},{\"question\":\"Anything on the current website you want to keep?\",\"answer\":\"Our logo\"}]},{\"section\":\"Pages and features\",\"answers\":[{\"question\":\"What kind of website?\",\"answer\":\"Business website\"},{\"question\":\"Pages\",\"answer\":\"Home, About, Services, A page for each service, FAQ, Booking, Contact\"},{\"question\":\"Features\",\"answer\":\"Online booking, WhatsApp button, Google Maps, Google reviews\"},{\"question\":\"Tools the website should connect to\",\"answer\":\"Our booking system (test)\"}]},{\"section\":\"Brand and design\",\"answers\":[{\"question\":\"Do you have a logo?\",\"answer\":\"Yes, I\\u2019ll send it\"},{\"question\":\"Brand colors (names or hex codes)\",\"answer\":\"Soft teal and white\"},{\"question\":\"Brand fonts or a brand guide, if you have one\",\"answer\":\"None\"},{\"question\":\"Pick up to 3 words for your brand\",\"answer\":\"Friendly, Trustworthy, Calm\"},{\"question\":\"Overall look\",\"answer\":\"Light and minimal\"},{\"question\":\"How should a visitor feel in the first 5 seconds?\",\"answer\":\"Relaxed and reassured\"},{\"question\":\"Anything to avoid (colors, images, words, styles)?\",\"answer\":\"Stock photos of fake smiles\"}]},{\"section\":\"Content\",\"answers\":[{\"question\":\"Website text\",\"answer\":\"Please write it for me\"},{\"question\":\"Photos and videos\",\"answer\":\"I have phone photos\"},{\"question\":\"Link to your files (Google Drive, Dropbox, WeTransfer)\",\"answer\":\"https:\\/\\/example.com\\/shared-folder\"},{\"question\":\"Where are your real customer reviews?\",\"answer\":\"Google (test)\"},{\"question\":\"Contact details to show on the website\",\"answer\":\"123 Test Street, Austin\\nMon to Fri 9 to 7\"},{\"question\":\"Questions you want answered on the website\",\"answer\":\"Do you take insurance?\"}]},{\"section\":\"Domain and search\",\"answers\":[{\"question\":\"Domain name\",\"answer\":\"I have one\"},{\"question\":\"Your domain\",\"answer\":\"testdentalstudio.com\"},{\"question\":\"Do you have business email addresses (like you@yourbusiness.com)?\",\"answer\":\"Yes\"},{\"question\":\"What should people be able to find you for on Google?\",\"answer\":\"dentist Austin, Invisalign Austin\"},{\"question\":\"Do you have a Google Business Profile?\",\"answer\":\"Yes\"}]},{\"section\":\"Launch details\",\"answers\":[{\"question\":\"Any date the website must be live by?\",\"answer\":\"Before 1 January\"},{\"question\":\"Other services you\\u2019re interested in\",\"answer\":\"SEO Package\"},{\"question\":\"How did you hear about FAST WEBS?\",\"answer\":\"Instagram\"},{\"question\":\"Anything else we should know?\",\"answer\":\"This is a test submission.\"}]}]','Send my questionnaire','Website questionnaire (/start)','Asia/Karachi','new',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Claude/6.28899.6 Chrome/156.0.8078.100 Safari/537.36 MSIX','2026-11-29 18:45:48','2026-11-29 18:45:48');
/*!40000 ALTER TABLE `inquiries` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL,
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
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) unsigned NOT NULL,
  `reserved_at` int(10) unsigned DEFAULT NULL,
  `available_at` int(10) unsigned NOT NULL,
  `created_at` int(10) unsigned NOT NULL,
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
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_11_16_000001_create_cms_tables',1),(5,'2026_11_17_000001_add_content_to_pages_table',2),(6,'2026_11_30_000001_add_answers_to_inquiries_table',3),(7,'2026_12_21_000001_create_projects_and_contact_numbers',4);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pages`
--

DROP TABLE IF EXISTS `pages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `pages` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `slug` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `hero_title` varchar(255) DEFAULT NULL,
  `hero_accent` varchar(255) DEFAULT NULL,
  `hero_accent_break` tinyint(1) NOT NULL DEFAULT 0,
  `hero_lead` text DEFAULT NULL,
  `body` longtext DEFAULT NULL,
  `content` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`content`)),
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `meta_keywords` varchar(255) DEFAULT NULL,
  `og_title` varchar(255) DEFAULT NULL,
  `og_description` text DEFAULT NULL,
  `og_image` varchar(255) DEFAULT NULL,
  `body_class` varchar(255) DEFAULT NULL,
  `sort_order` int(10) unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pages_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pages`
--

LOCK TABLES `pages` WRITE;
/*!40000 ALTER TABLE `pages` DISABLE KEYS */;
INSERT INTO `pages` VALUES (1,'home','Home','Your website, live in 48 hours.','Looked after for good.',1,'A project manager and a developer build your custom website in 24 hours and put it live in the next 24. Then every change you need is one message away.',NULL,'{\"status_text\":\"Taking on two new builds a day\",\"watch_caption\":\"This is your time now. Book a call today and your website could be live by\",\"launched_title\":\"Recently launched\",\"launched_lead\":\"Five businesses, five websites, each designed from a blank page.\",\"problem_lines\":[\"Before anyone calls you,\",\"they look you up.\",\"What they find decides\",\"whether they call.\"],\"ways_title\":\"Three ways to get\",\"ways_accent\":\"a business website.\",\"ways_rows\":[{\"name\":\"Build it yourself\",\"time\":\"Your evenings and weekends\",\"cost\":\"A monthly plan, plus apps as you add features\",\"after\":\"Every change is yours to make\"},{\"name\":\"Hire an agency\",\"time\":\"Usually weeks of meetings\",\"cost\":\"A large invoice before launch\",\"after\":\"Changes are often billed separately\"},{\"name\":\"FAST WEBS\",\"time\":\"Live 48 hours after your brief\",\"cost\":\"$150 to build, then $50 a month\",\"after\":\"Message our team and they make the change\"}],\"get_title\":\"What you\\u2019re\",\"get_accent\":\"actually buying.\",\"get_items\":[{\"title\":\"A website made for your business\",\"text\":\"Designed from a blank page around your services, your customers and your area. Hosting, SSL and updates are included.\"},{\"title\":\"A team that knows you\",\"text\":\"A project manager who plans your website and writes your pages, and a developer who builds it. You talk to the same people every time.\"},{\"title\":\"Every change after launch\",\"text\":\"New prices, photos, sections and standard pages. Send a message and our team makes the change, usually within 24 to 48 working hours.\"}],\"get_changes\":[\"Text and prices\",\"Photos and logos\",\"New sections\",\"New standard pages\",\"Fixes and updates\"],\"pm_title\":\"Your project manager\",\"pm_text\":\"Plans your website, writes your page text from your brief and handles every request you send.\",\"dev_title\":\"Your developer\",\"dev_text\":\"Designs and builds your website, puts it live and makes your changes.\",\"ratio_number\":\"60\",\"ratio_text\":\"Each team looks after no more than 60 businesses, so your project manager knows yours by name.\",\"clock_title\":\"From brief to live website\",\"clock_accent\":\"in 48 hours.\",\"clock_lead\":\"Your clock starts when your brief reaches us. Most clients fill it in with us on their first call.\",\"clock_steps\":[{\"hour\":\"0\",\"title\":\"Your brief arrives\",\"text\":\"We fill in your brief together on the call, or you send it yourself. Your project manager checks it and hands it to your developer.\"},{\"hour\":\"24\",\"title\":\"Your website is built\",\"text\":\"Your developer designs and builds every page from scratch. Your project manager checks it against your brief and sends you a preview.\"},{\"hour\":\"48\",\"title\":\"Your website is live\",\"text\":\"We connect your domain, test every page on phones and computers, and put your website live.\"}],\"chat_title\":\"After launch,\",\"chat_accent\":\"you send a message.\",\"chat_lead\":\"Pick a request and see how your project manager answers. Most changes cost nothing.\",\"chat_note\":\"An example conversation\",\"changes_items\":[{\"label\":\"Update my opening hours\",\"ask\":\"Hi, we\\u2019re open until 7pm on Thursdays now. Can you update the website?\",\"verdict\":\"Free\",\"text\":\"Of course. Your developer will update every page that shows your hours, and I\\u2019ll send you the link when it\\u2019s live.\"},{\"label\":\"Swap the homepage photo\",\"ask\":\"We had new photos taken. Can you use the one attached on the homepage?\",\"verdict\":\"Free\",\"text\":\"Lovely photo. We\\u2019ll resize it, place it and publish it. Send the others too and we\\u2019ll put them to use.\"},{\"label\":\"Change my prices\",\"ask\":\"Our prices go up on the 1st. New list attached.\",\"verdict\":\"Free\",\"text\":\"Thanks. We\\u2019ll have the new prices ready and switch them over on the 1st.\"},{\"label\":\"Add a new service page\",\"ask\":\"We\\u2019ve started offering deep cleans. Can we add a page for it?\",\"verdict\":\"Free\",\"text\":\"Yes. New standard pages are included. I\\u2019ll write the page from what you\\u2019ve told me and send it to you to check.\"},{\"label\":\"Add online booking\",\"ask\":\"Could customers book appointments on the website?\",\"verdict\":\"Quoted\",\"text\":\"Booking systems are custom work, so I\\u2019ll send you a quote first. Nothing starts until you\\u2019ve agreed the price.\"},{\"label\":\"Redesign the whole website\",\"ask\":\"We\\u2019re rebranding next year. Could you redesign everything?\",\"verdict\":\"Quoted\",\"text\":\"A full redesign is a new build. I\\u2019ll send you a quote before any work starts.\"},{\"label\":\"Add an online shop\",\"ask\":\"Can we sell our products online?\",\"verdict\":\"Not yet\",\"text\":\"We build websites for service businesses, so online shops aren\\u2019t something we offer yet.\"}],\"why_title\":\"Why 48 hours works,\",\"why_accent\":\"and keeps working.\",\"why_items\":[{\"title\":\"Two builds a day\",\"text\":\"We take on two new websites a day. Yours has a developer\\u2019s full attention while it\\u2019s built.\"},{\"title\":\"Small teams, by design\",\"text\":\"Each project manager and developer look after no more than 60 businesses, so nobody is a ticket number.\"},{\"title\":\"Designed from a blank page\",\"text\":\"Your developer designs every page around your services and customers, starting from nothing.\"},{\"title\":\"Checked twice before launch\",\"text\":\"Your project manager checks the build against your brief, and every page is tested on phones and computers before it goes live.\"}],\"work_title\":\"Websites\",\"work_accent\":\"we\\u2019ve launched.\",\"case_points\":[\"Seven pages, from services and pricing to a gallery and journal\",\"A quote builder customers use to put their own service together\",\"Prices and policies set out clearly, before anyone books\"],\"price_title\":\"$150 to build it.\",\"price_accent\":\"$50 a month after that.\",\"price_lead\":\"Your $150 covers the design, the build and your first month. From your second month, it\\u2019s $50 a month, and you can cancel any time.\",\"price_items\":[\"Hosting and SSL certificate\",\"Security and software updates\",\"Changes to your text, photos and prices\",\"New sections and new standard pages\",\"A project manager who knows your business\"],\"refund_text\":\"Not happy before your website goes live? We refund your $150 in full.\",\"own_title\":\"The key is yours\",\"own_accent\":\"whenever you want it.\",\"own_lead\":\"Buy your website outright for $500 at any time, even in your first month.\",\"own_items\":[\"All your website files\",\"Your domain, transferred to you\",\"Help moving to your own hosting\",\"One more month of support from our team\"],\"own_note\":\"All rights to the website become yours. The FAST WEBS credit and link stay in your footer.\",\"ind_title\":\"What would your\",\"ind_accent\":\"website include?\",\"ind_lead\":\"Pick the closest match to your business and see the pages we\\u2019d usually build. Your project manager tailors them on your call.\",\"ind_items\":[{\"name\":\"Clinic or dental practice\",\"pages\":\"Treatments, Meet the team, Prices, New patients, Book an appointment\"},{\"name\":\"Law firm\",\"pages\":\"Practice areas, Our lawyers, Fees, Case results, Free consultation\"},{\"name\":\"Accountant\",\"pages\":\"Services, Who we help, Fees, Resources, Book a call\"},{\"name\":\"Consultant\",\"pages\":\"Services, Approach, Case studies, About me, Book a call\"},{\"name\":\"Salon or spa\",\"pages\":\"Treatments, Price list, Gallery, Gift vouchers, Book online\"},{\"name\":\"Personal trainer\",\"pages\":\"Programmes, Results, Prices, About me, Free first session\"},{\"name\":\"Builder or trade\",\"pages\":\"Services, Projects, Areas we cover, Reviews, Get a quote\"},{\"name\":\"Cleaning company\",\"pages\":\"Services, Prices, Areas we cover, Reviews, Get a quote\"},{\"name\":\"Removals and storage\",\"pages\":\"Removals, Storage, Prices, Areas we cover, Get a quote\"},{\"name\":\"Driving school\",\"pages\":\"Lessons, Prices, Instructors, Pass stories, Book a lesson\"},{\"name\":\"Care agency\",\"pages\":\"Care services, Work with us, Our standards, Areas we cover, Contact us\"},{\"name\":\"Restaurant or cafe\",\"pages\":\"Menu, Private dining, Gallery, Find us, Reservations\"}],\"ind_note\":\"Online shops aren\\u2019t something we build yet.\",\"services_title\":\"Our team does more\",\"services_accent\":\"than websites.\",\"services_lead\":\"SEO, social media and mobile apps, each quoted for what your business needs.\",\"guarantee_title\":\"Not right before launch?\",\"guarantee_accent\":\"Your $150 comes back.\",\"guarantee_text\":\"If your website isn\\u2019t right before it goes live, we refund your $150 in full. Monthly fees from month two aren\\u2019t refundable.\",\"guarantee_pay\":\"Pay by Visa, Mastercard or Apple Pay.\",\"faq_title\":\"Questions,\",\"faq_accent\":\"answered.\",\"faq_lead\":\"Anything else, ask us on your call.\",\"cta_title\":\"Book a call today.\",\"cta_accent\":\"Be live by\",\"cta_lead\":\"We fill in your brief together on the call. Your 48 hours start when it reaches us.\"}','FAST WEBS | A Tech Team That Builds Your Website in 48 Hours','A project manager and a developer build your custom website in 24 hours and put it live in the next 24. $150 to start, then $50 a month with changes included.',NULL,'FAST WEBS | Not a Website Builder. A Tech Team.','Your custom website, live in 48 hours. $150 to start, then $50 a month with your changes included.',NULL,'page-home',1,'2026-11-16 06:57:28','2026-12-22 13:41:54'),(2,'services','Services','One team','for everything online.',0,'Websites at one clear price. SEO, social media and mobile apps, quoted for what your business needs.',NULL,'{\"website_title\":\"Custom websites\",\"website_accent\":\"at one clear price.\",\"website_lead\":\"Our team designs, builds and looks after a website made for your business. Built in 24 hours, live in 48.\",\"quoted_title\":\"Quoted for\",\"quoted_accent\":\"your business.\",\"quoted_lead\":\"These depend on your goals, so we quote them in writing before any work starts.\",\"stores_title\":\"Looking for an online store?\",\"stores_text\":\"We don\\u2019t build online stores yet. If you mainly sell products online, a store platform like Shopify is built for that.\",\"faq_title\":\"Questions about\",\"faq_accent\":\"our services.\",\"faq_lead\":\"Can\\u2019t find yours? Book a call and ask us directly.\",\"cta_title\":\"Tell us what you need.\",\"cta_accent\":\"We\\u2019ll take it from there.\",\"cta_lead\":\"Book a call for your website, or ask for a quote on anything else.\"}','Services | Custom Websites, SEO, Social Media and Apps | FAST WEBS','Custom websites for service businesses, $150 to start and $50 a month. SEO, social media management and mobile apps, quoted for what your business needs.',NULL,NULL,NULL,NULL,'page-services',3,'2026-11-16 06:57:28','2026-12-21 10:45:33'),(3,'pricing','Pricing','One plan.','Nothing hidden.',0,'$150 to design and build your website. $50 a month to host it, look after it and keep changing it.',NULL,'{\"plan_title\":\"What you pay,\",\"plan_accent\":\"and when.\",\"pay_steps\":[{\"when\":\"Today\",\"amount\":\"$150\",\"text\":\"Design, build and your first month\"},{\"when\":\"From month two\",\"amount\":\"$50 a month\",\"text\":\"Hosting, updates and your changes\"},{\"when\":\"Whenever you like\",\"amount\":\"$500 once\",\"text\":\"Buy your website outright. Optional.\"}],\"free_title\":\"Free with your plan\",\"free_items\":[\"Changes to your text\",\"New photos and images\",\"Price updates\",\"New sections on your pages\",\"New standard pages\",\"Hosting and SSL certificate\",\"Security and software updates\"],\"quoted_title\":\"Quoted before we start\",\"quoted_items\":[\"A booking system\",\"A full redesign\",\"New features beyond a standard page\"],\"quoted_text\":\"We send you a written quote first. Nothing is added to your bill without your yes.\",\"refund_title\":\"Not happy before launch?\",\"refund_accent\":\"Get your $150 back.\",\"refund_lead\":\"If you\\u2019re not happy with your website before it goes live, we refund your development fee in full. Monthly payments of $50 aren\\u2019t refundable.\",\"pay_title\":\"Pay the way you already do\",\"pay_lead\":\"Visa and Mastercard debit or credit cards, or Apple Pay.\",\"other_title\":\"Other services\",\"other_lead\":\"SEO, social media management and mobile apps are quoted for your business.\",\"faq_title\":\"Pricing\",\"faq_accent\":\"questions.\",\"faq_lead\":\"Can\\u2019t find yours? Book a call and ask us directly.\",\"own_title\":\"Want to own it outright?\",\"own_accent\":\"It\\u2019s $500, any time.\",\"own_lead\":\"Buy your website whenever you like, even in your first month.\",\"own_items\":[\"All your website files\",\"Your domain, transferred to you\",\"Help moving to your own hosting\",\"One more month of support from our team\"],\"own_note\":\"All rights to the website become yours. The FAST WEBS credit and link stay in your footer.\",\"cta_title\":\"Ready when you are.\",\"cta_accent\":\"$150 starts your build.\",\"cta_lead\":\"Book a call. We\\u2019ll fill in your brief together and start your 48-hour clock.\"}','Pricing | $150 to Build, $50 a Month | FAST WEBS','Pay $150 to have your custom website built and live in 48 hours, then $50 a month for hosting, updates and the changes you ask for. Own it any time for $500.',NULL,NULL,NULL,NULL,'page-pricing',4,'2026-11-16 06:57:28','2026-12-22 14:11:36'),(4,'compare','Compare','A website builder','or a tech team?',1,'Shopify, Wix and Squarespace are good software. FAST WEBS gives you people who do the work for you.',NULL,'{\"table_title\":\"Side by side\",\"table_lead\":\"How the work gets done with a website builder, and with FAST WEBS.\",\"rows\":[{\"topic\":\"Who designs your website\",\"builder\":\"You, starting from a template\",\"us\":\"Your developer, from scratch\"},{\"topic\":\"Who writes the text\",\"builder\":\"You\",\"us\":\"Your project manager, from your brief\"},{\"topic\":\"Who makes changes\",\"builder\":\"You\",\"us\":\"Our team, when you message them\"},{\"topic\":\"Who you talk to\",\"builder\":\"A support team for the software\",\"us\":\"Your own project manager\"},{\"topic\":\"Time to a finished website\",\"builder\":\"As long as it takes you\",\"us\":\"48 hours from your brief\"},{\"topic\":\"Getting started\",\"builder\":\"Sign up and start building\",\"us\":\"$150, refundable before launch\"},{\"topic\":\"Your monthly fee pays for\",\"builder\":\"Software and hosting\",\"us\":\"Hosting, updates and our team\"},{\"topic\":\"Online stores\",\"builder\":\"Yes, on store platforms\",\"us\":\"Not yet. Service businesses only\"}],\"fit_title\":\"Which one\",\"fit_accent\":\"fits you?\",\"builder_fit_title\":\"A builder fits if\",\"builder_fit\":[\"You enjoy designing and writing your own pages\",\"You have time to make your own changes\",\"You mainly sell products online\"],\"us_fit_title\":\"FAST WEBS fits if\",\"us_fit\":[\"You run a service business\",\"You\\u2019d rather hand the work to a team\",\"You want to be live this week\"],\"faq_title\":\"Comparing\",\"faq_accent\":\"your options.\",\"faq_lead\":\"Can\\u2019t find yours? Book a call and ask us directly.\",\"cta_title\":\"Hand the work\",\"cta_accent\":\"to your own team.\",\"cta_lead\":\"Book a call and we\\u2019ll show you how it works for your business.\"}','FAST WEBS vs Shopify, Wix and Squarespace | A Team, Not Software','Website builders give you software and leave the work to you. FAST WEBS gives you a project manager and a developer who build and change your website for you.',NULL,NULL,NULL,NULL,'page-compare',6,'2026-11-16 06:57:28','2026-12-21 10:45:33'),(5,'how-it-works','How It Works','From your first call','to a live website.',1,'What happens, hour by hour, and what our team keeps doing for you after launch.',NULL,'{\"steps_title\":\"Hour by hour\",\"steps\":[{\"time\":\"Before the clock\",\"title\":\"Book a call\",\"text\":\"Tell us about your business, your customers and what your website needs to do.\"},{\"time\":\"Hour 0\",\"title\":\"Your brief reaches us\",\"text\":\"We fill in your brief together on the call, or you send it yourself from our brief page. Your 48-hour clock starts.\"},{\"time\":\"Hours 0 to 24\",\"title\":\"We build it\",\"text\":\"Your developer designs and builds every page from scratch. Your project manager writes your page text and checks the build against your brief.\"},{\"time\":\"Hours 24 to 48\",\"title\":\"We put it live\",\"text\":\"You see a preview and tell us what to change. We connect your domain, test every page on phones and computers, and put it live.\"},{\"time\":\"Every month after\",\"title\":\"We look after it\",\"text\":\"Hosting, updates and your changes. Message your project manager whenever you need something.\"}],\"need_title\":\"What we need\",\"need_accent\":\"from you.\",\"need_lead\":\"Nothing you don\\u2019t already have.\",\"need_items\":[\"Your business name, and your logo if you have one\",\"Photos of your work, your team or your premises\",\"Your services and prices\",\"Your domain login, or we can register one for you\"],\"need_note\":\"No text? Your project manager writes it from your brief.\",\"after_title\":\"After launch,\",\"after_accent\":\"our team stays.\",\"after_lead\":\"Your monthly plan pays for people who keep your website working and up to date.\",\"after_items\":[{\"title\":\"Your changes\",\"text\":\"Text, photos, prices, sections and new standard pages, usually done within 24 to 48 working hours.\"},{\"title\":\"Hosting\",\"text\":\"Your website runs on our hosting, with an SSL certificate.\"},{\"title\":\"Updates\",\"text\":\"We keep your website\\u2019s software and security up to date.\"}],\"capacity_title\":\"Two new builds a day.\",\"capacity_text\":\"We start no more than two new websites a day, so every build gets our team\\u2019s full attention. If both places are taken, we tell you your start time before your clock starts.\",\"faq_title\":\"How it works,\",\"faq_accent\":\"answered.\",\"faq_lead\":\"Can\\u2019t find yours? Book a call and ask us directly.\",\"cta_title\":\"Your 48 hours start\",\"cta_accent\":\"with one call.\",\"cta_lead\":\"Book a call and we\\u2019ll fill in your brief together.\"}','How It Works | From First Call to Live Website in 48 Hours | FAST WEBS','Book a call, fill in your brief with us, and your custom website is built in 24 hours and live in the next 24. After launch, our team makes your changes.',NULL,NULL,NULL,NULL,'page-how-it-works',5,'2026-11-16 06:57:28','2026-12-21 10:45:33'),(6,'about','About','We don’t sell software.','We give you a team.',1,'People who build your website, then look after it every month, for a price a small business can plan around.',NULL,'{\"story_title\":\"Small businesses don\\u2019t need\",\"story_accent\":\"more software.\",\"story_text\":\"They need a website that works, and someone to look after it. Website builders hand owners a toolbox and leave them to it. Agencies do the work, but projects can take weeks. FAST WEBS sits in between: a team you can message, at a fixed monthly price.\",\"model_title\":\"How our teams work\",\"model_lead\":\"Every client gets a team of two.\",\"model_items\":[{\"title\":\"A project manager\",\"text\":\"Your one point of contact. Plans your website, writes your page text and handles every request.\"},{\"title\":\"A developer\",\"text\":\"Designs, builds and launches your website, then makes your changes.\"},{\"title\":\"No more than 60 businesses a team\",\"text\":\"Small enough that our team knows your business, not just your ticket number.\"}],\"promise_title\":\"What we\",\"promise_accent\":\"promise.\",\"promises\":[{\"title\":\"Live in 48 hours\",\"text\":\"From the moment your brief reaches us.\"},{\"title\":\"Two prices, no surprises\",\"text\":\"$150 to start and $50 a month. Bigger work is quoted first.\"},{\"title\":\"Your money back before launch\",\"text\":\"Not happy before your website goes live? We refund your $150 in full.\"},{\"title\":\"Yours whenever you want it\",\"text\":\"Buy your website outright for $500, any time.\"}],\"cta_title\":\"Meet your\",\"cta_accent\":\"future team.\",\"cta_lead\":\"Book a call. We\\u2019ll fill in your brief together and start your 48-hour clock.\"}','About FAST WEBS | A Tech Team for Small Businesses','FAST WEBS gives service businesses their own project manager and developer, who build a custom website in 48 hours and look after it every month.',NULL,NULL,NULL,NULL,'page-about',7,'2026-11-16 06:57:28','2026-12-21 10:45:33'),(7,'start','Website Brief','Your website brief.','Your 48 hours start here.',1,'Answer what you can. Your answers save on this device as you go, so you can stop and come back.',NULL,'{\"brief_title\":\"Website brief questionnaire\",\"next_title\":\"What happens next\"}','Website Brief | Start Your 48-Hour Build | FAST WEBS','Answer our website brief and your 48-hour clock starts when it reaches us. Fill it in yourself, or book a call and we’ll fill it in with you.',NULL,NULL,NULL,NULL,'page-start',8,'2026-11-16 06:57:28','2026-12-21 10:45:33'),(8,'contact','Contact','Talk to your','future team.',0,'Book a call and we’ll fill in your brief together. Or send a message and we’ll reply by email.',NULL,'{\"form_title\":\"Send us a message\",\"form_lead\":\"We\\u2019ll reply by email. Leave your number if you\\u2019d like a call back.\",\"next_title\":\"What happens next\",\"next_steps\":[\"We reply to arrange your call\",\"On the call, we fill in your brief together\",\"Your 48-hour clock starts\"],\"faq_title\":\"Before you\",\"faq_accent\":\"get in touch.\",\"faq_lead\":null}','Contact FAST WEBS | Book a Call With Your Future Team','Book a call with FAST WEBS. We’ll talk through your business, fill in your website brief together and start your 48-hour build.',NULL,NULL,NULL,NULL,'page-contact',9,'2026-11-16 06:57:28','2026-12-21 10:45:33'),(9,'privacy','Privacy Policy','Privacy Policy',NULL,0,'How we collect, use and protect your information. Last updated December 21, 2026.','<p class=\"legal__notice\"><strong>Template for review.</strong> This policy is a starting template prepared for FAST WEBS. Have it reviewed by a qualified professional for every country you serve before you rely on it. It is not legal advice.</p>\n\n<h2 id=\"who\">Who we are</h2>\n<p>FAST WEBS (“we”, “us”, “our”) designs, builds, hosts and looks after websites for businesses. This policy covers our website at fastwebs.us and the services we provide. You can reach us at <a href=\"mailto:info@fastwebs.us\">info@fastwebs.us</a>.</p>\n\n<h2 id=\"collect\">What we collect</h2>\n<p>We collect the information you choose to give us when you send one of our website forms, call us, message us or email us. This can include:</p>\n<ul>\n  <li>Your name, business name, email address, phone or WhatsApp number and country.</li>\n  <li>Details about your business, your customers and the website you want.</li>\n  <li>Content you send for your website, such as text, photos, logos and domain details.</li>\n  <li>If you use our SEO or social media services, the account access you grant us, such as partner access to your social media pages or Google Business Profile. We use it only to provide the service.</li>\n  <li>Billing details needed to manage your plan. Card payments are handled by our payment provider, and we don’t store card numbers.</li>\n</ul>\n<p>Like most websites, our hosting provider may also record standard technical data, such as your IP address, browser type and the pages you request, to keep the site secure and running.</p>\n\n<h2 id=\"forms\">How our forms work</h2>\n<p>When you send one of our forms (the call request, the contact form or the website brief), your answers are saved in our website’s private admin area and emailed to our team. We use them to reply to you and to arrange your call or your website. With each form, we also save your IP address and browser type to help us stop spam, and we limit how many forms one connection can send in 10 minutes.</p>\n<p>While you fill in the brief, your answers are also saved in your browser’s local storage on your own device, so you don’t lose them. They stay there until your brief is sent or you press “Clear the form”. We can’t see this saved draft.</p>\n\n<h2 id=\"cookies\">Cookies and tracking</h2>\n<p>We don’t use analytics, advertising or tracking cookies, and we don’t build profiles of visitors. That’s why our website has no cookie banner. Our website uses essential session cookies to keep its forms secure.</p>\n\n<h2 id=\"third-parties\">Third-party services</h2>\n<p>Our website loads a few resources from other providers, which receive your IP address when they deliver them:</p>\n<ul>\n  <li><a href=\"https://policies.google.com/privacy\" rel=\"noopener\">Google Fonts</a>, which provides the typefaces used on this site.</li>\n  <li><a href=\"https://openjsf.org/privacy\" rel=\"noopener\">jQuery</a>, delivered from code.jquery.com, which powers parts of the site’s interactivity.</li>\n</ul>\n<p>When you contact us on WhatsApp, WhatsApp’s own privacy policy applies to that service. When you email us, your email provider’s policy applies to how they handle the message.</p>\n\n<h2 id=\"use\">How we use information</h2>\n<ul>\n  <li>To reply to you and arrange your call.</li>\n  <li>To design, build, host and look after your website, and to make the changes you ask for.</li>\n  <li>To manage your plan and billing.</li>\n  <li>To keep our website and services secure.</li>\n  <li>To meet our legal and accounting obligations.</li>\n</ul>\n<p>If you’re in the United Kingdom or the European Union, we rely on these legal bases: performing our contract with you, our legitimate interest in running and improving our business, your consent where we ask for it, and our legal obligations.</p>\n\n<h2 id=\"sharing\">Sharing</h2>\n<p>We don’t sell your personal information. We share it only with service providers that help us run our business, such as hosting, communication and payment providers, and only as needed for them to do that work. We may also share information if the law requires it.</p>\n\n<h2 id=\"transfers\">International transfers</h2>\n<p>Our team is based in Pakistan and we work with clients around the world, so your information may be handled in countries other than your own. We take reasonable steps to protect it wherever it is processed.</p>\n\n<h2 id=\"retention\">How long we keep it</h2>\n<p>We keep your information for as long as we need it for the purposes above, including while you’re a client and for as long as accounting and legal rules require afterwards.</p>\n\n<h2 id=\"rights\">Your rights</h2>\n<p>Depending on where you live, laws such as the UK GDPR, the EU GDPR and the California Consumer Privacy Act may give you the right to:</p>\n<ul>\n  <li>Ask for a copy of the information we hold about you.</li>\n  <li>Ask us to correct or delete it.</li>\n  <li>Object to or limit how we use it.</li>\n  <li>Ask us to move it to another provider.</li>\n  <li>Withdraw consent you’ve given.</li>\n</ul>\n<p>To use any of these rights, email <a href=\"mailto:info@fastwebs.us\">info@fastwebs.us</a>. You can also complain to the data protection authority where you live.</p>\n\n<h2 id=\"security\">Security</h2>\n<p>We use reasonable technical and organizational measures to protect your information. No method of storing or sending data is completely secure, so we can’t guarantee absolute security.</p>\n\n<h2 id=\"children\">Children</h2>\n<p>Our services are for businesses and aren’t directed at children under 16. We don’t knowingly collect information from children.</p>\n\n<h2 id=\"changes\">Changes</h2>\n<p>We may update this policy from time to time. The date at the top of this page shows when it last changed.</p>\n\n<h2 id=\"contact\">Contact</h2>\n<p>Questions about privacy? Email <a href=\"mailto:info@fastwebs.us\">info@fastwebs.us</a>.</p>','[]','Privacy Policy | FAST WEBS','How FAST WEBS collects, uses and protects your information when you use our website and services.',NULL,NULL,NULL,NULL,'page-legal',10,'2026-11-16 06:57:28','2026-12-21 10:45:33'),(10,'terms','Terms of Service','Terms of Service',NULL,0,'The terms for our websites and services. Last updated December 21, 2026.','<p class=\"legal__notice\"><strong>Template for review.</strong> These terms are a starting template prepared for FAST WEBS. Have them reviewed by a qualified professional before you rely on them. They are not legal advice.</p>\n\n<h2 id=\"about\">About these terms</h2>\n<p>These terms apply when you use the FAST WEBS website at fastwebs.us or any FAST WEBS service. By starting a website plan or any other service with us, you agree to them. “We”, “us” and “our” mean FAST WEBS. “You” means the person or business using our services.</p>\n\n<h2 id=\"services\">Our services</h2>\n<p>We design, build, host and look after custom websites for service businesses, and make changes to them on request, under a monthly plan. We also offer search engine optimization (SEO), social media management (SMM) and mobile app development, which we quote separately. We don’t build online stores at the moment.</p>\n\n<h2 id=\"price\">Website price</h2>\n<p>All prices are in US dollars.</p>\n<ul>\n  <li><strong>Development fee: $150</strong>, paid before we start. It covers the design and build of your website and your first month.</li>\n  <li><strong>Monthly plan: $50 a month</strong>, from your second month.</li>\n</ul>\n<p>Your monthly plan includes hosting, an SSL certificate, security and software updates, and the free changes described below. It also includes our team: a project manager and a developer who look after your website.</p>\n\n<h2 id=\"changes\">Free changes and quoted work</h2>\n<p>These changes are included in your monthly plan at no extra cost:</p>\n<ul>\n  <li>Changes to your text, photos and prices.</li>\n  <li>New sections on your existing pages.</li>\n  <li>New standard pages, such as an extra service page.</li>\n</ul>\n<p>We usually complete changes within 24 to 48 working hours, meaning our team’s normal business hours.</p>\n<p>Larger work, such as a booking system, a full redesign or new features beyond a standard page, is quoted separately. We send you the price in writing, and we only start once you agree to it.</p>\n\n<h2 id=\"build\">The 48-hour build</h2>\n<p>Your 48-hour clock starts when your completed website brief reaches us. We design and build your website within the first 24 hours and put it live within 48 hours. Delivery relies on the information, materials and domain access described in your brief.</p>\n<p>We start no more than two new websites a day. If both places are taken when your brief arrives, we tell you your start time before your clock starts.</p>\n\n<h2 id=\"refunds\">Refunds</h2>\n<p>If you’re not happy with your website before it goes live, tell us and we’ll refund your $150 development fee in full. Once your website is live, the development fee is no longer refundable. Monthly payments of $50 aren’t refundable.</p>\n\n<h2 id=\"payment\">Payment</h2>\n<p>You can pay by Visa or Mastercard debit or credit card, or with Apple Pay. Your monthly plan is billed once a month.</p>\n\n<h2 id=\"cancel\">Cancelling your plan</h2>\n<p>There’s no contract and no minimum term. You can cancel at any time by email, and we’ll confirm the date your plan ends. Your website stays live until the end of the month you’ve paid for. After that, we take it offline, unless you’ve bought it as described below.</p>\n\n<h2 id=\"ownership\">Buying your website</h2>\n<p>You can buy your website outright at any time for a one-time payment of $500. You receive:</p>\n<ul>\n  <li>All your website files.</li>\n  <li>The transfer of your domain name to you.</li>\n  <li>Help moving your website to the hosting of your choice.</li>\n  <li>One month of support from our team after the transfer.</li>\n  <li>All rights to the website we built for you.</li>\n</ul>\n<p>The “Designed &amp; Developed by FAST WEBS” credit and link stay in your website’s footer. Once the transfer is complete, your monthly plan ends, unless you choose to keep it.</p>\n\n<h2 id=\"domain\">Domain names</h2>\n<p>If you already have a domain name, you give us access so we can connect it. If you don’t, we can register one for you. We’ll confirm the registration cost with you before we buy it.</p>\n\n<h2 id=\"other\">SEO, social media and apps</h2>\n<p>We quote these services in writing for your business before any work starts. We don’t guarantee any particular search ranking. Social media management doesn’t include paid advertising or ad spend. For mobile apps, Apple and Google charge their own developer account fees, which you pay directly so the accounts are in your name. They also review every app, and we can’t guarantee their approval or how long it takes.</p>\n\n<h2 id=\"content\">Your content</h2>\n<p>You’re responsible for the text, images, logos and other content you send us, and you confirm you have the right to use it. You allow us to use that content to build and look after your website.</p>\n\n<h2 id=\"use\">Acceptable use</h2>\n<p>You agree not to use your website or our services for anything illegal, harmful or misleading, or to publish content that infringes someone else’s rights. We may pause service for websites that break this rule.</p>\n\n<h2 id=\"liability\">Availability and liability</h2>\n<p>We work to keep your website online and running well, but we can’t promise it will never be interrupted. To the extent the law allows, our total liability to you is limited to the amount you paid us in the three months before the claim, and we’re not liable for indirect losses such as lost profits.</p>\n\n<h2 id=\"law\">Changes and governing law</h2>\n<p>We may update these terms from time to time, and the date at the top of this page shows the latest version. These terms are governed by the laws of the place where FAST WEBS is registered, unless the law where you live gives you rights that can’t be changed by agreement.</p>\n\n<h2 id=\"contact\">Contact</h2>\n<p>Questions about these terms? Email <a href=\"mailto:info@fastwebs.us\">info@fastwebs.us</a>.</p>','[]','Terms of Service | FAST WEBS','The terms for FAST WEBS websites and services: pricing, free changes, refunds, cancelling and buying your website.',NULL,NULL,NULL,NULL,'page-legal',11,'2026-11-16 06:57:28','2026-12-21 10:45:33'),(11,'thank-you','Thank You','Thank you.','Your request is in.',0,'Our team will get back to you by email to arrange your call.',NULL,'[]','Thank You | FAST WEBS','Your request reached the FAST WEBS team.',NULL,NULL,NULL,NULL,'page-thank-you',12,'2026-11-16 06:57:28','2026-12-21 10:45:33'),(12,'not-found','Page Not Found','This page','doesn’t exist.',0,'It may have moved. These links will get you back on track.',NULL,'[]','Page Not Found | FAST WEBS','This page doesn’t exist. Find your way back to FAST WEBS.',NULL,NULL,NULL,NULL,'page-404',13,'2026-11-16 06:57:28','2026-12-21 10:45:33'),(13,'work','Our Work','Websites we’ve built','for service businesses.',1,'Each one designed from scratch for the business behind it. No templates, no themes.',NULL,'{\"cta_title\":\"Your business could be next.\",\"cta_accent\":\"Live in 48 hours.\",\"cta_lead\":\"Book a call and we\\u2019ll start with your brief.\"}','Our Work | Custom Websites for Service Businesses | FAST WEBS','Websites our team designed from scratch for healthcare staffing, a driving school, property consultants, moving and storage, and life management in the UK.',NULL,NULL,NULL,NULL,'page-work',2,'2026-12-21 10:45:33','2026-12-21 10:45:33');
/*!40000 ALTER TABLE `pages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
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
-- Table structure for table `projects`
--

DROP TABLE IF EXISTS `projects`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `projects` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `industry` varchar(255) NOT NULL,
  `location` varchar(255) DEFAULT NULL,
  `summary` text DEFAULT NULL,
  `url` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `image_phone` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(10) unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `projects`
--

LOCK TABLES `projects` WRITE;
/*!40000 ALTER TABLE `projects` DISABLE KEYS */;
INSERT INTO `projects` VALUES (1,'Dorset Wellness Group','Healthcare staffing','Bournemouth, UK','Healthcare assistant recruitment for care homes, nursing homes and hospitals across Dorset, plus post-operative care at home.',NULL,'assets/images/work/dorset-wellness-1600.webp','assets/images/work/dorset-wellness-phone.webp',1,1,'2026-12-21 10:45:33','2026-12-21 10:45:33'),(2,'Right Gear Driving School','Driving school','Uttoxeter, UK','Driving lessons with a DVSA-approved instructor, with clear lesson prices and an easy way to get in touch.',NULL,'assets/images/work/right-gear-1600.webp','assets/images/work/right-gear-phone.webp',1,2,'2026-12-21 10:45:33','2026-12-21 10:45:33'),(3,'Russell Lewis Property Consultants','Commercial property','United Kingdom','Commercial property consultants practicing since 1978, with their listings, recent deals and services in one place.',NULL,'assets/images/work/russell-lewis-1600.webp','assets/images/work/russell-lewis-phone.webp',1,3,'2026-12-21 10:45:33','2026-12-21 10:45:33'),(4,'MoveAssist','Moving and storage','Bath, UK','Managed collection, storage, delivery and shipping, explained clearly for families, students and businesses.',NULL,'assets/images/work/moveassist-1600.webp','assets/images/work/moveassist-phone.webp',1,4,'2026-12-21 10:45:33','2026-12-21 10:45:33'),(5,'Stonemere Life Management','Life management','Bath, UK','One named contact who coordinates the practical side of a client’s life, working with care providers, solicitors and health teams.',NULL,'assets/images/work/stonemere-1600.webp','assets/images/work/stonemere-phone.webp',1,5,'2026-12-21 10:45:33','2026-12-21 10:45:33');
/*!40000 ALTER TABLE `projects` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `services`
--

DROP TABLE IF EXISTS `services`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `services` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `slug` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `icon` varchar(255) NOT NULL DEFAULT 'i-diamond',
  `price` decimal(10,2) DEFAULT NULL,
  `price_prefix` varchar(255) DEFAULT NULL,
  `period` varchar(255) DEFAULT NULL,
  `index_note` varchar(255) DEFAULT NULL,
  `tagline` varchar(255) DEFAULT NULL,
  `summary` text DEFAULT NULL,
  `highlights` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`highlights`)),
  `detail_title` varchar(255) DEFAULT NULL,
  `detail_lead` text DEFAULT NULL,
  `button_label` varchar(255) NOT NULL DEFAULT 'Book a free call',
  `inquiry_key` varchar(255) NOT NULL DEFAULT 'consult',
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(10) unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `services_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `services`
--

LOCK TABLES `services` WRITE;
/*!40000 ALTER TABLE `services` DISABLE KEYS */;
INSERT INTO `services` VALUES (1,'website','Custom Website','i-monitor',150.00,'$','to start, then $50 a month','Built in 24 hours, live in 48','Designed from scratch. Live in 48 hours.','A custom website for your service business, designed and built by our team, then hosted and kept up to date every month.','[\"Designed from scratch for your business\",\"Built in 24 hours, live in the next 24\",\"Page text written from your brief\",\"Works on every phone, tablet and computer\",\"Search-friendly pages that load fast\",\"Hosting and SSL certificate\",\"Security and software updates\",\"Free changes to text, photos and prices\",\"Free new sections and standard pages\",\"Your own project manager and developer\"]','A website our team builds and looks after','Your $150 covers the design, the build and your first month. From your second month, it’s $50 a month.','Book a call','consult',1,1,1,'2026-11-16 06:57:28','2026-12-21 10:45:33'),(2,'social-media','Social Media Management – SMM','i-chat',NULL,NULL,NULL,'Quoted for your business','Active pages, without taking your time.','Our team plans, designs and posts content for your business, so your pages stay active while you run the business.','[\"A monthly content plan\",\"Designed posts, carousels and reels\",\"Posting and scheduling\",\"A clear monthly report\"]',NULL,NULL,'Get a quote','social',0,1,3,'2026-11-16 06:57:28','2026-12-21 10:45:33'),(3,'seo','Search Engine Optimization – SEO','i-search',NULL,NULL,NULL,'Quoted for your business','Get found by people searching for what you do.','Our team finds the searches that matter to your business, then improves your pages and your local listings so more of the right people find you.','[\"Keyword research for your market\",\"On-page and technical SEO\",\"Local SEO for the areas you serve\",\"A clear monthly report\"]',NULL,NULL,'Get a quote','seo',0,1,2,'2026-11-16 06:57:28','2026-12-21 10:45:33'),(4,'security','Cybersecurity','i-shield',50.00,NULL,'month','Firewall, malware scans and backups','Cybersecurity for your site: protected, monitored and backed up.','Firewall, malware scanning, off-site backups, uptime monitoring, DDoS protection and a monthly report.','[\"Website firewall\",\"Malware scanning\",\"Off-site backups and uptime monitoring\",\"Monthly security report\"]','Cybersecurity','Cybersecurity for your site. Active protection for your website, your customers’ data and your reputation, monitored continuously and reported monthly.','Get Cybersecurity','security',0,0,4,'2026-11-16 06:57:28','2026-12-21 10:45:33'),(5,'mobile-app','Mobile Application Development','i-mobile',NULL,NULL,NULL,'Quoted for your business','Your business, on your customers’ phones.','An iPhone and Android app for your business, planned with you and built by our team.','[\"Planned around how your customers use your service\",\"Built for iPhone and Android\",\"App Store and Google Play submission\",\"Updates after launch\"]',NULL,NULL,'Get a quote','app',0,1,4,'2026-11-16 06:57:28','2026-12-21 10:45:33');
/*!40000 ALTER TABLE `services` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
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
INSERT INTO `sessions` VALUES ('2il2jEI52EECXxvmjDMjza92ggZkOW5ljqUaqoqF',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0','YTo0OntzOjY6Il90b2tlbiI7czo0MDoiTEQzYW9UUEJ0aHEyUDU4OEVpdUc2YVRwYVNhdldJaFZFQkVVYzA3TSI7czo4OiJmaWxhbWVudCI7YToxOntzOjEzOiJub3RpZmljYXRpb25zIjthOjE6e3M6NzoibWFpbGJveCI7czo2NDoiZGUzYTU1Yzg5MWUwY2NhZDg5MmE5ZTFiMTJmZjM1OTVkMDY3NWI5YmVlODI4NWY0ODVlMzEwY2ViMzg0NGY2NSI7fX1zOjk6Il9wcmV2aW91cyI7YToyOntzOjM6InVybCI7czoyMToiaHR0cDovLzEyNy4wLjAuMTo4MDAwIjtzOjU6InJvdXRlIjtzOjQ6ImhvbWUiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19',1798051715),('4X6ZghzmQtrQbjGfb6Mk9De5HyRXdTp3eWstwtLq',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0','YTo0OntzOjY6Il90b2tlbiI7czo0MDoiSlpjMEpCTkVkbk1rRVhQUmhnRXprb3Z1enFtUkhWTDJwNUg1Z091ZiI7czo4OiJmaWxhbWVudCI7YToxOntzOjEzOiJub3RpZmljYXRpb25zIjthOjE6e3M6NzoibWFpbGJveCI7czo2NDoiNzJiYThiZDM2OThhZmE2ZDlhMjc1NGIwODhmZjJkNjg5MzI4Mzk4ZmY3OGQ0ZmQzNTQ0ZDA1ZWVlODUxMjdmNCI7fX1zOjk6Il9wcmV2aW91cyI7YToyOntzOjM6InVybCI7czoyMToiaHR0cDovLzEyNy4wLjAuMTo4MDAwIjtzOjU6InJvdXRlIjtzOjQ6ImhvbWUiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19',1798051709),('EL9m3eZfBWcnAqXzqp8i7s6nHvWBZFRGMQ93lmF4',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0','YTo0OntzOjY6Il90b2tlbiI7czo0MDoiNVBPR3Z1RlR0NFNFeFNwSlY1YWZCdmRPTEx1Nkw5WFVtODR0OW1WYSI7czo4OiJmaWxhbWVudCI7YToxOntzOjEzOiJub3RpZmljYXRpb25zIjthOjE6e3M6NzoibWFpbGJveCI7czo2NDoiZjBlZTMzMmMwMDhmNzgzNmJiODUyNWE0ZmE3OGE4ZDQ1M2U2ODk2ZTBiNmE5ODM2NWJlNzcyZmRiMWNmMjNkZSI7fX1zOjk6Il9wcmV2aW91cyI7YToyOntzOjM6InVybCI7czoyMToiaHR0cDovLzEyNy4wLjAuMTo4MDAwIjtzOjU6InJvdXRlIjtzOjQ6ImhvbWUiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19',1798051754),('Ja1ZJ6BUoFgIkNn24duCUm1XsonRvCEHCwM7WaVr',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0','YTo0OntzOjY6Il90b2tlbiI7czo0MDoiV29OTnNGT0kxY2p0UU5qb2VDSzlOdFNGZHFtQTVFM0FZdk9OTks4TyI7czo4OiJmaWxhbWVudCI7YToxOntzOjEzOiJub3RpZmljYXRpb25zIjthOjE6e3M6NzoibWFpbGJveCI7czo2NDoiNzU3ZWEzYjc4NzA0MDJhMzA5Y2M0ZmQyMWE0Yjg5NjM0ZWY2Y2M5ZWMxYTY1NTVkZThlYzJlMGRkNjMyMDFmNSI7fX1zOjk6Il9wcmV2aW91cyI7YToyOntzOjM6InVybCI7czoyMToiaHR0cDovLzEyNy4wLjAuMTo4MDAwIjtzOjU6InJvdXRlIjtzOjQ6ImhvbWUiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19',1798051748),('RtG0EHoYuNGQhoOxzjmniG2d7cv6HJsaCig8mpsI',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0','YTo0OntzOjY6Il90b2tlbiI7czo0MDoiZmFaUldCUXJ0S1dudE11NlpteDhDOGR2Sm1JcGY1S1F1MktFWDYzRCI7czo4OiJmaWxhbWVudCI7YToxOntzOjEzOiJub3RpZmljYXRpb25zIjthOjE6e3M6NzoibWFpbGJveCI7czo2NDoiN2IxOWQwODk5NjBhOWI1YmU2ZjM1MGEyMTJlNWY1YmNlMzE4OWEzYjg4NThjZDc4YzVhN2M4ZTA1MjZjZTU1YyI7fX1zOjk6Il9wcmV2aW91cyI7YToyOntzOjM6InVybCI7czoyMToiaHR0cDovLzEyNy4wLjAuMTo4MDAwIjtzOjU6InJvdXRlIjtzOjQ6ImhvbWUiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19',1798051734),('xDrX78EleCJlJWV1V4vBcoGctRs5xxWesvuopGsj',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0','YTo0OntzOjY6Il90b2tlbiI7czo0MDoiV3M2M1JkQ2dNd2VLR1dlZUdMY0tJNGhEa1RhYjNsTnBuOXpnQ093ciI7czo4OiJmaWxhbWVudCI7YToxOntzOjEzOiJub3RpZmljYXRpb25zIjthOjE6e3M6NzoibWFpbGJveCI7czo2NDoiNzM4NmI0NmM4ZmYzNGU0NjM1NDUwOTk2Y2YxM2RmOGUzMDkwMWY1NjVjOGQzNzQ0OTk3YmQ1YjQ4YWMyMjg0NyI7fX1zOjk6Il9wcmV2aW91cyI7YToyOntzOjM6InVybCI7czoyMToiaHR0cDovLzEyNy4wLjAuMTo4MDAwIjtzOjU6InJvdXRlIjtzOjQ6ImhvbWUiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19',1798051727);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `site_settings`
--

DROP TABLE IF EXISTS `site_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `site_settings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `company_name` varchar(255) NOT NULL DEFAULT 'FAST WEBS',
  `logo` varchar(255) DEFAULT NULL,
  `email` varchar(255) NOT NULL DEFAULT 'info@fastwebs.us',
  `notification_email` varchar(255) NOT NULL DEFAULT 'info@fastwebs.us',
  `phone` varchar(255) DEFAULT NULL,
  `whatsapp_number` varchar(255) DEFAULT NULL,
  `whatsapp_message` varchar(255) DEFAULT NULL,
  `footer_text` text DEFAULT NULL,
  `site_url` varchar(255) NOT NULL DEFAULT 'https://fastwebs.us',
  `default_og_image` varchar(255) DEFAULT NULL,
  `facebook_url` varchar(255) DEFAULT NULL,
  `instagram_url` varchar(255) DEFAULT NULL,
  `linkedin_url` varchar(255) DEFAULT NULL,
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
INSERT INTO `site_settings` VALUES (1,'FAST WEBS',NULL,'info@fastwebs.us','info@fastwebs.us',NULL,NULL,'Hi FAST WEBS! I have a question about your websites.','Your own tech team. Custom websites built in 24 hours and live in 48, for service businesses.','https://fastwebs.us',NULL,NULL,NULL,NULL,'2026-11-16 06:57:28','2026-12-21 10:47:03');
/*!40000 ALTER TABLE `site_settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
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
INSERT INTO `users` VALUES (1,'admin','admin@mail.com','2026-11-16 06:57:27','$2y$12$2A60JO/KlvOc204ENqa6eOLXQ5EJqRfXTgtId9Kqy4yklVIvdFtmS',NULL,'2026-11-16 06:57:28','2026-11-16 06:57:28');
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

-- Dump completed on 2026-12-23 23:50:06
