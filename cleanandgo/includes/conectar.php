<?php
// includes/conectar.php
session_start();

$host = "localhost";
$user = "root";
$password = "";
$database = "cleanandgo_db";

$conexion = new mysqli($host, $user, $password, $database);

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
?>