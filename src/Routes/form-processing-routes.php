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