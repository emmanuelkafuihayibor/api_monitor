<?php
require_once(__DIR__ . '/../Models/RealMonitoringHistory.php');
require_once(__DIR__ . '/../Core/CSRF.php');

class RealMonitoringHistoryController extends RealMonitoringHistory{



public function currentMonitoringData($api_service_id){
    $res = $this->query_engine("SELECT * FROM $this->table WHERE api_service_id = :api_service_id ORDER BY id DESC LIMIT 1" ,['api_service_id' => $api_service_id])->fetch();
    
    if(empty($res)){
        return "UNKNOWN";
    }else{
        return $res;
    }
}


public function averageResponseTime($api_service_id){
    $sql = "SELECT AVG(response_time_ms::NUMERIC) AS average_response_time FROM $this->table WHERE api_service_id = :api_service_id";
    $res = $this->query_engine($sql, ['api_service_id' => $api_service_id])->fetch();
    if(empty($res)){
        return 0;
    }else{
        return round((float) ($res['average_response_time'] ?? 0), 2);
    }
}


public function availability($api_service_id, $duration = "-7 days"){

  $now = new DateTime(date('Y-m-d H:i:s'));
  $from_date = $now->modify($duration);
  $range = $from_date->format('Y-m-d H:i:s');

  $sql = "SELECT COUNT(*) AS total_requests, COUNT(*) FILTER(WHERE status != 'FAILED') AS success_request, COUNT(*) FILTER(WHERE status = 'FAILED') as failed_requests FROM $this->table  WHERE checked_at >= :range AND api_service_id = :api_service_id";
  $res = $this->query_engine($sql, ['range' => $range, 'api_service_id' => $api_service_id])->fetch();
  
//   print_r($res);
//   die();

  if(empty($res)){
    return 0;
  }else{
    if($res['total_requests'] == 0){
        return 0;
    }
    return round(($res['success_request']/$res['total_requests'])*100, 2);
  }
  
}


public function lastDetectedFailure($api_service_id){
    $res = $this->query_engine("SELECT * FROM $this->table WHERE status='FAILED' AND api_service_id = :api_service_id ORDER BY id DESC LIMIT 1" ,['api_service_id' => $api_service_id])->fetch();
    
    if(empty($res)){
        return "NA";
    }else{
        return $res['checked_at'];
    }
}

public function lastSuccessfulCheck($api_service_id){
    $res = $this->query_engine("SELECT * FROM $this->table WHERE status!='FAILED' AND api_service_id = :api_service_id ORDER BY id DESC LIMIT 1" ,['api_service_id' => $api_service_id])->fetch();
    
    if(empty($res)){
        return "UNKNOWN";
    }else{
        return $res['checked_at'];
    }
}

public function addHistory($history_record){
      
            $history_record = $history_record[0];
            $this->setApiServiceId($history_record['api_service_id']); 
            $this->setStatus($history_record['status']);          
            $this->setHttpCode($history_record['http_code']);       
            $this->setResponseTimeMs($history_record['response_time_ms']);
            $this->setMessage($history_record['message']);     
            $this->setResponseBody($history_record['response_body']);
            $this->setValueExists($history_record['value_exists']);
            $this->setCheckedAt(date('Y-m-d H:i:s'));

            if($this->save()){
                return true;
            }else{
                return false;
            }
}


public function loadHistory(){
    $this->setApiServiceId($_POST['api_service_id']);
    if($this->load_monitoring_history()){
        redirect('/monitoring-history');
    }
}



}