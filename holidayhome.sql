-- phpMyAdmin SQL Dump
-- version 4.8.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 13, 2020 at 02:46 PM
-- Server version: 10.1.36-MariaDB
-- PHP Version: 5.6.38

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `holidayhome`
--
CREATE DATABASE IF NOT EXISTS `holidayhome` DEFAULT CHARACTER SET latin1 COLLATE latin1_swedish_ci;
USE `holidayhome`;

DELIMITER $$
--
-- Procedures
--
DROP PROCEDURE IF EXISTS `forwarded_task`$$
CREATE DEFINER=`mahiruho`@`localhost` PROCEDURE `forwarded_task` (IN `usr` INT(11))  NO SQL
BEGIN
    DECLARE v_finished INTEGER DEFAULT 0 ; DECLARE v_email VARCHAR(100) DEFAULT "" ;
        DECLARE t_id integer; DECLARE t_date varchar(50); DECLARE t_entry_date datetime; DECLARE t_file_id varchar(20) DEFAULT ""; DECLARE visitor_name varchar(100); DECLARE visitor_mobile varchar(20); DECLARE from_id integer(10); DECLARE from_name varchar(100);
        DECLARE to_id integer(11); declare to_name varchar(100); DECLARE t_status varchar(10); DECLARE t_level integer(10);
        DECLARE currently varchar(100) DEFAULT '';
        DECLARE tmv_id integer(11);
        DECLARE t_task_status varchar(10);
        DECLARE csr CURSOR FOR
    (SELECT
    t.`id`,
    DATE_FORMAT(t.date, '%d/%m/%Y') AS DATE,
    `file_id`,
    `mcs_visitors`.`name`,
    `mcs_visitors`.`mobile`,
    mcs_task_movement.from_user_id,
    `mcs_task_movement`.`from_user_name`,
    mcs_task_movement.to_user_id,
    `mcs_task_movement`.`to_user_name`,
    mcs_task_movement.status,
     mcs_task_movement.level,
     mcs_task_movement.id as tm_id,
     mcs_task_movement.entry_date,
     t.status as task_status
FROM
    `mcs_tasks` t
LEFT JOIN `mcs_visitors` ON `mcs_visitors`.`id` = t.`visitor_id`

LEFT JOIN `mcs_task_movement` ON (`mcs_task_movement`.`task_id` = t.`id`)
WHERE
     t.canceled = 0 AND
     mcs_task_movement.canceled = 0 and
    `mcs_task_movement`.`from_user_id` = usr  and mcs_task_movement.entry_date = (SELECT max(mcs_task_movement.entry_date) FROM mcs_task_movement WHERE mcs_task_movement.task_id = t.id and mcs_task_movement.from_user_id = usr and mcs_task_movement.canceled=0) order by mcs_task_movement.entry_date desc,mcs_task_movement.id desc);
        
        DECLARE CONTINUE HANDLER FOR NOT FOUND SET v_finished = 1 ;
   TRUNCATE TABLE f_tasks;
    OPEN csr ;
    get_email: LOOP
    
    FETCH csr
INTO t_id,t_date,t_file_id,visitor_name,visitor_mobile,from_id,from_name,to_id,to_name,t_status,t_level,tmv_id,t_entry_date,t_task_status ;
IF v_finished = 1 THEN LEAVE get_email ;
END IF ;





IF to_id is null THEN
	set from_name = 'N/A';
    set to_name = 'N/A';
	set currently = 'Your Desk';
    set t_status = 'NEW';
    
    
ELSE
	if t_level = 1 THEN
    	set from_name = 'N/A';
        
    ELSE
    	SELECT from_user_name into from_name from mcs_task_movement where level = t_level - 1 AND mcs_task_movement.task_id = t_id and mcs_task_movement.to_user_id = from_id and canceled=0;
        
   	end IF;
    if t_status = 'pending' || t_status='rejected' THEN 
	        set currently = 'Your desk';
        ELSEIF t_status = 'accepted' THEN
        	set currently = to_name;
        ELSE 
        SELECT ( CASE when mcs_task_movement.status = 'accepted' THEN mcs_task_movement.to_user_name ELSE mcs_task_movement.from_user_name END) into currently FROM `mcs_task_movement` WHERE task_id = t_id and canceled=0 and mcs_task_movement.level = (SELECT max(level) FROM mcs_task_movement WHERE task_id=t_id and mcs_task_movement.canceled=0);
    	  
        END IF;
END IF;
IF t_task_status = 'closed' THEN
	set t_status = 'CLOSED';
END IF;

INSERT INTO f_tasks VALUES(t_id,t_file_id,visitor_name,visitor_mobile,from_name,to_name,currently,t_status,t_entry_date,tmv_id);

END LOOP get_email ;
CLOSE csr ;
set v_finished=0;
CREATE or REPLACE VIEW mcs_fwd_task as 
SELECT * from f_tasks;


END$$

--
-- Functions
--
DROP FUNCTION IF EXISTS `DELETE_DOUBLE_SPACES`$$
CREATE DEFINER=`mahiruho`@`localhost` FUNCTION `DELETE_DOUBLE_SPACES` (`str` VARCHAR(255)) RETURNS VARCHAR(255) CHARSET latin1 BEGIN
 while instr(str, '  ') > 0 do
 set str = replace(str, '  ', ' ');
 end while;
 return trim(str);
END$$

DROP FUNCTION IF EXISTS `ExtractNumber`$$
CREATE DEFINER=`mahiruho`@`localhost` FUNCTION `ExtractNumber` (`in_string` VARCHAR(50)) RETURNS INT(11) NO SQL
BEGIN
    DECLARE ctrNumber varchar(50);
    DECLARE finNumber varchar(50) default ' ';
    DECLARE sChar varchar(2);
    DECLARE inti INTEGER default 1;

    IF length(in_string) > 0 THEN    
        WHILE(inti <= length(in_string)) DO
            SET sChar= SUBSTRING(in_string,inti,1);
            SET ctrNumber= FIND_IN_SET(sChar,'0,1,2,3,4,5,6,7,8,9');

            IF ctrNumber > 0 THEN
               SET finNumber=CONCAT(finNumber,sChar);
            ELSE
               SET finNumber=CONCAT(finNumber,'');
            END IF;
            SET inti=inti+1;
        END WHILE;
        RETURN CAST(finNumber AS UNSIGNED) ;
    ELSE
        RETURN 0;
    END IF;

END$$

DROP FUNCTION IF EXISTS `regex_replace`$$
CREATE DEFINER=`mahiruho`@`localhost` FUNCTION `regex_replace` (`pattern` VARCHAR(1000), `replacement` VARCHAR(1000), `original` VARCHAR(1000)) RETURNS VARCHAR(1000) CHARSET latin1 BEGIN 
 DECLARE temp VARCHAR(1000); 
 DECLARE ch VARCHAR(1); 
 DECLARE i INT;
 SET i = 1;
 SET temp = '';
 IF original REGEXP pattern THEN 
  loop_label: LOOP 
   IF i>CHAR_LENGTH(original) THEN
    LEAVE loop_label;  
   END IF;
   SET ch = SUBSTRING(original,i,1);
   IF NOT ch REGEXP pattern THEN
    SET temp = CONCAT(temp,ch);
   ELSE
    SET temp = CONCAT(temp,replacement);
   END IF;
   SET i=i+1;
  END LOOP;
 ELSE
  SET temp = original;
 END IF;
 RETURN temp;
END$$

DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `mcs_amenities`
--

DROP TABLE IF EXISTS `mcs_amenities`;
CREATE TABLE IF NOT EXISTS `mcs_amenities` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `amenity_name` varchar(20) NOT NULL,
  `description` text NOT NULL,
  `create_date` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  `update_date` datetime NOT NULL,
  `updated_by` int(11) NOT NULL,
  `client_id` int(11) NOT NULL,
  UNIQUE KEY `id` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `mcs_amenities`
--

INSERT INTO `mcs_amenities` (`id`, `amenity_name`, `description`, `create_date`, `created_by`, `update_date`, `updated_by`, `client_id`) VALUES
(1, 'Swimming Pool', '', '2020-02-12 00:00:00', 1, '2020-02-12 00:00:00', 1, 1),
(2, 'Gym', '', '2020-02-12 00:00:00', 1, '2020-02-12 00:00:00', 1, 1),
(3, 'Car Parking', '', '2020-02-12 00:00:00', 1, '2020-02-12 00:00:00', 1, 1),
(4, 'Pick Up & Drop', '', '2020-02-12 00:00:00', 1, '2020-02-12 00:00:00', 1, 1),
(5, 'Doctor On Call', '', '2020-02-12 00:00:00', 1, '2020-02-12 00:00:00', 1, 1),
(6, 'Bar', '', '2020-02-13 00:00:00', 1, '2020-02-13 00:00:00', 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `mcs_bed`
--

DROP TABLE IF EXISTS `mcs_bed`;
CREATE TABLE IF NOT EXISTS `mcs_bed` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `bed_name` varchar(50) NOT NULL,
  `create_date` datetime NOT NULL,
  `create_by` int(11) NOT NULL,
  `client_id` int(11) NOT NULL,
  `update_by` int(11) NOT NULL,
  `update_date` datetime NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `mcs_bed`
--

INSERT INTO `mcs_bed` (`id`, `bed_name`, `create_date`, `create_by`, `client_id`, `update_by`, `update_date`) VALUES
(3, 'King Size', '2020-02-03 19:19:16', 1, 1, 1, '2020-02-04 12:11:30'),
(4, 'Double Bed', '2020-02-04 12:22:51', 1, 1, 1, '2020-02-04 12:23:06'),
(6, 'King Size', '2020-02-04 14:08:45', 23, 2, 23, '2020-02-04 14:08:45'),
(7, 'Double bed', '2020-02-04 14:11:33', 23, 2, 23, '2020-02-04 14:12:15');

-- --------------------------------------------------------

--
-- Table structure for table `mcs_booking`
--

DROP TABLE IF EXISTS `mcs_booking`;
CREATE TABLE IF NOT EXISTS `mcs_booking` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` varchar(20) NOT NULL,
  `user_id` int(11) NOT NULL,
  `hotel_id` int(11) NOT NULL,
  `status` enum('Booked','Hold','Canceled') NOT NULL,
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
  `coupon_id` bigint(20) NOT NULL,
  `client_id` int(11) NOT NULL,
  `create_date` datetime NOT NULL,
  `create_by` int(11) NOT NULL,
  `update_date` datetime NOT NULL,
  `update_by` int(11) NOT NULL,
  `checkout_status` enum('No','Yes','','') NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `mcs_booking`
--

INSERT INTO `mcs_booking` (`id`, `order_id`, `user_id`, `hotel_id`, `status`, `from_date`, `to_date`, `tax_percentage`, `total_room_amount`, `tax_amount`, `additional_tax`, `total_amount`, `coupon_discount`, `discount_amount`, `gross_amount`, `coupon_id`, `client_id`, `create_date`, `create_by`, `update_date`, `update_by`, `checkout_status`) VALUES
(16, 'IUeLm1585734612', 45, 39, 'Booked', '2020-05-24 10:00:00', '2020-05-30 09:00:00', 0, 50400.00, 6048.00, 1033.50, 50200.00, 200.00, 0.50, 57281.00, 5, 1, '2020-04-01 15:20:12', 45, '2020-04-01 15:20:12', 45, 'No'),
(17, '8CFB41585734889', 45, 39, 'Booked', '2020-05-24 10:00:00', '2020-05-30 09:00:00', 0, 21600.00, 2592.00, 457.50, 21400.00, 200.00, 0.50, 24449.00, 5, 1, '2020-04-01 15:24:49', 45, '2020-04-01 15:24:49', 45, 'No'),
(18, '8bPsl1585745634', 39, 39, 'Booked', '2020-04-01 10:00:00', '2020-04-02 09:00:00', 0, 12000.00, 1440.00, 265.50, 11800.00, 200.00, 0.50, 13505.00, 5, 1, '2020-04-01 18:23:54', 1, '2020-04-01 18:23:54', 1, 'No'),
(19, '6mbuX1585746272', 39, 39, 'Hold', '2020-04-12 10:00:00', '2020-04-18 09:00:00', 0, 72000.00, 8640.00, 1465.50, 71800.00, 200.00, 0.50, 81905.00, 5, 1, '2020-04-01 18:34:32', 1, '2020-04-01 18:34:32', 1, 'No'),
(20, 'EhSOj1585818153', 39, 39, 'Booked', '2020-04-05 10:00:00', '2020-04-07 09:00:00', 0, 4800.00, 576.00, 121.50, 4600.00, 200.00, 0.50, 5297.00, 5, 1, '2020-04-02 14:32:33', 1, '2020-04-02 14:32:33', 1, 'Yes');

-- --------------------------------------------------------

--
-- Table structure for table `mcs_booking_extra_expances`
--

DROP TABLE IF EXISTS `mcs_booking_extra_expances`;
CREATE TABLE IF NOT EXISTS `mcs_booking_extra_expances` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `booking_id` int(11) NOT NULL,
  `room_id` int(11) NOT NULL,
  `description` varchar(255) NOT NULL,
  `price` float(20,2) NOT NULL,
  `create_by` int(11) NOT NULL,
  `create_date` datetime NOT NULL,
  `client_id` int(11) NOT NULL,
  `rate` float(20,2) NOT NULL,
  `gst` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `order_date` datetime NOT NULL,
  `update_by` int(11) NOT NULL,
  `update_date` datetime NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `mcs_booking_extra_expances`
--

INSERT INTO `mcs_booking_extra_expances` (`id`, `booking_id`, `room_id`, `description`, `price`, `create_by`, `create_date`, `client_id`, `rate`, `gst`, `quantity`, `order_date`, `update_by`, `update_date`) VALUES
(7, 20, 41, 'Rice', 0.00, 1, '2020-04-07 17:43:41', 1, 200.00, 5, 1, '2020-04-07 17:32:00', 0, '0000-00-00 00:00:00'),
(8, 20, 41, 'Bread', 0.00, 1, '2020-04-07 17:43:41', 1, 123.50, 12, 2, '2020-04-07 17:32:00', 0, '0000-00-00 00:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `mcs_booking_payment`
--

DROP TABLE IF EXISTS `mcs_booking_payment`;
CREATE TABLE IF NOT EXISTS `mcs_booking_payment` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `booking_id` int(11) NOT NULL,
  `amount` float(20,2) NOT NULL,
  `payment_mode` enum('cash','razorpay','paytm') NOT NULL,
  `payment_order_id` varchar(30) NOT NULL COMMENT 'razorpay_order_id, paytm_order_id',
  `transaction_id` varchar(30) NOT NULL COMMENT 'razorpay_payment_id, paytm transaction id',
  `failed` tinyint(1) NOT NULL DEFAULT '0',
  `response` text NOT NULL,
  `create_by` int(11) NOT NULL,
  `create_date` datetime NOT NULL,
  `update_by` int(11) NOT NULL,
  `update_date` datetime NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `mcs_booking_payment`
--

INSERT INTO `mcs_booking_payment` (`id`, `booking_id`, `amount`, `payment_mode`, `payment_order_id`, `transaction_id`, `failed`, `response`, `create_by`, `create_date`, `update_by`, `update_date`) VALUES
(1, 1, 2561.00, 'razorpay', 'order_EWr8mvB1dkQTAt', 'pay_EWr8xmQQBFfgOz', 0, 'a:5:{s:8:\"order_id\";s:15:\"7guMk1585227638\";s:6:\"amount\";s:4:\"2561\";s:19:\"razorpay_payment_id\";s:18:\"pay_EWr8xmQQBFfgOz\";s:17:\"razorpay_order_id\";s:20:\"order_EWr8mvB1dkQTAt\";s:18:\"razorpay_signature\";s:64:\"7d1282f038239b8f1e7359bd3f40634e3fde63baa0bde8cb56ba2e9bfa4a122a\";}', 1, '2020-03-26 18:30:52', 1, '2020-03-26 18:30:52'),
(2, 2, 254273.00, 'razorpay', 'order_EYRimEjqFHMJ7i', 'pay_EYRj65zhApAR7F', 0, 'a:5:{s:8:\"order_id\";s:15:\"UY6Xj1585574801\";s:6:\"amount\";s:6:\"254273\";s:19:\"razorpay_payment_id\";s:18:\"pay_EYRj65zhApAR7F\";s:17:\"razorpay_order_id\";s:20:\"order_EYRimEjqFHMJ7i\";s:18:\"razorpay_signature\";s:64:\"dce9d136455f1603e0036bb485374ae431c475f05c62fa291466f114b277da6d\";}', 45, '2020-03-30 18:57:03', 45, '2020-03-30 18:57:03'),
(3, 3, 1273.00, 'razorpay', 'order_EYRlnNhC0K959H', 'pay_EYRlz7JzgY7xp5', 0, 'a:5:{s:8:\"order_id\";s:15:\"0AxZO1585574972\";s:6:\"amount\";s:4:\"1273\";s:19:\"razorpay_payment_id\";s:18:\"pay_EYRlz7JzgY7xp5\";s:17:\"razorpay_order_id\";s:20:\"order_EYRlnNhC0K959H\";s:18:\"razorpay_signature\";s:64:\"b20907dc79532514ee95f72437369ef54c90b40f7e090ed98202e00a4c7507b9\";}', 45, '2020-03-30 18:59:47', 45, '2020-03-30 18:59:47'),
(4, 4, 12137.00, 'razorpay', 'order_EYRpiFFw9wvsvB', 'pay_EYRpyUB3nboTKl', 0, 'a:5:{s:8:\"order_id\";s:15:\"j3Jw71585575195\";s:6:\"amount\";s:5:\"12137\";s:19:\"razorpay_payment_id\";s:18:\"pay_EYRpyUB3nboTKl\";s:17:\"razorpay_order_id\";s:20:\"order_EYRpiFFw9wvsvB\";s:18:\"razorpay_signature\";s:64:\"c04e82b26216a006d8fad29c890d2af0dd0894608861a881f8f8ecfe68f166e0\";}', 1, '2020-03-30 19:03:35', 1, '2020-03-30 19:03:35'),
(5, 5, 49073.00, 'cash', '', '', 0, '', 1, '2020-03-31 16:31:48', 1, '0000-00-00 00:00:00'),
(6, 6, 5297.00, 'cash', '', '', 0, '', 1, '2020-03-31 16:32:55', 1, '0000-00-00 00:00:00'),
(7, 7, 8033.00, 'razorpay', 'order_EYoCwaVXDk7nXc', 'pay_EYoD9NVSBLWtHO', 0, 'a:5:{s:8:\"order_id\";s:15:\"vOwrk1585653990\";s:6:\"amount\";s:4:\"8033\";s:19:\"razorpay_payment_id\";s:18:\"pay_EYoD9NVSBLWtHO\";s:17:\"razorpay_order_id\";s:20:\"order_EYoCwaVXDk7nXc\";s:18:\"razorpay_signature\";s:64:\"b5b4c49f8656ac501274ad087a3194cc59862eb27c34278bf83ecabf7117c7c6\";}', 45, '2020-03-31 16:56:47', 45, '2020-03-31 16:56:47'),
(8, 8, 57281.00, 'razorpay', 'order_EYoDsXNxFGfDGE', 'pay_EYoDzB5kscMzTR', 0, 'a:5:{s:8:\"order_id\";s:15:\"VhEgv1585654043\";s:6:\"amount\";s:5:\"57281\";s:19:\"razorpay_payment_id\";s:18:\"pay_EYoDzB5kscMzTR\";s:17:\"razorpay_order_id\";s:20:\"order_EYoDsXNxFGfDGE\";s:18:\"razorpay_signature\";s:64:\"8b9a12b791fddf605beb000a0e19c4a5b29a11598368f08d1f69fa2c8ab37db9\";}', 45, '2020-03-31 16:57:34', 45, '2020-03-31 16:57:34'),
(9, 9, 16241.00, 'paytm', 'VkMvz1585654106_1585654107', '202003311112128001101688818014', 0, 'a:14:{s:7:\"ORDERID\";s:26:\"VkMvz1585654106_1585654107\";s:3:\"MID\";s:20:\"VSefvd83514581465226\";s:5:\"TXNID\";s:35:\"20200331111212800110168881801412813\";s:9:\"TXNAMOUNT\";s:8:\"16241.00\";s:11:\"PAYMENTMODE\";s:2:\"NB\";s:8:\"CURRENCY\";s:3:\"INR\";s:7:\"TXNDATE\";s:21:\"2020-03-31 16:58:28.0\";s:6:\"STATUS\";s:11:\"TXN_SUCCESS\";s:8:\"RESPCODE\";s:2:\"01\";s:7:\"RESPMSG\";s:11:\"Txn Success\";s:11:\"GATEWAYNAME\";s:3:\"SBI\";s:9:\"BANKTXNID\";s:11:\"17848639857\";s:8:\"BANKNAME\";s:3:\"SBI\";s:12:\"CHECKSUMHASH\";s:108:\"+U2kFBmgtS5SkZTj6kHskFNyC6QSgcePNS0gmSr30AVMM7N2rUIJukJocyZLJG2mm1edKrBaQrt1aOfj80PYtOZhGCc0sr75Hz284JsYFW8=\";}', 45, '2020-03-31 16:58:41', 45, '2020-03-31 16:58:41'),
(10, 10, 43601.00, 'razorpay', 'order_EYpGr0yeUUv3nM', 'pay_EYpGxpcNQIfTte', 0, 'a:5:{s:8:\"order_id\";s:15:\"YxQ5Z1585657734\";s:6:\"amount\";s:5:\"43601\";s:19:\"razorpay_payment_id\";s:18:\"pay_EYpGxpcNQIfTte\";s:17:\"razorpay_order_id\";s:20:\"order_EYpGr0yeUUv3nM\";s:18:\"razorpay_signature\";s:64:\"545818a2fdb5998409c8d6202ebc05507e398109a8ab27a3558f720c32d40caa\";}', 45, '2020-03-31 17:59:05', 45, '2020-03-31 17:59:05'),
(11, 11, 10769.00, 'paytm', 'vcP3o1585657780_1585657780', '202003311112128001101680428015', 0, 'a:14:{s:7:\"ORDERID\";s:26:\"vcP3o1585657780_1585657780\";s:3:\"MID\";s:20:\"VSefvd83514581465226\";s:5:\"TXNID\";s:35:\"20200331111212800110168042801559737\";s:9:\"TXNAMOUNT\";s:8:\"10769.00\";s:11:\"PAYMENTMODE\";s:2:\"NB\";s:8:\"CURRENCY\";s:3:\"INR\";s:7:\"TXNDATE\";s:21:\"2020-03-31 17:59:45.0\";s:6:\"STATUS\";s:11:\"TXN_SUCCESS\";s:8:\"RESPCODE\";s:2:\"01\";s:7:\"RESPMSG\";s:11:\"Txn Success\";s:11:\"GATEWAYNAME\";s:3:\"SBI\";s:9:\"BANKTXNID\";s:11:\"16311889285\";s:8:\"BANKNAME\";s:3:\"SBI\";s:12:\"CHECKSUMHASH\";s:108:\"gWw2lC1NeyHNNZCk7+mfKGuleVZ5vWGKjfbERy9RbsLIDdPhS6zdYgEp+l4mRFoNQY3UxHNoFjzBn050r1f1CtwpeJo7Q/+PUXcNzGwizWI=\";}', 45, '2020-03-31 17:59:57', 45, '2020-03-31 17:59:57'),
(12, 13, 32657.00, 'cash', '', '', 0, '', 1, '2020-04-01 11:42:43', 1, '0000-00-00 00:00:00'),
(13, 14, 49073.00, 'razorpay', 'order_EZAtZUXydew2Ry', 'pay_EZAtj7wYdH1E3E', 0, 'a:5:{s:8:\"order_id\";s:15:\"lvy871585733886\";s:6:\"amount\";s:5:\"49073\";s:19:\"razorpay_payment_id\";s:18:\"pay_EZAtj7wYdH1E3E\";s:17:\"razorpay_order_id\";s:20:\"order_EZAtZUXydew2Ry\";s:18:\"razorpay_signature\";s:64:\"a0cb35344ce945021a6a266d9f8c62c37c4fef542620225bde291a3ab057525b\";}', 45, '2020-04-01 15:08:20', 45, '2020-04-01 15:08:20'),
(14, 15, 8033.00, 'razorpay', 'order_EZAw7oajwKQGvQ', 'pay_EZAwG2QaDn4Qlj', 0, 'a:5:{s:8:\"order_id\";s:15:\"QzvLn1585734031\";s:6:\"amount\";s:4:\"8033\";s:19:\"razorpay_payment_id\";s:18:\"pay_EZAwG2QaDn4Qlj\";s:17:\"razorpay_order_id\";s:20:\"order_EZAw7oajwKQGvQ\";s:18:\"razorpay_signature\";s:64:\"96c197fa11ffaeda4f04058b39e2eda7c09b9910cfe71cd37093e6f90062fc0e\";}', 45, '2020-04-01 15:10:44', 45, '2020-04-01 15:10:44'),
(15, 16, 57281.00, 'razorpay', 'order_EZB6LuVgIiiy8j', 'pay_EZB6SPwOZMMeWk', 0, 'a:5:{s:8:\"order_id\";s:15:\"IUeLm1585734612\";s:6:\"amount\";s:5:\"57281\";s:19:\"razorpay_payment_id\";s:18:\"pay_EZB6SPwOZMMeWk\";s:17:\"razorpay_order_id\";s:20:\"order_EZB6LuVgIiiy8j\";s:18:\"razorpay_signature\";s:64:\"e5535e1fb39e03fb05bf3e6342c437f2ffce6157369f764f6010340b2c440fb3\";}', 45, '2020-04-01 15:20:23', 45, '2020-04-01 15:20:23'),
(16, 17, 24449.00, 'razorpay', 'order_EZBBDsrY4rTfRf', 'pay_EZBBKerpFpsLgM', 0, 'a:5:{s:8:\"order_id\";s:15:\"8CFB41585734889\";s:6:\"amount\";s:5:\"24449\";s:19:\"razorpay_payment_id\";s:18:\"pay_EZBBKerpFpsLgM\";s:17:\"razorpay_order_id\";s:20:\"order_EZBBDsrY4rTfRf\";s:18:\"razorpay_signature\";s:64:\"e19b6ea1b19a5908ab4a188e8b8bf858a3bf18f256a36ebe2d04d06ac79d415f\";}', 45, '2020-04-01 15:25:00', 45, '2020-04-01 15:25:00'),
(17, 18, 13505.00, 'cash', '', '', 0, '', 1, '2020-04-01 18:23:54', 1, '0000-00-00 00:00:00'),
(18, 19, 4000.00, 'cash', '', '', 0, '', 1, '2020-04-01 18:34:32', 1, '0000-00-00 00:00:00'),
(19, 20, 5297.00, 'cash', '', '', 0, '', 1, '2020-04-02 14:32:33', 1, '0000-00-00 00:00:00'),
(20, 19, 2000.00, 'cash', '', '', 0, '', 1, '2020-04-02 16:09:47', 1, '0000-00-00 00:00:00'),
(22, 20, 22069.64, 'cash', '', '', 0, '', 1, '2020-04-13 15:54:54', 1, '2020-04-13 15:54:54');

-- --------------------------------------------------------

--
-- Table structure for table `mcs_booking_room`
--

DROP TABLE IF EXISTS `mcs_booking_room`;
CREATE TABLE IF NOT EXISTS `mcs_booking_room` (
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
  `canceled` tinyint(1) NOT NULL,
  `client_id` int(11) NOT NULL,
  `create_date` datetime NOT NULL,
  `create_by` int(11) NOT NULL,
  `update_date` datetime NOT NULL,
  `update_by` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=44 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `mcs_booking_room`
--

INSERT INTO `mcs_booking_room` (`id`, `booking_id`, `from_date`, `to_date`, `hotel_id`, `room_id`, `room_type`, `rate`, `checkin_time`, `checkout_time`, `canceled`, `client_id`, `create_date`, `create_by`, `update_date`, `update_by`) VALUES
(27, 16, '2020-05-24 10:00:00', '2020-05-30 09:00:00', 39, 41, 24, 1200.00, '0000-00-00 00:00:00', '0000-00-00 00:00:00', 0, 1, '2020-04-01 15:20:12', 45, '2020-04-01 15:20:12', 45),
(28, 16, '2020-05-24 10:00:00', '2020-05-30 09:00:00', 39, 42, 19, 7200.00, '0000-00-00 00:00:00', '0000-00-00 00:00:00', 0, 1, '2020-04-01 15:20:12', 45, '2020-04-01 15:20:12', 45),
(29, 17, '2020-05-24 10:00:00', '2020-05-30 09:00:00', 39, 43, 24, 1200.00, '0000-00-00 00:00:00', '0000-00-00 00:00:00', 0, 1, '2020-04-01 15:24:49', 45, '2020-04-01 15:24:49', 45),
(30, 17, '2020-05-24 10:00:00', '2020-05-30 09:00:00', 39, 44, 24, 1200.00, '0000-00-00 00:00:00', '0000-00-00 00:00:00', 0, 1, '2020-04-01 15:24:49', 45, '2020-04-01 15:24:49', 45),
(31, 17, '2020-05-24 10:00:00', '2020-05-30 09:00:00', 39, 45, 24, 1200.00, '0000-00-00 00:00:00', '0000-00-00 00:00:00', 0, 1, '2020-04-01 15:24:49', 45, '2020-04-01 15:24:49', 45),
(32, 18, '2020-04-01 10:00:00', '2020-04-02 09:00:00', 39, 42, 19, 7200.00, '0000-00-00 00:00:00', '0000-00-00 00:00:00', 0, 1, '2020-04-01 18:23:54', 1, '2020-04-01 18:23:54', 1),
(33, 18, '2020-04-01 10:00:00', '2020-04-02 09:00:00', 39, 41, 24, 1200.00, '0000-00-00 00:00:00', '0000-00-00 00:00:00', 0, 1, '2020-04-01 18:23:54', 1, '2020-04-01 18:23:54', 1),
(34, 18, '2020-04-01 10:00:00', '2020-04-02 09:00:00', 39, 43, 24, 1200.00, '0000-00-00 00:00:00', '0000-00-00 00:00:00', 0, 1, '2020-04-01 18:23:54', 1, '2020-04-01 18:23:54', 1),
(35, 18, '2020-04-01 10:00:00', '2020-04-02 09:00:00', 39, 44, 24, 1200.00, '0000-00-00 00:00:00', '0000-00-00 00:00:00', 0, 1, '2020-04-01 18:23:54', 1, '2020-04-01 18:23:54', 1),
(36, 18, '2020-04-01 10:00:00', '2020-04-02 09:00:00', 39, 45, 24, 1200.00, '0000-00-00 00:00:00', '0000-00-00 00:00:00', 0, 1, '2020-04-01 18:23:54', 1, '2020-04-01 18:23:54', 1),
(37, 19, '2020-04-12 10:00:00', '2020-04-18 09:00:00', 39, 42, 19, 7200.00, '0000-00-00 00:00:00', '0000-00-00 00:00:00', 0, 1, '2020-04-01 18:34:32', 1, '2020-04-01 18:34:32', 1),
(38, 19, '2020-04-12 10:00:00', '2020-04-18 09:00:00', 39, 41, 24, 1200.00, '0000-00-00 00:00:00', '0000-00-00 00:00:00', 0, 1, '2020-04-01 18:34:32', 1, '2020-04-01 18:34:32', 1),
(39, 19, '2020-04-12 10:00:00', '2020-04-18 09:00:00', 39, 43, 24, 1200.00, '0000-00-00 00:00:00', '0000-00-00 00:00:00', 0, 1, '2020-04-01 18:34:32', 1, '2020-04-01 18:34:32', 1),
(40, 19, '2020-04-12 10:00:00', '2020-04-18 09:00:00', 39, 44, 24, 1200.00, '0000-00-00 00:00:00', '0000-00-00 00:00:00', 0, 1, '2020-04-01 18:34:32', 1, '2020-04-01 18:34:32', 1),
(41, 19, '2020-04-12 10:00:00', '2020-04-18 09:00:00', 39, 45, 24, 1200.00, '0000-00-00 00:00:00', '0000-00-00 00:00:00', 0, 1, '2020-04-01 18:34:32', 1, '2020-04-01 18:34:32', 1),
(42, 20, '2020-04-05 10:00:00', '2020-04-07 00:00:00', 39, 41, 24, 1200.00, '2020-04-05 09:48:00', '2020-04-13 15:33:23', 0, 1, '2020-04-02 14:32:33', 1, '2020-04-13 15:54:54', 1),
(43, 20, '2020-04-05 10:00:00', '2020-04-07 00:00:00', 39, 43, 24, 1200.00, '2020-04-05 09:48:00', '2020-04-13 15:33:23', 0, 1, '2020-04-02 14:32:33', 1, '2020-04-13 15:54:54', 1);

-- --------------------------------------------------------

--
-- Table structure for table `mcs_booking_room_facility`
--

DROP TABLE IF EXISTS `mcs_booking_room_facility`;
CREATE TABLE IF NOT EXISTS `mcs_booking_room_facility` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `booking_id` int(11) NOT NULL,
  `facility_id` int(11) NOT NULL,
  `rate` float(20,2) NOT NULL,
  `create_date` datetime NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `mcs_calendar`
--

DROP TABLE IF EXISTS `mcs_calendar`;
CREATE TABLE IF NOT EXISTS `mcs_calendar` (
  `id` int(11) NOT NULL,
  `title` varchar(55) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `start` datetime NOT NULL,
  `end` datetime DEFAULT NULL,
  `color` varchar(7) NOT NULL,
  `user_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `mcs_captcha`
--

DROP TABLE IF EXISTS `mcs_captcha`;
CREATE TABLE IF NOT EXISTS `mcs_captcha` (
  `captcha_id` bigint(13) UNSIGNED NOT NULL,
  `captcha_time` int(10) UNSIGNED NOT NULL,
  `ip_address` varchar(16) CHARACTER SET latin1 NOT NULL DEFAULT '0',
  `word` varchar(20) CHARACTER SET latin1 NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `mcs_captcha`
--

INSERT INTO `mcs_captcha` (`captcha_id`, `captcha_time`, `ip_address`, `word`) VALUES
(1, 1499423285, '66.249.65.83', 'AZ1Ou');

-- --------------------------------------------------------

--
-- Table structure for table `mcs_category`
--

DROP TABLE IF EXISTS `mcs_category`;
CREATE TABLE IF NOT EXISTS `mcs_category` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  `client_id` bigint(20) NOT NULL,
  `create_date` datetime NOT NULL,
  `create_by` int(11) NOT NULL,
  `update_date` datetime NOT NULL,
  `update_by` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=25 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `mcs_category`
--

INSERT INTO `mcs_category` (`id`, `name`, `client_id`, `create_date`, `create_by`, `update_date`, `update_by`) VALUES
(19, 'Non Ac Room With Breakfast', 1, '2020-01-27 16:27:45', 1, '2020-02-13 18:18:06', 1),
(20, 'Royal Room', 1, '2020-01-27 18:41:36', 1, '2020-02-13 18:18:26', 1),
(23, 'Admin Category 1', 2, '2020-01-30 18:13:28', 23, '2020-01-30 18:13:28', 23),
(24, 'HONEYMOON COTTAGE', 1, '2020-03-13 13:03:59', 1, '2020-03-13 13:07:57', 1);

-- --------------------------------------------------------

--
-- Table structure for table `mcs_category_facility`
--

DROP TABLE IF EXISTS `mcs_category_facility`;
CREATE TABLE IF NOT EXISTS `mcs_category_facility` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `cat_id` int(11) NOT NULL,
  `facility_id` int(11) NOT NULL,
  `client_id` int(11) NOT NULL,
  `create_date` datetime NOT NULL,
  `create_by` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=57 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `mcs_category_facility`
--

INSERT INTO `mcs_category_facility` (`id`, `cat_id`, `facility_id`, `client_id`, `create_date`, `create_by`) VALUES
(36, 23, 13, 2, '2020-01-30 18:13:28', 23),
(37, 23, 14, 2, '2020-01-30 18:13:28', 23),
(41, 19, 5, 1, '2020-02-13 18:18:06', 1),
(42, 19, 6, 1, '2020-02-13 18:18:06', 1),
(43, 19, 7, 1, '2020-02-13 18:18:06', 1),
(44, 20, 5, 1, '2020-02-13 18:18:26', 1),
(45, 20, 6, 1, '2020-02-13 18:18:26', 1),
(46, 20, 7, 1, '2020-02-13 18:18:26', 1),
(52, 24, 5, 1, '2020-03-13 13:07:57', 1),
(53, 24, 6, 1, '2020-03-13 13:07:57', 1),
(54, 24, 7, 1, '2020-03-13 13:07:57', 1),
(55, 24, 15, 1, '2020-03-13 13:07:57', 1),
(56, 24, 16, 1, '2020-03-13 13:07:57', 1);

-- --------------------------------------------------------

--
-- Table structure for table `mcs_chat`
--

DROP TABLE IF EXISTS `mcs_chat`;
CREATE TABLE IF NOT EXISTS `mcs_chat` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `forward_id` bigint(11) NOT NULL COMMENT 'task_movement_id',
  `sender` bigint(11) NOT NULL COMMENT 'user_id',
  `message` text NOT NULL,
  `date_time` datetime NOT NULL,
  UNIQUE KEY `id` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=72 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `mcs_chat`
--

INSERT INTO `mcs_chat` (`id`, `forward_id`, `sender`, `message`, `date_time`) VALUES
(1, 1, 1, '<p>Get it done asap.</p>', '2018-06-07 08:50:12'),
(2, 2, 1, '<p>Kindly look</p>', '2018-06-09 07:49:52'),
(3, 4, 1, '<p>Please take a look</p>', '2018-06-26 09:03:26'),
(4, 6, 1, '<p>Hello</p>', '2018-06-27 09:17:32'),
(5, 2, 5, '<p>Abonded</p>', '2018-06-27 09:30:55'),
(6, 7, 5, '<p>no</p>', '2018-06-27 09:32:50'),
(7, 14, 1, '<p>Test</p>', '2018-06-29 09:04:48'),
(8, 15, 1, '<p>test</p>', '2018-06-29 09:09:37'),
(9, 17, 1, '<p>test</p>', '2018-06-29 09:12:38'),
(10, 16, 1, '<p>test</p>', '2018-06-29 09:13:24'),
(11, 18, 8, '<p>test</p>', '2018-07-04 03:03:46'),
(12, 19, 9, '<p>Please have a look and do the needful</p>', '2018-07-04 04:16:59'),
(13, 20, 10, '<p>Done</p>', '2018-07-04 04:22:39'),
(14, 20, 9, '<p>Close it down</p>', '2018-07-04 04:23:38'),
(15, 21, 9, '<p>Forwarded</p>', '2018-07-04 05:52:14'),
(16, 23, 10, '<p>Forwarding part1</p>', '2018-07-04 06:00:46'),
(17, 22, 10, '<p>Forwarding part2</p>', '2018-07-04 06:01:19'),
(18, 23, 9, '<p>Rejected</p>', '2018-07-04 06:25:28'),
(19, 10, 1, '<p>Test</p>', '2018-07-04 06:36:42'),
(20, 8, 1, '<p>keep it pending</p>', '2018-07-04 07:28:32'),
(21, 12, 1, '<p>reject this one</p>', '2018-07-04 07:30:40'),
(22, 25, 9, '<p>For Signature</p>', '2018-07-04 07:47:18'),
(23, 24, 9, '<p>Forwarded</p>', '2018-07-04 07:47:51'),
(24, 28, 9, '<p>Subtask 1</p>', '2018-07-05 03:29:22'),
(25, 30, 9, '<p>Subtask 2/1</p>', '2018-07-05 03:30:12'),
(26, 29, 9, '<p>Subtask 1/1</p>', '2018-07-05 03:30:40'),
(27, 27, 9, '<p>Subtask 1</p>', '2018-07-05 03:32:14'),
(28, 26, 9, '<p>Main task</p>', '2018-07-05 03:34:15'),
(29, 28, 10, '<p>Not my work</p>', '2018-07-05 03:40:08'),
(30, 31, 12, '<p>subtask 1</p>', '2018-07-05 03:45:45'),
(31, 32, 12, '<p>Subtask 2</p>', '2018-07-05 03:46:22'),
(32, 33, 12, '<p>Subtask 3</p>', '2018-07-05 03:47:11'),
(33, 34, 12, '<p>Subtask 4</p>', '2018-07-05 03:56:18'),
(34, 35, 12, '<p>Subtask 5</p>', '2018-07-05 03:59:56'),
(35, 41, 8, '<p>fwd</p>', '2018-07-05 05:53:53'),
(36, 42, 10, '<p>fwd</p>', '2018-07-05 06:01:04'),
(37, 43, 10, '<p>fwd</p>', '2018-07-05 06:01:23'),
(38, 42, 1, '<p>Get Lost</p>', '2018-07-05 06:01:38'),
(39, 44, 10, '<p>fwd</p>', '2018-07-05 06:15:57'),
(40, 44, 10, '<p>fwd</p>', '2018-07-05 06:29:22'),
(41, 45, 10, '<p>fwd</p>', '2018-07-05 06:29:48'),
(42, 46, 1, '<p>fwd</p>', '2018-07-05 06:30:47'),
(43, 47, 10, '<p>f</p>', '2018-07-05 06:31:14'),
(44, 50, 10, '<p>fwd</p>', '2018-07-05 07:23:20'),
(45, 57, 1, '<p>test</p>', '2018-09-17 05:14:58'),
(46, 58, 1, '<p>TEST</p>', '2018-09-17 05:25:30'),
(47, 59, 6, '<p>sent back</p>', '2018-09-17 05:36:32'),
(48, 65, 1, '<p>test</p>', '2018-09-27 02:53:18'),
(49, 68, 1, '<p>test</p>', '2018-09-27 02:55:18'),
(50, 67, 1, '<p>test</p>', '2018-09-27 03:19:21'),
(51, 69, 6, '<p>tst</p>', '2018-09-27 03:22:20'),
(52, 70, 12, '<p>test</p>', '2018-09-27 03:23:34'),
(53, 72, 1, '<p>test</p>', '2018-11-08 11:46:13'),
(54, 73, 1, '<p>test</p>', '2018-11-08 11:48:29'),
(55, 74, 1, '<p>Please accept</p>', '2018-11-08 11:55:05'),
(56, 80, 1, '<p>sadad</p>', '2018-11-10 17:34:48'),
(57, 79, 15, '<p>sd</p>', '2018-11-10 17:36:07'),
(58, 82, 1, '<p>sdfsdfsdfsdf</p>', '2018-11-27 11:16:31'),
(59, 83, 1, '<p>test</p>', '2019-01-26 21:06:23'),
(60, 84, 1, '<p>test</p>', '2019-01-26 21:14:16'),
(61, 85, 1, '<p xss=removed>sdsdssfsdf</p>', '2019-01-26 21:22:51'),
(62, 86, 1, '<p xss=removed>uyygugy</p>', '2019-01-26 21:26:01'),
(63, 87, 1, '<p>jghjgjh</p>', '2019-01-27 19:38:38'),
(64, 118, 1, '<p>test</p>', '2019-01-28 02:01:20'),
(65, 121, 1, '<p>sadsad</p>', '2019-01-28 02:02:54'),
(66, 123, 1, '<p>kk</p>', '2019-01-28 02:11:04'),
(67, 124, 1, '<p>sdfdsfsadfsafd</p>', '2019-01-28 16:51:56'),
(68, 125, 1, '<p>dffasdfasdf</p>', '2019-01-28 16:54:19'),
(69, 129, 1, '<p>sdafasfsadfsadf</p>', '2019-01-28 16:58:03'),
(70, 130, 1, '<p>fgss</p>', '2019-02-08 11:50:00'),
(71, 131, 1, '<p>test</p>', '2019-02-26 11:48:55');

-- --------------------------------------------------------

--
-- Table structure for table `mcs_checkin_details`
--

DROP TABLE IF EXISTS `mcs_checkin_details`;
CREATE TABLE IF NOT EXISTS `mcs_checkin_details` (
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
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `mcs_checkin_details`
--

INSERT INTO `mcs_checkin_details` (`id`, `htoel_id`, `booking_id`, `checkin_date`, `name`, `age`, `contact`, `id_type`, `id_no`, `create_date`, `create_by`) VALUES
(1, 39, 20, '2020-04-02 14:48:00', 'a', 15, 1234567890, 'Voter ID', 'df4dr534', '2020-04-02 00:00:00', 1),
(2, 39, 20, '2020-04-02 14:48:00', 'b', 16, 1234567891, 'Aadhar Card', '45235263456', '2020-04-02 00:00:00', 1),
(3, 39, 20, '2020-04-02 14:48:00', 'c', 17, 1234567892, 'Voter ID', 'fgh546346', '2020-04-02 00:00:00', 1),
(4, 39, 20, '2020-04-02 14:48:00', 'd', 18, 1234567893, 'Aadhar Card', '34456345634', '2020-04-02 00:00:00', 1),
(5, 39, 20, '2020-04-02 14:48:00', 'e', 19, 1234567894, 'Voter ID', 'dfgh4563456', '2020-04-02 00:00:00', 1),
(6, 39, 20, '2020-04-02 14:48:00', 'f', 20, 1234567895, 'Aadhar Card', '34546354634', '2020-04-02 00:00:00', 1),
(7, 39, 20, '2020-04-02 14:48:00', 'g', 21, 1234567896, 'Voter ID', 'fgh54634', '2020-04-02 00:00:00', 1),
(8, 39, 20, '2020-04-02 14:48:00', 'h', 22, 1234567897, 'Aadhar Card', '34563456346', '2020-04-02 00:00:00', 1);

-- --------------------------------------------------------

--
-- Table structure for table `mcs_city`
--

DROP TABLE IF EXISTS `mcs_city`;
CREATE TABLE IF NOT EXISTS `mcs_city` (
  `DistCode` int(11) NOT NULL AUTO_INCREMENT,
  `StCode` int(11) DEFAULT NULL,
  `DistrictName` varchar(200) DEFAULT NULL,
  PRIMARY KEY (`DistCode`),
  KEY `StCode` (`StCode`)
) ENGINE=MyISAM AUTO_INCREMENT=651 DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

--
-- Dumping data for table `mcs_city`
--

INSERT INTO `mcs_city` (`DistCode`, `StCode`, `DistrictName`) VALUES
(1, 1, 'North and Middle Andama'),
(2, 1, 'South Andama'),
(3, 1, 'Nicobar'),
(4, 2, 'Anantapur'),
(5, 2, 'Chittoor'),
(6, 2, 'East Godavari'),
(7, 2, 'Guntur'),
(8, 2, 'Krishna'),
(9, 2, 'Kurnool'),
(10, 2, 'Prakasam'),
(11, 2, 'Srikakulam'),
(12, 2, 'Sri Potti Sri Ramulu Nellore'),
(13, 2, 'Vishakhapatnam'),
(14, 2, 'Vizianagaram'),
(15, 2, 'West Godavari'),
(16, 2, 'Cudappah'),
(17, 3, 'Anjaw'),
(18, 3, 'Changlang'),
(19, 3, 'East Siang'),
(20, 3, 'East Kameng'),
(21, 3, 'Kurung Kumey'),
(22, 3, 'Lohit'),
(23, 3, 'Lower Dibang Valley'),
(24, 3, 'Lower Subansiri'),
(25, 3, 'Papum Pare'),
(26, 3, 'Tawang'),
(27, 3, 'Tirap'),
(28, 3, 'Dibang Valley'),
(29, 3, 'Upper Siang'),
(30, 3, 'Upper Subansiri'),
(31, 3, 'West Kameng'),
(32, 3, 'West Siang'),
(33, 4, 'Baksa'),
(34, 4, 'Barpeta'),
(35, 4, 'Bongaigao'),
(36, 4, 'Cachar'),
(37, 4, 'Chirang'),
(38, 4, 'Darrang'),
(39, 4, 'Dhemaji'),
(40, 4, 'Dima Hasao'),
(41, 4, 'Dhubri'),
(42, 4, 'Dibrugarh'),
(43, 4, 'Goalpara'),
(44, 4, 'Golaghat'),
(45, 4, 'Hailakandi'),
(46, 4, 'Jorhat'),
(47, 4, 'Kamrup'),
(48, 4, 'Kamrup Metropolita'),
(49, 4, 'Karbi Anglong'),
(50, 4, 'Karimganj'),
(51, 4, 'Kokrajhar'),
(52, 4, 'Lakhimpur'),
(53, 4, 'Morigao'),
(54, 4, 'Nagao'),
(55, 4, 'Nalbari'),
(56, 4, 'Sivasagar'),
(57, 4, 'Sonitpur'),
(58, 4, 'Tinsukia'),
(59, 4, 'Udalguri'),
(60, 5, 'Araria'),
(61, 5, 'Arwal'),
(62, 5, 'Aurangabad'),
(63, 5, 'Banka'),
(64, 5, 'Begusarai'),
(65, 5, 'Bhagalpur'),
(66, 5, 'Bhojpur'),
(67, 5, 'Buxar'),
(68, 5, 'Darbhanga'),
(69, 5, 'East Champara'),
(70, 5, 'Gaya'),
(71, 5, 'Gopalganj'),
(72, 5, 'Jamui'),
(73, 5, 'Jehanabad'),
(74, 5, 'Kaimur'),
(75, 5, 'Katihar'),
(76, 5, 'Khagaria'),
(77, 5, 'Kishanganj'),
(78, 5, 'Lakhisarai'),
(79, 5, 'Madhepura'),
(80, 5, 'Madhubani'),
(81, 5, 'Munger'),
(82, 5, 'Muzaffarpur'),
(83, 5, 'Nalanda'),
(84, 5, 'Nawada'),
(85, 5, 'Patna'),
(86, 5, 'Purnia'),
(87, 5, 'Rohtas'),
(88, 5, 'Saharsa'),
(89, 5, 'Samastipur'),
(90, 5, 'Sara'),
(91, 5, 'Sheikhpura'),
(92, 5, 'Sheohar'),
(93, 5, 'Sitamarhi'),
(94, 5, 'Siwa'),
(95, 5, 'Supaul'),
(96, 5, 'Vaishali'),
(97, 5, 'West Champara'),
(98, 6, 'Chandigarh'),
(99, 7, 'Bastar'),
(100, 7, 'Bijapur'),
(101, 7, 'Bilaspur'),
(102, 7, 'Dantewada'),
(103, 7, 'Dhamtari'),
(104, 7, 'Durg'),
(105, 7, 'Jashpur'),
(106, 7, 'Janjgir-Champa'),
(107, 7, 'Korba'),
(108, 7, 'Koriya'),
(109, 7, 'Kanker'),
(110, 7, 'Kabirdham (formerly Kawardha);'),
(111, 7, 'Mahasamund'),
(112, 7, 'Narayanpur'),
(113, 7, 'Raigarh'),
(114, 7, 'Rajnandgao'),
(115, 7, 'Raipur'),
(116, 7, 'Surajpur'),
(117, 8, 'Dadra and Nagar Haveli'),
(118, 9, 'Dama'),
(119, 9, 'Diu'),
(120, 10, 'Central Delhi'),
(121, 10, 'East Delhi'),
(122, 10, 'New Delhi'),
(123, 10, 'North Delhi'),
(124, 10, 'North East Delhi'),
(125, 10, 'North West Delhi'),
(126, 10, 'South Delhi'),
(127, 10, 'South West Delhi'),
(128, 10, 'West Delhi'),
(129, 11, 'North Goa'),
(130, 11, 'South Goa'),
(131, 12, 'Ahmedabad'),
(132, 12, 'Amreli'),
(133, 12, 'Anand'),
(134, 12, 'Aravalli'),
(135, 12, 'Banaskantha'),
(136, 12, 'Bharuch'),
(137, 12, 'Bhavnagar'),
(138, 12, 'Dahod'),
(139, 12, 'Dang'),
(140, 12, 'Gandhinagar'),
(141, 12, 'Jamnagar'),
(142, 12, 'Junagadh'),
(143, 12, 'Kutch'),
(144, 12, 'Kheda'),
(145, 12, 'Mehsana'),
(146, 12, 'Narmada'),
(147, 12, 'Navsari'),
(148, 12, 'Pata'),
(149, 12, 'Panchmahal'),
(150, 12, 'Porbandar'),
(151, 12, 'Rajkot'),
(152, 12, 'Sabarkantha'),
(153, 12, 'Surendranagar'),
(154, 12, 'Surat'),
(155, 12, 'Tapi'),
(156, 12, 'Vadodara'),
(157, 12, 'Valsad'),
(158, 13, 'Ambala'),
(159, 13, 'Bhiwani'),
(160, 13, 'Faridabad'),
(161, 13, 'Fatehabad'),
(162, 13, 'Gurgao'),
(163, 13, 'Hissar'),
(164, 13, 'Jhajjar'),
(165, 13, 'Jind'),
(166, 13, 'Karnal'),
(167, 13, 'Kaithal'),
(168, 13, 'Kurukshetra'),
(169, 13, 'Mahendragarh'),
(170, 13, 'Mewat'),
(171, 13, 'Palwal'),
(172, 13, 'Panchkula'),
(173, 13, 'Panipat'),
(174, 13, 'Rewari'),
(175, 13, 'Rohtak'),
(176, 13, 'Sirsa'),
(177, 13, 'Sonipat'),
(178, 13, 'Yamuna Nagar'),
(179, 14, 'Bilaspur'),
(180, 14, 'Chamba'),
(181, 14, 'Hamirpur'),
(182, 14, 'Kangra'),
(183, 14, 'Kinnaur'),
(184, 14, 'Kullu'),
(185, 14, 'Lahaul and Spiti'),
(186, 14, 'Mandi'),
(187, 14, 'Shimla'),
(188, 14, 'Sirmaur'),
(189, 14, 'Sola'),
(190, 14, 'Una'),
(191, 15, 'Anantnag'),
(192, 15, 'Badgam'),
(193, 15, 'Bandipora'),
(194, 15, 'Baramulla'),
(195, 15, 'Doda'),
(196, 15, 'Ganderbal'),
(197, 15, 'Jammu'),
(198, 15, 'Kargil'),
(199, 15, 'Kathua'),
(200, 15, 'Kishtwar'),
(202, 15, 'Kupwara'),
(203, 15, 'Kulgam'),
(204, 15, 'Leh'),
(205, 15, 'Poonch'),
(206, 15, 'Pulwama'),
(207, 15, 'Rajouri'),
(208, 15, 'Ramba'),
(209, 15, 'Reasi'),
(210, 15, 'Samba'),
(211, 15, 'Shopia'),
(212, 15, 'Srinagar'),
(213, 15, 'Udhampur'),
(214, 16, 'Bokaro'),
(215, 16, 'Chatra'),
(216, 16, 'Deoghar'),
(217, 16, 'Dhanbad'),
(218, 16, 'Dumka'),
(219, 16, 'East Singhbhum'),
(220, 16, 'Garhwa'),
(221, 16, 'Giridih'),
(222, 16, 'Godda'),
(223, 16, 'Gumla'),
(224, 16, 'Hazaribag'),
(225, 16, 'Jamtara'),
(226, 16, 'Khunti'),
(227, 16, 'Koderma'),
(228, 16, 'Latehar'),
(229, 16, 'Lohardaga'),
(230, 16, 'Pakur'),
(231, 16, 'Palamu'),
(232, 16, 'Ramgarh'),
(233, 16, 'Ranchi'),
(234, 16, 'Sahibganj'),
(235, 16, 'Seraikela Kharsawa'),
(236, 16, 'Simdega'),
(237, 16, 'West Singhbhum'),
(238, 17, 'Bagalkot'),
(239, 17, 'Bangalore Rural'),
(240, 17, 'Bangalore Urba'),
(241, 17, 'Belgaum'),
(242, 17, 'Bellary'),
(243, 17, 'Bidar'),
(244, 17, 'Bijapur'),
(245, 17, 'Chamarajnagar'),
(246, 17, 'Chikkamagaluru'),
(247, 17, 'Chikkaballapur'),
(248, 17, 'Chitradurga'),
(249, 17, 'Davanagere'),
(250, 17, 'Dharwad'),
(251, 17, 'Dakshina Kannada'),
(252, 17, 'Gadag'),
(253, 17, 'Gulbarga'),
(254, 17, 'Hassa'),
(255, 17, 'Haveri'),
(256, 17, 'Kodagu'),
(257, 17, 'Kolar'),
(258, 17, 'Koppal'),
(259, 17, 'Mandya'),
(260, 17, 'Mysore'),
(261, 17, 'Raichur'),
(262, 17, 'Shimoga'),
(263, 17, 'Tumkur'),
(264, 17, 'Udupi'),
(265, 17, 'Uttara Kannada'),
(266, 17, 'Ramanagara'),
(267, 17, 'Yadgir'),
(268, 18, 'Alappuzha'),
(269, 18, 'Ernakulam'),
(270, 18, 'Idukki'),
(271, 18, 'Kannur'),
(272, 18, 'Kasaragod'),
(273, 18, 'Kollam'),
(274, 18, 'Kottayam'),
(275, 18, 'Kozhikode'),
(276, 18, 'Malappuram'),
(277, 18, 'Palakkad'),
(278, 18, 'Pathanamthitta'),
(279, 18, 'Thrissur'),
(280, 18, 'Thiruvananthapuram'),
(281, 18, 'Wayanad'),
(282, 19, 'Lakshadweep'),
(283, 20, 'Agar'),
(284, 20, 'Alirajpur'),
(285, 20, 'Anuppur'),
(286, 20, 'Ashok Nagar'),
(287, 20, 'Balaghat'),
(288, 20, 'Barwani'),
(289, 20, 'Betul'),
(290, 20, 'Bhind'),
(291, 20, 'Bhopal'),
(292, 20, 'Burhanpur'),
(293, 20, 'Chhatarpur'),
(294, 20, 'Chhindwara'),
(295, 20, 'Damoh'),
(296, 20, 'Datia'),
(297, 20, 'Dewas'),
(298, 20, 'Dhar'),
(299, 20, 'Dindori'),
(300, 20, 'Guna'),
(301, 20, 'Gwalior'),
(302, 20, 'Harda'),
(303, 20, 'Hoshangabad'),
(304, 20, 'Indore'),
(305, 20, 'Jabalpur'),
(306, 20, 'Jhabua'),
(307, 20, 'Katni'),
(308, 20, 'Khandwa (East Nimar)'),
(309, 20, 'Khargone (West Nimar);'),
(310, 20, 'Mandla'),
(311, 20, 'Mandsaur'),
(312, 20, 'Morena'),
(313, 20, 'Narsinghpur'),
(314, 20, 'Neemuch'),
(315, 20, 'Panna'),
(316, 20, 'Raise'),
(317, 20, 'Rajgarh'),
(318, 20, 'Ratlam'),
(319, 20, 'Rewa'),
(320, 20, 'Sagar'),
(321, 20, 'Satna'),
(322, 20, 'Sehore'),
(323, 20, 'Seoni'),
(324, 20, 'Shahdol'),
(325, 20, 'Shajapur'),
(326, 20, 'Sheopur'),
(327, 20, 'Shivpuri'),
(328, 20, 'Sidhi'),
(329, 20, 'Singrauli'),
(330, 20, 'Tikamgarh'),
(331, 20, 'Ujjai'),
(332, 20, 'Umaria'),
(333, 20, 'Vidisha'),
(334, 21, 'Ahmednagar'),
(335, 21, 'Akola'),
(336, 21, 'Amravati'),
(337, 21, 'Aurangabad'),
(338, 21, 'Beed'),
(339, 21, 'Bhandara'),
(340, 21, 'Buldhana'),
(341, 21, 'Chandrapur'),
(342, 21, 'Dhule'),
(343, 21, 'Gadchiroli'),
(344, 21, 'Gondia'),
(345, 21, 'Hingoli'),
(346, 21, 'Jalgao'),
(347, 21, 'Jalna'),
(348, 21, 'Kolhapur'),
(349, 21, 'Latur'),
(350, 21, 'Mumbai City'),
(351, 21, 'Mumbai suburba'),
(352, 21, 'Nanded'),
(353, 21, 'Nandurbar'),
(354, 21, 'Nagpur'),
(355, 21, 'Nashik'),
(356, 21, 'Osmanabad'),
(357, 21, 'Parbhani'),
(358, 21, 'Pune'),
(359, 21, 'Raigad'),
(360, 21, 'Ratnagiri'),
(361, 21, 'Sangli'),
(362, 21, 'Satara'),
(363, 21, 'Sindhudurg'),
(364, 21, 'Solapur'),
(365, 21, 'Thane'),
(366, 21, 'Wardha'),
(367, 21, 'Washim'),
(368, 21, 'Yavatmal'),
(369, 22, 'Bishnupur'),
(370, 22, 'Churachandpur'),
(371, 22, 'Chandel'),
(372, 22, 'Imphal East'),
(373, 22, 'Senapati'),
(374, 22, 'Tamenglong'),
(375, 22, 'Thoubal'),
(376, 22, 'Ukhrul'),
(377, 22, 'Imphal West'),
(378, 23, 'East Garo Hills'),
(379, 23, 'East Khasi Hills'),
(380, 23, 'Jaintia Hills'),
(381, 23, 'Ri Bhoi'),
(382, 23, 'South Garo Hills'),
(383, 23, 'West Garo Hills'),
(384, 23, 'West Khasi Hills'),
(385, 24, 'Aizawl'),
(386, 24, 'Champhai'),
(387, 24, 'Kolasib'),
(388, 24, 'Lawngtlai'),
(389, 24, 'Lunglei'),
(390, 24, 'Mamit'),
(391, 24, 'Saiha'),
(392, 24, 'Serchhip'),
(393, 25, 'Dimapur'),
(394, 25, 'Kiphire'),
(395, 25, 'Kohima'),
(396, 25, 'Longleng'),
(397, 25, 'Mokokchung'),
(398, 25, 'Mo'),
(399, 25, 'Pere'),
(400, 25, 'Phek'),
(401, 25, 'Tuensang'),
(402, 25, 'Wokha'),
(403, 25, 'Zunheboto'),
(404, 26, 'Angul'),
(405, 26, 'Boudh (Bauda);'),
(406, 26, 'Bhadrak'),
(407, 26, 'Balangir'),
(408, 26, 'Bargarh (Baragarh);'),
(409, 26, 'Balasore'),
(410, 26, 'Cuttack'),
(411, 26, 'Debagarh (Deogarh);'),
(412, 26, 'Dhenkanal'),
(413, 26, 'Ganjam'),
(414, 26, 'Gajapati'),
(415, 26, 'Jharsuguda'),
(416, 26, 'Jajpur'),
(417, 26, 'Jagatsinghpur'),
(418, 26, 'Khordha'),
(419, 26, 'Kendujhar (Keonjhar);'),
(420, 26, 'Kalahandi'),
(421, 26, 'Kandhamal'),
(422, 26, 'Koraput'),
(423, 26, 'Kendrapara'),
(424, 26, 'Malkangiri'),
(425, 26, 'Mayurbhanj'),
(426, 26, 'Nabarangpur'),
(427, 26, 'Nuapada'),
(428, 26, 'Nayagarh'),
(429, 26, 'Puri'),
(430, 26, 'Rayagada'),
(431, 26, 'Sambalpur'),
(432, 26, 'Subarnapur (Sonepur);'),
(433, 26, 'Sundergarh'),
(434, 27, 'Karaikal'),
(435, 27, 'Mahe'),
(436, 27, 'Pondicherry'),
(437, 27, 'Yanam'),
(438, 28, 'Amritsar'),
(439, 28, 'Barnala'),
(440, 28, 'Bathinda'),
(441, 28, 'Firozpur'),
(442, 28, 'Faridkot'),
(443, 28, 'Fatehgarh Sahib'),
(444, 28, 'Fazilka'),
(445, 28, 'Gurdaspur'),
(446, 28, 'Hoshiarpur'),
(447, 28, 'Jalandhar'),
(448, 28, 'Kapurthala'),
(449, 28, 'Ludhiana'),
(450, 28, 'Mansa'),
(451, 28, 'Moga'),
(452, 28, 'Sri Muktsar Sahib'),
(453, 28, 'Pathankot'),
(454, 28, 'Patiala'),
(455, 28, 'Rupnagar'),
(456, 28, 'Ajitgarh (Mohali);'),
(457, 28, 'Sangrur'),
(458, 28, 'Shahid Bhagat Singh Nagar'),
(459, 28, 'Tarn Tara'),
(460, 29, 'Ajmer'),
(461, 29, 'Alwar'),
(462, 29, 'Bikaner'),
(463, 29, 'Barmer'),
(464, 29, 'Banswara'),
(465, 29, 'Bharatpur'),
(466, 29, 'Bara'),
(467, 29, 'Bundi'),
(468, 29, 'Bhilwara'),
(469, 29, 'Churu'),
(470, 29, 'Chittorgarh'),
(471, 29, 'Dausa'),
(472, 29, 'Dholpur'),
(473, 29, 'Dungapur'),
(474, 29, 'Ganganagar'),
(475, 29, 'Hanumangarh'),
(476, 29, 'Jhunjhunu'),
(477, 29, 'Jalore'),
(478, 29, 'Jodhpur'),
(479, 29, 'Jaipur'),
(480, 29, 'Jaisalmer'),
(481, 29, 'Jhalawar'),
(482, 29, 'Karauli'),
(483, 29, 'Kota'),
(484, 29, 'Nagaur'),
(485, 29, 'Pali'),
(486, 29, 'Pratapgarh'),
(487, 29, 'Rajsamand'),
(488, 29, 'Sikar'),
(489, 29, 'Sawai Madhopur'),
(490, 29, 'Sirohi'),
(491, 29, 'Tonk'),
(492, 29, 'Udaipur'),
(493, 30, 'East Sikkim'),
(494, 30, 'North Sikkim'),
(495, 30, 'South Sikkim'),
(496, 30, 'West Sikkim'),
(497, 31, 'Ariyalur'),
(498, 31, 'Chennai'),
(499, 31, 'Coimbatore'),
(500, 31, 'Cuddalore'),
(501, 31, 'Dharmapuri'),
(502, 31, 'Dindigul'),
(503, 31, 'Erode'),
(504, 31, 'Kanchipuram'),
(505, 31, 'Kanyakumari'),
(506, 31, 'Karur'),
(507, 31, 'Krishnagiri'),
(508, 31, 'Madurai'),
(509, 31, 'Nagapattinam'),
(510, 31, 'Nilgiris'),
(511, 31, 'Namakkal'),
(512, 31, 'Perambalur'),
(513, 31, 'Pudukkottai'),
(514, 31, 'Ramanathapuram'),
(515, 31, 'Salem'),
(516, 31, 'Sivaganga'),
(517, 31, 'Tirupur'),
(518, 31, 'Tiruchirappalli'),
(519, 31, 'Theni'),
(520, 31, 'Tirunelveli'),
(521, 31, 'Thanjavur'),
(522, 31, 'Thoothukudi'),
(523, 31, 'Tiruvallur'),
(524, 31, 'Tiruvarur'),
(525, 31, 'Tiruvannamalai'),
(526, 31, 'Vellore'),
(527, 31, 'Viluppuram'),
(528, 31, 'Virudhunagar'),
(529, 32, 'Adilabad'),
(530, 32, 'Hyderabad'),
(531, 32, 'Karimnagar'),
(532, 32, 'Khammam'),
(533, 32, 'Mahbubnagar'),
(534, 32, 'Medak'),
(535, 32, 'Nalgonda'),
(536, 32, 'Nizamabad'),
(537, 32, 'Ranga Reddy'),
(538, 32, 'Warangal'),
(539, 33, 'Dhalai'),
(540, 33, 'North Tripura'),
(541, 33, 'South Tripura'),
(542, 33, 'Khowai'),
(543, 33, 'West Tripura'),
(544, 35, 'Agra'),
(545, 35, 'Aligarh'),
(546, 35, 'Allahabad'),
(547, 35, 'Ambedkar Nagar'),
(548, 35, 'Auraiya'),
(549, 35, 'Azamgarh'),
(550, 35, 'Bagpat'),
(551, 35, 'Bahraich'),
(552, 35, 'Ballia'),
(553, 35, 'Balrampur'),
(554, 35, 'Banda'),
(555, 35, 'Barabanki'),
(556, 35, 'Bareilly'),
(557, 35, 'Basti'),
(558, 35, 'Bijnor'),
(559, 35, 'Budau'),
(560, 35, 'Bulandshahr'),
(561, 35, 'Chandauli'),
(562, 35, 'Amethi (Chhatrapati Shahuji Maharaj Nagar)'),
(563, 35, 'Chitrakoot'),
(564, 35, 'Deoria'),
(565, 35, 'Etah'),
(566, 35, 'Etawah'),
(567, 35, 'Faizabad'),
(568, 35, 'Farrukhabad'),
(569, 35, 'Fatehpur'),
(570, 35, 'Firozabad'),
(571, 35, 'Gautam Buddh Nagar'),
(572, 35, 'Ghaziabad'),
(573, 35, 'Ghazipur'),
(574, 35, 'Gonda'),
(575, 35, 'Gorakhpur'),
(576, 35, 'Hamirpur'),
(577, 35, 'Hardoi'),
(578, 35, 'Hathras (Mahamaya Nagar);'),
(579, 35, 'Jalau'),
(580, 35, 'Jaunpur'),
(581, 35, 'Jhansi'),
(582, 35, 'Jyotiba Phule Nagar'),
(583, 35, 'Kannauj'),
(584, 35, 'Kanpur Dehat (Ramabai Nagar);'),
(585, 35, 'Kanpur Nagar'),
(586, 35, 'Kanshi Ram Nagar'),
(587, 35, 'Kaushambi'),
(588, 35, 'Kushinagar'),
(589, 35, 'Lakhimpur Kheri'),
(590, 35, 'Lalitpur'),
(591, 35, 'Lucknow'),
(592, 35, 'Maharajganj'),
(593, 35, 'Mahoba'),
(594, 35, 'Mainpuri'),
(595, 35, 'Mathura'),
(596, 35, 'Mau'),
(597, 35, 'Meerut'),
(598, 35, 'Mirzapur'),
(599, 35, 'Moradabad'),
(600, 35, 'Muzaffarnagar'),
(601, 35, 'Panchsheel Nagar (Hapur);'),
(602, 35, 'Pilibhit'),
(603, 35, 'Pratapgarh'),
(604, 35, 'Raebareli'),
(605, 35, 'Rampur'),
(606, 35, 'Saharanpur'),
(607, 35, 'Sambhal(Bheem Nagar);'),
(608, 35, 'Sant Kabir Nagar'),
(609, 35, 'Sant Ravidas Nagar'),
(610, 35, 'Shahjahanpur'),
(611, 35, 'Shamli'),
(612, 35, 'Shravasti'),
(613, 35, 'Siddharthnagar'),
(614, 35, 'Sitapur'),
(615, 35, 'Sonbhadra'),
(616, 35, 'Sultanpur'),
(617, 35, 'Unnao'),
(618, 35, 'Varanasi'),
(619, 34, 'Almora'),
(620, 34, 'Bageshwar'),
(621, 34, 'Chamoli'),
(622, 34, 'Champawat'),
(623, 34, 'Dehradu'),
(624, 34, 'Haridwar'),
(625, 34, 'Nainital'),
(626, 34, 'Pauri Garhwal'),
(627, 34, 'Pithoragarh'),
(628, 34, 'Rudraprayag'),
(629, 34, 'Tehri Garhwal'),
(630, 34, 'Udham Singh Nagar'),
(631, 34, 'Uttarkashi'),
(632, 36, 'Bankura'),
(633, 36, 'Bardhama'),
(634, 36, 'Birbhum'),
(635, 36, 'Cooch Behar'),
(636, 36, 'Dakshin Dinajpur'),
(637, 36, 'Darjeeling'),
(638, 36, 'Hooghly'),
(639, 36, 'Howrah'),
(640, 36, 'Jalpaiguri'),
(641, 36, 'Kolkata'),
(642, 36, 'Maldah'),
(643, 36, 'Murshidabad'),
(644, 36, 'Nadia'),
(645, 36, 'North 24 Parganas'),
(646, 36, 'Paschim Medinipur'),
(647, 36, 'Purba Medinipur'),
(648, 36, 'Purulia'),
(649, 36, 'South 24 Parganas'),
(650, 36, 'Uttar Dinajpur');

-- --------------------------------------------------------

--
-- Table structure for table `mcs_client`
--

DROP TABLE IF EXISTS `mcs_client`;
CREATE TABLE IF NOT EXISTS `mcs_client` (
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

--
-- Dumping data for table `mcs_client`
--

INSERT INTO `mcs_client` (`id`, `client_name`, `gender`, `email`, `contact`, `address`, `url`, `create_date`, `status`, `razorpay_dataKey`, `paytm_Mkey`, `paytm_MID`, `paytm_Website`, `razorpay_secret_key`) VALUES
(1, 'kamarhati Municipality', '', 'kamarhati_municipality@rediffmail.com', 3325443900, '1, M.M. Feeder Road, P.O. Belgharia\n24-Parganas (North). Kolkata-700056, West-Bengal, India', 'http://localhost/HolidayHome/hotels_list', '2020-02-06 07:26:39', 'Active', 'rzp_test_LslSff1SYhm6qV', '799#NQae!Vmkp2@H', 'VSefvd83514581465226', 'WEBSTAGING', '9qCWVeX6FJfXTGKLeB9oyg6K');

-- --------------------------------------------------------

--
-- Table structure for table `mcs_client_offer_condition`
--

DROP TABLE IF EXISTS `mcs_client_offer_condition`;
CREATE TABLE IF NOT EXISTS `mcs_client_offer_condition` (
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
) ENGINE=InnoDB AUTO_INCREMENT=53 DEFAULT CHARSET=latin1 ROW_FORMAT=COMPACT;

--
-- Dumping data for table `mcs_client_offer_condition`
--

INSERT INTO `mcs_client_offer_condition` (`id`, `name`, `discount_from`, `discount_to`, `description`, `add_discount`, `rate_in_amount`, `rate_in_percentage`, `client_id`, `status`, `create_date`, `create_by`, `update_date`, `update_by`) VALUES
(50, 'Basant Utsav Offer', '2020-02-01 00:00:00', '2020-03-31 23:55:00', 'hjfjgjh', 'discount', 0.00, 7.00, 1, 'Active', '2020-02-11 17:22:38', 1, '2020-02-11 17:22:38', 1),
(51, 'MONSOON MAGIC', '2020-03-24 12:45:00', '2020-04-05 23:55:00', '<p>Test</p>', 'discount', 0.00, 10.00, 1, 'Active', '2020-03-24 12:45:24', 1, '2020-03-24 12:45:24', 1),
(52, 'cvbcvfgfdh', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '<p>fghdfghdfghdf</p>', 'discount', 0.00, 0.00, 1, 'Active', '2020-03-18 17:36:23', 1, '2020-03-18 17:36:23', 1);

-- --------------------------------------------------------

--
-- Table structure for table `mcs_client_offer_condition_room_type`
--

DROP TABLE IF EXISTS `mcs_client_offer_condition_room_type`;
CREATE TABLE IF NOT EXISTS `mcs_client_offer_condition_room_type` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `offer_id` int(11) NOT NULL,
  `hotel_id` int(11) NOT NULL,
  `room_type` int(11) NOT NULL,
  `client_id` int(11) NOT NULL,
  `create_date` datetime NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=71 DEFAULT CHARSET=latin1 ROW_FORMAT=COMPACT;

--
-- Dumping data for table `mcs_client_offer_condition_room_type`
--

INSERT INTO `mcs_client_offer_condition_room_type` (`id`, `offer_id`, `hotel_id`, `room_type`, `client_id`, `create_date`) VALUES
(53, 50, 38, 19, 1, '2020-02-11 17:22:48'),
(54, 50, 41, 19, 1, '2020-02-11 17:22:48'),
(55, 50, 41, 20, 1, '2020-02-11 17:22:48'),
(56, 50, 39, 20, 1, '2020-02-11 17:22:48'),
(69, 51, 51, 20, 1, '2020-03-24 12:45:24'),
(70, 51, 51, 24, 1, '2020-03-24 12:45:24');

-- --------------------------------------------------------

--
-- Table structure for table `mcs_coupon`
--

DROP TABLE IF EXISTS `mcs_coupon`;
CREATE TABLE IF NOT EXISTS `mcs_coupon` (
  `couponId` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `couponCode` varchar(15) NOT NULL,
  `effectiveDate` datetime NOT NULL,
  `expiryDate` datetime NOT NULL,
  `discountType` enum('percentage','flat') NOT NULL,
  `discountValue` decimal(10,0) NOT NULL,
  `maximumDiscount` decimal(10,0) NOT NULL,
  `minimumBillingAmount` decimal(10,0) NOT NULL,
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
) ENGINE=InnoDB AUTO_INCREMENT=24 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `mcs_coupon`
--

INSERT INTO `mcs_coupon` (`couponId`, `couponCode`, `effectiveDate`, `expiryDate`, `discountType`, `discountValue`, `maximumDiscount`, `minimumBillingAmount`, `visibleToUser`, `allowedPerUser`, `forNewUser`, `repetition_day`, `createdBy`, `createdOn`, `updatedBy`, `updatedOn`, `description`, `client_id`) VALUES
(1, 'J8YPSP3X6E', '2020-02-05 19:25:00', '2021-04-30 19:55:00', 'flat', '50', '0', '500', 1, 1, 1, 0, 1, '2020-02-05 19:28:46', 1, '2020-02-07 13:53:25', '<p>terms and condition</p>', 1),
(3, 'KTXPQRVIZL', '2020-02-20 11:35:00', '2020-07-31 19:35:00', 'flat', '105', '0', '500', 1, 5, 0, 0, 1, '2020-02-06 11:52:50', 1, '2020-03-18 17:28:40', '<p>testing</p>', 1),
(4, '8AR77QFDG6', '2020-02-09 19:20:00', '2020-07-31 19:25:00', 'flat', '20', '0', '100', 1, 1, 0, 0, 1, '2020-02-10 19:24:51', 1, '2020-02-10 19:24:51', '<p>hello</p>', 1),
(5, '8X5VA9DP1A', '2020-02-09 19:20:00', '2020-09-30 19:30:00', 'percentage', '10', '200', '100', 1, 10, 0, 0, 1, '2020-02-10 19:32:46', 1, '2020-02-10 19:32:46', '<p>aaaaaa</p>', 1),
(15, 'OKO3Q541E2', '2020-03-18 16:33:00', '2020-04-05 23:55:00', 'percentage', '10', '500', '100', 1, 12, 1, 0, 1, '2020-03-18 16:38:52', 1, '2020-03-18 16:38:52', '<p>vfcvdfgdfgd</p>', 1),
(16, '9MGHSVR33V', '2020-03-24 12:15:00', '2022-03-31 23:55:00', 'flat', '0', '0', '100', 1, 1, 1, 0, 1, '2020-03-24 12:18:51', 1, '2020-03-24 12:24:17', '<p>test</p>', 1),
(17, 'G56541Y51R', '2020-04-02 13:10:00', '2020-05-10 23:55:00', 'percentage', '12', '300', '100', 1, 1, 1, 0, 1, '2020-04-02 13:11:28', 1, '2020-04-02 13:11:28', '<p>dfgsdgfsdgsdfgsd</p>', 1),
(18, '41EDBSP0X0', '2020-04-02 13:11:00', '2020-05-10 23:55:00', 'percentage', '12', '200', '100', 1, 1, 1, 0, 1, '2020-04-02 13:12:12', 1, '2020-04-02 13:12:12', '<p>fgdgfdgd</p>', 1),
(19, 'MQSHFHJ0Y4', '2020-04-02 13:12:00', '2020-05-10 23:55:00', 'percentage', '10', '300', '100', 0, 50, 0, 0, 1, '2020-04-02 13:12:44', 1, '2020-04-02 13:12:44', '', 1),
(20, 'S48LD2W1XT', '2020-04-03 15:17:00', '2020-05-10 23:55:00', 'percentage', '10', '200', '100', 1, 1, 1, 0, 1, '2020-04-03 15:17:57', 1, '2020-04-03 15:17:57', '<p>fgdgdgdfg</p>', 1),
(21, 'AF3M2S1QAQ', '2020-04-03 15:23:00', '2020-05-10 23:55:00', 'percentage', '10', '500', '100', 1, 1, 1, 360, 1, '2020-04-03 15:23:39', 1, '2020-04-03 15:23:39', '<p>fgdgdgfd</p>', 1),
(22, 'XRDEHBXXOF', '2020-04-03 15:24:00', '2020-05-10 23:55:00', 'percentage', '10', '500', '100', 1, 50, 0, 0, 1, '2020-04-03 15:24:44', 1, '2020-04-03 15:24:44', '<p>sdfsdfsdf</p>', 1),
(23, '4SIDZK852P', '2020-04-03 15:33:00', '1970-01-01 05:30:00', 'percentage', '5', '300', '100', 1, 50, 0, 360, 1, '2020-04-03 15:35:20', 1, '2020-04-03 16:16:29', '<p>dfgsgfsdf</p>', 1);

-- --------------------------------------------------------

--
-- Table structure for table `mcs_date_format`
--

DROP TABLE IF EXISTS `mcs_date_format`;
CREATE TABLE IF NOT EXISTS `mcs_date_format` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `js` varchar(20) NOT NULL,
  `php` varchar(20) NOT NULL,
  `sql` varchar(20) DEFAULT NULL,
  UNIQUE KEY `id` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8;

--
-- Dumping data for table `mcs_date_format`
--

INSERT INTO `mcs_date_format` (`id`, `js`, `php`, `sql`) VALUES
(1, 'mm-dd-yyyy', 'm-d-Y', '%m-%d-%Y'),
(2, 'mm/dd/yyyy', 'm/d/Y', '%m/%d/%Y'),
(3, 'mm.dd.yyyy', 'm.d.Y', '%m.%d.%Y'),
(4, 'dd-mm-yyyy', 'd-m-Y', '%d-%m-%Y'),
(5, 'D, d M, yyyy', 'D, d M, Y', '%a, %d %b, %Y'),
(6, 'dd.mm.yyyy', 'd.m.Y', '%d.%m.%Y');

-- --------------------------------------------------------

--
-- Table structure for table `mcs_departments`
--

DROP TABLE IF EXISTS `mcs_departments`;
CREATE TABLE IF NOT EXISTS `mcs_departments` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(30) NOT NULL,
  UNIQUE KEY `id` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=40 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `mcs_departments`
--

INSERT INTO `mcs_departments` (`id`, `name`) VALUES
(1, 'Chairman'),
(2, 'Vice-Chairman'),
(3, 'EO'),
(4, 'OSD'),
(5, 'CA'),
(6, 'AFC'),
(7, 'ACCOUNTS (Gnl)'),
(8, 'ACCOUNTS (Pension Scheme)'),
(9, 'Estd'),
(10, 'IT'),
(11, 'PH'),
(12, 'W.W'),
(13, 'STORE'),
(14, 'RECEIVING'),
(15, 'LICENCE'),
(16, 'TC'),
(17, 'Assessment'),
(18, 'Water Charge'),
(19, 'Record'),
(20, 'Hall'),
(21, 'Vehicles'),
(22, 'PWD'),
(23, 'PW(B)'),
(24, 'Legal cell'),
(25, 'NUHM'),
(26, 'NULM'),
(27, 'MYO'),
(28, 'WAGES'),
(29, 'FRONT OFFICE'),
(30, 'FO'),
(31, 'OS'),
(32, 'BIMAL SAHA (CIC)'),
(33, 'NABIN GHOSAL (CIC)'),
(34, 'SAMIRAN DAS (CIC)'),
(35, 'BISWAJIT SAHA (CIC)'),
(36, 'KALAMUDDIN ANSARI (CIC)'),
(37, 'DESPATCH'),
(38, 'ACCOUNTANT'),
(39, 'ADVOCATE');

-- --------------------------------------------------------

--
-- Table structure for table `mcs_document_types`
--

DROP TABLE IF EXISTS `mcs_document_types`;
CREATE TABLE IF NOT EXISTS `mcs_document_types` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `type` varchar(20) NOT NULL,
  `code` varchar(2) NOT NULL,
  UNIQUE KEY `id` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `mcs_facility`
--

DROP TABLE IF EXISTS `mcs_facility`;
CREATE TABLE IF NOT EXISTS `mcs_facility` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  `price` float(20,2) NOT NULL,
  `client_id` bigint(20) NOT NULL,
  `create_date` datetime NOT NULL,
  `create_by` int(11) NOT NULL,
  `update_by` int(11) NOT NULL,
  `update_date` datetime NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `mcs_facility`
--

INSERT INTO `mcs_facility` (`id`, `name`, `price`, `client_id`, `create_date`, `create_by`, `update_by`, `update_date`) VALUES
(5, 'A.C', 500.00, 1, '2020-01-27 15:36:32', 1, 0, '0000-00-00 00:00:00'),
(6, 'T.V', 200.00, 1, '2020-01-27 15:36:40', 1, 0, '0000-00-00 00:00:00'),
(7, 'Fan', 1200.00, 1, '2020-01-27 15:36:46', 1, 1, '2020-02-13 18:26:28'),
(9, 'Facility 2', 102.30, 1, '2020-01-27 18:27:10', 1, 1, '2020-01-28 10:48:31'),
(10, 'Facility 1', 395.00, 1, '2020-01-27 18:37:15', 1, 1, '2020-01-27 18:38:23'),
(13, 'Test Admin 3', 500.00, 2, '2020-01-30 17:43:18', 23, 23, '2020-01-30 17:50:47'),
(14, 'Test Admin 2', 510.25, 2, '2020-01-30 17:45:09', 23, 23, '2020-01-30 17:51:21'),
(15, 'SPA ', 2000.00, 1, '2020-03-12 12:53:25', 1, 1, '2020-03-12 12:53:25'),
(16, 'ROOM CLEANING', 0.00, 1, '2020-03-12 15:18:29', 1, 1, '2020-03-12 15:18:29'),
(17, 'test user 1', 1000.00, 1, '2020-03-24 18:23:46', 49, 49, '2020-03-24 18:25:58');

-- --------------------------------------------------------

--
-- Table structure for table `mcs_groupdepartmentcoupon`
--

DROP TABLE IF EXISTS `mcs_groupdepartmentcoupon`;
CREATE TABLE IF NOT EXISTS `mcs_groupdepartmentcoupon` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `coupon_id` int(11) NOT NULL,
  `group_id` int(11) NOT NULL,
  `dept_id` int(11) NOT NULL,
  `client_id` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=78 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `mcs_groupdepartmentcoupon`
--

INSERT INTO `mcs_groupdepartmentcoupon` (`id`, `coupon_id`, `group_id`, `dept_id`, `client_id`) VALUES
(17, 1, 1, 0, 1),
(18, 4, 1, 0, 1),
(19, 5, 0, 0, 1),
(20, 6, 0, 0, 1),
(21, 7, 0, 0, 1),
(22, 8, 3, 1, 1),
(23, 9, 3, 1, 1),
(24, 10, 0, 0, 1),
(25, 11, 2, 0, 1),
(26, 11, 3, 2, 1),
(27, 11, 3, 3, 1),
(28, 12, 1, 0, 1),
(29, 12, 2, 0, 1),
(30, 12, 3, 1, 1),
(31, 12, 3, 2, 1),
(32, 12, 3, 3, 1),
(33, 13, 1, 0, 1),
(34, 13, 2, 0, 1),
(35, 13, 3, 2, 1),
(36, 13, 3, 3, 1),
(37, 13, 3, 4, 1),
(38, 14, 1, 0, 1),
(39, 14, 2, 0, 1),
(40, 14, 3, 1, 1),
(41, 14, 3, 2, 1),
(42, 14, 3, 3, 1),
(43, 15, 1, 0, 1),
(44, 15, 2, 0, 1),
(45, 15, 3, 1, 1),
(46, 15, 3, 2, 1),
(47, 15, 3, 4, 1),
(48, 3, 3, 2, 1),
(49, 3, 3, 7, 1),
(58, 16, 1, 0, 1),
(59, 16, 2, 0, 1),
(60, 16, 3, 2, 1),
(61, 16, 3, 3, 1),
(62, 17, 2, 0, 1),
(63, 17, 3, 1, 1),
(64, 17, 3, 2, 1),
(65, 17, 3, 3, 1),
(66, 17, 4, 0, 1),
(67, 18, 2, 0, 1),
(68, 19, 0, 0, 1),
(69, 20, 2, 0, 1),
(70, 20, 3, 1, 1),
(71, 20, 3, 2, 1),
(72, 21, 3, 1, 1),
(73, 21, 3, 2, 1),
(74, 21, 3, 3, 1),
(75, 22, 0, 0, 1),
(77, 23, 0, 0, 1);

-- --------------------------------------------------------

--
-- Table structure for table `mcs_groups`
--

DROP TABLE IF EXISTS `mcs_groups`;
CREATE TABLE IF NOT EXISTS `mcs_groups` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(20) NOT NULL,
  `description` varchar(100) NOT NULL,
  UNIQUE KEY `id` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8;

--
-- Dumping data for table `mcs_groups`
--

INSERT INTO `mcs_groups` (`id`, `name`, `description`) VALUES
(1, 'admin', 'Admin'),
(2, 'operator', 'Operator'),
(3, 'employee', 'Employee'),
(4, 'agency', 'Agency'),
(5, 'external', 'External'),
(6, 'hotel_operator', 'Hotel Operator');

-- --------------------------------------------------------

--
-- Table structure for table `mcs_hotel_amenities`
--

DROP TABLE IF EXISTS `mcs_hotel_amenities`;
CREATE TABLE IF NOT EXISTS `mcs_hotel_amenities` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `hotel_id` int(11) NOT NULL,
  `amenity_id` int(11) NOT NULL,
  `description` text,
  `create_date` datetime NOT NULL,
  `create_by` int(11) NOT NULL,
  `update_date` datetime NOT NULL,
  `update_by` int(11) NOT NULL,
  `client_id` int(11) NOT NULL,
  UNIQUE KEY `id` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=89 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `mcs_hotel_amenities`
--

INSERT INTO `mcs_hotel_amenities` (`id`, `hotel_id`, `amenity_id`, `description`, `create_date`, `create_by`, `update_date`, `update_by`, `client_id`) VALUES
(49, 38, 3, 'Space for 20 Cars', '2020-02-17 12:07:45', 1, '2020-02-17 12:07:45', 1, 1),
(50, 38, 4, 'Chargable', '2020-02-17 12:07:45', 1, '2020-02-17 12:07:45', 1, 1),
(51, 41, 4, 'Chargable', '2020-02-17 12:07:45', 1, '2020-02-17 12:07:45', 1, 1),
(52, 41, 3, 'Space for 20 Cars', '2020-02-17 12:07:45', 1, '2020-02-17 12:07:45', 1, 1),
(53, 48, 1, '', '2020-02-17 16:30:43', 1, '2020-02-17 16:30:43', 1, 1),
(54, 48, 2, '', '2020-02-17 16:30:43', 1, '2020-02-17 16:30:43', 1, 1),
(73, 51, 1, 'OPEN FOR ALL BOARDERS', '2020-03-19 11:23:51', 1, '2020-03-19 11:23:51', 1, 1),
(74, 51, 2, 'OPEN FOR ONLY ROYAL ROOM BOARDERS', '2020-03-19 11:23:51', 1, '2020-03-19 11:23:51', 1, 1),
(75, 51, 3, 'OPEN FOR ALL', '2020-03-19 11:23:51', 1, '2020-03-19 11:23:51', 1, 1),
(76, 51, 4, 'OPEN FOR ALL BOARDERS (CHARGEABLE)', '2020-03-19 11:23:51', 1, '2020-03-19 11:23:51', 1, 1),
(77, 51, 5, 'OPEN FOR ALL', '2020-03-19 11:23:51', 1, '2020-03-19 11:23:51', 1, 1),
(78, 51, 6, 'OPEN FOR ALL', '2020-03-19 11:23:51', 1, '2020-03-19 11:23:51', 1, 1),
(84, 52, 1, 'Swimming Pool', '2020-03-24 13:04:51', 1, '2020-03-24 13:04:51', 1, 1),
(85, 52, 2, 'Gym', '2020-03-24 13:04:51', 1, '2020-03-24 13:04:51', 1, 1),
(86, 52, 3, 'Car parking', '2020-03-24 13:04:51', 1, '2020-03-24 13:04:51', 1, 1),
(87, 52, 4, 'Pick Up & Drop', '2020-03-24 13:04:51', 1, '2020-03-24 13:04:51', 1, 1),
(88, 52, 5, 'Doctor On Call', '2020-03-24 13:04:51', 1, '2020-03-24 13:04:51', 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `mcs_hotel_category`
--

DROP TABLE IF EXISTS `mcs_hotel_category`;
CREATE TABLE IF NOT EXISTS `mcs_hotel_category` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `hotel_id` int(11) NOT NULL,
  `cat_id` int(11) NOT NULL,
  `adult_capacity` int(11) NOT NULL,
  `child_capacity` int(11) NOT NULL,
  `price` float NOT NULL,
  `create_date` datetime NOT NULL,
  `create_by` int(11) NOT NULL,
  `update_date` datetime NOT NULL,
  `update_by` int(11) NOT NULL,
  `client_id` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=100 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `mcs_hotel_category`
--

INSERT INTO `mcs_hotel_category` (`id`, `hotel_id`, `cat_id`, `adult_capacity`, `child_capacity`, `price`, `create_date`, `create_by`, `update_date`, `update_by`, `client_id`) VALUES
(4, 41, 24, 2, 2, 800, '0000-00-00 00:00:00', 1, '0000-00-00 00:00:00', 1, 1),
(5, 41, 19, 2, 2, 900, '0000-00-00 00:00:00', 1, '0000-00-00 00:00:00', 1, 1),
(6, 41, 20, 2, 2, 700, '0000-00-00 00:00:00', 1, '0000-00-00 00:00:00', 1, 1),
(7, 42, 24, 2, 2, 800, '0000-00-00 00:00:00', 1, '0000-00-00 00:00:00', 1, 1),
(8, 42, 19, 2, 2, 150, '0000-00-00 00:00:00', 1, '0000-00-00 00:00:00', 1, 1),
(9, 42, 20, 2, 2, 500.8, '0000-00-00 00:00:00', 1, '0000-00-00 00:00:00', 1, 1),
(10, 43, 24, 2, 2, 980, '0000-00-00 00:00:00', 1, '0000-00-00 00:00:00', 1, 1),
(11, 43, 19, 2, 2, 400, '0000-00-00 00:00:00', 1, '0000-00-00 00:00:00', 1, 1),
(12, 43, 20, 2, 2, 200, '0000-00-00 00:00:00', 1, '0000-00-00 00:00:00', 1, 1),
(70, 39, 24, 2, 2, 1200, '2020-02-17 12:07:45', 1, '2020-02-17 12:07:45', 1, 1),
(71, 39, 19, 2, 2, 7200, '2020-02-17 12:07:45', 1, '2020-02-17 12:07:45', 1, 1),
(72, 39, 20, 2, 2, 12000, '2020-02-17 12:07:45', 1, '2020-02-17 12:07:45', 1, 1),
(73, 47, 24, 2, 2, 500, '2020-02-17 16:29:12', 1, '2020-02-17 16:29:12', 1, 1),
(74, 47, 20, 4, 4, 700, '2020-02-17 16:29:12', 1, '2020-02-17 16:29:12', 1, 1),
(75, 48, 24, 2, 2, 500, '2020-02-17 16:30:43', 1, '2020-02-17 16:30:43', 1, 1),
(76, 48, 20, 4, 4, 700, '2020-02-17 16:30:43', 1, '2020-02-17 16:30:43', 1, 1),
(77, 38, 24, 2, 2, 1200, '2020-02-25 00:00:00', 1, '2020-02-25 00:00:00', 1, 1),
(78, 38, 19, 2, 2, 1400, '0000-00-00 00:00:00', 0, '0000-00-00 00:00:00', 0, 1),
(79, 38, 20, 2, 2, 1300, '0000-00-00 00:00:00', 0, '0000-00-00 00:00:00', 0, 1),
(89, 51, 24, 4, 2, 1200, '2020-03-19 11:23:51', 1, '2020-03-19 11:23:51', 1, 1),
(90, 51, 19, 2, 0, 500, '2020-03-19 11:23:51', 1, '2020-03-19 11:23:51', 1, 1),
(91, 51, 20, 2, 1, 2000, '2020-03-19 11:23:51', 1, '2020-03-19 11:23:51', 1, 1),
(96, 52, 24, 2, 2, 5000, '2020-03-24 13:04:51', 1, '2020-03-24 13:04:51', 1, 1),
(97, 52, 19, 2, 2, 3000, '2020-03-24 13:04:51', 1, '2020-03-24 13:04:51', 1, 1),
(98, 52, 20, 2, 2, 10000, '2020-03-24 13:04:51', 1, '2020-03-24 13:04:51', 1, 1),
(99, 52, 24, 2, 2, 15000, '2020-03-24 13:04:51', 1, '2020-03-24 13:04:51', 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `mcs_hotel_image`
--

DROP TABLE IF EXISTS `mcs_hotel_image`;
CREATE TABLE IF NOT EXISTS `mcs_hotel_image` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `hotel_id` int(11) NOT NULL,
  `image` varchar(100) NOT NULL,
  `create_date` datetime NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=123 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `mcs_hotel_image`
--

INSERT INTO `mcs_hotel_image` (`id`, `hotel_id`, `image`, `create_date`) VALUES
(97, 40, '9185720200203170641.jpeg', '2020-02-03 17:06:42'),
(98, 40, '6893620200203170642.jpeg', '2020-02-03 17:06:42'),
(99, 38, '7065120200206140309.jpeg', '2020-02-06 14:03:09'),
(100, 38, '272220200206140309.jpeg', '2020-02-06 14:03:09'),
(101, 38, '9064020200206140309.jpeg', '2020-02-06 14:03:09'),
(103, 39, '9903520200206140434.jpeg', '2020-02-06 14:04:34'),
(104, 39, '7630920200206140434.jpeg', '2020-02-06 14:04:34'),
(105, 41, '6321720200207132045.jpeg', '2020-02-07 13:20:46'),
(106, 42, '9301420200207132507.jpeg', '2020-02-07 13:25:07'),
(107, 43, '4865720200207132612.jpeg', '2020-02-07 13:26:12'),
(108, 43, '2881120200207132612.jpeg', '2020-02-07 13:26:12'),
(109, 43, '8908020200207132612.jpeg', '2020-02-07 13:26:12'),
(110, 44, '9031920200207132812.jpeg', '2020-02-07 13:28:12'),
(111, 44, '8878420200207132812.jpeg', '2020-02-07 13:28:12'),
(112, 45, '6990320200207133029.jpeg', '2020-02-07 13:30:29'),
(113, 45, '9153720200207133029.jpeg', '2020-02-07 13:30:29'),
(114, 45, '3557120200207133029.jpeg', '2020-02-07 13:30:29'),
(115, 45, '244420200207133029.jpeg', '2020-02-07 13:30:29'),
(116, 46, '6766920200217162802.jpeg', '2020-02-17 16:28:02'),
(117, 47, '6275920200217162912.jpeg', '2020-02-17 16:29:12'),
(118, 48, '3087120200217163043.jpeg', '2020-02-17 16:30:43'),
(119, 52, '9766520200324130302.jpeg', '2020-03-24 13:03:02'),
(120, 52, '6601520200324130302.jpeg', '2020-03-24 13:03:02'),
(121, 52, '3337720200324130302.jpeg', '2020-03-24 13:03:02'),
(122, 52, '4921220200324130302.jpeg', '2020-03-24 13:03:02');

-- --------------------------------------------------------

--
-- Table structure for table `mcs_hotel_master`
--

DROP TABLE IF EXISTS `mcs_hotel_master`;
CREATE TABLE IF NOT EXISTS `mcs_hotel_master` (
  `id` int(20) NOT NULL AUTO_INCREMENT,
  `hotel_name` varchar(100) NOT NULL,
  `addrs` varchar(200) NOT NULL,
  `street` varchar(200) NOT NULL,
  `city` varchar(50) NOT NULL,
  `state` varchar(50) NOT NULL,
  `country` varchar(100) NOT NULL,
  `pin_code` int(10) NOT NULL,
  `latitude` varchar(200) NOT NULL,
  `longitude` varchar(200) NOT NULL,
  `contact` int(10) NOT NULL,
  `description` text,
  `checkin_time` time NOT NULL,
  `checkout_time` time NOT NULL,
  `create_date` datetime NOT NULL,
  `create_by` int(11) NOT NULL,
  `update_date` datetime NOT NULL,
  `update_by` int(11) NOT NULL,
  `client_id` int(20) NOT NULL,
  `status` enum('Active','Deactive','Comming_Soon') NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=53 DEFAULT CHARSET=latin1 ROW_FORMAT=COMPACT;

--
-- Dumping data for table `mcs_hotel_master`
--

INSERT INTO `mcs_hotel_master` (`id`, `hotel_name`, `addrs`, `street`, `city`, `state`, `country`, `pin_code`, `latitude`, `longitude`, `contact`, `description`, `checkin_time`, `checkout_time`, `create_date`, `create_by`, `update_date`, `update_by`, `client_id`, `status`) VALUES
(38, 'Moon Light', 'puri', '33/2/A VIP Road', '429', '26', '', 746512, '345345.6575676', '456345345.567876g', 1234567890, '', '10:00:00', '09:00:00', '2020-02-03 16:55:18', 1, '2020-02-17 12:07:45', 1, 1, 'Active'),
(39, 'Night Vila', 'kolkata', 'EB Block Salt lake sec-5', '641', '36', 'India', 700071, '9790799.34545645', '345435.345456456', 1234567890, '<p>On the Insert tab, the galleries include items that are designed to coordinate with the overall look of your document. You can use these galleries to insert tables, headers, footers, lists, cover pages, and other document building blocks. When you create pictures, charts, or diagrams, they also coordinate with your current document look.</p>', '10:00:00', '09:00:00', '2020-02-03 17:05:46', 1, '2020-02-06 14:04:34', 1, 1, 'Active'),
(40, 'test', 'dfgdsgg', 'dsg4564', '4', '2', 'India', 123456, 'ert456456', '4565675675676', 1234567890, '', '10:00:00', '09:00:00', '2020-02-03 17:06:41', 1, '2020-02-04 14:14:25', 23, 2, 'Active'),
(41, 'Hotel 1', 'Maniktala , post garden', 'Garder Vila', '641', '36', 'india', 700001, '0.4546541161651', '0.4154554', 2147483647, '', '10:00:00', '09:00:00', '2020-02-07 13:20:45', 1, '2020-02-07 13:20:45', 1, 1, 'Active'),
(42, 'Hotel 2', 'Naihati', 'Baharia', '644', '36', 'India', 897845, '.0521654165', '.0465465', 1223455678, '', '10:00:00', '09:00:00', '2020-02-07 13:25:07', 1, '2020-02-07 13:25:07', 1, 1, 'Active'),
(43, 'Anita Apartment', 'Belgharia', 'R.R.Road', '641', '36', 'India', 789564, '12.04552125415', '1321.148546546874', 2147483647, '', '10:00:00', '09:00:00', '2020-02-07 13:26:12', 1, '2020-02-07 13:26:12', 1, 1, 'Comming_Soon'),
(44, 'Mangaldip Plaza', 'Konaveli', 'Konaveli road ', '308', '20', 'India', 866660, '465.41668', '4141.54545454', 2147483647, '', '10:00:00', '09:00:00', '2020-02-07 13:28:12', 1, '2020-02-07 13:28:12', 1, 1, 'Active'),
(45, 'Rodenhorse Building', 'Chirupella ', 'Ashmira road', '498', '31', 'India', 566662, '416541.436546464684864', '651.165464654', 2147483647, '', '10:00:00', '09:00:00', '2020-02-07 13:30:29', 1, '2020-02-07 13:30:29', 1, 1, 'Active'),
(48, 'test hotel', 'Belgharia', '', '548', '35', 'India', 700056, '345345.6575676', '456345345.567876g', 1234567891, NULL, '10:00:00', '09:00:00', '2020-02-17 16:30:43', 1, '2020-02-17 16:30:43', 1, 1, 'Active'),
(50, 'Test Hotel', 'puri', '', '5', '2', 'India', 746512, '', '', 1234567890, NULL, '00:00:00', '00:00:00', '2020-03-03 14:07:40', 1, '2020-03-20 18:40:57', 1, 1, 'Active'),
(51, 'BOLAKA', 'new digha', '', '647', '36', 'India', 700001, '', '', 2147483647, NULL, '00:00:00', '00:00:00', '2020-03-12 12:49:07', 1, '2020-03-19 11:23:51', 1, 1, 'Active'),
(52, 'Test new', 'Abc', '', '641', '36', 'India', 700710, '65757567.ghjjghjghj', '65787987l.thfhdfhgf', 2147483647, NULL, '00:00:00', '00:00:00', '2020-03-24 13:03:02', 1, '2020-03-24 13:04:51', 1, 1, 'Active');

-- --------------------------------------------------------

--
-- Table structure for table `mcs_login_attempts`
--

DROP TABLE IF EXISTS `mcs_login_attempts`;
CREATE TABLE IF NOT EXISTS `mcs_login_attempts` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `ip_address` varbinary(16) NOT NULL,
  `login` varchar(100) NOT NULL,
  `time` int(11) UNSIGNED DEFAULT NULL,
  UNIQUE KEY `id` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `mcs_menu`
--

DROP TABLE IF EXISTS `mcs_menu`;
CREATE TABLE IF NOT EXISTS `mcs_menu` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `li_class_name` varchar(200) NOT NULL,
  `menu_name` varchar(200) NOT NULL,
  `icon_class` varchar(200) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `mcs_menu`
--

INSERT INTO `mcs_menu` (`id`, `li_class_name`, `menu_name`, `icon_class`) VALUES
(4, 'mm_auth mm_customers mm_suppliers mm_billers', 'Users', 'fa fa-users'),
(5, 'mm_facility_controller', 'Facility', 'fa fa-tasks'),
(6, 'mm_category_controller', 'Room Types', 'fa fa-tasks'),
(7, 'mm_hotel_controller', 'Hotel', 'fa fa-building'),
(8, 'mm_offer_condition_controller', 'Price Rules', 'fa fa-tasks'),
(9, 'mm_coupon', 'Coupon', 'fas fa-tags'),
(10, 'mm_booking_controller', 'Booking', 'fa fa-bookmark');

-- --------------------------------------------------------

--
-- Table structure for table `mcs_migrations`
--

DROP TABLE IF EXISTS `mcs_migrations`;
CREATE TABLE IF NOT EXISTS `mcs_migrations` (
  `version` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `mcs_migrations`
--

INSERT INTO `mcs_migrations` (`version`) VALUES
(316);

-- --------------------------------------------------------

--
-- Table structure for table `mcs_notifications`
--

DROP TABLE IF EXISTS `mcs_notifications`;
CREATE TABLE IF NOT EXISTS `mcs_notifications` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `comment` text NOT NULL,
  `date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `from_date` datetime DEFAULT NULL,
  `till_date` datetime DEFAULT NULL,
  `scope` tinyint(1) NOT NULL DEFAULT '3',
  UNIQUE KEY `id` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `mcs_other_charges`
--

DROP TABLE IF EXISTS `mcs_other_charges`;
CREATE TABLE IF NOT EXISTS `mcs_other_charges` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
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

--
-- Dumping data for table `mcs_other_charges`
--

INSERT INTO `mcs_other_charges` (`id`, `name`, `type`, `value`, `create_by`, `create_date`, `update_by`, `update_date`, `client_id`) VALUES
(1, 'Service Charge', 'percent', 2, 1, '2020-02-20 00:00:00', 1, '2020-02-20 00:00:00', 1),
(2, 'Convenience Fee', 'flat', 25.5, 1, '2020-02-20 00:00:00', 1, '2020-02-20 00:00:00', 1);

-- --------------------------------------------------------

--
-- Table structure for table `mcs_permissions`
--

DROP TABLE IF EXISTS `mcs_permissions`;
CREATE TABLE IF NOT EXISTS `mcs_permissions` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `menu_id` bigint(20) NOT NULL,
  `submenu_id` bigint(20) NOT NULL,
  UNIQUE KEY `id` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8;

--
-- Dumping data for table `mcs_permissions`
--

INSERT INTO `mcs_permissions` (`id`, `user_id`, `menu_id`, `submenu_id`) VALUES
(9, 49, 5, 0),
(10, 49, 5, 33),
(11, 49, 5, 34),
(12, 49, 5, 40),
(13, 49, 5, 39);

-- --------------------------------------------------------

--
-- Table structure for table `mcs_room`
--

DROP TABLE IF EXISTS `mcs_room`;
CREATE TABLE IF NOT EXISTS `mcs_room` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `hotel_id` int(11) NOT NULL,
  `room_no` varchar(50) NOT NULL,
  `floor_no` int(11) NOT NULL,
  `bed_capacity` int(11) NOT NULL,
  `client_id` int(11) NOT NULL,
  `status` enum('Available','Booking','Hold','Blocked') NOT NULL,
  `bed_type` int(11) NOT NULL,
  `create_by` int(11) NOT NULL,
  `create_date` datetime NOT NULL,
  `update_by` int(11) NOT NULL,
  `update_date` datetime NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=47 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `mcs_room`
--

INSERT INTO `mcs_room` (`id`, `hotel_id`, `room_no`, `floor_no`, `bed_capacity`, `client_id`, `status`, `bed_type`, `create_by`, `create_date`, `update_by`, `update_date`) VALUES
(41, 39, '10', 1, 0, 1, 'Available', 0, 1, '2020-03-26 17:36:41', 1, '2020-03-26 17:36:41'),
(42, 39, '11', 1, 0, 1, 'Available', 0, 1, '2020-03-26 17:36:59', 1, '2020-03-26 17:36:59'),
(43, 39, '12', 1, 0, 1, 'Available', 0, 1, '2020-03-26 17:48:27', 1, '2020-03-26 17:48:27'),
(44, 39, '13', 1, 0, 1, 'Available', 0, 1, '2020-03-26 18:33:09', 1, '2020-03-26 18:33:09'),
(45, 39, '14', 1, 0, 1, 'Available', 0, 1, '2020-03-26 19:11:35', 1, '2020-03-26 19:11:35'),
(46, 38, '11', 1, 0, 1, 'Available', 0, 1, '2020-04-03 11:23:37', 1, '2020-04-03 11:23:37');

-- --------------------------------------------------------

--
-- Table structure for table `mcs_room_type`
--

DROP TABLE IF EXISTS `mcs_room_type`;
CREATE TABLE IF NOT EXISTS `mcs_room_type` (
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
) ENGINE=InnoDB AUTO_INCREMENT=69 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `mcs_room_type`
--

INSERT INTO `mcs_room_type` (`id`, `hotel_id`, `room_id`, `room_type`, `price`, `parity`, `create_by`, `create_date`, `client_id`) VALUES
(48, 39, 41, 24, 0.00, 1, 1, '2020-03-26 17:36:41', 1),
(49, 39, 41, 19, 0.00, 2, 1, '2020-03-26 17:36:41', 1),
(50, 39, 41, 20, 0.00, 3, 1, '2020-03-26 17:36:41', 1),
(51, 39, 42, 24, 0.00, 3, 1, '2020-03-26 17:36:59', 1),
(52, 39, 42, 19, 0.00, 1, 1, '2020-03-26 17:36:59', 1),
(53, 39, 42, 20, 0.00, 2, 1, '2020-03-26 17:36:59', 1),
(58, 39, 43, 24, 0.00, 1, 1, '2020-03-26 17:48:27', 1),
(59, 39, 43, 19, 0.00, 2, 1, '2020-03-26 17:48:27', 1),
(60, 39, 44, 24, 0.00, 1, 1, '2020-03-26 18:33:09', 1),
(61, 39, 44, 19, 0.00, 2, 1, '2020-03-26 18:33:09', 1),
(62, 39, 44, 20, 0.00, 3, 1, '2020-03-26 18:33:09', 1),
(63, 39, 45, 24, 0.00, 1, 1, '2020-03-26 19:11:35', 1),
(64, 39, 45, 19, 0.00, 2, 1, '2020-03-26 19:11:35', 1),
(65, 39, 45, 20, 0.00, 3, 1, '2020-03-26 19:11:35', 1),
(66, 38, 46, 24, 0.00, 3, 1, '2020-04-03 11:23:37', 1),
(67, 38, 46, 19, 0.00, 2, 1, '2020-04-03 11:23:37', 1),
(68, 38, 46, 20, 0.00, 1, 1, '2020-04-03 11:23:37', 1);

-- --------------------------------------------------------

--
-- Table structure for table `mcs_sessions`
--

DROP TABLE IF EXISTS `mcs_sessions`;
CREATE TABLE IF NOT EXISTS `mcs_sessions` (
  `id` varchar(40) NOT NULL,
  `ip_address` varchar(45) NOT NULL,
  `timestamp` int(10) UNSIGNED NOT NULL DEFAULT '0',
  `data` blob NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `mcs_sessions`
--

INSERT INTO `mcs_sessions` (`id`, `ip_address`, `timestamp`, `data`) VALUES
('0382bd937586983d5f206ecc5d2fd8297289922e', '::1', 1574918171, 0x5f5f63695f6c6173745f726567656e65726174657c693a313537343931373438393b7265717565737465645f706167657c733a303a22223b6964656e746974797c733a353a226f776e6572223b757365726e616d657c733a353a226f776e6572223b656d61696c7c733a31383a2273616c6573406d6168697275686f2e636f6d223b757365725f69647c733a313a2231223b6f6c645f6c6173745f6c6f67696e7c733a31303a2231353734383432333031223b6c6173745f69707c733a333a223a3a31223b6176617461727c4e3b67656e6465727c733a343a226d616c65223b67726f75705f69647c733a313a2231223b766965775f72696768747c733a313a2230223b656469745f72696768747c733a313a2230223b636f6d70616e795f69647c4e3b6465706172746d656e745f69647c733a313a2231223b6372656174655f72696768747c733a313a2231223b),
('081abea18e8fd1c6ac8c89fd4145ca0ff50db2af', '::1', 1574918845, 0x5f5f63695f6c6173745f726567656e65726174657c693a313537343931383834323b7265717565737465645f706167657c733a303a22223b6964656e746974797c733a353a226f776e6572223b757365726e616d657c733a353a226f776e6572223b656d61696c7c733a31383a2273616c6573406d6168697275686f2e636f6d223b757365725f69647c733a313a2231223b6f6c645f6c6173745f6c6f67696e7c733a31303a2231353734383432333031223b6c6173745f69707c733a333a223a3a31223b6176617461727c4e3b67656e6465727c733a343a226d616c65223b67726f75705f69647c733a313a2231223b766965775f72696768747c733a313a2230223b656469745f72696768747c733a313a2230223b636f6d70616e795f69647c4e3b6465706172746d656e745f69647c733a313a2231223b6372656174655f72696768747c733a313a2231223b),
('64a4f95c5b93fe4406aabfa9c4cf27983a3abcf6', '::1', 1574922756, 0x5f5f63695f6c6173745f726567656e65726174657c693a313537343932323337373b7265717565737465645f706167657c733a303a22223b6964656e746974797c733a353a226f776e6572223b757365726e616d657c733a353a226f776e6572223b656d61696c7c733a31383a2273616c6573406d6168697275686f2e636f6d223b757365725f69647c733a313a2231223b6f6c645f6c6173745f6c6f67696e7c733a31303a2231353734383432333031223b6c6173745f69707c733a333a223a3a31223b6176617461727c4e3b67656e6465727c733a343a226d616c65223b67726f75705f69647c733a313a2231223b766965775f72696768747c733a313a2230223b656469745f72696768747c733a313a2230223b636f6d70616e795f69647c4e3b6465706172746d656e745f69647c733a313a2231223b6372656174655f72696768747c733a313a2231223b),
('d6f22c9e4fa9a37677d91f459a4515e20cde402f', '::1', 1574923790, 0x5f5f63695f6c6173745f726567656e65726174657c693a313537343932323736313b7265717565737465645f706167657c733a303a22223b6964656e746974797c733a353a226f776e6572223b757365726e616d657c733a353a226f776e6572223b656d61696c7c733a31383a2273616c6573406d6168697275686f2e636f6d223b757365725f69647c733a313a2231223b6f6c645f6c6173745f6c6f67696e7c733a31303a2231353734383432333031223b6c6173745f69707c733a333a223a3a31223b6176617461727c4e3b67656e6465727c733a343a226d616c65223b67726f75705f69647c733a313a2231223b766965775f72696768747c733a313a2230223b656469745f72696768747c733a313a2230223b636f6d70616e795f69647c4e3b6465706172746d656e745f69647c733a313a2231223b6372656174655f72696768747c733a313a2231223b),
('468be9122f3571439d47000ff87ebd64665d31f2', '::1', 1574928230, 0x5f5f63695f6c6173745f726567656e65726174657c693a313537343932383232383b7265717565737465645f706167657c733a303a22223b6964656e746974797c733a353a226f776e6572223b757365726e616d657c733a353a226f776e6572223b656d61696c7c733a31383a2273616c6573406d6168697275686f2e636f6d223b757365725f69647c733a313a2231223b6f6c645f6c6173745f6c6f67696e7c733a31303a2231353734383432333031223b6c6173745f69707c733a333a223a3a31223b6176617461727c4e3b67656e6465727c733a343a226d616c65223b67726f75705f69647c733a313a2231223b766965775f72696768747c733a313a2230223b656469745f72696768747c733a313a2230223b636f6d70616e795f69647c4e3b6465706172746d656e745f69647c733a313a2231223b6372656174655f72696768747c733a313a2231223b),
('c5427410d3413db425823ecddb275e9e71508fe8', '::1', 1575005429, 0x5f5f63695f6c6173745f726567656e65726174657c693a313537353030353431383b7265717565737465645f706167657c733a303a22223b6964656e746974797c733a353a226f776e6572223b757365726e616d657c733a353a226f776e6572223b656d61696c7c733a31383a2273616c6573406d6168697275686f2e636f6d223b757365725f69647c733a313a2231223b6f6c645f6c6173745f6c6f67696e7c733a31303a2231353734393137343938223b6c6173745f69707c733a333a223a3a31223b6176617461727c4e3b67656e6465727c733a343a226d616c65223b67726f75705f69647c733a313a2231223b766965775f72696768747c733a313a2230223b656469745f72696768747c733a313a2230223b636f6d70616e795f69647c4e3b6465706172746d656e745f69647c733a313a2231223b6372656174655f72696768747c733a313a2231223b),
('46ec11e6b2c3ea9a5b7d91576e3f9ea886fe56ae', '::1', 1575007658, 0x5f5f63695f6c6173745f726567656e65726174657c693a313537353030373635383b7265717565737465645f706167657c733a303a22223b6964656e746974797c733a353a226f776e6572223b757365726e616d657c733a353a226f776e6572223b656d61696c7c733a31383a2273616c6573406d6168697275686f2e636f6d223b757365725f69647c733a313a2231223b6f6c645f6c6173745f6c6f67696e7c733a31303a2231353734393137343938223b6c6173745f69707c733a333a223a3a31223b6176617461727c4e3b67656e6465727c733a343a226d616c65223b67726f75705f69647c733a313a2231223b766965775f72696768747c733a313a2230223b656469745f72696768747c733a313a2230223b636f6d70616e795f69647c4e3b6465706172746d656e745f69647c733a313a2231223b6372656174655f72696768747c733a313a2231223b),
('1585e9bc60db6d4a943abdd02c22a5ca28c08d15', '::1', 1575009354, 0x5f5f63695f6c6173745f726567656e65726174657c693a313537353030393335333b7265717565737465645f706167657c733a303a22223b6964656e746974797c733a353a226f776e6572223b757365726e616d657c733a353a226f776e6572223b656d61696c7c733a31383a2273616c6573406d6168697275686f2e636f6d223b757365725f69647c733a313a2231223b6f6c645f6c6173745f6c6f67696e7c733a31303a2231353734393137343938223b6c6173745f69707c733a333a223a3a31223b6176617461727c4e3b67656e6465727c733a343a226d616c65223b67726f75705f69647c733a313a2231223b766965775f72696768747c733a313a2230223b656469745f72696768747c733a313a2230223b636f6d70616e795f69647c4e3b6465706172746d656e745f69647c733a313a2231223b6372656174655f72696768747c733a313a2231223b),
('ee656dae29d199c5f4461b201b4ee8c1734587c9', '::1', 1575010629, 0x5f5f63695f6c6173745f726567656e65726174657c693a313537353031303632333b7265717565737465645f706167657c733a303a22223b6964656e746974797c733a353a226f776e6572223b757365726e616d657c733a353a226f776e6572223b656d61696c7c733a31383a2273616c6573406d6168697275686f2e636f6d223b757365725f69647c733a313a2231223b6f6c645f6c6173745f6c6f67696e7c733a31303a2231353734393137343938223b6c6173745f69707c733a333a223a3a31223b6176617461727c4e3b67656e6465727c733a343a226d616c65223b67726f75705f69647c733a313a2231223b766965775f72696768747c733a313a2230223b656469745f72696768747c733a313a2230223b636f6d70616e795f69647c4e3b6465706172746d656e745f69647c733a313a2231223b6372656174655f72696768747c733a313a2231223b),
('cfb2327fe16fa76400f38de273b6bed9e720523e', '::1', 1575025382, 0x5f5f63695f6c6173745f726567656e65726174657c693a313537353032353137393b7265717565737465645f706167657c733a303a22223b6964656e746974797c733a353a226f776e6572223b757365726e616d657c733a353a226f776e6572223b656d61696c7c733a31383a2273616c6573406d6168697275686f2e636f6d223b757365725f69647c733a313a2231223b6f6c645f6c6173745f6c6f67696e7c733a31303a2231353735303234383939223b6c6173745f69707c733a333a223a3a31223b6176617461727c4e3b67656e6465727c733a343a226d616c65223b67726f75705f69647c733a313a2231223b766965775f72696768747c733a313a2230223b656469745f72696768747c733a313a2230223b636f6d70616e795f69647c4e3b6465706172746d656e745f69647c733a313a2231223b6372656174655f72696768747c733a313a2231223b),
('b92e04bd110ec1a2d6b69d7030596a7c86051315', '::1', 1575269500, 0x5f5f63695f6c6173745f726567656e65726174657c693a313537353236393438343b7265717565737465645f706167657c733a303a22223b6964656e746974797c733a353a226f776e6572223b757365726e616d657c733a353a226f776e6572223b656d61696c7c733a31383a2273616c6573406d6168697275686f2e636f6d223b757365725f69647c733a313a2231223b6f6c645f6c6173745f6c6f67696e7c733a31303a2231353735303235333730223b6c6173745f69707c733a333a223a3a31223b6176617461727c4e3b67656e6465727c733a343a226d616c65223b67726f75705f69647c733a313a2231223b766965775f72696768747c733a313a2230223b656469745f72696768747c733a313a2230223b636f6d70616e795f69647c4e3b6465706172746d656e745f69647c733a313a2231223b6372656174655f72696768747c733a313a2231223b),
('33fe09c0b9591643f5a3fe365b9a262d87e180cc', '::1', 1575270472, 0x5f5f63695f6c6173745f726567656e65726174657c693a313537353237303232323b7265717565737465645f706167657c733a303a22223b6964656e746974797c733a353a226f776e6572223b757365726e616d657c733a353a226f776e6572223b656d61696c7c733a31383a2273616c6573406d6168697275686f2e636f6d223b757365725f69647c733a313a2231223b6f6c645f6c6173745f6c6f67696e7c733a31303a2231353735303235333730223b6c6173745f69707c733a333a223a3a31223b6176617461727c4e3b67656e6465727c733a343a226d616c65223b67726f75705f69647c733a313a2231223b766965775f72696768747c733a313a2230223b656469745f72696768747c733a313a2230223b636f6d70616e795f69647c4e3b6465706172746d656e745f69647c733a313a2231223b6372656174655f72696768747c733a313a2231223b),
('bed894dff666157083e3386745042bff08f71e68', '::1', 1575272623, 0x5f5f63695f6c6173745f726567656e65726174657c693a313537353237323431303b7265717565737465645f706167657c733a303a22223b6964656e746974797c733a353a226f776e6572223b757365726e616d657c733a353a226f776e6572223b656d61696c7c733a31383a2273616c6573406d6168697275686f2e636f6d223b757365725f69647c733a313a2231223b6f6c645f6c6173745f6c6f67696e7c733a31303a2231353735303235333730223b6c6173745f69707c733a333a223a3a31223b6176617461727c4e3b67656e6465727c733a343a226d616c65223b67726f75705f69647c733a313a2231223b766965775f72696768747c733a313a2230223b656469745f72696768747c733a313a2230223b636f6d70616e795f69647c4e3b6465706172746d656e745f69647c733a313a2231223b6372656174655f72696768747c733a313a2231223b),
('2ad499a4ba93d5d47388bfd87ed2ff827d044bd1', '::1', 1575278354, 0x5f5f63695f6c6173745f726567656e65726174657c693a313537353237383137383b7265717565737465645f706167657c733a303a22223b6964656e746974797c733a353a226f776e6572223b757365726e616d657c733a353a226f776e6572223b656d61696c7c733a31383a2273616c6573406d6168697275686f2e636f6d223b757365725f69647c733a313a2231223b6f6c645f6c6173745f6c6f67696e7c733a31303a2231353735303235333730223b6c6173745f69707c733a333a223a3a31223b6176617461727c4e3b67656e6465727c733a343a226d616c65223b67726f75705f69647c733a313a2231223b766965775f72696768747c733a313a2230223b656469745f72696768747c733a313a2230223b636f6d70616e795f69647c4e3b6465706172746d656e745f69647c733a313a2231223b6372656174655f72696768747c733a313a2231223b),
('0ca7785e117753c4e8159b23895f60a56e57a813', '::1', 1575279937, 0x5f5f63695f6c6173745f726567656e65726174657c693a313537353237393930353b7265717565737465645f706167657c733a303a22223b6964656e746974797c733a353a226f776e6572223b757365726e616d657c733a353a226f776e6572223b656d61696c7c733a31383a2273616c6573406d6168697275686f2e636f6d223b757365725f69647c733a313a2231223b6f6c645f6c6173745f6c6f67696e7c733a31303a2231353735303235333730223b6c6173745f69707c733a333a223a3a31223b6176617461727c4e3b67656e6465727c733a343a226d616c65223b67726f75705f69647c733a313a2231223b766965775f72696768747c733a313a2230223b656469745f72696768747c733a313a2230223b636f6d70616e795f69647c4e3b6465706172746d656e745f69647c733a313a2231223b6372656174655f72696768747c733a313a2231223b),
('62833ea9390c5fe53a03646bd66a17ecbc750817', '::1', 1575444581, 0x5f5f63695f6c6173745f726567656e65726174657c693a313537353434343330363b7265717565737465645f706167657c733a303a22223b6964656e746974797c733a353a226f776e6572223b757365726e616d657c733a353a226f776e6572223b656d61696c7c733a31383a2273616c6573406d6168697275686f2e636f6d223b757365725f69647c733a313a2231223b6f6c645f6c6173745f6c6f67696e7c733a31303a2231353735323639343935223b6c6173745f69707c733a333a223a3a31223b6176617461727c4e3b67656e6465727c733a343a226d616c65223b67726f75705f69647c733a313a2231223b766965775f72696768747c733a313a2230223b656469745f72696768747c733a313a2230223b636f6d70616e795f69647c4e3b6465706172746d656e745f69647c733a313a2231223b6372656174655f72696768747c733a313a2231223b6572726f727c4e3b),
('9f0f691ba5c4715d6393fbfe8bf5084b774b7acd', '::1', 1575444902, 0x5f5f63695f6c6173745f726567656e65726174657c693a313537353434343634313b7265717565737465645f706167657c733a303a22223b6964656e746974797c733a353a226f776e6572223b757365726e616d657c733a353a226f776e6572223b656d61696c7c733a31383a2273616c6573406d6168697275686f2e636f6d223b757365725f69647c733a313a2231223b6f6c645f6c6173745f6c6f67696e7c733a31303a2231353735323639343935223b6c6173745f69707c733a333a223a3a31223b6176617461727c4e3b67656e6465727c733a343a226d616c65223b67726f75705f69647c733a313a2231223b766965775f72696768747c733a313a2230223b656469745f72696768747c733a313a2230223b636f6d70616e795f69647c4e3b6465706172746d656e745f69647c733a313a2231223b6372656174655f72696768747c733a313a2231223b6572726f727c4e3b),
('3f56fed52967d34b534c3299127009dc954b3223', '::1', 1575445274, 0x5f5f63695f6c6173745f726567656e65726174657c693a313537353434353032353b7265717565737465645f706167657c733a303a22223b6964656e746974797c733a353a226f776e6572223b757365726e616d657c733a353a226f776e6572223b656d61696c7c733a31383a2273616c6573406d6168697275686f2e636f6d223b757365725f69647c733a313a2231223b6f6c645f6c6173745f6c6f67696e7c733a31303a2231353735323639343935223b6c6173745f69707c733a333a223a3a31223b6176617461727c4e3b67656e6465727c733a343a226d616c65223b67726f75705f69647c733a313a2231223b766965775f72696768747c733a313a2230223b656469745f72696768747c733a313a2230223b636f6d70616e795f69647c4e3b6465706172746d656e745f69647c733a313a2231223b6372656174655f72696768747c733a313a2231223b6572726f727c4e3b),
('dfe47a36b0f8ef4a377f5faf1683e99547728435', '::1', 1575445380, 0x5f5f63695f6c6173745f726567656e65726174657c693a313537353434353334313b7265717565737465645f706167657c733a303a22223b6964656e746974797c733a353a226f776e6572223b757365726e616d657c733a353a226f776e6572223b656d61696c7c733a31383a2273616c6573406d6168697275686f2e636f6d223b757365725f69647c733a313a2231223b6f6c645f6c6173745f6c6f67696e7c733a31303a2231353735323639343935223b6c6173745f69707c733a333a223a3a31223b6176617461727c4e3b67656e6465727c733a343a226d616c65223b67726f75705f69647c733a313a2231223b766965775f72696768747c733a313a2230223b656469745f72696768747c733a313a2230223b636f6d70616e795f69647c4e3b6465706172746d656e745f69647c733a313a2231223b6372656174655f72696768747c733a313a2231223b6572726f727c4e3b),
('d2f16a5bc5a1fea6bd982bb60073bb3e71791845', '::1', 1575445792, 0x5f5f63695f6c6173745f726567656e65726174657c693a313537353434353735333b7265717565737465645f706167657c733a303a22223b6964656e746974797c733a353a226f776e6572223b757365726e616d657c733a353a226f776e6572223b656d61696c7c733a31383a2273616c6573406d6168697275686f2e636f6d223b757365725f69647c733a313a2231223b6f6c645f6c6173745f6c6f67696e7c733a31303a2231353735323639343935223b6c6173745f69707c733a333a223a3a31223b6176617461727c4e3b67656e6465727c733a343a226d616c65223b67726f75705f69647c733a313a2231223b766965775f72696768747c733a313a2230223b656469745f72696768747c733a313a2230223b636f6d70616e795f69647c4e3b6465706172746d656e745f69647c733a313a2231223b6372656174655f72696768747c733a313a2231223b6572726f727c4e3b),
('8a57682eaa28c7ab14def1d87ca8986e9053e18b', '::1', 1575446197, 0x5f5f63695f6c6173745f726567656e65726174657c693a313537353434363139353b7265717565737465645f706167657c733a303a22223b6964656e746974797c733a353a226f776e6572223b757365726e616d657c733a353a226f776e6572223b656d61696c7c733a31383a2273616c6573406d6168697275686f2e636f6d223b757365725f69647c733a313a2231223b6f6c645f6c6173745f6c6f67696e7c733a31303a2231353735323639343935223b6c6173745f69707c733a333a223a3a31223b6176617461727c4e3b67656e6465727c733a343a226d616c65223b67726f75705f69647c733a313a2231223b766965775f72696768747c733a313a2230223b656469745f72696768747c733a313a2230223b636f6d70616e795f69647c4e3b6465706172746d656e745f69647c733a313a2231223b6372656174655f72696768747c733a313a2231223b6572726f727c4e3b);

-- --------------------------------------------------------

--
-- Table structure for table `mcs_settings`
--

DROP TABLE IF EXISTS `mcs_settings`;
CREATE TABLE IF NOT EXISTS `mcs_settings` (
  `setting_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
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
  UNIQUE KEY `setting_id` (`setting_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;

--
-- Dumping data for table `mcs_settings`
--

INSERT INTO `mcs_settings` (`setting_id`, `logo`, `logo2`, `site_name`, `language`, `rows_per_page`, `version`, `dateformat`, `theme`, `restrict_user`, `restrict_calendar`, `timezone`, `iwidth`, `iheight`, `twidth`, `theight`, `watermark`, `reg_ver`, `allow_reg`, `reg_notification`, `auto_reg`, `protocol`, `mailpath`, `smtp_host`, `smtp_user`, `smtp_pass`, `smtp_port`, `smtp_crypto`, `corn`, `default_email`, `mmode`, `bc_fix`, `captcha`, `reference_format`, `attributes`, `decimals`, `qty_decimals`, `decimals_sep`, `thousands_sep`, `rtl`, `update`, `sac`, `display_symbol`, `symbol`, `barcode_separator`, `barcode_img`, `disable_editing`) VALUES
(1, 'mPOS-logo.png', 'mPOS-logo1.png', 'HolidayHome', 'english', 10, '3.0.2.17', 5, 'default', 1, 0, 'Asia/Kolkata', 3000, 3000, 60, 60, 0, 0, 0, 0, NULL, 'smtp', '/usr/sbin/sendmail', 'mail.mahiruho.com', 'test@mahiruho.com', 'RQBQpPDbsNTaaS8', '465', 'ssl', NULL, 'sales@mahiruho.com', 0, 5, 0, 3, 1, 2, 2, '.', ',', 0, 1, 0, 1, '₹', '_', 1, 0);

-- --------------------------------------------------------

--
-- Table structure for table `mcs_state`
--

DROP TABLE IF EXISTS `mcs_state`;
CREATE TABLE IF NOT EXISTS `mcs_state` (
  `StCode` int(11) NOT NULL AUTO_INCREMENT,
  `StateName` varchar(150) DEFAULT NULL,
  PRIMARY KEY (`StCode`)
) ENGINE=MyISAM AUTO_INCREMENT=37 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `mcs_state`
--

INSERT INTO `mcs_state` (`StCode`, `StateName`) VALUES
(1, 'Andaman and Nicobar Island (UT)'),
(2, 'Andhra Pradesh'),
(3, 'Arunachal Pradesh'),
(4, 'Assam'),
(5, 'Bihar'),
(6, 'Chandigarh (UT)'),
(7, 'Chhattisgarh'),
(8, 'Dadra and Nagar Haveli (UT)'),
(9, 'Daman and Diu (UT)'),
(10, 'Delhi (NCT)'),
(11, 'Goa'),
(12, 'Gujarat'),
(13, 'Haryana'),
(14, 'Himachal Pradesh'),
(15, 'Jammu and Kashmir'),
(16, 'Jharkhand'),
(17, 'Karnataka'),
(18, 'Kerala'),
(19, 'Lakshadweep (UT)'),
(20, 'Madhya Pradesh'),
(21, 'Maharashtra'),
(22, 'Manipur'),
(23, 'Meghalaya'),
(24, 'Mizoram'),
(25, 'Nagaland'),
(26, 'Odisha'),
(27, 'Puducherry (UT)'),
(28, 'Punjab'),
(29, 'Rajastha'),
(30, 'Sikkim'),
(31, 'Tamil Nadu'),
(32, 'Telangana'),
(33, 'Tripura'),
(34, 'Uttarakhand'),
(35, 'Uttar Pradesh'),
(36, 'West Bengal');

-- --------------------------------------------------------

--
-- Table structure for table `mcs_submenu`
--

DROP TABLE IF EXISTS `mcs_submenu`;
CREATE TABLE IF NOT EXISTS `mcs_submenu` (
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
) ENGINE=InnoDB AUTO_INCREMENT=64 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `mcs_submenu`
--

INSERT INTO `mcs_submenu` (`submenu_id`, `menu_id`, `li_id`, `href`, `i_class`, `submenu_name`, `status`, `page_type`, `menu_order`, `active`) VALUES
(31, 4, 'auth_create_user', 'admin/create_user', 'fa fa-user-plus', 'new_user', 'Not_Action', 'Page', 1, 1),
(32, 4, 'auth_users', 'admin/users', 'fa fa-list', 'list_users', 'Not_Action', 'Page', 2, 1),
(33, 5, 'facility_controller_create_facility', 'admin/facility/add', 'fa fa-plus-circle', 'New_Facility', 'Not_Action', 'Page', 1, 1),
(34, 5, 'facility_controller_index', 'admin/facility', 'fa fa-list', 'List_Facility', 'Not_Action', 'Page', 2, 1),
(35, 6, 'category_controller_create_category', 'admin/category/add', 'fa fa-plus-circle', 'New_Room_Type', 'Not_Action', 'Page', 1, 1),
(36, 6, 'category_controller_index', 'admin/category', 'fa fa-list', 'List_Room_Type', 'Not_Action', 'Page', 2, 1),
(37, 7, 'hotel_controller_create_hotel', 'admin/hotel/add', 'fa fa-plus-circle', 'Add_Hotel', 'Not_Action', 'Page', 3, 1),
(38, 7, 'hotel_controller_index', 'admin/hotel', 'fa fa-list', 'List_Hotel', 'Not_Action', 'Page', 4, 1),
(39, 5, '', 'admin/facility/update-facility', '', 'Update_Facility', 'Action', 'Page', 4, 1),
(40, 5, '', 'admin/facility/delete-facility', '', 'Delete_Facilty', 'Action', 'Page', 3, 1),
(41, 8, 'offer_condition_controller_create_condition', 'admin/offer-condition/add', 'fa fa-plus-circle', 'New_Rule', 'Not_Action', 'Page', 1, 1),
(42, 8, 'offer_condition_controller_index', 'admin/offer-condition', 'fa fa-list', 'List_Price_Rules', 'Not_Action', 'Page', 2, 1),
(43, 7, 'hotel_controller_create_bed', 'admin/hotel/add-bed', 'fa fa-plus-circle', 'Add_Bed', 'Not_Action', 'Model', 1, 0),
(44, 7, 'hotel_controller_list_bed', 'admin/hotel/list-bed', 'fa fa-list', 'List_Bed', 'Not_Action', 'Page', 2, 0),
(45, 9, 'coupon_index', 'admin/coupon/list', 'fa fa-list', 'List_Coupons', 'Not_Action', 'Page', 1, 1),
(46, 9, 'coupon_create', 'admin/coupon/create', 'fa fa-plus', 'Create_New_Coupon', 'Not_Action', 'Page', 2, 1),
(47, 10, 'booking_controller_search_hotel', 'admin/booking/search', 'fa fa-building', 'Hotel Booking', 'Not_Action', 'Page', 0, 1),
(48, 7, 'hotel_controller_list_room', 'admin/hotel/list-room', 'fa fa-list', 'List Room', 'Action', 'Page', 5, 1),
(49, 10, 'booking_controller_index', 'admin/booking/list', 'fa fa-building', 'Booking List', 'Not_Action', 'Page', 2, 1),
(50, 4, '', 'admin/users/profile', '', 'Edit User', 'Action', 'Page', 3, 1),
(51, 6, '', 'admin/category/update-category', '', 'Edit Room Type', 'Action', 'Page', 3, 1),
(52, 6, '', 'admin/category/delete-category', '', 'Delete Room Type', 'Action', 'Page', 4, 1),
(53, 6, '', 'admin/category/view-category', '', 'View Room Type', 'Action', 'Page', 5, 1),
(54, 7, '', 'admin/hotel/update-hotel', '', 'Edit Hotel', 'Action', 'Page', 3, 1),
(55, 7, '', 'admin/hotel/delete-hotel', '', 'Delete Hotel', 'Action', 'Page', 4, 1),
(56, 7, '', 'admin/hotel/add-room', '', 'Add Hotel Room', 'Action', 'Page', 6, 1),
(57, 7, '', 'admin/hotel/update-room', '', 'Edit Hotel Room', 'Action', 'Page', 7, 1),
(58, 7, '', 'admin/hotel/delete-room', '', 'Delete Hotel Room', 'Action', 'Page', 8, 1),
(59, 8, '', 'admin/offer-condition/update-condition', '', 'Edit Price Rule', 'Action', 'Page', 3, 1),
(60, 8, '', 'admin/offer-condition/delete-condition', '', 'Delete Price Rule', 'Action', 'Page', 4, 1),
(61, 9, '', 'admin/coupon/edit', '', 'Edit Coupon', 'Action', 'Page', 3, 1),
(62, 9, '', 'admin/coupon/delete', '', 'Delete Coupon', 'Action', 'Page', 4, 1),
(63, 9, '', 'admin/coupon/view', '', 'View Coupon', 'Action', 'Page', 5, 1);

-- --------------------------------------------------------

--
-- Table structure for table `mcs_usercoupon`
--

DROP TABLE IF EXISTS `mcs_usercoupon`;
CREATE TABLE IF NOT EXISTS `mcs_usercoupon` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `coupon_id` varchar(100) NOT NULL,
  `user_id` int(11) NOT NULL,
  `client_id` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `mcs_usercoupon`
--

INSERT INTO `mcs_usercoupon` (`id`, `coupon_id`, `user_id`, `client_id`) VALUES
(6, '23', 1, 1),
(7, '23', 39, 1),
(8, '23', 41, 1),
(9, '23', 48, 1);

-- --------------------------------------------------------

--
-- Table structure for table `mcs_users`
--

DROP TABLE IF EXISTS `mcs_users`;
CREATE TABLE IF NOT EXISTS `mcs_users` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `last_ip_address` varbinary(45) DEFAULT NULL,
  `ip_address` varbinary(45) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(40) NOT NULL,
  `salt` varchar(40) DEFAULT NULL,
  `email` varchar(100) NOT NULL,
  `activation_code` varchar(40) DEFAULT NULL,
  `forgotten_password_code` varchar(40) DEFAULT NULL,
  `forgotten_password_time` int(11) UNSIGNED DEFAULT NULL,
  `remember_code` varchar(40) DEFAULT NULL,
  `created_on` int(11) UNSIGNED NOT NULL,
  `last_login` int(11) UNSIGNED DEFAULT NULL,
  `active` tinyint(1) UNSIGNED DEFAULT NULL,
  `first_name` varchar(50) DEFAULT NULL,
  `last_name` varchar(50) DEFAULT NULL,
  `company` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `avatar` varchar(55) DEFAULT NULL,
  `gender` varchar(20) DEFAULT NULL,
  `group_id` int(10) UNSIGNED NOT NULL,
  `company_id` int(11) DEFAULT NULL,
  `address` text NOT NULL,
  `department_id` bigint(20) UNSIGNED DEFAULT '0',
  `city` varchar(50) NOT NULL,
  `state` varchar(50) NOT NULL,
  `pincode` int(6) NOT NULL,
  `user_type` set('Internal','External','Agency') NOT NULL,
  `client_id` int(11) NOT NULL,
  `no_of_discount` int(11) NOT NULL,
  `use_of_discount` int(11) NOT NULL,
  `d_o_b` date NOT NULL,
  `create_right` tinyint(4) NOT NULL,
  `edit_right` tinyint(4) NOT NULL,
  `view_right` tinyint(4) NOT NULL,
  `hotel_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `group_id` (`group_id`),
  KEY `group_id_2` (`group_id`,`company_id`)
) ENGINE=InnoDB AUTO_INCREMENT=52 DEFAULT CHARSET=utf8;

--
-- Dumping data for table `mcs_users`
--

INSERT INTO `mcs_users` (`id`, `last_ip_address`, `ip_address`, `username`, `password`, `salt`, `email`, `activation_code`, `forgotten_password_code`, `forgotten_password_time`, `remember_code`, `created_on`, `last_login`, `active`, `first_name`, `last_name`, `company`, `phone`, `avatar`, `gender`, `group_id`, `company_id`, `address`, `department_id`, `city`, `state`, `pincode`, `user_type`, `client_id`, `no_of_discount`, `use_of_discount`, `d_o_b`, `create_right`, `edit_right`, `view_right`, `hotel_id`) VALUES
(1, 0x3a3a31, 0x0000, 'owner', '7e65b78a579ae59cfba8d83226ac5cb58c0561f3', NULL, 'sales@mahiruho.com', NULL, NULL, NULL, '2d7910889a8c28e7d7abdbd2afb7d09ff20b45f4', 1351661704, 1586765079, 1, 'MCS', 'Admin', 'MCS', '012345678', NULL, 'male', 1, NULL, '<p>Kolkata</p>', 0, 'Kolkata', 'West Bengal', 700056, '', 1, 0, 0, '1990-04-05', 0, 0, 0, 0),
(23, 0x3a3a31, 0x3a3a31, 'rahul', '1bf6dd7a381d43738362a53b4b3ade2b9a355b30', NULL, 'rahul@gmail.com', NULL, NULL, NULL, NULL, 1580382541, 1582521514, 1, 'Rahul', 'Das', NULL, '1234567890', NULL, 'male', 1, NULL, '<p>Kolkata</p>', 1, '', '', 0, '', 2, 0, 0, '0000-00-00', 0, 0, 0, 0),
(37, NULL, '', 'joy', '7e65b78a579ae59cfba8d83226ac5cb58c0561f3', NULL, 'joy@gmail.com', NULL, NULL, NULL, NULL, 1580382541, 1582521514, 1, 'Joy', NULL, NULL, NULL, '2e7f24d9eba2c848881c9441ee6a7bc6.jpg', NULL, 5, NULL, '', 0, '', '', 0, 'Internal', 1, 0, 0, '0000-00-00', 0, 0, 0, 0),
(39, 0x3a3a31, 0x3a3a31, 'biplab4846', '9d5c4dcba21e0dfaae04ab85e60e11fe71520939', NULL, 'biplab.das@mahiruho.com', NULL, NULL, NULL, NULL, 1582717527, 1583934033, 1, 'Biplab', 'Das', NULL, '9062849489', NULL, 'male', 5, NULL, 'VERNER LANE', 0, 'Kolkata', 'West Bengal', 700056, '', 1, 0, 0, '0000-00-00', 0, 0, 0, 0),
(41, NULL, 0x3a3a31, 'devuser', '2e451fbd04b44964bc66a7f63f4238b88f3492d5', NULL, 'test@mahiruho.com', NULL, NULL, NULL, NULL, 1583223847, 1583223847, 1, 'Dev', 'Test', NULL, '1980442200', NULL, 'male', 5, NULL, '1021 MOREHEAD MEDICAL DR, SUITE A', 0, 'Dhemaji', 'Assam', 800056, '', 1, 0, 0, '0000-00-00', 0, 0, 0, 0),
(45, NULL, 0x3a3a31, 'william3622', '84fecea7646de561449467f705cbd17b99210c73', NULL, 'hjyznwwdzs_1583316828@tfbnw.net', NULL, NULL, NULL, NULL, 1583318333, 1583318333, 1, 'William', 'Wongsen', NULL, '', NULL, 'male', 5, NULL, '', 0, '', '', 743155, '', 0, 0, 0, '0000-00-00', 0, 0, 0, 0),
(46, 0x3a3a31, 0x3a3a31, 'open7128', '0473c7b5a980dfcef4c0d6609ec63fc95217cb75', NULL, 'open_abqjpda_user@tfbnw.net', NULL, NULL, NULL, NULL, 1583321407, 1583909291, 1, 'Open', 'User', NULL, NULL, NULL, 'female', 5, NULL, '', 0, '', '', 0, '', 0, 0, 0, '1983-03-11', 0, 0, 0, 0),
(47, NULL, 0x3a3a31, 'gaurav8419', 'c22207dea546269b923f39804aad6a8a91c090e9', NULL, 'gauravsingh.8026@gmail.com', NULL, NULL, NULL, NULL, 1583411810, 1583411810, 1, 'Gaurav', 'Singh', NULL, NULL, NULL, 'male', 5, NULL, 'Belgharia', 0, '', '', 0, '', 0, 0, 0, '1991-08-26', 0, 0, 0, 0),
(48, NULL, 0x3139322e3136382e302e313039, 'payel123', '09149836a3119ab0e85758dd49e34e6d5b6315b6', NULL, 'payel@gmail.com', NULL, NULL, NULL, NULL, 1584003994, 1584003994, 1, 'PAYEL', 'BHATTACHERJEE', NULL, '9830123456', NULL, 'female', 1, NULL, 'ICHAPUR', 0, 'North 24 Parganas', 'West Bengal', 700000, '', 1, 0, 0, '0000-00-00', 0, 0, 0, 0),
(49, 0x3a3a31, 0x3a3a31, 'test', 'e642201486103a9e5fb4daa930e6febce7a2b9d2', NULL, 'test@gmail.com', NULL, NULL, NULL, NULL, 1585052354, 1585053284, 1, 'test', 'test', NULL, '1234567890', NULL, 'male', 2, NULL, 'kolkata', 0, 'Kolkata', 'West Bengal', 700710, '', 1, 0, 0, '0000-00-00', 0, 0, 0, 0),
(50, NULL, 0x3a3a31, 'abc123', '6778f6fbd8e21cfac3c1ce4dc860431a4dfbb462', NULL, 'abc@gmail.com', NULL, NULL, NULL, NULL, 1585834442, 1585834442, 1, 'abc', 'xyz', NULL, '1234567890', NULL, 'male', 2, NULL, 'kolkata', 0, 'Kolkata', 'West Bengal', 700710, '', 1, 0, 0, '0000-00-00', 0, 0, 0, 0),
(51, NULL, 0x3a3a31, 'xyz123', 'bf4f67164a2b2fd4bac840d27e6039a6aafa66b7', NULL, 'xyz@gmail.com', NULL, NULL, NULL, NULL, 1585834674, 1585834674, 1, 'xyz', 'xyz', NULL, '1234567890', NULL, 'male', 6, NULL, 'kolkata', 0, 'Kolkata', 'West Bengal', 700710, '', 1, 0, 0, '0000-00-00', 0, 0, 0, 39);

-- --------------------------------------------------------

--
-- Table structure for table `mcs_user_coupon`
--

DROP TABLE IF EXISTS `mcs_user_coupon`;
CREATE TABLE IF NOT EXISTS `mcs_user_coupon` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `coupon_code` varchar(200) NOT NULL,
  `create_date` datetime NOT NULL,
  `use_date` datetime NOT NULL,
  `valid_up_to` datetime NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `mcs_user_logins`
--

DROP TABLE IF EXISTS `mcs_user_logins`;
CREATE TABLE IF NOT EXISTS `mcs_user_logins` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `company_id` int(11) DEFAULT NULL,
  `ip_address` varbinary(16) NOT NULL,
  `login` varchar(100) NOT NULL,
  `time` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=316 DEFAULT CHARSET=utf8;

--
-- Dumping data for table `mcs_user_logins`
--

INSERT INTO `mcs_user_logins` (`id`, `user_id`, `company_id`, `ip_address`, `login`, `time`) VALUES
(1, 1, NULL, 0x3a3a31, 'owner', '2020-01-07 05:28:47'),
(2, 1, NULL, 0x3a3a31, 'owner', '2020-01-07 11:27:40'),
(3, 1, NULL, 0x3a3a31, 'owner', '2020-01-07 13:17:16'),
(4, 1, NULL, 0x3a3a31, 'owner', '2020-01-09 06:01:46'),
(5, 1, NULL, 0x3a3a31, 'owner', '2020-01-16 05:40:37'),
(6, 1, NULL, 0x3a3a31, 'owner', '2020-01-16 08:05:21'),
(7, 1, NULL, 0x3a3a31, 'owner', '2020-01-21 10:40:09'),
(8, 1, NULL, 0x3a3a31, 'owner', '2020-01-21 11:32:14'),
(9, 1, NULL, 0x3a3a31, 'owner', '2020-01-21 13:09:04'),
(10, 1, NULL, 0x3a3a31, 'owner', '2020-01-21 13:16:06'),
(11, 1, NULL, 0x3a3a31, 'owner', '2020-01-21 13:27:52'),
(12, 1, NULL, 0x3a3a31, 'owner', '2020-01-22 05:25:00'),
(13, 1, NULL, 0x3a3a31, 'owner', '2020-01-22 05:25:25'),
(14, 1, NULL, 0x3a3a31, 'owner', '2020-01-22 05:40:06'),
(15, 1, NULL, 0x3a3a31, 'owner', '2020-01-22 05:40:27'),
(16, 1, NULL, 0x3a3a31, 'owner', '2020-01-22 05:40:34'),
(17, 1, NULL, 0x3a3a31, 'owner', '2020-01-22 05:49:57'),
(18, 1, NULL, 0x3a3a31, 'owner', '2020-01-22 05:50:27'),
(19, 1, NULL, 0x3a3a31, 'owner', '2020-01-22 05:52:18'),
(20, 1, NULL, 0x3a3a31, 'owner', '2020-01-22 05:56:29'),
(21, 1, NULL, 0x3a3a31, 'owner', '2020-01-22 06:08:42'),
(22, 1, NULL, 0x3a3a31, 'owner', '2020-01-22 06:16:18'),
(23, 1, NULL, 0x3a3a31, 'owner', '2020-01-22 06:22:38'),
(24, 1, NULL, 0x3a3a31, 'owner', '2020-01-22 06:53:01'),
(25, 1, NULL, 0x3a3a31, 'owner', '2020-01-22 07:04:56'),
(26, 1, NULL, 0x3a3a31, 'owner', '2020-01-22 08:04:06'),
(27, 1, NULL, 0x3a3a31, 'owner', '2020-01-22 09:29:26'),
(28, 1, NULL, 0x3a3a31, 'owner', '2020-01-22 09:30:54'),
(29, 1, NULL, 0x3a3a31, 'owner', '2020-01-22 09:32:16'),
(30, 1, NULL, 0x3a3a31, 'owner', '2020-01-22 09:32:40'),
(31, 1, NULL, 0x3a3a31, 'owner', '2020-01-22 09:34:54'),
(32, 1, NULL, 0x3a3a31, 'owner', '2020-01-22 13:21:50'),
(33, 1, NULL, 0x3a3a31, 'owner', '2020-01-24 07:36:55'),
(34, 1, NULL, 0x3a3a31, 'owner', '2020-01-24 10:03:29'),
(35, 1, NULL, 0x3a3a31, 'owner', '2020-01-24 10:11:42'),
(36, 1, NULL, 0x3a3a31, 'owner', '2020-01-24 10:37:02'),
(37, 1, NULL, 0x3a3a31, 'owner', '2020-01-27 05:18:36'),
(38, 1, NULL, 0x3a3a31, 'owner', '2020-01-27 05:39:31'),
(39, 1, NULL, 0x3a3a31, 'owner', '2020-01-27 05:43:30'),
(40, 1, NULL, 0x3a3a31, 'owner', '2020-01-27 05:49:30'),
(41, 1, NULL, 0x3a3a31, 'owner', '2020-01-27 05:57:37'),
(42, 1, NULL, 0x3a3a31, 'owner', '2020-01-27 10:09:24'),
(43, 1, NULL, 0x3a3a31, 'owner', '2020-01-28 05:00:47'),
(44, 1, NULL, 0x3a3a31, 'owner', '2020-01-28 05:09:02'),
(45, 1, NULL, 0x3a3a31, 'owner', '2020-01-28 05:28:46'),
(46, 1, NULL, 0x3a3a31, 'owner', '2020-01-28 07:40:49'),
(47, 1, NULL, 0x3a3a31, 'owner', '2020-01-30 05:05:19'),
(48, 1, NULL, 0x3a3a31, 'owner', '2020-01-30 05:08:27'),
(49, 1, NULL, 0x3a3a31, 'owner', '2020-01-30 06:22:21'),
(50, 1, NULL, 0x3a3a31, 'owner', '2020-01-30 06:48:44'),
(51, 1, NULL, 0x3a3a31, 'owner', '2020-01-30 06:48:53'),
(52, 1, NULL, 0x3a3a31, 'owner', '2020-01-30 06:56:13'),
(53, 1, NULL, 0x3a3a31, 'owner', '2020-01-30 06:59:28'),
(54, 1, NULL, 0x3a3a31, 'owner', '2020-01-30 06:59:47'),
(55, 1, NULL, 0x3a3a31, 'owner', '2020-01-30 07:02:02'),
(56, 1, NULL, 0x3a3a31, 'owner', '2020-01-30 07:02:19'),
(57, 1, NULL, 0x3a3a31, 'owner', '2020-01-30 07:03:26'),
(58, 1, NULL, 0x3a3a31, 'owner', '2020-01-30 07:04:33'),
(59, 1, NULL, 0x3a3a31, 'owner', '2020-01-30 07:06:36'),
(60, 1, NULL, 0x3a3a31, 'owner', '2020-01-30 08:10:15'),
(61, 1, NULL, 0x3a3a31, 'owner', '2020-01-30 09:14:27'),
(62, 1, NULL, 0x3a3a31, 'owner', '2020-01-30 09:15:43'),
(63, 1, NULL, 0x3a3a31, 'owner', '2020-01-30 10:08:08'),
(64, 1, NULL, 0x3a3a31, 'owner', '2020-01-30 10:48:57'),
(65, 1, NULL, 0x3a3a31, 'owner', '2020-01-30 10:52:05'),
(66, 1, NULL, 0x3a3a31, 'owner', '2020-01-30 10:55:02'),
(67, 1, NULL, 0x3a3a31, 'owner', '2020-01-30 10:56:18'),
(68, 1, NULL, 0x3a3a31, 'owner', '2020-01-30 10:56:35'),
(69, 1, NULL, 0x3a3a31, 'owner', '2020-01-30 10:57:53'),
(70, 1, NULL, 0x3a3a31, 'owner', '2020-01-30 11:00:47'),
(71, 23, NULL, 0x3a3a31, 'rahul', '2020-01-30 11:16:26'),
(72, 23, NULL, 0x3a3a31, 'rahul', '2020-01-30 12:14:31'),
(73, 1, NULL, 0x3a3a31, 'owner', '2020-01-30 12:17:50'),
(74, 1, NULL, 0x3a3a31, 'owner', '2020-01-30 12:49:57'),
(75, 1, NULL, 0x3a3a31, 'owner', '2020-01-30 13:02:03'),
(76, 1, NULL, 0x3a3a31, 'owner', '2020-01-31 05:17:29'),
(77, 1, NULL, 0x3a3a31, 'owner', '2020-01-31 05:18:15'),
(78, 23, NULL, 0x3a3a31, 'rahul', '2020-01-31 05:33:15'),
(79, 1, NULL, 0x3a3a31, 'owner', '2020-01-31 06:08:26'),
(80, 1, NULL, 0x3a3a31, 'owner', '2020-01-31 10:53:10'),
(81, 23, NULL, 0x3a3a31, 'rahul', '2020-01-31 10:53:28'),
(82, 1, NULL, 0x3a3a31, 'owner', '2020-02-03 05:16:51'),
(83, 23, NULL, 0x3a3a31, 'rahul', '2020-02-03 05:59:06'),
(84, 1, NULL, 0x3a3a31, 'owner', '2020-02-03 06:04:43'),
(85, 1, NULL, 0x3a3a31, 'owner', '2020-02-03 06:39:49'),
(86, 1, NULL, 0x3a3a31, 'owner', '2020-02-03 08:13:13'),
(87, 23, NULL, 0x3a3a31, 'rahul', '2020-02-03 10:23:27'),
(88, 23, NULL, 0x3a3a31, 'rahul', '2020-02-03 11:05:27'),
(89, 1, NULL, 0x3a3a31, 'owner', '2020-02-03 12:06:32'),
(90, 1, NULL, 0x3a3a31, 'owner', '2020-02-03 12:44:19'),
(91, 23, NULL, 0x3a3a31, 'rahul', '2020-02-03 13:08:36'),
(92, 1, NULL, 0x3a3a31, 'owner', '2020-02-04 05:14:58'),
(93, 23, NULL, 0x3a3a31, 'rahul', '2020-02-04 05:15:25'),
(94, 1, NULL, 0x3a3a31, 'owner', '2020-02-04 05:18:22'),
(95, 1, NULL, 0x3a3a31, 'owner', '2020-02-04 05:50:19'),
(96, 23, NULL, 0x3a3a31, 'rahul', '2020-02-04 08:35:06'),
(97, 1, NULL, 0x3a3a31, 'owner', '2020-02-04 09:56:55'),
(98, 1, NULL, 0x3a3a31, 'owner', '2020-02-05 05:27:23'),
(99, 1, NULL, 0x3a3a31, 'owner', '2020-02-05 05:33:53'),
(100, 1, NULL, 0x3a3a31, 'owner', '2020-02-05 05:36:04'),
(101, 23, NULL, 0x3a3a31, 'rahul', '2020-02-05 05:36:28'),
(102, 23, NULL, 0x3a3a31, 'rahul', '2020-02-05 06:58:38'),
(103, 1, NULL, 0x3a3a31, 'owner', '2020-02-05 06:58:48'),
(104, 23, NULL, 0x3a3a31, 'rahul', '2020-02-05 09:42:43'),
(105, 1, NULL, 0x3a3a31, 'owner', '2020-02-05 11:05:47'),
(106, 1, NULL, 0x3a3a31, 'owner', '2020-02-05 11:26:38'),
(107, 1, NULL, 0x3a3a31, 'owner', '2020-02-05 11:29:05'),
(108, 1, NULL, 0x3a3a31, 'owner', '2020-02-05 12:38:46'),
(109, 1, NULL, 0x3a3a31, 'owner', '2020-02-05 12:42:18'),
(110, 1, NULL, 0x3a3a31, 'owner', '2020-02-05 12:49:05'),
(111, 1, NULL, 0x3a3a31, 'owner', '2020-02-05 12:53:32'),
(112, 1, NULL, 0x3a3a31, 'owner', '2020-02-05 12:54:41'),
(113, 1, NULL, 0x3a3a31, 'owner', '2020-02-06 05:26:53'),
(114, 1, NULL, 0x3a3a31, 'owner', '2020-02-06 05:34:45'),
(115, 1, NULL, 0x3a3a31, 'owner', '2020-02-06 05:34:45'),
(116, 23, NULL, 0x3a3a31, 'rahul', '2020-02-06 05:37:09'),
(117, 1, NULL, 0x3a3a31, 'owner', '2020-02-06 06:11:41'),
(118, 1, NULL, 0x3a3a31, 'owner', '2020-02-06 07:55:51'),
(119, 23, NULL, 0x3a3a31, 'rahul', '2020-02-06 09:41:39'),
(120, 1, NULL, 0x3a3a31, 'owner', '2020-02-07 05:17:01'),
(121, 23, NULL, 0x3a3a31, 'rahul', '2020-02-07 05:17:26'),
(122, 1, NULL, 0x3a3a31, 'owner', '2020-02-07 05:21:33'),
(123, 1, NULL, 0x3a3a31, 'owner', '2020-02-07 05:35:29'),
(124, 1, NULL, 0x3a3a31, 'owner', '2020-02-07 06:28:26'),
(125, 1, NULL, 0x3a3a31, 'owner', '2020-02-07 09:52:21'),
(126, 1, NULL, 0x3a3a31, 'owner', '2020-02-07 12:41:36'),
(127, 1, NULL, 0x3a3a31, 'owner', '2020-02-10 07:08:41'),
(128, 1, NULL, 0x3a3a31, 'owner', '2020-02-10 07:09:55'),
(129, 23, NULL, 0x3a3a31, 'rahul', '2020-02-10 07:10:14'),
(130, 23, NULL, 0x3a3a31, 'rahul', '2020-02-10 07:17:35'),
(131, 1, NULL, 0x3a3a31, 'owner', '2020-02-10 07:50:02'),
(132, 23, NULL, 0x3a3a31, 'rahul', '2020-02-10 11:15:29'),
(133, 1, NULL, 0x3a3a31, 'owner', '2020-02-10 11:18:12'),
(134, 1, NULL, 0x3a3a31, 'owner', '2020-02-11 05:37:11'),
(135, 23, NULL, 0x3a3a31, 'rahul', '2020-02-11 05:37:21'),
(136, 1, NULL, 0x3a3a31, 'owner', '2020-02-11 05:47:31'),
(137, 1, NULL, 0x3a3a31, 'owner', '2020-02-11 07:17:01'),
(138, 1, NULL, 0x3a3a31, 'owner', '2020-02-11 10:03:54'),
(139, 1, NULL, 0x3a3a31, 'owner', '2020-02-12 05:39:07'),
(140, 1, NULL, 0x3a3a31, 'owner', '2020-02-12 05:51:22'),
(141, 1, NULL, 0x3a3a31, 'owner', '2020-02-12 06:27:18'),
(142, 23, NULL, 0x3a3a31, 'rahul', '2020-02-12 07:54:15'),
(143, 1, NULL, 0x3a3a31, 'owner', '2020-02-12 13:19:02'),
(144, 1, NULL, 0x3a3a31, 'owner', '2020-02-13 05:44:49'),
(145, 1, NULL, 0x3a3a31, 'owner', '2020-02-13 06:02:17'),
(146, 23, NULL, 0x3a3a31, 'rahul', '2020-02-13 06:02:42'),
(147, 1, NULL, 0x3a3a31, 'owner', '2020-02-13 06:03:48'),
(148, 1, NULL, 0x3a3a31, 'owner', '2020-02-13 06:47:22'),
(149, 1, NULL, 0x3a3a31, 'owner', '2020-02-13 13:06:06'),
(150, 1, NULL, 0x3a3a31, 'owner', '2020-02-14 06:05:40'),
(151, 1, NULL, 0x3a3a31, 'owner', '2020-02-14 06:39:18'),
(152, 1, NULL, 0x3a3a31, 'owner', '2020-02-14 06:48:30'),
(153, 23, NULL, 0x3a3a31, 'rahul', '2020-02-14 09:10:20'),
(154, 1, NULL, 0x3a3a31, 'owner', '2020-02-14 10:09:36'),
(155, 1, NULL, 0x3a3a31, 'owner', '2020-02-14 10:34:17'),
(156, 1, NULL, 0x3a3a31, 'owner', '2020-02-17 05:16:13'),
(157, 23, NULL, 0x3a3a31, 'rahul', '2020-02-17 05:16:46'),
(158, 1, NULL, 0x3a3a31, 'owner', '2020-02-17 05:25:05'),
(159, 1, NULL, 0x3a3a31, 'owner', '2020-02-17 05:53:55'),
(160, 1, NULL, 0x3a3a31, 'owner', '2020-02-18 05:15:38'),
(161, 1, NULL, 0x3a3a31, 'owner', '2020-02-18 05:32:56'),
(162, 1, NULL, 0x3a3a31, 'owner', '2020-02-18 05:59:50'),
(163, 23, NULL, 0x3a3a31, 'rahul', '2020-02-18 06:26:57'),
(164, 23, NULL, 0x3a3a31, 'rahul', '2020-02-18 12:51:07'),
(165, 1, NULL, 0x3a3a31, 'owner', '2020-02-18 13:07:05'),
(166, 1, NULL, 0x3a3a31, 'owner', '2020-02-19 05:23:50'),
(167, 23, NULL, 0x3a3a31, 'rahul', '2020-02-19 05:25:25'),
(168, 1, NULL, 0x3a3a31, 'owner', '2020-02-19 07:09:05'),
(169, 1, NULL, 0x3a3a31, 'owner', '2020-02-19 10:16:17'),
(170, 1, NULL, 0x3a3a31, 'owner', '2020-02-20 05:31:41'),
(171, 1, NULL, 0x3a3a31, 'owner', '2020-02-20 05:45:53'),
(172, 23, NULL, 0x3a3a31, 'rahul', '2020-02-20 11:10:15'),
(173, 23, NULL, 0x3a3a31, 'rahul', '2020-02-20 11:13:55'),
(174, 1, NULL, 0x3a3a31, 'owner', '2020-02-21 06:04:16'),
(175, 1, NULL, 0x3a3a31, 'owner', '2020-02-21 07:52:42'),
(176, 1, NULL, 0x3a3a31, 'owner', '2020-02-21 08:05:55'),
(177, 1, NULL, 0x3a3a31, 'owner', '2020-02-21 12:21:05'),
(178, 23, NULL, 0x3a3a31, 'rahul', '2020-02-24 05:18:54'),
(179, 1, NULL, 0x3a3a31, 'owner', '2020-02-24 05:20:09'),
(180, 1, NULL, 0x3a3a31, 'owner', '2020-02-24 05:27:45'),
(181, 1, NULL, 0x3a3a31, 'owner', '2020-02-24 05:35:59'),
(182, 1, NULL, 0x3a3a31, 'owner', '2020-02-24 06:43:38'),
(183, 1, NULL, 0x3a3a31, 'owner', '2020-02-24 07:07:17'),
(184, 1, NULL, 0x3a3a31, 'owner', '2020-02-24 09:58:49'),
(185, 1, NULL, 0x3a3a31, 'owner', '2020-02-25 05:51:28'),
(186, 1, NULL, 0x3a3a31, 'owner', '2020-02-25 05:52:18'),
(187, 1, NULL, 0x3a3a31, 'owner', '2020-02-25 06:17:17'),
(188, 1, NULL, 0x3a3a31, 'owner', '2020-02-25 07:06:05'),
(189, 1, NULL, 0x3a3a31, 'owner', '2020-02-25 09:46:25'),
(190, 1, NULL, 0x3a3a31, 'owner', '2020-02-25 09:49:48'),
(191, 1, NULL, 0x3a3a31, 'owner', '2020-02-25 10:12:13'),
(192, 1, NULL, 0x3a3a31, 'owner', '2020-02-25 10:21:01'),
(193, 1, NULL, 0x3a3a31, 'owner', '2020-02-26 05:21:16'),
(194, 1, NULL, 0x3a3a31, 'owner', '2020-02-26 05:45:41'),
(195, 1, NULL, 0x3a3a31, 'owner', '2020-02-26 06:19:41'),
(196, 1, NULL, 0x3a3a31, 'owner', '2020-02-27 05:37:39'),
(197, 1, NULL, 0x3a3a31, 'owner', '2020-02-27 05:40:45'),
(198, 1, NULL, 0x3a3a31, 'owner', '2020-02-27 05:58:41'),
(199, 1, NULL, 0x3a3a31, 'owner', '2020-02-27 06:24:33'),
(200, 1, NULL, 0x3a3a31, 'owner', '2020-02-27 09:46:36'),
(201, 1, NULL, 0x3a3a31, 'owner', '2020-02-27 12:48:28'),
(202, 1, NULL, 0x3a3a31, 'owner', '2020-02-27 13:38:14'),
(203, 1, NULL, 0x3a3a31, 'owner', '2020-02-28 05:15:51'),
(204, 1, NULL, 0x3a3a31, 'owner', '2020-02-28 05:19:25'),
(205, 1, NULL, 0x3a3a31, 'owner', '2020-02-28 05:52:21'),
(206, 1, NULL, 0x3a3a31, 'owner', '2020-02-28 06:04:01'),
(207, 1, NULL, 0x3a3a31, 'owner', '2020-02-28 11:21:05'),
(208, 1, NULL, 0x3a3a31, 'owner', '2020-02-28 12:13:32'),
(209, 1, NULL, 0x3a3a31, 'owner', '2020-03-02 05:12:05'),
(210, 1, NULL, 0x3a3a31, 'owner', '2020-03-02 05:21:26'),
(211, 1, NULL, 0x3a3a31, 'owner', '2020-03-02 05:54:37'),
(212, 1, NULL, 0x3a3a31, 'owner', '2020-03-02 06:12:45'),
(213, 1, NULL, 0x3a3a31, 'owner', '2020-03-02 13:36:03'),
(214, 1, NULL, 0x3a3a31, 'owner', '2020-03-03 05:27:57'),
(215, 1, NULL, 0x3a3a31, 'owner', '2020-03-03 06:32:00'),
(216, 1, NULL, 0x3a3a31, 'owner', '2020-03-03 07:47:49'),
(217, 1, NULL, 0x3a3a31, 'owner', '2020-03-03 07:48:11'),
(218, 1, NULL, 0x3a3a31, 'owner', '2020-03-03 07:49:05'),
(219, 1, NULL, 0x3a3a31, 'owner', '2020-03-03 08:31:08'),
(220, 1, NULL, 0x3a3a31, 'owner', '2020-03-03 10:02:55'),
(221, 1, NULL, 0x3a3a31, 'owner', '2020-03-03 10:04:18'),
(222, 1, NULL, 0x3a3a31, 'owner', '2020-03-03 10:04:59'),
(223, 1, NULL, 0x3a3a31, 'owner', '2020-03-03 10:05:39'),
(224, 1, NULL, 0x3a3a31, 'owner', '2020-03-03 10:06:58'),
(225, 1, NULL, 0x3a3a31, 'owner', '2020-03-03 10:07:04'),
(226, 1, NULL, 0x3a3a31, 'owner', '2020-03-03 10:10:39'),
(227, 1, NULL, 0x3a3a31, 'owner', '2020-03-03 10:12:52'),
(228, 1, NULL, 0x3a3a31, 'owner', '2020-03-03 10:13:34'),
(229, 1, NULL, 0x3a3a31, 'owner', '2020-03-03 10:13:59'),
(230, 1, NULL, 0x3a3a31, 'owner', '2020-03-03 10:15:07'),
(231, 1, NULL, 0x3a3a31, 'owner', '2020-03-03 10:17:57'),
(232, 1, NULL, 0x3a3a31, 'owner', '2020-03-03 10:21:32'),
(233, 1, NULL, 0x3a3a31, 'owner', '2020-03-03 10:22:25'),
(234, 1, NULL, 0x3a3a31, 'owner', '2020-03-03 10:25:24'),
(235, 1, NULL, 0x3a3a31, 'owner', '2020-03-03 10:33:04'),
(236, 1, NULL, 0x3a3a31, 'owner', '2020-03-03 10:40:33'),
(237, 1, NULL, 0x3a3a31, 'owner', '2020-03-03 10:42:57'),
(238, 1, NULL, 0x3a3a31, 'owner', '2020-03-04 06:09:42'),
(239, 1, NULL, 0x3a3a31, 'owner', '2020-03-04 06:16:35'),
(240, 1, NULL, 0x3a3a31, 'owner', '2020-03-04 09:40:26'),
(241, 46, NULL, 0x3a3a31, 'open7128', '2020-03-04 12:03:46'),
(242, 1, NULL, 0x3a3a31, 'owner', '2020-03-04 12:57:52'),
(243, 1, NULL, 0x3a3a31, 'owner', '2020-03-04 13:01:25'),
(244, 1, NULL, 0x3a3a31, 'owner', '2020-03-04 13:14:29'),
(245, 46, NULL, 0x3a3a31, 'open7128', '2020-03-04 13:16:34'),
(246, 46, NULL, 0x3a3a31, 'open7128', '2020-03-04 13:17:13'),
(247, 46, NULL, 0x3a3a31, 'open7128', '2020-03-04 13:17:38'),
(248, 46, NULL, 0x3a3a31, 'open7128', '2020-03-04 13:27:43'),
(249, 1, NULL, 0x3a3a31, 'owner', '2020-03-04 13:28:08'),
(250, 1, NULL, 0x3a3a31, 'owner', '2020-03-04 13:32:21'),
(251, 46, NULL, 0x3a3a31, 'open7128', '2020-03-04 13:32:57'),
(252, 1, NULL, 0x3a3a31, 'owner', '2020-03-05 06:12:41'),
(253, 1, NULL, 0x3a3a31, 'owner', '2020-03-05 07:43:01'),
(254, 1, NULL, 0x3a3a31, 'owner', '2020-03-05 08:14:26'),
(255, 1, NULL, 0x3a3a31, 'owner', '2020-03-05 09:28:39'),
(256, 1, NULL, 0x3a3a31, 'owner', '2020-03-05 10:10:00'),
(257, 1, NULL, 0x3a3a31, 'owner', '2020-03-05 12:59:37'),
(258, 46, NULL, 0x3a3a31, 'open7128', '2020-03-05 13:02:06'),
(259, 46, NULL, 0x3a3a31, 'open7128', '2020-03-05 13:02:27'),
(260, 1, NULL, 0x3a3a31, 'owner', '2020-03-05 13:21:10'),
(261, 1, NULL, 0x3a3a31, 'owner', '2020-03-06 07:37:35'),
(262, 1, NULL, 0x3a3a31, 'owner', '2020-03-06 08:44:00'),
(263, 1, NULL, 0x3a3a31, 'owner', '2020-03-06 10:59:07'),
(264, 1, NULL, 0x3a3a31, 'owner', '2020-03-11 05:17:59'),
(265, 1, NULL, 0x3a3a31, 'owner', '2020-03-11 05:31:14'),
(266, 46, NULL, 0x3a3a31, 'open7128', '2020-03-11 05:58:31'),
(267, 46, NULL, 0x3a3a31, 'open7128', '2020-03-11 06:48:12'),
(268, 1, NULL, 0x3a3a31, 'owner', '2020-03-11 06:49:09'),
(269, 1, NULL, 0x3a3a31, 'owner', '2020-03-11 07:46:59'),
(270, 39, NULL, 0x3a3a31, 'biplab.das@mahiruho.com', '2020-03-11 13:31:49'),
(271, 39, NULL, 0x3a3a31, 'biplab.das@mahiruho.com', '2020-03-11 13:40:33'),
(272, 1, NULL, 0x3139322e3136382e302e313132, 'owner', '2020-03-12 06:30:56'),
(273, 1, NULL, 0x3139322e3136382e302e313039, 'owner', '2020-03-12 06:51:10'),
(274, 1, NULL, 0x3139322e3136382e302e313039, 'owner', '2020-03-12 07:08:12'),
(275, 1, NULL, 0x3139322e3136382e302e313132, 'owner', '2020-03-12 07:29:15'),
(276, 1, NULL, 0x3a3a31, 'owner', '2020-03-12 10:45:33'),
(277, 1, NULL, 0x3139322e3136382e302e313031, 'owner', '2020-03-13 06:17:43'),
(278, 1, NULL, 0x3139322e3136382e302e313038, 'owner', '2020-03-13 06:38:19'),
(279, 1, NULL, 0x3139322e3136382e302e313039, 'owner', '2020-03-13 06:48:48'),
(280, 1, NULL, 0x3139322e3136382e302e313034, 'owner', '2020-03-16 05:38:07'),
(281, 1, NULL, 0x3a3a31, 'owner', '2020-03-16 09:30:32'),
(282, 1, NULL, 0x3139322e3136382e302e313035, 'owner', '2020-03-18 05:28:21'),
(283, 1, NULL, 0x3139322e3136382e302e313035, 'owner', '2020-03-18 05:56:34'),
(284, 1, NULL, 0x3139322e3136382e302e313035, 'owner', '2020-03-18 06:17:11'),
(285, 1, NULL, 0x3a3a31, 'owner', '2020-03-18 06:18:34'),
(286, 1, NULL, 0x3a3a31, 'owner', '2020-03-18 08:46:13'),
(287, 1, NULL, 0x3a3a31, 'owner', '2020-03-19 05:30:42'),
(288, 1, NULL, 0x3139322e3136382e302e313133, 'owner', '2020-03-19 06:44:49'),
(289, 1, NULL, 0x3a3a31, 'owner', '2020-03-20 05:27:32'),
(290, 1, NULL, 0x3a3a31, 'owner', '2020-03-20 10:56:54'),
(291, 1, NULL, 0x3a3a31, 'owner', '2020-03-24 06:45:39'),
(292, 49, NULL, 0x3a3a31, 'test', '2020-03-24 12:19:57'),
(293, 49, NULL, 0x3a3a31, 'test', '2020-03-24 12:34:44'),
(294, 1, NULL, 0x3a3a31, 'owner', '2020-03-25 06:16:32'),
(295, 1, NULL, 0x3a3a31, 'owner', '2020-03-26 06:19:17'),
(296, 1, NULL, 0x3a3a31, 'owner', '2020-03-26 11:06:48'),
(297, 1, NULL, 0x3a3a31, 'owner', '2020-03-30 05:24:33'),
(298, 1, NULL, 0x3a3a31, 'owner', '2020-03-30 12:21:30'),
(299, 1, NULL, 0x3a3a31, 'owner', '2020-03-31 09:28:39'),
(300, 1, NULL, 0x3a3a31, 'owner', '2020-03-31 11:29:23'),
(301, 1, NULL, 0x3a3a31, 'owner', '2020-04-01 06:07:39'),
(302, 1, NULL, 0x3a3a31, 'owner', '2020-04-01 10:20:17'),
(303, 1, NULL, 0x3a3a31, 'owner', '2020-04-01 12:45:28'),
(304, 1, NULL, 0x3a3a31, 'owner', '2020-04-02 07:34:01'),
(305, 1, NULL, 0x3a3a31, 'owner', '2020-04-03 05:34:26'),
(306, 1, NULL, 0x3a3a31, 'owner', '2020-04-06 07:15:23'),
(307, 1, NULL, 0x3a3a31, 'owner', '2020-04-06 10:52:32'),
(308, 1, NULL, 0x3a3a31, 'owner', '2020-04-06 10:56:56'),
(309, 1, NULL, 0x3a3a31, 'owner', '2020-04-07 06:47:32'),
(310, 1, NULL, 0x3a3a31, 'owner', '2020-04-07 10:56:11'),
(311, 1, NULL, 0x3a3a31, 'owner', '2020-04-08 05:22:07'),
(312, 1, NULL, 0x3a3a31, 'owner', '2020-04-09 05:46:04'),
(313, 1, NULL, 0x3a3a31, 'owner', '2020-04-09 08:24:06'),
(314, 1, NULL, 0x3a3a31, 'owner', '2020-04-13 08:02:53'),
(315, 1, NULL, 0x3a3a31, 'owner', '2020-04-13 08:04:39');

-- --------------------------------------------------------

--
-- Table structure for table `tags`
--

DROP TABLE IF EXISTS `tags`;
CREATE TABLE IF NOT EXISTS `tags` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `slug` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `meta_keyword` text COLLATE utf8_unicode_ci NOT NULL,
  `meta_description` text COLLATE utf8_unicode_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00',
  `updated_at` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
