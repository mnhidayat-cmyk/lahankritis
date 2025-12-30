<?php
defined('BASEPATH') or exit('No direct script access allowed');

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
|	https://codeigniter.com/userguide3/general/routing.html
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
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes with
| underscores in the controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/
$route['default_controller'] = 'map';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

// ===== SETUP ROUTES (Temporary - for maintenance) =====
$route['setup-update/admin_password'] = 'SetupUpdate/admin_password';

// ===== LAHAN KRITIS ROUTES =====
// Authentication
$route['auth/login'] = 'auth/login';
$route['auth/logout'] = 'auth/logout';
$route['auth/register'] = 'auth/register';
$route['auth/forgot-password'] = 'auth/forgot_password';
$route['auth/reset-password/(:any)'] = 'auth/reset_password/$1';

// Main Map Interface
$route['map'] = 'map/index';
$route['map/data'] = 'map/get_data';
$route['map/detail/(:num)'] = 'map/view/$1';
$route['map/statistics'] = 'map/get_statistics';
$route['map/watershed/(:num)'] = 'map/get_watershed_data/$1';
$route['map/export'] = 'map/export_geojson';

// Data Management
$route['data'] = 'data/index';
$route['data/create'] = 'data/create';
$route['data/edit/(:num)'] = 'data/edit/$1';
$route['data/delete/(:num)'] = 'data/delete/$1';
$route['data/verify/(:num)'] = 'data/verify/$1';
$route['data/unverified'] = 'data/unverified';

// GeoJSON Upload
$route['upload'] = 'upload/index';
$route['upload/process'] = 'upload/process';
$route['upload/status/(:num)'] = 'upload/status/$1';
$route['upload/history'] = 'upload/history';
$route['upload/retry/(:num)'] = 'upload/retry/$1';

// REST API v1 - Authentication (harus lebih spesifik)
$route['api/v1/auth/login'] = 'api_auth/login';
$route['api/v1/auth/logout'] = 'api_auth/logout';
$route['api/v1/auth/register'] = 'api_auth/register';

// REST API v1 - Data
$route['api/v1/lahan-kritis'] = 'api/lahan_kritis_list';
$route['api/v1/lahan-kritis/(:num)'] = 'api/lahan_kritis_detail/$1';
$route['api/v1/lahan-kritis/geojson'] = 'api/lahan_kritis_geojson';
$route['api/v1/real-solo'] = 'api/real_solo_list';
$route['api/v1/konservasi-roadmap'] = 'api/konservasi_roadmap_list';

// REST API v1 - Watersheds (Wilayah Sungai)
$route['api/v1/watersheds'] = 'api/watersheds_list';
$route['api/v1/wilayah-sungai/all/boundaries'] = 'api/wilayah_sungai_all_boundaries';
$route['api/v1/wilayah-sungai/(:num)/boundary-info'] = 'api/wilayah_sungai_boundary_info/$1';
$route['api/v1/wilayah-sungai/(:num)/boundary'] = 'api/wilayah_sungai_boundary/$1';
$route['api/v1/wilayah-sungai/(:num)'] = 'api/wilayah_sungai/$1';

$route['api/v1/ws'] = 'api_wilayah_sungai/index';
$route['api/v1/ws/(:any)'] = 'api_wilayah_sungai/boundary/$1';

// REST API v1 - Lahan Kritis
$route['api/v1/lahan_kritis'] = 'api_lahan_kritis/index';
$route['api/v1/lahan_kritis/insert'] = 'api_lahan_kritis/insert';
$route['api/v1/lahan_kritis/geojson'] = 'api_lahan_kritis/geojson';
$route['api/v1/lahan_kritis/(:num)'] = 'api_lahan_kritis/show/$1';

// REST API v1 - Penghijauan (Real Solo)
$route['api/v1/penghijauan'] = 'api_penghijauan/index';
$route['api/v1/penghijauan/insert'] = 'api_penghijauan/insert';
$route['api/v1/penghijauan/geojson'] = 'api_penghijauan/geojson';
$route['api/v1/penghijauan/reverse-geocode'] = 'api_penghijauan/reverse_geocode';
$route['api/v1/penghijauan/(:num)'] = 'api_penghijauan/show/$1';

// Lahan Kritis Management
$route['lahan-kritis'] = 'lahan_kritis/index';
$route['lahan-kritis/draw'] = 'lahan_kritis/index';
$route['lahan-kritis/list'] = 'lahan_kritis/list';
$route['lahan-kritis/view/(:num)'] = 'lahan_kritis/view/$1';

// Penghijauan (Real Solo) Management
$route['penghijauan'] = 'penghijauan/index';
$route['penghijauan/draw'] = 'penghijauan/index';
$route['penghijauan/list'] = 'penghijauan/list';
$route['penghijauan/view/(:num)'] = 'penghijauan/view/$1';

// REST API v1 - Other
$route['api/v1/statistics'] = 'api/statistics';
