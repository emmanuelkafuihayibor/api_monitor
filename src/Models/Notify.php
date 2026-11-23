<?php

require_once(__DIR__ . '/../Services/DatabaseService.php');

class Notify extends DatabaseService
{

    private $status;
    private $main_receiver;
    private $cc_receiver;


    public function __construct()
    {
        $this->table = "notify";
    }

    public function setStatus($status)
    {
        $this->status = $status;
    }

    public function setMainReceiver($main_receiver)
    {
        $this->main_receiver = $main_receiver;
    }

    public function setCCReceiver($cc_receiver)
    {
        $this->cc_receiver = $cc_receiver;
    }


    public function change_status()
    {
    
        $sql = "UPDATE $this->table SET status = :status";
        if ($this->query_engine($sql, ['status' => $this->status])) {
            return true;
        } else {
            return false;
        }
    }


     public function change_main_receiver()
    {
        $sql = "UPDATE $this->table SET main_receiver = :main_receiver";
        if ($this->query_engine($sql, ['main_receiver' => $this->main_receiver])) {
            return true;
        } else {
            return false;
        }
    }


      public function change_cc_receiver()
    {
        $sql = "UPDATE $this->table SET cc_receiver = :cc_receiver";
        if ($this->query_engine($sql, ['cc_receiver' => $this->cc_receiver])) {
            return true;
        } else {
            return false;
        }
    }


}
