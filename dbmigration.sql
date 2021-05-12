CREATE TABLE `mcs_acnt_ledger` (
 `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
 `ledger_name` varchar(30) NOT NULL,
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
) ENGINE=InnoDB AUTO_INCREMENT=30 DEFAULT CHARSET=latin1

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
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=latin1

CREATE TABLE `mcs_acnt_transaction` (
 `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
 `txn_date` datetime NOT NULL,
 `voucher_no` varchar(100) NOT NULL,
 `reference_no` varchar(100) NOT NULL,
 `narration` text NOT NULL,
 `ledger_id` int(11) NOT NULL,
 `total_amount` double(16,2) NOT NULL,
 `voucher_type` enum('journal','sale','receipt','payment') NOT NULL,
 `created_on` datetime NOT NULL,
 `created_by` int(11) NOT NULL,
 `updated_on` datetime NOT NULL,
 `updated_by` int(11) NOT NULL,
 `client_id` int(11) NOT NULL,
 UNIQUE KEY `id` (`id`),
 UNIQUE KEY `voucher_no` (`voucher_no`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1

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
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=latin1

CREATE TABLE `mcs_database_backup` (
 `id` int(11) NOT NULL AUTO_INCREMENT,
 `file_name` varchar(50) NOT NULL,
 `pass` varchar(50) NOT NULL,
 `create_date` datetime NOT NULL,
 PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1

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
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1

CREATE TABLE `mcs_document_types` (
 `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
 `type` varchar(20) NOT NULL,
 `code` varchar(2) NOT NULL,
 UNIQUE KEY `id` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1


CREATE TABLE `mcs_order_ref` (
 `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
 `client_id` int(11) NOT NULL,
 `purchase` int(11) NOT NULL,
 `sale` int(11) NOT NULL,
 `journal` int(11) NOT NULL,
 UNIQUE KEY `id` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1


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
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=latin1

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
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=latin1


INSERT INTO `mcs_menu` (`id`, `li_class_name`, `menu_name`, `icon_class`, `active`) VALUES (NULL, 'mm_ledger', 'Ledger &amp; Ledger group', 'fa fa-cog', '1');

INSERT INTO `mcs_submenu` (`submenu_id`, `menu_id`, `li_id`, `href`, `i_class`, `submenu_name`, `status`, `page_type`, `menu_order`, `active`) VALUES (NULL, '15', 'Ledger_new_group', 'admin/ledger/new-group', 'fa fa-plus-circle', 'New Group', 'Not_Action', 'Model', '1', '1');

INSERT INTO `mcs_submenu` (`submenu_id`, `menu_id`, `li_id`, `href`, `i_class`, `submenu_name`, `status`, `page_type`, `menu_order`, `active`) VALUES (NULL, '15', 'Ledger_groups', 'admin/ledger/groups', 'fa fa-list', 'Groups', 'Not_Action', 'Page', '1', '1');

INSERT INTO `mcs_submenu` (`submenu_id`, `menu_id`, `li_id`, `href`, `i_class`, `submenu_name`, `status`, `page_type`, `menu_order`, `active`) VALUES (NULL, '15', 'Ledger_index', 'admin/ledger', 'fa fa-list', 'Ledgers', 'Not_Action', 'Page', '1', '1');

INSERT INTO `mcs_submenu` (`submenu_id`, `menu_id`, `li_id`, `href`, `i_class`, `submenu_name`, `status`, `page_type`, `menu_order`, `active`) VALUES (NULL, '15', 'Ledger_add', 'admin/ledger/add', 'fa fa-plus', 'New Ledgers', 'Not_Action', 'Page', '1', '1');

--6-3-2021


INSERT INTO `mcs_menu` (`id`, `li_class_name`, `menu_name`, `icon_class`, `active`) VALUES (NULL, 'mm_purchase', 'Purchase', 'fa fa-star', '1');

INSERT INTO `mcs_submenu` (`submenu_id`, `menu_id`, `li_id`, `href`, `i_class`, `submenu_name`, `status`, `page_type`, `menu_order`, `active`) VALUES (NULL, '16', 'Purchase_index', 'admin/purchases', 'fa fa-list', 'List Purchases', 'Not_Action', 'Page', '1', '1');

INSERT INTO `mcs_submenu` (`submenu_id`, `menu_id`, `li_id`, `href`, `i_class`, `submenu_name`, `status`, `page_type`, `menu_order`, `active`) VALUES (NULL, '16', 'Purchase_add', 'admin/purchases/add', 'fa fa-plus', 'Add', 'Not_Action', 'Page', '2', '1');

ALTER TABLE `mcs_acnt_ledger_group` ADD `classification` ENUM('assets','liabilities','income','expenditure') NOT NULL AFTER `parent_ledger_group_id`;

ALTER TABLE `mcs_purchases` ADD `shipping` DOUBLE(16,2) NOT NULL AFTER `total`, ADD `discount` DOUBLE(16,2) NOT NULL AFTER `shipping`, ADD `grand_total` DOUBLE(16,2) NOT NULL AFTER `discount`;

--23-3-21

ALTER TABLE `mcs_acnt_ledger` ADD `closing_balance` DOUBLE(16,2) NOT NULL AFTER `opening_balance`;

ALTER TABLE `mcs_order_ref` ADD `journal` INT NOT NULL AFTER `sale`;
UPDATE `mcs_order_ref` SET `journal` = '1' WHERE `mcs_order_ref`.`id` = 1;

INSERT INTO `mcs_menu` (`id`, `li_class_name`, `menu_name`, `icon_class`, `active`) VALUES (NULL, 'mm_vouchers', 'Voucher', 'fa fa-star', '1');

INSERT INTO `mcs_submenu` (`submenu_id`, `menu_id`, `li_id`, `href`, `i_class`, `submenu_name`, `status`, `page_type`, `menu_order`, `active`) VALUES (NULL, '17', 'vouchers_journal', 'vouchers/journal', 'fa fa-plus-circle', 'New Voucher', 'Not_Action', 'Page', '2', '1');

UPDATE `mcs_submenu` SET `href` = 'admin/vouchers/journal' WHERE `mcs_submenu`.`submenu_id` = 96;


--27-3-21
ALTER TABLE `mcs_acnt_trasaction_record` ADD `debit_closing` DOUBLE(16,2) NOT NULL AFTER `amount`;
ALTER TABLE `mcs_acnt_trasaction_record` ADD `credit_closing` DOUBLE(16,2) NOT NULL AFTER `debit_closing`
--31-3-21
ALTER TABLE `mcs_acnt_ledger` ADD `description` TEXT NOT NULL AFTER `closing_balance`;
ALTER TABLE `mcs_acnt_ledger` ADD `opening_balance_date` DATE NOT NULL AFTER `opening_balance`;

ALTER TABLE `mcs_facility` ADD `opening_quantity` INT NOT NULL AFTER `description`, ADD `opening_quantity_date` DATE NOT NULL AFTER `opening_quantity`, ADD `opening_quantity_value` DOUBLE(16,2) NOT NULL AFTER `opening_quantity_date`;

--1-4-21
ALTER TABLE `mcs_acnt_ledger` CHANGE `ledger_name` `ledger_name` VARCHAR(500) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL;
ALTER TABLE `mcs_acnt_trasaction_record` ADD `voucher_no` VARCHAR(100) NOT NULL AFTER `txn_id`, ADD `narration` TEXT NOT NULL AFTER `voucher_no`;
--2-4-21
INSERT INTO `mcs_submenu` (`submenu_id`, `menu_id`, `li_id`, `href`, `i_class`, `submenu_name`, `status`, `page_type`, `menu_order`, `active`) VALUES (NULL, '17', 'vouchers_index', 'admin/vouchers', 'fa fa-list', 'List Vouchers', 'Not_Action', 'Page', '1', '1');


--8-4-21
INSERT INTO `mcs_menu` (`id`, `li_class_name`, `menu_name`, `icon_class`, `active`) VALUES (NULL, 'mm_reports', 'Reports', 'fa fa-file-text', '1');
INSERT INTO `mcs_submenu` (`submenu_id`, `menu_id`, `li_id`, `href`, `i_class`, `submenu_name`, `status`, `page_type`, `menu_order`, `active`) VALUES (NULL, '18', 'reports_income_expenditure', 'admin/reports/income-expenditure', 'fa fa-plus-circle', 'Income Expenditure', 'Not_Action', 'Page', '1', '1');
--9-4-21
INSERT INTO `mcs_submenu` (`submenu_id`, `menu_id`, `li_id`, `href`, `i_class`, `submenu_name`, `status`, `page_type`, `menu_order`, `active`) VALUES (NULL, '18', 'reports_receipts_payments', 'admin/reports/receipts-payments', 'fa fa-plus-circle', 'Receipts Payments', 'Not_Action', 'Page', '2', '1');
--12-4-21
INSERT INTO `mcs_submenu` (`submenu_id`, `menu_id`, `li_id`, `href`, `i_class`, `submenu_name`, `status`, `page_type`, `menu_order`, `active`) VALUES (NULL, '18', 'reports_depreciation', 'admin/reports/depreciation', 'fa fa-plus-circle', 'Depreciation', 'Not_Action', 'Page', '3', '1');
INSERT INTO `mcs_submenu` (`submenu_id`, `menu_id`, `li_id`, `href`, `i_class`, `submenu_name`, `status`, `page_type`, `menu_order`, `active`) VALUES (NULL, '18', 'reports_balance_sheet', 'admin/reports/balance_sheet', 'fa fa-plus-circle', 'Balance Sheet', 'Not_Action', 'Page', '3', '1');
--15-4-21
UPDATE `mcs_menu` SET `active` = '0' WHERE `mcs_menu`.`id` = 13;
UPDATE `mcs_submenu` SET `submenu_name` = 'New Ledger Group' WHERE `mcs_submenu`.`submenu_id` = 90; 
UPDATE `mcs_submenu` SET `submenu_name` = 'Ledger Groups' WHERE `mcs_submenu`.`submenu_id` = 91;

INSERT INTO `mcs_menu` (`id`, `li_class_name`, `menu_name`, `icon_class`, `active`) VALUES (NULL, 'mm_documents', 'Documents', 'fa fa-file', '1');
INSERT INTO `mcs_submenu` (`submenu_id`, `menu_id`, `li_id`, `href`, `i_class`, `submenu_name`, `status`, `page_type`, `menu_order`, `active`) VALUES (NULL, '19', 'documents_index', 'admin/documents', 'fa fa-plus-circle', 'Documents', 'Not_Action', 'Page', '1', '1');
INSERT INTO `mcs_submenu` (`submenu_id`, `menu_id`, `li_id`, `href`, `i_class`, `submenu_name`, `status`, `page_type`, `menu_order`, `active`) VALUES (NULL, '19', 'documents_new_document', 'admin/documents/new', 'fa fa-plus-circle', 'New Document', 'Not_Action', 'Page', '2', '1');
--19-4-21
ALTER TABLE `mcs_purchases` ADD `paid` DOUBLE(16,2) NOT NULL AFTER `grand_total`;
ALTER TABLE `mcs_booking` ADD `transfer_to_bank` BOOLEAN NOT NULL AFTER `sms_mobile`;
--20-4-21
ALTER TABLE `mcs_acnt_trasaction_record` ADD `purpose` VARCHAR(100) NOT NULL AFTER `txn_date`, ADD `reference` VARCHAR(100) NOT NULL AFTER `purpose`;
--26-4-21
INSERT INTO `mcs_menu` (`id`, `li_class_name`, `menu_name`, `icon_class`, `active`) VALUES (NULL, 'mm_backup', 'Backup', 'fa fa-database', '1');
INSERT INTO `mcs_submenu` (`submenu_id`, `menu_id`, `li_id`, `href`, `i_class`, `submenu_name`, `status`, `page_type`, `menu_order`, `active`) VALUES (NULL, '20', 'backup_db_backup', 'admin/backup', 'fa fa-file-archive-o ', 'New Backup', 'Not_Action', 'Page', '1', '1');
INSERT INTO `mcs_submenu` (`submenu_id`, `menu_id`, `li_id`, `href`, `i_class`, `submenu_name`, `status`, `page_type`, `menu_order`, `active`) VALUES (NULL, '20', 'backup_db_restore', 'admin/restore', 'fa fa-folder-open-o ', 'Restore', 'Not_Action', 'Page', '2', '1')
--27-4-21
ALTER TABLE `mcs_booking` ADD `approval_reason` VARCHAR(100) NOT NULL AFTER `transfer_to_bank`;
--29-4-1
ALTER TABLE `mcs_booking_payment` ADD `refund_status` ENUM('np','full refund processed','sd refund processed','full refund complete','sd refund complete') NOT NULL DEFAULT 'np' AFTER `response`;
ALTER TABLE `mcs_booking_payment` ADD `refund_amount` DOUBLE(16,2) NOT NULL AFTER `refund_status`, ADD `refund_id` VARCHAR(500) NOT NULL AFTER `refund_amount`;
--4-5-21
INSERT INTO `mcs_submenu` (`submenu_id`, `menu_id`, `li_id`, `href`, `i_class`, `submenu_name`, `status`, `page_type`, `menu_order`, `active`) VALUES (NULL, '4', 'auth_sync_user', 'admin/sync_user', 'fa fa-user-plus', 'Sync User/Customer', 'Not_Action', 'Page', '3', '1');
INSERT INTO `mcs_submenu` (`submenu_id`, `menu_id`, `li_id`, `href`, `i_class`, `submenu_name`, `status`, `page_type`, `menu_order`, `active`) VALUES (NULL, '4', 'auth_log_files', 'admin/log_files', 'fa fa-star', 'Log Files', 'Not_Action', 'Page', '4', '1');

-- 10-5-21
--Trigger
DELIMITER $$
CREATE TRIGGER `before_insert_txn_rcrd` BEFORE INSERT ON `mcs_acnt_trasaction_record`
 FOR EACH ROW BEGIN
	set @debit_closing = (SELECT mcs_acnt_ledger.closing_balance from mcs_acnt_ledger where mcs_acnt_ledger.id = new.debit_ledger);
    
    set @credit_closing = (SELECT mcs_acnt_ledger.closing_balance from mcs_acnt_ledger where mcs_acnt_ledger.id = new.credit_ledger);
    
    set new.debit_closing = @debit_closing + new.amount;
    set new.credit_closing = @credit_closing - new.amount;
    
    update mcs_acnt_ledger set mcs_acnt_ledger.closing_balance = new.debit_closing where mcs_acnt_ledger.id = new.debit_ledger;
    
    update mcs_acnt_ledger set mcs_acnt_ledger.closing_balance = new.credit_closing where mcs_acnt_ledger.id = new.credit_ledger;
END
$$