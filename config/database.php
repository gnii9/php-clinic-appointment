<?php

return [
    'driver' => 'mysql', // mysql or sqlite (fallback)
    'host' => '127.0.0.1',
    'port' => 3306,
    'database' => 'web_php_clinic_lab05',
    'username' => 'root',
    'password' => '',
    'charset' => 'utf8mb4',
    // Fallback SQLite file path if MySQL service is not running in test env
    'sqlite_file' => __DIR__ . '/../storage/clinic.sqlite',
];
