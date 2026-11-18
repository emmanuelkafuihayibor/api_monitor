<?php

return [
    'up' => "
        CREATE TABLE audit_logs (
            id BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
            actor BIGINT,
            log_type VARCHAR(100) NOT NULL,
            url TEXT,
            response_code VARCHAR(10),
            expected_response_code VARCHAR(10),
            request_body TEXT,
            description TEXT NOT NULL,
            created_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP
        );

    ",
    'down' => "
        DROP TABLE IF EXISTS audit_logs;
    ",
];
