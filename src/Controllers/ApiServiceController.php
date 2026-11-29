<?php
require_once(__DIR__ . '/../Models/ApiService.php');
require_once(__DIR__ . '/../Core/CSRF.php');
require_once(__DIR__.'/../Controllers/MonitoringHistoryController.php');
require_once(__DIR__.'/../Controllers/RealMonitoringHistoryController.php');


class ApiServiceController extends ApiService
{

   public $online = [];
   public $slow = [];
   public $failed = [];
   public $unknown = [];


    public static function get_status_color($rec)
    {

        if ($rec["current_status"] === "ONLINE") {
            return ["class" => "success", "color" => "green"];
        }

        if ($rec["current_status"] === "SLOW") {
            return ["class" => "warning", "color" => "yellow"];
        }


        if ($rec["current_status"] === "FAILED") {
            return ["class" => "danger", "color" => "red"];
        }

        if ($rec["current_status"] === "UNKNOWN") {
            return ["class" => "secondary", "color" => "grey"];
        }
    }

    public function all_api_services(){

       $data = [];

        $all_api_service = $this->find_all();
       
        foreach($all_api_service as $api_service){
            $monitoring_history_controller = new MonitoringHistoryController();
            $real_monitoring_history_controller = new RealMonitoringHistoryController();
            
           $mon_history = $real_monitoring_history_controller->currentMonitoringData($api_service['id']);
           $last_successful_check = $real_monitoring_history_controller->lastSuccessfulCheck($api_service['id']);
           $last_detected_failure = $real_monitoring_history_controller->lastDetectedFailure($api_service['id']);
           $average_response_time = $real_monitoring_history_controller->averageResponseTime($api_service['id']);
           $availability = $real_monitoring_history_controller->availability($api_service['id']);
           $hour = $real_monitoring_history_controller->availability($api_service['id'], "-1 days");
           $availability = "(7Days {$availability} | 24H {$hour})";
           $ssl_rem_days = $real_monitoring_history_controller->lastSSLData($api_service['id']);

        //    populate dashboard cards
     
        if($mon_history == 'UNKNOWN'){
            $this->unknown[] =  "unknown";
         }else{

         if($mon_history['status'] == 'ONLINE'){
            $this->online[] = $mon_history;
         }

          if($mon_history['status'] == 'SLOW'){
            $this->slow[] = $mon_history;
         }

          if($mon_history['status'] == 'FAILED'){
            $this->failed[] = $mon_history;
         }

         }

         


        //    print_r($mon_history);

            $data[] = [
                "id" => $api_service['id'],
                "api_service_name" => $api_service['name'],
                "current_status" => ($mon_history == "UNKNOWN" ? $mon_history : $mon_history['status']),
                "last_successful_check" => ($mon_history == "UNKNOWN" ? "NA" : $last_successful_check),
                "last_detected_failure" => ($mon_history == "UNKNOWN" ? "NA" : $last_detected_failure),
                "average_response_time" => ($mon_history == "UNKNOWN" ? "NA" : $average_response_time),
                "availability_percentage" => ($mon_history == "UNKNOWN" ? "NA" : $availability),
                "recent_result" => ($mon_history == "UNKNOWN" ? "NA" : $mon_history['message']),
                "ssl_rem_days" => $ssl_rem_days,
            ];
        }

        // print_r($all_api_service);

        return ['data' => $data, 'online' => count($this->online), 'failed' => count($this->failed), 'slow' => count($this->slow), 'unknown' => count($this->unknown)];


        
    }



    public function addApiService()
    {

        CSRF::validateCsrfToken();
        $name = trim($_POST['name']);
        $description = trim($_POST['description']);
        $url = trim($_POST['url']);
        $http_method = trim($_POST['http_method']);
        $expected_http_code = trim($_POST['expected_http_code']);
        $timeout_seconds = trim($_POST['timeout_seconds']);
        $check_interval_seconds = trim($_POST['check_interval_seconds']);
        $warning_threshold_ms = trim($_POST['warning_threshold_ms']);
        $value_exits = trim($_POST['value_exists']);


        $this->setName($name);
        $this->setDescription($description);
        $this->setURL($url);
        $this->setHttpMethod($http_method);
        $this->setExpectedHttpCode($expected_http_code);
        $this->setTimeOutSeconds($timeout_seconds);
        $this->setCheckIntervalSeconds($check_interval_seconds);
        $this->setWarningThresholdMs($warning_threshold_ms);
        $this->setValueExists($value_exits);



        if ($this->save()) {
            message("API service created", "success");
            redirect('/api-service/manage');
        } else {
            redirect('/api-service/add');
        }
    }



    public function updateApiService()
    {

        CSRF::validateCsrfToken();
        $name = trim($_POST['name']);
        $description = trim($_POST['description']);
        $url = trim($_POST['url']);
        $http_method = trim($_POST['http_method']);
        $expected_http_code = trim($_POST['expected_http_code']);
        $timeout_seconds = trim($_POST['timeout_seconds']);
        $check_interval_seconds = trim($_POST['check_interval_seconds']);
        $warning_threshold_ms = trim($_POST['warning_threshold_ms']);

        $api_id = trim($_POST['api_id']);

        $value_exits = trim($_POST['value_exists']);



        $this->setName($name);
        $this->setDescription($description);
        $this->setURL($url);
        $this->setHttpMethod($http_method);
        $this->setExpectedHttpCode($expected_http_code);
        $this->setTimeOutSeconds($timeout_seconds);
        $this->setCheckIntervalSeconds($check_interval_seconds);
        $this->setWarningThresholdMs($warning_threshold_ms);
        $this->setApiID($api_id);

        $this->setValueExists($value_exits);

        if ($this->update()) {
            message("API service updated", "success");
            redirect('/api-service/edit/' . $api_id);
        } else {
            redirect('/api-service/edit/' . $api_id);
        }
    }

    public function hostEnableOrDisableAllRelatedAPIS($host_id, $status){
        return $this->HostForceUpdateAPIStatus($host_id, $status);
    }



    public function enableOrDisable()
    {

        CSRF::validateCsrfToken();
        $api_id = trim($_POST['api_id']);
        $status = trim($_POST['status']);
        if ($this->update_api_status($api_id, $status)) {
            message("Api Service status updated");
            redirect('/api-service/manage');
        }
    }


    public function deleteApiService()
    {
        CSRF::validateCsrfToken();
        $host_id = trim($_POST['host_id']);
        if ($this->delete($host_id)) {
            message("Api service deleted");
            redirect('/api-service/manage');
        }
    }
}
