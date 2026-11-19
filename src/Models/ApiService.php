<?php

require_once(__DIR__ . '/../Services/DatabaseService.php');

class ApiService extends DatabaseService{

#[Override]
	public function __construct()
    {
        $this->table = "api_services";
    }



}