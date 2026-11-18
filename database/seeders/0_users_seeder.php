<?php

return [
    "
        INSERT INTO users (username, email, password)
        VALUES (
            'Admin',
            'admin@example.com',
            '" . password_hash('Admin@123', PASSWORD_BCRYPT) . "'
        );
    ",

];