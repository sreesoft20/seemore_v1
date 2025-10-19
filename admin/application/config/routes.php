<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');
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
| There area two reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router what URI segments to use if those provided
| in the URL cannot be matched to a valid route.
|
*/

$route['default_controller'] = "home";
$route['404_override'] = '';

$route['company_add'] = "home/company_add";
$route['register'] = "home/register";
$route['dashboard'] = "home/dashboard";
$route['roles'] = "home/roles";
$route['employee'] = "home/employee";
$route['employee_add'] = "home/employee_add";
$route['employee_add/edit/(:any)'] = "home/employee_add/edit/$1";
$route['add_booking'] = "home/add_booking";
$route['pending_booking'] = "home/pending_booking";
$route['approved_booking'] = "home/approved_booking";
$route['employee_add'] = "home/employee_add";
$route['employee_add/edit/(:any)'] = "home/employee_add/edit/$1";
$route['clients'] = "home/clients";
$route['client_add'] = "home/client_add";
$route['customer_requests'] = "home/customer_request";
$route['customer_add/edit/(:any)'] = "home/customer_add/edit/$1";
$route['customer_enquiry'] = "home/customer_enquiry";
$route['customer_enquiry/cust/(:any)'] = "home/customer_enquiry/cust/$1";
$route['customer_enquiry/emp/(:any)'] = "home/customer_enquiry/emp/$1";
$route['customer_enquiry/(:any)'] = "home/customer_enquiry/$1";
$route['customer_enquiry_add'] = "home/customer_enquiry_add";
$route['customer_enquiry_add/(:any)'] = "home/customer_enquiry_add/$1";
$route['getRankingAnalytics'] = "home/getRankingAnalytics";
$route['profile_preview/(:any)'] = "home/profile_preview/$1";

$route['daily_analytics'] = "home/daily_analytics";
$route['notes_analytics'] = "home/view_analytics";
$route['notes_preview/(:any)'] = "home/notes_preview/$1";
$route['properties'] = "home/properties";
$route['properties_add'] = "home/properties_add";
$route['properties_add/edit/(:any)'] = "home/properties_add/edit/$1";
$route['property_enquiry'] = "home/property_enquiry";
$route['category_data_entry'] = "home/category_data_entry";
$route['category_data_entry/enquiry/(:any)'] = "home/category_data_entry/enquiry/$1";
$route['category_data_entry/customer_request/(:any)'] = "home/category_data_entry/customer_request/$1";
$route['category_entry_list'] = "home/category_entry_list";
$route['category_entry_list/(:any)'] = "home/category_entry_list/$1";
$route['category_gallery'] = "home/category_gallery";
$route['paid_category_entry_list'] = "home/paid_category_entry_list";
$route['category_analytics'] = "home/category_analytics";
$route['category_analytics/(:any)'] = "home/category_analytics/$1";
$route['category_analytics/(:any)/(:any)'] = "home/category_analytics/$1/$2";
$route['category_data_entry/customer_request_email/(:any)'] = "home/category_data_entry/customer_request_email/$1";
$route['category_data_entry/customer_enquiry_email/(:any)'] = "home/category_data_entry/customer_enquiry_email/$1";
$route['customer_package_requests'] = "home/customer_package_requests";
$route['ipl_matches'] = "home/ipl_matches";
$route['daily_analytics'] = "home/daily_analytics";
$route['category_city_mapping'] = "home/category_city_mapping";
$route['category_ranking_analytics'] = "home/category_ranking_analytics";
$route['topSearch'] = "home/topSearch";
$route['topSearch/(:any)/(:any)'] = "home/topSearch/$1/$2";
$route['topSearchCSV'] = "home/topSearchCSV";

$route['ipl_matches'] = "home/iplMatches";

$route['websites'] = "home/websites";
$route['website_entry'] = "home/website_entry";
$route['website_entry/edit/(:any)'] = "home/website_entry/edit/$1";
$route['color_pallets'] = "home/color_pallets";

$route['test_upload'] = "home/test_upload";


$route['testUploads'] = "home/testUploads";
$route['testUploads/uploadData'] = "home/uploadData";


// $route['get_modules'] = "home/get_modules";
$route['login'] = "home/login";
$route['logout'] = "home/logout";



/* End of file routes.php */
/* Location: ./application/config/routes.php */