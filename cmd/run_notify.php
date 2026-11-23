<?php
require_once(__DIR__ . '/../src/Checkers/MonitoringEngine.php');
require_once(__DIR__ . '/../src/Controllers/IncidentController.php');
require_once(__DIR__ . '/../src/Controllers/RealMonitoringHistoryController.php');
require_once(__DIR__ . '/../src/Controllers/ApiServiceController.php');
require_once(__DIR__ . '/../src/Controllers/NotifyController.php');


$monitor_engine = new MonitoringEngine();
$incident_controller = new IncidentController();

$notify_controller = new NotifyController();
$notify_config = $notify_controller->find_all()[0];


$all_incidents = $incident_controller->query_engine("SELECT * FROM $incident_controller->table WHERE system_processed = :decide", ['decide' => 0])->fetchAll(PDO::FETCH_ASSOC);
// print_r($all_incidents);


foreach ($all_incidents as $an_incident) {
     $real_monitoring_controller = new RealMonitoringHistoryController();
     $api_service_controller = new ApiServiceController();

     $found_monitoring_rec = $real_monitoring_controller->find_by_id($an_incident['real_monitoring_history_id'])[0];
     $found_service = $api_service_controller->find_by_id($found_monitoring_rec['api_service_id'])[0];

     $data = [
          'main_receiver' => $notify_config['main_receiver'],
          'cc_receiver' => $notify_config['cc_receiver'],
          'service_name' => $found_service['name'],
          'service_url' => $found_service['url'],
          'response_time_ms' => $found_monitoring_rec['response_time_ms'],
          'http_code' => $found_monitoring_rec['http_code'],
          'checked_at' => $found_monitoring_rec['checked_at'],
          'dashboard_url' => DASHBOARD_URL

     ];

     if ($an_incident['status'] == 'SERVICE-UP') {

          if ($notify_config['status'] == '1') {
               $monitor_engine->NotifyServiceUp($data);
          }
          $incident_controller->process($an_incident['id']);
     }


     if ($an_incident['status'] == 'SERVICE-DOWN') {

          if ($notify_config['status'] == '1') {
               $monitor_engine->NotifyServiceDown($data);
          }
          $incident_controller->process($an_incident['id']);
     }
}
