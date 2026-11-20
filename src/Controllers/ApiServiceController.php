<?php
require_once(__DIR__ . '/../Models/ApiService.php');
require_once(__DIR__ . '/../Core/CSRF.php');


class ApiServiceController extends ApiService
{


    public static function get_status_color($rec)
    {

        if ($rec["current_status"] === "online") {
            return ["class" => "success", "color" => "green"];
        }

        if ($rec["current_status"] === "slow") {
            return ["class" => "warning", "color" => "yellow"];
        }


        if ($rec["current_status"] === "failed") {
            return ["class" => "danger", "color" => "red"];
        }

        if ($rec["current_status"] === "unknown") {
            return ["class" => "secondary", "color" => "grey"];
        }
    }

    public static function all_services_available()
    {

        return [

            [
                "api_service_name" => "API ONE",
                "current_status" => "online",
                "last_successful_check" =>    "2026-11-23",
                "last_detected_failure"  =>    "2026-11-20",
                "average_response_time" =>    "109 ms",
                "availability_percentage"  =>    "98% (7days)",
                "recent_result" =>     "success returned 200"
            ],


            [
                "api_service_name" => "API TWO",
                "current_status" => "slow",
                "last_successful_check" =>    "2026-11-23",
                "last_detected_failure"  =>    "2026-11-20",
                "average_response_time" =>    "109 ms",
                "availability_percentage"  =>    "98% (7days)",
                "recent_result" =>     "success returned 200"
            ],

            [
                "api_service_name" => "API THREE",
                "current_status" => "failed",
                "last_successful_check" =>    "2026-11-23",
                "last_detected_failure"  =>    "2026-11-20",
                "average_response_time" =>    "109 ms",
                "availability_percentage"  =>    "98% (7days)",
                "recent_result" =>     "success returned 200"
            ],


            [
                "api_service_name" => "API FOUR",
                "current_status" => "unknown",
                "last_successful_check" =>    "2026-11-23",
                "last_detected_failure"  =>    "2026-11-20",
                "average_response_time" =>    "109 ms",
                "availability_percentage"  =>    "98% (7days)",
                "recent_result" =>     "success returned 200"
            ],

            [
                "api_service_name" => "API FIVE",
                "current_status" => "unknown",
                "last_successful_check" =>    "2026-11-23",
                "last_detected_failure"  =>    "2026-11-20",
                "average_response_time" =>    "109 ms",
                "availability_percentage"  =>    "98% (7days)",
                "recent_result" =>     "success returned 200"
            ],

        ];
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
