<?php
$host = '134.90.167.42';   // IP сервера (без http://)
$port = 10306;             // порт MySQL
$user = 'Valiev';
$password = 'RG_z9a';
$dbname = 'project_Valiev';

$conn = new mysqli($host, $user, $password, $dbname, $port);
if ($conn->connect_error) {
    die("Ошибка подключения к БД: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");
?>