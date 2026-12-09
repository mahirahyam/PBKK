<?php
use CodeIgniter\Router\RouteCollection;
/** @var RouteCollection $routes */
$routes->get('/', 'Tiketin::home');
$routes->get('events','Tiketin::home');
$routes->get('events/(:segment)','Tiketin::event/$1');
$routes->get('login','Tiketin::login');
$routes->get('register','Tiketin::register');
$routes->post('auth/login','Tiketin::authenticate');
$routes->post('auth/register','Tiketin::signup');
$routes->post('logout','Tiketin::logout');
$routes->get('dashboard','Tiketin::dashboard');
$routes->get('customer/dashboard','Tiketin::dashboard');
$routes->get('customer/bookings','Tiketin::bookings');
$routes->post('customer/bookings','Tiketin::book');
$routes->post('customer/payments/(:num)','Tiketin::pay/$1');
$routes->get('customer/tickets','Tiketin::tickets');
$routes->get('manage/events','Tiketin::manage');
$routes->get('admin/dashboard','Tiketin::manage');
$routes->get('admin/events','Tiketin::manage');
$routes->post('manage/events','Tiketin::saveEvent');
$routes->get('manage/events/(:num)/tickets','Tiketin::manageTickets/$1');
$routes->post('manage/events/(:num)/tickets','Tiketin::saveTicket/$1');
$routes->get('admin/users','Tiketin::users');
$routes->post('admin/users/(:num)','Tiketin::saveUser/$1');
$routes->get('checkin','Tiketin::checkin');
$routes->post('checkin','Tiketin::validateTicket');
$routes->get('admin/reports','Tiketin::reports');
