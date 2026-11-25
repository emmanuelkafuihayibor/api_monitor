<?php

return [
    'up' => " CREATE TABLE cron_job_log ( id BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY, run_num BIGINT, api_name VARCHAR(255) NOT NULL, api_service_id BIGINT, status VARCHAR(255), http_code VARCHAR(255) NOT NULL, response_time_ms VARCHAR(255), message TEXT, response_body JSONB, value_exists JSONB, error_message TEXT, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP); ",
    'down' => " DROP TABLE IF EXISTS cron_job_log; ",
];