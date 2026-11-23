<?php
require_once(__DIR__.'/../src/Checkers/MonitoringEngine.php');

$monitor_engine = new MonitoringEngine();
$monitor_engine->test_mailer();