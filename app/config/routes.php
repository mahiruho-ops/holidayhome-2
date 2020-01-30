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
$route['default_controller'] = 'welcome';
$route['404_override'] = 'errors/error_404';
$route['translate_uri_dashes'] = FALSE;

$route['users'] = 'auth/users';
$route['create_user'] = 'auth/create_user';
$route['users/profile/(:num)'] = 'auth/profile/$1';
$route['login'] = 'auth/login';
$route['login/(:any)'] = 'auth/login/$1';
$route['logout'] = 'auth/logout';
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

$route['facility/add'] = "Facility_Controller/create_facility";
$route['facility'] = "Facility_Controller";
$route['facility/update-facility/(:num)'] = 'Facility_Controller/modify_facility/$1';
$route['facility/delete-facility/(:num)'] = "Facility_Controller/remove_facility/$1";

//  End Facility  //

//  Start Category  //

$route['category/add'] = "Category_Controller/create_category";
$route['category'] = "Category_Controller";
$route['category/update-category/(:num)'] = 'Category_Controller/modify_category/$1';
$route['category/delete-category/(:num)'] = "Category_Controller/remove_category/$1";

//  End Category  //

//  Start Hotel Master  //

$route['hotel/add'] = "Hotel_Controller/create_hotel";
$route['hotel'] = "Hotel_Controller";
$route['hotel/update-hotel/(:num)'] = 'Hotel_Controller/modify_hotel/$1';
$route['hotel/delete-hotel/(:num)'] = "Hotel_Controller/remove_hotel/$1";

//  End Hotel Master  //


//  Start Offer Condition  //

$route['offer-condition/add'] = "Offer_Condition_Controller/create_condition";
$route['offer-condition'] = "Offer_Condition_Controller";
$route['offer-condition/update-condition/(:any)'] = "Offer_Condition_Controller/modify_condition/$1";
$route['offer-condition/delete-condition/(:num)'] = "Offer_Condition_Controller/remove_condition/$1";
//  End Offer Condition  //

