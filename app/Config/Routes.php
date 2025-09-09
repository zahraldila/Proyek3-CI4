<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Landing / Home
$routes->get('/', 'Template::home');
$routes->get('home', 'Template::home');

// Auth
$routes->get('login',  'Session_display::index');
$routes->post('login', 'Session_create::store');
$routes->get('logout', 'Session_destroy::index');

// Data Mahasiswa
$routes->get('mhsw',           'Biodata::index');   
$routes->get('biodata',        'Biodata::index');  
$routes->get('biodata/create', 'Biodata::create');
$routes->post('biodata/store', 'Biodata::store');

// Detail mahasiswa
$routes->get('detail/(:segment)', 'Template::detail/$1');
