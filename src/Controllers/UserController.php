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



   public function changeUsername()
   {
      $this->setUsername(trim($_POST['username']));
      $this->setPassword($_POST['password']);

      $username = trim($_POST['username']);
      $password = trim($_POST['password']);

      if (password_verify($password, $_SESSION['user_details']['password'])) {
         if ($this->change_username()) {
            $_SESSION['user_details']['username'] = $username;
            $_SESSION['message'] = ['msg' => 'Username changed successful', 'status' => 'success'];
            redirect('/settings');
         } else {
            $_SESSION['message'] = ['msg' => 'Failed to change uername', 'status' => 'danger'];
            redirect('/settings');
         }
      } else {
         $_SESSION['message'] = ['msg' => 'Wrong password', 'status' => 'danger'];
         redirect('/settings');
      }
   }



   public function changePassword()
   {
      $this->setPassword($_POST['password']);
      $this->setNewPassword($_POST['new_password']);

      $new_password = trim($_POST['new_password']);
      $confirm_new_password = trim($_POST['confirm_new_password']);
      $password = trim($_POST['password']);

      if($new_password == $confirm_new_password){
               if (password_verify($password, $_SESSION['user_details']['password'])) {
         if ($this->change_password()) {
           
            $_SESSION['message'] = ['msg' => 'Password changed successful', 'status' => 'success'];
            redirect('/settings');
         } else {
            $_SESSION['message'] = ['msg' => 'Failed to change password', 'status' => 'danger'];
            redirect('/settings');
         }
      } else {
         $_SESSION['message'] = ['msg' => 'Wrong current password', 'status' => 'danger'];
         redirect('/settings');
      }
      }else{
            $_SESSION['message'] = ['msg' => 'New password and confirm new password fields do not match', 'status' => 'danger'];
         redirect('/settings');
      }
    

   }
}
