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
    $routes->resource('users', ['controller' => 'UserController']);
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
    $routes->post('carts', 'CartController::create', ['as' => 'v1.carts.store']);
    $routes->get('supports', 'SupportController::index', ['as' => 'v1.supports.index']);
});

$routes->get('/', 'HomeController::index',);
$routes->get('/contacts', 'HomeController::contact');
$routes->get('/pages/type/(:any)', 'PageController::category/$1', ['as' => "pages.category"]);
$routes->get('/pages/(:any)', 'PageController::show/$1', ['as' => "pages.show"]);
$routes->get('/san-pham', 'ProductController::index', ['as' => "products.index"]);
$routes->get('/san-pham/tim-kiem', 'ProductController::search', ['as' => "products.search"]);
$routes->get('/san-pham/(:any)/(:num)', 'ProductController::show/$1/$2', ['as' => "products.show"]);
$routes->get('/san-pham/(:any)', 'CategoryController::show/$1', ['as' => "categories.show"]);

//Dịch vụ
$routes->get('/dich-vu', 'ServiceController::index', ['as' => 'services.index']);
$routes->get('/dich-vu/(:any)/(:num)', 'ServiceController::show/$1/$2', ['as' => 'services.show']);
$routes->get('/dich-vu/(:any)', 'ServiceController::category/$1', ['as' => 'services.category']);
// tin tuc
$routes->get('/tin-tuc', 'ArticleController::index', ['as' => 'articles.index']);
$routes->get('/tin-tuc/(:any)/(:num)', 'ArticleController::show/$1/$2', ['as' => 'articles.show']);


$routes->get('/(:segment)', 'PageTypeController::show/$1', ['as' => "page-types.show"]);
