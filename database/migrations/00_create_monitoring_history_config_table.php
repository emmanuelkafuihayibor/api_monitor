<?php

return [
    'up' => " CREATE TABLE monitoring_history_config ( id BIGINT PRIMARY KEY, days VARCHAR(100) NOT NULL DEFAULT '90')",
    'down' => " DROP TABLE IF EXISTS monitoring_history_config; ",
];