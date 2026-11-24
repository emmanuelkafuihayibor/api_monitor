<?php 

return [
    'up' => " CREATE TABLE cron_job_config ( id BIGINT PRIMARY KEY, days VARCHAR(100) NOT NULL DEFAULT '90')",
    'down' => " DROP TABLE IF EXISTS cron_job_config; ",
];