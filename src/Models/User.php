<?php

require_once(__DIR__ . '/../Services/DatabaseService.php');

class User extends DatabaseService
{

    private $username;
    private $password;

    public function __construct()
    {
        $this->table = "users";
    }

    public function setUsername($username)
    {
        $this->username = $username;
    }

    public function setPassword($password)
    {
        $this->password = $password;
    }


    public function validate()
    {

        if (isset($_SESSION['errors'])) {
            unset($_SESSION['errors']);
        }

        if ($this->username === '') {
            $_SESSION['errors']['username'] = 'Username is required.';
        }

        if ($this->password === '') {
            $_SESSION['errors']['password'] = 'Password is required.';
        }
    }


    public function authenticate()
    {

        $this->validate();


        if (isset($_SESSION['errors']) && !empty($_SESSION['errors'])) {
            return false;
        } else {


            $user = $this->find_particular_column("username", $this->username);

            if(isset($user[0])){
                $user = $user[0];
            }


            if (!empty($user) && password_verify($this->password, $user['password'])) {
                $_SESSION['user_details'] = $user;
                
                return true;
            } else {
                $_SESSION['errors']['general'] = 'wrong credentials, check and try again';
                return false;
            }
        }
    }
}
