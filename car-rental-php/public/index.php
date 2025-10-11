<?php
// Front controller
session_start();
require_once __DIR__ . '/../app/Core/Autoloader.php';
require_once __DIR__ . '/../app/Config/env.php';
require_once __DIR__ . '/../app/Core/Router.php';
require_once __DIR__ . '/../app/Core/Controller.php';
require_once __DIR__ . '/../app/Core/View.php';
require_once __DIR__ . '/../app/Config/config.php';

use App\Core\Router;

$router = new Router();

// Public routes
$router->get('/', 'HomeController@index');
$router->get('/cars', 'CarController@index');
$router->get('/cars/view', 'CarController@view');
$router->get('/booking', 'BookingController@create');
$router->post('/booking', 'BookingController@store');
$router->get('/payment/checkout', 'PaymentController@checkout');
$router->post('/payment/confirm', 'PaymentController@confirm');
$router->post('/payment/confirm-manual', 'PaymentController@confirmManual');
$router->get('/payment/simulated', 'PaymentController@simulated');
$router->get('/payment/success', 'PaymentController@success');

// Auth routes
$router->get('/login', 'AuthController@showLogin');
$router->post('/login', 'AuthController@login');
$router->get('/register', 'AuthController@showRegister');
$router->post('/register', 'AuthController@register');
$router->get('/logout', 'AuthController@logout');

// Admin routes
$router->get('/admin', 'AdminController@index');
$router->get('/admin/cars', 'AdminCarController@index');
$router->post('/admin/cars', 'AdminCarController@store');
$router->post('/admin/cars/update', 'AdminCarController@update');
$router->post('/admin/cars/delete', 'AdminCarController@delete');
$router->get('/admin/bookings', 'AdminBookingController@index');
$router->post('/admin/bookings/update-status', 'AdminBookingController@updateStatus');
$router->get('/admin/payments', 'AdminPaymentController@index');

// Webhooks
$router->post('/webhooks/paymongo', 'WebhookController@paymongo');
$router->post('/webhooks/stripe', 'WebhookController@stripe');
$router->post('/webhooks/paypal', 'WebhookController@paypal');

$router->dispatch();
