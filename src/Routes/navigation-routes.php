<?php


// Public Status Viewing
$router->get('/view-public-status', function () {
    require('../templates/public-pages/service-status.php');
});


// Login
$router->get('/login', function () {
    AuthMiddleware::AlreadyLoggedIn();
    require('../templates/auth-pages/login-page.php');
});


// Logout
$router->get('/logout', function () {
    AuthMiddleware::logout();
});


// Dashboard
$router->get('/', function () {
    AuthMiddleware::checkLogin();
    require('../templates/dashboard-pages/index.php');
});


$router->get('/api-service/manage', function () {
    AuthMiddleware::checkLogin();
    require('../templates/api-service-pages/index.php');
});

$router->get('/hosts/manage', function () {
    AuthMiddleware::checkLogin();
    require('../templates/host-pages/index.php');
});


$router->get('/api-service/add', function () {
    AuthMiddleware::checkLogin();
    require('../templates/api-service-pages/add-api-service.php');
});

$router->get('/api-service/add', function () {
    AuthMiddleware::checkLogin();
    require('../templates/api-service-pages/add-api-service.php');
});

$router->get('/hosts/add', function () {
    AuthMiddleware::checkLogin();
    require('../templates/host-pages/add-host.php');
});



$router->get('/host/edit/{host_id}', function ($host_id) {
    AuthMiddleware::checkLogin();
    require('../templates/host-pages/edit-host.php');
});

$router->get('/api-service/edit/{api_id}', function ($api_id) {
    AuthMiddleware::checkLogin();
    require('../templates/api-service-pages/edit-api-service.php');
});


$router->get('/monitoring-history', function () {
    AuthMiddleware::checkLogin();
    require('../templates/history-pages/index.php');
});


$router->get('/settings', function () {
    AuthMiddleware::checkLogin();
    require('../templates/settings-pages/index.php');
});


$router->get('/notification', function () {
    AuthMiddleware::checkLogin();
    require('../templates/notify-pages/index.php');
});

$router->get('/logs', function () {
    AuthMiddleware::checkLogin();
    require('../templates/log-pages/index.php');
});