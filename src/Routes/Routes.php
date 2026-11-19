<?php 
require_once(__DIR__.'/../Middlewares/AuthMiddleware.php');

require_once(__DIR__.'/../Core/Router.php');
$router = new Router();

require_once(__DIR__.'/navigation-routes.php');

require_once(__DIR__.'/form-processing-routes.php');






$router->dispatch();
?>
