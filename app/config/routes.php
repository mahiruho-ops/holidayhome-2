<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	http://codeigniter.com/user_guide/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
| $route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/
// $route['default_controller'] = 'User_Controller';

//$route['default_controller'] = "homeIndex";
$route['default_controller'] = "welcome";
$route['user'] = "user/home";
$route['404_override'] = 'errors/error_404';
$route['translate_uri_dashes'] = FALSE;
//  Start Frontend User  //

$route['destination'] = "user/home/destination";
// $route['hotels_list'] = "user/home/hotels_list";
$route['about'] = "user/home/about";
$route['contact'] = "user/home/contact";
$route['mybooking'] = "user/profile/my_booking";
$route['myprofile'] = "user/profile/my_profile";
$route['updateProfile/(:any)'] = "user/Profile/update_profile/$1";
$route['changePassword'] = "user/profile/change_password";
$route['forgotPassword'] = "user/profile/forgot_pass";
$route['viewBooking'] = "user/profile/view_booking_details";
// $route['booking/(:any)'] = "user/Home/booking_hotel/$1";
// $route['booking/(:any)'] = "user/Home/booking_hotel/$1";
$route['hotel'] = "user/Booking/search_hotel";
$route['search'] = "user/Booking/search";
$route['booking/hotel'] = "user/Booking/booking_hotel";
$route['checkout'] = "user/Booking/checkout";
// $route['hotels-listing/(:any)'] = "user/home/hotels_list/$1";
// $route['tour_details'] = "user/home/tour_details";
$route['hotel-detail/(:num)'] = "user/home/tour_details/$1";
// $route['hotels_grid'] = "user/home/hotels_grid";
$route['login'] = "user/home/user_login";
$route['logout'] = "user/profile/logout";
$route['query'] = "user/Query";
$route['query/reply'] ='user/Query/reply';
$route['query/view'] = "user/Query/query_view";
$route['pay/(:any)'] = "user/Booking/pay_through_link/$1";
// $route['signup'] = "user/home/user_signup";
// $route['about'] = "user/home/about";
//  End Frontend User  //
// $this->set_directory( "" );
$route['admin'] = 'welcome';
$route['admin/welcome'] = 'welcome';
$route['admin/users'] = 'auth/users';
$route['admin/create_user'] = 'auth/create_user';
$route['admin/sync_user'] = 'auth/sync_user';
$route['admin/log_files'] = 'auth/log_files';
$route['admin/users/profile/(:num)'] = 'auth/profile/$1';
$route['admin/login'] = 'auth/login';
$route['login/(:any)'] = 'auth/login/$1';
$route['admin/logout'] = 'auth/logout';
$route['logout/(:any)'] = 'auth/logout/$1';
$route['register'] = 'auth/register';
$route['forgot_password'] = 'auth/forgot_password';
$route['admin/change_password'] = 'auth/change_password';



// ===================  Start my projects

//  Start Facility  //

$route['admin/facility/add'] = "Facility_Controller/create_facility";
$route['admin/facility'] = "Facility_Controller";
$route['admin/facility/update-facility'] = 'Facility_Controller/modify_facility';
$route['admin/facility/delete-facility'] = "Facility_Controller/remove_facility";

//  End Facility  //

//  Start Category  //

$route['admin/category/add'] = "Category_Controller/create_category";
$route['admin/category'] = "Category_Controller";
$route['admin/category/update-category'] = 'Category_Controller/modify_category';
$route['admin/category/delete-category'] = "Category_Controller/remove_category";
$route['admin/category/view-category'] = 'Category_Controller/show_category';

//  End Category  //

//  Start Hotel Master  //

$route['admin/hotel/add-bed'] = "Hotel_Controller/create_bed";
$route['admin/hotel/list-bed'] = "Hotel_Controller/list_bed";
$route['admin/hotel/update-bed/(:any)'] = "Hotel_Controller/modify_bed/$1";
$route['admin/hotel/delete-bed/(:any)'] = "Hotel_Controller/remove_bed/$1";
$route['admin/hotel/add'] = "Hotel_Controller/create_hotel";
$route['admin/hotel'] = "Hotel_Controller";
$route['admin/hotel/update-hotel'] = 'Hotel_Controller/modify_hotel';
$route['admin/hotel/delete-hotel'] = "Hotel_Controller/remove_hotel";
$route['admin/hotel/view-hotel'] = "Hotel_Controller/view_hotel";
$route['admin/hotel/add-room'] = "Hotel_Controller/create_room";
$route['admin/hotel/list-room'] = "Hotel_Controller/list_room";
$route['admin/hotel/update-room'] = "Hotel_Controller/modify_room";
$route['admin/hotel/delete-room'] = "Hotel_Controller/delete_room";
$route['admin/hotel/allocate-item'] = "Hotel_Controller/itemAllocation";
$route['admin/hotel/allocation-list'] = "Hotel_Controller/allocationList";
$route['admin/hotel/allocation'] = "Hotel_Controller/allocation";
//  End Hotel Master  //


//  Start Offer Condition  //

$route['admin/offer-condition/add'] = "Offer_Condition_Controller/create_condition";
$route['admin/offer-condition'] = "Offer_Condition_Controller";
$route['admin/offer-condition/update-condition'] = "Offer_Condition_Controller/modify_condition";
$route['admin/offer-condition/delete-condition'] = "Offer_Condition_Controller/remove_condition";
$route['admin/offer-condition/view-condition'] = "Offer_Condition_Controller/view_condition";
//  End Offer Condition  //

// Start Hotel Booking //
$route['admin/booking/search'] = "Booking_Controller/search_hotel";
$route['admin/booking/extraCharge'] = "Booking_Controller/booking_extra_feature";
$route['admin/booking/EditExtraCharge/(:any)'] = "Booking_Controller/edit_booking_extra_feature/$1";
$route['admin/booking/details'] = "Booking_Controller/hotel_details";
$route['admin/booking/hotel'] = "Booking_Controller/hotel";
$route['admin/booking/step1'] = "Booking_Controller/checkout";
$route['admin/booking/finalstep'] = "Booking_Controller/final_review";
$route['admin/booking/startpayment'] = "Booking_Controller/checkout_payment";
$route['admin/booking/generate_approval_request'] = "Booking_Controller/generate_approval_request";
$route['admin/booking/list'] = "Booking_Controller/index";
$route['admin/booking/view'] = "Booking_Controller/booking_detail";
$route['admin/booking/cancel'] = "Booking_Controller/cancel_booking";
$route['admin/booking/pay'] = "Booking_Controller/pay_booking_due";
$route['admin/booking/get-paid'] = "Booking_Controller/get_booking_due_amount";
$route['admin/booking/checkin'] = "Booking_Controller/booking_checkin";
$route['admin/booking/getcheckin'] = "Booking_Controller/get_checkin";
$route['admin/booking/checkout'] = "Booking_Controller/booking_checkout";
$route['admin/booking/checkout_date'] = "Booking_Controller/checkout_date";
$route['admin/booking/invoice'] = "Booking_Controller/invoice";
$route['admin/booking/sd-adjustment'] = "Booking_Controller/caution_money_adjustment";
$route['admin/booking/update_extraCharge'] = "Booking_Controller/update_booking_extra_feature";
$route['admin/booking/incomplete'] = "Booking_Controller/incomplete_booking";
$route['admin/booking/approve'] = "Booking_Controller/approve";
$route['admin/booking/reject'] = "Booking_Controller/reject";
$route['admin/booking/booking-receipt'] = "Booking_Controller/booking_receipt";
$route['admin/booking/money-receipt'] = "Booking_Controller/money_receipt";
$route['admin/booking/modify'] = "Booking_Controller/modify";
// End Hotel Booking //

// Start Coupon //
$route['admin/coupon/list'] = "Coupon/index";
$route['admin/coupon/create'] = "Coupon/create";
$route['admin/coupon/edit'] = "Coupon/edit";
$route['admin/coupon/delete'] = "Coupon/delete";
$route['admin/coupon/view'] = "Coupon/show";
// End Coupon //

// Start Amenities //
$route['admin/amenities/add'] = "Amenities/add";
$route['admin/amenities'] = "Amenities/index";
$route['admin/amenities/edit'] = "Amenities/edit";

//  Start User Permission  //
$route['admin/user-permission/(:any)'] = "Setting/create_user_permission/$1";
$route['admin/groups'] = "Setting/groups";
$route['admin/newgroup'] = "Setting/newgroup";
$route['admin/groups/(:any)'] = "Setting/group/$1";
$route['admin/setting'] = "Setting/index/";
//  End User Permission  //

//  Start Contact  //
$route['admin/query'] = "Userquery_Controller";
$route['admin/query/reply'] = "Userquery_Controller/query_reply";
$route['admin/query/view'] = "Userquery_Controller/query_view";
$route['admin/query/close'] = "Userquery_Controller/query_close";
//  End Contactt  //


// start expenses //
$route['admin/expenses'] = "Expenses";
$route['admin/expenses/add_expense'] = "Expenses/add_expense";
$route['admin/expenses/edit_expense/(:any)'] = "Expenses/edit_expense/$1";
$route['admin/expenses/expense_note/(:any)'] = "Expenses/expense_note/$1";
$route['admin/expenses/expense_actions'] = "Expenses/expense_actions";


$route['admin/ledger/new-group'] = "Ledger/new_group";
$route['admin/ledger/groups'] = "Ledger/groups";
$route['admin/ledger/edit-group'] = "Ledger/edit_group";
$route['admin/ledger/view-group'] = "Ledger/view_group";
$route['admin/ledger/delete-group'] = "Ledger/delete_group";
$route['admin/ledger/add'] = "Ledger/add";
$route['admin/ledger/edit'] = "Ledger/edit";
$route['admin/ledger/view'] = "Ledger/view";
$route['admin/ledger'] = "Ledger/index";

$route['admin/purchases'] = "Purchase/index";
$route['admin/purchases/add'] = "Purchase/add";
$route['admin/purchases/edit'] = "Purchase/edit";


$route['contact-vendor'] = "Auth/contact_vendor";
$route['admin/vouchers/journal'] = "Vouchers/journal";
$route['admin/vouchers'] = "Vouchers/index";
$route['admin/vouchers/view'] = "Vouchers/view";


$route['admin/reports/income-expenditure'] = "reports/income_expenditure";
$route['admin/reports/receipts-payments'] = "reports/receipts_payments";
$route['admin/reports/depreciation'] = "reports/depreciation";
$route['admin/reports/balance_sheet'] = "reports/balance_sheet";

$route['admin/documents/new'] = "documents/new_document";
$route['admin/documents'] = "documents/index";
$route['admin/documents/view'] = "documents/view";
$route['admin/documents/replace'] = "documents/replace_document";

$route['admin/backup'] = "backup/db_backup";
$route['admin/restore'] = "backup/db_restore";

$route['contact-vendor'] = "Auth/contact_vendor";
