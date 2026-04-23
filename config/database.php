<?php
return [
    'driver' => 'mysql',
    'host' => 'localhost',
    'user' => 'root',
    'dbname' => 'freeblog',
    'options' => [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ,
    ],
];