<?php

require_once(__DIR__ . '/../Services/DatabaseService.php');

class Incident extends DatabaseService
{

    private $real_monitoring_history_id;
    private $status;
    private $system_processed;


    public function __construct()
    {
        $this->table = "incidents";
    }


    public function save($status){
        
         $sql1 = "SELECT * FROM $this->table WHERE id = :real_monitoring_history_id ORDER BY id DESC LIMIT 1";
         $res = $this->query_engine($sql1, ['real_monitoring_history_id' => $_SESSION['real_monitoring_history_id']])->fetch();
         
         if(empty($res)){

           $sql = "INSERT INTO $this->table (real_monitoring_history_id, status)VALUES(:real_monitoring_history_id, :status)";
         if($this->query_engine($sql, ['real_monitoring_history_id' => $_SESSION['real_monitoring_history_id'], 'status' => $status])){
            return true;
         }else{
            return false;
         }

         }

         
    }



    public function process($id){
        $sql = "UPDATE $this->table SET system_processed = 1 WHERE id = :id";
        $this->query_engine($sql, ['id'=>$id]);
        return true;
    }




}
