<?php

$host = 'mysql';
$port = 3306;
$dbname = 'users_db';
$dbuser = 'lab_user';
$dbpass = 'lab_password';

if (!extension_loaded('mysqli') || !class_exists('mysqli')) {
    exit('На сервері не встановлено розширення mysqli.');
}

if (function_exists('mysqli_report')) {
    mysqli_report(MYSQLI_REPORT_OFF);
}

$mysqli = new mysqli(
    $host,
    $dbuser,
    $dbpass,
    $dbname,
    $port
);

if ($mysqli->connect_errno) {
    exit(
        'Помилка підключення до MySQL: ' .
        htmlspecialchars($mysqli->connect_error)
    );
}

$mysqli->set_charset('utf8mb4');

$sql = "
    CREATE TABLE IF NOT EXISTS users (
        id INT UNSIGNED NOT NULL AUTO_INCREMENT,
        username VARCHAR(50) NOT NULL,
        email VARCHAR(100) NOT NULL,
        password VARCHAR(255) NOT NULL,
        created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        UNIQUE KEY uq_users_username (username),
        UNIQUE KEY uq_users_email (email)
    ) ENGINE=InnoDB
      DEFAULT CHARSET=utf8mb4
      COLLATE=utf8mb4_unicode_ci
";

if (!$mysqli->query($sql)) {
    exit(
        'Не вдалося створити таблицю users: ' .
        htmlspecialchars($mysqli->error)
    );
}