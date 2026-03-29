<?php

require_once __DIR__ . '/app_config.php';

if (!extension_loaded('mysqli') || !function_exists('mysqli_connect')) {
    http_response_code(500);
    die('La extensión mysqli no está habilitada en este PHP. Habilita `extension=mysqli` en php.ini y reinicia el servidor (`php -S localhost:8000`).');
}

$host = DB_HOST;
$user = DB_USER;
$pass = DB_PASS;
$db = DB_NAME;

$conexion = mysqli_connect($host, $user, $pass, $db);

if (!$conexion) {
    http_response_code(500);
    die('Conexión fallida a MySQL: ' . mysqli_connect_error());
}

mysqli_set_charset($conexion, 'utf8mb4');