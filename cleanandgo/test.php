<?php
// test_conexion.php
$host = "localhost";
$user = "root"; 
$password = "";
$database = "cleanandgo_db";

$conexion = new mysqli($host, $user, $password, $database);

if ($conexion->connect_error) {
    echo "❌ ERROR: " . $conexion->connect_error;
} else {
    echo "✅ CONEXIÓN EXITOSA a la base de datos";
    
    // Probar consulta
    $result = $conexion->query("SHOW TABLES");
    if ($result) {
        echo "<br>✅ Tablas encontradas: " . $result->num_rows;
    } else {
        echo "<br>❌ Error en consulta";
    }
}
$conexion->close();
?>