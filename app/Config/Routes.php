<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'AuthController::signin');
$routes->post('signin','AuthController::auth');

$routes->get('home','WishlistController::home');
$routes->get('wishlist' , 'WishlistController::WishList');
$routes->post('wishlist-add' , 'WishlistController::add');
$routes->post('wishlist/remove/(:num)', 'WishlistController::remove/$1');

$routes->get('signup', 'AuthController::signup');
$routes->post('form-submit','AuthController::store');



