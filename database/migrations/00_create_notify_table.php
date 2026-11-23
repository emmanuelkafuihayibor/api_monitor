<?php

return [
    'up' => " CREATE TABLE notify ( id BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY, status VARCHAR(1) NOT NULL, main_receiver TEXT UNIQUE NOT NULL, cc_receiver TEXT NULL)",
    'down' => " DROP TABLE IF EXISTS notify; ",
];