<?php

return [
    "
        INSERT INTO users (username, email, password)
        VALUES (
            'admin',
            'admin@example.com',
            '" . password_hash('admin123', PASSWORD_BCRYPT) . "'
        );
    ",

];