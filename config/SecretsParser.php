<?php

class SecretsParser{

  private static function env_data(){
     return parse_ini_file(__DIR__.'/../config/.env');
  }

  public static function get_database_secrets(){
      $res = Self::env_data();
      return ['DB_HOST' => $res['DB_HOST'], 'DB_PORT' => $res['DB_PORT'], 'DB_USER' => $res['DB_USER'], 'DB_USER_PWD' => $res["DB_USER_PWD"], 'DB_NAME' => $res['DB_NAME']];
  }



}


?>