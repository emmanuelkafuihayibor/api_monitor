<?php
require_once(__DIR__ . '/../Services/DatabaseService.php');
require_once(__DIR__ . '/../Controllers/MonitoringHistoryController.php');
require_once(__DIR__ . '/../Controllers/RealMonitoringHistoryController.php');
require_once(__DIR__ . '/../Controllers/CronJobLogController.php');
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

          $cron_job_controller = new CronJobLogController();
          CSRF::validateCsrfToken();

          $password = $_POST['password'];



          if (password_verify($password, $_SESSION['user_details']['password'])) {
               $cron_job_controller->query_engine("TRUNCATE $cron_job_controller->table RESTART IDENTITY");

               $_SESSION['message'] = ['msg' => 'Cron logs cleared', 'status' => 'success'];
               redirect('/settings');
          } else {
               $_SESSION['message'] = ['msg' => 'Wrong password entered', 'status' => 'danger'];
               redirect('/settings');
          }
     }



     public function runClearLogsCronJob()
     {
          $cron_job_controller = new CronJobLogController();
          $cron_config = $this->cronConfig();
          $days = $cron_config['days'];

          $now = new DateTime(date('Y-m-d H:i:s'));
          $upper_date = $now->modify(-$days . 'days')->format('Y-m-d H:i:s');

          $sql = "DELETE FROM $cron_job_controller->table WHERE created_at < :date";
          $cron_job_controller->query_engine($sql, ['date' => $upper_date]);
     }


     public function runClearHistoryCronJob()
     {
          $monitoring_history_controller = new MonitoringHistoryController();
          $real_monitoring_history_controller = new RealMonitoringHistoryController();

          $monitoring_config = $this->monitoringConfig();
          $days = $monitoring_config['days'];

          $now = new DateTime(date('Y-m-d H:i:s'));
          $upper_date = $now->modify(-$days . 'days')->format('Y-m-d H:i:s');

          $sql = "DELETE FROM $monitoring_history_controller->table WHERE checked_at < :date";
          $monitoring_history_controller->query_engine($sql, ['date' => $upper_date]);

          $sql = "DELETE FROM $real_monitoring_history_controller->table WHERE checked_at < :date";
          $real_monitoring_history_controller->query_engine($sql, ['date' => $upper_date]);
     }
}
