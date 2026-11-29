<?php


$router->post('/process/login', function () {

    require_once __DIR__ . '/../Controllers/UserController.php';

    $controller = new UserController();

    $controller->login();
});



$router->post('/process/hosts/add', function () {

    AuthMiddleware::checkLogin();

    require_once __DIR__ . '/../Controllers/HostController.php';

    $controller = new HostController();

    $controller->addHost();
});


$router->post('/process/host/enable-or-disable', function () {

    AuthMiddleware::checkLogin();

    require_once __DIR__ . '/../Controllers/HostController.php';

    $controller = new HostController();

    $controller->enableOrDisable();
});


$router->post('/process/hosts/edit', function () {

    AuthMiddleware::checkLogin();

    require_once __DIR__ . '/../Controllers/HostController.php';

    $controller = new HostController();

    $controller->updateHost();
});


$router->post('/process/host/delete', function () {

    AuthMiddleware::checkLogin();

    require_once __DIR__ . '/../Controllers/HostController.php';

    $controller = new HostController();

    $controller->deleteHost();
});



$router->post('/process/api-service/add', function () {

    AuthMiddleware::checkLogin();

    require_once __DIR__ . '/../Controllers/ApiServiceController.php';

    $controller = new ApiServiceController();

    $controller->addApiService();
});



$router->post('/process/api-service/edit', function () {

    AuthMiddleware::checkLogin();

    require_once __DIR__ . '/../Controllers/ApiServiceController.php';

    $controller = new ApiServiceController();

    $controller->updateApiService();
});

$router->post('/process/api-service/enable-or-disable', function () {

    AuthMiddleware::checkLogin();

    require_once __DIR__ . '/../Controllers/ApiServiceController.php';

    $controller = new ApiServiceController();

    $controller->enableOrDisable();
});


$router->post('/process/api-service/delete', function () {

    AuthMiddleware::checkLogin();

    require_once __DIR__ . '/../Controllers/ApiServiceController.php';

    $controller = new ApiServiceController();

    $controller->deleteApiService();
});


$router->post('/process/load-history', function () {

    AuthMiddleware::checkLogin();

    require_once __DIR__ . '/../Controllers/RealMonitoringHistoryController.php';

    $controller = new RealMonitoringHistoryController();

    $controller->loadHistory();
});



$router->post('/process/change-username', function () {

    AuthMiddleware::checkLogin();

    require_once __DIR__ . '/../Controllers/UserController.php';

    $controller = new UserController();

    $controller->changeUsername();
});


$router->post('/process/change-password', function () {

    AuthMiddleware::checkLogin();

    require_once __DIR__ . '/../Controllers/UserController.php';

    $controller = new UserController();

    $controller->changePassword();
});


$router->post('/process/notification/enable-disable', function () {

    AuthMiddleware::checkLogin();

    require_once __DIR__ . '/../Controllers/NotifyController.php';

    $controller = new NotifyController();

    $controller->changeStatus();
});

$router->post('/process/change-main-notification-receiver', function () {

    AuthMiddleware::checkLogin();

    require_once __DIR__ . '/../Controllers/NotifyController.php';

    $controller = new NotifyController();

    $controller->changeMainReceiver();
});


$router->post('/process/change-cc-receivers', function () {

    AuthMiddleware::checkLogin();

    require_once __DIR__ . '/../Controllers/NotifyController.php';

    $controller = new NotifyController();

    $controller->changeCCReceiver();
});



$router->post('/process/save-monitoring-config', function () {

    AuthMiddleware::checkLogin();

    require_once __DIR__ . '/../Controllers/ConfigManagerController.php';

    $controller = new ConfigManagerController();

    $controller->updateMonitoringConfig();
});


$router->post('/process/save-monitoring-config', function () {

    AuthMiddleware::checkLogin();

    require_once __DIR__ . '/../Controllers/ConfigManagerController.php';

    $controller = new ConfigManagerController();

    $controller->updateMonitoringConfig();
});



$router->post('/process/clear-monitoring-history', function () {

    AuthMiddleware::checkLogin();

    require_once __DIR__ . '/../Controllers/ConfigManagerController.php';

    $controller = new ConfigManagerController();

    $controller->clearAllMonitoringHistory();
});


$router->post('/process/save-cron-config', function () {

    AuthMiddleware::checkLogin();

    require_once __DIR__ . '/../Controllers/ConfigManagerController.php';

    $controller = new ConfigManagerController();

    $controller->updateCronConfig();
});



$router->post('/process/clear-cron-log', function () {

    AuthMiddleware::checkLogin();

    require_once __DIR__ . '/../Controllers/ConfigManagerController.php';

    $controller = new ConfigManagerController();

    $controller->clearAllCronLog();
});



$router->post('/process/dashboard/duration', function () {

    AuthMiddleware::checkLogin();

    require_once __DIR__ . '/../Controllers/RealMonitoringHistoryController.php';

    $controller = new RealMonitoringHistoryController();

    $controller->setLoadRange();
});


$router->post('/process/dashboard/availability-duration', function () {

    AuthMiddleware::checkLogin();

    require_once __DIR__ . '/../Controllers/RealMonitoringHistoryController.php';

    $controller = new RealMonitoringHistoryController();

    $controller->setAvailabilityLoadRange();
});