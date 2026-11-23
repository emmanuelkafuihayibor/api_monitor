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



$router->get('/history/export-data/{api_service_id}', function ($api_service_id) {
    AuthMiddleware::checkLogin();
    require_once __DIR__ . '/../Core/CSVExporter.php';
    require_once(__DIR__.'/../Controllers/RealMonitoringHistoryController.php');

    $real_mon_hist = new RealMonitoringHistoryController();
    $all_hist = $real_mon_hist->find_particular_column('api_service_id', $api_service_id);

    // print_r($all_hist);
    // die();

    $file_name = $_SESSION['monitoring_history']['api_service_details']['name'] . date('Y-m-d H:i:s');


    $record = [
        'header' => ['ID', 'API SERVICE ID','Checked At','HTTP CODE', 'Response Time (ms)','Status', 'Message','Response Body', 'Value Exists', 'Error Message'],
           'data' => $all_hist,
           'filename' => $file_name
        ];

    CSVExporter::export($record);
});
