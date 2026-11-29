<?php
require_once(__DIR__ . '/../Services/DatabaseService.php');
require_once(__DIR__ . '/../Controllers/ApiServiceController.php');

class RealMonitoringHistory extends DatabaseService
{

    private $api_service_id;
    private $checked_at;
    private $http_code;
    private $response_time_ms;
    private $status;
    private $message;
    private $response_body;
    private $value_exists;
    private $ssl_rem_days;


    public function __construct()
    {
        $this->table = "real_monitoring_history";
    }


    public function setApiServiceId($api_service_id)
    {
        $this->api_service_id = $api_service_id;
    }

    public function setCheckedAt($checked_at)
    {
        $this->checked_at = $checked_at;
    }

    public function setSSLRemDays($ssl_rem_days){
        $this->ssl_rem_days = $ssl_rem_days;
    }

    public function setHttpCode($http_code)
    {
        $this->http_code = $http_code;
    }

    public function setResponseTimeMs($response_time_ms)
    {
        $this->response_time_ms = $response_time_ms;
    }

    public function setStatus($status)
    {
        $this->status = $status;
    }

    public function setMessage($message)
    {
        $this->message = $message;
    }

    public function setResponseBody($response_body)
    {
        $this->response_body = $response_body;
    }

    public function setValueExists($value_exists)
    {
        $this->value_exists = $value_exists;
    }


    public function save()
    {
        $sql = "INSERT INTO $this->table (api_service_id, checked_at, http_code, response_time_ms, status, message, response_body, value_exists, ssl_rem_days)VALUES(:api_service_id, :checked_at, :http_code, :response_time_ms, :status, :message, :response_body, :value_exists, :ssl_rem_days)";
        $data = [
            "api_service_id" => $this->api_service_id,
            "checked_at" => $this->checked_at,
            "http_code" => $this->http_code,
            "response_time_ms" => $this->response_time_ms,
            "status" => $this->status,
            "message" => $this->message,
            "response_body" => json_encode($this->response_body),
            "value_exists" => json_encode($this->value_exists),
            "ssl_rem_days" => $this->ssl_rem_days
        ];

        if ($this->query_engine($sql, $data)) {
            return true;
        } else {
            return false;
        }
    }


    public function checkServiceUp($api_service_id)
    {
        $sql = "SELECT * FROM $this->table WHERE api_service_id = :api_service_id ORDER BY id DESC LIMIT 2";
        $res = $this->query_engine($sql, ['api_service_id' => $api_service_id])->fetchAll(PDO::FETCH_ASSOC);


        if (count($res) == 1) {
        
            if ($res[0]['status'] == 'ONLINE') {
                $_SESSION['real_monitoring_history_id'] = $res[0]['id'];
                return true;
            } else {
                return false;
            }
        }


        if (count($res) == 2) {
            if ($res[0]['status'] == 'ONLINE' AND $res[1]['status'] == 'FAILED') {
                $_SESSION['real_monitoring_history_id'] = $res[0]['id'];
                return true;
            } else {
                return false;
            }
        } else {
            return false;
        }
    }


    public function checkServiceDown($api_service_id)
    {
        
        $sql = "SELECT * FROM $this->table WHERE api_service_id = :api_service_id ORDER BY id DESC LIMIT 2";
        $res = $this->query_engine($sql, ['api_service_id' => $api_service_id])->fetchAll(PDO::FETCH_ASSOC);

        if (count($res) == 1) {
        
            if ($res[0]['status'] == 'FAILED') {
                $_SESSION['real_monitoring_history_id'] = $res[0]['id'];
                return true;
            } else {
                return false;
            }
        }
       
        
        if (count($res) == 2) {
        
            if ($res[0]['status'] == 'FAILED' AND $res[1]['status'] == 'ONLINE') {
                $_SESSION['real_monitoring_history_id'] = $res[0]['id'];
                return true;
            } else {
                return false;
            }
        } else {
            return false;
        }
    }


    public function load_monitoring_history()
    {
        $api_service_controller = new ApiServiceController();
        $found_api = $api_service_controller->find_by_id($this->api_service_id);
        $all_hist = $this->find_particular_column('api_service_id', $this->api_service_id);
        $_SESSION['monitoring_history']['hist'] = $all_hist;
        $_SESSION['monitoring_history']['api_service_details'] = $found_api[0];
        return true;
    }
}
