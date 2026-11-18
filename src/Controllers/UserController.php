<?php
require_once(__DIR__ . '/../Models/User.php');
require_once(__DIR__ . '/../Core/CSRF.php');

class UserController extends User
{


   public function login()
   {

      CSRF::validateCsrfToken();
      $username = trim($_POST['username']);
      $password = trim($_POST['password']);
      $this->setUsername($username);
      $this->setPassword($password);

   

      if ($this->authenticate()) {
         header('Location:/');
         exit();
      } else {
         header('Location:/login');
         exit();
      }
   }
}
