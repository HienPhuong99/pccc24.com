<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
// Admin Route
$routes->get('admin/login', 'Admin\AuthController::login');
$routes->post('admin/login', 'Admin\AuthController::saveLogin');

$routes->group('admin', ['filter' => 'auth-admin', 'namespace' => 'App\Controllers\Admin'], static function ($routes) {
    $routes->get('/', 'AdminController::index');
    $routes->get('logout', 'AuthController::logout');
    $routes->resource('categories', ['controller' => 'CategoryController']);
    $routes->resource('products', ['controller' => 'ProductController']);
    $routes->resource('services', ['controller' => 'ServiceController']);
    $routes->resource('page-types', ['controller' => 'PageTypeController']);
    $routes->resource('pages', ['controller' => 'PageController']);
    $routes->resource('articles', ['controller' => 'ArticleController']);
    $routes->resource('photos', ['controller' => 'PhotoController']);
    $routes->resource('policies', ['controller' => 'PolicyController']);
    $routes->resource('sliders', ['controller' => 'SliderController']);
    $routes->resource('settings', ['controller' => 'SettingController']);
    $routes->resource('product-policies', ['controller' => 'ProductPolicyController']);
    $routes->resource('product-policy-products', ['controller' => 'ProductPolicyProductController']);
    $routes->resource('properties', ['controller' => 'PropertyController']);
    $routes->resource('product-properties', ['controller' => 'ProductPropertyController']);
    $routes->resource('supports', ['controller' => 'SupportController']);
    $routes->resource('service-types', ['controller' => 'ServiceTypeController']);
});

// V1
$routes->group('v1', ['namespace' => 'App\Controllers\V1'], static function ($routes) {
    $routes->get('categories', 'CategoryController::index');
    $routes->get('products/(:num)', 'ProductController::show/$1');
    $routes->get('supports', 'SupportController::index', ['as' => 'v1.supports.index']);
});

$routes->get('sitemap.xml', 'SeoController::sitemap');
$routes->get('llms.txt', 'SeoController::llms');

$routes->get('/', 'HomeController::index');
$routes->get('/contacts', 'HomeController::contact');
$routes->get('/pages/type/(:segment)', 'PageController::category/$1', ['as' => "pages.category"]);
$routes->get('/pages/(:segment)', 'PageController::show/$1', ['as' => "pages.show"]);
$routes->addRedirect('pages/(:segment)/(:any)', 'pages/$1', 301); // địa chỉ cũ có phần thừa phía sau
$routes->get('/san-pham', 'ProductController::index', ['as' => "products.index"]);
$routes->get('/san-pham/tim-kiem', 'ProductController::search', ['as' => "products.search"]);
$routes->get('/san-pham/(:segment)/(:num)', 'ProductController::show/$1/$2', ['as' => "products.show"]);
$routes->get('/san-pham/(:segment)', 'CategoryController::show/$1', ['as' => "categories.show"]);

//Dịch vụ
$routes->get('/dich-vu', 'ServiceController::index', ['as' => 'services.index']);
$routes->get('/dich-vu/(:segment)/(:num)', 'ServiceController::show/$1/$2', ['as' => 'services.show']);
$routes->get('/dich-vu/(:segment)', 'ServiceController::category/$1', ['as' => 'services.category']);
// tin tuc
$routes->get('/tin-tuc', 'ArticleController::index', ['as' => 'articles.index']);
$routes->get('/tin-tuc/(:segment)/(:num)', 'ArticleController::show/$1/$2', ['as' => 'articles.show']);


$routes->set404Override('App\Controllers\ErrorController::index');
