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
$route['about'] = "home/about";
$route['news'] = "home/news";
$route['politics'] = "home/politics";
$route['mla-list'] = "home/mla_list";
$route['tn-collectors'] = "home/collectors_list";
$route['news-list'] = "home/news_list";
$route['news-view/(:any)'] = "home/news_view/$1";
$route['404'] = "home/not_found";
// $route['ad_page'] = "home/ad_page";


/* Construction */

$route['construction'] = "home/construction";

$route['building-material-suppliers'] = "home/construction_category_cities/building_material_suppliers";
$route['building-material-suppliers-list-in-(:any)'] = "home/construction_category/building_material_suppliers/$1";
$route['(:any)-building-material-suppliers-in-(:any)']="home/construction_category_view/building_material_suppliers/$1/$2";

$route['electricians'] = "home/construction_category_cities/electricians";
$route['electricians-list-in-(:any)'] = "home/construction_category/electricians/$1";
$route['(:any)-electricians-in-(:any)']="home/construction_category_view/electricians/$1/$2";

$route['painters'] = "home/construction_category_cities/painters";
$route['painters-list-in-(:any)'] = "home/construction_category/painters/$1";
$route['(:any)-painters-in-(:any)']="home/construction_category_view/painters/$1/$2";

$route['plumbers'] = "home/construction_category_cities/plumbers";
$route['plumbers-list-in-(:any)'] = "home/construction_category/plumbers/$1";
$route['(:any)-plumbers-in-(:any)']="home/construction_category_view/plumbers/$1/$2";

$route['building-design-planners'] = "home/construction_category_cities/building_design_planners";
$route['building-design-planners-list-in-(:any)'] = "home/construction_category/building_design_planners/$1";
$route['(:any)-building-design-planners-in-(:any)']="home/construction_category_view/building_design_planners/$1/$2";


$route['profile/(:any)'] = "home/profile/$1";


$route['healthcare'] = "home/healthcare";
$route['hospitals'] = "home/healthcare_category_cities/hospitals";
$route['hospital-list-in-(:any)'] = "home/healthcare_category/hospitals/$1";
$route['(:any)-address-in-(:any)'] = "home/healthcare_category_view/hospitals/$1/$2";
$route['medicals'] = "home/healthcare_category_cities/medicals";
$route['medicals-list-in-(:any)'] = "home/healthcare_category/medicals/$1";
$route['(:any)-contact-details-in-(:any)'] = "home/healthcare_category_view/medicals/$1/$2";
$route['lab-centers'] = "home/healthcare_category_cities/lab_centers";
$route['lab-centers-list-in-(:any)'] = "home/healthcare_category/lab_centers/$1";
$route['(:any)-lab-centers-in-(:any)'] = "home/healthcare_category_view/lab_centers/$1/$2";



$route['wedding'] = "home/wedding";
$route['beauty-parlour'] = "home/wedding_category_cities/beauty_parlours";
$route['beauty-parlour-list-in-(:any)'] = "home/wedding_category/beauty_parlours/$1";
$route['(:any)-beauty-parlour-in-(:any)']="home/wedding_category_view/beauty_parlours/$1/$2";
$route['catering-services'] = "home/wedding_category_cities/catering_services";
$route['catering-services-list-in-(:any)'] = "home/wedding_category/catering_services/$1";
$route['(:any)-catering-services-in-(:any)']="home/wedding_category_view/catering_services/$1/$2";
$route['covering-jewellery-shops'] = "home/wedding_category_cities/covering_jewellery_shops";
$route['covering-jewellery-shops-list-in-(:any)'] = "home/wedding_category/covering_jewellery_shops/$1";
$route['(:any)-covering-jewellery-shops-in-(:any)']="home/wedding_category_view/covering_jewellery_shops/$1/$2";
$route['marriage-decorators'] = "home/wedding_category_cities/marriage_decorators";
$route['marriage-decorators-list-in-(:any)'] = "home/wedding_category/marriage_decorators/$1";
$route['(:any)-marriage-decorators-in-(:any)']="home/wedding_category_view/marriage_decorators/$1/$2";
$route['marriage-halls'] = "home/wedding_category_cities/marriage_halls";
$route['marriage-halls-list-in-(:any)'] = "home/wedding_category/marriage_halls/$1";
$route['(:any)-marriage-halls-in-(:any)']="home/wedding_category_view/marriage_halls/$1/$2";
$route['matiromony-services'] = "home/wedding_category_cities/matiromony_services";
$route['matiromony-services-list-in-(:any)'] = "home/wedding_category/matiromony_services/$1";
$route['(:any)-matiromony-services-in-(:any)']="home/wedding_category_view/matiromony_services/$1/$2";
$route['photography'] = "home/wedding_category_cities/photography";
$route['photography-list-in-(:any)'] = "home/wedding_category/photography/$1";
$route['(:any)-photography-in-(:any)']="home/wedding_category_view/photography/$1/$2";
$route['cabs'] = "home/wedding_category_cities/cabs";
$route['cabs-list-in-(:any)'] = "home/wedding_category/cabs/$1";
$route['(:any)-cabs-in-(:any)']="home/wedding_category_view/cabs/$1/$2";
$route['astrologers'] = "home/wedding_category_cities/astrologers";
$route['astrologers-list-in-(:any)'] = "home/wedding_category/astrologers/$1";
$route['(:any)-astrologers-in-(:any)']="home/wedding_category_view/astrologers/$1/$2";
$route['furniture-dealers'] = "home/wedding_category_cities/furniture_dealers";
$route['furniture-dealers-list-in-(:any)'] = "home/wedding_category/furniture_dealers/$1";
$route['(:any)-furniture-dealers-in-(:any)']="home/wedding_category_view/furniture_dealers/$1/$2";
$route['readymade-shops'] = "home/wedding_category_cities/readymade_shops";
$route['readymade-shops-list-in-(:any)'] = "home/wedding_category/readymade_shops/$1";
$route['(:any)-readymade-shops-in-(:any)']="home/wedding_category_view/readymade_shops/$1/$2";

$route['banks'] = "home/banks";
$route['banks/(:any)-branch-in-(:any)'] = "home/bank_branches_view/$1/$2";
$route['banks/(:any)-in-(:any)'] = "home/bank_branches/$1/$2";
$route['banks/(:any)'] = "home/bank_cities/$1";

$route['schools'] = "home/school_cities";
$route['schools-list-in-(:any)/(:any)/(:any)'] = "home/schools/$1/$2/$3";
$route['schools-list-in-(:any)/(:any)'] = "home/school_cities/$1/$2";
$route['schools-list-in-(:any)'] = "home/school_cities/$1";
$route['(:any)-school-in-(:any)'] = "home/school_view/$1/$2";

// $route['electricians'] = "home/electricians_cities";
// $route['electricians-list-in-(:any)'] = "home/electricians/$1";
// $route['(:any)-electricians-in-(:any)']="home/electricians_view/$1/$2";
// $route['painters'] = "home/painters_cities";
// $route['painters-list-in-(:any)'] = "home/painters/$1";
// $route['(:any)-painters-in-(:any)']="home/painters_view/$1/$2";
// $route['plumbers'] = "home/plumbers_cities";
// $route['plumbers-list-in-(:any)'] = "home/plumbers/$1";
// $route['(:any)-plumbers-in-(:any)']="home/plumbers_view/$1/$2";

/* Construction */



// $route['hospitals'] = "home/hospital_cities";
// $route['wedding'] = "home/healthcare";
// $route['medicals'] = "home/medical_cities";
// $route['medicals-list-in-(:any)'] = "home/medicals/$1";
// $route['(:any)-medical-in-(:any)'] = "home/medical_view/$1/$2";
// $route['lab-centers'] = "home/lab_centers_cities";
// $route['lab-centers-list-in-(:any)'] = "home/lab_centers/$1";
// $route['(:any)-lab-centers-in-(:any)'] = "home/lab_centers_view/$1/$2";
// $route['hospital-list-in-(:any)'] = "home/hospitals/$1";
// $route['(:any)-hospital-in-(:any)'] = "home/hospital_view/$1/$2";

/* Healthcare */

/*wedding */

// $route['wedding'] = "home/wedding";
// $route['beauty-parlour'] = "home/beauty_parlours_cities";
// $route['beauty-parlour-list-in-(:any)'] = "home/beauty_parlours/$1";
// $route['(:any)-beauty-parlour-in-(:any)']="home/beauty_parlours_view/$1/$2";
// $route['catering-services'] = "home/catering_services_cities";
// $route['catering-services-list-in-(:any)'] = "home/catering_services/$1";
// $route['(:any)-catering-services-in-(:any)']="home/catering_services_view/$1/$2";
// $route['covering-jewellery-shops'] = "home/covering_jewellery_shops_cities";
// $route['covering-jewellery-shops-list-in-(:any)'] = "home/covering_jewellery_shops/$1";
// $route['(:any)-covering-jewellery-shops-in-(:any)']="home/covering_jewellery_shops_view/$1/$2";
// $route['marriage-decorators'] = "home/marriage_decorators_cities";
// $route['marriage-decorators-list-in-(:any)'] = "home/marriage_decorators/$1";
// $route['(:any)-marriage-decorators-in-(:any)']="home/marriage_decorators_view/$1/$2";
// $route['marriage-halls'] = "home/marriage_halls_cities";
// $route['marriage-halls-list-in-(:any)'] = "home/marriage_halls/$1";
// $route['(:any)-marriage-halls-in-(:any)']="home/marriage_halls_view/$1/$2";
// $route['matiromony-services'] = "home/matiromony_services_cities";
// $route['matiromony-services-list-in-(:any)'] = "home/matiromony_services/$1";
// $route['(:any)-matiromony-services-in-(:any)']="home/matiromony_services_view/$1/$2";
// $route['photography'] = "home/photography_cities";
// $route['photography-list-in-(:any)'] = "home/photography/$1";
// $route['(:any)-photography-in-(:any)']="home/photography_view/$1/$2";

/* wedding */

$route['preview-download'] = "home/preview_download";
$route['remove-notes'] = "home/remove_notes";
$route['finance'] = "home/finance";
$route['nifty'] = "home/nifty_sensex/nifty";
$route['sensex'] = "home/nifty_sensex/sensex";
$route['petrol-rate-in-tamilnadu'] = "home/petrol_city_wise_rates/petrol";
$route['diesel-rate-in-tamilnadu'] = "home/petrol_city_wise_rates/diesel";
$route['gold-rate-in-tamilnadu'] = "home/gold_silver_city_wise_rates/gold";
$route['silver-rate-in-tamilnadu'] = "home/gold_silver_city_wise_rates/silver";
$route['properties'] = "home/properties";
$route['properties-list-in-(:any)'] = "home/properties/$1";
$route['properties/(:any)/(:any)'] = "home/properties_view/$1/$2";
$route['pricing'] = "home/pricing";
$route['sports/cricket/ipl'] = "home/ipl";
$route['sports/cricket/ipl/cricket-ipl-t20-live-2025/(:any)'] = "home/ipllive/$1";
$route['online-ads-in-tamilnadu'] = "home/online_ads";


$route['sitemap'] = "home/sitemaps";
$route['sitemap/(:any)'] = "home/sitemaps/$1";

$route['404_override'] = 'home/not_found';


/* End of file routes.php */
/* Location: ./application/config/routes.php */