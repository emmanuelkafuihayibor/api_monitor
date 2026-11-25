<?php
require_once(__DIR__ . '/../Models/CronJobLog.php');
require_once(__DIR__ . '/../Core/CSRF.php');

class CronJobLogController extends CronJobLog
{


    public function getAllCronLogs()
    {
        return $this->query_engine("SELECT * FROM $this->table ORDER BY run_num DESC")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function get_all_totals()
    {
        $sql = "SELECT COUNT(*) FILTER(WHERE status = 'ONLINE') AS total_online, COUNT(*) FILTER(WHERE status = 'SLOW') AS total_slow, COUNT(*) FILTER(WHERE status = 'FAILED') AS total_failed FROM $this->table";
        $res = $this->query_engine($sql)->fetch(PDO::FETCH_ASSOC);
        $last_run = $this->getLastRun();
        $res['total_run'] = $last_run -1;
        return $res;
    }

    public function get_average_run_time()
    {
        $sql = "SELECT response_time_ms FROM $this->table";
        $all_run_time = $this->query_engine($sql)->fetchAll(PDO::FETCH_ASSOC);
        $num = count($all_run_time);
        $total = 0;

        foreach ($all_run_time as $a_run_time) {
            $total = $total + $a_run_time['response_time_ms'];
        }

        if ($num == 0) {
            return 0;
        }

        return round(($total / $num), 2);
    }


    public function get_monitored_service_data($api_service_id)
    {
        $found_api_logs = $this->find_particular_column('api_service_id', $api_service_id);
        $total_checks = count($found_api_logs);
        $online = 0;
        $slow = 0;
        $failed = 0;
        $response_time = 0;
        $average_response_time = 0;
        $reliability = 0;

        foreach ($found_api_logs as $a_log) {
            if ($a_log['status'] == 'ONLINE') {
                $online = $online + 1;
            }

            if ($a_log['status'] == 'SLOW') {
                $slow = $slow + 1;
            }

            if ($a_log['status'] == 'FAILED') {
                $failed = $failed + 1;
            }

            $response_time = $response_time + $a_log['response_time_ms'];
        }


        if($total_checks != 0){
          $average_response_time = round(($response_time/$total_checks), 2);
        }


        if($total_checks != 0){
          $reliability = round(($online/ $total_checks) * 100);
        }


        return [
            'checks' => $total_checks,
            'online' => $online,
            'slow' => $slow,
            'failed' => $failed,
            'average_response_time' => $average_response_time,
            'reliability' => $reliability
        ];
    }

    public function writeToLog($array)
    {

        $run_num = $this->getLastRun();


        foreach ($array as $an_array) {
            $rec = $an_array[0];

            $data = [
                'run_num' => $run_num,
                'api_name' => $rec['api_service_name'],
                'api_service_id' => $rec['api_service_id'],
                'status' => $rec['status'],
                'http_code' => $rec['http_code'],
                'response_time_ms' => $rec['response_time_ms'],
                'message' => $rec['message'],
                'response_body' => json_encode($rec['response_body']),
                'value_exists' => json_encode($rec['value_exists'])
            ];


            $this->save($data);
        }
    }
}
