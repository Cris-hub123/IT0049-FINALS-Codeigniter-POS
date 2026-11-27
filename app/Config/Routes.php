<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->addPlaceholder('recordId', '[1-9][0-9]{0,9}');
$routes->group('', ['filter' => 'guest'], static function (RouteCollection $routes): void {
    $routes->get('login', 'Auth::index');
    $routes->post('login', 'Auth::login');
});

$routes->group('', ['filter' => 'auth'], static function (RouteCollection $routes): void {
    $routes->get('/', 'Dashboard::index');
    $routes->get('dashboard', 'Dashboard::index');
    $routes->get('products', 'Products::index');
    $routes->get('products/new', 'Products::new');
    $routes->get('products/(:recordId)/edit', 'Products::edit/$1');
    $routes->get('customers', 'Customers::index');
    $routes->get('customers/new', 'Customers::new');
    $routes->get('customers/(:recordId)/edit', 'Customers::edit/$1');
    $routes->get('staff', 'Staff::index');
    $routes->get('staff/new', 'Staff::new');
    $routes->get('staff/(:recordId)/edit', 'Staff::edit/$1');
    $routes->get('products/(:recordId)', 'Products::show/$1');
    $routes->get('sales', 'Sales::index');
    $routes->get('sales/new', 'Sales::new');
    $routes->post('sales', 'Sales::create');
    $routes->get('sales/(:recordId)', 'Sales::show/$1');
    $routes->post('products', 'Products::create');
    $routes->post('products/(:recordId)/update', 'Products::update/$1');
    $routes->post('products/(:recordId)/delete', 'Products::delete/$1');
    $routes->get('customers/(:recordId)', 'Customers::show/$1');
    $routes->post('customers', 'Customers::create');
    $routes->post('customers/(:recordId)/update', 'Customers::update/$1');
    $routes->post('customers/(:recordId)/delete', 'Customers::delete/$1');
    $routes->get('staff/(:recordId)', 'Staff::show/$1');
    $routes->post('staff', 'Staff::create');
    $routes->post('staff/(:recordId)/update', 'Staff::update/$1');
    $routes->post('staff/(:recordId)/delete', 'Staff::delete/$1');
    $routes->post('logout', 'Auth::logout');
});
