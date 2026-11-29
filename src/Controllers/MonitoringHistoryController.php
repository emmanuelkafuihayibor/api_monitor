<?php
require_once(__DIR__ . '/../Models/MonitoringHistory.php');
require_once(__DIR__ . '/../Core/CSRF.php');

class MonitoringHistoryController extends MonitoringHistory{





public function addHistory($history_record){
    //         echo ">>>>>>>>>>>>>>>>>>>>>START>>>>>>>>>>>>>>>>>>>>>>>>>>";
    //         echo "\n";

    //    print_r($history_record);
    //    echo ">>>>>>>>>>>>>>>>>>>>>>>>>>>END>>>>>>>>>>>>>>>>>>>>";
    //    echo "\n";
      
  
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

            if($this->save()){
                $this->unsetAll();
                return true;
            }else{
                return false;
            }
}


// public function loadHistory(){
//     $this->setApiServiceId($_POST['api_service_id']);
//     if($this->load_monitoring_history()){
//         redirect('/monitoring-history');
//     }
// }



}