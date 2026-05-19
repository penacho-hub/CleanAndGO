<?php
// testpedido.php - Colocar este archivo en la carpeta RAIZ del proyecto
session_start();

// Incluir conectar.php con la ruta correcta
include("includes/conectar.php");

echo "<h2>🔧 Test de Sistema de Pedidos</h2>";

// Test 1: Conexión a BD
if (isset($conexion) && $conexion) {
    echo "✅ Conexión a BD: OK<br>";
    
    // Test 2: Sesión
    if (isset($_SESSION['usuario_id'])) {
        echo "✅ Sesión activa: Usuario ID " . $_SESSION['usuario_id'] . "<br>";
    } else {
        echo "ℹ️ Sesión: No hay usuario logueado<br>";
    }

    // Test 3: Estructura de tabla pedidos
    $result = $conexion->query("DESCRIBE pedidos");
    if ($result) {
        echo "✅ Estructura tabla pedidos: OK<br>";
        while ($row = $result->fetch_assoc()) {
            if ($row['Field'] == 'id_cliente') {
                echo " - id_cliente permite NULL: " . ($row['Null'] == 'YES' ? '✅ SI' : '❌ NO') . "<br>";
            }
        }
    } else {
        echo "❌ No se pudo verificar estructura de tabla<br>";
    }

    // Test 4: Insertar pedido de prueba
    $test_sql = "INSERT INTO pedidos (id_cliente, nombre_cliente, telefono_cliente, direccion_cliente, tipo_servicio, fecha_recoleccion) 
                 VALUES (NULL, 'Test Cliente', '123456789', 'Dirección Test', 'lavado', '2024-01-01')";

    if ($conexion->query($test_sql)) {
        echo "✅ Inserción de prueba: OK<br>";
        // Eliminar el registro de prueba
        $conexion->query("DELETE FROM pedidos WHERE nombre_cliente = 'Test Cliente' LIMIT 1");
        echo "✅ Registro de prueba eliminado<br>";
    } else {
        echo "❌ Inserción de prueba: FALLÓ - " . $conexion->error . "<br>";
    }

    $conexion->close();
} else {
    echo "❌ Conexión a BD: FALLÓ - No se pudo conectar a la base de datos<br>";
}

echo "<hr><h3>🎯 Prueba completada</h3>";
?>