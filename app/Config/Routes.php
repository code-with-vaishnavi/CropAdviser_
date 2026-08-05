<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('/about', 'Home::about');
$routes->get('/contact', 'Home::contact');
$routes->get('/register', 'Farmer::register');
$routes->post('/save-farmer', 'Farmer::save');
$routes->get('/login','Farmer::login');
$routes->post('/check-login','Farmer::checkLogin');
$routes->get('/dashboard','Dashboard::index');
$routes->get('/crop-recommendation', 'Crop::recommendation');
$routes->post('/predict', 'Crop::predict');
$routes->get('/admin/login', 'Admin::login');
$routes->get('/admin/dashboard', 'Admin::dashboard');
$routes->get('/admin/login', 'Admin::login');
$routes->post('/admin/check-login', 'Admin::checkLogin');
$routes->get('/admin/dashboard', 'Admin::dashboard');
$routes->get('/admin/logout', 'Admin::logout');
$routes->get('/password', 'Password::index');
$routes->get('/admin/farmers', 'Admin::farmers');
$routes->get('/admin/delete-farmer/(:num)', 'Admin::deleteFarmer/$1');
$routes->get('/admin/edit-farmer/(:num)', 'Admin::editFarmer/$1');
$routes->post('/admin/update-farmer/(:num)', 'Admin::updateFarmer/$1');
$routes->get('/admin/crops', 'Admin::crops');
$routes->get('/admin/add-crop', 'Admin::addCrop');
$routes->post('/admin/save-crop', 'Admin::saveCrop');
$routes->get('/admin/edit-crop/(:num)', 'Admin::editCrop/$1');
$routes->post('/admin/update-crop/(:num)', 'Admin::updateCrop/$1');
$routes->get('/admin/delete-crop/(:num)', 'Admin::deleteCrop/$1');
$routes->get('/recommendation', 'Farmer::recommendation');
$routes->post('/recommendation/result', 'Farmer::recommendResult');
$routes->get('/recommendation', 'Farmer::recommendation');
$routes->get('/login', 'Farmer::login');
$routes->post('/check-login', 'Farmer::checkLogin');

$routes->post('/admin/check-login', 'Admin::checkLogin');