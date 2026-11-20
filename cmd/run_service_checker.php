<?php
require_once(__DIR__.'/../src/Checkers/MonitoringEngine.php');

$outcome = MonitoringEngine::curl_request_runner();

print_r($outcome);