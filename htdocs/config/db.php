<?php
return [
    'host'    => 'sql210.infinityfree.com',
    'port'    => '3306',
    'dbname'  => 'if0_43773904_punsh',
    'user'    => 'if0_43773904',
    'pass'    => 'AhmKZwzs9kzB6Er',
    'dsn'     => 'mysql:host=sql210.infinityfree.com;port=3306;dbname=if0_43773904_punsh;charset=utf8mb4',
    'options' => [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ],
];