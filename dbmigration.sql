
INSERT INTO `mcs_menu` (`id`, `li_class_name`, `menu_name`, `icon_class`, `active`) VALUES (NULL, 'mm_ledger', 'Ledger &amp; Ledger group', 'fa fa-cog', '1');

INSERT INTO `mcs_submenu` (`submenu_id`, `menu_id`, `li_id`, `href`, `i_class`, `submenu_name`, `status`, `page_type`, `menu_order`, `active`) VALUES (NULL, '15', 'Ledger_new_group', 'admin/ledger/new-group', 'fa fa-plus-circle', 'New Group', 'Not_Action', 'Model', '1', '1');

INSERT INTO `mcs_submenu` (`submenu_id`, `menu_id`, `li_id`, `href`, `i_class`, `submenu_name`, `status`, `page_type`, `menu_order`, `active`) VALUES (NULL, '15', 'Ledger_groups', 'admin/ledger/groups', 'fa fa-list', 'Groups', 'Not_Action', 'Page', '1', '1');

INSERT INTO `mcs_submenu` (`submenu_id`, `menu_id`, `li_id`, `href`, `i_class`, `submenu_name`, `status`, `page_type`, `menu_order`, `active`) VALUES (NULL, '15', 'Ledger_index', 'admin/ledger', 'fa fa-list', 'Ledgers', 'Not_Action', 'Page', '1', '1');

INSERT INTO `mcs_submenu` (`submenu_id`, `menu_id`, `li_id`, `href`, `i_class`, `submenu_name`, `status`, `page_type`, `menu_order`, `active`) VALUES (NULL, '15', 'Ledger_add', 'admin/ledger/add', 'fa fa-plus', 'New Ledgers', 'Not_Action', 'Page', '1', '1');

6-3-2021


INSERT INTO `mcs_menu` (`id`, `li_class_name`, `menu_name`, `icon_class`, `active`) VALUES (NULL, 'mm_purchase', 'Purchase', 'fa fa-star', '1');

INSERT INTO `mcs_submenu` (`submenu_id`, `menu_id`, `li_id`, `href`, `i_class`, `submenu_name`, `status`, `page_type`, `menu_order`, `active`) VALUES (NULL, '16', 'Purchase_index', 'admin/purchases', 'fa fa-list', 'List Purchases', 'Not_Action', 'Page', '1', '1');

INSERT INTO `mcs_submenu` (`submenu_id`, `menu_id`, `li_id`, `href`, `i_class`, `submenu_name`, `status`, `page_type`, `menu_order`, `active`) VALUES (NULL, '16', 'Purchase_add', 'admin/purchases/add', 'fa fa-plus', 'Add', 'Not_Action', 'Page', '2', '1');

ALTER TABLE `mcs_acnt_ledger_group` ADD `classification` ENUM('assets','liabilities','income','expenditure') NOT NULL AFTER `parent_ledger_group_id`;

ALTER TABLE `mcs_purchases` ADD `shipping` DOUBLE(16,2) NOT NULL AFTER `total`, ADD `discount` DOUBLE(16,2) NOT NULL AFTER `shipping`, ADD `grand_total` DOUBLE(16,2) NOT NULL AFTER `discount`;

23-3-21

ALTER TABLE `mcs_acnt_ledger` ADD `closing_balance` DOUBLE(16,2) NOT NULL AFTER `opening_balance`;

ALTER TABLE `mcs_order_ref` ADD `journal` INT NOT NULL AFTER `sale`;
UPDATE `mcs_order_ref` SET `journal` = '1' WHERE `mcs_order_ref`.`id` = 1;

INSERT INTO `mcs_menu` (`id`, `li_class_name`, `menu_name`, `icon_class`, `active`) VALUES (NULL, 'mm_vouchers', 'Voucher', 'fa fa-star', '1');

INSERT INTO `mcs_submenu` (`submenu_id`, `menu_id`, `li_id`, `href`, `i_class`, `submenu_name`, `status`, `page_type`, `menu_order`, `active`) VALUES (NULL, '17', 'vouchers_journal', 'vouchers/journal', 'fa fa-plus-circle', 'New Voucher', 'Not_Action', 'Page', '2', '1');

UPDATE `mcs_submenu` SET `href` = 'admin/vouchers/journal' WHERE `mcs_submenu`.`submenu_id` = 96;


27-3-21
ALTER TABLE `mcs_acnt_trasaction_record` ADD `debit_closing` DOUBLE(16,2) NOT NULL AFTER `amount`;
ALTER TABLE `mcs_acnt_trasaction_record` ADD `credit_closing` DOUBLE(16,2) NOT NULL AFTER `debit_closing`
31-3-21
ALTER TABLE `mcs_acnt_ledger` ADD `description` TEXT NOT NULL AFTER `closing_balance`;
ALTER TABLE `mcs_acnt_ledger` ADD `opening_balance_date` DATE NOT NULL AFTER `opening_balance`;

ALTER TABLE `mcs_facility` ADD `opening_quantity` INT NOT NULL AFTER `description`, ADD `opening_quantity_date` DATE NOT NULL AFTER `opening_quantity`, ADD `opening_quantity_value` DOUBLE(16,2) NOT NULL AFTER `opening_quantity_date`;

1-4-21
ALTER TABLE `mcs_acnt_ledger` CHANGE `ledger_name` `ledger_name` VARCHAR(500) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL;
ALTER TABLE `mcs_acnt_trasaction_record` ADD `voucher_no` VARCHAR(100) NOT NULL AFTER `txn_id`, ADD `narration` TEXT NOT NULL AFTER `voucher_no`;
2-4-21
INSERT INTO `mcs_submenu` (`submenu_id`, `menu_id`, `li_id`, `href`, `i_class`, `submenu_name`, `status`, `page_type`, `menu_order`, `active`) VALUES (NULL, '17', 'vouchers_index', 'admin/vouchers', 'fa fa-list', 'List Vouchers', 'Not_Action', 'Page', '1', '1');


8-4-21
INSERT INTO `mcs_menu` (`id`, `li_class_name`, `menu_name`, `icon_class`, `active`) VALUES (NULL, 'mm_reports', 'Reports', 'fa fa-star', '1');
INSERT INTO `mcs_submenu` (`submenu_id`, `menu_id`, `li_id`, `href`, `i_class`, `submenu_name`, `status`, `page_type`, `menu_order`, `active`) VALUES (NULL, '18', 'reports_income_expenditure', 'admin/reports/income-expenditure', 'fa fa-plus-circle', 'Income Expenditure', 'Not_Action', 'Page', '1', '1');
9-4-21
INSERT INTO `mcs_submenu` (`submenu_id`, `menu_id`, `li_id`, `href`, `i_class`, `submenu_name`, `status`, `page_type`, `menu_order`, `active`) VALUES (NULL, '18', 'reports_receipts_payments', 'admin/reports/receipts-payments', 'fa fa-plus-circle', 'Receipts Payments', 'Not_Action', 'Page', '2', '1');
12-4-21
INSERT INTO `mcs_submenu` (`submenu_id`, `menu_id`, `li_id`, `href`, `i_class`, `submenu_name`, `status`, `page_type`, `menu_order`, `active`) VALUES (NULL, '18', 'reports_depreciation', 'admin/reports/depreciation', 'fa fa-plus-circle', 'Depreciation', 'Not_Action', 'Page', '3', '1');
INSERT INTO `mcs_submenu` (`submenu_id`, `menu_id`, `li_id`, `href`, `i_class`, `submenu_name`, `status`, `page_type`, `menu_order`, `active`) VALUES (NULL, '18', 'reports_balance_sheet', 'admin/reports/balance_sheet', 'fa fa-plus-circle', 'Balance Sheet', 'Not_Action', 'Page', '3', '1');
15-4-21
UPDATE `mcs_menu` SET `active` = '0' WHERE `mcs_menu`.`id` = 13;
UPDATE `mcs_submenu` SET `submenu_name` = 'New Ledger Group' WHERE `mcs_submenu`.`submenu_id` = 90; 
UPDATE `mcs_submenu` SET `submenu_name` = 'Ledger Groups' WHERE `mcs_submenu`.`submenu_id` = 91;

INSERT INTO `mcs_menu` (`id`, `li_class_name`, `menu_name`, `icon_class`, `active`) VALUES (NULL, 'mm_documents', 'Documents', 'fa fa-star', '1');
INSERT INTO `mcs_submenu` (`submenu_id`, `menu_id`, `li_id`, `href`, `i_class`, `submenu_name`, `status`, `page_type`, `menu_order`, `active`) VALUES (NULL, '19', 'documents_index', 'admin/documents', 'fa fa-plus-circle', 'Documents', 'Not_Action', 'Page', '1', '1');
INSERT INTO `mcs_submenu` (`submenu_id`, `menu_id`, `li_id`, `href`, `i_class`, `submenu_name`, `status`, `page_type`, `menu_order`, `active`) VALUES (NULL, '19', 'documents_new_document', 'admin/documents/new', 'fa fa-plus-circle', 'New Document', 'Not_Action', 'Page', '2', '1');
19-4-21
ALTER TABLE `mcs_purchases` ADD `paid` DOUBLE(16,2) NOT NULL AFTER `grand_total`;
ALTER TABLE `mcs_booking` ADD `transfer_to_bank` BOOLEAN NOT NULL AFTER `sms_mobile`;
20-4-21
ALTER TABLE `mcs_acnt_trasaction_record` ADD `purpose` VARCHAR(100) NOT NULL AFTER `txn_date`, ADD `reference` VARCHAR(100) NOT NULL AFTER `purpose`;