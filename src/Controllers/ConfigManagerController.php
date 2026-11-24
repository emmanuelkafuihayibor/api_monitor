<?php
require_once(__DIR__ . '/../Services/DatabaseService.php');
require_once(__DIR__ . '/../Controllers/MonitoringHistoryController.php');
require_once(__DIR__ . '/../Controllers/RealMonitoringHistoryController.php');
require_once(__DIR__ . '/../Core/CSRF.php');

class ConfigManagerController extends DatabaseService
{


     public static function monitoringConfig()
     {
          $database = new DatabaseService();
          $database->table = "monitoring_history_config";
          return $database->find_all()[0];
     }

     public static function cronConfig()
     {
          $database = new DatabaseService();
          $database->table = "cron_job_config";
          return $database->find_all()[0];
     }

     public static function updateMonitoringConfig()
     {
          $database = new DatabaseService();
          $database->table = "monitoring_history_config";

          CSRF::validateCsrfToken();

          $days = trim($_POST['days']);

          if ($database->query_engine("UPDATE $database->table SET days = :days", ['days' => $days])) {
               $_SESSION['message'] = ['msg' => 'Monitoring history config saved', 'status' => 'success'];
               redirect('/settings');
          }
     }


     public static function updateCronConfig()
     {
          $database = new DatabaseService();
          $database->table = "cron_job_config";

          CSRF::validateCsrfToken();

          $days = trim($_POST['days']);

          if ($database->query_engine("UPDATE $database->table SET days = :days", ['days' => $days])) {
               $_SESSION['message'] = ['msg' => 'Cron Job config saved', 'status' => 'success'];
               redirect('/settings');
          }
     }

     public static function clearAllMonitoringHistory()
     {


          CSRF::validateCsrfToken();

          $password = $_POST['password'];



          if (password_verify($password, $_SESSION['user_details']['password'])) {
               $real_mon_controller = new RealMonitoringHistoryController();
               $mon_hist_controller = new MonitoringHistoryController();

               $real_mon_controller->query_engine("TRUNCATE $real_mon_controller->table RESTART IDENTITY");
               $mon_hist_controller->query_engine("TRUNCATE $mon_hist_controller->table RESTART IDENTITY");

               $_SESSION['message'] = ['msg' => 'Monitoring history cleared', 'status' => 'success'];
               redirect('/settings');
          } else {
               $_SESSION['message'] = ['msg' => 'Wrong password entered', 'status' => 'danger'];
               redirect('/settings');
          }
     }


     public static function clearAllCronLog()
     {


          CSRF::validateCsrfToken();

          $password = $_POST['password'];



          if (password_verify($password, $_SESSION['user_details']['password'])) {

               $logDirectory = __DIR__ . '/../../logs';


               if (!is_dir($logDirectory)) {
                    return false;
               }

               $logFiles = glob($logDirectory . '/*.log');

               foreach ($logFiles as $file) {
                    if (is_file($file)) {
                         if (!unlink($file)) {
                              return false;
                         }
                    }
               }

          


               $_SESSION['message'] = ['msg' => 'Cron logs cleared', 'status' => 'success'];
               redirect('/settings');
          } else {
               $_SESSION['message'] = ['msg' => 'Wrong password entered', 'status' => 'danger'];
               redirect('/settings');
          }
     }
}
