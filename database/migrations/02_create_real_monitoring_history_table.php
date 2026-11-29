<?php

return [
    'up' => " CREATE TABLE real_monitoring_history ( id BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY, api_service_id BIGINT, checked_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, http_code VARCHAR(255) NOT NULL, response_time_ms VARCHAR(255), status VARCHAR(255), message TEXT, response_body JSONB, value_exists JSONB, error_message TEXT, ssl_rem_days VARCHAR(255) NOT NULL DEFAULT ''); ",
    'down' => " DROP TABLE IF EXISTS real_monitoring_history; ",
];