<?php

require_once(__DIR__ . '/../Services/DatabaseService.php');

class User extends DatabaseService
{

    private $username;
    private $password;
    private $new_password;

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

    public function setNewPassword($new_password)
    {
        $this->new_password = $new_password;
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




    public function change_username(){
        $sql = "UPDATE $this->table SET username = :username WHERE id= :id";
        return $this->query_engine($sql, ['username' => $this->username, 'id' => $_SESSION['user_details']['id']]);
    }


     public function change_password(){
        $this->new_password = password_hash($this->new_password, PASSWORD_BCRYPT);
        $sql = "UPDATE $this->table SET password = :password WHERE id= :id";
        $_SESSION['user_details']['password'] = $this->new_password;
        return $this->query_engine($sql, ['password' => $this->new_password, 'id' => $_SESSION['user_details']['id']]);
    }



}
