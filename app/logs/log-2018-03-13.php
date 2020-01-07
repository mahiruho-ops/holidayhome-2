<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

DEBUG - 2018-03-13 11:49:50 --> SELECT *
FROM `sma_tasks`
JOIN `sma_visitors` ON `sma_visitors`.`id`=`sma_tasks`.`visitor_id`
JOIN `sma_users` ON `sma_users`.`id`=`sma_tasks`.`user_id`
JOIN `sma_task_movement` ON `sma_task_movement`.`task_id`=`sma_tasks`.`id`
WHERE `sma_tasks`.`canceled` =0
AND `sma_task_movement`.`to_user_id` = '5'
AND `sma_task_movement`.`status` in ('accepted','rejected','pending')
AND (`sma_task_movement`.`canceled` =0 or 
            (`sma_task_movement`.`canceled` = 1 and date(sma_task_movement.entry_date) = curdate()))
DEBUG - 2018-03-13 11:49:52 --> SELECT *
FROM `sma_tasks`
JOIN `sma_visitors` ON `sma_visitors`.`id`=`sma_tasks`.`visitor_id`
JOIN `sma_users` ON `sma_users`.`id`=`sma_tasks`.`user_id`
JOIN `sma_task_movement` ON `sma_task_movement`.`task_id`=`sma_tasks`.`id`
WHERE `sma_tasks`.`canceled` =0
AND `sma_task_movement`.`to_user_id` = '5'
AND `sma_task_movement`.`status` in ('accepted','rejected','pending')
AND (`sma_task_movement`.`canceled` =0 or 
            (`sma_task_movement`.`canceled` = 1 and date(sma_task_movement.entry_date) = curdate()))
DEBUG - 2018-03-13 11:49:57 --> SELECT *
FROM `sma_tasks`
JOIN `sma_visitors` ON `sma_visitors`.`id`=`sma_tasks`.`visitor_id`
JOIN `sma_users` ON `sma_users`.`id`=`sma_tasks`.`user_id`
JOIN `sma_task_movement` ON `sma_task_movement`.`task_id`=`sma_tasks`.`id`
WHERE `sma_tasks`.`canceled` =0
AND `sma_task_movement`.`to_user_id` = '1'
AND `sma_task_movement`.`status` in ('accepted','rejected','pending')
AND (`sma_task_movement`.`canceled` =0 or 
            (`sma_task_movement`.`canceled` = 1 and date(sma_task_movement.entry_date) = curdate()))
DEBUG - 2018-03-13 11:50:20 --> SELECT *
FROM `sma_tasks`
JOIN `sma_visitors` ON `sma_visitors`.`id`=`sma_tasks`.`visitor_id`
JOIN `sma_users` ON `sma_users`.`id`=`sma_tasks`.`user_id`
JOIN `sma_task_movement` ON `sma_task_movement`.`task_id`=`sma_tasks`.`id`
WHERE `sma_tasks`.`canceled` =0
AND `sma_task_movement`.`to_user_id` = '1'
AND `sma_task_movement`.`status` in ('accepted','rejected','pending')
AND (`sma_task_movement`.`canceled` =0 or 
            (`sma_task_movement`.`canceled` = 1 and date(sma_task_movement.entry_date) = curdate()))
DEBUG - 2018-03-13 11:51:43 --> SELECT *
FROM `sma_tasks`
JOIN `sma_visitors` ON `sma_visitors`.`id`=`sma_tasks`.`visitor_id`
JOIN `sma_users` ON `sma_users`.`id`=`sma_tasks`.`user_id`
JOIN `sma_task_movement` ON `sma_task_movement`.`task_id`=`sma_tasks`.`id`
WHERE `sma_tasks`.`canceled` =0
AND `sma_task_movement`.`to_user_id` = '2'
AND `sma_task_movement`.`status` in ('accepted','rejected','pending')
AND (`sma_task_movement`.`canceled` =0 or 
            (`sma_task_movement`.`canceled` = 1 and date(sma_task_movement.entry_date) = curdate()))
DEBUG - 2018-03-13 11:54:23 --> SELECT *
FROM `sma_tasks`
JOIN `sma_visitors` ON `sma_visitors`.`id`=`sma_tasks`.`visitor_id`
JOIN `sma_users` ON `sma_users`.`id`=`sma_tasks`.`user_id`
JOIN `sma_task_movement` ON `sma_task_movement`.`task_id`=`sma_tasks`.`id`
WHERE `sma_tasks`.`canceled` =0
AND `sma_task_movement`.`to_user_id` = '1'
AND `sma_task_movement`.`status` in ('accepted','rejected','pending')
AND (`sma_task_movement`.`canceled` =0 or 
            (`sma_task_movement`.`canceled` = 1 and date(sma_task_movement.entry_date) = curdate()))
DEBUG - 2018-03-13 11:54:32 --> SELECT *
FROM `sma_tasks`
JOIN `sma_visitors` ON `sma_visitors`.`id`=`sma_tasks`.`visitor_id`
JOIN `sma_users` ON `sma_users`.`id`=`sma_tasks`.`user_id`
JOIN `sma_task_movement` ON `sma_task_movement`.`task_id`=`sma_tasks`.`id`
WHERE `sma_tasks`.`canceled` =0
AND `sma_task_movement`.`to_user_id` = '1'
AND `sma_task_movement`.`status` in ('accepted','rejected','pending')
AND (`sma_task_movement`.`canceled` =0 or 
            (`sma_task_movement`.`canceled` = 1 and date(sma_task_movement.entry_date) = curdate()))
DEBUG - 2018-03-13 11:54:41 --> SELECT *
FROM `sma_tasks`
JOIN `sma_visitors` ON `sma_visitors`.`id`=`sma_tasks`.`visitor_id`
JOIN `sma_users` ON `sma_users`.`id`=`sma_tasks`.`user_id`
JOIN `sma_task_movement` ON `sma_task_movement`.`task_id`=`sma_tasks`.`id`
WHERE `sma_tasks`.`canceled` =0
AND `sma_task_movement`.`to_user_id` = '1'
AND `sma_task_movement`.`status` in ('accepted','rejected','pending')
AND (`sma_task_movement`.`canceled` =0 or 
            (`sma_task_movement`.`canceled` = 1 and date(sma_task_movement.entry_date) = curdate()))
DEBUG - 2018-03-13 11:55:00 --> SELECT *
FROM `sma_tasks`
JOIN `sma_visitors` ON `sma_visitors`.`id`=`sma_tasks`.`visitor_id`
JOIN `sma_users` ON `sma_users`.`id`=`sma_tasks`.`user_id`
JOIN `sma_task_movement` ON `sma_task_movement`.`task_id`=`sma_tasks`.`id`
WHERE if(sma_task_movement.canceled = 0 ,ucase(sma_task_movement.status),'CANCELED') LIKE '%ac%'
AND `sma_tasks`.`canceled` =0
AND `sma_task_movement`.`to_user_id` = '1'
AND `sma_task_movement`.`status` in ('accepted','rejected','pending')
AND (`sma_task_movement`.`canceled` =0 or 
            (`sma_task_movement`.`canceled` = 1 and date(sma_task_movement.entry_date) = curdate()))
DEBUG - 2018-03-13 11:55:03 --> SELECT *
FROM `sma_tasks`
JOIN `sma_visitors` ON `sma_visitors`.`id`=`sma_tasks`.`visitor_id`
JOIN `sma_users` ON `sma_users`.`id`=`sma_tasks`.`user_id`
JOIN `sma_task_movement` ON `sma_task_movement`.`task_id`=`sma_tasks`.`id`
WHERE `sma_tasks`.`canceled` =0
AND `sma_task_movement`.`to_user_id` = '1'
AND `sma_task_movement`.`status` in ('accepted','rejected','pending')
AND (`sma_task_movement`.`canceled` =0 or 
            (`sma_task_movement`.`canceled` = 1 and date(sma_task_movement.entry_date) = curdate()))
DEBUG - 2018-03-13 11:55:06 --> SELECT *
FROM `sma_tasks`
JOIN `sma_visitors` ON `sma_visitors`.`id`=`sma_tasks`.`visitor_id`
JOIN `sma_users` ON `sma_users`.`id`=`sma_tasks`.`user_id`
JOIN `sma_task_movement` ON `sma_task_movement`.`task_id`=`sma_tasks`.`id`
WHERE `sma_task_movement`.`from_user_name` LIKE '%sa%'
AND `sma_tasks`.`canceled` =0
AND `sma_task_movement`.`to_user_id` = '1'
AND `sma_task_movement`.`status` in ('accepted','rejected','pending')
AND (`sma_task_movement`.`canceled` =0 or 
            (`sma_task_movement`.`canceled` = 1 and date(sma_task_movement.entry_date) = curdate()))
DEBUG - 2018-03-13 11:55:11 --> SELECT *
FROM `sma_tasks`
JOIN `sma_visitors` ON `sma_visitors`.`id`=`sma_tasks`.`visitor_id`
JOIN `sma_users` ON `sma_users`.`id`=`sma_tasks`.`user_id`
JOIN `sma_task_movement` ON `sma_task_movement`.`task_id`=`sma_tasks`.`id`
WHERE `sma_tasks`.`canceled` =0
AND `sma_task_movement`.`to_user_id` = '1'
AND `sma_task_movement`.`status` in ('accepted','rejected','pending')
AND (`sma_task_movement`.`canceled` =0 or 
            (`sma_task_movement`.`canceled` = 1 and date(sma_task_movement.entry_date) = curdate()))
DEBUG - 2018-03-13 11:55:22 --> SELECT *
FROM `sma_tasks`
JOIN `sma_visitors` ON `sma_visitors`.`id`=`sma_tasks`.`visitor_id`
JOIN `sma_users` ON `sma_users`.`id`=`sma_tasks`.`user_id`
JOIN `sma_task_movement` ON `sma_task_movement`.`task_id`=`sma_tasks`.`id`
WHERE `sma_tasks`.`canceled` =0
AND `sma_task_movement`.`to_user_id` = '1'
AND `sma_task_movement`.`status` in ('accepted','rejected','pending')
AND (`sma_task_movement`.`canceled` =0 or 
            (`sma_task_movement`.`canceled` = 1 and date(sma_task_movement.entry_date) = curdate()))
DEBUG - 2018-03-13 11:55:29 --> SELECT *
FROM `sma_tasks`
JOIN `sma_visitors` ON `sma_visitors`.`id`=`sma_tasks`.`visitor_id`
JOIN `sma_users` ON `sma_users`.`id`=`sma_tasks`.`user_id`
JOIN `sma_task_movement` ON `sma_task_movement`.`task_id`=`sma_tasks`.`id`
WHERE `sma_visitors`.`mobile` LIKE '%90%'
AND `sma_tasks`.`canceled` =0
AND `sma_task_movement`.`to_user_id` = '1'
AND `sma_task_movement`.`status` in ('accepted','rejected','pending')
AND (`sma_task_movement`.`canceled` =0 or 
            (`sma_task_movement`.`canceled` = 1 and date(sma_task_movement.entry_date) = curdate()))
DEBUG - 2018-03-13 11:55:32 --> SELECT *
FROM `sma_tasks`
JOIN `sma_visitors` ON `sma_visitors`.`id`=`sma_tasks`.`visitor_id`
JOIN `sma_users` ON `sma_users`.`id`=`sma_tasks`.`user_id`
JOIN `sma_task_movement` ON `sma_task_movement`.`task_id`=`sma_tasks`.`id`
WHERE `sma_tasks`.`canceled` =0
AND `sma_task_movement`.`to_user_id` = '1'
AND `sma_task_movement`.`status` in ('accepted','rejected','pending')
AND (`sma_task_movement`.`canceled` =0 or 
            (`sma_task_movement`.`canceled` = 1 and date(sma_task_movement.entry_date) = curdate()))
DEBUG - 2018-03-13 11:55:37 --> SELECT *
FROM `sma_tasks`
JOIN `sma_visitors` ON `sma_visitors`.`id`=`sma_tasks`.`visitor_id`
JOIN `sma_users` ON `sma_users`.`id`=`sma_tasks`.`user_id`
JOIN `sma_task_movement` ON `sma_task_movement`.`task_id`=`sma_tasks`.`id`
WHERE `sma_visitors`.`name` LIKE '%bab%'
AND `sma_tasks`.`canceled` =0
AND `sma_task_movement`.`to_user_id` = '1'
AND `sma_task_movement`.`status` in ('accepted','rejected','pending')
AND (`sma_task_movement`.`canceled` =0 or 
            (`sma_task_movement`.`canceled` = 1 and date(sma_task_movement.entry_date) = curdate()))
DEBUG - 2018-03-13 11:55:39 --> SELECT *
FROM `sma_tasks`
JOIN `sma_visitors` ON `sma_visitors`.`id`=`sma_tasks`.`visitor_id`
JOIN `sma_users` ON `sma_users`.`id`=`sma_tasks`.`user_id`
JOIN `sma_task_movement` ON `sma_task_movement`.`task_id`=`sma_tasks`.`id`
WHERE `sma_tasks`.`canceled` =0
AND `sma_task_movement`.`to_user_id` = '1'
AND `sma_task_movement`.`status` in ('accepted','rejected','pending')
AND (`sma_task_movement`.`canceled` =0 or 
            (`sma_task_movement`.`canceled` = 1 and date(sma_task_movement.entry_date) = curdate()))
DEBUG - 2018-03-13 11:55:41 --> SELECT *
FROM `sma_tasks`
JOIN `sma_visitors` ON `sma_visitors`.`id`=`sma_tasks`.`visitor_id`
JOIN `sma_users` ON `sma_users`.`id`=`sma_tasks`.`user_id`
JOIN `sma_task_movement` ON `sma_task_movement`.`task_id`=`sma_tasks`.`id`
WHERE `sma_tasks`.`canceled` =0
AND `sma_task_movement`.`to_user_id` = '1'
AND `sma_task_movement`.`status` in ('accepted','rejected','pending')
AND (`sma_task_movement`.`canceled` =0 or 
            (`sma_task_movement`.`canceled` = 1 and date(sma_task_movement.entry_date) = curdate()))
DEBUG - 2018-03-13 11:55:45 --> SELECT *
FROM `sma_tasks`
JOIN `sma_visitors` ON `sma_visitors`.`id`=`sma_tasks`.`visitor_id`
JOIN `sma_users` ON `sma_users`.`id`=`sma_tasks`.`user_id`
JOIN `sma_task_movement` ON `sma_task_movement`.`task_id`=`sma_tasks`.`id`
WHERE `sma_tasks`.`file_id` LIKE '%o8%'
AND `sma_tasks`.`canceled` =0
AND `sma_task_movement`.`to_user_id` = '1'
AND `sma_task_movement`.`status` in ('accepted','rejected','pending')
AND (`sma_task_movement`.`canceled` =0 or 
            (`sma_task_movement`.`canceled` = 1 and date(sma_task_movement.entry_date) = curdate()))
DEBUG - 2018-03-13 11:55:47 --> SELECT *
FROM `sma_tasks`
JOIN `sma_visitors` ON `sma_visitors`.`id`=`sma_tasks`.`visitor_id`
JOIN `sma_users` ON `sma_users`.`id`=`sma_tasks`.`user_id`
JOIN `sma_task_movement` ON `sma_task_movement`.`task_id`=`sma_tasks`.`id`
WHERE `sma_tasks`.`canceled` =0
AND `sma_task_movement`.`to_user_id` = '1'
AND `sma_task_movement`.`status` in ('accepted','rejected','pending')
AND (`sma_task_movement`.`canceled` =0 or 
            (`sma_task_movement`.`canceled` = 1 and date(sma_task_movement.entry_date) = curdate()))
DEBUG - 2018-03-13 11:55:49 --> SELECT *
FROM `sma_tasks`
JOIN `sma_visitors` ON `sma_visitors`.`id`=`sma_tasks`.`visitor_id`
JOIN `sma_users` ON `sma_users`.`id`=`sma_tasks`.`user_id`
JOIN `sma_task_movement` ON `sma_task_movement`.`task_id`=`sma_tasks`.`id`
WHERE `sma_tasks`.`canceled` =0
AND `sma_task_movement`.`to_user_id` = '1'
AND `sma_task_movement`.`status` in ('accepted','rejected','pending')
AND (`sma_task_movement`.`canceled` =0 or 
            (`sma_task_movement`.`canceled` = 1 and date(sma_task_movement.entry_date) = curdate()))
DEBUG - 2018-03-13 11:55:53 --> SELECT *
FROM `sma_tasks`
JOIN `sma_visitors` ON `sma_visitors`.`id`=`sma_tasks`.`visitor_id`
JOIN `sma_users` ON `sma_users`.`id`=`sma_tasks`.`user_id`
JOIN `sma_task_movement` ON `sma_task_movement`.`task_id`=`sma_tasks`.`id`
WHERE `sma_task_movement`.`entry_date` LIKE '%2018-%'
AND `sma_tasks`.`canceled` =0
AND `sma_task_movement`.`to_user_id` = '1'
AND `sma_task_movement`.`status` in ('accepted','rejected','pending')
AND (`sma_task_movement`.`canceled` =0 or 
            (`sma_task_movement`.`canceled` = 1 and date(sma_task_movement.entry_date) = curdate()))
DEBUG - 2018-03-13 11:55:54 --> SELECT *
FROM `sma_tasks`
JOIN `sma_visitors` ON `sma_visitors`.`id`=`sma_tasks`.`visitor_id`
JOIN `sma_users` ON `sma_users`.`id`=`sma_tasks`.`user_id`
JOIN `sma_task_movement` ON `sma_task_movement`.`task_id`=`sma_tasks`.`id`
WHERE `sma_task_movement`.`entry_date` LIKE '%2018-03%'
AND `sma_tasks`.`canceled` =0
AND `sma_task_movement`.`to_user_id` = '1'
AND `sma_task_movement`.`status` in ('accepted','rejected','pending')
AND (`sma_task_movement`.`canceled` =0 or 
            (`sma_task_movement`.`canceled` = 1 and date(sma_task_movement.entry_date) = curdate()))
DEBUG - 2018-03-13 11:55:56 --> SELECT *
FROM `sma_tasks`
JOIN `sma_visitors` ON `sma_visitors`.`id`=`sma_tasks`.`visitor_id`
JOIN `sma_users` ON `sma_users`.`id`=`sma_tasks`.`user_id`
JOIN `sma_task_movement` ON `sma_task_movement`.`task_id`=`sma_tasks`.`id`
WHERE `sma_task_movement`.`entry_date` LIKE '%2018-03-12%'
AND `sma_tasks`.`canceled` =0
AND `sma_task_movement`.`to_user_id` = '1'
AND `sma_task_movement`.`status` in ('accepted','rejected','pending')
AND (`sma_task_movement`.`canceled` =0 or 
            (`sma_task_movement`.`canceled` = 1 and date(sma_task_movement.entry_date) = curdate()))
DEBUG - 2018-03-13 11:56:02 --> SELECT *
FROM `sma_tasks`
JOIN `sma_visitors` ON `sma_visitors`.`id`=`sma_tasks`.`visitor_id`
JOIN `sma_users` ON `sma_users`.`id`=`sma_tasks`.`user_id`
JOIN `sma_task_movement` ON `sma_task_movement`.`task_id`=`sma_tasks`.`id`
WHERE `sma_tasks`.`canceled` =0
AND `sma_task_movement`.`to_user_id` = '1'
AND `sma_task_movement`.`status` in ('accepted','rejected','pending')
AND (`sma_task_movement`.`canceled` =0 or 
            (`sma_task_movement`.`canceled` = 1 and date(sma_task_movement.entry_date) = curdate()))
DEBUG - 2018-03-13 11:56:27 --> SELECT *
FROM `sma_tasks`
JOIN `sma_visitors` ON `sma_visitors`.`id`=`sma_tasks`.`visitor_id`
JOIN `sma_users` ON `sma_users`.`id`=`sma_tasks`.`user_id`
JOIN `sma_task_movement` ON `sma_task_movement`.`task_id`=`sma_tasks`.`id`
WHERE (`sma_tasks`.`id` LIKE '%ca%' OR `sma_task_movement`.`id` LIKE '%ca%' OR `sma_task_movement`.`entry_date` LIKE '%ca%' OR `sma_tasks`.`file_id` LIKE '%ca%' OR `sma_visitors`.`name` LIKE '%ca%' OR `sma_visitors`.`mobile` LIKE '%ca%' OR concat(sma_users.first_name, ' ', sma_users.last_name) LIKE '%ca%' OR `sma_task_movement`.`from_user_name` LIKE '%ca%' OR if(sma_task_movement.canceled = 0 ,ucase(sma_task_movement.status),'CANCELED') LIKE '%ca%')
AND `sma_tasks`.`canceled` =0
AND `sma_task_movement`.`to_user_id` = '1'
AND `sma_task_movement`.`status` in ('accepted','rejected','pending')
AND (`sma_task_movement`.`canceled` =0 or 
            (`sma_task_movement`.`canceled` = 1 and date(sma_task_movement.entry_date) = curdate()))
DEBUG - 2018-03-13 11:56:36 --> SELECT *
FROM `sma_tasks`
JOIN `sma_visitors` ON `sma_visitors`.`id`=`sma_tasks`.`visitor_id`
JOIN `sma_users` ON `sma_users`.`id`=`sma_tasks`.`user_id`
JOIN `sma_task_movement` ON `sma_task_movement`.`task_id`=`sma_tasks`.`id`
WHERE `sma_tasks`.`canceled` =0
AND `sma_task_movement`.`to_user_id` = '1'
AND `sma_task_movement`.`status` in ('accepted','rejected','pending')
AND (`sma_task_movement`.`canceled` =0 or 
            (`sma_task_movement`.`canceled` = 1 and date(sma_task_movement.entry_date) = curdate()))
DEBUG - 2018-03-13 11:56:39 --> SELECT *
FROM `sma_tasks`
JOIN `sma_visitors` ON `sma_visitors`.`id`=`sma_tasks`.`visitor_id`
JOIN `sma_users` ON `sma_users`.`id`=`sma_tasks`.`user_id`
JOIN `sma_task_movement` ON `sma_task_movement`.`task_id`=`sma_tasks`.`id`
WHERE (`sma_tasks`.`id` LIKE '%sa%' OR `sma_task_movement`.`id` LIKE '%sa%' OR `sma_task_movement`.`entry_date` LIKE '%sa%' OR `sma_tasks`.`file_id` LIKE '%sa%' OR `sma_visitors`.`name` LIKE '%sa%' OR `sma_visitors`.`mobile` LIKE '%sa%' OR concat(sma_users.first_name, ' ', sma_users.last_name) LIKE '%sa%' OR `sma_task_movement`.`from_user_name` LIKE '%sa%' OR if(sma_task_movement.canceled = 0 ,ucase(sma_task_movement.status),'CANCELED') LIKE '%sa%')
AND `sma_tasks`.`canceled` =0
AND `sma_task_movement`.`to_user_id` = '1'
AND `sma_task_movement`.`status` in ('accepted','rejected','pending')
AND (`sma_task_movement`.`canceled` =0 or 
            (`sma_task_movement`.`canceled` = 1 and date(sma_task_movement.entry_date) = curdate()))
DEBUG - 2018-03-13 11:56:42 --> SELECT *
FROM `sma_tasks`
JOIN `sma_visitors` ON `sma_visitors`.`id`=`sma_tasks`.`visitor_id`
JOIN `sma_users` ON `sma_users`.`id`=`sma_tasks`.`user_id`
JOIN `sma_task_movement` ON `sma_task_movement`.`task_id`=`sma_tasks`.`id`
WHERE `sma_tasks`.`canceled` =0
AND `sma_task_movement`.`to_user_id` = '1'
AND `sma_task_movement`.`status` in ('accepted','rejected','pending')
AND (`sma_task_movement`.`canceled` =0 or 
            (`sma_task_movement`.`canceled` = 1 and date(sma_task_movement.entry_date) = curdate()))
DEBUG - 2018-03-13 11:56:47 --> SELECT *
FROM `sma_tasks`
JOIN `sma_visitors` ON `sma_visitors`.`id`=`sma_tasks`.`visitor_id`
JOIN `sma_users` ON `sma_users`.`id`=`sma_tasks`.`user_id`
JOIN `sma_task_movement` ON `sma_task_movement`.`task_id`=`sma_tasks`.`id`
WHERE (`sma_tasks`.`id` LIKE '%ba%' OR `sma_task_movement`.`id` LIKE '%ba%' OR `sma_task_movement`.`entry_date` LIKE '%ba%' OR `sma_tasks`.`file_id` LIKE '%ba%' OR `sma_visitors`.`name` LIKE '%ba%' OR `sma_visitors`.`mobile` LIKE '%ba%' OR concat(sma_users.first_name, ' ', sma_users.last_name) LIKE '%ba%' OR `sma_task_movement`.`from_user_name` LIKE '%ba%' OR if(sma_task_movement.canceled = 0 ,ucase(sma_task_movement.status),'CANCELED') LIKE '%ba%')
AND `sma_tasks`.`canceled` =0
AND `sma_task_movement`.`to_user_id` = '1'
AND `sma_task_movement`.`status` in ('accepted','rejected','pending')
AND (`sma_task_movement`.`canceled` =0 or 
            (`sma_task_movement`.`canceled` = 1 and date(sma_task_movement.entry_date) = curdate()))
DEBUG - 2018-03-13 11:57:02 --> SELECT *
FROM `sma_tasks`
JOIN `sma_visitors` ON `sma_visitors`.`id`=`sma_tasks`.`visitor_id`
JOIN `sma_users` ON `sma_users`.`id`=`sma_tasks`.`user_id`
JOIN `sma_task_movement` ON `sma_task_movement`.`task_id`=`sma_tasks`.`id`
WHERE `sma_tasks`.`canceled` =0
AND `sma_task_movement`.`to_user_id` = '2'
AND `sma_task_movement`.`status` in ('accepted','rejected','pending')
AND (`sma_task_movement`.`canceled` =0 or 
            (`sma_task_movement`.`canceled` = 1 and date(sma_task_movement.entry_date) = curdate()))
DEBUG - 2018-03-13 11:57:06 --> SELECT *
FROM `sma_tasks`
JOIN `sma_visitors` ON `sma_visitors`.`id`=`sma_tasks`.`visitor_id`
JOIN `sma_users` ON `sma_users`.`id`=`sma_tasks`.`user_id`
JOIN `sma_task_movement` ON `sma_task_movement`.`task_id`=`sma_tasks`.`id`
WHERE (`sma_tasks`.`id` LIKE '%Ba%' OR `sma_task_movement`.`id` LIKE '%Ba%' OR `sma_task_movement`.`entry_date` LIKE '%Ba%' OR `sma_tasks`.`file_id` LIKE '%Ba%' OR `sma_visitors`.`name` LIKE '%Ba%' OR `sma_visitors`.`mobile` LIKE '%Ba%' OR concat(sma_users.first_name, ' ', sma_users.last_name) LIKE '%Ba%' OR `sma_task_movement`.`from_user_name` LIKE '%Ba%' OR if(sma_task_movement.canceled = 0 ,ucase(sma_task_movement.status),'CANCELED') LIKE '%Ba%')
AND `sma_tasks`.`canceled` =0
AND `sma_task_movement`.`to_user_id` = '2'
AND `sma_task_movement`.`status` in ('accepted','rejected','pending')
AND (`sma_task_movement`.`canceled` =0 or 
            (`sma_task_movement`.`canceled` = 1 and date(sma_task_movement.entry_date) = curdate()))
DEBUG - 2018-03-13 11:57:15 --> SELECT *
FROM `sma_tasks`
JOIN `sma_visitors` ON `sma_visitors`.`id`=`sma_tasks`.`visitor_id`
JOIN `sma_users` ON `sma_users`.`id`=`sma_tasks`.`user_id`
JOIN `sma_task_movement` ON `sma_task_movement`.`task_id`=`sma_tasks`.`id`
WHERE `sma_tasks`.`canceled` =0
AND `sma_task_movement`.`to_user_id` = '2'
AND `sma_task_movement`.`status` in ('accepted','rejected','pending')
AND (`sma_task_movement`.`canceled` =0 or 
            (`sma_task_movement`.`canceled` = 1 and date(sma_task_movement.entry_date) = curdate()))
DEBUG - 2018-03-13 11:57:18 --> SELECT *
FROM `sma_tasks`
JOIN `sma_visitors` ON `sma_visitors`.`id`=`sma_tasks`.`visitor_id`
JOIN `sma_users` ON `sma_users`.`id`=`sma_tasks`.`user_id`
JOIN `sma_task_movement` ON `sma_task_movement`.`task_id`=`sma_tasks`.`id`
WHERE (`sma_tasks`.`id` LIKE '%S%' OR `sma_task_movement`.`id` LIKE '%S%' OR `sma_task_movement`.`entry_date` LIKE '%S%' OR `sma_tasks`.`file_id` LIKE '%S%' OR `sma_visitors`.`name` LIKE '%S%' OR `sma_visitors`.`mobile` LIKE '%S%' OR concat(sma_users.first_name, ' ', sma_users.last_name) LIKE '%S%' OR `sma_task_movement`.`from_user_name` LIKE '%S%' OR if(sma_task_movement.canceled = 0 ,ucase(sma_task_movement.status),'CANCELED') LIKE '%S%')
AND `sma_tasks`.`canceled` =0
AND `sma_task_movement`.`to_user_id` = '2'
AND `sma_task_movement`.`status` in ('accepted','rejected','pending')
AND (`sma_task_movement`.`canceled` =0 or 
            (`sma_task_movement`.`canceled` = 1 and date(sma_task_movement.entry_date) = curdate()))
DEBUG - 2018-03-13 11:57:21 --> SELECT *
FROM `sma_tasks`
JOIN `sma_visitors` ON `sma_visitors`.`id`=`sma_tasks`.`visitor_id`
JOIN `sma_users` ON `sma_users`.`id`=`sma_tasks`.`user_id`
JOIN `sma_task_movement` ON `sma_task_movement`.`task_id`=`sma_tasks`.`id`
WHERE (`sma_tasks`.`id` LIKE '%S9%' OR `sma_task_movement`.`id` LIKE '%S9%' OR `sma_task_movement`.`entry_date` LIKE '%S9%' OR `sma_tasks`.`file_id` LIKE '%S9%' OR `sma_visitors`.`name` LIKE '%S9%' OR `sma_visitors`.`mobile` LIKE '%S9%' OR concat(sma_users.first_name, ' ', sma_users.last_name) LIKE '%S9%' OR `sma_task_movement`.`from_user_name` LIKE '%S9%' OR if(sma_task_movement.canceled = 0 ,ucase(sma_task_movement.status),'CANCELED') LIKE '%S9%')
AND `sma_tasks`.`canceled` =0
AND `sma_task_movement`.`to_user_id` = '2'
AND `sma_task_movement`.`status` in ('accepted','rejected','pending')
AND (`sma_task_movement`.`canceled` =0 or 
            (`sma_task_movement`.`canceled` = 1 and date(sma_task_movement.entry_date) = curdate()))
DEBUG - 2018-03-13 11:57:24 --> SELECT *
FROM `sma_tasks`
JOIN `sma_visitors` ON `sma_visitors`.`id`=`sma_tasks`.`visitor_id`
JOIN `sma_users` ON `sma_users`.`id`=`sma_tasks`.`user_id`
JOIN `sma_task_movement` ON `sma_task_movement`.`task_id`=`sma_tasks`.`id`
WHERE `sma_tasks`.`canceled` =0
AND `sma_task_movement`.`to_user_id` = '2'
AND `sma_task_movement`.`status` in ('accepted','rejected','pending')
AND (`sma_task_movement`.`canceled` =0 or 
            (`sma_task_movement`.`canceled` = 1 and date(sma_task_movement.entry_date) = curdate()))
DEBUG - 2018-03-13 11:57:32 --> SELECT *
FROM `sma_tasks`
JOIN `sma_visitors` ON `sma_visitors`.`id`=`sma_tasks`.`visitor_id`
JOIN `sma_users` ON `sma_users`.`id`=`sma_tasks`.`user_id`
JOIN `sma_task_movement` ON `sma_task_movement`.`task_id`=`sma_tasks`.`id`
WHERE (`sma_tasks`.`id` LIKE '%Sangita%' OR `sma_task_movement`.`id` LIKE '%Sangita%' OR `sma_task_movement`.`entry_date` LIKE '%Sangita%' OR `sma_tasks`.`file_id` LIKE '%Sangita%' OR `sma_visitors`.`name` LIKE '%Sangita%' OR `sma_visitors`.`mobile` LIKE '%Sangita%' OR concat(sma_users.first_name, ' ', sma_users.last_name) LIKE '%Sangita%' OR `sma_task_movement`.`from_user_name` LIKE '%Sangita%' OR if(sma_task_movement.canceled = 0 ,ucase(sma_task_movement.status),'CANCELED') LIKE '%Sangita%')
AND `sma_tasks`.`canceled` =0
AND `sma_task_movement`.`to_user_id` = '2'
AND `sma_task_movement`.`status` in ('accepted','rejected','pending')
AND (`sma_task_movement`.`canceled` =0 or 
            (`sma_task_movement`.`canceled` = 1 and date(sma_task_movement.entry_date) = curdate()))
DEBUG - 2018-03-13 11:57:36 --> SELECT *
FROM `sma_tasks`
JOIN `sma_visitors` ON `sma_visitors`.`id`=`sma_tasks`.`visitor_id`
JOIN `sma_users` ON `sma_users`.`id`=`sma_tasks`.`user_id`
JOIN `sma_task_movement` ON `sma_task_movement`.`task_id`=`sma_tasks`.`id`
WHERE `sma_tasks`.`canceled` =0
AND `sma_task_movement`.`to_user_id` = '2'
AND `sma_task_movement`.`status` in ('accepted','rejected','pending')
AND (`sma_task_movement`.`canceled` =0 or 
            (`sma_task_movement`.`canceled` = 1 and date(sma_task_movement.entry_date) = curdate()))
DEBUG - 2018-03-13 11:58:38 --> SELECT *
FROM `sma_tasks`
JOIN `sma_visitors` ON `sma_visitors`.`id`=`sma_tasks`.`visitor_id`
JOIN `sma_users` ON `sma_users`.`id`=`sma_tasks`.`user_id`
JOIN `sma_task_movement` ON `sma_task_movement`.`task_id`=`sma_tasks`.`id`
WHERE `sma_tasks`.`canceled` =0
AND `sma_task_movement`.`to_user_id` = '1'
AND `sma_task_movement`.`status` in ('accepted','rejected','pending')
AND (`sma_task_movement`.`canceled` =0 or 
            (`sma_task_movement`.`canceled` = 1 and date(sma_task_movement.entry_date) = curdate()))
DEBUG - 2018-03-13 11:59:08 --> SELECT *
FROM `sma_tasks`
JOIN `sma_visitors` ON `sma_visitors`.`id`=`sma_tasks`.`visitor_id`
JOIN `sma_users` ON `sma_users`.`id`=`sma_tasks`.`user_id`
JOIN `sma_task_movement` ON `sma_task_movement`.`task_id`=`sma_tasks`.`id`
WHERE `sma_tasks`.`canceled` =0
AND `sma_task_movement`.`to_user_id` = '2'
AND `sma_task_movement`.`status` in ('accepted','rejected','pending')
AND (`sma_task_movement`.`canceled` =0 or 
            (`sma_task_movement`.`canceled` = 1 and date(sma_task_movement.entry_date) = curdate()))
DEBUG - 2018-03-13 12:21:01 --> SELECT *
FROM `sma_tasks`
JOIN `sma_visitors` ON `sma_visitors`.`id`=`sma_tasks`.`visitor_id`
JOIN `sma_users` ON `sma_users`.`id`=`sma_tasks`.`user_id`
JOIN `sma_task_movement` ON `sma_task_movement`.`task_id`=`sma_tasks`.`id`
WHERE `sma_tasks`.`canceled` =0
AND `sma_task_movement`.`to_user_id` = '2'
AND `sma_task_movement`.`status` in ('accepted','rejected','pending')
AND (`sma_task_movement`.`canceled` =0 or 
            (`sma_task_movement`.`canceled` = 1 and date(sma_task_movement.entry_date) = curdate()))
DEBUG - 2018-03-13 12:21:03 --> SELECT *
FROM `sma_tasks`
JOIN `sma_visitors` ON `sma_visitors`.`id`=`sma_tasks`.`visitor_id`
JOIN `sma_users` ON `sma_users`.`id`=`sma_tasks`.`user_id`
JOIN `sma_task_movement` ON `sma_task_movement`.`task_id`=`sma_tasks`.`id`
WHERE `sma_tasks`.`canceled` =0
AND `sma_task_movement`.`to_user_id` = '2'
AND `sma_task_movement`.`status` in ('accepted','rejected','pending')
AND (`sma_task_movement`.`canceled` =0 or 
            (`sma_task_movement`.`canceled` = 1 and date(sma_task_movement.entry_date) = curdate()))
DEBUG - 2018-03-13 12:21:08 --> SELECT *
FROM `sma_tasks`
JOIN `sma_visitors` ON `sma_visitors`.`id`=`sma_tasks`.`visitor_id`
JOIN `sma_users` ON `sma_users`.`id`=`sma_tasks`.`user_id`
JOIN `sma_task_movement` ON `sma_task_movement`.`task_id`=`sma_tasks`.`id`
WHERE `sma_tasks`.`canceled` =0
AND `sma_task_movement`.`to_user_id` = '2'
AND `sma_task_movement`.`status` in ('accepted','rejected','pending')
AND (`sma_task_movement`.`canceled` =0 or 
            (`sma_task_movement`.`canceled` = 1 and date(sma_task_movement.entry_date) = curdate()))
DEBUG - 2018-03-13 13:33:37 --> The filetype you are attempting to upload is not allowed.
DEBUG - 2018-03-13 13:37:49 --> The filetype you are attempting to upload is not allowed.
DEBUG - 2018-03-13 13:39:02 --> The filetype you are attempting to upload is not allowed.
DEBUG - 2018-03-13 13:41:53 --> The filetype you are attempting to upload is not allowed.
DEBUG - 2018-03-13 13:42:17 --> The filetype you are attempting to upload is not allowed.
DEBUG - 2018-03-13 13:57:20 --> The filetype you are attempting to upload is not allowed.
DEBUG - 2018-03-13 13:59:02 --> The filetype you are attempting to upload is not allowed.
DEBUG - 2018-03-13 16:26:55 --> The filetype you are attempting to upload is not allowed.
INFO - 2018-03-13 16:30:22 --> The file you are attempting to upload is larger than the permitted size.
INFO - 2018-03-13 17:19:19 --> The file you are attempting to upload is larger than the permitted size.
DEBUG - 2018-03-13 19:16:19 --> 
DEBUG - 2018-03-13 19:16:19 --> 
DEBUG - 2018-03-13 19:23:13 --> 
DEBUG - 2018-03-13 19:31:41 --> 1
