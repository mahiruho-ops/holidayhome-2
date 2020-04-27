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

$route['default_controller'] = "homeIndex";
$route['user'] = "user/home";
$route['404_override'] = 'errors/error_404';
$route['translate_uri_dashes'] = FALSE;
//  Start Frontend User  //

$route['destination'] = "user/home/destination";
// $route['hotels_list'] = "user/home/hotels_list";
$route['about'] = "user/home/about";
$route['contact'] = "user/home/contact";
$route['mybooking/(:any)'] = "user/profile/my_booking/$1";
$route['mybooking'] = "user/profile/my_booking";
$route['myprofile'] = "user/profile/my_profile";
$route['changePassword'] = "user/profile/change_password";
$route['forgotPassword'] = "user/profile/forgot_pass";
$route['viewBooking/(:any)'] = "user/profile/view_booking_details/$1";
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
$route['query/reply/(:any)/(:any)'] ='user/Query/reply/$1/$2';
$route['query/view/(:any)/(:any)'] = "user/Query/query_view/$1/$2";
// $route['signup'] = "user/home/user_signup";
// $route['about'] = "user/home/about";
//  End Frontend User  //
// $this->set_directory( "" );
$route['admin'] = 'welcome';
$route['admin/welcome'] = 'welcome';
$route['admin/users'] = 'auth/users';
$route['admin/create_user'] = 'auth/create_user';
$route['admin/users/profile/(:num)'] = 'auth/profile/$1';
$route['admin/login'] = 'auth/login';
$route['login/(:any)'] = 'auth/login/$1';
$route['admin/logout'] = 'auth/logout';
$route['logout/(:any)'] = 'auth/logout/$1';
$route['register'] = 'auth/register';
$route['forgot_password'] = 'auth/forgot_password';
$route['sales/(:num)'] = 'sales/index/$1';
$route['products/(:num)'] = 'products/index/$1';
$route['purchases/(:num)'] = 'purchases/index/$1';
$route['quotes/(:num)'] = 'quotes/index/$1';
$route['tasks/add-file/(:num)/(:num)'] = 'tasks/add_file/$1/$2';
$route['reports/all-tasks'] = 'reports/all_tasks';
$route['reports/closed-tasks'] = 'reports/closed_tasks';


// ===================  Start my projects

//  Start Facility  //

$route['admin/facility/add'] = "Facility_Controller/create_facility";
$route['admin/facility'] = "Facility_Controller";
$route['admin/facility/update-facility/(:any)'] = 'Facility_Controller/modify_facility/$1';
$route['admin/facility/delete-facility/(:any)'] = "Facility_Controller/remove_facility/$1";

//  End Facility  //

//  Start Category  //

$route['admin/category/add'] = "Category_Controller/create_category";
$route['admin/category'] = "Category_Controller";
$route['admin/category/update-category/(:any)'] = 'Category_Controller/modify_category/$1';
$route['admin/category/delete-category/(:any)'] = "Category_Controller/remove_category/$1";
$route['admin/category/view-category/(:any)'] = 'Category_Controller/show_category/$1';

//  End Category  //

//  Start Hotel Master  //

$route['admin/hotel/add-bed'] = "Hotel_Controller/create_bed";
$route['admin/hotel/list-bed'] = "Hotel_Controller/list_bed";
$route['admin/hotel/update-bed/(:any)'] = "Hotel_Controller/modify_bed/$1";
$route['admin/hotel/delete-bed/(:any)'] = "Hotel_Controller/remove_bed/$1";
$route['admin/hotel/add'] = "Hotel_Controller/create_hotel";
$route['admin/hotel'] = "Hotel_Controller";
$route['admin/hotel/update-hotel/(:any)'] = 'Hotel_Controller/modify_hotel/$1';
$route['admin/hotel/delete-hotel/(:any)'] = "Hotel_Controller/remove_hotel/$1";
$route['admin/hotel/view-hotel/(:any)'] = "Hotel_Controller/view_hotel/$1";
$route['admin/hotel/add-room/(:any)'] = "Hotel_Controller/create_room/$1";
$route['admin/hotel/list-room/(:any)'] = "Hotel_Controller/list_room/$1";
$route['admin/hotel/update-room/(:any)/(:any)'] = "Hotel_Controller/modify_room/$1/$2";
$route['admin/hotel/delete-room/(:any)/(:any)'] = "Hotel_Controller/delete_room/$1/$2";
//  End Hotel Master  //


//  Start Offer Condition  //

$route['admin/offer-condition/add'] = "Offer_Condition_Controller/create_condition";
$route['admin/offer-condition'] = "Offer_Condition_Controller";
$route['admin/offer-condition/update-condition/(:any)'] = "Offer_Condition_Controller/modify_condition/$1";
$route['admin/offer-condition/delete-condition/(:any)'] = "Offer_Condition_Controller/remove_condition/$1";
//  End Offer Condition  //

// Start Hotel Booking //
$route['admin/booking/search'] = "Booking_Controller/search_hotel";
$route['admin/booking/extraCharge/(:any)'] = "Booking_Controller/booking_extra_feature/$1";
$route['admin/booking/EditExtraCharge/(:any)'] = "Booking_Controller/edit_booking_extra_feature/$1";
$route['admin/booking/details'] = "Booking_Controller/hotel_details";
$route['admin/booking/hotel'] = "Booking_Controller/hotel";
$route['admin/booking/list'] = "Booking_Controller/index";
$route['admin/booking/view/(:any)'] = "Booking_Controller/booking_detail/$1";
$route['admin/booking/cancel/(:any)'] = "Booking_Controller/cancel_booking/$1";
$route['admin/booking/pay/(:any)/(:any)/(:any)'] = "Booking_Controller/pay_booking_due/$1/$2/$3";
$route['admin/booking/get-paid/(:any)'] = "Booking_Controller/get_booking_due_amount/$1";
$route['admin/booking/checkin/(:any)'] = "Booking_Controller/booking_checkin/$1";
$route['admin/booking/getcheckin/(:any)'] = "Booking_Controller/get_checkin/$1";
$route['admin/booking/checkout/(:any)/(:any)'] = "Booking_Controller/booking_checkout/$1/$2";
$route['admin/booking/checkout_date/(:any)/(:any)'] = "Booking_Controller/checkout_date/$1/$2";
$route['admin/booking/invoice/(:any)'] = "Booking_Controller/invoice/$1";
// End Hotel Booking //

// Start Coupon //
$route['admin/coupon/list'] = "Coupon/index";
$route['admin/coupon/create'] = "Coupon/create";
$route['admin/coupon/edit/(:any)'] = "Coupon/edit/$1";
$route['admin/coupon/delete/(:any)'] = "Coupon/delete/$1";
$route['admin/coupon/view/(:any)'] = "Coupon/show/$1";
// End Coupon //

// Start Amenities //
$route['admin/amenities/add'] = "Amenities/add";
$route['admin/amenities'] = "Amenities/index";
$route['admin/amenities/edit/(:any)'] = "Amenities/edit/$1";

//  Start User Permission  //
$route['admin/user-permission/(:any)'] = "Setting/create_user_permission/$1";
//  End User Permission  //

//  Start Contact  //
$route['admin/query'] = "Userquery_Controller";
$route['admin/query/reply/(:any)/(:any)'] = "Userquery_Controller/query_reply/$1/$2";
$route['admin/query/view/(:any)/(:any)'] = "Userquery_Controller/query_view/$1/$2";
$route['admin/query/close/(:any)/(:any)'] = "Userquery_Controller/query_close/$1/$2";
//  End Contactt  //
