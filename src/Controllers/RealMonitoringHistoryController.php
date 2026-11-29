<?php
require_once(__DIR__ . '/../Models/RealMonitoringHistory.php');
require_once(__DIR__ . '/../Core/CSRF.php');

class RealMonitoringHistoryController extends RealMonitoringHistory
{


public function lastSSLData($api_service_id){
  $sql = "SELECT ssl_rem_days FROM $this->table WHERE api_service_id= :api_service_id ORDER BY id DESC LIMIT 1";
  return $this->query_engine($sql, ['api_service_id' => $api_service_id])->fetch(PDO::FETCH_ASSOC)['ssl_rem_days'] ?? null;
}

    public function currentMonitoringData($api_service_id)
    {
        $res = $this->query_engine("SELECT * FROM $this->table WHERE api_service_id = :api_service_id ORDER BY id DESC LIMIT 1", ['api_service_id' => $api_service_id])->fetch();

        if (empty($res)) {
            return "UNKNOWN";
        } else {
            return $res;
        }
    }


    public function averageResponseTime($api_service_id)
    {
        $sql = "SELECT AVG(response_time_ms::NUMERIC) AS average_response_time FROM $this->table WHERE api_service_id = :api_service_id";
        $res = $this->query_engine($sql, ['api_service_id' => $api_service_id])->fetch();
        if (empty($res)) {
            return 0;
        } else {
            return round((float) ($res['average_response_time'] ?? 0), 2);
        }
    }


    public function availability($api_service_id, $duration = "-7 days")
    {

        $now = new DateTime(date('Y-m-d H:i:s'));
        $from_date = $now->modify($duration);
        $range = $from_date->format('Y-m-d H:i:s');

        $sql = "SELECT COUNT(*) AS total_requests, COUNT(*) FILTER(WHERE status != 'FAILED') AS success_request, COUNT(*) FILTER(WHERE status = 'FAILED') as failed_requests FROM $this->table  WHERE checked_at >= :range AND api_service_id = :api_service_id";
        $res = $this->query_engine($sql, ['range' => $range, 'api_service_id' => $api_service_id])->fetch();

        //   print_r($res);
        //   die();

        if (empty($res)) {
            return 0;
        } else {
            if ($res['total_requests'] == 0) {
                return 0;
            }
            return round(($res['success_request'] / $res['total_requests']) * 100, 2);
        }
    }


    public function setAvailabilityLoadRange()
    {

        $days = '';

        if (isset($_POST['load_availability_range'])) {
            $days = $_POST['load_availability_range'];
        }

        $_SESSION['load_availability_range'] = $days;
        redirect('/');
    }

    public function setLoadRange()
    {

        $days = '';

        if (isset($_POST['load_response_time_range'])) {
            $days = $_POST['load_response_time_range'];
        }


        $_SESSION['load_range'] = $days;
        redirect('/');
    }


    public function getAvailabilityData($api_service_id)
    {

        if (!isset($_SESSION['load_availability_range'])) {
            $_SESSION['load_availability_range'] = 1;
        }



        $days = $_SESSION['load_availability_range'];

        $now = new DateTime(date('Y-m-d H:i:s'));
        $upper_date = $now->modify(-$days . 'days')->format('Y-m-d H:i:s');



        $data = [];

        $sql = "SELECT status, checked_at
            FROM $this->table
            WHERE api_service_id = :api_service_id AND checked_at > :upper_date
            ORDER BY checked_at ASC";

        $res = $this->query_engine($sql, ['api_service_id' => $api_service_id, 'upper_date' => $upper_date])->fetchAll(PDO::FETCH_ASSOC);

        // print_r($res);
        // die();

        foreach ($res as $a_res) {
            $comp_avail_data = 0;
            $data['label'][] = $a_res['checked_at'];

            // print_r($a_res);
            // die();

            $sql2 = "SELECT status, checked_at
            FROM $this->table
            WHERE api_service_id = :api_service_id AND checked_at <= :upper_date
            ORDER BY checked_at ASC";

            $res2 = $this->query_engine($sql2, ['api_service_id' => $api_service_id, 'upper_date' => $a_res['checked_at']])->fetchAll(PDO::FETCH_ASSOC);
            
            $total_checks = count($res2);
            $online = 0;
            $slow = 0;
            $failed = 0;
            $availability = 0;

            foreach($res2 as $a_res2){

             if($a_res2['status'] == 'ONLINE'){
                $online = $online + 1;
             }
             if($a_res2['status'] == 'SLOW'){
                $slow = $slow + 1;
             }

             if($a_res2['status'] == 'FAILED'){
                $failed = $failed + 1;
             }

            }


            if($total_checks != 0){
               $availability = round(($online/ $total_checks) * 100);
            }
            
            $data['data'][] = $availability;

        }
            

        return $data;
    }

    public function getResponseTimesData($api_service_id)
    {

        if (!isset($_SESSION['load_range'])) {
            $_SESSION['load_range'] = 1;
        }



        $days = $_SESSION['load_range'];

        $now = new DateTime(date('Y-m-d H:i:s'));
        $upper_date = $now->modify(-$days . 'days')->format('Y-m-d H:i:s');



        $data = [];
        $data['label'] =[];
        $data['data'] = [];

        $sql = "SELECT response_time_ms, checked_at
            FROM $this->table
            WHERE api_service_id = :api_service_id AND checked_at > :upper_date
            ORDER BY checked_at ASC";

        $res = $this->query_engine($sql, ['api_service_id' => $api_service_id, 'upper_date' => $upper_date])->fetchAll(PDO::FETCH_ASSOC);

        foreach ($res as $_ares) {
            $data['label'][] = $_ares['checked_at'];
            $data['data'][] = $_ares['response_time_ms'];
        }

        return $data;
    }


    public function lastDetectedFailure($api_service_id)
    {
        $res = $this->query_engine("SELECT * FROM $this->table WHERE status='FAILED' AND api_service_id = :api_service_id ORDER BY id DESC LIMIT 1", ['api_service_id' => $api_service_id])->fetch();

        if (empty($res)) {
            return "NA";
        } else {
            return $res['checked_at'];
        }
    }

    public function lastSuccessfulCheck($api_service_id)
    {
        $res = $this->query_engine("SELECT * FROM $this->table WHERE status!='FAILED' AND api_service_id = :api_service_id ORDER BY id DESC LIMIT 1", ['api_service_id' => $api_service_id])->fetch();

        if (empty($res)) {
            return "UNKNOWN";
        } else {
            return $res['checked_at'];
        }
    }

    public function addHistory($history_record)
    {

        $history_record = $history_record[0];
        $this->setApiServiceId($history_record['api_service_id']);
        $this->setStatus($history_record['status']);
        $this->setHttpCode($history_record['http_code']);
        $this->setResponseTimeMs($history_record['response_time_ms']);
        $this->setMessage($history_record['message']);
        $this->setResponseBody($history_record['response_body']);
        $this->setValueExists($history_record['value_exists']);
        $this->setCheckedAt(date('Y-m-d H:i:s'));
        $this->setSSLRemDays($history_record['ssl_rem_days']);

        if ($this->save()) {
            return true;
        } else {
            return false;
        }
    }


    public function loadHistory()
    {
        $this->setApiServiceId($_POST['api_service_id']);
        if ($this->load_monitoring_history()) {
            redirect('/monitoring-history');
        }
    }
}
