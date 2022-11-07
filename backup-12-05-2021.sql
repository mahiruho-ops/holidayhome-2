-- MySQL dump 10.13  Distrib 5.5.62, for Linux (x86_64)
--
-- Host: localhost    Database: holidayhome2
-- ------------------------------------------------------
-- Server version	5.5.62

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `mcs_acnt_ledger`
--

DROP TABLE IF EXISTS `mcs_acnt_ledger`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mcs_acnt_ledger` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `ledger_name` varchar(500) NOT NULL,
  `ledger_group_id` int(11) NOT NULL,
  `opening_balance` double(11,2) NOT NULL,
  `opening_balance_date` date NOT NULL,
  `closing_balance` double(16,2) NOT NULL,
  `description` text NOT NULL,
  `client_id` int(11) NOT NULL,
  `created_by` int(11) NOT NULL,
  `created_on` datetime NOT NULL,
  `updated_on` datetime NOT NULL,
  `updated_by` int(11) NOT NULL,
  UNIQUE KEY `id` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=29 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mcs_acnt_ledger`
--

LOCK TABLES `mcs_acnt_ledger` WRITE;
/*!40000 ALTER TABLE `mcs_acnt_ledger` DISABLE KEYS */;
INSERT INTO `mcs_acnt_ledger` VALUES (1,'GENERAL FUND',1,0.00,'2021-04-03',45000.00,'',1,1,'2021-03-30 21:36:35','2021-04-03 21:37:37',1),(2,'DUE TO E & N.F. RAILWAY CO-OPERATIVE BANK LTD.',7,0.00,'2021-04-03',0.00,'',1,1,'2021-03-30 21:40:53','2021-04-03 21:15:15',1),(3,'AUDIT FEES PAYABLE',3,0.00,'2021-04-03',200.00,'',1,1,'2021-03-30 21:43:32','2021-04-03 21:37:49',1),(4,'HOLIDAY HOME',4,0.00,'2021-04-03',0.00,'',1,1,'2021-03-30 21:44:32','2021-04-03 21:38:06',1),(5,'UTENSILS',4,0.00,'2021-04-03',49999900000.00,'',1,1,'2021-03-30 21:45:07','2021-04-03 21:38:20',1),(6,'ELECTRICAL FITTINGS',4,0.00,'2021-04-03',0.00,'',1,1,'2021-03-30 21:45:48','2021-04-03 21:38:31',1),(7,'INVERTER',4,0.00,'2021-04-03',8510200.00,'',1,1,'2021-03-30 21:46:46','2021-04-03 21:38:43',1),(8,'WATER PURIFIER',4,0.00,'2021-04-03',100000.00,'',1,1,'2021-03-30 21:47:25','2021-04-03 21:39:00',1),(9,'AIR CONDITIONER',4,0.00,'2021-04-03',20000.00,'',1,1,'2021-03-30 21:47:44','2021-04-03 21:39:17',1),(10,'CASH IN HAND',5,1000000.00,'2021-04-01',-7685200.00,'',1,1,'2021-03-30 21:49:11','2021-04-03 11:36:55',1),(11,'HOLIDAY HOME EXPENSES',10,0.00,'2021-04-03',0.00,'',1,1,'2021-03-30 21:51:35','2021-04-03 21:40:09',1),(12,'ELECTRICITY EXPENSES',10,0.00,'2021-04-03',0.00,'',1,1,'2021-03-30 21:52:29','2021-04-03 21:42:40',1),(13,'HONARARIUM',10,0.00,'2021-04-03',0.00,'',1,1,'2021-03-30 21:54:33','2021-04-03 21:42:02',1),(14,'REMUNERATION',10,0.00,'2021-04-03',0.00,'',1,1,'2021-03-30 21:59:07','2021-04-03 21:49:56',1),(15,'TRAVELLING & CONVEYANCE EXPENSES',10,0.00,'2021-04-03',0.00,'',1,1,'2021-03-30 22:03:10','2021-04-03 21:19:06',1),(16,'MEETING EXPENSES',10,0.00,'2021-04-03',0.00,'',1,1,'2021-03-30 22:05:43','2021-04-03 21:40:36',1),(17,'AUDIT FEES',10,0.00,'2021-04-03',0.00,'',1,1,'2021-03-30 22:10:16','2021-04-03 21:40:53',1),(18,'TELEPHONE EXPENSES',10,0.00,'2021-04-03',0.00,'',1,1,'2021-03-30 22:12:20','2021-04-03 21:41:09',1),(19,'PRINTING &amp; STATIONARY',10,0.00,'2021-04-03',0.00,'',1,1,'2021-03-30 22:14:29','2021-04-03 21:41:24',1),(20,'DEPRECIATION',10,0.00,'2021-04-03',0.00,'',1,1,'2021-03-30 22:15:59','2021-04-03 21:41:46',1),(21,'BALANCE WITH E & N.F. RAILWAY CO-OPERATIVE BANK LTD. SAVINGS ACCOUNT',6,0.00,'2021-04-01',-49999899700.00,'',1,1,'2021-04-01 21:57:33','2021-04-01 21:57:33',1),(22,'LOANS AND ADVANCES',7,0.00,'2021-04-01',5000.00,'',1,1,'2021-04-01 22:02:01','2021-04-01 22:02:01',1),(23,'SECURITY DEPOSITS',8,0.00,'2021-04-03',0.00,'',1,1,'2021-04-03 21:23:54','2021-04-03 21:23:54',1),(24,'GROSS INTEREST RECEIVED FROM SAVINGS ACCOUNT',9,0.00,'2021-04-03',-500.00,'',1,1,'2021-04-03 21:26:11','2021-04-03 21:26:11',1),(25,'ROOM RENT RECEIVED FROM HOLIDAY HOMES',9,0.00,'2021-04-03',5000.00,'',1,1,'2021-04-03 21:27:46','2021-04-03 21:27:46',1),(26,'CONTRIBUTION FROM E & N.F. RAILWAY CO-OPERATIVE BANK LTD.',9,0.00,'2021-04-03',0.00,'',1,1,'2021-04-03 21:29:57','2021-04-03 21:29:57',1),(27,'REIMBURSEMENT OF EXPENSES ON ACCOUNT OF TEETH AND SPECTACLES OF STAFFS ETC. (STAFF WELFARE)',10,0.00,'2021-04-03',0.00,'',1,1,'2021-04-03 21:34:28','2021-04-03 21:34:28',1),(28,'REPAIRS AND MAINTENANCE EXPENSES OF HOLIDAY HOME',10,0.00,'2021-04-03',0.00,'',1,1,'2021-04-03 21:36:14','2021-04-03 21:36:14',1);
/*!40000 ALTER TABLE `mcs_acnt_ledger` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_unicode_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = '' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER `before_update_opening_balance` BEFORE UPDATE ON `mcs_acnt_ledger` FOR EACH ROW BEGIN
	IF old.opening_balance <> new.opening_balance THEN
    	set @difference_amount = new.opening_balance - old.opening_balance;
    	set new.closing_balance = old.closing_balance + @difference_amount;
        
        update mcs_acnt_trasaction_record set debit_closing = debit_closing + @difference_amount WHERE debit_ledger=old.id;
        
        update mcs_acnt_trasaction_record set credit_closing = credit_closing + @difference_amount WHERE credit_ledger=old.id;
    END IF;
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `mcs_acnt_ledger_group`
--

DROP TABLE IF EXISTS `mcs_acnt_ledger_group`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mcs_acnt_ledger_group` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `ledger_group_name` varchar(100) NOT NULL,
  `parent_ledger_group_id` bigint(20) DEFAULT NULL,
  `classification` enum('assets','liabilities','income','expenditure') NOT NULL,
  `created_by` bigint(20) NOT NULL,
  `created_on` datetime NOT NULL,
  `updated_by` bigint(20) NOT NULL,
  `updated_on` datetime NOT NULL,
  `client_id` bigint(20) NOT NULL,
  UNIQUE KEY `id` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mcs_acnt_ledger_group`
--

LOCK TABLES `mcs_acnt_ledger_group` WRITE;
/*!40000 ALTER TABLE `mcs_acnt_ledger_group` DISABLE KEYS */;
INSERT INTO `mcs_acnt_ledger_group` VALUES (1,'CAPITAL GROUP / GENERAL FUND GROUP',0,'assets',1,'2021-03-30 21:17:08',1,'2021-03-30 21:17:08',1),(2,'SUNDRY CREDITORS',0,'liabilities',1,'2021-03-30 21:18:37',1,'2021-03-30 21:18:37',1),(3,'PROVISIONS / OUTSTANDING LIABILITIES',0,'liabilities',1,'2021-03-30 21:20:24',1,'2021-03-30 21:20:24',1),(4,'FIXED ASSESTS',0,'assets',1,'2021-03-30 21:21:16',1,'2021-03-30 21:21:16',1),(5,'CASH',0,'assets',1,'2021-03-30 21:25:53',1,'2021-03-30 21:25:53',1),(6,'BANK ACCOUNTS',0,'assets',1,'2021-03-30 21:26:44',1,'2021-03-30 21:26:44',1),(7,'LOANS & ADVANCES',0,'assets',1,'2021-03-30 21:30:29',1,'2021-04-01 22:02:38',1),(8,'DEPOSIT ASSETS',0,'assets',1,'2021-03-30 21:31:33',1,'2021-03-30 21:31:33',1),(9,'DIRECT INCOME',0,'income',1,'2021-03-30 21:32:15',1,'2021-03-30 21:32:15',1),(10,'DIRECT EXPENDITURE',0,'expenditure',1,'2021-03-30 21:32:50',1,'2021-03-30 21:32:50',1);
/*!40000 ALTER TABLE `mcs_acnt_ledger_group` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mcs_acnt_transaction`
--

DROP TABLE IF EXISTS `mcs_acnt_transaction`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mcs_acnt_transaction` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `txn_date` datetime NOT NULL,
  `voucher_no` varchar(100) NOT NULL,
  `reference_no` varchar(100) NOT NULL,
  `narration` text NOT NULL,
  `ledger_id` int(11) NOT NULL,
  `total_amount` double(16,2) NOT NULL,
  `voucher_type` enum('journal','payment','receipt') NOT NULL,
  `created_on` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  `updated_on` datetime NOT NULL,
  `updated_by` int(11) NOT NULL,
  `client_id` int(11) NOT NULL,
  UNIQUE KEY `id` (`id`),
  UNIQUE KEY `voucher_no` (`voucher_no`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mcs_acnt_transaction`
--

LOCK TABLES `mcs_acnt_transaction` WRITE;
/*!40000 ALTER TABLE `mcs_acnt_transaction` DISABLE KEYS */;
INSERT INTO `mcs_acnt_transaction` VALUES (1,'2021-04-01 00:00:00','0009','','',10,50000.00,'journal','2021-04-03 11:38:23',1,'2021-04-03 11:38:23',1,1),(2,'2021-04-02 00:00:00','0010','','',10,100000.00,'journal','2021-04-03 11:39:36',1,'2021-04-03 11:39:36',1,1),(3,'2021-04-12 00:00:00','0011','ABC123','',10,8510000.00,'','2021-04-14 20:12:43',1,'2021-04-14 20:12:43',1,1),(4,'2021-04-12 00:00:00','0012','ABC123','',10,200.00,'','2021-04-14 20:15:18',1,'2021-04-14 20:15:18',1,1),(5,'2021-04-15 00:00:00','0013','','',21,100.00,'','2021-04-15 11:43:40',1,'2021-04-15 11:43:40',1,1),(6,'2021-04-15 00:00:00','0014','','',24,500.00,'receipt','2021-04-15 11:46:26',1,'2021-04-15 11:46:26',1,1),(7,'2021-04-15 00:00:00','0015','','',21,50000000100.00,'journal','2021-04-15 12:35:47',1,'2021-04-15 12:35:47',1,1),(8,'2021-04-20 00:00:00','0016','','',10,20000.00,'payment','2021-04-20 21:14:50',1,'2021-04-20 21:14:50',1,1),(9,'2021-04-20 00:00:00','0017','','',10,5000.00,'receipt','2021-04-20 21:21:12',1,'2021-04-20 21:21:12',1,1),(10,'2021-01-20 00:00:00','0018','ABC123','',10,10000.00,'payment','2021-05-09 20:46:31',1,'2021-05-09 20:46:31',1,1),(11,'2021-01-10 00:00:00','0019','ABC123','NMCZMZCKJ',5,100000.00,'payment','2021-05-09 22:24:17',1,'2021-05-09 22:24:17',1,1),(12,'2021-05-10 00:00:00','0020','','',1,5000.00,'journal','2021-05-10 20:53:17',1,'2021-05-10 20:53:17',1,1),(13,'2021-05-10 00:00:00','0021','ABC123','LEDGER POSTING',5,100000.00,'payment','2021-05-10 20:55:22',1,'2021-05-10 20:55:22',1,1);
/*!40000 ALTER TABLE `mcs_acnt_transaction` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mcs_acnt_trasaction_record`
--

DROP TABLE IF EXISTS `mcs_acnt_trasaction_record`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mcs_acnt_trasaction_record` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `txn_id` int(11) NOT NULL,
  `voucher_no` varchar(100) NOT NULL,
  `narration` text NOT NULL,
  `debit_ledger` int(11) NOT NULL COMMENT 'receiving',
  `credit_ledger` int(11) NOT NULL COMMENT 'loosing',
  `amount` double(16,2) NOT NULL,
  `debit_closing` double(16,2) NOT NULL,
  `credit_closing` double(16,2) NOT NULL,
  `client_id` int(11) NOT NULL,
  `txn_date` date NOT NULL,
  `purpose` varchar(100) NOT NULL,
  `reference` varchar(100) NOT NULL,
  UNIQUE KEY `id` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mcs_acnt_trasaction_record`
--

LOCK TABLES `mcs_acnt_trasaction_record` WRITE;
/*!40000 ALTER TABLE `mcs_acnt_trasaction_record` DISABLE KEYS */;
INSERT INTO `mcs_acnt_trasaction_record` VALUES (1,1,'0009','',1,10,50000.00,50000.00,950000.00,1,'2021-04-01','',''),(2,2,'0010','',21,10,100000.00,100000.00,850000.00,1,'2021-04-02','',''),(3,3,'0011','',7,10,8500000.00,8500000.00,-7650000.00,1,'2021-04-12','',''),(4,3,'0011','',7,10,10000.00,8510000.00,-7660000.00,1,'2021-04-12','',''),(5,4,'0012','',7,10,100.00,8510100.00,-7660100.00,1,'2021-04-12','',''),(6,4,'0012','',7,10,100.00,8510200.00,-7660200.00,1,'2021-04-12','',''),(7,5,'0013','',3,21,100.00,100.00,99900.00,1,'2021-04-15','',''),(8,6,'0014','',21,24,500.00,100400.00,-500.00,1,'2021-04-15','',''),(9,7,'0015','',3,21,100.00,200.00,100300.00,1,'2021-04-15','',''),(10,7,'0015','',5,21,50000000000.00,50000000000.00,-49999899700.00,1,'2021-04-15','',''),(11,8,'0016','',9,10,20000.00,20000.00,-7680200.00,1,'2021-04-20','',''),(12,9,'0017','',25,10,5000.00,5000.00,-7685200.00,1,'2021-04-20','',''),(13,10,'0018','TEST',6,10,10000.00,0.00,0.00,1,'2021-01-20','TESTING','12345'),(14,11,'0019','TEST',6,5,100000.00,0.00,0.00,1,'2021-01-10','TESTING','12345'),(15,12,'0020','',22,1,5000.00,5000.00,45000.00,1,'2021-05-10','',''),(16,13,'0021','TEST',8,5,100000.00,100000.00,49999900000.00,1,'2021-05-10','TESTING','12345');
/*!40000 ALTER TABLE `mcs_acnt_trasaction_record` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_unicode_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = '' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER `before_insert_txn_rcrd` BEFORE INSERT ON `mcs_acnt_trasaction_record` FOR EACH ROW BEGIN

	set @debit_closing_balance := (select closing_balance from mcs_acnt_ledger where mcs_acnt_ledger.id = new.debit_ledger);
    
    set @credit_closing_balance := (select closing_balance from mcs_acnt_ledger where  mcs_acnt_ledger.id = new.credit_ledger);

	set new.debit_closing = @debit_closing_balance + new.amount;
    set new.credit_closing = @credit_closing_balance - new.amount;

	update mcs_acnt_ledger set mcs_acnt_ledger.closing_balance = mcs_acnt_ledger.closing_balance + new.amount where mcs_acnt_ledger.id = new.debit_ledger;
    update mcs_acnt_ledger set mcs_acnt_ledger.closing_balance = mcs_acnt_ledger.closing_balance - new.amount where mcs_acnt_ledger.id = new.credit_ledger;
    
     if new.purpose='booking' THEN
        UPDATE mcs_booking set mcs_booking.transfer_to_bank = 1 
        WHERE mcs_booking.id = new.reference;
    END IF;
    
    if new.purpose='purchase' THEN
        UPDATE mcs_purchases SET paid = (paid + new.amount)
        WHERE mcs_purchases.id = new.reference;
    END IF;
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `mcs_allocation`
--

DROP TABLE IF EXISTS `mcs_allocation`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mcs_allocation` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `allocation_id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL,
  `item_name` varchar(100) NOT NULL,
  `hotel_id` int(11) NOT NULL,
  `alloted_quantity` double(16,2) NOT NULL,
  `discarded_quantity` double(16,2) NOT NULL,
  `allotment_date` date NOT NULL,
  `client_id` int(11) NOT NULL,
  UNIQUE KEY `id` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mcs_allocation`
--

LOCK TABLES `mcs_allocation` WRITE;
/*!40000 ALTER TABLE `mcs_allocation` DISABLE KEYS */;
INSERT INTO `mcs_allocation` VALUES (3,3,2,'BED',1,4.00,0.00,'2021-03-12',1),(4,4,4,'CHAIRS',1,10.00,0.00,'2021-03-25',1);
/*!40000 ALTER TABLE `mcs_allocation` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mcs_allocation_master`
--

DROP TABLE IF EXISTS `mcs_allocation_master`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mcs_allocation_master` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `allotment_date` date NOT NULL,
  `hotel_id` int(11) NOT NULL,
  `total_allocation` double(16,2) NOT NULL,
  `total_discard` double(16,2) NOT NULL,
  `reference_no` varchar(100) NOT NULL,
  `client_id` int(11) NOT NULL,
  `created_by` int(11) NOT NULL,
  `created_on` datetime NOT NULL,
  `updated_on` datetime NOT NULL,
  `updated_by` int(11) NOT NULL,
  UNIQUE KEY `id` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mcs_allocation_master`
--

LOCK TABLES `mcs_allocation_master` WRITE;
/*!40000 ALTER TABLE `mcs_allocation_master` DISABLE KEYS */;
INSERT INTO `mcs_allocation_master` VALUES (3,'2021-03-12',1,4.00,0.00,'',1,1,'2021-03-12 22:00:34','2021-03-12 22:00:34',1),(4,'2021-03-25',1,10.00,0.00,'FGFGFG',1,1,'2021-03-19 23:04:16','2021-03-19 23:04:16',1);
/*!40000 ALTER TABLE `mcs_allocation_master` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mcs_amenities`
--

DROP TABLE IF EXISTS `mcs_amenities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mcs_amenities` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `amenity_name` varchar(20) NOT NULL,
  `description` text NOT NULL,
  `create_date` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  `update_date` datetime NOT NULL,
  `updated_by` int(11) NOT NULL,
  `client_id` int(11) NOT NULL,
  UNIQUE KEY `id` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mcs_amenities`
--

LOCK TABLES `mcs_amenities` WRITE;
/*!40000 ALTER TABLE `mcs_amenities` DISABLE KEYS */;
/*!40000 ALTER TABLE `mcs_amenities` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mcs_bed`
--

DROP TABLE IF EXISTS `mcs_bed`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mcs_bed` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `bed_name` varchar(50) NOT NULL,
  `create_date` datetime NOT NULL,
  `create_by` int(11) NOT NULL,
  `client_id` int(11) NOT NULL,
  `update_by` int(11) NOT NULL,
  `update_date` datetime NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mcs_bed`
--

LOCK TABLES `mcs_bed` WRITE;
/*!40000 ALTER TABLE `mcs_bed` DISABLE KEYS */;
INSERT INTO `mcs_bed` VALUES (3,'King Size','2020-02-03 19:19:16',1,1,1,'2020-02-04 12:11:30'),(4,'Double Bed','2020-02-04 12:22:51',1,1,1,'2020-02-04 12:23:06'),(6,'King Size','2020-02-04 14:08:45',23,2,23,'2020-02-04 14:08:45'),(7,'Double bed','2020-02-04 14:11:33',23,2,23,'2020-02-04 14:12:15');
/*!40000 ALTER TABLE `mcs_bed` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mcs_booking`
--

DROP TABLE IF EXISTS `mcs_booking`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mcs_booking` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` varchar(20) NOT NULL,
  `user_id` int(11) NOT NULL,
  `hotel_id` int(11) NOT NULL,
  `status` enum('Booked','Hold','Canceled','CheckIn','CheckOut','Incomplete','Waiting for approval','Rejected') NOT NULL,
  `from_date` datetime NOT NULL,
  `to_date` datetime NOT NULL,
  `tax_percentage` int(11) NOT NULL,
  `total_room_amount` float(20,2) NOT NULL,
  `tax_amount` float(20,2) NOT NULL,
  `additional_tax` float(20,2) NOT NULL,
  `total_amount` float(20,2) NOT NULL,
  `coupon_discount` float(20,2) NOT NULL,
  `discount_amount` float(20,2) NOT NULL,
  `gross_amount` float(20,2) NOT NULL,
  `coupon_id` bigint(20) DEFAULT NULL,
  `sd` float(20,2) NOT NULL DEFAULT '0.00',
  `client_id` int(11) NOT NULL,
  `create_date` datetime NOT NULL,
  `create_by` int(11) NOT NULL,
  `update_date` datetime NOT NULL,
  `update_by` int(11) NOT NULL,
  `booking_type` enum('general','inspection') NOT NULL DEFAULT 'general',
  `payment_mode` enum('bank','cash') DEFAULT 'bank',
  `management_room` tinyint(1) NOT NULL DEFAULT '0',
  `by_management` tinyint(1) NOT NULL DEFAULT '0',
  `emergency_contact` varchar(100) DEFAULT NULL,
  `emergency_contact_no` varchar(20) DEFAULT NULL,
  `sms_mobile` varchar(20) DEFAULT NULL,
  `transfer_to_bank` tinyint(1) NOT NULL,
  `approval_reason` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mcs_booking`
--

LOCK TABLES `mcs_booking` WRITE;
/*!40000 ALTER TABLE `mcs_booking` DISABLE KEYS */;
INSERT INTO `mcs_booking` VALUES (1,'SzNkf1614630465',36559,1,'Booked','2021-03-10 07:00:00','2021-03-15 06:00:00',0,2500.00,0.00,75.50,2575.50,0.00,0.50,3075.00,0,500.00,1,'2021-03-02 01:57:45',1,'2021-03-02 01:57:45',1,'general','cash',0,0,'XYZ','12345','1234567890',0,''),(2,'26sik1614630859',36559,1,'Booked','2021-03-08 07:00:00','2021-03-12 06:00:00',0,4800.00,0.00,121.50,4921.50,0.00,0.50,6921.00,0,2000.00,1,'2021-03-02 02:04:18',1,'2021-03-02 02:04:18',1,'general','cash',0,0,'XYZ','12345','1234567890',0,''),(3,'5bLMa1614631081',36559,1,'Booked','2021-03-08 07:00:00','2021-03-12 06:00:00',0,2400.00,0.00,73.50,2473.50,0.00,0.50,3473.00,0,1000.00,1,'2021-03-02 02:08:01',1,'2021-03-02 02:08:01',1,'general','cash',0,0,'XYZ','12345','1234567890',0,''),(4,'3WCiY1614632012',36559,1,'Booked','2021-03-08 07:00:00','2021-03-12 06:00:00',0,4000.00,0.00,105.50,4105.50,0.00,0.50,5105.00,0,1000.00,1,'2021-03-02 02:23:32',1,'2021-03-02 02:23:32',1,'general','cash',0,0,'XYZ','12345','1234567890',0,''),(5,'rWoy51614632361',36559,1,'Canceled','2021-03-08 07:00:00','2021-03-15 06:00:00',0,30800.00,0.00,641.50,31441.50,0.00,0.50,36941.00,0,5500.00,1,'2021-03-02 02:29:21',1,'2021-03-02 02:29:21',1,'general','cash',0,0,'XYZ','12345','1234567890',0,''),(6,'zD2jw1619713382',36559,1,'Booked','2021-06-10 07:00:00','2021-06-12 06:00:00',0,2800.00,0.00,81.50,2881.50,0.00,0.50,3881.00,0,1000.00,1,'2021-04-29 21:53:02',1,'2021-04-29 22:05:31',1,'general','cash',0,0,'TESTING USER','1234567890','9830111222',0,'Rescheduling'),(7,'Z74bS1619714586',36559,1,'Booked','2021-05-20 07:00:00','2021-05-22 06:00:00',0,800.00,0.00,41.50,841.50,0.00,0.50,1341.00,0,500.00,1,'2021-04-29 22:13:06',1,'2021-04-30 11:45:44',1,'general','cash',0,0,'TESTING USER','1234567890','9830111222',0,'Rescheduling'),(8,'Zf81g1619714805',36559,1,'Booked','2021-05-20 07:00:00','2021-05-22 06:00:00',0,800.00,0.00,41.50,841.50,0.00,0.50,1341.00,0,500.00,1,'2021-04-29 22:16:45',1,'2021-04-29 22:16:45',1,'general','cash',0,0,'TESTING USER','1234567890','9830111222',0,''),(9,'Sf6iQ1619716169',36559,1,'Booked','2021-06-02 07:00:00','2021-06-04 06:00:00',0,800.00,0.00,41.50,841.50,0.00,0.50,1341.00,0,500.00,1,'2021-04-29 22:39:29',1,'2021-04-30 22:07:52',1,'general','cash',0,0,'TESTING USER','1234567890','9830111222',0,'Rescheduling'),(10,'mYqA91619763479',36559,1,'Waiting for approval','2021-06-09 07:00:00','2021-06-11 06:00:00',0,2400.00,0.00,73.50,2473.50,0.00,0.50,3473.00,0,1000.00,1,'2021-04-30 11:47:59',1,'2021-04-30 11:48:20',1,'general','cash',0,0,'TESTING USER','1234567890','9830111222',0,'Rescheduling'),(11,'NoYM51619801143',2,1,'Booked','2021-05-04 07:00:00','2021-05-06 06:00:00',0,2200.00,0.00,69.50,2269.50,0.00,0.50,3269.00,0,1000.00,1,'2021-04-30 22:15:43',1,'2021-04-30 22:15:43',1,'general','cash',0,0,'Subhas','4567891320','9038647079',0,''),(12,'W3AUc1619801683',36559,1,'Booked','2021-05-02 07:00:00','2021-05-03 06:00:00',0,1200.00,0.00,49.50,1249.50,0.00,0.50,1749.00,0,500.00,1,'2021-04-30 22:24:43',1,'2021-04-30 22:33:21',1,'general','cash',0,0,'TESTING USER','1234567890','9830111222',0,'Rescheduling'),(13,'PWREi1619802408',36559,1,'Booked','2021-05-30 07:00:00','2021-06-04 06:00:00',0,6000.00,0.00,145.50,6145.50,0.00,0.50,6645.00,0,500.00,1,'2021-04-30 22:36:48',1,'2021-05-01 20:02:09',1,'general','cash',0,0,'TESTING USER','1234567890','9830111222',0,'Rescheduling');
/*!40000 ALTER TABLE `mcs_booking` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mcs_booking_extra_expances`
--

DROP TABLE IF EXISTS `mcs_booking_extra_expances`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mcs_booking_extra_expances` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `booking_id` int(11) NOT NULL,
  `room_id` int(11) NOT NULL,
  `rate` float(20,2) NOT NULL,
  `quantity` int(11) NOT NULL,
  `gst` int(11) NOT NULL,
  `gst_amount` float(20,2) NOT NULL,
  `total_amount` float(20,2) NOT NULL,
  `description` varchar(255) NOT NULL,
  `create_by` int(11) NOT NULL,
  `create_date` datetime NOT NULL,
  `client_id` int(11) NOT NULL,
  `order_date` datetime NOT NULL,
  `update_by` int(11) NOT NULL,
  `update_date` datetime NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mcs_booking_extra_expances`
--

LOCK TABLES `mcs_booking_extra_expances` WRITE;
/*!40000 ALTER TABLE `mcs_booking_extra_expances` DISABLE KEYS */;
/*!40000 ALTER TABLE `mcs_booking_extra_expances` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mcs_booking_kyc`
--

DROP TABLE IF EXISTS `mcs_booking_kyc`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mcs_booking_kyc` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `address` text NOT NULL,
  `contact` varchar(20) NOT NULL,
  `document_type` varchar(30) NOT NULL,
  `document_no` varchar(30) NOT NULL,
  `booking_id` int(11) NOT NULL,
  UNIQUE KEY `id` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mcs_booking_kyc`
--

LOCK TABLES `mcs_booking_kyc` WRITE;
/*!40000 ALTER TABLE `mcs_booking_kyc` DISABLE KEYS */;
INSERT INTO `mcs_booking_kyc` VALUES (1,'PAYEL BHATTACHERJEE','                                        ICHAPUR                                    ','1234567890','Aadhar Card','12345',1),(2,'PAYEL BHATTACHERJEE','ICHAPUR','1234567890','Aadhar Card','12345',2),(3,'PAYEL BHATTACHERJEE','ICHAPUR','1234567890','Aadhar Card','12345',3),(4,'PAYEL BHATTACHERJEE','ICHAPUR','1234567890','Aadhar Card','12345',4),(5,'PAYEL BHATTACHERJEE','ICHAPUR','1234567890','Aadhar Card','12345',5),(6,'PAYEL BHATTACHERJEE','                                        ICHAPUR                                    ','9830111222','Aadhar Card','12345',6),(7,'PAYEL BHATTACHERJEE','ICHAPUR','9830111222','Aadhar Card','12345',10),(8,'Gaurav','4 no. rail gate, (Texmaco)\r\nChowdhury para, Belghoria','+11980442200','Aadhar Card','966625912809',11),(9,'PAYEL BHATTACHERJEE','ICHAPUR','9830111222','Aadhar Card','12345',12),(10,'PAYEL BHATTACHERJEE','ICHAPUR','9830111222','Aadhar Card','12345',13);
/*!40000 ALTER TABLE `mcs_booking_kyc` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mcs_booking_payment`
--

DROP TABLE IF EXISTS `mcs_booking_payment`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mcs_booking_payment` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `booking_id` int(11) NOT NULL,
  `amount` float(20,2) NOT NULL,
  `payment_mode` enum('cash','razorpay','paytm') NOT NULL,
  `payment_order_id` varchar(30) NOT NULL COMMENT 'razorpay_order_id, paytm_order_id',
  `transaction_id` varchar(30) NOT NULL COMMENT 'razorpay_payment_id, paytm transaction id',
  `failed` tinyint(1) NOT NULL DEFAULT '0',
  `response` text NOT NULL,
  `refund_status` enum('np','full refund processed','sd refund processed','full refund complete','sd refund complete') NOT NULL DEFAULT 'np',
  `refund_amount` double(16,2) NOT NULL,
  `refund_id` varchar(500) NOT NULL,
  `create_by` int(11) DEFAULT NULL,
  `create_date` datetime NOT NULL,
  `update_by` int(11) DEFAULT NULL,
  `update_date` datetime NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mcs_booking_payment`
--

LOCK TABLES `mcs_booking_payment` WRITE;
/*!40000 ALTER TABLE `mcs_booking_payment` DISABLE KEYS */;
/*!40000 ALTER TABLE `mcs_booking_payment` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mcs_booking_room`
--

DROP TABLE IF EXISTS `mcs_booking_room`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mcs_booking_room` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `booking_id` int(11) NOT NULL,
  `from_date` datetime NOT NULL,
  `to_date` datetime NOT NULL,
  `hotel_id` int(11) NOT NULL,
  `room_id` int(11) DEFAULT NULL,
  `room_type` int(11) NOT NULL,
  `rate` float(22,2) NOT NULL,
  `checkin_time` datetime NOT NULL,
  `checkout_time` datetime NOT NULL,
  `caution_money` float NOT NULL DEFAULT '0',
  `gst_rate` float NOT NULL,
  `gst_value` float NOT NULL,
  `canceled` tinyint(1) NOT NULL,
  `client_id` int(11) NOT NULL,
  `create_date` datetime NOT NULL,
  `create_by` int(11) NOT NULL,
  `update_date` datetime NOT NULL,
  `update_by` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=51 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mcs_booking_room`
--

LOCK TABLES `mcs_booking_room` WRITE;
/*!40000 ALTER TABLE `mcs_booking_room` DISABLE KEYS */;
INSERT INTO `mcs_booking_room` VALUES (1,1,'2021-03-10 07:00:00','2021-03-15 06:00:00',1,1,2,500.00,'0000-00-00 00:00:00','0000-00-00 00:00:00',500,0,0,0,1,'2021-03-02 01:57:45',1,'2021-03-02 01:57:45',1),(2,2,'2021-03-08 07:00:00','2021-03-12 06:00:00',1,15,3,300.00,'0000-00-00 00:00:00','0000-00-00 00:00:00',500,0,0,0,1,'2021-03-02 02:04:18',1,'2021-03-02 02:04:18',1),(3,2,'2021-03-08 07:00:00','2021-03-12 06:00:00',1,16,3,300.00,'0000-00-00 00:00:00','0000-00-00 00:00:00',500,0,0,0,1,'2021-03-02 02:04:18',1,'2021-03-02 02:04:18',1),(4,3,'2021-03-08 07:00:00','2021-03-12 06:00:00',1,17,3,300.00,'0000-00-00 00:00:00','0000-00-00 00:00:00',500,0,0,0,1,'2021-03-02 02:08:01',1,'2021-03-02 02:08:01',1),(5,3,'2021-03-08 07:00:00','2021-03-12 06:00:00',1,18,3,300.00,'0000-00-00 00:00:00','0000-00-00 00:00:00',500,0,0,0,1,'2021-03-02 02:08:01',1,'2021-03-02 02:08:01',1),(6,4,'2021-03-08 07:00:00','2021-03-12 06:00:00',1,2,2,500.00,'0000-00-00 00:00:00','0000-00-00 00:00:00',500,0,0,0,1,'2021-03-02 02:23:32',1,'2021-03-02 02:23:32',1),(7,4,'2021-03-08 07:00:00','2021-03-12 06:00:00',1,3,2,500.00,'0000-00-00 00:00:00','0000-00-00 00:00:00',500,0,0,0,1,'2021-03-02 02:23:32',1,'2021-03-02 02:23:32',1),(8,5,'2021-03-08 07:00:00','2021-03-15 06:00:00',1,4,1,400.00,'0000-00-00 00:00:00','0000-00-00 00:00:00',500,0,0,1,1,'2021-03-02 02:29:21',1,'2021-03-02 02:29:21',1),(9,5,'2021-03-08 07:00:00','2021-03-15 06:00:00',1,5,1,400.00,'0000-00-00 00:00:00','0000-00-00 00:00:00',500,0,0,1,1,'2021-03-02 02:29:21',1,'2021-03-02 02:29:21',1),(10,5,'2021-03-08 07:00:00','2021-03-15 06:00:00',1,6,1,400.00,'0000-00-00 00:00:00','0000-00-00 00:00:00',500,0,0,1,1,'2021-03-02 02:29:21',1,'2021-03-02 02:29:21',1),(11,5,'2021-03-08 07:00:00','2021-03-15 06:00:00',1,7,1,400.00,'0000-00-00 00:00:00','0000-00-00 00:00:00',500,0,0,1,1,'2021-03-02 02:29:21',1,'2021-03-02 02:29:21',1),(12,5,'2021-03-08 07:00:00','2021-03-15 06:00:00',1,8,1,400.00,'0000-00-00 00:00:00','0000-00-00 00:00:00',500,0,0,1,1,'2021-03-02 02:29:21',1,'2021-03-02 02:29:21',1),(13,5,'2021-03-08 07:00:00','2021-03-15 06:00:00',1,9,1,400.00,'0000-00-00 00:00:00','0000-00-00 00:00:00',500,0,0,1,1,'2021-03-02 02:29:21',1,'2021-03-02 02:29:21',1),(14,5,'2021-03-08 07:00:00','2021-03-15 06:00:00',1,10,1,400.00,'0000-00-00 00:00:00','0000-00-00 00:00:00',500,0,0,1,1,'2021-03-02 02:29:21',1,'2021-03-02 02:29:21',1),(15,5,'2021-03-08 07:00:00','2021-03-15 06:00:00',1,11,1,400.00,'0000-00-00 00:00:00','0000-00-00 00:00:00',500,0,0,1,1,'2021-03-02 02:29:21',1,'2021-03-02 02:29:21',1),(16,5,'2021-03-08 07:00:00','2021-03-15 06:00:00',1,12,1,400.00,'0000-00-00 00:00:00','0000-00-00 00:00:00',500,0,0,1,1,'2021-03-02 02:29:21',1,'2021-03-02 02:29:21',1),(17,5,'2021-03-08 07:00:00','2021-03-15 06:00:00',1,13,1,400.00,'0000-00-00 00:00:00','0000-00-00 00:00:00',500,0,0,1,1,'2021-03-02 02:29:21',1,'2021-03-02 02:29:21',1),(18,5,'2021-03-08 07:00:00','2021-03-15 06:00:00',1,14,1,400.00,'0000-00-00 00:00:00','0000-00-00 00:00:00',500,0,0,1,1,'2021-03-02 02:29:21',1,'2021-03-02 02:29:21',1),(19,6,'2021-05-10 07:00:00','2021-05-12 06:00:00',1,1,2,700.00,'0000-00-00 00:00:00','0000-00-00 00:00:00',500,0,0,1,1,'2021-04-29 21:53:02',1,'2021-04-29 21:53:02',1),(20,6,'2021-05-10 07:00:00','2021-05-12 06:00:00',1,2,2,700.00,'0000-00-00 00:00:00','0000-00-00 00:00:00',500,0,0,1,1,'2021-04-29 21:53:02',1,'2021-04-29 21:53:02',1),(21,6,'2021-05-20 07:00:00','2021-05-22 06:00:00',1,1,2,700.00,'0000-00-00 00:00:00','0000-00-00 00:00:00',500,0,0,1,1,'2021-02-17 22:30:24',1,'2021-04-29 22:04:33',1),(22,6,'2021-06-10 07:00:00','2021-06-12 06:00:00',1,1,2,700.00,'0000-00-00 00:00:00','0000-00-00 00:00:00',500,0,0,0,1,'2021-02-17 22:30:24',1,'2021-04-29 22:05:31',1),(23,7,'2021-05-10 07:00:00','2021-05-12 06:00:00',1,15,3,400.00,'0000-00-00 00:00:00','0000-00-00 00:00:00',500,0,0,1,1,'2021-04-29 22:13:06',1,'2021-04-29 22:13:06',1),(24,8,'2021-05-20 07:00:00','2021-05-22 06:00:00',1,15,3,400.00,'0000-00-00 00:00:00','0000-00-00 00:00:00',500,0,0,0,1,'2021-04-29 22:16:45',1,'2021-04-29 22:16:45',1),(25,9,'2021-05-24 07:00:00','2021-05-26 06:00:00',1,15,3,400.00,'0000-00-00 00:00:00','0000-00-00 00:00:00',500,0,0,1,1,'2021-04-29 22:39:29',1,'2021-04-29 22:39:29',1),(33,7,'2021-05-20 07:00:00','2021-05-22 06:00:00',1,16,3,400.00,'0000-00-00 00:00:00','0000-00-00 00:00:00',500,0,0,0,1,'2021-03-02 01:48:04',1,'2021-04-30 11:45:44',1),(34,10,'2021-05-09 07:00:00','2021-05-11 06:00:00',1,4,1,600.00,'0000-00-00 00:00:00','0000-00-00 00:00:00',500,0,0,1,1,'2021-04-30 11:47:59',1,'2021-04-30 11:47:59',1),(35,10,'2021-05-09 07:00:00','2021-05-11 06:00:00',1,5,1,600.00,'0000-00-00 00:00:00','0000-00-00 00:00:00',500,0,0,1,1,'2021-04-30 11:47:59',1,'2021-04-30 11:47:59',1),(36,10,'2021-06-09 07:00:00','2021-06-11 06:00:00',1,4,1,600.00,'0000-00-00 00:00:00','0000-00-00 00:00:00',500,0,0,0,1,'2021-02-17 22:44:07',1,'2021-04-30 11:48:20',1),(37,9,'2021-06-24 07:00:00','2021-06-28 06:00:00',1,15,3,400.00,'0000-00-00 00:00:00','0000-00-00 00:00:00',500,0,0,1,1,'2021-03-02 01:48:04',1,'2021-04-30 21:58:13',1),(38,9,'2021-06-06 07:00:00','2021-06-10 06:00:00',1,15,3,400.00,'0000-00-00 00:00:00','0000-00-00 00:00:00',500,0,0,1,1,'2021-03-02 01:48:04',1,'2021-04-30 22:00:36',1),(39,9,'2021-06-02 07:00:00','2021-06-04 06:00:00',1,15,3,400.00,'0000-00-00 00:00:00','0000-00-00 00:00:00',500,0,0,0,1,'2021-03-02 01:48:04',1,'2021-04-30 22:07:52',1),(40,11,'2021-05-04 07:00:00','2021-05-06 06:00:00',1,1,2,700.00,'0000-00-00 00:00:00','0000-00-00 00:00:00',500,0,0,0,1,'2021-04-30 22:15:43',1,'2021-04-30 22:15:43',1),(41,11,'2021-05-04 07:00:00','2021-05-06 06:00:00',1,17,3,400.00,'0000-00-00 00:00:00','0000-00-00 00:00:00',500,0,0,0,1,'2021-04-30 22:15:43',1,'2021-04-30 22:15:43',1),(42,12,'2021-05-24 07:00:00','2021-05-26 06:00:00',1,10,1,600.00,'0000-00-00 00:00:00','0000-00-00 00:00:00',500,0,0,1,1,'2021-04-30 22:24:43',1,'2021-04-30 22:24:43',1),(43,12,'2021-05-10 07:00:00','2021-05-12 06:00:00',1,10,1,600.00,'0000-00-00 00:00:00','0000-00-00 00:00:00',500,0,0,1,1,'2021-02-17 22:46:02',1,'2021-04-30 22:29:03',1),(44,12,'2021-05-02 07:00:00','2021-05-03 06:00:00',1,10,1,600.00,'0000-00-00 00:00:00','0000-00-00 00:00:00',500,0,0,1,1,'2021-02-17 22:46:02',1,'2021-04-30 22:32:52',1),(45,12,'2021-05-02 07:00:00','2021-05-03 06:00:00',1,10,1,600.00,'0000-00-00 00:00:00','0000-00-00 00:00:00',500,0,0,0,1,'2021-02-17 22:46:02',1,'2021-04-30 22:33:21',1),(46,13,'2021-05-18 07:00:00','2021-05-28 06:00:00',1,11,1,600.00,'0000-00-00 00:00:00','0000-00-00 00:00:00',500,0,0,1,1,'2021-04-30 22:36:48',1,'2021-04-30 22:36:48',1),(47,13,'2021-05-05 07:00:00','2021-05-10 06:00:00',1,11,1,600.00,'0000-00-00 00:00:00','0000-00-00 00:00:00',500,0,0,1,1,'2021-02-17 22:46:02',1,'2021-04-30 22:42:23',1),(48,13,'2021-05-20 07:00:00','2021-05-25 06:00:00',1,11,1,600.00,'0000-00-00 00:00:00','0000-00-00 00:00:00',500,0,0,1,1,'2021-02-17 22:46:02',1,'2021-05-01 15:19:16',1),(49,13,'2021-05-10 07:00:00','2021-05-15 06:00:00',1,11,1,600.00,'0000-00-00 00:00:00','0000-00-00 00:00:00',500,0,0,1,1,'2021-02-17 22:46:02',1,'2021-05-01 20:01:26',1),(50,13,'2021-05-30 07:00:00','2021-06-04 06:00:00',1,11,1,600.00,'0000-00-00 00:00:00','0000-00-00 00:00:00',500,0,0,0,1,'2021-02-17 22:46:02',1,'2021-05-01 20:02:09',1);
/*!40000 ALTER TABLE `mcs_booking_room` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mcs_booking_room_facility`
--

DROP TABLE IF EXISTS `mcs_booking_room_facility`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mcs_booking_room_facility` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `booking_id` int(11) NOT NULL,
  `facility_id` int(11) NOT NULL,
  `room_id` int(11) NOT NULL,
  `room_type_id` int(11) NOT NULL,
  `rate` float(20,2) DEFAULT NULL,
  `damaged_status` tinyint(1) NOT NULL,
  `create_date` datetime NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=72 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mcs_booking_room_facility`
--

LOCK TABLES `mcs_booking_room_facility` WRITE;
/*!40000 ALTER TABLE `mcs_booking_room_facility` DISABLE KEYS */;
INSERT INTO `mcs_booking_room_facility` VALUES (1,1,1,1,2,0.00,0,'2021-03-02 00:00:00'),(2,1,2,1,2,0.00,0,'2021-03-02 00:00:00'),(3,2,2,15,3,0.00,0,'2021-03-02 00:00:00'),(4,2,2,16,3,0.00,0,'2021-03-02 00:00:00'),(5,3,2,17,3,0.00,0,'2021-03-02 00:00:00'),(6,3,2,18,3,0.00,0,'2021-03-02 00:00:00'),(7,4,1,2,2,0.00,0,'2021-03-02 00:00:00'),(8,4,2,2,2,0.00,0,'2021-03-02 00:00:00'),(9,4,1,3,2,0.00,0,'2021-03-02 00:00:00'),(10,4,2,3,2,0.00,0,'2021-03-02 00:00:00'),(11,5,1,4,1,0.00,0,'2021-03-02 00:00:00'),(12,5,2,4,1,0.00,0,'2021-03-02 00:00:00'),(13,5,1,5,1,0.00,0,'2021-03-02 00:00:00'),(14,5,2,5,1,0.00,0,'2021-03-02 00:00:00'),(15,5,1,6,1,0.00,0,'2021-03-02 00:00:00'),(16,5,2,6,1,0.00,0,'2021-03-02 00:00:00'),(17,5,1,7,1,0.00,0,'2021-03-02 00:00:00'),(18,5,2,7,1,0.00,0,'2021-03-02 00:00:00'),(19,5,1,8,1,0.00,0,'2021-03-02 00:00:00'),(20,5,2,8,1,0.00,0,'2021-03-02 00:00:00'),(21,5,1,9,1,0.00,0,'2021-03-02 00:00:00'),(22,5,2,9,1,0.00,0,'2021-03-02 00:00:00'),(23,5,1,10,1,0.00,0,'2021-03-02 00:00:00'),(24,5,2,10,1,0.00,0,'2021-03-02 00:00:00'),(25,5,1,11,1,0.00,0,'2021-03-02 00:00:00'),(26,5,2,11,1,0.00,0,'2021-03-02 00:00:00'),(27,5,1,12,1,0.00,0,'2021-03-02 00:00:00'),(28,5,2,12,1,0.00,0,'2021-03-02 00:00:00'),(29,5,1,13,1,0.00,0,'2021-03-02 00:00:00'),(30,5,2,13,1,0.00,0,'2021-03-02 00:00:00'),(31,5,1,14,1,0.00,0,'2021-03-02 00:00:00'),(32,5,2,14,1,0.00,0,'2021-03-02 00:00:00'),(39,6,1,1,2,0.00,0,'2021-04-29 00:00:00'),(40,6,2,1,2,0.00,0,'2021-04-29 00:00:00'),(41,7,2,16,3,NULL,0,'2021-04-30 00:00:00'),(46,10,1,4,1,NULL,0,'2021-04-30 00:00:00'),(47,10,2,4,1,NULL,0,'2021-04-30 00:00:00'),(50,9,2,15,3,NULL,0,'2021-04-30 00:00:00'),(51,11,1,1,2,NULL,0,'2021-04-30 00:00:00'),(52,11,2,1,2,NULL,0,'2021-04-30 00:00:00'),(53,11,2,17,3,NULL,0,'2021-04-30 00:00:00'),(60,12,1,10,1,NULL,0,'2021-04-30 00:00:00'),(61,12,2,10,1,NULL,0,'2021-04-30 00:00:00'),(70,13,1,11,1,NULL,0,'2021-05-01 00:00:00'),(71,13,2,11,1,NULL,0,'2021-05-01 00:00:00');
/*!40000 ALTER TABLE `mcs_booking_room_facility` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mcs_calendar`
--

DROP TABLE IF EXISTS `mcs_calendar`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mcs_calendar` (
  `id` int(11) NOT NULL,
  `title` varchar(55) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `start` datetime NOT NULL,
  `end` datetime DEFAULT NULL,
  `color` varchar(7) NOT NULL,
  `user_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mcs_calendar`
--

LOCK TABLES `mcs_calendar` WRITE;
/*!40000 ALTER TABLE `mcs_calendar` DISABLE KEYS */;
/*!40000 ALTER TABLE `mcs_calendar` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mcs_captcha`
--

DROP TABLE IF EXISTS `mcs_captcha`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mcs_captcha` (
  `captcha_id` bigint(13) unsigned NOT NULL,
  `captcha_time` int(10) unsigned NOT NULL,
  `ip_address` varchar(16) CHARACTER SET latin1 NOT NULL DEFAULT '0',
  `word` varchar(20) CHARACTER SET latin1 NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mcs_captcha`
--

LOCK TABLES `mcs_captcha` WRITE;
/*!40000 ALTER TABLE `mcs_captcha` DISABLE KEYS */;
INSERT INTO `mcs_captcha` VALUES (1,1499423285,'66.249.65.83','AZ1Ou');
/*!40000 ALTER TABLE `mcs_captcha` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mcs_category`
--

DROP TABLE IF EXISTS `mcs_category`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mcs_category` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  `client_id` bigint(20) NOT NULL,
  `create_date` datetime NOT NULL,
  `create_by` int(11) NOT NULL,
  `update_date` datetime NOT NULL,
  `update_by` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mcs_category`
--

LOCK TABLES `mcs_category` WRITE;
/*!40000 ALTER TABLE `mcs_category` DISABLE KEYS */;
INSERT INTO `mcs_category` VALUES (1,'AC ROOM',1,'2021-02-17 22:14:48',1,'2021-03-02 01:42:07',1),(2,'AC COTTAGE',1,'2021-02-17 22:15:10',1,'2021-03-02 01:42:21',1),(3,'NON AC ROOM',1,'2021-03-02 01:41:47',1,'2021-03-02 01:41:47',1);
/*!40000 ALTER TABLE `mcs_category` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mcs_category_facility`
--

DROP TABLE IF EXISTS `mcs_category_facility`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mcs_category_facility` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `cat_id` int(11) NOT NULL,
  `facility_id` int(11) NOT NULL,
  `client_id` int(11) NOT NULL,
  `create_date` datetime NOT NULL,
  `create_by` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mcs_category_facility`
--

LOCK TABLES `mcs_category_facility` WRITE;
/*!40000 ALTER TABLE `mcs_category_facility` DISABLE KEYS */;
INSERT INTO `mcs_category_facility` VALUES (3,3,2,1,'2021-03-02 01:41:47',1),(4,1,1,1,'2021-03-02 01:42:07',1),(5,1,2,1,'2021-03-02 01:42:07',1),(6,2,1,1,'2021-03-02 01:42:21',1),(7,2,2,1,'2021-03-02 01:42:21',1);
/*!40000 ALTER TABLE `mcs_category_facility` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mcs_caution_money`
--

DROP TABLE IF EXISTS `mcs_caution_money`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mcs_caution_money` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `booking_id` int(11) NOT NULL,
  `deposited_amount` float(11,2) NOT NULL,
  `refunded_amount` float(11,2) NOT NULL,
  `refunded_to` varchar(100) NOT NULL,
  `created_by` int(11) NOT NULL,
  `created_on` datetime NOT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `updated_on` datetime DEFAULT NULL,
  `transaction_mode` enum('cash','online') DEFAULT NULL,
  UNIQUE KEY `id` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mcs_caution_money`
--

LOCK TABLES `mcs_caution_money` WRITE;
/*!40000 ALTER TABLE `mcs_caution_money` DISABLE KEYS */;
/*!40000 ALTER TABLE `mcs_caution_money` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mcs_chat`
--

DROP TABLE IF EXISTS `mcs_chat`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mcs_chat` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `forward_id` bigint(11) NOT NULL COMMENT 'task_movement_id',
  `sender` bigint(11) NOT NULL COMMENT 'user_id',
  `message` text NOT NULL,
  `date_time` datetime NOT NULL,
  UNIQUE KEY `id` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=72 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mcs_chat`
--

LOCK TABLES `mcs_chat` WRITE;
/*!40000 ALTER TABLE `mcs_chat` DISABLE KEYS */;
INSERT INTO `mcs_chat` VALUES (1,1,1,'<p>Get it done asap.</p>','2018-06-07 08:50:12'),(2,2,1,'<p>Kindly look</p>','2018-06-09 07:49:52'),(3,4,1,'<p>Please take a look</p>','2018-06-26 09:03:26'),(4,6,1,'<p>Hello</p>','2018-06-27 09:17:32'),(5,2,5,'<p>Abonded</p>','2018-06-27 09:30:55'),(6,7,5,'<p>no</p>','2018-06-27 09:32:50'),(7,14,1,'<p>Test</p>','2018-06-29 09:04:48'),(8,15,1,'<p>test</p>','2018-06-29 09:09:37'),(9,17,1,'<p>test</p>','2018-06-29 09:12:38'),(10,16,1,'<p>test</p>','2018-06-29 09:13:24'),(11,18,8,'<p>test</p>','2018-07-04 03:03:46'),(12,19,9,'<p>Please have a look and do the needful</p>','2018-07-04 04:16:59'),(13,20,10,'<p>Done</p>','2018-07-04 04:22:39'),(14,20,9,'<p>Close it down</p>','2018-07-04 04:23:38'),(15,21,9,'<p>Forwarded</p>','2018-07-04 05:52:14'),(16,23,10,'<p>Forwarding part1</p>','2018-07-04 06:00:46'),(17,22,10,'<p>Forwarding part2</p>','2018-07-04 06:01:19'),(18,23,9,'<p>Rejected</p>','2018-07-04 06:25:28'),(19,10,1,'<p>Test</p>','2018-07-04 06:36:42'),(20,8,1,'<p>keep it pending</p>','2018-07-04 07:28:32'),(21,12,1,'<p>reject this one</p>','2018-07-04 07:30:40'),(22,25,9,'<p>For Signature</p>','2018-07-04 07:47:18'),(23,24,9,'<p>Forwarded</p>','2018-07-04 07:47:51'),(24,28,9,'<p>Subtask 1</p>','2018-07-05 03:29:22'),(25,30,9,'<p>Subtask 2/1</p>','2018-07-05 03:30:12'),(26,29,9,'<p>Subtask 1/1</p>','2018-07-05 03:30:40'),(27,27,9,'<p>Subtask 1</p>','2018-07-05 03:32:14'),(28,26,9,'<p>Main task</p>','2018-07-05 03:34:15'),(29,28,10,'<p>Not my work</p>','2018-07-05 03:40:08'),(30,31,12,'<p>subtask 1</p>','2018-07-05 03:45:45'),(31,32,12,'<p>Subtask 2</p>','2018-07-05 03:46:22'),(32,33,12,'<p>Subtask 3</p>','2018-07-05 03:47:11'),(33,34,12,'<p>Subtask 4</p>','2018-07-05 03:56:18'),(34,35,12,'<p>Subtask 5</p>','2018-07-05 03:59:56'),(35,41,8,'<p>fwd</p>','2018-07-05 05:53:53'),(36,42,10,'<p>fwd</p>','2018-07-05 06:01:04'),(37,43,10,'<p>fwd</p>','2018-07-05 06:01:23'),(38,42,1,'<p>Get Lost</p>','2018-07-05 06:01:38'),(39,44,10,'<p>fwd</p>','2018-07-05 06:15:57'),(40,44,10,'<p>fwd</p>','2018-07-05 06:29:22'),(41,45,10,'<p>fwd</p>','2018-07-05 06:29:48'),(42,46,1,'<p>fwd</p>','2018-07-05 06:30:47'),(43,47,10,'<p>f</p>','2018-07-05 06:31:14'),(44,50,10,'<p>fwd</p>','2018-07-05 07:23:20'),(45,57,1,'<p>test</p>','2018-09-17 05:14:58'),(46,58,1,'<p>TEST</p>','2018-09-17 05:25:30'),(47,59,6,'<p>sent back</p>','2018-09-17 05:36:32'),(48,65,1,'<p>test</p>','2018-09-27 02:53:18'),(49,68,1,'<p>test</p>','2018-09-27 02:55:18'),(50,67,1,'<p>test</p>','2018-09-27 03:19:21'),(51,69,6,'<p>tst</p>','2018-09-27 03:22:20'),(52,70,12,'<p>test</p>','2018-09-27 03:23:34'),(53,72,1,'<p>test</p>','2018-11-08 11:46:13'),(54,73,1,'<p>test</p>','2018-11-08 11:48:29'),(55,74,1,'<p>Please accept</p>','2018-11-08 11:55:05'),(56,80,1,'<p>sadad</p>','2018-11-10 17:34:48'),(57,79,15,'<p>sd</p>','2018-11-10 17:36:07'),(58,82,1,'<p>sdfsdfsdfsdf</p>','2018-11-27 11:16:31'),(59,83,1,'<p>test</p>','2019-01-26 21:06:23'),(60,84,1,'<p>test</p>','2019-01-26 21:14:16'),(61,85,1,'<p xss=removed>sdsdssfsdf</p>','2019-01-26 21:22:51'),(62,86,1,'<p xss=removed>uyygugy</p>','2019-01-26 21:26:01'),(63,87,1,'<p>jghjgjh</p>','2019-01-27 19:38:38'),(64,118,1,'<p>test</p>','2019-01-28 02:01:20'),(65,121,1,'<p>sadsad</p>','2019-01-28 02:02:54'),(66,123,1,'<p>kk</p>','2019-01-28 02:11:04'),(67,124,1,'<p>sdfdsfsadfsafd</p>','2019-01-28 16:51:56'),(68,125,1,'<p>dffasdfasdf</p>','2019-01-28 16:54:19'),(69,129,1,'<p>sdafasfsadfsadf</p>','2019-01-28 16:58:03'),(70,130,1,'<p>fgss</p>','2019-02-08 11:50:00'),(71,131,1,'<p>test</p>','2019-02-26 11:48:55');
/*!40000 ALTER TABLE `mcs_chat` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mcs_checkin_details`
--

DROP TABLE IF EXISTS `mcs_checkin_details`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mcs_checkin_details` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `htoel_id` int(11) NOT NULL,
  `booking_id` int(11) NOT NULL,
  `checkin_date` datetime NOT NULL,
  `name` varchar(50) NOT NULL,
  `age` int(11) NOT NULL,
  `contact` bigint(10) NOT NULL,
  `id_type` varchar(50) NOT NULL,
  `id_no` varchar(50) NOT NULL,
  `create_date` datetime NOT NULL,
  `create_by` int(11) NOT NULL,
  `image` varchar(200) NOT NULL,
  `documentimage` varchar(200) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mcs_checkin_details`
--

LOCK TABLES `mcs_checkin_details` WRITE;
/*!40000 ALTER TABLE `mcs_checkin_details` DISABLE KEYS */;
/*!40000 ALTER TABLE `mcs_checkin_details` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mcs_city`
--

DROP TABLE IF EXISTS `mcs_city`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mcs_city` (
  `DistCode` int(11) NOT NULL AUTO_INCREMENT,
  `StCode` int(11) DEFAULT NULL,
  `DistrictName` varchar(200) DEFAULT NULL,
  PRIMARY KEY (`DistCode`),
  KEY `StCode` (`StCode`)
) ENGINE=MyISAM AUTO_INCREMENT=659 DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mcs_city`
--

LOCK TABLES `mcs_city` WRITE;
/*!40000 ALTER TABLE `mcs_city` DISABLE KEYS */;
INSERT INTO `mcs_city` VALUES (1,1,'North and Middle Andaman'),(2,1,'South Andaman'),(3,1,'Nicobar'),(4,2,'Anantapur'),(5,2,'Chittoor'),(6,2,'East Godavari'),(7,2,'Guntur'),(8,2,'Krishna'),(9,2,'Kurnool'),(10,2,'Prakasam'),(11,2,'Srikakulam'),(12,2,'Sri Potti Sri Ramulu Nellore'),(13,2,'Vishakhapatnam'),(14,2,'Vizianagaram'),(15,2,'West Godavari'),(16,2,'Cudappah'),(17,3,'Anjaw'),(18,3,'Changlang'),(19,3,'East Siang'),(20,3,'East Kameng'),(21,3,'Kurung Kumey'),(22,3,'Lohit'),(23,3,'Lower Dibang Valley'),(24,3,'Lower Subansiri'),(25,3,'Papum Pare'),(26,3,'Tawang'),(27,3,'Tirap'),(28,3,'Dibang Valley'),(29,3,'Upper Siang'),(30,3,'Upper Subansiri'),(31,3,'West Kameng'),(32,3,'West Siang'),(33,4,'Baksa'),(34,4,'Barpeta'),(35,4,'Bongaigao'),(36,4,'Cachar'),(37,4,'Chirang'),(38,4,'Darrang'),(39,4,'Dhemaji'),(40,4,'Dima Hasao'),(41,4,'Dhubri'),(42,4,'Dibrugarh'),(43,4,'Goalpara'),(44,4,'Golaghat'),(45,4,'Hailakandi'),(46,4,'Jorhat'),(47,4,'Kamrup'),(48,4,'Kamrup Metropolita'),(49,4,'Karbi Anglong'),(50,4,'Karimganj'),(51,4,'Kokrajhar'),(52,4,'Lakhimpur'),(53,4,'Morigao'),(54,4,'Nagao'),(55,4,'Nalbari'),(56,4,'Sivasagar'),(57,4,'Sonitpur'),(58,4,'Tinsukia'),(59,4,'Udalguri'),(60,5,'Araria'),(61,5,'Arwal'),(62,5,'Aurangabad'),(63,5,'Banka'),(64,5,'Begusarai'),(65,5,'Bhagalpur'),(66,5,'Bhojpur'),(67,5,'Buxar'),(68,5,'Darbhanga'),(69,5,'East Champara'),(70,5,'Gaya'),(71,5,'Gopalganj'),(72,5,'Jamui'),(73,5,'Jehanabad'),(74,5,'Kaimur'),(75,5,'Katihar'),(76,5,'Khagaria'),(77,5,'Kishanganj'),(78,5,'Lakhisarai'),(79,5,'Madhepura'),(80,5,'Madhubani'),(81,5,'Munger'),(82,5,'Muzaffarpur'),(83,5,'Nalanda'),(84,5,'Nawada'),(85,5,'Patna'),(86,5,'Purnia'),(87,5,'Rohtas'),(88,5,'Saharsa'),(89,5,'Samastipur'),(90,5,'Sara'),(91,5,'Sheikhpura'),(92,5,'Sheohar'),(93,5,'Sitamarhi'),(94,5,'Siwa'),(95,5,'Supaul'),(96,5,'Vaishali'),(97,5,'West Champara'),(98,6,'Chandigarh'),(99,7,'Bastar'),(100,7,'Bijapur'),(101,7,'Bilaspur'),(102,7,'Dantewada'),(103,7,'Dhamtari'),(104,7,'Durg'),(105,7,'Jashpur'),(106,7,'Janjgir-Champa'),(107,7,'Korba'),(108,7,'Koriya'),(109,7,'Kanker'),(110,7,'Kabirdham (formerly Kawardha);'),(111,7,'Mahasamund'),(112,7,'Narayanpur'),(113,7,'Raigarh'),(114,7,'Rajnandgao'),(115,7,'Raipur'),(116,7,'Surajpur'),(117,8,'Dadra and Nagar Haveli'),(118,9,'Dama'),(119,9,'Diu'),(120,10,'Central Delhi'),(121,10,'East Delhi'),(122,10,'New Delhi'),(123,10,'North Delhi'),(124,10,'North East Delhi'),(125,10,'North West Delhi'),(126,10,'South Delhi'),(127,10,'South West Delhi'),(128,10,'West Delhi'),(129,11,'North Goa'),(130,11,'South Goa'),(131,12,'Ahmedabad'),(132,12,'Amreli'),(133,12,'Anand'),(134,12,'Aravalli'),(135,12,'Banaskantha'),(136,12,'Bharuch'),(137,12,'Bhavnagar'),(138,12,'Dahod'),(139,12,'Dang'),(140,12,'Gandhinagar'),(141,12,'Jamnagar'),(142,12,'Junagadh'),(143,12,'Kutch'),(144,12,'Kheda'),(145,12,'Mehsana'),(146,12,'Narmada'),(147,12,'Navsari'),(148,12,'Pata'),(149,12,'Panchmahal'),(150,12,'Porbandar'),(151,12,'Rajkot'),(152,12,'Sabarkantha'),(153,12,'Surendranagar'),(154,12,'Surat'),(155,12,'Tapi'),(156,12,'Vadodara'),(157,12,'Valsad'),(158,13,'Ambala'),(159,13,'Bhiwani'),(160,13,'Faridabad'),(161,13,'Fatehabad'),(162,13,'Gurgao'),(163,13,'Hissar'),(164,13,'Jhajjar'),(165,13,'Jind'),(166,13,'Karnal'),(167,13,'Kaithal'),(168,13,'Kurukshetra'),(169,13,'Mahendragarh'),(170,13,'Mewat'),(171,13,'Palwal'),(172,13,'Panchkula'),(173,13,'Panipat'),(174,13,'Rewari'),(175,13,'Rohtak'),(176,13,'Sirsa'),(177,13,'Sonipat'),(178,13,'Yamuna Nagar'),(179,14,'Bilaspur'),(180,14,'Chamba'),(181,14,'Hamirpur'),(182,14,'Kangra'),(183,14,'Kinnaur'),(184,14,'Kullu'),(185,14,'Lahaul and Spiti'),(186,14,'Mandi'),(187,14,'Shimla'),(188,14,'Sirmaur'),(189,14,'Sola'),(190,14,'Una'),(191,15,'Anantnag'),(192,15,'Badgam'),(193,15,'Bandipora'),(194,15,'Baramulla'),(195,15,'Doda'),(196,15,'Ganderbal'),(197,15,'Jammu'),(198,15,'Kargil'),(199,15,'Kathua'),(200,15,'Kishtwar'),(202,15,'Kupwara'),(203,15,'Kulgam'),(204,15,'Leh'),(205,15,'Poonch'),(206,15,'Pulwama'),(207,15,'Rajouri'),(208,15,'Ramba'),(209,15,'Reasi'),(210,15,'Samba'),(211,15,'Shopia'),(212,15,'Srinagar'),(213,15,'Udhampur'),(214,16,'Bokaro'),(215,16,'Chatra'),(216,16,'Deoghar'),(217,16,'Dhanbad'),(218,16,'Dumka'),(219,16,'East Singhbhum'),(220,16,'Garhwa'),(221,16,'Giridih'),(222,16,'Godda'),(223,16,'Gumla'),(224,16,'Hazaribag'),(225,16,'Jamtara'),(226,16,'Khunti'),(227,16,'Koderma'),(228,16,'Latehar'),(229,16,'Lohardaga'),(230,16,'Pakur'),(231,16,'Palamu'),(232,16,'Ramgarh'),(233,16,'Ranchi'),(234,16,'Sahibganj'),(235,16,'Seraikela Kharsawa'),(236,16,'Simdega'),(237,16,'West Singhbhum'),(238,17,'Bagalkot'),(239,17,'Bangalore Rural'),(240,17,'Bangalore Urba'),(241,17,'Belgaum'),(242,17,'Bellary'),(243,17,'Bidar'),(244,17,'Bijapur'),(245,17,'Chamarajnagar'),(246,17,'Chikkamagaluru'),(247,17,'Chikkaballapur'),(248,17,'Chitradurga'),(249,17,'Davanagere'),(250,17,'Dharwad'),(251,17,'Dakshina Kannada'),(252,17,'Gadag'),(253,17,'Gulbarga'),(254,17,'Hassa'),(255,17,'Haveri'),(256,17,'Kodagu'),(257,17,'Kolar'),(258,17,'Koppal'),(259,17,'Mandya'),(260,17,'Mysore'),(261,17,'Raichur'),(262,17,'Shimoga'),(263,17,'Tumkur'),(264,17,'Udupi'),(265,17,'Uttara Kannada'),(266,17,'Ramanagara'),(267,17,'Yadgir'),(268,18,'Alappuzha'),(269,18,'Ernakulam'),(270,18,'Idukki'),(271,18,'Kannur'),(272,18,'Kasaragod'),(273,18,'Kollam'),(274,18,'Kottayam'),(275,18,'Kozhikode'),(276,18,'Malappuram'),(277,18,'Palakkad'),(278,18,'Pathanamthitta'),(279,18,'Thrissur'),(280,18,'Thiruvananthapuram'),(281,18,'Wayanad'),(282,19,'Lakshadweep'),(283,20,'Agar'),(284,20,'Alirajpur'),(285,20,'Anuppur'),(286,20,'Ashok Nagar'),(287,20,'Balaghat'),(288,20,'Barwani'),(289,20,'Betul'),(290,20,'Bhind'),(291,20,'Bhopal'),(292,20,'Burhanpur'),(293,20,'Chhatarpur'),(294,20,'Chhindwara'),(295,20,'Damoh'),(296,20,'Datia'),(297,20,'Dewas'),(298,20,'Dhar'),(299,20,'Dindori'),(300,20,'Guna'),(301,20,'Gwalior'),(302,20,'Harda'),(303,20,'Hoshangabad'),(304,20,'Indore'),(305,20,'Jabalpur'),(306,20,'Jhabua'),(307,20,'Katni'),(308,20,'Khandwa (East Nimar)'),(309,20,'Khargone (West Nimar);'),(310,20,'Mandla'),(311,20,'Mandsaur'),(312,20,'Morena'),(313,20,'Narsinghpur'),(314,20,'Neemuch'),(315,20,'Panna'),(316,20,'Raise'),(317,20,'Rajgarh'),(318,20,'Ratlam'),(319,20,'Rewa'),(320,20,'Sagar'),(321,20,'Satna'),(322,20,'Sehore'),(323,20,'Seoni'),(324,20,'Shahdol'),(325,20,'Shajapur'),(326,20,'Sheopur'),(327,20,'Shivpuri'),(328,20,'Sidhi'),(329,20,'Singrauli'),(330,20,'Tikamgarh'),(331,20,'Ujjai'),(332,20,'Umaria'),(333,20,'Vidisha'),(334,21,'Ahmednagar'),(335,21,'Akola'),(336,21,'Amravati'),(337,21,'Aurangabad'),(338,21,'Beed'),(339,21,'Bhandara'),(340,21,'Buldhana'),(341,21,'Chandrapur'),(342,21,'Dhule'),(343,21,'Gadchiroli'),(344,21,'Gondia'),(345,21,'Hingoli'),(346,21,'Jalgao'),(347,21,'Jalna'),(348,21,'Kolhapur'),(349,21,'Latur'),(350,21,'Mumbai City'),(351,21,'Mumbai suburba'),(352,21,'Nanded'),(353,21,'Nandurbar'),(354,21,'Nagpur'),(355,21,'Nashik'),(356,21,'Osmanabad'),(357,21,'Parbhani'),(358,21,'Pune'),(359,21,'Raigad'),(360,21,'Ratnagiri'),(361,21,'Sangli'),(362,21,'Satara'),(363,21,'Sindhudurg'),(364,21,'Solapur'),(365,21,'Thane'),(366,21,'Wardha'),(367,21,'Washim'),(368,21,'Yavatmal'),(369,22,'Bishnupur'),(370,22,'Churachandpur'),(371,22,'Chandel'),(372,22,'Imphal East'),(373,22,'Senapati'),(374,22,'Tamenglong'),(375,22,'Thoubal'),(376,22,'Ukhrul'),(377,22,'Imphal West'),(378,23,'East Garo Hills'),(379,23,'East Khasi Hills'),(380,23,'Jaintia Hills'),(381,23,'Ri Bhoi'),(382,23,'South Garo Hills'),(383,23,'West Garo Hills'),(384,23,'West Khasi Hills'),(385,24,'Aizawl'),(386,24,'Champhai'),(387,24,'Kolasib'),(388,24,'Lawngtlai'),(389,24,'Lunglei'),(390,24,'Mamit'),(391,24,'Saiha'),(392,24,'Serchhip'),(393,25,'Dimapur'),(394,25,'Kiphire'),(395,25,'Kohima'),(396,25,'Longleng'),(397,25,'Mokokchung'),(398,25,'Mo'),(399,25,'Pere'),(400,25,'Phek'),(401,25,'Tuensang'),(402,25,'Wokha'),(403,25,'Zunheboto'),(404,26,'Angul'),(405,26,'Boudh (Bauda);'),(406,26,'Bhadrak'),(407,26,'Balangir'),(408,26,'Bargarh (Baragarh);'),(409,26,'Balasore'),(410,26,'Cuttack'),(411,26,'Debagarh (Deogarh);'),(412,26,'Dhenkanal'),(413,26,'Ganjam'),(414,26,'Gajapati'),(415,26,'Jharsuguda'),(416,26,'Jajpur'),(417,26,'Jagatsinghpur'),(418,26,'Khordha'),(419,26,'Kendujhar (Keonjhar);'),(420,26,'Kalahandi'),(421,26,'Kandhamal'),(422,26,'Koraput'),(423,26,'Kendrapara'),(424,26,'Malkangiri'),(425,26,'Mayurbhanj'),(426,26,'Nabarangpur'),(427,26,'Nuapada'),(428,26,'Nayagarh'),(429,26,'Puri'),(430,26,'Rayagada'),(431,26,'Sambalpur'),(432,26,'Subarnapur (Sonepur);'),(433,26,'Sundergarh'),(434,27,'Karaikal'),(435,27,'Mahe'),(436,27,'Pondicherry'),(437,27,'Yanam'),(438,28,'Amritsar'),(439,28,'Barnala'),(440,28,'Bathinda'),(441,28,'Firozpur'),(442,28,'Faridkot'),(443,28,'Fatehgarh Sahib'),(444,28,'Fazilka'),(445,28,'Gurdaspur'),(446,28,'Hoshiarpur'),(447,28,'Jalandhar'),(448,28,'Kapurthala'),(449,28,'Ludhiana'),(450,28,'Mansa'),(451,28,'Moga'),(452,28,'Sri Muktsar Sahib'),(453,28,'Pathankot'),(454,28,'Patiala'),(455,28,'Rupnagar'),(456,28,'Ajitgarh (Mohali);'),(457,28,'Sangrur'),(458,28,'Shahid Bhagat Singh Nagar'),(459,28,'Tarn Tara'),(460,29,'Ajmer'),(461,29,'Alwar'),(462,29,'Bikaner'),(463,29,'Barmer'),(464,29,'Banswara'),(465,29,'Bharatpur'),(466,29,'Bara'),(467,29,'Bundi'),(468,29,'Bhilwara'),(469,29,'Churu'),(470,29,'Chittorgarh'),(471,29,'Dausa'),(472,29,'Dholpur'),(473,29,'Dungapur'),(474,29,'Ganganagar'),(475,29,'Hanumangarh'),(476,29,'Jhunjhunu'),(477,29,'Jalore'),(478,29,'Jodhpur'),(479,29,'Jaipur'),(480,29,'Jaisalmer'),(481,29,'Jhalawar'),(482,29,'Karauli'),(483,29,'Kota'),(484,29,'Nagaur'),(485,29,'Pali'),(486,29,'Pratapgarh'),(487,29,'Rajsamand'),(488,29,'Sikar'),(489,29,'Sawai Madhopur'),(490,29,'Sirohi'),(491,29,'Tonk'),(492,29,'Udaipur'),(493,30,'East Sikkim'),(494,30,'North Sikkim'),(495,30,'South Sikkim'),(496,30,'West Sikkim'),(497,31,'Ariyalur'),(498,31,'Chennai'),(499,31,'Coimbatore'),(500,31,'Cuddalore'),(501,31,'Dharmapuri'),(502,31,'Dindigul'),(503,31,'Erode'),(504,31,'Kanchipuram'),(505,31,'Kanyakumari'),(506,31,'Karur'),(507,31,'Krishnagiri'),(508,31,'Madurai'),(509,31,'Nagapattinam'),(510,31,'Nilgiris'),(511,31,'Namakkal'),(512,31,'Perambalur'),(513,31,'Pudukkottai'),(514,31,'Ramanathapuram'),(515,31,'Salem'),(516,31,'Sivaganga'),(517,31,'Tirupur'),(518,31,'Tiruchirappalli'),(519,31,'Theni'),(520,31,'Tirunelveli'),(521,31,'Thanjavur'),(522,31,'Thoothukudi'),(523,31,'Tiruvallur'),(524,31,'Tiruvarur'),(525,31,'Tiruvannamalai'),(526,31,'Vellore'),(527,31,'Viluppuram'),(528,31,'Virudhunagar'),(529,32,'Adilabad'),(530,32,'Hyderabad'),(531,32,'Karimnagar'),(532,32,'Khammam'),(533,32,'Mahbubnagar'),(534,32,'Medak'),(535,32,'Nalgonda'),(536,32,'Nizamabad'),(537,32,'Ranga Reddy'),(538,32,'Warangal'),(539,33,'Dhalai'),(540,33,'North Tripura'),(541,33,'South Tripura'),(542,33,'Khowai'),(543,33,'West Tripura'),(544,35,'Agra'),(545,35,'Aligarh'),(546,35,'Allahabad'),(547,35,'Ambedkar Nagar'),(548,35,'Auraiya'),(549,35,'Azamgarh'),(550,35,'Bagpat'),(551,35,'Bahraich'),(552,35,'Ballia'),(553,35,'Balrampur'),(554,35,'Banda'),(555,35,'Barabanki'),(556,35,'Bareilly'),(557,35,'Basti'),(558,35,'Bijnor'),(559,35,'Budau'),(560,35,'Bulandshahr'),(561,35,'Chandauli'),(562,35,'Amethi (Chhatrapati Shahuji Maharaj Nagar)'),(563,35,'Chitrakoot'),(564,35,'Deoria'),(565,35,'Etah'),(566,35,'Etawah'),(567,35,'Faizabad'),(568,35,'Farrukhabad'),(569,35,'Fatehpur'),(570,35,'Firozabad'),(571,35,'Gautam Buddh Nagar'),(572,35,'Ghaziabad'),(573,35,'Ghazipur'),(574,35,'Gonda'),(575,35,'Gorakhpur'),(576,35,'Hamirpur'),(577,35,'Hardoi'),(578,35,'Hathras (Mahamaya Nagar);'),(579,35,'Jalau'),(580,35,'Jaunpur'),(581,35,'Jhansi'),(582,35,'Jyotiba Phule Nagar'),(583,35,'Kannauj'),(584,35,'Kanpur Dehat (Ramabai Nagar);'),(585,35,'Kanpur Nagar'),(586,35,'Kanshi Ram Nagar'),(587,35,'Kaushambi'),(588,35,'Kushinagar'),(589,35,'Lakhimpur Kheri'),(590,35,'Lalitpur'),(591,35,'Lucknow'),(592,35,'Maharajganj'),(593,35,'Mahoba'),(594,35,'Mainpuri'),(595,35,'Mathura'),(596,35,'Mau'),(597,35,'Meerut'),(598,35,'Mirzapur'),(599,35,'Moradabad'),(600,35,'Muzaffarnagar'),(601,35,'Panchsheel Nagar (Hapur);'),(602,35,'Pilibhit'),(603,35,'Pratapgarh'),(604,35,'Raebareli'),(605,35,'Rampur'),(606,35,'Saharanpur'),(607,35,'Sambhal(Bheem Nagar);'),(608,35,'Sant Kabir Nagar'),(609,35,'Sant Ravidas Nagar'),(610,35,'Shahjahanpur'),(611,35,'Shamli'),(612,35,'Shravasti'),(613,35,'Siddharthnagar'),(614,35,'Sitapur'),(615,35,'Sonbhadra'),(616,35,'Sultanpur'),(617,35,'Unnao'),(618,35,'Varanasi'),(619,34,'Almora'),(620,34,'Bageshwar'),(621,34,'Chamoli'),(622,34,'Champawat'),(623,34,'Dehradu'),(624,34,'Haridwar'),(625,34,'Nainital'),(626,34,'Pauri Garhwal'),(627,34,'Pithoragarh'),(628,34,'Rudraprayag'),(629,34,'Tehri Garhwal'),(630,34,'Udham Singh Nagar'),(631,34,'Uttarkashi'),(632,36,'Bankura'),(633,36,'Bardhama'),(634,36,'Birbhum'),(635,36,'Cooch Behar'),(636,36,'Dakshin Dinajpur'),(637,36,'Darjeeling'),(638,36,'Hooghly'),(639,36,'Howrah'),(640,36,'Jalpaiguri'),(641,36,'Kolkata'),(642,36,'Maldah'),(643,36,'Murshidabad'),(644,36,'Nadia'),(645,36,'North 24 Parganas'),(646,36,'Paschim Medinipur'),(647,36,'Purba Medinipur'),(648,36,'Purulia'),(649,36,'South 24 Parganas'),(650,36,'Uttar Dinajpur'),(651,36,'Jaldapara'),(652,36,'Dooars'),(653,36,'Siliguri'),(654,36,'Digha'),(655,36,'Sundarbans'),(656,36,'Raichak'),(657,36,'Kurseong'),(658,36,'Durgapur');
/*!40000 ALTER TABLE `mcs_city` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mcs_client`
--

DROP TABLE IF EXISTS `mcs_client`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mcs_client` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `client_name` varchar(50) NOT NULL,
  `gender` enum('Male','Female') NOT NULL,
  `email` varchar(50) NOT NULL,
  `contact` bigint(10) NOT NULL,
  `address` varchar(225) NOT NULL,
  `url` varchar(100) NOT NULL,
  `create_date` datetime NOT NULL,
  `status` enum('Active','Deactive') NOT NULL,
  `razorpay_dataKey` varchar(200) NOT NULL,
  `paytm_Mkey` varchar(200) NOT NULL,
  `paytm_MID` varchar(200) NOT NULL,
  `paytm_Website` varchar(200) NOT NULL,
  `razorpay_secret_key` varchar(200) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mcs_client`
--

LOCK TABLES `mcs_client` WRITE;
/*!40000 ALTER TABLE `mcs_client` DISABLE KEYS */;
INSERT INTO `mcs_client` VALUES (1,'kamarhati Municipality','','kamarhati_municipality@rediffmail.com',3325443900,'1, M.M. Feeder Road, P.O. Belgharia\n24-Parganas (North). Kolkata-700056, West-Bengal, India','http://localhost/HolidayHome/hotels_list','2020-02-06 07:26:39','Active','rzp_test_LslSff1SYhm6qV','799#NQae!Vmkp2@H','VSefvd83514581465226','WEBSTAGING','9qCWVeX6FJfXTGKLeB9oyg6K');
/*!40000 ALTER TABLE `mcs_client` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mcs_client_offer_condition`
--

DROP TABLE IF EXISTS `mcs_client_offer_condition`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mcs_client_offer_condition` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `discount_from` datetime NOT NULL,
  `discount_to` datetime NOT NULL,
  `description` varchar(100) NOT NULL,
  `add_discount` enum('add','discount') NOT NULL,
  `rate_in_amount` float(20,2) DEFAULT NULL,
  `rate_in_percentage` float(20,2) DEFAULT NULL,
  `client_id` int(11) NOT NULL,
  `status` enum('Active','Inactive') NOT NULL,
  `create_date` datetime NOT NULL,
  `create_by` int(11) NOT NULL,
  `update_date` datetime NOT NULL,
  `update_by` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 ROW_FORMAT=COMPACT;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mcs_client_offer_condition`
--

LOCK TABLES `mcs_client_offer_condition` WRITE;
/*!40000 ALTER TABLE `mcs_client_offer_condition` DISABLE KEYS */;
/*!40000 ALTER TABLE `mcs_client_offer_condition` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mcs_client_offer_condition_room_type`
--

DROP TABLE IF EXISTS `mcs_client_offer_condition_room_type`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mcs_client_offer_condition_room_type` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `offer_id` int(11) NOT NULL,
  `hotel_id` int(11) NOT NULL,
  `room_type` int(11) NOT NULL,
  `client_id` int(11) NOT NULL,
  `create_date` datetime NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 ROW_FORMAT=COMPACT;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mcs_client_offer_condition_room_type`
--

LOCK TABLES `mcs_client_offer_condition_room_type` WRITE;
/*!40000 ALTER TABLE `mcs_client_offer_condition_room_type` DISABLE KEYS */;
/*!40000 ALTER TABLE `mcs_client_offer_condition_room_type` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mcs_contacts`
--

DROP TABLE IF EXISTS `mcs_contacts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mcs_contacts` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `addressName` varchar(50) NOT NULL,
  `addressLine1` varchar(200) NOT NULL,
  `addressLine2` varchar(200) NOT NULL,
  `pinCode` varchar(10) NOT NULL,
  `city` varchar(30) NOT NULL,
  `state` varchar(30) NOT NULL,
  `contact` varchar(15) NOT NULL,
  `email` varchar(50) NOT NULL,
  UNIQUE KEY `id` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mcs_contacts`
--

LOCK TABLES `mcs_contacts` WRITE;
/*!40000 ALTER TABLE `mcs_contacts` DISABLE KEYS */;
INSERT INTO `mcs_contacts` VALUES (1,'ENFRCBL','34 A& B, SASHI BHUSAN DEY STREET','','700012','KOLKATA','WEST BENGAL','9874271136','enfrcbl.sswf@gmail.com');
/*!40000 ALTER TABLE `mcs_contacts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mcs_coupon`
--

DROP TABLE IF EXISTS `mcs_coupon`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mcs_coupon` (
  `couponId` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `couponCode` varchar(15) NOT NULL,
  `effectiveDate` datetime NOT NULL,
  `expiryDate` datetime NOT NULL,
  `discountType` enum('percentage','flat') NOT NULL,
  `discountValue` float(20,2) NOT NULL,
  `maximumDiscount` float(20,2) NOT NULL,
  `minimumBillingAmount` float(20,2) NOT NULL,
  `visibleToUser` int(1) NOT NULL,
  `allowedPerUser` int(11) NOT NULL,
  `forNewUser` int(1) NOT NULL,
  `repetition_day` int(11) NOT NULL,
  `createdBy` int(11) NOT NULL,
  `createdOn` datetime NOT NULL,
  `updatedBy` int(11) NOT NULL,
  `updatedOn` datetime NOT NULL,
  `description` text NOT NULL,
  `client_id` int(11) NOT NULL,
  UNIQUE KEY `couponId` (`couponId`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mcs_coupon`
--

LOCK TABLES `mcs_coupon` WRITE;
/*!40000 ALTER TABLE `mcs_coupon` DISABLE KEYS */;
/*!40000 ALTER TABLE `mcs_coupon` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mcs_date_format`
--

DROP TABLE IF EXISTS `mcs_date_format`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mcs_date_format` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `js` varchar(20) NOT NULL,
  `php` varchar(20) NOT NULL,
  `sql` varchar(20) DEFAULT NULL,
  UNIQUE KEY `id` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mcs_date_format`
--

LOCK TABLES `mcs_date_format` WRITE;
/*!40000 ALTER TABLE `mcs_date_format` DISABLE KEYS */;
INSERT INTO `mcs_date_format` VALUES (1,'mm-dd-yyyy','m-d-Y','%m-%d-%Y'),(2,'mm/dd/yyyy','m/d/Y','%m/%d/%Y'),(3,'mm.dd.yyyy','m.d.Y','%m.%d.%Y'),(4,'dd-mm-yyyy','d-m-Y','%d-%m-%Y'),(5,'D, d M, yyyy','D, d M, Y','%a, %d %b, %Y'),(6,'dd.mm.yyyy','d.m.Y','%d.%m.%Y');
/*!40000 ALTER TABLE `mcs_date_format` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mcs_departments`
--

DROP TABLE IF EXISTS `mcs_departments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mcs_departments` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(30) NOT NULL,
  UNIQUE KEY `id` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=40 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mcs_departments`
--

LOCK TABLES `mcs_departments` WRITE;
/*!40000 ALTER TABLE `mcs_departments` DISABLE KEYS */;
INSERT INTO `mcs_departments` VALUES (1,'Chairman'),(2,'Vice-Chairman'),(3,'EO'),(4,'OSD'),(5,'CA'),(6,'AFC'),(7,'ACCOUNTS (Gnl)'),(8,'ACCOUNTS (Pension Scheme)'),(9,'Estd'),(10,'IT'),(11,'PH'),(12,'W.W'),(13,'STORE'),(14,'RECEIVING'),(15,'LICENCE'),(16,'TC'),(17,'Assessment'),(18,'Water Charge'),(19,'Record'),(20,'Hall'),(21,'Vehicles'),(22,'PWD'),(23,'PW(B)'),(24,'Legal cell'),(25,'NUHM'),(26,'NULM'),(27,'MYO'),(28,'WAGES'),(29,'FRONT OFFICE'),(30,'FO'),(31,'OS'),(32,'BIMAL SAHA (CIC)'),(33,'NABIN GHOSAL (CIC)'),(34,'SAMIRAN DAS (CIC)'),(35,'BISWAJIT SAHA (CIC)'),(36,'KALAMUDDIN ANSARI (CIC)'),(37,'DESPATCH'),(38,'ACCOUNTANT'),(39,'ADVOCATE');
/*!40000 ALTER TABLE `mcs_departments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mcs_document`
--

DROP TABLE IF EXISTS `mcs_document`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mcs_document` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `file_name` varchar(100) NOT NULL,
  `file_mime` varchar(100) NOT NULL,
  `orig_name` varchar(100) NOT NULL,
  `file_ext` varchar(100) NOT NULL,
  `file_size` float NOT NULL,
  `is_image` tinyint(1) NOT NULL,
  `entry_date` date NOT NULL,
  `file_type` varchar(500) NOT NULL,
  `note` text NOT NULL,
  UNIQUE KEY `id` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mcs_document`
--

LOCK TABLES `mcs_document` WRITE;
/*!40000 ALTER TABLE `mcs_document` DISABLE KEYS */;
INSERT INTO `mcs_document` VALUES (1,'f81e78be22b98dab173a7d9729db4e87.png','image/png','GODZILLA.png','.png',29.27,1,'2021-05-02','','XYZ123'),(2,'d21f4fb5d366ceb66823671c4ef95b50.pdf','application/octet-stream','Amenities_Details_2020_12_23_06_37_31.pdf','.pdf',29.26,0,'2021-05-05','','GHJJJJ');
/*!40000 ALTER TABLE `mcs_document` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mcs_document_types`
--

DROP TABLE IF EXISTS `mcs_document_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mcs_document_types` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `type` varchar(20) NOT NULL,
  `code` varchar(2) NOT NULL,
  UNIQUE KEY `id` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mcs_document_types`
--

LOCK TABLES `mcs_document_types` WRITE;
/*!40000 ALTER TABLE `mcs_document_types` DISABLE KEYS */;
/*!40000 ALTER TABLE `mcs_document_types` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mcs_expense_categories`
--

DROP TABLE IF EXISTS `mcs_expense_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mcs_expense_categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(55) NOT NULL,
  `user_id` int(11) NOT NULL,
  `client_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `id` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mcs_expense_categories`
--

LOCK TABLES `mcs_expense_categories` WRITE;
/*!40000 ALTER TABLE `mcs_expense_categories` DISABLE KEYS */;
INSERT INTO `mcs_expense_categories` VALUES (1,'Salary3',1,1),(2,'TestG',1,1),(3,'Lunch Expense',1,1),(5,'Snacks Expense',1,1);
/*!40000 ALTER TABLE `mcs_expense_categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mcs_expenses`
--

DROP TABLE IF EXISTS `mcs_expenses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mcs_expenses` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `reference` varchar(50) NOT NULL,
  `amount` decimal(25,4) NOT NULL,
  `note` varchar(1000) DEFAULT NULL,
  `created_by` varchar(55) NOT NULL,
  `attachment` varchar(55) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `expense_cost` decimal(25,4) NOT NULL,
  `tax_rate` decimal(25,4) NOT NULL,
  `tax_type` enum('inclusive','exclusive') NOT NULL DEFAULT 'inclusive',
  `tax_value` decimal(25,4) NOT NULL,
  `total` decimal(25,4) NOT NULL,
  `client_id` int(11) NOT NULL,
  `payment_status` enum('fully paid','partially paid','no payment') NOT NULL DEFAULT 'no payment',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mcs_expenses`
--

LOCK TABLES `mcs_expenses` WRITE;
/*!40000 ALTER TABLE `mcs_expenses` DISABLE KEYS */;
INSERT INTO `mcs_expenses` VALUES (21,'2018-01-25 21:52:00','E1',600.0000,'','1',NULL,1,571.4300,5.0000,'inclusive',28.5700,600.0000,1,'no payment'),(22,'2018-01-25 22:37:00','E2',6000.0000,'','1',NULL,1,6000.0000,0.0000,'inclusive',0.0000,6000.0000,1,'no payment'),(23,'2018-01-25 22:39:00','E3',7000.0000,'','1',NULL,1,7000.0000,12.0000,'exclusive',840.0000,7840.0000,1,'no payment'),(24,'2018-01-27 19:51:00','Gr1',300.0000,'','1',NULL,2,300.0000,12.0000,'exclusive',36.0000,336.0000,1,'no payment'),(25,'2018-02-01 16:40:00','Test_Expense_Cat_01',100.0000,'','1',NULL,3,95.2400,5.0000,'inclusive',4.7600,100.0000,1,'no payment'),(26,'2018-02-01 16:51:00','Test_Expense_Cat_02',100.0000,'<p>dfdgdgfgvbvbvbv</p>','1','0423914cdb5d4878adfb983777b06e1a.txt',5,100.0000,5.0000,'exclusive',5.0000,105.0000,1,'no payment'),(27,'2018-06-17 20:36:00','E/2018/0001',100.0000,'','1',NULL,2,98.0400,2.0000,'inclusive',1.9600,100.0000,1,'no payment'),(29,'2020-07-30 15:57:00','Lunch01',250.0000,'<p>bbb</p>','1',NULL,3,238.1000,5.0000,'inclusive',11.9000,250.0000,1,'no payment'),(30,'2020-08-05 06:42:00','Lunch02',5000.0000,'<p>test</p>','1',NULL,3,4761.9000,5.0000,'inclusive',238.1000,5000.0000,1,'fully paid');
/*!40000 ALTER TABLE `mcs_expenses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mcs_facility`
--

DROP TABLE IF EXISTS `mcs_facility`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mcs_facility` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  `type` varchar(30) NOT NULL,
  `description` varchar(500) NOT NULL,
  `opening_quantity` int(11) NOT NULL,
  `opening_quantity_date` date NOT NULL,
  `opening_quantity_value` double(16,2) NOT NULL,
  `quantity` float(6,2) NOT NULL,
  `price` float(20,2) DEFAULT NULL,
  `client_id` bigint(20) NOT NULL,
  `create_date` datetime NOT NULL,
  `create_by` int(11) NOT NULL,
  `update_by` int(11) NOT NULL,
  `update_date` datetime NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mcs_facility`
--

LOCK TABLES `mcs_facility` WRITE;
/*!40000 ALTER TABLE `mcs_facility` DISABLE KEYS */;
INSERT INTO `mcs_facility` VALUES (1,'AC','Service','AIR CONDITIONER',0,'0000-00-00',0.00,4.00,NULL,1,'2021-02-17 22:14:11',1,1,'2021-02-17 22:14:11'),(2,'BED','Service','COMFORT',0,'0000-00-00',0.00,18.00,NULL,1,'2021-03-02 01:41:09',1,1,'2021-03-02 01:41:09'),(3,'ac1','Service','',0,'0000-00-00',0.00,0.00,NULL,1,'2021-03-08 13:04:18',1,1,'2021-03-08 13:04:18'),(4,'CHAIRS1','Service','COMFORTable',0,'2021-04-30',0.00,10.00,NULL,1,'2021-03-19 22:06:25',1,1,'2021-04-30 15:13:50'),(5,'WIFI','Service','SDSDSDASD',0,'2021-05-01',0.00,0.00,NULL,1,'2021-05-08 22:21:30',1,1,'2021-05-08 22:21:30');
/*!40000 ALTER TABLE `mcs_facility` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mcs_group_permission`
--

DROP TABLE IF EXISTS `mcs_group_permission`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mcs_group_permission` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `group_id` int(11) NOT NULL,
  `menu_id` bigint(20) NOT NULL,
  `submenu_id` bigint(20) NOT NULL,
  UNIQUE KEY `id` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=686 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mcs_group_permission`
--

LOCK TABLES `mcs_group_permission` WRITE;
/*!40000 ALTER TABLE `mcs_group_permission` DISABLE KEYS */;
INSERT INTO `mcs_group_permission` VALUES (1,2,4,31),(2,2,4,32),(3,2,4,50),(4,2,5,34),(5,2,5,40),(6,2,5,39),(7,2,6,35),(8,2,6,36),(9,2,6,51),(10,2,6,52),(11,2,6,53),(12,2,4,31),(13,2,4,32),(14,2,4,50),(15,2,5,34),(16,2,5,40),(17,2,5,39),(18,2,6,35),(19,2,6,36),(20,2,6,51),(21,2,6,52),(22,2,6,53),(23,2,8,41),(70,3,4,31),(71,3,4,32),(72,3,4,50),(73,3,5,34),(74,3,5,40),(75,3,5,39),(76,3,6,35),(77,3,6,36),(78,3,6,51),(79,3,6,52),(80,3,6,53),(81,3,7,37),(82,3,7,54),(83,3,7,38),(84,3,7,55),(85,3,7,48),(86,3,7,56),(87,3,7,57),(88,3,7,58),(89,3,8,41),(90,3,8,42),(91,3,8,59),(92,3,8,60),(93,3,10,72),(97,5,4,31),(98,5,4,32),(99,5,4,50),(100,5,5,33),(101,5,5,34),(102,5,5,40),(103,5,5,39),(104,5,6,35),(105,5,6,36),(106,5,6,51),(107,5,6,52),(108,5,6,53),(109,5,7,37),(110,5,7,54),(111,5,7,38),(112,5,7,55),(113,5,7,48),(114,5,7,56),(115,5,7,57),(116,5,7,58),(117,5,8,41),(118,5,8,42),(119,5,8,59),(120,5,8,60),(121,5,9,45),(122,5,9,46),(123,5,9,61),(124,5,9,62),(125,5,9,63),(126,5,10,47),(127,5,10,74),(128,5,10,72),(129,5,10,49),(130,5,10,73),(131,5,11,64),(132,5,11,65),(133,5,12,66),(134,5,13,67),(135,5,13,68),(136,5,14,69),(137,5,14,70),(138,5,14,71),(186,8,4,31),(187,8,4,32),(188,8,4,50),(189,8,5,33),(190,8,5,34),(191,8,5,40),(192,8,5,39),(193,8,6,35),(194,8,6,36),(195,8,6,51),(196,8,6,52),(197,8,6,53),(198,8,7,37),(199,8,7,54),(200,8,7,38),(201,8,7,55),(202,8,7,48),(203,8,7,56),(204,8,7,57),(205,8,7,58),(206,8,8,41),(207,8,8,42),(208,8,8,59),(209,8,8,60),(210,8,9,45),(211,8,9,46),(212,8,9,61),(213,8,9,62),(214,8,9,63),(215,8,10,47),(216,8,10,74),(217,8,10,72),(218,8,10,49),(219,8,10,73),(220,8,11,64),(221,8,11,65),(222,8,12,66),(223,8,13,67),(224,8,13,68),(225,8,14,69),(226,8,14,70),(227,8,14,71),(228,7,4,31),(229,7,4,32),(230,7,4,50),(231,7,5,33),(232,7,5,34),(233,7,5,40),(234,7,5,39),(235,7,6,35),(236,7,6,36),(237,7,6,51),(238,7,6,52),(239,7,6,53),(240,7,7,37),(241,7,7,54),(242,7,7,38),(243,7,7,55),(244,7,7,48),(245,7,7,56),(246,7,7,57),(247,7,7,58),(248,7,9,45),(249,7,9,46),(250,7,9,61),(251,7,9,62),(252,7,9,63),(253,7,10,47),(254,7,10,74),(255,7,10,72),(256,7,10,49),(257,7,10,73),(258,7,11,64),(259,7,11,65),(260,7,12,66),(261,7,13,67),(262,7,13,68),(263,7,14,69),(264,7,14,70),(265,7,14,71),(266,6,6,35),(267,6,6,36),(268,6,6,51),(269,6,6,52),(270,6,6,53),(332,4,6,36),(333,4,6,53),(334,4,7,38),(335,4,7,48),(336,4,8,42),(337,4,9,45),(338,4,9,63),(339,4,10,47),(340,4,10,74),(341,4,10,82),(342,4,10,81),(343,4,10,80),(344,4,10,79),(345,4,10,78),(346,4,10,77),(347,4,10,76),(348,4,10,75),(349,4,10,49),(350,4,10,83),(351,4,11,65),(402,9,10,47),(403,9,10,74),(404,9,10,72),(405,9,10,84),(406,9,10,83),(407,9,10,82),(408,9,10,81),(409,9,10,80),(410,9,10,79),(411,9,10,78),(412,9,10,77),(413,9,10,76),(414,9,10,75),(415,9,10,73),(416,9,10,49),(417,9,10,85),(536,12,10,74),(537,12,10,72),(538,12,10,81),(539,12,10,82),(540,12,10,80),(541,12,10,79),(542,12,10,77),(543,12,10,76),(544,12,10,75),(545,12,10,73),(546,12,10,49),(589,11,4,31),(590,11,4,32),(591,11,4,50),(592,11,5,33),(593,11,5,34),(594,11,5,40),(595,11,5,39),(596,11,6,35),(597,11,6,36),(598,11,6,51),(599,11,6,52),(600,11,6,53),(601,11,7,37),(602,11,7,54),(603,11,7,38),(604,11,7,55),(605,11,7,48),(606,11,7,56),(607,11,7,57),(608,11,7,58),(609,11,10,47),(610,11,10,74),(611,11,10,72),(612,11,10,81),(613,11,10,82),(614,11,10,83),(615,11,10,84),(616,11,10,85),(617,11,10,88),(618,11,10,80),(619,11,10,79),(620,11,10,78),(621,11,10,77),(622,11,10,76),(623,11,10,75),(624,11,10,73),(625,11,10,49),(626,11,10,89),(627,11,14,69),(628,11,14,70),(629,11,14,71),(672,10,10,47),(673,10,10,74),(674,10,10,81),(675,10,10,82),(676,10,10,83),(677,10,10,84),(678,10,10,85),(679,10,10,80),(680,10,10,79),(681,10,10,78),(682,10,10,77),(683,10,10,76),(684,10,10,75),(685,10,10,49);
/*!40000 ALTER TABLE `mcs_group_permission` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mcs_groupdepartmentcoupon`
--

DROP TABLE IF EXISTS `mcs_groupdepartmentcoupon`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mcs_groupdepartmentcoupon` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `coupon_id` int(11) NOT NULL,
  `group_id` int(11) NOT NULL,
  `dept_id` int(11) NOT NULL,
  `client_id` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mcs_groupdepartmentcoupon`
--

LOCK TABLES `mcs_groupdepartmentcoupon` WRITE;
/*!40000 ALTER TABLE `mcs_groupdepartmentcoupon` DISABLE KEYS */;
/*!40000 ALTER TABLE `mcs_groupdepartmentcoupon` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mcs_groups`
--

DROP TABLE IF EXISTS `mcs_groups`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mcs_groups` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(20) NOT NULL,
  `description` varchar(100) NOT NULL,
  `deleted` tinyint(1) NOT NULL DEFAULT '0',
  `frontendLogin` tinyint(1) NOT NULL DEFAULT '0',
  `controlPanelLogin` tinyint(1) NOT NULL DEFAULT '0',
  `inbuilt` tinyint(1) NOT NULL DEFAULT '0',
  UNIQUE KEY `id` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mcs_groups`
--

LOCK TABLES `mcs_groups` WRITE;
/*!40000 ALTER TABLE `mcs_groups` DISABLE KEYS */;
INSERT INTO `mcs_groups` VALUES (1,'superadmin','Super admin',0,1,1,1),(2,'member','Member',0,0,0,1),(10,'BOOKING CLERK','BOOKING CLERK',0,0,0,0),(11,'ADMIN','ADMIN',0,0,0,0),(12,'CARE TAKER','CARE TAKER',0,0,0,0);
/*!40000 ALTER TABLE `mcs_groups` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mcs_hotel_amenities`
--

DROP TABLE IF EXISTS `mcs_hotel_amenities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mcs_hotel_amenities` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `hotel_id` int(11) NOT NULL,
  `amenity_id` int(11) NOT NULL,
  `description` text,
  `create_date` datetime NOT NULL,
  `create_by` int(11) NOT NULL,
  `update_date` datetime NOT NULL,
  `update_by` int(11) NOT NULL,
  `client_id` int(11) NOT NULL,
  UNIQUE KEY `id` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mcs_hotel_amenities`
--

LOCK TABLES `mcs_hotel_amenities` WRITE;
/*!40000 ALTER TABLE `mcs_hotel_amenities` DISABLE KEYS */;
/*!40000 ALTER TABLE `mcs_hotel_amenities` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mcs_hotel_category`
--

DROP TABLE IF EXISTS `mcs_hotel_category`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mcs_hotel_category` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `hotel_id` int(11) NOT NULL,
  `cat_id` int(11) NOT NULL,
  `adult_capacity` int(11) NOT NULL,
  `child_capacity` int(11) NOT NULL,
  `price` float(20,2) NOT NULL,
  `shareholder_price` float(20,2) NOT NULL,
  `staff_price` float(20,2) NOT NULL,
  `create_date` datetime NOT NULL,
  `create_by` int(11) NOT NULL,
  `update_date` datetime NOT NULL,
  `update_by` int(11) NOT NULL,
  `client_id` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mcs_hotel_category`
--

LOCK TABLES `mcs_hotel_category` WRITE;
/*!40000 ALTER TABLE `mcs_hotel_category` DISABLE KEYS */;
INSERT INTO `mcs_hotel_category` VALUES (17,1,1,3,1,600.00,400.00,400.00,'2021-03-02 01:43:56',1,'2021-03-02 01:43:56',1,1),(18,1,2,3,1,700.00,500.00,500.00,'2021-03-02 01:43:56',1,'2021-03-02 01:43:56',1,1),(19,1,3,3,1,400.00,300.00,300.00,'2021-03-02 01:43:56',1,'2021-03-02 01:43:56',1,1);
/*!40000 ALTER TABLE `mcs_hotel_category` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mcs_hotel_image`
--

DROP TABLE IF EXISTS `mcs_hotel_image`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mcs_hotel_image` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `hotel_id` int(11) NOT NULL,
  `image` varchar(100) NOT NULL,
  `show_img` enum('No','Yes') NOT NULL,
  `create_date` datetime NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mcs_hotel_image`
--

LOCK TABLES `mcs_hotel_image` WRITE;
/*!40000 ALTER TABLE `mcs_hotel_image` DISABLE KEYS */;
/*!40000 ALTER TABLE `mcs_hotel_image` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mcs_hotel_master`
--

DROP TABLE IF EXISTS `mcs_hotel_master`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mcs_hotel_master` (
  `id` int(20) NOT NULL AUTO_INCREMENT,
  `hotel_name` varchar(100) NOT NULL,
  `addrs` varchar(200) NOT NULL,
  `street` varchar(200) NOT NULL,
  `city` varchar(50) NOT NULL,
  `state` varchar(50) NOT NULL,
  `country` varchar(100) NOT NULL,
  `pin_code` varchar(6) NOT NULL,
  `latitude` varchar(200) NOT NULL,
  `longitude` varchar(200) NOT NULL,
  `contact` varchar(15) NOT NULL,
  `long_description` text NOT NULL,
  `description` varchar(400) DEFAULT NULL,
  `checkin_time` time NOT NULL,
  `checkout_time` time NOT NULL,
  `create_date` datetime NOT NULL,
  `create_by` int(11) NOT NULL,
  `update_date` datetime NOT NULL,
  `update_by` int(11) NOT NULL,
  `client_id` int(20) NOT NULL,
  `status` enum('Active','Deactive','Comming_Soon') NOT NULL,
  `booking_before_day` int(11) NOT NULL,
  `caution_money` decimal(11,2) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1 ROW_FORMAT=COMPACT;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mcs_hotel_master`
--

LOCK TABLES `mcs_hotel_master` WRITE;
/*!40000 ALTER TABLE `mcs_hotel_master` DISABLE KEYS */;
INSERT INTO `mcs_hotel_master` VALUES (1,'PURI HOLIDAYHOME','GOURBAD SAHI (NEAR FISH MARKET). SARGADWAR. PURI','','429','26','India','123456','','','9123668033','HOLIDAYHOME','PURI-HOLIDAY','07:00:00','06:00:00','2021-02-17 22:23:54',1,'2021-03-02 01:43:56',1,1,'Active',120,500.00);
/*!40000 ALTER TABLE `mcs_hotel_master` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mcs_inventory`
--

DROP TABLE IF EXISTS `mcs_inventory`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mcs_inventory` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `item_name` varchar(50) NOT NULL,
  `quantity` decimal(6,2) NOT NULL,
  `Rate` decimal(10,2) NOT NULL,
  UNIQUE KEY `id` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mcs_inventory`
--

LOCK TABLES `mcs_inventory` WRITE;
/*!40000 ALTER TABLE `mcs_inventory` DISABLE KEYS */;
/*!40000 ALTER TABLE `mcs_inventory` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mcs_login_attempts`
--

DROP TABLE IF EXISTS `mcs_login_attempts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mcs_login_attempts` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `ip_address` varbinary(16) NOT NULL,
  `login` varchar(100) NOT NULL,
  `time` int(11) unsigned DEFAULT NULL,
  UNIQUE KEY `id` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mcs_login_attempts`
--

LOCK TABLES `mcs_login_attempts` WRITE;
/*!40000 ALTER TABLE `mcs_login_attempts` DISABLE KEYS */;
/*!40000 ALTER TABLE `mcs_login_attempts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mcs_menu`
--

DROP TABLE IF EXISTS `mcs_menu`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mcs_menu` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `li_class_name` varchar(200) NOT NULL,
  `menu_name` varchar(200) NOT NULL,
  `icon_class` varchar(200) NOT NULL,
  `active` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mcs_menu`
--

LOCK TABLES `mcs_menu` WRITE;
/*!40000 ALTER TABLE `mcs_menu` DISABLE KEYS */;
INSERT INTO `mcs_menu` VALUES (4,'mm_auth mm_customers mm_suppliers mm_billers','Users','fa fa-users',1),(5,'mm_facility_controller','Facilities','fa fa-bath',1),(6,'mm_category_controller','Room Types','fa fa-home',1),(7,'mm_hotel_controller','Hotel','fa fa-building',1),(10,'mm_booking_controller','Booking','fa fa-bookmark',1),(11,'mm_amenities','Amenities','fa fa-universal-access',1),(13,'mm_expenses','Expenses','fa fa-cart-arrow-down',0),(14,'mm_setting','Setup','fa fa-cog',1),(15,'mm_ledger','Ledger &amp; Ledger group','fa fa-cog',1),(16,'mm_purchase','Purchase','fa fa-star',1),(17,'mm_vouchers','Voucher','fa fa-star',1),(18,'mm_reports','Reports','fa fa-star',1),(19,'mm_documents','Documents','fa fa-star',1),(20,'mm_backup','Backup','fa fa-database',1);
/*!40000 ALTER TABLE `mcs_menu` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mcs_migrations`
--

DROP TABLE IF EXISTS `mcs_migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mcs_migrations` (
  `version` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mcs_migrations`
--

LOCK TABLES `mcs_migrations` WRITE;
/*!40000 ALTER TABLE `mcs_migrations` DISABLE KEYS */;
INSERT INTO `mcs_migrations` VALUES (316);
/*!40000 ALTER TABLE `mcs_migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mcs_notifications`
--

DROP TABLE IF EXISTS `mcs_notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mcs_notifications` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `comment` text NOT NULL,
  `date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `from_date` datetime DEFAULT NULL,
  `till_date` datetime DEFAULT NULL,
  `scope` tinyint(1) NOT NULL DEFAULT '3',
  UNIQUE KEY `id` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mcs_notifications`
--

LOCK TABLES `mcs_notifications` WRITE;
/*!40000 ALTER TABLE `mcs_notifications` DISABLE KEYS */;
/*!40000 ALTER TABLE `mcs_notifications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mcs_order_ref`
--

DROP TABLE IF EXISTS `mcs_order_ref`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mcs_order_ref` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `client_id` int(11) NOT NULL,
  `purchase` int(11) NOT NULL,
  `sale` int(11) NOT NULL,
  `journal` int(11) NOT NULL,
  UNIQUE KEY `id` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mcs_order_ref`
--

LOCK TABLES `mcs_order_ref` WRITE;
/*!40000 ALTER TABLE `mcs_order_ref` DISABLE KEYS */;
INSERT INTO `mcs_order_ref` VALUES (2,1,7,1,22);
/*!40000 ALTER TABLE `mcs_order_ref` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mcs_other_charges`
--

DROP TABLE IF EXISTS `mcs_other_charges`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mcs_other_charges` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `hotel_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `type` enum('flat','percent') NOT NULL,
  `value` float NOT NULL,
  `create_by` int(11) NOT NULL,
  `create_date` datetime NOT NULL,
  `update_by` int(11) NOT NULL,
  `update_date` datetime NOT NULL,
  `client_id` int(11) NOT NULL,
  UNIQUE KEY `id` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=latin1 ROW_FORMAT=COMPACT;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mcs_other_charges`
--

LOCK TABLES `mcs_other_charges` WRITE;
/*!40000 ALTER TABLE `mcs_other_charges` DISABLE KEYS */;
INSERT INTO `mcs_other_charges` VALUES (1,0,'Service Charge','percent',2,1,'2020-02-20 00:00:00',1,'2020-02-20 00:00:00',1),(2,0,'Convenience Fee','flat',25.5,1,'2020-02-20 00:00:00',1,'2020-02-20 00:00:00',1);
/*!40000 ALTER TABLE `mcs_other_charges` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mcs_permissions`
--

DROP TABLE IF EXISTS `mcs_permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mcs_permissions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `menu_id` bigint(20) NOT NULL,
  `submenu_id` bigint(20) NOT NULL,
  UNIQUE KEY `id` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mcs_permissions`
--

LOCK TABLES `mcs_permissions` WRITE;
/*!40000 ALTER TABLE `mcs_permissions` DISABLE KEYS */;
/*!40000 ALTER TABLE `mcs_permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mcs_purchase_items`
--

DROP TABLE IF EXISTS `mcs_purchase_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mcs_purchase_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `purchase_id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL,
  `item_name` varchar(100) NOT NULL,
  `quantity` double(16,2) NOT NULL,
  `rate` double(16,2) NOT NULL,
  `gst` double(16,2) NOT NULL,
  `tax` double(16,2) NOT NULL,
  `subtotal` double(16,2) NOT NULL,
  UNIQUE KEY `id` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mcs_purchase_items`
--

LOCK TABLES `mcs_purchase_items` WRITE;
/*!40000 ALTER TABLE `mcs_purchase_items` DISABLE KEYS */;
INSERT INTO `mcs_purchase_items` VALUES (1,1,1,'AC',2.00,22400.00,28.00,12544.00,57344.00),(2,1,2,'BED',2.00,2600.00,28.00,1456.00,6656.00),(3,2,1,'AC',2.00,10000.00,28.00,5600.00,25600.00),(4,2,2,'BED',2.00,5000.00,5.00,500.00,10500.00),(6,3,2,'BED',10.00,2600.00,12.00,3120.00,29120.00),(7,4,2,'BED',2.00,100.00,10.00,20.00,220.00),(8,4,1,'AC',4.00,200.00,10.00,80.00,880.00),(9,5,4,'CHAIRS',20.00,10.00,10.00,20.00,220.00),(10,6,2,'BED',10.00,100.00,18.00,180.00,1180.00);
/*!40000 ALTER TABLE `mcs_purchase_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mcs_purchases`
--

DROP TABLE IF EXISTS `mcs_purchases`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mcs_purchases` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `invoice_no` varchar(30) NOT NULL,
  `reference_no` varchar(30) NOT NULL,
  `purchase_date` date NOT NULL,
  `ledger_id` int(11) NOT NULL,
  `total_cost` double(16,2) NOT NULL,
  `total_tax` double(16,2) NOT NULL,
  `total` double(16,2) NOT NULL,
  `shipping` double(16,2) NOT NULL,
  `discount` double(16,2) NOT NULL,
  `grand_total` double(16,2) NOT NULL,
  `paid` double(16,2) NOT NULL,
  `client_id` int(11) NOT NULL,
  `created_by` int(11) NOT NULL,
  `created_on` datetime NOT NULL,
  `updated_on` datetime NOT NULL,
  `updated_by` int(11) NOT NULL,
  UNIQUE KEY `id` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mcs_purchases`
--

LOCK TABLES `mcs_purchases` WRITE;
/*!40000 ALTER TABLE `mcs_purchases` DISABLE KEYS */;
INSERT INTO `mcs_purchases` VALUES (1,'0001','S/2020/5046','2021-03-07',1,50000.00,14000.00,64000.00,0.00,0.00,0.00,0.00,1,1,'2021-03-07 10:36:42','2021-03-07 10:36:42',1),(2,'0002','12345','2021-03-08',1,30000.00,6100.00,36100.00,0.00,0.00,0.00,0.00,1,1,'2021-03-08 13:12:29','2021-03-08 13:12:29',1),(3,'0003','','2021-03-12',1,26000.00,3120.00,29120.00,100.00,0.00,29220.00,0.00,1,1,'2021-03-12 21:59:03','2021-03-18 23:12:06',1),(4,'0004','ABC123','2021-03-26',4,1000.00,100.00,1100.00,100.00,10.00,1190.00,0.00,1,1,'2021-03-18 23:18:03','2021-03-18 23:18:03',1),(5,'0005','FGFGFG','2021-03-16',3,200.00,20.00,220.00,30.00,0.00,250.00,0.00,1,1,'2021-03-19 22:59:23','2021-03-19 22:59:23',1),(6,'0006','','2021-03-17',1,1000.00,180.00,1180.00,0.00,0.00,1180.00,0.00,1,1,'2021-03-26 21:30:53','2021-03-26 21:30:53',1);
/*!40000 ALTER TABLE `mcs_purchases` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mcs_room`
--

DROP TABLE IF EXISTS `mcs_room`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mcs_room` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `hotel_id` int(11) NOT NULL,
  `room_no` varchar(50) NOT NULL,
  `floor_no` varchar(11) NOT NULL,
  `bed_capacity` int(11) NOT NULL,
  `client_id` int(11) NOT NULL,
  `status` enum('Available','Booking','Hold','Blocked') NOT NULL,
  `bed_type` int(11) NOT NULL,
  `create_by` int(11) NOT NULL,
  `create_date` datetime NOT NULL,
  `update_by` int(11) NOT NULL,
  `update_date` datetime NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mcs_room`
--

LOCK TABLES `mcs_room` WRITE;
/*!40000 ALTER TABLE `mcs_room` DISABLE KEYS */;
INSERT INTO `mcs_room` VALUES (1,1,'101','0',0,1,'Available',0,1,'2021-02-17 22:30:24',1,'2021-02-17 22:30:24'),(2,1,' 102','0',0,1,'Available',0,1,'2021-02-17 22:30:24',1,'2021-02-17 22:30:24'),(3,1,' 103','0',0,1,'Available',0,1,'2021-02-17 22:30:24',1,'2021-02-17 22:30:24'),(4,1,'104','0',0,1,'Available',0,1,'2021-02-17 22:44:07',1,'2021-02-17 22:44:07'),(5,1,' 105','0',0,1,'Available',0,1,'2021-02-17 22:44:07',1,'2021-02-17 22:44:07'),(6,1,' 106','0',0,1,'Available',0,1,'2021-02-17 22:44:07',1,'2021-02-17 22:44:07'),(7,1,' 107','0',0,1,'Available',0,1,'2021-02-17 22:44:07',1,'2021-02-17 22:44:07'),(8,1,'108','1',0,1,'Available',0,1,'2021-02-17 22:46:02',1,'2021-02-17 22:46:02'),(9,1,' 109','1',0,1,'Available',0,1,'2021-02-17 22:46:02',1,'2021-02-17 22:46:02'),(10,1,' 110','1',0,1,'Available',0,1,'2021-02-17 22:46:02',1,'2021-02-17 22:46:02'),(11,1,' 111','1',0,1,'Available',0,1,'2021-02-17 22:46:02',1,'2021-02-17 22:46:02'),(12,1,' 112','1',0,1,'Available',0,1,'2021-02-17 22:46:02',1,'2021-02-17 22:46:02'),(13,1,' 113','1',0,1,'Available',0,1,'2021-02-17 22:46:02',1,'2021-02-17 22:46:02'),(14,1,' 114','1',0,1,'Available',0,1,'2021-02-17 22:46:02',1,'2021-02-17 22:46:02'),(15,1,'120','2',0,1,'Available',0,1,'2021-03-02 01:48:04',1,'2021-03-02 01:48:04'),(16,1,' 121','2',0,1,'Available',0,1,'2021-03-02 01:48:04',1,'2021-03-02 01:48:04'),(17,1,' 122','2',0,1,'Available',0,1,'2021-03-02 01:48:04',1,'2021-03-02 01:48:04'),(18,1,' 123','2',0,1,'Available',0,1,'2021-03-02 01:48:04',1,'2021-03-02 01:48:04');
/*!40000 ALTER TABLE `mcs_room` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mcs_room_type`
--

DROP TABLE IF EXISTS `mcs_room_type`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mcs_room_type` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `hotel_id` bigint(20) NOT NULL,
  `room_id` int(11) NOT NULL,
  `room_type` int(11) NOT NULL COMMENT 'category_id',
  `price` float(20,2) NOT NULL,
  `parity` int(11) DEFAULT NULL,
  `create_by` int(11) NOT NULL,
  `create_date` datetime NOT NULL,
  `client_id` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mcs_room_type`
--

LOCK TABLES `mcs_room_type` WRITE;
/*!40000 ALTER TABLE `mcs_room_type` DISABLE KEYS */;
INSERT INTO `mcs_room_type` VALUES (1,1,1,2,0.00,1,1,'2021-02-17 22:30:24',1),(2,1,2,2,0.00,1,1,'2021-02-17 22:30:24',1),(3,1,3,2,0.00,1,1,'2021-02-17 22:30:24',1),(4,1,4,1,0.00,1,1,'2021-02-17 22:44:07',1),(5,1,5,1,0.00,1,1,'2021-02-17 22:44:07',1),(6,1,6,1,0.00,1,1,'2021-02-17 22:44:07',1),(7,1,7,1,0.00,1,1,'2021-02-17 22:44:07',1),(8,1,8,1,0.00,1,1,'2021-02-17 22:46:02',1),(9,1,9,1,0.00,1,1,'2021-02-17 22:46:02',1),(10,1,10,1,0.00,1,1,'2021-02-17 22:46:02',1),(11,1,11,1,0.00,1,1,'2021-02-17 22:46:02',1),(12,1,12,1,0.00,1,1,'2021-02-17 22:46:02',1),(13,1,13,1,0.00,1,1,'2021-02-17 22:46:02',1),(14,1,14,1,0.00,1,1,'2021-02-17 22:46:02',1),(15,1,15,3,0.00,1,1,'2021-03-02 01:48:04',1),(16,1,16,3,0.00,1,1,'2021-03-02 01:48:04',1),(17,1,17,3,0.00,1,1,'2021-03-02 01:48:04',1),(18,1,18,3,0.00,1,1,'2021-03-02 01:48:04',1);
/*!40000 ALTER TABLE `mcs_room_type` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mcs_sessions`
--

DROP TABLE IF EXISTS `mcs_sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mcs_sessions` (
  `id` varchar(40) NOT NULL,
  `ip_address` varchar(45) NOT NULL,
  `timestamp` int(10) unsigned NOT NULL DEFAULT '0',
  `data` blob NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mcs_sessions`
--

LOCK TABLES `mcs_sessions` WRITE;
/*!40000 ALTER TABLE `mcs_sessions` DISABLE KEYS */;
INSERT INTO `mcs_sessions` VALUES ('0382bd937586983d5f206ecc5d2fd8297289922e','::1',1574918171,'__ci_last_regenerate|i:1574917489;requested_page|s:0:\"\";identity|s:5:\"owner\";username|s:5:\"owner\";email|s:18:\"sales@mahiruho.com\";user_id|s:1:\"1\";old_last_login|s:10:\"1574842301\";last_ip|s:3:\"::1\";avatar|N;gender|s:4:\"male\";group_id|s:1:\"1\";view_right|s:1:\"0\";edit_right|s:1:\"0\";company_id|N;department_id|s:1:\"1\";create_right|s:1:\"1\";'),('081abea18e8fd1c6ac8c89fd4145ca0ff50db2af','::1',1574918845,'__ci_last_regenerate|i:1574918842;requested_page|s:0:\"\";identity|s:5:\"owner\";username|s:5:\"owner\";email|s:18:\"sales@mahiruho.com\";user_id|s:1:\"1\";old_last_login|s:10:\"1574842301\";last_ip|s:3:\"::1\";avatar|N;gender|s:4:\"male\";group_id|s:1:\"1\";view_right|s:1:\"0\";edit_right|s:1:\"0\";company_id|N;department_id|s:1:\"1\";create_right|s:1:\"1\";'),('64a4f95c5b93fe4406aabfa9c4cf27983a3abcf6','::1',1574922756,'__ci_last_regenerate|i:1574922377;requested_page|s:0:\"\";identity|s:5:\"owner\";username|s:5:\"owner\";email|s:18:\"sales@mahiruho.com\";user_id|s:1:\"1\";old_last_login|s:10:\"1574842301\";last_ip|s:3:\"::1\";avatar|N;gender|s:4:\"male\";group_id|s:1:\"1\";view_right|s:1:\"0\";edit_right|s:1:\"0\";company_id|N;department_id|s:1:\"1\";create_right|s:1:\"1\";'),('d6f22c9e4fa9a37677d91f459a4515e20cde402f','::1',1574923790,'__ci_last_regenerate|i:1574922761;requested_page|s:0:\"\";identity|s:5:\"owner\";username|s:5:\"owner\";email|s:18:\"sales@mahiruho.com\";user_id|s:1:\"1\";old_last_login|s:10:\"1574842301\";last_ip|s:3:\"::1\";avatar|N;gender|s:4:\"male\";group_id|s:1:\"1\";view_right|s:1:\"0\";edit_right|s:1:\"0\";company_id|N;department_id|s:1:\"1\";create_right|s:1:\"1\";'),('468be9122f3571439d47000ff87ebd64665d31f2','::1',1574928230,'__ci_last_regenerate|i:1574928228;requested_page|s:0:\"\";identity|s:5:\"owner\";username|s:5:\"owner\";email|s:18:\"sales@mahiruho.com\";user_id|s:1:\"1\";old_last_login|s:10:\"1574842301\";last_ip|s:3:\"::1\";avatar|N;gender|s:4:\"male\";group_id|s:1:\"1\";view_right|s:1:\"0\";edit_right|s:1:\"0\";company_id|N;department_id|s:1:\"1\";create_right|s:1:\"1\";'),('c5427410d3413db425823ecddb275e9e71508fe8','::1',1575005429,'__ci_last_regenerate|i:1575005418;requested_page|s:0:\"\";identity|s:5:\"owner\";username|s:5:\"owner\";email|s:18:\"sales@mahiruho.com\";user_id|s:1:\"1\";old_last_login|s:10:\"1574917498\";last_ip|s:3:\"::1\";avatar|N;gender|s:4:\"male\";group_id|s:1:\"1\";view_right|s:1:\"0\";edit_right|s:1:\"0\";company_id|N;department_id|s:1:\"1\";create_right|s:1:\"1\";'),('46ec11e6b2c3ea9a5b7d91576e3f9ea886fe56ae','::1',1575007658,'__ci_last_regenerate|i:1575007658;requested_page|s:0:\"\";identity|s:5:\"owner\";username|s:5:\"owner\";email|s:18:\"sales@mahiruho.com\";user_id|s:1:\"1\";old_last_login|s:10:\"1574917498\";last_ip|s:3:\"::1\";avatar|N;gender|s:4:\"male\";group_id|s:1:\"1\";view_right|s:1:\"0\";edit_right|s:1:\"0\";company_id|N;department_id|s:1:\"1\";create_right|s:1:\"1\";'),('1585e9bc60db6d4a943abdd02c22a5ca28c08d15','::1',1575009354,'__ci_last_regenerate|i:1575009353;requested_page|s:0:\"\";identity|s:5:\"owner\";username|s:5:\"owner\";email|s:18:\"sales@mahiruho.com\";user_id|s:1:\"1\";old_last_login|s:10:\"1574917498\";last_ip|s:3:\"::1\";avatar|N;gender|s:4:\"male\";group_id|s:1:\"1\";view_right|s:1:\"0\";edit_right|s:1:\"0\";company_id|N;department_id|s:1:\"1\";create_right|s:1:\"1\";'),('ee656dae29d199c5f4461b201b4ee8c1734587c9','::1',1575010629,'__ci_last_regenerate|i:1575010623;requested_page|s:0:\"\";identity|s:5:\"owner\";username|s:5:\"owner\";email|s:18:\"sales@mahiruho.com\";user_id|s:1:\"1\";old_last_login|s:10:\"1574917498\";last_ip|s:3:\"::1\";avatar|N;gender|s:4:\"male\";group_id|s:1:\"1\";view_right|s:1:\"0\";edit_right|s:1:\"0\";company_id|N;department_id|s:1:\"1\";create_right|s:1:\"1\";'),('cfb2327fe16fa76400f38de273b6bed9e720523e','::1',1575025382,'__ci_last_regenerate|i:1575025179;requested_page|s:0:\"\";identity|s:5:\"owner\";username|s:5:\"owner\";email|s:18:\"sales@mahiruho.com\";user_id|s:1:\"1\";old_last_login|s:10:\"1575024899\";last_ip|s:3:\"::1\";avatar|N;gender|s:4:\"male\";group_id|s:1:\"1\";view_right|s:1:\"0\";edit_right|s:1:\"0\";company_id|N;department_id|s:1:\"1\";create_right|s:1:\"1\";'),('b92e04bd110ec1a2d6b69d7030596a7c86051315','::1',1575269500,'__ci_last_regenerate|i:1575269484;requested_page|s:0:\"\";identity|s:5:\"owner\";username|s:5:\"owner\";email|s:18:\"sales@mahiruho.com\";user_id|s:1:\"1\";old_last_login|s:10:\"1575025370\";last_ip|s:3:\"::1\";avatar|N;gender|s:4:\"male\";group_id|s:1:\"1\";view_right|s:1:\"0\";edit_right|s:1:\"0\";company_id|N;department_id|s:1:\"1\";create_right|s:1:\"1\";'),('33fe09c0b9591643f5a3fe365b9a262d87e180cc','::1',1575270472,'__ci_last_regenerate|i:1575270222;requested_page|s:0:\"\";identity|s:5:\"owner\";username|s:5:\"owner\";email|s:18:\"sales@mahiruho.com\";user_id|s:1:\"1\";old_last_login|s:10:\"1575025370\";last_ip|s:3:\"::1\";avatar|N;gender|s:4:\"male\";group_id|s:1:\"1\";view_right|s:1:\"0\";edit_right|s:1:\"0\";company_id|N;department_id|s:1:\"1\";create_right|s:1:\"1\";'),('bed894dff666157083e3386745042bff08f71e68','::1',1575272623,'__ci_last_regenerate|i:1575272410;requested_page|s:0:\"\";identity|s:5:\"owner\";username|s:5:\"owner\";email|s:18:\"sales@mahiruho.com\";user_id|s:1:\"1\";old_last_login|s:10:\"1575025370\";last_ip|s:3:\"::1\";avatar|N;gender|s:4:\"male\";group_id|s:1:\"1\";view_right|s:1:\"0\";edit_right|s:1:\"0\";company_id|N;department_id|s:1:\"1\";create_right|s:1:\"1\";'),('2ad499a4ba93d5d47388bfd87ed2ff827d044bd1','::1',1575278354,'__ci_last_regenerate|i:1575278178;requested_page|s:0:\"\";identity|s:5:\"owner\";username|s:5:\"owner\";email|s:18:\"sales@mahiruho.com\";user_id|s:1:\"1\";old_last_login|s:10:\"1575025370\";last_ip|s:3:\"::1\";avatar|N;gender|s:4:\"male\";group_id|s:1:\"1\";view_right|s:1:\"0\";edit_right|s:1:\"0\";company_id|N;department_id|s:1:\"1\";create_right|s:1:\"1\";'),('0ca7785e117753c4e8159b23895f60a56e57a813','::1',1575279937,'__ci_last_regenerate|i:1575279905;requested_page|s:0:\"\";identity|s:5:\"owner\";username|s:5:\"owner\";email|s:18:\"sales@mahiruho.com\";user_id|s:1:\"1\";old_last_login|s:10:\"1575025370\";last_ip|s:3:\"::1\";avatar|N;gender|s:4:\"male\";group_id|s:1:\"1\";view_right|s:1:\"0\";edit_right|s:1:\"0\";company_id|N;department_id|s:1:\"1\";create_right|s:1:\"1\";'),('62833ea9390c5fe53a03646bd66a17ecbc750817','::1',1575444581,'__ci_last_regenerate|i:1575444306;requested_page|s:0:\"\";identity|s:5:\"owner\";username|s:5:\"owner\";email|s:18:\"sales@mahiruho.com\";user_id|s:1:\"1\";old_last_login|s:10:\"1575269495\";last_ip|s:3:\"::1\";avatar|N;gender|s:4:\"male\";group_id|s:1:\"1\";view_right|s:1:\"0\";edit_right|s:1:\"0\";company_id|N;department_id|s:1:\"1\";create_right|s:1:\"1\";error|N;'),('9f0f691ba5c4715d6393fbfe8bf5084b774b7acd','::1',1575444902,'__ci_last_regenerate|i:1575444641;requested_page|s:0:\"\";identity|s:5:\"owner\";username|s:5:\"owner\";email|s:18:\"sales@mahiruho.com\";user_id|s:1:\"1\";old_last_login|s:10:\"1575269495\";last_ip|s:3:\"::1\";avatar|N;gender|s:4:\"male\";group_id|s:1:\"1\";view_right|s:1:\"0\";edit_right|s:1:\"0\";company_id|N;department_id|s:1:\"1\";create_right|s:1:\"1\";error|N;'),('3f56fed52967d34b534c3299127009dc954b3223','::1',1575445274,'__ci_last_regenerate|i:1575445025;requested_page|s:0:\"\";identity|s:5:\"owner\";username|s:5:\"owner\";email|s:18:\"sales@mahiruho.com\";user_id|s:1:\"1\";old_last_login|s:10:\"1575269495\";last_ip|s:3:\"::1\";avatar|N;gender|s:4:\"male\";group_id|s:1:\"1\";view_right|s:1:\"0\";edit_right|s:1:\"0\";company_id|N;department_id|s:1:\"1\";create_right|s:1:\"1\";error|N;'),('dfe47a36b0f8ef4a377f5faf1683e99547728435','::1',1575445380,'__ci_last_regenerate|i:1575445341;requested_page|s:0:\"\";identity|s:5:\"owner\";username|s:5:\"owner\";email|s:18:\"sales@mahiruho.com\";user_id|s:1:\"1\";old_last_login|s:10:\"1575269495\";last_ip|s:3:\"::1\";avatar|N;gender|s:4:\"male\";group_id|s:1:\"1\";view_right|s:1:\"0\";edit_right|s:1:\"0\";company_id|N;department_id|s:1:\"1\";create_right|s:1:\"1\";error|N;'),('d2f16a5bc5a1fea6bd982bb60073bb3e71791845','::1',1575445792,'__ci_last_regenerate|i:1575445753;requested_page|s:0:\"\";identity|s:5:\"owner\";username|s:5:\"owner\";email|s:18:\"sales@mahiruho.com\";user_id|s:1:\"1\";old_last_login|s:10:\"1575269495\";last_ip|s:3:\"::1\";avatar|N;gender|s:4:\"male\";group_id|s:1:\"1\";view_right|s:1:\"0\";edit_right|s:1:\"0\";company_id|N;department_id|s:1:\"1\";create_right|s:1:\"1\";error|N;'),('8a57682eaa28c7ab14def1d87ca8986e9053e18b','::1',1575446197,'__ci_last_regenerate|i:1575446195;requested_page|s:0:\"\";identity|s:5:\"owner\";username|s:5:\"owner\";email|s:18:\"sales@mahiruho.com\";user_id|s:1:\"1\";old_last_login|s:10:\"1575269495\";last_ip|s:3:\"::1\";avatar|N;gender|s:4:\"male\";group_id|s:1:\"1\";view_right|s:1:\"0\";edit_right|s:1:\"0\";company_id|N;department_id|s:1:\"1\";create_right|s:1:\"1\";error|N;');
/*!40000 ALTER TABLE `mcs_sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mcs_settings`
--

DROP TABLE IF EXISTS `mcs_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mcs_settings` (
  `setting_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `logo` varchar(255) NOT NULL,
  `logo2` varchar(255) NOT NULL,
  `site_name` varchar(55) NOT NULL,
  `language` varchar(20) NOT NULL,
  `rows_per_page` int(2) NOT NULL,
  `version` varchar(10) NOT NULL DEFAULT '1.0',
  `dateformat` int(11) NOT NULL,
  `theme` varchar(20) NOT NULL,
  `restrict_user` tinyint(4) NOT NULL DEFAULT '0',
  `restrict_calendar` tinyint(4) NOT NULL DEFAULT '0',
  `timezone` varchar(100) DEFAULT NULL,
  `iwidth` int(11) NOT NULL DEFAULT '0',
  `iheight` int(11) NOT NULL,
  `twidth` int(11) NOT NULL,
  `theight` int(11) NOT NULL,
  `watermark` tinyint(1) DEFAULT NULL,
  `reg_ver` tinyint(1) DEFAULT NULL,
  `allow_reg` tinyint(1) DEFAULT NULL,
  `reg_notification` tinyint(1) DEFAULT NULL,
  `auto_reg` tinyint(1) DEFAULT NULL,
  `protocol` varchar(20) NOT NULL DEFAULT 'mail',
  `mailpath` varchar(55) DEFAULT '/usr/sbin/sendmail',
  `smtp_host` varchar(100) DEFAULT NULL,
  `smtp_user` varchar(100) DEFAULT NULL,
  `smtp_pass` varchar(255) DEFAULT NULL,
  `smtp_port` varchar(10) DEFAULT '25',
  `smtp_crypto` varchar(10) DEFAULT NULL,
  `corn` datetime DEFAULT NULL,
  `default_email` varchar(100) NOT NULL,
  `mmode` tinyint(1) NOT NULL,
  `bc_fix` tinyint(4) NOT NULL DEFAULT '0',
  `captcha` tinyint(1) NOT NULL DEFAULT '1',
  `reference_format` tinyint(1) NOT NULL DEFAULT '1',
  `attributes` tinyint(1) NOT NULL DEFAULT '0',
  `decimals` tinyint(2) NOT NULL DEFAULT '2',
  `qty_decimals` tinyint(2) NOT NULL DEFAULT '2',
  `decimals_sep` varchar(2) NOT NULL DEFAULT '.',
  `thousands_sep` varchar(2) NOT NULL DEFAULT ',',
  `rtl` tinyint(1) DEFAULT '0',
  `update` tinyint(1) DEFAULT '0',
  `sac` tinyint(1) DEFAULT '0',
  `display_symbol` tinyint(1) DEFAULT NULL,
  `symbol` varchar(50) DEFAULT NULL,
  `barcode_separator` varchar(2) NOT NULL DEFAULT '_',
  `barcode_img` tinyint(1) NOT NULL DEFAULT '1',
  `disable_editing` smallint(6) DEFAULT '90',
  `password_update_days` int(11) NOT NULL,
  `advance_booking_days` int(11) NOT NULL,
  `management_preference` int(11) NOT NULL,
  `management_booking_in_a_month` int(11) NOT NULL,
  UNIQUE KEY `setting_id` (`setting_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mcs_settings`
--

LOCK TABLES `mcs_settings` WRITE;
/*!40000 ALTER TABLE `mcs_settings` DISABLE KEYS */;
INSERT INTO `mcs_settings` VALUES (1,'mPOS-logo.png','mPOS-logo1.png','HolidayHome','english',10,'3.0.2.17',5,'default',1,0,'Asia/Kolkata',3000,3000,60,60,0,0,0,0,NULL,'smtp','/usr/sbin/sendmail','mail.mahiruho.com','holidayhome@mahiruho.com','1-1Xa3{^@f)a','587',NULL,NULL,'holidayhome@mahiruho.com',0,5,0,3,1,2,2,'.',',',0,1,0,1,'₹','_',1,0,31,120,30,5);
/*!40000 ALTER TABLE `mcs_settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mcs_state`
--

DROP TABLE IF EXISTS `mcs_state`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mcs_state` (
  `StCode` int(11) NOT NULL AUTO_INCREMENT,
  `StateName` varchar(150) DEFAULT NULL,
  PRIMARY KEY (`StCode`)
) ENGINE=MyISAM AUTO_INCREMENT=37 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mcs_state`
--

LOCK TABLES `mcs_state` WRITE;
/*!40000 ALTER TABLE `mcs_state` DISABLE KEYS */;
INSERT INTO `mcs_state` VALUES (1,'Andaman and Nicobar Island (UT)'),(2,'Andhra Pradesh'),(3,'Arunachal Pradesh'),(4,'Assam'),(5,'Bihar'),(6,'Chandigarh (UT)'),(7,'Chhattisgarh'),(8,'Dadra and Nagar Haveli (UT)'),(9,'Daman and Diu (UT)'),(10,'Delhi (NCT)'),(11,'Goa'),(12,'Gujarat'),(13,'Haryana'),(14,'Himachal Pradesh'),(15,'Jammu and Kashmir'),(16,'Jharkhand'),(17,'Karnataka'),(18,'Kerala'),(19,'Lakshadweep (UT)'),(20,'Madhya Pradesh'),(21,'Maharashtra'),(22,'Manipur'),(23,'Meghalaya'),(24,'Mizoram'),(25,'Nagaland'),(26,'Odisha'),(27,'Puducherry (UT)'),(28,'Punjab'),(29,'Rajastha'),(30,'Sikkim'),(31,'Tamil Nadu'),(32,'Telangana'),(33,'Tripura'),(34,'Uttarakhand'),(35,'Uttar Pradesh'),(36,'West Bengal');
/*!40000 ALTER TABLE `mcs_state` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mcs_submenu`
--

DROP TABLE IF EXISTS `mcs_submenu`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mcs_submenu` (
  `submenu_id` bigint(20) NOT NULL AUTO_INCREMENT,
  `menu_id` bigint(20) NOT NULL,
  `li_id` varchar(100) NOT NULL,
  `href` varchar(100) NOT NULL,
  `i_class` varchar(100) NOT NULL,
  `submenu_name` varchar(100) NOT NULL,
  `status` enum('Action','Not_Action') NOT NULL,
  `page_type` enum('Page','Model') NOT NULL,
  `menu_order` int(11) NOT NULL,
  `active` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`submenu_id`)
) ENGINE=InnoDB AUTO_INCREMENT=108 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mcs_submenu`
--

LOCK TABLES `mcs_submenu` WRITE;
/*!40000 ALTER TABLE `mcs_submenu` DISABLE KEYS */;
INSERT INTO `mcs_submenu` VALUES (31,4,'auth_create_user','admin/create_user','fa fa-user-plus','Add User/Customer','Not_Action','Page',1,1),(32,4,'auth_users','admin/users','fa fa-list','List Users/Customers','Not_Action','Page',2,1),(33,5,'facility_controller_create_facility','admin/facility/add','fa fa-plus-circle','New Item','Not_Action','Page',1,1),(34,5,'facility_controller_index','admin/facility','fa fa-list','List_Item','Not_Action','Page',2,1),(35,6,'category_controller_create_category','admin/category/add','fa fa-plus-circle','New_Room_Type','Not_Action','Page',1,1),(36,6,'category_controller_index','admin/category','fa fa-list','List_Room_Type','Not_Action','Page',2,1),(37,7,'hotel_controller_create_hotel','admin/hotel/add','fa fa-plus-circle','Add_Hotel','Not_Action','Page',3,1),(38,7,'hotel_controller_index','admin/hotel','fa fa-list','List_Hotel','Not_Action','Page',4,1),(39,5,'','admin/facility/update-facility','','Update_Facility','Action','Page',4,1),(40,5,'','admin/facility/delete-facility','','Delete_Facilty','Action','Page',3,1),(41,8,'offer_condition_controller_create_condition','admin/offer-condition/add','fa fa-plus-circle','New_Rule','Not_Action','Page',1,0),(42,8,'offer_condition_controller_index','admin/offer-condition','fa fa-list','List_Price_Rules','Not_Action','Page',2,0),(43,7,'hotel_controller_create_bed','admin/hotel/add-bed','fa fa-plus-circle','Add_Bed','Not_Action','Model',1,0),(44,7,'hotel_controller_list_bed','admin/hotel/list-bed','fa fa-list','List_Bed','Not_Action','Page',2,0),(45,9,'coupon_index','admin/coupon/list','fa fa-list','List_Coupons','Not_Action','Page',1,0),(46,9,'coupon_create','admin/coupon/create','fa fa-plus','Create_New_Coupon','Not_Action','Page',2,0),(47,10,'booking_controller_search_hotel','admin/booking/search','fa fa-building','Hotel Booking','Not_Action','Page',0,1),(48,7,'hotel_controller_list_room','admin/hotel/list-room','fa fa-list','List Room','Action','Page',5,1),(49,10,'booking_controller_index','admin/booking/list','fa fa-building','Booking List','Not_Action','Page',2,1),(50,4,'','admin/users/profile','','Edit User','Action','Page',3,1),(51,6,'','admin/category/update-category','','Edit Room Type','Action','Page',3,1),(52,6,'','admin/category/delete-category','','Delete Room Type','Action','Page',4,1),(53,6,'','admin/category/view-category','','View Room Type','Action','Page',5,1),(54,7,'','admin/hotel/update-hotel','','Edit Hotel','Action','Page',3,1),(55,7,'','admin/hotel/delete-hotel','','Delete Hotel','Action','Page',4,1),(56,7,'','admin/hotel/add-room','','Add Hotel Room','Action','Page',6,1),(57,7,'','admin/hotel/update-room','','Edit Hotel Room','Action','Page',7,1),(58,7,'','admin/hotel/delete-room','','Delete Hotel Room','Action','Page',8,1),(59,8,'','admin/offer-condition/update-condition','','Edit Price Rule','Action','Page',3,0),(60,8,'','admin/offer-condition/delete-condition','','Delete Price Rule','Action','Page',4,0),(61,9,'','admin/coupon/edit','','Edit Coupon','Action','Page',3,0),(62,9,'','admin/coupon/delete','','Delete Coupon','Action','Page',4,0),(63,9,'','admin/coupon/view','','View Coupon','Action','Page',5,0),(64,11,'amenities_add','admin/amenities/add','fa fa-plus-circle','Add_Amenity','Not_Action','Model',1,1),(65,11,'amenities_index','admin/amenities','fa fa-list','List Amenities','Not_Action','Page',2,1),(66,12,'userquery_controller_index','admin/query','fa fa-list','List Query','Not_Action','Page',1,1),(67,13,'expenses_index','admin/expenses','fa fa-list','List_Expenses','Not_Action','Page',1,1),(68,13,'expenses_add_expense','admin/expenses/add_expense','fa fa-plus-circle','Add_Expense','Not_Action','Model',2,1),(69,14,'setting_index','admin/setting','fa fa-cog','Setting','Not_Action','Page',0,1),(70,14,'setting_groups','admin/groups','fa fa-users','Groups','Not_Action','Page',1,1),(71,14,'setting_newgroup','admin/newgroup','fa fa-plus','New Group','Not_Action','Page',2,1),(72,10,'','admin/booking/checkin','','Hotel_Checkin','Action','Page',1,1),(73,10,'','admin/booking/checkout','','Hotel_Checkout','Action','Page',2,1),(74,10,'booking_controller_hotel','admin/booking/hotel','','Hotel Detail','Action','Page',0,1),(75,10,'','admin/booking/step1','','Booking Step 1','Action','Page',2,1),(76,10,'','admin/booking/finalstep','','Booking Final Review','Action','Page',2,1),(77,10,'','admin/booking/startpayment','','Collect payment','Action','Page',2,1),(78,10,'','admin/booking/generate_approval_request','','Generate Approval Request','Action','Page',2,1),(79,10,'','admin/booking/view','','Booking Detail','Action','Page',2,1),(80,10,'','admin/booking/cancel','','Cancel booking','Action','Page',2,1),(81,10,'','admin/booking/invoice','','Invoice','Action','Page',2,1),(82,10,'','admin/booking/sd-adjustment','','Caution Money Adjustment','Action','Page',2,1),(83,10,'','admin/booking/incomplete','','Process payment for incomplete booking','Action','Page',2,1),(84,10,'','admin/booking/booking-receipt','','Booking Receipt','Action','Page',2,1),(85,10,'','admin/booking/money-receipt','','Money Receipt','Action','Page',2,1),(88,10,'','admin/booking/approve','','Approve booking','Action','Page',2,1),(89,10,'','admin/booking/reject','','Reject booking','Action','Page',2,1),(90,15,'Ledger_new_group','admin/ledger/new-group','fa fa-plus-circle','New Ledger Group','Not_Action','Model',1,1),(91,15,'Ledger_groups','admin/ledger/groups','fa fa-list','Ledger Groups','Not_Action','Page',1,1),(92,15,'Ledger_index','admin/ledger','fa fa-list','Ledgers','Not_Action','Page',1,1),(93,15,'Ledger_add','admin/ledger/add','fa fa-plus','New Ledgers','Not_Action','Page',1,1),(94,16,'Purchase_index','admin/purchases','fa fa-list','List Purchases','Not_Action','Page',1,1),(95,16,'Purchase_add','admin/purchases/add','fa fa-plus','Add','Not_Action','Page',2,1),(96,17,'vouchers_journal','admin/vouchers/journal','fa fa-plus-circle','New Voucher','Not_Action','Page',1,1),(97,17,'vouchers_index','admin/vouchers','fa fa-list','List Vouchers','Not_Action','Page',1,1),(98,18,'reports_income_expenditure','admin/reports/income-expenditure','fa fa-plus-circle','Income Expenditure','Not_Action','Page',1,1),(99,18,'reports_receipts_payments','admin/reports/receipts-payments','fa fa-plus-circle','Receipts Payments','Not_Action','Page',2,1),(100,18,'reports_depreciation','admin/reports/depreciation','fa fa-plus-circle','Depreciation','Not_Action','Page',3,1),(101,18,'reports_balance_sheet','admin/reports/balance_sheet','fa fa-plus-circle','Balance Sheet','Not_Action','Page',3,1),(102,19,'documents_index','admin/documents','fa fa-plus-circle','Documents','Not_Action','Page',1,1),(103,19,'documents_new_document','admin/documents/new','fa fa-plus-circle','New Document','Not_Action','Page',2,1),(104,20,'backup_db_backup','admin/backup','fa fa-file-archive-o ','New Backup','Not_Action','Page',1,1),(105,20,'backup_db_restore','admin/restore','fa fa-folder-open-o ','Restore','Not_Action','Page',2,1),(106,4,'auth_sync_user','admin/sync_user','fa fa-user-plus','Sync User/Customer','Not_Action','Page',3,1),(107,4,'auth_log_files','admin/log_files','fa fa-star','Log Files','Not_Action','Page',4,1);
/*!40000 ALTER TABLE `mcs_submenu` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mcs_tax`
--

DROP TABLE IF EXISTS `mcs_tax`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mcs_tax` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `min_amount` decimal(11,2) NOT NULL,
  `max_amount` decimal(11,2) DEFAULT NULL,
  `effective_date` date NOT NULL,
  `expiry_date` date NOT NULL,
  `name` varchar(50) NOT NULL,
  `tax_percentage` decimal(11,2) NOT NULL,
  `client_id` int(11) NOT NULL,
  UNIQUE KEY `id` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mcs_tax`
--

LOCK TABLES `mcs_tax` WRITE;
/*!40000 ALTER TABLE `mcs_tax` DISABLE KEYS */;
INSERT INTO `mcs_tax` VALUES (1,0.00,1000.00,'2020-11-01','2021-03-31','GST upto 1000',0.00,1),(2,1000.00,7500.00,'2020-11-01','2021-03-31','GST upto 7500',12.00,1),(3,7500.00,NULL,'2020-11-01','2021-03-31','GST more than 7500',18.00,1);
/*!40000 ALTER TABLE `mcs_tax` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mcs_user_coupon`
--

DROP TABLE IF EXISTS `mcs_user_coupon`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mcs_user_coupon` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `coupon_code` varchar(200) NOT NULL,
  `create_date` datetime NOT NULL,
  `use_date` datetime NOT NULL,
  `valid_up_to` datetime NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mcs_user_coupon`
--

LOCK TABLES `mcs_user_coupon` WRITE;
/*!40000 ALTER TABLE `mcs_user_coupon` DISABLE KEYS */;
/*!40000 ALTER TABLE `mcs_user_coupon` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mcs_user_hotel`
--

DROP TABLE IF EXISTS `mcs_user_hotel`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mcs_user_hotel` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) NOT NULL,
  `hotel_id` bigint(20) NOT NULL,
  UNIQUE KEY `id` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=78 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mcs_user_hotel`
--

LOCK TABLES `mcs_user_hotel` WRITE;
/*!40000 ALTER TABLE `mcs_user_hotel` DISABLE KEYS */;
INSERT INTO `mcs_user_hotel` VALUES (12,77143,58),(13,77143,72),(27,24,1),(29,25,1),(31,12,1),(32,18,1),(33,5,1),(50,14,1),(51,20,1),(52,7,1),(53,26,1),(54,13,1),(56,19,1),(58,6,1),(63,16,1),(64,3,1),(65,22,1),(66,9,1),(67,15,1),(68,21,1),(69,8,1),(71,11,1),(72,17,1),(73,4,1),(74,23,1),(76,10,1),(77,36559,1);
/*!40000 ALTER TABLE `mcs_user_hotel` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mcs_user_logins`
--

DROP TABLE IF EXISTS `mcs_user_logins`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mcs_user_logins` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `company_id` int(11) DEFAULT NULL,
  `ip_address` varbinary(16) NOT NULL,
  `login` varchar(100) NOT NULL,
  `time` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=130 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mcs_user_logins`
--

LOCK TABLES `mcs_user_logins` WRITE;
/*!40000 ALTER TABLE `mcs_user_logins` DISABLE KEYS */;
INSERT INTO `mcs_user_logins` VALUES (1,8,NULL,'146.196.45.138','clerk','2021-02-10 17:42:39'),(2,1,NULL,'146.196.45.138','owner','2021-02-10 17:51:14'),(3,1,NULL,'146.196.46.39','owner','2021-02-11 04:08:58'),(4,1,NULL,'103.211.20.26','owner','2021-02-11 08:42:24'),(5,1,NULL,'146.196.44.194','owner','2021-02-11 10:05:36'),(6,1,NULL,'103.75.161.54','owner','2021-02-12 04:29:49'),(7,1,NULL,'103.75.161.54','owner','2021-02-12 14:51:29'),(8,1,NULL,'146.196.46.63','owner','2021-02-12 16:41:38'),(9,1,NULL,'103.151.156.188','owner','2021-02-13 16:09:39'),(10,1,NULL,'103.75.161.54','owner','2021-02-13 19:55:57'),(11,1,NULL,'103.75.161.54','owner','2021-02-14 07:29:33'),(12,1,NULL,'146.196.46.63','owner','2021-02-14 08:37:29'),(13,1,NULL,'202.8.119.252','owner','2021-02-14 09:58:34'),(14,1,NULL,'202.8.119.252','owner','2021-02-14 09:59:17'),(15,77144,NULL,'103.75.161.54','BELA','2021-02-14 09:59:46'),(16,1,NULL,'146.196.46.63','owner','2021-02-14 15:39:47'),(17,1,NULL,'146.196.46.63','owner','2021-02-15 05:05:16'),(18,1,NULL,'103.75.161.54','owner','2021-02-15 08:11:48'),(19,1,NULL,'103.75.161.54','owner','2021-02-15 16:08:55'),(20,77144,NULL,'103.75.161.54','BELA','2021-02-15 16:48:15'),(21,1,NULL,'103.75.161.54','owner','2021-02-15 16:53:29'),(22,77144,NULL,'103.75.161.54','BELA','2021-02-15 17:24:34'),(23,1,NULL,'103.75.161.54','owner','2021-02-16 19:52:07'),(24,1,NULL,'103.75.161.54','owner','2021-02-17 06:13:14'),(25,1,NULL,'146.196.46.63','owner','2021-02-17 06:26:05'),(26,1,NULL,'116.193.141.233','owner','2021-02-17 13:47:00'),(27,1,NULL,'103.75.161.54','owner','2021-02-17 15:32:23'),(28,1,NULL,'103.151.156.31','owner','2021-02-17 17:44:20'),(29,1,NULL,'146.196.46.63','owner','2021-02-17 17:54:25'),(30,1,NULL,'146.196.46.63','owner','2021-02-18 04:07:48'),(31,1,NULL,'103.75.161.54','owner','2021-02-18 06:08:09'),(32,1,NULL,'103.75.161.54','owner','2021-02-18 11:50:25'),(33,1,NULL,'146.196.46.63','owner','2021-02-18 13:19:21'),(34,1,NULL,'146.196.46.63','owner','2021-02-18 13:45:57'),(35,1,NULL,'146.196.46.63','owner','2021-02-18 13:46:37'),(36,1,NULL,'146.196.46.63','owner','2021-02-19 05:40:56'),(37,2,NULL,'146.196.46.63','gaurav','2021-02-19 05:43:08'),(38,2,NULL,'146.196.46.63','gaurav','2021-02-19 05:44:07'),(39,1,NULL,'146.196.46.63','owner','2021-02-19 06:31:01'),(40,1,NULL,'157.40.101.194','owner','2021-02-19 08:08:57'),(41,2,NULL,'146.196.46.63','gaurav','2021-02-19 11:48:25'),(42,1,NULL,'146.196.46.63','owner','2021-02-19 15:39:21'),(43,1,NULL,'146.196.44.167','owner','2021-03-01 17:11:49'),(44,1,NULL,'103.75.161.54','owner','2021-03-01 19:56:10'),(45,1,NULL,'103.249.4.225','owner','2021-03-02 05:47:12'),(46,1,NULL,'103.75.161.54','owner','2021-03-02 05:48:07'),(47,1,NULL,'146.196.45.55','owner','2021-03-07 04:53:07'),(48,1,NULL,'116.193.141.159','owner','2021-03-08 06:38:49'),(49,1,NULL,'146.196.45.150','owner','2021-03-12 16:05:05'),(50,1,NULL,'103.151.156.61','owner','2021-03-16 14:46:39'),(51,1,NULL,'103.77.45.66','owner','2021-03-17 13:54:55'),(52,1,NULL,'103.77.45.66','owner','2021-03-18 14:15:54'),(53,1,NULL,'103.151.156.61','owner','2021-03-18 15:26:46'),(54,1,NULL,'103.77.45.66','owner','2021-03-19 14:47:19'),(55,1,NULL,'103.77.45.157','owner','2021-03-20 16:14:56'),(56,1,NULL,'103.211.20.188','owner','2021-03-25 17:24:31'),(57,1,NULL,'103.211.20.188','owner','2021-03-26 08:24:20'),(58,1,NULL,'103.211.20.72','owner','2021-03-26 14:20:13'),(59,1,NULL,'103.77.45.116','owner','2021-03-26 14:39:42'),(60,1,NULL,'103.77.45.111','owner','2021-03-27 14:51:03'),(61,1,NULL,'103.151.156.198','owner','2021-03-30 06:06:18'),(62,1,NULL,'103.77.45.111','owner','2021-03-30 07:08:12'),(63,1,NULL,'103.249.4.154','owner','2021-03-30 08:11:01'),(64,1,NULL,'103.77.45.111','owner','2021-03-30 15:40:33'),(65,1,NULL,'103.151.156.81','owner','2021-03-31 16:35:32'),(66,1,NULL,'146.196.45.159','owner','2021-04-01 07:46:53'),(67,1,NULL,'103.77.45.111','owner','2021-04-01 14:55:31'),(68,1,NULL,'103.211.20.162','owner','2021-04-01 15:46:14'),(69,1,NULL,'116.193.141.231','owner','2021-04-03 06:04:39'),(70,1,NULL,'103.77.45.75','owner','2021-04-03 15:41:25'),(71,1,NULL,'116.193.141.100','owner','2021-04-03 17:30:16'),(72,1,NULL,'146.196.47.196','owner','2021-04-04 16:42:05'),(73,1,NULL,'116.193.141.100','owner','2021-04-05 07:15:37'),(74,1,NULL,'103.249.4.195','owner','2021-04-08 07:24:42'),(75,1,NULL,'103.211.20.55','owner','2021-04-08 16:30:42'),(76,1,NULL,'103.211.20.55','owner','2021-04-09 04:12:39'),(77,1,NULL,'103.211.20.112','owner','2021-04-09 16:54:39'),(78,1,NULL,'146.196.44.212','owner','2021-04-11 16:47:18'),(79,1,NULL,'103.249.4.195','owner','2021-04-11 23:00:44'),(80,1,NULL,'146.196.47.122','owner','2021-04-12 06:14:10'),(81,1,NULL,'103.151.156.20','owner','2021-04-12 11:15:40'),(82,1,NULL,'103.151.156.20','owner','2021-04-13 07:09:02'),(83,1,NULL,'103.249.4.195','owner','2021-04-13 11:16:36'),(84,1,NULL,'103.151.156.20','owner','2021-04-13 12:58:53'),(85,1,NULL,'103.151.156.20','owner','2021-04-13 17:48:42'),(86,1,NULL,'146.196.45.204','owner','2021-04-14 07:03:07'),(87,1,NULL,'103.77.45.112','owner','2021-04-14 14:31:10'),(88,1,NULL,'103.211.20.115','owner','2021-04-14 17:32:25'),(89,1,NULL,'103.211.20.115','owner','2021-04-15 04:58:14'),(90,1,NULL,'116.193.141.224','owner','2021-04-15 06:10:55'),(91,1,NULL,'103.77.138.61','owner','2021-04-15 13:21:27'),(92,1,NULL,'116.193.141.224','owner','2021-04-15 13:23:48'),(93,1,NULL,'116.193.141.224','owner','2021-04-15 15:26:24'),(94,1,NULL,'157.40.230.67','owner','2021-04-15 15:28:54'),(95,1,NULL,'223.191.58.87','owner','2021-04-15 15:42:47'),(96,1,NULL,'223.191.58.87','owner','2021-04-15 15:45:07'),(97,1,NULL,'157.40.245.150','owner','2021-04-20 06:30:35'),(98,1,NULL,'146.196.45.214','owner','2021-04-20 06:39:18'),(99,1,NULL,'103.249.4.162','owner','2021-04-20 07:19:43'),(100,1,NULL,'116.193.141.31','owner','2021-04-20 15:32:19'),(101,1,NULL,'146.196.46.47','owner','2021-04-21 16:59:41'),(102,1,NULL,'103.77.45.91','owner','2021-04-23 14:58:35'),(103,1,NULL,'146.196.44.98','owner','2021-04-27 16:29:44'),(104,1,NULL,'103.77.45.159','owner','2021-04-29 16:00:35'),(105,1,NULL,'146.196.46.36','owner','2021-04-29 16:54:25'),(106,1,NULL,'103.77.45.115','owner','2021-04-30 05:41:44'),(107,1,NULL,'146.196.46.36','owner','2021-04-30 06:25:27'),(108,1,NULL,'146.196.46.36','owner','2021-04-30 08:42:41'),(109,1,NULL,'146.196.47.48','owner','2021-04-30 14:37:17'),(110,1,NULL,'103.77.45.177','owner','2021-04-30 16:24:48'),(111,1,NULL,'146.196.46.28','owner','2021-05-01 09:48:18'),(112,1,NULL,'103.77.45.177','owner','2021-05-01 14:28:19'),(113,1,NULL,'103.77.45.90','owner','2021-05-05 16:07:28'),(114,1,NULL,'103.211.20.145','owner','2021-05-05 16:50:08'),(115,1,NULL,'146.196.44.86','owner','2021-05-06 04:44:15'),(116,1,NULL,'146.196.44.86','owner','2021-05-06 09:36:52'),(117,1,NULL,'146.196.44.86','owner','2021-05-06 16:28:17'),(118,1,NULL,'146.196.44.86','owner','2021-05-07 08:05:35'),(119,1,NULL,'103.77.45.90','owner','2021-05-07 14:54:26'),(120,1,NULL,'146.196.46.82','owner','2021-05-08 06:00:48'),(121,1,NULL,'146.196.45.142','owner','2021-05-08 13:22:25'),(122,1,NULL,'103.77.45.30','owner','2021-05-08 14:48:23'),(123,1,NULL,'116.193.141.173','owner','2021-05-09 06:22:49'),(124,1,NULL,'103.77.45.30','owner','2021-05-09 15:03:08'),(125,1,NULL,'103.77.45.30','owner','2021-05-10 14:40:25'),(126,1,NULL,'103.151.156.222','owner','2021-05-10 15:21:12'),(127,1,NULL,'103.151.156.222','owner','2021-05-11 05:15:41'),(128,1,NULL,'146.196.44.106','owner','2021-05-11 14:20:10'),(129,1,NULL,'103.151.156.52','owner','2021-05-12 08:44:58');
/*!40000 ALTER TABLE `mcs_user_logins` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mcs_usercoupon`
--

DROP TABLE IF EXISTS `mcs_usercoupon`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mcs_usercoupon` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `coupon_id` varchar(100) NOT NULL,
  `user_id` int(11) NOT NULL,
  `client_id` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mcs_usercoupon`
--

LOCK TABLES `mcs_usercoupon` WRITE;
/*!40000 ALTER TABLE `mcs_usercoupon` DISABLE KEYS */;
/*!40000 ALTER TABLE `mcs_usercoupon` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mcs_users_query`
--

DROP TABLE IF EXISTS `mcs_users_query`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mcs_users_query` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `token_id` varchar(30) NOT NULL,
  `user_id` int(11) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `contact` bigint(10) NOT NULL,
  `create_date` datetime NOT NULL,
  `update_date` datetime NOT NULL,
  `update_by` int(10) NOT NULL,
  `status` enum('Open','Close') NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=54 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mcs_users_query`
--

LOCK TABLES `mcs_users_query` WRITE;
/*!40000 ALTER TABLE `mcs_users_query` DISABLE KEYS */;
INSERT INTO `mcs_users_query` VALUES (44,'OHEAWZL3O3',51,'Test','Testa','xyz@gmail.com',1234567890,'2020-04-21 18:52:16','2020-04-24 17:31:23',0,'Close'),(45,'EOALZOEAO6',0,'Rahul','Das','kng.rd.rahul786@gmail.com',8981481176,'2020-04-22 17:36:19','0000-00-00 00:00:00',0,'Open'),(46,'ZOSA3OSWWS',51,'Rahul','Das','xyz@gmail.com',8981481176,'2020-04-22 17:39:41','0000-00-00 00:00:00',0,'Open'),(47,'6W3L3LOH6',0,'Rahul','Das','kng.rd.rahul786@gmail.com',8981481176,'2020-04-24 17:08:06','0000-00-00 00:00:00',0,'Open'),(48,'S3OLE6LHH',0,'Rahul','Das','kng.rd.rahul786@gmail.com',8981481176,'2020-04-24 17:08:18','2020-04-24 17:17:16',0,'Open'),(49,'6HSSL6AW6O',48,'PAYEL','BHATTACHERJEE','payel@gmail.com',9830123456,'2020-05-30 01:40:02','0000-00-00 00:00:00',0,'Open'),(50,'AO3ZL6SH',49,'Text','xyz','test@gmail.com',1234567890,'2020-06-01 13:02:50','0000-00-00 00:00:00',0,'Open'),(51,'6WEHAZSLW',45,'XYZ','XYZ','hjyznwwdzs_1583316828@tfbnw.net',1234567890,'2020-06-01 13:07:57','2020-06-01 14:01:10',0,'Close'),(52,'ELAHZHLHA',45,'XYZ','XYZ','hjyznwwdzs_1583316828@tfbnw.net',1234567890,'2020-06-01 13:42:07','2020-06-02 15:56:29',0,'Open'),(53,'AZHHZZHLH6',45,'William','Wongsen','hjyznwwdzs_1583316828@tfbnw.net',1234567890,'2020-06-01 13:55:44','0000-00-00 00:00:00',0,'Open');
/*!40000 ALTER TABLE `mcs_users_query` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mcs_users_query_msg`
--

DROP TABLE IF EXISTS `mcs_users_query_msg`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mcs_users_query_msg` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `query_id` int(11) NOT NULL,
  `token_id` varchar(30) NOT NULL,
  `query` text NOT NULL,
  `upd_file` varchar(100) NOT NULL,
  `create_date` datetime NOT NULL,
  `create_by` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=65 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mcs_users_query_msg`
--

LOCK TABLES `mcs_users_query_msg` WRITE;
/*!40000 ALTER TABLE `mcs_users_query_msg` DISABLE KEYS */;
INSERT INTO `mcs_users_query_msg` VALUES (10,44,'OHEAWZL3O3','This is only for test','3143320200424170818.jpg','2020-04-21 18:52:16',0),(46,44,'OHEAWZL3O3','<p>Hello</p>','','2020-04-21 20:35:44',1),(47,45,'EOALZOEAO6','adsfasfasdfasdf','','2020-04-22 17:36:19',0),(48,46,'ZOSA3OSWWS','dfgdgsdgfsdgsd','','2020-04-22 17:39:41',0),(50,44,'OHEAWZL3O3','Test from user side.','','2020-04-22 18:40:57',0),(51,47,'6W3L3LOH6','fgdgdfg','1079420200424170806.xlsx','2020-04-24 17:08:06',0),(52,48,'S3OLE6LHH','fgdgdfg','3143320200424170818.jpg','2020-04-24 17:08:18',0),(53,48,'S3OLE6LHH','<p>dfgsdgfdsgfdsf</p>','6299120200424171716.jpg','2020-04-24 17:17:16',1),(54,44,'OHEAWZL3O3','cvdgdsfgsdgdfs','','2020-04-24 17:21:34',0),(55,44,'OHEAWZL3O3','sdsfsdfsdf','1466620200424172257.jpg','2020-04-24 17:22:57',0),(56,49,'6HSSL6AW6O','TESTING MY QUERY FUNCTIONALITY.','','2020-05-30 01:40:02',0),(57,50,'AO3ZL6SH','dfgsdgfsdgfsdfg','9077420200601130250.jpg','2020-06-01 13:02:50',0),(58,51,'6WEHAZSLW','test query','3377620200601130757.jpg','2020-06-01 13:07:57',0),(59,51,'6WEHAZSLW','<p>ghdfhdhdfhg</p>','','2020-06-01 13:34:25',1),(60,51,'6WEHAZSLW','gdhdfghdghfdfgh','','2020-06-01 13:40:34',0),(61,52,'ELAHZHLHA','dssdfgdsgfdsgf','','2020-06-01 13:42:07',0),(62,53,'AZHHZZHLH6','Test Now','','2020-06-01 13:55:44',0),(63,52,'ELAHZHLHA','<p>test</p>','','2020-06-02 15:51:02',1),(64,52,'ELAHZHLHA','hello','','2020-06-02 15:56:29',0);
/*!40000 ALTER TABLE `mcs_users_query_msg` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tags`
--

DROP TABLE IF EXISTS `tags`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tags` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `slug` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `meta_keyword` text COLLATE utf8_unicode_ci NOT NULL,
  `meta_description` text COLLATE utf8_unicode_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00',
  `updated_at` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tags`
--

LOCK TABLES `tags` WRITE;
/*!40000 ALTER TABLE `tags` DISABLE KEYS */;
/*!40000 ALTER TABLE `tags` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2021-05-12  8:45:14
