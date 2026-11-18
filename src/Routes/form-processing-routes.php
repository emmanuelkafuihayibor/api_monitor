<?php


$router->post('/process/login', function () {

    require_once __DIR__ . '/../Controllers/UserController.php';

    $controller = new UserController();

    $controller->login();

});




?>