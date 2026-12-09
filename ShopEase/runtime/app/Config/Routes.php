<?php
use CodeIgniter\Router\RouteCollection;
/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('products', 'Products::index');
$routes->get('products/category/(:segment)', 'Products::category/$1');
$routes->get('products/(:num)', 'Products::detail/$1');
$routes->get('about', 'Home::about');
$routes->get('contact', 'Home::contact');
foreach (['products','employees'] as $resource) {
    $routes->get('manage/'.$resource, 'Manage::index/'.$resource);
    $routes->get('manage/'.$resource.'/new', 'Manage::form/'.$resource);
    $routes->get('manage/'.$resource.'/(:num)/edit', 'Manage::form/'.$resource.'/$1');
    $routes->post('manage/'.$resource.'/save', 'Manage::save/'.$resource, ['filter'=>'csrf']);
    $routes->post('manage/'.$resource.'/(:num)/save', 'Manage::save/'.$resource.'/$1', ['filter'=>'csrf']);
    $routes->post('manage/'.$resource.'/(:num)/delete', 'Manage::delete/'.$resource.'/$1', ['filter'=>'csrf']);
}
