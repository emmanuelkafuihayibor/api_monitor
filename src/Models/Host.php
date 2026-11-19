<?php

require_once(__DIR__ . '/../Services/DatabaseService.php');

class Host extends DatabaseService
{

    private $host_name;
    private $allowed_http;
    private $ports;
    private $allow_loop_back;
    private $host_id;

    public function __construct()
    {
        $this->table = "allowed_hosts";
    }

    public function setHostName($host_name)
    {
        $this->host_name = $host_name;
    }

    public function setAllowedHttp($allowed_http)
    {
        $this->allowed_http = $allowed_http;
    }

    public function setPorts($ports)
    {
        $this->ports = $ports;
    }

    public function setAllowLoopBack($allow_loop_back)
    {
        $this->allow_loop_back = $allow_loop_back;
    }


     public function setHostId($host_id)
    {
        $this->host_id = $host_id;
    }




    public function validate()
    {

        if (isset($_SESSION['errors'])) {
            unset($_SESSION['errors']);
        }

        if ($this->host_name === '') {
            $_SESSION['errors']['host_name'] = 'Host name is required.';
        }

        if ($this->allowed_http === '') {
            $_SESSION['errors']['allowed_http'] = 'Allowed HTTP type is required.';
        }

        if ($this->allow_loop_back === '') {
            $_SESSION['errors']['allow_loop_back'] = 'Allow Loopback selection is required.';
        }
    }


    public function save()
    {
        $this->validate();

        
        if (isset($_SESSION['errors']) && !empty($_SESSION['errors'])) {
            return false;
        }

        

        $data = [
            'host_name' => $this->host_name,
            'allowed_http' => $this->allowed_http,
            'ports' => json_encode($this->ports),
            'loopback' => $this->allow_loop_back,
        ];

        $sql = "INSERT INTO {$this->table} (host_name, allowed_http, ports, allow_loop_back) VALUES (:host_name, :allowed_http, :ports, :loopback)";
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
            'host_name' => $this->host_name,
            'allowed_http' => $this->allowed_http,
            'ports' => json_encode($this->ports),
            'loopback' => $this->allow_loop_back,
            'host_id' => $this->host_id
        ];

        $sql = "UPDATE {$this->table} SET host_name = :host_name, allowed_http = :allowed_http, ports = :ports, allow_loop_back = :loopback WHERE id =:host_id";
        if ($this->query_engine($sql, $data)) {
            if (isset($_SESSION['errors'])) {
                unset($_SESSION['errors']);
            }
            return true;
        } else {
            
            return false;
        }
    }


    public function update_host_status($host_id, $status){
        $status = $status == 1 ? '0' : '1';
        $sql = "UPDATE $this->table SET status = :status WHERE id= :host_id";

        if($this->query_engine($sql, ['status' => $status, 'host_id' => $host_id])){
            return true;
        }else{
            return false;
        }
    }


    public function delete($host_id){
        $sql = "DELETE FROM $this->table WHERE id= :id";
        if($this->query_engine($sql, ['id' => $host_id])){
            return true;
        }else{
            return false;
        }
    }



}
