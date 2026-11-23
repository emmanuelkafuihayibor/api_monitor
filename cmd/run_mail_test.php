<?php
require_once(__DIR__.'/../src/Checkers/MonitoringEngine.php');

$monitor_engine = new MonitoringEngine();
$outcome = $monitor_engine->test_mailer();
print_r($outcome);