<?php
require_once(__DIR__.'/../Services/DatabaseService.php');

class AuthMiddleware extends DatabaseService{

 public static function checkLogin(){
    if(!isset($_SESSION['user_details'])){
       redirect('/login');
    }
 }


 public static function AlreadyLoggedIn(){
      if(isset($_SESSION['user_details'])){
       redirect('/');
    }
 }


 public static function logout(){
    self::checkLogin();
    Session::end();
    redirect('/login');
 }


}



?>