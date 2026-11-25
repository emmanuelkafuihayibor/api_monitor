<?php
require_once(__DIR__.'/../src/Checkers/MonitoringEngine.php');
require_once(__DIR__.'/../src/Controllers/CronJobLogController.php');

$monitor_engine = new MonitoringEngine();
$outcome = $monitor_engine->runEngine();

$cron_job_controller = new CronJobLogController();
$cron_job_controller->writeToLog($outcome);


// print_r($outcome);