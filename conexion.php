//KAN-6-notificaciones-estado
<?php

$host     = "localhost";
$user     = "root";
$password = "";
$database = "soporte_digital_ver";

$conexion = new mysqli($host, $user, $password, $database);

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

$conexion->set_charset("utf8mb4");
?>
