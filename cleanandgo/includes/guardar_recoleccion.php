<?php
// includes/guardar_recoleccion.php - VERSIÓN CORREGIDA
include("conectar.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Verificar si es un cliente logueado
    if (isset($_SESSION['usuario_id']) && !empty($_SESSION['usuario_id'])) {
        // CLIENTE LOGUEADO - usar información de sesión
        $id_cliente = $_SESSION['usuario_id'];
        $nombre = $conexion->real_escape_string($_SESSION['usuario_nombre']);
        $telefono = $conexion->real_escape_string($_POST['telefono']);
        $direccion = $conexion->real_escape_string($_POST['direccion']);
        $hora = $conexion->real_escape_string($_POST['hora']);
        $instrucciones = $conexion->real_escape_string($_POST['instrucciones']);
        
        // USAR COLUMNAS CORRECTAS - fecha_solicitud es automática, no fecha_recoleccion
        $sql = "INSERT INTO recolecciones (id_cliente, nombre_cliente, telefono_cliente, direccion_cliente, hora_preferida, instrucciones) 
                VALUES ('$id_cliente', '$nombre', '$telefono', '$direccion', '$hora', '$instrucciones')";
        
        if ($conexion->query($sql)) {
            echo "<script>
                    alert('✅ Recolección solicitada con éxito! Nos pondremos en contacto para confirmar.');
                    window.location.href = '../cliente/dashboard.php';
                  </script>";
        } else {
            echo "<script>
                    alert('❌ Error al guardar la recolección. Por favor, intenta nuevamente.');
                    window.history.back();
                  </script>";
        }
        
    } else {
        // USUARIO NO LOGUEADO - usar datos del formulario
        $nombre = $conexion->real_escape_string($_POST['nombre']);
        $telefono = $conexion->real_escape_string($_POST['telefono']);
        $direccion = $conexion->real_escape_string($_POST['direccion']);
        $hora = $conexion->real_escape_string($_POST['hora']);
        $instrucciones = $conexion->real_escape_string($_POST['instrucciones']);
        
        // USAR COLUMNAS CORRECTAS
        $sql = "INSERT INTO recolecciones (id_cliente, nombre_cliente, telefono_cliente, direccion_cliente, hora_preferida, instrucciones) 
                VALUES (NULL, '$nombre', '$telefono', '$direccion', '$hora', '$instrucciones')";
        
        if ($conexion->query($sql)) {
            echo "<script>
                    alert('✅ Recolección solicitada con éxito! Nos pondremos en contacto para confirmar.');
                    window.location.href = '../index.html';
                  </script>";
        } else {
            echo "<script>
                    alert('❌ Error al guardar la recolección. Por favor, intenta nuevamente.');
                    window.history.back();
                  </script>";
        }
    }
    
    $conexion->close();
    
} else {
    header("Location: ../public/recoleccion.html");
    exit;
}
?>