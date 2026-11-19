<?php


return [
    'up' => "
        CREATE TABLE allowed_hosts (
            id BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
            host_name TEXT NOT NULL,
            allowed_http VARCHAR(255) NOT NULL DEFAULT 'https',
            ports JSONB NOT NULL DEFAULT '[]',
            allow_loop_back VARCHAR(255) NOT NULL DEFAULT 'no',
            status VARCHAR(255) NOT NULL DEFAULT '1',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        );
    ",

    'down' => "
        DROP TABLE IF EXISTS allowed_hosts;
    ",
];
