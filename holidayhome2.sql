-- phpMyAdmin SQL Dump
-- version 4.8.5
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 31, 2020 at 03:42 PM
-- Server version: 10.1.38-MariaDB
-- PHP Version: 5.6.40

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `holidayhome2`
--
CREATE DATABASE IF NOT EXISTS `holidayhome2` DEFAULT CHARACTER SET latin1 COLLATE latin1_swedish_ci;
USE `holidayhome2`;

DELIMITER $$
--
-- Procedures
--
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
CREATE DEFINER=`mahiruho`@`localhost` FUNCTION `DELETE_DOUBLE_SPACES` (`str` VARCHAR(255)) RETURNS VARCHAR(255) CHARSET latin1 BEGIN
 while instr(str, '  ') > 0 do
 set str = replace(str, '  ', ' ');
 end while;
 return trim(str);
END$$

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

CREATE TABLE `mcs_amenities` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `amenity_name` varchar(20) NOT NULL,
  `description` text NOT NULL,
  `create_date` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  `update_date` datetime NOT NULL,
  `updated_by` int(11) NOT NULL,
  `client_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `mcs_amenities`
--

INSERT INTO `mcs_amenities` (`id`, `amenity_name`, `description`, `create_date`, `created_by`, `update_date`, `updated_by`, `client_id`) VALUES
(1, 'Swimming Pool', '5pm to 7 pm', '2020-02-12 00:00:00', 1, '2020-06-16 21:41:41', 1, 1),
(2, 'Gym', '', '2020-02-12 00:00:00', 1, '2020-02-12 00:00:00', 1, 1),
(3, 'Car Parking', '', '2020-02-12 00:00:00', 1, '2020-02-12 00:00:00', 1, 1),
(4, 'Pick Up & Drop', '', '2020-02-12 00:00:00', 1, '2020-02-12 00:00:00', 1, 1),
(5, 'Doctor On Call', '', '2020-02-12 00:00:00', 1, '2020-02-12 00:00:00', 1, 1),
(6, 'Bar', '<p>Beer only</p>', '2020-02-13 00:00:00', 1, '2020-04-15 19:45:42', 1, 1),
(7, 'Lawn', '<p>A beautiful lawn with an area of 1000 sq ft.</p>', '2020-04-15 18:45:18', 1, '2020-04-15 19:45:15', 1, 1),
(8, 'ROOM CLEANING', '<p xss=removed>ROOM CLEANING</p>', '2020-05-26 02:23:16', 1, '2020-05-26 02:23:16', 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `mcs_bed`
--

CREATE TABLE `mcs_bed` (
  `id` int(11) NOT NULL,
  `bed_name` varchar(50) NOT NULL,
  `create_date` datetime NOT NULL,
  `create_by` int(11) NOT NULL,
  `client_id` int(11) NOT NULL,
  `update_by` int(11) NOT NULL,
  `update_date` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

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

CREATE TABLE `mcs_booking` (
  `id` int(11) NOT NULL,
  `order_id` varchar(20) NOT NULL,
  `user_id` int(11) NOT NULL,
  `hotel_id` int(11) NOT NULL,
  `status` enum('Booked','Hold','Canceled','CheckIn','CheckOut','Incomplete') NOT NULL,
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
  `update_by` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `mcs_booking`
--

INSERT INTO `mcs_booking` (`id`, `order_id`, `user_id`, `hotel_id`, `status`, `from_date`, `to_date`, `tax_percentage`, `total_room_amount`, `tax_amount`, `additional_tax`, `total_amount`, `coupon_discount`, `discount_amount`, `gross_amount`, `coupon_id`, `client_id`, `create_date`, `create_by`, `update_date`, `update_by`) VALUES
(58, 'iBfAP1591394799', 1, 58, 'Canceled', '2020-06-10 00:00:00', '2020-06-15 00:00:00', 0, 5000.00, 0.00, 125.50, 5000.00, 0.00, 0.50, 5125.00, 0, 1, '2020-06-06 03:36:39', 1, '2020-06-06 03:36:39', 1),
(59, 'nUX4N1591545745', 1, 58, 'Canceled', '2020-06-10 00:00:00', '2020-06-15 00:00:00', 0, 4500.00, 0.00, 115.50, 4500.00, 0.00, 0.50, 4615.00, 0, 1, '2020-06-07 21:32:25', 1, '2020-06-07 21:32:25', 1),
(60, '5vDXR1591562792', 1, 58, 'Canceled', '2020-06-10 00:00:00', '2020-06-15 00:00:00', 0, 4500.00, 0.00, 115.50, 4500.00, 0.00, 0.50, 4615.00, 0, 1, '2020-06-08 02:16:32', 1, '2020-06-08 02:16:32', 1),
(61, 'A3wHr1591599482', 23, 39, 'Canceled', '2020-06-08 10:00:00', '2020-06-09 09:00:00', 0, 1200.00, 144.00, 49.50, 1200.00, 0.00, 0.50, 1393.00, 0, 1, '2020-06-08 12:28:02', 1, '2020-06-08 12:28:02', 1),
(67, '0hIeC1591777524', 39, 39, 'Booked', '2020-06-10 10:00:00', '2020-06-13 09:00:00', 0, 21600.00, 2592.00, 457.50, 21600.00, 0.00, 0.50, 24649.00, 0, 1, '2020-06-10 13:55:23', 1, '2020-06-10 13:55:23', 1),
(68, 'O48yR1591777694', 39, 39, 'Booked', '2020-06-10 10:00:00', '2020-06-13 09:00:00', 0, 3600.00, 432.00, 97.50, 3600.00, 0.00, 0.50, 4129.00, 0, 1, '2020-06-10 13:58:11', 1, '2020-06-10 13:58:11', 1),
(69, 'gFOeE1592414908', 1, 58, 'Incomplete', '2020-07-10 00:00:00', '2020-07-15 00:00:00', 0, 5000.00, 0.00, 125.50, 5000.00, 0.00, 0.50, 5125.00, 0, 1, '2020-06-17 22:58:28', 1, '2020-06-17 22:58:28', 1),
(70, 'KiFzd1592415090', 48, 58, 'Booked', '2020-06-17 00:00:00', '2020-06-18 00:00:00', 0, 0.00, 0.00, 25.50, 0.00, 0.00, 0.50, 25.00, 0, 1, '2020-06-17 23:01:30', 1, '2020-06-17 23:01:30', 1),
(71, 'PTRGU1592417947', 1, 58, 'Booked', '2020-07-10 00:00:00', '2020-07-15 00:00:00', 0, 5000.00, 0.00, 125.50, 5000.00, 0.00, 0.50, 5125.00, 0, 1, '2020-06-17 23:49:07', 1, '2020-06-17 23:49:07', 1);

-- --------------------------------------------------------

--
-- Table structure for table `mcs_booking_extra_expances`
--

CREATE TABLE `mcs_booking_extra_expances` (
  `id` int(11) NOT NULL,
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
  `update_date` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `mcs_booking_payment`
--

CREATE TABLE `mcs_booking_payment` (
  `id` int(11) NOT NULL,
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
  `update_date` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `mcs_booking_payment`
--

INSERT INTO `mcs_booking_payment` (`id`, `booking_id`, `amount`, `payment_mode`, `payment_order_id`, `transaction_id`, `failed`, `response`, `create_by`, `create_date`, `update_by`, `update_date`) VALUES
(88, 61, 1000.00, 'paytm', 'A3wHr1591599482_1591599482', '202006081112128001101687649016', 0, 'a:14:{s:7:\"ORDERID\";s:26:\"A3wHr1591599482_1591599482\";s:3:\"MID\";s:20:\"VSefvd83514581465226\";s:5:\"TXNID\";s:35:\"20200608111212800110168764901609707\";s:9:\"TXNAMOUNT\";s:7:\"1000.00\";s:11:\"PAYMENTMODE\";s:2:\"NB\";s:8:\"CURRENCY\";s:3:\"INR\";s:7:\"TXNDATE\";s:21:\"2020-06-08 12:28:04.0\";s:6:\"STATUS\";s:11:\"TXN_SUCCESS\";s:8:\"RESPCODE\";s:2:\"01\";s:7:\"RESPMSG\";s:11:\"Txn Success\";s:11:\"GATEWAYNAME\";s:3:\"SBI\";s:9:\"BANKTXNID\";s:11:\"11671814530\";s:8:\"BANKNAME\";s:3:\"SBI\";s:12:\"CHECKSUMHASH\";s:108:\"6QWQI+jr3rhooxLMGsaJm5eFh8WF4KdpdwPobgsbF791RasDLrrufm48No979Na8hUNOHioTjjGvOUfGY4PVM770gEK3i8o/P0aN8INaJgE=\";}', 1, '2020-06-08 12:28:14', 1, '2020-06-08 12:28:14'),
(89, 67, 24649.00, 'razorpay', 'order_F0r3HDKkGP2BPc', 'pay_F0r3WH8OY1LAqQ', 0, 'a:5:{s:8:\"order_id\";s:15:\"0hIeC1591777524\";s:6:\"amount\";s:5:\"24649\";s:19:\"razorpay_payment_id\";s:18:\"pay_F0r3WH8OY1LAqQ\";s:17:\"razorpay_order_id\";s:20:\"order_F0r3HDKkGP2BPc\";s:18:\"razorpay_signature\";s:64:\"d28b19c95c89a5aebc06d66626113eaac16b38006f7148994657bc79bbea4fba\";}', 1, '2020-06-10 13:55:50', 1, '2020-06-10 13:55:50'),
(94, 68, 4129.00, 'razorpay', 'order_F1HiUv7SNSCSY0', 'pay_F1Hid60E5Xwo7x', 0, 'a:5:{s:8:\"order_id\";s:15:\"O48yR1591777694\";s:6:\"amount\";s:4:\"4129\";s:19:\"razorpay_payment_id\";s:18:\"pay_F1Hid60E5Xwo7x\";s:17:\"razorpay_order_id\";s:20:\"order_F1HiUv7SNSCSY0\";s:18:\"razorpay_signature\";s:64:\"d931860e26c61b3b44666de76cf50ac026a4758e0587f716c6bb4f273825a8a9\";}', 1, '2020-06-11 16:00:43', 1, '2020-06-11 16:00:43'),
(95, 71, 5125.00, 'paytm', 'PTRGU1592417947_1592417948', '202006171112128001101682847016', 0, 'a:14:{s:7:\"ORDERID\";s:26:\"PTRGU1592417947_1592417948\";s:3:\"MID\";s:20:\"VSefvd83514581465226\";s:5:\"TXNID\";s:35:\"20200617111212800110168284701638398\";s:9:\"TXNAMOUNT\";s:7:\"5125.00\";s:11:\"PAYMENTMODE\";s:2:\"DC\";s:8:\"CURRENCY\";s:3:\"INR\";s:7:\"TXNDATE\";s:21:\"2020-06-17 23:49:08.0\";s:6:\"STATUS\";s:11:\"TXN_SUCCESS\";s:8:\"RESPCODE\";s:2:\"01\";s:7:\"RESPMSG\";s:11:\"Txn Success\";s:11:\"GATEWAYNAME\";s:4:\"HDFC\";s:9:\"BANKTXNID\";s:15:\"777001083550579\";s:8:\"BANKNAME\";s:26:\"Bank of Bahrain and Kuwait\";s:12:\"CHECKSUMHASH\";s:108:\"ZcEQlK5iGr931fHLELaqA9i5mGONRHPdeW/XELRpjaQLqBPsQC1tlYEMXsyy+1bFV4ZocYZTizIDd9ZGwJN6DNFuSggn4lydLLCA4st9Mfo=\";}', 1, '2020-06-17 23:53:45', 1, '2020-06-17 23:53:45');

-- --------------------------------------------------------

--
-- Table structure for table `mcs_booking_room`
--

CREATE TABLE `mcs_booking_room` (
  `id` int(11) NOT NULL,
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
  `update_by` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `mcs_booking_room`
--

INSERT INTO `mcs_booking_room` (`id`, `booking_id`, `from_date`, `to_date`, `hotel_id`, `room_id`, `room_type`, `rate`, `checkin_time`, `checkout_time`, `canceled`, `client_id`, `create_date`, `create_by`, `update_date`, `update_by`) VALUES
(114, 58, '2020-06-10 00:00:00', '2020-06-15 00:00:00', 58, 49, 19, 1000.00, '0000-00-00 00:00:00', '0000-00-00 00:00:00', 0, 1, '2020-06-06 03:36:39', 1, '2020-06-06 03:36:39', 1),
(115, 59, '2020-06-10 00:00:00', '2020-06-15 00:00:00', 58, 50, 19, 1000.00, '0000-00-00 00:00:00', '0000-00-00 00:00:00', 0, 1, '2020-06-07 21:32:25', 1, '2020-06-07 21:32:25', 1),
(116, 60, '2020-06-10 00:00:00', '2020-06-15 00:00:00', 58, 51, 19, 1000.00, '0000-00-00 00:00:00', '0000-00-00 00:00:00', 0, 1, '2020-06-08 02:16:32', 1, '2020-06-08 02:16:32', 1),
(117, 61, '2020-06-08 10:00:00', '2020-06-09 09:00:00', 39, 41, 24, 1200.00, '0000-00-00 00:00:00', '0000-00-00 00:00:00', 1, 1, '2020-06-08 12:28:02', 1, '2020-06-08 12:28:02', 1),
(124, 67, '2020-06-10 10:00:00', '2020-06-13 09:00:00', 39, 48, 19, 7200.00, '0000-00-00 00:00:00', '0000-00-00 00:00:00', 0, 1, '2020-06-10 13:55:23', 1, '2020-06-10 13:55:23', 1),
(125, 68, '2020-06-10 10:00:00', '2020-06-13 09:00:00', 39, 41, 24, 1200.00, '0000-00-00 00:00:00', '0000-00-00 00:00:00', 0, 1, '2020-06-10 13:58:11', 1, '2020-06-10 13:58:11', 1),
(126, 69, '2020-07-10 00:00:00', '2020-07-15 00:00:00', 58, 49, 19, 1000.00, '0000-00-00 00:00:00', '0000-00-00 00:00:00', 0, 1, '2020-06-17 22:58:28', 1, '2020-06-17 22:58:28', 1),
(127, 71, '2020-07-10 00:00:00', '2020-07-15 00:00:00', 58, 50, 19, 1000.00, '0000-00-00 00:00:00', '0000-00-00 00:00:00', 0, 1, '2020-06-17 23:49:07', 1, '2020-06-17 23:49:07', 1);

-- --------------------------------------------------------

--
-- Table structure for table `mcs_booking_room_facility`
--

CREATE TABLE `mcs_booking_room_facility` (
  `id` int(11) NOT NULL,
  `booking_id` int(11) NOT NULL,
  `facility_id` int(11) NOT NULL,
  `rate` float(20,2) NOT NULL,
  `create_date` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `mcs_calendar`
--

CREATE TABLE `mcs_calendar` (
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

CREATE TABLE `mcs_captcha` (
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

CREATE TABLE `mcs_category` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `client_id` bigint(20) NOT NULL,
  `create_date` datetime NOT NULL,
  `create_by` int(11) NOT NULL,
  `update_date` datetime NOT NULL,
  `update_by` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `mcs_category`
--

INSERT INTO `mcs_category` (`id`, `name`, `client_id`, `create_date`, `create_by`, `update_date`, `update_by`) VALUES
(19, 'Non AC Room With Breakfast', 1, '2020-01-27 16:27:45', 1, '2020-06-07 21:30:24', 1),
(20, 'Royal Room', 1, '2020-01-27 18:41:36', 1, '2020-05-17 02:06:31', 1),
(23, 'Admin Category 1', 2, '2020-01-30 18:13:28', 23, '2020-01-30 18:13:28', 23),
(24, 'HONEYMOON COTTAGE', 1, '2020-03-13 13:03:59', 1, '2020-03-13 13:07:57', 1),
(25, 'DORMITORY ', 1, '2020-05-10 03:46:30', 1, '2020-05-17 02:09:29', 1),
(26, 'COTTAGE', 1, '2020-05-17 22:35:56', 1, '2020-05-17 22:35:56', 1);

-- --------------------------------------------------------

--
-- Table structure for table `mcs_category_facility`
--

CREATE TABLE `mcs_category_facility` (
  `id` int(11) NOT NULL,
  `cat_id` int(11) NOT NULL,
  `facility_id` int(11) NOT NULL,
  `client_id` int(11) NOT NULL,
  `create_date` datetime NOT NULL,
  `create_by` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `mcs_category_facility`
--

INSERT INTO `mcs_category_facility` (`id`, `cat_id`, `facility_id`, `client_id`, `create_date`, `create_by`) VALUES
(36, 23, 13, 2, '2020-01-30 18:13:28', 23),
(37, 23, 14, 2, '2020-01-30 18:13:28', 23),
(52, 24, 5, 1, '2020-03-13 13:07:57', 1),
(53, 24, 6, 1, '2020-03-13 13:07:57', 1),
(54, 24, 7, 1, '2020-03-13 13:07:57', 1),
(55, 24, 15, 1, '2020-03-13 13:07:57', 1),
(56, 24, 16, 1, '2020-03-13 13:07:57', 1),
(64, 20, 5, 1, '2020-05-17 02:06:31', 1),
(65, 20, 6, 1, '2020-05-17 02:06:31', 1),
(66, 20, 7, 1, '2020-05-17 02:06:31', 1),
(67, 25, 16, 1, '2020-05-17 02:09:29', 1),
(68, 25, 6, 1, '2020-05-17 02:09:29', 1),
(69, 26, 22, 1, '2020-05-17 22:35:56', 1),
(70, 19, 5, 1, '2020-06-07 21:30:24', 1),
(71, 19, 6, 1, '2020-06-07 21:30:24', 1),
(72, 19, 7, 1, '2020-06-07 21:30:24', 1);

-- --------------------------------------------------------

--
-- Table structure for table `mcs_chat`
--

CREATE TABLE `mcs_chat` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `forward_id` bigint(11) NOT NULL COMMENT 'task_movement_id',
  `sender` bigint(11) NOT NULL COMMENT 'user_id',
  `message` text NOT NULL,
  `date_time` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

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

CREATE TABLE `mcs_checkin_details` (
  `id` int(11) NOT NULL,
  `htoel_id` int(11) NOT NULL,
  `booking_id` int(11) NOT NULL,
  `checkin_date` datetime NOT NULL,
  `name` varchar(50) NOT NULL,
  `age` int(11) NOT NULL,
  `contact` bigint(10) NOT NULL,
  `id_type` varchar(50) NOT NULL,
  `id_no` varchar(50) NOT NULL,
  `create_date` datetime NOT NULL,
  `create_by` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `mcs_checkin_details`
--

INSERT INTO `mcs_checkin_details` (`id`, `htoel_id`, `booking_id`, `checkin_date`, `name`, `age`, `contact`, `id_type`, `id_no`, `create_date`, `create_by`) VALUES
(25, 0, 20, '2020-04-05 13:43:00', 'a', 15, 1234567890, 'Aadhar Card', '123456789012', '2020-04-16 00:00:00', 1),
(26, 0, 20, '2020-04-05 13:43:00', 'b', 16, 1234567891, 'Voter ID', 'df234', '2020-04-16 00:00:00', 1),
(27, 0, 20, '2020-04-05 13:43:00', 'c', 17, 1234567892, 'Aadhar Card', '123456789013', '2020-04-16 00:00:00', 1),
(28, 0, 20, '2020-04-05 13:43:00', 'd', 18, 1234567893, 'Voter ID', 'fh546', '2020-04-16 00:00:00', 1),
(29, 0, 20, '2020-04-05 13:43:00', 'e', 19, 1234567894, 'Aadhar Card', '123456789014', '2020-04-16 00:00:00', 1),
(30, 0, 20, '2020-04-05 13:43:00', 'f', 20, 1234567895, 'Voter ID', 'hjk67', '2020-04-16 00:00:00', 1),
(31, 0, 20, '2020-04-05 13:43:00', 'g', 21, 1234567896, 'Aadhar Card', '123456789015', '2020-04-16 00:00:00', 1),
(32, 0, 20, '2020-04-05 13:43:00', 'h', 22, 1234567897, 'Voter ID', 'cv345', '2020-04-16 00:00:00', 1),
(33, 0, 16, '2020-05-11 14:25:00', 'Gaurav', 29, 9038647079, 'Aadhar', '926185041234', '2020-05-11 00:00:00', 1),
(34, 0, 16, '2020-05-11 14:25:00', '', 0, 0, '', '', '2020-05-11 00:00:00', 1),
(35, 0, 16, '2020-05-11 14:25:00', '', 0, 0, '', '', '2020-05-11 00:00:00', 1),
(36, 0, 16, '2020-05-11 14:25:00', '', 0, 0, '', '', '2020-05-11 00:00:00', 1),
(37, 0, 16, '2020-05-11 14:25:00', '', 0, 0, '', '', '2020-05-11 00:00:00', 1),
(38, 0, 16, '2020-05-11 14:25:00', '', 0, 0, '', '', '2020-05-11 00:00:00', 1),
(39, 0, 16, '2020-05-11 14:25:00', '', 0, 0, '', '', '2020-05-11 00:00:00', 1),
(40, 0, 16, '2020-05-11 14:25:00', '', 0, 0, '', '', '2020-05-11 00:00:00', 1),
(41, 0, 26, '2020-05-18 14:40:00', 'Gaurav', 29, 9038647079, 'Aadhar', '902645878954', '2020-05-11 00:00:00', 1),
(42, 0, 26, '2020-05-18 14:40:00', '', 0, 0, '', '', '2020-05-11 00:00:00', 1),
(43, 0, 26, '2020-05-18 14:40:00', '', 0, 0, '', '', '2020-05-11 00:00:00', 1),
(44, 0, 26, '2020-05-18 14:40:00', '', 0, 0, '', '', '2020-05-11 00:00:00', 1),
(45, 0, 26, '2020-05-18 14:40:00', '', 0, 0, '', '', '2020-05-11 00:00:00', 1),
(46, 0, 26, '2020-05-18 14:40:00', '', 0, 0, '', '', '2020-05-11 00:00:00', 1),
(47, 0, 26, '2020-05-18 14:40:00', '', 0, 0, '', '', '2020-05-11 00:00:00', 1),
(48, 0, 26, '2020-05-18 14:40:00', '', 0, 0, '', '', '2020-05-11 00:00:00', 1),
(49, 0, 27, '2020-05-27 18:00:00', 'Gaurav', 27, 9804646593, 'Aadhar', '214578987845', '2020-05-11 00:00:00', 1),
(50, 0, 27, '2020-05-27 18:00:00', '', 0, 0, '', '', '2020-05-11 00:00:00', 1),
(51, 0, 27, '2020-05-27 18:00:00', '', 0, 0, '', '', '2020-05-11 00:00:00', 1),
(52, 0, 27, '2020-05-27 18:00:00', '', 0, 0, '', '', '2020-05-11 00:00:00', 1),
(53, 0, 27, '2020-05-27 18:00:00', '', 0, 0, '', '', '2020-05-11 00:00:00', 1),
(54, 0, 27, '2020-05-27 18:00:00', '', 0, 0, '', '', '2020-05-11 00:00:00', 1),
(55, 0, 27, '2020-05-27 18:00:00', '', 0, 0, '', '', '2020-05-11 00:00:00', 1),
(56, 0, 27, '2020-05-27 18:00:00', '', 0, 0, '', '', '2020-05-11 00:00:00', 1),
(57, 0, 29, '2020-05-11 18:40:00', 'Gaurav', 25, 9804646593, 'aadhar', '1234567897845', '2020-05-11 00:00:00', 1),
(58, 0, 29, '2020-05-11 18:40:00', '', 0, 0, '', '', '2020-05-11 00:00:00', 1),
(59, 0, 29, '2020-05-11 18:40:00', '', 0, 0, '', '', '2020-05-11 00:00:00', 1),
(60, 0, 29, '2020-05-11 18:40:00', '', 0, 0, '', '', '2020-05-11 00:00:00', 1),
(61, 0, 29, '2020-05-11 18:40:00', '', 0, 0, '', '', '2020-05-11 00:00:00', 1),
(62, 0, 29, '2020-05-11 18:40:00', '', 0, 0, '', '', '2020-05-11 00:00:00', 1),
(63, 0, 29, '2020-05-11 18:40:00', '', 0, 0, '', '', '2020-05-11 00:00:00', 1),
(64, 0, 29, '2020-05-11 18:40:00', '', 0, 0, '', '', '2020-05-11 00:00:00', 1),
(65, 39, 30, '2020-05-11 10:00:00', 'fgsgdf', 23, 12323423534, 'dfgdfgds', 'dfgdsgfdg', '2020-05-12 00:00:00', 1),
(66, 39, 31, '2020-05-17 10:40:00', 'gfhdfhdf', 45, 546363453456, 'ghffhdf', 'hdfghdfhdfgh', '2020-05-12 00:00:00', 1),
(67, 39, 32, '2020-05-12 10:00:00', 'dfhdfghdfg', 23, 3453523452, 'fgdsgfsdgfds', 'sdgfsdgfsdgf', '2020-05-12 00:00:00', 1),
(68, 39, 33, '2020-05-12 10:00:00', 'dfgdsg', 23, 35345345, 'gdgfd', 'gfdsfgdsgfs', '2020-05-12 00:00:00', 1),
(69, 39, 33, '2020-05-12 10:00:00', 'sdfgsdfgsd', 34, 435354345, 'dgfdsgfsdgf', 'dfgdsgdsgf', '2020-05-12 00:00:00', 1),
(70, 39, 46, '2020-05-19 10:00:00', 'cgffghdfg', 34, 3454456, 'dgfdfhfgh', 'dfghdfhdfhg', '2020-05-12 00:00:00', 1),
(71, 39, 45, '2020-05-12 10:00:00', 'dfgdgdsf', 23, 34534534535, 'fdgdgf', 'gdfsgdsgdsgf', '2020-05-12 00:00:00', 1),
(72, 39, 46, '2020-05-19 10:15:00', 'fgdsgdsfgs', 22, 46536456, 'dfghdfh', 'dfghdfhdfgh', '2020-05-12 00:00:00', 1),
(73, 39, 50, '2020-05-13 18:47:00', 'test', 20, 1234567890, 'Voter Card', 'dfgsg5435', '2020-05-13 00:00:00', 1),
(74, 39, 51, '2020-06-09 11:15:00', 'Gaurav', 27, 9038647079, 'Aadhar', '123456789123', '2020-05-14 00:00:00', 1),
(75, 39, 48, '2020-05-17 11:40:00', 'fhfghfdgh', 45, 1234567890, 'dfhdgfdfsgdsfg', 'dsfgdsfgdsfgsdfg', '2020-05-18 00:00:00', 1),
(76, 39, 52, '2020-05-18 17:38:00', 'dfgdfgdfs', 34, 346456456, 'dgfhfghdf', 'hfdghdfhdfh', '2020-05-18 00:00:00', 1),
(77, 39, 53, '2020-05-18 18:33:00', 'dfgsdgfsdfg', 34, 4534534534, 'dfgdgfdsgf', 'sdfgdsfgdsf', '2020-05-18 00:00:00', 1);

-- --------------------------------------------------------

--
-- Table structure for table `mcs_city`
--

CREATE TABLE `mcs_city` (
  `DistCode` int(11) NOT NULL,
  `StCode` int(11) DEFAULT NULL,
  `DistrictName` varchar(200) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

--
-- Dumping data for table `mcs_city`
--

INSERT INTO `mcs_city` (`DistCode`, `StCode`, `DistrictName`) VALUES
(1, 1, 'North and Middle Andaman'),
(2, 1, 'South Andaman'),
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
(650, 36, 'Uttar Dinajpur'),
(651, 36, 'Jaldapara'),
(652, 36, 'Dooars'),
(653, 36, 'Siliguri'),
(654, 36, 'Digha'),
(655, 36, 'Sundarbans'),
(656, 36, 'Raichak'),
(657, 36, 'Kurseong'),
(658, 36, 'Durgapur');

-- --------------------------------------------------------

--
-- Table structure for table `mcs_client`
--

CREATE TABLE `mcs_client` (
  `id` int(11) NOT NULL,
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
  `razorpay_secret_key` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `mcs_client`
--

INSERT INTO `mcs_client` (`id`, `client_name`, `gender`, `email`, `contact`, `address`, `url`, `create_date`, `status`, `razorpay_dataKey`, `paytm_Mkey`, `paytm_MID`, `paytm_Website`, `razorpay_secret_key`) VALUES
(1, 'kamarhati Municipality', '', 'kamarhati_municipality@rediffmail.com', 3325443900, '1, M.M. Feeder Road, P.O. Belgharia\n24-Parganas (North). Kolkata-700056, West-Bengal, India', 'http://localhost/HolidayHome/hotels_list', '2020-02-06 07:26:39', 'Active', 'rzp_test_LslSff1SYhm6qV', '799#NQae!Vmkp2@H', 'VSefvd83514581465226', 'WEBSTAGING', '9qCWVeX6FJfXTGKLeB9oyg6K');

-- --------------------------------------------------------

--
-- Table structure for table `mcs_client_offer_condition`
--

CREATE TABLE `mcs_client_offer_condition` (
  `id` int(11) NOT NULL,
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
  `update_by` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 ROW_FORMAT=COMPACT;

--
-- Dumping data for table `mcs_client_offer_condition`
--

INSERT INTO `mcs_client_offer_condition` (`id`, `name`, `discount_from`, `discount_to`, `description`, `add_discount`, `rate_in_amount`, `rate_in_percentage`, `client_id`, `status`, `create_date`, `create_by`, `update_date`, `update_by`) VALUES
(50, 'Basant Utsav Offer', '2020-02-01 00:00:00', '2020-03-31 23:55:00', 'hjfjgjh', 'discount', 0.00, 7.00, 1, 'Active', '2020-02-11 17:22:38', 1, '2020-02-11 17:22:38', 1),
(51, 'MONSOON MAGIC', '2020-03-24 12:45:00', '2020-04-05 23:55:00', 'Test', 'discount', 0.00, 10.00, 1, 'Active', '2020-03-24 12:45:24', 1, '2020-03-24 12:45:24', 1),
(53, 'FESTIVE SEASON', '2020-06-05 22:00:00', '2020-06-10 22:00:00', 'PUJO OFFER', 'discount', 0.00, 10.00, 1, 'Active', '2020-06-01 22:19:58', 1, '2020-06-01 22:19:58', 1);

-- --------------------------------------------------------

--
-- Table structure for table `mcs_client_offer_condition_room_type`
--

CREATE TABLE `mcs_client_offer_condition_room_type` (
  `id` int(11) NOT NULL,
  `offer_id` int(11) NOT NULL,
  `hotel_id` int(11) NOT NULL,
  `room_type` int(11) NOT NULL,
  `client_id` int(11) NOT NULL,
  `create_date` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 ROW_FORMAT=COMPACT;

--
-- Dumping data for table `mcs_client_offer_condition_room_type`
--

INSERT INTO `mcs_client_offer_condition_room_type` (`id`, `offer_id`, `hotel_id`, `room_type`, `client_id`, `create_date`) VALUES
(53, 50, 38, 19, 1, '2020-02-11 17:22:48'),
(54, 50, 41, 19, 1, '2020-02-11 17:22:48'),
(55, 50, 41, 20, 1, '2020-02-11 17:22:48'),
(56, 50, 39, 20, 1, '2020-02-11 17:22:48'),
(69, 51, 51, 20, 1, '2020-03-24 12:45:24'),
(70, 51, 51, 24, 1, '2020-03-24 12:45:24'),
(71, 53, 58, 19, 1, '2020-06-01 22:19:58'),
(72, 53, 58, 20, 1, '2020-06-01 22:19:58'),
(73, 53, 58, 24, 1, '2020-06-01 22:19:58'),
(74, 53, 58, 25, 1, '2020-06-01 22:19:58'),
(75, 53, 58, 26, 1, '2020-06-01 22:19:58'),
(80, 0, 51, 20, 1, '2020-06-16 20:58:48'),
(81, 0, 51, 24, 1, '2020-06-16 20:58:48');

-- --------------------------------------------------------

--
-- Table structure for table `mcs_coupon`
--

CREATE TABLE `mcs_coupon` (
  `couponId` bigint(20) UNSIGNED NOT NULL,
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
  `client_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `mcs_coupon`
--

INSERT INTO `mcs_coupon` (`couponId`, `couponCode`, `effectiveDate`, `expiryDate`, `discountType`, `discountValue`, `maximumDiscount`, `minimumBillingAmount`, `visibleToUser`, `allowedPerUser`, `forNewUser`, `repetition_day`, `createdBy`, `createdOn`, `updatedBy`, `updatedOn`, `description`, `client_id`) VALUES
(1, 'J8YPSP3X6E', '2020-02-05 19:25:00', '2021-04-30 19:55:00', 'flat', 50.00, 0.00, 500.00, 1, 1, 1, 0, 1, '2020-02-05 19:28:46', 1, '2020-02-07 13:53:25', '<p>terms and condition</p>', 1),
(3, 'KTXPQRVIZL', '2020-02-20 11:35:00', '2020-07-31 19:35:00', 'flat', 105.00, 100.00, 500.00, 1, 5, 0, 0, 1, '2020-02-06 11:52:50', 1, '2020-06-11 22:51:12', '<p>testing</p>', 1),
(4, '8AR77QFDG6', '2020-02-09 19:20:00', '2020-07-31 19:25:00', 'flat', 20.00, 0.00, 100.00, 1, 1, 0, 0, 1, '2020-02-10 19:24:51', 1, '2020-02-10 19:24:51', '<p>hello</p>', 1),
(5, '8X5VA9DP1A', '2020-02-09 19:20:00', '2020-09-30 19:30:00', 'percentage', 10.00, 200.00, 100.00, 1, 3, 0, 30, 1, '2020-02-10 19:32:46', 1, '2020-02-10 19:32:46', '<p>aaaaaa</p>', 1),
(15, 'OKO3Q541E2', '2020-03-18 16:33:00', '2020-04-05 23:55:00', 'percentage', 10.00, 500.00, 100.00, 1, 12, 1, 0, 1, '2020-03-18 16:38:52', 1, '2020-03-18 16:38:52', '<p>vfcvdfgdfgd</p>', 1),
(16, '9MGHSVR33V', '2020-03-24 12:15:00', '2022-03-31 23:55:00', 'flat', 0.00, 0.00, 100.00, 1, 1, 1, 0, 1, '2020-03-24 12:18:51', 1, '2020-03-24 12:24:17', '<p>test</p>', 1),
(17, 'G56541Y51R', '2020-04-02 13:10:00', '2020-05-10 23:55:00', 'percentage', 12.00, 300.00, 100.00, 1, 1, 1, 0, 1, '2020-04-02 13:11:28', 1, '2020-04-02 13:11:28', '<p>dfgsdgfsdgsdfgsd</p>', 1),
(18, '41EDBSP0X0', '2020-04-02 13:11:00', '2020-05-10 23:55:00', 'percentage', 12.00, 200.00, 100.00, 1, 1, 1, 0, 1, '2020-04-02 13:12:12', 1, '2020-04-02 13:12:12', '<p>fgdgfdgd</p>', 1),
(19, 'MQSHFHJ0Y4', '2020-04-02 13:12:00', '2020-05-10 23:55:00', 'percentage', 10.00, 300.00, 100.00, 0, 50, 0, 0, 1, '2020-04-02 13:12:44', 1, '2020-04-02 13:12:44', '', 1),
(20, 'S48LD2W1XT', '2020-04-03 15:17:00', '2020-05-10 23:55:00', 'percentage', 10.00, 200.00, 100.00, 1, 1, 1, 0, 1, '2020-04-03 15:17:57', 1, '2020-04-03 15:17:57', '<p>fgdgdgdfg</p>', 1),
(21, 'AF3M2S1QAQ', '2020-04-03 15:23:00', '2020-05-10 23:55:00', 'percentage', 10.00, 500.00, 100.00, 1, 1, 1, 360, 1, '2020-04-03 15:23:39', 1, '2020-04-03 15:23:39', '<p>fgdgdgfd</p>', 1),
(22, 'XRDEHBXXOF', '2020-04-03 15:24:00', '2020-05-10 23:55:00', 'percentage', 10.00, 500.00, 100.00, 1, 50, 0, 0, 1, '2020-04-03 15:24:44', 1, '2020-04-03 15:24:44', '<p>sdfsdfsdf</p>', 1),
(23, '4SIDZK852P', '2020-04-03 15:33:00', '1970-01-01 05:30:00', 'percentage', 5.00, 300.00, 100.00, 1, 50, 0, 360, 1, '2020-04-03 15:35:20', 1, '2020-04-03 16:16:29', '<p>dfgsgfsdf</p>', 1),
(26, '5MQ0PG7M36', '2020-04-20 18:55:00', '2020-05-31 23:55:00', 'flat', 10.00, 0.00, 500.00, 1, 10, 0, 180, 1, '2020-04-24 10:49:03', 1, '2020-04-24 14:51:14', '<p>Test and Test</p>', 1),
(27, 'V064UAJQRZ', '2020-04-20 18:55:00', '2020-04-30 23:55:00', 'flat', 150.00, 0.00, 200.00, 1, 1, 0, 0, 1, '2020-04-20 18:55:06', 1, '2020-04-20 18:55:06', '<p>Test</p>', 1);

-- --------------------------------------------------------

--
-- Table structure for table `mcs_date_format`
--

CREATE TABLE `mcs_date_format` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `js` varchar(20) NOT NULL,
  `php` varchar(20) NOT NULL,
  `sql` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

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

CREATE TABLE `mcs_departments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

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

CREATE TABLE `mcs_document_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `type` varchar(20) NOT NULL,
  `code` varchar(2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `mcs_expenses`
--

CREATE TABLE `mcs_expenses` (
  `id` int(11) NOT NULL,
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
  `client_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `mcs_expenses`
--

INSERT INTO `mcs_expenses` (`id`, `date`, `reference`, `amount`, `note`, `created_by`, `attachment`, `category_id`, `expense_cost`, `tax_rate`, `tax_type`, `tax_value`, `total`, `client_id`) VALUES
(21, '2018-01-25 21:52:00', 'E1', '600.0000', '', '1', NULL, 1, '571.4300', '5.0000', 'inclusive', '28.5700', '600.0000', 1),
(22, '2018-01-25 22:37:00', 'E2', '6000.0000', '', '1', NULL, 1, '6000.0000', '0.0000', 'inclusive', '0.0000', '6000.0000', 1),
(23, '2018-01-25 22:39:00', 'E3', '7000.0000', '', '1', NULL, 1, '7000.0000', '12.0000', 'exclusive', '840.0000', '7840.0000', 1),
(24, '2018-01-27 19:51:00', 'Gr1', '300.0000', '', '1', NULL, 2, '300.0000', '12.0000', 'exclusive', '36.0000', '336.0000', 1),
(25, '2018-02-01 16:40:00', 'Test_Expense_Cat_01', '100.0000', '', '1', NULL, 3, '95.2400', '5.0000', 'inclusive', '4.7600', '100.0000', 1),
(26, '2018-02-01 16:51:00', 'Test_Expense_Cat_02', '100.0000', '<p>dfdgdgfgvbvbvbv</p>', '1', '0423914cdb5d4878adfb983777b06e1a.txt', 5, '100.0000', '5.0000', 'exclusive', '5.0000', '105.0000', 1),
(27, '2018-06-17 20:36:00', 'E/2018/0001', '100.0000', '', '1', NULL, 2, '98.0400', '2.0000', 'inclusive', '1.9600', '100.0000', 1),
(29, '2020-07-30 15:57:00', 'Lunch01', '250.0000', '<p>bbb</p>', '1', NULL, 3, '238.1000', '5.0000', 'inclusive', '11.9000', '250.0000', 1);

-- --------------------------------------------------------

--
-- Table structure for table `mcs_expense_categories`
--

CREATE TABLE `mcs_expense_categories` (
  `id` int(11) NOT NULL,
  `name` varchar(55) NOT NULL,
  `user_id` int(11) NOT NULL,
  `client_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `mcs_expense_categories`
--

INSERT INTO `mcs_expense_categories` (`id`, `name`, `user_id`, `client_id`) VALUES
(1, 'Salary3', 1, 1),
(2, 'TestG', 1, 1),
(3, 'Lunch Expense', 1, 1),
(5, 'Snacks Expense', 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `mcs_facility`
--

CREATE TABLE `mcs_facility` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `price` float(20,2) NOT NULL,
  `client_id` bigint(20) NOT NULL,
  `create_date` datetime NOT NULL,
  `create_by` int(11) NOT NULL,
  `update_by` int(11) NOT NULL,
  `update_date` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `mcs_facility`
--

INSERT INTO `mcs_facility` (`id`, `name`, `price`, `client_id`, `create_date`, `create_by`, `update_by`, `update_date`) VALUES
(5, 'A.C', 50.00, 1, '2020-01-27 15:36:32', 1, 1, '2020-05-17 02:13:04'),
(6, 'T.V', 200.00, 1, '2020-01-27 15:36:40', 1, 0, '0000-00-00 00:00:00'),
(7, 'Fan', 1200.00, 1, '2020-01-27 15:36:46', 1, 1, '2020-02-13 18:26:28'),
(9, 'Facility 2', 102.30, 1, '2020-01-27 18:27:10', 1, 1, '2020-01-28 10:48:31'),
(10, 'Facility 1', 395.00, 1, '2020-01-27 18:37:15', 1, 1, '2020-01-27 18:38:23'),
(13, 'Test Admin 3', 500.00, 2, '2020-01-30 17:43:18', 23, 23, '2020-01-30 17:50:47'),
(14, 'Test Admin 2', 510.25, 2, '2020-01-30 17:45:09', 23, 23, '2020-01-30 17:51:21'),
(15, 'SPA ', 2000.00, 1, '2020-03-12 12:53:25', 1, 1, '2020-03-12 12:53:25'),
(16, 'ROOM CLEANING', 0.00, 1, '2020-03-12 15:18:29', 1, 1, '2020-03-12 15:18:29'),
(17, 'test user 1', 1000.00, 1, '2020-03-24 18:23:46', 49, 49, '2020-03-24 18:25:58'),
(18, 'AC', 1000.00, 1, '2020-05-10 03:27:39', 1, 1, '2020-05-10 03:27:39'),
(19, 'AC', 5000.00, 1, '2020-05-10 03:28:44', 1, 1, '2020-05-10 03:28:44'),
(20, 'SPA', 0.00, 1, '2020-05-17 02:16:21', 1, 1, '2020-05-17 02:16:21'),
(21, '00', 0.00, 1, '2020-05-17 22:19:07', 1, 1, '2020-05-17 22:19:07'),
(22, '512', 12.00, 1, '2020-05-17 22:22:39', 1, 1, '2020-05-17 22:22:39'),
(23, 'Facility 3', 300.22, 1, '2020-06-04 13:05:27', 1, 1, '2020-06-04 13:05:27');

-- --------------------------------------------------------

--
-- Table structure for table `mcs_groupdepartmentcoupon`
--

CREATE TABLE `mcs_groupdepartmentcoupon` (
  `id` bigint(20) NOT NULL,
  `coupon_id` int(11) NOT NULL,
  `group_id` int(11) NOT NULL,
  `dept_id` int(11) NOT NULL,
  `client_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `mcs_groupdepartmentcoupon`
--

INSERT INTO `mcs_groupdepartmentcoupon` (`id`, `coupon_id`, `group_id`, `dept_id`, `client_id`) VALUES
(17, 1, 1, 0, 1),
(18, 4, 1, 0, 1),
(19, 5, 5, 0, 1),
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
(77, 23, 0, 0, 1),
(125, 26, 1, 1, 1),
(126, 26, 2, 1, 1),
(127, 26, 2, 2, 1),
(128, 26, 3, 1, 1),
(129, 26, 3, 2, 1),
(130, 26, 3, 3, 1),
(133, 3, 3, 2, 1),
(134, 3, 3, 7, 1);

-- --------------------------------------------------------

--
-- Table structure for table `mcs_groups`
--

CREATE TABLE `mcs_groups` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(20) NOT NULL,
  `description` varchar(100) NOT NULL,
  `department` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `mcs_groups`
--

INSERT INTO `mcs_groups` (`id`, `name`, `description`, `department`) VALUES
(1, 'admin', 'Admin', 1),
(2, 'operator', 'Operator', 1),
(3, 'employee', 'Employee', 1),
(4, 'agency', 'Agency', 0),
(5, 'external', 'External', 0),
(6, 'hotel_operator', 'Hotel Operator', 0);

-- --------------------------------------------------------

--
-- Table structure for table `mcs_hotel_amenities`
--

CREATE TABLE `mcs_hotel_amenities` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `hotel_id` int(11) NOT NULL,
  `amenity_id` int(11) NOT NULL,
  `description` text,
  `create_date` datetime NOT NULL,
  `create_by` int(11) NOT NULL,
  `update_date` datetime NOT NULL,
  `update_by` int(11) NOT NULL,
  `client_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `mcs_hotel_amenities`
--

INSERT INTO `mcs_hotel_amenities` (`id`, `hotel_id`, `amenity_id`, `description`, `create_date`, `create_by`, `update_date`, `update_by`, `client_id`) VALUES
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
(88, 52, 5, 'Doctor On Call', '2020-03-24 13:04:51', 1, '2020-03-24 13:04:51', 1, 1),
(96, 53, 1, 'Swimming Pool', '2020-04-17 12:38:11', 1, '2020-04-17 12:38:11', 1, 1),
(97, 53, 2, 'Gym', '2020-04-17 12:38:11', 1, '2020-04-17 12:38:11', 1, 1),
(98, 53, 3, 'Car parking', '2020-04-17 12:38:11', 1, '2020-04-17 12:38:11', 1, 1),
(99, 53, 4, 'Pick Up & Drop', '2020-04-17 12:38:11', 1, '2020-04-17 12:38:11', 1, 1),
(100, 53, 5, 'Doctor On Call', '2020-04-17 12:38:11', 1, '2020-04-17 12:38:11', 1, 1),
(101, 53, 6, 'Bar', '2020-04-17 12:38:11', 1, '2020-04-17 12:38:11', 1, 1),
(102, 53, 7, 'Lawn', '2020-04-17 12:38:11', 1, '2020-04-17 12:38:11', 1, 1),
(105, 54, 1, 'Swimming Pool', '2020-04-17 12:47:21', 1, '2020-04-17 12:47:21', 1, 1),
(106, 54, 2, 'Gym', '2020-04-17 12:47:21', 1, '2020-04-17 12:47:21', 1, 1),
(117, 55, 1, '', '2020-05-15 02:56:51', 1, '2020-05-15 02:56:51', 1, 1),
(118, 55, 2, '', '2020-05-15 02:56:51', 1, '2020-05-15 02:56:51', 1, 1),
(119, 56, 3, '', '2020-05-17 02:46:55', 1, '2020-05-17 02:46:55', 1, 1),
(120, 57, 3, 'XXX', '2020-05-18 23:05:39', 1, '2020-05-18 23:05:39', 1, 1),
(123, 58, 3, 'AAA', '2020-05-31 03:15:28', 1, '2020-05-31 03:15:28', 1, 1),
(124, 58, 8, 'BBB', '2020-05-31 03:15:28', 1, '2020-05-31 03:15:28', 1, 1),
(125, 39, 1, '4pm to 7pm', '2020-06-16 20:33:56', 1, '2020-06-16 20:33:56', 1, 1),
(126, 39, 2, '7AM to 1PM', '2020-06-16 20:33:57', 1, '2020-06-16 20:33:57', 1, 1),
(127, 39, 3, '10 cars', '2020-06-16 20:33:57', 1, '2020-06-16 20:33:57', 1, 1),
(128, 39, 4, 'Chargeable', '2020-06-16 20:33:57', 1, '2020-06-16 20:33:57', 1, 1),
(129, 38, 3, 'Space for 20 Cars', '2020-06-16 21:45:27', 1, '2020-06-16 21:45:27', 1, 1),
(130, 38, 4, 'Chargable', '2020-06-16 21:45:27', 1, '2020-06-16 21:45:27', 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `mcs_hotel_category`
--

CREATE TABLE `mcs_hotel_category` (
  `id` bigint(20) NOT NULL,
  `hotel_id` int(11) NOT NULL,
  `cat_id` int(11) NOT NULL,
  `adult_capacity` int(11) NOT NULL,
  `child_capacity` int(11) NOT NULL,
  `price` float(20,2) NOT NULL,
  `create_date` datetime NOT NULL,
  `create_by` int(11) NOT NULL,
  `update_date` datetime NOT NULL,
  `update_by` int(11) NOT NULL,
  `client_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `mcs_hotel_category`
--

INSERT INTO `mcs_hotel_category` (`id`, `hotel_id`, `cat_id`, `adult_capacity`, `child_capacity`, `price`, `create_date`, `create_by`, `update_date`, `update_by`, `client_id`) VALUES
(4, 41, 24, 2, 2, 800.00, '0000-00-00 00:00:00', 1, '0000-00-00 00:00:00', 1, 1),
(5, 41, 19, 2, 2, 900.00, '0000-00-00 00:00:00', 1, '0000-00-00 00:00:00', 1, 1),
(6, 41, 20, 2, 2, 700.00, '0000-00-00 00:00:00', 1, '0000-00-00 00:00:00', 1, 1),
(7, 42, 24, 2, 2, 800.00, '0000-00-00 00:00:00', 1, '0000-00-00 00:00:00', 1, 1),
(8, 42, 19, 2, 2, 150.00, '0000-00-00 00:00:00', 1, '0000-00-00 00:00:00', 1, 1),
(9, 42, 20, 2, 2, 500.80, '0000-00-00 00:00:00', 1, '0000-00-00 00:00:00', 1, 1),
(10, 43, 24, 2, 2, 980.00, '0000-00-00 00:00:00', 1, '0000-00-00 00:00:00', 1, 1),
(11, 43, 19, 2, 2, 400.00, '0000-00-00 00:00:00', 1, '0000-00-00 00:00:00', 1, 1),
(12, 43, 20, 2, 2, 200.00, '0000-00-00 00:00:00', 1, '0000-00-00 00:00:00', 1, 1),
(73, 47, 24, 2, 2, 500.00, '2020-02-17 16:29:12', 1, '2020-02-17 16:29:12', 1, 1),
(74, 47, 20, 4, 4, 700.00, '2020-02-17 16:29:12', 1, '2020-02-17 16:29:12', 1, 1),
(75, 48, 24, 2, 2, 500.00, '2020-02-17 16:30:43', 1, '2020-02-17 16:30:43', 1, 1),
(76, 48, 20, 4, 4, 700.00, '2020-02-17 16:30:43', 1, '2020-02-17 16:30:43', 1, 1),
(89, 51, 24, 4, 2, 1200.00, '2020-03-19 11:23:51', 1, '2020-03-19 11:23:51', 1, 1),
(90, 51, 19, 2, 0, 500.00, '2020-03-19 11:23:51', 1, '2020-03-19 11:23:51', 1, 1),
(91, 51, 20, 2, 1, 2000.00, '2020-03-19 11:23:51', 1, '2020-03-19 11:23:51', 1, 1),
(96, 52, 24, 2, 2, 5000.00, '2020-03-24 13:04:51', 1, '2020-03-24 13:04:51', 1, 1),
(97, 52, 19, 2, 2, 3000.00, '2020-03-24 13:04:51', 1, '2020-03-24 13:04:51', 1, 1),
(98, 52, 20, 2, 2, 10000.00, '2020-03-24 13:04:51', 1, '2020-03-24 13:04:51', 1, 1),
(99, 52, 24, 2, 2, 15000.00, '2020-03-24 13:04:51', 1, '2020-03-24 13:04:51', 1, 1),
(103, 53, 19, 0, 0, 0.00, '2020-04-17 12:38:10', 1, '2020-04-17 12:38:10', 1, 1),
(104, 53, 20, 0, 0, 0.00, '2020-04-17 12:38:10', 1, '2020-04-17 12:38:10', 1, 1),
(105, 53, 24, 0, 0, 0.00, '2020-04-17 12:38:11', 1, '2020-04-17 12:38:11', 1, 1),
(109, 54, 19, 2, 2, 800.00, '2020-04-17 12:47:20', 1, '2020-04-17 12:47:20', 1, 1),
(110, 54, 20, 2, 2, 1800.00, '2020-04-17 12:47:20', 1, '2020-04-17 12:47:20', 1, 1),
(111, 54, 24, 2, 2, 1200.00, '2020-04-17 12:47:21', 1, '2020-04-17 12:47:21', 1, 1),
(121, 55, 19, 2, 2, 1000.00, '2020-05-15 02:56:51', 1, '2020-05-15 02:56:51', 1, 1),
(122, 55, 20, 2, 0, 1000.00, '2020-05-15 02:56:51', 1, '2020-05-15 02:56:51', 1, 1),
(123, 56, 19, 2, 2, 12.00, '2020-05-17 02:46:55', 1, '2020-05-17 02:46:55', 1, 1),
(124, 56, 20, 2, 0, 12.00, '2020-05-17 02:46:55', 1, '2020-05-17 02:46:55', 1, 1),
(125, 57, 19, 0, 0, 0.00, '2020-05-18 23:05:39', 1, '2020-05-18 23:05:39', 1, 1),
(129, 58, 19, 2, 2, 1000.00, '2020-05-31 03:15:28', 1, '2020-05-31 03:15:28', 1, 1),
(130, 58, 25, 10, 10, 200.00, '2020-05-31 03:15:28', 1, '2020-05-31 03:15:28', 1, 1),
(141, 59, 19, 2, 2, 200.00, '2020-06-04 13:35:47', 1, '2020-06-04 13:35:47', 1, 1),
(142, 59, 20, 2, 2, 400.00, '2020-06-04 13:35:47', 1, '2020-06-04 13:35:47', 1, 1),
(143, 59, 24, 2, 2, 600.00, '2020-06-04 13:35:47', 1, '2020-06-04 13:35:47', 1, 1),
(144, 59, 25, 2, 2, 800.00, '2020-06-04 13:35:47', 1, '2020-06-04 13:35:47', 1, 1),
(145, 59, 26, 2, 2, 1000.00, '2020-06-04 13:35:47', 1, '2020-06-04 13:35:47', 1, 1),
(151, 60, 19, 2, 2, 1000.00, '2020-06-09 15:47:47', 1, '2020-06-09 15:47:47', 1, 1),
(152, 60, 20, 2, 2, 1500.00, '2020-06-09 15:47:47', 1, '2020-06-09 15:47:47', 1, 1),
(153, 60, 24, 2, 2, 5000.00, '2020-06-09 15:47:47', 1, '2020-06-09 15:47:47', 1, 1),
(154, 60, 25, 2, 2, 3000.00, '2020-06-09 15:47:47', 1, '2020-06-09 15:47:47', 1, 1),
(155, 60, 26, 2, 2, 3500.00, '2020-06-09 15:47:47', 1, '2020-06-09 15:47:47', 1, 1),
(156, 65, 19, 2, 2, 1000.00, '2020-06-09 17:13:56', 1, '2020-06-09 17:13:56', 1, 1),
(157, 65, 20, 2, 2, 1500.00, '2020-06-09 17:13:57', 1, '2020-06-09 17:13:57', 1, 1),
(158, 65, 24, 2, 2, 5000.00, '2020-06-09 17:13:57', 1, '2020-06-09 17:13:57', 1, 1),
(159, 65, 25, 2, 2, 3000.00, '2020-06-09 17:13:57', 1, '2020-06-09 17:13:57', 1, 1),
(160, 65, 26, 2, 2, 3500.00, '2020-06-09 17:13:57', 1, '2020-06-09 17:13:57', 1, 1),
(161, 39, 19, 2, 2, 7200.00, '2020-06-16 20:33:56', 1, '2020-06-16 20:33:56', 1, 1),
(162, 39, 20, 2, 2, 12000.00, '2020-06-16 20:33:56', 1, '2020-06-16 20:33:56', 1, 1),
(163, 39, 24, 2, 2, 1200.00, '2020-06-16 20:33:56', 1, '2020-06-16 20:33:56', 1, 1),
(164, 38, 19, 2, 2, 1400.00, '2020-06-16 21:45:27', 1, '2020-06-16 21:45:27', 1, 1),
(165, 38, 20, 2, 2, 1300.00, '2020-06-16 21:45:27', 1, '2020-06-16 21:45:27', 1, 1),
(166, 38, 24, 2, 2, 1200.00, '2020-06-16 21:45:27', 1, '2020-06-16 21:45:27', 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `mcs_hotel_image`
--

CREATE TABLE `mcs_hotel_image` (
  `id` int(11) NOT NULL,
  `hotel_id` int(11) NOT NULL,
  `image` varchar(100) NOT NULL,
  `show_img` enum('No','Yes') NOT NULL,
  `create_date` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `mcs_hotel_image`
--

INSERT INTO `mcs_hotel_image` (`id`, `hotel_id`, `image`, `show_img`, `create_date`) VALUES
(97, 40, '9185720200203170641.jpeg', 'No', '2020-02-03 17:06:42'),
(98, 40, '6893620200203170642.jpeg', 'No', '2020-02-03 17:06:42'),
(99, 38, '7065120200206140309.jpeg', 'No', '2020-02-06 14:03:09'),
(100, 38, '272220200206140309.jpeg', 'No', '2020-02-06 14:03:09'),
(101, 38, '9064020200206140309.jpeg', 'No', '2020-02-06 14:03:09'),
(103, 39, '9903520200206140434.jpeg', 'No', '2020-02-06 14:04:34'),
(104, 39, '7630920200206140434.jpeg', 'Yes', '2020-02-06 14:04:34'),
(105, 41, '6321720200207132045.jpeg', 'No', '2020-02-07 13:20:46'),
(106, 42, '9301420200207132507.jpeg', 'No', '2020-02-07 13:25:07'),
(107, 43, '4865720200207132612.jpeg', 'No', '2020-02-07 13:26:12'),
(108, 43, '2881120200207132612.jpeg', 'No', '2020-02-07 13:26:12'),
(109, 43, '8908020200207132612.jpeg', 'No', '2020-02-07 13:26:12'),
(110, 44, '9031920200207132812.jpeg', 'No', '2020-02-07 13:28:12'),
(111, 44, '8878420200207132812.jpeg', 'No', '2020-02-07 13:28:12'),
(112, 45, '6990320200207133029.jpeg', 'No', '2020-02-07 13:30:29'),
(113, 45, '9153720200207133029.jpeg', 'No', '2020-02-07 13:30:29'),
(114, 45, '3557120200207133029.jpeg', 'No', '2020-02-07 13:30:29'),
(115, 45, '244420200207133029.jpeg', 'No', '2020-02-07 13:30:29'),
(116, 46, '6766920200217162802.jpeg', 'No', '2020-02-17 16:28:02'),
(117, 47, '6275920200217162912.jpeg', 'No', '2020-02-17 16:29:12'),
(118, 48, '3087120200217163043.jpeg', 'No', '2020-02-17 16:30:43'),
(119, 52, '9766520200324130302.jpeg', 'No', '2020-03-24 13:03:02'),
(120, 52, '6601520200324130302.jpeg', 'No', '2020-03-24 13:03:02'),
(121, 52, '3337720200324130302.jpeg', 'No', '2020-03-24 13:03:02'),
(122, 52, '4921220200324130302.jpeg', 'No', '2020-03-24 13:03:02'),
(123, 53, '3201220200417123524.jpeg', 'No', '2020-04-17 12:35:24'),
(124, 53, '6145920200417123524.jpeg', 'No', '2020-04-17 12:35:25'),
(125, 53, '5705520200417123525.jpeg', 'No', '2020-04-17 12:35:25'),
(126, 53, '4424120200417123525.jpeg', 'No', '2020-04-17 12:35:25'),
(127, 54, '8072520200417124158.jpeg', 'No', '2020-04-17 12:41:58'),
(128, 59, '5313720200604133049.jpeg', 'No', '2020-06-04 13:30:50'),
(129, 60, '6820320200609150555.jpeg', 'No', '2020-06-09 15:05:55'),
(130, 60, '6406820200609150555.jpeg', 'No', '2020-06-09 15:05:55'),
(131, 60, '4302620200609150555.jpeg', 'No', '2020-06-09 15:05:55'),
(135, 62, '5824220200609162334.jpeg', 'No', '2020-06-09 16:23:34'),
(136, 62, '7832620200609162334.jpeg', 'No', '2020-06-09 16:23:34'),
(137, 62, '9712820200609162334.jpeg', 'No', '2020-06-09 16:23:34'),
(138, 63, '1291520200609162531.jpeg', 'No', '2020-06-09 16:25:31'),
(139, 63, '3291320200609162531.jpeg', 'No', '2020-06-09 16:25:31'),
(140, 63, '3615120200609162531.jpeg', 'Yes', '2020-06-09 16:25:32'),
(141, 65, '8189020200609165353.jpeg', 'No', '2020-06-09 16:53:53'),
(142, 65, '6065320200609165353.jpeg', 'No', '2020-06-09 16:53:53'),
(144, 65, '8039820200609171223.jpeg', 'Yes', '2020-06-09 17:12:23');

-- --------------------------------------------------------

--
-- Table structure for table `mcs_hotel_master`
--

CREATE TABLE `mcs_hotel_master` (
  `id` int(20) NOT NULL,
  `hotel_name` varchar(100) NOT NULL,
  `addrs` varchar(200) NOT NULL,
  `street` varchar(200) NOT NULL,
  `city` varchar(50) NOT NULL,
  `state` varchar(50) NOT NULL,
  `country` varchar(100) NOT NULL,
  `pin_code` varchar(6) NOT NULL,
  `latitude` varchar(200) NOT NULL,
  `longitude` varchar(200) NOT NULL,
  `contact` int(10) NOT NULL,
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
  `booking_before_day` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 ROW_FORMAT=COMPACT;

--
-- Dumping data for table `mcs_hotel_master`
--

INSERT INTO `mcs_hotel_master` (`id`, `hotel_name`, `addrs`, `street`, `city`, `state`, `country`, `pin_code`, `latitude`, `longitude`, `contact`, `long_description`, `description`, `checkin_time`, `checkout_time`, `create_date`, `create_by`, `update_date`, `update_by`, `client_id`, `status`, `booking_before_day`) VALUES
(38, 'Moon Light', 'puri', '33/2/A VIP Road', '429', '26', 'India', '746512', '345345.6575676', '456345345.567876g', 1234567890, 'ghdghdhdg', 'ghdh', '10:00:00', '09:00:00', '2020-02-03 16:55:18', 1, '2020-06-16 21:45:27', 1, 1, 'Active', 10),
(39, 'Night Vila', 'kolkata', 'EB Block Salt lake sec-5', '641', '36', 'India', '700071', '9790799.34545645', '345435.345456456', 1234567890, 'On the Insert tab, the galleries include items that are designed to coordinate with the overall look of your document. You can use these galleries to insert tables, headers, footers, lists, cover pages, and other document building blocks. When you create pictures, charts, or diagrams, they also coordinate with your current document look.', 'On the Insert tab, the galleries include items that are designed to coordinate with the overall look of your document. You can use these galleries to insert tables, headers, footers, lists, cover pages, and other document building blocks. When you create pictures, charts, or diagrams, they also coordinate with your current document look.', '10:00:00', '09:00:00', '2020-02-03 17:05:46', 1, '2020-06-16 20:33:56', 1, 1, 'Active', 30),
(40, 'test', 'dfgdsgg', 'dsg4564', '4', '2', 'India', '123456', 'ert456456', '4565675675676', 1234567890, '', '', '10:00:00', '09:00:00', '2020-02-03 17:06:41', 1, '2020-02-04 14:14:25', 23, 2, 'Active', 0),
(41, 'Hotel 1', 'Maniktala , post garden', 'Garder Vila', '641', '36', 'india', '700001', '0.4546541161651', '0.4154554', 2147483647, '', '', '10:00:00', '09:00:00', '2020-02-07 13:20:45', 1, '2020-02-07 13:20:45', 1, 1, 'Active', 0),
(42, 'Hotel 2', 'Naihati', 'Baharia', '644', '36', 'India', '897845', '.0521654165', '.0465465', 1223455678, '', '', '10:00:00', '09:00:00', '2020-02-07 13:25:07', 1, '2020-02-07 13:25:07', 1, 1, 'Active', 0),
(43, 'Anita Apartment', 'Belgharia', 'R.R.Road', '641', '36', 'India', '789564', '12.04552125415', '1321.148546546874', 2147483647, '', '', '10:00:00', '09:00:00', '2020-02-07 13:26:12', 1, '2020-02-07 13:26:12', 1, 1, 'Comming_Soon', 0),
(44, 'Mangaldip Plaza', 'Konaveli', 'Konaveli road ', '308', '20', 'India', '866660', '465.41668', '4141.54545454', 2147483647, '', '', '10:00:00', '09:00:00', '2020-02-07 13:28:12', 1, '2020-02-07 13:28:12', 1, 1, 'Active', 0),
(45, 'Rodenhorse Building', 'Chirupella ', 'Ashmira road', '498', '31', 'India', '566662', '416541.436546464684864', '651.165464654', 2147483647, '', '', '10:00:00', '09:00:00', '2020-02-07 13:30:29', 1, '2020-02-07 13:30:29', 1, 1, 'Active', 0),
(48, 'test hotel', 'Belgharia', '', '548', '35', 'India', '700056', '345345.6575676', '456345345.567876g', 1234567891, '', NULL, '10:00:00', '09:00:00', '2020-02-17 16:30:43', 1, '2020-02-17 16:30:43', 1, 1, 'Active', 0),
(50, 'Test Hotel', 'puri', '', '5', '2', 'India', '746512', '', '', 1234567890, '', NULL, '00:00:00', '00:00:00', '2020-03-03 14:07:40', 1, '2020-03-20 18:40:57', 1, 1, 'Active', 0),
(51, 'BOLAKA', 'new digha', '', '647', '36', 'India', '700001', '', '', 2147483647, '', NULL, '00:00:00', '00:00:00', '2020-03-12 12:49:07', 1, '2020-03-19 11:23:51', 1, 1, 'Active', 0),
(52, 'Test new', 'Abc', '', '641', '36', 'India', '700710', '65757567.ghjjghjghj', '65787987l.thfhdfhgf', 2147483647, '', NULL, '00:00:00', '00:00:00', '2020-03-24 13:03:02', 1, '2020-03-24 13:04:51', 1, 1, 'Active', 0),
(53, 'a', 'Abc', '', '641', '36', 'India', '700710', '65757567.ghjjghjghj', '65787987l.thfhdfhgf', 2147483647, '', NULL, '00:00:00', '00:00:00', '2020-04-17 12:35:24', 1, '2020-04-17 12:38:10', 1, 1, 'Active', 60),
(54, 'b', 'Abc', '', '641', '36', 'India', '700710', '65757567.ghjjghjghj', '65787987l.thfhdfhgf', 2147483647, '', '<p>fgdggsg</p>', '00:00:00', '00:00:00', '2020-04-17 12:41:58', 1, '2020-04-17 12:47:20', 1, 1, 'Active', 60),
(55, 'MAYUR VILLA', 'KKKKKK', '', '632', '36', 'India', '214748', '', '', 2147483647, '', '<p>MULTI STORED HOTEL</p>', '00:00:00', '00:00:00', '2020-05-15 02:38:34', 1, '2020-05-15 02:56:51', 1, 1, 'Active', 111111),
(56, 'ZZZ', 'XXX', '', '382', '23', 'India', '11111', '', '', 11112222, '<p>BBB</p>', '<p>AAA</p>', '00:00:00', '00:00:00', '2020-05-17 02:46:55', 1, '2020-05-17 02:46:55', 1, 1, 'Active', 30),
(57, 'PROMOD VILLA', 'BELGHORIA', '', '645', '36', 'India', '0', '', '', 12, '', '<p xss=removed>111111111111111111111111111111111111111111111111111111111111111111</p>', '00:00:00', '00:00:00', '2020-05-18 23:05:39', 1, '2020-05-18 23:05:39', 1, 1, 'Active', 10),
(58, 'HOTEL MAYURBIHAR', 'DIGHA', '', '654', '36', 'India', '214748', '', '', 5656, '', '<p>DELUXE HOTEL</p>', '00:00:00', '00:00:00', '2020-05-31 03:15:28', 1, '2020-05-31 03:15:28', 1, 1, 'Active', 60),
(59, 'Test newfdgfhdgf', 'Abc', '', '641', '36', 'India', '123456', '65757567.ghjjghjghj', '65787987l.thfhdfhgf', 2147483647, '<p>dfghdgfhdfhgdf</p>', '<p>ghfdhdgh</p>', '00:00:00', '00:00:00', '2020-06-04 13:30:49', 1, '2020-06-04 13:35:46', 1, 1, 'Active', 10),
(60, 'test test test', 'shyamnagar', '', '641', '36', 'India', '743144', '65757567.ghjjghjghj', '65787987l.thfhdfhgf', 2147483647, '<p>sdfgsdgfdsfgds</p>', '<p>dsgdsfgsdgf</p>', '10:30:00', '09:30:00', '2020-06-09 15:05:55', 1, '2020-06-09 15:47:47', 1, 1, 'Active', 10),
(62, 'Test new2', 'shyamnagar', '', '641', '36', 'India', '743144', '65757567.ghjjghjghj', '65787987l.thfhdfhgf', 2147483647, '<p>dsfgsdgdsfg</p>', '<p>fgdgfsdgf</p>', '10:00:00', '09:00:00', '2020-06-09 16:23:34', 1, '2020-06-09 16:23:34', 1, 1, 'Active', 10),
(63, 'kk', 'shyamnagar', '', '641', '36', 'India', '743144', '65757567.ghjjghjghj', '65787987l.thfhdfhgf', 2147483647, '<p>ghjkghkgh</p>', '<p>ghjgkjghjk</p>', '10:00:00', '09:00:00', '2020-06-09 16:25:31', 1, '2020-06-09 16:25:31', 1, 1, 'Active', 10),
(65, 'Test New 5', 'Shyamnagar', '', '641', '36', 'India', '743144', '65757567.ghjjghjghj', '65787987l.thfhdfhgf', 2147483647, '<p>dfasdfasdfasd</p>', '<p>asdfadsfasdfa</p>', '10:00:00', '09:00:00', '2020-06-09 16:53:53', 1, '2020-06-09 17:13:56', 1, 1, 'Active', 10),
(66, 'XXXXX', 'FDZFDF', '', '98', '6', 'India', '0', '', '', 11, '<p>FSDFSF</p>', '<p>LKDLKSFKK</p>', '00:00:00', '00:00:00', '2020-06-11 22:57:11', 1, '2020-06-11 22:57:11', 1, 1, 'Active', 10),
(67, 'YYY', 'GVDFGVFDGV', '', '132', '12', 'India', '0', '', '', 0, '<p>FDFFDGFDFG</p>', '<p>KJDKSJDSDK</p>', '00:00:00', '00:00:00', '2020-06-11 23:04:43', 1, '2020-06-11 23:04:43', 1, 1, 'Active', 10);

-- --------------------------------------------------------

--
-- Table structure for table `mcs_login_attempts`
--

CREATE TABLE `mcs_login_attempts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `ip_address` varbinary(16) NOT NULL,
  `login` varchar(100) NOT NULL,
  `time` int(11) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `mcs_menu`
--

CREATE TABLE `mcs_menu` (
  `id` bigint(20) NOT NULL,
  `li_class_name` varchar(200) NOT NULL,
  `menu_name` varchar(200) NOT NULL,
  `icon_class` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `mcs_menu`
--

INSERT INTO `mcs_menu` (`id`, `li_class_name`, `menu_name`, `icon_class`) VALUES
(4, 'mm_auth mm_customers mm_suppliers mm_billers', 'Users', 'fa fa-users'),
(5, 'mm_facility_controller', 'Facility', 'fa fa-bath'),
(6, 'mm_category_controller', 'Room Types', 'fa fa-home'),
(7, 'mm_hotel_controller', 'Hotel', 'fa fa-building'),
(8, 'mm_offer_condition_controller', 'Price Rules', 'fa fa-inr'),
(9, 'mm_coupon', 'Coupon', 'fas fa-tags'),
(10, 'mm_booking_controller', 'Booking', 'fa fa-bookmark'),
(11, 'mm_amenities', 'Amenities', 'fa fa-universal-access'),
(12, 'mm_userquery_controller', 'User Query', 'fa fa-address-book'),
(13, 'mm_expenses', 'Expenses', 'fa fa-cart-arrow-down');

-- --------------------------------------------------------

--
-- Table structure for table `mcs_migrations`
--

CREATE TABLE `mcs_migrations` (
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

CREATE TABLE `mcs_notifications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `comment` text NOT NULL,
  `date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `from_date` datetime DEFAULT NULL,
  `till_date` datetime DEFAULT NULL,
  `scope` tinyint(1) NOT NULL DEFAULT '3'
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `mcs_other_charges`
--

CREATE TABLE `mcs_other_charges` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `type` enum('flat','percent') NOT NULL,
  `value` float NOT NULL,
  `create_by` int(11) NOT NULL,
  `create_date` datetime NOT NULL,
  `update_by` int(11) NOT NULL,
  `update_date` datetime NOT NULL,
  `client_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 ROW_FORMAT=COMPACT;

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

CREATE TABLE `mcs_permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(11) NOT NULL,
  `menu_id` bigint(20) NOT NULL,
  `submenu_id` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `mcs_permissions`
--

INSERT INTO `mcs_permissions` (`id`, `user_id`, `menu_id`, `submenu_id`) VALUES
(9, 49, 5, 0),
(10, 49, 5, 33),
(11, 49, 5, 34),
(12, 49, 5, 40),
(13, 49, 5, 39),
(14, 52, 4, 0),
(15, 52, 5, 0),
(16, 52, 5, 33),
(17, 52, 5, 34),
(18, 52, 5, 40),
(19, 52, 5, 39),
(20, 52, 6, 0),
(21, 52, 7, 0);

-- --------------------------------------------------------

--
-- Table structure for table `mcs_room`
--

CREATE TABLE `mcs_room` (
  `id` int(11) NOT NULL,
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
  `update_date` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `mcs_room`
--

INSERT INTO `mcs_room` (`id`, `hotel_id`, `room_no`, `floor_no`, `bed_capacity`, `client_id`, `status`, `bed_type`, `create_by`, `create_date`, `update_by`, `update_date`) VALUES
(41, 39, '10', '1', 0, 1, 'Available', 0, 1, '2020-03-26 17:36:41', 1, '2020-03-26 17:36:41'),
(42, 39, '11', '1', 0, 1, 'Available', 0, 1, '2020-03-26 17:36:59', 1, '2020-03-26 17:36:59'),
(43, 39, '12', '1', 0, 1, 'Available', 0, 1, '2020-03-26 17:48:27', 1, '2020-03-26 17:48:27'),
(44, 39, '13', '1', 0, 1, 'Available', 0, 1, '2020-03-26 18:33:09', 1, '2020-03-26 18:33:09'),
(45, 39, '14', '1', 0, 1, 'Available', 0, 1, '2020-03-26 19:11:35', 1, '2020-03-26 19:11:35'),
(46, 38, '11', '1', 0, 1, 'Available', 0, 1, '2020-04-03 11:23:37', 1, '2020-04-03 11:23:37'),
(47, 56, 'AAA', '0', 0, 1, 'Available', 0, 1, '2020-05-17 02:55:38', 1, '2020-05-17 02:55:38'),
(48, 39, 'ABC', '0', 0, 1, 'Available', 0, 1, '2020-05-19 03:48:26', 1, '2020-05-19 03:48:26'),
(49, 58, '123', '0', 0, 1, 'Available', 0, 1, '2020-05-31 03:32:11', 1, '2020-05-31 03:32:11'),
(50, 58, '30', '3', 0, 1, 'Available', 0, 1, '2020-05-31 03:37:35', 1, '2020-05-31 03:37:35'),
(51, 58, '30', '3', 0, 1, 'Available', 0, 1, '2020-05-31 03:39:34', 1, '2020-05-31 03:39:34'),
(67, 39, '1234', '1', 0, 1, 'Available', 0, 1, '2020-06-02 15:43:28', 1, '2020-06-02 15:43:28'),
(69, 38, '501', '1', 0, 1, 'Available', 0, 1, '2020-06-04 14:13:12', 1, '2020-06-04 14:13:12'),
(70, 60, '11', '1', 0, 1, 'Available', 0, 1, '2020-06-09 15:39:43', 1, '2020-06-09 15:39:43'),
(71, 65, '1', '1', 0, 1, 'Available', 0, 1, '2020-06-09 17:16:56', 1, '2020-06-09 17:16:56'),
(72, 39, '500', '5', 0, 1, 'Available', 0, 1, '2020-06-24 13:00:06', 1, '2020-06-24 13:00:06');

-- --------------------------------------------------------

--
-- Table structure for table `mcs_room_type`
--

CREATE TABLE `mcs_room_type` (
  `id` int(11) NOT NULL,
  `hotel_id` bigint(20) NOT NULL,
  `room_id` int(11) NOT NULL,
  `room_type` int(11) NOT NULL COMMENT 'category_id',
  `price` float(20,2) NOT NULL,
  `parity` int(11) DEFAULT NULL,
  `create_by` int(11) NOT NULL,
  `create_date` datetime NOT NULL,
  `client_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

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
(68, 38, 46, 20, 0.00, 1, 1, '2020-04-03 11:23:37', 1),
(69, 56, 47, 19, 0.00, 1, 1, '2020-05-17 02:55:38', 1),
(70, 56, 47, 20, 0.00, 2, 1, '2020-05-17 02:55:38', 1),
(73, 39, 48, 19, 0.00, 1, 1, '2020-05-19 03:48:26', 1),
(74, 58, 49, 19, 0.00, 1, 1, '2020-05-31 03:32:11', 1),
(75, 58, 49, 25, 0.00, 2, 1, '2020-05-31 03:32:11', 1),
(76, 58, 50, 19, 0.00, 1, 1, '2020-05-31 03:37:35', 1),
(77, 58, 50, 25, 0.00, 2, 1, '2020-05-31 03:37:35', 1),
(78, 58, 51, 19, 0.00, 1, 1, '2020-05-31 03:39:34', 1),
(79, 58, 51, 25, 0.00, 2, 1, '2020-05-31 03:39:34', 1),
(80, 39, 67, 19, 0.00, 1, 1, '2020-06-02 15:43:28', 1),
(81, 39, 67, 20, 0.00, 2, 1, '2020-06-02 15:43:28', 1),
(82, 39, 67, 24, 0.00, 3, 1, '2020-06-02 15:43:28', 1),
(83, 38, 69, 19, 0.00, 1, 1, '2020-06-04 14:13:12', 1),
(84, 38, 69, 20, 0.00, 2, 1, '2020-06-04 14:13:12', 1),
(85, 38, 69, 24, 0.00, 3, 1, '2020-06-04 14:13:12', 1),
(86, 60, 70, 19, 0.00, 1, 1, '2020-06-09 15:39:43', 1),
(87, 60, 70, 20, 0.00, 2, 1, '2020-06-09 15:39:43', 1),
(88, 60, 70, 24, 0.00, 3, 1, '2020-06-09 15:39:43', 1),
(89, 60, 70, 25, 0.00, 4, 1, '2020-06-09 15:39:43', 1),
(90, 60, 70, 26, 0.00, 5, 1, '2020-06-09 15:39:43', 1),
(91, 65, 71, 19, 0.00, 1, 1, '2020-06-09 17:16:57', 1),
(92, 65, 71, 20, 0.00, 2, 1, '2020-06-09 17:16:57', 1),
(93, 65, 71, 24, 0.00, 3, 1, '2020-06-09 17:16:57', 1),
(94, 65, 71, 25, 0.00, 4, 1, '2020-06-09 17:16:57', 1),
(95, 65, 71, 26, 0.00, 5, 1, '2020-06-09 17:16:57', 1),
(96, 39, 72, 19, 0.00, 1, 1, '2020-06-24 13:00:06', 1),
(97, 39, 72, 20, 0.00, 2, 1, '2020-06-24 13:00:06', 1),
(98, 39, 72, 24, 0.00, 3, 1, '2020-06-24 13:00:06', 1);

-- --------------------------------------------------------

--
-- Table structure for table `mcs_sessions`
--

CREATE TABLE `mcs_sessions` (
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

CREATE TABLE `mcs_settings` (
  `setting_id` bigint(20) UNSIGNED NOT NULL,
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
  `disable_editing` smallint(6) DEFAULT '90'
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `mcs_settings`
--

INSERT INTO `mcs_settings` (`setting_id`, `logo`, `logo2`, `site_name`, `language`, `rows_per_page`, `version`, `dateformat`, `theme`, `restrict_user`, `restrict_calendar`, `timezone`, `iwidth`, `iheight`, `twidth`, `theight`, `watermark`, `reg_ver`, `allow_reg`, `reg_notification`, `auto_reg`, `protocol`, `mailpath`, `smtp_host`, `smtp_user`, `smtp_pass`, `smtp_port`, `smtp_crypto`, `corn`, `default_email`, `mmode`, `bc_fix`, `captcha`, `reference_format`, `attributes`, `decimals`, `qty_decimals`, `decimals_sep`, `thousands_sep`, `rtl`, `update`, `sac`, `display_symbol`, `symbol`, `barcode_separator`, `barcode_img`, `disable_editing`) VALUES
(1, 'mPOS-logo.png', 'mPOS-logo1.png', 'HolidayHome', 'english', 10, '3.0.2.17', 5, 'default', 1, 0, 'Asia/Kolkata', 3000, 3000, 60, 60, 0, 0, 0, 0, NULL, 'smtp', '/usr/sbin/sendmail', 'mail.mahiruho.com', 'test@mahiruho.com', 'RQBQpPDbsNTaaS8', '465', 'ssl', NULL, 'sales@mahiruho.com', 0, 5, 0, 3, 1, 2, 2, '.', ',', 0, 1, 0, 1, '₹', '_', 1, 0);

-- --------------------------------------------------------

--
-- Table structure for table `mcs_state`
--

CREATE TABLE `mcs_state` (
  `StCode` int(11) NOT NULL,
  `StateName` varchar(150) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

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

CREATE TABLE `mcs_submenu` (
  `submenu_id` bigint(20) NOT NULL,
  `menu_id` bigint(20) NOT NULL,
  `li_id` varchar(100) NOT NULL,
  `href` varchar(100) NOT NULL,
  `i_class` varchar(100) NOT NULL,
  `submenu_name` varchar(100) NOT NULL,
  `status` enum('Action','Not_Action') NOT NULL,
  `page_type` enum('Page','Model') NOT NULL,
  `menu_order` int(11) NOT NULL,
  `active` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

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
(63, 9, '', 'admin/coupon/view', '', 'View Coupon', 'Action', 'Page', 5, 1),
(64, 11, 'amenities_add', 'admin/amenities/add', 'fa fa-plus-circle', 'Add_Amenity', 'Not_Action', 'Model', 1, 1),
(65, 11, 'amenities_index', 'admin/amenities', 'fa fa-list', 'List Amenities', 'Not_Action', 'Page', 2, 1),
(66, 12, 'userquery_controller_index', 'admin/query', 'fa fa-list', 'List Query', 'Not_Action', 'Page', 1, 1),
(67, 13, 'expenses_index', 'admin/expenses', 'fa fa-list', 'List_Expenses', 'Not_Action', 'Page', 1, 1),
(68, 13, 'expenses_add_expense', 'admin/expenses/add_expense', 'fa fa-plus-circle', 'Add_Expense', 'Not_Action', 'Model', 2, 1);

-- --------------------------------------------------------

--
-- Table structure for table `mcs_usercoupon`
--

CREATE TABLE `mcs_usercoupon` (
  `id` int(11) NOT NULL,
  `coupon_id` varchar(100) NOT NULL,
  `user_id` int(11) NOT NULL,
  `client_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `mcs_usercoupon`
--

INSERT INTO `mcs_usercoupon` (`id`, `coupon_id`, `user_id`, `client_id`) VALUES
(6, '23', 1, 1),
(7, '23', 39, 1),
(8, '23', 41, 1),
(9, '23', 48, 1),
(10, '27', 1, 1),
(11, '27', 23, 1),
(12, '27', 39, 1);

-- --------------------------------------------------------

--
-- Table structure for table `mcs_users`
--

CREATE TABLE `mcs_users` (
  `id` int(11) UNSIGNED NOT NULL,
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
  `pincode` varchar(6) NOT NULL,
  `user_type` set('Internal','External','Agency') NOT NULL,
  `client_id` int(11) NOT NULL,
  `no_of_discount` int(11) NOT NULL,
  `use_of_discount` int(11) NOT NULL,
  `d_o_b` date NOT NULL,
  `create_right` tinyint(4) NOT NULL,
  `edit_right` tinyint(4) NOT NULL,
  `view_right` tinyint(4) NOT NULL,
  `hotel_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `mcs_users`
--

INSERT INTO `mcs_users` (`id`, `last_ip_address`, `ip_address`, `username`, `password`, `salt`, `email`, `activation_code`, `forgotten_password_code`, `forgotten_password_time`, `remember_code`, `created_on`, `last_login`, `active`, `first_name`, `last_name`, `company`, `phone`, `avatar`, `gender`, `group_id`, `company_id`, `address`, `department_id`, `city`, `state`, `pincode`, `user_type`, `client_id`, `no_of_discount`, `use_of_discount`, `d_o_b`, `create_right`, `edit_right`, `view_right`, `hotel_id`) VALUES
(1, 0x3a3a31, 0x0000, 'owner', '7e65b78a579ae59cfba8d83226ac5cb58c0561f3', NULL, 'sales@mahiruho.com', NULL, NULL, NULL, '2d7910889a8c28e7d7abdbd2afb7d09ff20b45f4', 1351661704, 1596193690, 1, 'MCS', 'Admin', 'MCS', '012345678', NULL, 'male', 1, NULL, '<p>Kolkata</p>', 0, 'Kolkata', 'West Bengal', '700056', '', 1, 0, 0, '1990-04-05', 0, 0, 0, 0),
(23, 0x3a3a31, 0x3a3a31, 'rahul', '1bf6dd7a381d43738362a53b4b3ade2b9a355b30', NULL, 'rahul@gmail.com', NULL, NULL, NULL, NULL, 1580382541, 1582521514, 1, 'Rahul', 'Das', NULL, '1234567890', NULL, 'male', 1, NULL, '<p>Kolkata</p>', 1, '', '', '0', '', 2, 0, 0, '0000-00-00', 0, 0, 0, 0),
(37, NULL, '', 'joy', '7e65b78a579ae59cfba8d83226ac5cb58c0561f3', NULL, 'joy@gmail.com', NULL, NULL, NULL, NULL, 1580382541, 1582521514, 1, 'Joy', 'singh', NULL, '1234567891', '2e7f24d9eba2c848881c9441ee6a7bc6.jpg', 'male', 5, NULL, '102/a chandra road', 0, 'kolkata', 'West Bengal', '700101', 'Internal', 1, 0, 0, '1992-05-05', 0, 0, 0, 0),
(39, 0x3a3a31, 0x3a3a31, 'biplab4846', '9d5c4dcba21e0dfaae04ab85e60e11fe71520939', NULL, 'biplab.das@mahiruho.com', NULL, NULL, NULL, NULL, 1582717527, 1583934033, 1, 'Biplab', 'Das', NULL, '9062849489', NULL, 'male', 5, NULL, 'VERNER LANE', 0, 'Kolkata', 'West Bengal', '700056', '', 1, 0, 0, '0000-00-00', 0, 0, 0, 0),
(41, NULL, 0x3a3a31, 'devuser', '2e451fbd04b44964bc66a7f63f4238b88f3492d5', NULL, 'test@mahiruho.com', NULL, NULL, NULL, NULL, 1583223847, 1583223847, 1, 'Dev', 'Test', NULL, '1980442200', NULL, 'male', 5, NULL, '1021 MOREHEAD MEDICAL DR, SUITE A', 0, 'Dhemaji', 'Assam', '800056', '', 1, 0, 0, '0000-00-00', 0, 0, 0, 0),
(45, NULL, 0x3a3a31, 'william3622', '84fecea7646de561449467f705cbd17b99210c73', NULL, 'hjyznwwdzs_1583316828@tfbnw.net', NULL, NULL, NULL, NULL, 1583318333, 1583318333, 1, 'William', 'Wongsen', NULL, '', NULL, 'male', 5, NULL, '', 0, '', '', '743155', '', 0, 0, 0, '0000-00-00', 0, 0, 0, 0),
(46, 0x3139322e3136382e312e313034, 0x3a3a31, 'open7128', '0473c7b5a980dfcef4c0d6609ec63fc95217cb75', NULL, 'open_abqjpda_user@tfbnw.net', 'e9a1c2ed402b125427893d91b0ad770b25302dbf', NULL, NULL, NULL, 1583321407, 1588174142, 0, 'Open', 'User', NULL, NULL, NULL, 'female', 5, NULL, '', 0, '', '', '0', '', 0, 0, 0, '1983-03-11', 0, 0, 0, 0),
(47, NULL, 0x3a3a31, 'gaurav8419', 'c22207dea546269b923f39804aad6a8a91c090e9', NULL, 'gauravsingh.8026@gmail.com', NULL, NULL, NULL, NULL, 1583411810, 1583411810, 1, 'Gaurav', 'Singh', NULL, '9038647079', NULL, NULL, 5, NULL, '4 no. rail gate, (Texmaco)', 0, 'Kolkata', 'West Bengal', '700056', '', 0, 0, 0, '0000-00-00', 0, 0, 0, 0),
(48, NULL, 0x3139322e3136382e302e313039, 'payel123', '09149836a3119ab0e85758dd49e34e6d5b6315b6', NULL, 'payel@gmail.com', NULL, NULL, NULL, NULL, 1584003994, 1584003994, 1, 'PAYEL', 'BHATTACHERJEE', NULL, '9830123456', NULL, 'female', 1, NULL, 'ICHAPUR', 0, 'North 24 Parganas', 'West Bengal', '700000', '', 1, 0, 0, '0000-00-00', 0, 0, 0, 0),
(49, 0x3a3a31, 0x3a3a31, 'test', 'e642201486103a9e5fb4daa930e6febce7a2b9d2', NULL, 'test@gmail.com', NULL, NULL, NULL, NULL, 1585052354, 1585053284, 1, 'test', 'test', NULL, '1234567890', NULL, 'male', 2, NULL, 'kolkata', 0, 'Kolkata', 'West Bengal', '700710', '', 1, 0, 0, '0000-00-00', 0, 0, 0, 0),
(50, NULL, 0x3a3a31, 'abc123', '6778f6fbd8e21cfac3c1ce4dc860431a4dfbb462', NULL, 'abc@gmail.com', NULL, NULL, NULL, NULL, 1585834442, 1585834442, 1, 'abc', 'xyz', NULL, '1234567890', NULL, 'male', 2, NULL, 'kolkata', 0, 'Kolkata', 'West Bengal', '700710', '', 1, 0, 0, '0000-00-00', 0, 0, 0, 0),
(51, 0x3a3a31, 0x3a3a31, 'xyz123', '7e65b78a579ae59cfba8d83226ac5cb58c0561f3', NULL, 'xyz@gmail.com', NULL, NULL, NULL, NULL, 1585834674, 1587728955, 1, 'xyz', 'xyz', NULL, '1234567890', NULL, 'male', 5, NULL, 'kolkata', 0, 'Kolkata', 'West Bengal', '700710', '', 1, 0, 0, '0000-00-00', 0, 0, 0, 39),
(52, NULL, 0x3130332e37352e3136322e313830, 'payel12345', 'be44534f3098c74bc013c343b4048e566b266a3f', NULL, 'pb@gmail.com', NULL, NULL, NULL, NULL, 1589060601, 1589060601, 1, 'PAYEL', 'BHATTACHERJEE', NULL, '9830123123', NULL, 'female', 1, NULL, 'ICHAPUR, NORTH 24 PGS, WEST BENGAL', 0, '', '', '0', '', 1, 0, 0, '0000-00-00', 0, 0, 0, 0),
(53, NULL, 0x3130332e3134342e3137332e3138, 'qqqqqq', 'c4604834a170806e8b1dc9dd7d3e2353df692c48', NULL, '', NULL, NULL, NULL, NULL, 1589649832, 1589649832, 1, 'sssss', 'ttttt', NULL, '', NULL, 'male', 1, NULL, '', 0, 'Kollam', 'Kerala', '232424', '', 1, 0, 0, '0000-00-00', 0, 0, 0, 0),
(54, NULL, 0x3130332e37352e3136322e313832, 'aqaqaq', 'a5157192645e912488d6b64d6275f99a5b0e6727', NULL, 'xyz@abc.com', NULL, NULL, NULL, NULL, 1591809412, 1591809412, 1, 'FDFDFDF', 'FCGFBGFGF', NULL, 'FBGFGFGF', NULL, 'male', 3, NULL, 'fsdfsfsf', 1, 'Champhai', 'Mizoram', '214748', '', 1, 0, 0, '0000-00-00', 0, 0, 0, 0),
(55, NULL, 0x3130332e37352e3136322e313832, 'ssssss', '695bf486fbf3cb2f54cf93eedb6a72aa801eae62', NULL, 'abc@xyz.com', NULL, NULL, NULL, NULL, 1591809543, 1591809543, 1, 'FDFDF', 'SDXSCDS', NULL, 'CSDCSDFCSD', NULL, 'male', 3, NULL, 'ddfdff', 1, 'Bhojpur', 'Bihar', '242424', '', 1, 0, 0, '0000-00-00', 0, 0, 0, 0),
(56, NULL, 0x3130332e37352e3136322e313832, 'xxxxx', '50e8c86317fa3b7707bab6f4ea9b4b6f6c7a3539', NULL, 'aaa@bbb.com', NULL, NULL, NULL, NULL, 1592230722, 1592230722, 1, 'FGDGDFG', 'FFGFGF', NULL, 'DGXGFFXG', NULL, 'female', 2, NULL, 'FDFDFVG', 0, 'North and Middle Andama', 'Andaman and Nicobar Island (UT)', '214748', '', 1, 0, 0, '0000-00-00', 0, 0, 0, 0),
(57, NULL, 0x3a3a31, 'test123', 'a081e9d3cb3efb26d9fe4139fe7653792a0780f4', NULL, 'test555@gmail.com', NULL, NULL, NULL, NULL, 1592319174, 1592319174, 1, 'Test 555', 'Test1 555', NULL, '1234567890', NULL, 'male', 3, NULL, 'kolkata', 1, 'Kolkata', 'West Bengal', '123456', '', 1, 0, 0, '0000-00-00', 0, 0, 0, 0),
(58, NULL, 0x3a3a31, 'imcoder', '10238d9a020851aef704b79d0522b9604227e91c', NULL, 'gauravsingh.8026@hotmail.com', NULL, NULL, NULL, NULL, 1592811030, 1592811030, 1, 'Gaurav', 'Singh', NULL, '9038647079', NULL, 'male', 3, NULL, '4 no. rail gate, (Texmaco)', 3, 'Kolkata', 'West Bengal', '700056', '', 1, 0, 0, '1991-08-26', 0, 0, 0, 0);

-- --------------------------------------------------------

--
-- Table structure for table `mcs_users_query`
--

CREATE TABLE `mcs_users_query` (
  `id` int(11) NOT NULL,
  `token_id` varchar(30) NOT NULL,
  `user_id` int(11) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `contact` bigint(10) NOT NULL,
  `create_date` datetime NOT NULL,
  `update_date` datetime NOT NULL,
  `update_by` int(10) NOT NULL,
  `status` enum('Open','Close') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `mcs_users_query`
--

INSERT INTO `mcs_users_query` (`id`, `token_id`, `user_id`, `first_name`, `last_name`, `email`, `contact`, `create_date`, `update_date`, `update_by`, `status`) VALUES
(44, 'OHEAWZL3O3', 51, 'Test', 'Testa', 'xyz@gmail.com', 1234567890, '2020-04-21 18:52:16', '2020-04-24 17:31:23', 0, 'Close'),
(45, 'EOALZOEAO6', 0, 'Rahul', 'Das', 'kng.rd.rahul786@gmail.com', 8981481176, '2020-04-22 17:36:19', '0000-00-00 00:00:00', 0, 'Open'),
(46, 'ZOSA3OSWWS', 51, 'Rahul', 'Das', 'xyz@gmail.com', 8981481176, '2020-04-22 17:39:41', '0000-00-00 00:00:00', 0, 'Open'),
(47, '6W3L3LOH6', 0, 'Rahul', 'Das', 'kng.rd.rahul786@gmail.com', 8981481176, '2020-04-24 17:08:06', '0000-00-00 00:00:00', 0, 'Open'),
(48, 'S3OLE6LHH', 0, 'Rahul', 'Das', 'kng.rd.rahul786@gmail.com', 8981481176, '2020-04-24 17:08:18', '2020-04-24 17:17:16', 0, 'Open'),
(49, '6HSSL6AW6O', 48, 'PAYEL', 'BHATTACHERJEE', 'payel@gmail.com', 9830123456, '2020-05-30 01:40:02', '0000-00-00 00:00:00', 0, 'Open'),
(50, 'AO3ZL6SH', 49, 'Text', 'xyz', 'test@gmail.com', 1234567890, '2020-06-01 13:02:50', '0000-00-00 00:00:00', 0, 'Open'),
(51, '6WEHAZSLW', 45, 'XYZ', 'XYZ', 'hjyznwwdzs_1583316828@tfbnw.net', 1234567890, '2020-06-01 13:07:57', '2020-06-01 14:01:10', 0, 'Close'),
(52, 'ELAHZHLHA', 45, 'XYZ', 'XYZ', 'hjyznwwdzs_1583316828@tfbnw.net', 1234567890, '2020-06-01 13:42:07', '2020-06-02 15:56:29', 0, 'Open'),
(53, 'AZHHZZHLH6', 45, 'William', 'Wongsen', 'hjyznwwdzs_1583316828@tfbnw.net', 1234567890, '2020-06-01 13:55:44', '0000-00-00 00:00:00', 0, 'Open');

-- --------------------------------------------------------

--
-- Table structure for table `mcs_users_query_msg`
--

CREATE TABLE `mcs_users_query_msg` (
  `id` int(11) NOT NULL,
  `query_id` int(11) NOT NULL,
  `token_id` varchar(30) NOT NULL,
  `query` text NOT NULL,
  `upd_file` varchar(100) NOT NULL,
  `create_date` datetime NOT NULL,
  `create_by` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `mcs_users_query_msg`
--

INSERT INTO `mcs_users_query_msg` (`id`, `query_id`, `token_id`, `query`, `upd_file`, `create_date`, `create_by`) VALUES
(10, 44, 'OHEAWZL3O3', 'This is only for test', '3143320200424170818.jpg', '2020-04-21 18:52:16', 0),
(46, 44, 'OHEAWZL3O3', '<p>Hello</p>', '', '2020-04-21 20:35:44', 1),
(47, 45, 'EOALZOEAO6', 'adsfasfasdfasdf', '', '2020-04-22 17:36:19', 0),
(48, 46, 'ZOSA3OSWWS', 'dfgdgsdgfsdgsd', '', '2020-04-22 17:39:41', 0),
(50, 44, 'OHEAWZL3O3', 'Test from user side.', '', '2020-04-22 18:40:57', 0),
(51, 47, '6W3L3LOH6', 'fgdgdfg', '1079420200424170806.xlsx', '2020-04-24 17:08:06', 0),
(52, 48, 'S3OLE6LHH', 'fgdgdfg', '3143320200424170818.jpg', '2020-04-24 17:08:18', 0),
(53, 48, 'S3OLE6LHH', '<p>dfgsdgfdsgfdsf</p>', '6299120200424171716.jpg', '2020-04-24 17:17:16', 1),
(54, 44, 'OHEAWZL3O3', 'cvdgdsfgsdgdfs', '', '2020-04-24 17:21:34', 0),
(55, 44, 'OHEAWZL3O3', 'sdsfsdfsdf', '1466620200424172257.jpg', '2020-04-24 17:22:57', 0),
(56, 49, '6HSSL6AW6O', 'TESTING MY QUERY FUNCTIONALITY.', '', '2020-05-30 01:40:02', 0),
(57, 50, 'AO3ZL6SH', 'dfgsdgfsdgfsdfg', '9077420200601130250.jpg', '2020-06-01 13:02:50', 0),
(58, 51, '6WEHAZSLW', 'test query', '3377620200601130757.jpg', '2020-06-01 13:07:57', 0),
(59, 51, '6WEHAZSLW', '<p>ghdfhdhdfhg</p>', '', '2020-06-01 13:34:25', 1),
(60, 51, '6WEHAZSLW', 'gdhdfghdghfdfgh', '', '2020-06-01 13:40:34', 0),
(61, 52, 'ELAHZHLHA', 'dssdfgdsgfdsgf', '', '2020-06-01 13:42:07', 0),
(62, 53, 'AZHHZZHLH6', 'Test Now', '', '2020-06-01 13:55:44', 0),
(63, 52, 'ELAHZHLHA', '<p>test</p>', '', '2020-06-02 15:51:02', 1),
(64, 52, 'ELAHZHLHA', 'hello', '', '2020-06-02 15:56:29', 0);

-- --------------------------------------------------------

--
-- Table structure for table `mcs_user_coupon`
--

CREATE TABLE `mcs_user_coupon` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `coupon_code` varchar(200) NOT NULL,
  `create_date` datetime NOT NULL,
  `use_date` datetime NOT NULL,
  `valid_up_to` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `mcs_user_logins`
--

CREATE TABLE `mcs_user_logins` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `company_id` int(11) DEFAULT NULL,
  `ip_address` varbinary(16) NOT NULL,
  `login` varchar(100) NOT NULL,
  `time` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `mcs_user_logins`
--

INSERT INTO `mcs_user_logins` (`id`, `user_id`, `company_id`, `ip_address`, `login`, `time`) VALUES
(1, 1, NULL, 0x3a3a31, 'owner', '2020-07-30 14:43:30'),
(2, 1, NULL, 0x3a3a31, 'owner', '2020-07-31 11:08:10');

-- --------------------------------------------------------

--
-- Table structure for table `tags`
--

CREATE TABLE `tags` (
  `id` int(10) UNSIGNED NOT NULL,
  `slug` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `meta_keyword` text COLLATE utf8_unicode_ci NOT NULL,
  `meta_description` text COLLATE utf8_unicode_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00',
  `updated_at` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `mcs_amenities`
--
ALTER TABLE `mcs_amenities`
  ADD UNIQUE KEY `id` (`id`);

--
-- Indexes for table `mcs_bed`
--
ALTER TABLE `mcs_bed`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mcs_booking`
--
ALTER TABLE `mcs_booking`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mcs_booking_extra_expances`
--
ALTER TABLE `mcs_booking_extra_expances`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mcs_booking_payment`
--
ALTER TABLE `mcs_booking_payment`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mcs_booking_room`
--
ALTER TABLE `mcs_booking_room`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mcs_booking_room_facility`
--
ALTER TABLE `mcs_booking_room_facility`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mcs_category`
--
ALTER TABLE `mcs_category`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mcs_category_facility`
--
ALTER TABLE `mcs_category_facility`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mcs_chat`
--
ALTER TABLE `mcs_chat`
  ADD UNIQUE KEY `id` (`id`);

--
-- Indexes for table `mcs_checkin_details`
--
ALTER TABLE `mcs_checkin_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mcs_city`
--
ALTER TABLE `mcs_city`
  ADD PRIMARY KEY (`DistCode`),
  ADD KEY `StCode` (`StCode`);

--
-- Indexes for table `mcs_client`
--
ALTER TABLE `mcs_client`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mcs_client_offer_condition`
--
ALTER TABLE `mcs_client_offer_condition`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mcs_client_offer_condition_room_type`
--
ALTER TABLE `mcs_client_offer_condition_room_type`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mcs_coupon`
--
ALTER TABLE `mcs_coupon`
  ADD UNIQUE KEY `couponId` (`couponId`);

--
-- Indexes for table `mcs_date_format`
--
ALTER TABLE `mcs_date_format`
  ADD UNIQUE KEY `id` (`id`);

--
-- Indexes for table `mcs_departments`
--
ALTER TABLE `mcs_departments`
  ADD UNIQUE KEY `id` (`id`);

--
-- Indexes for table `mcs_document_types`
--
ALTER TABLE `mcs_document_types`
  ADD UNIQUE KEY `id` (`id`);

--
-- Indexes for table `mcs_expenses`
--
ALTER TABLE `mcs_expenses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mcs_expense_categories`
--
ALTER TABLE `mcs_expense_categories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id` (`id`);

--
-- Indexes for table `mcs_facility`
--
ALTER TABLE `mcs_facility`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mcs_groupdepartmentcoupon`
--
ALTER TABLE `mcs_groupdepartmentcoupon`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mcs_groups`
--
ALTER TABLE `mcs_groups`
  ADD UNIQUE KEY `id` (`id`);

--
-- Indexes for table `mcs_hotel_amenities`
--
ALTER TABLE `mcs_hotel_amenities`
  ADD UNIQUE KEY `id` (`id`);

--
-- Indexes for table `mcs_hotel_category`
--
ALTER TABLE `mcs_hotel_category`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mcs_hotel_image`
--
ALTER TABLE `mcs_hotel_image`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mcs_hotel_master`
--
ALTER TABLE `mcs_hotel_master`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mcs_login_attempts`
--
ALTER TABLE `mcs_login_attempts`
  ADD UNIQUE KEY `id` (`id`);

--
-- Indexes for table `mcs_menu`
--
ALTER TABLE `mcs_menu`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mcs_notifications`
--
ALTER TABLE `mcs_notifications`
  ADD UNIQUE KEY `id` (`id`);

--
-- Indexes for table `mcs_other_charges`
--
ALTER TABLE `mcs_other_charges`
  ADD UNIQUE KEY `id` (`id`);

--
-- Indexes for table `mcs_permissions`
--
ALTER TABLE `mcs_permissions`
  ADD UNIQUE KEY `id` (`id`);

--
-- Indexes for table `mcs_room`
--
ALTER TABLE `mcs_room`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mcs_room_type`
--
ALTER TABLE `mcs_room_type`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mcs_settings`
--
ALTER TABLE `mcs_settings`
  ADD UNIQUE KEY `setting_id` (`setting_id`);

--
-- Indexes for table `mcs_state`
--
ALTER TABLE `mcs_state`
  ADD PRIMARY KEY (`StCode`);

--
-- Indexes for table `mcs_submenu`
--
ALTER TABLE `mcs_submenu`
  ADD PRIMARY KEY (`submenu_id`);

--
-- Indexes for table `mcs_usercoupon`
--
ALTER TABLE `mcs_usercoupon`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mcs_users`
--
ALTER TABLE `mcs_users`
  ADD PRIMARY KEY (`id`),
  ADD KEY `group_id` (`group_id`),
  ADD KEY `group_id_2` (`group_id`,`company_id`);

--
-- Indexes for table `mcs_users_query`
--
ALTER TABLE `mcs_users_query`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mcs_users_query_msg`
--
ALTER TABLE `mcs_users_query_msg`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mcs_user_coupon`
--
ALTER TABLE `mcs_user_coupon`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mcs_user_logins`
--
ALTER TABLE `mcs_user_logins`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tags`
--
ALTER TABLE `tags`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `mcs_amenities`
--
ALTER TABLE `mcs_amenities`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `mcs_bed`
--
ALTER TABLE `mcs_bed`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `mcs_booking`
--
ALTER TABLE `mcs_booking`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=72;

--
-- AUTO_INCREMENT for table `mcs_booking_extra_expances`
--
ALTER TABLE `mcs_booking_extra_expances`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `mcs_booking_payment`
--
ALTER TABLE `mcs_booking_payment`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=96;

--
-- AUTO_INCREMENT for table `mcs_booking_room`
--
ALTER TABLE `mcs_booking_room`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=128;

--
-- AUTO_INCREMENT for table `mcs_booking_room_facility`
--
ALTER TABLE `mcs_booking_room_facility`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `mcs_category`
--
ALTER TABLE `mcs_category`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `mcs_category_facility`
--
ALTER TABLE `mcs_category_facility`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=73;

--
-- AUTO_INCREMENT for table `mcs_chat`
--
ALTER TABLE `mcs_chat`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=72;

--
-- AUTO_INCREMENT for table `mcs_checkin_details`
--
ALTER TABLE `mcs_checkin_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=78;

--
-- AUTO_INCREMENT for table `mcs_city`
--
ALTER TABLE `mcs_city`
  MODIFY `DistCode` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=659;

--
-- AUTO_INCREMENT for table `mcs_client`
--
ALTER TABLE `mcs_client`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `mcs_client_offer_condition`
--
ALTER TABLE `mcs_client_offer_condition`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=54;

--
-- AUTO_INCREMENT for table `mcs_client_offer_condition_room_type`
--
ALTER TABLE `mcs_client_offer_condition_room_type`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=82;

--
-- AUTO_INCREMENT for table `mcs_coupon`
--
ALTER TABLE `mcs_coupon`
  MODIFY `couponId` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `mcs_date_format`
--
ALTER TABLE `mcs_date_format`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `mcs_departments`
--
ALTER TABLE `mcs_departments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `mcs_document_types`
--
ALTER TABLE `mcs_document_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `mcs_expenses`
--
ALTER TABLE `mcs_expenses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `mcs_expense_categories`
--
ALTER TABLE `mcs_expense_categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `mcs_facility`
--
ALTER TABLE `mcs_facility`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `mcs_groupdepartmentcoupon`
--
ALTER TABLE `mcs_groupdepartmentcoupon`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=135;

--
-- AUTO_INCREMENT for table `mcs_groups`
--
ALTER TABLE `mcs_groups`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `mcs_hotel_amenities`
--
ALTER TABLE `mcs_hotel_amenities`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=131;

--
-- AUTO_INCREMENT for table `mcs_hotel_category`
--
ALTER TABLE `mcs_hotel_category`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=167;

--
-- AUTO_INCREMENT for table `mcs_hotel_image`
--
ALTER TABLE `mcs_hotel_image`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=145;

--
-- AUTO_INCREMENT for table `mcs_hotel_master`
--
ALTER TABLE `mcs_hotel_master`
  MODIFY `id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=68;

--
-- AUTO_INCREMENT for table `mcs_login_attempts`
--
ALTER TABLE `mcs_login_attempts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `mcs_menu`
--
ALTER TABLE `mcs_menu`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `mcs_notifications`
--
ALTER TABLE `mcs_notifications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `mcs_other_charges`
--
ALTER TABLE `mcs_other_charges`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `mcs_permissions`
--
ALTER TABLE `mcs_permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `mcs_room`
--
ALTER TABLE `mcs_room`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=73;

--
-- AUTO_INCREMENT for table `mcs_room_type`
--
ALTER TABLE `mcs_room_type`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=99;

--
-- AUTO_INCREMENT for table `mcs_settings`
--
ALTER TABLE `mcs_settings`
  MODIFY `setting_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `mcs_state`
--
ALTER TABLE `mcs_state`
  MODIFY `StCode` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `mcs_submenu`
--
ALTER TABLE `mcs_submenu`
  MODIFY `submenu_id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=69;

--
-- AUTO_INCREMENT for table `mcs_usercoupon`
--
ALTER TABLE `mcs_usercoupon`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `mcs_users`
--
ALTER TABLE `mcs_users`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=59;

--
-- AUTO_INCREMENT for table `mcs_users_query`
--
ALTER TABLE `mcs_users_query`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=54;

--
-- AUTO_INCREMENT for table `mcs_users_query_msg`
--
ALTER TABLE `mcs_users_query_msg`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=65;

--
-- AUTO_INCREMENT for table `mcs_user_coupon`
--
ALTER TABLE `mcs_user_coupon`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `mcs_user_logins`
--
ALTER TABLE `mcs_user_logins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tags`
--
ALTER TABLE `tags`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
