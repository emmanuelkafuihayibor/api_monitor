<?php

return [
    'up' => " CREATE TABLE api_services ( id BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY, host_id BIGINT NOT NULL, name VARCHAR(255) NOT NULL UNIQUE, description TEXT, url TEXT, http_method VARCHAR(255), expected_http_code VARCHAR(255), timeout_seconds VARCHAR(255), warning_threshold_ms VARCHAR(255), check_interval_seconds VARCHAR(255), enabled VARCHAR(1) DEFAULT 1, value_exists TEXT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ); ",
    'down' => " DROP TABLE IF EXISTS api_services; ",
];
