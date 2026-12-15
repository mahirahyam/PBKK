<?php
$routes->get('/', 'Home::index');
$routes->get('pdf', 'Home::pdf');
$routes->post('save', 'Home::save');
$routes->get('proof/(:num)', 'Home::proof/$1');
