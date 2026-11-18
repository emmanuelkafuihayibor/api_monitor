<?php
error_reporting(-1);
ini_set('display_errors', 'On');
ini_set('display_startup_errors', 'On');

require_once(__DIR__.'/../src/Services/Session.php');
Session::start();
require_once(__DIR__.'/../src/Routes/Routes.php');

?>