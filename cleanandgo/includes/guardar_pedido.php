<?php
// includes/guardar_pedido.php - VERSIÓN CORREGIDA
include("conectar.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Verificar si es un cliente logueado
    if (isset($_SESSION['usuario_id']) && !empty($_SESSION['usuario_id'])) {
        // CLIENTE LOGUEADO - usar información de sesión
        $id_cliente = $_SESSION['usuario_id'];
        $nombre = $conexion->real_escape_string($_SESSION['usuario_nombre']);
        $telefono = $conexion->real_escape_string($_POST['telefono']);
        $direccion = $conexion->real_escape_string($_POST['direccion']);
        $servicio = $conexion->real_escape_string($_POST['servicio']);
        $fecha = $conexion->real_escape_string($_POST['fecha']);
        
        // USAR COLUMNAS CORRECTAS - sin campo instrucciones
        $sql = "INSERT INTO pedidos (id_cliente, nombre_cliente, telefono_cliente, direccion_cliente, tipo_servicio, fecha_recoleccion) 
                VALUES ('$id_cliente', '$nombre', '$telefono', '$direccion', '$servicio', '$fecha')";
        
        if ($conexion->query($sql)) {
            echo "<script>
                    alert('✅ Pedido registrado con éxito! Será visible en tu panel de control.');
                    window.location.href = '../cliente/dashboard.php';
                  </script>";
        } else {
            echo "<script>
                    alert('❌ Error al guardar el pedido. Por favor, intenta nuevamente.');
                    window.history.back();
                  </script>";
        }
        
    } else {
        // USUARIO NO LOGUEADO - usar datos del formulario
        $nombre = $conexion->real_escape_string($_POST['nombre']);
        $telefono = $conexion->real_escape_string($_POST['telefono']);
        $direccion = $conexion->real_escape_string($_POST['direccion']);
        $servicio = $conexion->real_escape_string($_POST['servicio']);
        $fecha = $conexion->real_escape_string($_POST['fecha']);
        
        // USAR COLUMNAS CORRECTAS - sin campo instrucciones
        $sql = "INSERT INTO pedidos (id_cliente, nombre_cliente, telefono_cliente, direccion_cliente, tipo_servicio, fecha_recoleccion) 
                VALUES (NULL, '$nombre', '$telefono', '$direccion', '$servicio', '$fecha')";
        
        if ($conexion->query($sql)) {
            echo "<script>
                    alert('✅ Pedido registrado con éxito! ¡Gracias por elegir Clean and Go!');
                    window.location.href = '../index.html';
                  </script>";
        } else {
            echo "<script>
                    alert('❌ Error al guardar el pedido. Por favor, intenta nuevamente.');
                    window.history.back();
                  </script>";
        }
    }
    
    $conexion->close();
    
} else {
    header("Location: ../public/pedido.html");
    exit;
}
?>