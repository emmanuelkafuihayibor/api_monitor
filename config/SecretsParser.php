<?php

class SecretsParser
{

  private static function env_data()
  {
    return parse_ini_file(__DIR__ . '/../config/.env');
  }

  public static function get_database_secrets()
  {
    self::setDashboardUrl();
    $res = Self::env_data();
    return ['DB_HOST' => $res['DB_HOST'], 'DB_PORT' => $res['DB_PORT'], 'DB_USER' => $res['DB_USER'], 'DB_USER_PWD' => $res["DB_USER_PWD"], 'DB_NAME' => $res['DB_NAME']];
  }


  public static function get_mailer_secrets()
  {
    $res = Self::env_data();
    return ['MAIL_HOST' => $res['MAIL_HOST'], 'MAIL_PORT' => $res['MAIL_PORT'], 'MAIL_USER' => $res['MAIL_USER'], 'MAIL_PWD' => $res["MAIL_PWD"], 'MAIL_FROM_ADDRESS' => $res['MAIL_FROM_ADDRESS'], 'MAIL_FROM_NAME' => $res['MAIL_FROM_NAME']];
  }



  public static function setDashboardUrl()
  {
    $res = Self::env_data();

    if (!defined("DASHBOARD_URL")) {
      define("DASHBOARD_URL", $res['DASHBOARD_URL']);
    }
  }
}
