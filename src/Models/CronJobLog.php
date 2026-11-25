<?php

require_once(__DIR__ . '/../Services/DatabaseService.php');

class CronJobLog extends DatabaseService
{

 


    public function __construct()
    {
        $this->table = "cron_job_log";
    }

    public function getLastRun(){
       $sql = "SELECT * FROM $this->table ORDER BY id DESC LIMIT 1";
       $last_run = $this->query_engine($sql)->fetch();

       if(empty($last_run) OR $last_run == null){
           return 1; 
       }else{
          return $last_run['run_num'] + 1;
       }
       

    }

    public function save($data){
        
    $sql = "INSERT INTO $this->table(run_num, api_name, api_service_id, status, http_code, response_time_ms, message, response_body, value_exists)VALUES(:run_num, :api_name, :api_service_id, :status, :http_code, :response_time_ms, :message, :response_body, :value_exists)";
    $this->query_engine($sql, $data);      
         
    }




}
