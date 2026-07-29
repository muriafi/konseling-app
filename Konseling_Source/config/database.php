<?php

return [
    'host' => getenv('DB_HOST') ?: 'localhost',
    'port' => getenv('DB_PORT') ?: '8889',
    'socket' => getenv('DB_SOCKET') ?: '/Applications/MAMP/tmp/mysql/mysql.sock',
    'database' => getenv('DB_DATABASE') ?: 'konseling',
    'username' => getenv('DB_USERNAME') ?: 'konseling',
    'password' => getenv('DB_PASSWORD') ?: 'konseling',
    'charset' => 'utf8mb4',
];
