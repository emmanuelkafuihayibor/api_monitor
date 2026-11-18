<?php


// Public Status Viewing
$router->get('/view-public-status', function () {
    require('../templates/public-pages/service-status.php');
});


// Login
$router->get('/login', function () {
    require('../templates/auth-pages/login-page.php');
});

// Dashboard
$router->get('/', function () {
    require('../templates/dashboard-pages/index.php');
});