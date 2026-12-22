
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
DROP TABLE IF EXISTS `adminlogin`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `adminlogin` (
  `id` int(11) NOT NULL,
  `userid` varchar(55) NOT NULL,
  `password` varchar(35) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `userid` (`userid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `adminlogin` WRITE;
/*!40000 ALTER TABLE `adminlogin` DISABLE KEYS */;
/*!40000 ALTER TABLE `adminlogin` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `blogs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `blogs` (
  `userid` int(55) NOT NULL AUTO_INCREMENT,
  `p_id` int(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `short_desc` text NOT NULL,
  `long_desc` text NOT NULL,
  `img` varchar(255) NOT NULL,
  `img_alt` varchar(255) NOT NULL,
  `img_title` varchar(255) NOT NULL,
  `image_url` varchar(255) NOT NULL,
  `main_url` varchar(255) NOT NULL,
  `h_stets` tinyint(1) NOT NULL,
  `f_stets` tinyint(1) NOT NULL,
  `m_stets` tinyint(1) NOT NULL,
  `meta_title` text NOT NULL,
  `meta_content` text NOT NULL,
  `meta_keyword` text NOT NULL,
  `create_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`userid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `blogs` WRITE;
/*!40000 ALTER TABLE `blogs` DISABLE KEYS */;
/*!40000 ALTER TABLE `blogs` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `company_details`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `company_details` (
  `id` int(255) NOT NULL AUTO_INCREMENT,
  `short_adress` varchar(255) NOT NULL,
  `long_address` varchar(255) NOT NULL,
  `user_gmail` varchar(255) NOT NULL,
  `user_gmail_optional` varchar(255) NOT NULL,
  `user_number` varchar(255) NOT NULL,
  `usernumber_optional` varchar(255) NOT NULL,
  `update_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `company_details` WRITE;
/*!40000 ALTER TABLE `company_details` DISABLE KEYS */;
INSERT INTO `company_details` VALUES (1,'326 Royal Sun City, Near Kanchan Resort,Thekda Borkheda, Thekra, Kota, Rajasthan, India - 324002','326 Royal Sun City, Near Kanchan Resort,Thekda Borkheda, Thekra, Kota, Rajasthan, India - 324002','ridhisidhiinfra0@gmail.com','','9001318444','','2024-08-26 18:14:23');
/*!40000 ALTER TABLE `company_details` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `gallery`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `gallery` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `p_id` int(11) NOT NULL,
  `img` varchar(255) NOT NULL,
  `create_at` datetime NOT NULL DEFAULT current_timestamp(),
  `update_at` datetime NOT NULL DEFAULT current_timestamp(),
  `img_ait` varchar(255) NOT NULL,
  `img_title` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=83 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `gallery` WRITE;
/*!40000 ALTER TABLE `gallery` DISABLE KEYS */;
INSERT INTO `gallery` VALUES (60,0,'../../uploads/gallery/img_6b1920423be787.22806693.jfif','2026-12-09 09:32:50','2026-12-09 09:32:50','',''),(61,0,'../../uploads/gallery/img_6b1920423c3da2.72508271.jfif','2026-12-09 09:32:50','2026-12-09 09:32:50','',''),(62,0,'../../uploads/gallery/img_6b1920423c69e4.32873953.jfif','2026-12-09 09:32:50','2026-12-09 09:32:50','',''),(63,0,'../../uploads/gallery/img_6b1920423c9860.52092841.jfif','2026-12-09 09:32:50','2026-12-09 09:32:50','',''),(64,0,'../../uploads/gallery/img_6b1920423ccf43.89800173.jfif','2026-12-09 09:32:50','2026-12-09 09:32:50','',''),(65,0,'../../uploads/gallery/img_6b1920423cfbe6.15963221.jfif','2026-12-09 09:32:50','2026-12-09 09:32:50','',''),(66,0,'../../uploads/gallery/img_6b1920423d26a1.08326016.jfif','2026-12-09 09:32:50','2026-12-09 09:32:50','',''),(67,0,'../../uploads/gallery/img_6b1920423d65c3.80886496.jfif','2026-12-09 09:32:50','2026-12-09 09:32:50','',''),(68,0,'../../uploads/gallery/img_6b1920423d91e9.23647002.jfif','2026-12-09 09:32:50','2026-12-09 09:32:50','',''),(69,0,'../../uploads/gallery/img_6b1920423dbed4.37270010.jfif','2026-12-09 09:32:50','2026-12-09 09:32:50','',''),(70,0,'../../uploads/gallery/img_6b1920423de654.62836619.jfif','2026-12-09 09:32:50','2026-12-09 09:32:50','',''),(71,0,'../../uploads/gallery/img_6b1920423e23c3.80523119.jfif','2026-12-09 09:32:50','2026-12-09 09:32:50','',''),(72,0,'../../uploads/gallery/img_6b1920423e5610.10405593.jfif','2026-12-09 09:32:50','2026-12-09 09:32:50','',''),(73,0,'../../uploads/gallery/img_6b1920423eb4c6.07519340.jfif','2026-12-09 09:32:50','2026-12-09 09:32:50','',''),(74,0,'../../uploads/gallery/img_6b1920423f03d7.03412987.jfif','2026-12-09 09:32:50','2026-12-09 09:32:50','',''),(75,0,'../../uploads/gallery/img_6b1920423f4d18.33791700.jfif','2026-12-09 09:32:50','2026-12-09 09:32:50','',''),(76,0,'../../uploads/gallery/img_6b1920423fa195.18912490.jfif','2026-12-09 09:32:50','2026-12-09 09:32:50','',''),(77,0,'../../uploads/gallery/img_6b1920423fcee2.83130487.jfif','2026-12-09 09:32:50','2026-12-09 09:32:50','',''),(78,0,'../../uploads/gallery/img_6b1920423ff9b8.26682764.jfif','2026-12-09 09:32:50','2026-12-09 09:32:50','',''),(79,0,'../../uploads/gallery/img_6b192042401a87.34300972.jfif','2026-12-09 09:32:50','2026-12-09 09:32:50','',''),(82,0,'../../uploads/gallery/img_6b2777f6bdbba9.08556876.jpg','2026-12-20 12:08:46','2026-12-20 12:08:46','','New pic');
/*!40000 ALTER TABLE `gallery` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `industryweserve`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `industryweserve` (
  `user_id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `aurthor_name` varchar(255) NOT NULL,
  `short_desc` text NOT NULL,
  `img` varchar(255) NOT NULL,
  `create_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `industryweserve` WRITE;
/*!40000 ALTER TABLE `industryweserve` DISABLE KEYS */;
/*!40000 ALTER TABLE `industryweserve` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `social_links`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `social_links` (
  `id` int(255) NOT NULL AUTO_INCREMENT,
  `usre_facebook` varchar(255) NOT NULL,
  `user_instagram` varchar(255) NOT NULL,
  `user_youtube` varchar(255) NOT NULL,
  `user_twitter` varchar(255) NOT NULL,
  `user_linkdin` varchar(255) NOT NULL,
  `user_whatapps` varchar(255) NOT NULL,
  `update_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `social_links` WRITE;
/*!40000 ALTER TABLE `social_links` DISABLE KEYS */;
INSERT INTO `social_links` VALUES (1,'#','#','#','#','#','9001318444','2024-08-26 18:12:23');
/*!40000 ALTER TABLE `social_links` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `user_category`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user_category` (
  `userid` int(55) NOT NULL AUTO_INCREMENT,
  `p_id` int(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `short_desc` text NOT NULL,
  `long_desc` text NOT NULL,
  `img` varchar(255) NOT NULL,
  `img_alt` varchar(255) NOT NULL,
  `img_title` varchar(255) NOT NULL,
  `image_url` varchar(255) NOT NULL,
  `main_url` varchar(255) NOT NULL,
  `h_stets` tinyint(1) NOT NULL,
  `f_stets` tinyint(1) NOT NULL,
  `m_stets` tinyint(1) NOT NULL,
  `meta_title` text NOT NULL,
  `meta_content` text NOT NULL,
  `meta_keyword` text NOT NULL,
  `create_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`userid`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `user_category` WRITE;
/*!40000 ALTER TABLE `user_category` DISABLE KEYS */;
INSERT INTO `user_category` VALUES (2,14,'Kota','&lt;p&gt;&amp;lt;p&amp;gt;Kota&amp;lt;/p&amp;gt;&lt;/p&gt;\r\n','&lt;p&gt;&amp;lt;p&amp;gt;Kota&amp;lt;/p&amp;gt;&lt;/p&gt;\r\n','','Kota','Kota','','kota',1,1,1,'Kota','Kota','Kota','2026-12-16 05:44:06'),(3,14,'Mumbai','&lt;p&gt;&amp;lt;p&amp;gt;Mumbai&amp;lt;/p&amp;gt;&lt;/p&gt;\r\n','&lt;p&gt;&amp;lt;p&amp;gt;Mumbai&amp;lt;/p&amp;gt;&lt;/p&gt;\r\n','','Mumbai','Mumbai','','mumbai',1,1,1,'Mumbai','Mumbai','Mumbai','2026-12-16 05:43:14'),(4,3,'The Riyasat Sankalp','\r\n&lt;style&gt;\r\n/* MAIN PROPERTY CARD */\r\n.property-details-card {\r\n    background: #ffffff;\r\n    border: 1px solid #eeeeee;\r\n    border-radius: 14px;\r\n    padding: 22px;\r\n    margin-bottom: 25px;\r\n    box-shadow: 0 5px 25px rgba(0, 0, 0, 0.13);\r\n    transition: all 0.3s ease;\r\n}\r\n\r\n.property-details-card:hover {\r\n    box-shadow: 0 10px 32px rgba(0, 0, 0, 0.18);\r\n}\r\n\r\n/* PROPERTY HEADER */\r\n.property-details-header {\r\n    background: #ffffff;\r\n    margin-bottom: 15px;\r\n}\r\n\r\n.property-details-header &gt; div {\r\n    font-size: 13px;\r\n    font-weight: 700;\r\n    letter-spacing: 1px;\r\n    color: #777777;\r\n}\r\n\r\n.property-details-header h2 {\r\n    font-size: 28px;\r\n    font-weight: 700;\r\n    color: #111111;\r\n    margin: 6px 0 12px;\r\n}\r\n\r\n/* DETAILS TABLE */\r\n.property-info-table {\r\n    width: 100%;\r\n    border-collapse: collapse;\r\n    margin-bottom: 0;\r\n}\r\n\r\n.property-info-table th,\r\n.property-info-table td {\r\n    padding: 12px 8px;\r\n    border-bottom: 1px solid #e5e5e5;\r\n    vertical-align: middle;\r\n    font-size: 15px;\r\n}\r\n\r\n.property-info-table th {\r\n    width: 34%;\r\n    color: #111111;\r\n    font-weight: 700;\r\n}\r\n\r\n.property-info-table td {\r\n    color: #333333;\r\n}\r\n\r\n.property-info-table tr:last-child th,\r\n.property-info-table tr:last-child td {\r\n    border-bottom: none;\r\n}\r\n\r\n/* SECTION HEADINGS */\r\n.property-highlights h3,\r\n.property-connectivity h3 {\r\n    font-size: 21px;\r\n    font-weight: 700;\r\n    color: #111111;\r\n    margin-bottom: 15px;\r\n}\r\n\r\n/* PROJECT HIGHLIGHTS */\r\n.property-highlights {\r\n    margin-top: 25px;\r\n    padding: 20px;\r\n    background: #fafafa;\r\n    border-radius: 10px;\r\n    border: 1px solid #eeeeee;\r\n}\r\n\r\n.highlights-grid {\r\n    display: grid;\r\n    grid-template-columns: repeat(2, 1fr);\r\n    gap: 12px;\r\n}\r\n\r\n.highlight-item {\r\n    position: relative;\r\n    background: #ffffff;\r\n    border: 1px solid #e8e8e8;\r\n    border-radius: 7px;\r\n    padding: 12px 12px 12px 32px;\r\n    font-size: 14px;\r\n    color: #333333;\r\n    font-weight: 500;\r\n}\r\n\r\n.highlight-item::before {\r\n    content: &quot;✓&quot;;\r\n    position: absolute;\r\n    left: 12px;\r\n    top: 12px;\r\n    color: #16834a;\r\n    font-weight: 700;\r\n}\r\n\r\n/* CONNECTIVITY SECTION */\r\n.property-connectivity {\r\n    margin-top: 22px;\r\n    padding: 20px;\r\n    background: #fafafa;\r\n    border-radius: 10px;\r\n    border: 1px solid #eeeeee;\r\n}\r\n\r\n.connectivity-list p {\r\n    margin: 0 0 10px;\r\n    padding: 10px 12px;\r\n    background: #ffffff;\r\n    border-radius: 6px;\r\n    border: 1px solid #eeeeee;\r\n    font-size: 14px;\r\n    color: #333333;\r\n}\r\n\r\n.connectivity-list p:last-child {\r\n    margin-bottom: 0;\r\n}\r\n\r\n/* LOCATION FOOTER */\r\n.property-location-footer {\r\n    margin-top: 22px;\r\n    padding: 16px;\r\n    background: #f8f9fa;\r\n    border-radius: 9px;\r\n    display: flex;\r\n    justify-content: space-between;\r\n    align-items: center;\r\n    gap: 15px;\r\n}\r\n\r\n.location-content {\r\n    display: flex;\r\n    align-items: flex-start;\r\n    gap: 10px;\r\n}\r\n\r\n.location-content h4 {\r\n    font-size: 17px;\r\n    font-weight: 700;\r\n    color: #111111;\r\n    margin: 0 0 5px;\r\n}\r\n\r\n.location-content p {\r\n    font-size: 14px;\r\n    color: #555555;\r\n    margin: 0;\r\n}\r\n\r\n.location-btn {\r\n    display: inline-block;\r\n    background: #111111;\r\n    color: #ffffff;\r\n    text-decoration: none;\r\n    padding: 11px 18px;\r\n    border-radius: 6px;\r\n    font-size: 14px;\r\n    font-weight: 600;\r\n    white-space: nowrap;\r\n    transition: 0.3s ease;\r\n}\r\n\r\n.location-btn:hover {\r\n    background: #333333;\r\n    color: #ffffff;\r\n}\r\n\r\n/* CONTACT FOOTER */\r\n.property-contact-footer {\r\n    margin-top: 18px;\r\n    padding: 20px;\r\n    background: #171717;\r\n    border-radius: 9px;\r\n    color: #ffffff;\r\n    display: flex;\r\n    justify-content: space-between;\r\n    align-items: center;\r\n    gap: 15px;\r\n}\r\n\r\n.property-contact-footer &gt; div {\r\n    font-size: 14px;\r\n    color: #dddddd;\r\n}\r\n\r\n.property-contact-footer h3 {\r\n    font-size: 21px;\r\n    font-weight: 700;\r\n    color: #ffffff;\r\n    margin: 5px 0 0;\r\n}\r\n\r\n.contact-btn {\r\n    display: inline-block;\r\n    background: #f4c542;\r\n    color: #111111;\r\n    text-decoration: none;\r\n    padding: 12px 20px;\r\n    border-radius: 6px;\r\n    font-size: 14px;\r\n    font-weight: 700;\r\n    white-space: nowrap;\r\n    transition: 0.3s ease;\r\n}\r\n\r\n.contact-btn:hover {\r\n    background: #e5b72f;\r\n    color: #111111;\r\n}\r\n\r\n/* MOBILE RESPONSIVE */\r\n@media (max-width: 576px) {\r\n\r\n    .property-details-card {\r\n        padding: 15px;\r\n        border-radius: 10px;\r\n    }\r\n\r\n    .property-details-header h2 {\r\n        font-size: 22px;\r\n    }\r\n\r\n    .property-info-table th,\r\n    .property-info-table td {\r\n        padding: 10px 5px;\r\n        font-size: 13px;\r\n    }\r\n\r\n    .property-info-table th {\r\n        width: 38%;\r\n    }\r\n\r\n    .highlights-grid {\r\n        grid-template-columns: 1fr;\r\n        gap: 9px;\r\n    }\r\n\r\n    .property-highlights,\r\n    .property-connectivity {\r\n        padding: 14px;\r\n    }\r\n\r\n    .property-highlights h3,\r\n    .property-connectivity h3 {\r\n        font-size: 19px;\r\n    }\r\n\r\n    .property-location-footer {\r\n        flex-direction: column;\r\n        align-items: flex-start;\r\n    }\r\n\r\n    .location-btn {\r\n        width: 100%;\r\n        text-align: center;\r\n    }\r\n\r\n    .property-contact-footer {\r\n        flex-direction: column;\r\n        align-items: flex-start;\r\n        padding: 16px;\r\n    }\r\n\r\n    .property-contact-footer h3 {\r\n        font-size: 19px;\r\n    }\r\n\r\n    .contact-btn {\r\n        width: 100%;\r\n        text-align: center;\r\n    }\r\n}\r\n&lt;/style&gt;\r\n\r\n&lt;div class=&quot;container&quot;&gt;\r\n    &lt;div class=&quot;property-details-card&quot;&gt;\r\n\r\n        &lt;!-- PROJECT HEADING --&gt;\r\n        &lt;div class=&quot;property-details-header&quot;&gt;\r\n            &lt;div&gt;\r\n                PREMIUM PLOTTED DEVELOPMENT\r\n                &lt;h2&gt;The Riyasat Sankalp – Villa Plots&lt;/h2&gt;\r\n            &lt;/div&gt;\r\n        &lt;/div&gt;\r\n\r\n        &lt;!-- PROJECT DETAILS TABLE --&gt;\r\n        &lt;div class=&quot;table-responsive&quot;&gt;\r\n            &lt;table class=&quot;mb-0 property-info-table table&quot;&gt;\r\n                &lt;tbody&gt;\r\n                    &lt;tr&gt;\r\n                        &lt;th&gt;Project Name&lt;/th&gt;\r\n                        &lt;td&gt;The Riyasat Sankalp&lt;/td&gt;\r\n                    &lt;/tr&gt;\r\n\r\n                    &lt;tr&gt;\r\n                        &lt;th&gt;Property Type&lt;/th&gt;\r\n                        &lt;td&gt;Villa Plots&lt;/td&gt;\r\n                    &lt;/tr&gt;\r\n\r\n                    &lt;tr&gt;\r\n                        &lt;th&gt;Starting Price&lt;/th&gt;\r\n                        &lt;td&gt;&lt;strong&gt;₹91 Lac*&lt;/strong&gt;&lt;/td&gt;\r\n                    &lt;/tr&gt;\r\n\r\n                    &lt;tr&gt;\r\n                        &lt;th&gt;Total Plots&lt;/th&gt;\r\n                        &lt;td&gt;325 Exclusive NA Plots&lt;/td&gt;\r\n                    &lt;/tr&gt;\r\n\r\n                    &lt;tr&gt;\r\n                        &lt;th&gt;Plot Sizes&lt;/th&gt;\r\n                        &lt;td&gt;1,120 – 9,435 Sq. Ft.&lt;/td&gt;\r\n                    &lt;/tr&gt;\r\n\r\n                    &lt;tr&gt;\r\n                        &lt;th&gt;FSI&lt;/th&gt;\r\n                        &lt;td&gt;1.51*&lt;/td&gt;\r\n                    &lt;/tr&gt;\r\n\r\n                    &lt;tr&gt;\r\n                        &lt;th&gt;Ownership&lt;/th&gt;\r\n                        &lt;td&gt;Individual 7/12 of Customer&lt;/td&gt;\r\n                    &lt;/tr&gt;\r\n\r\n                    &lt;tr&gt;\r\n                        &lt;th&gt;Approvals&lt;/th&gt;\r\n                        &lt;td&gt;MSRDC &amp;amp; RERA Approved&lt;/td&gt;\r\n                    &lt;/tr&gt;\r\n\r\n                    &lt;tr&gt;\r\n                        &lt;th&gt;RERA Number&lt;/th&gt;\r\n                        &lt;td&gt;&lt;strong&gt;P52000054353&lt;/strong&gt;&lt;/td&gt;\r\n                    &lt;/tr&gt;\r\n\r\n                    &lt;tr&gt;\r\n                        &lt;th&gt;Location&lt;/th&gt;\r\n                        &lt;td&gt;Panvel, Maharashtra&lt;/td&gt;\r\n                    &lt;/tr&gt;\r\n\r\n                    &lt;tr&gt;\r\n                        &lt;th&gt;Contact Number&lt;/th&gt;\r\n                        &lt;td&gt;&lt;strong&gt;9001318444&lt;/strong&gt;&lt;/td&gt;\r\n                    &lt;/tr&gt;\r\n                &lt;/tbody&gt;\r\n            &lt;/table&gt;\r\n        &lt;/div&gt;\r\n\r\n        &lt;!-- PROJECT HIGHLIGHTS --&gt;\r\n        &lt;div class=&quot;property-highlights&quot;&gt;\r\n            &lt;h3&gt;Project Highlights&lt;/h3&gt;\r\n\r\n            &lt;div class=&quot;highlights-grid&quot;&gt;\r\n                &lt;div class=&quot;highlight-item&quot;&gt;325 Exclusive NA Plots&lt;/div&gt;\r\n                &lt;div class=&quot;highlight-item&quot;&gt;Plot Sizes: 1,120 – 9,435 Sq. Ft.&lt;/div&gt;\r\n                &lt;div class=&quot;highlight-item&quot;&gt;FSI 1.51*&lt;/div&gt;\r\n                &lt;div class=&quot;highlight-item&quot;&gt;Individual 7/12 of Customer&lt;/div&gt;\r\n                &lt;div class=&quot;highlight-item&quot;&gt;MSRDC &amp;amp; RERA Approved&lt;/div&gt;\r\n                &lt;div class=&quot;highlight-item&quot;&gt;Clubhouse &amp;amp; Swimming Pool&lt;/div&gt;\r\n                &lt;div class=&quot;highlight-item&quot;&gt;Indoor &amp;amp; Outdoor Gym&lt;/div&gt;\r\n                &lt;div class=&quot;highlight-item&quot;&gt;Retail Shopping Plaza&lt;/div&gt;\r\n                &lt;div class=&quot;highlight-item&quot;&gt;Commercial Plots&lt;/div&gt;\r\n                &lt;div class=&quot;highlight-item&quot;&gt;24+ Sports &amp;amp; Leisure Amenities&lt;/div&gt;\r\n                &lt;div class=&quot;highlight-item&quot;&gt;Healthy Living Surrounded by Nature&lt;/div&gt;\r\n                &lt;div class=&quot;highlight-item&quot;&gt;Inspiring Views of Hills &amp;amp; Central Greens&lt;/div&gt;\r\n            &lt;/div&gt;\r\n        &lt;/div&gt;\r\n\r\n        &lt;!-- PANVEL CONNECTIVITY --&gt;\r\n        &lt;div class=&quot;property-connectivity&quot;&gt;\r\n            &lt;h3&gt;Panvel – The City of Future&lt;/h3&gt;\r\n\r\n            &lt;div class=&quot;connectivity-list&quot;&gt;\r\n                &lt;p&gt;➜ Mumbai Trans Harbour Link&lt;/p&gt;\r\n                &lt;p&gt;➜ Navi Mumbai International Airport&lt;/p&gt;\r\n                &lt;p&gt;➜ Airport Metro Corridor Between Mumbai &amp;amp; Navi Mumbai&lt;/p&gt;\r\n                &lt;p&gt;➜ CST–Panvel Fast Corridor&lt;/p&gt;\r\n                &lt;p&gt;➜ Upcoming Panvel–Karjat Local Train Corridor&lt;/p&gt;\r\n            &lt;/div&gt;\r\n        &lt;/div&gt;\r\n\r\n        &lt;!-- LOCATION FOOTER --&gt;\r\n        &lt;div class=&quot;property-location-footer&quot;&gt;\r\n\r\n            &lt;div class=&quot;location-content&quot;&gt;\r\n                &lt;span&gt;📍&lt;/span&gt;\r\n\r\n                &lt;div&gt;\r\n                    &lt;h4&gt;Premium Location – Panvel&lt;/h4&gt;\r\n                    &lt;p&gt;The Riyasat Sankalp, Panvel, Maharashtra&lt;/p&gt;\r\n                &lt;/div&gt;\r\n            &lt;/div&gt;\r\n\r\n            &lt;a class=&quot;location-btn&quot;\r\n               href=&quot;https://www.google.com/maps/search/?api=1&amp;query=Panvel+Maharashtra&quot;\r\n               target=&quot;_blank&quot;\r\n               rel=&quot;noopener noreferrer&quot;&gt;\r\n                View Location ↗\r\n            &lt;/a&gt;\r\n\r\n        &lt;/div&gt;\r\n\r\n        &lt;!-- CONTACT FOOTER --&gt;\r\n        &lt;div class=&quot;property-contact-footer&quot;&gt;\r\n\r\n            &lt;div&gt;\r\n                Interested in The Riyasat Sankalp?\r\n                &lt;h3&gt;Book Your Dream Plot Today!&lt;/h3&gt;\r\n            &lt;/div&gt;\r\n\r\n            &lt;a class=&quot;contact-btn&quot; href=&quot;tel:9001318444&quot;&gt;\r\n                Call Now: 9001318444\r\n            &lt;/a&gt;\r\n\r\n        &lt;/div&gt;\r\n\r\n    &lt;/div&gt;\r\n&lt;/div&gt;\r\n','&lt;p&gt;&amp;lt;p&amp;gt;The Riyasat Sankalp&amp;amp;nbsp;&amp;lt;/p&amp;gt;&lt;/p&gt;\r\n','../../uploads/product/img_6b20f9fe78fa02.44176412.jpeg','The Riyasat Sankalp','The Riyasat Sankalp','','the-riyasat-sankalp',1,1,1,'The Riyasat Sankalp','The Riyasat Sankalp','The Riyasat Sankalp','2026-12-15 12:43:18'),(5,3,'Riyasat Bliss','\r\n&lt;style&gt;\r\n/* MAIN PROPERTY CARD */\r\n.property-details-card {\r\n    background: #ffffff;\r\n    border: 1px solid #eeeeee;\r\n    border-radius: 14px;\r\n    padding: 22px;\r\n    margin-bottom: 25px;\r\n    box-shadow: 0 5px 25px rgba(0, 0, 0, 0.13);\r\n    transition: all 0.3s ease;\r\n}\r\n\r\n.property-details-card:hover {\r\n    box-shadow: 0 10px 32px rgba(0, 0, 0, 0.18);\r\n}\r\n\r\n/* PROPERTY HEADER */\r\n.property-details-header {\r\n    background: #ffffff;\r\n    margin-bottom: 15px;\r\n}\r\n\r\n.property-details-header &gt; div {\r\n    font-size: 13px;\r\n    font-weight: 700;\r\n    letter-spacing: 1px;\r\n    color: #777777;\r\n}\r\n\r\n.property-details-header h2 {\r\n    font-size: 28px;\r\n    font-weight: 700;\r\n    color: #111111;\r\n    margin: 6px 0 12px;\r\n}\r\n\r\n/* DETAILS TABLE */\r\n.property-info-table {\r\n    width: 100%;\r\n    border-collapse: collapse;\r\n    margin-bottom: 0;\r\n}\r\n\r\n.property-info-table th,\r\n.property-info-table td {\r\n    padding: 12px 8px;\r\n    border-bottom: 1px solid #e5e5e5;\r\n    vertical-align: middle;\r\n    font-size: 15px;\r\n}\r\n\r\n.property-info-table th {\r\n    width: 34%;\r\n    color: #111111;\r\n    font-weight: 700;\r\n}\r\n\r\n.property-info-table td {\r\n    color: #333333;\r\n}\r\n\r\n.property-info-table tr:last-child th,\r\n.property-info-table tr:last-child td {\r\n    border-bottom: none;\r\n}\r\n\r\n/* SECTION HEADINGS */\r\n.property-highlights h3,\r\n.property-connectivity h3 {\r\n    font-size: 21px;\r\n    font-weight: 700;\r\n    color: #111111;\r\n    margin-bottom: 15px;\r\n}\r\n\r\n/* PROJECT HIGHLIGHTS */\r\n.property-highlights {\r\n    margin-top: 25px;\r\n    padding: 20px;\r\n    background: #fafafa;\r\n    border-radius: 10px;\r\n    border: 1px solid #eeeeee;\r\n}\r\n\r\n.highlights-grid {\r\n    display: grid;\r\n    grid-template-columns: repeat(2, 1fr);\r\n    gap: 12px;\r\n}\r\n\r\n.highlight-item {\r\n    position: relative;\r\n    background: #ffffff;\r\n    border: 1px solid #e8e8e8;\r\n    border-radius: 7px;\r\n    padding: 12px 12px 12px 32px;\r\n    font-size: 14px;\r\n    color: #333333;\r\n    font-weight: 500;\r\n}\r\n\r\n.highlight-item::before {\r\n    content: &quot;✓&quot;;\r\n    position: absolute;\r\n    left: 12px;\r\n    top: 12px;\r\n    color: #16834a;\r\n    font-weight: 700;\r\n}\r\n\r\n/* CONNECTIVITY SECTION */\r\n.property-connectivity {\r\n    margin-top: 22px;\r\n    padding: 20px;\r\n    background: #fafafa;\r\n    border-radius: 10px;\r\n    border: 1px solid #eeeeee;\r\n}\r\n\r\n.connectivity-list p {\r\n    margin: 0 0 10px;\r\n    padding: 10px 12px;\r\n    background: #ffffff;\r\n    border-radius: 6px;\r\n    border: 1px solid #eeeeee;\r\n    font-size: 14px;\r\n    color: #333333;\r\n}\r\n\r\n.connectivity-list p:last-child {\r\n    margin-bottom: 0;\r\n}\r\n\r\n/* LOCATION FOOTER */\r\n.property-location-footer {\r\n    margin-top: 22px;\r\n    padding: 16px;\r\n    background: #f8f9fa;\r\n    border-radius: 9px;\r\n    display: flex;\r\n    justify-content: space-between;\r\n    align-items: center;\r\n    gap: 15px;\r\n}\r\n\r\n.location-content {\r\n    display: flex;\r\n    align-items: flex-start;\r\n    gap: 10px;\r\n}\r\n\r\n.location-content h4 {\r\n    font-size: 17px;\r\n    font-weight: 700;\r\n    color: #111111;\r\n    margin: 0 0 5px;\r\n}\r\n\r\n.location-content p {\r\n    font-size: 14px;\r\n    color: #555555;\r\n    margin: 0;\r\n}\r\n\r\n.location-btn {\r\n    display: inline-block;\r\n    background: #111111;\r\n    color: #ffffff;\r\n    text-decoration: none;\r\n    padding: 11px 18px;\r\n    border-radius: 6px;\r\n    font-size: 14px;\r\n    font-weight: 600;\r\n    white-space: nowrap;\r\n    transition: 0.3s ease;\r\n}\r\n\r\n.location-btn:hover {\r\n    background: #333333;\r\n    color: #ffffff;\r\n}\r\n\r\n/* CONTACT FOOTER */\r\n.property-contact-footer {\r\n    margin-top: 18px;\r\n    padding: 20px;\r\n    background: #171717;\r\n    border-radius: 9px;\r\n    color: #ffffff;\r\n    display: flex;\r\n    justify-content: space-between;\r\n    align-items: center;\r\n    gap: 15px;\r\n}\r\n\r\n.property-contact-footer &gt; div {\r\n    font-size: 14px;\r\n    color: #dddddd;\r\n}\r\n\r\n.property-contact-footer h3 {\r\n    font-size: 21px;\r\n    font-weight: 700;\r\n    color: #ffffff;\r\n    margin: 5px 0 0;\r\n}\r\n\r\n.contact-btn {\r\n    display: inline-block;\r\n    background: #f4c542;\r\n    color: #111111;\r\n    text-decoration: none;\r\n    padding: 12px 20px;\r\n    border-radius: 6px;\r\n    font-size: 14px;\r\n    font-weight: 700;\r\n    white-space: nowrap;\r\n    transition: 0.3s ease;\r\n}\r\n\r\n.contact-btn:hover {\r\n    background: #e5b72f;\r\n    color: #111111;\r\n}\r\n\r\n/* MOBILE RESPONSIVE */\r\n@media (max-width: 576px) {\r\n\r\n    .property-details-card {\r\n        padding: 15px;\r\n        border-radius: 10px;\r\n    }\r\n\r\n    .property-details-header h2 {\r\n        font-size: 22px;\r\n    }\r\n\r\n    .property-info-table th,\r\n    .property-info-table td {\r\n        padding: 10px 5px;\r\n        font-size: 13px;\r\n    }\r\n\r\n    .property-info-table th {\r\n        width: 38%;\r\n    }\r\n\r\n    .highlights-grid {\r\n        grid-template-columns: 1fr;\r\n        gap: 9px;\r\n    }\r\n\r\n    .property-highlights,\r\n    .property-connectivity {\r\n        padding: 14px;\r\n    }\r\n\r\n    .property-highlights h3,\r\n    .property-connectivity h3 {\r\n        font-size: 19px;\r\n    }\r\n\r\n    .highlight-item {\r\n        font-size: 13px;\r\n    }\r\n\r\n    .connectivity-list p {\r\n        font-size: 13px;\r\n    }\r\n\r\n    .property-location-footer {\r\n        flex-direction: column;\r\n        align-items: flex-start;\r\n    }\r\n\r\n    .location-btn {\r\n        width: 100%;\r\n        text-align: center;\r\n    }\r\n\r\n    .property-contact-footer {\r\n        flex-direction: column;\r\n        align-items: flex-start;\r\n        padding: 16px;\r\n    }\r\n\r\n    .property-contact-footer h3 {\r\n        font-size: 19px;\r\n    }\r\n\r\n    .contact-btn {\r\n        width: 100%;\r\n        text-align: center;\r\n    }\r\n}\r\n&lt;/style&gt;\r\n\r\n&lt;div class=&quot;container&quot;&gt;\r\n\r\n    &lt;div class=&quot;property-details-card&quot;&gt;\r\n\r\n        &lt;!-- PROJECT HEADING --&gt;\r\n        &lt;div class=&quot;property-details-header&quot;&gt;\r\n            &lt;div&gt;\r\n                PREMIUM PLOTTED DEVELOPMENT\r\n                &lt;h2&gt;RIYASAT BLISS – Residential &amp;amp; Commercial Plots&lt;/h2&gt;\r\n            &lt;/div&gt;\r\n        &lt;/div&gt;\r\n\r\n        &lt;!-- PROJECT DETAILS TABLE --&gt;\r\n        &lt;div class=&quot;table-responsive&quot;&gt;\r\n            &lt;table class=&quot;mb-0 property-info-table table&quot;&gt;\r\n                &lt;tbody&gt;\r\n\r\n                    &lt;tr&gt;\r\n                        &lt;th&gt;Project Name&lt;/th&gt;\r\n                        &lt;td&gt;RIYASAT BLISS&lt;/td&gt;\r\n                    &lt;/tr&gt;\r\n\r\n                    &lt;tr&gt;\r\n                        &lt;th&gt;Property Type&lt;/th&gt;\r\n                        &lt;td&gt;Residential &amp;amp; Commercial Plots&lt;/td&gt;\r\n                    &lt;/tr&gt;\r\n\r\n                    &lt;tr&gt;\r\n                        &lt;th&gt;Starting Price&lt;/th&gt;\r\n                        &lt;td&gt;&lt;strong&gt;₹79 Lac*&lt;/strong&gt;&lt;/td&gt;\r\n                    &lt;/tr&gt;\r\n\r\n                    &lt;tr&gt;\r\n                        &lt;th&gt;Total Land Area&lt;/th&gt;\r\n                        &lt;td&gt;24 Acres&lt;/td&gt;\r\n                    &lt;/tr&gt;\r\n\r\n                    &lt;tr&gt;\r\n                        &lt;th&gt;Plot Sizes&lt;/th&gt;\r\n                        &lt;td&gt;1,120 – 5,000 Sq. Ft.&lt;/td&gt;\r\n                    &lt;/tr&gt;\r\n\r\n                    &lt;tr&gt;\r\n                        &lt;th&gt;FSI&lt;/th&gt;\r\n                        &lt;td&gt;1.62&lt;/td&gt;\r\n                    &lt;/tr&gt;\r\n\r\n                    &lt;tr&gt;\r\n                        &lt;th&gt;Layout Approval&lt;/th&gt;\r\n                        &lt;td&gt;MSRDC Authority Approved&lt;/td&gt;\r\n                    &lt;/tr&gt;\r\n\r\n                    &lt;tr&gt;\r\n                        &lt;th&gt;RERA Approval&lt;/th&gt;\r\n                        &lt;td&gt;MahaRERA Approved&lt;/td&gt;\r\n                    &lt;/tr&gt;\r\n\r\n                    &lt;tr&gt;\r\n                        &lt;th&gt;Ownership&lt;/th&gt;\r\n                        &lt;td&gt;Individual 7/12 of Customer&lt;/td&gt;\r\n                    &lt;/tr&gt;\r\n\r\n                    &lt;tr&gt;\r\n                        &lt;th&gt;RERA Number&lt;/th&gt;\r\n                        &lt;td&gt;&lt;strong&gt;P5200007&lt;/strong&gt;&lt;/td&gt;\r\n                    &lt;/tr&gt;\r\n\r\n                    &lt;tr&gt;\r\n                        &lt;th&gt;Location&lt;/th&gt;\r\n                        &lt;td&gt;Panvel, Maharashtra&lt;/td&gt;\r\n                    &lt;/tr&gt;\r\n\r\n                &lt;/tbody&gt;\r\n            &lt;/table&gt;\r\n        &lt;/div&gt;\r\n\r\n        &lt;!-- PROJECT HIGHLIGHTS --&gt;\r\n        &lt;div class=&quot;property-highlights&quot;&gt;\r\n\r\n            &lt;h3&gt;RIYASAT BLISS – Project Highlights&lt;/h3&gt;\r\n\r\n            &lt;div class=&quot;highlights-grid&quot;&gt;\r\n\r\n                &lt;div class=&quot;highlight-item&quot;&gt;24 Acres Area of Land&lt;/div&gt;\r\n                &lt;div class=&quot;highlight-item&quot;&gt;Residential &amp;amp; Commercial Plots&lt;/div&gt;\r\n                &lt;div class=&quot;highlight-item&quot;&gt;Plot Sizes: 1,120 – 5,000 Sq. Ft.&lt;/div&gt;\r\n                &lt;div class=&quot;highlight-item&quot;&gt;Layout Approved by MSRDC Authority&lt;/div&gt;\r\n                &lt;div class=&quot;highlight-item&quot;&gt;MahaRERA Approved&lt;/div&gt;\r\n                &lt;div class=&quot;highlight-item&quot;&gt;Individual 7/12 of Customer&lt;/div&gt;\r\n                &lt;div class=&quot;highlight-item&quot;&gt;FSI = 1.62&lt;/div&gt;\r\n                &lt;div class=&quot;highlight-item&quot;&gt;Lord Shiva 21 Feet Statue&lt;/div&gt;\r\n                &lt;div class=&quot;highlight-item&quot;&gt;Ample Amenities with Grand Entrance&lt;/div&gt;\r\n                &lt;div class=&quot;highlight-item&quot;&gt;Hindu Temple&lt;/div&gt;\r\n                &lt;div class=&quot;highlight-item&quot;&gt;Club House&lt;/div&gt;\r\n                &lt;div class=&quot;highlight-item&quot;&gt;Swimming Pool&lt;/div&gt;\r\n                &lt;div class=&quot;highlight-item&quot;&gt;Health Care Centre&lt;/div&gt;\r\n                &lt;div class=&quot;highlight-item&quot;&gt;Badminton Court&lt;/div&gt;\r\n                &lt;div class=&quot;highlight-item&quot;&gt;Box Cricket&lt;/div&gt;\r\n                &lt;div class=&quot;highlight-item&quot;&gt;Indoor &amp;amp; Outdoor Gym&lt;/div&gt;\r\n                &lt;div class=&quot;highlight-item&quot;&gt;Underground Water, Electricity &amp;amp; Sewage Line Network&lt;/div&gt;\r\n                &lt;div class=&quot;highlight-item&quot;&gt;Roads with 9 Mtr, 12 Mtr &amp;amp; 15 Mtr Widening&lt;/div&gt;\r\n                &lt;div class=&quot;highlight-item&quot;&gt;Located Between Old Mumbai-Pune Highway &amp;amp; Expressway&lt;/div&gt;\r\n                &lt;div class=&quot;highlight-item&quot;&gt;Great Connectivity by Road, Train &amp;amp; Air&lt;/div&gt;\r\n                &lt;div class=&quot;highlight-item&quot;&gt;Healthy Living Surrounded by Nature&lt;/div&gt;\r\n                &lt;div class=&quot;highlight-item&quot;&gt;Inspiring Views of Hills &amp;amp; Central Greens&lt;/div&gt;\r\n\r\n            &lt;/div&gt;\r\n        &lt;/div&gt;\r\n\r\n        &lt;!-- CONNECTIVITY --&gt;\r\n        &lt;div class=&quot;property-connectivity&quot;&gt;\r\n\r\n            &lt;h3&gt;Excellent Connectivity&lt;/h3&gt;\r\n\r\n            &lt;div class=&quot;connectivity-list&quot;&gt;\r\n                &lt;p&gt;➜ South Mumbai – 55 Mins&lt;/p&gt;\r\n                &lt;p&gt;➜ Mumbai Trans Harbour Link – 25 Mins&lt;/p&gt;\r\n                &lt;p&gt;➜ Navi Mumbai International Airport – 20 Mins&lt;/p&gt;\r\n                &lt;p&gt;➜ Panvel Railway Station – 15 Mins&lt;/p&gt;\r\n            &lt;/div&gt;\r\n\r\n        &lt;/div&gt;\r\n\r\n        &lt;!-- LOCATION FOOTER --&gt;\r\n        &lt;div class=&quot;property-location-footer&quot;&gt;\r\n\r\n            &lt;div class=&quot;location-content&quot;&gt;\r\n                &lt;span&gt;📍&lt;/span&gt;\r\n\r\n                &lt;div&gt;\r\n                    &lt;h4&gt;Premium Location – Panvel&lt;/h4&gt;\r\n                    &lt;p&gt;RIYASAT BLISS, Panvel, Maharashtra&lt;/p&gt;\r\n                &lt;/div&gt;\r\n            &lt;/div&gt;\r\n\r\n            &lt;a class=&quot;location-btn&quot;\r\n               href=&quot;https://www.google.com/maps/search/?api=1&amp;query=Panvel+Maharashtra&quot;\r\n               target=&quot;_blank&quot;\r\n               rel=&quot;noopener noreferrer&quot;&gt;\r\n                View Location ↗\r\n            &lt;/a&gt;\r\n\r\n        &lt;/div&gt;\r\n\r\n        &lt;!-- CONTACT FOOTER --&gt;\r\n        &lt;div class=&quot;property-contact-footer&quot;&gt;\r\n\r\n            &lt;div&gt;\r\n                Interested in RIYASAT BLISS?\r\n                &lt;h3&gt;Book Your Dream Plot Today!&lt;/h3&gt;\r\n            &lt;/div&gt;\r\n\r\n            &lt;a class=&quot;contact-btn&quot; href=&quot;tel:9001318444&quot;&gt;\r\n                Call Now: 9001318444\r\n            &lt;/a&gt;\r\n\r\n        &lt;/div&gt;\r\n\r\n    &lt;/div&gt;\r\n\r\n&lt;/div&gt;\r\n','&lt;p&gt;&amp;lt;p&amp;gt;Riyasat Bliss&amp;lt;/p&amp;gt;&lt;/p&gt;\r\n','../../uploads/product/img_6b20fd9088d4c5.27747709.jpg','Riyasat Bliss','','','riyasat-bliss',1,1,1,'Riyasat Bliss','Riyasat Bliss','Riyasat Bliss','2026-12-15 12:44:34'),(6,3,'Riyasat Royalcrest','\r\n&lt;style&gt;\r\n/* MAIN PROPERTY CARD */\r\n.property-details-card {\r\n    background: #ffffff;\r\n    border: 1px solid #eeeeee;\r\n    border-radius: 14px;\r\n    padding: 22px;\r\n    margin-bottom: 25px;\r\n    box-shadow: 0 5px 25px rgba(0, 0, 0, 0.13);\r\n    transition: all 0.3s ease;\r\n}\r\n\r\n.property-details-card:hover {\r\n    box-shadow: 0 10px 32px rgba(0, 0, 0, 0.18);\r\n}\r\n\r\n/* PROPERTY HEADER */\r\n.property-details-header {\r\n    background: #ffffff;\r\n    margin-bottom: 15px;\r\n}\r\n\r\n.property-details-header &gt; div {\r\n    font-size: 13px;\r\n    font-weight: 700;\r\n    letter-spacing: 1px;\r\n    color: #777777;\r\n}\r\n\r\n.property-details-header h2 {\r\n    font-size: 28px;\r\n    font-weight: 700;\r\n    color: #111111;\r\n    margin: 6px 0 12px;\r\n}\r\n\r\n/* PROPERTY DETAILS TABLE */\r\n.property-info-table {\r\n    width: 100%;\r\n    border-collapse: collapse;\r\n    margin-bottom: 0;\r\n}\r\n\r\n.property-info-table th,\r\n.property-info-table td {\r\n    padding: 12px 8px;\r\n    border-bottom: 1px solid #e5e5e5;\r\n    vertical-align: middle;\r\n    font-size: 15px;\r\n}\r\n\r\n.property-info-table th {\r\n    width: 34%;\r\n    color: #111111;\r\n    font-weight: 700;\r\n}\r\n\r\n.property-info-table td {\r\n    color: #333333;\r\n}\r\n\r\n.property-info-table tr:last-child th,\r\n.property-info-table tr:last-child td {\r\n    border-bottom: none;\r\n}\r\n\r\n/* CONTACT FOOTER */\r\n.property-contact-footer {\r\n    margin-top: 20px;\r\n    padding: 20px;\r\n    background: #171717;\r\n    border-radius: 9px;\r\n    color: #ffffff;\r\n    display: flex;\r\n    justify-content: space-between;\r\n    align-items: center;\r\n    gap: 15px;\r\n}\r\n\r\n.property-contact-footer &gt; div {\r\n    font-size: 14px;\r\n    color: #dddddd;\r\n}\r\n\r\n.property-contact-footer h3 {\r\n    font-size: 21px;\r\n    font-weight: 700;\r\n    color: #ffffff;\r\n    margin: 5px 0 0;\r\n}\r\n\r\n.contact-btn {\r\n    display: inline-block;\r\n    background: #f4c542;\r\n    color: #111111;\r\n    text-decoration: none;\r\n    padding: 12px 20px;\r\n    border-radius: 6px;\r\n    font-size: 14px;\r\n    font-weight: 700;\r\n    white-space: nowrap;\r\n    transition: 0.3s ease;\r\n}\r\n\r\n.contact-btn:hover {\r\n    background: #e5b72f;\r\n    color: #111111;\r\n}\r\n\r\n/* MOBILE RESPONSIVE */\r\n@media (max-width: 576px) {\r\n\r\n    .property-details-card {\r\n        padding: 15px;\r\n        border-radius: 10px;\r\n    }\r\n\r\n    .property-details-header h2 {\r\n        font-size: 22px;\r\n    }\r\n\r\n    .property-info-table th,\r\n    .property-info-table td {\r\n        padding: 10px 5px;\r\n        font-size: 13px;\r\n    }\r\n\r\n    .property-info-table th {\r\n        width: 38%;\r\n    }\r\n\r\n    .property-contact-footer {\r\n        flex-direction: column;\r\n        align-items: flex-start;\r\n        padding: 16px;\r\n    }\r\n\r\n    .property-contact-footer h3 {\r\n        font-size: 19px;\r\n    }\r\n\r\n    .contact-btn {\r\n        width: 100%;\r\n        text-align: center;\r\n    }\r\n}\r\n&lt;/style&gt;\r\n\r\n&lt;div class=&quot;container&quot;&gt;\r\n\r\n    &lt;div class=&quot;property-details-card&quot;&gt;\r\n\r\n        &lt;!-- PROJECT HEADING --&gt;\r\n        &lt;div class=&quot;property-details-header&quot;&gt;\r\n            &lt;div&gt;\r\n                PREMIUM PLOTTED DEVELOPMENT\r\n                &lt;h2&gt;RIYASAT ROYALCREST – Residential &amp;amp; Commercial Plots&lt;/h2&gt;\r\n            &lt;/div&gt;\r\n        &lt;/div&gt;\r\n\r\n        &lt;!-- PROJECT DETAILS TABLE --&gt;\r\n        &lt;div class=&quot;table-responsive&quot;&gt;\r\n            &lt;table class=&quot;mb-0 property-info-table table&quot;&gt;\r\n                &lt;tbody&gt;\r\n\r\n                    &lt;tr&gt;\r\n                        &lt;th&gt;Project Name&lt;/th&gt;\r\n                        &lt;td&gt;RIYASAT ROYALCREST&lt;/td&gt;\r\n                    &lt;/tr&gt;\r\n\r\n                    &lt;tr&gt;\r\n                        &lt;th&gt;Property Type&lt;/th&gt;\r\n                        &lt;td&gt;Residential &amp;amp; Commercial Plots&lt;/td&gt;\r\n                    &lt;/tr&gt;\r\n\r\n                    &lt;tr&gt;\r\n                        &lt;th&gt;Starting Price&lt;/th&gt;\r\n                        &lt;td&gt;&lt;strong&gt;₹53.50 Lac*&lt;/strong&gt;&lt;/td&gt;\r\n                    &lt;/tr&gt;\r\n\r\n                    &lt;tr&gt;\r\n                        &lt;th&gt;Total Land Area&lt;/th&gt;\r\n                        &lt;td&gt;0.026 Acre&lt;/td&gt;\r\n                    &lt;/tr&gt;\r\n\r\n                    &lt;tr&gt;\r\n                        &lt;th&gt;Plot Sizes&lt;/th&gt;\r\n                        &lt;td&gt;1120 Sq. Ft.&lt;/td&gt;\r\n                    &lt;/tr&gt;\r\n\r\n                &lt;/tbody&gt;\r\n            &lt;/table&gt;\r\n        &lt;/div&gt;\r\n\r\n        &lt;!-- CONTACT FOOTER --&gt;\r\n        &lt;div class=&quot;property-contact-footer&quot;&gt;\r\n\r\n            &lt;div&gt;\r\n                Interested in Riyasat Royalcrest?\r\n                &lt;h3&gt;Book Your Dream Plot Today!&lt;/h3&gt;\r\n            &lt;/div&gt;\r\n\r\n            &lt;a class=&quot;contact-btn&quot; href=&quot;tel:9001318444&quot;&gt;\r\n                Call Now: 9001318444\r\n            &lt;/a&gt;\r\n\r\n        &lt;/div&gt;\r\n\r\n    &lt;/div&gt;\r\n\r\n&lt;/div&gt;\r\n','&lt;p&gt;&amp;lt;p&amp;gt;Riyasat Royalcrest&amp;lt;/p&amp;gt;&lt;/p&gt;\r\n','../../uploads/product/img_6b20fe18762c83.32858399.jpg','Riyasat Royalcrest','Riyasat Royalcrest','','riyasat-royalcrest',1,1,1,'Riyasat Royalcrest','Riyasat Royalcrest','Riyasat Royalcrest','2026-12-15 12:45:43'),(7,3,'Riyasat Montera','&amp;lt;p&amp;gt;Riyasat Montera&amp;lt;/p&amp;gt;\r\n','&amp;lt;p&amp;gt;Riyasat Montera&amp;lt;/p&amp;gt;\r\n','../../uploads/product/img_6b20fe90b82691.30119064.webp','Riyasat Montera','Riyasat Montera','','riyasat-montera',1,1,1,'Riyasat Montera','Riyasat Montera','Riyasat Montera','2026-12-15 08:47:12'),(8,2,'The sapphire','\r\n&lt;style&gt;\r\n/* PROPERTY DETAILS CARD */\r\n.property-details-card {\r\n    background: #ffffff;\r\n    border-radius: 12px;\r\n    padding: 20px;\r\n    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.12);\r\n    border: 1px solid #eeeeee;\r\n    transition: all 0.3s ease;\r\n    margin-bottom: 25px;\r\n}\r\n\r\n.property-details-card:hover {\r\n    box-shadow: 0 8px 28px rgba(0, 0, 0, 0.16);\r\n}\r\n\r\n/* HEADER */\r\n.property-details-header {\r\n    background-color: #ffffff;\r\n    margin-bottom: 12px;\r\n}\r\n\r\n.property-details-header h2 {\r\n    font-size: 28px;\r\n    font-weight: 700;\r\n    color: #111111;\r\n    margin: 0;\r\n    padding-bottom: 10px;\r\n}\r\n\r\n/* PROPERTY TABLE */\r\n.property-info-table {\r\n    width: 100%;\r\n    border-collapse: collapse;\r\n    margin-bottom: 0;\r\n}\r\n\r\n.property-info-table th,\r\n.property-info-table td {\r\n    padding: 12px 8px;\r\n    border-bottom: 1px solid #dddddd;\r\n    vertical-align: middle;\r\n    font-size: 15px;\r\n}\r\n\r\n.property-info-table th {\r\n    font-weight: 700;\r\n    color: #111111;\r\n    width: 34%;\r\n}\r\n\r\n.property-info-table td {\r\n    color: #333333;\r\n}\r\n\r\n.property-info-table tr:last-child th,\r\n.property-info-table tr:last-child td {\r\n    border-bottom: none;\r\n}\r\n\r\n/* LOCATION FOOTER */\r\n.property-location-footer {\r\n    margin-top: 18px;\r\n    padding: 15px;\r\n    background: #f8f9fa;\r\n    border-radius: 8px;\r\n    display: flex;\r\n    justify-content: space-between;\r\n    align-items: center;\r\n    gap: 15px;\r\n}\r\n\r\n.location-content {\r\n    display: flex;\r\n    align-items: flex-start;\r\n    gap: 10px;\r\n    color: #222222;\r\n}\r\n\r\n.location-content h4 {\r\n    font-size: 17px;\r\n    font-weight: 700;\r\n    margin: 0 0 5px;\r\n}\r\n\r\n.location-content p {\r\n    font-size: 14px;\r\n    margin: 0;\r\n    color: #555555;\r\n}\r\n\r\n.location-btn {\r\n    display: inline-block;\r\n    background: #111111;\r\n    color: #ffffff;\r\n    text-decoration: none;\r\n    padding: 10px 18px;\r\n    border-radius: 6px;\r\n    font-size: 14px;\r\n    font-weight: 600;\r\n    white-space: nowrap;\r\n    transition: 0.3s ease;\r\n}\r\n\r\n.location-btn:hover {\r\n    background: #333333;\r\n    color: #ffffff;\r\n}\r\n\r\n/* MOBILE RESPONSIVE */\r\n@media (max-width: 576px) {\r\n    .property-details-card {\r\n        padding: 15px;\r\n    }\r\n\r\n    .property-details-header h2 {\r\n        font-size: 22px;\r\n    }\r\n\r\n    .property-info-table th,\r\n    .property-info-table td {\r\n        padding: 10px 5px;\r\n        font-size: 13px;\r\n    }\r\n\r\n    .property-info-table th {\r\n        width: 40%;\r\n    }\r\n\r\n    .property-location-footer {\r\n        flex-direction: column;\r\n        align-items: flex-start;\r\n    }\r\n\r\n    .location-btn {\r\n        width: 100%;\r\n        text-align: center;\r\n    }\r\n}\r\n&lt;/style&gt;\r\n\r\n&lt;div class=&quot;container&quot;&gt;\r\n    &lt;div class=&quot;property-details-card&quot;&gt;\r\n\r\n        &lt;!-- HEADING --&gt;\r\n        &lt;div class=&quot;property-details-header&quot;&gt;\r\n            &lt;h2&gt;The Sapphire – 1 BHK Flat&lt;/h2&gt;\r\n        &lt;/div&gt;\r\n\r\n        &lt;!-- PROPERTY DETAILS TABLE --&gt;\r\n        &lt;div class=&quot;table-responsive&quot;&gt;\r\n            &lt;table class=&quot;mb-0 property-info-table table&quot;&gt;\r\n                &lt;tbody&gt;\r\n\r\n                    &lt;tr&gt;\r\n                        &lt;th&gt;Property Name&lt;/th&gt;\r\n                        &lt;td&gt;The Sapphire&lt;/td&gt;\r\n                    &lt;/tr&gt;\r\n\r\n                    &lt;tr&gt;\r\n                        &lt;th&gt;Property Type&lt;/th&gt;\r\n                        &lt;td&gt;1 BHK Flat&lt;/td&gt;\r\n                    &lt;/tr&gt;\r\n\r\n                    &lt;tr&gt;\r\n                        &lt;th&gt;Price&lt;/th&gt;\r\n                        &lt;td&gt;&lt;strong&gt;₹14,00,000&lt;/strong&gt;&lt;/td&gt;\r\n                    &lt;/tr&gt;\r\n\r\n                    &lt;tr&gt;\r\n                        &lt;th&gt;Furnishing Status&lt;/th&gt;\r\n                        &lt;td&gt;Fully Furnished&lt;/td&gt;\r\n                    &lt;/tr&gt;\r\n\r\n                    &lt;tr&gt;\r\n                        &lt;th&gt;Built-up Area&lt;/th&gt;\r\n                        &lt;td&gt;420 Sq. Ft.&lt;/td&gt;\r\n                    &lt;/tr&gt;\r\n\r\n                    &lt;tr&gt;\r\n                        &lt;th&gt;Location&lt;/th&gt;\r\n                        &lt;td&gt;Landmark City, Kunadi, Kota, Rajasthan&lt;/td&gt;\r\n                    &lt;/tr&gt;\r\n\r\n                    &lt;tr&gt;\r\n                        &lt;th&gt;Nearby Landmark&lt;/th&gt;\r\n                        &lt;td&gt;Near Radhika Hotel&lt;/td&gt;\r\n                    &lt;/tr&gt;\r\n\r\n                    &lt;tr&gt;\r\n                        &lt;th&gt;Road&lt;/th&gt;\r\n                        &lt;td&gt;Bundi Road, Kota&lt;/td&gt;\r\n                    &lt;/tr&gt;\r\n\r\n                &lt;/tbody&gt;\r\n            &lt;/table&gt;\r\n        &lt;/div&gt;\r\n\r\n        &lt;!-- LOCATION FOOTER --&gt;\r\n        &lt;div class=&quot;property-location-footer&quot;&gt;\r\n\r\n            &lt;div class=&quot;location-content&quot;&gt;\r\n                &lt;span&gt;📍&lt;/span&gt;\r\n\r\n                &lt;div&gt;\r\n                    &lt;h4&gt;Prime Location&lt;/h4&gt;\r\n                    &lt;p&gt;\r\n                        Landmark City, Near Radhika Hotel,\r\n                        Kunadi, Bundi Road, Kota\r\n                    &lt;/p&gt;\r\n                &lt;/div&gt;\r\n            &lt;/div&gt;\r\n\r\n            &lt;a class=&quot;location-btn&quot;\r\n               href=&quot;https://www.google.com/maps/search/?api=1&amp;query=Landmark+City+Kunadi+Bundi+Road+Kota+Rajasthan&quot;\r\n               target=&quot;_blank&quot;\r\n               rel=&quot;noopener noreferrer&quot;&gt;\r\n                View Location ↗\r\n            &lt;/a&gt;\r\n\r\n        &lt;/div&gt;\r\n\r\n    &lt;/div&gt;\r\n&lt;/div&gt;\r\n','&lt;p&gt;&amp;lt;p&amp;gt;The sapphire&amp;amp;nbsp;&amp;lt;/p&amp;gt;&lt;/p&gt;\r\n','../../uploads/product/img_6b20ff32c0c3b3.05478284.jpg','The sapphire','The sapphire','','the-sapphire',1,1,1,'The sapphire','The sapphire','The sapphire','2026-12-15 12:39:58'),(9,2,'The Matrix','\r\n&lt;style&gt;\r\n/* PROPERTY DETAILS CARD */\r\n.property-details-card {\r\n    background: #ffffff;\r\n    border-radius: 12px;\r\n    padding: 20px;\r\n    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.12);\r\n    border: 1px solid #eeeeee;\r\n    transition: all 0.3s ease;\r\n    margin-bottom: 25px;\r\n}\r\n\r\n.property-details-card:hover {\r\n    box-shadow: 0 8px 28px rgba(0, 0, 0, 0.16);\r\n}\r\n\r\n/* PROPERTY HEADER */\r\n.property-details-header {\r\n    background: #ffffff;\r\n    margin-bottom: 12px;\r\n}\r\n\r\n.property-details-header h2 {\r\n    font-size: 28px;\r\n    font-weight: 700;\r\n    color: #111111;\r\n    margin: 5px 0 10px;\r\n}\r\n\r\n.property-details-header &gt; div {\r\n    font-size: 13px;\r\n    font-weight: 700;\r\n    color: #777777;\r\n    letter-spacing: 1px;\r\n}\r\n\r\n/* PROPERTY TABLE */\r\n.property-info-table {\r\n    width: 100%;\r\n    border-collapse: collapse;\r\n    margin-bottom: 0;\r\n}\r\n\r\n.property-info-table th,\r\n.property-info-table td {\r\n    padding: 12px 8px;\r\n    border-bottom: 1px solid #dddddd;\r\n    vertical-align: middle;\r\n    font-size: 15px;\r\n}\r\n\r\n.property-info-table th {\r\n    font-weight: 700;\r\n    color: #111111;\r\n    width: 34%;\r\n}\r\n\r\n.property-info-table td {\r\n    color: #333333;\r\n}\r\n\r\n.property-info-table tr:last-child th,\r\n.property-info-table tr:last-child td {\r\n    border-bottom: none;\r\n}\r\n\r\n/* LOCATION FOOTER */\r\n.property-location-footer {\r\n    margin-top: 18px;\r\n    padding: 15px;\r\n    background: #f8f9fa;\r\n    border-radius: 8px;\r\n    display: flex;\r\n    justify-content: space-between;\r\n    align-items: center;\r\n    gap: 15px;\r\n}\r\n\r\n.location-content {\r\n    display: flex;\r\n    align-items: flex-start;\r\n    gap: 10px;\r\n    color: #222222;\r\n}\r\n\r\n.location-content h4 {\r\n    font-size: 17px;\r\n    font-weight: 700;\r\n    margin: 0 0 5px;\r\n}\r\n\r\n.location-content p {\r\n    font-size: 14px;\r\n    margin: 0;\r\n    color: #555555;\r\n}\r\n\r\n.location-btn {\r\n    display: inline-block;\r\n    background: #111111;\r\n    color: #ffffff;\r\n    text-decoration: none;\r\n    padding: 10px 18px;\r\n    border-radius: 6px;\r\n    font-size: 14px;\r\n    font-weight: 600;\r\n    white-space: nowrap;\r\n    transition: 0.3s ease;\r\n}\r\n\r\n.location-btn:hover {\r\n    background: #333333;\r\n    color: #ffffff;\r\n}\r\n\r\n/* MOBILE RESPONSIVE */\r\n@media (max-width: 576px) {\r\n    .property-details-card {\r\n        padding: 15px;\r\n    }\r\n\r\n    .property-details-header h2 {\r\n        font-size: 22px;\r\n    }\r\n\r\n    .property-info-table th,\r\n    .property-info-table td {\r\n        padding: 10px 5px;\r\n        font-size: 13px;\r\n    }\r\n\r\n    .property-info-table th {\r\n        width: 40%;\r\n    }\r\n\r\n    .property-location-footer {\r\n        flex-direction: column;\r\n        align-items: flex-start;\r\n    }\r\n\r\n    .location-btn {\r\n        width: 100%;\r\n        text-align: center;\r\n    }\r\n}\r\n&lt;/style&gt;\r\n\r\n&lt;div class=&quot;container&quot;&gt;\r\n    &lt;div class=&quot;property-details-card&quot;&gt;\r\n\r\n        &lt;!-- PROPERTY HEADING --&gt;\r\n        &lt;div class=&quot;property-details-header&quot;&gt;\r\n            &lt;div&gt;\r\n                PROPERTY OVERVIEW\r\n                &lt;h2&gt;The Matrix – 1 BHK Flat&lt;/h2&gt;\r\n            &lt;/div&gt;\r\n        &lt;/div&gt;\r\n\r\n        &lt;!-- PROPERTY DETAILS TABLE --&gt;\r\n        &lt;div class=&quot;table-responsive&quot;&gt;\r\n            &lt;table class=&quot;mb-0 property-info-table table&quot;&gt;\r\n                &lt;tbody&gt;\r\n\r\n                    &lt;tr&gt;\r\n                        &lt;th&gt;Property Name&lt;/th&gt;\r\n                        &lt;td&gt;The Matrix&lt;/td&gt;\r\n                    &lt;/tr&gt;\r\n\r\n                    &lt;tr&gt;\r\n                        &lt;th&gt;Property Type&lt;/th&gt;\r\n                        &lt;td&gt;Residential Flat&lt;/td&gt;\r\n                    &lt;/tr&gt;\r\n\r\n                    &lt;tr&gt;\r\n                        &lt;th&gt;Price&lt;/th&gt;\r\n                        &lt;td&gt;&lt;strong&gt;₹16,00,000&lt;/strong&gt;&lt;/td&gt;\r\n                    &lt;/tr&gt;\r\n\r\n                    &lt;tr&gt;\r\n                        &lt;th&gt;Furnishing Status&lt;/th&gt;\r\n                        &lt;td&gt;Fully Furnished&lt;/td&gt;\r\n                    &lt;/tr&gt;\r\n\r\n                    &lt;tr&gt;\r\n                        &lt;th&gt;Built-up Area&lt;/th&gt;\r\n                        &lt;td&gt;380 Sq. Ft.&lt;/td&gt;\r\n                    &lt;/tr&gt;\r\n\r\n                    &lt;tr&gt;\r\n                        &lt;th&gt;Location&lt;/th&gt;\r\n                        &lt;td&gt;Landmark City, Kunadi, Bundi Road, Kota, Rajasthan&lt;/td&gt;\r\n                    &lt;/tr&gt;\r\n\r\n                &lt;/tbody&gt;\r\n            &lt;/table&gt;\r\n        &lt;/div&gt;\r\n\r\n        &lt;!-- LOCATION FOOTER --&gt;\r\n        &lt;div class=&quot;property-location-footer&quot;&gt;\r\n\r\n            &lt;div class=&quot;location-content&quot;&gt;\r\n                &lt;span&gt;📍&lt;/span&gt;\r\n\r\n                &lt;div&gt;\r\n                    &lt;h4&gt;Prime Location&lt;/h4&gt;\r\n                    &lt;p&gt;\r\n                        Landmark City, Kunadi, Bundi Road,\r\n                        Kota, Rajasthan\r\n                    &lt;/p&gt;\r\n                &lt;/div&gt;\r\n            &lt;/div&gt;\r\n\r\n            &lt;a class=&quot;location-btn&quot;\r\n               href=&quot;https://www.google.com/maps/search/?api=1&amp;query=Landmark+City+Kunadi+Bundi+Road+Kota+Rajasthan&quot;\r\n               target=&quot;_blank&quot;\r\n               rel=&quot;noopener noreferrer&quot;&gt;\r\n                View Location ↗\r\n            &lt;/a&gt;\r\n\r\n        &lt;/div&gt;\r\n\r\n    &lt;/div&gt;\r\n&lt;/div&gt;\r\n','','../../uploads/product/img_6b20ffb26a1489.02148548.jpg','The Matrix','The Matrix','','the-matrix',1,1,1,'The Matrix','The Matrix','The Matrix','2026-12-15 12:41:53'),(10,3,'Dholera smart city','&lt;p&gt;&amp;lt;p&amp;gt;Dholera smart city&amp;lt;/p&amp;gt;&lt;/p&gt;\r\n','&lt;p&gt;&amp;lt;p&amp;gt;Dholera smart city&amp;lt;/p&amp;gt;&lt;/p&gt;\r\n','../../uploads/product/img_6b211cd520d305.52839712.jpg','Dholera smart city','Dholera smart city','','dholera-smart-city',1,1,1,'Dholera smart city','Dholera smart city','Dholera smart city','2026-12-15 11:03:09'),(11,3,'Happy Greenova City','&lt;p&gt;&amp;lt;p&amp;gt;Happy Greenova City&amp;lt;/p&amp;gt;&lt;/p&gt;\r\n','&lt;p&gt;&amp;lt;p&amp;gt;Happy Greenova City&amp;lt;/p&amp;gt;&lt;/p&gt;\r\n','../../uploads/product/img_6b211d79257dc5.34198306.jpg','Happy Greenova City','Happy Greenova City','','happy-greenova-city',1,1,1,'Happy Greenova City','Happy Greenova City','Happy Greenova City','2026-12-15 11:03:16'),(12,13,'Properties  Rent in Kota','\r\n&lt;section class=&quot;property-details-section&quot;&gt;\r\n    &lt;div class=&quot;property-details-card&quot;&gt;\r\n\r\n        &lt;h2&gt;Ojas Studio - 1 BHK &lt;/h2&gt;\r\n\r\n        &lt;div class=&quot;property-info-table&quot;&gt;\r\n\r\n            &lt;div class=&quot;property-info-row&quot;&gt;\r\n                &lt;strong&gt;Property Name&lt;/strong&gt;\r\n                &lt;span&gt;Ojas Studio&lt;/span&gt;\r\n            &lt;/div&gt;\r\n\r\n            &lt;div class=&quot;property-info-row&quot;&gt;\r\n                &lt;strong&gt;Property Type&lt;/strong&gt;\r\n                &lt;span&gt;1 BHK Flat&lt;/span&gt;\r\n            &lt;/div&gt;\r\n\r\n            &lt;div class=&quot;property-info-row&quot;&gt;\r\n                &lt;strong&gt;Price&lt;/strong&gt;\r\n                &lt;span class=&quot;property-price&quot;&gt;₹6000&lt;/span&gt;\r\n            &lt;/div&gt;\r\n\r\n            &lt;div class=&quot;property-info-row&quot;&gt;\r\n                &lt;strong&gt;Furnishing Status&lt;/strong&gt;\r\n                &lt;span&gt;Fully Furnished&lt;/span&gt;\r\n            &lt;/div&gt;\r\n\r\n            &lt;div class=&quot;property-info-row&quot;&gt;\r\n                &lt;strong&gt;Built-up Area&lt;/strong&gt;\r\n                &lt;span&gt;	1120 Sq. Ft.&lt;/span&gt;\r\n            &lt;/div&gt;\r\n\r\n            &lt;div class=&quot;property-info-row&quot;&gt;\r\n                &lt;strong&gt;Location&lt;/strong&gt;\r\n                &lt;span&gt;Landmark City, Kunadi, Kota, Rajasthan&lt;/span&gt;\r\n            &lt;/div&gt;\r\n\r\n         \r\n\r\n            &lt;div class=&quot;property-info-row&quot;&gt;\r\n                &lt;strong&gt;Road&lt;/strong&gt;\r\n                &lt;span&gt;Bundi Road, Kota&lt;/span&gt;\r\n            &lt;/div&gt;\r\n\r\n        &lt;/div&gt;\r\n\r\n        &lt;!-- PRIME LOCATION --&gt;\r\n      \r\n\r\n    &lt;/div&gt;\r\n&lt;/section&gt;\r\n\r\n&lt;style&gt;\r\n.property-details-section {\r\n    width: 100%;\r\n    padding: 35px 15px;\r\n    background: #f8f9fa;\r\n    font-family: Arial, sans-serif;\r\n}\r\n\r\n.property-details-card {\r\n    max-width: 1100px;\r\n    margin: auto;\r\n    background: #fff;\r\n    padding: 25px 30px;\r\n    border-radius: 8px;\r\n    box-shadow: 0 2px 15px rgba(0,0,0,0.06);\r\n}\r\n\r\n.property-details-card h2 {\r\n    font-size: 25px;\r\n    font-weight: 700;\r\n    color: #222;\r\n    margin: 0 0 18px;\r\n}\r\n\r\n.property-info-table {\r\n    width: 100%;\r\n}\r\n\r\n.property-info-row {\r\n    display: grid;\r\n    grid-template-columns: 175px 1fr;\r\n    align-items: center;\r\n    gap: 15px;\r\n    padding: 13px 7px;\r\n    border-bottom: 1px solid #ddd;\r\n    font-size: 14px;\r\n    color: #555;\r\n}\r\n\r\n.property-info-row strong {\r\n    color: #222;\r\n    font-weight: 700;\r\n}\r\n\r\n.property-price {\r\n    font-size: 15px;\r\n    font-weight: 700;\r\n    color: #222;\r\n}\r\n\r\n.property-location-box {\r\n    margin-top: 28px;\r\n    padding: 17px 15px;\r\n    background: #f8f9fb;\r\n    border-radius: 7px;\r\n    display: flex;\r\n    align-items: center;\r\n    justify-content: space-between;\r\n    gap: 20px;\r\n}\r\n\r\n.location-heading {\r\n    display: flex;\r\n    align-items: center;\r\n    gap: 8px;\r\n    color: #222;\r\n    font-size: 14px;\r\n}\r\n\r\n.property-location-content p {\r\n    margin: 7px 0 0 21px;\r\n    font-size: 13px;\r\n    line-height: 1.6;\r\n    color: #666;\r\n}\r\n\r\n.location-view-btn {\r\n    background: #111;\r\n    color: #fff;\r\n    padding: 13px 20px;\r\n    border-radius: 6px;\r\n    text-decoration: none;\r\n    font-size: 13px;\r\n    font-weight: 700;\r\n    white-space: nowrap;\r\n    transition: .3s;\r\n}\r\n\r\n.location-view-btn:hover {\r\n    background: #c39a45;\r\n    color: #fff;\r\n}\r\n\r\n@media(max-width:576px) {\r\n    .property-details-section {\r\n        padding: 20px 10px;\r\n    }\r\n\r\n    .property-details-card {\r\n        padding: 18px 15px;\r\n    }\r\n\r\n    .property-details-card h2 {\r\n        font-size: 20px;\r\n    }\r\n\r\n    .property-info-row {\r\n        grid-template-columns: 115px 1fr;\r\n        gap: 8px;\r\n        padding: 12px 3px;\r\n        font-size: 12px;\r\n    }\r\n\r\n    .property-location-box {\r\n        flex-direction: column;\r\n        align-items: flex-start;\r\n    }\r\n\r\n    .location-view-btn {\r\n        width: 100%;\r\n        text-align: center;\r\n    }\r\n}\r\n&lt;/style&gt;\r\n','&lt;p&gt;&amp;lt;p&amp;gt;Properties &amp;amp;nbsp;Rent in Kota&amp;lt;/p&amp;gt;&lt;/p&gt;\r\n','../../uploads/product/img_6b223456d670e3.97687723.png','Properties  Rent in Kota','Properties  Rent in Kota','','properties-rent-in-kota',1,1,1,'Properties  Rent in Kota','Properties  Rent in Kota','Properties  Rent in Kota','2026-12-16 09:01:22'),(13,0,'Rent  Property','','','','','','','rent-propertyrent-property',1,1,1,'','','','2026-12-16 05:36:47'),(14,0,'Sell Property','','','','','','','sell-propertySell Property',1,1,1,'','','','2026-12-16 05:42:48'),(16,13,'2 Bhk','&lt;table class=&quot;rs-details&quot;&gt;&lt;tbody&gt;&lt;tr&gt;&lt;th&gt;Property Type&lt;/th&gt;&lt;td&gt;Apartment / Flat&lt;/td&gt;&lt;/tr&gt;&lt;tr&gt;&lt;th&gt;Price&lt;/th&gt;&lt;td&gt;₹5,000 / Sq. Ft.&lt;/td&gt;&lt;/tr&gt;&lt;tr&gt;&lt;th&gt;Location&lt;/th&gt;&lt;td&gt;Delhi, Taigor garden, Delhi, Delhi, 144444&lt;/td&gt;&lt;/tr&gt;&lt;tr&gt;&lt;th&gt;Built-up Area&lt;/th&gt;&lt;td&gt;100 Sq. Ft.&lt;/td&gt;&lt;/tr&gt;&lt;tr&gt;&lt;th&gt;Land Area&lt;/th&gt;&lt;td&gt;18 Sq. Ft.&lt;/td&gt;&lt;/tr&gt;&lt;tr&gt;&lt;th&gt;Rooms&lt;/th&gt;&lt;td&gt;2&lt;/td&gt;&lt;/tr&gt;&lt;tr&gt;&lt;th&gt;Bedrooms&lt;/th&gt;&lt;td&gt;2&lt;/td&gt;&lt;/tr&gt;&lt;tr&gt;&lt;th&gt;Bathrooms&lt;/th&gt;&lt;td&gt;1&lt;/td&gt;&lt;/tr&gt;&lt;tr&gt;&lt;th&gt;Parking / Garages&lt;/th&gt;&lt;td&gt;1&lt;/td&gt;&lt;/tr&gt;&lt;tr&gt;&lt;th&gt;Year Built&lt;/th&gt;&lt;td&gt;1&lt;/td&gt;&lt;/tr&gt;&lt;tr&gt;&lt;th&gt;RERA Number&lt;/th&gt;&lt;td&gt;7675675&lt;/td&gt;&lt;/tr&gt;&lt;/tbody&gt;&lt;/table&gt;&lt;h3&gt;Description&lt;/h3&gt;&lt;p&gt;welcome&lt;/p&gt;&lt;h3&gt;Amenities&lt;/h3&gt;&lt;ul class=&quot;rs-amenities&quot;&gt;&lt;li&gt;CCTV Cameras&lt;/li&gt;&lt;li&gt;Smoke Alarm&lt;/li&gt;&lt;li&gt;Fully Furnished&lt;/li&gt;&lt;li&gt;Air Conditioner&lt;/li&gt;&lt;li&gt;Modular Kitchen&lt;/li&gt;&lt;li&gt;RO Water&lt;/li&gt;&lt;li&gt;Gym&lt;/li&gt;&lt;li&gt;Park&lt;/li&gt;&lt;/ul&gt;','','../../uploads/product/img_6b276b32cfd887.02649256.jpg','2 Bhk','2 Bhk','','2-bhk-6027b1',0,0,0,'2 Bhk','welcome','2 Bhk','2026-12-20 11:14:18');
/*!40000 ALTER TABLE `user_category` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `user_enquery`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user_enquery` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_name` varchar(255) NOT NULL,
  `url` varchar(255) NOT NULL,
  `usre_number` varchar(255) NOT NULL,
  `user_gmail` varchar(255) NOT NULL,
  `user_city` varchar(255) NOT NULL,
  `user_pincode` varchar(255) NOT NULL,
  `message` varchar(255) NOT NULL,
  `stets` tinyint(1) NOT NULL,
  `create_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `user_enquery` WRITE;
/*!40000 ALTER TABLE `user_enquery` DISABLE KEYS */;
/*!40000 ALTER TABLE `user_enquery` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `user_location`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user_location` (
  `id` int(255) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `url` varchar(255) NOT NULL,
  `stets` tinyint(1) NOT NULL,
  `create_at` int(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=40 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `user_location` WRITE;
/*!40000 ALTER TABLE `user_location` DISABLE KEYS */;
INSERT INTO `user_location` VALUES (22,'Hubballi','hubballi',1,0),(23,'Dharwad','dharwad',1,0),(24,'Gadag Betageri','gadag-betageri',1,0),(25,'Nargund','nargund',1,0),(26,'Annigeri','annigeri',1,0),(27,'KalGhatgi','kalghatgi',1,0),(28,'Kundagol','kundagol',1,0),(29,'Savadatti','savadatti',1,0),(30,'Tarihal','tarihal',1,0),(31,'Gamanagatti','gamanagatti',1,0),(32,'Gokul','gokul',1,0),(33,'Navanagar','navanagar',1,0),(34,'Rayapur','rayapur',1,0),(35,'Unakal','unakal',1,0),(36,'Keshwapur','keshwapur',1,0),(37,'Anchatgeri','anchatgeri',1,0),(38,'Gabbur','gabbur',1,0),(39,'Jodalli','jodalli',1,0);
/*!40000 ALTER TABLE `user_location` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `user_logo`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user_logo` (
  `id` int(255) NOT NULL AUTO_INCREMENT,
  `img_logo` varchar(255) NOT NULL,
  `url` int(11) NOT NULL,
  `logo_alt` varchar(255) NOT NULL,
  `logo_title` varchar(255) NOT NULL,
  `stets` tinyint(1) NOT NULL,
  `create_at` datetime NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `user_logo` WRITE;
/*!40000 ALTER TABLE `user_logo` DISABLE KEYS */;
INSERT INTO `user_logo` VALUES (1,'../../uploads/logo/img_6b1bc35e819e19.94885550.png',0,'','',0,'2024-08-26 13:09:30');
/*!40000 ALTER TABLE `user_logo` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `user_product`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user_product` (
  `userid` int(55) NOT NULL AUTO_INCREMENT,
  `p_id` int(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `short_desc` text NOT NULL,
  `long_desc` text NOT NULL,
  `img` varchar(255) NOT NULL,
  `img_alt` varchar(255) NOT NULL,
  `img_title` varchar(255) NOT NULL,
  `image_url` varchar(255) NOT NULL,
  `main_url` varchar(255) NOT NULL,
  `h_stets` tinyint(1) NOT NULL,
  `f_stets` tinyint(1) NOT NULL,
  `m_stets` tinyint(1) NOT NULL,
  `meta_title` text NOT NULL,
  `meta_content` text NOT NULL,
  `meta_keyword` text NOT NULL,
  `create_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`userid`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `user_product` WRITE;
/*!40000 ALTER TABLE `user_product` DISABLE KEYS */;
INSERT INTO `user_product` VALUES (1,0,'A','','','','','','','a',1,1,1,'','','','2025-11-20 10:18:48'),(2,0,'B','','','','','','','b',1,1,1,'','','','2025-11-20 10:20:05');
/*!40000 ALTER TABLE `user_product` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `user_seo_page`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user_seo_page` (
  `id` int(255) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `short_desc` text NOT NULL,
  `long_desc` text NOT NULL,
  `meta_title` text NOT NULL,
  `meta_content` text NOT NULL,
  `meta_keyword` text NOT NULL,
  `Update_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `user_seo_page` WRITE;
/*!40000 ALTER TABLE `user_seo_page` DISABLE KEYS */;
INSERT INTO `user_seo_page` VALUES (1,'Home Market','&lt;h1&gt;&lt;strong&gt;Crane Services in loc_name | Shri Sai&amp;nbsp;Crane Services&lt;/strong&gt;&lt;/h1&gt;\r\n\r\n&lt;p&gt;Shri Sai&amp;nbsp;Crane Services offers complete &lt;strong&gt;crane services in loc_name&lt;/strong&gt; including &lt;strong&gt;crane rental in loc_name&lt;/strong&gt;, &lt;strong&gt;crane on rent near loc_name&lt;/strong&gt;, and professional lifting solutions for construction, residential, and industrial projects. We provide &lt;strong&gt;hydra crane rental, mobile crane hire, boom lift rental, and hydraulic crane service in loc_name&lt;/strong&gt; with trained operators and modern equipment.&lt;/p&gt;\r\n\r\n&lt;p&gt;If you need &lt;strong&gt;crane hire in loc_name&lt;/strong&gt; for building construction, factory work, or heavy installation, our team ensures safe and timely execution. Our &lt;strong&gt;machine shifting service in loc_name&lt;/strong&gt; is ideal for factory relocation, industrial equipment shifting, generator lifting, structure erection, and material loading unloading work.&lt;/p&gt;\r\n\r\n&lt;p&gt;As a trusted &lt;strong&gt;crane rental company in loc_name&lt;/strong&gt;, we provide small to heavy duty cranes suitable for warehouse shifting, glass lifting, steel structure installation, and infrastructure projects. Our &lt;strong&gt;boom lift service in loc_name&lt;/strong&gt; is widely used for height work, maintenance, signage installation, and electrical work.&lt;/p&gt;\r\n\r\n&lt;p&gt;We also provide &lt;strong&gt;24/7 emergency crane service in loc_name&lt;/strong&gt; for urgent lifting requirements. Whether you are searching for &lt;strong&gt;hydra crane on rent in loc_name&lt;/strong&gt;, &lt;strong&gt;lifting services near loc_name&lt;/strong&gt;, or &lt;strong&gt;heavy equipment lifting in loc_name&lt;/strong&gt;, Shri Sai&amp;nbsp;Crane Services guarantees affordable pricing and quick response.&lt;/p&gt;\r\n\r\n&lt;h2&gt;&lt;strong&gt;Our Rental &amp;amp; Lifting Services&lt;/strong&gt;&lt;/h2&gt;\r\n\r\n&lt;p&gt;Hydra Crane Rental &amp;bull; Mobile Crane Rental &amp;bull; Crane Hire &amp;bull; Crane on Rent &amp;bull; Boom Lift Rental &amp;bull; Hydraulic Crane Service &amp;bull; Heavy Machinery Shifting &amp;bull; Factory Relocation &amp;bull; Loading &amp;amp; Unloading &amp;bull; Industrial Equipment Lifting &amp;bull; Construction Material Lifting &amp;bull; Height Work Lifting &amp;bull; Emergency Crane Service&lt;/p&gt;\r\n','&lt;p&gt;Shri Sai&amp;nbsp;Crane Service in&amp;nbsp;bangalore&lt;/p&gt;\r\n','Crane Services in loc_name |  Shri Sai Crane Services','Looking for crane services in loc_name? Get crane rental, hydra crane hire, mobile crane, boom lift rental, heavy machine shifting , lifting services near you. 24/7 service by Shri Sai Crane Services.','crane services in loc_name, crane rental in loc_name, crane on rent near loc_name, hydra crane rental loc_name, hydra crane hire loc_name, mobile crane hire loc_name, boom lift rental loc_name, lifting services loc_name, machine shifting loc_name, heavy equipment lifting loc_name, crane company loc_name, hydraulic crane loc_name, emergency crane service loc_name','2026-03-14 08:35:23'),(2,'Category Market','&lt;h1&gt;&lt;span style=&quot;font-size:24px&quot;&gt;&lt;strong&gt;pro_name in loc_name&lt;/strong&gt;&lt;/span&gt;&lt;/h1&gt;\r\n\r\n&lt;p&gt;&lt;strong&gt;Shri&amp;nbsp;Sai&amp;nbsp;&lt;/strong&gt;&lt;strong&gt;Crane &lt;/strong&gt;Services offers professional &lt;strong&gt;pro_name in loc_name&lt;/strong&gt; for construction, industrial, and commercial projects. If you are searching for &lt;strong&gt;pro_name near me&lt;/strong&gt; or reliable &lt;strong&gt;pro_name in loc_name&lt;/strong&gt;, we provide safe and efficient lifting solutions with trained operators and modern equipment at affordable pricing.&lt;/p&gt;\r\n\r\n&lt;p&gt;Our &lt;strong&gt;pro_name service in loc_name&lt;/strong&gt; is suitable for building construction, factory installation, heavy equipment handling, loading unloading, and site shifting work. We ensure proper safety standards, quick response time, and smooth execution across loc_name and nearby areas.&lt;/p&gt;\r\n','&lt;h2&gt;&amp;lt;br&amp;gt;&lt;/h2&gt;\r\n\r\n&lt;h2&gt;&lt;strong&gt;pro_name Rental &amp;amp; Hire in loc_name&lt;/strong&gt;&lt;/h2&gt;\r\n\r\n&lt;p&gt;We provide dependable &lt;strong&gt;pro_name rental in loc_name&lt;/strong&gt; for short-term and long-term projects. Whether you need equipment for a few hours, daily work, or contract basis, our flexible rental plans are designed to match your project requirement and budget.&lt;/p&gt;\r\n\r\n&lt;h2&gt;&lt;strong&gt;Affordable pro_name on Rent Near loc_name&lt;/strong&gt;&lt;/h2&gt;\r\n\r\n&lt;p&gt;Looking for &lt;strong&gt;pro_name on rent near loc_name&lt;/strong&gt;? Our service is available 24/7 for urgent and scheduled lifting work. We offer timely arrival, professional operators, and well-maintained machines for safe operation at your work site.&lt;/p&gt;\r\n\r\n&lt;h2&gt;&lt;strong&gt;Why Choose Our pro_name in loc_name?&lt;/strong&gt;&lt;/h2&gt;\r\n\r\n&lt;ul&gt;\r\n	&lt;li&gt;Experienced and trained operators&lt;/li&gt;\r\n	&lt;li&gt;Affordable pro_name hire charges&lt;/li&gt;\r\n	&lt;li&gt;Quick response and on-time service&lt;/li&gt;\r\n	&lt;li&gt;Suitable for construction and industrial work&lt;/li&gt;\r\n	&lt;li&gt;24/7 support availability&lt;/li&gt;\r\n	&lt;li&gt;Service coverage across loc_name and nearby areas&lt;/li&gt;\r\n&lt;/ul&gt;\r\n\r\n&lt;h2&gt;&lt;strong&gt;Book pro_name in loc_name Today&lt;/strong&gt;&lt;/h2&gt;\r\n\r\n&lt;p&gt;Contact Shri Sai Crane Services today to book &lt;strong&gt;pro_name in loc_name&lt;/strong&gt; and get reliable rental and hire service near loc_name at competitive pricing with immediate support.&lt;/p&gt;\r\n','pro_name in loc_name | Shri Sai Crane Services','Looking for pro_name in loc_name? Get affordable pro_name rental &amp;amp;amp;amp;amp;amp;amp;amp;amp;amp; hire near you with trained operators and quick service. Book trusted lifting service by Shri Sai Crane Services today.','pro_name in loc_name, pro_name near me, pro_name rental loc_name, pro_name hire loc_name, pro_name on rent loc_name, rent pro_name near me, pro_name service loc_name, pro_name company loc_name, pro_name charges loc_name','2026-03-14 08:35:41'),(3,'Comming Sonnn','&lt;p&gt;edqwed&lt;/p&gt;\r\n','','','','','2024-08-29 07:54:24');
/*!40000 ALTER TABLE `user_seo_page` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `user_slider`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user_slider` (
  `userid` int(255) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `Short_Desc` text NOT NULL,
  `img` varchar(255) NOT NULL,
  `stets` tinyint(1) NOT NULL,
  `img_alt` varchar(255) NOT NULL,
  `img_title` varchar(255) NOT NULL,
  `img_url` varchar(255) NOT NULL,
  `create_at` datetime NOT NULL DEFAULT current_timestamp(),
  `update_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`userid`),
  UNIQUE KEY `title` (`title`)
) ENGINE=InnoDB AUTO_INCREMENT=39 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `user_slider` WRITE;
/*!40000 ALTER TABLE `user_slider` DISABLE KEYS */;
INSERT INTO `user_slider` VALUES (36,'1','','../../uploads/slider/img_6b1a456c8361a8.35924673.png',1,'','','','2026-12-10 06:23:40','2026-12-10 06:23:40'),(37,'2','','../../uploads/slider/img_6b1a59505c8222.75030139.png',1,'','','','2026-12-10 07:48:32','2026-12-10 07:48:32'),(38,'3','','../../uploads/slider/img_6b1a59d1d2f407.37344366.png',1,'','','','2026-12-10 07:50:41','2026-12-10 07:50:41');
/*!40000 ALTER TABLE `user_slider` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `user_static_page`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user_static_page` (
  `id` int(255) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `short_desc` text NOT NULL,
  `long_desc` text NOT NULL,
  `meta_title` text NOT NULL,
  `meta_content` text NOT NULL,
  `meta_keyword` text NOT NULL,
  `Update_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `user_static_page` WRITE;
/*!40000 ALTER TABLE `user_static_page` DISABLE KEYS */;
INSERT INTO `user_static_page` VALUES (1,'Home','&lt;p&gt;&lt;strong&gt;Ridhi Sidhi Infra&lt;/strong&gt;&lt;/p&gt;\r\n','&lt;p&gt;&lt;strong&gt;Ridhi Sidhi Infra&lt;/strong&gt;&lt;/p&gt;\r\n','Ridhi Sidhi Infra','Ridhi Sidhi Infra','Ridhi Sidhi Infra','2026-12-10 07:45:05'),(2,'About Us','&lt;p&gt;&lt;strong&gt;Ridhi Sidhi Infra&lt;/strong&gt;&lt;/p&gt;\r\n','&lt;p&gt;&lt;strong&gt;Ridhi Sidhi Infra&lt;/strong&gt;&lt;/p&gt;\r\n','Ridhi Sidhi Infra','Ridhi Sidhi Infra','Ridhi Sidhi Infra','2026-12-10 07:45:15'),(3,'Gallery','&lt;p&gt;&lt;strong&gt;Ridhi Sidhi Infra&lt;/strong&gt;&lt;/p&gt;\r\n','&lt;p&gt;&lt;strong&gt;Ridhi Sidhi Infra&lt;/strong&gt;&lt;/p&gt;\r\n','Ridhi Sidhi Infra','Ridhi Sidhi Infra','Ridhi Sidhi Infra','2026-12-10 07:45:24'),(4,'Contact','&lt;p&gt;&lt;strong&gt;Ridhi Sidhi Infra&lt;/strong&gt;&lt;/p&gt;\r\n','&lt;p&gt;&lt;strong&gt;Ridhi Sidhi Infra&lt;/strong&gt;&lt;/p&gt;\r\n','Ridhi Sidhi Infra','Ridhi Sidhi Infra','Ridhi Sidhi Infra','2026-12-10 07:45:35');
/*!40000 ALTER TABLE `user_static_page` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `user_testimonials`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user_testimonials` (
  `user_id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `aurthor_name` varchar(255) NOT NULL,
  `short_desc` text NOT NULL,
  `img` varchar(255) NOT NULL,
  `create_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `user_testimonials` WRITE;
/*!40000 ALTER TABLE `user_testimonials` DISABLE KEYS */;
INSERT INTO `user_testimonials` VALUES (6,'Kailash Chand','','&amp;lt;p&amp;gt;The service was too good very satisfied with their work. Best price and timely response. They are too kind and well experienced person. I recommend them 100%&amp;lt;/p&amp;gt;\r\n\r\n&amp;lt;p&amp;gt;&amp;amp;nbsp;&amp;lt;/p&amp;gt;\r\n','../../uploads/testimonial/img_694a8c87a2b9f6.93117318.png','2025-12-23 12:35:19'),(7,'Prabhat Kumar singh','','&amp;lt;p&amp;gt;&amp;amp;quot;SGM Cranes exceeded my expectations! Their equipment was top-notch, and the operator was highly skilled. The service was prompt, professional, and safe. I highly recommend SGM Cranes for any lifting needs.&amp;lt;/p&amp;gt;\r\n','../../uploads/testimonial/img_694a8cb1b2bd74.39603410.png','2025-12-23 12:36:01'),(8,'Ankush Mishra','Ankush Mishra','&lt;p&gt;I bought this i which is very good and features are very esaly accesable . The aengine is sooth and powerful.. I would recommended others to buy that Crane.. Thanks once again ritk crane service&lt;/p&gt;\r\n','../../uploads/testimonial/img_694a8e7170f467.86735316.jpeg','2025-12-23 12:38:34');
/*!40000 ALTER TABLE `user_testimonials` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;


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
DROP TABLE IF EXISTS `members`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `members` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(191) NOT NULL,
  `mobile` varchar(20) NOT NULL,
  `password` varchar(255) NOT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `member_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `member_items` (
  `member_id` int(11) NOT NULL,
  `kind` varchar(20) NOT NULL,
  `item_id` int(11) NOT NULL,
  PRIMARY KEY (`member_id`,`kind`,`item_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;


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
DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `userid` varchar(55) NOT NULL,
  `password` varchar(255) NOT NULL,
  `verify` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `userid` (`userid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'admin@example.com','$2y$10$UQbm3lbVC0KGbxEv.78uO.VOYlZS4.6/tMGSrPY3e3rTFySqGhVOi','');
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

