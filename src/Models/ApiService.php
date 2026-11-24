<?php
require_once(__DIR__ . '/../Services/DatabaseService.php');
require_once(__DIR__ . '/../Controllers/HostController.php');
require_once(__DIR__.'/../Checkers/HostVsUrlChecker.php');


class ApiService extends DatabaseService
{
    private $name;
    private $description;
    private $url;
    private $http_method;
    private $expected_http_code;
    private $timeout_seconds;
    private $warning_threshold_ms;
    private $check_interval_seconds;
    private $enabled;
    private $updated_at;
    private $api_id;

    private $value_exists;
    private $host_id;

    private $new_api_service_status;

    public function __construct()
    {
        $this->table = "api_services";
    }


    public function setName($name)
    {
        $this->name = $name;
    }

    public function setDescription($description)
    {
        $this->description = $description;
    }

    public function setURL($url)
    {
        $this->url = $url;
    }

    public function setHttpMethod($http_method)
    {
        $this->http_method = $http_method;
    }

    public function setExpectedHttpCode($expected_http_code)
    {
        $this->expected_http_code = $expected_http_code;
    }

    public function setTimeOutSeconds($timeout_seconds)
    {
        $this->timeout_seconds = $timeout_seconds;
    }

    public function setWarningThresholdMs($warning_threshold_ms)
    {
        $this->warning_threshold_ms = $warning_threshold_ms;
    }

    public function setCheckIntervalSeconds($check_interval_seconds)
    {
        $this->check_interval_seconds = $check_interval_seconds;
    }

    public function setEnabled($enabled)
    {
        $this->enabled = $enabled;
    }


    public function setUpdatedAt($updated_at)
    {
        $this->updated_at = $updated_at;
    }

    public function setApiID($api_id)
    {
        $this->api_id = $api_id;
    }

    public function setValueExists($value_exists){
        $this->value_exists = $value_exists;
    }


    public function validate()
    {
        $host_controller = new HostController();

        if (isset($_SESSION['errors'])) {
            unset($_SESSION['errors']);
        }

        if ($this->name === '') {
            $_SESSION['errors']['name'] = 'Name is required.';
        }

        if ($this->description === '') {
            $_SESSION['errors']['description'] = 'Description is required.';
        }

        if ($this->url === '') {
            $_SESSION['errors']['url'] = 'Url is required.';
        }

        if ($this->http_method === '') {
            $_SESSION['errors']['http_method'] = 'Http method is required.';
        }

        if ($this->expected_http_code === '') {
            $_SESSION['errors']['expected_http_code'] = 'Expected http code is required.';
        }

        if ($this->timeout_seconds === '') {
            $_SESSION['errors']['timeout_seconds'] = 'Timeout in seconds is required.';
        }

        if ($this->warning_threshold_ms === '') {
            $_SESSION['errors']['warning_threshold_ms'] = 'Warning threshold ms is required.';
        }

        if ($this->check_interval_seconds === '') {
            $_SESSION['errors']['check_interval_seconds'] = 'Check interval seconds is required.';
        }



        $matchedRule = matchUrlAgainstHostRules($this->url, $host_controller->getAllHosts());
        

        if (empty($matchedRule)) {
            $_SESSION['errors']['url'] = 'the url you entered doesnot match any configured hosts';
        }else{
            $this->host_id = $matchedRule['id'];
            $this->new_api_service_status = $matchedRule['status'];

        }
    }




    public function save()
    {
        $this->validate();


        if (isset($_SESSION['errors']) && !empty($_SESSION['errors'])) {
            return false;
        }



        $data = [
            'host_id' => $this->host_id,
            'name' => $this->name,
            'description' => $this->description,
            'url' => $this->url,
            'http_method' => $this->http_method,
            'expected_http_code' => $this->expected_http_code,
            'timeout_seconds' => $this->timeout_seconds,
            'warning_threshold_ms' => $this->warning_threshold_ms,
            'check_interval_seconds' => $this->check_interval_seconds,
            'new_api_service_status' => $this->new_api_service_status,
            'value_exists' => $this->value_exists
        ];

        $sql = "INSERT INTO {$this->table} (host_id, name, description, url, http_method, expected_http_code, timeout_seconds, warning_threshold_ms, check_interval_seconds, enabled, value_exists) VALUES (:host_id, :name, :description, :url, :http_method, :expected_http_code, :timeout_seconds, :warning_threshold_ms, :check_interval_seconds, :new_api_service_status, :value_exists)";
        if ($this->query_engine($sql, $data)) {
            if (isset($_SESSION['errors'])) {
                unset($_SESSION['errors']);
            }
            return true;
        } else {

            return false;
        }
    }






    public function update()
    {
        $this->validate();


        if (isset($_SESSION['errors']) && !empty($_SESSION['errors'])) {
            return false;
        }



        $data = [
            'host_id' => $this->host_id,
            'name' => $this->name,
            'description' => $this->description,
            'url' => $this->url,
            'http_method' => $this->http_method,
            'expected_http_code' => $this->expected_http_code,
            'timeout_seconds' => $this->timeout_seconds,
            'warning_threshold_ms' => $this->warning_threshold_ms,
            'check_interval_seconds' => $this->check_interval_seconds,
            'id' => $this->api_id,
            'value_exists' => $this->value_exists
        ];

        $sql = "UPDATE {$this->table} SET host_id = :host_id, name = :name , description = :description, url = :url, http_method = :http_method, expected_http_code = :expected_http_code, timeout_seconds = :timeout_seconds, warning_threshold_ms = :warning_threshold_ms, check_interval_seconds = :check_interval_seconds, value_exists =:value_exists WHERE id = :id";
        if ($this->query_engine($sql, $data)) {
            if (isset($_SESSION['errors'])) {
                unset($_SESSION['errors']);
            }
            return true;
        } else {

            return false;
        }
    }



    public function update_api_status($api_id, $status)
    {
        $status = $status == 1 ? '0' : '1';
        $sql = "UPDATE $this->table SET enabled = :status WHERE id= :id";

        if ($this->query_engine($sql, ['status' => $status, 'id' => $api_id])) {
            return true;
        } else {
            return false;
        }
    }



    public function HostForceUpdateAPIStatus($host_id, $status){
        $status = $status == 1 ? '0' : '1';
        $sql = "UPDATE $this->table SET enabled = :status WHERE host_id= :host_id";

        if ($this->query_engine($sql, ['status' => $status, 'host_id' => $host_id])) {
            return true;
        } else {
            return false;
        }
    }


    public function delete($api_id)
    {
        $sql = "DELETE FROM $this->table WHERE id= :id";
        if ($this->query_engine($sql, ['id' => $api_id])) {
            return true;
        } else {
            return false;
        }
    }
}
