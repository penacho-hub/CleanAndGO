<?php
// Script de instalación automática
$host = "localhost";
$user = "root";
$password = "";
$database = "cleanandgo_db";

// Crear conexión
$conexion = new mysqli($host, $user, $password);

// Crear base de datos
if ($conexion->query("CREATE DATABASE IF NOT EXISTS $database") === TRUE) {
    echo "Base de datos creada correctamente<br>";
    $conexion->select_db($database);
    
    // Ejecutar script SQL
    $sql_script = file_get_contents('database.sql');
    if ($conexion->multi_query($sql_script)) {
        echo "Tablas creadas correctamente<br>";
        echo "Usuarios demo creados:<br>";
        echo "- admin@cleanandgo.com / password (Administrador)<br>";
        echo "- empleado@cleanandgo.com / password (Empleado)<br>";
        echo "<br><strong>¡Instalación completada!</strong><br>";
        echo '<a href="index.html" class="btn">Ir al sitio</a>';
    } else {
        echo "Error al crear tablas: " . $conexion->error;
    }
} else {
    echo "Error al crear base de datos: " . $conexion->error;
}

$conexion->close();
?>