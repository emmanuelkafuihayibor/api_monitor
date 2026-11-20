<?php
require_once(__DIR__.'/../src/Checkers/MonitoringEngine.php');

$outcome = MonitoringEngine::runEngine();

print_r($outcome);