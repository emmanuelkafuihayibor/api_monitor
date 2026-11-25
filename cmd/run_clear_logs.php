<?php
require_once(__DIR__.'/../src/Controllers/ConfigManagerController.php');
$config_man_controller = new ConfigManagerController();

$config_man_controller->runClearLogsCronJob();
$config_man_controller->runClearHistoryCronJob();
