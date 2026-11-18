<?php

return [
    'up' => " CREATE TABLE users ( id BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY, username VARCHAR(255) NOT NULL, email VARCHAR(255) NOT NULL UNIQUE, password VARCHAR(255) NOT NULL); ",
    'down' => " DROP TABLE IF EXISTS users; ",
];