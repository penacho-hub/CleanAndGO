<?php
// includes/guardar_contacto.php - VERSIÓN CORREGIDA
include("conectar.php");

// Sanitizar datos
$nombre = $conexion->real_escape_string($_POST['nombre']);
$correo = $conexion->real_escape_string($_POST['correo']);
$telefono = isset($_POST['telefono']) ? $conexion->real_escape_string($_POST['telefono']) : '';
$mensaje = $conexion->real_escape_string($_POST['mensaje']);

// Verificar qué columnas existen en la tabla
$column_check = $conexion->query("SHOW COLUMNS FROM contactos");
$columnas = [];
while ($columna = $column_check->fetch_assoc()) {
    $columnas[] = $columna['Field'];
}

// Si la tabla no tiene la columna telefono, agregarla
if (!in_array('telefono', $columnas)) {
    $conexion->query("ALTER TABLE contactos ADD COLUMN telefono VARCHAR(20) NULL");
    $columnas[] = 'telefono'; // Actualizar la lista de columnas
}

// Si la tabla no tiene la columna fecha_creacion, agregarla
if (!in_array('fecha_creacion', $columnas)) {
    $conexion->query("ALTER TABLE contactos ADD COLUMN fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP");
    $columnas[] = 'fecha_creacion'; // Actualizar la lista de columnas
}

// Construir la consulta dinámicamente según las columnas disponibles
$campos = [];
$valores = [];

// Campos básicos que siempre deben existir
$campos[] = 'nombre';
$valores[] = "'$nombre'";

$campos[] = 'correo';
$valores[] = "'$correo'";

$campos[] = 'mensaje';
$valores[] = "'$mensaje'";

// Campos opcionales
if (in_array('telefono', $columnas)) {
    $campos[] = 'telefono';
    $valores[] = "'$telefono'";
}

if (in_array('fecha_creacion', $columnas)) {
    $campos[] = 'fecha_creacion';
    $valores[] = "NOW()";
}

// Construir la consulta SQL
$campos_sql = implode(', ', $campos);
$valores_sql = implode(', ', $valores);

$sql = "INSERT INTO contactos ($campos_sql) VALUES ($valores_sql)";

// Ejecutar la consulta
if ($conexion->query($sql) === TRUE) {
    echo "<script>
            alert('✅ Mensaje enviado correctamente. Te contactaremos pronto.');
            window.location.href = '../public/contacto.html';
          </script>";
} else {
    echo "<script>
            alert('❌ Error al enviar el mensaje. Por favor, intenta nuevamente.');
            window.history.back();
          </script>";
}

$conexion->close();
?>