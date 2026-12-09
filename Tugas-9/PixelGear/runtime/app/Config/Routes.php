<?php
use CodeIgniter\Router\RouteCollection;
$routes->group('', ['filter' => 'csrf'], static function ($routes) {
$routes->get('/', 'Portal::index');
$routes->match(['get','post'],'login','Portal::login');
$routes->match(['get','post'],'register','Portal::register');
$routes->post('logout','Portal::logout');
$routes->get('manage/(:segment)','Portal::manage/$1');
$routes->post('save/(:segment)','Portal::save/$1');
$routes->post('delete/(:segment)/(:num)','Portal::delete/$1/$2');
$routes->post('cart/(:num)','Portal::cart/$1');
$routes->post('checkout','Portal::checkout');
$routes->post('order/(:num)','Portal::order/$1');

});
