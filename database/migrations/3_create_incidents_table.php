<?php


return [
    'up' => "
        CREATE TABLE incidents (
            id BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
            real_monitoring_history_id BIGINT,
            status VARCHAR(255),
            system_processed VARCHAR(255) NOT NULL DEFAULT 0
        );
    ",

    'down' => "
        DROP TABLE IF EXISTS incidents;
    ",
];
