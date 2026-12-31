<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// 1. Public Home Page first
$routes->get('/', 'WishlistController::home');
$routes->get('home', 'WishlistController::home');

// 2. Auth Routes
$routes->get('signin', 'AuthController::signin');
$routes->post('signin', 'AuthController::auth');
$routes->get('signup', 'AuthController::signup');
$routes->post('form-submit', 'AuthController::store');
$routes->get('logout', 'AuthController::logout');

// 3. Wishlist Routes
$routes->get('wishlist', 'WishlistController::WishList');
$routes->post('wishlist-add', 'WishlistController::add');
$routes->post('wishlist/remove/(:num)', 'WishlistController::remove/$1');

$routes->post('wishlist/toggle', 'WishlistController::toggle');

$routes->get('' ,'AddtocartController::');


