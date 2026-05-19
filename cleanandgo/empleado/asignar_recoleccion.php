<?php
include("../includes/conectar.php");
include("../includes/auth.php");
verificarAuth('empleado');

if (isset($_GET['id'])) {
    $recoleccion_id = $_GET['id'];
    $empleado_id = $_SESSION['usuario_id'];
    
    $sql = "UPDATE recolecciones SET id_empleado_asignado = $empleado_id, estado = 'asignado' WHERE id = $recoleccion_id";
    
    if ($conexion->query($sql) === TRUE) {
        echo "<script>alert('Recolección asignada correctamente'); window.location.href='recolecciones.php';</script>";
    } else {
        echo "<script>alert('Error al asignar recolección: " . $conexion->error . "'); window.history.back();</script>";
    }
} else {
    echo "<script>alert('ID de recolección no especificado'); window.location.href='recolecciones.php';</script>";
}

$conexion->close();
?>