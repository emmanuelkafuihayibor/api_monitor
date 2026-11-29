<?php
require_once(__DIR__ . '/../Controllers/ApiServiceController.php');
require_once(__DIR__ . '/../Controllers/MonitoringHistoryController.php');
require_once(__DIR__ . '/../Controllers/RealMonitoringHistoryController.php');
require_once(__DIR__ . '/../Controllers/IncidentController.php');
require_once(__DIR__ . '/../Core/Mailer.php');
require_once(__DIR__ . '/../../config/SecretsParser.php');



class MonitoringEngine
{

    public $outs_array = [];



    public function test_mailer()
    {
        $parser = new SecretsParser();
        $mail_dets = $parser->get_mailer_secrets();

        $data = [
            'main_receiver' => $mail_dets['MAIL_USER'],
            'cc_receiver' => $mail_dets['MAIL_USER'],
            'service_name' => 'TESTING MAIL SERVICE',
            'service_url' => '',
            'response_time_ms' => '',
            'http_code' => '',
            'checked_at' => '',
            'dashboard_url' => DASHBOARD_URL

        ];

        if ($this->NotifyServiceUp($data)) {
            echo "Test email sent successfully";
        } else {
            echo "Failed to send test email";
        }
    }

    public function runEngine()
    {
        return self::curl_request_runner();
    }


    public function getEnabledApiService()
    {
        $api_service_controller = new ApiServiceController();
        return $this->schedule_checker($api_service_controller->find_particular_column("enabled", 1));
    }

    public function schedule_checker($all_services)
    {
        $due_tasks = [];
        $monitoring_history_controller = new MonitoringHistoryController();

        foreach ($all_services as $key => $a_service) {
            $sql = "SELECT * FROM $monitoring_history_controller->table WHERE api_service_id = :api_service_id ORDER BY id DESC LIMIT 1";
            $res = $monitoring_history_controller->query_engine($sql, ['api_service_id' => $a_service['id']])->fetch();

            if (empty($res)) {
                $due_tasks[] = $a_service;
            } else {

                $interval = $a_service['check_interval_seconds'];
                $last_checked = $res['checked_at'];
                $now = date('Y-m-d H:i:s');


                $dateTime = new DateTime($last_checked);
                $dateTime->modify("+{$interval} seconds");
                $new_date =  $dateTime->format('Y-m-d H:i:s');

                if ($new_date <= $now) {
                    $due_tasks[] = $a_service;
                }
            }
        }

        echo "\033[32mDUE TASKS:  (" . count($due_tasks) . ")!\033[0m\n";


        return $due_tasks;
    }

    public function curl_request_runner()
    {
        $monitoring_history_controller = new MonitoringHistoryController();
        $real_monitoring_history_controller = new RealMonitoringHistoryController();
        $incident_controller = new IncidentController();

        $all_services = self::getEnabledApiService();

        $outs = [];

        foreach ($all_services as $a_service) {
            $outs = [];

            $monitoring_history_controller = new MonitoringHistoryController();
            $real_monitoring_history_controller = new RealMonitoringHistoryController();
            $incident_controller = new IncidentController();

            $outs[] = $this->runApiServiceCheck($a_service);
            $this->outs_array[] = $outs;

            $monitoring_history_controller->addHistory($outs);
            $gen_fail_or_not = $monitoring_history_controller->check_consecutive_failures($a_service['id']);

            // check for consecutive failures
            if ($gen_fail_or_not == 'general_failure') {
                $real_monitoring_history_controller->addHistory($outs);
                $monitoring_history_controller->deleteFailures($a_service['id']);
            }

            if ($gen_fail_or_not == 'not_general_failure') {
                $real_monitoring_history_controller->addHistory($outs);
            }

            if ($real_monitoring_history_controller->checkServiceUp($a_service['id'])) {
                $incident_controller->save('SERVICE-UP');
            }

            if ($real_monitoring_history_controller->checkServiceDown($a_service['id'])) {
                $incident_controller->save('SERVICE-DOWN');
            }




            // write_log
        }

        return $this->outs_array;
    }

    /**
     * Normalizes and validates a service URL before passing it to cURL.
     */
    private function normalizeUrl(string $rawUrl): ?array
    {
        // Strip outer whitespace, control characters, and accidental surrounding quotes
        $url = trim($rawUrl, " \t\n\r\0\x0B\"'");

        if ($url === '') {
            return null;
        }

        // Encode spaces if present
        $url = str_replace(' ', '%20', $url);

        if (!filter_var($url, FILTER_VALIDATE_URL)) {
            return null;
        }

        $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));
        $host = (string) parse_url($url, PHP_URL_HOST);

        if (!in_array($scheme, ['http', 'https'], true) || $host === '') {
            return null;
        }

        return ['url' => $url, 'scheme' => $scheme];
    }


    public function checkDateProximity(string $date){
    $targetDate = new DateTime($date);
    $now = new DateTime();

    $diff = $now->diff($targetDate);
    $days = (int) $diff->format('%r%a');
    return $days;
}

    /**
     * Executes a health check against a configured API service using PHP cURL.
     */
    public function runApiServiceCheck(array $service, ?array $hostRules = null): array
    {
        $rawUrl = (string) ($service['url'] ?? '');
        $method = strtoupper(trim((string) ($service['http_method'] ?? 'GET')));

        // Support either naming convention from your form / DB rows
        $expectedCode = (int) ($service['expected_http_code'] ?? $service['expected_code'] ?? 200);
        $timeoutSeconds = max(1, (int) ($service['timeout_seconds'] ?? $service['timeout_seconds'] ?? 30));
        $warningThresholdMs = max(1, (int) ($service['warning_threshold_ms'] ?? $service['warning_threshold_ms'] ?? 500));

        $startTime = microtime(true);

        $url_normalization = $this->normalizeUrl($rawUrl);
        $url = $url_normalization['url'];
        if ($url === null) {
            return [
                'api_service_name' => $service['name'],
                'api_service_id' => $service['id'],
                'status'           => 'FAILED',
                'http_code'        => 0,
                'response_time_ms' => 0.0,
                'message'          => "Malformed or invalid service URL: \"{$rawUrl}\"",
                'response_body' => "",
                'value_exists' => "",
                'ssl_rem_days' => ""
            ];
        }

        if (!in_array($method, ['GET', 'HEAD'], true)) {
            return [
                'api_service_name' => $service['name'],

                'api_service_id' => $service['id'],
                'status'           => 'FAILED',
                'http_code'        => 0,
                'response_time_ms' => 0.0,
                'message'          => 'Unsupported HTTP method: ' . $method,
                'response_body' => "",
                'value_exists' => "",
                'ssl_rem_days' => ""
            ];
        }

        // Optional host allowlist check if rules are supplied
        if ($hostRules !== null && function_exists('urlAllowedByHostRules')) {
            if (!urlAllowedByHostRules($url, $hostRules)) {
                return [
                    'api_service_name' => $service['name'],

                    'api_service_id' => $service['id'],
                    'status'           => 'FAILED',
                    'http_code'        => 0,
                    'response_time_ms' => 0.0,
                    'message'          => 'URL blocked by host allowlist rules.',
                    'response_body' => "",
                    'value_exists' => "",
                    'ssl_rem_days' => ""
                ];
            }
        }

        $ch = curl_init();
        if ($ch === false) {
            return [
                'api_service_name' => $service['name'],

                'api_service_id' => $service['id'],
                'status'           => 'FAILED',
                'http_code'        => 0,
                'response_time_ms' => 0.0,
                'message'          => 'Failed to initialize cURL.',
                'response_body' => "",
                'value_exists' => "",
                'ssl_rem_days' => ""
            ];
        }

        $options = [
            CURLOPT_URL            => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_MAXREDIRS      => 5,
            CURLOPT_CONNECTTIMEOUT => min(10, $timeoutSeconds),
            CURLOPT_TIMEOUT        => $timeoutSeconds,
            CURLOPT_USERAGENT      => 'API-Monitor/1.0',
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
            CURLOPT_CERTINFO => true
        ];

        if ($method === 'HEAD') {
            $options[CURLOPT_NOBODY] = true;
            $options[CURLOPT_CUSTOMREQUEST] = 'HEAD';
        } else {
            $options[CURLOPT_HTTPGET] = true;
        }

        curl_setopt_array($ch, $options);

        $responseBody = curl_exec($ch);
        $curlErrno = curl_errno($ch);
        $curlError = curl_error($ch);
        $httpCode = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
        $totalTimeUs = curl_getinfo($ch, CURLINFO_TOTAL_TIME_T);
        $certInfo = curl_getinfo($ch, CURLINFO_CERTINFO);
        $found_check_value_exists = "";

        curl_close($ch);

        // check for ssl information starts here
        $scheme = $url_normalization['scheme'];
        $ssl_days_rem = "";

        if ($scheme == 'https' AND isset($certInfo[0]['Expire date'])) {
            // print_r();
            $ssl_days_rem = $this->checkDateProximity($certInfo[0]['Expire date']);
            // print_r($ssl_days_rem); 
            // die();
        }

        // check for ssl information ends here


        // check if a particular field exist in response starts here

        if (isset($service['value_exists']) and $service['value_exists'] != "") {
            $found_check_value_exists = $this->check_major_value_exists_in_response($responseBody, $service['value_exists']);
        } else {
            $found_check_value_exists = "No value checks available for this api service";
        }

        // check if a particular field exist in response ends here

        $responseTimeMs = $totalTimeUs > 0
            ? round(((float) $totalTimeUs) / 1000.0, 2)
            : round((microtime(true) - $startTime) * 1000.0, 2);

        if ($curlErrno !== 0) {
            return [
                'api_service_name' => $service['name'],

                'api_service_id' => $service['id'],
                'status'           => 'FAILED',
                'http_code'        => $httpCode,
                'response_time_ms' => $responseTimeMs,
                'message'          => "cURL error ({$curlErrno}): {$curlError} [URL: {$url}]",
                'response_body' => $responseBody,
                'value_exists' => $found_check_value_exists,
                'ssl_rem_days' => $ssl_days_rem
            ];
        }

        if ($httpCode !== $expectedCode) {
            return [
                'api_service_name' => $service['name'],

                'api_service_id' => $service['id'],
                'status'           => 'FAILED',
                'http_code'        => $httpCode,
                'response_time_ms' => $responseTimeMs,
                'message'          => "Expected HTTP {$expectedCode}, got {$httpCode}.",
                'response_body' => $responseBody,
                'value_exists' => $found_check_value_exists,
                'ssl_rem_days' => $ssl_days_rem
            ];
        }

        if ($responseTimeMs > $warningThresholdMs) {
            return [
                'api_service_name' => $service['name'],

                'api_service_id' => $service['id'],
                'status'           => 'SLOW',
                'http_code'        => $httpCode,
                'response_time_ms' => $responseTimeMs,
                'message'          => "Returned {$httpCode} in {$responseTimeMs} ms (threshold: {$warningThresholdMs} ms).",
                'response_body' => $responseBody,
                'value_exists' => $found_check_value_exists,
                'ssl_rem_days' => $ssl_days_rem
            ];
        }

        return [
            'api_service_name' => $service['name'],

            'api_service_id' => $service['id'],
            'status'           => 'ONLINE',
            'http_code'        => $httpCode,
            'response_time_ms' => $responseTimeMs,
            'message'          => "Success returned {$httpCode} in {$responseTimeMs} ms.",
            'response_body' => $responseBody,
            'value_exists' => $found_check_value_exists,
            'ssl_rem_days' => $ssl_days_rem
        ];
    }





    public function check_major_value_exists_in_response($responseBody, $value_exists)
    {


        $major_value_rules = explode(",", $value_exists);
        $all_results_of_value_check = [];

        foreach ($major_value_rules as $a_major_rule) {
            $raw = json_decode($responseBody, 1);
            $all_results_of_value_check[$a_major_rule] = $this->check_value_exists_in_response($raw, $a_major_rule);
        }



        return $all_results_of_value_check;
    }

    public function check_value_exists_in_response($draw, $value_exists)
    {


        $extract_value_rules = explode(".", $value_exists);

        foreach ($extract_value_rules as $a_value_rule) {

            if (isset($draw[trim($a_value_rule)])) {
                $draw = $draw[trim($a_value_rule)];
            }
        }



        if ($draw != null) {
            return $draw;
        } else {
            return false;
        }
    }



    public function NotifyServiceUp($data)
    {
        $mailer = new Mailer(true);

        $mailer->addAddress($data['main_receiver']);

        if ($data['cc_receiver'] != null) {
            $mailer->addCC($data['cc_receiver']);
        }

        $mailer->Subject = 'Service Up - API Monitor';

        $mailer->Body = $mailer->serviceUpTemplate([
            'service_name' => $data['service_name'],
            'service_url' => $data['service_url'],
            'response_time' => $data['response_time_ms'],
            'status_code' => $data['http_code'],
            'checked_at' => $data['checked_at'],
            'dashboard_url' => $data['dashboard_url']
        ]);

        if ($mailer->send()) {
            return true;
        } else {
            return false;
        }
    }


    public function NotifyServiceDown($data)
    {
        $mailer = new Mailer(true);

        $mailer->addAddress($data['main_receiver']);

        if ($data['cc_receiver'] != null) {
            $mailer->addCC($data['cc_receiver']);
        }

        $mailer->Subject = 'Service DOWN - API Monitor';

        $mailer->Body = $mailer->serviceDownTemplate([
            'service_name' => $data['service_name'],
            'service_url' => $data['service_url'],
            'response_time' => $data['response_time_ms'],
            'status_code' => $data['http_code'],
            'checked_at' => $data['checked_at'],
            'dashboard_url' => $data['dashboard_url']
        ]);

        if ($mailer->send()) {
            return true;
        } else {
            return false;
        }
    }
}
