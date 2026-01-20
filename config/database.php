<?php
function getConnection($role)
{
    $host = 'localhost';
    $db   = 'transporte_escolar';
    $charset = 'utf8mb4';

    $users = [
        'admin' => ['user' => 'trans_admin', 'pass' => 'Admin#123'],
        'app'   => ['user' => 'trans_app',   'pass' => 'App#123'],
        'read'  => ['user' => 'trans_read',  'pass' => 'Read#123'],
    ];

    if (!isset($users[$role])) {
        die('Rol no válido');
    }

    $dsn = "mysql:host=$host;dbname=$db;charset=$charset";

    return new PDO(
        $dsn,
        $users[$role]['user'],
        $users[$role]['pass'],
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ]
    );
}
